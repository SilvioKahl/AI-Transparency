<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');

use local_zsk_ai_generated\util\bridge_installer;

$help = "Deploy assignsubmission_zskassign bridge to mod/assign/submission/zskassign/\n\n"
    . "Run after installing or updating local_zsk_ai_generated when submission types are missing.\n";

list($options, $unrecognized) = cli_get_params(['help' => false], ['h' => 'help']);

if ($options['help']) {
    echo $help;
    exit(0);
}

require_login();
if (!is_siteadmin()) {
    cli_error('Admin only.');
}

$before = bridge_installer::get_status();
cli_writeln('Before: ' . $before['status']);
cli_writeln($before['message']);

if (bridge_installer::remove_misplaced_install()) {
    cli_writeln('Removed misplaced mod/zskassign/ install.');
}

if (!bridge_installer::install_or_upgrade()) {
    $after = bridge_installer::get_status();
    cli_error('Deploy failed: ' . $after['message']);
}

$after = bridge_installer::get_status();
cli_writeln('After: ' . $after['status']);
cli_writeln($after['message']);
cli_writeln('');
cli_writeln('Next: open Site administration → Notifications to register assignsubmission_zskassign.');
