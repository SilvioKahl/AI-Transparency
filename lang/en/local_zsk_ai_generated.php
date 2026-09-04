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
 * English language strings for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'ZSK AI labelling for courses';
$string['admin_category'] = 'ZSK AI labelling for courses';
$string['settings'] = 'Settings';
$string['settings_intro'] = 'Mark courses and individual activities that contain AI-generated content on course pages, activity pages and in course listings.';
$string['settings_heading'] = 'AI labelling for courses';
$string['settings_enabled'] = 'Enable AI labelling';
$string['settings_enabled_desc'] = 'Allows marking courses and individual activities as AI-generated and shows a badge on the relevant pages and in course listings.';
$string['settings_badgelabel'] = 'Badge text';
$string['settings_badgelabel_info'] = 'The badge label is taken from the plugin language packs (string <code>badge_default</code>) and follows the user\'s display language. Customise it under <strong>Site administration → Language → Language customisation</strong>: component <code>local_zsk_ai_generated</code>, string identifier <code>badge_default</code>. This scales to any number of installed languages without extra fields in these settings.';
$string['settings_badgepartial'] = 'Badge for partial AI labelling';
$string['settings_badgepartial_desc'] = 'Shows the badge on course tiles when only individual activities (not the whole course) are marked as AI-generated.';
$string['badge_default'] = 'AI generated';
$string['badge_tooltip'] = 'Some parts of this course were created with AI support. This could be the outline, an image, or part of the text.';
$string['activity_badge_tooltip'] = 'This activity or material was created with AI support.';
$string['form_heading'] = 'AI labelling';
$string['form_label'] = 'AI-generated content';
$string['form_help'] = 'When enabled, a visible badge is shown on the course page and in course listings. Individual activities can be marked separately in activity settings.';
$string['form_limit_reached'] = 'The free limit of {$a} markings (courses and activities combined) has been reached. A license key with prefix ZSK-AI- is required for additional markings.';
$string['activity_form_heading'] = 'AI labelling';
$string['activity_form_label'] = 'AI-generated content';
$string['activity_form_help'] = 'When enabled, a green badge is shown on the activity page and in the course overview.';
$string['activity_form_course_flagged'] = 'The whole course is already marked as AI-generated. Individual activities do not need separate marking.';
$string['course_notice'] = 'This course contains content generated using AI.';
$string['activity_notice'] = 'This activity or material was generated using AI.';
$string['license_settings_title'] = 'ZSK AI labelling license';
$string['license_heading_desc'] = 'Enter a premium license key (prefix ZSK-AI-). Without a key, up to {$a} markings are allowed (courses and activities counted together).';
$string['license_server_url'] = 'License server URL';
$string['license_server_url_desc'] = 'Full URL to the verify endpoint, e.g. https://license.example.com/api/v1/verify.php';
$string['license_grace_days'] = 'Grace period (days)';
$string['license_grace_days_desc'] = 'Days premium features remain active after a failed verification.';
$string['license_key'] = 'License key';
$string['license_key_desc'] = 'Premium license key with prefix ZSK-AI-.';
$string['license_status'] = 'License status';
$string['license_status_free'] = 'Free version active ({$a->used}/{$a->max} markings).';
$string['license_status_premium'] = 'Premium license active.';
$string['license_status_premium_slots'] = 'Premium license active ({$a->used}/{$a->max} sites).';
$string['license_status_grace'] = 'Premium in grace period ({$a} days).';
$string['license_status_key_no_server'] = 'License key saved but no server URL configured.';
$string['license_status_key_unverified'] = 'License key could not be verified.';
$string['license_error_no_server'] = 'Please configure the license server URL.';
$string['license_error_network'] = 'License server unreachable.';
$string['license_error_invalid'] = 'Invalid license key.';
$string['license_error_expired'] = 'License key expired.';
$string['license_error_inactive'] = 'License key deactivated.';
$string['license_error_site_limit'] = 'Site limit reached (max. {$a}).';
$string['license_error_site_mismatch'] = 'Site URL not licensed.';
$string['license_error_plugin_mismatch'] = 'License key not valid for this plugin.';
$string['task_verify_license'] = 'ZSK AI labelling: verify license';
$string['settings_meta_heading'] = 'Transparency metadata';
$string['settings_meta_heading_desc'] = 'Optional additional fields when marking courses and activities. All fields are optional and can be enabled or disabled individually.';
$string['settings_meta_ampel'] = 'Show AI share (traffic light)';
$string['settings_meta_ampel_desc'] = 'Allows indicating whether content is mostly human-created, AI-assisted, or mostly AI-generated.';
$string['settings_meta_tool'] = 'Show AI tool';
$string['settings_meta_tool_desc'] = 'Allows selecting the AI tool used (ChatGPT, Claude, Gemini, Copilot, or Other).';
$string['settings_meta_reviewer'] = 'Show reviewer';
$string['settings_meta_reviewer_desc'] = 'Allows assigning a reviewing person from Moodle.';
$string['settings_meta_disclaimer'] = 'Show disclaimer';
$string['settings_meta_disclaimer_desc'] = 'Allows selecting a predefined disclaimer text for learners.';
$string['settings_learner_notice'] = 'Learner notice';
$string['settings_learner_notice_desc'] = 'Additional notice on course and activity pages for learners. Leave empty to use the default text.';
$string['learner_notice_default'] = 'Please review AI-generated content critically and contact your teacher if you have questions.';
$string['meta_form_intro'] = 'Optional transparency details (all fields optional):';
$string['meta_level'] = 'AI share';
$string['meta_level_human'] = 'Mostly human-created';
$string['meta_level_assisted'] = 'AI-assisted';
$string['meta_level_mostly_ai'] = 'Mostly AI-generated';
$string['meta_tool'] = 'AI tool';
$string['meta_tool_chatgpt'] = 'ChatGPT';
$string['meta_tool_claude'] = 'Claude';
$string['meta_tool_gemini'] = 'Gemini';
$string['meta_tool_copilot'] = 'Microsoft Copilot';
$string['meta_tool_other'] = 'Other';
$string['meta_tool_other_label'] = 'Other tool (free text)';
$string['meta_reviewer'] = 'Reviewer';
$string['meta_disclaimer'] = 'Disclaimer';
$string['meta_disclaimer_none'] = 'No additional text';
$string['meta_disclaimer_generated'] = 'AI-generated';
$string['meta_disclaimer_assisted'] = 'AI-assisted and edited';
$string['meta_disclaimer_reviewed'] = 'AI-generated and reviewed';
$string['meta_disclaimer_validated'] = 'AI-generated, reviewed and approved';
$string['meta_disclaimer_text_generated'] = 'This content was created with the help of AI.';
$string['meta_disclaimer_text_assisted'] = 'This content was created with AI support and edited by humans.';
$string['meta_disclaimer_text_reviewed'] = 'This content was created with AI and reviewed by a qualified person.';
$string['meta_disclaimer_text_validated'] = 'This content was created with AI, reviewed and approved.';
$string['meta_aicreated'] = 'Creation date';
$string['activity_course_meta_summary'] = 'Show AI transparency';
$string['settings_meta_course_activity'] = 'Activity metadata on the course page';
$string['settings_meta_course_activity_desc'] = 'Controls whether metadata for individually labelled activities is shown in the course overview. Not used when the whole course is labelled.';
$string['settings_meta_course_activity_off'] = 'Off (badge only)';
$string['settings_meta_course_activity_no_view'] = 'Only without follow-up page (recommended)';
$string['settings_meta_course_activity_always'] = 'Always on the course page';
$string['privacy:metadata'] = 'The plugin stores per course and per activity whether content is marked as AI-generated. Optionally, transparency metadata is stored, including reviewer and last editor. Changes may be logged in the audit log.';
$string['privacy:metadata:meta'] = 'Optional transparency metadata for AI-labelled courses and activities.';
$string['privacy:metadata:humanreviewer'] = 'The user ID of the person listed as reviewer.';
$string['privacy:metadata:usermodified'] = 'The user ID of the person who last saved the metadata.';
$string['privacy:metadata:audit'] = 'Audit log entries for labelling and metadata changes.';
$string['privacy:metadata:audit_userid'] = 'The user ID of the person who made the change.';
$string['viewcompliance'] = 'View compliance dashboard and audit log';
$string['dashboard_title'] = 'AI labelling: compliance dashboard';
$string['auditlog_title'] = 'AI labelling: audit log';
$string['dashboard_summary_heading'] = 'Overview';
$string['dashboard_summary_courses'] = 'Flagged courses';
$string['dashboard_summary_activities'] = 'Flagged activities';
$string['dashboard_summary_total'] = 'Total markings';
$string['dashboard_summary_meta'] = 'Entries with metadata';
$string['dashboard_summary_audit'] = 'Audit entries (30 days)';
$string['dashboard_col_target'] = 'Level';
$string['dashboard_col_course'] = 'Course';
$string['dashboard_col_activity'] = 'Activity';
$string['dashboard_col_modified'] = 'Last modified';
$string['dashboard_col_links'] = 'Links';
$string['dashboard_target_course'] = 'Course';
$string['dashboard_target_activity'] = 'Activity';
$string['dashboard_link_course'] = 'Course page';
$string['dashboard_link_settings'] = 'Settings';
$string['dashboard_link_activity'] = 'Activity';
$string['dashboard_no_results'] = 'No flagged courses or activities found.';
$string['dashboard_unknown_course'] = 'Unknown course';
$string['dashboard_unknown_activity'] = 'Unknown activity';
$string['dashboard_unknown_user'] = 'Unknown user';
$string['audit_col_time'] = 'Time';
$string['audit_col_user'] = 'User';
$string['audit_col_action'] = 'Action';
$string['audit_col_details'] = 'Details';
$string['audit_action_flag_set'] = 'Marking set';
$string['audit_action_flag_cleared'] = 'Marking cleared';
$string['audit_action_meta_saved'] = 'Metadata saved';
$string['audit_action_meta_cleared'] = 'Metadata cleared';
$string['audit_action_target_deleted'] = 'Target deleted';
$string['audit_action_submission_saved'] = 'Submission transparency saved';
$string['audit_deleted_activity'] = 'Deleted activity: {$a->name}';
$string['audit_submission_itemid'] = 'Item #{$a->id}';
$string['audit_submission_itemlabel'] = 'Item: {$a->label}';
$string['audit_submission_owner'] = 'Submitted by: {$a->name}';
$string['audit_no_results'] = 'No audit entries found.';
$string['audit_disabled_notice'] = 'The audit log is disabled in the plugin settings. No new entries will be written.';
$string['settings_compliance_heading'] = 'Compliance & governance';
$string['settings_compliance_heading_desc'] = 'Dashboard and audit log for traceability of AI labelling.';
$string['settings_audit_log_enabled'] = 'Enable audit log';
$string['settings_audit_log_enabled_desc'] = 'Logs markings, teacher metadata and student submission transparency. Existing entries remain when disabled.';
$string['filter_datefrom'] = 'From';
$string['filter_dateto'] = 'To';
$string['filter_search'] = 'Search';
$string['filter_any'] = 'Any';
$string['filter_apply'] = 'Apply filter';
$string['export_csv'] = 'Export as CSV';

$string['settings_submission_heading'] = 'AI transparency for submissions';
$string['settings_submission_heading_desc'] = 'Allows students to document AI use in their own submissions. Supported: Assignments, Forum, Glossary, Wiki, Database, Workshop.';
$string['settings_submission_core_patch_status'] = 'Core integration (Forum, Glossary, Wiki, Database, Workshop)';
$string['core_patch_status_ok'] = 'Core files for submission transparency are integrated.';
$string['core_patch_status_missing'] = 'Core integration incomplete: {$a}';
$string['core_patch_status_help_upgrade'] = 'Run plugin upgrade or CLI script php local/zsk_ai_generated/cli/apply_core_patches.php.';
$string['core_patch_status_help_manual'] = 'Re-apply after Moodle core updates if needed. Requires write access to mod/forum, mod/glossary, mod/wiki, mod/workshop and mod/data.';
$string['submission_activity_heading'] = 'Student submission AI transparency';
$string['settings_submission_transparency_enabled'] = 'Enable AI transparency for submissions';
$string['settings_submission_transparency_enabled_desc'] = 'Enables the submission declaration for supported activities. The mode is configured per activity.';
$string['settings_submission_default_mode'] = 'Default for new activities';
$string['settings_submission_default_mode_desc'] = 'Applies to forum, glossary, wiki, etc. until an activity saves its own mode. Without a non-disabled mode, KI fields stay hidden.';
$string['settings_submission_bridge_status'] = 'Assign bridge status';

$string['bridge_status_ok'] = 'Assign bridge is installed at {$a}.';
$string['bridge_status_not_deployed'] = 'Assign bridge is missing at {$a}. The submission type “AI transparency declaration” is therefore unavailable.';
$string['bridge_status_no_source'] = 'Bridge source is missing in the local plugin at {$a}. Please re-upload plugin v2.2.4+ completely.';
$string['bridge_status_no_assign'] = 'The Moodle mod_assign module is not present.';
$string['bridge_status_help_source'] = 'Source (inside local plugin): {$a}';
$string['bridge_status_help_target'] = 'Target (created automatically): {$a}';
$string['bridge_status_help_upgrade'] = 'Fix: run Notifications, or CLI: php local/zsk_ai_generated/cli/deploy_assign_bridge.php – then run Notifications again.';

$string['submission_mode_label'] = 'AI transparency';
$string['submission_mode_disabled'] = 'Disabled';
$string['submission_mode_optional'] = 'Optional';
$string['submission_mode_required'] = 'Required';
$string['submission_mode_help'] = 'Controls whether students can or must declare AI use when submitting work.';

$string['submission_form_heading'] = 'AI assistance';
$string['submission_ai_used'] = 'AI used';
$string['submission_ai_used_no'] = 'No';
$string['submission_ai_used_yes'] = 'Yes';
$string['submission_usage_heading'] = 'Scope of use';
$string['submission_usage_brainstorming'] = 'Brainstorming';
$string['submission_usage_outline'] = 'Outline';
$string['submission_usage_language'] = 'Language correction';
$string['submission_usage_translation'] = 'Translation';
$string['submission_usage_draft'] = 'Draft text';
$string['submission_usage_code'] = 'Program code';
$string['submission_usage_other'] = 'Other';
$string['submission_tool'] = 'Tool';
$string['submission_description'] = 'Description';

$string['submission_display_heading'] = 'AI assistance';
$string['submission_display_used'] = 'Used:';
$string['submission_display_tool'] = 'Tool:';
$string['submission_display_usage'] = 'Scope:';
$string['submission_display_description'] = 'Description:';

$string['submission_list_badge_label'] = 'AI';
$string['submission_list_badge_tooltip'] = 'Created with AI assistance.';

$string['submission_error_usage_required'] = 'Please select at least one scope of use when AI was used.';
$string['submission_error_tool_required'] = 'Please specify the tool used when AI was used.';
$string['submission_error_description_required'] = 'Please provide a description when AI was used.';

$string['privacy:metadata:submission'] = 'AI transparency declarations for submissions';
$string['privacy:metadata:submission_userid'] = 'User who made the declaration';
$string['privacy:metadata:submission_aiused'] = 'Whether AI was used';
$string['privacy:metadata:submission_tool'] = 'Tool used';
$string['privacy:metadata:submission_description'] = 'Description of AI use';
