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
 * Plugin admin settings.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use local_zsk_ai_generated\admin\admin_nav;
use local_zsk_ai_generated\admin\setting_license_key;
use local_zsk_ai_generated\util\license;

if ($hassiteconfig) {
    admin_nav::ensure_category($ADMIN);

    $dashboardpage = new admin_externalpage(
        'local_zsk_ai_generated_dashboard',
        get_string('dashboard_title', 'local_zsk_ai_generated'),
        new moodle_url('/local/zsk_ai_generated/dashboard.php'),
        'local/zsk_ai_generated:viewcompliance'
    );
    admin_nav::add_page($ADMIN, $dashboardpage);

    $auditpage = new admin_externalpage(
        'local_zsk_ai_generated_auditlog',
        get_string('auditlog_title', 'local_zsk_ai_generated'),
        new moodle_url('/local/zsk_ai_generated/auditlog.php'),
        'local/zsk_ai_generated:viewcompliance'
    );
    admin_nav::add_page($ADMIN, $auditpage);

    $licensepage = new admin_settingpage(
        'local_zsk_ai_generated_license',
        get_string('license_settings_title', 'local_zsk_ai_generated')
    );

    $licensepage->add(new admin_setting_heading(
        'local_zsk_ai_generated/license_intro',
        get_string('license_settings_title', 'local_zsk_ai_generated'),
        get_string('license_heading_desc', 'local_zsk_ai_generated', license::get_free_marking_limit())
    ));

    $licensepage->add(new admin_setting_configtext(
        'local_zsk_ai_generated/license_server_url',
        get_string('license_server_url', 'local_zsk_ai_generated'),
        get_string('license_server_url_desc', 'local_zsk_ai_generated'),
        '',
        PARAM_RAW
    ));

    $licensepage->add(new admin_setting_configtext(
        'local_zsk_ai_generated/license_grace_days',
        get_string('license_grace_days', 'local_zsk_ai_generated'),
        get_string('license_grace_days_desc', 'local_zsk_ai_generated'),
        '7',
        PARAM_INT
    ));

    $licensepage->add(new setting_license_key());

    license::refresh_status_if_key_present();

    $licensepage->add(new admin_setting_description(
        'local_zsk_ai_generated/license_status',
        get_string('license_status', 'local_zsk_ai_generated'),
        license::get_status_string()
    ));

    admin_nav::add_page($ADMIN, $licensepage);

    $settings = new admin_settingpage(
        'local_zsk_ai_generated',
        get_string('settings', 'local_zsk_ai_generated')
    );

    $settings->add(new admin_setting_heading(
        'local_zsk_ai_generated/settings_heading',
        get_string('settings', 'local_zsk_ai_generated'),
        get_string('settings_intro', 'local_zsk_ai_generated')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/enabled',
        get_string('settings_enabled', 'local_zsk_ai_generated'),
        get_string('settings_enabled_desc', 'local_zsk_ai_generated'),
        1
    ));

    $settings->add(new admin_setting_description(
        'local_zsk_ai_generated/badgelabel_info',
        get_string('settings_badgelabel', 'local_zsk_ai_generated'),
        get_string('settings_badgelabel_info', 'local_zsk_ai_generated')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/badgepartial',
        get_string('settings_badgepartial', 'local_zsk_ai_generated'),
        get_string('settings_badgepartial_desc', 'local_zsk_ai_generated'),
        1
    ));

    $settings->add(new admin_setting_heading(
        'local_zsk_ai_generated/meta_heading',
        get_string('settings_meta_heading', 'local_zsk_ai_generated'),
        get_string('settings_meta_heading_desc', 'local_zsk_ai_generated')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/meta_ampel_enabled',
        get_string('settings_meta_ampel', 'local_zsk_ai_generated'),
        get_string('settings_meta_ampel_desc', 'local_zsk_ai_generated'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/meta_tool_enabled',
        get_string('settings_meta_tool', 'local_zsk_ai_generated'),
        get_string('settings_meta_tool_desc', 'local_zsk_ai_generated'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/meta_reviewer_enabled',
        get_string('settings_meta_reviewer', 'local_zsk_ai_generated'),
        get_string('settings_meta_reviewer_desc', 'local_zsk_ai_generated'),
        1
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/meta_disclaimer_enabled',
        get_string('settings_meta_disclaimer', 'local_zsk_ai_generated'),
        get_string('settings_meta_disclaimer_desc', 'local_zsk_ai_generated'),
        1
    ));

    $settings->add(new admin_setting_configtextarea(
        'local_zsk_ai_generated/learner_notice',
        get_string('settings_learner_notice', 'local_zsk_ai_generated'),
        get_string('settings_learner_notice_desc', 'local_zsk_ai_generated'),
        '',
        PARAM_TEXT
    ));

    $settings->add(new admin_setting_configselect(
        'local_zsk_ai_generated/meta_course_activity_display',
        get_string('settings_meta_course_activity', 'local_zsk_ai_generated'),
        get_string('settings_meta_course_activity_desc', 'local_zsk_ai_generated'),
        'no_view',
        [
            'off' => get_string('settings_meta_course_activity_off', 'local_zsk_ai_generated'),
            'no_view' => get_string('settings_meta_course_activity_no_view', 'local_zsk_ai_generated'),
            'always' => get_string('settings_meta_course_activity_always', 'local_zsk_ai_generated'),
        ]
    ));

    $settings->add(new admin_setting_heading(
        'local_zsk_ai_generated/compliance_heading',
        get_string('settings_compliance_heading', 'local_zsk_ai_generated'),
        get_string('settings_compliance_heading_desc', 'local_zsk_ai_generated')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/audit_log_enabled',
        get_string('settings_audit_log_enabled', 'local_zsk_ai_generated'),
        get_string('settings_audit_log_enabled_desc', 'local_zsk_ai_generated'),
        1
    ));

    $settings->add(new admin_setting_heading(
        'local_zsk_ai_generated/submission_heading',
        get_string('settings_submission_heading', 'local_zsk_ai_generated'),
        get_string('settings_submission_heading_desc', 'local_zsk_ai_generated')
    ));

    $settings->add(new admin_setting_configcheckbox(
        'local_zsk_ai_generated/submission_transparency_enabled',
        get_string('settings_submission_transparency_enabled', 'local_zsk_ai_generated'),
        get_string('settings_submission_transparency_enabled_desc', 'local_zsk_ai_generated'),
        1
    ));

    $defaultmodeoptions = [];
    foreach (\local_zsk_ai_generated\submission\activity_mode::get_options() as $value => $stringid) {
        $defaultmodeoptions[$value] = get_string($stringid, 'local_zsk_ai_generated');
    }

    $settings->add(new admin_setting_configselect(
        'local_zsk_ai_generated/submission_default_mode',
        get_string('settings_submission_default_mode', 'local_zsk_ai_generated'),
        get_string('settings_submission_default_mode_desc', 'local_zsk_ai_generated'),
        (string) \local_zsk_ai_generated\submission\activity_mode::OPTIONAL,
        $defaultmodeoptions
    ));

    $settings->add(new admin_setting_description(
        'local_zsk_ai_generated/submission_bridge_status',
        get_string('settings_submission_bridge_status', 'local_zsk_ai_generated'),
        \local_zsk_ai_generated\util\bridge_installer::get_status_html()
    ));

    $settings->add(new admin_setting_description(
        'local_zsk_ai_generated/submission_core_patch_status',
        get_string('settings_submission_core_patch_status', 'local_zsk_ai_generated'),
        \local_zsk_ai_generated\util\core_patcher::get_status_html()
    ));

    admin_nav::add_page($ADMIN, $settings);
}
