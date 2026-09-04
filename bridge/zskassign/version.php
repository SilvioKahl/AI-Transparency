<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Version information for assignsubmission_zskassign.
 *
 * @package   assignsubmission_zskassign
 * @copyright 2025 Silvio Kuhn
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component   = 'assignsubmission_zskassign';
$plugin->version     = 2025070900;
$plugin->requires    = 2022112800;
$plugin->maturity    = MATURITY_STABLE;
$plugin->release     = '2.2.4';
$plugin->dependencies = [
    'local_zsk_ai_generated' => 2025060802,
];
