/* CMS editor. Builds the form from window.CMS.fields, keeps CMS.data up to date as you type, and saves it as JSON.
   Field types: see App\Cms\Schema. */
(function () {
    'use strict';

    var cms = window.CMS;
    var root = document.querySelector('[data-editor]');
    var stateEl = document.querySelector('[data-state]');
    var problemEl = document.querySelector('[data-problem]');
    var saveBtn = document.querySelector('[data-save]');
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var data = cms.data;
    var dirty = false;
    var ids = 0;
    var opened = {}; // list items left open, by path, so they stay open after a redraw
    var errors = {};

    function el(tag, attrs, children) {
        var node = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (k) {
            if (k === 'text') node.textContent = attrs[k];
            else if (k.slice(0, 2) === 'on') node.addEventListener(k.slice(2), attrs[k]);
            else if (attrs[k] !== false && attrs[k] != null) node.setAttribute(k, attrs[k] === true ? '' : attrs[k]);
        });
        (children || []).forEach(function (c) { if (c) node.appendChild(c); });
        return node;
    }

    function changed() {
        dirty = true;
        stateEl.className = 'bar__state';
        stateEl.textContent = 'Not saved yet';
    }

    function headers() {
        return { Accept: 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' };
    }

    var choices = fetch(cms.choices, { headers: headers() }).then(function (r) { return r.ok ? r.json() : { links: [], products: [] }; }).catch(function () { return { links: [], products: [] }; });
    var products = {};
    choices.then(function (c) { c.products.forEach(function (p) { products[p.sku] = p; }); redraw(); });

    /* ---------- empty values ---------- */

    function blank(f) {
        if (f.type === 'list' || f.type === 'lines' || f.type === 'tags') return [];
        if (f.type === 'products') return f.single ? '' : [];
        if (f.type === 'group') return blankFields(f.fields);
        if (f.type === 'bool') return false;
        if (f.type === 'select') return Object.keys(f.options)[0];
        if (f.type === 'number') return f.blank ? null : (f.min || 0);
        return '';
    }

    function blankFields(fields) {
        var out = {};
        Object.keys(fields).forEach(function (k) { out[k] = blank(fields[k]); });
        return out;
    }

    /* ---------- fields ---------- */

    function wrap(f, path, control, opts) {
        opts = opts || {};
        var err = errors[path];
        var id = control.id || (control.id = 'f' + (++ids));
        var box = el('div', { class: 'f f--' + f.type + (err ? ' is-bad' : ''), 'data-path': path }, [
            opts.plain ? el('span', { class: 'f__label', text: f.label, id: id + '-l' }) : el('label', { for: id, text: f.label }),
            opts.before || null,
            control,
            f.help ? el('p', { class: 'f__help', text: f.help, id: id + '-h' }) : null,
            err ? el('p', { class: 'f__error', text: err, id: id + '-e' }) : null,
        ]);
        if (opts.plain) control.setAttribute('aria-labelledby', id + '-l');
        var by = [f.help && id + '-h', err && id + '-e'].filter(Boolean).join(' ');
        if (by) control.setAttribute('aria-describedby', by);
        if (err) control.setAttribute('aria-invalid', 'true');
        return box;
    }

    function input(f, obj, key, path, tag, attrs) {
        var node = el(tag, attrs);
        node.value = obj[key] == null ? '' : obj[key];
        node.addEventListener('input', function () { obj[key] = node.value; changed(); titles(node); });
        return wrap(f, path, node);
    }

    var draw = {
        text: function (f, o, k, p) { return input(f, o, k, p, 'input', { type: f.date ? 'date' : 'text', maxlength: f.max }); },
        area: function (f, o, k, p) { return input(f, o, k, p, 'textarea', { rows: 3, maxlength: f.max }); },
        number: function (f, o, k, p) { return input(f, o, k, p, 'input', { type: 'number', step: f.whole ? 1 : 0.01, min: f.min || 0, max: f.max, inputmode: f.whole ? 'numeric' : 'decimal' }); },
        bool: function (f, o, k, p) {
            var box = el('input', { type: 'checkbox' });
            box.checked = !!o[k];
            box.addEventListener('change', function () { o[k] = box.checked; changed(); });
            return el('div', { class: 'f f--bool', 'data-path': p }, [el('label', {}, [box, el('span', { text: f.label })]), f.help ? el('p', { class: 'f__help', text: f.help }) : null]);
        },
        select: function (f, o, k, p) {
            var s = el('select', {}, Object.keys(f.options).map(function (v) { return el('option', { value: v, text: f.options[v] }); }));
            s.value = o[k];
            s.addEventListener('change', function () { o[k] = s.value; changed(); titles(s); });
            return wrap(f, p, s);
        },
        lines: function (f, o, k, p) {
            var t = el('textarea', { rows: Math.max(3, (o[k] || []).length + 1) });
            t.value = (o[k] || []).join('\n');
            t.addEventListener('input', function () { o[k] = t.value.split('\n'); changed(); });
            return wrap(f, p, t);
        },
        tags: function (f, o, k, p) {
            var keys = Object.keys(f.options);
            var picked = o[k] = (o[k] || []).filter(function (v) { return keys.indexOf(v) >= 0; });
            // Ticked ones first when the list is long
            if (keys.length > 14) keys.sort(function (a, b) { return (picked.indexOf(b) >= 0) - (picked.indexOf(a) >= 0); });
            var ticks = el('div', { class: 'ticks', role: 'group' }, keys.map(function (v) {
                var c = el('input', { type: 'checkbox' });
                c.checked = picked.indexOf(v) >= 0;
                c.addEventListener('change', function () {
                    o[k] = o[k].filter(function (x) { return x !== v; }).concat(c.checked ? [v] : []); // the first one is the main category
                    changed();
                });
                return el('label', { 'data-name': f.options[v].toLowerCase() }, [c, document.createTextNode(f.options[v])]);
            }));
            var find = keys.length > 14 ? el('input', { type: 'search', placeholder: 'Find a category', 'aria-label': 'Find in ' + f.label, style: 'max-width:320px;margin-bottom:8px', oninput: function () {
                var q = find.value.trim().toLowerCase();
                Array.prototype.forEach.call(ticks.children, function (l) { l.hidden = q && l.dataset.name.indexOf(q) < 0; });
            } }) : null;
            return wrap(f, p, ticks, { plain: true, before: find });
        },
        url: function (f, o, k, p) {
            var i = el('input', { type: 'text', value: o[k] || '', placeholder: 'Type a page, category or product', autocomplete: 'off' });
            i.addEventListener('input', function () { o[k] = i.value; changed(); });
            var box = combo(i, function (q) {
                return choices.then(function (c) {
                    return c.links.filter(function (l) { return has(l.label + ' ' + l.url, q); }).slice(0, 30).map(function (l) { return { label: l.label, small: l.url, value: l.url }; });
                });
            }, function (item) { i.value = o[k] = item.value; changed(); });
            var out = wrap(f, p, i);
            out.insertBefore(box, i.nextSibling);
            box.insertBefore(i, box.firstChild);
            return out;
        },
        image: function (f, o, k, p) {
            var holder = el('div', { class: 'pic' });
            var show = function () {
                holder.textContent = '';
                holder.appendChild(el('span', { class: 'pic__img' }, [o[k] ? el('img', { src: o[k], alt: '' }) : el('span', { text: 'None' })]));
                holder.appendChild(el('button', { type: 'button', class: 'btn btn--line', text: o[k] ? 'Change' : 'Choose a picture', onclick: function () { library(function (src) { o[k] = src; changed(); show(); titles(holder); }); } }));
                if (o[k] && !f.required) holder.appendChild(el('button', { type: 'button', class: 'link link--bad', text: 'Remove', onclick: function () { o[k] = ''; changed(); show(); titles(holder); } }));
            };
            show();
            return wrap(f, p, holder, { plain: true });
        },
        products: function (f, o, k, p) {
            var holder = el('div', { role: 'group' });
            var list = function () { return f.single ? (o[k] ? [o[k]] : []) : o[k]; };
            var set = function (v) { o[k] = f.single ? (v[v.length - 1] || '') : v; changed(); show(); titles(holder); };
            var show = function () {
                holder.textContent = '';
                var rows = list();
                holder.appendChild(el('ul', { class: 'picked' }, rows.map(function (sku, i) {
                    var info = products[sku] || { name: 'Product ' + sku };
                    var swap = function (by) { return function () { var v = rows.slice(); v.splice(i + by, 0, v.splice(i, 1)[0]); set(v); }; };
                    return el('li', {}, [
                        info.image ? el('img', { src: info.image, alt: '' }) : null,
                        el('span', { text: info.name + ' (' + sku + ')' + (info.hidden ? ', hidden' : '') }),
                        f.single ? null : button('↑', 'Move ' + info.name + ' up', swap(-1), i === 0),
                        f.single ? null : button('↓', 'Move ' + info.name + ' down', swap(1), i === rows.length - 1),
                        button('✕', 'Remove ' + info.name, function () { set(rows.filter(function (x, n) { return n !== i; })); }, false, true),
                    ]);
                })));
                var find = el('input', { type: 'text', placeholder: f.single && rows.length ? 'Swap for another product' : 'Add a product by name or SKU', 'aria-label': 'Find a product', autocomplete: 'off' });
                var box = combo(find, function (q) {
                    return choices.then(function (c) {
                        return c.products.filter(function (x) { return rows.indexOf(x.sku) < 0 && has(x.name + ' ' + x.sku, q); }).slice(0, 30).map(function (x) { return { label: x.name, small: 'SKU ' + x.sku + (x.hidden ? ', hidden' : ''), image: x.image, value: x.sku }; });
                    });
                }, function (item) { set(rows.concat(item.value)); holder.querySelector('input').focus(); });
                box.insertBefore(find, box.firstChild);
                holder.appendChild(box);
            };
            show();
            return wrap(f, p, holder, { plain: true });
        },
        html: rich,
        group: function (f, o, k, p) {
            o[k] = o[k] || blankFields(f.fields);
            var box = el('fieldset', { class: 'box', 'data-path': p }, [el('legend', { text: f.label }), f.help ? el('p', { class: 'f__help', text: f.help, style: 'margin-bottom:14px' }) : null]);
            fieldsInto(box, f.fields, o[k], p);
            return box;
        },
        list: list,
    };

    function has(text, q) {
        text = text.toLowerCase();
        return q.toLowerCase().split(/\s+/).every(function (w) { return text.indexOf(w) >= 0; });
    }

    function button(sign, name, fn, off, bad) {
        return el('button', { type: 'button', class: 'item__btn' + (bad ? ' item__btn--bad' : ''), 'aria-label': name, title: name, text: sign, disabled: off, onclick: fn });
    }

    /* ---------- lists ---------- */

    function read(row, path) {
        return String(path || '').split('.').reduce(function (v, k) { return v == null ? v : v[k]; }, row);
    }

    function itemTitle(f, row) {
        var v = read(row, f.title);
        if (f.title === 'sku' && products[v]) return products[v].name;
        var def = f.fields[f.title];
        if (def && def.options && def.options[v]) v = (def.label === 'Under' ? 'Under ' : '') + def.options[v];
        return v ? String(v) : '';
    }

    function itemImage(row) {
        var k = ['image', 'tile'].filter(function (n) { return typeof row[n] === 'string' && row[n]; })[0];
        if (k) return row[k];
        return row.sku && products[row.sku] ? products[row.sku].image : null;
    }

    function list(f, o, k, p) {
        o[k] = o[k] || [];
        var box = el('fieldset', { class: 'box' + (f.compact ? ' compact' : ''), 'data-path': p });
        var again = function (focusPath) {
            var fresh = list(f, o, k, p);
            box.replaceWith(fresh);
            if (focusPath) { var t = fresh.querySelector('[data-item="' + focusPath + '"] .item__open'); if (t) t.focus(); }
        };
        var rows = o[k];
        box.appendChild(el('legend', { text: f.label + ' (' + rows.length + ')' }));
        if (f.help) box.appendChild(el('p', { class: 'f__help', text: f.help }));
        if (errors[p]) box.appendChild(el('p', { class: 'f__error', text: errors[p] }));
        var move = function (from, to) {
            // Keep the same items open after they move
            var was = rows.map(function (x, i) { return opened[p + '.' + i]; });
            rows.splice(to, 0, rows.splice(from, 1)[0]);
            was.splice(to, 0, was.splice(from, 1)[0]);
            was.forEach(function (v, i) { opened[p + '.' + i] = v; });
            clearErrors(p);
            changed();
            again(p + '.' + to);
        };
        box.appendChild(el('ul', { class: 'items' }, rows.map(function (row, i) {
            var at = p + '.' + i;
            var bad = Object.keys(errors).some(function (e) { return e.indexOf(at + '.') === 0; });
            if (bad) opened[at] = true;
            var name = itemTitle(f, row) || f.one + ' ' + (i + 1);
            var img = itemImage(row);
            var body = el('div', { class: 'item__body', hidden: !opened[at] });
            var filled = false;
            var fill = function () { if (!filled) { filled = true; fieldsInto(body, f.fields, row, at); } };
            if (opened[at]) fill();
            var open = el('button', { type: 'button', class: 'item__open', 'aria-expanded': opened[at] ? 'true' : 'false', onclick: function () {
                opened[at] = !opened[at];
                fill();
                body.hidden = !opened[at];
                open.setAttribute('aria-expanded', opened[at] ? 'true' : 'false');
                item.classList.toggle('is-open', opened[at]);
            } }, [img ? el('img', { src: img, alt: '', loading: 'lazy' }) : null, el('span', { text: name })]);
            var item = el('li', { class: 'item' + (opened[at] ? ' is-open' : '') + (bad ? ' is-bad' : ''), 'data-item': at }, [
                el('div', { class: 'item__head' }, [
                    open,
                    button('↑', 'Move ' + name + ' up', function () { move(i, i - 1); }, i === 0),
                    button('↓', 'Move ' + name + ' down', function () { move(i, i + 1); }, i === rows.length - 1),
                    button('✕', 'Remove ' + name, function () {
                        if (!confirm('Remove ' + name + '?')) return;
                        rows.splice(i, 1);
                        for (var n = i; n <= rows.length; n++) opened[p + '.' + n] = opened[p + '.' + (n + 1)];
                        clearErrors(p);
                        changed();
                        again();
                    }, rows.length <= (f.min || 0), true),
                ]),
                body,
            ]);
            item._title = function () { open.querySelector('span').textContent = itemTitle(f, row) || f.one + ' ' + (i + 1); };
            return item;
        })));
        if (!f.max || rows.length < f.max) {
            box.appendChild(el('button', { type: 'button', class: 'btn btn--line list-add', text: 'Add ' + (/^[aeiou]/i.test(f.one) ? 'an ' : 'a ') + f.one.charAt(0).toLowerCase() + f.one.slice(1), onclick: function () {
                rows.push(blankFields(f.fields));
                opened[p + '.' + (rows.length - 1)] = true;
                changed();
                again(p + '.' + (rows.length - 1));
            } }));
        }
        return box;
    }

    function clearErrors(prefix) {
        Object.keys(errors).forEach(function (e) { if (e.indexOf(prefix) === 0) delete errors[e]; });
    }

    /** Keeps the heading of every list item around a field in step with it */
    function titles(node) {
        for (var n = node.closest('.item'); n; n = n.parentNode.closest('.item')) n._title();
    }

    /* ---------- pick from a list as you type ---------- */

    function combo(inputEl, search, pick) {
        var ul = el('ul', { class: 'combo__list', role: 'listbox', id: 'c' + (++ids), hidden: true });
        var items = [], at = -1, turn = 0;
        var close = function () { ul.hidden = true; inputEl.setAttribute('aria-expanded', 'false'); at = -1; };
        var mark = function (n) {
            at = n;
            Array.prototype.forEach.call(ul.children, function (li, i) { li.setAttribute('aria-selected', i === n ? 'true' : 'false'); if (i === n) { li.scrollIntoView({ block: 'nearest' }); inputEl.setAttribute('aria-activedescendant', li.id); } });
        };
        var choose = function (item) { close(); pick(item); };
        var open = function () {
            var q = inputEl.value.trim(), mine = ++turn;
            if (q.charAt(0) === '/') q = '';
            search(q).then(function (found) {
                if (mine !== turn || document.activeElement !== inputEl) return;
                items = found;
                ul.textContent = '';
                found.forEach(function (item) {
                    ul.appendChild(el('li', { role: 'option', id: 'o' + (++ids), 'aria-selected': 'false', onmousedown: function (e) { e.preventDefault(); choose(item); } }, [
                        item.image ? el('img', { src: item.image, alt: '', loading: 'lazy' }) : null,
                        el('span', {}, [document.createTextNode(item.label), el('small', { text: item.small })]),
                    ]));
                });
                ul.hidden = !found.length;
                at = -1;
                inputEl.setAttribute('aria-expanded', found.length ? 'true' : 'false');
            });
        };
        inputEl.setAttribute('role', 'combobox');
        inputEl.setAttribute('aria-controls', ul.id);
        inputEl.setAttribute('aria-expanded', 'false');
        inputEl.setAttribute('aria-autocomplete', 'list');
        inputEl.addEventListener('focus', open);
        inputEl.addEventListener('input', open);
        inputEl.addEventListener('blur', close);
        inputEl.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') return close();
            if (ul.hidden) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); mark(Math.min(items.length - 1, at + 1)); }
            if (e.key === 'ArrowUp') { e.preventDefault(); mark(Math.max(0, at - 1)); }
            if (e.key === 'Enter' && at >= 0) { e.preventDefault(); choose(items[at]); }
        });
        return el('div', { class: 'combo' }, [ul]);
    }

    /* ---------- formatted text ---------- */

    function rich(f, o, k, p) {
        var text = el('div', { class: 'rich__text', contenteditable: 'true', role: 'textbox', 'aria-multiline': 'true' });
        text.innerHTML = o[k] || '';
        var code = el('textarea', { class: 'rich__text', hidden: true, 'aria-label': f.label + ', HTML', spellcheck: 'false' });
        var keep = function () { o[k] = text.innerHTML.replace(/<br>$/, ''); changed(); };
        text.addEventListener('input', keep);
        text.addEventListener('paste', function (e) { // plain text only: no styles from Word or other sites
            e.preventDefault();
            document.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain'));
        });
        text.addEventListener('click', function (e) { if (e.target.closest('a')) e.preventDefault(); });
        code.addEventListener('input', function () { o[k] = code.value; changed(); });
        var run = function (cmd, value) { return function () { text.focus(); document.execCommand(cmd, false, value); keep(); }; };
        var tool = function (label, fn) { return el('button', { type: 'button', text: label, onmousedown: function (e) { e.preventDefault(); }, onclick: fn }); };
        var html = tool('HTML', function () {
            var on = code.hidden;
            if (on) code.value = o[k] || ''; else text.innerHTML = o[k] || '';
            code.hidden = !on;
            text.hidden = on;
            html.setAttribute('aria-pressed', on);
        });
        var bar = el('div', { class: 'rich__bar', role: 'toolbar', 'aria-label': 'Formatting' }, [
            tool('Text', run('formatBlock', 'p')), tool('Heading', run('formatBlock', 'h2')), tool('Small heading', run('formatBlock', 'h3')),
            tool('Bold', run('bold')), tool('Bullets', run('insertUnorderedList')), tool('Numbers', run('insertOrderedList')),
            tool('Link', function () {
                var sel = window.getSelection();
                if (!sel.rangeCount || sel.isCollapsed || !text.contains(sel.anchorNode)) return alert('Select the words to link first.');
                var range = sel.getRangeAt(0).cloneRange();
                pickLink(function (url) { text.focus(); sel.removeAllRanges(); sel.addRange(range); run('createLink', url)(); });
            }),
            tool('Remove link', run('unlink')),
            tool('Picture', function () {
                var sel = window.getSelection(), range = sel.rangeCount && text.contains(sel.anchorNode) ? sel.getRangeAt(0).cloneRange() : null;
                library(function (src) { text.focus(); if (range) { sel.removeAllRanges(); sel.addRange(range); } run('insertImage', src)(); });
            }),
            html,
        ]);
        var box = wrap(f, p, text, { plain: true, before: bar });
        box.insertBefore(code, text.nextSibling);
        if (f.tall) box.classList.add('rich--tall');
        return box;
    }

    /* ---------- dialogs ---------- */

    function dialog(label, children) {
        var d = el('dialog', { class: 'lib', 'aria-label': label }, children);
        d.addEventListener('close', function () { d.remove(); });
        d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
        document.body.appendChild(d);
        d.showModal();
        return d;
    }

    function pickLink(done) {
        var i = el('input', { type: 'text', placeholder: 'Type a page, category or product', 'aria-label': 'Where the link goes', autocomplete: 'off' });
        var box = combo(i, function (q) {
            return choices.then(function (c) { return c.links.filter(function (l) { return has(l.label + ' ' + l.url, q); }).slice(0, 30).map(function (l) { return { label: l.label, small: l.url, value: l.url }; }); });
        }, function (item) { i.value = item.value; });
        box.insertBefore(i, box.firstChild);
        box.style.flex = '1 1 300px';
        var d = dialog('Add a link', [el('form', { class: 'lib__head', style: 'min-height:380px;align-content:flex-start', onsubmit: function (e) { e.preventDefault(); if (i.value.trim()) { d.close(); done(i.value.trim()); } } }, [box, el('button', { type: 'submit', class: 'btn', text: 'Add link' }), el('button', { type: 'button', class: 'btn btn--line', text: 'Cancel', onclick: function () { d.close(); } })])]);
        i.focus();
    }

    var pictures = null;

    function library(done) {
        var grid = el('ul', { class: 'pics' });
        var note = el('p', { class: 'note', role: 'status', style: 'margin:16px 16px 0', text: 'Loading pictures…' });
        var find = el('input', { type: 'search', placeholder: 'Search pictures by name', 'aria-label': 'Search pictures by name' });
        var file = el('input', { type: 'file', accept: 'image/jpeg,image/png,image/webp,image/gif', hidden: true });
        var up = el('button', { type: 'button', class: 'btn', text: 'Upload a picture', onclick: function () { file.click(); } });
        var d = dialog('Choose a picture', [el('div', { class: 'lib__head' }, [find, up, file, el('button', { type: 'button', class: 'btn btn--line', text: 'Cancel', onclick: function () { d.close(); } })]), note, grid]);
        var use = function (src) { d.close(); done(src); };
        var say = function (text) { note.hidden = !text; note.textContent = text || ''; };
        var show = function () {
            var q = find.value.trim();
            var found = pictures.filter(function (x) { return !q || has(x.name + ' ' + x.src, q); });
            grid.textContent = '';
            found.slice(0, 200).forEach(function (x) {
                grid.appendChild(el('li', {}, [el('button', { type: 'button', onclick: function () { use(x.src); } }, [el('img', { src: x.src, alt: '', loading: 'lazy' }), el('span', { text: x.name })])]));
            });
            say(found.length ? '' : 'No pictures match that.');
        };
        find.addEventListener('input', function () { if (pictures) show(); });
        (pictures ? Promise.resolve() : fetch(cms.pictures, { headers: headers() }).then(function (r) { if (!r.ok) throw 0; return r.json(); }).then(function (list) { pictures = list; }))
            .then(show).catch(function () { say('The pictures could not be loaded. Close this and try again.'); });
        file.addEventListener('change', function () {
            if (!file.files[0]) return;
            var body = new FormData();
            body.append('picture', file.files[0]);
            up.disabled = true;
            say('Uploading…');
            fetch(cms.upload, { method: 'POST', headers: headers(), body: body }).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (j) {
                    if (!r.ok) throw new Error((j.errors && j.errors.picture && j.errors.picture[0]) || (r.status === 413 ? 'That picture is too large for this server.' : j.message) || 'The picture could not be uploaded.');
                    pictures = null;
                    use(j.src);
                });
            }).catch(function (e) { up.disabled = false; file.value = ''; say(e.message || 'The picture could not be uploaded. Check your connection.'); });
        });
    }

    /* ---------- page ---------- */

    function fieldsInto(box, fields, obj, path) {
        Object.keys(fields).forEach(function (k) {
            if (obj[k] === undefined) obj[k] = blank(fields[k]);
            box.appendChild(draw[fields[k].type](fields[k], obj, k, path ? path + '.' + k : k));
        });
    }

    function redraw() {
        root.textContent = '';
        fieldsInto(root, cms.fields, data, '');
    }

    function save() {
        if (saveBtn.disabled) return;
        saveBtn.disabled = true;
        stateEl.className = 'bar__state';
        stateEl.textContent = 'Saving…';
        problemEl.hidden = true;
        var sent = JSON.stringify({ data: data, rev: cms.rev });
        fetch(cms.save, { method: 'POST', headers: Object.assign({ 'Content-Type': 'application/json', 'X-HTTP-Method-Override': 'PUT' }, headers()), body: sent }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (j) {
                if (r.ok) {
                    var typedSince = JSON.stringify({ data: data, rev: cms.rev }) !== sent;
                    cms.rev = j.rev;
                    errors = {};
                    document.querySelector('[data-preview]').href = j.preview;
                    document.querySelector('[data-doc-title]').textContent = j.title;
                    var undo = document.querySelector('[data-undo]'), reset = document.querySelector('[data-reset]');
                    if (undo) undo.hidden = !j.undo;
                    if (reset) reset.hidden = false;
                    if (typedSince) return changed();
                    data = j.data;
                    dirty = false;
                    redraw();
                    stateEl.className = 'bar__state is-ok';
                    stateEl.textContent = j.message;
                    return;
                }
                errors = j.errors && !Array.isArray(j.errors) ? j.errors : {};
                changed();
                problemEl.textContent = r.status === 419 ? 'This page has been open too long. Copy anything you need, then reload it.' : (j.message || 'This could not be saved. Please try again.');
                problemEl.hidden = false;
                redraw();
                var first = root.querySelector('.f__error');
                (first ? first.closest('[data-path]') : problemEl).scrollIntoView({ block: 'center' });
            });
        }).catch(function () {
            changed();
            problemEl.textContent = 'This could not be saved. Check your connection and try again.';
            problemEl.hidden = false;
        }).finally(function () { saveBtn.disabled = false; });
    }

    saveBtn.addEventListener('click', save);
    root.addEventListener('submit', function (e) { e.preventDefault(); save(); });
    document.addEventListener('keydown', function (e) { if ((e.metaKey || e.ctrlKey) && e.key === 's') { e.preventDefault(); save(); } });
    window.addEventListener('beforeunload', function (e) { if (dirty) e.preventDefault(); });
    document.querySelectorAll('.foot form').forEach(function (f) { f.addEventListener('submit', function (e) { if (!e.defaultPrevented) dirty = false; }); });
    redraw();
})();
