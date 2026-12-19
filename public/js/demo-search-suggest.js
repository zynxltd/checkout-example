/**
 * Header search suggestions (stand-in for LuigiBox), from /search/suggest.
 * Farmer Gracy–style rows with image thumbnails + label.
 */
(function () {
    var routes = window.YG_DEMO_ROUTES || {};
    var cache = {};

    /** Products and categories from the CMS; nothing typed gives the popular ones. */
    function fetchSuggestions(query) {
        var q = String(query || '').trim().toLowerCase();
        if (q.length === 1) return Promise.resolve([]);
        if (!cache[q]) {
            cache[q] = fetch((routes.suggest || '/search/suggest') + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } })
                .then(function (r) { return r.ok ? r.json() : []; })
                .catch(function () { delete cache[q]; return []; });
        }
        return cache[q];
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function highlightMatch(label, query) {
        var safe = escapeHtml(label);
        var q = String(query || '').trim();
        if (!q) return safe;
        var idx = label.toLowerCase().indexOf(q.toLowerCase());
        if (idx < 0) return safe;
        var before = escapeHtml(label.slice(0, idx));
        var match = escapeHtml(label.slice(idx, idx + q.length));
        var after = escapeHtml(label.slice(idx + q.length));
        return before + '<mark>' + match + '</mark>' + after;
    }

    function initSearchSuggest(root) {
        var input = root.querySelector('.demo-header__search-input');
        var panel = root.querySelector('[data-search-suggest-panel]');
        var list = root.querySelector('[data-search-suggest-list]');
        var btn = root.querySelector('.demo-header__search-btn');
        var label = root.querySelector('.yg-search-suggest__label');
        if (!input || !panel || !list) return;

        var activeIndex = -1;
        var currentItems = [];

        function setOpen(open) {
            panel.hidden = !open;
            root.classList.toggle('is-suggest-open', open);
            input.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (!open) {
                activeIndex = -1;
            }
        }

        function render(query) {
            fetchSuggestions(query).then(function (items) {
                if (input.value === query && root.contains(document.activeElement)) show(items, query);
            });
        }

        function show(items, query) {
            currentItems = items;
            if (label) label.textContent = String(query || '').trim() ? 'Recommended searches' : 'Popular searches';
            if (!currentItems.length) {
                list.innerHTML = '';
                setOpen(false);
                return;
            }

            list.innerHTML = currentItems
                .map(function (item, index) {
                    return (
                        '<li role="option" id="yg-search-opt-' +
                        index +
                        '" class="yg-search-suggest__option" data-index="' +
                        index +
                        '" aria-selected="false">' +
                        '<a class="yg-search-suggest__link" href="' +
                        escapeHtml(item.url) +
                        '">' +
                        '<img class="yg-search-suggest__thumb" src="' +
                        escapeHtml(item.image) +
                        '" alt="" width="48" height="48" loading="lazy">' +
                        '<span class="yg-search-suggest__copy">' +
                        '<span class="yg-search-suggest__text">' +
                        highlightMatch(item.label, query) +
                        '</span>' +
                        (item.meta
                            ? '<span class="yg-search-suggest__meta">' + escapeHtml(item.meta) + '</span>'
                            : '') +
                        '</span>' +
                        '<span class="yg-search-suggest__chev" aria-hidden="true"></span>' +
                        '</a></li>'
                    );
                })
                .join('');

            activeIndex = -1;
            setOpen(true);
        }

        function setActive(index) {
            var options = list.querySelectorAll('.yg-search-suggest__option');
            options.forEach(function (opt, i) {
                var on = i === index;
                opt.classList.toggle('is-active', on);
                opt.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            activeIndex = index;
            if (index >= 0 && options[index]) {
                input.setAttribute('aria-activedescendant', options[index].id);
            } else {
                input.removeAttribute('aria-activedescendant');
            }
        }

        function goToActiveOrQuery() {
            if (activeIndex >= 0 && currentItems[activeIndex]) {
                window.location.href = currentItems[activeIndex].url;
                setOpen(false);
                return;
            }
            var q = input.value.trim();
            if (!q) return;
            window.location.href = (routes.search || '/search') + '?q=' + encodeURIComponent(q);
            setOpen(false);
        }

        input.setAttribute('autocomplete', 'off');
        input.setAttribute('aria-autocomplete', 'list');
        input.setAttribute('aria-controls', panel.id || 'yg-search-suggest');
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('role', 'combobox');

        input.addEventListener('input', function () {
            render(input.value);
        });

        input.addEventListener('focus', function () {
            render(input.value);
        });

        input.addEventListener('keydown', function (e) {
            if (panel.hidden && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) {
                render(input.value);
            }
            if (panel.hidden) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    goToActiveOrQuery();
                }
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                setActive(Math.min(currentItems.length - 1, activeIndex + 1));
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                setActive(Math.max(0, activeIndex - 1));
            } else if (e.key === 'Enter') {
                e.preventDefault();
                goToActiveOrQuery();
            } else if (e.key === 'Escape') {
                setOpen(false);
            }
        });

        btn?.addEventListener('click', function (e) {
            e.preventDefault();
            goToActiveOrQuery();
        });

        document.addEventListener('click', function (e) {
            if (!root.contains(e.target)) {
                setOpen(false);
            }
        });
    }

    function boot() {
        document.querySelectorAll('[data-search-suggest]').forEach(initSearchSuggest);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
