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
 * Registry of activity components for student AI transparency (roadmap).
 */
class supported_components {

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_PLANNED = 'planned';
    public const STATUS_EXTERNAL = 'external';

    /**
     * @return array<string, array{status: string, itemlabel: string, pdfref: string}>
     */
    public static function get_all(): array {
        return [
            transparency_service::COMPONENT_ASSIGN => [
                'status' => self::STATUS_AVAILABLE,
                'itemlabel' => 'submissionid',
                'pdfref' => 'Aufgabe (Dateiupload / Online-Text)',
            ],
            transparency_service::COMPONENT_FORUM => [
                'status' => self::STATUS_AVAILABLE,
                'itemlabel' => 'postid',
                'pdfref' => 'Forum',
            ],
            transparency_service::COMPONENT_WORKSHOP => [
                'status' => self::STATUS_AVAILABLE,
                'itemlabel' => 'submissionid',
                'pdfref' => 'Workshop',
            ],
            transparency_service::COMPONENT_GLOSSARY => [
                'status' => self::STATUS_AVAILABLE,
                'itemlabel' => 'entryid',
                'pdfref' => 'Glossar',
            ],
            transparency_service::COMPONENT_WIKI => [
                'status' => self::STATUS_AVAILABLE,
                'itemlabel' => 'pageid',
                'pdfref' => 'Wiki',
            ],
            transparency_service::COMPONENT_DATA => [
                'status' => self::STATUS_AVAILABLE,
                'itemlabel' => 'recordid',
                'pdfref' => 'Datenbank',
            ],
            'mod_h5pactivity' => [
                'status' => self::STATUS_PLANNED,
                'itemlabel' => 'attemptid',
                'pdfref' => 'H5P (Studierende erstellen Inhalte)',
            ],
        ];
    }

    /**
     * @param string $component
     * @return bool
     */
    public static function is_available(string $component): bool {
        $all = self::get_all();
        return isset($all[$component]) && $all[$component]['status'] === self::STATUS_AVAILABLE;
    }

    /**
     * @return string[]
     */
    public static function get_available_components(): array {
        $available = [];
        foreach (self::get_all() as $component => $info) {
            if ($info['status'] === self::STATUS_AVAILABLE) {
                $available[] = $component;
            }
        }
        return $available;
    }
}
