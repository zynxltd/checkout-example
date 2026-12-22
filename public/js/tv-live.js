/**
 * YouGarden TV Live — countdown, click-to-play + floating mini player, filters and search.
 * Markup: resources/views/demo/tv-live.blade.php
 */
(function () {
    'use strict';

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
        timer = window.setInterval(tick, 1000);
        tick();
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
            iframe.src = src.includes('autoplay=1') ? src : src + (src.indexOf('?') === -1 ? '?' : '&') + 'autoplay=1';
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
        const sort = document.querySelector('[data-tv-sort]');
        const grid = document.getElementById('tv-live-grid');
        function reorder() {
            const ordered = cards.slice();
            if (sort.value === 'name') ordered.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name, 'en-GB'));
            if (sort.value === 'low' || sort.value === 'high') {
                ordered.sort((a, b) => (a.dataset.price - b.dataset.price) * (sort.value === 'low' ? 1 : -1));
            }
            grid.append(...ordered);
        }
        sort.addEventListener('change', reorder);

        function apply() {
            var q = (search ? search.value : '').trim().toLowerCase();
            var shown = 0;
            cards.forEach(function (card) {
                var okCat = active === 'all'
                    || card.getAttribute('data-category') === active;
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
            sort.value = 'show';
            reorder();
            setActive('all');
            search.focus();
        });
    }

    function initSchedule() {
        const format = date => date.toISOString().replace(/[-:]/g, '').replace('.000', '');
        document.querySelectorAll('[data-tv-calendar]').forEach(button => {
            button.addEventListener('click', () => {
                const start = new Date(button.dataset.tvCalendar);
                const end = new Date(start.getTime() + Number(button.dataset.duration) * 60000);
                const event = [
                    'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//YouGarden//TV//EN',
                    'BEGIN:VEVENT', 'UID:tv-' + format(start) + '@yougarden.com',
                    'DTSTAMP:' + format(new Date()), 'DTSTART:' + format(start), 'DTEND:' + format(end),
                    'SUMMARY:YouGarden TV - Live from the Potting Shed',
                    'URL:https://www.yougarden.com/tv-live',
                    'BEGIN:VALARM', 'ACTION:DISPLAY', 'TRIGGER:-PT15M',
                    'DESCRIPTION:YouGarden TV starts in 15 minutes', 'END:VALARM',
                    'END:VEVENT', 'END:VCALENDAR', ''
                ].join('\r\n');
                const link = document.createElement('a');
                link.href = URL.createObjectURL(new Blob([event], {type: 'text/calendar;charset=utf-8'}));
                link.download = 'YouGarden-TV-' + format(start).slice(0, 8) + '.ics';
                link.click();
                setTimeout(() => URL.revokeObjectURL(link.href), 30000);
            });
        });
    }

    function boot() {
        initSchedule();
        initCountdown();
        initPlayer();
        initBar();
        initFilters();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
