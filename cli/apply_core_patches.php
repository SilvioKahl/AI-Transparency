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



$help = "Apply core file patches for submission transparency (Forum, Glossary, Wiki, Database, Workshop).\n\n"

    . "Options:\n"

    . "--status   Show patch status only\n"
    . "--remove   Remove all core patches (emergency recovery)\n";



list($options, $unrecognized) = cli_get_params(['help' => false, 'status' => false, 'remove' => false], ['h' => 'help']);



if ($unrecognized) {

    $unrecognized = implode("\n  ", $unrecognized);

    cli_error(get_string('cliunknowoption', 'admin', $unrecognized));

}



if ($options['help']) {

    cli_writeln($help);

    exit(0);

}



require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/util/core_patcher.php');



if ($options['status']) {

    $status = \local_zsk_ai_generated\util\core_patcher::get_status();

    cli_writeln('OK: ' . ($status['ok'] ? 'yes' : 'no'));

    if (!$status['ok']) {

        cli_writeln('Missing: ' . implode(', ', $status['missing']));

    }

    exit($status['ok'] ? 0 : 1);

}



if ($options['remove']) {

    cli_writeln('Removing core patches...');

    $ok = \local_zsk_ai_generated\util\core_patcher::remove_all();

    exit($ok ? 0 : 1);

}



cli_writeln('Applying core patches...');

$ok = \local_zsk_ai_generated\util\core_patcher::apply_all();

$status = \local_zsk_ai_generated\util\core_patcher::get_status();



if ($ok && $status['ok']) {

    cli_writeln('Core patches applied successfully.');

    exit(0);

}



cli_writeln('Core patch application finished with issues.');

if (!$status['ok']) {

    cli_writeln('Missing: ' . implode(', ', $status['missing']));

}

exit(1);

