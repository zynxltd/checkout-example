/* The flower border at the very bottom of the footer (css/yg-footer-garden.css).
   Grows when scrolled to, leans away from the mouse, and a click or tap plants another flower. Decoration only: hidden from screen readers */
(function () {
    var box = document.querySelector('[data-yg-garden]');
    if (!box || !('IntersectionObserver' in window)) return;

    var beds = box.querySelector('[data-yg-beds]'), calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var MOST = 40, planted = [], flowers = [], grown = false, width = 0, seed;
    // Same border every visit: random numbers from a fixed start
    var rnd = function () { seed = (seed * 16807) % 2147483647; return seed / 2147483647; };
    var pick = function (list) { return list[Math.floor(rnd() * list.length)]; };
    var many = function (n, draw) { var out = ''; for (var i = 0; i < n; i++) out += draw(i); return out; };
    var spin = function (deg, shape) { return '<g transform="rotate(' + deg + ')">' + shape + '</g>'; };

    // Flower heads, drawn round 0,0. a = main colour, b = second, c = middle
    var HEADS = {
        allium: function (c) {
            return '<circle r="23" fill="' + c.b + '" opacity=".55"/>' + [[27, 20], [19, 15], [10, 9], [0, 1]].map(function (ring, r) {
                return many(ring[1], function (i) {
                    var t = (i + r / 2) / ring[1] * 6.283, x = (Math.cos(t) * ring[0]).toFixed(1), y = (Math.sin(t) * ring[0]).toFixed(1);
                    return '<g transform="translate(' + x + ' ' + y + ') rotate(' + i * 37 + ')"><path d="M0-5.4L1.5-1.5 5.4 0 1.5 1.5 0 5.4-1.5 1.5-5.4 0-1.5-1.5Z" fill="' + (i % 3 ? c.a : c.b) + '"/><circle r="1" fill="' + c.c + '"/></g>';
                });
            }).join('');
        },
        tulip: function (c) {
            return '<path d="M-17-20C-24 2-15 18 0 18S24 2 17-20C12-17 9-12 7-7 5-16 2-22 0-26-2-22-5-16-7-7-9-12-12-17-17-20Z" fill="' + c.b + '"/><path d="M0-25C-11-13-12 8 0 18 12 8 11-13 0-25Z" fill="' + c.a + '"/><path d="M0-18C-3-8-3 4 0 12" fill="none" stroke="' + c.c + '" stroke-width="1.6" stroke-linecap="round" opacity=".6"/>';
        },
        daffodil: function (c) {
            return many(6, function (i) { return spin(i * 60, '<path d="M0 0C-12-8-10-21 0-27 10-21 12-8 0 0Z" fill="' + (i % 2 ? c.a : c.b) + '"/>'); }) +
                many(8, function (i) { return spin(i * 45, '<circle cy="-7.5" r="4" fill="' + c.c + '"/>'); }) + '<circle r="8" fill="' + c.c + '"/><circle r="5" fill="#a94a08"/><circle r="1.8" fill="#ffd66b"/>';
        },
        muscari: function (c) {
            return [[-21, 1], [-16, 2], [-10, 3], [-3, 3], [4, 4], [11, 3], [17, 2]].map(function (row, r) {
                return many(row[1], function (i) { return '<ellipse cx="' + (i - (row[1] - 1) / 2) * 6.2 + '" cy="' + row[0] + '" rx="3.7" ry="4.3" fill="' + ((i + r) % 2 ? c.a : c.b) + '"/>'; });
            }).join('');
        },
        daisy: function (c) {
            return many(12, function (i) { return spin(i * 30, '<ellipse cy="-11" rx="3.5" ry="8" fill="' + (i % 2 ? c.a : c.b) + '"/>'); }) + '<circle r="6" fill="' + c.c + '"/>';
        }
    };
    var col = function (a, b, c) { return { a: a, b: b, c: c }; };
    // Name, colours, size, how tall it may be (share of the border's height), leaf length
    var KINDS = [
        { head: 'allium', colours: [col('#b56ad0', '#8a37a8', '#f3d9fb'), col('#c987dc', '#9c4db8', '#fff'), col('#fff', '#e4ecd9', '#a9c46c')], size: 1.05, low: .5, high: .78, leaf: 60 },
        { head: 'tulip', colours: [col('#ff9d73', '#f0754d', '#ffd9c2'), col('#ee2f68', '#c40f45', '#ff9dbb'), col('#fff1dc', '#f2d9b4', '#e9b98a')], size: .95, low: .32, high: .56, leaf: 78 },
        { head: 'daffodil', colours: [col('#ffd93b', '#ffc917', '#ff9412'), col('#fffbe9', '#f4ecc9', '#ffa52b')], size: .85, low: .28, high: .5, leaf: 70 },
        { head: 'daisy', colours: [col('#fff', '#eef2e6', '#ffc62e'), col('#f7a8c4', '#ee86ab', '#ffe08a')], size: .72, low: .2, high: .36, leaf: 34 },
        { head: 'muscari', colours: [col('#6f8cf0', '#4a66d6'), col('#8fb2ff', '#6c8ff0')], size: .8, low: .16, high: .27, leaf: 44 }
    ];
    var ORDER = [0, 1, 4, 2, 3, 1, 4, 0, 2, 4, 3];

    var make = function (kind, x, tall, wait) {
        var c = pick(kind.colours), k = kind.size * (beds.clientHeight < 300 ? .78 : 1) * (.9 + rnd() * .22), bend = (rnd() - .5) * 16, green = pick(['#5f9a3c', '#4f8a30', '#76ad49']);
        var top = tall - 26 * k, leaf = function (side, long) {
            long = Math.min(long, tall * .62);
            return '<path d="M40 ' + tall + 'C' + (40 + side * 5) + ' ' + (tall - long * .5) + ' ' + (40 + side * 11) + ' ' + (tall - long * .8) + ' ' + (40 + side * 19) + ' ' + (tall - long) + 'C' + (40 + side * 20) + ' ' + (tall - long * .6) + ' ' + (40 + side * 13) + ' ' + (tall - long * .2) + ' 40 ' + tall + 'Z" fill="' + green + '"/>';
        };
        var el = document.createElement('div');
        el.className = 'yg-fl';
        el.style.cssText = 'left:' + x.toFixed(1) + 'px;--wait:' + wait.toFixed(2) + 's;--sway:' + (3.6 + rnd() * 3).toFixed(2) + 's;--from:-' + (rnd() * 6).toFixed(2) + 's;z-index:' + Math.round(900 - tall);
        el.innerHTML = '<div><svg width="80" height="' + tall + '" viewBox="0 0 80 ' + tall + '"><path d="M40 ' + tall + 'Q40 ' + tall * .55 + ' ' + (40 + bend) + ' ' + (tall - top) + '" fill="none" stroke="' + green + '" stroke-width="' + (kind.head === 'muscari' ? 3 : 4) + '" stroke-linecap="round"/>' + leaf(-1, kind.leaf) + leaf(1, kind.leaf * .8) +
            '<g transform="translate(' + (40 + bend) + ' ' + (tall - top) + ') rotate(' + bend * .9 + ') scale(' + k.toFixed(2) + ')"><g class="yg-fl__head">' + HEADS[kind.head](c) + '</g></g></svg></div>';
        beds.appendChild(el);
        var f = { el: el, x: x, lean: 0 };
        flowers.push(f);
        return f;
    };
    var up = function () { flowers.forEach(function (f) { f.el.classList.add('is-up'); }); };

    var plant = function () {
        width = box.clientWidth;
        seed = 20260;
        flowers = [];
        planted = [];
        beds.textContent = '';
        var tall = beds.clientHeight, gap = width < 700 ? 25 : 27, n = Math.ceil(width / gap);
        for (var i = 0; i <= n; i++) {
            // Tall at the sides, low in the middle, so the logo stays clear
            var x = i * gap + (rnd() - .5) * 15, edge = Math.abs(x / width - .5) * 2, room = .5 + .5 * Math.pow(edge, 1.7), kind = KINDS[ORDER[i % ORDER.length]];
            make(kind, x, Math.round(tall * (kind.low + rnd() * (kind.high - kind.low)) * room + 16), edge * .55 + rnd() * .5);
        }
        if (grown) { box.offsetWidth; up(); }
    };

    // Grass behind the flowers, one tile repeated
    seed = 77;
    box.querySelector('[data-yg-grass]').style.backgroundImage = 'url("data:image/svg+xml,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 180 74">' + many(34, function (i) {
        var x = 6 + i * 5, h = 24 + rnd() * 44, b = (rnd() - .5) * 16;
        x = Math.min(170, Math.max(10, x));
        return '<path d="M' + (x - 2.4) + ' 74Q' + x + ' ' + (74 - h * .6) + ' ' + (x + b) + ' ' + (74 - h) + 'Q' + (x + 2) + ' ' + (74 - h * .5) + ' ' + (x + 2.4) + ' 74Z" fill="' + pick(['#2f6420', '#3a7527', '#28571b', '#458431']) + '"/>';
    }) + '</svg>') + '")';

    plant();
    new IntersectionObserver(function (seen) {
        var now = seen[seen.length - 1];
        box.classList.toggle('is-in', now.isIntersecting);
        if (!grown && now.intersectionRatio >= .3) { grown = true; up(); }
    }, { threshold: [0, .3] }).observe(box);

    var later;
    window.addEventListener('resize', function () {
        clearTimeout(later);
        later = setTimeout(function () { if (box.clientWidth !== width) plant(); }, 200);
    });

    // Flowers near the mouse lean away from it
    if (!calm && matchMedia('(hover: hover)').matches) {
        var at = null, busy = false, lean = function () {
            busy = false;
            flowers.forEach(function (f) {
                var far = at === null ? 999 : f.x - at, to = Math.abs(far) > 130 ? 0 : (far < 0 ? -1 : 1) * Math.round((1 - Math.abs(far) / 130) * 15);
                if (to !== f.lean) { f.lean = to; f.el.style.setProperty('--lean', to + 'deg'); }
            });
        };
        var move = function (x) { at = x; if (!busy) { busy = true; requestAnimationFrame(lean); } };
        box.addEventListener('pointermove', function (e) { move(e.clientX - box.getBoundingClientRect().left); });
        box.addEventListener('pointerleave', function () { move(null); });
    }

    // Click or tap: a new flower grows to that height. The oldest goes after 40
    box.addEventListener('click', function (e) {
        var r = box.getBoundingClientRect(), high = Math.max(70, Math.min(r.bottom - e.clientY + 14, r.height * .86));
        seed = (Date.now() % 2147483646) + 1;
        rnd();
        var f = make(high < 110 ? pick(KINDS.slice(2)) : pick(KINDS.slice(0, 3)), e.clientX - r.left, Math.round(high), 0);
        f.el.offsetWidth;
        f.el.classList.add('is-up');
        planted.push(f);
        if (planted.length > MOST) {
            var old = planted.shift();
            old.el.remove();
            flowers.splice(flowers.indexOf(old), 1);
        }
    });
})();
