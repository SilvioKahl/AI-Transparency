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

 * Activity edit form: submission transparency mode for supported modules.

 */

class submission_activity_form {



    /**

     * @param \moodleform_mod $formwrapper

     * @param \MoodleQuickForm $mform

     * @return void

     */

    public static function add_form_elements(\moodleform_mod $formwrapper, \MoodleQuickForm $mform): void {

        if (!transparency_service::is_feature_enabled()) {

            return;

        }



        $modname = self::get_modname($formwrapper);

        if ($modname === '' || !submission_integrator::is_supported_modname($modname)) {

            return;

        }



        if ($mform->elementExists(activity_mode::FIELD)) {

            return;

        }



        $options = [];

        foreach (activity_mode::get_options() as $value => $stringid) {

            $options[$value] = get_string($stringid, 'local_zsk_ai_generated');

        }



        $mform->addElement(

            'header',

            'local_zsk_ai_submission_header',

            get_string('submission_activity_heading', 'local_zsk_ai_generated')

        );

        $mform->addElement(

            'select',

            activity_mode::FIELD,

            get_string('submission_mode_label', 'local_zsk_ai_generated'),

            $options

        );

        $mform->addHelpButton(activity_mode::FIELD, 'submission_mode_help', 'local_zsk_ai_generated');

        $mform->setType(activity_mode::FIELD, PARAM_INT);

    }



    /**

     * @param \moodleform_mod $formwrapper

     * @param \MoodleQuickForm $mform

     * @return void

     */

    public static function set_form_defaults(\moodleform_mod $formwrapper, \MoodleQuickForm $mform): void {

        if (!$mform->elementExists(activity_mode::FIELD)) {

            return;

        }



        $cm = $formwrapper->get_coursemodule();

        if (empty($cm->id)) {

            $mform->setDefault(activity_mode::FIELD, activity_mode::get_site_default());

            return;

        }



        $mform->setDefault(activity_mode::FIELD, activity_mode::get_for_cmid((int) $cm->id));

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



        $modname = $moduleinfo->modulename ?? '';

        if (!submission_integrator::is_supported_modname($modname)) {

            return $moduleinfo;

        }



        if (!property_exists($moduleinfo, activity_mode::FIELD)) {

            return $moduleinfo;

        }



        $mode = activity_mode::normalize($moduleinfo->{activity_mode::FIELD} ?? activity_mode::DISABLED);

        activity_mode::save_for_cmid((int) $course->id, (int) $moduleinfo->coursemodule, $mode);



        return $moduleinfo;

    }



    /**

     * @param \moodleform_mod $formwrapper

     * @return string

     */

    protected static function get_modname(\moodleform_mod $formwrapper): string {

        $current = $formwrapper->get_current();

        if (!empty($current->modulename)) {

            return (string) $current->modulename;

        }



        $cm = $formwrapper->get_coursemodule();

        if (!empty($cm->modname)) {

            return (string) $cm->modname;

        }



        return '';

    }

}

