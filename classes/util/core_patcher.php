<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_zsk_ai_generated\util;

defined('MOODLE_INTERNAL') || die();

/**
 * Applies minimal integration snippets to Moodle core activity files.
 */
class core_patcher {

    public const MARKER = 'ZSK-AI-GENERATED-SUBMISSION';
    public const CONFIG_VERSION = 'core_patch_version';

    /**
     * @return array<string, mixed>
     */
    public static function get_status(): array {
        global $CFG;

        $applied = (int) get_config('local_zsk_ai_generated', self::CONFIG_VERSION);
        $expected = self::get_patch_version();
        $missing = [];

        foreach (self::get_patch_definitions() as $patch) {
            $path = $CFG->dirroot . '/' . $patch['file'];
            if (!file_exists($path)) {
                if (!empty($patch['optional'])) {
                    continue;
                }
                $missing[] = $patch['file'] . ' (missing)';
                continue;
            }
            $content = file_get_contents($path);
            if (strpos($content, self::MARKER . ':' . $patch['id']) === false) {
                $missing[] = $patch['file'] . ' #' . $patch['id'];
            }
        }

        return [
            'expected' => $expected,
            'applied' => $applied,
            'ok' => ($applied >= $expected && $missing === []),
            'missing' => $missing,
        ];
    }

    /**
     * @return string HTML for admin settings.
     */
    public static function get_status_html(): string {
        $status = self::get_status();
        $class = $status['ok'] ? 'alert alert-success' : 'alert alert-warning';
        $message = $status['ok']
            ? get_string('core_patch_status_ok', 'local_zsk_ai_generated')
            : get_string('core_patch_status_missing', 'local_zsk_ai_generated', implode(', ', $status['missing']));

        $html = \html_writer::div($message, $class);
        if (!$status['ok']) {
            $html .= \html_writer::alist([
                get_string('core_patch_status_help_upgrade', 'local_zsk_ai_generated'),
                get_string('core_patch_status_help_manual', 'local_zsk_ai_generated'),
            ], ['class' => 'mb-0']);
        }

        return $html;
    }

    /**
     * @return bool
     */
    public static function remove_all(): bool {
        global $CFG;

        foreach (self::get_patch_definitions() as $patch) {
            $path = $CFG->dirroot . '/' . $patch['file'];
            if (file_exists($path)) {
                self::strip_legacy_zsk_content($path);
            }
        }

        $ok = true;
        foreach (self::get_patch_definitions() as $patch) {
            $path = $CFG->dirroot . '/' . $patch['file'];
            if (!file_exists($path)) {
                continue;
            }
            if (!self::remove_patch($path, $patch)) {
                $ok = false;
            }
        }

        self::remove_save_patch_snippets($CFG->dirroot . '/mod/forum/post.php');
        self::remove_save_patch_snippets($CFG->dirroot . '/mod/glossary/edit.php');

        set_config(self::CONFIG_VERSION, 0, 'local_zsk_ai_generated');

        return $ok;
    }

    /**
     * @return bool
     */
    public static function apply_all(): bool {
        global $CFG;

        self::cleanup_obsolete_patches();
        self::repair_broken_core_references();

        $ok = true;
        foreach (self::get_patch_definitions() as $patch) {
            $path = $CFG->dirroot . '/' . $patch['file'];
            if (!file_exists($path)) {
                if (!empty($patch['optional'])) {
                    continue;
                }
                $ok = false;
                continue;
            }
            if (!self::apply_patch($path, $patch)) {
                $ok = false;
            }
        }

        if ($ok) {
            set_config(self::CONFIG_VERSION, self::get_patch_version(), 'local_zsk_ai_generated');
        }

        return $ok;
    }

    /**
     * Repairs known bad revert states in patched core files.
     *
     * @return void
     */
    protected static function repair_broken_core_references(): void {
        global $CFG;

        self::repair_namespaced_forum_form_reference(
            $CFG->dirroot . '/mod/forum/classes/local/renderers/discussion_list.php'
        );
        self::deduplicate_data_edit_render();
        self::repair_wiki_pagelib_save();
    }

    /**
     * Ensure wiki save patch is present (flexible anchors for Moodle 4.1–4.5).
     *
     * @return void
     */
    protected static function repair_wiki_pagelib_save(): void {
        global $CFG;

        $path = $CFG->dirroot . '/mod/wiki/pagelib.php';
        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        $marker = self::MARKER . ':wiki_pagelib_save';
        if (strpos($content, $marker) !== false) {
            return;
        }

        if (strpos($content, "save_submission_from_request(") !== false
                && strpos($content, "'wiki'") !== false) {
            $content = preg_replace(
                '/(save_submission_from_request\(\s*\R\s*[\'"]wiki[\'"][\s\S]*?\);\s*\R\s*\})/',
                '$1' . "\n        // " . $marker . "\n",
                $content,
                1
            );
            if ($content !== null && self::validate_php_syntax_string($content)) {
                file_put_contents($path, $content);
                return;
            }
        }

        $wikisave = self::get_wiki_save_insert_snippet();
        $insertblock = self::build_insert_block($wikisave, $marker, false);
        $patterns = [
            '/(\s*core_tag_tag::set_item_tags\(\s*[\'"]mod_wiki[\'"]\s*,\s*[\'"]wiki_pages[\'"]\s*,'
                . '\s*\$this->page->id\s*,\s*\$this->modcontext\s*,\s*\$data->tags\s*\);\s*\R)/',
            '/(\s*\$save = wiki_save_page\(\$this->page,\s*\$data->newcontent,\s*\$USER->id\);\s*\R)/',
            '/(\s*wiki_delete_locks\(\$this->page->id,\s*\$USER->id,\s*\$this->section\);\s*\R)/',
        ];

        foreach ($patterns as $pattern) {
            if (!preg_match($pattern, $content)) {
                continue;
            }
            $newcontent = preg_replace($pattern, '$1' . $insertblock, $content, 1);
            if ($newcontent !== null && $newcontent !== $content
                    && self::validate_php_syntax_string($newcontent)) {
                file_put_contents($path, $newcontent);
                return;
            }
        }

        foreach (self::get_patch_definitions() as $patch) {
            if (($patch['id'] ?? '') === 'wiki_pagelib_save') {
                self::apply_patch($path, $patch);
                break;
            }
        }
    }

    /**
     * @return string
     */
    protected static function get_wiki_save_insert_snippet(): string {
        return "            if (class_exists(\\local_zsk_ai_generated\\submission\\submission_form_helper::class)) {\n"
            . "                \\local_zsk_ai_generated\\submission\\submission_form_helper::save_submission_from_request(\n"
            . "                    'wiki',\n"
            . "                    (int) \$this->cm->id,\n"
            . "                    (int) \$this->page->id,\n"
            . "                    (int) \$USER->id\n"
            . "                );\n"
            . "            }";
    }

    /**
     * Remove duplicate mod_data KI field blocks (legacy double-patches).
     *
     * @return void
     */
    protected static function deduplicate_data_edit_render(): void {
        global $CFG;

        $path = $CFG->dirroot . '/mod/data/edit.php';
        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        $needle = 'data_adapter::render_edit_fields';
        if (substr_count($content, $needle) <= 1) {
            return;
        }

        $pattern = '/\nif \(class_exists\(\\\\local_zsk_ai_generated\\\\submission\\\\data_adapter::class\)\) \{\n'
            . '\s*echo \\\\local_zsk_ai_generated\\\\submission\\\\data_adapter::render_edit_fields\(\$cm->id, \$rid\);\n'
            . '\}\n(?:\s*\/\/ ' . preg_quote(self::MARKER, '/') . ':data_render\n)?/';

        $seen = false;
        $deduped = preg_replace_callback($pattern, function(array $matches) use (&$seen): string {
            if ($seen) {
                return "\n";
            }
            $seen = true;
            return $matches[0];
        }, $content);

        if ($deduped !== null && $deduped !== $content && self::validate_php_syntax_string($deduped)) {
            file_put_contents($path, $deduped);
        }
    }

    /**
     * @return int
     */
    public static function get_patch_version(): int {
        return 2025061008;
    }

    /**
     * Removes patch snippets that are no longer used (avoids duplicate form fields after upgrades).
     *
     * @return void
     */
    protected static function cleanup_obsolete_patches(): void {
        global $CFG;

        $path = $CFG->dirroot . '/mod/glossary/edit_form.php';
        if (file_exists($path)) {
            $content = file_get_contents($path);
            $original = $content;

            foreach (['glossary_form_def', 'glossary_form_val'] as $id) {
                $marker = self::MARKER . ':' . $id;
                if (strpos($content, $marker) === false) {
                    continue;
                }
                $pattern = '/\s*if \(class_exists\(\\\\local_zsk_ai_generated\\\\submission\\\\submission_integrator::class\)\) \{'
                    . '[\s\S]*?\/\/ ' . preg_quote($marker, '/') . '\s*\n/';
                $content = preg_replace($pattern, "\n", $content);
            }

            if ($content !== $original) {
                file_put_contents($path, $content);
            }
        }

        self::remove_save_patch_snippets($CFG->dirroot . '/mod/forum/post.php');
        self::remove_save_patch_snippets($CFG->dirroot . '/mod/glossary/edit.php');
        self::cleanup_legacy_wiki_edit_form_patches();
    }

    /**
     * Removes obsolete wiki patches from edit_form.php (replaced by pagelib subclass in 2.4.2).
     *
     * @return void
     */
    protected static function cleanup_legacy_wiki_edit_form_patches(): void {
        global $CFG;

        $path = $CFG->dirroot . '/mod/wiki/edit_form.php';
        if (!file_exists($path)) {
            return;
        }

        foreach (self::get_legacy_wiki_edit_form_patches() as $patch) {
            if (strpos(file_get_contents($path), self::MARKER . ':' . $patch['id']) !== false) {
                self::remove_patch($path, $patch);
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function get_legacy_wiki_edit_form_patches(): array {
        $extend = "        if (class_exists(\\local_zsk_ai_generated\\submission\\submission_integrator::class)) {\n"
            . "            \\local_zsk_ai_generated\\submission\\submission_integrator::extend_form('%s', \$mform, \$this->_customdata);\n"
            . "        }";

        $validate = "        if (class_exists(\\local_zsk_ai_generated\\submission\\submission_integrator::class)) {\n"
            . "            \$zskerrors = \\local_zsk_ai_generated\\submission\\submission_integrator::validate_form('%s', \$data, \$files, \$this->_customdata);\n"
            . "            if (!empty(\$zskerrors)) {\n"
            . "                \$errors = array_merge(\$errors, \$zskerrors);\n"
            . "            }\n"
            . "        }";

        return [
            [
                'id' => 'wiki_form_def',
                'file' => 'mod/wiki/edit_form.php',
                'anchor' => "        \$buttongroup = array();",
                'insert' => sprintf($extend, 'wiki'),
            ],
            [
                'id' => 'wiki_form_val',
                'file' => 'mod/wiki/edit_form.php',
                'mode' => 'after',
                'anchor' => "\$mform->closeHeaderBefore('buttonar');\n    }",
                'insert' => "\n\n    public function validation(\$data, \$files) {\n        \$errors = parent::validation(\$data, \$files);\n"
                    . sprintf($validate, 'wiki') . "\n        return \$errors;\n    }",
            ],
        ];
    }

    /**
     * Removes previously injected save snippets so they can be re-applied with updated logic.
     *
     * @param string $path
     * @return void
     */
    protected static function remove_save_patch_snippets(string $path): void {
        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        $original = $content;

        foreach (self::get_patch_definitions() as $patch) {
            $patchpath = dirname(__DIR__, 3) . '/' . $patch['file'];
            // Resolve via global $CFG when available.
            global $CFG;
            if (isset($CFG->dirroot)) {
                $patchpath = $CFG->dirroot . '/' . $patch['file'];
            }
            if ($patchpath !== $path || ($patch['mode'] ?? 'before') !== 'after') {
                continue;
            }

            $marker = self::MARKER . ':' . $patch['id'];
            $variants = [
                "\n" . self::build_insert_block($patch['insert'], $marker, false),
                self::build_insert_block($patch['insert'], $marker, false),
            ];

            foreach ($variants as $block) {
                $content = str_replace($block, '', $content);
            }

            $content = preg_replace('/\s*\/\/ ' . preg_quote($marker, '/') . '\s*\R?/', "\n", $content);
        }

        if ($content !== $original) {
            file_put_contents($path, $content);
        }
    }

    /**
     * @param string $path
     * @param array $patch
     * @return bool
     */
    protected static function apply_patch(string $path, array $patch): bool {
        $content = file_get_contents($path);
        $marker = self::MARKER . ':' . $patch['id'];

        if (strpos($content, $marker) !== false) {
            return true;
        }

        $anchors = [$patch['anchor']];
        if (!empty($patch['anchors'])) {
            $anchors = array_merge($anchors, $patch['anchors']);
        }

        $mode = $patch['mode'] ?? 'before';
        $inline = ($mode === 'replace');

        foreach ($anchors as $anchor) {
            $inserttext = $patch['insert'];
            if (!empty($patch['inserts']) && isset($patch['inserts'][$anchor])) {
                $inserttext = $patch['inserts'][$anchor];
            }

            if (!empty($patch['replace_all']) && $mode === 'replace') {
                $markerline = self::build_insert_block($inserttext, $marker, false);
                $newcontent = $content;
                $first = true;
                $replaced = 0;
                while (($pos = strpos($newcontent, $anchor)) !== false) {
                    $replacement = $first ? $markerline : $inserttext;
                    $newcontent = substr_replace($newcontent, $replacement, $pos, strlen($anchor));
                    $first = false;
                    $replaced++;
                }
                if ($replaced > 0) {
                    if (!self::write_and_validate_php($path, $newcontent, $content)) {
                        return false;
                    }
                    return true;
                }
                continue;
            }

            $match = self::find_anchor_match($content, $anchor, !empty($patch['allow_multiple']));
            if ($match === null) {
                continue;
            }

            $insertblock = self::build_insert_block($inserttext, $marker, $inline);
            $matchedanchor = $match['text'];
            if ($mode === 'replace') {
                $replacement = $insertblock;
            } else if ($mode === 'after') {
                $replacement = $matchedanchor . "\n" . $insertblock;
            } else {
                $replacement = $insertblock . $matchedanchor;
            }

            $newcontent = self::splice_content(
                $content,
                $match['offset'],
                $match['length'],
                $replacement
            );

            if (!self::write_and_validate_php($path, $newcontent, $content)) {
                return false;
            }

            return true;
        }

        return false;
    }

    /**
     * @param string $path
     * @param array $patch
     * @return bool
     */
    protected static function remove_patch(string $path, array $patch): bool {
        $content = file_get_contents($path);
        $marker = self::MARKER . ':' . $patch['id'];

        if (strpos($content, $marker) === false) {
            return true;
        }

        $original = $content;
        $mode = $patch['mode'] ?? 'before';
        $inline = ($mode === 'replace');
        $newcontent = $content;
        $insertvariants = [$patch['insert']];
        if (!empty($patch['inserts'])) {
            $insertvariants = array_merge($insertvariants, array_values($patch['inserts']));
        }
        $anchorvariants = array_merge([$patch['anchor']], $patch['anchors'] ?? []);

        foreach ($insertvariants as $inserttext) {
            $insertblock = self::build_insert_block($inserttext, $marker, $inline);
            if ($mode === 'replace') {
                foreach ($anchorvariants as $anchor) {
                    $newcontent = str_replace($insertblock, $anchor, $newcontent);
                }
            } else if ($mode === 'after') {
                foreach ($anchorvariants as $anchor) {
                    $combined = $anchor . "\n" . $insertblock;
                    $newcontent = str_replace($combined, $anchor . "\n", $newcontent);
                }
                $match = self::find_anchor_match($newcontent, $insertblock);
                if ($match !== null) {
                    $newcontent = self::splice_content($newcontent, $match['offset'], $match['length'], '');
                }
            } else {
                $combined = $insertblock . $patch['anchor'];
                $newcontent = str_replace($combined, $patch['anchor'], $newcontent);
            }
        }

        $newcontent = self::normalize_line_endings($newcontent);
        $newcontent = preg_replace('/\s*\/\/ ' . preg_quote($marker, '/') . '\s*\R?/', "\n", $newcontent);

        if ($newcontent === $original) {
            return false;
        }

        if (!self::validate_php_syntax_string($newcontent)) {
            // Broken core file: write cleanup anyway so manual restore can proceed.
            file_put_contents($path, $newcontent);
            return false;
        }

        file_put_contents($path, $newcontent);
        return true;
    }

    /**
     * @param string $insert
     * @param string $marker
     * @return string
     */
    protected static function build_insert_block(string $insert, string $marker, bool $inline = false): string {
        // Inline markers break constructor/if lines where code continues on the same line.
        if ($inline && !preg_match('/\(\s*$/', rtrim($insert)) && !preg_match('/\{\s*$/', rtrim($insert))) {
            return rtrim($insert) . ' // ' . $marker;
        }

        return rtrim($insert) . "\n        // " . $marker . "\n";
    }

    /**
     * @param string $path
     * @param string $newcontent
     * @param string $fallback
     * @return bool
     */
    protected static function write_and_validate_php(string $path, string $newcontent, string $fallback): bool {
        if (!file_put_contents($path, $newcontent)) {
            return false;
        }

        if (!self::validate_php_syntax($path)) {
            file_put_contents($path, $fallback);
            return false;
        }

        return true;
    }

    /**
     * @param string $path
     * @return bool
     */
    protected static function validate_php_syntax(string $path): bool {
        $output = [];
        $exitcode = 1;
        @exec('php -l ' . escapeshellarg($path) . ' 2>&1', $output, $exitcode);

        return $exitcode === 0;
    }

    /**
     * Best-effort cleanup for mixed/legacy patch formats on a core PHP file.
     *
     * @param string $path
     * @return void
     */
    protected static function strip_legacy_zsk_content(string $path): void {
        if (!file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        $original = $content;
        $isnamespacedforum = (strpos($path, 'discussion_list.php') !== false);

        $content = str_replace(
            '$mformpost = new \\local_zsk_ai_generated\\form\\forum_post_form(',
            $isnamespacedforum ? '$mformpost = new \\mod_forum_post_form(' : '$mformpost = new mod_forum_post_form(',
            $content
        );

        // In namespaced files, mod_forum_post_form must stay globally qualified.
        if (!$isnamespacedforum) {
            $content = str_replace(
                '$mformpost = new \\mod_forum_post_form(',
                '$mformpost = new mod_forum_post_form(',
                $content
            );
        }

        $content = str_replace(
            '$mform = new \\local_zsk_ai_generated\\form\\glossary_entry_form(',
            '$mform = new mod_glossary_entry_form(',
            $content
        );

        $patterns = [
            '/\s*if \(class_exists\(\\\\local_zsk_ai_generated\\\\submission\\\\[^)]+\)[\s\S]*?\/\/ '
                . preg_quote(self::MARKER, '/') . ':[^\n]+\n/',
            '/\s*if \(class_exists\(\\\\local_zsk_ai_generated\\\\submission\\\\data_adapter::class\)[\s\S]*?\/\/ '
                . preg_quote(self::MARKER, '/') . ':[^\n]+\n/',
            '/\n\/\/ ' . preg_quote(self::MARKER, '/') . ':[^\n]+\n/',
        ];

        foreach ($patterns as $pattern) {
            $content = preg_replace($pattern, "\n", $content);
        }

        if ($content !== $original) {
            file_put_contents($path, $content);
        }

        self::repair_namespaced_forum_form_reference($path);
    }

    /**
     * Fixes broken unqualified mod_forum_post_form in namespaced discussion_list.php.
     *
     * @param string $path
     * @return void
     */
    protected static function repair_namespaced_forum_form_reference(string $path): void {
        if (strpos($path, 'discussion_list.php') === false || !file_exists($path)) {
            return;
        }

        $content = file_get_contents($path);
        $fixed = preg_replace(
            '/\$mformpost = new mod_forum_post_form\(/',
            '$mformpost = new \\mod_forum_post_form(',
            $content,
            -1,
            $count
        );

        if ($count > 0 && $fixed !== false && $fixed !== $content) {
            file_put_contents($path, $fixed);
        }
    }

    /**
     * @param string $content
     * @return string
     */
    protected static function normalize_line_endings(string $content): string {
        return str_replace("\r\n", "\n", $content);
    }

    /**
     * @param string $anchor
     * @return string
     */
    protected static function anchor_to_regex(string $anchor): string {
        $lines = explode("\n", self::normalize_line_endings($anchor));
        $parts = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }
            $parts[] = preg_quote($trimmed, '/');
        }

        return '/' . implode('\\s*\\R\\s*', $parts) . '/';
    }

    /**
     * @param string $content
     * @param string $anchor
     * @return array{text: string, offset: int, length: int}|null
     */
    protected static function find_anchor_match(string $content, string $anchor, bool $allowmultiple = false): ?array {
        $normalized = self::normalize_line_endings($content);
        $pattern = self::anchor_to_regex($anchor);
        if (!preg_match($pattern, $normalized, $matches, PREG_OFFSET_CAPTURE)) {
            return null;
        }

        if (!$allowmultiple && preg_match_all($pattern, $normalized, $allmatches) && count($allmatches[0]) !== 1) {
            return null;
        }

        return [
            'text' => $matches[0][0],
            'offset' => (int) $matches[0][1],
            'length' => strlen($matches[0][0]),
        ];
    }

    /**
     * @param string $content
     * @param int $offset
     * @param int $length
     * @param string $replacement
     * @return string
     */
    protected static function splice_content(string $content, int $offset, int $length, string $replacement): string {
        return substr($content, 0, $offset) . $replacement . substr($content, $offset + $length);
    }

    /**
     * @param string $content
     * @return bool
     */
    protected static function validate_php_syntax_string(string $content): bool {
        $tmp = tempnam(sys_get_temp_dir(), 'zskphp');
        if ($tmp === false) {
            return false;
        }

        file_put_contents($tmp, $content);
        $ok = self::validate_php_syntax($tmp);
        @unlink($tmp);

        return $ok;
    }

    /**
     * @param string $path
     * @return bool
     */
    public static function is_php_syntax_valid(string $path): bool {
        return file_exists($path) && self::validate_php_syntax($path);
    }

    /**
     * @return string
     */
    public static function get_moodle_github_branch(): string {
        global $CFG;

        if (preg_match('/(\d+)\.(\d+)/', $CFG->release, $matches)) {
            return sprintf('MOODLE_%d%s_STABLE', (int) $matches[1], str_pad($matches[2], 2, '0', STR_PAD_LEFT));
        }

        return 'MOODLE_404_STABLE';
    }

    /**
     * @param string $corefile e.g. mod/forum/post.php
     * @return bool
     */
    public static function restore_core_file_from_github(string $corefile): bool {
        global $CFG;

        $branch = self::get_moodle_github_branch();
        $url = 'https://raw.githubusercontent.com/moodle/moodle/' . $branch . '/' . $corefile;
        $target = $CFG->dirroot . '/' . $corefile;

        $data = @file_get_contents($url);
        if ($data === false || $data === '') {
            return false;
        }

        if (!is_dir(dirname($target))) {
            return false;
        }

        if (!file_put_contents($target, $data)) {
            return false;
        }

        return self::validate_php_syntax($target);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected static function get_patch_definitions(): array {
        $extend = "        if (class_exists(\\local_zsk_ai_generated\\submission\\submission_integrator::class)) {\n"
            . "            \\local_zsk_ai_generated\\submission\\submission_integrator::extend_form('%s', \$mform, \$this->_customdata);\n"
            . "        }";

        $validate = "        if (class_exists(\\local_zsk_ai_generated\\submission\\submission_integrator::class)) {\n"
            . "            \$zskerrors = \\local_zsk_ai_generated\\submission\\submission_integrator::validate_form('%s', \$data, \$files, \$this->_customdata);\n"
            . "            if (!empty(\$zskerrors)) {\n"
            . "                \$errors = array_merge(\$errors, \$zskerrors);\n"
            . "            }\n"
            . "        }";

        $forumform = '\\local_zsk_ai_generated\\form\\forum_post_form';
        $glossaryform = '\\local_zsk_ai_generated\\form\\glossary_entry_form';
        $wikiform = '\\local_zsk_ai_generated\\form\\wiki_edit_form';

        $datavalidate = "    if (class_exists(\\local_zsk_ai_generated\\submission\\data_adapter::class) && \$datarecord !== null) {\n"
            . "        \$zskerror = \\local_zsk_ai_generated\\submission\\data_adapter::validate_submission((int) \$cm->id, \$datarecord);\n"
            . "        if (\$zskerror !== null) {\n"
            . "            \$processeddata->validated = false;\n"
            . "            \\core\\notification::error(\$zskerror);\n"
            . "        }\n"
            . "    }";

        $forumpostsave = "            if (class_exists(\\local_zsk_ai_generated\\submission\\submission_form_helper::class)) {\n"
            . "                \\local_zsk_ai_generated\\submission\\submission_form_helper::save_submission_from_request(\n"
            . "                    'forum',\n"
            . "                    (int) \$cm->id,\n"
            . "                    (int) \$fromform->id,\n"
            . "                    (int) \$USER->id\n"
            . "                );\n"
            . "            }";

        $forumdiscussionsave = "                if (class_exists(\\local_zsk_ai_generated\\submission\\submission_form_helper::class)) {\n"
            . "                    \$zskfirstpost = (int) \$DB->get_field('forum_discussions', 'firstpost', ['id' => \$discussion->id]);\n"
            . "                    if (\$zskfirstpost > 0) {\n"
            . "                        \\local_zsk_ai_generated\\submission\\submission_form_helper::save_submission_from_request(\n"
            . "                            'forum',\n"
            . "                            (int) \$cm->id,\n"
            . "                            \$zskfirstpost,\n"
            . "                            (int) \$USER->id\n"
            . "                        );\n"
            . "                    }\n"
            . "                }";

        $forumupdatesave = "        if (class_exists(\\local_zsk_ai_generated\\submission\\submission_form_helper::class)) {\n"
            . "            \\local_zsk_ai_generated\\submission\\submission_form_helper::save_submission_from_request(\n"
            . "                'forum',\n"
            . "                (int) \$cm->id,\n"
            . "                (int) \$fromform->id,\n"
            . "                (int) \$USER->id\n"
            . "            );\n"
            . "        }";

        $glossarysave = "    if (class_exists(\\local_zsk_ai_generated\\submission\\submission_form_helper::class) && !empty(\$entry->id)) {\n"
            . "        \\local_zsk_ai_generated\\submission\\submission_form_helper::save_submission_from_request(\n"
            . "            'glossary',\n"
            . "            (int) \$cm->id,\n"
            . "            (int) \$entry->id,\n"
            . "            (int) \$USER->id\n"
            . "        );\n"
            . "    }";

        $wikisave = self::get_wiki_save_insert_snippet() . "\n";

        return [
            [
                'id' => 'forum_post_php',
                'file' => 'mod/forum/post.php',
                'anchor' => "\$mformpost = new mod_forum_post_form('post.php', [",
                'anchors' => [
                    '$mformpost = new mod_forum_post_form(',
                ],
                'insert' => '$mformpost = new ' . $forumform . "('post.php', [",
                'inserts' => [
                    '$mformpost = new mod_forum_post_form(' => '$mformpost = new ' . $forumform . '(',
                ],
                'mode' => 'replace',
            ],
            [
                'id' => 'forum_discussion_list',
                'file' => 'mod/forum/classes/local/renderers/discussion_list.php',
                'anchor' => '$mformpost = new \\mod_forum_post_form($posturl, $formparams,',
                'anchors' => [
                    '$mformpost = new \\mod_forum_post_form(',
                ],
                'insert' => '$mformpost = new ' . $forumform . '($posturl, $formparams,',
                'inserts' => [
                    '$mformpost = new \\mod_forum_post_form(' => '$mformpost = new ' . $forumform . '(',
                ],
                'mode' => 'replace',
            ],
            [
                'id' => 'glossary_edit_php',
                'file' => 'mod/glossary/edit.php',
                'anchor' => '$mform = new mod_glossary_entry_form(',
                'insert' => '$mform = new ' . $glossaryform . '(',
                'mode' => 'replace',
            ],
            [
                'id' => 'glossary_edit_save',
                'file' => 'mod/glossary/edit.php',
                'mode' => 'after',
                'anchor' => '$entry = glossary_edit_entry($data, $course, $cm, $glossary, $context);',
                'insert' => $glossarysave,
            ],
            [
                'id' => 'forum_post_save',
                'file' => 'mod/forum/post.php',
                'mode' => 'after',
                'anchor' => "            \$event->add_record_snapshot('forum_posts', \$fromform);\n            \$event->add_record_snapshot('forum_discussions', \$discussion);\n            \$event->trigger();\n\n            // Update completion state.",
                'insert' => $forumpostsave,
            ],
            [
                'id' => 'forum_discussion_save',
                'file' => 'mod/forum/post.php',
                'mode' => 'after',
                'anchor' => "                \$event->add_record_snapshot('forum_discussions', \$discussion);\n                \$event->trigger();\n\n                if (\$fromform->mailnow) {",
                'insert' => $forumdiscussionsave,
            ],
            [
                'id' => 'forum_post_update_save',
                'file' => 'mod/forum/post.php',
                'mode' => 'after',
                'anchor' => 'forum_trigger_post_updated_event($post, $discussion, $modcontext, $forum);',
                'insert' => $forumupdatesave,
            ],
            [
                'id' => 'wiki_pagelib_form',
                'file' => 'mod/wiki/pagelib.php',
                'anchor' => '$form = new mod_wiki_edit_form($url, $params);',
                'insert' => '$form = new ' . $wikiform . '($url, $params);',
                'mode' => 'replace',
                'replace_all' => true,
            ],
            [
                'id' => 'wiki_pagelib_save',
                'file' => 'mod/wiki/pagelib.php',
                'mode' => 'after',
                'anchor' => "core_tag_tag::set_item_tags('mod_wiki', 'wiki_pages', \$this->page->id, \$this->modcontext, \$data->tags);",
                'anchors' => [
                    "core_tag_tag::set_item_tags('mod_wiki', 'wiki_pages', \$this->page->id, \$this->modcontext, \$data->tags);",
                    '$save = wiki_save_page($this->page, $data->newcontent, $USER->id);',
                    'wiki_delete_locks($this->page->id, $USER->id, $this->section);',
                ],
                'insert' => $wikisave,
            ],
            [
                'id' => 'workshop_form_def',
                'file' => 'mod/workshop/submission_form.php',
                'anchor' => "        \$this->add_action_buttons();",
                'insert' => sprintf($extend, 'workshop'),
            ],
            [
                'id' => 'workshop_form_val',
                'file' => 'mod/workshop/submission_form.php',
                'anchor' => "        \$errors += \$this->_customdata['workshop']->validate_submission_data(\$data);\n\n        return \$errors;",
                'insert' => sprintf($validate, 'workshop'),
            ],
            [
                'id' => 'data_render',
                'file' => 'mod/data/edit.php',
                'anchor' => "echo \$OUTPUT->heading(\$pagename);",
                'insert' => "if (class_exists(\\local_zsk_ai_generated\\submission\\data_adapter::class)) {\n"
                    . "    echo \\local_zsk_ai_generated\\submission\\data_adapter::render_edit_fields(\$cm->id, \$rid);\n"
                    . "}\n",
            ],
            [
                'id' => 'data_validate',
                'file' => 'mod/data/edit.php',
                'mode' => 'after',
                'anchor' => '$processeddata = data_process_submission($data, $fields, $datarecord);',
                'insert' => $datavalidate,
            ],
            [
                'id' => 'data_save',
                'file' => 'mod/data/edit.php',
                'anchor' => "            core_tag_tag::set_item_tags('mod_data', 'data_records', \$recordid, \$context, \$tags);",
                'insert' => "            if (class_exists(\\local_zsk_ai_generated\\submission\\data_adapter::class)) {\n"
                    . "                \\local_zsk_ai_generated\\submission\\data_adapter::save_record(\$cm->id, \$recordid, \$USER->id);\n"
                    . "            }",
            ],
        ];
    }
}
