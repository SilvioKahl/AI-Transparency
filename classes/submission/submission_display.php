<?php

// This file is part of Moodle - http://moodle.org/

//

// Moodle is free software: you can redistribute it and/or modify

// it under the terms of the GNU General Public License as published by

// the Free Software Foundation, either version 3 of the License, or

// (at your option) any later version.



namespace local_zsk_ai_generated\submission;



defined('MOODLE_INTERNAL') || die();



/**

 * Renders submission transparency metadata on activity view pages.

 */

class submission_display {



    /** @var bool */

    private static $queued = false;



    /**

     * Queue display injection for the current page (AMD module).

     *

     * @param \core\hook\output\before_footer_html_generation|null $hook

     * @return void

     */

    public static function queue_for_current_page($hook = null): void {

        global $PAGE, $USER;



        if (self::$queued || !transparency_service::is_feature_enabled() || empty($PAGE)) {

            return;

        }



        if (empty($USER->id)) {

            return;

        }



        $pagecontext = self::resolve_page_context();

        if ($pagecontext === null) {

            return;

        }



        $panels = self::build_panels_for_page(

            $pagecontext['modname'],

            $PAGE,

            $pagecontext['contextid'],

            $pagecontext['discussionid']

        );

        if ($panels === []) {

            return;

        }



        self::$queued = true;

        local_zsk_ai_generated_register_tooltip_js($PAGE);

        $PAGE->requires->js_call_amd('local_zsk_ai_generated/submission_display', 'init', [$panels]);

    }



    /**

     * @param \core\hook\output\before_footer_html_generation $hook

     * @return void

     */

    public static function inject_for_page(\core\hook\output\before_footer_html_generation $hook): void {

        self::queue_for_current_page($hook);

    }



    /**

     * Build panels for CLI / diagnostics (no permission filtering beyond can_view).

     *

     * @param int $cmid

     * @param int $vieweruserid User id used for can_view checks (0 = no filter).

     * @param int $discussionid Optional discussion id for forum detail simulation.

     * @return array<int, array<string, mixed>>

     */

    public static function build_panels_for_cmid(int $cmid, int $vieweruserid = 0, int $discussionid = 0): array {

        global $USER;



        $cm = get_coursemodule_from_id('', $cmid, 0, false, IGNORE_MISSING);

        if (!$cm || !submission_integrator::is_supported_modname($cm->modname)) {

            return [];

        }



        $context = \context_module::instance($cmid, IGNORE_MISSING);

        if (!$context) {

            return [];

        }



        $previoususerid = (int) ($USER->id ?? 0);

        if ($vieweruserid > 0) {

            $USER->id = $vieweruserid;

        }



        $page = new \moodle_page();

        $panels = self::build_panels_for_page(

            (string) $cm->modname,

            $page,

            (int) $context->id,

            $discussionid

        );



        if ($vieweruserid > 0) {

            $USER->id = $previoususerid;

        }



        return $panels;

    }



    /**

     * @return array{cmid: int, modname: string, contextid: int, discussionid: int}|null

     */

    public static function resolve_page_context(): ?array {

        global $PAGE, $DB;



        $discussionid = optional_param('d', 0, PARAM_INT);



        if (!empty($PAGE->cm->id)) {

            $context = \context_module::instance((int) $PAGE->cm->id, IGNORE_MISSING);

            if (!$context) {

                return null;

            }



            return [

                'cmid' => (int) $PAGE->cm->id,

                'modname' => (string) ($PAGE->cm->modname ?? ''),

                'contextid' => (int) $context->id,

                'discussionid' => $discussionid,

            ];

        }



        $cmid = optional_param('id', 0, PARAM_INT);

        if ($cmid > 0) {

            $cm = get_coursemodule_from_id('', $cmid, 0, false, IGNORE_MISSING);

            if ($cm && submission_integrator::is_supported_modname($cm->modname)) {

                $context = \context_module::instance($cmid, IGNORE_MISSING);

                if ($context) {

                    return [

                        'cmid' => $cmid,

                        'modname' => (string) $cm->modname,

                        'contextid' => (int) $context->id,

                        'discussionid' => $discussionid,

                    ];

                }

            }

        }



        if ($discussionid > 0) {

            $forumid = (int) $DB->get_field('forum_discussions', 'forum', ['id' => $discussionid]);

            if ($forumid > 0) {

                $cm = get_coursemodule_from_instance('forum', $forumid, 0, false, IGNORE_MISSING);

                if ($cm) {

                    $context = \context_module::instance((int) $cm->id, IGNORE_MISSING);

                    if ($context) {

                        return [

                            'cmid' => (int) $cm->id,

                            'modname' => 'forum',

                            'contextid' => (int) $context->id,

                            'discussionid' => $discussionid,

                        ];

                    }

                }

            }

        }



        $forumid = optional_param('f', 0, PARAM_INT);

        if ($forumid > 0) {

            $cm = get_coursemodule_from_instance('forum', $forumid, 0, false, IGNORE_MISSING);

            if ($cm) {

                $context = \context_module::instance((int) $cm->id, IGNORE_MISSING);

                if ($context) {

                    return [

                        'cmid' => (int) $cm->id,

                        'modname' => 'forum',

                        'contextid' => (int) $context->id,

                        'discussionid' => 0,

                    ];

                }

            }

        }



        return null;

    }



    /**

     * @param string $modname

     * @param \moodle_page $page

     * @param int $contextid

     * @param int $discussionidoverride

     * @return array<int, array<string, mixed>>

     */

    protected static function build_panels_for_page(

        string $modname,

        \moodle_page $page,

        int $contextid,

        int $discussionidoverride = 0

    ): array {

        switch ($modname) {

            case 'forum':

                return self::build_forum_panels($page, $contextid, $discussionidoverride);

            case 'glossary':

                return self::build_glossary_panels($page, $contextid);

            case 'wiki':

                return self::build_wiki_panels($contextid);

            case 'workshop':

                return self::build_workshop_panels($contextid);

            case 'data':

                return self::build_data_panels($contextid);

            default:

                return [];

        }

    }



    /**

     * @param \moodle_page $page

     * @param int $contextid

     * @param int $discussionidoverride

     * @return array<int, array<string, mixed>>

     */

    protected static function build_forum_panels(

        \moodle_page $page,

        int $contextid,

        int $discussionidoverride = 0

    ): array {

        global $DB;



        $panels = [];

        $discussionid = $discussionidoverride > 0 ? $discussionidoverride : optional_param('d', 0, PARAM_INT);



        if ($discussionid > 0) {

            $posts = $DB->get_records('forum_posts', ['discussion' => $discussionid], '', 'id, userid');

            $owners = [];

            foreach ($posts as $post) {

                $owners[(int) $post->id] = (int) $post->userid;

            }



            $metas = transparency_service::get_submission_metadata_map(

                $contextid,

                transparency_service::COMPONENT_FORUM,

                $owners

            );



            foreach ($metas as $postid => $meta) {

                $html = renderer::render_submission_metadata($meta);

                if ($html === '') {

                    continue;

                }

                $panels[] = [

                    'key' => 'forum_post_' . $postid,

                    'type' => 'forum_post',

                    'id' => $postid,

                    'list' => true,

                    'html' => $html,

                ];

            }



            return $panels;

        }



        $forumid = optional_param('f', 0, PARAM_INT);

        if ($forumid <= 0 && !empty($page->cm->instance)) {

            $forumid = (int) $page->cm->instance;

        }

        if ($forumid <= 0 && !empty($page->activityrecord->id)) {

            $forumid = (int) $page->activityrecord->id;

        }

        if ($forumid <= 0) {

            global $PAGE;

            if (!empty($PAGE->cm->instance)) {

                $forumid = (int) $PAGE->cm->instance;

            }

        }

        if ($forumid <= 0) {

            return [];

        }



        $discussions = $DB->get_records('forum_discussions', ['forum' => $forumid], '', 'id, firstpost, userid, name');

        if ($discussions === []) {

            return [];

        }



        $owners = [];

        foreach ($discussions as $discussion) {

            if (!empty($discussion->firstpost)) {

                $owners[(int) $discussion->firstpost] = (int) $discussion->userid;

            }

        }



        $metas = transparency_service::get_submission_metadata_map(

            $contextid,

            transparency_service::COMPONENT_FORUM,

            $owners

        );



        $firstposttodiscussion = [];

        foreach ($discussions as $discussion) {

            if (!empty($discussion->firstpost)) {

                $firstposttodiscussion[(int) $discussion->firstpost] = (int) $discussion->id;

            }

        }



        foreach ($metas as $postid => $meta) {

            $badge = renderer::render_list_badge($meta);

            if ($badge === '' || empty($firstposttodiscussion[$postid])) {

                continue;

            }

            $panels[] = [

                'key' => 'forum_discussion_' . $firstposttodiscussion[$postid],

                'type' => 'forum_discussion_list',

                'id' => $firstposttodiscussion[$postid],

                'list' => true,

                'html' => $badge,

            ];

        }



        return $panels;

    }



    /**

     * @param \moodle_page $page

     * @param int $contextid

     * @return array<int, array<string, mixed>>

     */

    protected static function build_glossary_panels(\moodle_page $page, int $contextid): array {

        global $DB;



        if (self::is_glossary_edit_page($page)) {

            return [];

        }



        $panels = [];

        $entryid = self::resolve_glossary_entry_id();



        if ($entryid > 0) {

            $entry = $DB->get_record('glossary_entries', ['id' => $entryid], 'id, userid', IGNORE_MISSING);

            if (!$entry) {

                return [];

            }



            $html = glossary_adapter::render_for_view((int) $entry->id, $contextid, (int) $entry->userid);

            if ($html === '') {

                return [];

            }



            $panels[] = [

                'key' => 'glossary_entry_detail_' . $entryid,

                'type' => 'glossary_entry',

                'id' => $entryid,

                'single' => true,

                'list' => true,

                'html' => $html,

            ];



            return $panels;

        }



        if (empty($page->cm->instance)) {

            global $PAGE;

            if (empty($PAGE->cm->instance)) {

                return [];

            }

        }



        $glossaryid = !empty($page->cm->instance) ? (int) $page->cm->instance : (int) $PAGE->cm->instance;

        $entries = $DB->get_records('glossary_entries', ['glossaryid' => $glossaryid], '', 'id, userid');

        if ($entries === []) {

            return [];

        }



        $owners = [];

        foreach ($entries as $entry) {

            $owners[(int) $entry->id] = (int) $entry->userid;

        }



        $metas = transparency_service::get_submission_metadata_map(

            $contextid,

            transparency_service::COMPONENT_GLOSSARY,

            $owners

        );



        foreach ($metas as $itemid => $meta) {
            $html = renderer::render_submission_metadata($meta);
            if ($html === '') {
                continue;
            }
            $panels[] = [
                'key' => 'glossary_entry_' . $itemid,
                'type' => 'glossary_entry',
                'id' => $itemid,
                'single' => false,
                'list' => true,
                'html' => $html,
            ];
        }



        return $panels;

    }



    /**

     * @param int $contextid

     * @return array<int, array<string, mixed>>

     */

    protected static function build_wiki_panels(int $contextid): array {
        global $DB;

        $pageid = self::resolve_wiki_page_id();
        if ($pageid <= 0) {
            return [];
        }

        $page = $DB->get_record('wiki_pages', ['id' => $pageid], 'id, userid', IGNORE_MISSING);
        if (!$page) {
            return [];
        }

        $html = wiki_adapter::render_for_view($pageid, $contextid, (int) $page->userid);
        if ($html === '') {
            return [];
        }

        return [[
            'key' => 'wiki_page_' . $pageid,
            'type' => 'wiki_page',
            'id' => $pageid,
            'list' => true,
            'html' => $html,
        ]];
    }



    /**

     * @param int $contextid

     * @return array<int, array<string, mixed>>

     */

    protected static function build_workshop_panels(int $contextid): array {

        global $DB;



        $submissionid = optional_param('submissionid', 0, PARAM_INT);

        if ($submissionid <= 0) {

            return [];

        }



        $submission = $DB->get_record('workshop_submissions', ['id' => $submissionid], 'id, authorid', IGNORE_MISSING);

        if (!$submission) {

            return [];

        }



        $html = workshop_adapter::render_for_view((int) $submission->id, $contextid, (int) $submission->authorid);

        if ($html === '') {

            return [];

        }



        return [[

            'key' => 'workshop_submission_' . $submissionid,

            'type' => 'region_main',

            'list' => true,

            'html' => $html,

        ]];

    }



    /**

     * @param int $contextid

     * @return array<int, array<string, mixed>>

     */

    protected static function build_data_panels(int $contextid): array {

        global $DB, $PAGE;



        $recordid = optional_param('rid', 0, PARAM_INT);

        if ($recordid <= 0) {

            $recordid = optional_param('recordid', 0, PARAM_INT);

        }



        if ($recordid > 0) {

            $record = $DB->get_record('data_records', ['id' => $recordid], 'id, userid', IGNORE_MISSING);

            if (!$record) {

                return [];

            }



            $html = data_adapter::render_for_view((int) $record->id, $contextid, (int) $record->userid);

            if ($html === '') {

                return [];

            }



            return [[

                'key' => 'data_record_' . $recordid,

                'type' => 'data_record',

                'id' => $recordid,

                'single' => true,

                'list' => true,

                'html' => $html,

            ]];

        }



        $dataid = !empty($PAGE->cm->instance) ? (int) $PAGE->cm->instance : 0;

        if ($dataid <= 0) {

            return [];

        }



        $records = $DB->get_records('data_records', ['dataid' => $dataid], '', 'id, userid');

        if ($records === []) {

            return [];

        }



        $owners = [];

        foreach ($records as $record) {

            $owners[(int) $record->id] = (int) $record->userid;

        }



        $metas = transparency_service::get_submission_metadata_map(

            $contextid,

            transparency_service::COMPONENT_DATA,

            $owners

        );



        $panels = [];

        foreach ($metas as $itemid => $meta) {

            $html = renderer::render_submission_metadata($meta);

            if ($html === '') {

                continue;

            }

            $panels[] = [

                'key' => 'data_record_' . $itemid,

                'type' => 'data_record',

                'id' => $itemid,

                'single' => false,

                'list' => true,

                'html' => $html,

            ];

        }



        return $panels;

    }



    /**
     * Public wrapper for CLI diagnostics.
     *
     * @return int
     */
    public static function resolve_wiki_page_id_public(): int {
        return self::resolve_wiki_page_id();
    }

    /**
     * Resolve wiki page id from common URL patterns (pageid, swid+title, wid+group+title).
     *
     * @return int
     */
    protected static function resolve_wiki_page_id(): int {
        global $CFG, $PAGE, $USER;

        $pageid = optional_param('pageid', 0, PARAM_INT);
        if ($pageid > 0) {
            return $pageid;
        }

        if (!empty($PAGE->url)) {
            $pageid = (int) ($PAGE->url->get_param('pageid') ?? 0);
            if ($pageid > 0) {
                return $pageid;
            }
        }

        $title = optional_param('title', '', PARAM_TEXT);
        if ($title === '' && !empty($PAGE->url)) {
            $title = (string) ($PAGE->url->get_param('title') ?? '');
        }
        if ($title === '') {
            return 0;
        }

        require_once($CFG->dirroot . '/mod/wiki/locallib.php');

        $swid = optional_param('swid', 0, PARAM_INT);
        if ($swid <= 0 && !empty($PAGE->url)) {
            $swid = (int) ($PAGE->url->get_param('swid') ?? 0);
        }
        if ($swid > 0) {
            $page = wiki_get_page_by_title($swid, $title);
            return $page ? (int) $page->id : 0;
        }

        $wid = optional_param('wid', 0, PARAM_INT);
        if ($wid <= 0 && !empty($PAGE->url)) {
            $wid = (int) ($PAGE->url->get_param('wid') ?? 0);
        }
        if ($wid > 0) {
            $groupid = optional_param('group', 0, PARAM_INT);
            if ($groupid <= 0 && !empty($PAGE->url)) {
                $groupid = (int) ($PAGE->url->get_param('group') ?? 0);
            }
            $uid = optional_param('uid', 0, PARAM_INT);
            if ($uid <= 0 && !empty($PAGE->url)) {
                $uid = (int) ($PAGE->url->get_param('uid') ?? 0);
            }
            $subwiki = wiki_get_subwiki_by_group($wid, $groupid, $uid);
            if ($subwiki) {
                $page = wiki_get_page_by_title($subwiki->id, $title);
                return $page ? (int) $page->id : 0;
            }
        }

        return 0;
    }

    /**
     * Resolve glossary entry id from common URL patterns.
     *
     * @return int
     */
    protected static function resolve_glossary_entry_id(): int {
        $entryid = optional_param('entryid', 0, PARAM_INT);
        if ($entryid > 0) {
            return $entryid;
        }

        $entry = optional_param('entry', 0, PARAM_INT);
        if ($entry > 0) {
            return $entry;
        }

        $eid = optional_param('eid', 0, PARAM_INT);
        if ($eid > 0) {
            return $eid;
        }

        $mode = optional_param('mode', '', PARAM_ALPHA);
        if ($mode === 'entry') {
            $hook = optional_param('hook', '', PARAM_RAW);
            if ($hook !== '' && is_numeric($hook)) {
                return (int) $hook;
            }
        }

        return 0;
    }

    /**
     * True on mod/glossary/edit.php (add or edit entry form).
     *
     * @param \moodle_page $page
     * @return bool
     */
    protected static function is_glossary_edit_page(\moodle_page $page): bool {
        if ($page->pagetype === 'mod-glossary-edit') {
            return true;
        }

        if (!empty($page->url)) {
            $path = $page->url->get_path(false);
            if ($path !== false && str_contains($path, '/mod/glossary/edit.php')) {
                return true;
            }
        }

        return false;
    }
}

