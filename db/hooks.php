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
 * Hook callbacks for local_zsk_ai_generated (Moodle 4.4+).
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [];

if (class_exists(\core\hook\output\before_standard_head_html_generation::class)) {
    $callbacks[] = [
        'hook' => \core\hook\output\before_standard_head_html_generation::class,
        'callback' => [\local_zsk_ai_generated\hook_callbacks::class, 'load_styles'],
    ];
}

if (class_exists(\core\hook\output\before_footer_html_generation::class)) {
    $callbacks[] = [
        'hook' => \core\hook\output\before_footer_html_generation::class,
        'callback' => [\local_zsk_ai_generated\hook_callbacks::class, 'inject_badges'],
    ];
    $callbacks[] = [
        'hook' => \core\hook\output\before_footer_html_generation::class,
        'callback' => [\local_zsk_ai_generated\hook_callbacks::class, 'inject_submission_display'],
    ];
}

if (class_exists(\core_course\hook\after_form_definition::class)) {
    $callbacks[] = [
        'hook' => \core_course\hook\after_form_definition::class,
        'callback' => [\local_zsk_ai_generated\hook_callbacks::class, 'extend_course_form'],
    ];
}

if (class_exists(\core_course\hook\after_form_definition_after_data::class)) {
    $callbacks[] = [
        'hook' => \core_course\hook\after_form_definition_after_data::class,
        'callback' => [\local_zsk_ai_generated\hook_callbacks::class, 'extend_course_form_after_data'],
    ];
}

if (class_exists(\core_course\hook\after_form_submission::class)) {
    $callbacks[] = [
        'hook' => \core_course\hook\after_form_submission::class,
        'callback' => [\local_zsk_ai_generated\hook_callbacks::class, 'save_course_form'],
    ];
}
