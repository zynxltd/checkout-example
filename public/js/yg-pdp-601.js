/* ==========================================================================
   YouGarden PDP – Crazy Egg variant "PDP 601" (demo port → yg-pdp-601.js)
   Adapted for the Laravel demo at /pdp (also still works on live /item- pages).
   Re-arranges the existing product page into the new design. Existing nodes
   (options, basket, Feefo, Vimeo, live/demo carousel) are moved, not rebuilt.
   ========================================================================== */
(function () {
  'use strict';
  if (window.__yg601) return;
  window.__yg601 = true;

  var root = document.documentElement;
  var stickyColumnFrame = 0;
  var stickyResizeObserver = null;
  root.classList.add('yg601-loading');
  var failSafe = setTimeout(function () { root.classList.remove('yg601-loading'); }, 2500);
  var path = location.pathname || '';
  // Every product page in the demo, whatever its address, and the live /item- pages
  if (!document.body.classList.contains('demo-pdp') && !/^\/item-/i.test(path)) { done(false); return; }

  /* Sections open on load (not tracked as accordion opens) */
  var OPEN_BY_DEFAULT = ['description'];
  var accItems = {}; // filled by buildLower(); declared before waitFor() as it may call back synchronously

  var MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

  // Quick facts card (Fast Delivery / Double Guarantee / Height / Spread).
  // Off for now: Height and Spread stay in Key Features. Set to true to bring the card back (future A/B test).
  var SHOW_FACTS = false;

  var ICON = {
    truck:    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6h11v10H2zM13 9h4l3 3v4h-7"/><circle cx="6" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/></svg>',
    shield:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="M9 12l2 2 4-4"/></svg>',
    sprout:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21v-9"/><path d="M12 12C12 7 8.5 4 3 4c0 5 3.5 8 9 8z"/><path d="M12 12c0-5 3.5-8 9-8 0 5-3.5 8-9 8z"/></svg>',
    doc:      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg>',
    calendar: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/></svg>',
    play:     '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M10 8.5l5 3.5-5 3.5z"/></svg>',
    star:     '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.8l-5.2 2.8 1-5.8-4.3-4.1 5.9-.9z"/></svg>',
    bulb:     '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.2 1 2.1h5c0-.9.4-1.6 1-2.1A6 6 0 0 0 12 3z"/></svg>',
    flower:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="2.5"/><circle cx="12" cy="6.5" r="3"/><circle cx="12" cy="17.5" r="3"/><circle cx="6.5" cy="12" r="3"/><circle cx="17.5" cy="12" r="3"/></svg>',
    fruit:    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="14" r="6.5"/><path d="M12 7.5V4M12 6c1.5-2 3.5-2.5 5-2"/></svg>',
    height:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M8.5 6.5L12 3l3.5 3.5M8.5 17.5L12 21l3.5-3.5"/></svg>',
    spread:   '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h18M6.5 8.5L3 12l3.5 3.5M17.5 8.5L21 12l-3.5 3.5"/></svg>',
    lock:     '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>',
    chevron:  '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>'
  };

  waitFor(function () {
    return document.querySelector('.product-right-wrapper') &&
           document.querySelector('.product-tabs-wrapper') &&
           document.querySelector('#main-image-carousel');
  }, 50, 100, function (ok) {
    if (!ok) { done(false); return; }
    try {
      var data = readData();
      sharpenMainImages();
      buildGallery();
      buildVideo();
      buildBuyBox();
      buildLower(data);
      placeLinkedItems();
      placeRecs();
      placeFooterSocials();
      root.classList.add('yg601');
      syncStickyColumn();
      window.addEventListener('resize', scheduleStickyColumn);
      window.addEventListener('scroll', scheduleStickyColumn, { passive: true });
      var lowerInner = document.querySelector('.yg601-lower__inner');
      if (window.ResizeObserver && lowerInner) {
        stickyResizeObserver = new ResizeObserver(scheduleStickyColumn);
        stickyResizeObserver.observe(lowerInner);
        var stickyHeader = document.getElementById('head-scroll');
        if (stickyHeader) stickyResizeObserver.observe(stickyHeader);
      }
      refreshSlick();
      initFeatureCarousel();
      done(true);
    } catch (e) {
      if (window.console) console.warn('[yg601]', e);
      root.classList.remove('yg601');
      done(false);
    }
  });

  /* ---------------- Read product data from the page ---------------- */
  function readData() {
    var d = { features: [], height: '', spread: '', reviews: 0, rating: 0, plant: [], flower: [], fruit: [], cal: {} };

    var featureNodes = toArray(document.querySelectorAll('#product-features-carousel .slick-slide:not(.slick-cloned)'));
    if (!featureNodes.length) {
      featureNodes = toArray(document.querySelectorAll('#product-features-carousel .icon, .live-pdp-features-track .icon'));
    }
    featureNodes.forEach(function (s) {
      var txt = (s.innerText || s.textContent || '').replace(/\s+/g, ' ').trim();
      var h = txt.match(/Height:\s*([\d.\-–]+\s*(?:cm|m|mm|ft|in)?)/i);
      var w = txt.match(/(?:Width|Spread):\s*([\d.\-–]+\s*(?:cm|m|mm|ft|in)?)/i);
      if (h || w) {
        if (!SHOW_FACTS) {
          var simg = s.querySelector('img');
          var sdesc = s.querySelector('.icon-desc');
          if (simg) d.features.push({ src: simg.currentSrc || simg.src, html: sdesc ? sdesc.innerHTML : txt, text: txt, size: true });
          return;
        }
        if (h) d.height = h[1].replace(/\s+/g, '');
        if (w) d.spread = w[1].replace(/\s+/g, '');
        return;
      }
      var img = s.querySelector('img');
      var desc = s.querySelector('.icon-desc');
      if (img) d.features.push({ src: img.currentSrc || img.src, html: desc ? desc.innerHTML : txt, text: txt });
    });

    // Plant calendar → month ranges (array, one entry per run)
    var table = document.querySelector('.blooming-table');
    if (table) {
      toArray(table.rows).forEach(function (row) {
        var cells = toArray(row.cells);
        ['plant', 'flower', 'fruit'].forEach(function (k) {
          var idx = [];
          cells.forEach(function (c, i) { if (new RegExp('shade-' + k).test(c.className)) idx.push(i); });
          if (idx.length) { d[k] = monthRanges(idx); d.cal[k] = idx; }
        });
      });
    }

    // Review count from the page's Product schema
    toArray(document.querySelectorAll('script[type="application/ld+json"]')).some(function (s) {
      try {
        var j = JSON.parse(s.textContent);
        var r = j && j.aggregateRating && (j.aggregateRating.reviewCount || j.aggregateRating.ratingCount);
        if (r) {
          d.reviews = parseInt(r, 10) || 0;
          d.rating = parseFloat(j.aggregateRating.ratingValue) || 0;
          return true;
        }
      } catch (e) {}
      return false;
    });
    // Demo fallback: Feefo star block text e.g. "4.7 / 5 (123)"
    if (!d.reviews) {
      var feefo = document.getElementById('feefo-rating');
      var ft = feefo ? (feefo.innerText || feefo.textContent || '') : '';
      var fm = ft.match(/([\d.]+)\s*(?:\/|out of)\s*5[^\d]*\(?\s*([\d,]+)/i) || ft.match(/\(([\d,]+)\s*reviews?\)/i);
      if (fm) {
        if (fm[2]) { d.rating = parseFloat(fm[1]) || 0; d.reviews = parseInt(String(fm[2]).replace(/,/g, ''), 10) || 0; }
        else { d.reviews = parseInt(String(fm[1]).replace(/,/g, ''), 10) || 0; }
      }
    }
    return d;
  }

  /* Returns e.g. ['Mar – May', 'Sep – Dec'] or ['All year'] */
  function monthRanges(idx) {
    var set = {}; idx.forEach(function (i) { set[i] = true; });
    if (idx.length >= 12) return ['All year'];
    var runs = [], start = null;
    for (var i = 0; i < 12; i++) {
      if (set[i] && start === null) start = i;
      if (!set[i] && start !== null) { runs.push([start, i - 1]); start = null; }
    }
    if (start !== null) runs.push([start, 11]);
    // Merge Dec→Jan wrap (e.g. Nov–Feb)
    if (runs.length > 1 && runs[0][0] === 0 && runs[runs.length - 1][1] === 11) {
      var first = runs.shift();
      runs[runs.length - 1] = [runs[runs.length - 1][0], first[1]];
    }
    return runs.map(function (r) {
      return r[0] === r[1] ? MONTHS[r[0]] : MONTHS[r[0]] + ' – ' + MONTHS[r[1]];
    });
  }

  /* ---------------- Main images: use the 600×600 files ----------------
     The site loads 500×500; the server also has 600×600 for every product image.
     The gallery is capped at 600px wide (CSS), so these show at their native size –
     no upscaling, no blur. Falls back to the 500px file if a 600px one is missing. */
  function sharpenMainImages() {
    toArray(document.querySelectorAll('#main-image-carousel img.mainImg')).forEach(function (img) {
      ['src', 'data-lazy'].forEach(function (attr) {
        var v = img.getAttribute(attr);
        if (!v || !/\/Web\/500x500\//.test(v)) return;
        var big = v.replace('/Web/500x500/', '/Web/600x600/');
        if (attr === 'src') {
          img.onerror = function () { img.onerror = null; img.src = v; };
          img.removeAttribute('srcset');
        }
        img.setAttribute(attr, big);
      });
      img.setAttribute('width', '600');
      img.setAttribute('height', '600');
    });
  }

  /* ---------------- "Watch the video" button + in-gallery player ----------------
     Button under the gallery dots. Plays the product video over the main image:
     the gallery video (slide onclick="showVideo('id')") if there is one, otherwise
     the video from the Videos accordion. The site's own showVideo() doesn't fit the
     new gallery (the image carousel stays visible), so it's routed to this player too. */
  function findVideo() {
    var slide = document.querySelector('#main-image-carousel .slick-slide:not(.slick-cloned)[onclick*="showVideo"]') ||
      document.querySelector('#main-image-carousel [data-live-video][onclick*="showVideo"]') ||
      document.querySelector('#main-image-carousel [data-live-video][data-vimeo-id]');
    var m = slide && (slide.getAttribute('onclick') || '').match(/showVideo\(\s*['"]?(\d+)/);
    if (m) return { id: m[1], from: 'gallery' };
    if (slide && slide.getAttribute('data-vimeo-id')) {
      return { id: slide.getAttribute('data-vimeo-id'), from: 'gallery' };
    }
    var f = document.querySelector('#tab-content-video iframe[src*="vimeo"]');
    m = f && (f.getAttribute('src') || '').match(/video\/(\d+)/);
    if (m) return { id: m[1], from: 'accordion' };
    return null;
  }

  function buildVideo() {
    var wrap = document.getElementById('main-image-wrapper');
    var carousel = document.getElementById('main-image-carousel');
    var video = findVideo();
    if (!wrap || !carousel || !video) return;

    var player = null;
    function close(restoreFocus) {
      if (!player) return;
      player.parentNode && player.parentNode.removeChild(player);   // removing the iframe stops playback
      player = null;
      root.classList.remove('yg601-video-on');
      btn.setAttribute('aria-expanded', 'false');
      if (restoreFocus !== false) btn.focus();
    }
    function play(source) {
      if (player) return;
      // pause the copy in the Videos accordion, if it's playing
      var acc = document.querySelector('#tab-content-video iframe');
      if (acc) try { acc.contentWindow.postMessage('{"method":"pause"}', '*'); } catch (e) {}
      player = el('div', 'yg601-video');
      player.setAttribute('role', 'dialog');
      player.setAttribute('aria-label', 'Product video');
      player.innerHTML =
        '<div class="yg601-video__frame"><iframe src="https://player.vimeo.com/video/' + video.id +
        '?color=ffffff&title=0&byline=0&portrait=0&autoplay=1" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Product video"></iframe></div>' +
        '<button type="button" class="yg601-video__close" aria-label="Close video"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>';
      player.querySelector('.yg601-video__close').addEventListener('click', function () { close(); });
      wrap.appendChild(player);
      root.classList.add('yg601-video-on');
      btn.setAttribute('aria-expanded', 'true');
      track('pdp601_video_play', { source: source || 'button', video: video.from });
    }
    window.__yg601PlayVideo = play;
    // the site's own video slide / helpers now open this player
    window.showVideo = function () { play('slide'); };
    window.closeVideo = close;
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    if (window.jQuery) jQuery(carousel).on('beforeChange', function () { close(false); });

    var btn = el('button', 'yg601-watch');
    btn.type = 'button';
    btn.setAttribute('aria-expanded', 'false');
    btn.setAttribute('data-ce-id', 'pdp601-watch-video');
    btn.innerHTML = '<span class="yg601-watch__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M9 6.5l9 5.5-9 5.5z" fill="currentColor"/></svg></span>Watch the video';
    btn.addEventListener('click', function () { player ? close() : play('button'); });
    carousel.parentNode.insertBefore(btn, carousel.nextSibling);
  }

  /* ---------------- Gallery: vertical thumbs + "more" arrow ---------------- */
  function buildGallery() {
    var wrap = document.querySelector('.images-wrapper');
    var $main = window.jQuery && jQuery('#main-image-carousel');
    var hasSlick = !!( $main && $main.length && $main.hasClass('slick-initialized') && $main.slick );

    var slides = toArray(document.querySelectorAll('#main-image-carousel .slick-slide:not(.slick-cloned)'));
    if (!slides.length) {
      slides = toArray(document.querySelectorAll('#main-image-carousel [data-live-main-slide]'));
    }
    if (!slides.length) {
      slides = toArray(document.querySelectorAll('#main-image-carousel .live-pdp-main-track > *'));
    }

    var optImgs = toArray(document.querySelectorAll('#opt-image-carousel .slick-slide:not(.slick-cloned) img'));
    if (!optImgs.length) {
      optImgs = toArray(document.querySelectorAll('#opt-image-carousel [data-live-thumb] img, #opt-image-carousel .live-pdp-thumb-track img'));
    }
    if (!wrap || !slides.length) return;
    if (slides.length === 1) {
      const image = slides[0].querySelector('img');
      if (!image) return;
      const tools = el('div', 'yg601-thumbcol yg601-photo-tools');
      const original = el('button', 'yg601-thumb is-active');
      original.type = 'button';
      original.setAttribute('aria-label', 'Show full image');
      original.appendChild(image.cloneNode(false));
      const zoom = el('button', 'yg601-thumb yg601-zoom');
      zoom.type = 'button';
      zoom.setAttribute('aria-label', 'Zoom product image');
      zoom.innerHTML = '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6M6 10h8M10 6v8"/></svg>';
      function magnify(on) {
        image.classList.toggle('is-magnified', on);
        original.classList.toggle('is-active', !on);
        zoom.classList.toggle('is-active', on);
        zoom.setAttribute('aria-pressed', String(on));
        image.style.transformOrigin = 'center';
      }
      original.addEventListener('click', () => magnify(false));
      zoom.addEventListener('click', () => magnify(!image.classList.contains('is-magnified')));
      slides[0].addEventListener('pointermove', event => {
        if (!image.classList.contains('is-magnified')) return;
        const rect = slides[0].getBoundingClientRect();
        image.style.transformOrigin = ((event.clientX - rect.left) / rect.width * 100) + '% ' +
          ((event.clientY - rect.top) / rect.height * 100) + '%';
      });
      const desktop = window.matchMedia('(min-width: 900px)');
      desktop.addEventListener('change', () => magnify(false));
      magnify(false);
      tools.append(original, zoom);
      wrap.prepend(tools);
      return;
    }

    var col = el('div', 'yg601-thumbcol');
    var strip = el('div', 'yg601-thumbs');
    var hoverTimer = null, hoverIndex = null, hoverIndexTimer = null;
    strip.setAttribute('aria-label', 'Product images');

    function goLive(i) {
      var liveThumb = document.querySelector('[data-live-thumb="' + i + '"]');
      if (liveThumb) {
        liveThumb.click();
        return true;
      }
      var liveSlide = document.querySelector('[data-live-main-slide="' + i + '"]');
      if (liveSlide) {
        try {
          document.dispatchEvent(new CustomEvent('yg601:goto', { detail: { index: i } }));
        } catch (e) {}
        // Fallback: toggle is-active classes like yg-live-pdp.js
        toArray(document.querySelectorAll('[data-live-main-slide]')).forEach(function (s) {
          s.classList.toggle('is-active', Number(s.getAttribute('data-live-main-slide')) === i);
        });
        toArray(document.querySelectorAll('[data-live-thumb]')).forEach(function (t) {
          t.classList.toggle('is-active', Number(t.getAttribute('data-live-thumb')) === i);
        });
        toArray(document.querySelectorAll('[data-live-main-dot]')).forEach(function (dot) {
          var li = dot.closest('li');
          var active = Number(dot.getAttribute('data-live-main-dot')) === i;
          if (li) li.classList.toggle('slick-active', active);
        });
        return true;
      }
      return false;
    }

    slides.forEach(function (slide, i) {
      var img = slide.querySelector('img');
      var t = optImgs[i];
      var src = (t && (t.getAttribute('data-lazy') || t.src)) || (img && (img.getAttribute('data-lazy') || img.currentSrc || img.src)) || '';
      var isVideo = /vimeo|youtube|video/i.test(src) ||
        !!slide.querySelector('iframe, video, .video, .play-icon') ||
        slide.hasAttribute('data-live-video') ||
        /showVideo\s*\(/i.test(slide.getAttribute('onclick') || '') ||
        (slide.className && /\bvideo\b/i.test(slide.className));
      var b = el('button', 'yg601-thumb' + (isVideo ? ' yg601-thumb--video' : '') + (i === 0 ? ' is-active' : ''));
      b.type = 'button';
      b.setAttribute('aria-label', (isVideo ? 'Play video ' : 'Show image ') + (i + 1));
      b.setAttribute('data-ce-id', 'pdp601-thumb-' + (i + 1));
      if (src) { var im = document.createElement('img'); im.src = src; im.alt = ''; im.loading = 'lazy'; b.appendChild(im); }
      b.addEventListener('pointerenter', function (e) {
        if (e.pointerType === 'touch') return;
        clearTimeout(hoverTimer);
        hoverTimer = setTimeout(function () {
          hoverTimer = null;
          if (hasSlick) {
            if ($main.slick('slickCurrentSlide') !== i) {
              hoverIndex = i;
              clearTimeout(hoverIndexTimer);
              hoverIndexTimer = setTimeout(function () { hoverIndex = null; }, 500);
              $main.slick('slickGoTo', i, true);
            }
          } else {
            goLive(i);
          }
          setActive(i, false);
          if (isVideo && window.__yg601PlayVideo) window.__yg601PlayVideo('thumbnail');
        }, 60);
      });
      b.addEventListener('click', function () {
        clearTimeout(hoverTimer);
        hoverTimer = null;
        clearTimeout(hoverIndexTimer);
        hoverIndex = null;
        if (hasSlick) $main.slick('slickGoTo', i);
        else goLive(i);
        setActive(i);
        track('pdp601_thumb_click', { index: i + 1 });
        if (isVideo && window.__yg601PlayVideo) window.__yg601PlayVideo('thumbnail');
      });
      strip.appendChild(b);
    });
    strip.addEventListener('mouseleave', function () {
      clearTimeout(hoverTimer);
      hoverTimer = null;
    });

    var more = el('button', 'yg601-thumbs-more');
    more.type = 'button';
    more.setAttribute('aria-label', 'More images');
    more.innerHTML = ICON.chevron;
    more.addEventListener('click', function () {
      if (more.classList.contains('is-end')) strip.scrollTop = 0;
      else strip.scrollTop += 196;
    });
    function syncMore() {
      var overflow = strip.scrollHeight > strip.clientHeight + 2;
      more.hidden = !overflow;
      more.classList.toggle('is-end', strip.scrollTop + strip.clientHeight >= strip.scrollHeight - 2);
    }
    strip.addEventListener('scroll', syncMore, { passive: true });

    // Thumb column = main image height. Arrow only when the thumbs don't all fit.
    var MORE_SPACE = 42; // arrow (32px) + gap (10px)
    function sizeStrip() {
      var main = document.querySelector('[data-live-main-track]') || document.querySelector('#main-image-carousel .slick-list') ||
        document.querySelector('#main-image-carousel') ||
        document.querySelector('#main-image-wrapper');
      if (main && main.offsetHeight > 100 && window.matchMedia('(min-width: 768px)').matches) {
        var h = main.offsetHeight;
        strip.style.maxHeight = h + 'px';
        var overflow = strip.scrollHeight > h + 2;
        if (overflow) strip.style.maxHeight = (h - MORE_SPACE) + 'px';
        more.hidden = !overflow;
        more.classList.toggle('is-end', overflow && strip.scrollTop + strip.clientHeight >= strip.scrollHeight - 2);
      } else {
        strip.style.maxHeight = '';
        more.hidden = true;
      }
    }
    window.addEventListener('resize', sizeStrip);
    var mainList = document.querySelector('#main-image-carousel .slick-list') || document.querySelector('#main-image-carousel');
    if (window.ResizeObserver && mainList) new ResizeObserver(sizeStrip).observe(mainList);
    toArray(document.querySelectorAll('#main-image-carousel img')).forEach(function (im) {
      if (!im.complete) im.addEventListener('load', sizeStrip);
    });
    setTimeout(sizeStrip, 100);
    setTimeout(sizeStrip, 800);
    setTimeout(sizeStrip, 2000);

    col.appendChild(strip);
    col.appendChild(more);
    wrap.insertBefore(col, wrap.firstChild);

    if (hasSlick && $main && $main.on) $main.on('afterChange', function (e, s, current) {
      if (current === hoverIndex) {
        setActive(current, false);
        clearTimeout(hoverIndexTimer);
        hoverIndex = null;
      } else {
        setActive(current);
      }
    });
    // Demo: keep vertical thumbs in sync when live carousel controls change the active slide
    if (!hasSlick && window.MutationObserver) {
      var mo = new MutationObserver(function () {
        var active = document.querySelector('#main-image-carousel [data-live-main-slide].is-active');
        if (!active) return;
        var idx = Number(active.getAttribute('data-live-main-slide'));
        if (!isNaN(idx)) setActive(idx, false);
      });
      var trackEl = document.querySelector('[data-live-main-track]') || document.querySelector('#main-image-carousel');
      if (trackEl) mo.observe(trackEl, { attributes: true, subtree: true, attributeFilter: ['class'] });
    }
    function setActive(idx, scrollThumb) {
      toArray(strip.children).forEach(function (b, n) { b.classList.toggle('is-active', n === idx); });
      var a = strip.children[idx];
      if (scrollThumb !== false && a && a.scrollIntoView && strip.scrollHeight > strip.clientHeight) {
        strip.scrollTop = Math.max(0, a.offsetTop - strip.offsetTop - 40);
      }
    }
  }

  /* ---------------- Right column: reviews link, USPs ---------------- */
  function buildBuyBox() {
    var right = document.querySelector('.product-right-wrapper');

    // Stars open + scroll to reviews
    var stars = document.getElementById('feefo-rating');
    if (stars) {
      stars.setAttribute('role', 'link');
      stars.setAttribute('title', 'Read reviews');
      stars.addEventListener('click', function () { openSection('reviews', true); });
    }

    var pp = right.querySelector('.pp-wrapper');
    var anchor = pp ? pp.nextSibling : null;

    // The product's key bullet points sit under the payment row
    var points = right.querySelector(':scope > .points');
    if (points && (points.textContent || '').replace(/\s+/g, '').length) {
      points.classList.add('yg601-points');
      right.insertBefore(points, anchor);
    }
  }

  /* ---------------- Lower section: cards + accordions ---------------- */
  function buildLower(data) {
    var top = document.querySelector('.product-top-wrapper');
    var lower = el('div', 'yg601-lower');
    var inner = el('div', 'yg601-lower__inner');
    var left = el('div', 'yg601-left');

    // Key Features card (turned into a carousel by initFeatureCarousel)
    if (data.features.length) {
      var kf = el('section', 'yg601-card yg601-card--features');
      kf.innerHTML = '<h2>Key Features</h2>';
      var grid = el('div', 'yg601-features');
      data.features.forEach(function (f) {
        var it = el('div', 'yg601-feature' + (f.size ? ' yg601-feature--size' : ''));
        it.innerHTML = '<img alt="" src="' + f.src + '"><span>' + f.html + '</span>';
        grid.appendChild(it);
      });
      kf.appendChild(grid);
      left.appendChild(kf);
    }

    // Quick facts card: delivery + guarantee, then the plant's size
    var facts = [
      [ICON.truck, 'Delivery', ['Direct to your door'], 'delivery'],
      [ICON.shield, '30-day guarantee', ['Refund or replacement']]
    ];
    if (data.height) facts.push([ICON.height, 'Height', ['Up to ' + data.height]]);
    if (data.spread) facts.push([ICON.spread, 'Spread', ['Up to ' + data.spread]]);
    if ((SHOW_FACTS || !data.features.length) && facts.length) {
      var fc = el('section', 'yg601-card yg601-facts');
      fc.style.setProperty('--n', Math.min(facts.length, 5));
      fc.setAttribute('aria-label', 'Quick facts');
      facts.forEach(function (f) {
        var it = el('div', 'yg601-fact');
        it.innerHTML = f[0] + '<strong>' + f[1] + '</strong>' +
          f[2].map(function (line) { return '<span>' + line + '</span>'; }).join('');
        if (f[3]) {
          it.className += ' yg601-fact--link';
          it.setAttribute('role', 'link');
          it.tabIndex = 0;
          it.setAttribute('data-ce-id', 'pdp601-fact-' + f[3]);
          it.addEventListener('click', function () { openSection(f[3], true); });
          it.addEventListener('keydown', function (e) { if (e.key === 'Enter') openSection(f[3], true); });
        }
        fc.appendChild(it);
      });
      left.appendChild(fc);
    }

    // Plant Calendar card under the quick facts
    var cal = buildCalendar(data);
    if (cal) left.appendChild(cal);

    // Accordions
    var acc = el('div', 'yg601-acc');
    var sections = [
      { key: 'description', label: 'Description', icon: ICON.doc, nodes: [byId('tab-content-description')] },
      { key: 'video', label: 'Videos', icon: ICON.play, nodes: [byId('tab-content-video')] },
      { key: 'reviews', label: 'Reviews' + (data.reviews ? ' (' + data.reviews + ')' : ''), icon: ICON.star, nodes: [byId('tab-content-reviews')] },
      { key: 'delivery', label: 'Delivery Information', icon: ICON.truck, nodes: [byId('tab-content-delivery')] },
      { key: 'care', label: 'Care Information', icon: ICON.sprout, nodes: [byId('tab-content-care')] },
      { key: 'tips', label: 'Top Tips', icon: ICON.bulb, nodes: [byId('tab-content-top-tips') || byId('tab-content-tips')] }
    ];
    sections.forEach(function (sec) {
      var nodes = sec.nodes.filter(function (n) { return n && hasContent(n, sec.key); });
      if (!nodes.length) return;

      var item = el('div', 'yg601-acc__item');
      var id = 'yg601-acc-' + sec.key;
      var btn = el('button', 'yg601-acc__btn');
      btn.type = 'button';
      btn.id = id + '-btn';
      btn.setAttribute('aria-expanded', 'false');
      btn.setAttribute('aria-controls', id);
      btn.setAttribute('data-ce-id', 'pdp601-acc-' + sec.key);
      btn.innerHTML = sec.icon + '<span class="yg601-acc__label">' + sec.label + '</span>' +
        ICON.chevron.replace('<svg ', '<svg class="yg601-acc__chev" aria-hidden="true" ');

      var panel = el('div', 'yg601-acc__panel');
      panel.id = id;
      panel.setAttribute('role', 'region');
      panel.setAttribute('aria-labelledby', btn.id);
      var inner = el('div', 'yg601-acc__inner');   // padding lives here so the panel can animate to 0
      nodes.forEach(function (n) { inner.appendChild(n); });
      panel.appendChild(inner);

      btn.addEventListener('click', function () { toggle(sec.key); });
      item.appendChild(btn);
      item.appendChild(panel);
      acc.appendChild(item);
      accItems[sec.key] = { item: item, btn: btn, panel: panel };
    });

    inner.appendChild(left);
    inner.appendChild(acc);
    lower.appendChild(inner);
    top.parentNode.insertBefore(lower, top.nextSibling);

    OPEN_BY_DEFAULT.forEach(function (k) { toggle(k, true, true); });
  }

  /* ---------------- Plant Calendar card (rebuilt from the live table) ---------------- */
  function buildCalendar(data) {
    var rows = [['plant', 'Planting'], ['flower', 'Flowering'], ['fruit', 'Fruiting']]
      .filter(function (r) { return data.cal[r[0]]; });
    var card = el('section', 'yg601-card yg601-cal');
    card.innerHTML = '<h2>Plant Calendar</h2>';

    if (!rows.length) {
      // No shaded cells found – fall back to the site's own calendar content
      var orig = byId('tab-content-plantcalendar') || byId('tab-content-calendar');
      if (!orig || !hasContent(orig, 'plantcalendar')) return null;
      card.appendChild(orig);
      return card;
    }

    var legend = el('div', 'yg601-cal__legend');
    rows.forEach(function (r) {
      var k = el('span', 'yg601-cal__key yg601-cal__key--' + r[0]);
      k.textContent = r[1] + ' Time';
      legend.appendChild(k);
    });
    card.appendChild(legend);

    var now = new Date().getMonth();
    var grid = el('div', 'yg601-cal__grid');
    grid.setAttribute('role', 'img');
    grid.setAttribute('aria-label', rows.map(function (r) { return r[1] + ': ' + data[r[0]].join(', '); }).join('. '));

    grid.appendChild(el('div', 'yg601-cal__corner'));
    MONTHS.forEach(function (m, i) {
      var h = el('div', 'yg601-cal__m' + (i === now ? ' is-now' : ''));
      h.innerHTML = '<span class="yg601-cal__long">' + m + '</span><span class="yg601-cal__short">' + m.charAt(0) + '</span>';
      grid.appendChild(h);
    });

    rows.forEach(function (r) {
      var set = {};
      data.cal[r[0]].forEach(function (i) { set[i] = true; });
      var label = el('div', 'yg601-cal__label');
      label.textContent = r[1];
      grid.appendChild(label);
      for (var i = 0; i < 12; i++) {
        var cls = 'yg601-cal__c';
        if (i === now) cls += ' is-now';
        if (set[i]) {
          cls += ' is-on yg601-cal__c--' + r[0];
          if (!set[i - 1]) cls += ' is-start';
          if (!set[i + 1]) cls += ' is-end';
        }
        grid.appendChild(el('div', cls));
      }
    });
    card.appendChild(grid);
    return card;
  }

  /* ---------------- Key Features carousel ---------------- */
  function initFeatureCarousel() {
    var grid = document.querySelector('.yg601-features');
    if (!grid || grid.children.length < 2) return;

    if (window.jQuery && jQuery.fn.slick) {
      // Slide counts sized for this card (the live carousel's counts are for a narrower column)
      var opts = {
        slidesToShow: 4,
        slidesToScroll: 1,
        infinite: false,
        speed: 300,
        responsive: [                                   // max-width breakpoints
          { breakpoint: 899, settings: { slidesToShow: 5 } }, // tablet: card is full width
          { breakpoint: 767, settings: { slidesToShow: 4 } },
          { breakpoint: 599, settings: { slidesToShow: 3 } },
          { breakpoint: 359, settings: { slidesToShow: 2 } }
        ]
      };

      opts.dots = false;
      opts.arrows = true;
      opts.prevArrow = '<button type="button" class="yg601-feat-arrow yg601-feat-arrow--prev" aria-label="Previous features">' + ICON.chevron + '</button>';
      opts.nextArrow = '<button type="button" class="yg601-feat-arrow yg601-feat-arrow--next" aria-label="Next features">' + ICON.chevron + '</button>';

      try { jQuery(grid).slick(opts); } catch (e) { if (window.console) console.warn('[yg601] features carousel', e); return; }

      // Slick only re-measures on window resize; the card can change width after init
      // (layout settling, scrollbar appearing), which leaves the last icon clipped.
      var $grid = jQuery(grid), lastW = 0;
      function fit() {
        var w = grid.clientWidth;
        if (!w || w === lastW) return;
        lastW = w;
        try { $grid.slick('setPosition'); } catch (e) {}
      }
      if (window.ResizeObserver) new ResizeObserver(fit).observe(grid);
      [100, 600, 1500].forEach(function (t) { setTimeout(function () { lastW = 0; fit(); }, t); });
      return;
    }

    // Demo: native arrows that match CE .yg601-feat-arrow UI (no jQuery slick).
    var wrap = el('div', 'yg601-features-wrap');
    grid.parentNode.insertBefore(wrap, grid);
    wrap.appendChild(grid);
    grid.classList.add('is-native-nav');
    var prev = el('button', 'yg601-feat-arrow yg601-feat-arrow--prev');
    var next = el('button', 'yg601-feat-arrow yg601-feat-arrow--next');
    prev.type = next.type = 'button';
    prev.setAttribute('aria-label', 'Previous features');
    next.setAttribute('aria-label', 'Next features');
    prev.innerHTML = next.innerHTML = ICON.chevron;
    wrap.insertBefore(prev, grid);
    wrap.appendChild(next);

    function step() {
      var feat = grid.querySelector('.yg601-feature');
      return feat ? Math.max(feat.getBoundingClientRect().width + 10, 80) : 100;
    }
    function sync() {
      var max = Math.max(0, grid.scrollWidth - grid.clientWidth - 1);
      prev.classList.toggle('is-disabled', grid.scrollLeft <= 1);
      next.classList.toggle('is-disabled', grid.scrollLeft >= max);
      prev.setAttribute('aria-disabled', String(grid.scrollLeft <= 1));
      next.setAttribute('aria-disabled', String(grid.scrollLeft >= max));
    }
    prev.addEventListener('click', function () { grid.scrollBy({ left: -step(), behavior: 'smooth' }); });
    next.addEventListener('click', function () { grid.scrollBy({ left: step(), behavior: 'smooth' }); });
    grid.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    [50, 400, 1200].forEach(function (t) { setTimeout(sync, t); });
    sync();
  }

  /* Each section opens/closes independently when tapped; panels slide rather than snap. */
  var ACC_MS = 320;
  var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

  function setOpen(a, open, animate) {
    var p = a.panel;
    clearTimeout(p._yg601t);
    if (!animate || reduceMotion) {
      p.style.height = p.style.overflow = p.style.transition = p.style.display = '';
      a.item.classList.toggle('is-open', open);
      a.btn.setAttribute('aria-expanded', String(open));
      return;
    }
    var from = p.offsetHeight;               // 0 when closed; mid-height if interrupted
    p.style.transition = 'none';
    p.style.display = 'block';
    p.style.overflow = 'hidden';
    p.style.height = from + 'px';
    void p.offsetHeight;                     // commit the start height
    a.item.classList.toggle('is-open', open);
    a.btn.setAttribute('aria-expanded', String(open));
    var to = open ? p.scrollHeight : 0;
    p.style.transition = 'height ' + ACC_MS + 'ms cubic-bezier(.4,0,.2,1)';
    p.style.height = to + 'px';
    p._yg601t = setTimeout(function () {
      p.style.height = p.style.overflow = p.style.transition = p.style.display = '';
    }, ACC_MS + 30);
  }

  function syncStickyTop() {
    var head = document.getElementById('head-scroll') ||
      document.querySelector('.demo-site-header, .yg-header, header');
    var bottom = head ? head.getBoundingClientRect().bottom : 0;
    var headH = head ? Math.ceil(head.getBoundingClientRect().height) : 200;
    var offset = Math.max(160, Math.ceil(bottom + 16));
    var value = offset + 'px';
    if (root.style.getPropertyValue('--yg601-sticky-top') !== value) {
      root.style.setProperty('--yg601-sticky-top', value);
    }
    // v7 CSS sticky uses --yg601-head / --yg601-left-top (no JS fixed positioning)
    root.style.setProperty('--yg601-head', headH + 'px');
    root.style.setProperty('--yg601-left-top', value);
    return offset;
  }
  function resetStickyColumn(left) {
    if (!left) return;
    left.style.position = '';
    left.style.top = '';
    left.style.left = '';
    left.style.bottom = '';
    left.style.width = '';
    left.style.maxHeight = '';
    left.style.zIndex = '';
  }
  function syncStickyColumn() {
    // CSS position:sticky (v7) owns layout; only measure header offset.
    syncStickyTop();
    var left = document.querySelector('.yg601-lower .yg601-left');
    if (left) resetStickyColumn(left);
  }
  function scheduleStickyColumn() {
    if (stickyColumnFrame) return;
    stickyColumnFrame = window.requestAnimationFrame(function () {
      stickyColumnFrame = 0;
      syncStickyColumn();
    });
  }
  function headerOffset() {
    var head = document.getElementById('head-scroll');
    return head && /fixed|sticky/.test(getComputedStyle(head).position) ? head.offsetHeight : 0;
  }
  function smoothScrollTo(y) {
    y = Math.max(0, y);
    try { window.scrollTo({ top: y, behavior: 'smooth' }); } catch (e) { window.scrollTo(0, y); }
  }

  function toggle(key, forceOpen, silent) {
    var a = accItems[key];
    if (!a) return;
    var open = forceOpen === true ? true : !a.item.classList.contains('is-open');
    setOpen(a, open, !silent);
    if (open && !silent) track('pdp601_accordion_open', { section: key });
  }

  /* Stars / rating tile: open the section and scroll to it */
  function openSection(key, scroll) {
    toggle(key, true);
    var a = accItems[key];
    if (scroll && a) {
      var off = headerOffset() || 160;
      var target = a.item.getBoundingClientRect().top + window.pageYOffset - off - 16;
      var startY = window.pageYOffset;
      smoothScrollTo(target);
      // Fallback: jump if smooth scrolling is unsupported/blocked
      setTimeout(function () { if (Math.abs(window.pageYOffset - startY) < 2) window.scrollTo(0, Math.max(0, target)); }, 700);
    }
  }

  function hasContent(n, key) {
    if (key === 'reviews' || key === 'video') {
      if (n.querySelector('iframe, div, video, p, ul, ol, article')) return true;
    }
    return (n.textContent || '').replace(/\s+/g, '').length > 0;
  }

  /* ---------------- Demo: Handpicked → CE Popular Picks card ---------------- */
  function buildDemoPicks(holder, calCard) {
    if (document.querySelector('.yg601-picks')) return false;
    var source = document.querySelector('.demo-handpicked');
    if (!source || !holder) return false;
    var links = toArray(source.querySelectorAll('[data-handpicked-item], a.offer-box'));
    if (links.length < 2) return false;

    var titleEl = source.querySelector('.handpicked-heading, h2');
    var title = titleEl ? titleEl.textContent.replace(/\s+/g, ' ').trim() : 'You may also like';
    var card = el('section', 'yg601-card yg601-picks yg601-picks--popular');
    card.setAttribute('aria-label', title);
    card.innerHTML =
      '<div class="yg601-picks__head"><h2></h2><div class="yg601-picks__nav">' +
      '<button type="button" class="yg601-picks__btn yg601-picks__btn--prev" aria-label="Previous products">' + ICON.chevron + '</button>' +
      '<button type="button" class="yg601-picks__btn yg601-picks__btn--next" aria-label="Next products">' + ICON.chevron + '</button>' +
      '</div></div><div class="yg601-picks__track" role="list"></div>';
    card.querySelector('h2').textContent = title;
    var track_ = card.querySelector('.yg601-picks__track');

    links.forEach(function (a, i) {
      var img = a.querySelector('img');
      var name = a.getAttribute('data-handpicked-name') ||
        ((a.querySelector('.item-title') || {}).textContent || a.getAttribute('aria-label') || '').replace(/\s+/g, ' ').trim();
      var label = a.getAttribute('data-handpicked-label') || 'From';
      var price = a.getAttribute('data-handpicked-price') || '';
      var save = a.getAttribute('data-handpicked-save') || '';
      var c = el('a', 'yg601-pick');
      c.href = a.href || '#';
      c.setAttribute('role', 'listitem');
      c.setAttribute('data-ce-id', 'pdp601-popular-' + (i + 1));
      c.innerHTML =
        '<span class="yg601-pick__img"><img loading="lazy" alt=""></span>' +
        '<span class="yg601-pick__name"></span>' +
        '<span class="yg601-pick__price"><span class="yg601-pick__from"></span><strong></strong></span>' +
        '<span class="yg601-pick__cta">View details</span>';
      if (img) c.querySelector('img').src = img.getAttribute('src') || '';
      c.querySelector('.yg601-pick__name').textContent = name;
      c.querySelector('.yg601-pick__from').textContent = label;
      c.querySelector('strong').textContent = price;
      if (save) {
        var b = el('span', 'yg601-pick__save');
        b.innerHTML = '<span></span><span>Off</span>';
        b.firstChild.textContent = save;
        b.setAttribute('aria-label', save + ' off');
        c.querySelector('.yg601-pick__img').appendChild(b);
      }
      track_.appendChild(c);
    });

    var prev = card.querySelector('.yg601-picks__btn--prev');
    var next = card.querySelector('.yg601-picks__btn--next');
    function step() {
      var pick = track_.querySelector('.yg601-pick');
      return pick ? Math.max(pick.getBoundingClientRect().width + 16, 160) : 200;
    }
    function sync() {
      var max = Math.max(0, track_.scrollWidth - track_.clientWidth - 1);
      prev.disabled = track_.scrollLeft <= 1;
      next.disabled = track_.scrollLeft >= max;
    }
    prev.addEventListener('click', function () { track_.scrollBy({ left: -step(), behavior: 'smooth' }); });
    next.addEventListener('click', function () { track_.scrollBy({ left: step(), behavior: 'smooth' }); });
    track_.addEventListener('scroll', sync, { passive: true });
    [50, 400].forEach(function (t) { setTimeout(sync, t); });
    sync();

    if (calCard && calCard.parentNode) {
      calCard.parentNode.insertBefore(card, calCard.nextSibling);
    } else {
      holder.appendChild(card);
    }
    source.style.display = 'none';
    return true;
  }

  /* ---------------- Nosto recommendations full width below ---------------- */
  function placeRecs() {
    var lower = document.querySelector('.yg601-lower') || document.querySelector('.product-top-wrapper');
    if (!lower || !lower.parentNode) return; // soft-fail: demo may have neither FR nor Nosto
    var holder = el('div', 'yg601-recs');
    lower.parentNode.insertBefore(holder, lower.nextSibling);
    var top = document.querySelector('.product-top-wrapper');

    /* Popular Picks: Fresh Relevance's "pdp-customers-also-viewed" slot is hidden (CSS) and its
       products are rebuilt as a card. Clicks are passed to FR's own link so its click tracking still counts. */
    var calCard = document.querySelector('.yg601-lower .yg601-cal');
    var picks = null;
    var shownHrefs = {};   // products already shown in a rail (no repeats between rails)
    shownHrefs[location.href.split('#')[0].split('?')[0]] = 1;
    function readPicks(slot) {
      var items = [], seen = {};
      toArray(slot.querySelectorAll('[class*="__custom-product-box"]')).forEach(function (box) {
        if (box.closest('.slick-cloned')) return;
        var a = box.querySelector('[class*="__product-name"] a') || box.querySelector('a[href]');
        var img = box.querySelector('[class*="__product-image"] img');
        if (!a || !img) return;
        var key = a.href.split('?')[0];
        if (seen[key] || shownHrefs[key]) return;
        seen[key] = 1;
        var pct = box.querySelector('[class*="__savings-badge"] .percentage');
        var label = box.querySelector('[class*="__price-label"]');
        var amount = box.querySelector('[class*="__price-amount"]');
        items.push({
          a: a,
          href: a.href,
          img: img.getAttribute('src') || img.getAttribute('data-src') || '',
          name: (a.textContent || '').replace(/\s+/g, ' ').trim(),
          label: label ? label.textContent.replace(/\s+/g, ' ').trim() : '',
          price: amount ? amount.textContent.replace(/\s+/g, ' ').trim() : '',
          save: pct ? (pct.textContent || '').replace(/\s+/g, '') : ''
        });
      });
      return items.slice(0, 12);
    }
    function buildPicks(slot, key, fallbackTitle) {
      var items = readPicks(slot);
      if (items.length < 2) return false;
      items.forEach(function (it) { shownHrefs[it.href.split('?')[0]] = 1; });
      var titleEl = slot.querySelector('[class*="__headline-text"]');
      var title = key === 'popular' ? fallbackTitle :
        (titleEl ? titleEl.textContent.replace(/\s+/g, ' ').trim() : fallbackTitle);
      var card = el('section', 'yg601-card yg601-picks yg601-picks--' + key);
      card.setAttribute('aria-label', title);
      card.innerHTML =
        '<div class="yg601-picks__head"><h2></h2><div class="yg601-picks__nav">' +
        '<button type="button" class="yg601-picks__btn yg601-picks__btn--prev" aria-label="Previous products">' + ICON.chevron + '</button>' +
        '<button type="button" class="yg601-picks__btn yg601-picks__btn--next" aria-label="Next products">' + ICON.chevron + '</button>' +
        '</div></div><div class="yg601-picks__track" role="list"></div>';
      card.querySelector('h2').textContent = title;
      var track_ = card.querySelector('.yg601-picks__track');
      items.forEach(function (it, i) {
        var c = el('a', 'yg601-pick');
        c.href = it.href;
        c.setAttribute('role', 'listitem');
        c.setAttribute('data-ce-id', 'pdp601-' + key + '-' + (i + 1));
        c.innerHTML =
          '<span class="yg601-pick__img"><img loading="lazy" alt=""></span>' +
          '<span class="yg601-pick__name"></span>' +
          '<span class="yg601-pick__price"><span class="yg601-pick__from"></span><strong></strong></span>' +
          '<span class="yg601-pick__cta">View details</span>';
        c.querySelector('img').src = it.img;
        c.querySelector('.yg601-pick__name').textContent = it.name;
        c.querySelector('.yg601-pick__from').textContent = it.label;
        c.querySelector('strong').textContent = it.price;
        if (it.save) {
          var b = el('span', 'yg601-pick__save');
          b.innerHTML = '<span></span><span>Off</span>';
          b.firstChild.textContent = it.save;
          b.setAttribute('aria-label', it.save + ' off');
          c.querySelector('.yg601-pick__img').appendChild(b);
        }
        c.addEventListener('click', function (e) {
          track('pdp601_rail_click', { rail: key, position: i + 1, product: it.name });
          if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;
          // let FR's own link handle the click (keeps FR click attribution), fall back to our href
          try { e.preventDefault(); it.a.removeAttribute('target'); it.a.click(); }
          catch (err) { location.href = it.href; }
        });
        track_.appendChild(c);
      });
      var prev = card.querySelector('.yg601-picks__btn--prev');
      var next = card.querySelector('.yg601-picks__btn--next');
      function step() {
        var first = track_.querySelector('.yg601-pick');
        var gap = parseFloat(getComputedStyle(track_).columnGap) || 0;
        var w = first ? first.getBoundingClientRect().width + gap : track_.clientWidth;
        return Math.max(w, Math.floor((track_.clientWidth + gap) / w) * w);
      }
      function sync() {
        var max = track_.scrollWidth - track_.clientWidth - 2;
        prev.disabled = track_.scrollLeft <= 2;
        next.disabled = track_.scrollLeft >= max;
        card.classList.toggle('is-static', max <= 0);
      }
      function positionCard() {
        if (key === 'popular' && window.matchMedia &&
            window.matchMedia('(max-width: 899px)').matches) {
          var lowerInner = document.querySelector('.yg601-lower__inner');
          var accordion = lowerInner && lowerInner.querySelector('.yg601-acc');
          if (lowerInner) {
            lowerInner.insertBefore(card, accordion ? accordion.nextSibling : null);
            return;
          }
        }
        if (key === 'popular') {
          holder.insertBefore(card, holder.firstChild);
          return;
        }
        var rails = document.querySelectorAll('.yg601-lower .yg601-picks');
        var anchor = rails.length ? rails[rails.length - 1] : calCard;
        if (anchor && anchor.parentNode) anchor.parentNode.insertBefore(card, anchor.nextSibling);
        else holder.appendChild(card);
      }
      var swipe = null, suppressClick = false;
      track_.addEventListener('pointerdown', function (e) {
        if (!e.isPrimary || (e.pointerType === 'mouse' && e.button !== 0)) return;
        swipe = { pointerId: e.pointerId, x: e.clientX, y: e.clientY, scrollLeft: track_.scrollLeft, dragging: false };
      });
      track_.addEventListener('pointermove', function (e) {
        if (!swipe || e.pointerId !== swipe.pointerId) return;
        var dx = e.clientX - swipe.x, dy = e.clientY - swipe.y;
        if (!swipe.dragging && Math.abs(dx) > 6 && Math.abs(dx) > Math.abs(dy)) {
          swipe.dragging = true;
          track_.classList.add('is-dragging');
          if (track_.setPointerCapture) track_.setPointerCapture(e.pointerId);
        }
        if (swipe.dragging) {
          if (e.cancelable) e.preventDefault();
          track_.scrollLeft = swipe.scrollLeft - dx;
        }
      });
      function finishSwipe(e) {
        if (!swipe || e.pointerId !== swipe.pointerId) return;
        if (swipe.dragging) {
          suppressClick = true;
          setTimeout(function () { suppressClick = false; }, 0);
        }
        track_.classList.remove('is-dragging');
        swipe = null;
      }
      track_.addEventListener('pointerup', finishSwipe);
      track_.addEventListener('pointercancel', finishSwipe);
      track_.addEventListener('click', function (e) {
        if (!suppressClick) return;
        e.preventDefault();
        e.stopPropagation();
        suppressClick = false;
      }, true);
      track_.addEventListener('dragstart', function (e) { e.preventDefault(); });
      prev.addEventListener('click', function () { track_.scrollBy({ left: -step(), behavior: 'smooth' }); });
      next.addEventListener('click', function () { track_.scrollBy({ left: step(), behavior: 'smooth' }); track('pdp601_rail_next', { rail: key }); });
      track_.addEventListener('scroll', sync, { passive: true });
      window.addEventListener('resize', function () { positionCard(); sync(); });
      positionCard();
      setTimeout(sync, 50);
      return card;
    }
    /* Rails, in page order. "Ideal to Plant Now" is FR's seasonal slot (hidden in the old tabs):
       a timely, in-season second rail – a CRO test of seasonal urgency under Popular Picks. */
    var RAILS = [
      { key: 'popular', slid: 'pdp-customers-also-viewed', title: 'You may also like' }
      // { key: 'plantnow', slid: 'yg-homepage-ideal-to-plant-next-month', title: 'Ideal to Plant Now' }  // removed – add back to show a second rail
    ];
    var built = {}, railStart = Date.now();
    function sweepFR() {
      // build in order so Popular Picks always takes its products first
      for (var r = 0; r < RAILS.length; r++) {
        var rail = RAILS[r];
        if (built[rail.key]) continue;
        var slot = document.querySelector('.tmspslot[data-slid="' + rail.slid + '"]');
        if (!slot || !slot.querySelector('[class*="__custom-product-box"]')) {
          // don't let a slot that never loads hold up the rails after it
          if (Date.now() - railStart > 8000) { built[rail.key] = 'none'; continue; }
          return;
        }
        built[rail.key] = buildPicks(slot, rail.key, rail.title) || 'none';
      }
      picks = true;
    }
    sweepFR();
    setTimeout(sweepFR, 8500);
    if (window.MutationObserver && !picks) {
      var frMo = new MutationObserver(function () { sweepFR(); if (picks) frMo.disconnect(); });
      frMo.observe(document.body, { childList: true, subtree: true });
      setTimeout(function () { frMo.disconnect(); }, 60000);
    }

    function isRec(n) {
      return n && n.nodeType === 1 &&
        (/nosto/i.test(n.id || '') || /nosto/i.test(typeof n.className === 'string' ? n.className : ''));
    }
    function sweep() {
      ['productpage-nosto-1', 'productpage-nosto-2'].forEach(function (id) {
        var n = byId(id);
        if (n && !holder.contains(n)) holder.appendChild(n);
      });
      [top, document.querySelector('.yg601-lower')].forEach(function (scope) {
        if (!scope) return;
        toArray(scope.querySelectorAll('[id*="nosto"], [class*="nosto"]')).forEach(function (n) {
          if (isRec(n) && !isRec(n.parentElement)) holder.appendChild(n);
        });
      });
    }
    sweep();
    // Demo fallback: rebuild Handpicked as the CE Popular Picks card (exact yg601-picks markup)
    buildDemoPicks(calCard ? holder : document.querySelector('.yg601-left') || holder, calCard);
    var handpicked = document.querySelector('.demo-handpicked');
    if (handpicked && !holder.contains(handpicked) && !document.querySelector('.yg601-picks')) {
      handpicked.classList.add('yg601-handpicked');
      holder.appendChild(handpicked);
    }
    if (window.MutationObserver && top) {
      var mo = new MutationObserver(function (m) {
        for (var i = 0; i < m.length; i++) if (m[i].addedNodes.length) { sweep(); break; }
      });
      mo.observe(top, { childList: true, subtree: true });
      setTimeout(function () { mo.disconnect(); }, 15000);
    }
  }

  /* ---------------- "Customers Also Bought" upsell box → card under the Plant Calendar ---------------- */
  function placeLinkedItems() {
    var box = document.querySelector('.product-right-wrapper > .linked-items-wrapper');
    var left = document.querySelector('.yg601-left');
    if (!box || !left || !box.querySelector('.linked-item')) return;
    box.classList.add('yg601-linked');
    box.setAttribute('aria-label', 'Customers also bought');
    left.appendChild(box);
  }

  /* ---------------- Footer: social icons on the payments row ---------------- */
  function placeFooterSocials() {
    var socials = document.querySelector('.footerMiddle > .socialIcons');
    var payRow = document.querySelector('.footerMiddle .footerMenuBlock.large.right');
    if (socials && payRow) {
      socials.classList.add('yg601-socials');
      payRow.appendChild(socials);
    }
  }

  /* ---------------- Helpers ---------------- */
  function refreshSlick() {
    if (!window.jQuery || !jQuery.fn.slick) return;
    setTimeout(function () {
      var $c = jQuery('#main-image-carousel');
      if ($c.hasClass('slick-initialized')) $c.slick('setPosition');
    }, 60);
  }
  function track(name, params) {
    try { if (typeof window.gtag === 'function') window.gtag('event', name, params || {}); } catch (e) {}
  }
  function waitFor(test, interval, tries, cb) {
    (function poll(n) {
      if (test()) return cb(true);
      if (n <= 0) return cb(false);
      setTimeout(function () { poll(n - 1); }, interval);
    })(tries);
  }
  function done(applied) {
    clearTimeout(failSafe);
    root.classList.remove('yg601-loading');
    if (applied) track('pdp601_variant_applied');
  }
  function el(tag, cls) { var n = document.createElement(tag); if (cls) n.className = cls; return n; }
  function byId(id) { return document.getElementById(id); }
  function toArray(l) { return Array.prototype.slice.call(l); }
})();