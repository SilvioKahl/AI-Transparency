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
 * Activity-level modes for student submission transparency.
 */
class activity_mode {

    public const TABLE = 'local_zsk_ai_generated_cm_config';

    public const DISABLED = 0;
    public const OPTIONAL = 1;
    public const REQUIRED = 2;

    public const FIELD = 'local_zsk_ai_submission_transparency_mode';

    /**
     * @return array<int, string>
     */
    public static function get_options(): array {
        return [
            self::DISABLED => 'submission_mode_disabled',
            self::OPTIONAL => 'submission_mode_optional',
            self::REQUIRED => 'submission_mode_required',
        ];
    }

    /**
     * @param mixed $value
     * @return int
     */
    public static function normalize($value): int {
        $value = (int) $value;
        if (!array_key_exists($value, self::get_options())) {
            return self::DISABLED;
        }
        return $value;
    }

    /**
     * Site-wide default when an activity has no explicit mode saved.
     *
     * @return int
     */
    public static function get_site_default(): int {
        if (!transparency_service::is_feature_enabled()) {
            return self::DISABLED;
        }

        $value = get_config('local_zsk_ai_generated', 'submission_default_mode');
        if ($value === false || $value === null || $value === '') {
            return self::OPTIONAL;
        }

        return self::normalize($value);
    }

    /**
     * @param int $cmid
     * @return int
     */
    public static function get_for_cmid(int $cmid): int {
        global $DB;

        if ($cmid <= 0) {
            return self::DISABLED;
        }

        $record = $DB->get_record(self::TABLE, ['cmid' => $cmid], 'submissionmode', IGNORE_MISSING);
        if (!$record) {
            return self::get_site_default();
        }

        return self::normalize($record->submissionmode);
    }

    /**
     * @param int $courseid
     * @param int $cmid
     * @param int $mode
     * @return void
     */
    public static function save_for_cmid(int $courseid, int $cmid, int $mode): void {
        global $DB;

        if ($cmid <= 0 || $courseid <= 0) {
            return;
        }

        $mode = self::normalize($mode);
        $now = time();
        $existing = $DB->get_record(self::TABLE, ['cmid' => $cmid], '*', IGNORE_MISSING);

        $record = (object) [
            'courseid' => $courseid,
            'cmid' => $cmid,
            'submissionmode' => $mode,
            'timemodified' => $now,
        ];

        if ($existing) {
            $record->id = $existing->id;
            $DB->update_record(self::TABLE, $record);
        } else {
            $DB->insert_record(self::TABLE, $record);
        }
    }

    /**
     * @param int $cmid
     * @return void
     */
    public static function delete_for_cmid(int $cmid): void {
        global $DB;
        $DB->delete_records(self::TABLE, ['cmid' => $cmid]);
    }
}
