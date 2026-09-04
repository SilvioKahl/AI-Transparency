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
 * Inject AI submission metadata panels into activity pages.
 *
 * @module     local_zsk_ai_generated/submission_display
 * @copyright  2025 Silvio Kuhn
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['local_zsk_ai_generated/tooltip'], function(Tooltip) {

    /**
     * @param {string} href
     * @param {number|string} id
     * @returns {boolean}
     */
    const entryIdFromGlossaryHref = function(href, id) {
        if (!href) {
            return false;
        }
        const n = String(id);
        const patterns = [
            new RegExp('[?&]id=' + n + '(?:&|$|")', 'i'),
            new RegExp('[?&]hook=' + n + '(?:&|$|")', 'i'),
            new RegExp('[?&]eid=' + n + '(?:&|$|")', 'i')
        ];
        return patterns.some(function(pattern) {
            return pattern.test(href);
        });
    };

    /**
     * @param {number|string} id
     * @param {boolean} single
     * @returns {Element|null}
     */
    const findGlossaryTable = function(id, single) {
        const tables = document.querySelectorAll('table.glossarypost');
        for (let t = 0; t < tables.length; t++) {
            const links = tables[t].querySelectorAll('a[href]');
            for (let i = 0; i < links.length; i++) {
                if (entryIdFromGlossaryHref(links[i].getAttribute('href') || links[i].href || '', id)) {
                    return tables[t];
                }
            }
        }
        if (single && tables.length === 1) {
            return tables[0];
        }
        return null;
    };

    /**
     * @param {{type: string, id?: number|string, single?: boolean}} panel
     * @returns {Element|null}
     */
    const findTarget = function(panel) {
        if (panel.type === 'forum_post') {
            return document.getElementById('post-content-' + panel.id)
                || document.querySelector('#post-content-' + panel.id)
                || document.querySelector('#p' + panel.id + ' .post-message')
                || document.querySelector('#p' + panel.id + ' .post-content-container')
                || document.querySelector('#post-' + panel.id + ' .body-content')
                || document.querySelector('[data-post-id="' + panel.id + '"] .post-message')
                || document.querySelector('[data-post-id="' + panel.id + '"] .post-content-container')
                || document.querySelector('article[data-post-id="' + panel.id + '"] .forum-post-core');
        }

        if (panel.type === 'forum_discussion_list') {
            const row = document.querySelector('tr[data-discussionid="' + panel.id + '"]');
            if (!row) {
                return null;
            }
            return row.querySelector('.topic .d-flex')
                || row.querySelector('.topic')
                || row;
        }

        if (panel.type === 'glossary_entry') {
            return findGlossaryTable(panel.id, !!panel.single);
        }

        if (panel.type === 'data_record') {
            const rid = String(panel.id);
            const patterns = [
                'a[href*="rid=' + rid + '"]',
                'a[href*="recordid=' + rid + '"]',
                'a[href*="&amp;rid=' + rid + '"]',
                '[data-recordid="' + rid + '"]',
                '#record' + rid
            ];
            for (let d = 0; d < patterns.length; d++) {
                const dataLink = document.querySelector(patterns[d]);
                if (dataLink) {
                    return dataLink;
                }
            }
            return document.querySelector('#region-main h2.main, #region-main h2, .datapreferences')
                || document.querySelector('#region-main');
        }

        if (panel.type === 'wiki_page') {
            const heading = document.querySelector('.wiki_headingtitle');
            if (heading) {
                let sibling = heading.nextElementSibling;
                while (sibling) {
                    if (sibling.classList && sibling.classList.contains('generalbox')) {
                        return sibling;
                    }
                    sibling = sibling.nextElementSibling;
                }
            }
            return document.querySelector('.wiki-tags')
                || document.querySelector('#region-main .generalbox')
                || document.querySelector('.wiki_headingtitle')
                || document.querySelector('#region-main');
        }

        if (panel.type === 'region_main') {
            return document.querySelector('#region-main');
        }

        return null;
    };

    /**
     * @param {Element} postRoot
     * @returns {Element|null}
     */
    const findForumListBadgeAnchor = function(postRoot) {
        const selectors = [
            '[data-region-content="forum-post-core-subject"]',
            '[data-content="forum-post-core-subject"]',
            '.forum-post-core-subject',
            'h3.subject',
            'h3',
            '.heading',
            '.subject'
        ];
        for (let i = 0; i < selectors.length; i++) {
            const anchor = postRoot.querySelector(selectors[i]);
            if (anchor) {
                return anchor;
            }
        }
        return postRoot.querySelector('.author, .post-author, header');
    };

    /**
     * @param {Element} wrap
     * @param {Element} target
     * @param {{type: string, id?: number|string, list?: boolean, single?: boolean}} panel
     */
    const placePanel = function(wrap, target, panel) {
        if (panel.type === 'forum_post') {
            if (panel.list) {
                const postRoot = target.closest(
                    'article, .forum-post-container, [data-post-id], .post-content-container, #p' + panel.id
                );
                if (postRoot) {
                    const badgeAnchor = findForumListBadgeAnchor(postRoot);
                    if (badgeAnchor) {
                        badgeAnchor.appendChild(wrap);
                        return;
                    }
                }
            }
            target.insertAdjacentElement('afterend', wrap);
            return;
        }

        if (panel.type === 'forum_discussion_list') {
            const link = target.querySelector('a[href*="discuss.php"]') || target.querySelector('a');
            if (link) {
                link.insertAdjacentElement('afterend', wrap);
            } else {
                target.appendChild(wrap);
            }
            return;
        }

        if (panel.type === 'glossary_entry') {
            if (panel.list) {
                const concept = target.querySelector('.concept h3, .concept strong, td.concept, .concept');
                if (concept) {
                    concept.appendChild(wrap);
                    return;
                }
            }
            target.insertAdjacentElement('afterend', wrap);
            return;
        }

        if (panel.type === 'data_record') {
            if (panel.list) {
                if (target.tagName === 'A') {
                    target.insertAdjacentElement('afterend', wrap);
                    return;
                }
                const row = target.closest('tr');
                if (row) {
                    const conceptCell = row.querySelector('.fieldname, td.fieldname, .control-field, td');
                    if (conceptCell) {
                        conceptCell.appendChild(wrap);
                        return;
                    }
                }
                if (panel.single) {
                    const singleTitle = document.querySelector('#region-main h2.main, #region-main h2');
                    if (singleTitle) {
                        singleTitle.appendChild(wrap);
                        return;
                    }
                }
            }
            target.appendChild(wrap);
            return;
        }

        if (panel.type === 'wiki_page') {
            if (panel.list) {
                const wikiTitle = document.querySelector('.wiki_headingtitle');
                if (wikiTitle) {
                    wikiTitle.appendChild(wrap);
                    return;
                }
            }
            if (target.classList && target.classList.contains('wiki-tags')) {
                target.insertAdjacentElement('beforebegin', wrap);
            } else {
                target.insertAdjacentElement('afterend', wrap);
            }
            return;
        }

        target.appendChild(wrap);
    };

    /**
     * @param {{key: string, type: string, id?: number|string, list?: boolean, single?: boolean, html: string}} panel
     */
    const injectOne = function(panel) {
        if (document.querySelector('[data-zsk-ai-submission-key="' + panel.key + '"]')) {
            return;
        }

        let target = findTarget(panel);

        if (!target && (panel.type === 'forum_post' || panel.type === 'wiki_page')) {
            target = document.querySelector('#region-main');
        }

        if (!target && panel.type === 'glossary_entry' && panel.single) {
            target = document.querySelector('#region-main');
        }

        if (!target) {
            return;
        }

        const wrap = document.createElement(panel.list ? 'span' : 'div');
        wrap.setAttribute('data-zsk-ai-submission-key', panel.key);
        wrap.className = panel.list
            ? 'local-zsk-ai-submission-list-wrap ms-1'
            : 'local-zsk-ai-submission-view-wrap mt-2';
        wrap.innerHTML = panel.html;

        placePanel(wrap, target, panel);
    };

    /**
     * @param {Array} panels
     */
    const injectAll = function(panels) {
        panels.forEach(injectOne);
        Tooltip.bind();
    };

    /**
     * Initialise submission panel injection.
     *
     * @param {Array<{key: string, type: string, id?: number|string, list?: boolean, single?: boolean, html: string}>} panels
     */
    const init = function(panels) {
        panels = panels || [];

        injectAll(panels);

        if (typeof MutationObserver !== 'undefined') {
            const observer = new MutationObserver(function() {
                injectAll(panels);
            });
            observer.observe(document.body, {childList: true, subtree: true});
        }

        [250, 750, 1500, 3000, 6000].forEach(function(delay) {
            window.setTimeout(function() {
                injectAll(panels);
            }, delay);
        });
    };

    return {
        init: init,
    };
});
