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

$help = "Restore mod/forum/post.php from the official Moodle GitHub branch matching this site.\n\n"
    . "Use when post.php is broken (php -l fails) after patch removal.\n\n"
    . "Options:\n"
    . "--force   Overwrite even if current file passes php -l\n";

list($options, $unrecognized) = cli_get_params(array('help' => false, 'force' => false), array('h' => 'help', 'f' => 'force'));

if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)));
}

if ($options['help']) {
    cli_writeln($help);
    exit(0);
}

require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/util/core_patcher.php');

$target = $CFG->dirroot . '/mod/forum/post.php';

if (!file_exists($target)) {
    cli_error('Missing file: mod/forum/post.php');
}

if (!$options['force'] && \local_zsk_ai_generated\util\core_patcher::is_php_syntax_valid($target)) {
    cli_writeln('mod/forum/post.php syntax is OK. Use --force to overwrite anyway.');
    exit(0);
}

$backup = $target . '.broken.' . date('YmdHis');
if (!copy($target, $backup)) {
    cli_error('Could not create backup: ' . $backup);
}

$branch = \local_zsk_ai_generated\util\core_patcher::get_moodle_github_branch();
cli_writeln('Restoring mod/forum/post.php from GitHub branch ' . $branch . ' ...');
cli_writeln('Backup written to: ' . $backup);

$ok = \local_zsk_ai_generated\util\core_patcher::restore_core_file_from_github('mod/forum/post.php');
if (!$ok) {
    cli_error('Restore failed. Check internet access and Moodle release ' . $CFG->release);
}

cli_writeln('Restore successful.');
cli_writeln('Next steps:');
cli_writeln('  php local/zsk_ai_generated/cli/apply_core_patches.php');
cli_writeln('  php local/zsk_ai_generated/cli/apply_core_patches.php --status');
cli_writeln('  php admin/cli/purge_caches.php');

exit(0);
