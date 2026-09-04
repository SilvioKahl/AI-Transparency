<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Compliance dashboard for AI-labelled courses and activities.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once(__DIR__ . '/lib.php');

use local_zsk_ai_generated\form\dashboard_filter_form;
use local_zsk_ai_generated\report\compliance;

require_login();
local_zsk_ai_generated_require_compliance_access();

$PAGE->set_url(new moodle_url('/local/zsk_ai_generated/dashboard.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('dashboard_title', 'local_zsk_ai_generated'));
$PAGE->set_heading(get_string('dashboard_title', 'local_zsk_ai_generated'));

$baseurl = new moodle_url('/local/zsk_ai_generated/dashboard.php');
$mform = new dashboard_filter_form($baseurl->out(false));

$filters = (object) [
    'targettype' => optional_param('targettype', 'all', PARAM_ALPHA),
    'courseid' => optional_param('courseid', 0, PARAM_INT),
    'search' => optional_param('search', '', PARAM_TEXT),
];

if ($data = $mform->get_data()) {
    $filters->targettype = $data->targettype ?? 'all';
    $filters->courseid = (int) ($data->courseid ?? 0);
    $filters->search = trim((string) ($data->search ?? ''));
    $baseurl->params((array) $filters);

    if (!empty($data->exportbutton)) {
        $result = compliance::search_items($filters, 0, 0);
        $rows = [];
        $rows[] = [
            get_string('dashboard_col_target', 'local_zsk_ai_generated'),
            get_string('dashboard_col_course', 'local_zsk_ai_generated'),
            get_string('dashboard_col_activity', 'local_zsk_ai_generated'),
            get_string('meta_level', 'local_zsk_ai_generated'),
            get_string('meta_tool', 'local_zsk_ai_generated'),
            get_string('meta_reviewer', 'local_zsk_ai_generated'),
            get_string('meta_disclaimer', 'local_zsk_ai_generated'),
            get_string('meta_aicreated', 'local_zsk_ai_generated'),
            get_string('dashboard_col_modified', 'local_zsk_ai_generated'),
        ];
        foreach ($result['records'] as $item) {
            $rows[] = [
                $item->targettype === 'course'
                    ? get_string('dashboard_target_course', 'local_zsk_ai_generated')
                    : get_string('dashboard_target_activity', 'local_zsk_ai_generated'),
                $item->coursename,
                $item->activityname,
                $item->ailevellabel,
                $item->toollabel,
                $item->reviewername,
                $item->disclaimerlabel,
                $item->aicreated ? userdate($item->aicreated, get_string('strftimedate', 'langconfig')) : '',
                $item->metatimemodified
                    ? userdate($item->metatimemodified, get_string('strftimedatetimeshort', 'langconfig'))
                    : userdate($item->flagtimemodified, get_string('strftimedatetimeshort', 'langconfig')),
            ];
        }

        $download = new \csv_export_writer('semicolon');
        $download->set_filename('zsk_ai_generated_dashboard');
        foreach ($rows as $row) {
            $download->add_data($row);
        }
        $download->download_file();
        exit;
    }
} else {
    $mform->set_data($filters);
}

$page = optional_param('page', 0, PARAM_INT);
$perpage = 50;
$result = compliance::search_items($filters, $page, $perpage);
$summary = compliance::get_summary();

echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('dashboard_summary_heading', 'local_zsk_ai_generated'), 3);
echo html_writer::start_div('local-zsk-ai-generated-dashboard-summary');
$cards = [
    ['dashboard_summary_courses', $summary->courses],
    ['dashboard_summary_activities', $summary->activities],
    ['dashboard_summary_total', $summary->totalmarkings],
    ['dashboard_summary_meta', $summary->coursemeta + $summary->activitymeta],
    ['dashboard_summary_audit', $summary->recentaudit],
];
foreach ($cards as $card) {
    echo html_writer::div(
        html_writer::div((string) $card[1], 'local-zsk-ai-generated-dashboard-card-value')
        . html_writer::div(get_string($card[0], 'local_zsk_ai_generated'), 'local-zsk-ai-generated-dashboard-card-label'),
        'local-zsk-ai-generated-dashboard-card'
    );
}
echo html_writer::end_div();

echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_ai_generated/auditlog.php'),
        get_string('auditlog_title', 'local_zsk_ai_generated')
    ),
    'mb-3'
);

$mform->display();

if (empty($result['records'])) {
    echo $OUTPUT->notification(get_string('dashboard_no_results', 'local_zsk_ai_generated'), 'info');
    echo $OUTPUT->footer();
    exit;
}

$table = new html_table();
$table->attributes['class'] = 'generaltable local-zsk-ai-generated-dashboard-table';
$table->head = [
    get_string('dashboard_col_target', 'local_zsk_ai_generated'),
    get_string('dashboard_col_course', 'local_zsk_ai_generated'),
    get_string('dashboard_col_activity', 'local_zsk_ai_generated'),
    get_string('meta_level', 'local_zsk_ai_generated'),
    get_string('meta_tool', 'local_zsk_ai_generated'),
    get_string('meta_reviewer', 'local_zsk_ai_generated'),
    get_string('dashboard_col_modified', 'local_zsk_ai_generated'),
    get_string('dashboard_col_links', 'local_zsk_ai_generated'),
];

foreach ($result['records'] as $item) {
    $target = $item->targettype === 'course'
        ? get_string('dashboard_target_course', 'local_zsk_ai_generated')
        : get_string('dashboard_target_activity', 'local_zsk_ai_generated');

    $links = [];
    $links[] = html_writer::link($item->courseurl, get_string('dashboard_link_course', 'local_zsk_ai_generated'));
    $links[] = html_writer::link($item->settingsurl, get_string('dashboard_link_settings', 'local_zsk_ai_generated'));
    if ($item->cmid > 0 && $item->activityurl !== '') {
        $links[] = html_writer::link($item->activityurl, get_string('dashboard_link_activity', 'local_zsk_ai_generated'));
    }

    $modified = $item->metatimemodified
        ? userdate($item->metatimemodified, get_string('strftimedatetimeshort', 'langconfig'))
        : userdate($item->flagtimemodified, get_string('strftimedatetimeshort', 'langconfig'));

    $activitycell = $item->activityname;
    if ($item->modlabel !== '') {
        $activitycell = $item->activityname . html_writer::div(
            s($item->modlabel),
            'local-zsk-ai-generated-dashboard-modtype'
        );
    }

    $table->data[] = [
        $target,
        format_string($item->coursename),
        $activitycell,
        s($item->ailevellabel),
        s($item->toollabel),
        s($item->reviewername),
        $modified,
        implode(' | ', $links),
    ];
}

echo html_writer::table($table);
echo $OUTPUT->paging_bar($result['total'], $page, $perpage, $baseurl);

echo $OUTPUT->footer();
