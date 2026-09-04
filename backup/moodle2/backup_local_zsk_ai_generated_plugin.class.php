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
 * Course backup for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/backup_local_zsk_ai_generated_submission_helper.class.php');

/**
 * Backup plugin class for course AI flags, metadata and submission config.
 */
class backup_local_zsk_ai_generated_plugin extends backup_local_plugin {

    /**
     * Define course plugin structure.
     *
     * @return backup_plugin_element
     */
    protected function define_course_plugin_structure() {
        $plugin = $this->get_plugin_element();
        $wrapper = new backup_nested_element($this->get_recommended_name());

        $courseflag = new backup_nested_element('course_flag', ['id'], [
            'courseid', 'aigenerated', 'timemodified',
        ]);

        $activities = new backup_nested_element('activities');
        $activity = new backup_nested_element('activity', ['id'], [
            'courseid', 'cmid', 'aigenerated', 'timemodified',
        ]);
        $activities->add_child($activity);

        $metas = new backup_nested_element('metas');
        $meta = new backup_nested_element('meta', ['id'], [
            'courseid', 'cmid', 'ailevel', 'aitool', 'aitoolother',
            'humanreviewer', 'disclaimer', 'aicreated', 'usermodified', 'timemodified',
        ]);
        $metas->add_child($meta);

        $submissionroot = backup_local_zsk_ai_generated_submission_helper::define_submission_xml(backup::VAR_COURSEID);

        $wrapper->add_child($courseflag);
        $wrapper->add_child($activities);
        $wrapper->add_child($metas);
        $wrapper->add_child($submissionroot);

        $plugin->add_child($wrapper);

        $courseflag->set_source_table('local_zsk_ai_generated', ['courseid' => backup::VAR_COURSEID]);

        $activity->set_source_table('local_zsk_ai_generated_activity', ['courseid' => backup::VAR_COURSEID]);
        $activity->annotate_ids('course_module', 'cmid');

        $meta->set_source_table('local_zsk_ai_generated_meta', ['courseid' => backup::VAR_COURSEID]);
        $meta->annotate_ids('course_module', 'cmid');
        $meta->annotate_ids('user', 'humanreviewer');
        $meta->annotate_ids('user', 'usermodified');

        return $plugin;
    }
}
