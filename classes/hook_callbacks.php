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
 * Hook callbacks for local_zsk_ai_generated.
 *
 * @package    local_zsk_ai_generated
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_zsk_ai_generated;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../lib.php');

/**
 * Hook callbacks for styles, badges and course form integration.
 */
class hook_callbacks {

    /**
     * @param \core\hook\output\before_standard_head_html_generation $hook
     * @return void
     */
    public static function load_styles(\core\hook\output\before_standard_head_html_generation $hook): void {
        global $PAGE;

        if (!local_zsk_ai_generated_is_enabled() || empty($PAGE)) {
            return;
        }

        if (!self::page_needs_badge_assets() && !self::page_needs_submission_assets()) {
            return;
        }

        local_zsk_ai_generated_register_tooltip_js($PAGE);
    }

    /**
     * @param \core\hook\output\before_footer_html_generation $hook
     * @return void
     */
    public static function inject_badges(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE;

        if (!local_zsk_ai_generated_is_enabled() || empty($PAGE) || !self::page_needs_badge_assets()) {
            return;
        }

        $courseids = local_zsk_ai_generated_get_listing_badge_course_ids();
        $iscourseview = local_zsk_ai_generated_is_course_view_page();
        $isactivityview = local_zsk_ai_generated_is_activity_view_page();
        $currentcourseid = 0;
        $currentcmid = 0;
        $flaggedcmids = [];

        if ($iscourseview && !empty($PAGE->course->id)) {
            $currentcourseid = (int) $PAGE->course->id;
            if (!local_zsk_ai_generated_is_course_flagged($currentcourseid)) {
                $flaggedcmids = local_zsk_ai_generated_get_flagged_cm_ids($currentcourseid);
            }
        }

        if ($isactivityview && !empty($PAGE->cm->id)) {
            $currentcmid = (int) $PAGE->cm->id;
        }

        $activitycourseid = 0;
        if ($isactivityview && !empty($PAGE->course->id)) {
            $activitycourseid = (int) $PAGE->course->id;
        }

        if (empty($courseids) && !$iscourseview && !$isactivityview) {
            return;
        }

        $label = local_zsk_ai_generated_get_badge_label();
        $tooltip = local_zsk_ai_generated_get_badge_tooltip();
        $activitytooltip = local_zsk_ai_generated_get_activity_badge_tooltip();

        $noticehtml = null;
        if ($iscourseview && $currentcourseid > 0 && local_zsk_ai_generated_is_course_flagged($currentcourseid)) {
            $noticehtml = local_zsk_ai_generated_render_course_notice_html($currentcourseid);
        }

        $activitynoticehtml = null;
        if ($isactivityview && $currentcmid > 0) {
            if (local_zsk_ai_generated_is_cm_flagged($currentcmid)) {
                $activitynoticehtml = local_zsk_ai_generated_render_activity_notice_html($currentcmid);
            } else if ($activitycourseid > 0 && local_zsk_ai_generated_is_course_flagged($activitycourseid)) {
                $activitynoticehtml = local_zsk_ai_generated_render_course_notice_html($activitycourseid);
            }
        }

        $coursetooltips = [];
        foreach ($courseids as $courseid) {
            $coursetooltips[(int) $courseid] = local_zsk_ai_generated_get_badge_tooltip_for_course((int) $courseid);
        }

        $cmtooltips = [];
        $cmmetahtml = [];
        foreach ($flaggedcmids as $cmid) {
            $cmtooltips[$cmid] = local_zsk_ai_generated_get_activity_badge_tooltip_for_cm($cmid);
            if ($iscourseview && $currentcourseid > 0
                    && \local_zsk_ai_generated\activity_view::should_show_course_activity_meta($cmid, $currentcourseid)) {
                $cmmetahtml[$cmid] = local_zsk_ai_generated_render_activity_course_meta_html($cmid);
            }
        }
        $config = [
            'flagged' => array_values($courseids),
            'flaggedCmIds' => array_values($flaggedcmids),
            'courseTooltips' => $coursetooltips,
            'cmTooltips' => $cmtooltips,
            'cmMetaHtml' => $cmmetahtml,
            'label' => $label,
            'tooltipText' => $tooltip,
            'activityTooltipText' => $activitytooltip,
            'isCourseView' => $iscourseview,
            'isActivityView' => $isactivityview,
            'currentCourseId' => $currentcourseid,
            'currentCmId' => $currentcmid,
            'courseNoticeHtml' => $noticehtml,
            'activityNoticeHtml' => $activitynoticehtml,
        ];

        $PAGE->requires->js_call_amd('local_zsk_ai_generated/badges', 'init', [$config]);
    }

    /**
     * @param \core\hook\output\before_footer_html_generation $hook
     * @return void
     */
    public static function inject_submission_display(\core\hook\output\before_footer_html_generation $hook): void {
        if (!local_zsk_ai_generated_is_enabled()) {
            return;
        }

        \local_zsk_ai_generated\submission\submission_display::inject_for_page($hook);
    }

    /**
     * @param \core_course\hook\after_form_definition $hook
     * @return void
     */
    public static function extend_course_form(\core_course\hook\after_form_definition $hook): void {
        if (!local_zsk_ai_generated_is_enabled()) {
            return;
        }

        course_form::add_form_elements($hook->mform);
    }

    /**
     * @param \core_course\hook\after_form_definition_after_data $hook
     * @return void
     */
    public static function extend_course_form_after_data(
        \core_course\hook\after_form_definition_after_data $hook
    ): void {
        if (!local_zsk_ai_generated_is_enabled()) {
            return;
        }

        course_form::set_form_defaults($hook->formwrapper, $hook->mform);
        course_form::apply_form_restrictions($hook->formwrapper, $hook->mform);
    }

    /**
     * @param \core_course\hook\after_form_submission $hook
     * @return void
     */
    public static function save_course_form(\core_course\hook\after_form_submission $hook): void {
        if (!local_zsk_ai_generated_is_enabled()) {
            return;
        }

        course_form::save_from_data($hook->get_data());
    }

    /**
     * @return bool
     */
    protected static function page_needs_badge_assets(): bool {
        global $PAGE;

        if (empty($PAGE)) {
            return false;
        }

        if (local_zsk_ai_generated_is_course_view_page()) {
            return true;
        }

        if (local_zsk_ai_generated_is_activity_view_page()) {
            return true;
        }

        $pagetype = (string) $PAGE->pagetype;
        if ($pagetype === 'site-index' || $pagetype === 'my-index') {
            return true;
        }
        if (strncmp($pagetype, 'course-index', 12) === 0) {
            return true;
        }

        $script = '';
        if (!empty($PAGE->url)) {
            $script = (string) $PAGE->url->get_path(false);
        }

        if ($script === '/my' || $script === '/my/' || strncmp($script, '/my/', 4) === 0) {
            return true;
        }

        $paths = [
            '/course/index.php',
            '/course/search.php',
            '/my/courses.php',
            '/my/index.php',
        ];

        foreach ($paths as $path) {
            if ($script === $path || substr($script, -strlen($path)) === $path) {
                return true;
            }
        }

        if ($script === '/' && $pagetype === 'site-index') {
            return true;
        }

        return false;
    }

    /**
     * @return bool
     */
    protected static function page_needs_submission_assets(): bool {
        global $PAGE;

        if (!\local_zsk_ai_generated\submission\transparency_service::is_feature_enabled()) {
            return false;
        }

        if (!empty($PAGE->cm->id)
                && \local_zsk_ai_generated\submission\submission_integrator::is_supported_modname((string) $PAGE->cm->modname)) {
            return true;
        }

        return \local_zsk_ai_generated\submission\submission_display::resolve_page_context() !== null;
    }
}
