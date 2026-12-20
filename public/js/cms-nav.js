/* Every CMS screen: the phone menu, "are you sure" prompts and the search in the top bar. */
(function () {
    'use strict';

    const menu = document.querySelector('[data-side-toggle]');
    const side = document.getElementById('side');
    const sidebarSwitch = document.querySelector('.side-switch');
    const navigation = side.querySelector('[data-navigation]');
    const filter = side.querySelector('input[type=search]');
    const matches = side.querySelector('[data-matches]');
    const shortcuts = side.querySelector('[data-pinned]');
    const rows = new Map(Array.from(navigation.querySelectorAll('[data-key]'), row => [row.dataset.key, row]));

    function readPreference(key, fallback) {
        try { return JSON.parse(localStorage.getItem('cms.sidebar.' + key)) ?? fallback; }
        catch { return fallback; }
    }
    function remember(key, value) {
        try { localStorage.setItem('cms.sidebar.' + key, JSON.stringify(value)); }
        catch { /* The current page still works without storage. */ }
    }
    function setCompact(compact) {
        document.body.classList.toggle('compact-nav', compact);
        sidebarSwitch.setAttribute('aria-expanded', String(!compact));
        sidebarSwitch.title = compact ? 'Show sidebar' : 'Hide sidebar';
    }
    setCompact(readPreference('compact', false));
    sidebarSwitch.addEventListener('click', function () {
        const compact = !document.body.classList.contains('compact-nav');
        setCompact(compact);
        remember('compact', compact);
    });

    const stored = readPreference('pins', []);
    const pins = new Set(Array.isArray(stored) ? stored.filter(key => rows.has(key) && key !== 'dashboard') : []);
    function drawPins() {
        const target = shortcuts.querySelector('div');
        target.replaceChildren();
        shortcuts.hidden = !pins.size;
        for (const key of pins) target.append(rows.get(key).cloneNode(true));
        side.querySelectorAll('.side-pin').forEach(button => {
            const active = pins.has(button.closest('[data-key]').dataset.key);
            button.setAttribute('aria-pressed', String(active));
            button.title = active ? 'Remove from pinned' : 'Pin to shortcuts';
        });
    }
    drawPins();
    side.addEventListener('click', function (event) {
        const button = event.target.closest('.side-pin');
        if (!button) return;
        const key = button.closest('[data-key]').dataset.key;
        const fromShortcuts = shortcuts.contains(button);
        if (!pins.delete(key)) {
            pins.add(key);
            shortcuts.open = true;
        }
        remember('pins', [...pins]);
        drawPins();
        if (fromShortcuts) (shortcuts.querySelector('button') || filter).focus();
    });

    function filterMenu() {
        const query = filter.value.trim().toLowerCase();
        matches.replaceChildren();
        navigation.hidden = !!query;
        matches.hidden = !query;
        side.scrollTop = 0;
        if (!query) return;
        for (const row of rows.values()) {
            const group = row.closest('details')?.dataset.group || '';
            const text = (group + ' ' + row.textContent + ' ' + row.dataset.key).toLowerCase();
            if (query.split(/\s+/).every(word => text.includes(word))) matches.append(row.cloneNode(true));
        }
        if (!matches.children.length) matches.textContent = 'No matching menu items';
    }
    filter.addEventListener('input', filterMenu);
    filter.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && filter.value) {
            event.preventDefault();
            event.stopPropagation();
            filter.value = '';
            filterMenu();
        }
        if (!matches.hidden && event.key === 'Enter') matches.querySelector('a')?.click();
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            (matches.hidden ? navigation : matches).querySelector('a')?.focus();
        }
    });

    side.querySelectorAll('details[data-group]').forEach(function (group) {
        const key = 'cms.section.' + group.dataset.group;
        try {
            const saved = localStorage.getItem(key);
            if (saved !== null && !group.querySelector('[aria-current]')) group.open = saved === 'open';
        } catch { /* Keep the default layout when storage is unavailable. */ }
        group.addEventListener('toggle', function () {
            try { localStorage.setItem(key, group.open ? 'open' : 'closed'); } catch {}
        });
    });
    menu.addEventListener('click', function () {
        const open = document.body.classList.toggle('side-open');
        menu.setAttribute('aria-expanded', open);
        if (open && filter.value) return filter.focus();
        if (open) {
            const active = side.querySelector('[aria-current]');
            if (active?.closest('details')) active.closest('details').open = true;
            (active || side.querySelector('a')).focus();
        }
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && document.body.classList.contains('side-open')) {
            menu.click();
            menu.focus();
        }
    });
    side.addEventListener('click', function (event) {
        if (event.target.closest('a') && document.body.classList.contains('side-open')) menu.click();
    });
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) { if (! confirm(f.dataset.confirm)) e.preventDefault(); });
    });
    var current = document.querySelector('.side [aria-current]');
    if (current) current.scrollIntoView({ block: 'nearest' });

    var box = document.querySelector('[data-find-all]'), input = box.querySelector('input'), list = box.querySelector('ul');
    var all = null, shown = [], at = -1;

    function load() {
        all = all || fetch(box.dataset.findAll, { headers: { Accept: 'application/json' } }).then(function (r) { if (! r.ok) throw 0; return r.json(); }).catch(function () { all = null; return []; });
        return all;
    }

    function score(item, words) {
        var name = item.label.toLowerCase(), rest = (item.small + ' ' + item.words).toLowerCase(), total = 0;
        for (var i = 0; i < words.length; i++) {
            var n = name.indexOf(words[i]);
            if (n === 0) total += 5;
            else if (n > 0) total += /[\s:(]/.test(name[n - 1]) ? 4 : 2;
            else if (rest.indexOf(words[i]) >= 0) total += 1;
            else return 0;
        }
        return total + (item.image || /^Category/.test(item.small) ? 0 : .5); // pages and settings before products
    }

    function mark(n) {
        at = n;
        Array.prototype.forEach.call(list.children, function (li, i) {
            li.setAttribute('aria-selected', i === n);
            if (i === n) { input.setAttribute('aria-activedescendant', li.id); li.scrollIntoView({ block: 'nearest' }); }
        });
    }

    function close() { list.hidden = true; input.setAttribute('aria-expanded', 'false'); input.removeAttribute('aria-activedescendant'); at = -1; }

    function draw() {
        var q = input.value.trim().toLowerCase();
        if (! q) return close();
        load().then(function (items) {
            if (input.value.trim().toLowerCase() !== q) return;
            var words = q.split(/\s+/);
            shown = items.map(function (x, i) { return { x: x, s: score(x, words), i: i }; }).filter(function (r) { return r.s; })
                .sort(function (a, b) { return b.s - a.s || a.i - b.i; }).slice(0, 12).map(function (r) { return r.x; });
            list.textContent = '';
            shown.forEach(function (x, i) {
                var li = document.createElement('li'), a = document.createElement('a'), small = document.createElement('small');
                li.id = 'find-' + i;
                li.setAttribute('role', 'option');
                a.href = x.url;
                a.tabIndex = -1;
                if (x.image) { var img = new Image(34, 34); img.src = x.image; img.alt = ''; a.appendChild(img); }
                var text = document.createElement('span');
                text.textContent = x.label;
                small.textContent = x.small;
                text.appendChild(small);
                a.appendChild(text);
                li.appendChild(a);
                list.appendChild(li);
            });
            if (! shown.length) { var none = document.createElement('li'); none.className = 'is-none'; none.textContent = 'Nothing matches. Try another word.'; list.appendChild(none); }
            list.hidden = false;
            input.setAttribute('aria-expanded', 'true');
            if (shown.length) mark(0);
        });
    }

    input.addEventListener('focus', function () { load(); draw(); });
    input.addEventListener('input', draw);
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { close(); input.blur(); }
        if (list.hidden || ! shown.length) return;
        if (e.key === 'ArrowDown') { e.preventDefault(); mark(Math.min(shown.length - 1, at + 1)); }
        if (e.key === 'ArrowUp') { e.preventDefault(); mark(Math.max(0, at - 1)); }
        if (e.key === 'Enter' && at >= 0) { e.preventDefault(); var url = shown[at].url; close(); input.value = ''; input.blur(); location.href = url; }
    });
    list.addEventListener('mousedown', function (e) { e.preventDefault(); });
    list.addEventListener('click', function (e) { if (e.target.closest('a')) { close(); input.value = ''; input.blur(); } });
    input.addEventListener('blur', close);
    document.addEventListener('keydown', function (e) {
        var typing = e.target.closest('input, textarea, select, [contenteditable=true], dialog');
        if ((e.key === '/' && ! typing && ! e.metaKey && ! e.ctrlKey) || (e.key === 'k' && (e.metaKey || e.ctrlKey))) { e.preventDefault(); input.focus(); input.select(); }
    });
})();
