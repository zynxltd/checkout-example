/**
 * Crazy Egg — PDP Desktop Layout v10 (compact scrollable left thumbs + KF under main)
 *
 * Paste into Crazy Egg Variant → Edit Script
 * Pair with: yg-pdp-v10.css
 *
 * Breakpoints:
 *   ≤599px    → mobile CE variant only
 *   600–900px → Magento tablet
 *   ≥901px    → compact 110px thumbnails + main + KF
 *   901–1499  → thumbs INSIDE (outside rail overlaps buy col ~1200–1450)
 *   ≥1500     → thumbs OUTSIDE left (full desktop)
 *
 * Example: https://www.yougarden.com/item-s-pa021/allium-purple-sensation
 */
(function () {
    'use strict';
  
    var ROOT = 'ce-yg-pdp-desk-v10';
    var NARROW = 'ce-yg-desk-narrow';
    var ATTR = 'data-ce-yg-pdp-desk-v10';
    var VER = '10';
    var MQ = '(min-width: 901px)';
    var DESK_MIN = 901;
    var MOBILE_MAX = 599;
    var WIDE_MIN = 1500; /* outside rail only when viewport truly wide */
    var GAP = 8;
    var RAIL_GAP = 10;
    var THUMB_SIZE = 110;
    var RAIL_WIDTH = 120;
    var MAIN_TARGET = 640; /* full desktop only */
    var MAIN_MIN = 260;
    var MIN_BUY = 320;
    var GUTTER = 20;
    var SIDE_PAD = 5; /* centralWrapper padding-right — match CSS */
    var SWIPE_PX = 14;
  
    /* Mid desktop: balanced vs buy (not tiny gallery / huge buy) */
    function mainCapForViewport(vw) {
      if (vw < 1025) return 400; /* ~900–1024 */
      if (vw < 1101) return 440; /* ~1025–1100 */
      if (vw < 1201) return 480; /* ~1101–1200 */
      if (vw < 1301) return 520; /* ~1201–1300 */
      if (vw < WIDE_MIN) return 580; /* ~1301–1499 */
      return MAIN_TARGET; /* ≥1500 */
    }
  
    var KF_HOST = 'ce-yg-desk-kf';
    var CLOSE_TABS = ['description'];
    var tries = 0;
    var MAX = 40;
    var sized = false;
    var kfMoved = false;
    var resizeTimer = null;
  
    if (!/\/item-[sp]-/i.test(location.pathname || '')) return;
    if (document.documentElement.getAttribute(ATTR) === VER) return;
    document.documentElement.setAttribute(ATTR, VER);
  
    function desk() {
      var w = window.innerWidth || 0;
      if (w <= MOBILE_MAX) return false;
      try {
        return window.matchMedia(MQ).matches;
      } catch (e) {
        return w >= DESK_MIN;
      }
    }
  
    function jq() {
      return window.jQuery || window.$;
    }
  
    function qs(sel, root) {
      return (root || document).querySelector(sel);
    }
  
    function videoSlideIndexes() {
      var main = qs('#main-image-carousel');
      var idxs = [];
      if (!main) return idxs;
      [].forEach.call(main.querySelectorAll('.slick-slide:not(.slick-cloned)'), function (s) {
        var oc = s.getAttribute('onclick') || '';
        var video =
          s.classList.contains('video') ||
          !!s.querySelector('iframe, video, [onclick*="showVideo"]') ||
          /showVideo\s*\(/.test(oc);
        if (!video) return;
        var idx = parseInt(s.getAttribute('data-slick-index'), 10);
        if (!isNaN(idx) && idx >= 0) idxs.push(idx);
      });
      return idxs;
    }
  
    function thumbSlideIndex(slideEl) {
      var img = slideEl.querySelector('img');
      var oc =
        slideEl.getAttribute('onclick') ||
        (img && img.getAttribute('onclick')) ||
        '';
      var m = oc.match(/changeSlide\(\s*['\"]?(\d+)/);
      return m ? parseInt(m[1], 10) : NaN;
    }
  
    function isVideoThumb(slideEl, videoIdxs) {
      var img = slideEl.querySelector('img');
      var oc =
        slideEl.getAttribute('onclick') ||
        (img && img.getAttribute('onclick')) ||
        '';
      var idx = thumbSlideIndex(slideEl);
      if (!isNaN(idx) && videoIdxs.indexOf(idx) !== -1) return true;
      /* Magento video thumbs often use changeSlide('1','') */
      if (/changeSlide\(\s*['\"]?\d+['\"]?\s*,/.test(oc)) return true;
      if (slideEl.classList.contains('video')) return true;
      return false;
    }
  
    function markVideoClass(slideEl, on) {
      if (!slideEl) return;
      slideEl.classList.toggle('ce-yg-desk-thumb-video', !!on);
      var img = slideEl.querySelector('img');
      if (img) img.classList.toggle('ce-yg-desk-thumb-video', !!on);
    }
  
    function thumbNodes(car) {
      /* After unslick Magento drops .slick-slide — use direct children with imgs */
      var track = car.querySelector('.slick-track');
      var nodes = track
        ? [].slice.call(track.querySelectorAll('.slick-slide'))
        : [].slice.call(car.children);
      return nodes.filter(function (s) {
        if (s.nodeType !== 1) return false;
        if (s.classList && s.classList.contains('slick-cloned')) return false;
        return !!s.querySelector('img') || s.tagName === 'IMG';
      });
    }
  
    /* Design: video is always the 2nd thumb in the rail */
    function reorderVideoSecond(car) {
      var videoIdxs = videoSlideIndexes();
      var slides = thumbNodes(car);
      if (slides.length < 2) return;
  
      var videoSlide = null;
      var i;
      for (i = 0; i < slides.length; i++) {
        markVideoClass(slides[i], false);
        if (!videoSlide && isVideoThumb(slides[i], videoIdxs)) videoSlide = slides[i];
      }
      if (!videoSlide) return;
  
      var first = slides[0];
      var parent = first.parentNode || car;
      if (videoSlide !== slides[1]) {
        if (first.nextSibling !== videoSlide) {
          parent.insertBefore(videoSlide, first.nextSibling);
        }
      }
      markVideoClass(videoSlide, true);
    }
  
    function markActiveThumb(index) {
      var car = qs('#opt-image-carousel');
      if (!car) return;
      var imgs = car.querySelectorAll('img');
      var i;
      for (i = 0; i < imgs.length; i++) {
        var on = false;
        var oc = imgs[i].getAttribute('onclick') || '';
        var m = oc.match(/changeSlide\(\s*['\"]?(\d+)/);
        if (m && String(parseInt(m[1], 10)) === String(index)) on = true;
        imgs[i].classList.toggle('ce-yg-desk-thumb-on', on);
        imgs[i].classList.toggle('is-active', on);
      }
    }
  
    /*
     * Main scaled by viewport band (mid desktop was oversized).
     * Keep thumbnail size independent from the main image; the rail scrolls
     * when it contains more than the visible images.
     * Mid (<1500): thumbs INSIDE. Wide: OUTSIDE when gutter allows.
     * Gallery always leaves MIN_BUY beside it.
     */
    function lockSizesOnce(force) {
      if (sized && !force) return;
      var root = document.documentElement;
      var wrap = qs('.images-wrapper');
      var top = qs('.product-top-wrapper');
      var row =
        (top && top.querySelector(':scope > .centralWrapper')) ||
        (wrap && wrap.parentElement) ||
        top;
      var vw = window.innerWidth || 1400;
      var thumbGap = vw < 1200 ? 6 : GAP;
      var railGap = vw < 1200 ? 8 : RAIL_GAP;
      var mainCap = mainCapForViewport(vw);
  
      /* Measure the float containing block (centralWrapper), not product-top alone */
      var parentW = 0;
      if (row) parentW = Math.round(row.getBoundingClientRect().width);
      if (parentW < 400 && top) parentW = Math.round(top.getBoundingClientRect().width);
      if (parentW < 400) parentW = Math.min(1300, Math.round(vw * 0.92));
  
      /* Inner width after side padding on centralWrapper */
      var innerW = Math.max(320, parentW - SIDE_PAD);
      var maxGallery = innerW - MIN_BUY - GUTTER;
      var pctCap = Math.floor(innerW * (vw < 1301 ? 0.5 : 0.52));
      if (maxGallery > pctCap) maxGallery = pctCap;
      if (maxGallery < 300) maxGallery = Math.floor(innerW * 0.45);
      if (maxGallery > mainCap + 160) maxGallery = mainCap + 160;
  
      var leftEdge = wrap ? Math.round(wrap.getBoundingClientRect().left) : 0;
      var probeThumb = RAIL_WIDTH;
      var useInside =
        vw < WIDE_MIN || (leftEdge > 0 && leftEdge < probeThumb + railGap + 4);
  
      var mainPx;
      var thumb;
      var galleryW;
  
      if (useInside) {
        root.classList.add(NARROW);
        /* Prefer viewport mainCap — don't inflate to fill maxGallery */
        mainPx = Math.min(mainCap, Math.floor(maxGallery * 0.72));
        if (mainPx < MAIN_MIN) mainPx = MAIN_MIN;
        thumb = THUMB_SIZE;
        galleryW = RAIL_WIDTH + railGap + mainPx;
        if (galleryW > maxGallery) {
          mainPx = Math.max(MAIN_MIN, maxGallery - railGap - RAIL_WIDTH);
          galleryW = RAIL_WIDTH + railGap + mainPx;
        }
      } else {
        root.classList.remove(NARROW);
        mainPx = Math.min(mainCap, maxGallery);
        if (mainPx < MAIN_MIN) mainPx = MAIN_MIN;
        thumb = THUMB_SIZE;
        galleryW = mainPx; /* thumbs hang outside */
        if (galleryW > maxGallery) {
          mainPx = maxGallery;
          galleryW = mainPx;
        }
      }
  
      root.style.setProperty('--ce-yg-desk-wrap', parentW + 'px');
      root.style.setProperty('--ce-yg-desk-gallery', galleryW + 'px');
      root.style.setProperty('--ce-yg-desk-main', mainPx + 'px');
      root.style.setProperty('--ce-yg-desk-thumb', thumb + 'px');
      root.style.setProperty('--ce-yg-desk-rail-width', RAIL_WIDTH + 'px');
      root.style.setProperty('--ce-yg-desk-scrollbar-offset', -(railGap / 2 + 2) + 'px');
      root.style.setProperty('--ce-yg-desk-gallery-arrow-offset', -railGap + 'px');
      root.style.setProperty('--ce-yg-desk-thumb-gap', thumbGap + 'px');
      root.style.setProperty('--ce-yg-desk-gap', railGap + 'px');
      root.style.setProperty('--ce-yg-desk-rail', mainPx + 'px');
      root.style.setProperty('--ce-yg-desk-gutter', GUTTER + 'px');
  
      sized = true;
    }
  
    function refreshMainCarousel() {
      var $ = jq();
      var main = qs('#main-image-carousel');
      if (!$ || !main || !$(main).hasClass('slick-initialized')) return;
      try {
        var cur = $(main).slick('slickCurrentSlide') || 0;
        $(main).slick('setPosition');
        $(main).slick('slickGoTo', cur, true);
      } catch (e) {
        /* ignore */
      }
    }
  
    /* Parse Magento changeSlide(...) from a thumb node / img */
    function readChangeSlide(el) {
      var node = el;
      while (node && node !== document) {
        var oc =
          (node.getAttribute && node.getAttribute('onclick')) ||
          '';
        var m = oc.match(
          /changeSlide\s*\(\s*['\"]?(\d+)['\"]?\s*(?:,\s*['\"]([^'\"]*)['\"]\s*)?\)/
        );
        if (m) {
          return { index: parseInt(m[1], 10), arg2: m[2] };
        }
        if (node === qs('#opt-image-carousel')) break;
        node = node.parentNode;
      }
      return null;
    }
  
    /* Magento main slide onclick="showVideo('id')" — thumb only has changeSlide('n','') */
    function videoIdForIndex(index) {
      var main = qs('#main-image-carousel');
      if (!main) return null;
      var slide = main.querySelector(
        '.slick-slide[data-slick-index="' + index + '"]:not(.slick-cloned)'
      );
      if (!slide) return null;
      var oc = slide.getAttribute('onclick') || '';
      var m = oc.match(/showVideo\s*\(\s*['\"]?(\d+)/);
      return m ? m[1] : null;
    }
  
    function activateThumbFromEvent(target) {
      var info = readChangeSlide(target);
      if (!info || isNaN(info.index)) return false;
      try {
        var $ = jq();
        var main = qs('#main-image-carousel');
        var vid = videoIdForIndex(info.index);
  
        /*
         * Always go through Magento changeSlide first — it hides #carousel-video-wrapper
         * and un-hides the main carousel. slickGoTo alone leaves the video overlay up
         * (looks like the "wrong" image after leaving video).
         */
        if (typeof window.changeSlide === 'function') {
          window.changeSlide(String(info.index));
        } else if ($ && main && $(main).hasClass('slick-initialized')) {
          if (typeof window.closeVideo === 'function') {
            try {
              window.closeVideo();
            } catch (e0) {
              /* ignore */
            }
          }
          $(main).slick('slickGoTo', info.index, true);
        }
  
        /* Video thumb → open Vimeo player (Magento stores id on the main slide) */
        if (vid && typeof window.showVideo === 'function') {
          window.showVideo(vid);
        }
  
        markActiveThumb(info.index);
        return true;
      } catch (e) {
        return false;
      }
    }
  
    /* Drag/swipe scrolls the rail; taps activate via click (not pointerup) */
    function bindThumbSwipe(car) {
      if (!car || car.getAttribute('data-ce-yg-desk-swipe') === '1') return;
      car.setAttribute('data-ce-yg-desk-swipe', '1');
  
      var y0 = 0;
      var top0 = 0;
      var dragging = false;
      var moved = false;
      var pointerId = null;
  
      [].forEach.call(car.querySelectorAll('img'), function (img) {
        img.setAttribute('draggable', 'false');
        img.addEventListener('dragstart', function (e) {
          e.preventDefault();
        });
      });
  
      car.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        dragging = true;
        moved = false;
        pointerId = e.pointerId;
        y0 = e.clientY;
        top0 = car.scrollTop;
      });
  
      car.addEventListener(
        'pointermove',
        function (e) {
          if (!dragging || (pointerId !== null && e.pointerId !== pointerId)) return;
          var dy = e.clientY - y0;
          if (!moved && Math.abs(dy) >= SWIPE_PX) {
            moved = true;
            car.classList.add('ce-yg-desk-swiping');
            try {
              car.setPointerCapture(e.pointerId);
            } catch (err) {
              /* ignore */
            }
          }
          if (moved) {
            car.scrollTop = top0 - dy;
            e.preventDefault();
          }
        },
        { passive: false }
      );
  
      function endSwipe(e) {
        if (!dragging) return;
        if (pointerId !== null && e && e.pointerId !== pointerId) return;
        dragging = false;
        pointerId = null;
        car.classList.remove('ce-yg-desk-swiping');
        /* Keep moved through the following click event, then clear */
        setTimeout(function () {
          moved = false;
        }, 0);
      }
  
      car.addEventListener('pointerup', endSwipe);
      car.addEventListener('pointercancel', endSwipe);
  
      /*
       * Own thumb activation on click. Stop Magento inline onclick (avoids
       * double-fire). If this was a swipe, skip activate. Previously we
       * activated on pointerup AND killed click — micro-swipes left the main
       * stuck on the video/poster ("wrong image" when tapping image 1).
       */
      car.addEventListener(
        'click',
        function (e) {
          if (!readChangeSlide(e.target)) return;
          e.preventDefault();
          e.stopPropagation();
          if (typeof e.stopImmediatePropagation === 'function') {
            e.stopImmediatePropagation();
          }
          if (moved) return;
          activateThumbFromEvent(e.target);
        },
        true
      );
    }

    function bindThumbScrollbar(car) {
      var host = car.closest('.opt-image-wrapper');
      if (!host) return;

      var bar = qs('.ce-yg-desk-scrollbar', host);
      if (!bar) {
        bar = document.createElement('div');
        bar.className = 'ce-yg-desk-scrollbar';
        bar.setAttribute('role', 'scrollbar');
        bar.setAttribute('aria-label', 'Product image thumbnails');
        bar.setAttribute('aria-orientation', 'vertical');
        bar.setAttribute('aria-valuemin', '0');
        bar.setAttribute('aria-controls', car.id);
        bar.setAttribute('tabindex', '0');
        bar.innerHTML = '<span class="ce-yg-desk-scrollbar-thumb"></span>';
        host.appendChild(bar);
      }

      var handle = qs('.ce-yg-desk-scrollbar-thumb', bar);
      if (!handle) return;

      function createArrow(className, label, path, direction) {
        var button = qs('.' + className, host);
        if (button) return button;

        button = document.createElement('button');
        button.type = 'button';
        button.className = className;
        button.setAttribute('aria-label', label);
        button.setAttribute('aria-controls', car.id);
        button.innerHTML =
          '<svg viewBox="0 0 16 16" aria-hidden="true" focusable="false">' +
          '<path d="' + path + '"></path></svg>';
        button.addEventListener('click', function () {
          var thumbGap = parseFloat(window.getComputedStyle(car).rowGap) || 6;
          car.scrollBy({
            top: direction * (THUMB_SIZE + thumbGap),
            behavior: 'smooth'
          });
        });
        host.appendChild(button);
        return button;
      }

      var upArrow = createArrow(
        'ce-yg-desk-thumb-arrow-up',
        'Scroll thumbnails up',
        'M4.5 9.5 8 6l3.5 3.5',
        -1
      );
      var downArrow = createArrow(
        'ce-yg-desk-thumb-arrow-down',
        'Scroll thumbnails down',
        'M4.5 6.5 8 10l3.5-3.5',
        1
      );

      function metrics() {
        var viewportHeight = car.clientHeight || parseFloat(window.getComputedStyle(car).height) || 0;
        var thumbGap = parseFloat(window.getComputedStyle(car).rowGap) || 6;
        var count = thumbNodes(car).length;
        var contentHeight = Math.max(
          car.scrollHeight,
          count * THUMB_SIZE + Math.max(0, count - 1) * thumbGap
        );
        return {
          viewportHeight: viewportHeight,
          contentHeight: contentHeight,
          maxScroll: Math.max(0, contentHeight - viewportHeight),
          trackHeight: Math.max(0, (host.clientHeight || viewportHeight) - 48)
        };
      }

      function update() {
        var size = metrics();
        if (size.maxScroll <= 1 || size.trackHeight <= 0) {
          host.classList.remove('ce-yg-desk-has-scrollbar');
          upArrow.disabled = true;
          downArrow.disabled = true;
          bar.setAttribute('aria-valuemax', '0');
          bar.setAttribute('aria-valuenow', '0');
          return;
        }

        var handleHeight = Math.max(
          48,
          Math.min(96, size.trackHeight * size.viewportHeight / size.contentHeight)
        );
        var handleTop = (size.trackHeight - handleHeight) * car.scrollTop / size.maxScroll;
        host.classList.add('ce-yg-desk-has-scrollbar');
        upArrow.disabled = car.scrollTop <= 1;
        downArrow.disabled = car.scrollTop >= size.maxScroll - 1;
        handle.style.height = handleHeight + 'px';
        handle.style.transform = 'translateY(' + handleTop + 'px)';
        bar.setAttribute('aria-valuemax', String(Math.round(size.maxScroll)));
        bar.setAttribute('aria-valuenow', String(Math.round(car.scrollTop)));
      }

      if (car.getAttribute('data-ce-yg-desk-scrollbar') !== '1') {
        car.setAttribute('data-ce-yg-desk-scrollbar', '1');
        car.addEventListener('scroll', update, { passive: true });

        var dragging = false;
        var pointerId = null;
        var startY = 0;
        var startScroll = 0;

        bar.addEventListener('pointerdown', function (e) {
          if (e.pointerType === 'mouse' && e.button !== 0) return;
          var size = metrics();
          var trackHeight = bar.clientHeight;
          var handleHeight = handle.offsetHeight;
          if (size.maxScroll <= 1 || trackHeight <= handleHeight) return;

          e.preventDefault();
          if (e.target === handle) {
            dragging = true;
            pointerId = e.pointerId;
            startY = e.clientY;
            startScroll = car.scrollTop;
            bar.setPointerCapture(e.pointerId);
          } else {
            var trackTop = bar.getBoundingClientRect().top;
            var ratio = (e.clientY - trackTop - handleHeight / 2) / (trackHeight - handleHeight);
            car.scrollTop = Math.max(0, Math.min(1, ratio)) * size.maxScroll;
          }
        });

        bar.addEventListener('pointermove', function (e) {
          if (!dragging || e.pointerId !== pointerId) return;
          var size = metrics();
          var trackHeight = bar.clientHeight;
          var handleHeight = handle.offsetHeight;
          var scrollRange = trackHeight - handleHeight;
          if (scrollRange > 0) {
            car.scrollTop = startScroll + (e.clientY - startY) * size.maxScroll / scrollRange;
          }
        });

        bar.addEventListener(
          'wheel',
          function (e) {
            car.scrollTop += e.deltaY;
            e.preventDefault();
          },
          { passive: false }
        );

        bar.addEventListener('keydown', function (e) {
          var next;
          if (e.key === 'ArrowUp') next = car.scrollTop - THUMB_SIZE;
          else if (e.key === 'ArrowDown') next = car.scrollTop + THUMB_SIZE;
          else if (e.key === 'PageUp') next = car.scrollTop - car.clientHeight;
          else if (e.key === 'PageDown') next = car.scrollTop + car.clientHeight;
          else if (e.key === 'Home') next = 0;
          else if (e.key === 'End') next = car.scrollHeight;
          else return;
          e.preventDefault();
          car.scrollTop = next;
        });

        function endDrag(e) {
          if (!dragging || (e && e.pointerId !== pointerId)) return;
          dragging = false;
          pointerId = null;
        }
        bar.addEventListener('pointerup', endDrag);
        bar.addEventListener('pointercancel', endDrag);
        window.addEventListener('resize', function () {
          setTimeout(update, 180);
        });
      }

      update();
      window.requestAnimationFrame(update);
      setTimeout(update, 180);
      setTimeout(update, 500);
    }
  
    function verticalThumbs() {
      var car = qs('#opt-image-carousel');
      var $ = jq();
      if (!car) return false;
  
      /* Size while Magento layout is still original (before class adds rail) */
      lockSizesOnce();
  
      if ($ && $.fn && $(car).hasClass('slick-initialized')) {
        try {
          $(car).slick('unslick');
        } catch (e) {
          /* ignore */
        }
      }
  
      [].forEach.call(car.querySelectorAll('.slick-cloned, .slick-arrow'), function (el) {
        if (el && el.parentNode) el.parentNode.removeChild(el);
      });
  
      /* Force every thumb visible — slick leaves non-current slides display:none */
      [].forEach.call(car.querySelectorAll('.slick-slide, img'), function (el) {
        el.style.setProperty('display', 'block', 'important');
        el.style.setProperty('opacity', '1', 'important');
        el.style.setProperty('visibility', 'visible', 'important');
        el.style.removeProperty('width');
        el.style.removeProperty('height');
        el.classList.remove('slick-current', 'slick-active', 'slick-center');
      });
  
      reorderVideoSecond(car);
      bindThumbSwipe(car);
      bindThumbScrollbar(car);
  
      var main = qs('#main-image-carousel');
      if ($ && main && $(main).hasClass('slick-initialized')) {
        try {
          markActiveThumb($(main).slick('slickCurrentSlide') || 0);
          $(main)
            .off('afterChange.ceYgDesk')
            .on('afterChange.ceYgDesk', function (e, slick, current) {
              markActiveThumb(current);
            });
        } catch (e2) {
          markActiveThumb(0);
        }
      } else {
        markActiveThumb(0);
      }
  
      /* One reflow after size lock — avoids slick track offset / flicker loops */
      if ($ && main && $(main).hasClass('slick-initialized')) {
        setTimeout(function () {
          try {
            var cur = $(main).slick('slickCurrentSlide') || 0;
            $(main).slick('setPosition');
            $(main).slick('slickGoTo', cur, true);
          } catch (e3) {
            /* ignore */
          }
        }, 80);
      }
      return true;
    }
  
    function refreshFeaturesCarousel(host) {
      var $ = jq();
      var feat =
        (host && (qs('#product-features-carousel', host) || qs('.product-features-carousel', host))) ||
        qs('#product-features-carousel');
      if (!$ || !feat) return;
  
      /* Whole icons only — 5 when wide enough, else 4; list clips peeks */
      var list = feat.querySelector('.slick-list');
      var listW = (list && list.clientWidth) || (host && host.clientWidth) || 500;
      var SHOW = listW < 400 ? 4 : 5;
      var $feat = $(feat);
      var opts = {
        slidesToShow: SHOW,
        slidesToScroll: 1,
        infinite: true,
        arrows: true,
        dots: false,
        speed: 1000,
        cssEase: 'ease-out',
        prevArrow: '<div class="previous-button"><i class="fas fa-chevron-left"></i></div>',
        nextArrow: '<div class="next-button"><i class="fas fa-chevron-right"></i></div>',
        responsive: [
          { breakpoint: 1100, settings: { slidesToShow: SHOW, slidesToScroll: 1 } },
          { breakpoint: 480, settings: { slidesToShow: 4, slidesToScroll: 1 } },
          { breakpoint: 360, settings: { slidesToShow: 3, slidesToScroll: 1 } }
        ]
      };
      var reinited = false;
  
      function fitIcons() {
        try {
          if ($feat.hasClass('slick-initialized')) {
            if (!reinited) {
              $feat.slick('unslick');
              $feat.slick(opts);
              reinited = true;
            } else {
              $feat.slick('setPosition');
            }
          } else {
            $feat.slick(opts);
            reinited = true;
          }
        } catch (e1) {
          /* ignore */
        }
      }
  
      fitIcons();
      setTimeout(fitIcons, 50);
      setTimeout(fitIcons, 250);
    }
  
    /* Move Key Features under main image (Watch Videos position) */
    function moveKeyFeatures() {
      var wrap = qs('.images-wrapper');
      var right = qs('.product-right-wrapper');
      if (!wrap || !right) return false;
  
      var heading =
        right.querySelector(':scope > .icons-heading') ||
        qs('.ce-yg-desk-kf > .icons-heading') ||
        qs('.icons-heading');
      var icons =
        right.querySelector(':scope > .icons-wrapper') ||
        qs('.ce-yg-desk-kf > .icons-wrapper') ||
        qs('.icons-wrapper');
      if (!icons) return false;
  
      var host = qs('.' + KF_HOST);
      if (!host) {
        host = document.createElement('div');
        host.className = KF_HOST;
      }
  
      if (!heading) {
        heading = document.createElement('h2');
        heading.className = 'icons-heading';
        heading.textContent = 'Key Features';
      } else if (!String(heading.textContent || '').trim()) {
        heading.textContent = 'Key Features';
      }
  
      /* Heading first, then icons */
      if (heading.parentNode !== host || host.firstChild !== heading) {
        host.insertBefore(heading, host.firstChild);
      }
      if (icons.parentNode !== host) host.appendChild(icons);
      else if (heading.nextSibling !== icons) host.appendChild(icons);
  
      heading.style.setProperty('display', 'block', 'important');
      heading.style.setProperty('visibility', 'visible', 'important');
      heading.style.setProperty('opacity', '1', 'important');
      heading.style.setProperty('color', '#222222', 'important');
  
      var videoBtn = wrap.querySelector(':scope > .video-button');
      if (host.parentNode !== wrap) {
        if (videoBtn) wrap.insertBefore(host, videoBtn);
        else wrap.appendChild(host);
      }
  
      kfMoved = true;
      refreshFeaturesCarousel(host);
      return true;
    }
  
    function restoreKeyFeatures() {
      if (!kfMoved) return;
      var right = qs('.product-right-wrapper');
      var host = qs('.' + KF_HOST);
      if (!right || !host) {
        kfMoved = false;
        return;
      }
      var points = right.querySelector(':scope > .points');
      var heading = host.querySelector('.icons-heading');
      var icons = host.querySelector('.icons-wrapper');
      var insertBefore = points || null;
      if (heading) right.insertBefore(heading, insertBefore);
      if (icons) right.insertBefore(icons, insertBefore);
      if (host.parentNode) host.parentNode.removeChild(host);
      kfMoved = false;
    }
  
    /* Collapse Description — Plant Calendar stays open like Magento */
    function closeDefaultAccordions() {
      CLOSE_TABS.forEach(function (id) {
        var heading = document.getElementById(id);
        if (!heading || !/\btab-heading\b/.test(heading.className || '')) return;
        var content = heading.nextElementSibling;
        heading.classList.remove('active');
        if (content && /\btab-content\b/.test(content.className || '')) {
          content.classList.remove('active');
          content.style.display = 'none';
        }
      });
    }
  
    function apply() {
      document.documentElement.classList.add(ROOT);
      sized = false;
      lockSizesOnce(true);
      verticalThumbs();
      moveKeyFeatures();
      refreshMainCarousel();
      closeDefaultAccordions();
      setTimeout(closeDefaultAccordions, 300);
      setTimeout(closeDefaultAccordions, 1000);
      setTimeout(function () {
        if (!desk()) return;
        sized = false;
        lockSizesOnce(true);
        refreshMainCarousel();
        var host = qs('.' + KF_HOST);
        if (host) refreshFeaturesCarousel(host);
      }, 150);
    }
  
    function clear() {
      restoreKeyFeatures();
      document.documentElement.classList.remove(ROOT);
      document.documentElement.classList.remove(NARROW);
      document.documentElement.style.removeProperty('--ce-yg-desk-main');
      document.documentElement.style.removeProperty('--ce-yg-desk-thumb');
      document.documentElement.style.removeProperty('--ce-yg-desk-rail-width');
      document.documentElement.style.removeProperty('--ce-yg-desk-scrollbar-offset');
      document.documentElement.style.removeProperty('--ce-yg-desk-gallery-arrow-offset');
      document.documentElement.style.removeProperty('--ce-yg-desk-thumb-gap');
      document.documentElement.style.removeProperty('--ce-yg-desk-gap');
      document.documentElement.style.removeProperty('--ce-yg-desk-wrap');
      document.documentElement.style.removeProperty('--ce-yg-desk-gallery');
      document.documentElement.style.removeProperty('--ce-yg-desk-rail');
      document.documentElement.style.removeProperty('--ce-yg-desk-gutter');
      sized = false;
    }
  
    function go() {
      if (!desk()) {
        clear();
        return;
      }
  
      if (!qs('#opt-image-carousel') || !qs('#main-image-carousel')) {
        if (++tries < MAX) setTimeout(go, 250);
        return;
      }
  
      /* Key Features may load slightly later than the gallery */
      apply();
      if (!kfMoved && tries < MAX) {
        tries += 1;
        setTimeout(function () {
          if (desk()) moveKeyFeatures();
        }, 250);
      }
    }
  
    function onBp() {
      tries = 0;
      sized = false;
      go();
    }
  
    function onResize() {
      if (resizeTimer) clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        if (!desk()) {
          clear();
          return;
        }
        /* Recalc sizes within desktop range */
        sized = false;
        lockSizesOnce(true);
        refreshMainCarousel();
        var host = qs('.' + KF_HOST);
        if (host) refreshFeaturesCarousel(host);
      }, 150);
    }
  
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', go);
    } else {
      go();
    }
  
    if (window.matchMedia) {
      var mql = window.matchMedia(MQ);
      if (mql.addEventListener) mql.addEventListener('change', onBp);
      else if (mql.addListener) mql.addListener(onBp);
    }
    window.addEventListener('resize', onResize);
  })();

  