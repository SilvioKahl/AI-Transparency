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
 * Multilang text helpers ({mlang} syntax).
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated\util;

defined('MOODLE_INTERNAL') || die();

/**
 * Parses Moodle-style multilang text blocks.
 */
class multilang {

    /**
     * Extract the text for a language from a {mlang} string.
     *
     * Supports:
     * - {mlang de}Text{mlang}
     * - {mlang de,en}Shared text{mlang}
     * - {mlang other}Fallback{mlang}
     *
     * @param string $text
     * @param string|null $lang
     * @return string Empty string when no matching block exists.
     */
    public static function filter(string $text, ?string $lang = null): string {
        $text = trim($text);
        if ($text === '') {
            return '';
        }

        if ($lang === null) {
            $lang = local_zsk_ai_generated_get_display_language();
        }

        $lang = core_text::strtolower(trim($lang));
        $langshort = strlen($lang) > 2 ? substr($lang, 0, 2) : $lang;

        if (!preg_match_all('/\{mlang\s+([a-z0-9_,-]+)\}(.*?)\{mlang\}/is', $text, $matches, PREG_SET_ORDER)) {
            return $text;
        }

        $fallback = '';
        $first = '';

        foreach ($matches as $match) {
            $langs = array_map('trim', explode(',', core_text::strtolower($match[1])));
            $content = trim($match[2]);
            if ($content === '') {
                continue;
            }

            if ($first === '') {
                $first = $content;
            }

            if (in_array('other', $langs, true)) {
                $fallback = $content;
            }

            foreach ($langs as $candidate) {
                if ($candidate === $lang || $candidate === $langshort) {
                    return $content;
                }
            }
        }

        if ($fallback !== '') {
            return $fallback;
        }

        return $first;
    }
}
