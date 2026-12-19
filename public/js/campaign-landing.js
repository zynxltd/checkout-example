/**
 * Campaign landings (/new, /christmas, /sale): roundel filters, in-stock toggle, sort, "Read more",
 * and the Christmas delivery countdown. Markup: resources/views/demo/partials/campaign-landing.blade.php
 */
(function () {
    'use strict';

    var root = document.querySelector('[data-cl]');
    if (!root) return;

    var grid = root.querySelector('[data-cl-grid]');
    var cards = Array.prototype.slice.call(root.querySelectorAll('[data-cl-card]'));
    var filters = Array.prototype.slice.call(root.querySelectorAll('[data-cl-filter]'));
    var sortSel = root.querySelector('[data-cl-sort]');
    var inStock = root.querySelector('[data-cl-instock]');
    var countEl = root.querySelector('[data-cl-count]');
    var nounEl = root.querySelector('[data-cl-noun]');
    var heading = root.querySelector('[data-cl-heading]');
    var empty = root.querySelector('[data-cl-empty]');
    var results = document.getElementById('cl-grid');
    var refines = Array.prototype.slice.call(root.querySelectorAll('[data-cl-refine]'));
    var resets = Array.prototype.slice.call(root.querySelectorAll('[data-cl-reset]'));

    // Opening a product adds it to Recently viewed on the home page (resources/views/demo/partials/home-mobile-shop.blade.php)
    ['click', 'auxclick'].forEach(function (type) {
        root.addEventListener(type, function (e) {
            var card = e.target.closest('.cl-card__link') && e.target.closest('[data-sku]');
            if (!card || e.button > 1) return;
            try {
                var sku = card.getAttribute('data-sku'), list = JSON.parse(localStorage.getItem('yg-recent-products')) || [];
                localStorage.setItem('yg-recent-products', JSON.stringify([sku].concat(list.filter(function (s) { return s !== sku; })).slice(0, 30)));
            } catch (err) {}
        });
    });

    var state = { filter: 'all', sort: sortSel ? sortSel.value : 'order', inStock: false };

    function num(card, key) {
        return parseFloat(card.getAttribute('data-' + key)) || 0;
    }

    var sorters = {
        order: function (a, b) { return num(a, 'order') - num(b, 'order'); },
        'price-asc': function (a, b) { return num(a, 'price') - num(b, 'price') || num(a, 'order') - num(b, 'order'); },
        'price-desc': function (a, b) { return num(b, 'price') - num(a, 'price') || num(a, 'order') - num(b, 'order'); },
        discount: function (a, b) { return num(b, 'discount') - num(a, 'discount') || num(a, 'order') - num(b, 'order'); },
        rating: function (a, b) { return num(b, 'rating') - num(a, 'rating') || num(a, 'order') - num(b, 'order'); },
        name: function (a, b) { return (a.getAttribute('data-name') || '').localeCompare(b.getAttribute('data-name') || ''); }
    };

    var perPage = parseInt(grid.getAttribute('data-per-page'), 10) || 24;
    var pager = root.querySelector('[data-cl-pages]');
    var page = Math.max(1, parseInt(new URLSearchParams(window.location.search).get('page'), 10) || 1);

    function pageUrl(n) {
        var url = new URL(window.location.href);
        if (n > 1) url.searchParams.set('page', n); else url.searchParams.delete('page');
        return url.pathname + url.search;
    }

    function drawPager(pages) {
        if (!pager) return;
        pager.hidden = pages < 2;
        pager.textContent = '';
        if (pages < 2) return;
        var add = function (label, n, name, current) {
            var a = document.createElement(n ? 'a' : 'span');
            a.className = 'cl-pages__item' + (current ? ' is-current' : '') + (n ? '' : ' is-off');
            a.textContent = label;
            if (n) { a.href = pageUrl(n); a.dataset.page = n; a.setAttribute('aria-label', name); } else { a.setAttribute('aria-hidden', 'true'); }
            if (current) a.setAttribute('aria-current', 'page');
            pager.appendChild(a);
        };
        add('‹', page > 1 ? page - 1 : 0, 'Previous page');
        var last = 0;
        for (var n = 1; n <= pages; n++) {
            if (n === 1 || n === pages || Math.abs(n - page) <= 1) {
                if (n - last > 1) add('…', 0);
                add(String(n), n, 'Page ' + n, n === page);
                last = n;
            }
        }
        add('›', page < pages ? page + 1 : 0, 'Next page');
    }

    if (pager) {
        pager.addEventListener('click', function (e) {
            var link = e.target.closest('a[data-page]');
            if (!link || e.metaKey || e.ctrlKey || e.shiftKey) return;
            e.preventDefault();
            page = parseInt(link.dataset.page, 10);
            history.pushState({}, '', pageUrl(page));
            apply();
            results.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (heading) { heading.tabIndex = -1; heading.focus({ preventScroll: true }); }
        });
        window.addEventListener('popstate', function () {
            page = Math.max(1, parseInt(new URLSearchParams(window.location.search).get('page'), 10) || 1);
            apply();
        });
    }

    /** A new filter or sort starts again from page 1 */
    function restart() {
        page = 1;
        if (new URLSearchParams(window.location.search).has('page')) history.replaceState({}, '', pageUrl(1));
        apply();
    }

    function apply() {
        var shown = 0;
        var matching = [];
        // out-of-stock lines always sit at the end, whatever the sort
        var sorted = cards.slice().sort(function (a, b) {
            var oos = num(a, 'oos') - num(b, 'oos');
            return oos || (sorters[state.sort] || sorters.order)(a, b);
        });
        sorted.forEach(function (card) {
            grid.appendChild(card);
            var tags = (card.getAttribute('data-tags') || '').split(/\s+/);
            var on = (state.filter === 'all' || tags.indexOf(state.filter) !== -1)
                && !(state.inStock && card.getAttribute('data-oos') === '1')
                && refines.every(function (sel) {
                    if (!sel.value) return true;
                    var vals = (card.getAttribute('data-attr-' + sel.getAttribute('data-cl-refine')) || '').split(/\s+/);
                    return vals.indexOf(sel.value) !== -1;
                });
            card.hidden = true;
            if (on) { shown += 1; matching.push(card); }
        });
        var pages = Math.ceil(shown / perPage);
        page = Math.min(page, Math.max(1, pages));
        matching.slice((page - 1) * perPage, page * perPage).forEach(function (card) { card.hidden = false; });
        drawPager(pages);

        if (countEl) countEl.textContent = String(shown);
        if (nounEl) nounEl.textContent = shown === 1 ? 'product' : 'products';
        if (empty) empty.hidden = shown > 0;
        var refined = refines.some(function (sel) { return !!sel.value; });
        refines.forEach(function (sel) { sel.classList.toggle('is-set', !!sel.value); });
        var clearAll = root.querySelector('.cl-refine__clear');
        if (clearAll) clearAll.hidden = !refined;

        filters.forEach(function (btn) {
            var on = btn.getAttribute('data-cl-filter') === state.filter;
            btn.classList.toggle('is-on', on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            if (on && heading) {
                heading.textContent = state.filter === 'all'
                    ? heading.getAttribute('data-default')
                    : (btn.querySelector('.cl-cat__label') || btn).textContent.trim();
            }
        });
    }

    filters.forEach(function (btn) {
        btn.addEventListener('click', function () {
            state.filter = btn.getAttribute('data-cl-filter') || 'all';
            restart();
            if (results && results.getBoundingClientRect().top > window.innerHeight * 0.6) {
                results.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    if (sortSel) {
        sortSel.addEventListener('change', function () {
            state.sort = sortSel.value;
            restart();
        });
    }

    if (inStock) {
        inStock.addEventListener('change', function () {
            state.inStock = inStock.checked;
            restart();
        });
    }

    refines.forEach(function (sel) { sel.addEventListener('change', restart); });

    resets.forEach(function (reset) {
        reset.addEventListener('click', function () {
            state.filter = 'all';
            state.inStock = false;
            if (inStock) inStock.checked = false;
            refines.forEach(function (sel) { sel.value = ''; });
            restart();
        });
    });

    // Links can open the page on one type, e.g. /new?type=bulbs (unknown types show everything)
    var type = new URLSearchParams(window.location.search).get('type');
    if (filters.some(function (btn) { return btn.getAttribute('data-cl-filter') === type; })) state.filter = type;

    apply();

    /* Read more */
    var more = root.querySelector('[data-cl-more]');
    var body = document.getElementById('cl-seo-body');
    if (more && body) {
        more.addEventListener('click', function (e) {
            if (e.detail > 0) { more.blur(); } /* mouse/touch: no lingering focus box; keyboard keeps its ring */
            var collapsed = body.getAttribute('data-collapsed') !== 'false';
            body.setAttribute('data-collapsed', collapsed ? 'false' : 'true');
            more.setAttribute('aria-expanded', collapsed ? 'true' : 'false');
            more.textContent = collapsed ? 'Read less' : 'Read more';
        });
    }

    /* Christmas: "n days left to order for Christmas delivery" (hidden once the date has passed) */
    var countdown = root.querySelector('[data-cl-deadline]');
    if (countdown) {
        var end = new Date(countdown.getAttribute('data-cl-deadline') + 'T23:59:59');
        var days = Math.ceil((end - new Date()) / 86400000);
        if (days >= 0 && !isNaN(days)) {
            var label = countdown.getAttribute('data-cl-deadline-label') || 'delivery';
            countdown.innerHTML = days === 0
                ? '<strong>Last day</strong> to order for ' + label
                : '<strong>' + days + '</strong> day' + (days === 1 ? '' : 's') + ' left to order for ' + label;
            countdown.hidden = false;
        }
    }

    /* back to top */
    var top = document.getElementById('demo-listing-back-top');
    if (top) {
        window.addEventListener('scroll', function () {
            top.classList.toggle('is-visible', window.scrollY > 500);
        }, { passive: true });
        top.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();
