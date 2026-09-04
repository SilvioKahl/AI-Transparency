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
 * Detects whether an activity exposes a meaningful Moodle view page.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated;

defined('MOODLE_INTERNAL') || die();

/**
 * Activity view behaviour helpers.
 */
class activity_view {

    public const DISPLAY_MODE_OFF = 'off';
    public const DISPLAY_MODE_NO_VIEW = 'no_view';
    public const DISPLAY_MODE_ALWAYS = 'always';

    /**
     * @return string
     */
    public static function get_course_meta_display_mode(): string {
        $value = get_config('local_zsk_ai_generated', 'meta_course_activity_display');
        if ($value === false || $value === null || $value === '') {
            return self::DISPLAY_MODE_NO_VIEW;
        }

        $value = (string) $value;
        $valid = [
            self::DISPLAY_MODE_OFF,
            self::DISPLAY_MODE_NO_VIEW,
            self::DISPLAY_MODE_ALWAYS,
        ];

        if (!in_array($value, $valid, true)) {
            return self::DISPLAY_MODE_NO_VIEW;
        }

        return $value;
    }

    /**
     * Whether activity metadata should appear on the course page for a flagged activity.
     *
     * @param int $cmid
     * @param int $courseid
     * @return bool
     */
    public static function should_show_course_activity_meta(int $cmid, int $courseid): bool {
        if ($cmid <= 0 || $courseid <= 0 || !local_zsk_ai_generated_is_enabled()) {
            return false;
        }

        if (local_zsk_ai_generated_is_course_flagged($courseid)) {
            return false;
        }

        if (!local_zsk_ai_generated_is_cm_flagged($cmid)) {
            return false;
        }

        $mode = self::get_course_meta_display_mode();
        if ($mode === self::DISPLAY_MODE_OFF) {
            return false;
        }

        if ($mode === self::DISPLAY_MODE_ALWAYS) {
            return true;
        }

        return self::cm_skips_activity_view($cmid);
    }

    /**
     * Whether clicking the activity typically bypasses a Moodle content page.
     *
     * @param int $cmid
     * @return bool
     */
    public static function cm_skips_activity_view(int $cmid): bool {
        global $CFG, $DB;

        $cm = get_coursemodule_from_id(null, $cmid, 0, false, IGNORE_MISSING);
        if (!$cm) {
            return false;
        }

        switch ($cm->modname) {
            case 'resource':
                require_once($CFG->dirroot . '/lib/resourcelib.php');
                require_once($CFG->dirroot . '/mod/resource/lib.php');
                $resource = $DB->get_record('resource', ['id' => $cm->instance], 'display', IGNORE_MISSING);
                if (!$resource) {
                    return false;
                }

                $display = (int) $resource->display;
                return in_array($display, [
                    \RESOURCELIB_DISPLAY_DOWNLOAD,
                    \RESOURCELIB_DISPLAY_OPEN,
                ], true);

            case 'url':
                require_once($CFG->dirroot . '/mod/url/lib.php');
                $url = $DB->get_record('url', ['id' => $cm->instance], 'display', IGNORE_MISSING);
                if (!$url) {
                    return false;
                }

                $display = (int) $url->display;
                return in_array($display, [
                    \URL_DISPLAY_OPEN,
                    \URL_DISPLAY_NEW,
                ], true);

            default:
                return false;
        }
    }
}
