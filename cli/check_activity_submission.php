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
require_once($CFG->dirroot . '/local/zsk_ai_generated/lib.php');

$help = "Diagnose why KI transparency may not appear for an activity.\n\n"
    . "Use numeric ids from the Moodle URL, not placeholders like CMID.\n"
    . "  Glossar: view.php?id=57  -> --cmid=57\n"
    . "  Glossar-Eintrag: edit.php?id=12 or showentry.php?eid=12 -> --entryid=12\n"
    . "  Wiki-Seite: view.php?pageid=34 -> --pageid=34\n\n"
    . "Options:\n"
    . "--cmid=N          Course module id (required)\n"
    . "--discussionid=N  Forum discussion id (discuss.php?d=N)\n"
    . "--entryid=N       Glossary entry id\n"
    . "--pageid=N        Wiki page id\n"
    . "--userid=N        Simulate display as this user\n";

list($options, $unrecognized) = cli_get_params(
    [
        'help' => false,
        'cmid' => 0,
        'discussionid' => 0,
        'entryid' => 0,
        'pageid' => 0,
        'userid' => 0,
    ],
    ['h' => 'help']
);

if ($unrecognized) {
    cli_error(get_string('cliunkownoption', 'admin', implode("\n  ", $unrecognized)));
}

if ($options['help'] || empty($options['cmid'])) {
    cli_writeln($help);
    exit(empty($options['cmid']) ? 1 : 0);
}

if (!is_numeric($options['cmid']) || (int) $options['cmid'] <= 0) {
    cli_error(
        'Invalid --cmid="' . $options['cmid'] . '". Use the number from view.php?id=NN (e.g. --cmid=57), not the word CMID.'
    );
}

require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/submission/transparency_service.php');
require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/submission/activity_mode.php');
require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/submission/submission_integrator.php');
require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/submission/submission_display.php');
require_once($CFG->dirroot . '/local/zsk_ai_generated/classes/util/core_patcher.php');

global $DB;

$cmid = (int) $options['cmid'];
$discussionid = (int) $options['discussionid'];
$entryid = (int) $options['entryid'];
$pageid = (int) $options['pageid'];
$vieweruserid = (int) $options['userid'];

if ($entryid > 0) {
    $_GET['eid'] = $entryid;
}
if ($pageid > 0) {
    $_GET['pageid'] = $pageid;
}

$cm = get_coursemodule_from_id('', $cmid, 0, false, MUST_EXIST);
$modname = $cm->modname;

cli_writeln('Activity: ' . $modname . ' cmid=' . $cmid . ' "' . $cm->name . '"');
cli_writeln('Plugin enabled: ' . (local_zsk_ai_generated_is_enabled() ? 'yes' : 'no'));
cli_writeln('Submission feature: ' . (\local_zsk_ai_generated\submission\transparency_service::is_feature_enabled() ? 'yes' : 'no'));
cli_writeln('Mod supported: ' . (\local_zsk_ai_generated\submission\submission_integrator::is_supported_modname($modname) ? 'yes' : 'no'));

$sitedefault = \local_zsk_ai_generated\submission\activity_mode::get_site_default();
$modeoptions = \local_zsk_ai_generated\submission\activity_mode::get_options();
cli_writeln('Site default mode: ' . get_string($modeoptions[$sitedefault], 'local_zsk_ai_generated') . ' (' . $sitedefault . ')');

$record = $DB->get_record(\local_zsk_ai_generated\submission\activity_mode::TABLE, ['cmid' => $cmid], '*', IGNORE_MISSING);
if ($record) {
    cli_writeln('Saved activity mode: ' . get_string($modeoptions[(int) $record->submissionmode], 'local_zsk_ai_generated'));
} else {
    cli_writeln('Saved activity mode: (none, using site default)');
}

$effective = \local_zsk_ai_generated\submission\activity_mode::get_for_cmid($cmid);
cli_writeln('Effective mode: ' . get_string($modeoptions[$effective], 'local_zsk_ai_generated'));

$patchstatus = \local_zsk_ai_generated\util\core_patcher::get_status();
cli_writeln('');
cli_writeln('Core patches OK: ' . ($patchstatus['ok'] ? 'yes' : 'no'));
if (!$patchstatus['ok']) {
    cli_writeln('Missing patches: ' . implode(', ', $patchstatus['missing']));
}

$context = context_module::instance($cmid);
$metacount = $DB->count_records(\local_zsk_ai_generated\submission\transparency_service::TABLE, ['contextid' => $context->id]);
cli_writeln('Stored submission metadata rows: ' . $metacount);

$metas = $DB->get_records(
    \local_zsk_ai_generated\submission\transparency_service::TABLE,
    ['contextid' => $context->id],
    'itemid ASC'
);
foreach ($metas as $meta) {
    cli_writeln(sprintf(
        '  meta itemid=%d component=%s aiused=%d userid=%d tool=%s',
        (int) $meta->itemid,
        $meta->component,
        (int) $meta->aiused,
        (int) $meta->userid,
        $meta->tool !== '' ? $meta->tool : '-'
    ));
}

if ($modname === 'glossary') {
    cli_writeln('');
    cli_writeln('Glossary entries (use --entryid=N):');
    $entries = $DB->get_records('glossary_entries', ['glossaryid' => (int) $cm->instance], 'concept ASC', 'id, concept, userid');
    foreach ($entries as $entry) {
        cli_writeln(sprintf('  entryid=%d concept="%s" userid=%d', (int) $entry->id, $entry->concept, (int) $entry->userid));
    }
}

if ($modname === 'wiki') {
    cli_writeln('');
    cli_writeln('Wiki pages (use --pageid=N):');
    $pages = $DB->get_records_sql(
        'SELECT wp.id, wp.title, wp.userid
           FROM {wiki_pages} wp
           JOIN {wiki_subwikis} sw ON sw.id = wp.subwikiid
          WHERE sw.wikiid = :wikiid
       ORDER BY wp.title ASC',
        ['wikiid' => (int) $cm->instance]
    );
    foreach ($pages as $page) {
        cli_writeln(sprintf('  pageid=%d title="%s" userid=%d', (int) $page->id, $page->title, (int) $page->userid));
    }
}

if ($modname === 'forum') {
    cli_writeln('');
    cli_writeln('Forum discussions (use --discussionid=N):');
    $discussions = $DB->get_records('forum_discussions', ['forum' => (int) $cm->instance], 'timemodified DESC', 'id, name, firstpost');
    foreach ($discussions as $discussion) {
        cli_writeln(sprintf(
            '  discussionid=%d firstpost=%d name="%s"',
            (int) $discussion->id,
            (int) $discussion->firstpost,
            $discussion->name
        ));
    }
    if ($discussionid <= 0 && count($discussions) === 1) {
        $discussionid = (int) reset($discussions)->id;
    }
}

$panels = \local_zsk_ai_generated\submission\submission_display::build_panels_for_cmid(
    $cmid,
    $vieweruserid,
    $discussionid
);
cli_writeln('');
cli_writeln('Display panels: ' . count($panels));
foreach ($panels as $panel) {
    $label = $panel['type'];
    if (!empty($panel['id'])) {
        $label .= ' id=' . $panel['id'];
    }
    cli_writeln('  ' . $label);
}
if ($panels === [] && $metacount > 0) {
    cli_writeln('>>> Panels empty but metadata exists: compare itemid with lists above, or try --userid=AUTHOR_ID');
}

exit(0);
