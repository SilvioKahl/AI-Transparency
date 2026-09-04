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
 * Compliance dashboard data.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated\report;

defined('MOODLE_INTERNAL') || die();

use local_zsk_ai_generated\meta;

/**
 * Aggregates flagged courses and activities for the compliance dashboard.
 */
class compliance {

    /**
     * @return \stdClass
     */
    public static function get_summary(): \stdClass {
        global $DB;

        $courses = (int) $DB->count_records('local_zsk_ai_generated', ['aigenerated' => 1]);
        $activities = (int) $DB->count_records('local_zsk_ai_generated_activity', ['aigenerated' => 1]);
        $coursemeta = (int) $DB->count_records(meta::TABLE, ['cmid' => 0]);
        $activitymeta = (int) $DB->count_records_select(meta::TABLE, 'cmid > 0');
        $recentaudit = (int) $DB->count_records_select(
            \local_zsk_ai_generated\audit::TABLE,
            'timecreated >= :since',
            ['since' => time() - (30 * DAYSECS)]
        );

        return (object) [
            'courses' => $courses,
            'activities' => $activities,
            'coursemeta' => $coursemeta,
            'activitymeta' => $activitymeta,
            'recentaudit' => $recentaudit,
            'totalmarkings' => $courses + $activities,
        ];
    }

    /**
     * @param object $filters
     * @param int $page
     * @param int $perpage
     * @return array{records: \stdClass[], total: int}
     */
    public static function search_items(object $filters, int $page = 0, int $perpage = 50): array {
        global $DB;

        $items = self::load_all_items($filters);
        $total = count($items);
        if ($perpage <= 0) {
            return [
                'records' => $items,
                'total' => $total,
            ];
        }
        $records = array_slice($items, $page * $perpage, $perpage);

        return [
            'records' => $records,
            'total' => $total,
        ];
    }

    /**
     * @param object $filters
     * @return \stdClass[]
     */
    protected static function load_all_items(object $filters): array {
        global $DB;

        $items = [];
        $search = trim((string) ($filters->search ?? ''));
        $type = (string) ($filters->targettype ?? 'all');
        $courseid = (int) ($filters->courseid ?? 0);

        if ($type === 'all' || $type === 'course') {
            $coursesql = 'c.aigenerated = 1';
            $params = [];
            if ($courseid > 0) {
                $coursesql .= ' AND c.courseid = :courseid';
                $params['courseid'] = $courseid;
            }

            $sql = "SELECT c.courseid, c.timemodified AS flagtimemodified,
                           co.fullname AS coursename, co.shortname AS courseshortname,
                           m.ailevel, m.aitool, m.aitoolother, m.humanreviewer, m.disclaimer,
                           m.aicreated, m.timemodified AS metatimemodified
                      FROM {local_zsk_ai_generated} c
                      JOIN {course} co ON co.id = c.courseid
                 LEFT JOIN {" . meta::TABLE . "} m ON m.courseid = c.courseid AND m.cmid = 0
                     WHERE {$coursesql}
                  ORDER BY co.fullname ASC";

            $courses = $DB->get_records_sql($sql, $params);
            foreach ($courses as $course) {
                if ($search !== '' && !self::matches_search($course->coursename, $course->courseshortname, '', $search)) {
                    continue;
                }

                $items[] = self::build_item(
                    'course',
                    (int) $course->courseid,
                    0,
                    $course->coursename,
                    '',
                    $course
                );
            }
        }

        if ($type === 'all' || $type === 'activity') {
            $activitysql = 'a.aigenerated = 1';
            $params = [];
            if ($courseid > 0) {
                $activitysql .= ' AND a.courseid = :courseid';
                $params['courseid'] = $courseid;
            }

            $sql = "SELECT a.courseid, a.cmid, a.timemodified AS flagtimemodified,
                           co.fullname AS coursename, co.shortname AS courseshortname,
                           mo.name AS modname,
                           meta.ailevel, meta.aitool, meta.aitoolother, meta.humanreviewer, meta.disclaimer,
                           meta.aicreated, meta.timemodified AS metatimemodified
                      FROM {local_zsk_ai_generated_activity} a
                      JOIN {course} co ON co.id = a.courseid
                      JOIN {course_modules} cm ON cm.id = a.cmid
                      JOIN {modules} mo ON mo.id = cm.module
                 LEFT JOIN {" . meta::TABLE . "} meta ON meta.cmid = a.cmid
                     WHERE {$activitysql}
                  ORDER BY co.fullname ASC, a.cmid ASC";

            $activities = $DB->get_records_sql($sql, $params);
            foreach ($activities as $activity) {
                $cm = get_coursemodule_from_id(false, (int) $activity->cmid, 0, false, IGNORE_MISSING);
                $activityname = $cm ? $cm->name : get_string('dashboard_unknown_activity', 'local_zsk_ai_generated');
                $modlabel = $cm ? get_string('modulename', $cm->modname) : (string) $activity->modname;

                if ($search !== '' && !self::matches_search(
                    $activity->coursename,
                    $activity->courseshortname,
                    $activityname,
                    $search
                )) {
                    continue;
                }

                $items[] = self::build_item(
                    'activity',
                    (int) $activity->courseid,
                    (int) $activity->cmid,
                    $activity->coursename,
                    $activityname,
                    $activity,
                    $modlabel
                );
            }
        }

        return $items;
    }

    /**
     * @param string $coursename
     * @param string $shortname
     * @param string $activityname
     * @param string $search
     * @return bool
     */
    protected static function matches_search(
        string $coursename,
        string $shortname,
        string $activityname,
        string $search
    ): bool {
        $needle = core_text::strtolower($search);
        $haystacks = [
            core_text::strtolower(format_string($coursename)),
            core_text::strtolower($shortname),
            core_text::strtolower($activityname),
        ];

        foreach ($haystacks as $haystack) {
            if ($haystack !== '' && strpos($haystack, $needle) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param string $type
     * @param int $courseid
     * @param int $cmid
     * @param string $coursename
     * @param string $activityname
     * @param \stdClass $row
     * @param string $modlabel
     * @return \stdClass
     */
    protected static function build_item(
        string $type,
        int $courseid,
        int $cmid,
        string $coursename,
        string $activityname,
        \stdClass $row,
        string $modlabel = ''
    ): \stdClass {
        $meta = (object) [
            'ailevel' => $row->ailevel ?? '',
            'aitool' => $row->aitool ?? '',
            'aitoolother' => $row->aitoolother ?? '',
            'humanreviewer' => (int) ($row->humanreviewer ?? 0),
            'disclaimer' => $row->disclaimer ?? meta::DISCLAIMER_NONE,
            'aicreated' => (int) ($row->aicreated ?? 0),
        ];

        $reviewername = '';
        if (!empty($meta->humanreviewer)) {
            $user = \core_user::get_user($meta->humanreviewer);
            if ($user) {
                $reviewername = fullname($user);
            }
        }

        return (object) [
            'targettype' => $type,
            'courseid' => $courseid,
            'cmid' => $cmid,
            'coursename' => format_string($coursename),
            'activityname' => $activityname,
            'modlabel' => $modlabel,
            'ailevel' => $meta->ailevel,
            'ailevellabel' => self::format_level_label($meta->ailevel),
            'toollabel' => self::format_tool_label($meta),
            'reviewername' => $reviewername,
            'disclaimerlabel' => self::format_disclaimer_label($meta->disclaimer),
            'aicreated' => $meta->aicreated,
            'flagtimemodified' => (int) ($row->flagtimemodified ?? 0),
            'metatimemodified' => (int) ($row->metatimemodified ?? 0),
            'metasummary' => meta::format_details_text($meta),
            'courseurl' => (new \moodle_url('/course/view.php', ['id' => $courseid]))->out(false),
            'settingsurl' => $type === 'course'
                ? (new \moodle_url('/course/edit.php', ['id' => $courseid]))->out(false)
                : (new \moodle_url('/course/modedit.php', ['update' => $cmid]))->out(false),
            'activityurl' => ($cmid > 0 && !empty($row->modname))
                ? (new \moodle_url('/mod/' . $row->modname . '/view.php', ['id' => $cmid]))->out(false)
                : '',
            'modname' => (string) ($row->modname ?? ''),
        ];
    }

    /**
     * @param string $level
     * @return string
     */
    protected static function format_level_label(string $level): string {
        $options = meta::get_level_options();
        if ($level === '' || !isset($options[$level])) {
            return '';
        }

        return get_string($options[$level], 'local_zsk_ai_generated');
    }

    /**
     * @param \stdClass $meta
     * @return string
     */
    protected static function format_tool_label(\stdClass $meta): string {
        if (empty($meta->aitool)) {
            return '';
        }

        $options = meta::get_tool_options();
        if (!isset($options[$meta->aitool])) {
            return '';
        }

        $label = get_string($options[$meta->aitool], 'local_zsk_ai_generated');
        if ($meta->aitool === meta::TOOL_OTHER && !empty($meta->aitoolother)) {
            $label .= ' (' . $meta->aitoolother . ')';
        }

        return $label;
    }

    /**
     * @param string $disclaimer
     * @return string
     */
    protected static function format_disclaimer_label(string $disclaimer): string {
        if ($disclaimer === '' || $disclaimer === meta::DISCLAIMER_NONE) {
            return '';
        }

        $options = meta::get_disclaimer_options();
        if (!isset($options[$disclaimer])) {
            return '';
        }

        return get_string($options[$disclaimer], 'local_zsk_ai_generated');
    }
}
