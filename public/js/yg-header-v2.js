/**
 * Header v2 — cart drawer demo (mirrors ab-tests/crazyegg-header-nav-v2.js behaviour)
 *
 * - Mega panels: hover intent on [data-yh-item], focus / ArrowDown for keyboard, Esc / outside click closes
 * - Sticky: the whole header sticks to the top unchanged (CSS position: sticky); .is-scrolled adds a shadow
 *
 * Markup: resources/views/demo/partials/site-chrome-argos.blade.php · Styles: public/css/yg-header-v2.css
 */
(function () {
    'use strict';

    var root = document.querySelector('[data-yh]');
    if (!root || root.getAttribute('data-yh-ready') === '1') return;
    root.setAttribute('data-yh-ready', '1');

    var html = document.documentElement;
    var mqDesk = window.matchMedia ? window.matchMedia('(min-width: 1001px)') : { matches: true };
    var spacer = document.querySelector('.yh-spacer');
    var openTimer = null;
    var closeTimer = null;

    function qsa(sel, scope) {
        return Array.prototype.slice.call((scope || document).querySelectorAll(sel));
    }

    /* ---------- mega panels ---------- */
    function setOpen(item, open) {
        qsa('.yh__item.is-open', root).forEach(function (n) {
            if (n !== item || !open) {
                n.classList.remove('is-open');
                var t = n.querySelector('.yh__top');
                if (t) t.setAttribute('aria-expanded', 'false');
            }
        });
        if (open && item) {
            item.classList.add('is-open');
            var top = item.querySelector('.yh__top');
            if (top) top.setAttribute('aria-expanded', 'true');
        }
        html.classList.toggle('yh-menu-open', !!root.querySelector('.yh__item.is-open'));
    }

    qsa('.yh__item', root).forEach(function (item) {
        var hasPanel = item.hasAttribute('data-yh-item');
        item.addEventListener('mouseenter', function () {
            clearTimeout(closeTimer);
            clearTimeout(openTimer);
            if (!hasPanel) {
                setOpen(null, false);
                return;
            }
            openTimer = setTimeout(function () { setOpen(item, true); }, root.querySelector('.yh__item.is-open') ? 0 : 140);
        });
        if (!hasPanel) return;
        item.addEventListener('mouseleave', function () {
            clearTimeout(openTimer);
            closeTimer = setTimeout(function () { setOpen(item, false); }, 180);
        });
        var top = item.querySelector('.yh__top');
        if (top) {
            top.addEventListener('focus', function () { setOpen(item, true); });
            top.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    var first = item.querySelector('.yh__panel a');
                    if (first) first.focus();
                }
            });
        }
        item.addEventListener('focusout', function (e) {
            if (!item.contains(e.relatedTarget)) setOpen(item, false);
        });
    });

    var backdrop = document.querySelector('.yh-backdrop');
    if (backdrop) backdrop.addEventListener('mouseenter', function () { setOpen(null, false); });

    /* ---------- basket home: top row vs sticky bar ---------- */
    var basket = root.querySelector('[data-mini-basket]');
    var basketHome = root.querySelector('[data-yh-basket-home]');
    var basketSticky = root.querySelector('[data-yh-basket-sticky]');

    function placeBasket(sticky) {
        if (!basket) return;
        var target = sticky ? basketSticky : basketHome;
        if (target && basket.parentNode !== target) target.appendChild(basket);
    }

    /* ---------- sticky search ---------- */
    var searchToggle = root.querySelector('[data-yh-search-toggle]');

    function toggleStickySearch(force) {
        var open = typeof force === 'boolean' ? force : !root.classList.contains('is-search-open');
        if (open && !root.classList.contains('is-stuck')) open = false;
        root.classList.toggle('is-search-open', open);
        if (searchToggle) searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            setOpen(null, false);
            setTimeout(function () {
                var input = root.querySelector('.yh__search input');
                if (input) input.focus();
            }, 30);
        }
    }

    if (searchToggle) {
        searchToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            toggleStickySearch();
        });
    }

    /* ---------- sticky ----------
       Plain sticky header: the full header stays at the top as it is (position: sticky in
       yg-header-v2.css). No compact bar swap; just a shadow once the page has scrolled. */
    function update() {
        root.classList.toggle('is-scrolled', (window.pageYOffset || 0) > 4);
    }

    window.addEventListener('scroll', update, { passive: true });

    /* ---------- global close ---------- */
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            setOpen(null, false);
            toggleStickySearch(false);
        }
    });
    document.addEventListener('click', function (e) {
        var t = e.target;
        if (!t.closest || !t.closest('.yh__item')) setOpen(null, false);
        if (t.closest && !t.closest('[data-yh]')) toggleStickySearch(false);
    });

    update();
})();
