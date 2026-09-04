// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Client-side badge injection for flagged courses and activities.
 *
 * @module     local_zsk_ai_generated/badges
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['local_zsk_ai_generated/tooltip'], function(Tooltip) {
    let observeStarted = false;

    /**
     * Initialise badge injection from server-provided config.
     *
     * @param {Object} config
     */
    const init = function(config) {
        config = config || {};

        var flagged = config.flagged || [];
        var flaggedCmIds = config.flaggedCmIds || [];
        var courseTooltips = config.courseTooltips || {};
        var cmTooltips = config.cmTooltips || {};
        var cmMetaHtml = config.cmMetaHtml || {};
        var label = config.label || '';
        var tooltipText = config.tooltipText || '';
        var activityTooltipText = config.activityTooltipText || '';
        var isCourseView = !!config.isCourseView;
        var isActivityView = !!config.isActivityView;
        var courseNoticeHtml = config.courseNoticeHtml || null;
        var activityNoticeHtml = config.activityNoticeHtml || null;
        var badgeClass = 'local-zsk-ai-generated-badge';
        var flaggedSet = {};

        flagged.forEach(function(id) {
            flaggedSet[id] = true;
        });

        function createBadge(extraClass, tip) {
            var badge = document.createElement('span');
            var text = tip || tooltipText;
            if (typeof text === 'string') {
                text = text.replace(/\s+/g, ' ').trim();
            }
            if (!text) {
                text = activityTooltipText || tooltipText || '';
            }
            var labelText = (typeof label === 'string' && label.trim() !== '') ? label.trim() : '';
            badge.className = badgeClass + (extraClass ? ' ' + extraClass : '') + ' local-zsk-ai-generated-tooltip-float';
            badge.setAttribute('data-tooltip', text);
            badge.setAttribute('aria-label', text);
            badge.setAttribute('tabindex', '0');
            badge.textContent = labelText;
            return badge;
        }

        function getCourseIdFromLink(link) {
            var match = (link.getAttribute('href') || link.href || '').match(/[?&]id=(\d+)/);
            return match ? parseInt(match[1], 10) : 0;
        }

        function isCourseCardLink(link) {
            return !!(
                link.querySelector('img, .courseimage, .rounded-top, .card-img-top') &&
                link.querySelector('h3, h4, .card-title, .coursename, .course-title, .multiline')
            );
        }

        function findCourseTitle(link) {
            return link.querySelector(
                '.local-tiles2-category-card-title, h3, h4, .card-title, .coursename, .course-title, .multiline'
            );
        }

        function annotateTiles2Card(link) {
            if (!link.classList.contains('local-tiles2-category-card')) {
                return false;
            }
            var body = link.querySelector('.local-tiles2-category-card-body');
            if (!body || body.querySelector('.local-zsk-ai-generated-badge-tile-body')) {
                return true;
            }

            var courseId = getCourseIdFromLink(link);
            if (!courseId || !flaggedSet[courseId]) {
                return true;
            }

            var title = body.querySelector('.local-tiles2-category-card-title');
            if (!title) {
                return true;
            }

            title.insertAdjacentElement('afterend', createBadge(
                'local-zsk-ai-generated-badge-tile-body',
                courseTooltips[courseId]
            ));
            return true;
        }

        function injectNotice(html, selector, bodyClass) {
            if (!html) {
                return;
            }
            if (document.querySelector(selector)) {
                return;
            }

            var targets = [
                '#region-main',
                '[data-region="course-content"]',
                '.course-content',
                '#page-content',
                '[role="main"]'
            ];

            var main = null;
            for (var i = 0; i < targets.length; i++) {
                main = document.querySelector(targets[i]);
                if (main) {
                    break;
                }
            }
            if (!main) {
                return;
            }

            var temp = document.createElement('div');
            temp.innerHTML = html;
            if (temp.firstElementChild) {
                main.insertBefore(temp.firstElementChild, main.firstChild);
                if (bodyClass) {
                    document.body.classList.add(bodyClass);
                }
            }
        }

        function injectCoursePageNotice() {
            injectNotice(
                courseNoticeHtml,
                '.local-zsk-ai-generated-course-notice',
                'local-zsk-ai-generated-course-flagged'
            );
        }

        function injectActivityPageNotice() {
            injectNotice(
                activityNoticeHtml,
                '.local-zsk-ai-generated-activity-notice, .local-zsk-ai-generated-course-notice',
                'local-zsk-ai-generated-activity-flagged'
            );
        }

        function findActivityModule(cmid) {
            var moduleEl = document.getElementById('module-' + cmid);
            if (moduleEl) {
                return moduleEl;
            }
            return document.querySelector(
                'li.activity[data-id="' + cmid + '"], li.activity[data-cmid="' + cmid + '"], [data-cmid="' + cmid + '"].activity-item'
            );
        }

        function findActivityBadgeAnchor(moduleEl) {
            return moduleEl.querySelector('.activityname a.aalink')
                || moduleEl.querySelector('.activityname a[href*="mod/"]')
                || moduleEl.querySelector('.activityinstance a')
                || moduleEl.querySelector('.activity-item a.aalink')
                || moduleEl.querySelector('.activityname .instancename')
                || moduleEl.querySelector('.activityname [data-region="activity-name"]')
                || moduleEl.querySelector('.activityname')
                || moduleEl.querySelector('[data-region="activity-name"]');
        }

        function attachBadgeToActivity(moduleEl, badge) {
            var nameContainer = moduleEl.querySelector('.activityname, [data-region="activity-name"]');
            if (!nameContainer) {
                var anchor = findActivityBadgeAnchor(moduleEl);
                if (anchor && anchor.parentElement) {
                    nameContainer = anchor.parentElement;
                }
            }
            if (!nameContainer) {
                return false;
            }
            var wrap = document.createElement('span');
            wrap.className = 'local-zsk-ai-badge-anchor-wrap';
            wrap.appendChild(badge);
            nameContainer.appendChild(wrap);
            return true;
        }

        function attachBadgeToAnchor(anchor, badge) {
            if (!anchor) {
                return false;
            }
            if (anchor.tagName === 'A') {
                anchor.insertAdjacentText('afterend', ' ');
                anchor.insertAdjacentElement('afterend', badge);
                return true;
            }
            anchor.appendChild(document.createTextNode(' '));
            anchor.appendChild(badge);
            return true;
        }

        function annotateActivityModules() {
            if (!isCourseView || !flaggedCmIds.length) {
                return;
            }

            flaggedCmIds.forEach(function(cmid) {
                var moduleEl = findActivityModule(cmid);
                if (!moduleEl) {
                    return;
                }

                if (!moduleEl.querySelector('.local-zsk-ai-generated-badge-activity')) {
                    var tip = cmTooltips[cmid] || activityTooltipText;
                    var badge = createBadge(
                        'local-zsk-ai-generated-badge-activity local-zsk-ai-generated-badge-course-module',
                        tip
                    );
                    if (!attachBadgeToActivity(moduleEl, badge)) {
                        var anchor = findActivityBadgeAnchor(moduleEl);
                        if (!attachBadgeToAnchor(anchor, badge)) {
                            var nameArea = moduleEl.querySelector('.activity-name-area, .activity-grid, .activity-item');
                            if (nameArea) {
                                nameArea.appendChild(badge);
                            } else {
                                moduleEl.appendChild(badge);
                            }
                        }
                    }
                }

                if (!cmMetaHtml[cmid] || moduleEl.querySelector('.local-zsk-ai-generated-course-activity-meta')) {
                    return;
                }

                var temp = document.createElement('div');
                temp.innerHTML = cmMetaHtml[cmid];
                var metaEl = temp.firstElementChild;
                if (!metaEl) {
                    return;
                }

                var item = moduleEl.querySelector(':scope > .activity-item') || moduleEl.querySelector('.activity-item');
                if (item) {
                    item.appendChild(metaEl);
                    return;
                }

                var outer = moduleEl.querySelector('.mod-indent-outer');
                if (outer) {
                    outer.appendChild(metaEl);
                    return;
                }

                var content = moduleEl.querySelector('.activity-content, .contentwithoutlink');
                if (content && content.parentNode) {
                    content.parentNode.insertBefore(metaEl, content.nextSibling);
                    return;
                }

                moduleEl.appendChild(metaEl);
            });
        }

        function annotateCourseLinks() {
            if (isCourseView || isActivityView) {
                return;
            }
            document.querySelectorAll('a.local-tiles2-category-card[href*="course/view.php"]').forEach(function(link) {
                annotateTiles2Card(link);
            });

            document.querySelectorAll('a[href*="course/view.php"]').forEach(function(link) {
                if (link.classList.contains('local-tiles2-category-card')) {
                    return;
                }
                if (link.querySelector('.' + badgeClass)) {
                    return;
                }

                var courseId = getCourseIdFromLink(link);
                if (!courseId || !flaggedSet[courseId]) {
                    return;
                }

                var isCard = isCourseCardLink(link);
                var badge = createBadge(
                    isCard ? 'local-zsk-ai-generated-badge-tile-body' : '',
                    courseTooltips[courseId]
                );
                var title = findCourseTitle(link);

                if (title) {
                    if (isCard) {
                        title.insertAdjacentElement('afterend', badge);
                    } else {
                        title.appendChild(document.createTextNode(' '));
                        title.appendChild(badge);
                    }
                    return;
                }

                link.appendChild(document.createTextNode(' '));
                link.appendChild(badge);
            });
        }

        function observeDynamicLists() {
            if (observeStarted) {
                return;
            }
            observeStarted = true;

            var observer = new MutationObserver(function() {
                if (isCourseView) {
                    annotateActivityModules();
                } else if (!isActivityView) {
                    annotateCourseLinks();
                }
                Tooltip.bind();
            });

            observer.observe(document.body, {childList: true, subtree: true});
        }

        function run() {
            if (isActivityView) {
                injectActivityPageNotice();
            } else if (isCourseView) {
                injectCoursePageNotice();
                annotateActivityModules();
            } else {
                annotateCourseLinks();
            }
            Tooltip.bind();
        }

        run();
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', run);
        }
        document.addEventListener('local-zsk-ai-generated-refresh', run);
        document.addEventListener('local-tiles2-tiles-rendered', run);
        observeDynamicLists();
        [400, 1200, 2500, 4500].forEach(function(delay) {
            window.setTimeout(run, delay);
        });
    };

    return {
        init: init,
    };
});
