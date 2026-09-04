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
 * Course restore for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Restore plugin class for course AI flags, metadata and submission config.
 */
class restore_local_zsk_ai_generated_plugin extends restore_local_plugin {

    /**
     * Define course plugin structure paths.
     *
     * @return restore_path_element[]
     */
    protected function define_course_plugin_structure() {
        $base = '/' . $this->get_recommended_name();

        return [
            new restore_path_element('course_flag', $base . '/course_flag'),
            new restore_path_element('activity', $base . '/activities/activity'),
            new restore_path_element('meta', $base . '/metas/meta'),
            new restore_path_element('submission_item_meta', $base . '/zsk_ai_submission/submission_item_metas/submission_item_meta'),
            new restore_path_element('submission_cm_config', $base . '/zsk_ai_submission/submission_cm_configs/submission_cm_config'),
        ];
    }

    /**
     * Restore course-level AI flag.
     *
     * @param array $data
     * @return void
     */
    public function process_course_flag($data) {
        global $DB;

        $data = (object) $data;
        $data->courseid = $this->task->get_courseid();
        unset($data->id);

        $existing = $DB->get_record('local_zsk_ai_generated', ['courseid' => $data->courseid], 'id', IGNORE_MISSING);
        if ($existing) {
            $data->id = $existing->id;
            $DB->update_record('local_zsk_ai_generated', $data);
            return;
        }

        $DB->insert_record('local_zsk_ai_generated', $data);
    }

    /**
     * Restore activity-level AI flag.
     *
     * @param array $data
     * @return void
     */
    public function process_activity($data) {
        global $DB;

        $data = (object) $data;
        $newcmid = $this->get_mappingid('course_module', $data->cmid);
        if (!$newcmid) {
            return;
        }

        $data->cmid = $newcmid;
        $data->courseid = $this->task->get_courseid();
        unset($data->id);

        $existing = $DB->get_record('local_zsk_ai_generated_activity', ['cmid' => $data->cmid], 'id', IGNORE_MISSING);
        if ($existing) {
            $data->id = $existing->id;
            $DB->update_record('local_zsk_ai_generated_activity', $data);
            return;
        }

        $DB->insert_record('local_zsk_ai_generated_activity', $data);
    }

    /**
     * Restore transparency metadata.
     *
     * @param array $data
     * @return void
     */
    public function process_meta($data) {
        global $DB;

        $data = (object) $data;
        $data->courseid = $this->task->get_courseid();

        if (!empty($data->cmid)) {
            $newcmid = $this->get_mappingid('course_module', $data->cmid);
            if (!$newcmid) {
                return;
            }
            $data->cmid = $newcmid;
        } else {
            $data->cmid = 0;
        }

        $data->humanreviewer = $this->map_user_id((int) $data->humanreviewer);
        $data->usermodified = $this->map_user_id((int) $data->usermodified);
        unset($data->id);

        $existing = $DB->get_record('local_zsk_ai_generated_meta', [
            'courseid' => $data->courseid,
            'cmid' => $data->cmid,
        ], 'id', IGNORE_MISSING);

        if ($existing) {
            $data->id = $existing->id;
            $DB->update_record('local_zsk_ai_generated_meta', $data);
            return;
        }

        $DB->insert_record('local_zsk_ai_generated_meta', $data);
    }

    /**
     * Restore submission transparency metadata.
     *
     * @param array $data
     * @return void
     */
    public function process_submission_item_meta($data) {
        global $DB;

        $data = (object) $data;
        $newcontextid = $this->get_mappingid('context', $data->contextid);
        if (!$newcontextid) {
            return;
        }

        $data->contextid = $newcontextid;
        $data->userid = $this->map_user_id((int) $data->userid);
        unset($data->id);

        $existing = $DB->get_record('local_zsk_ai_generated_item_meta', [
            'contextid' => $data->contextid,
            'component' => $data->component,
            'itemid' => $data->itemid,
            'userid' => $data->userid,
        ], 'id', IGNORE_MISSING);

        if ($existing) {
            $data->id = $existing->id;
            $DB->update_record('local_zsk_ai_generated_item_meta', $data);
            return;
        }

        $DB->insert_record('local_zsk_ai_generated_item_meta', $data);
    }

    /**
     * Restore per-activity submission mode config.
     *
     * @param array $data
     * @return void
     */
    public function process_submission_cm_config($data) {
        global $DB;

        $data = (object) $data;
        $newcmid = $this->get_mappingid('course_module', $data->cmid);
        if (!$newcmid) {
            return;
        }

        $data->cmid = $newcmid;
        $data->courseid = $this->task->get_courseid();
        unset($data->id);

        $existing = $DB->get_record('local_zsk_ai_generated_cm_config', ['cmid' => $data->cmid], 'id', IGNORE_MISSING);
        if ($existing) {
            $data->id = $existing->id;
            $DB->update_record('local_zsk_ai_generated_cm_config', $data);
            return;
        }

        $DB->insert_record('local_zsk_ai_generated_cm_config', $data);
    }

    /**
     * Map backup user id to restored user id.
     *
     * @param int $userid
     * @return int
     */
    protected function map_user_id(int $userid): int {
        if ($userid <= 0) {
            return 0;
        }

        $mapped = $this->get_mappingid('user', $userid);
        return $mapped ? (int) $mapped : 0;
    }
}
