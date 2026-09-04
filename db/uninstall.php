<?php
// This file is part of Moodle - http://moodle.org/

/**
 * Uninstall hook for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * @return bool
 */
function xmldb_local_zsk_ai_generated_uninstall() {
    \local_zsk_ai_generated\util\bridge_installer::uninstall_if_managed();
    return true;
}
