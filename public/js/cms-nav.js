/* Every CMS screen: the phone menu, "are you sure" prompts and the search in the top bar. */
(function () {
    'use strict';

    document.querySelector('[data-side-toggle]').addEventListener('click', function () {
        this.setAttribute('aria-expanded', document.body.classList.toggle('side-open'));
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
