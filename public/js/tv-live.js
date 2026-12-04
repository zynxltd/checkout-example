/**
 * YouGarden TV Live — countdown, click-to-play + floating mini player, filters/search, add to basket.
 * Markup: resources/views/demo/tv-live.blade.php
 */
(function () {
    'use strict';

    var csrf = document.querySelector('meta[name="csrf-token"]');
    csrf = csrf ? csrf.content : '';

    function post(url, body) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(body || {}),
        });
    }

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    /* ---------- countdown (days / hrs / mins / secs) ---------- */
    function initCountdown() {
        var box = document.querySelector('[data-tv-schedule]');
        if (!box) return;
        var target = Date.parse(box.getAttribute('data-countdown-target') || '');
        if (!Number.isFinite(target)) return;

        var units = {};
        box.querySelectorAll('[data-tv-unit]').forEach(function (el) {
            units[el.getAttribute('data-tv-unit')] = el;
        });

        var timer;
        function tick() {
            var left = Math.max(0, Math.floor((target - Date.now()) / 1000));
            if (units.d) units.d.textContent = String(Math.floor(left / 86400));
            if (units.h) units.h.textContent = pad(Math.floor((left % 86400) / 3600));
            if (units.m) units.m.textContent = pad(Math.floor((left % 3600) / 60));
            if (units.s) units.s.textContent = pad(left % 60);
            if (left === 0) {
                window.clearInterval(timer);
                /* show just started or ended: reload once to pick up the new state */
                window.setTimeout(function () { window.location.reload(); }, 4000);
            }
        }
        tick();
        timer = window.setInterval(tick, 1000);
    }

    /* ---------- player: load on click, float when scrolled away ---------- */
    function initPlayer() {
        var player = document.querySelector('[data-tv-player]');
        var iframe = document.getElementById('tv-live-iframe');
        var play = document.querySelector('[data-tv-play]');
        var close = document.querySelector('[data-tv-unfloat]');
        if (!player || !iframe || !play) return;

        var dismissed = false;

        play.addEventListener('click', function () {
            var src = iframe.getAttribute('data-src');
            if (!src) return;
            iframe.src = src + (src.indexOf('?') === -1 ? '?' : '&') + 'autoplay=1';
            iframe.hidden = false;
            player.classList.add('is-playing');
            iframe.focus();
        });

        if (close) {
            close.hidden = false;
            close.addEventListener('click', function () {
                dismissed = true;
                player.classList.remove('is-floating');
            });
        }

        if (!('IntersectionObserver' in window)) return;
        new IntersectionObserver(function (entries) {
            var visible = entries[0].isIntersecting;
            if (visible) {
                dismissed = false;
                player.classList.remove('is-floating');
            } else if (player.classList.contains('is-playing') && !dismissed) {
                player.classList.add('is-floating');
            }
        }, { threshold: 0.25 }).observe(player);
    }

    /* ---------- mobile bar: shown once the studio is off screen ---------- */
    function initBar() {
        var bar = document.querySelector('[data-tv-bar]');
        var studio = document.querySelector('.tv-studio');
        if (!bar || !studio || !('IntersectionObserver' in window)) return;
        new IntersectionObserver(function (entries) {
            bar.hidden = entries[0].isIntersecting;
        }, { threshold: 0 }).observe(studio);
        bar.addEventListener('click', function (e) {
            e.preventDefault();
            studio.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    /* ---------- filters + search ---------- */
    function initFilters() {
        var cards = Array.prototype.slice.call(document.querySelectorAll('[data-tv-card]'));
        var chips = Array.prototype.slice.call(document.querySelectorAll('[data-tv-filter]'));
        var search = document.querySelector('[data-tv-search]');
        var results = document.querySelector('[data-tv-results]');
        var empty = document.querySelector('[data-tv-empty]');
        var reset = document.querySelector('[data-tv-reset]');
        var active = 'all';

        function apply() {
            var q = (search ? search.value : '').trim().toLowerCase();
            var shown = 0;
            cards.forEach(function (card) {
                var okCat = active === 'all'
                    || (active === 'on-air' ? card.getAttribute('data-on-air') === '1' : card.getAttribute('data-category') === active);
                var okQ = q === '' || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
                card.hidden = !(okCat && okQ);
                if (okCat && okQ) shown += 1;
            });
            if (results) results.textContent = shown === 1 ? '1 product' : shown + ' products';
            if (empty) empty.hidden = shown > 0;
        }

        function setActive(id) {
            active = id;
            chips.forEach(function (c) {
                var on = c.getAttribute('data-tv-filter') === id;
                c.classList.toggle('is-active', on);
                c.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            apply();
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () { setActive(chip.getAttribute('data-tv-filter') || 'all'); });
        });
        if (search) search.addEventListener('input', apply);
        if (reset) reset.addEventListener('click', function () {
            if (search) search.value = '';
            setActive('all');
        });
    }

    /* ---------- add to basket ---------- */
    function initAdd() {
        document.querySelectorAll('[data-tv-add]').forEach(function (btn) {
            var label = btn.querySelector('[data-tv-add-label]') || btn;
            var idle = label.textContent.trim() || 'Add to basket';
            var compact = idle.length < 6;
            btn.addEventListener('click', function () {
                var routes = window.YG_DEMO_ROUTES || {};
                if (!routes.add || btn.disabled) return;
                btn.disabled = true;
                label.textContent = compact ? '…' : 'Adding…';
                var body = { sku: btn.getAttribute('data-sku'), qty: 1 };
                var variant = btn.getAttribute('data-variant');
                if (variant) body.variant = variant;

                post(routes.add, body)
                    .then(function (res) {
                        return res.json().then(function (data) { return { ok: res.ok, data: data }; });
                    })
                    .then(function (r) {
                        if (!r.ok) throw new Error((r.data && r.data.error) || 'Could not add');
                        label.textContent = compact ? '✓' : 'Added ✓';
                        btn.classList.add('is-added');
                        var drawer = window.YGCartDrawer;
                        var done = drawer && drawer.refresh ? Promise.resolve(drawer.refresh()) : Promise.resolve();
                        return done.then(function () {
                            if (drawer && drawer.open) drawer.open('tv_live');
                        });
                    })
                    .catch(function (err) {
                        console.error('[tv-live] add failed', err);
                        label.textContent = compact ? '!' : 'Try again';
                    })
                    .then(function () {
                        window.setTimeout(function () {
                            label.textContent = idle;
                            btn.classList.remove('is-added');
                            btn.disabled = false;
                        }, 1800);
                    });
            });
        });
    }

    function boot() {
        initCountdown();
        initPlayer();
        initBar();
        initFilters();
        initAdd();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
