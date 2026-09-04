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

 * Routes submission transparency integration to module adapters.

 */

class submission_integrator {



    /** @var string[] modname => adapter class */

    private const ADAPTERS = [

        'forum' => forum_adapter::class,

        'glossary' => glossary_adapter::class,

        'wiki' => wiki_adapter::class,

        'workshop' => workshop_adapter::class,

        'data' => data_adapter::class,

    ];



    /**

     * @return string[]

     */

    public static function get_supported_modnames(): array {

        return array_keys(self::ADAPTERS);

    }



    /**

     * @param string $modname

     * @return bool

     */

    public static function is_supported_modname(string $modname): bool {

        return isset(self::ADAPTERS[$modname]);

    }



    /**

     * @param string $modname

     * @return string|null Adapter class FQCN.

     */

    public static function get_adapter_class(string $modname): ?string {

        return self::ADAPTERS[$modname] ?? null;

    }



    /**

     * @param string $modname

     * @param \MoodleQuickForm $mform

     * @param array $customdata

     * @return void

     */

    public static function extend_form(string $modname, \MoodleQuickForm $mform, array $customdata): void {

        $adapter = self::get_adapter_class($modname);

        if (!$adapter || !transparency_service::is_feature_enabled()) {

            return;

        }



        $customdata = self::enrich_customdata($modname, $customdata);

        $adapter::extend_form($mform, $customdata);

    }



    /**

     * @param string $modname

     * @param array $data

     * @param array $files

     * @param array $customdata

     * @return array<string, string>

     */

    public static function validate_form(string $modname, array $data, array $files, array $customdata): array {

        $adapter = self::get_adapter_class($modname);

        if (!$adapter || !transparency_service::is_feature_enabled()) {

            return [];

        }



        $customdata = self::enrich_customdata($modname, $customdata);

        return $adapter::validate_form($data, $files, $customdata);

    }



    /**

     * @param string $modname

     * @param int $itemid

     * @param int $userid

     * @param array $customdata

     * @param object|array|null $data Override form data (defaults to $_POST).

     * @return string|null Error message.

     */

    public static function save_item(

        string $modname,

        int $itemid,

        int $userid,

        array $customdata = [],

        $data = null

    ): ?string {

        $adapter = self::get_adapter_class($modname);

        if (!$adapter || !transparency_service::is_feature_enabled() || $itemid <= 0) {

            return null;

        }



        return $adapter::save_item($itemid, $userid, $customdata, $data);

    }



    /**

     * @param string $modname

     * @param int $itemid

     * @param int|null $owneruserid

     * @param int $contextid

     * @return string

     */

    public static function render_item(string $modname, int $itemid, int $contextid, ?int $owneruserid = null): string {

        $adapter = self::get_adapter_class($modname);

        if (!$adapter) {

            return '';

        }



        return $adapter::render_for_view($itemid, $contextid, $owneruserid);

    }



    /**

     * @param string $modname

     * @param int $contextid

     * @param int $itemid

     * @param int|null $userid

     * @return void

     */

    public static function delete_item(string $modname, int $contextid, int $itemid, ?int $userid = null): void {

        $adapter = self::get_adapter_class($modname);

        if (!$adapter) {

            return;

        }



        $component = $adapter::get_component();

        transparency_service::delete_submission_metadata($contextid, $component, $itemid, $userid);

    }



    /**

     * @param string $modname

     * @param array $customdata

     * @return array

     */

    protected static function enrich_customdata(string $modname, array $customdata): array {

        global $PAGE;

        if (empty($customdata['cmid']) && !empty($PAGE->cm->id)) {

            $customdata['cmid'] = (int) $PAGE->cm->id;

        }

        if ($modname === 'wiki') {

            $pageid = optional_param('pageid', 0, PARAM_INT);

            if ($pageid > 0) {

                $customdata['pageid'] = $pageid;

            }

            if (empty($customdata['cmid']) && !empty($customdata['contextid'])) {

                $context = \context::instance_by_id((int) $customdata['contextid'], IGNORE_MISSING);

                if ($context && $context->contextlevel === CONTEXT_MODULE) {

                    $customdata['cmid'] = (int) $context->instanceid;

                }

            }

        }



        return $customdata;

    }

}

