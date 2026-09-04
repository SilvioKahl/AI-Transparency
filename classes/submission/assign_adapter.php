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
 * mod_assign integration for student submission transparency.
 */
class assign_adapter {

    /**
     * @param assign $assignment
     * @return int
     */
    public static function get_activity_mode(\assign $assignment): int {
        $cm = $assignment->get_course_module();
        return activity_mode::get_for_cmid((int) $cm->id);
    }

    /**
     * @param assign $assignment
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @param stdClass|null $submission
     * @param int $userid
     * @return bool
     */
    public static function add_submission_form_elements(
        \assign $assignment,
        \MoodleQuickForm $mform,
        \stdClass $data,
        ?\stdClass $submission,
        int $userid
    ): bool {
        $mode = self::get_activity_mode($assignment);
        if ($mode === activity_mode::DISABLED) {
            return false;
        }

        $context = $assignment->get_context();
        $submissionid = $submission ? (int) $submission->id : 0;
        $existing = null;
        if ($submissionid > 0) {
            $existing = transparency_service::get_submission_metadata(
                (int) $context->id,
                transparency_service::COMPONENT_ASSIGN,
                $submissionid,
                $userid
            );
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

        $hideif = [
            transparency_service::FIELD_USAGE_TYPES,
            transparency_service::FIELD_TOOL,
            transparency_service::FIELD_DESCRIPTION,
        ];
        foreach ($hideif as $fieldname) {
            $mform->hideIf($fieldname, transparency_service::FIELD_AI_USED, 'eq', 0);
        }

        return true;
    }

    /**
     * @param assign $assignment
     * @param stdClass $submission
     * @param stdClass $data
     * @param int $userid
     * @return string|null
     */
    public static function save_submission(
        \assign $assignment,
        \stdClass $submission,
        \stdClass $data,
        int $userid
    ): ?string {
        $mode = self::get_activity_mode($assignment);
        if ($mode === activity_mode::DISABLED) {
            return null;
        }

        $context = $assignment->get_context();
        $error = transparency_service::validate_submission_metadata(
            (int) $context->id,
            transparency_service::COMPONENT_ASSIGN,
            (int) $submission->id,
            $userid,
            $mode,
            $data
        );
        if ($error !== null) {
            return $error;
        }

        transparency_service::save_submission_metadata(
            (int) $context->id,
            transparency_service::COMPONENT_ASSIGN,
            (int) $submission->id,
            $userid,
            $data
        );

        return null;
    }

    /**
     * @param assign $assignment
     * @param stdClass $submission
     * @param int|null $vieweruserid
     * @return string
     */
    public static function render_for_view(
        \assign $assignment,
        \stdClass $submission,
        ?int $vieweruserid = null
    ): string {
        $context = $assignment->get_context();
        $meta = transparency_service::get_submission_metadata(
            (int) $context->id,
            transparency_service::COMPONENT_ASSIGN,
            (int) $submission->id,
            $vieweruserid
        );

        if (!$meta) {
            return '';
        }

        return renderer::render_submission_metadata($meta);
    }

    /**
     * @param assign $assignment
     * @param stdClass $submission
     * @param int $userid
     * @param stdClass $data
     * @return string|null
     */
    public static function validate_before_grading(
        \assign $assignment,
        \stdClass $submission,
        int $userid,
        \stdClass $data
    ): ?string {
        $mode = self::get_activity_mode($assignment);
        return transparency_service::validate_submission_metadata(
            (int) $assignment->get_context()->id,
            transparency_service::COMPONENT_ASSIGN,
            (int) $submission->id,
            $userid,
            $mode,
            $data
        );
    }
}
