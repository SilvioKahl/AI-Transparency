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
 * HTML renderer for student submission transparency metadata.
 */
class renderer {

    /**
     * Compact badge with hover tooltip (canonical view output).
     *
     * @param object $meta
     * @return string
     */
    public static function render_submission_metadata(object $meta): string {
        return self::render_list_badge($meta);
    }

    /**
     * Compact badge with tooltip for all view contexts.
     *
     * @param object $meta
     * @return string
     */
    public static function render_list_badge(object $meta): string {
        if (empty($meta->aiused)) {
            return '';
        }

        $label = function_exists('local_zsk_ai_generated_get_badge_label')
            ? format_string(local_zsk_ai_generated_get_badge_label())
            : get_string('submission_list_badge_label', 'local_zsk_ai_generated');

        return \html_writer::span(
            $label,
            'local-zsk-ai-generated-badge local-zsk-ai-submission-list-badge local-zsk-ai-generated-tooltip-float',
            [
                'data-tooltip' => self::build_tooltip($meta),
                'tabindex' => '0',
                'role' => 'note',
            ]
        );
    }

    /**
     * @param object $meta
     * @return string
     */
    protected static function build_tooltip(object $meta): string {
        $parts = [get_string('submission_list_badge_tooltip', 'local_zsk_ai_generated')];

        $tool = trim((string) ($meta->tool ?? ''));
        if ($tool !== '') {
            $parts[] = get_string('submission_display_tool', 'local_zsk_ai_generated') . ': ' . $tool;
        }

        $usagetypes = $meta->usagetypeslist ?? usage_types::decode($meta->usagetypes ?? null);
        if ($usagetypes !== []) {
            $labels = [];
            foreach ($usagetypes as $type) {
                $stringid = usage_types::get_options()[$type] ?? null;
                if ($stringid) {
                    $labels[] = get_string($stringid, 'local_zsk_ai_generated');
                }
            }
            if ($labels !== []) {
                $parts[] = get_string('submission_display_usage', 'local_zsk_ai_generated') . ': ' . implode(', ', $labels);
            }
        }

        $description = trim((string) ($meta->description ?? ''));
        if ($description !== '') {
            $parts[] = get_string('submission_display_description', 'local_zsk_ai_generated') . ': ' . $description;
        }

        return implode(' ', $parts);
    }
}
