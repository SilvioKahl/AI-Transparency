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
 * Library functions for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/classes/course_form.php');
require_once(__DIR__ . '/classes/activity_form.php');

/**
 * Whether the plugin is enabled site-wide.
 *
 * @return bool
 */
function local_zsk_ai_generated_is_enabled(): bool {
    $value = get_config('local_zsk_ai_generated', 'enabled');
    if ($value === false || $value === null || $value === '') {
        return true;
    }

    return ((string) $value === '1');
}

/**
 * Register plugin stylesheet via Moodle core callback.
 *
 * @param context $context
 * @return string[]
 */
function local_zsk_ai_generated_get_stylesheets_for_context(context $context): array {
    if (!local_zsk_ai_generated_is_enabled()) {
        return [];
    }

    return ['/local/zsk_ai_generated/styles.css'];
}

/**
 * Badge label shown on course pages and listings.
 *
 * Uses, in order:
 * 1. Optional site setting with {mlang} blocks (badgelabel)
 * 2. Language pack string badge_default (customisable via Moodle language editor)
 *
 * @param string|null $lang Optional Moodle language code.
 * @return string
 */
function local_zsk_ai_generated_get_badge_label(?string $lang = null): string {
    if ($lang === null) {
        $lang = local_zsk_ai_generated_get_display_language();
    }

    $custom = get_config('local_zsk_ai_generated', 'badgelabel');
    if ($custom !== false && $custom !== null && trim((string) $custom) !== '') {
        $parsed = \local_zsk_ai_generated\util\multilang::filter((string) $custom, $lang);
        if ($parsed !== '') {
            return $parsed;
        }
    }

    return get_string_manager()->get_string(
        'badge_default',
        'local_zsk_ai_generated',
        null,
        $lang
    );
}

/**
 * Language for user-facing strings (session UI language, else user profile, else site default).
 *
 * @return string
 */
function local_zsk_ai_generated_get_display_language(): string {
    global $CFG, $USER;

    if (function_exists('current_language')) {
        $lang = current_language();
        if ($lang !== '') {
            return $lang;
        }
    }

    if (isloggedin() && !isguestuser() && !empty($USER->lang)) {
        return (string) $USER->lang;
    }

    return (string) $CFG->lang;
}

/**
 * Load a plugin string in the user's display language.
 *
 * @param string $identifier
 * @return string
 */
function local_zsk_ai_generated_get_string(string $identifier): string {
    return get_string_manager()->get_string(
        $identifier,
        'local_zsk_ai_generated',
        null,
        local_zsk_ai_generated_get_display_language()
    );
}

/**
 * Tooltip text shown when hovering over the AI badge.
 *
 * @param int $courseid
 * @return string
 */
function local_zsk_ai_generated_get_badge_tooltip_for_course(int $courseid = 0): string {
    if ($courseid > 0) {
        $meta = \local_zsk_ai_generated\meta::get_for_course($courseid);
        if ($meta) {
            return \local_zsk_ai_generated\meta::format_tooltip($meta, false);
        }
    }

    return local_zsk_ai_generated_get_badge_tooltip();
}

/**
 * Tooltip text shown when hovering over the AI badge.
 *
 * @return string
 */
function local_zsk_ai_generated_get_badge_tooltip(): string {
    return local_zsk_ai_generated_get_string('badge_tooltip');
}

/**
 * Tooltip for activity-level badges.
 *
 * @param int $cmid
 * @return string
 */
function local_zsk_ai_generated_get_activity_badge_tooltip_for_cm(int $cmid = 0): string {
    if ($cmid > 0) {
        $meta = \local_zsk_ai_generated\meta::get_for_cm($cmid);
        if ($meta) {
            return \local_zsk_ai_generated\meta::format_tooltip($meta, true);
        }
    }

    return local_zsk_ai_generated_get_activity_badge_tooltip();
}

/**
 * Tooltip for activity-level badges.
 *
 * @return string
 */
function local_zsk_ai_generated_get_activity_badge_tooltip(): string {
    return local_zsk_ai_generated_get_string('activity_badge_tooltip');
}

/**
 * Configurable learner notice shown on flagged course and activity pages.
 *
 * @return string
 */
function local_zsk_ai_generated_get_learner_notice_text(): string {
    $custom = get_config('local_zsk_ai_generated', 'learner_notice');
    if ($custom !== false && $custom !== null && trim((string) $custom) !== '') {
        return trim((string) $custom);
    }

    return local_zsk_ai_generated_get_string('learner_notice_default');
}

/**
 * Whether course tiles should show a badge when only some activities are flagged.
 *
 * @return bool
 */
function local_zsk_ai_generated_show_partial_listing_badges(): bool {
    $value = get_config('local_zsk_ai_generated', 'badgepartial');
    if ($value === false || $value === null || $value === '') {
        return true;
    }

    return ((string) $value === '1');
}

/**
 * Whether a course is flagged as AI-generated.
 *
 * @param int $courseid
 * @return bool
 */
function local_zsk_ai_generated_is_course_flagged(int $courseid): bool {
    global $DB;

    if ($courseid <= 0 || !local_zsk_ai_generated_is_enabled()) {
        return false;
    }

    return $DB->record_exists('local_zsk_ai_generated', [
        'courseid' => $courseid,
        'aigenerated' => 1,
    ]);
}

/**
 * Course ids flagged as AI-generated.
 *
 * @return int[]
 */
function local_zsk_ai_generated_get_flagged_course_ids(): array {
    global $DB;

    if (!local_zsk_ai_generated_is_enabled()) {
        return [];
    }

    $records = $DB->get_records_select(
        'local_zsk_ai_generated',
        'aigenerated = 1',
        null,
        '',
        'courseid'
    );

    return array_map('intval', array_keys($records));
}

/**
 * Whether a course module is flagged as AI-generated.
 *
 * @param int $cmid
 * @return bool
 */
function local_zsk_ai_generated_is_cm_flagged(int $cmid): bool {
    global $DB;

    if ($cmid <= 0 || !local_zsk_ai_generated_is_enabled()) {
        return false;
    }

    return $DB->record_exists('local_zsk_ai_generated_activity', [
        'cmid' => $cmid,
        'aigenerated' => 1,
    ]);
}

/**
 * Whether a course has at least one flagged activity (not whole-course flag).
 *
 * @param int $courseid
 * @return bool
 */
function local_zsk_ai_generated_course_has_flagged_activities(int $courseid): bool {
    global $DB;

    if ($courseid <= 0 || !local_zsk_ai_generated_is_enabled()) {
        return false;
    }

    return $DB->record_exists('local_zsk_ai_generated_activity', [
        'courseid' => $courseid,
        'aigenerated' => 1,
    ]);
}

/**
 * Flagged course module ids in a course.
 *
 * @param int $courseid
 * @return int[]
 */
function local_zsk_ai_generated_get_flagged_cm_ids(int $courseid): array {
    global $DB;

    if ($courseid <= 0 || !local_zsk_ai_generated_is_enabled()) {
        return [];
    }

    $records = $DB->get_records_select(
        'local_zsk_ai_generated_activity',
        'courseid = ? AND aigenerated = 1',
        [$courseid],
        '',
        'cmid'
    );

    return array_map('intval', array_keys($records));
}

/**
 * Course ids that should show a badge in listings.
 *
 * @return int[]
 */
function local_zsk_ai_generated_get_listing_badge_course_ids(): array {
    $courseids = local_zsk_ai_generated_get_flagged_course_ids();

    if (!local_zsk_ai_generated_show_partial_listing_badges()) {
        return $courseids;
    }

    global $DB;
    $partial = $DB->get_fieldset_sql(
        'SELECT DISTINCT courseid FROM {local_zsk_ai_generated_activity} WHERE aigenerated = 1'
    );

    return array_values(array_unique(array_merge($courseids, array_map('intval', $partial))));
}

/**
 * Set or clear the AI-generated flag for a course module.
 *
 * @param int $courseid
 * @param int $cmid
 * @param bool $flagged
 * @return void
 */
function local_zsk_ai_generated_set_cm_flagged(int $courseid, int $cmid, bool $flagged): void {
    global $DB;

    if ($courseid <= 0 || $cmid <= 0) {
        return;
    }

    $wasflagged = local_zsk_ai_generated_is_cm_flagged($cmid);
    $now = time();
    $record = $DB->get_record('local_zsk_ai_generated_activity', ['cmid' => $cmid]);

    if ($flagged) {
        if (!\local_zsk_ai_generated\util\license::can_set_cm_flagged($cmid, true)) {
            return;
        }

        if ($record) {
            $record->courseid = $courseid;
            $record->aigenerated = 1;
            $record->timemodified = $now;
            $DB->update_record('local_zsk_ai_generated_activity', $record);
        } else {
            $DB->insert_record('local_zsk_ai_generated_activity', (object) [
                'courseid' => $courseid,
                'cmid' => $cmid,
                'aigenerated' => 1,
                'timemodified' => $now,
            ]);
        }
        \local_zsk_ai_generated\audit::log_flag_change($courseid, $cmid, $wasflagged, true);
        return;
    }

    if ($record) {
        $DB->delete_records('local_zsk_ai_generated_activity', ['id' => $record->id]);
    }

    \local_zsk_ai_generated\meta::delete_for_cm($cmid);
    \local_zsk_ai_generated\audit::log_flag_change($courseid, $cmid, $wasflagged, false);
}

/**
 * Whether the current page is a course view (any course format).
 *
 * @return bool
 */
function local_zsk_ai_generated_is_course_view_page(): bool {
    global $PAGE;

    if (empty($PAGE)) {
        return false;
    }

    return strncmp((string) $PAGE->pagetype, 'course-view', 11) === 0;
}

/**
 * Whether the current page is an activity view.
 *
 * @return bool
 */
function local_zsk_ai_generated_is_activity_view_page(): bool {
    global $PAGE;

    if (empty($PAGE)) {
        return false;
    }

    return strncmp((string) $PAGE->pagetype, 'mod-', 4) === 0 && !empty($PAGE->cm);
}

/**
 * Prominent notice box for flagged courses (course page).
 *
 * @param int $courseid
 * @return string
 */
function local_zsk_ai_generated_render_course_notice_html(int $courseid = 0): string {
    $label = format_string(local_zsk_ai_generated_get_badge_label());
    $meta = $courseid > 0 ? \local_zsk_ai_generated\meta::get_for_course($courseid) : null;
    $tooltip = local_zsk_ai_generated_get_badge_tooltip_for_course($courseid);

    $badge = \html_writer::span($label, 'local-zsk-ai-generated-badge local-zsk-ai-generated-badge-header local-zsk-ai-generated-tooltip-float', [
        'data-tooltip' => $tooltip,
        'tabindex' => '0',
    ]);
    $text = \html_writer::span(
        local_zsk_ai_generated_get_string('course_notice'),
        'local-zsk-ai-generated-notice-text'
    );

    $content = $badge . $text;
    $details = \local_zsk_ai_generated\meta::render_details_html($meta);
    if ($details !== '') {
        $content .= $details;
    }

    $disclaimer = \local_zsk_ai_generated\meta::get_disclaimer_text($meta);
    if ($disclaimer !== '') {
        $content .= \html_writer::div($disclaimer, 'local-zsk-ai-generated-disclaimer');
    }

    $learnernotice = local_zsk_ai_generated_get_learner_notice_text();
    if ($learnernotice !== '') {
        $content .= \html_writer::div(format_text($learnernotice), 'local-zsk-ai-generated-learner-notice');
    }

    return \html_writer::div($content, 'local-zsk-ai-generated-course-notice', [
        'role' => 'note',
    ]);
}

/**
 * Notice box for flagged activities (activity page).
 *
 * @param int $cmid
 * @return string
 */
function local_zsk_ai_generated_render_activity_notice_html(int $cmid = 0): string {
    $label = format_string(local_zsk_ai_generated_get_badge_label());
    $meta = $cmid > 0 ? \local_zsk_ai_generated\meta::get_for_cm($cmid) : null;
    $tooltip = local_zsk_ai_generated_get_activity_badge_tooltip_for_cm($cmid);

    $badge = \html_writer::span($label, 'local-zsk-ai-generated-badge local-zsk-ai-generated-badge-activity local-zsk-ai-generated-badge-header local-zsk-ai-generated-tooltip-float', [
        'data-tooltip' => $tooltip,
        'tabindex' => '0',
    ]);
    $text = \html_writer::span(
        local_zsk_ai_generated_get_string('activity_notice'),
        'local-zsk-ai-generated-notice-text'
    );

    $content = $badge . $text;
    $details = \local_zsk_ai_generated\meta::render_details_html($meta);
    if ($details !== '') {
        $content .= $details;
    }

    $disclaimer = \local_zsk_ai_generated\meta::get_disclaimer_text($meta);
    if ($disclaimer !== '') {
        $content .= \html_writer::div($disclaimer, 'local-zsk-ai-generated-disclaimer');
    }

    $learnernotice = local_zsk_ai_generated_get_learner_notice_text();
    if ($learnernotice !== '') {
        $content .= \html_writer::div(format_text($learnernotice), 'local-zsk-ai-generated-learner-notice');
    }

    return \html_writer::div($content, 'local-zsk-ai-generated-activity-notice', [
        'role' => 'note',
    ]);
}

/**
 * Collapsible activity metadata block for the course page.
 *
 * @param int $cmid
 * @return string
 */
function local_zsk_ai_generated_render_activity_course_meta_html(int $cmid): string {
    if ($cmid <= 0) {
        return '';
    }

    $meta = \local_zsk_ai_generated\meta::get_for_cm($cmid);
    $inner = \local_zsk_ai_generated\meta::render_details_html($meta);

    $disclaimer = \local_zsk_ai_generated\meta::get_disclaimer_text($meta);
    if ($disclaimer !== '') {
        $inner .= \html_writer::div($disclaimer, 'local-zsk-ai-generated-disclaimer');
    }

    $learnernotice = local_zsk_ai_generated_get_learner_notice_text();
    if ($learnernotice !== '') {
        $inner .= \html_writer::div(format_text($learnernotice), 'local-zsk-ai-generated-learner-notice');
    }

    if ($inner === '') {
        $inner = \html_writer::div(
            local_zsk_ai_generated_get_string('activity_notice'),
            'local-zsk-ai-generated-notice-text local-zsk-ai-generated-notice-text-compact'
        );
    }

    $summary = \html_writer::span(
        local_zsk_ai_generated_get_string('activity_course_meta_summary'),
        'local-zsk-ai-generated-course-activity-meta-summary-text'
    );

    return \html_writer::tag(
        'details',
        \html_writer::tag('summary', $summary, ['class' => 'local-zsk-ai-generated-course-activity-meta-summary'])
        . \html_writer::div($inner, 'local-zsk-ai-generated-course-activity-meta-panel'),
        ['class' => 'local-zsk-ai-generated-course-activity-meta']
    );
}

/**
 * Set or clear the AI-generated flag for a course.
 *
 * @param int $courseid
 * @param bool $flagged
 * @return void
 */
function local_zsk_ai_generated_set_course_flagged(int $courseid, bool $flagged): void {
    global $DB;

    if ($courseid <= 0) {
        return;
    }

    $wasflagged = local_zsk_ai_generated_is_course_flagged($courseid);
    $now = time();
    $record = $DB->get_record('local_zsk_ai_generated', ['courseid' => $courseid]);

    if ($flagged) {
        if (!\local_zsk_ai_generated\util\license::can_set_course_flagged($courseid, true)) {
            return;
        }

        if ($record) {
            $record->aigenerated = 1;
            $record->timemodified = $now;
            $DB->update_record('local_zsk_ai_generated', $record);
        } else {
            $DB->insert_record('local_zsk_ai_generated', (object) [
                'courseid' => $courseid,
                'aigenerated' => 1,
                'timemodified' => $now,
            ]);
        }
        \local_zsk_ai_generated\audit::log_flag_change($courseid, 0, $wasflagged, true);
        return;
    }

    if ($record) {
        $DB->delete_records('local_zsk_ai_generated', ['id' => $record->id]);
    }

    \local_zsk_ai_generated\meta::delete_for_target($courseid, 0);
    \local_zsk_ai_generated\audit::log_flag_change($courseid, 0, $wasflagged, false);
}

/**
 * Format one audit log entry for display or CSV export.
 *
 * @param \stdClass $entry
 * @return array
 */
function local_zsk_ai_generated_format_audit_row(\stdClass $entry): array {
    global $DB;

    $actions = \local_zsk_ai_generated\audit::get_action_options();
    $actionlabel = isset($actions[$entry->action])
        ? get_string($actions[$entry->action], 'local_zsk_ai_generated')
        : $entry->action;

    $user = \core_user::get_user((int) $entry->userid, '*', IGNORE_MISSING);
    $username = $user ? fullname($user) : get_string('dashboard_unknown_user', 'local_zsk_ai_generated');

    $course = $DB->get_record('course', ['id' => (int) $entry->courseid], 'id,fullname', IGNORE_MISSING);
    $coursename = $course ? format_string($course->fullname) : get_string('dashboard_unknown_course', 'local_zsk_ai_generated');

    if ((int) $entry->cmid > 0) {
        $target = get_string('dashboard_target_activity', 'local_zsk_ai_generated');
        $activityname = \local_zsk_ai_generated\audit::format_activity_name($entry);
    } else {
        $target = get_string('dashboard_target_course', 'local_zsk_ai_generated');
        $activityname = '';
    }

    return [
        userdate((int) $entry->timecreated, get_string('strftimedatetimeshort', 'langconfig')),
        $username,
        $actionlabel,
        $target,
        $coursename,
        $activityname,
        \local_zsk_ai_generated\audit::format_details_summary($entry),
    ];
}

/**
 * Legacy callback: extend course edit form (Moodle &lt; 4.4 / fallback).
 *
 * @param course_edit_form $formwrapper
 * @param MoodleQuickForm $mform
 * @return void
 */
function local_zsk_ai_generated_course_edit_definition($formwrapper, $mform): void {
    if (!local_zsk_ai_generated_is_enabled()) {
        return;
    }

    \local_zsk_ai_generated\course_form::add_form_elements($mform);
}

/**
 * @param course_edit_form $formwrapper
 * @param MoodleQuickForm $mform
 * @return void
 */
function local_zsk_ai_generated_course_edit_definition_after_data($formwrapper, $mform): void {
    if (!local_zsk_ai_generated_is_enabled()) {
        return;
    }

    \local_zsk_ai_generated\course_form::set_form_defaults($formwrapper, $mform);
    \local_zsk_ai_generated\course_form::apply_form_restrictions($formwrapper, $mform);
}

/**
 * @param course_edit_form $formwrapper
 * @param stdClass $course
 * @return void
 */
function local_zsk_ai_generated_course_edit_post_actions($formwrapper, $course): void {
    if (!local_zsk_ai_generated_is_enabled()) {
        return;
    }

    $data = $formwrapper->get_data();
    if (!$data || empty($course->id)) {
        return;
    }

    $data->id = (int) $course->id;
    \local_zsk_ai_generated\course_form::save_from_data($data);
}

/**
 * @param \moodleform_mod $formwrapper
 * @param \MoodleQuickForm $mform
 * @return void
 */
function local_zsk_ai_generated_coursemodule_standard_elements($formwrapper, $mform): void {
    if (!local_zsk_ai_generated_is_enabled()) {
        return;
    }

    \local_zsk_ai_generated\activity_form::add_form_elements($formwrapper, $mform);
    \local_zsk_ai_generated\submission\submission_activity_form::add_form_elements($formwrapper, $mform);
}

/**
 * @param \moodleform_mod $formwrapper
 * @param \MoodleQuickForm $mform
 * @return void
 */
function local_zsk_ai_generated_coursemodule_definition_after_data($formwrapper, $mform): void {
    if (!local_zsk_ai_generated_is_enabled()) {
        return;
    }

    \local_zsk_ai_generated\activity_form::set_form_defaults($formwrapper, $mform);
    \local_zsk_ai_generated\submission\submission_activity_form::set_form_defaults($formwrapper, $mform);
}

/**
 * @param \stdClass $moduleinfo
 * @param \stdClass $course
 * @return \stdClass
 */
function local_zsk_ai_generated_coursemodule_edit_post_actions($moduleinfo, $course) {
    if (!local_zsk_ai_generated_is_enabled()) {
        return $moduleinfo;
    }

    $moduleinfo = \local_zsk_ai_generated\activity_form::save_from_moduleinfo($moduleinfo, $course);
    return \local_zsk_ai_generated\submission\submission_activity_form::save_from_moduleinfo($moduleinfo, $course);
}

/**
 * Whether the current user may access compliance reports.
 *
 * @return bool
 */
function local_zsk_ai_generated_user_can_view_compliance(): bool {
    if (is_siteadmin()) {
        return true;
    }

    return has_capability('local/zsk_ai_generated:viewcompliance', \context_system::instance());
}

/**
 * Require compliance report access.
 *
 * @return void
 */
function local_zsk_ai_generated_require_compliance_access(): void {
    require_login(null, false);
    if (!local_zsk_ai_generated_user_can_view_compliance()) {
        throw new \required_capability_exception(
            \context_system::instance(),
            'local/zsk_ai_generated:viewcompliance',
            'nopermissions',
            ''
        );
    }
}

/**
 * @return int
 */
function local_zsk_ai_generated_seed_config_defaults(): int {
    $defaults = [
        'enabled' => '1',
        'badgelabel' => '',
        'badgepartial' => '1',
        'license_server_url' => '',
        'license_grace_days' => '7',
        'license_key' => '',
        'meta_ampel_enabled' => '1',
        'meta_tool_enabled' => '1',
        'meta_reviewer_enabled' => '1',
        'meta_disclaimer_enabled' => '1',
        'learner_notice' => '',
        'meta_course_activity_display' => 'no_view',
        'audit_log_enabled' => '1',
        'submission_transparency_enabled' => '1',
        'submission_default_mode' => '1',
    ];

    $written = 0;
    foreach ($defaults as $name => $value) {
        if (get_config('local_zsk_ai_generated', $name) === false) {
            set_config($name, $value, 'local_zsk_ai_generated');
            $written++;
        }
    }

    return $written;
}

/**
 * Core integration: extend a student submission form (called from patched mod_* forms).
 *
 * @param string $modname
 * @param \MoodleQuickForm $mform
 * @param array $customdata
 * @return void
 */
function local_zsk_ai_generated_submission_extend_form(string $modname, \MoodleQuickForm $mform, array $customdata): void {
    \local_zsk_ai_generated\submission\submission_integrator::extend_form($modname, $mform, $customdata);
}

/**
 * Core integration: validate student submission transparency fields.
 *
 * @param string $modname
 * @param array $data
 * @param array $files
 * @param array $customdata
 * @return array<string, string>
 */
function local_zsk_ai_generated_submission_validate_form(
    string $modname,
    array $data,
    array $files,
    array $customdata
): array {
    return \local_zsk_ai_generated\submission\submission_integrator::validate_form($modname, $data, $files, $customdata);
}

/**
 * Core integration: render mod_data transparency fields.
 *
 * @param int $cmid
 * @param int $recordid
 * @return string
 */
function local_zsk_ai_generated_submission_render_data_fields(int $cmid, int $recordid): string {
    return \local_zsk_ai_generated\submission\data_adapter::render_edit_fields($cmid, $recordid);
}

/**
 * Core integration: validate mod_data transparency fields.
 *
 * @param int $cmid
 * @param object|array $datarecord
 * @return string|null
 */
function local_zsk_ai_generated_submission_validate_data_record(int $cmid, $datarecord): ?string {
    return \local_zsk_ai_generated\submission\data_adapter::validate_submission($cmid, $datarecord);
}

/**
 * Core integration: save mod_data transparency metadata after record save.
 *
 * @param int $cmid
 * @param int $recordid
 * @param int $userid
 * @return void
 */
function local_zsk_ai_generated_submission_save_data_record(int $cmid, int $recordid, int $userid): void {
    $error = \local_zsk_ai_generated\submission\data_adapter::save_record($cmid, $recordid, $userid);
    if ($error !== null) {
        throw new \moodle_exception('error', 'local_zsk_ai_generated', '', $error);
    }
}

/**
 * Register tooltip AMD module once per page.
 *
 * @param \moodle_page $page
 * @return void
 */
function local_zsk_ai_generated_register_tooltip_js(\moodle_page $page): void {
    static $registered = false;

    if ($registered || empty($page)) {
        return;
    }

    $registered = true;
    $page->requires->js_call_amd('local_zsk_ai_generated/tooltip', 'init');
}
