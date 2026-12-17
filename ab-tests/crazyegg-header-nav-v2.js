/**
 * Crazy Egg A/B — New header + nav (v2) — Variant Custom JS
 *
 * Replaces the live Magento header (#head-scroll: #header + #desktopNav) with a
 * single rebuilt header. All data comes from the live DOM, so links, menu IA,
 * login state and basket stay in sync with Magento:
 *
 *   Menu feed   #desktopNav ul.menu (3 levels: li.top > .main-cats > .sub-cats)
 *   Search      Luigi #ltw-app (desktop form + mobile trigger) MOVED in, not cloned
 *   Basket      #mini-basket-totals / #mobile-basket-qty (observed) + live
 *               #mini-basket-show dropdown moved into the new basket button
 *   Account     .top-acc-block links (login/register or my-account/logout)
 *   Mobile menu Magento #mobileMenu (burger proxies a click to it)
 *
 * Desktop ≥1001px: logo | pill search | TV · Club · Account · Basket
 *                  green nav, full-width mega panel (all sub-cats visible)
 *                  sticky compact bar after scrolling past the top row
 * Mobile ≤1000px:  burger | logo | account | basket, pill search,
 *                  scrollable category chips; hides on scroll down, returns on up
 *
 * Pair with: crazyegg-header-nav-v2.css
 * Do NOT combine with other crazyegg-header-* / crazyegg-nav-* / megamenu variants.
 */
(function () {
  'use strict';

  var INIT = 'data-ce-yh-init';
  var ON = 'ce-yh-on';
  var ROOT_ID = 'ce-yh';
  var MQ_DESK = '(min-width: 1001px)';
  var PLACEHOLDER = 'Search plants, bulbs, trees & more';
  var BASKET_URL = '/csp/yougdn/web/vieword.csp';

  var html = document.documentElement;
  if (html.getAttribute(INIT) === '1') return;
  html.setAttribute(INIT, '1');

  var mqDesk = window.matchMedia ? window.matchMedia(MQ_DESK) : { matches: true };

  /* ---------- helpers ---------- */
  function qs(s, r) { return (r || document).querySelector(s); }
  function qsa(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
  function txt(el) { return el ? String(el.textContent || '').replace(/\s+/g, ' ').trim() : ''; }
  function attr(el, a) { return el ? el.getAttribute(a) || '' : ''; }
  function isRealHref(h) { return h && h !== '#' && h.indexOf('javascript:') !== 0; }

  function el(tag, cls, attrs, kids) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (attrs) {
      Object.keys(attrs).forEach(function (k) {
        var v = attrs[k];
        if (v == null || v === '') return;
        if (k === 'text') n.textContent = v;
        else if (k === 'html') n.innerHTML = v;
        else n.setAttribute(k, v);
      });
    }
    (kids || []).forEach(function (c) { if (c) n.appendChild(c); });
    return n;
  }

  function link(cls, href, label, extra) {
    var a = el('a', cls, Object.assign({ href: href || '#', 'data-ga4-type': 'navigation_links_clicks' }, extra || {}));
    if (label != null) a.textContent = label;
    return a;
  }

  var I = {
    search: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M16.5 16.5L21 21" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>',
    user: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    menu: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>',
    play: '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M10 8.5v5l4.5-2.5z" fill="currentColor"/><path d="M8 21h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    star: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8l2.8 5.8 6.3.9-4.6 4.4 1.1 6.3L12 17.2l-5.6 3 1.1-6.3L2.9 9.5l6.3-.9z" fill="currentColor"/></svg>',
    chev: '<svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5L6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    arrow: '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    basket: '<svg viewBox="0 0 28 24" aria-hidden="true"><path d="M3 7h16l-2.2 8H6.4z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M19 7l2.5-3H25M6.4 15L4 20h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="16.5" cy="20.5" r="2" fill="currentColor"/></svg>'
  };
  function icon(name, cls) { return el('span', 'ce-yh__ico ' + (cls || ''), { html: I[name], 'aria-hidden': 'true' }); }

  /* ---------- parse live Magento DOM ---------- */
  function stripViewAll(label) { return /^view all/i.test(label); }

  function parseMenu(menu) {
    var items = [];
    qsa(':scope > li', menu).forEach(function (li) {
      if (li.classList.contains('tv-button')) return; // TV lives in the utilities
      var a = qs(':scope > a', li);
      var label = attr(a, 'title') || txt(a);
      if (!label) return;
      var item = {
        id: li.id || label.replace(/\W+/g, ''),
        label: label,
        href: attr(a, 'href'),
        flag: li.classList.contains('new') ? 'new' : li.classList.contains('sale') ? 'sale' : li.classList.contains('xmas') ? 'xmas' : '',
        cols: []
      };
      qsa('.menu-left-wrapper .main-cats', li).forEach(function (mc) {
        var ma = qs(':scope > a', mc);
        var col = { label: txt(ma), href: attr(ma, 'href'), links: [] };
        var rb = qs('#right-block-' + mc.id, li);
        if (rb) {
          qsa('.sub-cat-block > .sub-cats > a', rb).forEach(function (sa) {
            var l = txt(sa);
            if (!l || stripViewAll(l)) return;
            col.links.push({ label: l, href: attr(sa, 'href') });
          });
        }
        if (col.label) item.cols.push(col);
      });
      items.push(item);
    });
    return items;
  }

  function parseAccount() {
    var blocks = qsa('#desktopTop .top-acc-block');
    var acc = null, club = null;
    blocks.forEach(function (b) {
      var links = qsa('.text a', b).map(function (a) { return { label: txt(a), href: attr(a, 'href') }; });
      var data = { head: txt(qs('.head', b)), links: links };
      if (qs('.icon.grey', b) || links.some(function (l) { return /login|account|logout/i.test(l.href + l.label); })) acc = data;
      else club = data;
    });
    if (acc) acc.loggedIn = !acc.links.some(function (l) { return /login\.csp/i.test(l.href) && /login|sign/i.test(l.label); });
    return { acc: acc, club: club };
  }

  function readBasket() {
    var t = txt(qs('#mini-basket-totals'));
    var m = t.match(/(\d+)\s*item/i);
    var count = m ? parseInt(m[1], 10) : NaN;
    if (isNaN(count)) {
      var hid = qs('#mini-basket-item-total');
      count = parseInt((hid && hid.value) || txt(qs('#mobile-basket-qty')) || '0', 10) || 0;
    }
    var p = t.match(/£\s*[\d,]+(?:\.\d{2})?/);
    return { count: count, total: p ? p[0].replace(/\s+/g, '') : '' };
  }

  /* ---------- build ---------- */
  var openTimer, closeTimer;

  function buildPanel(item) {
    var panel = el('div', 'ce-yh__panel', { id: 'ce-yh-panel-' + item.id, role: 'region', 'aria-label': item.label });
    var inner = el('div', 'ce-yh__panel-inner');
    var head = el('div', 'ce-yh__panel-head', null, [
      el('span', 'ce-yh__panel-title', { text: item.label }),
      isRealHref(item.href) ? (function () {
        var a = link('ce-yh__panel-all', item.href, 'Shop all ' + item.label + ' ');
        a.appendChild(icon('arrow'));
        return a;
      })() : null
    ]);
    var grid = el('div', 'ce-yh__grid' + (item.cols.every(function (c) { return !c.links.length; }) ? ' is-flat' : ''));
    item.cols.forEach(function (c) {
      var g = el('div', 'ce-yh__group');
      g.appendChild(link('ce-yh__group-title', c.href, c.label));
      if (c.links.length) {
        var ul = el('ul', 'ce-yh__group-links');
        c.links.forEach(function (l) { ul.appendChild(el('li', null, null, [link(null, l.href, l.label)])); });
        g.appendChild(ul);
      }
      grid.appendChild(g);
    });
    inner.appendChild(head);
    inner.appendChild(grid);
    panel.appendChild(inner);
    return panel;
  }

  function setOpen(wrap, open) {
    var root = qs('#' + ROOT_ID);
    qsa('.ce-yh__item.is-open', root).forEach(function (n) {
      if (n !== wrap || !open) {
        n.classList.remove('is-open');
        var t = qs('.ce-yh__top', n); if (t) t.setAttribute('aria-expanded', 'false');
      }
    });
    if (open && wrap) {
      wrap.classList.add('is-open');
      var tt = qs('.ce-yh__top', wrap); if (tt) tt.setAttribute('aria-expanded', 'true');
    }
    html.classList.toggle('ce-yh-menu-open', !!qs('.ce-yh__item.is-open', root));
  }

  function buildNav(items) {
    var nav = el('nav', 'ce-yh__nav', { 'aria-label': 'Main categories' });
    var inner = el('div', 'ce-yh__nav-inner');
    var miniLogo = el('a', 'ce-yh__nav-logo', { href: '/', 'aria-label': 'YouGarden home', 'data-ga4-type': 'navigation_links_clicks' });
    inner.appendChild(miniLogo);
    var list = el('ul', 'ce-yh__list');
    items.forEach(function (item) {
      var li = el('li', 'ce-yh__item' + (item.flag ? ' is-' + item.flag : '') + (item.cols.length ? ' has-panel' : ''));
      var a = link('ce-yh__top', item.href, item.label, item.cols.length ? { 'aria-expanded': 'false', 'aria-controls': 'ce-yh-panel-' + item.id } : null);
      if (item.cols.length) a.appendChild(icon('chev', 'ce-yh__caret'));
      li.appendChild(a);
      if (item.cols.length) {
        li.appendChild(buildPanel(item));
        li.addEventListener('mouseenter', function () {
          clearTimeout(closeTimer);
          clearTimeout(openTimer);
          openTimer = setTimeout(function () { setOpen(li, true); }, qs('.ce-yh__item.is-open') ? 0 : 140);
        });
        li.addEventListener('mouseleave', function () {
          clearTimeout(openTimer);
          closeTimer = setTimeout(function () { setOpen(li, false); }, 180);
        });
        a.addEventListener('focus', function () { setOpen(li, true); });
        a.addEventListener('keydown', function (e) {
          if (e.key === 'ArrowDown') { e.preventDefault(); var f = qs('.ce-yh__panel a', li); if (f) f.focus(); }
        });
      } else {
        li.addEventListener('mouseenter', function () { clearTimeout(openTimer); setOpen(null, false); });
      }
      list.appendChild(li);
    });
    inner.appendChild(list);
    // compact-state utilities (only visible when stuck on desktop)
    var mini = el('div', 'ce-yh__nav-utils');
    var sBtn = el('button', 'ce-yh__nav-btn ce-yh__nav-search', { type: 'button', 'aria-label': 'Search', 'aria-expanded': 'false' }, [icon('search')]);
    sBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      toggleStickySearch();
    });
    mini.appendChild(sBtn);
    var accA = qs('#desktopTop .top-acc-block .icon.grey') ? qs('#desktopTop .top-acc-block .icon.grey').parentNode.querySelector('.text a') : null;
    var acc = link('ce-yh__nav-btn ce-yh__nav-acc', accA ? attr(accA, 'href') : 'https://www.yougarden.com/csp/secure/yougdn/web/login.csp', null, { 'aria-label': 'Your account' });
    acc.appendChild(icon('user'));
    mini.appendChild(acc);
    var bw = el('div', 'ce-yh__basket ce-yh__basket--sticky');
    var b = link('ce-yh__nav-basket', BASKET_URL, null, { 'aria-label': 'Your basket' });
    var bImg = qs('#top-basket img.basket-icon');
    var bIco = el('span', 'ce-yh__ico ce-yh__ico--basket');
    var bSrc = bImg ? (bImg.getAttribute('src') || bImg.getAttribute('data-src')) : '';
    if (bSrc) bIco.appendChild(el('img', null, { src: bSrc, alt: '', width: '34', height: '30' }));
    else bIco.innerHTML = I.basket;
    bIco.appendChild(el('span', 'ce-yh__badge', { 'data-ce-yh-count': '1', text: '0' }));
    b.appendChild(bIco);
    b.appendChild(el('span', 'ce-yh__nav-basket-total', { 'data-ce-yh-total': '1', text: '£0.00' }));
    bw.appendChild(b);
    mini.appendChild(bw);
    inner.appendChild(mini);
    nav.appendChild(inner);
    return nav;
  }

  function buildChips(items) {
    var wrap = el('div', 'ce-yh__chips', { 'aria-label': 'Quick categories' });
    var track = el('div', 'ce-yh__chips-track');
    var order = items.slice().sort(function (a, b) {
      var w = { xmas: 0, sale: 1, 'new': 2 };
      return (a.flag in w ? w[a.flag] : 9) - (b.flag in w ? w[b.flag] : 9);
    });
    order.forEach(function (it) {
      if (!isRealHref(it.href)) return;
      track.appendChild(link('ce-yh__chip' + (it.flag ? ' is-' + it.flag : ''), it.href, it.label));
    });
    wrap.appendChild(track);
    return wrap;
  }

  function buildUtil(cls, href, ico, label, sub, extra) {
    var a = link('ce-yh__util ' + cls, href, null, extra);
    a.appendChild(ico);
    var t = el('span', 'ce-yh__util-text');
    t.appendChild(el('span', 'ce-yh__util-label', { text: label }));
    if (sub) t.appendChild(el('span', 'ce-yh__util-sub', { text: sub }));
    a.appendChild(t);
    return a;
  }

  function buildHeader(items, account) {
    var logoImg = qs('#logo img') || qs('.mobLogo img');
    var logoSrc = logoImg ? logoImg.currentSrc || logoImg.src : '/csp/yougdn/web/images/header/logoYG.jpg?v=22';
    var basketImg = qs('#top-basket img.basket-icon');
    var basketSrc = basketImg ? (basketImg.getAttribute('src') || basketImg.getAttribute('data-src')) : '';
    var basketHref = attr(qs('#top-basket a[href]'), 'href') || BASKET_URL;

    var root = el('header', 'ce-yh', { id: ROOT_ID });
    var main = el('div', 'ce-yh__main');
    var mainIn = el('div', 'ce-yh__main-inner');

    // burger (mobile)
    var burger = el('button', 'ce-yh__burger', { type: 'button', 'aria-label': 'Open menu' }, [icon('menu'), el('span', 'ce-yh__burger-txt', { text: 'Menu' })]);
    burger.addEventListener('click', function () {
      var m = document.getElementById('mobileMenu');
      if (m) m.click();
      else if (window.jQuery) window.jQuery('#mobileMenu').trigger('click');
    });
    mainIn.appendChild(burger);

    // logo
    var logo = el('a', 'ce-yh__logo', { href: '/', 'aria-label': 'YouGarden home', 'data-ga4-type': 'navigation_links_clicks' }, [
      el('img', null, { src: logoSrc, alt: 'YouGarden', width: '200', height: '63' })
    ]);
    mainIn.appendChild(logo);

    // search slot (Luigi moved in later; fallback form until then)
    var search = el('div', 'ce-yh__search');
    var fb = el('form', 'ce-yh__search-fallback', { action: '/search/results/', method: 'get', role: 'search' }, [
      el('input', null, { type: 'search', name: 'search', placeholder: PLACEHOLDER, 'aria-label': 'Search', autocomplete: 'off' }),
      el('button', 'ce-yh__search-go', { type: 'submit', 'aria-label': 'Search' }, [icon('search')])
    ]);
    search.appendChild(fb);
    mainIn.appendChild(search);

    // utilities
    var utils = el('div', 'ce-yh__utils');
    utils.appendChild(buildUtil('ce-yh__util--tv', 'https://www.yougarden.com/tv-live', icon('play'), 'YouGarden TV', 'Watch live'));

    if (account.club && account.club.links.length) {
      var cl = account.club.links[0];
      utils.appendChild(buildUtil('ce-yh__util--club', cl.href, icon('star'), account.club.head || 'Club', cl.label));
    }

    var acc = account.acc || { links: [{ label: 'Login', href: 'https://www.yougarden.com/csp/secure/yougdn/web/login.csp' }], loggedIn: false };
    var accWrap = el('div', 'ce-yh__acc');
    var accMain = acc.links[0] ? acc.links[0].href : '#';
    var accLabel = acc.loggedIn ? (acc.head && !/^welcome$/i.test(acc.head) ? acc.head : 'My account') : 'Sign in';
    var accSub = acc.loggedIn ? 'Orders & details' : 'or register';
    var accBtn = buildUtil('ce-yh__util--acc', accMain, icon('user'), accLabel, accSub, { 'aria-haspopup': 'true' });
    accWrap.appendChild(accBtn);
    var accDrop = el('div', 'ce-yh__acc-drop');
    acc.links.forEach(function (l, i) {
      var lab = l.label;
      if (!acc.loggedIn && /^login$/i.test(lab)) lab = 'Sign in';
      if (!acc.loggedIn && /^register$/i.test(lab)) lab = 'Create an account';
      accDrop.appendChild(link(i === 0 ? 'ce-yh__btn' : 'ce-yh__acc-link', l.href, lab));
    });
    accWrap.appendChild(accDrop);
    utils.appendChild(accWrap);

    var bWrap = el('div', 'ce-yh__basket');
    var bLink = link('ce-yh__util ce-yh__util--basket', basketHref, null, { 'aria-label': 'Your basket' });
    var bIco = el('span', 'ce-yh__ico ce-yh__ico--basket');
    if (basketSrc) bIco.appendChild(el('img', null, { src: basketSrc, alt: '', width: '34', height: '30' }));
    else bIco.innerHTML = I.basket;
    bIco.appendChild(el('span', 'ce-yh__badge', { 'data-ce-yh-count': '1', text: '0' }));
    bLink.appendChild(bIco);
    var bt = el('span', 'ce-yh__util-text');
    bt.appendChild(el('span', 'ce-yh__util-label', { text: 'Basket' }));
    bt.appendChild(el('span', 'ce-yh__util-sub', { 'data-ce-yh-total': '1', text: '£0.00' }));
    bLink.appendChild(bt);
    bWrap.appendChild(bLink);
    utils.appendChild(bWrap);

    mainIn.appendChild(utils);
    main.appendChild(mainIn);
    root.appendChild(main);

    // mobile search pill
    var msearch = el('form', 'ce-yh__msearch', { action: '/search/results/', method: 'get', role: 'search' }, [
      icon('search', 'ce-yh__msearch-ico'),
      el('input', null, { type: 'search', name: 'search', placeholder: PLACEHOLDER, 'aria-label': 'Search', autocomplete: 'off' })
    ]);
    var minput = qs('input', msearch);
    minput.addEventListener('focus', function () {
      var trig = qs('#ce-yh-luigi-m .lbx-replaced') || qs('[data-luma*="mobilesearch"] .lbx-replaced');
      if (trig) { minput.blur(); trig.click(); }
    });
    root.appendChild(msearch);

    root.appendChild(buildNav(items));
    root.appendChild(buildChips(items));

    qs('.ce-yh__nav-logo', root).appendChild(el('img', null, { src: logoSrc, alt: 'YouGarden', width: '110', height: '35' }));

    return root;
  }

  /* ---------- live wiring ---------- */
  function syncBasket() {
    var b = readBasket();
    qsa('#' + ROOT_ID + ' [data-ce-yh-count]').forEach(function (n) {
      n.textContent = b.count > 99 ? '99+' : String(b.count);
      n.classList.toggle('is-empty', !b.count);
    });
    qsa('#' + ROOT_ID + ' [data-ce-yh-total]').forEach(function (t) {
      t.textContent = b.count ? (b.total || b.count + ' item' + (b.count === 1 ? '' : 's')) : 'Empty';
    });
    qsa('#' + ROOT_ID + ' .ce-yh__basket').forEach(function (bw) { bw.classList.toggle('has-items', b.count > 0); });
    var mc = qs('#' + ROOT_ID + ' [data-ce-yh-mb-count]');
    if (mc) mc.textContent = b.count + (b.count === 1 ? ' item' : ' items');
    var mt = qs('#' + ROOT_ID + ' [data-ce-yh-mb-total]');
    if (mt) mt.textContent = b.total || '£0.00';
  }

  /* The live Magento #mini-basket-show is re-homed (not cloned) so Magento keeps updating its rows.
     We add a heading and a total row inside it; the original "Total:" line is hidden by CSS. */
  function adoptMiniBasket(root, target) {
    var mb = qs('#mini-basket-show');
    var bw = target || qs('.ce-yh__main .ce-yh__basket', root);
    if (!mb || !bw) return;
    if (!qs('.ce-yh__mb-head', mb)) {
      var head = el('div', 'ce-yh__mb-head', null, [
        el('span', 'ce-yh__mb-title', { text: 'Your basket' }),
        el('span', 'ce-yh__mb-count', { 'data-ce-yh-mb-count': '1', text: '' })
      ]);
      mb.insertBefore(head, mb.firstChild);
      var foot = el('div', 'ce-yh__mb-total', null, [
        el('span', null, { text: 'Total' }),
        el('strong', null, { 'data-ce-yh-mb-total': '1', text: '' })
      ]);
      var go = qs('.goto-chckout-btn', mb);
      mb.insertBefore(foot, go || null);
      var goA = qs('.goto-chckout-btn a', mb);
      if (goA) goA.textContent = 'View basket & checkout';
    }
    if (mb.parentNode !== bw) bw.appendChild(mb);
  }

  /* sticky bar search: reveals the search row under the bar (desktop) */
  function toggleStickySearch(force) {
    var root = qs('#' + ROOT_ID);
    if (!root) return;
    var open = typeof force === 'boolean' ? force : !root.classList.contains('is-search-open');
    if (open && !root.classList.contains('is-stuck')) open = false;
    root.classList.toggle('is-search-open', open);
    var btn = qs('.ce-yh__nav-search', root);
    if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      setOpen(null, false);
      setTimeout(function () { var i = qs('.ce-yh__search input', root); if (i) i.focus(); }, 30);
    }
  }

  function adoptLuigi(root) {
    var done = true;
    var slot = qs('.ce-yh__search', root);
    var desk = qs('#ltw-app[data-luma*=":form"]') || (qs('#ltw-app #searchWrapper.lbx-replaced') || {}).parentNode;
    if (desk && desk.nodeType === 1 && slot && desk.parentNode !== slot) {
      slot.appendChild(desk);
      var fb = qs('.ce-yh__search-fallback', slot);
      if (fb) fb.parentNode.removeChild(fb);
      slot.classList.add('is-luigi');
    }
    if (desk) {
      var inp = qs('input.lbx-input', desk);
      if (inp) inp.setAttribute('placeholder', PLACEHOLDER);
    } else done = false;

    var mob = qs('#ltw-app[data-luma*="mobilesearch"]');
    if (mob) {
      var holder = qs('#ce-yh-luigi-m');
      if (!holder) { holder = el('div', null, { id: 'ce-yh-luigi-m' }); document.body.appendChild(holder); }
      if (mob.parentNode !== holder) holder.appendChild(mob);
    } else done = false;
    return done;
  }

  function wireLuigi(root) {
    if (adoptLuigi(root)) return;
    var n = 0;
    var t = setInterval(function () { n += 1; if (adoptLuigi(root) || n > 40) clearInterval(t); }, 250);
  }

  function watchBasket() {
    var targets = [qs('#mini-basket-totals'), qs('#mobile-basket-qty'), qs('#top-basket-content')].filter(Boolean);
    if (window.MutationObserver) {
      var mo = new MutationObserver(syncBasket);
      targets.forEach(function (t) { mo.observe(t, { childList: true, characterData: true, subtree: true }); });
    }
    setInterval(syncBasket, 3000); // hidden input changes aren't observable
    window.addEventListener('pageshow', syncBasket);
  }

  /* sticky */
  function wireSticky(root, spacer) {
    var lastY = window.pageYOffset || 0;
    var ticking = false;
    var naturalH = 0;
    var wasStuck = false;
    function natural() {
      if (root.classList.contains('is-stuck')) return;
      naturalH = root.offsetHeight;
    }
    function update() {
      ticking = false;
      var y = window.pageYOffset || 0;
      var desk = mqDesk.matches;
      natural();
      // spacer sits exactly where the header starts (height 0 until stuck)
      var top = spacer.getBoundingClientRect().top + y;
      var main = qs('.ce-yh__main', root);
      var threshold = top + (desk ? (main ? main.offsetHeight : 90) : naturalH) + 8;
      var stuck = y > threshold;
      if (stuck !== wasStuck) {
        spacer.style.height = stuck ? naturalH + 'px' : '0px';
        root.classList.toggle('is-stuck', stuck);
        setOpen(null, false);
        toggleStickySearch(false);
        adoptMiniBasket(root, desk && stuck ? qs('.ce-yh__basket--sticky', root) : null);
        if (stuck && !desk) root.classList.add('is-hidden'); // reveal on scroll-up only
        wasStuck = stuck;
      }
      if (!desk && stuck && !html.classList.contains('ce-yh-menu-open')) {
        if (y > lastY + 4) root.classList.add('is-hidden');
        else if (y < lastY - 4) root.classList.remove('is-hidden');
      } else if (!stuck || desk) root.classList.remove('is-hidden');
      lastY = y;
    }
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
    }, { passive: true });
    window.addEventListener('resize', function () {
      root.classList.remove('is-stuck');
      spacer.style.height = '0px';
      wasStuck = false;
      update();
    });
    update();
  }

  function mount() {
    var hs = qs('#head-scroll');
    var menu = qs('#desktopNav ul.menu');
    if (!hs || !menu || !qs('#desktopTop')) return false;
    if (qs('#' + ROOT_ID)) return true;

    var items = parseMenu(menu);
    if (!items.length) return false;

    var root = buildHeader(items, parseAccount());
    var spacer = el('div', 'ce-yh-spacer', { 'aria-hidden': 'true' });
    hs.parentNode.insertBefore(spacer, hs);
    hs.parentNode.insertBefore(root, hs);
    document.body.appendChild(el('div', 'ce-yh-backdrop', { 'aria-hidden': 'true' }));

    adoptMiniBasket(root);
    wireLuigi(root);
    syncBasket();
    watchBasket();

    html.classList.add(ON);
    wireSticky(root, spacer);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { setOpen(null, false); toggleStickySearch(false); }
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest || !e.target.closest('#' + ROOT_ID + ' .ce-yh__item')) setOpen(null, false);
      if (e.target.closest && !e.target.closest('#' + ROOT_ID) && !e.target.closest('[class*="lb-"], [id^="lb-"], .lbx-replaced')) toggleStickySearch(false);
    });
    qs('.ce-yh-backdrop').addEventListener('mouseenter', function () { setOpen(null, false); });
    return true;
  }

  function start() {
    if (mount()) return;
    var n = 0;
    var t = setInterval(function () { n += 1; if (mount() || n > 50) clearInterval(t); }, 100);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
