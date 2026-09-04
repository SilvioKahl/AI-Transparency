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

 * Event observers for local_zsk_ai_generated.

 *

 * @package    local_zsk_ai_generated

 * @copyright  2025 Silvio Kuhn

 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later

 */



defined('MOODLE_INTERNAL') || die();



$observers = [

    [

        'eventname' => '\core\event\course_module_viewed',

        'callback' => [\local_zsk_ai_generated\observer::class, 'course_module_viewed'],

    ],

    [

        'eventname' => '\core\event\course_deleted',

        'callback' => [\local_zsk_ai_generated\observer::class, 'course_deleted'],

    ],

    [

        'eventname' => '\core\event\course_module_deleted',

        'callback' => [\local_zsk_ai_generated\observer::class, 'course_module_deleted'],

    ],

    [

        'eventname' => '\mod_forum\event\post_created',

        'callback' => [\local_zsk_ai_generated\observer::class, 'forum_post_created'],

    ],

    [

        'eventname' => '\mod_forum\event\discussion_created',

        'callback' => [\local_zsk_ai_generated\observer::class, 'forum_discussion_created'],

    ],

    [

        'eventname' => '\mod_forum\event\post_updated',

        'callback' => [\local_zsk_ai_generated\observer::class, 'forum_post_updated'],

    ],

    [

        'eventname' => '\mod_forum\event\post_deleted',

        'callback' => [\local_zsk_ai_generated\observer::class, 'forum_post_deleted'],

    ],

    [

        'eventname' => '\mod_glossary\event\entry_created',

        'callback' => [\local_zsk_ai_generated\observer::class, 'glossary_entry_created'],

    ],

    [

        'eventname' => '\mod_glossary\event\entry_updated',

        'callback' => [\local_zsk_ai_generated\observer::class, 'glossary_entry_updated'],

    ],

    [

        'eventname' => '\mod_glossary\event\entry_deleted',

        'callback' => [\local_zsk_ai_generated\observer::class, 'glossary_entry_deleted'],

    ],

    [

        'eventname' => '\mod_wiki\event\page_created',

        'callback' => [\local_zsk_ai_generated\observer::class, 'wiki_page_created'],

    ],

    [

        'eventname' => '\mod_wiki\event\page_updated',

        'callback' => [\local_zsk_ai_generated\observer::class, 'wiki_page_updated'],

    ],

    [

        'eventname' => '\mod_wiki\event\page_deleted',

        'callback' => [\local_zsk_ai_generated\observer::class, 'wiki_page_deleted'],

    ],

    [

        'eventname' => '\mod_workshop\event\submission_created',

        'callback' => [\local_zsk_ai_generated\observer::class, 'workshop_submission_created'],

    ],

    [

        'eventname' => '\mod_workshop\event\submission_updated',

        'callback' => [\local_zsk_ai_generated\observer::class, 'workshop_submission_updated'],

    ],

    [

        'eventname' => '\mod_workshop\event\submission_deleted',

        'callback' => [\local_zsk_ai_generated\observer::class, 'workshop_submission_deleted'],

    ],

    [

        'eventname' => '\mod_data\event\record_deleted',

        'callback' => [\local_zsk_ai_generated\observer::class, 'data_record_deleted'],

    ],

];

