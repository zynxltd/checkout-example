/** The header's search box: Luigi's Box suggestions in yougarden.com's layout, from /search/suggest (app/Support/LuigisBox.php). */
(function () {
    var routes = window.YG_DEMO_ROUTES || {};
    var cache = {};

    function load(query) {
        var q = query.trim().toLowerCase();
        if (q.length === 1) return Promise.resolve(null);
        cache[q] = cache[q] || fetch((routes.suggest || '/search/suggest') + '?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : Promise.reject(); })
            .catch(function () { delete cache[q]; return null; });
        return cache[q];
    }

    function esc(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; });
    }

    function mark(label, query) {
        var words = query.trim().split(/\s+/).filter(Boolean).map(function (w) { return w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&').replace(/(.{3,})s$/i, '$1s?'); });
        if (!words.length) return esc(label);
        return label.split(new RegExp('(' + words.join('|') + ')', 'i')).map(function (part, i) { return i % 2 ? '<b>' + esc(part) + '</b>' : esc(part); }).join('');
    }

    function price(p) {
        return '<span class="lb-price">' + (p.label ? esc(p.label) + ' ' : '') + esc(p.price) + (p.was ? ' <s><span class="lb-sr">was </span>' + esc(p.was) + '</s>' : '') + '</span>';
    }

    function group(cls, title, html) {
        return html ? '<div class="' + cls + '"><p class="lb-title">' + title + '</p>' + html + '</div>' : '';
    }

    var glass = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg>';

    function pills(list, query) {
        return list.map(function (s) { return '<a class="lb-pill" href="' + esc(s.url) + '">' + glass + '<span>' + mark(s.label, query) + '</span></a>'; }).join('');
    }

    function draw(data, query) {
        if (data.popular) return '<div class="lb-aside lb-aside--only">' + group('lb-queries', 'Popular searches', pills(data.popular, '')) + '</div>';
        var aside = group('lb-queries', 'Suggestions', pills(data.queries, query))
            + group('lb-cats', 'Categories', data.categories.map(function (c) { return '<a href="' + esc(c.url) + '">' + mark(c.label, query) + '</a>'; }).join(''));
        var top = data.products[0];
        var rest = data.products.slice(1);
        if (!aside && !top) return '';
        return (aside ? '<div class="lb-aside">' + aside + '</div>' : '') + (top ? '<div class="lb-main"><div class="lb-items">'
            + group('lb-top', 'Top product', '<a href="' + esc(top.url) + '"><img src="' + esc(top.image) + '" alt="" width="150" height="150"><strong>' + mark(top.name, query) + '</strong><span class="lb-text">' + esc(top.text) + '</span>' + price(top) + '</a>')
            + group('lb-grid', 'Products', rest.map(function (p) { return '<a href="' + esc(p.url) + '"><img src="' + esc(p.image) + '" alt="" width="84" height="84" loading="lazy"><span class="lb-name">' + mark(p.name, query) + '</span>' + price(p) + '</a>'; }).join(''))
            + '</div><a class="lb-all" href="' + esc(data.all) + '">Show all results</a></div>' : '');
    }

    function init(root) {
        var input = root.querySelector('.demo-header__search-input');
        var panel = root.querySelector('[data-search-suggest-panel]');
        if (!input || !panel) return;
        var timer;

        function open(on) {
            panel.hidden = !on;
            root.classList.toggle('is-suggest-open', on);
            input.setAttribute('aria-expanded', on ? 'true' : 'false');
        }

        function show() {
            var query = input.value;
            load(query).then(function (data) {
                if (input.value !== query || !root.contains(document.activeElement)) return;
                panel.innerHTML = data ? draw(data, query) : '';
                panel.classList.toggle('is-short', !panel.querySelector('.lb-main'));
                open(panel.innerHTML !== '');
            });
        }

        input.setAttribute('aria-controls', panel.id);
        input.setAttribute('aria-expanded', 'false');
        input.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(show, 140); });
        input.addEventListener('focus', show);

        // Up and down walk through the links; Enter opens the one in focus
        root.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !panel.hidden) { e.preventDefault(); input.focus(); open(false); return; }
            if (panel.hidden || (e.key !== 'ArrowDown' && e.key !== 'ArrowUp')) return;
            var stops = [input].concat(Array.prototype.slice.call(panel.querySelectorAll('a')));
            var next = stops[stops.indexOf(document.activeElement) + (e.key === 'ArrowDown' ? 1 : -1)];
            e.preventDefault();
            if (next) next.focus();
        });
        root.addEventListener('submit', function (e) { if (!input.value.trim()) e.preventDefault(); });
        root.addEventListener('focusout', function (e) { if (e.relatedTarget && !root.contains(e.relatedTarget)) open(false); });
        document.addEventListener('click', function (e) { if (!root.contains(e.target)) open(false); });
    }

    document.querySelectorAll('[data-search-suggest]').forEach(init);
})();
