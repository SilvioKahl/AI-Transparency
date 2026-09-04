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

$candidates = array(
    $CFG->dirroot . '/mod/forum/classes/post_form.php',
    $CFG->dirroot . '/mod/forum/post_form.php',
);
foreach ($candidates as $candidate) {
    if (is_readable($candidate)) {
        require_once($candidate);
        break;
    }
}

if (!class_exists('mod_forum_post_form', false)) {
    throw new \coding_exception('mod_forum_post_form class not found after loading forum post form files.');
}

/**
 * Forum post form with KI transparency fields (no core post_form.php edits required).
 */
class forum_post_form extends \mod_forum_post_form {

    /**
     * @return void
     */
    protected function after_definition() {
        parent::after_definition();
        if (!class_exists(\local_zsk_ai_generated\submission\submission_integrator::class)) {
            return;
        }
        \local_zsk_ai_generated\submission\submission_integrator::extend_form(
            'forum',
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
            'forum',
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
