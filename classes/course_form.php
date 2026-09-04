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
 * Course edit form integration.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated;

defined('MOODLE_INTERNAL') || die();

/**
 * Adds AI labelling fields to the course edit form.
 */
class course_form {

    /** @var string Form element name */
    public const FIELD = 'local_zsk_ai_generated_flag';

    /**
     * @param \MoodleQuickForm $mform
     * @return void
     */
    public static function add_form_elements(\MoodleQuickForm $mform): void {
        if ($mform->elementExists(self::FIELD)) {
            return;
        }

        $mform->addElement(
            'header',
            'local_zsk_ai_generated_header',
            get_string('form_heading', 'local_zsk_ai_generated')
        );
        $mform->addElement(
            'advcheckbox',
            self::FIELD,
            get_string('form_label', 'local_zsk_ai_generated'),
            get_string('form_help', 'local_zsk_ai_generated')
        );
        $mform->setType(self::FIELD, PARAM_INT);
        meta::add_form_elements($mform, self::FIELD);
    }

    /**
     * @param \course_edit_form $formwrapper
     * @param \MoodleQuickForm $mform
     * @return void
     */
    public static function apply_form_restrictions(\course_edit_form $formwrapper, \MoodleQuickForm $mform): void {
        if (!$mform->elementExists(self::FIELD)) {
            return;
        }

        $course = $formwrapper->get_course();
        if (empty($course->id)) {
            return;
        }

        $courseid = (int) $course->id;
        if (\local_zsk_ai_generated\util\license::can_set_course_flagged($courseid, true)) {
            return;
        }

        $mform->freeze(self::FIELD);
        if (!$mform->elementExists('local_zsk_ai_generated_limit_info')) {
            $mform->addElement(
                'static',
                'local_zsk_ai_generated_limit_info',
                '',
                get_string('form_limit_reached', 'local_zsk_ai_generated', \local_zsk_ai_generated\util\license::get_free_marking_limit())
            );
        }
    }

    /**
     * @param \course_edit_form $formwrapper
     * @param \MoodleQuickForm $mform
     * @return void
     */
    public static function set_form_defaults(\course_edit_form $formwrapper, \MoodleQuickForm $mform): void {
        if (!$mform->elementExists(self::FIELD)) {
            return;
        }

        $course = $formwrapper->get_course();
        if (empty($course->id)) {
            return;
        }

        $mform->setDefault(self::FIELD, (int) local_zsk_ai_generated_is_course_flagged((int) $course->id));
        meta::set_form_defaults($mform, (int) $course->id);
    }

    /**
     * @param \stdClass $data
     * @return void
     */
    public static function save_from_data(\stdClass $data): void {
        if (empty($data->id)) {
            return;
        }

        $flagged = !empty($data->{self::FIELD});
        if ($flagged && !\local_zsk_ai_generated\util\license::can_set_course_flagged((int) $data->id, true)) {
            return;
        }

        local_zsk_ai_generated_set_course_flagged((int) $data->id, $flagged);
        meta::save_from_form_data($data, (int) $data->id, 0, $flagged);
    }
}
