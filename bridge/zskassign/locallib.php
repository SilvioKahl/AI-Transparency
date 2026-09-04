<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Assignment submission plugin bridging to local_zsk_ai_generated.
 *
 * @package   assignsubmission_zskassign
 * @copyright 2025 Silvio Kuhn
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

use local_zsk_ai_generated\submission\activity_mode;
use local_zsk_ai_generated\submission\assign_adapter;
use local_zsk_ai_generated\submission\transparency_service;

/**
 * Thin assign submission plugin delegating to local_zsk_ai_generated.
 */
class assign_submission_zskassign extends assign_submission_plugin {

    /**
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_zskassign');
    }

    /**
     * @return bool
     */
    public function is_enabled() {
        if (!transparency_service::is_feature_enabled()) {
            return false;
        }

        return parent::is_enabled();
    }

    /**
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        if (!transparency_service::is_feature_enabled()) {
            return;
        }

        $cm = $this->assignment->get_course_module();
        $mode = activity_mode::get_for_cmid((int) $cm->id);
        $options = [];
        foreach (activity_mode::get_options() as $value => $stringid) {
            $options[$value] = get_string($stringid, 'local_zsk_ai_generated');
        }

        $mform->addElement(
            'select',
            'assignsubmission_zskassign_mode',
            get_string('submission_mode_label', 'local_zsk_ai_generated'),
            $options
        );
        $mform->addHelpButton(
            'assignsubmission_zskassign_mode',
            'submission_mode_help',
            'local_zsk_ai_generated'
        );
        $mform->setDefault('assignsubmission_zskassign_mode', $mode);
        $mform->disabledIf(
            'assignsubmission_zskassign_mode',
            'assignsubmission_zskassign_enabled',
            'notchecked'
        );
    }

    /**
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        if (!transparency_service::is_feature_enabled()) {
            return true;
        }

        $cm = $this->assignment->get_course_module();
        $course = $this->assignment->get_course();
        $mode = activity_mode::DISABLED;
        if (!empty($data->assignsubmission_zskassign_enabled)) {
            $mode = activity_mode::normalize($data->assignsubmission_zskassign_mode ?? activity_mode::DISABLED);
        }

        activity_mode::save_for_cmid((int) $course->id, (int) $cm->id, $mode);
        $this->set_config('submissionmode', $mode);

        return true;
    }

    /**
     * @param stdClass|null $submissionorgrade
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @param int $userid
     * @return bool
     */
    public function get_form_elements_for_user($submissionorgrade, MoodleQuickForm $mform, stdClass $data, $userid) {
        if (!transparency_service::is_feature_enabled()) {
            return false;
        }

        $mode = assign_adapter::get_activity_mode($this->assignment);
        if ($mode === activity_mode::DISABLED) {
            return false;
        }

        $submission = $submissionorgrade instanceof stdClass ? $submissionorgrade : null;
        return assign_adapter::add_submission_form_elements(
            $this->assignment,
            $mform,
            $data,
            $submission,
            (int) $userid
        );
    }

    /**
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        if (!transparency_service::is_feature_enabled()) {
            return true;
        }

        $mode = assign_adapter::get_activity_mode($this->assignment);
        if ($mode === activity_mode::DISABLED) {
            return true;
        }

        $error = assign_adapter::save_submission(
            $this->assignment,
            $submission,
            $data,
            (int) $submission->userid
        );

        if ($error !== null) {
            throw new moodle_exception('error', 'local_zsk_ai_generated', '', $error);
        }

        return true;
    }

    /**
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $meta = transparency_service::get_submission_metadata(
            (int) $this->assignment->get_context()->id,
            transparency_service::COMPONENT_ASSIGN,
            (int) $submission->id,
            (int) $submission->userid
        );

        return $meta === null;
    }

    /**
     * @param stdClass $submission
     * @param bool $showviewlink
     * @return string
     */
    public function view_summary(stdClass $submission, & $showviewlink) {
        $showviewlink = false;
        return assign_adapter::render_for_view(
            $this->assignment,
            $submission,
            (int) $submission->userid
        );
    }

    /**
     * @param stdClass $submission
     * @return string
     */
    public function view(stdClass $submission) {
        return assign_adapter::render_for_view(
            $this->assignment,
            $submission,
            (int) $submission->userid
        );
    }

    /**
     * @param stdClass $submission
     * @return bool
     */
    public function remove(stdClass $submission) {
        transparency_service::delete_submission_metadata(
            (int) $this->assignment->get_context()->id,
            transparency_service::COMPONENT_ASSIGN,
            (int) $submission->id,
            (int) $submission->userid
        );

        return true;
    }
}
