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
 * Backup helper for local_zsk_ai_generated submission metadata.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Backup helper for submission transparency tables.
 */
class backup_local_zsk_ai_generated_submission_helper {

    /**
     * Define XML structure for submission transparency data.
     *
     * @param mixed|null $courseidvar backup::VAR_COURSEID when wiring sources
     * @return backup_nested_element
     */
    public static function define_submission_xml($courseidvar = null): backup_nested_element {
        $itemmeta = new backup_nested_element('submission_item_meta', ['id'], [
            'contextid', 'component', 'itemid', 'userid', 'aiused',
            'usagetypes', 'tool', 'description', 'timecreated', 'timemodified',
        ]);

        $itemmetas = new backup_nested_element('submission_item_metas');
        $itemmetas->add_child($itemmeta);

        $cmconfig = new backup_nested_element('submission_cm_config', ['id'], [
            'courseid', 'cmid', 'submissionmode', 'timemodified',
        ]);

        $cmconfigs = new backup_nested_element('submission_cm_configs');
        $cmconfigs->add_child($cmconfig);

        $root = new backup_nested_element('zsk_ai_submission');
        $root->add_child($itemmetas);
        $root->add_child($cmconfigs);

        if ($courseidvar !== null) {
            self::set_submission_sources($itemmeta, $cmconfig, $courseidvar);
        }

        return $root;
    }

    /**
     * Attach SQL sources and ID annotations to submission elements.
     *
     * @param backup_nested_element $itemmeta
     * @param backup_nested_element $cmconfig
     * @param mixed $courseidvar backup::VAR_COURSEID or concrete id
     * @return void
     */
    public static function set_submission_sources(
        backup_nested_element $itemmeta,
        backup_nested_element $cmconfig,
        $courseidvar
    ): void {
        // CONTEXT_MODULE must be inlined: set_source_sql treats numeric params as
        // structure element paths (error baseelementincorrectfinalorattribute / $a=70).
        $itemmeta->set_source_sql(
            'SELECT im.*
               FROM {local_zsk_ai_generated_item_meta} im
               JOIN {context} ctx ON ctx.id = im.contextid
               JOIN {course_modules} cm ON cm.id = ctx.instanceid
                    AND ctx.contextlevel = ' . CONTEXT_MODULE . '
              WHERE cm.course = ?',
            [$courseidvar]
        );
        $itemmeta->annotate_ids('context', 'contextid');
        $itemmeta->annotate_ids('user', 'userid');

        $cmconfig->set_source_table('local_zsk_ai_generated_cm_config', ['courseid' => $courseidvar]);
        $cmconfig->annotate_ids('course_module', 'cmid');
    }
}
