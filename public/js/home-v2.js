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

    /* ---------- hero carousel: arrows, dots, swipe (scroll-snap), autoplay that pauses on interaction ---------- */
    function initHero() {
        var root = document.querySelector('[data-hv-hero]');
        if (!root) return;
        var track = root.querySelector('[data-hv-hero-track]');
        var slides = Array.prototype.slice.call(root.querySelectorAll('[data-hv-slide]'));
        var dots = Array.prototype.slice.call(root.querySelectorAll('[data-hv-hero-dot]'));
        var prev = root.querySelector('[data-hv-hero-prev]');
        var next = root.querySelector('[data-hv-hero-next]');
        if (!track || slides.length < 2) return;

        var index = 0;
        var timer = null;
        var paused = false;
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function go(i) {
            index = (i + slides.length) % slides.length;
            track.scrollTo({ left: slides[index].offsetLeft, behavior: reduce ? 'auto' : 'smooth' });
            mark();
        }
        function mark() {
            dots.forEach(function (d, k) {
                var on = k === index;
                d.classList.toggle('is-active', on);
                d.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            slides.forEach(function (s, k) {
                s.setAttribute('aria-hidden', k === index ? 'false' : 'true');
                s.querySelectorAll('a, button').forEach(function (el) {
                    if (k === index) el.removeAttribute('tabindex'); else el.setAttribute('tabindex', '-1');
                });
                var media = s.querySelector('.hv-slide__media');
                if (media) media.setAttribute('tabindex', '-1');
            });
        }
        function start() {
            if (reduce) return;
            stop();
            timer = window.setInterval(function () { if (!paused && !document.hidden) go(index + 1); }, 6500);
        }
        function stop() { if (timer) window.clearInterval(timer); timer = null; }

        if (prev) prev.addEventListener('click', function () { go(index - 1); start(); });
        if (next) next.addEventListener('click', function () { go(index + 1); start(); });
        dots.forEach(function (d) {
            d.addEventListener('click', function () { go(parseInt(d.getAttribute('data-hv-hero-dot'), 10) || 0); start(); });
        });

        /* keep index in sync when swiping */
        var t;
        track.addEventListener('scroll', function () {
            window.clearTimeout(t);
            t = window.setTimeout(function () {
                var i = Math.round(track.scrollLeft / track.clientWidth);
                if (i !== index && i >= 0 && i < slides.length) { index = i; mark(); }
            }, 80);
        }, { passive: true });

        root.addEventListener('mouseenter', function () { paused = true; });
        root.addEventListener('mouseleave', function () { paused = false; });
        root.addEventListener('focusin', function () { paused = true; });
        root.addEventListener('focusout', function () { paused = false; });
        track.addEventListener('touchstart', function () { stop(); }, { passive: true });
        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowRight') { go(index + 1); }
            if (e.key === 'ArrowLeft') { go(index - 1); }
        });

        mark();
        start();
    }

    function boot() {
        initHero();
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
