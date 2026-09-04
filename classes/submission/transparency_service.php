<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_zsk_ai_generated\submission;

defined('MOODLE_INTERNAL') || die();

/**
 * Generic API for AI transparency metadata on student submissions and other items.
 */
class transparency_service {

    public const TABLE = 'local_zsk_ai_generated_item_meta';

    /** @var array<string, true> Dedup saves within one HTTP request. */
    private static $savedinrequest = [];

    public const COMPONENT_ASSIGN = 'mod_assign';
    public const COMPONENT_FORUM = 'mod_forum';
    public const COMPONENT_GLOSSARY = 'mod_glossary';
    public const COMPONENT_WIKI = 'mod_wiki';
    public const COMPONENT_DATA = 'mod_data';
    public const COMPONENT_WORKSHOP = 'mod_workshop';

    public const FIELD_AI_USED = 'zsk_ai_generated_submission_ai_used';
    public const FIELD_USAGE_TYPES = 'zsk_ai_generated_submission_usage_types';
    public const FIELD_TOOL = 'zsk_ai_generated_submission_tool';
    public const FIELD_DESCRIPTION = 'zsk_ai_generated_submission_description';

    /**
     * Whether the local plugin is enabled site-wide (no lib.php dependency).
     *
     * @return bool
     */
    public static function is_plugin_enabled(): bool {
        $value = get_config('local_zsk_ai_generated', 'enabled');
        if ($value === false || $value === null || $value === '') {
            return true;
        }

        return ((string) $value === '1');
    }

    /**
     * Whether submission transparency is enabled site-wide.
     *
     * @return bool
     */
    public static function is_feature_enabled(): bool {
        if (!self::is_plugin_enabled()) {
            return false;
        }

        $value = get_config('local_zsk_ai_generated', 'submission_transparency_enabled');
        if ($value === false || $value === null || $value === '') {
            return true;
        }

        return ((string) $value === '1');
    }

    /**
     * @param int $contextid
     * @param string $component
     * @param int $itemid
     * @param int|null $userid
     * @return object|null
     */
    public static function get_submission_metadata(
        int $contextid,
        string $component,
        int $itemid,
        ?int $userid = null
    ): ?object {
        global $DB, $USER;

        if ($contextid <= 0 || $itemid <= 0 || $component === '') {
            return null;
        }

        $params = [
            'contextid' => $contextid,
            'component' => $component,
            'itemid' => $itemid,
        ];

        if ($userid !== null) {
            if (!self::can_view_metadata($contextid, $userid)) {
                return null;
            }
            $params['userid'] = $userid;
        } else if (!self::can_view_any_metadata($contextid)) {
            $params['userid'] = (int) $USER->id;
        }

        $record = $DB->get_record(self::TABLE, $params, '*', IGNORE_MISSING);
        if (!$record && $userid !== null) {
            $record = self::get_public_submission_metadata_fallback($contextid, $params);
        }
        if (!$record) {
            return null;
        }

        $record->usagetypeslist = usage_types::decode($record->usagetypes ?? null);
        return $record;
    }

    /**
     * Load visible submission metadata for multiple items in one query.
     *
     * @param int $contextid
     * @param string $component
     * @param array<int, int> $itemowners itemid => owner userid
     * @return array<int, object> itemid => metadata
     */
    public static function get_submission_metadata_map(int $contextid, string $component, array $itemowners): array {
        global $DB;

        if ($contextid <= 0 || $component === '' || $itemowners === []) {
            return [];
        }

        $itemids = array_keys($itemowners);
        [$insql, $params] = $DB->get_in_or_equal($itemids, SQL_PARAMS_NAMED, 'zskitem');
        $params['contextid'] = $contextid;
        $params['component'] = $component;

        $records = $DB->get_records_select(
            self::TABLE,
            "contextid = :contextid AND component = :component AND itemid {$insql}",
            $params
        );

        $result = [];
        foreach ($records as $record) {
            $ownerid = (int) ($itemowners[(int) $record->itemid] ?? $record->userid);
            if (!self::can_view_metadata($contextid, $ownerid)) {
                continue;
            }
            $record->usagetypeslist = usage_types::decode($record->usagetypes ?? null);
            $result[(int) $record->itemid] = $record;
        }

        return $result;
    }

    /**
     * @param int $contextid
     * @param string $component
     * @param int $itemid
     * @param int $userid
     * @param stdClass|array $data
     * @return bool
     */
    public static function save_submission_metadata(
        int $contextid,
        string $component,
        int $itemid,
        int $userid,
        $data
    ): bool {
        global $DB;

        if (!self::is_feature_enabled()) {
            return false;
        }

        if ($contextid <= 0 || $itemid <= 0 || $userid <= 0 || $component === '') {
            return false;
        }

        if (!self::can_edit_metadata($contextid, $userid)) {
            return false;
        }

        $dedupkey = self::build_submission_dedup_key($contextid, $component, $itemid, $userid);
        if (isset(self::$savedinrequest[$dedupkey])) {
            return true;
        }

        $data = (object) (is_array($data) ? $data : (array) $data);
        $aiused = !empty($data->{self::FIELD_AI_USED}) ? 1 : 0;
        $usagetypes = usage_types::normalize_list($data->{self::FIELD_USAGE_TYPES} ?? []);
        $tool = '';
        $description = '';

        if ($aiused) {
            $tool = trim(clean_param($data->{self::FIELD_TOOL} ?? '', PARAM_TEXT));
            $description = trim(clean_param($data->{self::FIELD_DESCRIPTION} ?? '', PARAM_TEXT));
        } else {
            $usagetypes = [];
        }

        $now = time();
        $existing = $DB->get_record(self::TABLE, [
            'contextid' => $contextid,
            'component' => $component,
            'itemid' => $itemid,
            'userid' => $userid,
        ], '*', IGNORE_MISSING);

        $record = (object) [
            'contextid' => $contextid,
            'component' => $component,
            'itemid' => $itemid,
            'userid' => $userid,
            'aiused' => $aiused,
            'usagetypes' => usage_types::encode($usagetypes),
            'tool' => $tool,
            'description' => $description,
            'timemodified' => $now,
        ];

        if ($existing && self::submission_records_equal($existing, $record)) {
            self::$savedinrequest[$dedupkey] = true;
            return true;
        }

        if ($existing) {
            $record->id = $existing->id;
            $record->timecreated = $existing->timecreated;
            $DB->update_record(self::TABLE, $record);
        } else {
            $record->timecreated = $now;
            $DB->insert_record(self::TABLE, $record);
        }

        self::$savedinrequest[$dedupkey] = true;

        \local_zsk_ai_generated\audit::log_submission_save(
            $contextid,
            $component,
            $itemid,
            $userid,
            $record
        );

        return true;
    }

    /**
     * @param int $contextid
     * @param string $component
     * @param int $itemid
     * @param int $userid
     * @return string
     */
    protected static function build_submission_dedup_key(
        int $contextid,
        string $component,
        int $itemid,
        int $userid
    ): string {
        return $contextid . ':' . $component . ':' . $itemid . ':' . $userid;
    }

    /**
     * @param \stdClass $existing
     * @param \stdClass $record
     * @return bool
     */
    protected static function submission_records_equal(\stdClass $existing, \stdClass $record): bool {
        return (int) ($existing->aiused ?? 0) === (int) ($record->aiused ?? 0)
            && (string) ($existing->usagetypes ?? '') === (string) ($record->usagetypes ?? '')
            && (string) ($existing->tool ?? '') === (string) ($record->tool ?? '')
            && (string) ($existing->description ?? '') === (string) ($record->description ?? '');
    }

    /**
     * @param int $contextid
     * @param string $component
     * @param int $itemid
     * @param int|null $userid
     * @return void
     */
    public static function delete_submission_metadata(
        int $contextid,
        string $component,
        int $itemid,
        ?int $userid = null
    ): void {
        global $DB;

        $params = [
            'contextid' => $contextid,
            'component' => $component,
            'itemid' => $itemid,
        ];

        if ($userid !== null) {
            $params['userid'] = $userid;
        }

        $DB->delete_records(self::TABLE, $params);
    }

    /**
     * @param int $contextid
     * @param string $component
     * @param int $itemid
     * @param int $owneruserid
     * @param int $mode
     * @param stdClass|array $data
     * @return string|null Error message if invalid.
     */
    public static function validate_submission_metadata(
        int $contextid,
        string $component,
        int $itemid,
        int $owneruserid,
        int $mode,
        $data
    ): ?string {
        if ($mode === activity_mode::DISABLED) {
            return null;
        }

        $data = (object) (is_array($data) ? $data : (array) $data);
        $aiused = !empty($data->{self::FIELD_AI_USED});

        if (!$aiused) {
            return null;
        }

        $usagetypes = usage_types::normalize_list($data->{self::FIELD_USAGE_TYPES} ?? []);
        if ($usagetypes === []) {
            return get_string('submission_error_usage_required', 'local_zsk_ai_generated');
        }

        $tool = trim(clean_param($data->{self::FIELD_TOOL} ?? '', PARAM_TEXT));
        if ($tool === '') {
            return get_string('submission_error_tool_required', 'local_zsk_ai_generated');
        }

        if ($mode === activity_mode::REQUIRED) {
            $description = trim(clean_param($data->{self::FIELD_DESCRIPTION} ?? '', PARAM_TEXT));
            if ($description === '') {
                return get_string('submission_error_description_required', 'local_zsk_ai_generated');
            }
        }

        return null;
    }

    /**
     * @param int $contextid
     * @param int $owneruserid
     * @return bool
     */
    public static function can_view_metadata(int $contextid, int $owneruserid): bool {
        global $USER;

        if (is_siteadmin()) {
            return true;
        }

        if ((int) $USER->id === $owneruserid) {
            return true;
        }

        if (self::can_view_any_metadata($contextid)) {
            return true;
        }

        return self::can_view_published_submission_metadata($contextid);
    }

    /**
     * Enrolled participants may see transparency badges on collaborative activity content.
     *
     * @param int $contextid
     * @return bool
     */
    public static function can_view_published_submission_metadata(int $contextid): bool {
        global $USER;

        if (empty($USER->id) || isguestuser() || !self::is_feature_enabled()) {
            return false;
        }

        $context = \context::instance_by_id($contextid, IGNORE_MISSING);
        if (!$context || $context->contextlevel !== CONTEXT_MODULE) {
            return false;
        }

        $cm = get_coursemodule_from_id(false, $context->instanceid, 0, false, IGNORE_MISSING);
        if (!$cm || !self::is_public_submission_module($cm->modname)) {
            return false;
        }

        $coursecontext = $context->get_course_context(false);

        if (is_enrolled($coursecontext, $USER)) {
            return true;
        }

        if (has_capability('moodle/course:view', $coursecontext, $USER->id)) {
            return true;
        }

        $basecap = 'mod/' . $cm->modname . ':view';
        if (get_capability_info($basecap) && has_capability($basecap, $context, $USER->id)) {
            return true;
        }

        foreach (self::get_participant_view_capabilities($cm->modname) as $cap) {
            if (has_capability($cap, $context, $USER->id)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Load metadata by itemid when userid in the content row differs from the stored metadata userid.
     *
     * @param int $contextid
     * @param array<string, mixed> $params
     * @return object|null
     */
    protected static function get_public_submission_metadata_fallback(int $contextid, array $params): ?object {
        global $DB;

        if (!self::can_view_published_submission_metadata($contextid)) {
            return null;
        }

        $fallback = $params;
        unset($fallback['userid']);

        return $DB->get_record(self::TABLE, $fallback, '*', IGNORE_MISSING) ?: null;
    }

    /**
     * Activity modules where submissions are visible to enrolled participants.
     *
     * @param string $modname
     * @return bool
     */
    public static function is_public_submission_module(string $modname): bool {
        return in_array($modname, ['forum', 'glossary', 'wiki', 'data'], true);
    }

    /**
     * @param string $modname
     * @return string[]
     */
    public static function get_participant_view_capabilities(string $modname): array {
        $map = [
            'forum' => ['mod/forum:viewdiscussion', 'mod/forum:view'],
            'glossary' => ['mod/glossary:view'],
            'wiki' => ['mod/wiki:viewpage', 'mod/wiki:view'],
            'data' => ['mod/data:view', 'mod/data:readentry', 'mod/data:writeentry'],
        ];

        return $map[$modname] ?? [];
    }

    /**
     * @param int $contextid
     * @return bool
     */
    public static function can_view_any_metadata(int $contextid): bool {
        global $USER;

        if (is_siteadmin()) {
            return true;
        }

        $context = \context::instance_by_id($contextid, IGNORE_MISSING);
        if (!$context) {
            return false;
        }

        if ($context->contextlevel === CONTEXT_MODULE && has_capability('mod/assign:grade', $context, $USER->id)) {
            return true;
        }

        if ($context->contextlevel === CONTEXT_MODULE) {
            $cm = get_coursemodule_from_id(false, $context->instanceid, 0, false, IGNORE_MISSING);
            if ($cm) {
                $caps = self::get_teacher_view_capabilities($cm->modname);
                foreach ($caps as $cap) {
                    if (has_capability($cap, $context, $USER->id)) {
                        return true;
                    }
                }
                if (has_capability('moodle/course:manageactivities', $context, $USER->id)) {
                    return true;
                }
            }
        }

        return has_capability('local/zsk_ai_generated:viewcompliance', \context_system::instance(), $USER->id);
    }

    /**
     * @param string $modname
     * @return string[]
     */
    public static function get_teacher_view_capabilities(string $modname): array {
        $map = [
            'forum' => ['mod/forum:editanypost'],
            'glossary' => ['mod/glossary:manageentries'],
            'wiki' => ['mod/wiki:overridelock', 'mod/wiki:managecomment'],
            'data' => ['mod/data:manageentries'],
            'workshop' => ['mod/workshop:viewallsubmissions', 'mod/workshop:manage'],
        ];

        return $map[$modname] ?? [];
    }

    /**
     * @param int $contextid
     * @param int $owneruserid
     * @return bool
     */
    public static function can_edit_metadata(int $contextid, int $owneruserid): bool {
        global $USER;

        if ((int) $USER->id !== $owneruserid) {
            return false;
        }

        return self::is_feature_enabled();
    }

    /**
     * @param int $contextid
     * @param int $cmid
     * @return void
     */
    public static function delete_metadata_for_cmid(int $contextid, int $cmid): void {
        global $DB;

        if ($contextid <= 0) {
            return;
        }

        $DB->delete_records(self::TABLE, ['contextid' => $contextid]);
        activity_mode::delete_for_cmid($cmid);
    }

    /**
     * @param int $courseid
     * @return void
     */
    public static function delete_metadata_for_course(int $courseid): void {
        global $DB;

        if ($courseid <= 0) {
            return;
        }

        $DB->delete_records(activity_mode::TABLE, ['courseid' => $courseid]);

        $contextids = $DB->get_fieldset_sql(
            'SELECT ctx.id
               FROM {context} ctx
               JOIN {course_modules} cm ON cm.id = ctx.instanceid AND ctx.contextlevel = :modulelevel
              WHERE cm.course = :courseid',
            ['modulelevel' => CONTEXT_MODULE, 'courseid' => $courseid]
        );

        if ($contextids) {
            [$insql, $params] = $DB->get_in_or_equal($contextids, SQL_PARAMS_NAMED);
            $DB->delete_records_select(self::TABLE, "contextid {$insql}", $params);
        }
    }
}
