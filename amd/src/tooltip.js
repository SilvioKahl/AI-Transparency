// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Fixed-position tooltips for AI badges.
 *
 * @module     local_zsk_ai_generated/tooltip
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([], function() {
    let observerStarted = false;

    /**
     * Bind floating tooltips within a DOM root.
     *
     * @param {ParentNode} [root]
     */
    const bindFloatingTooltips = function(root) {
        root = root || document;
        root.querySelectorAll('.local-zsk-ai-generated-badge[data-tooltip]').forEach(function(badge) {
            if (badge.getAttribute('data-zsk-float-bound') === '1') {
                return;
            }
            const text = (badge.getAttribute('data-tooltip') || '').replace(/\s+/g, ' ').trim();
            if (!text) {
                return;
            }
            badge.setAttribute('data-zsk-float-bound', '1');
            let floatTip = null;

            const getTip = function() {
                if (!floatTip) {
                    floatTip = document.createElement('div');
                    floatTip.className = 'local-zsk-ai-generated-float-tooltip';
                    if (badge.classList.contains('local-zsk-ai-generated-badge-activity')
                            || badge.classList.contains('local-zsk-ai-submission-list-badge')) {
                        floatTip.classList.add('local-zsk-ai-generated-float-tooltip-activity');
                    }
                    floatTip.setAttribute('role', 'tooltip');
                    document.body.appendChild(floatTip);
                }
                return floatTip;
            };

            const positionTip = function() {
                const tip = getTip();
                tip.textContent = text;
                const rect = badge.getBoundingClientRect();
                const maxWidth = Math.min(280, Math.max(160, window.innerWidth - 16));
                const left = Math.min(Math.max(8, rect.left), window.innerWidth - maxWidth - 8);
                tip.style.left = left + 'px';
                tip.style.top = (rect.bottom + 6) + 'px';
                tip.style.maxWidth = maxWidth + 'px';
            };

            const show = function() {
                positionTip();
                getTip().classList.add('is-visible');
            };

            const hide = function() {
                if (floatTip) {
                    floatTip.classList.remove('is-visible');
                }
            };

            badge.addEventListener('mouseenter', show);
            badge.addEventListener('mouseleave', hide);
            badge.addEventListener('focus', show);
            badge.addEventListener('blur', hide);
            window.addEventListener('scroll', function() {
                if (floatTip && floatTip.classList.contains('is-visible')) {
                    positionTip();
                }
            }, true);
            window.addEventListener('resize', function() {
                if (floatTip && floatTip.classList.contains('is-visible')) {
                    positionTip();
                }
            });
        });
    };

    /**
     * Initialise tooltip binding and DOM observers.
     */
    const init = function() {
        window.bindZskFloatingTooltips = bindFloatingTooltips;
        bindFloatingTooltips();

        if (observerStarted || typeof MutationObserver === 'undefined') {
            return;
        }
        observerStarted = true;

        const observer = new MutationObserver(function() {
            bindFloatingTooltips();
        });
        observer.observe(document.body, {childList: true, subtree: true});

        [100, 400, 1000, 2500, 5000].forEach(function(delay) {
            window.setTimeout(bindFloatingTooltips, delay);
        });
    };

    return {
        init: init,
        bind: bindFloatingTooltips,
    };
});
