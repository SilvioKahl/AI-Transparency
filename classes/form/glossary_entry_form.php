<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_zsk_ai_generated\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/glossary/edit_form.php');

/**
 * Glossary entry form with KI transparency fields.
 */
class glossary_entry_form extends \mod_glossary_entry_form {

    /**
     * @return void
     */
    protected function after_definition() {
        parent::after_definition();
        if (!class_exists(\local_zsk_ai_generated\submission\submission_integrator::class)) {
            return;
        }
        \local_zsk_ai_generated\submission\submission_integrator::extend_form(
            'glossary',
            $this->_form,
            $this->_customdata
        );
    }

    /**
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (!class_exists(\local_zsk_ai_generated\submission\submission_integrator::class)) {
            return $errors;
        }
        $zskerrors = \local_zsk_ai_generated\submission\submission_integrator::validate_form(
            'glossary',
            $data,
            $files,
            $this->_customdata
        );
        if (!empty($zskerrors)) {
            $errors = array_merge($errors, $zskerrors);
        }
        return $errors;
    }
}
