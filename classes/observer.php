<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Event observers.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated;

defined('MOODLE_INTERNAL') || die();

use local_zsk_ai_generated\submission\transparency_service;
use local_zsk_ai_generated\submission\submission_integrator;
use local_zsk_ai_generated\submission\submission_form_helper;
use local_zsk_ai_generated\submission\submission_display;

/**
 * Observer callbacks for local_zsk_ai_generated.
 */
class observer {

    /**
     * Remove AI flag when a course is deleted.
     *
     * @param \core\event\course_deleted $event
     * @return void
     */
    public static function course_deleted(\core\event\course_deleted $event): void {
        global $DB;

        $courseid = (int) $event->objectid;
        audit::log_target_deleted($courseid, 0);
        $DB->delete_records('local_zsk_ai_generated', ['courseid' => $courseid]);
        $DB->delete_records('local_zsk_ai_generated_activity', ['courseid' => $courseid]);
        $DB->delete_records(\local_zsk_ai_generated\meta::TABLE, ['courseid' => $courseid]);
        transparency_service::delete_metadata_for_course($courseid);
    }

    /**
     * Remove activity flag when a course module is deleted.
     *
     * @param \core\event\course_module_deleted $event
     * @return void
     */
    public static function course_module_deleted(\core\event\course_module_deleted $event): void {
        global $DB;

        $cmid = (int) $event->objectid;
        $courseid = (int) $event->courseid;
        $other = $event->other ?? [];
        $details = [];
        if (!empty($other['name'])) {
            $details['activityname'] = (string) $other['name'];
        }
        if (!empty($other['modulename'])) {
            $details['modulename'] = (string) $other['modulename'];
        }
        audit::log_target_deleted($courseid, $cmid, $details ?: null);
        $DB->delete_records('local_zsk_ai_generated_activity', ['cmid' => $cmid]);
        $DB->delete_records(\local_zsk_ai_generated\meta::TABLE, ['cmid' => $cmid]);

        $context = \context_module::instance($cmid, IGNORE_MISSING);
        if ($context) {
            transparency_service::delete_metadata_for_cmid((int) $context->id, $cmid);
        }
    }

    /**
     * @param \mod_forum\event\post_created $event
     * @return void
     */
    public static function forum_post_created(\mod_forum\event\post_created $event): void {
        self::save_submission_from_event('forum', $event);
    }

    /**
     * @param \mod_forum\event\discussion_created $event
     * @return void
     */
    public static function forum_discussion_created(\mod_forum\event\discussion_created $event): void {
        global $DB;

        if (!transparency_service::is_feature_enabled()) {
            return;
        }

        if (!self::submission_fields_in_request()) {
            return;
        }

        $context = $event->get_context();
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        $firstpost = (int) $DB->get_field('forum_discussions', 'firstpost', ['id' => (int) $event->objectid]);
        if ($firstpost <= 0) {
            return;
        }

        $cmid = (int) $context->instanceid;
        $customdata = self::build_submission_customdata('forum', $cmid, $firstpost);
        submission_integrator::save_item(
            'forum',
            $firstpost,
            (int) $event->userid,
            $customdata,
            submission_form_helper::get_request_submission_data()
        );
    }

    /**
     * Queue submission transparency display on activity pages (fallback when footer hooks are unavailable).
     *
     * @param \core\event\course_module_viewed $event
     * @return void
     */
    public static function course_module_viewed(\core\event\course_module_viewed $event): void {
        if (!transparency_service::is_feature_enabled()) {
            return;
        }

        $modname = (string) ($event->other['modulename'] ?? '');
        if (!submission_integrator::is_supported_modname($modname)) {
            return;
        }

        submission_display::queue_for_current_page();
    }

    /**
     * @param \mod_forum\event\post_updated $event
     * @return void
     */
    public static function forum_post_updated(\mod_forum\event\post_updated $event): void {
        self::save_submission_from_event('forum', $event);
    }

    /**
     * @param \mod_forum\event\post_deleted $event
     * @return void
     */
    public static function forum_post_deleted(\mod_forum\event\post_deleted $event): void {
        self::delete_submission_from_event('forum', $event);
    }

    /**
     * @param \mod_glossary\event\entry_created $event
     * @return void
     */
    public static function glossary_entry_created(\mod_glossary\event\entry_created $event): void {
        self::save_submission_from_event('glossary', $event);
    }

    /**
     * @param \mod_glossary\event\entry_updated $event
     * @return void
     */
    public static function glossary_entry_updated(\mod_glossary\event\entry_updated $event): void {
        self::save_submission_from_event('glossary', $event);
    }

    /**
     * @param \mod_glossary\event\entry_deleted $event
     * @return void
     */
    public static function glossary_entry_deleted(\mod_glossary\event\entry_deleted $event): void {
        self::delete_submission_from_event('glossary', $event);
    }

    /**
     * @param \mod_wiki\event\page_updated $event
     * @return void
     */
    public static function wiki_page_updated(\mod_wiki\event\page_updated $event): void {
        self::save_submission_from_event('wiki', $event);
    }

    /**
     * @param \mod_wiki\event\page_created $event
     * @return void
     */
    public static function wiki_page_created(\mod_wiki\event\page_created $event): void {
        self::save_submission_from_event('wiki', $event);
    }

    /**
     * @param \mod_wiki\event\page_deleted $event
     * @return void
     */
    public static function wiki_page_deleted(\mod_wiki\event\page_deleted $event): void {
        self::delete_submission_from_event('wiki', $event);
    }

    /**
     * @param \mod_workshop\event\submission_created $event
     * @return void
     */
    public static function workshop_submission_created(\mod_workshop\event\submission_created $event): void {
        self::save_submission_from_event('workshop', $event);
    }

    /**
     * @param \mod_workshop\event\submission_updated $event
     * @return void
     */
    public static function workshop_submission_updated(\mod_workshop\event\submission_updated $event): void {
        self::save_submission_from_event('workshop', $event);
    }

    /**
     * @param \mod_workshop\event\submission_deleted $event
     * @return void
     */
    public static function workshop_submission_deleted(\mod_workshop\event\submission_deleted $event): void {
        self::delete_submission_from_event('workshop', $event);
    }

    /**
     * @param \mod_data\event\record_deleted $event
     * @return void
     */
    public static function data_record_deleted(\mod_data\event\record_deleted $event): void {
        self::delete_submission_from_event('data', $event);
    }

    /**
     * @param string $modname
     * @param \core\event\base $event
     * @return void
     */
    protected static function save_submission_from_event(string $modname, \core\event\base $event): void {
        if (!transparency_service::is_feature_enabled()) {
            return;
        }

        $context = $event->get_context();
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        $cmid = (int) $context->instanceid;
        $itemid = (int) $event->objectid;
        $userid = (int) $event->userid;

        if (!self::submission_fields_in_request()) {
            return;
        }

        $customdata = submission_form_helper::build_customdata_for_mod($modname, $cmid, $itemid);

        submission_integrator::save_item(
            $modname,
            $itemid,
            $userid,
            $customdata,
            submission_form_helper::get_request_submission_data()
        );
    }

    /**
     * @param string $modname
     * @param \core\event\base $event
     * @return void
     */
    protected static function delete_submission_from_event(string $modname, \core\event\base $event): void {
        $context = $event->get_context();
        if ($context->contextlevel !== CONTEXT_MODULE) {
            return;
        }

        submission_integrator::delete_item($modname, (int) $context->id, (int) $event->objectid);
    }

    /**
     * @return bool
     */
    protected static function submission_fields_in_request(): bool {
        return submission_form_helper::submission_fields_in_request();
    }

    /**
     * @param string $modname
     * @param int $cmid
     * @param int $itemid
     * @return array
     */
    protected static function build_submission_customdata(string $modname, int $cmid, int $itemid): array {
        return submission_form_helper::build_customdata_for_mod($modname, $cmid, $itemid);
    }
}
