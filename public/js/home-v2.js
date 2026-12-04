/**
 * Homepage v2 — product rails (prev/next), one-tap Add to basket, About Read more.
 * Markup: resources/views/demo/home-v2.blade.php, partials/home-v2-rail.blade.php
 */
(function () {
    'use strict';

    var csrf = document.querySelector('meta[name="csrf-token"]');
    csrf = csrf ? csrf.content : '';

    /* ---------- rails ---------- */
    function initRails() {
        document.querySelectorAll('[data-hv-rail]').forEach(function (rail) {
            var track = rail.querySelector('[data-hv-track]');
            var prev = rail.querySelector('[data-hv-prev]');
            var next = rail.querySelector('[data-hv-next]');
            if (!track) return;

            function update() {
                var max = track.scrollWidth - track.clientWidth - 2;
                if (prev) prev.disabled = track.scrollLeft <= 2;
                if (next) next.disabled = track.scrollLeft >= max;
            }
            function page(dir) {
                track.scrollBy({ left: dir * track.clientWidth * 0.9, behavior: 'smooth' });
            }
            if (prev) prev.addEventListener('click', function () { page(-1); });
            if (next) next.addEventListener('click', function () { page(1); });
            track.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            update();
        });
    }

    /* ---------- add to basket ---------- */
    function initAdd() {
        document.querySelectorAll('[data-hv-add]').forEach(function (btn) {
            var label = btn.querySelector('[data-hv-add-label]') || btn;
            btn.addEventListener('click', function () {
                var routes = window.YG_DEMO_ROUTES || {};
                if (!routes.add || btn.disabled) return;
                btn.disabled = true;
                label.textContent = 'Adding…';

                fetch(routes.add, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ sku: btn.getAttribute('data-sku'), qty: 1 }),
                })
                    .then(function (res) {
                        return res.json().then(function (data) { return { ok: res.ok, data: data }; });
                    })
                    .then(function (r) {
                        if (!r.ok) throw new Error((r.data && r.data.error) || 'Could not add');
                        label.textContent = 'Added ✓';
                        btn.classList.add('is-added');
                        var drawer = window.YGCartDrawer;
                        var done = drawer && drawer.refresh ? Promise.resolve(drawer.refresh()) : Promise.resolve();
                        return done.then(function () {
                            if (drawer && drawer.open) drawer.open('home');
                        });
                    })
                    .catch(function (err) {
                        console.error('[home] add failed', err);
                        label.textContent = 'Try again';
                    })
                    .then(function () {
                        window.setTimeout(function () {
                            label.textContent = 'Add to basket';
                            btn.classList.remove('is-added');
                            btn.disabled = false;
                        }, 1800);
                    });
            });
        });
    }

    /* ---------- about: Read more ---------- */
    function initMore() {
        var btn = document.querySelector('[data-hv-more]');
        var body = document.getElementById('hv-about-body');
        if (!btn || !body) return;
        btn.addEventListener('click', function (e) {
            if (e.detail > 0) btn.blur();
            var open = body.getAttribute('data-collapsed') === 'false';
            body.setAttribute('data-collapsed', open ? 'true' : 'false');
            btn.setAttribute('aria-expanded', open ? 'false' : 'true');
            btn.textContent = open ? 'Read more' : 'Read less';
        });
    }

    function boot() {
        initRails();
        initAdd();
        initMore();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
