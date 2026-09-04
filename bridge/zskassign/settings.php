<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Admin settings for assignsubmission_zskassign.
 *
 * @package   assignsubmission_zskassign
 * @copyright 2025 Silvio Kuhn
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$settings->add(new admin_setting_configcheckbox(
    'assignsubmission_zskassign/default',
    new lang_string('default', 'assignsubmission_zskassign'),
    new lang_string('default_help', 'assignsubmission_zskassign'),
    1
));
