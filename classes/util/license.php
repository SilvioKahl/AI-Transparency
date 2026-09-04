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
 * License verification and freemium gates.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated\util;

defined('MOODLE_INTERNAL') || die();

/**
 * License verification and freemium gates for ZSK KI-Kennzeichnung.
 */
class license {

    public const FREE_MARKING_LIMIT = 25;
    public const TIER_PREMIUM = 'premium';

    private const CONFIG_PREFIX = 'local_zsk_ai_generated';
    private const DEFAULT_GRACE_DAYS = 7;

    /**
     * @return string
     */
    private static function get_effective_license_key(): string {
        return trim((string) get_config(self::CONFIG_PREFIX, 'license_key'));
    }

    /**
     * @return bool
     */
    public static function is_premium(): bool {
        return self::has_active_license_tier([self::TIER_PREMIUM, 'enterprise']);
    }

    /**
     * Maximum markings in the free tier (courses + activities combined).
     *
     * @return int
     */
    public static function get_free_marking_limit(): int {
        return self::FREE_MARKING_LIMIT;
    }

    /**
     * Current number of flagged courses and activities.
     *
     * @return int
     */
    public static function get_marking_count(): int {
        global $DB;

        $courses = $DB->count_records('local_zsk_ai_generated', ['aigenerated' => 1]);
        $activities = $DB->count_records('local_zsk_ai_generated_activity', ['aigenerated' => 1]);

        return (int) $courses + (int) $activities;
    }

    /**
     * Whether a new or retained course flag is allowed.
     *
     * @param int $courseid
     * @param bool $flagged
     * @return bool
     */
    public static function can_set_course_flagged(int $courseid, bool $flagged): bool {
        if (!$flagged) {
            return true;
        }
        if (self::is_premium()) {
            return true;
        }
        if ($courseid > 0 && local_zsk_ai_generated_is_course_flagged($courseid)) {
            return true;
        }

        return self::get_marking_count() < self::get_free_marking_limit();
    }

    /**
     * Whether a new or retained activity flag is allowed.
     *
     * @param int $cmid
     * @param bool $flagged
     * @return bool
     */
    public static function can_set_cm_flagged(int $cmid, bool $flagged): bool {
        if (!$flagged) {
            return true;
        }
        if (self::is_premium()) {
            return true;
        }
        if ($cmid > 0 && local_zsk_ai_generated_is_cm_flagged($cmid)) {
            return true;
        }

        return self::get_marking_count() < self::get_free_marking_limit();
    }

    /**
     * @return bool
     */
    public static function is_free_limit_reached(): bool {
        return !self::is_premium() && self::get_marking_count() >= self::get_free_marking_limit();
    }

    /**
     * @param string[] $allowedtiers
     * @return bool
     */
    private static function has_active_license_tier(array $allowedtiers): bool {
        if (self::get_effective_license_key() === '') {
            return false;
        }

        $payload = self::decode_token(get_config(self::CONFIG_PREFIX, 'license_token'));
        if ($payload === null || empty($payload['valid'])) {
            return false;
        }

        $tier = (string) ($payload['tier'] ?? self::TIER_PREMIUM);
        if (!in_array($tier, $allowedtiers, true)) {
            return false;
        }

        $now = time();
        if (!empty($payload['expires']) && (int) $payload['expires'] > $now) {
            return true;
        }

        return (int) get_config(self::CONFIG_PREFIX, 'license_grace_until') > $now;
    }

    /**
     * @return \stdClass
     */
    public static function verify(): \stdClass {
        $result = (object) [
            'success' => false,
            'error_code' => '',
            'message' => '',
            'network_error' => false,
        ];

        $licensekey = self::get_effective_license_key();
        if ($licensekey === '') {
            $result->message = self::get_status_string();
            return $result;
        }

        $serverurl = self::get_server_url();
        if ($serverurl === '') {
            $result->error_code = 'no_server';
            $result->message = get_string('license_error_no_server', 'local_zsk_ai_generated');
            return $result;
        }

        $curl = new \curl();
        $curl->setHeader(['Content-Type: application/json', 'Accept: application/json']);

        $response = $curl->post($serverurl, json_encode([
            'license_key' => $licensekey,
            'site_url' => rtrim(strtolower($GLOBALS['CFG']->wwwroot), '/'),
            'plugin' => 'local_zsk_ai_generated',
        ]));

        if ($curl->get_errno()) {
            return self::handle_network_failure($result);
        }

        $data = json_decode($response, true);
        if (!is_array($data)) {
            return self::handle_network_failure($result);
        }

        if (empty($data['valid'])) {
            self::clear_license(false);
            $result->error_code = $data['error_code'] ?? 'invalid';
            $result->message = self::map_error_message($result->error_code, $data['message'] ?? '');
            return $result;
        }

        $sitesused = (int) ($data['sites_used'] ?? 0);
        $sitesmax = (int) ($data['sites_max'] ?? 0);

        $token = self::encode_token([
            'valid' => true,
            'expires' => (int) ($data['expires'] ?? (time() + DAYSECS)),
            'tier' => $data['tier'] ?? self::TIER_PREMIUM,
            'sites_used' => $sitesused,
            'sites_max' => $sitesmax,
        ]);
        set_config('license_token', $token, self::CONFIG_PREFIX);
        set_config('license_last_success', time(), self::CONFIG_PREFIX);
        set_config('license_grace_until', 0, self::CONFIG_PREFIX);
        set_config('license_last_error', '', self::CONFIG_PREFIX);

        $result->success = true;
        $result->message = self::format_premium_status($sitesused, $sitesmax);
        return $result;
    }

    /**
     * @param \stdClass $result
     * @return \stdClass
     */
    private static function handle_network_failure(\stdClass $result): \stdClass {
        $result->network_error = true;
        $result->error_code = 'network';

        if (self::activate_grace_period()) {
            $result->success = true;
            $result->message = get_string('license_status_grace', 'local_zsk_ai_generated', self::get_grace_days());
            set_config('license_last_error', 'network', self::CONFIG_PREFIX);
            return $result;
        }

        $result->message = get_string('license_error_network', 'local_zsk_ai_generated');
        set_config('license_last_error', 'network', self::CONFIG_PREFIX);
        return $result;
    }

    /**
     * @return bool
     */
    private static function activate_grace_period(): bool {
        $payload = self::decode_token(get_config(self::CONFIG_PREFIX, 'license_token'));
        $lastsuccess = (int) get_config(self::CONFIG_PREFIX, 'license_last_success');

        if ($payload === null || empty($payload['valid']) || $lastsuccess === 0) {
            return false;
        }

        set_config('license_grace_until', time() + (self::get_grace_days() * DAYSECS), self::CONFIG_PREFIX);
        return true;
    }

    /**
     * @return int
     */
    public static function get_grace_days(): int {
        $days = (int) get_config(self::CONFIG_PREFIX, 'license_grace_days');
        return max(1, $days ?: self::DEFAULT_GRACE_DAYS);
    }

    /**
     * @return string
     */
    public static function get_server_url(): string {
        return trim((string) get_config(self::CONFIG_PREFIX, 'license_server_url'));
    }

    /**
     * @return void
     */
    public static function refresh_status_if_key_present(): void {
        if (self::get_effective_license_key() !== '' && self::get_server_url() !== '') {
            self::verify();
        }
    }

    /**
     * @param bool $removekey
     * @return void
     */
    public static function clear_license(bool $removekey = true): void {
        unset_config('license_token', self::CONFIG_PREFIX);
        unset_config('license_grace_until', self::CONFIG_PREFIX);
        unset_config('license_last_success', self::CONFIG_PREFIX);
        unset_config('license_last_error', self::CONFIG_PREFIX);
        if ($removekey) {
            unset_config('license_key', self::CONFIG_PREFIX);
        }
    }

    /**
     * @return string
     */
    public static function get_status_string(): string {
        if (self::get_effective_license_key() === '') {
            return get_string('license_status_free', 'local_zsk_ai_generated', (object) [
                'used' => self::get_marking_count(),
                'max' => self::get_free_marking_limit(),
            ]);
        }

        $payload = self::decode_token(get_config(self::CONFIG_PREFIX, 'license_token'));
        $now = time();

        if ($payload && !empty($payload['valid']) && !empty($payload['expires']) && (int) $payload['expires'] > $now) {
            return self::format_premium_status(
                (int) ($payload['sites_used'] ?? 0),
                (int) ($payload['sites_max'] ?? 0)
            );
        }

        $graceuntil = (int) get_config(self::CONFIG_PREFIX, 'license_grace_until');
        if ($graceuntil > $now) {
            return get_string('license_status_grace', 'local_zsk_ai_generated', self::get_grace_days());
        }

        $lasterror = (string) get_config(self::CONFIG_PREFIX, 'license_last_error');
        if ($lasterror !== '') {
            return self::map_error_message($lasterror, '');
        }

        if (self::get_server_url() === '') {
            return get_string('license_status_key_no_server', 'local_zsk_ai_generated');
        }

        return get_string('license_status_key_unverified', 'local_zsk_ai_generated');
    }

    /**
     * @param string $code
     * @param string $fallback
     * @return string
     */
    private static function map_error_message(string $code, string $fallback): string {
        set_config('license_last_error', $code, self::CONFIG_PREFIX);

        $map = [
            'expired' => 'license_error_expired',
            'invalid_key' => 'license_error_invalid',
            'site_mismatch' => 'license_error_site_mismatch',
            'site_limit_reached' => 'license_error_site_limit',
            'inactive' => 'license_error_inactive',
            'plugin_mismatch' => 'license_error_plugin_mismatch',
        ];

        if ($code === 'site_limit_reached') {
            $payload = self::decode_token(get_config(self::CONFIG_PREFIX, 'license_token'));
            $max = (int) ($payload['sites_max'] ?? 3);
            return get_string('license_error_site_limit', 'local_zsk_ai_generated', $max);
        }

        if (!empty($map[$code])) {
            return get_string($map[$code], 'local_zsk_ai_generated');
        }

        return $fallback !== '' ? $fallback : get_string('license_error_invalid', 'local_zsk_ai_generated');
    }

    /**
     * @param int $sitesused
     * @param int $sitesmax
     * @return string
     */
    private static function format_premium_status(int $sitesused, int $sitesmax): string {
        if ($sitesmax > 0) {
            return get_string('license_status_premium_slots', 'local_zsk_ai_generated', (object) [
                'used' => $sitesused,
                'max' => $sitesmax,
            ]);
        }
        return get_string('license_status_premium', 'local_zsk_ai_generated');
    }

    /**
     * @param array $payload
     * @return string
     */
    private static function encode_token(array $payload): string {
        return base64_encode(json_encode($payload));
    }

    /**
     * @param string|null $token
     * @return array|null
     */
    private static function decode_token(?string $token): ?array {
        if (empty($token)) {
            return null;
        }
        $decoded = json_decode(base64_decode($token), true);
        return is_array($decoded) ? $decoded : null;
    }
}
