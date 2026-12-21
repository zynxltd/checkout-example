/* Wishlist hearts. The list is a cookie of SKUs, newest first: "511603.PA021". /wishlist reads it on the server. */
(function () {
    'use strict';

    var NAME = 'yg_wishlist', MAX = 100;
    var page = document.currentScript ? document.currentScript.dataset.page : '/wishlist';
    var toast = null, timer;

    function read() {
        var m = document.cookie.match(new RegExp('(?:^|; )' + NAME + '=([^;]*)'));
        return m && m[1] ? m[1].split('.').filter(function (s) { return /^[A-Za-z0-9]+$/.test(s); }) : [];
    }

    function write(list) {
        document.cookie = NAME + '=' + list.slice(0, MAX).join('.') + '; path=/; max-age=' + (list.length ? 31536000 : 0) + '; samesite=lax';
    }

    function show() {
        var list = read();
        document.querySelectorAll('[data-wish]').forEach(function (b) {
            var on = list.indexOf(b.dataset.wish) >= 0, text = b.querySelector('[data-wish-text]');
            b.setAttribute('aria-pressed', on);
            if (text) text.textContent = on ? 'Saved to wishlist' : 'Save to wishlist';
        });
        document.querySelectorAll('[data-wish-count]').forEach(function (n) { n.textContent = list.length || ''; });
        document.querySelectorAll('[data-wish-link]').forEach(function (a) { a.hidden = ! list.length; });
        var box = document.querySelector('[data-wishlist]');
        if (box) {
            box.querySelectorAll('[data-cl-card]').forEach(function (c) { c.hidden = list.indexOf(c.dataset.sku) < 0; });
            var any = !! box.querySelector('[data-cl-card]:not([hidden])');
            box.querySelector('[data-wishlist-empty]').hidden = any;
            box.querySelector('[data-wishlist-note]').hidden = ! any;
        }
    }

    function say(words, label, action) {
        if (! toast) {
            toast = document.createElement('div');
            toast.className = 'wish-toast';
            toast.setAttribute('role', 'status');
            document.body.appendChild(toast);
        }
        toast.textContent = words + ' ';
        var link = document.createElement(typeof action === 'string' ? 'a' : 'button');
        link.textContent = label;
        if (typeof action === 'string') link.href = action;
        else { link.type = 'button'; link.addEventListener('click', function () { toast.hidden = true; action(); }); }
        toast.appendChild(link);
        toast.hidden = false;
        clearTimeout(timer);
        timer = setTimeout(function () { toast.hidden = true; }, 5000);
    }

    document.addEventListener('click', function (e) {
        var b = e.target.closest('[data-wish]');
        if (! b) return;
        e.preventDefault();
        var sku = b.dataset.wish, before = read(), on = before.indexOf(sku) < 0;
        write(on ? [sku].concat(before) : before.filter(function (s) { return s !== sku; }));
        show();
        if (on && read().indexOf(sku) < 0) return say('Your browser is blocking cookies, so this could not be saved.', 'OK', function () {});
        if (on) say('Saved to your wishlist.', 'View wishlist', page);
        else say('Removed from your wishlist.', 'Undo', function () { write(before); show(); });
    });

    // Cards can be added later, and the Back button can show an old copy of the page
    document.addEventListener('yg-plant-finder:updated', show);
    window.addEventListener('pageshow', show);
    show();
})();
