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
 * Privacy provider.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated\privacy;

defined('MOODLE_INTERNAL') || die();

use local_zsk_ai_generated\meta;
use local_zsk_ai_generated\audit;
use local_zsk_ai_generated\submission\transparency_service;
use local_zsk_ai_generated\submission\usage_types;
use core_privacy\local\request\transform;
use core_privacy\local\request\writer;

/**
 * Privacy provider for AI transparency metadata.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\plugin\provider,
    \core_privacy\local\request\core_userlist_provider {

    /**
     * @param \core_privacy\local\metadata\collection $collection
     * @return \core_privacy\local\metadata\collection
     */
    public static function get_metadata(\core_privacy\local\metadata\collection $collection): \core_privacy\local\metadata\collection {
        $collection->add_database_table(meta::TABLE, [
            'humanreviewer' => 'privacy:metadata:humanreviewer',
            'usermodified' => 'privacy:metadata:usermodified',
        ], 'privacy:metadata:meta');

        $collection->add_database_table(audit::TABLE, [
            'userid' => 'privacy:metadata:audit_userid',
        ], 'privacy:metadata:audit');

        $collection->add_database_table(transparency_service::TABLE, [
            'userid' => 'privacy:metadata:submission_userid',
            'aiused' => 'privacy:metadata:submission_aiused',
            'tool' => 'privacy:metadata:submission_tool',
            'description' => 'privacy:metadata:submission_description',
        ], 'privacy:metadata:submission');

        return $collection;
    }

    /**
     * @param \core_privacy\local\request\contextlist $contextlist
     * @param int $userid
     * @return void
     */
    public static function get_contexts_for_userid(\core_privacy\local\request\contextlist $contextlist, int $userid): void {
        global $DB;

        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {" . meta::TABLE . "} meta ON meta.courseid = ctx.instanceid AND meta.cmid = 0
                 WHERE ctx.contextlevel = :courselevel
                   AND (meta.humanreviewer = :userid OR meta.usermodified = :userid2)";
        $contextlist->add_from_sql($sql, [
            'courselevel' => CONTEXT_COURSE,
            'userid' => $userid,
            'userid2' => $userid,
        ]);

        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {" . audit::TABLE . "} al ON al.courseid = ctx.instanceid AND al.cmid = 0
                 WHERE ctx.contextlevel = :courselevel
                   AND al.userid = :userid";
        $contextlist->add_from_sql($sql, [
            'courselevel' => CONTEXT_COURSE,
            'userid' => $userid,
        ]);

        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {course_modules} cm ON cm.id = ctx.instanceid
                  JOIN {" . meta::TABLE . "} meta ON meta.cmid = cm.id
                 WHERE ctx.contextlevel = :modulelevel
                   AND (meta.humanreviewer = :userid OR meta.usermodified = :userid2)";
        $contextlist->add_from_sql($sql, [
            'modulelevel' => CONTEXT_MODULE,
            'userid' => $userid,
            'userid2' => $userid,
        ]);

        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {course_modules} cm ON cm.id = ctx.instanceid
                  JOIN {" . audit::TABLE . "} al ON al.cmid = cm.id
                 WHERE ctx.contextlevel = :modulelevel
                   AND al.userid = :userid";
        $contextlist->add_from_sql($sql, [
            'modulelevel' => CONTEXT_MODULE,
            'userid' => $userid,
        ]);

        $sql = "SELECT ctx.id
                  FROM {context} ctx
                  JOIN {" . transparency_service::TABLE . "} sm ON sm.contextid = ctx.id
                 WHERE sm.userid = :userid";
        $contextlist->add_from_sql($sql, ['userid' => $userid]);
    }

    /**
     * @param \core_privacy\local\request\userlist $userlist
     * @return void
     */
    public static function get_users_in_context(\core_privacy\local\request\userlist $userlist): void {
        $context = $userlist->get_context();

        if ($context->contextlevel === CONTEXT_COURSE) {
            self::add_users_for_course_context($userlist, (int) $context->instanceid);
            return;
        }

        if ($context->contextlevel === CONTEXT_MODULE) {
            self::add_users_for_module_context($userlist, (int) $context->instanceid);
            self::add_users_for_submission_context($userlist, (int) $context->id);
        }
    }

    /**
     * @param \core_privacy\local\request\approved_contextlist $contextlist
     * @return void
     */
    public static function export_user_data(\core_privacy\local\request\approved_contextlist $contextlist): void {
        global $DB;

        $userid = $contextlist->get_user()->id;

        foreach ($contextlist as $context) {
            if ($context->contextlevel === CONTEXT_COURSE) {
                $records = $DB->get_records(meta::TABLE, [
                    'courseid' => (int) $context->instanceid,
                    'cmid' => 0,
                ]);
                self::export_audit_for_context($context, (int) $context->instanceid, 0, $userid);
            } else if ($context->contextlevel === CONTEXT_MODULE) {
                $records = $DB->get_records(meta::TABLE, [
                    'cmid' => (int) $context->instanceid,
                ]);
                $cm = get_coursemodule_from_id(false, (int) $context->instanceid, 0, false, IGNORE_MISSING);
                if ($cm) {
                    self::export_audit_for_context($context, (int) $cm->course, (int) $cm->id, $userid);
                }
                self::export_submission_metadata_for_context($context, $userid);
            } else {
                continue;
            }

            foreach ($records as $record) {
                if ((int) $record->humanreviewer !== $userid && (int) $record->usermodified !== $userid) {
                    continue;
                }

                $data = (object) [
                    'ailevel' => $record->ailevel,
                    'aitool' => $record->aitool,
                    'aitoolother' => $record->aitoolother,
                    'disclaimer' => $record->disclaimer,
                    'timemodified' => transform::datetime($record->timemodified),
                ];

                if (!empty($record->aicreated)) {
                    $data->aicreated = transform::datetime($record->aicreated);
                }

                if (!empty($record->humanreviewer)) {
                    $data->humanreviewer = transform::user($record->humanreviewer);
                }
                if (!empty($record->usermodified)) {
                    $data->usermodified = transform::user($record->usermodified);
                }

                writer::with_context($context)->export_data(
                    [get_string('pluginname', 'local_zsk_ai_generated')],
                    $data
                );
            }
        }
    }

    /**
     * @param \context $context
     * @return void
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        global $DB;

        if ($context->contextlevel === CONTEXT_COURSE) {
            $DB->delete_records(meta::TABLE, [
                'courseid' => (int) $context->instanceid,
                'cmid' => 0,
            ]);
            $DB->set_field_select(audit::TABLE, 'userid', 0, 'courseid = ? AND cmid = 0 AND userid <> 0', [(int) $context->instanceid]);
            return;
        }

        if ($context->contextlevel === CONTEXT_MODULE) {
            $DB->delete_records(meta::TABLE, ['cmid' => (int) $context->instanceid]);
            $DB->set_field(audit::TABLE, 'userid', 0, ['cmid' => (int) $context->instanceid]);
            $DB->delete_records(transparency_service::TABLE, ['contextid' => (int) $context->id]);
        }
    }

    /**
     * @param \core_privacy\local\request\approved_contextlist $contextlist
     * @return void
     */
    public static function delete_data_for_user(\core_privacy\local\request\approved_contextlist $contextlist): void {
        global $DB;

        $userid = $contextlist->get_user()->id;

        foreach ($contextlist as $context) {
            if ($context->contextlevel === CONTEXT_COURSE) {
                $records = $DB->get_records(meta::TABLE, [
                    'courseid' => (int) $context->instanceid,
                    'cmid' => 0,
                ]);
            } else if ($context->contextlevel === CONTEXT_MODULE) {
                $records = $DB->get_records(meta::TABLE, [
                    'cmid' => (int) $context->instanceid,
                ]);
            } else {
                continue;
            }

            foreach ($records as $record) {
                $changed = false;
                if ((int) $record->humanreviewer === $userid) {
                    $record->humanreviewer = 0;
                    $changed = true;
                }
                if ((int) $record->usermodified === $userid) {
                    $record->usermodified = 0;
                    $changed = true;
                }
                if ($changed) {
                    $DB->update_record(meta::TABLE, $record);
                }
            }

            if ($context->contextlevel === CONTEXT_COURSE) {
                $DB->set_field_select(
                    audit::TABLE,
                    'userid',
                    0,
                    'courseid = ? AND cmid = 0 AND userid = ?',
                    [(int) $context->instanceid, $userid]
                );
            } else if ($context->contextlevel === CONTEXT_MODULE) {
                $DB->set_field_select(
                    audit::TABLE,
                    'userid',
                    0,
                    'cmid = ? AND userid = ?',
                    [(int) $context->instanceid, $userid]
                );
                $DB->delete_records(transparency_service::TABLE, [
                    'contextid' => (int) $context->id,
                    'userid' => $userid,
                ]);
            }
        }
    }

    /**
     * @param \core_privacy\local\request\approved_userlist $userlist
     * @return void
     */
    public static function delete_data_for_users(\core_privacy\local\request\approved_userlist $userlist): void {
        global $DB;

        $context = $userlist->get_context();
        $userids = $userlist->get_userids();

        if (empty($userids)) {
            return;
        }

        if ($context->contextlevel === CONTEXT_COURSE) {
            $records = $DB->get_records(meta::TABLE, [
                'courseid' => (int) $context->instanceid,
                'cmid' => 0,
            ]);
        } else if ($context->contextlevel === CONTEXT_MODULE) {
            $records = $DB->get_records(meta::TABLE, [
                'cmid' => (int) $context->instanceid,
            ]);
        } else {
            return;
        }

        foreach ($records as $record) {
            $changed = false;
            if (in_array((int) $record->humanreviewer, $userids, true)) {
                $record->humanreviewer = 0;
                $changed = true;
            }
            if (in_array((int) $record->usermodified, $userids, true)) {
                $record->usermodified = 0;
                $changed = true;
            }
            if ($changed) {
                $DB->update_record(meta::TABLE, $record);
            }
        }

        if ($context->contextlevel === CONTEXT_COURSE) {
            [$insql, $inparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
            $params = array_merge(['courseid' => (int) $context->instanceid], $inparams);
            $DB->set_field_select(audit::TABLE, 'userid', 0, "courseid = :courseid AND cmid = 0 AND userid {$insql}", $params);
        } else if ($context->contextlevel === CONTEXT_MODULE) {
            [$insql, $inparams] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
            $params = array_merge(['cmid' => (int) $context->instanceid], $inparams);
            $DB->set_field_select(audit::TABLE, 'userid', 0, "cmid = :cmid AND userid {$insql}", $params);

            [$insql2, $inparams2] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
            $params2 = array_merge(['contextid' => (int) $context->id], $inparams2);
            $DB->delete_records_select(transparency_service::TABLE, "contextid = :contextid AND userid {$insql2}", $params2);
        }
    }

    /**
     * @param \core_privacy\local\request\userlist $userlist
     * @param int $courseid
     * @return void
     */
    protected static function add_users_for_course_context(\core_privacy\local\request\userlist $userlist, int $courseid): void {
        global $DB;

        $records = $DB->get_records(meta::TABLE, [
            'courseid' => $courseid,
            'cmid' => 0,
        ]);

        foreach ($records as $record) {
            if (!empty($record->humanreviewer)) {
                $userlist->add_user((int) $record->humanreviewer);
            }
            if (!empty($record->usermodified)) {
                $userlist->add_user((int) $record->usermodified);
            }
        }

        $auditrecords = $DB->get_records(audit::TABLE, [
            'courseid' => $courseid,
            'cmid' => 0,
        ]);
        foreach ($auditrecords as $record) {
            if (!empty($record->userid)) {
                $userlist->add_user((int) $record->userid);
            }
        }
    }

    /**
     * @param \core_privacy\local\request\userlist $userlist
     * @param int $cmid
     * @return void
     */
    protected static function add_users_for_module_context(\core_privacy\local\request\userlist $userlist, int $cmid): void {
        global $DB;

        $records = $DB->get_records(meta::TABLE, ['cmid' => $cmid]);

        foreach ($records as $record) {
            if (!empty($record->humanreviewer)) {
                $userlist->add_user((int) $record->humanreviewer);
            }
            if (!empty($record->usermodified)) {
                $userlist->add_user((int) $record->usermodified);
            }
        }

        $auditrecords = $DB->get_records(audit::TABLE, ['cmid' => $cmid]);
        foreach ($auditrecords as $record) {
            if (!empty($record->userid)) {
                $userlist->add_user((int) $record->userid);
            }
        }
    }

    /**
     * @param \core_privacy\local\request\userlist $userlist
     * @param int $contextid
     * @return void
     */
    protected static function add_users_for_submission_context(\core_privacy\local\request\userlist $userlist, int $contextid): void {
        global $DB;

        $records = $DB->get_records(transparency_service::TABLE, ['contextid' => $contextid]);
        foreach ($records as $record) {
            if (!empty($record->userid)) {
                $userlist->add_user((int) $record->userid);
            }
        }
    }

    /**
     * @param \context $context
     * @param int $userid
     * @return void
     */
    protected static function export_submission_metadata_for_context(\context $context, int $userid): void {
        global $DB;

        $records = $DB->get_records(transparency_service::TABLE, [
            'contextid' => (int) $context->id,
            'userid' => $userid,
        ]);

        foreach ($records as $record) {
            $usagetypes = usage_types::decode($record->usagetypes ?? null);
            $usagelabels = [];
            foreach ($usagetypes as $type) {
                $stringid = usage_types::get_options()[$type] ?? null;
                if ($stringid) {
                    $usagelabels[] = get_string($stringid, 'local_zsk_ai_generated');
                }
            }

            $data = (object) [
                'aiused' => !empty($record->aiused)
                    ? get_string('submission_ai_used_yes', 'local_zsk_ai_generated')
                    : get_string('submission_ai_used_no', 'local_zsk_ai_generated'),
                'tool' => $record->tool,
                'description' => $record->description,
                'usagetypes' => implode(', ', $usagelabels),
                'timemodified' => transform::datetime($record->timemodified),
            ];

            writer::with_context($context)->export_data(
                [get_string('submission_form_heading', 'local_zsk_ai_generated')],
                $data
            );
        }
    }

    /**
     * @param \context $context
     * @param int $courseid
     * @param int $cmid
     * @param int $userid
     * @return void
     */
    protected static function export_audit_for_context(\context $context, int $courseid, int $cmid, int $userid): void {
        global $DB;

        $conditions = ['courseid' => $courseid, 'cmid' => $cmid, 'userid' => $userid];
        $records = $DB->get_records(audit::TABLE, $conditions, 'timecreated DESC');
        if (!$records) {
            return;
        }

        $actions = audit::get_action_options();
        foreach ($records as $record) {
            $actionlabel = isset($actions[$record->action])
                ? get_string($actions[$record->action], 'local_zsk_ai_generated')
                : $record->action;
            $data = (object) [
                'action' => $actionlabel,
                'timecreated' => transform::datetime($record->timecreated),
                'details' => audit::format_details_summary($record),
            ];
            writer::with_context($context)->export_data(
                [get_string('auditlog_title', 'local_zsk_ai_generated')],
                $data
            );
        }
    }
}
