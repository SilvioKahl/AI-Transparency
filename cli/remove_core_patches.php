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

$help = "Remove core file patches inserted by local_zsk_ai_generated.\n\n"
    . "Use this to recover from broken mod/forum/post.php or similar after patch issues.\n"
    . "After removal, re-apply with apply_core_patches.php once the full plugin is deployed.\n";

list($options, $unrecognized) = cli_get_params(['help' => false], ['h' => 'help']);

if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)));
}

if ($options['help']) {
    cli_writeln($help);
    exit(0);
}

require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/util/core_patcher.php');

cli_writeln('Removing core patches...');
$ok = \local_zsk_ai_generated\util\core_patcher::remove_all();

if ($ok) {
    cli_writeln('Core patches removed. Verify with: php -l mod/forum/post.php');
    exit(0);
}

cli_writeln('Patch removal finished with issues. Check mod/forum/post.php manually.');
exit(1);
