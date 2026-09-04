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
 * Activity (course module) edit form integration.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated;

defined('MOODLE_INTERNAL') || die();

/**
 * Activity (course module) edit form integration.
 */
class activity_form {

    /** @var string Form element name */
    public const FIELD = 'local_zsk_ai_generated_activity_flag';

    /**
     * @param \moodleform_mod $formwrapper
     * @param \MoodleQuickForm $mform
     * @return void
     */
    public static function add_form_elements(\moodleform_mod $formwrapper, \MoodleQuickForm $mform): void {
        if ($mform->elementExists(self::FIELD) || $mform->elementExists('local_zsk_ai_generated_activity_info')) {
            return;
        }

        $course = $formwrapper->get_course();
        if (!empty($course->id) && local_zsk_ai_generated_is_course_flagged((int) $course->id)) {
            $mform->addElement(
                'static',
                'local_zsk_ai_generated_activity_info',
                get_string('activity_form_heading', 'local_zsk_ai_generated'),
                get_string('activity_form_course_flagged', 'local_zsk_ai_generated')
            );
            return;
        }

        $cm = $formwrapper->get_coursemodule();
        $cmid = !empty($cm->id) ? (int) $cm->id : 0;
        if (!\local_zsk_ai_generated\util\license::can_set_cm_flagged($cmid, true)) {
            $mform->addElement(
                'static',
                'local_zsk_ai_generated_activity_info',
                get_string('activity_form_heading', 'local_zsk_ai_generated'),
                get_string('form_limit_reached', 'local_zsk_ai_generated', \local_zsk_ai_generated\util\license::get_free_marking_limit())
            );
            return;
        }

        $mform->addElement(
            'header',
            'local_zsk_ai_generated_activity_header',
            get_string('activity_form_heading', 'local_zsk_ai_generated')
        );
        $mform->addElement(
            'advcheckbox',
            self::FIELD,
            get_string('activity_form_label', 'local_zsk_ai_generated'),
            get_string('activity_form_help', 'local_zsk_ai_generated')
        );
        $mform->setType(self::FIELD, PARAM_INT);
        meta::add_form_elements($mform, self::FIELD);
    }

    /**
     * @param \moodleform_mod $formwrapper
     * @param \MoodleQuickForm $mform
     * @return void
     */
    public static function set_form_defaults(\moodleform_mod $formwrapper, \MoodleQuickForm $mform): void {
        if (!$mform->elementExists(self::FIELD)) {
            return;
        }

        $cm = $formwrapper->get_coursemodule();
        if (empty($cm->id)) {
            return;
        }

        $mform->setDefault(self::FIELD, (int) local_zsk_ai_generated_is_cm_flagged((int) $cm->id));
        $course = $formwrapper->get_course();
        meta::set_form_defaults($mform, (int) $course->id, (int) $cm->id);
    }

    /**
     * @param \stdClass $moduleinfo
     * @param \stdClass $course
     * @return \stdClass
     */
    public static function save_from_moduleinfo(\stdClass $moduleinfo, \stdClass $course): \stdClass {
        if (empty($moduleinfo->coursemodule) || empty($course->id)) {
            return $moduleinfo;
        }

        $cmid = (int) $moduleinfo->coursemodule;
        $flagged = !empty($moduleinfo->{self::FIELD});
        if ($flagged && !\local_zsk_ai_generated\util\license::can_set_cm_flagged($cmid, true)) {
            return $moduleinfo;
        }

        local_zsk_ai_generated_set_cm_flagged((int) $course->id, $cmid, $flagged);
        meta::save_from_form_data($moduleinfo, (int) $course->id, $cmid, $flagged);

        return $moduleinfo;
    }
}
