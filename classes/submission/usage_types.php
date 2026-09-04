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
 * Usage type constants for student AI transparency declarations.
 */
class usage_types {

    public const BRAINSTORMING = 'brainstorming';
    public const OUTLINE = 'outline';
    public const LANGUAGE = 'language';
    public const TRANSLATION = 'translation';
    public const DRAFT = 'draft';
    public const CODE = 'code';
    public const OTHER = 'other';

    /**
     * @return array<string, string>
     */
    public static function get_options(): array {
        return [
            self::BRAINSTORMING => 'submission_usage_brainstorming',
            self::OUTLINE => 'submission_usage_outline',
            self::LANGUAGE => 'submission_usage_language',
            self::TRANSLATION => 'submission_usage_translation',
            self::DRAFT => 'submission_usage_draft',
            self::CODE => 'submission_usage_code',
            self::OTHER => 'submission_usage_other',
        ];
    }

    /**
     * @param mixed $values
     * @return string[]
     */
    public static function normalize_list($values): array {
        if (!is_array($values)) {
            $values = [];
        }

        $allowed = array_keys(self::get_options());
        $normalized = [];
        foreach ($values as $value) {
            $value = (string) $value;
            if (in_array($value, $allowed, true)) {
                $normalized[$value] = $value;
            }
        }

        return array_values($normalized);
    }

    /**
     * @param string|null $json
     * @return string[]
     */
    public static function decode(?string $json): array {
        if ($json === null || $json === '') {
            return [];
        }

        $decoded = json_decode($json, true);
        return self::normalize_list(is_array($decoded) ? $decoded : []);
    }

    /**
     * @param string[] $values
     * @return string
     */
    public static function encode(array $values): string {
        return json_encode(self::normalize_list($values), JSON_UNESCAPED_UNICODE);
    }
}
