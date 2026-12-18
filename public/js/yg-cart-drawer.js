(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    function post(url, body) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(body || {}),
        });
    }

    function del(url, body) {
        return fetch(url, {
            method: 'DELETE',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(body || {}),
        });
    }

    // Icon buttons (drawer recommendations) keep their SVGs and only swap the hidden label
    function setRecoLabel(btn, text) {
        const label = btn.querySelector('.yg-reco-card__add-label');
        if (label) {
            label.textContent = text;
            const name = btn.dataset.recoName || '';
            btn.setAttribute('aria-label', name ? `${text === 'Added' ? 'Added to basket' : 'Add to basket'}: ${name}` : text);
        } else {
            btn.textContent = text;
        }
    }

    function markRecoAdded(btn) {
        setRecoLabel(btn, 'Added');
        btn.classList.add('is-added');
        btn.disabled = true;
        btn.setAttribute('aria-disabled', 'true');
    }

    function unmarkRecoAdded(btn) {
        setRecoLabel(btn, 'Add');
        btn.classList.remove('is-added');
        btn.disabled = false;
        btn.removeAttribute('aria-disabled');
    }

    const Drawer = {
        mount: null,
        activeExtend: null,
        extendCloseTimer: null,
        recoStorageKey: 'yg_demo_hide_recommendations',
        returningNoteStorageKey: 'yg_demo_dismiss_returning_note',
        visitSeenStorageKey: 'yg_demo_last_visit_at',
        returnVisitStorageKey: 'yg_demo_return_visit',
        returnVisitGapMs: 30 * 60 * 1000,

        ensureMount() {
            let mount = document.getElementById('yg-drawer-mount');
            const drawer = document.getElementById('yg-cart-drawer');

            if (!mount && drawer?.parentNode) {
                mount = document.createElement('div');
                mount.id = 'yg-drawer-mount';
                drawer.parentNode.insertBefore(mount, drawer);
                mount.appendChild(drawer);
            }

            return mount || null;
        },

        init() {
            this.mount = this.ensureMount();
            this.noteReturnVisit();
            this.bindGlobal();
            this.bindDrawerWidth();
            this.bindDrawerTestVariant();
            this.bindClubBannerStyle();
            this.bindVisualViewport();
            if (this.mount) {
                this.wireDrawer(this.mount);
            }
            this.initMiniBasket();
            /* Full basket page already shows the cart — keep drawer closed */
            if (this.isBasketPage()) {
                this.close();
            }
        },

        isBasketPage() {
            return document.body.classList.contains('demo-basket-page')
                || /^\/basket\/?$/.test(window.location.pathname || '');
        },

        noteReturnVisit() {
            try {
                const now = Date.now();
                const last = Number(window.localStorage.getItem(this.visitSeenStorageKey) || 0);
                if (window.sessionStorage.getItem(this.returnVisitStorageKey) === null) {
                    const returning = last > 0 && (now - last) > this.returnVisitGapMs;
                    window.sessionStorage.setItem(this.returnVisitStorageKey, returning ? '1' : '0');
                }
                window.localStorage.setItem(this.visitSeenStorageKey, String(now));
            } catch (e) {
                // ignore
            }
        },

        isReturnVisit() {
            try {
                return window.sessionStorage.getItem(this.returnVisitStorageKey) === '1';
            } catch (e) {
                return false;
            }
        },

        isRecoHidden() {
            try {
                return window.localStorage.getItem(this.recoStorageKey) === '1';
            } catch (e) {
                return false;
            }
        },

        setRecoHidden(hidden) {
            try {
                if (hidden) {
                    window.localStorage.setItem(this.recoStorageKey, '1');
                } else {
                    window.localStorage.removeItem(this.recoStorageKey);
                }
            } catch (e) {
                // ignore
            }
        },

        isReturningNoteDismissed() {
            try {
                return window.sessionStorage.getItem(this.returningNoteStorageKey) === '1';
            } catch (e) {
                return false;
            }
        },

        setReturningNoteDismissed(dismissed) {
            try {
                if (dismissed) {
                    window.sessionStorage.setItem(this.returningNoteStorageKey, '1');
                } else {
                    window.sessionStorage.removeItem(this.returningNoteStorageKey);
                }
            } catch (e) {
                // ignore
            }
        },

        /* The drawer has no voucher box, so point voucher holders to the one on the basket page. */
        showOfferNotRecognised(el) {
            const link = document.createElement('a');
            link.className = 'yg-codes__voucher-link';
            link.href = `${window.YG_DEMO_ROUTES?.basket || '/basket'}#voucherWrapper`;
            link.textContent = 'Add it on the basket page';

            el.replaceChildren('Offer code not recognised. Got a voucher? ', link);
            el.hidden = false;
        },

        removeReturningNotes() {
            document.querySelectorAll('[data-returning-note]').forEach((note) => note.remove());
        },

        applyReturningNoteState() {
            // Prototype: shown on every visit so it can be reviewed. A live build would also check isReturnVisit().
            if (this.isReturningNoteDismissed()) {
                this.removeReturningNotes();
            }
        },

        bindReturningNoteDismiss() {
            // Document-wide: the basket page shows the note outside the drawer.
            document.querySelectorAll('[data-dismiss-returning-note]').forEach((btn) => {
                btn.onclick = () => {
                    this.setReturningNoteDismissed(true);
                    this.removeReturningNotes();
                };
            });
        },

        applyRecoHiddenState() {
            const drawer = document.getElementById('yg-cart-drawer');
            if (!drawer) {
                return;
            }

            const hidden = this.isRecoHidden();
            drawer.classList.toggle('yg-drawer--no-reco', hidden);

            if (hidden) {
                const panel = document.getElementById('yg-reco-panel');
                if (panel) {
                    panel.hidden = true;
                    panel.classList.remove('is-open');
                }
                document.querySelectorAll('[data-extend-open="reco"]').forEach((tab) => {
                    tab.classList.remove('is-active');
                    tab.setAttribute('aria-expanded', 'false');
                    tab.hidden = true;
                });
                document.querySelectorAll('.yg-reco-mobile-entry').forEach((el) => {
                    el.classList.remove('is-active');
                    el.hidden = true;
                });
                this.updateRecoTabLabel(false);
                if (this.activeExtend === 'reco') {
                    this.activeExtend = null;
                }
            } else {
                document.querySelectorAll('[data-extend-open="reco"]').forEach((tab) => {
                    tab.hidden = false;
                });
                document.querySelectorAll('.yg-reco-mobile-entry').forEach((el) => {
                    el.hidden = false;
                });
            }
        },

        bindGlobal() {
            document.addEventListener('click', (e) => {
                const openBtn = e.target.closest('[data-open-drawer]');
                if (openBtn) {
                    e.preventDefault();
                    this.open(openBtn.id === 'demo-view-basket' ? 'view_basket' : 'header');
                    return;
                }

                const closeBtn = e.target.closest('[data-drawer-close]');
                if (closeBtn && document.getElementById('yg-cart-drawer')?.contains(closeBtn)) {
                    e.preventDefault();
                    if (this.activeExtend && this.isMobileDrawer()) {
                        this.closeExtend();
                        return;
                    }
                    this.close();
                    return;
                }

                const collapseBreakdown = e.target.closest('[data-breakdown-collapse]');
                if (collapseBreakdown) {
                    e.preventDefault();
                    const details = collapseBreakdown.closest('details.yg-subtotal-breakdown');
                    if (details) {
                        details.open = false;
                    }
                    return;
                }

                const atb = e.target.closest('#demo-add-to-basket, [data-add-to-basket]');
                if (atb) {
                    e.preventDefault();
                    this.handleAddToBasket(atb);
                }
            });

            document.getElementById('toggle-drawer-mode')?.addEventListener('change', async (e) => {
                window.__YG_CART_DRAWER_ENABLED = e.target.checked;
                await post(window.YG_DEMO_ROUTES.toggleDrawer, { enabled: e.target.checked });
            });

            document.querySelectorAll('[data-option]').forEach((input) => {
                input.addEventListener('change', async (e) => {
                    const res = await post(window.YG_DEMO_ROUTES.toggleOption, {
                        key: e.target.dataset.option,
                        enabled: e.target.checked,
                    });
                    const data = await res.json().catch(() => ({}));
                    const onCheckout = document.body.classList.contains('demo-checkout-page');
                    const checkoutReloadOptions = new Set(['apple_pay', 'google_pay', 'clearpay', 'klarna']);
                    const needsReload = data.reload
                        || (onCheckout && checkoutReloadOptions.has(e.target.dataset.option));
                    if (needsReload) {
                        window.location.reload();
                        return;
                    }
                    await this.refresh();
                });
            });

            document.addEventListener('keydown', (e) => {
                const drawer = document.getElementById('yg-cart-drawer');
                if (!drawer || !drawer.classList.contains('is-open')) {
                    return;
                }

                if (e.key === 'Escape') {
                    // Mobile: Escape closes an open sheet first. Otherwise close the drawer.
                    if (this.activeExtend && this.isMobileDrawer()) {
                        this.closeExtend();
                        return;
                    }
                    this.close();
                    return;
                }

                // aria-modal drawer: keep keyboard focus inside it
                if (e.key === 'Tab') {
                    const focusables = [...drawer.querySelectorAll(
                        'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                    )].filter((el) => el.offsetParent !== null || el === document.activeElement);
                    if (!focusables.length) {
                        return;
                    }
                    const first = focusables[0];
                    const last = focusables[focusables.length - 1];
                    if (!drawer.contains(document.activeElement)) {
                        e.preventDefault();
                        first.focus();
                    } else if (e.shiftKey && document.activeElement === first) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            });
        },

        bindDrawerWidth() {
            const min = 400;
            const max = 900;
            const roots = document.querySelectorAll('[data-drawer-width]');
            if (!roots.length) {
                return;
            }

            const sync = (width) => {
                roots.forEach((root) => {
                    const value = root.querySelector('[data-drawer-width-value]');
                    if (value) {
                        value.textContent = width + 'px';
                    }
                    root.querySelectorAll('[data-drawer-width-step]').forEach((btn) => {
                        const step = parseInt(btn.getAttribute('data-drawer-width-step'), 10) || 0;
                        btn.disabled = (step < 0 && width <= min) || (step > 0 && width >= max);
                    });
                });
            };

            const current = () => {
                const label = roots[0].querySelector('[data-drawer-width-value]');
                return parseInt(label?.textContent || '495', 10) || 495;
            };

            sync(current());

            roots.forEach((root) => {
                root.querySelectorAll('[data-drawer-width-step]').forEach((btn) => {
                    btn.addEventListener('click', async () => {
                        const step = parseInt(btn.getAttribute('data-drawer-width-step'), 10) || 0;
                        const width = Math.max(min, Math.min(max, current() + step));
                        sync(width);
                        document.getElementById('yg-cart-drawer')?.style.setProperty('--yg-drawer-w', width + 'px');

                        const wasOpen = document.getElementById('yg-cart-drawer')?.classList.contains('is-open');
                        const preserveExtend = this.preserveExtendOnRefresh();

                        try {
                            const res = await post(window.YG_DEMO_ROUTES.toggleOption, {
                                key: 'drawer_width',
                                width,
                            });
                            const data = await res.json().catch(() => ({}));
                            if (data.html) {
                                this.applyCartResponse(data, { preserveExtend, keepOpen: wasOpen });
                            }
                        } catch (err) {
                            console.error('[demo] drawer width failed', err);
                        }
                    });
                });
            });
        },

        bindDrawerTestVariant() {
            const buttons = document.querySelectorAll('[data-drawer-test-variant]');
            if (!buttons.length) {
                return;
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const variant = btn.getAttribute('data-drawer-test-variant') || '1';
                    buttons.forEach((el) => {
                        const active = el === btn;
                        el.classList.toggle('is-active', active);
                        el.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });

                    const wasOpen = document.getElementById('yg-cart-drawer')?.classList.contains('is-open');
                    const preserveExtend = this.preserveExtendOnRefresh();

                    try {
                        const res = await post(window.YG_DEMO_ROUTES.toggleOption, {
                            key: 'drawer_test_variant',
                            variant,
                        });
                        const data = await res.json().catch(() => ({}));
                        if (data.html) {
                            this.applyCartResponse(data, { preserveExtend, keepOpen: wasOpen });
                        }
                    } catch (err) {
                        console.error('[demo] drawer test variant failed', err);
                    }
                });
            });
        },

        bindClubBannerStyle() {
            const buttons = document.querySelectorAll('[data-club-banner-style]');
            if (!buttons.length) {
                return;
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const variant = btn.getAttribute('data-club-banner-style') || '1';
                    buttons.forEach((el) => {
                        const active = el === btn;
                        el.classList.toggle('is-active', active);
                        el.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });

                    const wasOpen = document.getElementById('yg-cart-drawer')?.classList.contains('is-open');
                    const preserveExtend = this.preserveExtendOnRefresh();

                    try {
                        const res = await post(window.YG_DEMO_ROUTES.toggleOption, {
                            key: 'drawer_club_style',
                            variant,
                        });
                        const data = await res.json().catch(() => ({}));
                        if (data.html) {
                            this.applyCartResponse(data, { preserveExtend, keepOpen: wasOpen });
                        }
                    } catch (err) {
                        console.error('[demo] club banner style failed', err);
                    }
                });
            });
        },

        drawerEnabled() {
            return window.__YG_CART_DRAWER_ENABLED !== false
                && window.__YG_CART_DRAWER_ENABLED !== 'false';
        },

        async handleAddToBasket(btn) {
            if (!this.drawerEnabled()) {
                alert('Control: would go to full basket page (vieword.csp)');
                return;
            }

            const sku = btn.getAttribute('data-pdp-sku') || '510317';
            const variant = btn.getAttribute('data-pdp-variant') || '';
            const qtyInput = document.getElementById('demo-pdp-qty');
            const liveQty = document.querySelector('[data-live-qty-input]');
            const qty = Math.max(
                1,
                parseInt(liveQty?.value || qtyInput?.textContent || '1', 10) || 1
            );

            try {
                const body = { sku, qty };
                if (variant) {
                    body.variant = variant;
                }
                const res = await post(window.YG_DEMO_ROUTES.add, body);
                const data = await res.json();

                if (!res.ok) {
                    console.error('[demo] add to basket failed', data);
                    alert(data.error || 'Could not add to basket.');
                    return;
                }

                if (this.mount && data.html) {
                    this.mount.innerHTML = data.html;
                    this.wireDrawer(this.mount);
                }

                this.updateCartBadges(data.cart);
                this.open('add_to_basket');
            } catch (err) {
                console.error('[demo] add to basket error', err);
                alert('Could not add to basket. Check the console.');
            }
        },

        open(source) {
            if (!this.drawerEnabled()) {
                alert('Control: would navigate to basket page');
                return;
            }

            /* Already on the full basket page — don't stack the mini drawer */
            if (this.isBasketPage()) {
                this.closeMiniBasket();
                return;
            }

            this.closeMiniBasket();

            const drawer = document.getElementById('yg-cart-drawer');
            if (!drawer) {
                console.error('[demo] drawer element #yg-cart-drawer not found');
                return;
            }

            if (!drawer.classList.contains('is-open')) {
                this.lastFocus = document.activeElement;
            }

            drawer.hidden = false;
            this.applyRecoHiddenState();
            this.primeRecoForDrawerOpen();

            requestAnimationFrame(() => {
                drawer.classList.add('is-open');
                document.body.classList.add('yg-drawer-open');
                this.fitToVisualViewport();
                drawer.querySelector('.yg-drawer__close')?.focus({ preventScroll: true });

                requestAnimationFrame(() => {
                    document.getElementById('yg-reco-panel')?.classList.remove('yg-extend--no-transition');
                });
            });
            console.info('[demo] drawer open', source);
        },

        bindVisualViewport() {
            if (this._vvBound) {
                return;
            }
            this._vvBound = true;
            const fit = () => this.fitToVisualViewport();
            window.visualViewport?.addEventListener('resize', fit);
            window.visualViewport?.addEventListener('scroll', fit);
            window.addEventListener('resize', fit);
        },

        fitToVisualViewport() {
            const drawer = document.getElementById('yg-cart-drawer');
            if (!drawer) {
                return;
            }

            const vv = window.visualViewport;
            const mobile = window.innerWidth < 768;
            const open = drawer.classList.contains('is-open') && !drawer.hidden;

            if (!vv || !mobile || !open) {
                drawer.style.top = '';
                drawer.style.height = '';
                drawer.style.maxHeight = '';
                return;
            }

            drawer.style.top = `${vv.offsetTop}px`;
            drawer.style.height = `${Math.round(vv.height)}px`;
            drawer.style.maxHeight = `${Math.round(vv.height)}px`;
        },

        close() {
            const drawer = document.getElementById('yg-cart-drawer');
            if (!drawer) {
                return;
            }

            const wasOpen = drawer.classList.contains('is-open');
            drawer.classList.remove('is-open');
            document.body.classList.remove('yg-drawer-open');
            this.fitToVisualViewport();
            // Closing the whole drawer is not the same as hiding recommendations
            this.closeExtend({ persist: false });

            if (wasOpen && this.lastFocus && document.contains(this.lastFocus)) {
                try {
                    this.lastFocus.focus({ preventScroll: true });
                } catch (e) {
                    // ignore
                }
            }
            this.lastFocus = null;

            setTimeout(() => {
                if (!drawer.classList.contains('is-open')) {
                    drawer.hidden = true;
                }
            }, 220);
        },

        isMobileDrawer() {
            return window.matchMedia('(max-width: 767px)').matches;
        },

        shouldDefaultRecoOpen() {
            const drawer = document.getElementById('yg-cart-drawer');

            return Boolean(
                drawer
                && !drawer.classList.contains('yg-drawer--no-reco')
                && !this.isRecoHidden()
                && document.getElementById('yg-reco-panel')
                && !this.isMobileDrawer()
            );
        },

        primeRecoForDrawerOpen() {
            const panel = document.getElementById('yg-reco-panel');
            if (!panel || !this.shouldDefaultRecoOpen()) {
                return;
            }

            if (this.extendCloseTimer) {
                clearTimeout(this.extendCloseTimer);
                this.extendCloseTimer = null;
            }

            panel.hidden = false;
            panel.classList.add('is-open', 'yg-extend--no-transition');
            this.activeExtend = 'reco';

            document.querySelectorAll('[data-extend-open="reco"]').forEach((tab) => {
                tab.classList.add('is-active');
                tab.setAttribute('aria-expanded', 'true');
            });
            this.updateRecoTabLabel(true);
        },

        openDefaultReco() {
            if (!this.shouldDefaultRecoOpen() || this.activeExtend === 'reco') {
                return;
            }

            const drawer = document.getElementById('yg-cart-drawer');
            if (drawer?.classList.contains('is-open')) {
                this.openExtend('reco');
            }
        },

        updateRecoTabLabel(isOpen) {
            document.querySelectorAll('.yg-side-tab--reco .yg-side-tab__label').forEach((el) => {
                el.textContent = isOpen ? 'Hide recommendations' : 'Recommendations';
            });
        },

        setSheetOpen(open) {
            document.getElementById('yg-cart-drawer')?.classList.toggle('yg-drawer--sheet-open', open);
        },

        closeExtend({ persist = true } = {}) {
            if (this.extendCloseTimer) {
                clearTimeout(this.extendCloseTimer);
                this.extendCloseTimer = null;
            }

            if (persist && this.activeExtend === 'reco') {
                // User explicitly hid recommendations; persist this choice.
                this.setRecoHidden(true);
            }

            document.querySelectorAll('.yg-extend.is-open').forEach((el) => {
                el.classList.remove('is-open');
            });
            document.querySelectorAll('.yg-side-tab.is-active, .yg-reco-mobile-entry.is-active').forEach((el) => {
                el.classList.remove('is-active');
                el.setAttribute('aria-expanded', 'false');
            });
            this.setSheetOpen(false);
            this.extendCloseTimer = setTimeout(() => {
                this.extendCloseTimer = null;
                document.querySelectorAll('.yg-extend').forEach((el) => {
                    if (!el.classList.contains('is-open')) {
                        el.hidden = true;
                    }
                });
            }, 220);
            if (this.activeExtend === 'reco') {
                this.updateRecoTabLabel(false);
            }
            this.activeExtend = null;

            this.applyRecoHiddenState();
        },

        restoreExtend(id) {
            const panelId = id === 'club' ? 'yg-club-panel' : 'yg-reco-panel';
            const panel = document.getElementById(panelId);

            if (!panel) {
                return;
            }

            if (this.extendCloseTimer) {
                clearTimeout(this.extendCloseTimer);
                this.extendCloseTimer = null;
            }

            this.activeExtend = id;
            panel.hidden = false;
            panel.classList.add('is-open', 'yg-extend--no-transition');

            document.querySelectorAll(`[data-extend-open="${id}"]`).forEach((tab) => {
                tab.classList.add('is-active');
                tab.setAttribute('aria-expanded', 'true');
            });

            if (this.isMobileDrawer()) {
                this.setSheetOpen(true);
            }

            requestAnimationFrame(() => {
                panel.classList.remove('yg-extend--no-transition');
            });

            if (id === 'reco') {
                this.updateRecoTabLabel(true);
            }
        },

        applyMountHtml(html, { preserveExtend = null } = {}) {
            if (!this.mount || !html) {
                return;
            }

            // Cancel a pending extend-close hide so a freshly mounted club/reco
            // panel is not immediately hidden by a stale timer from add-club.
            if (this.extendCloseTimer) {
                clearTimeout(this.extendCloseTimer);
                this.extendCloseTimer = null;
            }

            this.mount.innerHTML = html;
            this.wireDrawer(this.mount, { preserveExtend });

            if (preserveExtend) {
                this.restoreExtend(preserveExtend);
            }
        },

        applyCartResponse(data, { preserveExtend = null, keepOpen = false } = {}) {
            if (!data?.html) {
                return false;
            }

            this.applyMountHtml(data.html, { preserveExtend });
            this.updateCartBadges(data.cart);

            if (keepOpen && !this.isBasketPage()) {
                const drawer = document.getElementById('yg-cart-drawer');
                if (drawer) {
                    drawer.hidden = false;
                    drawer.classList.add('is-open');
                    document.body.classList.add('yg-drawer-open');
                    this.fitToVisualViewport();
                }
            }

            return true;
        },

        reopenExtend(id) {
            this.restoreExtend(id);
        },

        openExtend(id) {
            if (id === 'reco' && this.isMobileDrawer()) {
                return;
            }

            const panelId = id === 'club' ? 'yg-club-panel' : 'yg-reco-panel';
            const panel = document.getElementById(panelId);

            if (this.activeExtend === id && panel?.classList.contains('is-open')) {
                this.closeExtend();
                return;
            }

            this.closeExtend({ persist: false });

            if (!panel) {
                return;
            }

            if (id === 'reco') {
                // User is choosing to view recommendations again.
                this.setRecoHidden(false);
                this.applyRecoHiddenState();
            }

            document.querySelectorAll(`[data-extend-open="${id}"]`).forEach((tab) => {
                tab.classList.add('is-active');
                tab.setAttribute('aria-expanded', 'true');
            });

            panel.hidden = false;
            if (this.isMobileDrawer()) {
                this.setSheetOpen(true);
            }
            requestAnimationFrame(() => {
                panel.classList.add('is-open');
            });
            this.activeExtend = id;

            if (id === 'reco') {
                this.updateRecoTabLabel(true);
            }
        },

        updateCartBadges(cart) {
            const count = cart?.item_count;
            if (count == null) {
                return;
            }

            /* Lets page sections (e.g. the Club offer on the mobile home page) follow the basket */
            document.dispatchEvent(new CustomEvent('yg:cart-updated', { detail: cart }));

            document.querySelectorAll('#header-cart-count, #topbar-cart-count, .js-header-cart-count').forEach((el) => {
                el.textContent = count;
                if (el.classList.contains('js-header-cart-count') || el.classList.contains('demo-header__utility-count')) {
                    el.hidden = Number(count) < 1;
                }
            });

            document.querySelectorAll('[data-header-item-count]').forEach((el) => {
                el.textContent = count;
            });
            document.querySelectorAll('[data-header-item-word]').forEach((el) => {
                el.textContent = Number(count) === 1 ? 'item' : 'items';
            });

            const total = cart?.basket_total;
            if (total != null) {
                const formatted = Number(total).toFixed(2);
                document.querySelectorAll('#topbar-cart-total, [data-mini-basket-total]').forEach((el) => {
                    el.textContent = formatted;
                });
            }

            /* Club saving in pounds (USP bar, home page Club banner); back to 15% when there is nothing to save */
            if (cart.club_savings != null) {
                const save = cart.club_member || cart.club_in_cart ? 0 : Number(cart.club_savings);
                document.querySelectorAll('[data-club-saving]').forEach((el) => {
                    el.textContent = save > 0
                        ? el.dataset.clubSaved.replace('{save}', () => `£${save.toFixed(2)}`)
                        : el.dataset.clubDefault;
                    el.classList.toggle('is-saved', save > 0);
                });
            }

            const viewBasket = document.getElementById('demo-view-basket');
            if (viewBasket) {
                viewBasket.textContent = `View basket (${count})`;
            }

            this.renderMiniBasket(cart);
        },

        escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        renderMiniBasket(cart) {
            const root = document.querySelector('[data-mini-basket]');
            if (!root || !cart) {
                return;
            }

            const scroll = root.querySelector('[data-mini-basket-scroll]');
            const trigger = root.querySelector('[data-mini-basket-trigger]');
            const items = Array.isArray(cart.items) ? cart.items : [];
            const count = cart.item_count ?? 0;
            const total = Number(cart.basket_total ?? 0).toFixed(2);

            if (trigger) {
                const totalLabel = Number(cart.basket_total ?? 0).toFixed(2);
                trigger.setAttribute('aria-label', `Your basket, ${count} item(s), £${totalLabel}`);
            }

            const countLabel = root.querySelector('#yg-mini-basket-count-label');
            if (countLabel) {
                countLabel.textContent = String(count);
            }

            if (!scroll) {
                return;
            }

            if (!items.length || count < 1) {
                scroll.innerHTML = '<p class="yg-mini-basket__empty" data-mini-basket-empty>Your basket is empty</p>';
                return;
            }

            const rows = items
                .map((item) => {
                    const price = Number(item.unit_price ?? item.price ?? 0).toFixed(2);
                    const imgSrc = (() => {
                        const raw = String(item.image || '');
                        if (!raw) return '';
                        if (raw.startsWith('http') || raw.startsWith('/')) return this.escapeHtml(raw);
                        return '/' + this.escapeHtml(raw.replace(/^\//, ''));
                    })();
                    const name = this.escapeHtml(item.name || '');
                    const sku = this.escapeHtml(item.sku || '');
                    const qty = this.escapeHtml(item.qty ?? 1);
                    const href = this.escapeHtml(item.url || '/pdp');

                    return `<li class="yg-mini-basket__item" data-sku="${sku}">
                        <a class="yg-mini-basket__img-link" href="${href}" aria-label="${name}">
                            <img class="yg-mini-basket__img" src="${imgSrc}" alt="" width="56" height="56" loading="lazy">
                        </a>
                        <div class="yg-mini-basket__meta">
                            <p class="yg-mini-basket__name">
                                <a class="yg-mini-basket__name-link" href="${href}">${name}</a>
                            </p>
                            <p class="yg-mini-basket__sku">Product No. <strong>${sku}</strong></p>
                        </div>
                        <div class="yg-mini-basket__pricing">
                            <span class="yg-mini-basket__price">£${price}</span>
                            <span class="yg-mini-basket__qty">Qty ${qty}</span>
                        </div>
                    </li>`;
                })
                .join('');

            scroll.innerHTML = `<ul class="yg-mini-basket__list" data-mini-basket-list>${rows}</ul>`;
        },

        initMiniBasket() {
            const root = document.querySelector('[data-mini-basket]');
            if (!root || root.dataset.miniBasketReady === '1') {
                return;
            }
            root.dataset.miniBasketReady = '1';

            const trigger = root.querySelector('[data-mini-basket-trigger]');
            const panel = root.querySelector('[data-mini-basket-panel]');
            if (!trigger || !panel) {
                return;
            }

            let closeTimer = null;

            const isEnabled = () => document.documentElement.classList.contains('yg-mini-basket-on');

            const open = () => {
                if (!isEnabled()) {
                    return;
                }
                clearTimeout(closeTimer);
                closeTimer = null;
                root.classList.add('is-open');
                panel.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
            };

            const close = () => {
                clearTimeout(closeTimer);
                closeTimer = null;
                root.classList.remove('is-open');
                panel.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
            };

            const scheduleClose = () => {
                clearTimeout(closeTimer);
                closeTimer = setTimeout(close, 180);
            };

            root.addEventListener('mouseenter', open);
            root.addEventListener('mouseleave', scheduleClose);
            root.addEventListener('focusin', open);
            root.addEventListener('focusout', (e) => {
                if (!root.contains(e.relatedTarget)) {
                    scheduleClose();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && root.classList.contains('is-open')) {
                    close();
                    trigger.focus();
                }
            });

            document.addEventListener('yg:mini-basket-toggle', (e) => {
                if (!e.detail?.enabled) {
                    close();
                }
            });

            // Keep preview open when interacting with scroll area
            panel.addEventListener('wheel', (e) => e.stopPropagation(), { passive: true });

            this._closeMiniBasket = close;
        },

        closeMiniBasket() {
            if (typeof this._closeMiniBasket === 'function') {
                this._closeMiniBasket();
                return;
            }
            const root = document.querySelector('[data-mini-basket]');
            if (!root) return;
            const trigger = root.querySelector('[data-mini-basket-trigger]');
            const panel = root.querySelector('[data-mini-basket-panel]');
            root.classList.remove('is-open');
            if (panel) panel.hidden = true;
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        },

        preserveExtendOnRefresh() {
            if (this.isMobileDrawer()) {
                return null;
            }

            return this.activeExtend;
        },

        async refresh() {
            const wasOpen = document.getElementById('yg-cart-drawer')?.classList.contains('is-open');
            const preserveExtend = this.preserveExtendOnRefresh();

            try {
                const res = await fetch(window.YG_DEMO_ROUTES.fragment, {
                    cache: 'no-store',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json();

                this.applyCartResponse(data, { preserveExtend, keepOpen: wasOpen });
            } catch (err) {
                console.error('[demo] cart refresh failed', err);
            }
        },

        bindSubtotalBreakdown(root) {
            const mobile = this.isMobileDrawer();
            const key = mobile
                ? 'yg_subtotal_breakdown_collapsed_m'
                : 'yg_subtotal_breakdown_collapsed_d';
            // Desktop open by default; mobile collapsed by default.
            let collapsed = mobile;

            try {
                const stored = sessionStorage.getItem(key);
                if (stored === '1') {
                    collapsed = true;
                } else if (stored === '0') {
                    collapsed = false;
                }
            } catch {
                /* keep viewport default */
            }

            const panels = root.querySelectorAll('details.yg-subtotal-breakdown');
            let syncing = false;

            panels.forEach((panel) => {
                panel.open = !collapsed;
                panel.addEventListener('toggle', () => {
                    if (syncing) {
                        return;
                    }

                    syncing = true;
                    panels.forEach((other) => {
                        if (other !== panel) {
                            other.open = panel.open;
                        }
                    });
                    syncing = false;

                    try {
                        sessionStorage.setItem(key, panel.open ? '0' : '1');
                    } catch {
                        /* ignore */
                    }
                });
            });
        },

        wireDrawer(root, { preserveExtend = null } = {}) {
            if (!preserveExtend && !root.querySelector('.yg-extend.is-open')) {
                this.activeExtend = null;
            }

            this.applyRecoHiddenState();
            this.applyReturningNoteState();
            this.bindReturningNoteDismiss();
            this.bindSubtotalBreakdown(root);

            // [data-drawer-close] is handled once by the delegated listener in bindGlobal().

            root.querySelectorAll('[data-extend-open]').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.openExtend(btn.getAttribute('data-extend-open'));
                });
            });

            root.querySelectorAll('[data-extend-close]').forEach((btn) => {
                btn.addEventListener('click', () => this.closeExtend());
            });

            root.querySelectorAll('[data-reco-checkout]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    this.closeExtend({ persist: false });
                    this.goToCheckout();
                });
            });

            root.querySelectorAll('[data-club-add]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const sku = btn.getAttribute('data-club-sku');
                    const body = sku ? { sku } : {};
                    const res = await post(window.YG_DEMO_ROUTES.club, body);
                    const data = await res.json();
                    if (!res.ok) {
                        alert(data.error || 'Could not add membership.');
                        return;
                    }
                    // Remount replaces the club panel; skip closeExtend() so its
                    // delayed hide timer cannot race a later remove/refresh.
                    this.applyCartResponse(data, { keepOpen: true });
                    this.activeExtend = null;
                    this.setSheetOpen(false);
                });
            });

            root.querySelectorAll('[data-reco-add]').forEach((btn) => {
                btn.addEventListener('click', async (e) => {
                    e.preventDefault();
                    if (btn.disabled || btn.classList.contains('is-added')) {
                        return;
                    }

                    const sku = btn.getAttribute('data-reco-add');
                    if (!sku) {
                        return;
                    }

                    markRecoAdded(btn);

                    try {
                        const res = await post(window.YG_DEMO_ROUTES.add, { sku, qty: 1 });
                        const data = await res.json();

                        if (!res.ok) {
                            unmarkRecoAdded(btn);
                            alert(data.error || 'Could not add to basket.');
                            return;
                        }

                        this.applyCartResponse(data, {
                            preserveExtend: this.preserveExtendOnRefresh(),
                            keepOpen: true,
                        });
                    } catch (err) {
                        unmarkRecoAdded(btn);
                        console.error('[demo] reco add failed', err);
                        alert('Could not add to basket.');
                    }
                });
            });

            const commitQty = async (sku, rawQty) => {
                const input = root.querySelector(`.yg-item[data-sku="${sku}"] .yg-qty__input`);
                const parsed = parseInt(String(rawQty), 10);
                const qty = Number.isFinite(parsed) ? Math.min(999, Math.max(0, parsed)) : null;

                if (qty === null) {
                    if (input) {
                        input.value = input.defaultValue;
                    }
                    return;
                }

                // Show the new number straight away so the next tap counts from it
                if (input) {
                    input.value = String(qty);
                }

                this.qtyQueue = this.qtyQueue || {};
                if (this.qtyQueue[sku]) {
                    // A request for this item is already running: send the latest value when it finishes
                    this.qtyQueue[sku].next = qty;
                    return;
                }
                this.qtyQueue[sku] = { next: null };

                let target = qty;
                try {
                    for (;;) {
                        const res = await post(window.YG_DEMO_ROUTES.qty, { sku, qty: target });
                        if (!res.ok) {
                            const data = await res.json().catch(() => ({}));
                            alert(data.error || 'Could not update quantity.');
                            break;
                        }
                        const next = this.qtyQueue[sku].next;
                        if (next === null || next === target) {
                            break;
                        }
                        target = next;
                        this.qtyQueue[sku].next = null;
                    }
                } catch (err) {
                    console.error('[demo] qty update failed', err);
                } finally {
                    delete this.qtyQueue[sku];
                }

                await this.refresh();
            };

            root.querySelectorAll('[data-qty-plus]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const sku = btn.getAttribute('data-qty-plus');
                    const input = root.querySelector(`.yg-item[data-sku="${sku}"] .yg-qty__input`);
                    const qty = parseInt(input?.value || '1', 10) + 1;
                    await commitQty(sku, qty);
                });
            });

            root.querySelectorAll('[data-qty-minus]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const sku = btn.getAttribute('data-qty-minus');
                    const input = root.querySelector(`.yg-item[data-sku="${sku}"] .yg-qty__input`);
                    const qty = Math.max(0, parseInt(input?.value || '1', 10) - 1);
                    await commitQty(sku, qty);
                });
            });

            root.querySelectorAll('[data-qty-input]').forEach((input) => {
                input.addEventListener('focus', () => {
                    input.dataset.qtyOnFocus = input.value;
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        input.blur();
                    }
                });

                input.addEventListener('blur', async () => {
                    const sku = input.getAttribute('data-qty-input');
                    if (!sku || input.readOnly) {
                        return;
                    }
                    if (input.value === input.dataset.qtyOnFocus) {
                        return;
                    }
                    await commitQty(sku, input.value);
                });
            });

            root.querySelectorAll('[data-remove]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const sku = btn.getAttribute('data-remove');
                    const wasOpen = document.getElementById('yg-cart-drawer')?.classList.contains('is-open');
                    // Don't preserve the club panel after removing membership — the
                    // join-club bar must remount cleanly from the remove response.
                    const preserveExtend = this.activeExtend === 'club'
                        ? null
                        : this.preserveExtendOnRefresh();

                    try {
                        const res = await post(window.YG_DEMO_ROUTES.remove, { sku });
                        const data = await res.json().catch(() => ({}));

                        if (!res.ok) {
                            alert(data.error || 'Could not remove item.');
                            return;
                        }

                        if (!this.applyCartResponse(data, { preserveExtend, keepOpen: wasOpen })) {
                            await this.refresh();
                        }
                    } catch (err) {
                        console.error('[demo] cart remove failed', err);
                        await this.refresh();
                    }
                });
            });

            const codeError = root.querySelector('#yg-code-error');
            if (codeError) {
                codeError.setAttribute('role', 'alert');
            }

            root.querySelectorAll('[data-apply-code]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    if (btn.disabled) {
                        return;
                    }
                    const type = btn.getAttribute('data-apply-code');
                    const row = btn.closest('.yg-code-row');
                    const input = row?.querySelector('input');
                    const err = root.querySelector('#yg-code-error');

                    btn.disabled = true;
                    btn.setAttribute('aria-busy', 'true');
                    try {
                        const res = await post(window.YG_DEMO_ROUTES.code, {
                            type,
                            code: (input?.value || '').trim(),
                        });
                        const data = await res.json().catch(() => ({}));
                        if (!res.ok) {
                            if (err && data.offer_not_recognised) {
                                this.showOfferNotRecognised(err);
                            } else if (err) {
                                err.textContent = data.error || 'Could not apply code.';
                                err.hidden = false;
                            }
                            input?.setAttribute('aria-invalid', 'true');
                            input?.focus();
                            return;
                        }
                        if (err) {
                            err.hidden = true;
                        }
                        input?.removeAttribute('aria-invalid');

                        await this.refresh();
                    } catch (e) {
                        console.error('[demo] apply code failed', e);
                        if (err) {
                            err.textContent = 'Could not apply code. Please try again.';
                            err.hidden = false;
                        }
                    } finally {
                        btn.disabled = false;
                        btn.removeAttribute('aria-busy');
                    }
                });
            });

            root.querySelectorAll('.yg-code-row input').forEach((input) => {
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        input.closest('.yg-code-row')?.querySelector('[data-apply-code]')?.click();
                    }
                });
                input.addEventListener('input', () => {
                    input.removeAttribute('aria-invalid');
                });
            });

            root.querySelectorAll('[data-remove-code]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    await del(window.YG_DEMO_ROUTES.removeCode, {
                        type: btn.getAttribute('data-remove-code'),
                    });
                    await this.refresh();
                });
            });

            root.querySelectorAll('.yg-checkout').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    if (btn.hasAttribute('data-view-basket')) {
                        e.preventDefault();
                        this.goToBasket();
                        return;
                    }
                    this.goToCheckout();
                });
            });

            root.querySelectorAll('[data-view-basket]').forEach((el) => {
                if (el.classList.contains('yg-checkout')) {
                    return;
                }
                el.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.goToBasket();
                });
            });

            root.querySelectorAll('[data-root-boost-add]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    if (btn.disabled) {
                        return;
                    }
                    const sku = btn.getAttribute('data-root-boost-add');
                    if (!sku) {
                        return;
                    }
                    btn.disabled = true;
                    try {
                        const res = await post(window.YG_DEMO_ROUTES.add, { sku, qty: 1 });
                        const data = await res.json().catch(() => ({}));
                        if (data.html) {
                            this.applyCartResponse(data, {
                                preserveExtend: this.preserveExtendOnRefresh(),
                                keepOpen: true,
                            });
                        }
                    } catch (err) {
                        console.error('[demo] root boost add failed', err);
                        btn.disabled = false;
                    }
                });
            });

            window.YGDrawerTheme?.apply();
        },

        goToCheckout() {
            const url = window.YG_DEMO_ROUTES?.checkout || '/checkout';
            this.close();
            window.location.href = url;
        },

        goToBasket() {
            const url = window.YG_DEMO_ROUTES?.basket || '/basket';
            this.close();
            window.location.href = url;
        },

    };

    window.YGCartDrawer = {
        open: (s) => Drawer.open(s),
        close: () => Drawer.close(),
        refresh: () => Drawer.refresh(),
        isOpen: () => document.getElementById('yg-cart-drawer')?.classList.contains('is-open'),
        closeMiniBasket: () => Drawer.closeMiniBasket(),
        init: () => Drawer.init(),
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => Drawer.init());
    } else {
        Drawer.init();
    }
})();
