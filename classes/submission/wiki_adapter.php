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

 * mod_wiki integration for student submission transparency.

 */

class wiki_adapter {



    /**

     * @return string

     */

    public static function get_component(): string {

        return transparency_service::COMPONENT_WIKI;

    }



    /**

     * @param array $customdata

     * @return int

     */

    public static function get_cmid(array $customdata): int {

        if (!empty($customdata['cmid'])) {

            return (int) $customdata['cmid'];

        }

        if (!empty($customdata['cm']->id)) {

            return (int) $customdata['cm']->id;

        }

        if (!empty($customdata['id'])) {

            return (int) $customdata['id'];

        }

        if (!empty($customdata['contextid'])) {

            $context = \context::instance_by_id((int) $customdata['contextid'], IGNORE_MISSING);

            if ($context && $context->contextlevel === CONTEXT_MODULE) {

                return (int) $context->instanceid;

            }

        }

        return 0;

    }



    /**

     * @param array $customdata

     * @return int

     */

    public static function get_itemid(array $customdata): int {

        if (!empty($customdata['pageid'])) {

            return (int) $customdata['pageid'];

        }

        return 0;

    }



    /**

     * @param \MoodleQuickForm $mform

     * @param array $customdata

     * @return void

     */

    public static function extend_form(\MoodleQuickForm $mform, array $customdata): void {

        global $USER;



        $cmid = self::get_cmid($customdata);

        if ($cmid <= 0) {

            return;

        }



        $mode = activity_mode::get_for_cmid($cmid);

        submission_form_helper::add_form_elements(

            $mform,

            $cmid,

            self::get_component(),

            self::get_itemid($customdata),

            (int) $USER->id,

            $mode

        );

    }



    /**

     * @param array $data

     * @param array $files

     * @param array $customdata

     * @return array<string, string>

     */

    public static function validate_form(array $data, array $files, array $customdata): array {

        $cmid = self::get_cmid($customdata);

        if ($cmid <= 0) {

            return [];

        }



        $mode = activity_mode::get_for_cmid($cmid);

        return submission_form_helper::validate_form_data($mode, $data);

    }



    /**

     * @param int $itemid

     * @param int $userid

     * @param array $customdata

     * @param object|array|null $data

     * @return string|null

     */

    public static function save_item(int $itemid, int $userid, array $customdata = [], $data = null): ?string {

        $cmid = self::get_cmid($customdata);

        if ($cmid <= 0) {

            return null;

        }



        $context = \context_module::instance($cmid, IGNORE_MISSING);

        if (!$context) {

            return null;

        }



        $mode = activity_mode::get_for_cmid($cmid);

        if ($data === null) {

            $data = (object) $_POST;

        }



        return submission_form_helper::save_from_data(

            (int) $context->id,

            self::get_component(),

            $itemid,

            $userid,

            $mode,

            $data

        );

    }



    /**

     * @param int $itemid

     * @param int $contextid

     * @param int|null $owneruserid

     * @return string

     */

    public static function render_for_view(int $itemid, int $contextid, ?int $owneruserid = null): string {

        return submission_form_helper::render_for_view(

            $contextid,

            self::get_component(),

            $itemid,

            $owneruserid

        );

    }

}

