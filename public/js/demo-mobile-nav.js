(function () {
    var root = document.getElementById('demo-mobile-nav');
    var openBtn = document.getElementById('demo-mobile-nav-open');
    var closeBtn = document.getElementById('demo-mobile-nav-close');
    var overlay = document.getElementById('demo-mobile-nav-overlay');

    if (!root || !openBtn) return;

    var isCurrys = root.classList.contains('demo-mobile-nav--currys');
    var views = isCurrys ? Array.prototype.slice.call(root.querySelectorAll('[data-nav-view]')) : [];
    var navStack = ['root'];

    function getView(id) {
        return root.querySelector('[data-nav-view="' + id + '"]');
    }

    function showView(id) {
        if (!isCurrys) return;
        views.forEach(function (view) {
            var on = view.getAttribute('data-nav-view') === id;
            view.classList.toggle('is-active', on);
            view.hidden = !on;
        });
    }

    function resetNavStack() {
        if (!isCurrys) return;
        navStack = ['root'];
        showView('root');
    }

    function openSubView(id) {
        if (!isCurrys || !getView(id)) return;
        navStack.push(id);
        showView(id);
        var next = getView(id);
        next.querySelector('.demo-mobile-nav__scroll').scrollTop = 0;
        next.querySelector('[data-nav-back]').focus({ preventScroll: true });
    }

    function navBack() {
        if (!isCurrys || navStack.length <= 1) return;
        var previous = navStack.pop();
        showView(navStack[navStack.length - 1]);
        var opener = root.querySelector('[data-nav-open="' + previous + '"]');
        if (opener) opener.focus({ preventScroll: true });
    }

    function openMenu() {
        resetNavStack();
        if (isCurrys) getView('root').querySelector('.demo-mobile-nav__scroll').scrollTop = 0;
        root.hidden = false;
        void root.offsetWidth;
        root.classList.add('is-open');
        document.body.classList.add('demo-mobile-nav-open');
        openBtn.setAttribute('aria-expanded', 'true');
        if (closeBtn) closeBtn.focus();
    }

    // Other buttons on the page that open the menu (e.g. "Shop all categories").
    // Focus goes back to them on close, so the page doesn't jump to the header.
    var returnFocusTo = openBtn;

    document.querySelectorAll('[data-mobile-nav-trigger]').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            returnFocusTo = trigger;
            openMenu();
        });
    });

    function closeMenu() {
        root.classList.remove('is-open');
        document.body.classList.remove('demo-mobile-nav-open');
        openBtn.setAttribute('aria-expanded', 'false');
        window.setTimeout(function () {
            if (!root.classList.contains('is-open')) {
                root.hidden = true;
                resetNavStack();
            }
        }, 220);
        returnFocusTo.focus({ preventScroll: true });
        returnFocusTo = openBtn;
    }

    function toggleMenu() {
        if (root.classList.contains('is-open')) {
            closeMenu();
        } else {
            openMenu();
        }
    }

    openBtn.addEventListener('click', toggleMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);

    root.addEventListener('click', function (event) {
        if (isCurrys) {
            if (event.target.closest('[data-nav-close]')) return closeMenu();
            var openTrigger = event.target.closest('[data-nav-open]');
            if (openTrigger) {
                event.preventDefault();
                openSubView(openTrigger.getAttribute('data-nav-open'));
                return;
            }

            var backTrigger = event.target.closest('[data-nav-back]');
            if (backTrigger) {
                event.preventDefault();
                navBack();
                return;
            }

            var link = event.target.closest('a[href]');
            if (link) closeMenu();
            return;
        }

        var legacyLink = event.target.closest('a');
        if (legacyLink) closeMenu();
    });

    document.addEventListener('keydown', function (event) {
        if (!root.classList.contains('is-open')) return;

        if (event.key === 'Tab' && isCurrys) {
            var controls = Array.from(root.querySelectorAll('.is-active :is(button, a[href], summary)'))
                .filter(function (el) { return el.getClientRects().length && !el.disabled; });
            var first = controls[0], last = controls[controls.length - 1];
            if (first && document.activeElement === (event.shiftKey ? first : last)) {
                event.preventDefault();
                (event.shiftKey ? last : first).focus();
            }
        }
        if (event.key === 'Escape') {
            if (isCurrys && navStack.length > 1) {
                navBack();
            } else {
                closeMenu();
            }
        }
    });

    window.addEventListener('resize', function () {
        if (window.matchMedia('(min-width: 992px)').matches && root.classList.contains('is-open')) {
            closeMenu();
        }
    });

    if (isCurrys) {
        resetNavStack();
    }
})();
