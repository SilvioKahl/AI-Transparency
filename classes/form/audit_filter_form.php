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
 * Filter form for the audit log.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated\form;

defined('MOODLE_INTERNAL') || die();

require_once($GLOBALS['CFG']->libdir . '/formslib.php');

use local_zsk_ai_generated\audit;

/**
 * Audit log filter form.
 */
class audit_filter_form extends \moodleform {

    /**
     * @return void
     */
    protected function definition(): void {
        $mform = $this->_form;

        $mform->addElement('date_selector', 'datefrom', get_string('filter_datefrom', 'local_zsk_ai_generated'), ['optional' => true]);
        $mform->addElement('date_selector', 'dateto', get_string('filter_dateto', 'local_zsk_ai_generated'), ['optional' => true]);

        $actions = ['' => get_string('filter_any', 'local_zsk_ai_generated')];
        foreach (audit::get_action_options() as $key => $stringid) {
            $actions[$key] = get_string($stringid, 'local_zsk_ai_generated');
        }
        $mform->addElement('select', 'action', get_string('audit_col_action', 'local_zsk_ai_generated'), $actions);

        $targets = [
            '' => get_string('filter_any', 'local_zsk_ai_generated'),
            'course' => get_string('dashboard_target_course', 'local_zsk_ai_generated'),
            'activity' => get_string('dashboard_target_activity', 'local_zsk_ai_generated'),
        ];
        $mform->addElement('select', 'targettype', get_string('dashboard_col_target', 'local_zsk_ai_generated'), $targets);

        $courses = ['' => get_string('filter_any', 'local_zsk_ai_generated')];
        foreach (get_courses() as $course) {
            if ((int) $course->id === SITEID) {
                continue;
            }
            $courses[$course->id] = format_string($course->fullname);
        }
        $mform->addElement('select', 'courseid', get_string('dashboard_col_course', 'local_zsk_ai_generated'), $courses);

        $mform->addElement(
            'autocomplete',
            'userid',
            get_string('audit_col_user', 'local_zsk_ai_generated'),
            [],
            [
                'multiple' => false,
                'ajax' => 'core_user/form_user_selector',
                'casesensitive' => false,
                'showsuggestions' => true,
                'valuehtmlcallback' => [\local_zsk_ai_generated\meta::class, 'format_reviewer_name'],
            ]
        );

        $buttonarray = [];
        $buttonarray[] = $mform->createElement('submit', 'submitbutton', get_string('filter_apply', 'local_zsk_ai_generated'));
        $buttonarray[] = $mform->createElement('submit', 'exportbutton', get_string('export_csv', 'local_zsk_ai_generated'));
        $mform->addGroup($buttonarray, 'buttonar', '', ' ', false);
    }
}
