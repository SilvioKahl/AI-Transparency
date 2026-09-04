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
 * Audit log for AI labelling changes.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once(__DIR__ . '/lib.php');

use local_zsk_ai_generated\audit;
use local_zsk_ai_generated\form\audit_filter_form;

require_login();
local_zsk_ai_generated_require_compliance_access();

$PAGE->set_url(new moodle_url('/local/zsk_ai_generated/auditlog.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('auditlog_title', 'local_zsk_ai_generated'));
$PAGE->set_heading(get_string('auditlog_title', 'local_zsk_ai_generated'));

$baseurl = new moodle_url('/local/zsk_ai_generated/auditlog.php');
$mform = new audit_filter_form($baseurl->out(false));

$filters = (object) [
    'datefrom' => 0,
    'dateto' => 0,
    'action' => '',
    'targettype' => '',
    'courseid' => 0,
    'userid' => 0,
];

if ($data = $mform->get_data()) {
    $filters->datefrom = !empty($data->datefrom) ? (int) $data->datefrom : 0;
    $filters->dateto = !empty($data->dateto) ? (int) ($data->dateto + DAYSECS - 1) : 0;
    $filters->action = (string) ($data->action ?? '');
    $filters->targettype = (string) ($data->targettype ?? '');
    $filters->courseid = (int) ($data->courseid ?? 0);
    $filters->userid = (int) ($data->userid ?? 0);
    $baseurl->params([
        'datefrom' => $filters->datefrom ? $filters->datefrom : null,
        'dateto' => $filters->dateto ? $filters->dateto : null,
        'action' => $filters->action,
        'targettype' => $filters->targettype,
        'courseid' => $filters->courseid,
        'userid' => $filters->userid,
    ]);

    if (!empty($data->exportbutton)) {
        $result = audit::search_entries($filters, 0, 0);
        $rows = [];
        $rows[] = [
            get_string('audit_col_time', 'local_zsk_ai_generated'),
            get_string('audit_col_user', 'local_zsk_ai_generated'),
            get_string('audit_col_action', 'local_zsk_ai_generated'),
            get_string('dashboard_col_target', 'local_zsk_ai_generated'),
            get_string('dashboard_col_course', 'local_zsk_ai_generated'),
            get_string('dashboard_col_activity', 'local_zsk_ai_generated'),
            get_string('audit_col_details', 'local_zsk_ai_generated'),
        ];
        foreach ($result['records'] as $entry) {
            $rows[] = local_zsk_ai_generated_format_audit_row($entry);
        }

        $download = new \csv_export_writer('semicolon');
        $download->set_filename('zsk_ai_generated_audit');
        foreach ($rows as $row) {
            $download->add_data($row);
        }
        $download->download_file();
        exit;
    }
} else {
    $filters->datefrom = optional_param('datefrom', 0, PARAM_INT);
    $filters->dateto = optional_param('dateto', 0, PARAM_INT);
    $filters->action = optional_param('action', '', PARAM_ALPHANUMEXT);
    $filters->targettype = optional_param('targettype', '', PARAM_ALPHA);
    $filters->courseid = optional_param('courseid', 0, PARAM_INT);
    $filters->userid = optional_param('userid', 0, PARAM_INT);
    $mform->set_data($filters);
}

$page = optional_param('page', 0, PARAM_INT);
$perpage = 50;
$result = audit::search_entries($filters, $page, $perpage);

echo $OUTPUT->header();

echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/zsk_ai_generated/dashboard.php'),
        get_string('dashboard_title', 'local_zsk_ai_generated')
    ),
    'mb-3'
);

if (!audit::is_enabled()) {
    echo $OUTPUT->notification(get_string('audit_disabled_notice', 'local_zsk_ai_generated'), 'notifymessage');
}

$mform->display();

if (empty($result['records'])) {
    echo $OUTPUT->notification(get_string('audit_no_results', 'local_zsk_ai_generated'), 'info');
    echo $OUTPUT->footer();
    exit;
}

$table = new html_table();
$table->attributes['class'] = 'generaltable local-zsk-ai-generated-audit-table';
$table->head = [
    get_string('audit_col_time', 'local_zsk_ai_generated'),
    get_string('audit_col_user', 'local_zsk_ai_generated'),
    get_string('audit_col_action', 'local_zsk_ai_generated'),
    get_string('dashboard_col_target', 'local_zsk_ai_generated'),
    get_string('dashboard_col_course', 'local_zsk_ai_generated'),
    get_string('dashboard_col_activity', 'local_zsk_ai_generated'),
    get_string('audit_col_details', 'local_zsk_ai_generated'),
];

foreach ($result['records'] as $entry) {
    $row = local_zsk_ai_generated_format_audit_row($entry);
    $table->data[] = [
        $row[0],
        $row[1],
        $row[2],
        $row[3],
        html_writer::link(new moodle_url('/course/view.php', ['id' => $entry->courseid]), $row[4]),
        $row[5],
        s($row[6]),
    ];
}

echo html_writer::table($table);
echo $OUTPUT->paging_bar($result['total'], $page, $perpage, $baseurl);

echo $OUTPUT->footer();
