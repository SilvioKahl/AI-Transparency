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

 * mod_data integration for student submission transparency.

 */

class data_adapter {



    /** @var array<string, true> Prevent duplicate static forms on one page load. */

    private static $renderedforms = [];



    /**

     * @return string

     */

    public static function get_component(): string {

        return transparency_service::COMPONENT_DATA;

    }



    /**

     * @param int $cmid

     * @return int

     */

    public static function get_cmid_from_params(int $cmid): int {

        return $cmid;

    }



    /**

     * @param int $cmid

     * @param int $recordid

     * @return string HTML fields for edit.php template.

     */

    public static function render_edit_fields(int $cmid, int $recordid): string {

        global $USER;



        $key = $cmid . ':' . $recordid;

        if (isset(self::$renderedforms[$key])) {

            return '';

        }

        self::$renderedforms[$key] = true;



        $mode = activity_mode::get_for_cmid($cmid);

        return submission_form_helper::render_static_fields_html(

            $cmid,

            self::get_component(),

            $recordid,

            (int) $USER->id,

            $mode

        );

    }



    /**

     * @param int $cmid

     * @param object|array $datarecord

     * @return string|null Error message.

     */

    public static function validate_submission(int $cmid, $datarecord): ?string {

        $mode = activity_mode::get_for_cmid($cmid);

        if ($mode === activity_mode::DISABLED) {

            return null;

        }



        $errors = submission_form_helper::validate_form_data($mode, $datarecord);

        return $errors ? reset($errors) : null;

    }



    /**

     * @param int $cmid

     * @param int $recordid

     * @param int $userid

     * @param object|array|null $data

     * @return string|null

     */

    public static function save_record(int $cmid, int $recordid, int $userid, $data = null): ?string {

        $context = \context_module::instance($cmid, IGNORE_MISSING);

        if (!$context || $recordid <= 0) {

            return null;

        }



        $mode = activity_mode::get_for_cmid($cmid);

        if ($data === null) {

            $data = (object) $_POST;

        }



        return submission_form_helper::save_from_data(

            (int) $context->id,

            self::get_component(),

            $recordid,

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

