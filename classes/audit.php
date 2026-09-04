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
 * Audit log for AI labelling changes.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated;

defined('MOODLE_INTERNAL') || die();

/**
 * Writes and reads compliance audit log entries.
 */
class audit {

    public const TABLE = 'local_zsk_ai_generated_audit';

    public const ACTION_FLAG_SET = 'flag_set';
    public const ACTION_FLAG_CLEARED = 'flag_cleared';
    public const ACTION_META_SAVED = 'meta_saved';
    public const ACTION_META_CLEARED = 'meta_cleared';
    public const ACTION_TARGET_DELETED = 'target_deleted';
    public const ACTION_SUBMISSION_SAVED = 'submission_saved';

    /**
     * @return bool
     */
    public static function is_enabled(): bool {
        $value = get_config('local_zsk_ai_generated', 'audit_log_enabled');
        if ($value === false || $value === null || $value === '') {
            return true;
        }

        return ((string) $value === '1');
    }

    /**
     * @return string[]
     */
    public static function get_action_options(): array {
        return [
            self::ACTION_FLAG_SET => 'audit_action_flag_set',
            self::ACTION_FLAG_CLEARED => 'audit_action_flag_cleared',
            self::ACTION_META_SAVED => 'audit_action_meta_saved',
            self::ACTION_META_CLEARED => 'audit_action_meta_cleared',
            self::ACTION_TARGET_DELETED => 'audit_action_target_deleted',
            self::ACTION_SUBMISSION_SAVED => 'audit_action_submission_saved',
        ];
    }

    /**
     * @param int $courseid
     * @param int $cmid
     * @param bool $wasflagged
     * @param bool $isflagged
     * @return void
     */
    public static function log_flag_change(int $courseid, int $cmid, bool $wasflagged, bool $isflagged): void {
        if ($courseid <= 0 || $wasflagged === $isflagged) {
            return;
        }

        self::write($courseid, $cmid, $isflagged ? self::ACTION_FLAG_SET : self::ACTION_FLAG_CLEARED);
    }

    /**
     * @param int $courseid
     * @param int $cmid
     * @param \stdClass|null $before
     * @param \stdClass|null $after
     * @return void
     */
    public static function log_meta_change(int $courseid, int $cmid, ?\stdClass $before, ?\stdClass $after): void {
        if ($courseid <= 0) {
            return;
        }

        $beforesnap = self::encode_meta_snapshot($before);
        $aftersnap = self::encode_meta_snapshot($after);

        if ($beforesnap === $aftersnap) {
            return;
        }

        if ($aftersnap === null) {
            self::write($courseid, $cmid, self::ACTION_META_CLEARED, [
                'before' => $beforesnap,
            ]);
            return;
        }

        self::write($courseid, $cmid, self::ACTION_META_SAVED, [
            'before' => $beforesnap,
            'after' => $aftersnap,
        ]);
    }

    /**
     * @param int $courseid
     * @param int $cmid
     * @return void
     */
    public static function log_target_deleted(int $courseid, int $cmid, ?array $details = null): void {
        if ($courseid <= 0) {
            return;
        }

        self::write($courseid, $cmid, self::ACTION_TARGET_DELETED, $details);
    }

    /**
     * Log a student submission transparency save (forum post, glossary entry, etc.).
     *
     * @param int $contextid
     * @param string $component
     * @param int $itemid
     * @param int $owneruserid
     * @param object $record Saved metadata record.
     * @return void
     */
    public static function log_submission_save(
        int $contextid,
        string $component,
        int $itemid,
        int $owneruserid,
        object $record
    ): void {
        $target = self::resolve_context_target($contextid);
        if ($target === null) {
            return;
        }

        $details = [
            'component' => $component,
            'itemid' => $itemid,
            'owneruserid' => $owneruserid,
            'aiused' => (int) ($record->aiused ?? 0),
            'tool' => (string) ($record->tool ?? ''),
            'usagetypes' => (string) ($record->usagetypes ?? ''),
        ];
        $itemlabel = self::resolve_submission_item_label($component, $itemid);
        if ($itemlabel !== '') {
            $details['itemlabel'] = $itemlabel;
        }

        self::write($target['courseid'], $target['cmid'], self::ACTION_SUBMISSION_SAVED, $details);
    }

    /**
     * @param string $component
     * @param int $itemid
     * @return string
     */
    protected static function resolve_submission_item_label(string $component, int $itemid): string {
        global $DB;

        if ($itemid <= 0) {
            return '';
        }

        switch ($component) {
            case \local_zsk_ai_generated\submission\transparency_service::COMPONENT_GLOSSARY:
                $entry = $DB->get_record('glossary_entries', ['id' => $itemid], 'concept', IGNORE_MISSING);
                return $entry ? format_string($entry->concept) : '';
            case \local_zsk_ai_generated\submission\transparency_service::COMPONENT_FORUM:
                $post = $DB->get_record('forum_posts', ['id' => $itemid], 'subject', IGNORE_MISSING);
                return $post && trim((string) $post->subject) !== '' ? format_string($post->subject) : '';
            case \local_zsk_ai_generated\submission\transparency_service::COMPONENT_WIKI:
                $page = $DB->get_record('wiki_pages', ['id' => $itemid], 'title', IGNORE_MISSING);
                return $page ? format_string($page->title) : '';
            default:
                return '';
        }
    }

    /**
     * @param int $contextid
     * @return array{courseid: int, cmid: int}|null
     */
    public static function resolve_context_target(int $contextid): ?array {
        $context = \context::instance_by_id($contextid, IGNORE_MISSING);
        if (!$context || $context->contextlevel !== CONTEXT_MODULE) {
            return null;
        }

        $cm = get_coursemodule_from_id(false, (int) $context->instanceid, 0, false, IGNORE_MISSING);
        if (!$cm) {
            return null;
        }

        return [
            'courseid' => (int) $cm->course,
            'cmid' => (int) $cm->id,
        ];
    }

    /**
     * @param int $courseid
     * @param int $cmid
     * @param string $action
     * @param array|null $details
     * @return void
     */
    protected static function write(int $courseid, int $cmid, string $action, ?array $details = null): void {
        global $DB, $USER;

        if (!self::is_enabled()) {
            return;
        }

        if (!array_key_exists($action, self::get_action_options())) {
            return;
        }

        $details = self::enrich_details($courseid, $cmid, $details);

        $record = (object) [
            'courseid' => $courseid,
            'cmid' => max(0, $cmid),
            'action' => $action,
            'userid' => (int) $USER->id,
            'timecreated' => time(),
            'details' => $details === null ? null : json_encode($details, JSON_UNESCAPED_UNICODE),
        ];

        $DB->insert_record(self::TABLE, $record);
    }

    /**
     * Store activity name/modname at write time so deleted activities stay readable.
     *
     * @param int $courseid
     * @param int $cmid
     * @param array|null $details
     * @return array|null
     */
    protected static function enrich_details(int $courseid, int $cmid, ?array $details): ?array {
        if ($cmid <= 0) {
            return $details;
        }

        $details = is_array($details) ? $details : [];
        if (!empty($details['activityname'])) {
            return $details;
        }

        $cm = get_coursemodule_from_id(false, $cmid, $courseid, false, IGNORE_MISSING);
        if ($cm) {
            $details['activityname'] = format_string($cm->name, true, ['context' => \context_module::instance($cmid)]);
            $details['modulename'] = (string) $cm->modname;
        }

        return $details;
    }

    /**
     * Resolve a human-readable activity label from audit details or live cm record.
     *
     * @param \stdClass $entry
     * @return string
     */
    public static function format_activity_name(\stdClass $entry): string {
        $details = self::decode_details($entry->details ?? null);
        if (is_array($details) && !empty($details['activityname'])) {
            $name = (string) $details['activityname'];
            if (!empty($details['modulename'])) {
                $modplugin = 'mod_' . $details['modulename'];
                if (get_string_manager()->string_exists('modulename', $modplugin)) {
                    $name .= ' (' . get_string('modulename', $modplugin) . ')';
                }
            }
            return $name;
        }

        if ((int) $entry->cmid <= 0) {
            return '';
        }

        $cm = get_coursemodule_from_id(false, (int) $entry->cmid, (int) $entry->courseid, false, IGNORE_MISSING);
        if ($cm) {
            return format_string($cm->name);
        }

        return get_string('dashboard_unknown_activity', 'local_zsk_ai_generated');
    }

    /**
     * @param \stdClass|null $record
     * @return array|null
     */
    public static function encode_meta_snapshot(?\stdClass $record): ?array {
        if (!$record) {
            return null;
        }

        return [
            'ailevel' => (string) ($record->ailevel ?? ''),
            'aitool' => (string) ($record->aitool ?? ''),
            'aitoolother' => (string) ($record->aitoolother ?? ''),
            'humanreviewer' => (int) ($record->humanreviewer ?? 0),
            'disclaimer' => (string) ($record->disclaimer ?? meta::DISCLAIMER_NONE),
            'aicreated' => (int) ($record->aicreated ?? 0),
        ];
    }

    /**
     * @param string|null $json
     * @return array|null
     */
    public static function decode_details(?string $json): ?array {
        if ($json === null || $json === '') {
            return null;
        }

        $data = json_decode($json, true);
        return is_array($data) ? $data : null;
    }

    /**
     * @param \stdClass $entry
     * @return string
     */
    public static function format_details_summary(\stdClass $entry): string {
        $details = self::decode_details($entry->details ?? null);
        if ($details === null) {
            return '';
        }

        if ($entry->action === self::ACTION_META_SAVED || $entry->action === self::ACTION_META_CLEARED) {
            return self::format_meta_diff_summary($details);
        }

        if ($entry->action === self::ACTION_SUBMISSION_SAVED) {
            return self::format_submission_summary($details);
        }

        if ($entry->action === self::ACTION_TARGET_DELETED && !empty($details['activityname'])) {
            return get_string('audit_deleted_activity', 'local_zsk_ai_generated', (object) [
                'name' => (string) $details['activityname'],
            ]);
        }

        return '';
    }

    /**
     * @param array $details
     * @return string
     */
    protected static function format_submission_summary(array $details): string {
        $parts = [];

        if (!empty($details['itemlabel'])) {
            $parts[] = get_string('audit_submission_itemlabel', 'local_zsk_ai_generated', (object) [
                'label' => (string) $details['itemlabel'],
            ]);
        } else if (!empty($details['itemid'])) {
            $parts[] = get_string('audit_submission_itemid', 'local_zsk_ai_generated', (object) [
                'id' => (int) $details['itemid'],
            ]);
        }

        $aiused = !empty($details['aiused']);
        $parts[] = get_string('submission_display_used', 'local_zsk_ai_generated') . ' '
            . get_string($aiused ? 'submission_ai_used_yes' : 'submission_ai_used_no', 'local_zsk_ai_generated');

        if ($aiused && !empty($details['tool'])) {
            $parts[] = get_string('submission_display_tool', 'local_zsk_ai_generated') . ' ' . s($details['tool']);
        }

        if (!empty($details['owneruserid'])) {
            $owner = \core_user::get_user((int) $details['owneruserid'], '*', IGNORE_MISSING);
            if ($owner) {
                $parts[] = get_string('audit_submission_owner', 'local_zsk_ai_generated', (object) [
                    'name' => fullname($owner),
                ]);
            }
        }

        return implode('; ', $parts);
    }

    /**
     * @param array $details
     * @return string
     */
    protected static function format_meta_diff_summary(array $details): string {
        $parts = [];
        $after = $details['after'] ?? null;
        $before = $details['before'] ?? null;
        $snapshot = is_array($after) ? $after : (is_array($before) ? $before : null);

        if ($snapshot === null) {
            return '';
        }

        if (!empty($snapshot['ailevel'])) {
            $options = meta::get_level_options();
            if (isset($options[$snapshot['ailevel']])) {
                $parts[] = get_string('meta_level', 'local_zsk_ai_generated') . ': '
                    . get_string($options[$snapshot['ailevel']], 'local_zsk_ai_generated');
            }
        }

        if (!empty($snapshot['aitool'])) {
            $options = meta::get_tool_options();
            $label = $options[$snapshot['aitool']] ?? '';
            if ($label !== '') {
                $text = get_string('meta_tool', 'local_zsk_ai_generated') . ': '
                    . get_string($label, 'local_zsk_ai_generated');
                if ($snapshot['aitool'] === meta::TOOL_OTHER && !empty($snapshot['aitoolother'])) {
                    $text .= ' (' . $snapshot['aitoolother'] . ')';
                }
                $parts[] = $text;
            }
        }

        if (!empty($snapshot['humanreviewer'])) {
            $user = \core_user::get_user((int) $snapshot['humanreviewer']);
            if ($user) {
                $parts[] = get_string('meta_reviewer', 'local_zsk_ai_generated') . ': ' . fullname($user);
            }
        }

        if (!empty($snapshot['disclaimer']) && $snapshot['disclaimer'] !== meta::DISCLAIMER_NONE) {
            $options = meta::get_disclaimer_options();
            if (isset($options[$snapshot['disclaimer']])) {
                $parts[] = get_string('meta_disclaimer', 'local_zsk_ai_generated') . ': '
                    . get_string($options[$snapshot['disclaimer']], 'local_zsk_ai_generated');
            }
        }

        if (!empty($snapshot['aicreated'])) {
            $parts[] = get_string('meta_aicreated', 'local_zsk_ai_generated') . ': '
                . userdate((int) $snapshot['aicreated'], get_string('strftimedate', 'langconfig'));
        }

        return implode('; ', $parts);
    }

    /**
     * @param object $filters
     * @param int $page
     * @param int $perpage
     * @return array{records: \stdClass[], total: int}
     */
    public static function search_entries(object $filters, int $page = 0, int $perpage = 50): array {
        global $DB;

        [$wheresql, $params] = self::build_search_sql($filters);

        $sql = "SELECT a.*
                  FROM {" . self::TABLE . "} a
                 WHERE {$wheresql}
              ORDER BY a.timecreated DESC, a.id DESC";

        $total = $DB->count_records_sql("SELECT COUNT(1) FROM {" . self::TABLE . "} a WHERE {$wheresql}", $params);
        if ($perpage <= 0) {
            $records = $DB->get_records_sql($sql, $params);
        } else {
            $records = $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);
        }

        return [
            'records' => array_values($records),
            'total' => (int) $total,
        ];
    }

    /**
     * @param object $filters
     * @return array{0: string, 1: array}
     */
    protected static function build_search_sql(object $filters): array {
        $where = ['1 = 1'];
        $params = [];

        if (!empty($filters->datefrom)) {
            $where[] = 'a.timecreated >= :datefrom';
            $params['datefrom'] = (int) $filters->datefrom;
        }
        if (!empty($filters->dateto)) {
            $where[] = 'a.timecreated <= :dateto';
            $params['dateto'] = (int) $filters->dateto;
        }
        if (!empty($filters->userid)) {
            $where[] = 'a.userid = :userid';
            $params['userid'] = (int) $filters->userid;
        }
        if (!empty($filters->courseid)) {
            $where[] = 'a.courseid = :courseid';
            $params['courseid'] = (int) $filters->courseid;
        }
        if (!empty($filters->action) && array_key_exists($filters->action, self::get_action_options())) {
            $where[] = 'a.action = :action';
            $params['action'] = (string) $filters->action;
        }
        if (!empty($filters->targettype)) {
            if ($filters->targettype === 'course') {
                $where[] = 'a.cmid = 0';
            } else if ($filters->targettype === 'activity') {
                $where[] = 'a.cmid > 0';
            }
        }

        return [implode(' AND ', $where), $params];
    }
}
