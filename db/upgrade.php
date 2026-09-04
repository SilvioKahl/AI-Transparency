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
 * Upgrade steps for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_zsk_ai_generated_upgrade($oldversion) {
    global $DB;

    if ($oldversion < 2025060501) {
        upgrade_plugin_savepoint(true, 2025060501, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060502) {
        $dbman = $DB->get_manager();
        if ($dbman->table_exists('local_aigenerated')) {
            $legacy = $DB->get_records('local_aigenerated', ['aigenerated' => 1]);
            foreach ($legacy as $record) {
                if ($DB->record_exists('local_zsk_ai_generated', ['courseid' => $record->courseid])) {
                    continue;
                }
                $DB->insert_record('local_zsk_ai_generated', (object) [
                    'courseid' => (int) $record->courseid,
                    'aigenerated' => 1,
                    'timemodified' => (int) $record->timemodified,
                ]);
            }
        }
        upgrade_plugin_savepoint(true, 2025060502, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060503) {
        upgrade_plugin_savepoint(true, 2025060503, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060504) {
        upgrade_plugin_savepoint(true, 2025060504, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060505) {
        upgrade_plugin_savepoint(true, 2025060505, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060506) {
        $dbman = $DB->get_manager();
        $table = new xmldb_table('local_zsk_ai_generated_activity');

        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('cmid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('aigenerated', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('cmid_unique', XMLDB_KEY_UNIQUE, ['cmid']);
            $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);

            $dbman->create_table($table);
        }

        if (get_config('local_zsk_ai_generated', 'badgepartial') === false) {
            set_config('badgepartial', 1, 'local_zsk_ai_generated');
        }

        upgrade_plugin_savepoint(true, 2025060506, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060507) {
        $defaults = [
            'license_server_url' => '',
            'license_grace_days' => '7',
            'license_key' => '',
        ];
        foreach ($defaults as $name => $value) {
            if (get_config('local_zsk_ai_generated', $name) === false) {
                set_config($name, $value, 'local_zsk_ai_generated');
            }
        }

        upgrade_plugin_savepoint(true, 2025060507, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060508) {
        upgrade_plugin_savepoint(true, 2025060508, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060509) {
        $dbman = $DB->get_manager();
        $table = new xmldb_table('local_zsk_ai_generated_meta');

        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('cmid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('ailevel', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, 'mostly_ai');
            $table->add_field('aitool', XMLDB_TYPE_CHAR, '50', null, null, null, null);
            $table->add_field('aitoolother', XMLDB_TYPE_CHAR, '255', null, null, null, null);
            $table->add_field('humanreviewer', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('disclaimer', XMLDB_TYPE_CHAR, '50', null, XMLDB_NOTNULL, null, 'none');
            $table->add_field('aicreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('usermodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('course_cm_unique', XMLDB_KEY_UNIQUE, ['courseid', 'cmid']);
            $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);

            $dbman->create_table($table);
        }

        $defaults = [
            'meta_ampel_enabled' => '1',
            'meta_tool_enabled' => '1',
            'meta_reviewer_enabled' => '1',
            'meta_disclaimer_enabled' => '1',
            'learner_notice' => '',
        ];
        foreach ($defaults as $name => $value) {
            if (get_config('local_zsk_ai_generated', $name) === false) {
                set_config($name, $value, 'local_zsk_ai_generated');
            }
        }

        upgrade_plugin_savepoint(true, 2025060509, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060510) {
        upgrade_plugin_savepoint(true, 2025060510, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060511) {
        upgrade_plugin_savepoint(true, 2025060511, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060512) {
        if (get_config('local_zsk_ai_generated', 'meta_course_activity_display') === false) {
            set_config('meta_course_activity_display', 'no_view', 'local_zsk_ai_generated');
        }

        upgrade_plugin_savepoint(true, 2025060512, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060513) {
        upgrade_plugin_savepoint(true, 2025060513, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060600) {
        $dbman = $DB->get_manager();
        $table = new xmldb_table('local_zsk_ai_generated_audit');

        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('cmid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('action', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('details', XMLDB_TYPE_TEXT, null, null, null, null, null);

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);

            $table->add_index('timecreated', XMLDB_INDEX_NOTUNIQUE, ['timecreated']);
            $table->add_index('courseid_timecreated', XMLDB_INDEX_NOTUNIQUE, ['courseid', 'timecreated']);
            $table->add_index('userid_timecreated', XMLDB_INDEX_NOTUNIQUE, ['userid', 'timecreated']);

            $dbman->create_table($table);
        }

        if (get_config('local_zsk_ai_generated', 'audit_log_enabled') === false) {
            set_config('audit_log_enabled', 1, 'local_zsk_ai_generated');
        }

        upgrade_plugin_savepoint(true, 2025060600, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060601) {
        $legacy = get_config('local_zsk_ai_generated', 'badgelabel');
        if ($legacy !== false && $legacy !== null && trim((string) $legacy) !== '') {
            if (get_config('local_zsk_ai_generated', 'badgelabel_de') === false
                    || trim((string) get_config('local_zsk_ai_generated', 'badgelabel_de')) === '') {
                set_config('badgelabel_de', trim((string) $legacy), 'local_zsk_ai_generated');
            }
        }

        foreach (['badgelabel_de', 'badgelabel_en'] as $name) {
            if (get_config('local_zsk_ai_generated', $name) === false) {
                set_config($name, '', 'local_zsk_ai_generated');
            }
        }

        upgrade_plugin_savepoint(true, 2025060601, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060602) {
        $current = get_config('local_zsk_ai_generated', 'badgelabel');
        $blocks = [];

        if ($current !== false && $current !== null && trim((string) $current) !== ''
                && preg_match('/\{mlang/i', (string) $current)) {
            $blocks = null;
        } else {
            $de = get_config('local_zsk_ai_generated', 'badgelabel_de');
            if ($de !== false && $de !== null && trim((string) $de) !== '') {
                $blocks[] = '{mlang de}' . trim((string) $de) . '{mlang}';
            } else if ($current !== false && $current !== null && trim((string) $current) !== '') {
                $blocks[] = '{mlang de}' . trim((string) $current) . '{mlang}';
            }

            $en = get_config('local_zsk_ai_generated', 'badgelabel_en');
            if ($en !== false && $en !== null && trim((string) $en) !== '') {
                $blocks[] = '{mlang en}' . trim((string) $en) . '{mlang}';
            }

            if ($blocks !== null && $blocks !== []) {
                set_config('badgelabel', implode("\n", $blocks), 'local_zsk_ai_generated');
            } else if (get_config('local_zsk_ai_generated', 'badgelabel') === false) {
                set_config('badgelabel', '', 'local_zsk_ai_generated');
            }
        }

        upgrade_plugin_savepoint(true, 2025060602, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060603) {
        unset_config('badgelabel', 'local_zsk_ai_generated');
        unset_config('badgelabel_de', 'local_zsk_ai_generated');
        unset_config('badgelabel_en', 'local_zsk_ai_generated');

        upgrade_plugin_savepoint(true, 2025060603, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060700) {
        upgrade_plugin_savepoint(true, 2025060700, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060800) {
        $dbman = $DB->get_manager();

        $table = new xmldb_table('local_zsk_ai_generated_item_meta');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('contextid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('component', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
            $table->add_field('itemid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('aiused', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('usagetypes', XMLDB_TYPE_TEXT, null, null, null, null, null);
            $table->add_field('tool', XMLDB_TYPE_CHAR, '255', null, null, null, null);
            $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
            $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('context_component_item_user', XMLDB_KEY_UNIQUE, ['contextid', 'component', 'itemid', 'userid']);

            $table->add_index('contextid_component_itemid', XMLDB_INDEX_NOTUNIQUE, ['contextid', 'component', 'itemid']);
            $table->add_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);

            $dbman->create_table($table);
        }

        $table = new xmldb_table('local_zsk_ai_generated_cm_config');
        if (!$dbman->table_exists($table)) {
            $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
            $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('cmid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
            $table->add_field('submissionmode', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0');
            $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

            $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
            $table->add_key('cmid_unique', XMLDB_KEY_UNIQUE, ['cmid']);
            $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);

            $dbman->create_table($table);
        }

        if (get_config('local_zsk_ai_generated', 'submission_transparency_enabled') === false) {
            set_config('submission_transparency_enabled', 1, 'local_zsk_ai_generated');
        }

        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();

        upgrade_plugin_savepoint(true, 2025060800, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060801) {
        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();
        upgrade_plugin_savepoint(true, 2025060801, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060802) {
        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();
        upgrade_plugin_savepoint(true, 2025060802, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060803) {
        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();
        upgrade_plugin_savepoint(true, 2025060803, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060804) {
        \local_zsk_ai_generated\util\bridge_installer::remove_misplaced_install();
        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();
        upgrade_plugin_savepoint(true, 2025060804, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060805) {
        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();
        upgrade_plugin_savepoint(true, 2025060805, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060806) {
        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();
        upgrade_plugin_savepoint(true, 2025060806, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060807) {
        upgrade_plugin_savepoint(true, 2025060807, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060808) {
        upgrade_plugin_savepoint(true, 2025060808, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060901) {
        \local_zsk_ai_generated\util\bridge_installer::install_or_upgrade();
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060901, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060910) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060910, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060911) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060911, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060912) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060912, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060913) {
        upgrade_plugin_savepoint(true, 2025060913, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060915) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060915, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060916) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060916, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060917) {
        \local_zsk_ai_generated\util\core_patcher::remove_all();
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060917, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060918) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060918, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060919) {
        \local_zsk_ai_generated\util\core_patcher::remove_all();
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060919, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060920) {
        upgrade_plugin_savepoint(true, 2025060920, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060921) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060921, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060922) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025060922, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025060923) {
        if (get_config('local_zsk_ai_generated', 'submission_default_mode') === false) {
            set_config('submission_default_mode', (string) \local_zsk_ai_generated\submission\activity_mode::OPTIONAL,
                'local_zsk_ai_generated');
        }
        upgrade_plugin_savepoint(true, 2025060923, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025061008) {
        \local_zsk_ai_generated\util\core_patcher::apply_all();
        upgrade_plugin_savepoint(true, 2025061008, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025061015) {
        upgrade_plugin_savepoint(true, 2025061015, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025061016) {
        upgrade_plugin_savepoint(true, 2025061016, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025061017) {
        upgrade_plugin_savepoint(true, 2025061017, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025070900) {
        upgrade_plugin_savepoint(true, 2025070900, 'local', 'zsk_ai_generated');
    }

    if ($oldversion < 2025090400) {
        // Fix course backup: CONTEXT_MODULE must not be passed as set_source_sql structure param.
        upgrade_plugin_savepoint(true, 2025090400, 'local', 'zsk_ai_generated');
    }

    return true;
}
