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

$help = "List stored KI transparency metadata for submissions.\n\n"
    . "Options:\n"
    . "--cmid=N     Filter by course module id\n"
    . "--courseid=N Filter by course id\n"
    . "--limit=N    Max rows (default 50)\n";

list($options, $unrecognized) = cli_get_params(
    array('help' => false, 'cmid' => 0, 'courseid' => 0, 'limit' => 50),
    array('h' => 'help')
);

if ($unrecognized) {
    cli_error(get_string('cliunknowoption', 'admin', implode("\n  ", $unrecognized)));
}

if ($options['help']) {
    cli_writeln($help);
    exit(0);
}

require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/submission/transparency_service.php');

global $DB;

$limit = max(1, (int) $options['limit']);
$params = array();
$where = '1=1';

if (!empty($options['cmid'])) {
    $cmid = (int) $options['cmid'];
    $context = context_module::instance($cmid, IGNORE_MISSING);
    if (!$context) {
        cli_error('Unknown cmid: ' . $cmid);
    }
    $where .= ' AND contextid = :contextid';
    $params['contextid'] = (int) $context->id;
} else if (!empty($options['courseid'])) {
    $courseid = (int) $options['courseid'];
    $sql = 'SELECT ctx.id
              FROM {context} ctx
              JOIN {course_modules} cm ON cm.id = ctx.instanceid AND ctx.contextlevel = :modulelevel
             WHERE cm.course = :courseid';
    $sqlparams = array(
        'modulelevel' => CONTEXT_MODULE,
        'courseid' => $courseid,
    );
    $contextids = $DB->get_fieldset_sql($sql, $sqlparams);
    if (empty($contextids)) {
        cli_writeln("No module contexts found for course id {$courseid}");
        exit(0);
    }
    list($insql, $inparams) = $DB->get_in_or_equal($contextids, SQL_PARAMS_NAMED, 'ctx');
    $where .= ' AND contextid ' . $insql;
    $params = array_merge($params, $inparams);
}

$records = $DB->get_records_select(
    \local_zsk_ai_generated\submission\transparency_service::TABLE,
    $where,
    $params,
    'timemodified DESC',
    '*',
    0,
    $limit
);

$enabled = \local_zsk_ai_generated\submission\transparency_service::is_feature_enabled();
cli_writeln('Feature enabled: ' . ($enabled ? 'yes' : 'no'));
cli_writeln('Rows: ' . count($records));

foreach ($records as $record) {
    $tool = ($record->tool !== '') ? $record->tool : '-';
    cli_writeln(sprintf(
        'id=%d contextid=%d component=%s itemid=%d userid=%d aiused=%d tool=%s modified=%s',
        $record->id,
        $record->contextid,
        $record->component,
        $record->itemid,
        $record->userid,
        $record->aiused,
        $tool,
        userdate($record->timemodified)
    ));
}

exit(0);
