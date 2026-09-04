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
 * Transparency metadata for AI-labelled courses and activities.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated;

defined('MOODLE_INTERNAL') || die();

/**
 * Stores and renders optional AI transparency metadata.
 */
class meta {

    public const TABLE = 'local_zsk_ai_generated_meta';

    public const FIELD_LEVEL = 'local_zsk_ai_meta_ailevel';
    public const FIELD_TOOL = 'local_zsk_ai_meta_aitool';
    public const FIELD_TOOL_OTHER = 'local_zsk_ai_meta_aitoolother';
    public const FIELD_REVIEWER = 'local_zsk_ai_meta_humanreviewer';
    public const FIELD_DISCLAIMER = 'local_zsk_ai_meta_disclaimer';
    public const FIELD_AICREATED_SET = 'local_zsk_ai_meta_aicreated_set';
    public const FIELD_AICREATED = 'local_zsk_ai_meta_aicreated';

    public const LEVEL_MOSTLY_AI = 'mostly_ai';
    public const LEVEL_ASSISTED = 'assisted';
    public const LEVEL_HUMAN = 'human';

    public const TOOL_CHATGPT = 'chatgpt';
    public const TOOL_CLAUDE = 'claude';
    public const TOOL_GEMINI = 'gemini';
    public const TOOL_COPILOT = 'copilot';
    public const TOOL_OTHER = 'other';

    public const DISCLAIMER_NONE = 'none';
    public const DISCLAIMER_GENERATED = 'generated';
    public const DISCLAIMER_ASSISTED = 'assisted';
    public const DISCLAIMER_REVIEWED = 'reviewed';
    public const DISCLAIMER_VALIDATED = 'validated';

    /**
     * @return bool
     */
    public static function is_ampel_enabled(): bool {
        return self::is_setting_enabled('meta_ampel_enabled');
    }

    /**
     * @return bool
     */
    public static function is_tool_enabled(): bool {
        return self::is_setting_enabled('meta_tool_enabled');
    }

    /**
     * @return bool
     */
    public static function is_reviewer_enabled(): bool {
        return self::is_setting_enabled('meta_reviewer_enabled');
    }

    /**
     * @return bool
     */
    public static function is_disclaimer_enabled(): bool {
        return self::is_setting_enabled('meta_disclaimer_enabled');
    }

    /**
     * @return bool
     */
    public static function has_any_field_enabled(): bool {
        return self::is_ampel_enabled()
            || self::is_tool_enabled()
            || self::is_reviewer_enabled()
            || self::is_disclaimer_enabled();
    }

    /**
     * @param string $name
     * @return bool
     */
    protected static function is_setting_enabled(string $name): bool {
        $value = get_config('local_zsk_ai_generated', $name);
        if ($value === false || $value === null || $value === '') {
            return true;
        }

        return ((string) $value === '1');
    }

    /**
     * @return string[]
     */
    public static function get_level_options(): array {
        return [
            self::LEVEL_HUMAN => 'meta_level_human',
            self::LEVEL_ASSISTED => 'meta_level_assisted',
            self::LEVEL_MOSTLY_AI => 'meta_level_mostly_ai',
        ];
    }

    /**
     * @return string[]
     */
    public static function get_tool_options(): array {
        return [
            self::TOOL_CHATGPT => 'meta_tool_chatgpt',
            self::TOOL_CLAUDE => 'meta_tool_claude',
            self::TOOL_GEMINI => 'meta_tool_gemini',
            self::TOOL_COPILOT => 'meta_tool_copilot',
            self::TOOL_OTHER => 'meta_tool_other',
        ];
    }

    /**
     * @return string[]
     */
    public static function get_disclaimer_options(): array {
        return [
            self::DISCLAIMER_NONE => 'meta_disclaimer_none',
            self::DISCLAIMER_GENERATED => 'meta_disclaimer_generated',
            self::DISCLAIMER_ASSISTED => 'meta_disclaimer_assisted',
            self::DISCLAIMER_REVIEWED => 'meta_disclaimer_reviewed',
            self::DISCLAIMER_VALIDATED => 'meta_disclaimer_validated',
        ];
    }

    /**
     * @return string
     */
    public static function get_default_level(): string {
        return self::LEVEL_MOSTLY_AI;
    }

    /**
     * @return string
     */
    public static function get_default_disclaimer(): string {
        return self::DISCLAIMER_NONE;
    }

    /**
     * @param int $courseid
     * @return \stdClass|null
     */
    public static function get_for_course(int $courseid): ?\stdClass {
        return self::get_record($courseid, 0);
    }

    /**
     * @param int $cmid
     * @return \stdClass|null
     */
    public static function get_for_cm(int $cmid): ?\stdClass {
        global $DB;

        if ($cmid <= 0) {
            return null;
        }

        return $DB->get_record(self::TABLE, ['cmid' => $cmid]) ?: null;
    }

    /**
     * @param int $courseid
     * @param int $cmid
     * @return \stdClass|null
     */
    protected static function get_record(int $courseid, int $cmid): ?\stdClass {
        global $DB;

        if ($courseid <= 0) {
            return null;
        }

        return $DB->get_record(self::TABLE, [
            'courseid' => $courseid,
            'cmid' => $cmid,
        ]) ?: null;
    }

    /**
     * @param \MoodleQuickForm $mform
     * @param string $flagfield
     * @return void
     */
    public static function add_form_elements(\MoodleQuickForm $mform, string $flagfield): void {
        if (!self::has_any_field_enabled()) {
            return;
        }

        if ($mform->elementExists(self::FIELD_LEVEL)) {
            return;
        }

        $mform->addElement(
            'static',
            'local_zsk_ai_meta_intro',
            '',
            get_string('meta_form_intro', 'local_zsk_ai_generated')
        );
        $mform->hideIf('local_zsk_ai_meta_intro', $flagfield, 'notchecked');

        if (self::is_ampel_enabled()) {
            $levels = [];
            foreach (self::get_level_options() as $key => $stringid) {
                $levels[$key] = get_string($stringid, 'local_zsk_ai_generated');
            }
            $mform->addElement(
                'select',
                self::FIELD_LEVEL,
                get_string('meta_level', 'local_zsk_ai_generated'),
                $levels
            );
            $mform->setDefault(self::FIELD_LEVEL, self::get_default_level());
            $mform->hideIf(self::FIELD_LEVEL, $flagfield, 'notchecked');
        }

        if (self::is_tool_enabled()) {
            $tools = [];
            foreach (self::get_tool_options() as $key => $stringid) {
                $tools[$key] = get_string($stringid, 'local_zsk_ai_generated');
            }
            $mform->addElement(
                'select',
                self::FIELD_TOOL,
                get_string('meta_tool', 'local_zsk_ai_generated'),
                $tools
            );
            $mform->addElement(
                'text',
                self::FIELD_TOOL_OTHER,
                get_string('meta_tool_other_label', 'local_zsk_ai_generated'),
                ['size' => 40]
            );
            $mform->setType(self::FIELD_TOOL_OTHER, PARAM_TEXT);
            $mform->hideIf(self::FIELD_TOOL, $flagfield, 'notchecked');
            $mform->hideIf(self::FIELD_TOOL_OTHER, $flagfield, 'notchecked');
            $mform->hideIf(self::FIELD_TOOL_OTHER, self::FIELD_TOOL, 'neq', self::TOOL_OTHER);
        }

        if (self::is_reviewer_enabled()) {
            global $USER;
            $revieweroptions = [];
            if (isloggedin() && !isguestuser()) {
                $revieweroptions = self::userids_to_options([(int) $USER->id]);
            }

            $mform->addElement(
                'autocomplete',
                self::FIELD_REVIEWER,
                get_string('meta_reviewer', 'local_zsk_ai_generated'),
                $revieweroptions,
                [
                    'multiple' => false,
                    'ajax' => 'core_user/form_user_selector',
                    'casesensitive' => false,
                    'showsuggestions' => true,
                    'valuehtmlcallback' => [self::class, 'format_reviewer_name'],
                ]
            );
            $mform->hideIf(self::FIELD_REVIEWER, $flagfield, 'notchecked');
        }

        if (self::is_disclaimer_enabled()) {
            $disclaimers = [];
            foreach (self::get_disclaimer_options() as $key => $stringid) {
                $disclaimers[$key] = get_string($stringid, 'local_zsk_ai_generated');
            }
            $mform->addElement(
                'select',
                self::FIELD_DISCLAIMER,
                get_string('meta_disclaimer', 'local_zsk_ai_generated'),
                $disclaimers
            );
            $mform->setDefault(self::FIELD_DISCLAIMER, self::get_default_disclaimer());
            $mform->hideIf(self::FIELD_DISCLAIMER, $flagfield, 'notchecked');
        }

        $aicreatedgroup = [];
        $aicreatedgroup[] = $mform->createElement(
            'advcheckbox',
            self::FIELD_AICREATED_SET,
            get_string('meta_aicreated', 'local_zsk_ai_generated')
        );
        $aicreatedgroup[] = $mform->createElement(
            'date_selector',
            self::FIELD_AICREATED,
            ''
        );
        $mform->addGroup($aicreatedgroup, 'local_zsk_ai_meta_aicreated_group', '', ' ', false);
        $mform->hideIf('local_zsk_ai_meta_aicreated_group', $flagfield, 'notchecked');
        $mform->disabledIf(self::FIELD_AICREATED, self::FIELD_AICREATED_SET, 'notchecked');
    }

    /**
     * @param \MoodleQuickForm $mform
     * @param int $courseid
     * @param int $cmid
     * @return void
     */
    public static function set_form_defaults(\MoodleQuickForm $mform, int $courseid, int $cmid = 0): void {
        if (!self::has_any_field_enabled()) {
            return;
        }

        $record = $cmid > 0 ? self::get_for_cm($cmid) : self::get_for_course($courseid);
        if (!$record) {
            global $USER;
            if (self::is_reviewer_enabled() && $mform->elementExists(self::FIELD_REVIEWER)) {
                $mform->setDefault(self::FIELD_REVIEWER, (int) $USER->id);
            }
            return;
        }

        $reviewerid = 0;
        if (self::is_reviewer_enabled() && $mform->elementExists(self::FIELD_REVIEWER)) {
            if (!empty($record->humanreviewer)) {
                $reviewerid = (int) $record->humanreviewer;
            } else {
                global $USER;
                $reviewerid = (int) $USER->id;
            }
            $element = $mform->getElement(self::FIELD_REVIEWER);
            if ($element && method_exists($element, 'load')) {
                $element->load(self::userids_to_options([$reviewerid]));
            }
            $mform->setDefault(self::FIELD_REVIEWER, $reviewerid);
        }

        if (self::is_ampel_enabled() && $mform->elementExists(self::FIELD_LEVEL) && !empty($record->ailevel)) {
            $mform->setDefault(self::FIELD_LEVEL, $record->ailevel);
        }
        if (self::is_tool_enabled() && $mform->elementExists(self::FIELD_TOOL) && !empty($record->aitool)) {
            $mform->setDefault(self::FIELD_TOOL, $record->aitool);
        }
        if (self::is_tool_enabled() && $mform->elementExists(self::FIELD_TOOL_OTHER) && !empty($record->aitoolother)) {
            $mform->setDefault(self::FIELD_TOOL_OTHER, $record->aitoolother);
        }
        if (self::is_disclaimer_enabled() && $mform->elementExists(self::FIELD_DISCLAIMER) && !empty($record->disclaimer)) {
            $mform->setDefault(self::FIELD_DISCLAIMER, $record->disclaimer);
        }
        if ($mform->elementExists(self::FIELD_AICREATED) && !empty($record->aicreated)) {
            $mform->setDefault(self::FIELD_AICREATED_SET, 1);
            $mform->setDefault(self::FIELD_AICREATED, (int) $record->aicreated);
        }
    }

    /**
     * @param \stdClass $data
     * @param int $courseid
     * @param int $cmid
     * @param bool $flagged
     * @return void
     */
    public static function save_from_form_data(\stdClass $data, int $courseid, int $cmid, bool $flagged): void {
        if ($courseid <= 0) {
            return;
        }

        if (!$flagged) {
            $before = self::get_record($courseid, $cmid);
            self::delete_for_target($courseid, $cmid);
            audit::log_meta_change($courseid, $cmid, $before, null);
            return;
        }

        if (!self::has_any_field_enabled() && empty($data->{self::FIELD_AICREATED_SET})) {
            return;
        }

        global $DB, $USER;

        $before = self::get_record($courseid, $cmid);
        $record = self::build_record_from_form($data);
        $record->courseid = $courseid;
        $record->cmid = $cmid;
        $record->usermodified = (int) $USER->id;
        $record->timemodified = time();

        $existing = self::get_record($courseid, $cmid);
        if ($existing) {
            $record->id = $existing->id;
            $DB->update_record(self::TABLE, $record);
            audit::log_meta_change($courseid, $cmid, $before, $record);
            return;
        }

        $DB->insert_record(self::TABLE, $record);
        audit::log_meta_change($courseid, $cmid, $before, $record);
    }

    /**
     * @param \stdClass $data
     * @return \stdClass
     */
    protected static function build_record_from_form(\stdClass $data): \stdClass {
        $record = (object) [
            'ailevel' => '',
            'aitool' => '',
            'aitoolother' => '',
            'humanreviewer' => 0,
            'disclaimer' => self::DISCLAIMER_NONE,
            'aicreated' => 0,
        ];

        if (self::is_ampel_enabled() && isset($data->{self::FIELD_LEVEL})) {
            $level = (string) $data->{self::FIELD_LEVEL};
            if (array_key_exists($level, self::get_level_options())) {
                $record->ailevel = $level;
            }
        } else {
            $record->ailevel = self::get_default_level();
        }

        if (self::is_tool_enabled() && isset($data->{self::FIELD_TOOL})) {
            $tool = (string) $data->{self::FIELD_TOOL};
            if (array_key_exists($tool, self::get_tool_options())) {
                $record->aitool = $tool;
            }
            if ($tool === self::TOOL_OTHER && isset($data->{self::FIELD_TOOL_OTHER})) {
                $record->aitoolother = trim((string) $data->{self::FIELD_TOOL_OTHER});
            }
        }

        if (self::is_reviewer_enabled() && !empty($data->{self::FIELD_REVIEWER})) {
            $record->humanreviewer = (int) $data->{self::FIELD_REVIEWER};
        } else if (self::is_reviewer_enabled()) {
            global $USER;
            $record->humanreviewer = (int) $USER->id;
        }

        if (self::is_disclaimer_enabled() && isset($data->{self::FIELD_DISCLAIMER})) {
            $disclaimer = (string) $data->{self::FIELD_DISCLAIMER};
            if (array_key_exists($disclaimer, self::get_disclaimer_options())) {
                $record->disclaimer = $disclaimer;
            }
        }

        if (!empty($data->{self::FIELD_AICREATED_SET}) && !empty($data->{self::FIELD_AICREATED})) {
            $record->aicreated = (int) $data->{self::FIELD_AICREATED};
        }

        return $record;
    }

    /**
     * @param int $courseid
     * @return void
     */
    public static function delete_for_course(int $courseid): void {
        global $DB;
        $DB->delete_records(self::TABLE, ['courseid' => $courseid]);
    }

    /**
     * @param int $cmid
     * @return void
     */
    public static function delete_for_cm(int $cmid): void {
        global $DB;
        $DB->delete_records(self::TABLE, ['cmid' => $cmid]);
    }

    /**
     * @param int $courseid
     * @param int $cmid
     * @return void
     */
    public static function delete_for_target(int $courseid, int $cmid): void {
        global $DB;
        $DB->delete_records(self::TABLE, [
            'courseid' => $courseid,
            'cmid' => $cmid,
        ]);
    }

    /**
     * @param \stdClass|null $record
     * @param bool $isactivity
     * @return string
     */
    public static function format_tooltip(?\stdClass $record, bool $isactivity = false): string {
        $base = $isactivity
            ? local_zsk_ai_generated_get_activity_badge_tooltip()
            : local_zsk_ai_generated_get_badge_tooltip();

        $details = self::format_details_text($record);
        if ($details === '') {
            return $base;
        }

        return $base . "\n\n" . $details;
    }

    /**
     * @param \stdClass|null $record
     * @return string
     */
    public static function format_details_text(?\stdClass $record): string {
        if (!$record) {
            return '';
        }

        $lines = [];
        $lang = local_zsk_ai_generated_get_display_language();

        if (self::is_ampel_enabled() && !empty($record->ailevel)) {
            $options = self::get_level_options();
            if (isset($options[$record->ailevel])) {
                $lines[] = get_string_manager()->get_string('meta_level', 'local_zsk_ai_generated', null, $lang)
                    . ': '
                    . get_string_manager()->get_string($options[$record->ailevel], 'local_zsk_ai_generated', null, $lang);
            }
        }

        $toollabel = self::format_tool_label($record, $lang);
        if ($toollabel !== '') {
            $lines[] = get_string_manager()->get_string('meta_tool', 'local_zsk_ai_generated', null, $lang)
                . ': ' . $toollabel;
        }

        if (self::is_reviewer_enabled() && !empty($record->humanreviewer)) {
            $user = \core_user::get_user((int) $record->humanreviewer);
            if ($user) {
                $lines[] = get_string_manager()->get_string('meta_reviewer', 'local_zsk_ai_generated', null, $lang)
                    . ': ' . fullname($user);
            }
        }

        if (!empty($record->aicreated)) {
            $lines[] = get_string_manager()->get_string('meta_aicreated', 'local_zsk_ai_generated', null, $lang)
                . ': ' . userdate((int) $record->aicreated, get_string('strftimedate', 'langconfig'));
        }

        return implode("\n", $lines);
    }

    /**
     * @param \stdClass $record
     * @param string $lang
     * @return string
     */
    protected static function format_tool_label(\stdClass $record, string $lang): string {
        if (!self::is_tool_enabled() || empty($record->aitool)) {
            return '';
        }

        $options = self::get_tool_options();
        if (!isset($options[$record->aitool])) {
            return '';
        }

        $label = get_string_manager()->get_string($options[$record->aitool], 'local_zsk_ai_generated', null, $lang);
        if ($record->aitool === self::TOOL_OTHER && !empty($record->aitoolother)) {
            $label .= ' (' . $record->aitoolother . ')';
        }

        return $label;
    }

    /**
     * @param \stdClass|null $record
     * @return string
     */
    public static function get_disclaimer_text(?\stdClass $record): string {
        if (!$record || !self::is_disclaimer_enabled() || empty($record->disclaimer)) {
            return '';
        }

        if ($record->disclaimer === self::DISCLAIMER_NONE) {
            return '';
        }

        $key = 'meta_disclaimer_text_' . $record->disclaimer;
        return local_zsk_ai_generated_get_string($key);
    }

    /**
     * @param \stdClass|null $record
     * @return string
     */
    public static function render_details_html(?\stdClass $record): string {
        if (!$record) {
            return '';
        }

        $items = [];
        $lang = local_zsk_ai_generated_get_display_language();

        if (self::is_ampel_enabled() && !empty($record->ailevel)) {
            $options = self::get_level_options();
            if (isset($options[$record->ailevel])) {
                $items[] = [
                    get_string_manager()->get_string('meta_level', 'local_zsk_ai_generated', null, $lang),
                    get_string_manager()->get_string($options[$record->ailevel], 'local_zsk_ai_generated', null, $lang),
                ];
            }
        }

        $toollabel = self::format_tool_label($record, $lang);
        if ($toollabel !== '') {
            $items[] = [
                get_string_manager()->get_string('meta_tool', 'local_zsk_ai_generated', null, $lang),
                $toollabel,
            ];
        }

        if (self::is_reviewer_enabled() && !empty($record->humanreviewer)) {
            $user = \core_user::get_user((int) $record->humanreviewer);
            if ($user) {
                $items[] = [
                    get_string_manager()->get_string('meta_reviewer', 'local_zsk_ai_generated', null, $lang),
                    fullname($user),
                ];
            }
        }

        if (!empty($record->aicreated)) {
            $items[] = [
                get_string_manager()->get_string('meta_aicreated', 'local_zsk_ai_generated', null, $lang),
                userdate((int) $record->aicreated, get_string('strftimedate', 'langconfig')),
            ];
        }

        if (empty($items)) {
            return '';
        }

        $rows = '';
        foreach ($items as $item) {
            $rows .= \html_writer::tag('dt', $item[0])
                . \html_writer::tag('dd', s($item[1]));
        }

        return \html_writer::tag('dl', $rows, ['class' => 'local-zsk-ai-generated-meta-details']);
    }

    /**
     * @param int[] $userids
     * @return array<int, string>
     */
    public static function userids_to_options(array $userids): array {
        global $DB;

        $userids = array_values(array_unique(array_filter(array_map('intval', $userids))));
        if ($userids === []) {
            return [];
        }

        [$insql, $params] = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);
        $users = $DB->get_records_select('user', "id {$insql} AND deleted = 0", $params);
        $options = [];
        foreach ($userids as $userid) {
            if (!isset($users[$userid])) {
                continue;
            }
            $user = $users[$userid];
            $options[$userid] = fullname($user) . ' (' . $user->email . ')';
        }

        return $options;
    }

    /**
     * @param int|string $userid
     * @return string
     */
    public static function format_reviewer_name($userid): string {
        global $DB;

        $userid = (int) $userid;
        if ($userid <= 0) {
            return '';
        }

        $user = $DB->get_record('user', ['id' => $userid], 'id,firstname,lastname,email', IGNORE_MISSING);
        if (!$user) {
            return '';
        }

        return fullname($user) . ' (' . $user->email . ')';
    }
}
