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
 * Deploys the bundled assignsubmission bridge into mod/assign/submission/.
 *
 * Source (in repository and ZIP): local/zsk_ai_generated/bridge/zskassign/
 * Must never be installed as moodle/mod/zskassign/ (assignsubmission plugins only
 * belong under mod/assign/submission/).
 */
class bridge_installer {

    public const PLUGIN_FOLDER = 'zskassign';
    public const PLUGIN_COMPONENT = 'assignsubmission_zskassign';
    public const MARKER_FILE = '.installed_by_local_zsk_ai_generated';

    /** @var string[] Legacy deploy folder names to remove. */
    private const LEGACY_PLUGIN_FOLDERS = ['zskai', 'zsk_ai_generated'];

    public const STATUS_OK = 'ok';
    public const STATUS_NO_ASSIGN = 'no_assign';
    public const STATUS_NO_SOURCE = 'no_source';
    public const STATUS_COPY_FAILED = 'copy_failed';
    public const STATUS_NOT_DEPLOYED = 'not_deployed';

    /**
     * @return array{status: string, source: string, target: string, message: string}
     */
    public static function get_status(): array {
        global $CFG;

        $source = self::get_source_dir();
        $target = self::get_target_dir();

        if (!is_dir($CFG->dirroot . '/mod/assign')) {
            return [
                'status' => self::STATUS_NO_ASSIGN,
                'source' => $source,
                'target' => $target,
                'message' => get_string('bridge_status_no_assign', 'local_zsk_ai_generated'),
            ];
        }

        if (!is_dir($source) || !file_exists($source . '/version.php')) {
            return [
                'status' => self::STATUS_NO_SOURCE,
                'source' => $source,
                'target' => $target,
                'message' => get_string('bridge_status_no_source', 'local_zsk_ai_generated', $source),
            ];
        }

        if (is_dir($target) && self::target_has_locallib($target)) {
            return [
                'status' => self::STATUS_OK,
                'source' => $source,
                'target' => $target,
                'message' => get_string('bridge_status_ok', 'local_zsk_ai_generated', $target),
            ];
        }

        return [
            'status' => self::STATUS_NOT_DEPLOYED,
            'source' => $source,
            'target' => $target,
            'message' => get_string('bridge_status_not_deployed', 'local_zsk_ai_generated', $target),
        ];
    }

    /**
     * @return string HTML for admin settings.
     */
    public static function get_status_html(): string {
        $status = self::get_status();
        $class = ($status['status'] === self::STATUS_OK) ? 'alert alert-success' : 'alert alert-warning';

        $html = \html_writer::div($status['message'], $class);
        if ($status['status'] !== self::STATUS_OK) {
            $html .= \html_writer::alist([
                get_string('bridge_status_help_source', 'local_zsk_ai_generated', s($status['source'])),
                get_string('bridge_status_help_target', 'local_zsk_ai_generated', s($status['target'])),
                get_string('bridge_status_help_upgrade', 'local_zsk_ai_generated'),
            ], ['class' => 'mb-0']);
        }

        return $html;
    }

    /**
     * @return string
     */
    public static function get_source_dir(): string {
        return dirname(__DIR__, 2) . '/bridge/' . self::PLUGIN_FOLDER;
    }

    /**
     * @return string
     */
    public static function get_target_dir(): string {
        global $CFG;

        return $CFG->dirroot . '/mod/assign/submission/' . self::PLUGIN_FOLDER;
    }

    /**
     * @return string
     */
    public static function get_misplaced_dir(): string {
        global $CFG;

        return $CFG->dirroot . '/mod/' . self::PLUGIN_FOLDER;
    }

    /**
     * Remove assignsubmission bridge if it was copied to mod/zskassign/ by mistake.
     *
     * Note: Moodle upgrade aborts before this runs if mod/zskassign/version.php exists.
     * Admins must delete mod/zskassign/ manually first when upgrade already failed.
     *
     * @return bool True if a misplaced tree was removed.
     */
    public static function remove_misplaced_install(): bool {
        $misplaced = self::get_misplaced_dir();
        if (!is_dir($misplaced) || !file_exists($misplaced . '/version.php')) {
            return false;
        }

        if (!self::is_assignsubmission_version_file($misplaced . '/version.php')) {
            return false;
        }

        self::remove_directory($misplaced);
        self::reset_plugin_caches();

        return true;
    }

    /**
     * @return bool
     */
    public static function install_or_upgrade(): bool {
        global $CFG;

        if (!is_dir($CFG->dirroot . '/mod/assign')) {
            set_config('bridge_last_error', self::STATUS_NO_ASSIGN, 'local_zsk_ai_generated');
            return false;
        }

        self::remove_misplaced_install();

        $source = self::get_source_dir();
        if (!is_dir($source) || !file_exists($source . '/version.php')) {
            set_config('bridge_last_error', self::STATUS_NO_SOURCE, 'local_zsk_ai_generated');
            return false;
        }

        self::remove_legacy_targets();

        $target = self::get_target_dir();
        $bridgeversion = self::read_bridge_version($source);
        $installedversion = self::read_installed_marker($target);

        if ($installedversion === $bridgeversion && is_dir($target) && self::target_has_locallib($target)) {
            unset_config('bridge_last_error', 'local_zsk_ai_generated');
            return true;
        }

        if (is_dir($target)) {
            self::remove_directory($target);
        }

        if (!self::copy_directory($source, $target)) {
            set_config('bridge_last_error', self::STATUS_COPY_FAILED, 'local_zsk_ai_generated');
            return false;
        }

        self::write_installed_marker($target, $bridgeversion);
        self::reset_plugin_caches();
        unset_config('bridge_last_error', 'local_zsk_ai_generated');

        return true;
    }

    /**
     * @return void
     */
    public static function uninstall_if_managed(): void {
        self::uninstall_managed_folder(self::PLUGIN_FOLDER);

        foreach (self::LEGACY_PLUGIN_FOLDERS as $folder) {
            self::uninstall_managed_folder($folder);
        }
    }

    /**
     * @param string $folder
     * @return void
     */
    protected static function uninstall_managed_folder(string $folder): void {
        global $CFG;

        $target = $CFG->dirroot . '/mod/assign/submission/' . $folder;
        if (!is_dir($target)) {
            return;
        }

        if (!file_exists($target . '/' . self::MARKER_FILE)) {
            return;
        }

        self::remove_directory($target);
        self::reset_plugin_caches();
    }

    /**
     * @return void
     */
    protected static function remove_legacy_targets(): void {
        global $CFG;

        foreach (self::LEGACY_PLUGIN_FOLDERS as $folder) {
            $legacy = $CFG->dirroot . '/mod/assign/submission/' . $folder;
            if (!is_dir($legacy)) {
                continue;
            }

            if (!file_exists($legacy . '/' . self::MARKER_FILE)) {
                continue;
            }

            self::remove_directory($legacy);
        }
    }

    /**
     * @param string $versionfile
     * @return bool
     */
    protected static function is_assignsubmission_version_file(string $versionfile): bool {
        $plugin = new \stdClass();
        $plugin->component = '';
        include($versionfile);

        return ($plugin->component ?? '') === self::PLUGIN_COMPONENT;
    }

    /**
     * @param string $dir
     * @return int
     */
    protected static function read_bridge_version(string $dir): int {
        $versionfile = $dir . '/version.php';
        if (!file_exists($versionfile)) {
            return 0;
        }

        $plugin = new \stdClass();
        $plugin->version = 0;
        include($versionfile);

        return (int) ($plugin->version ?? 0);
    }

    /**
     * @param string $dir
     * @return int
     */
    protected static function read_installed_marker(string $dir): int {
        $marker = $dir . '/' . self::MARKER_FILE;
        if (!file_exists($marker)) {
            return 0;
        }

        return (int) trim((string) file_get_contents($marker));
    }

    /**
     * @param string $dir
     * @param int $version
     * @return void
     */
    protected static function write_installed_marker(string $dir, int $version): void {
        file_put_contents($dir . '/' . self::MARKER_FILE, (string) $version);
    }

    /**
     * @param string $dir
     * @return bool
     */
    protected static function target_has_locallib(string $dir): bool {
        return file_exists($dir . '/locallib.php');
    }

    /**
     * @param string $source
     * @param string $target
     * @return bool
     */
    protected static function copy_directory(string $source, string $target): bool {
        if (!is_dir($source)) {
            return false;
        }

        $parent = dirname($target);
        if (!is_dir($parent) && !mkdir($parent, $GLOBALS['CFG']->directorypermissions, true)) {
            return false;
        }

        if (!mkdir($target, $GLOBALS['CFG']->directorypermissions, true) && !is_dir($target)) {
            return false;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $relative = substr($item->getPathname(), strlen($source) + 1);
            $destination = $target . DIRECTORY_SEPARATOR . $relative;

            if ($item->isDir()) {
                if (!is_dir($destination) && !mkdir($destination, $GLOBALS['CFG']->directorypermissions, true)) {
                    return false;
                }
                continue;
            }

            $parent = dirname($destination);
            if (!is_dir($parent) && !mkdir($parent, $GLOBALS['CFG']->directorypermissions, true)) {
                return false;
            }

            if (!copy($item->getPathname(), $destination)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param string $dir
     * @return void
     */
    protected static function remove_directory(string $dir): void {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                rmdir($item->getPathname());
            } else {
                unlink($item->getPathname());
            }
        }

        rmdir($dir);
    }

    /**
     * @return void
     */
    protected static function reset_plugin_caches(): void {
        if (class_exists('\core_plugin_manager')) {
            \core_plugin_manager::reset_caches();
        }
    }
}
