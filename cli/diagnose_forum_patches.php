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

$help = "Diagnose forum core patches and form class loading.\n";

list($options, $unrecognized) = cli_get_params(array('help' => false), array('h' => 'help'));

if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)));
}

if ($options['help']) {
    cli_writeln($help);
    exit(0);
}

require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/util/core_patcher.php');

$files = array(
    'mod/forum/post.php',
    'mod/forum/classes/local/renderers/discussion_list.php',
);

foreach ($files as $file) {
    $path = $CFG->dirroot . '/' . $file;
    cli_writeln('--- ' . $file . ' ---');
    if (!file_exists($path)) {
        cli_writeln('MISSING');
        continue;
    }

    $output = array();
    $exitcode = 1;
    exec('php -l ' . escapeshellarg($path) . ' 2>&1', $output, $exitcode);
    cli_writeln('php -l: ' . ($exitcode === 0 ? 'OK' : implode(' ', $output)));

    $lines = file($path);
    foreach ($lines as $num => $line) {
        if (strpos($line, 'mformpost') !== false || strpos($line, 'ZSK-AI') !== false) {
            cli_writeln(sprintf('%d: %s', $num + 1, rtrim($line)));
        }
    }
}

cli_writeln('--- classes ---');
cli_writeln('mod_forum_post_form: ' . (class_exists('mod_forum_post_form') ? 'yes' : 'no'));
cli_writeln('local_zsk_ai_generated\\form\\forum_post_form: ' .
    (class_exists('local_zsk_ai_generated\\form\\forum_post_form') ? 'yes' : 'no'));

$postformpaths = array(
    $CFG->dirroot . '/mod/forum/classes/post_form.php',
    $CFG->dirroot . '/mod/forum/post_form.php',
);
foreach ($postformpaths as $path) {
    cli_writeln('post_form path: ' . $path . ' => ' . (file_exists($path) ? 'exists' : 'missing'));
}

$status = \local_zsk_ai_generated\util\core_patcher::get_status();
cli_writeln('--- patch status ---');
cli_writeln('OK: ' . ($status['ok'] ? 'yes' : 'no'));
if (!$status['ok']) {
    cli_writeln('Missing: ' . implode(', ', $status['missing']));
}

exit(0);
