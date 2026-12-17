/* ==========================================================================
   YouGarden PDP v2 – CrazyEgg A/B variant (JS)
   Written against the live PDP markup. Only adds classes / CSS variables and
   nudges the slick sliders to re-measure – it never moves or clones the site's
   own nodes, so the site's inline handlers (qty(), showOptions(), changeSlide(),
   doAjaxBuyS() …) keep working.
   Idempotent, and does nothing (control experience) if the core elements are missing.
   600px AND WIDER ONLY: below 600px (the mobile variant's range) nothing runs and
   body.yg-v2 is never added, so the page is the untouched site. If the window is
   resized/rotated across 600px the class is toggled to match.
   ========================================================================== */
window.__ygV2InRange = function () {
  return window.matchMedia ? window.matchMedia('(min-width: 600px)').matches : (window.innerWidth || 0) >= 600;
};
(function () {
  'use strict';
  if (window.__ygPdpV2600) return;
  window.__ygPdpV2600 = true;

  var MAX_WAIT_MS = 10000;
  var started = Date.now();
  var log = function () { if (window.console) console.log.apply(console, ['[yg-pdp-v2-600]'].concat([].slice.call(arguments))); };
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var txt = function (n) { return (n.textContent || '').replace(/\s+/g, ' ').trim(); };
  var desktop = function () { return window.innerWidth > 900; };

  function loadFonts() {
    if (document.getElementById('yg-fonts')) return;
    var l = document.createElement('link');
    l.id = 'yg-fonts'; l.rel = 'stylesheet';
    l.href = 'https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap';
    document.head.appendChild(l);
  }

  /* ---------- section headings: tag so they share one style ---------- */
  var HEADINGS = ['Key Features', 'Videos', 'Reviews', 'Customer Reviews', 'Plant Calendar',
    'Description', 'Top Tips', 'Care Information', 'Delivery Information', 'Questions & Answers', 'Q&A'];
  function tagHeadings() {
    var res = HEADINGS.map(function (h) {
      var esc = h.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
      return new RegExp('^' + esc + '(\\s*\\(\\d+\\))?$', 'i');
    });
    var hits = $$('h1,h2,h3,h4,h5,h6,div,span,p,strong,b,a,button,li,dt').filter(function (e) {
      if (e.children.length > 3 || e.closest('header,nav,footer,.yg-sticky,#head-scroll,.product-right-wrapper .buy-wrapper')) return false;
      var t = txt(e);
      return t.length < 40 && res.some(function (r) { return r.test(t); });
    });
    hits.filter(function (e) { return !hits.some(function (o) { return o !== e && o.contains(e); }); })
      .forEach(function (e) { e.classList.add('yg-sec-h'); });
  }

  /* ---------- sticky gallery ---------- */
  function pinnedHeaderHeight() {
    var h = $('#head-scroll');
    if (!h) return 0;
    var cs = getComputedStyle(h);
    if (cs.position === 'fixed' || cs.position === 'sticky') {
      var r = h.getBoundingClientRect();
      if (r.top <= 2) return r.height;
    }
    return 148; // the header pins to ~148px as soon as the page scrolls
  }

  function fitGallery() {
    var gal = $('.images-wrapper'), main = $('.main-image-wrapper');
    if (!gal || !main) return;
    if (!desktop()) {
      document.body.style.removeProperty('--yg-top');
      main.style.removeProperty('max-width');
      return;
    }
    var off = pinnedHeaderHeight();
    var top = off + 16;
    document.body.style.setProperty('--yg-top', top + 'px');
    var maxMain = 600;                    // main image is a fixed 600 × 600 (square) on desktop
    var cur = parseInt(main.style.maxWidth, 10) || 0;
    if (cur !== maxMain) {
      main.style.setProperty('max-width', maxMain + 'px', 'important');
      refreshSliders();
    }
    var th = $('.images-wrapper > .opt-image-wrapper');
    if (th) gal.style.setProperty('--yg-main-h', Math.round(main.getBoundingClientRect().height || maxMain) + 'px');
  }

  function refreshSliders() {
    try { window.dispatchEvent(new Event('resize')); } catch (e) {}
    try {
      var jq = window.jQuery;
      if (jq) ['#main-image-carousel', '#opt-image-carousel'].forEach(function (s) {
        try { jq(s).slick('setPosition'); } catch (e) {}
      });
    } catch (e) {}
  }

  /* ---------- mobile sticky add-to-basket ---------- */
  function buildSticky(buyBtn, h1) {
    var bar = document.createElement('div');
    bar.className = 'yg-sticky';
    bar.innerHTML =
      '<div class="yg-st-info"><span class="yg-st-name"></span><span class="yg-st-price"></span></div>' +
      '<button type="button" class="yg-st-btn">Add to basket</button>';
    bar.querySelector('.yg-st-name').textContent = txt(h1);
    bar.querySelector('.yg-st-btn').addEventListener('click', function () {
      var b = $('.buy-wrapper .buy-button'); if (b) b.click();
    });
    document.body.appendChild(bar);

    function price() {
      var sel = $('#selected-item-price');
      var el = bar.querySelector('.yg-st-price');
      var selWrap = $('#selected-item-price-wrapper');
      if (sel && selWrap && selWrap.offsetParent !== null && txt(sel)) { el.textContent = txt(sel).replace(/^just:?\s*/i, ''); return; }
      var from = $('#main-from-price .price-text');
      el.textContent = from ? 'From ' + txt(from) : '';
    }
    price();
    var wrap = $('.buy-wrapper');
    if (wrap && 'MutationObserver' in window) {
      new MutationObserver(function () { setTimeout(price, 50); })
        .observe(wrap, { subtree: true, childList: true, attributes: true, characterData: true });
    }
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        var e = entries[0];
        var show = !e.isIntersecting && e.boundingClientRect.top < 0;
        bar.classList.toggle('yg-show', show);
        document.body.classList.toggle('yg-sticky-on', show && window.__ygV2InRange());
      }).observe(buyBtn);
    }
  }

  /* ---------- build ---------- */
  function build() {
    // Works for both buy-box templates: multi-option (dropdown + #buy-button-wrapper)
    // and single-option (.buy-button directly inside .buy-wrapper).
    var h1 = $('.product-right-wrapper h1');
    var buyBtn = $('.buy-wrapper');
    var gal = $('.images-wrapper');
    if (!h1 || !buyBtn || !gal || !$('.buy-wrapper .buy-button')) {
      log('core elements not ready', JSON.stringify({ h1: !!h1, buyWrapper: !!buyBtn, gallery: !!gal, button: !!$('.buy-wrapper .buy-button') }));
      return false;
    }

    loadFonts();
    tagHeadings();
    buildSticky(buyBtn, h1);

    document.documentElement.setAttribute('data-yg-variant', 'pdp-v2-600px');
    var syncRange = function () {
      var on = window.__ygV2InRange();
      if (on === document.body.classList.contains('yg-v2')) return;
      document.body.classList.toggle('yg-v2', on);
      if (!on) document.body.classList.remove('yg-sticky-on');
      refreshSliders();
    };
    syncRange();
    var mq = window.matchMedia && window.matchMedia('(min-width: 600px)');
    if (mq) { if (mq.addEventListener) mq.addEventListener('change', syncRange); else if (mq.addListener) mq.addListener(syncRange); }

    var tick = false;
    var onScroll = function () {
      if (tick) return; tick = true;
      requestAnimationFrame(function () { tick = false; fitGallery(); });
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', function () { fitGallery(); });
    window.addEventListener('load', function () { setTimeout(function () { refreshSliders(); fitGallery(); }, 200); });
    [0, 150, 600, 1500, 3000].forEach(function (t) { setTimeout(function () { refreshSliders(); fitGallery(); }, t); });

    log('applied');
    return true;
  }

  /* ---------- boot (retry until the page has rendered) ---------- */
  function boot() {
    var done = false, mo = null, timer = null;
    function attempt() {
      if (done) return;
      try { done = build(); } catch (err) { log('ERROR', err && err.message); }
      if (done && mo) mo.disconnect();
      else if (!done && Date.now() - started > MAX_WAIT_MS && mo) mo.disconnect();
    }
    if ('MutationObserver' in window) {
      mo = new MutationObserver(function () { clearTimeout(timer); timer = setTimeout(attempt, 150); });
      mo.observe(document.documentElement, { childList: true, subtree: true });
    }
    attempt();
    setTimeout(attempt, 1500);
    setTimeout(attempt, 4000);
  }

  function start() {
    if (window.__ygV2InRange()) { boot(); return; }
    // under 600px: do nothing unless the window later grows to 600px+
    var mq = window.matchMedia && window.matchMedia('(min-width: 600px)');
    if (!mq) return;
    var once = function () {
      if (!mq.matches) return;
      if (mq.removeEventListener) mq.removeEventListener('change', once); else if (mq.removeListener) mq.removeListener(once);
      started = Date.now(); boot();
    };
    if (mq.addEventListener) mq.addEventListener('change', once); else if (mq.addListener) mq.addListener(once);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();

/* Hide the Fresh Relevance "Popular choices picked just for you" block.
   The CSS covers the known slot names; this catches it by its heading text if the name differs.
   It only ever hides the personalisation slot that contains that heading. */
(function () {
  'use strict';
  var tries = 0;
  function hidePopular() {
    var nodes = document.querySelectorAll('.tmspslot, [data-slid], [class*="tmsp"]');
    for (var i = 0; i < nodes.length; i++) {
      var n = nodes[i];
      if (n.classList.contains('yg-hide-popular')) continue;
      if (/popular choices|picked just for you/i.test((n.textContent || '').slice(0, 400))) n.classList.add('yg-hide-popular');
    }
  }
  function run() {
    if (window.__ygV2InRange()) hidePopular();
    if (++tries < 40) setTimeout(run, 500);   // the block is injected late – keep checking for ~20s
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();

/* ==========================================================================
   Key Features icons: show a whole number of icons that fits the buy column
   (5 normally, 4 / 3 when the column is narrow). Pairs with the KEY FEATURES
   ICONS block in the CSS. Active at 600px and wider; no-op if the carousel
   or jQuery/slick isn't there.
   ========================================================================== */
(function () {
  'use strict';
  var MIN_W = 600, tries = 0, shown = 0, timer = null;
  function pick(w) { return w < 300 ? 3 : (w < 400 ? 4 : 5); }
  function fit() {
    var $ = window.jQuery, feat = document.getElementById('product-features-carousel');
    if (!$ || !feat || !$.fn || !$.fn.slick || (window.innerWidth || 0) < MIN_W) return false;
    var $f = $(feat), list = feat.querySelector('.slick-list');
    if (!$f.hasClass('slick-initialized') || !list || !list.clientWidth) return false;
    var n = pick(list.clientWidth);
    if (n === shown && feat.getAttribute('data-yg-kf')) { try { $f.slick('setPosition'); } catch (e) {} return true; }
    try {
      $f.slick('unslick');
      $f.slick({
        slidesToShow: n, slidesToScroll: 1, infinite: true, arrows: true, dots: false, speed: 1000, cssEase: 'ease-out',
        prevArrow: '<div class="previous-button"><i class="fas fa-chevron-left"></i></div>',
        nextArrow: '<div class="next-button"><i class="fas fa-chevron-right"></i></div>'
      });
      feat.setAttribute('data-yg-kf', '1'); shown = n;
    } catch (e) { return false; }
    return true;
  }
  function run() {
    var ok = fit();
    if (!ok && ++tries < 40) setTimeout(run, 400);
    else [150, 600, 1500].forEach(function (t) { setTimeout(fit, t); });   // settle after the layout finishes
  }
  window.addEventListener('resize', function () { clearTimeout(timer); timer = setTimeout(fit, 200); });
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
/* ==========================================================================
   Size guide link + Watch Videos: the site renders both as plain <div>s with
   click handlers. Make them focusable and Enter/Space-activated (no change to
   what they do).
   ========================================================================== */
(function () {
  'use strict';
  var tries = 0;
  function wire(el, label) {
    if (!el || el.getAttribute('data-yg-btn')) return;
    el.setAttribute('data-yg-btn', '1');
    el.setAttribute('role', 'button');
    el.setAttribute('tabindex', '0');
    if (label) el.setAttribute('aria-label', label);
    el.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); el.click(); }
    });
  }
  function run() {
    if (!window.__ygV2InRange()) { if (++tries < 20) setTimeout(run, 500); return; }
    wire(document.getElementById('size-guide'), 'Open size guide');
    wire(document.querySelector('.images-wrapper .video-button'), 'Watch videos');
    var close = document.getElementById('size-guide-close');
    wire(close, 'Close size guide');
    if (++tries < 20 && (!document.getElementById('size-guide') || !document.querySelector('.video-button'))) setTimeout(run, 500);
  }
  function sgOpen() {
    var w = document.getElementById('size-guide-wrapper');
    return w && w.style.display === 'block';
  }
  function sgClose() {
    var c = document.getElementById('size-guide-close');
    if (c && sgOpen()) c.click();
  }
  // Esc closes the size guide
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && window.__ygV2InRange()) sgClose(); });
  // clicking the dimmed backdrop (#fullScreen) closes it too – the site doesn't wire that up
  document.addEventListener('click', function (e) {
    if (e.target && e.target.id === 'fullScreen' && window.__ygV2InRange()) sgClose();
  });
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();