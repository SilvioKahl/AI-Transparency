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

 * Shared MoodleQuickForm elements and validation for student AI transparency.

 */

class submission_form_helper {



    /**

     * @param \MoodleQuickForm $mform

     * @param int $cmid

     * @param string $component

     * @param int $itemid

     * @param int $userid

     * @param int $mode

     * @return bool True when fields were added.

     */

    public static function add_form_elements(

        \MoodleQuickForm $mform,

        int $cmid,

        string $component,

        int $itemid,

        int $userid,

        int $mode

    ): bool {

        if ($mode === activity_mode::DISABLED || !transparency_service::is_feature_enabled()) {

            return false;

        }



        if ($mform->elementExists('zsk_ai_generated_submission_header')) {

            return false;

        }



        $existing = null;

        if ($itemid > 0) {

            $context = \context_module::instance($cmid, IGNORE_MISSING);

            if ($context) {

                $existing = transparency_service::get_submission_metadata(

                    (int) $context->id,

                    $component,

                    $itemid,

                    $userid

                );

            }

        }



        $mform->addElement(

            'header',

            'zsk_ai_generated_submission_header',

            get_string('submission_form_heading', 'local_zsk_ai_generated')

        );



        $options = [

            0 => get_string('submission_ai_used_no', 'local_zsk_ai_generated'),

            1 => get_string('submission_ai_used_yes', 'local_zsk_ai_generated'),

        ];

        $mform->addElement(

            'select',

            transparency_service::FIELD_AI_USED,

            get_string('submission_ai_used', 'local_zsk_ai_generated'),

            $options

        );

        $mform->setType(transparency_service::FIELD_AI_USED, PARAM_INT);

        $mform->setDefault(transparency_service::FIELD_AI_USED, $existing ? (int) $existing->aiused : 0);



        $usageoptions = [];

        foreach (usage_types::get_options() as $key => $stringid) {

            $usageoptions[$key] = get_string($stringid, 'local_zsk_ai_generated');

        }

        $mform->addElement(

            'select',

            transparency_service::FIELD_USAGE_TYPES,

            get_string('submission_usage_heading', 'local_zsk_ai_generated'),

            $usageoptions,

            ['multiple' => true, 'size' => min(7, count($usageoptions))]

        );

        $mform->setType(transparency_service::FIELD_USAGE_TYPES, PARAM_TEXT);

        if ($existing && !empty($existing->usagetypeslist)) {

            $mform->setDefault(transparency_service::FIELD_USAGE_TYPES, $existing->usagetypeslist);

        }



        $mform->addElement(

            'text',

            transparency_service::FIELD_TOOL,

            get_string('submission_tool', 'local_zsk_ai_generated'),

            ['size' => 60, 'maxlength' => 255]

        );

        $mform->setType(transparency_service::FIELD_TOOL, PARAM_TEXT);

        if ($existing) {

            $mform->setDefault(transparency_service::FIELD_TOOL, $existing->tool);

        }



        $mform->addElement(

            'textarea',

            transparency_service::FIELD_DESCRIPTION,

            get_string('submission_description', 'local_zsk_ai_generated'),

            ['rows' => 4, 'cols' => 60]

        );

        $mform->setType(transparency_service::FIELD_DESCRIPTION, PARAM_TEXT);

        if ($existing) {

            $mform->setDefault(transparency_service::FIELD_DESCRIPTION, $existing->description);

        }



        foreach ([

            transparency_service::FIELD_USAGE_TYPES,

            transparency_service::FIELD_TOOL,

            transparency_service::FIELD_DESCRIPTION,

        ] as $fieldname) {

            $mform->hideIf($fieldname, transparency_service::FIELD_AI_USED, 'eq', 0);

        }



        return true;

    }



    /**

     * @param int $cmid

     * @param string $component

     * @param int $itemid

     * @param int $userid

     * @param int $mode

     * @return string HTML for non-moodleform modules (mod_data).

     */

    public static function render_static_fields_html(

        int $cmid,

        string $component,

        int $itemid,

        int $userid,

        int $mode

    ): string {

        if ($mode === activity_mode::DISABLED || !transparency_service::is_feature_enabled()) {

            return '';

        }



        require_once($GLOBALS['CFG']->libdir . '/formslib.php');



        $form = new \MoodleQuickForm('zsk_ai_submission_static', 'POST', '');

        self::add_form_elements($form, $cmid, $component, $itemid, $userid, $mode);



        ob_start();

        $form->display();

        $html = ob_get_clean();



        return \html_writer::div($html, 'local-zsk-ai-submission-static-form mb-3');

    }



    /**

     * @param int $mode

     * @param object|array $data

     * @return array<string, string>

     */

    public static function validate_form_data(int $mode, $data): array {

        if ($mode === activity_mode::DISABLED) {

            return [];

        }



        $data = (object) (is_array($data) ? $data : (array) $data);

        $error = transparency_service::validate_submission_metadata(0, '', 0, 0, $mode, $data);

        if ($error === null) {

            return [];

        }



        $field = transparency_service::FIELD_AI_USED;

        if (!empty($data->{transparency_service::FIELD_AI_USED})) {

            $tool = trim((string) ($data->{transparency_service::FIELD_TOOL} ?? ''));

            $usage = usage_types::normalize_list($data->{transparency_service::FIELD_USAGE_TYPES} ?? []);

            if ($usage === []) {

                $field = transparency_service::FIELD_USAGE_TYPES;

            } else if ($tool === '') {

                $field = transparency_service::FIELD_TOOL;

            } else {

                $field = transparency_service::FIELD_DESCRIPTION;

            }

        }



        return [$field => $error];

    }



    /**

     * @param int $contextid

     * @param string $component

     * @param int $itemid

     * @param int $userid

     * @param int $mode

     * @param object|array $data

     * @return string|null Error message.

     */

    public static function save_from_data(

        int $contextid,

        string $component,

        int $itemid,

        int $userid,

        int $mode,

        $data

    ): ?string {

        if ($mode === activity_mode::DISABLED || $itemid <= 0) {

            return null;

        }



        $error = transparency_service::validate_submission_metadata(

            $contextid,

            $component,

            $itemid,

            $userid,

            $mode,

            $data

        );

        if ($error !== null) {

            return $error;

        }



        transparency_service::save_submission_metadata(

            $contextid,

            $component,

            $itemid,

            $userid,

            $data

        );



        return null;

    }



    /**

     * @param int $contextid

     * @param string $component

     * @param int $itemid

     * @param int|null $owneruserid

     * @return string

     */

    public static function render_for_view(

        int $contextid,

        string $component,

        int $itemid,

        ?int $owneruserid = null

    ): string {

        $meta = transparency_service::get_submission_metadata(

            $contextid,

            $component,

            $itemid,

            $owneruserid

        );



        if (!$meta) {

            return '';

        }



        return renderer::render_submission_metadata($meta);

    }

    /**
     * Whether the current HTTP request contains submission transparency fields.
     *
     * @return bool
     */
    public static function submission_fields_in_request(): bool {
        return array_key_exists(transparency_service::FIELD_AI_USED, $_POST);
    }

    /**
     * @return object
     */
    public static function get_request_submission_data(): object {
        $data = (object) $_POST;
        foreach ([
            transparency_service::FIELD_AI_USED,
            transparency_service::FIELD_USAGE_TYPES,
            transparency_service::FIELD_TOOL,
            transparency_service::FIELD_DESCRIPTION,
        ] as $field) {
            if (array_key_exists($field, $_POST)) {
                $data->{$field} = $_POST[$field];
            }
        }

        return $data;
    }

    /**
     * @param string $modname
     * @param int $cmid
     * @param int $itemid
     * @param int $userid
     * @return void
     */
    public static function save_submission_from_request(string $modname, int $cmid, int $itemid, int $userid): void {
        if (!self::submission_fields_in_request() || $itemid <= 0 || $cmid <= 0) {
            return;
        }

        $customdata = self::build_customdata_for_mod($modname, $cmid, $itemid);
        submission_integrator::save_item(
            $modname,
            $itemid,
            $userid,
            $customdata,
            self::get_request_submission_data()
        );
    }

    /**
     * @param string $modname
     * @param int $cmid
     * @param int $itemid
     * @return array
     */
    public static function build_customdata_for_mod(string $modname, int $cmid, int $itemid): array {
        switch ($modname) {
            case 'forum':
                return [
                    'cm' => (object) ['id' => $cmid],
                    'post' => (object) ['id' => $itemid],
                ];
            case 'glossary':
                return [
                    'cmid' => $cmid,
                    'current' => (object) ['id' => $itemid],
                ];
            case 'wiki':
                return [
                    'cmid' => $cmid,
                    'pageid' => $itemid,
                    'contextid' => (int) \context_module::instance($cmid)->id,
                ];
            case 'workshop':
                return [
                    'cmid' => $cmid,
                    'workshop' => (object) ['cm' => (object) ['id' => $cmid]],
                    'current' => (object) ['id' => $itemid],
                ];
            default:
                return ['cmid' => $cmid];
        }
    }

}

