/**
 * Crazy Egg — PDP Club popup (variant)
 *
 * Makes the existing Club price banner read as an interactive information link
 * and restyles its popup. The product add-to-basket control remains untouched.
 * The existing GTM/GA4 click tracking is preserved; this variant adds no duplicate
 * dataLayer events.
 *
 * Paste into Crazy Egg Variant → Custom JS. Pair with: crazyegg-pdp-club-banner.css
 * Control arm: no custom script or CSS.
 */
(function () {
  'use strict';

  var CTA_LABEL = 'Add to basket';
  var MARK = 'ce-ygc';
  // Stacked YouGarden Discount Club badge (same as the drawer / checkout), inlined so no hosting is needed
  var LOGO = 'data:image/png;base64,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';

  function qs(sel, root) { return (root || document).querySelector(sel); }

  function loadFont() {
    if (qs('link[href*="use.typekit.net/hrf1tkz.css"]')) return;
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = 'https://use.typekit.net/hrf1tkz.css';
    document.head.appendChild(link);
  }

  function tagBanner(wrapper) {
    if (wrapper.dataset.ceygc) return;
    wrapper.dataset.ceygc = '1';
    wrapper.classList.add('ce-ygc-banner');
    wrapper.setAttribute('role', 'button');
    wrapper.setAttribute('tabindex', '0');
    var price = qs('.club-price', wrapper);
    var label = price ? price.textContent.replace(/\s+/g, ' ').trim() : 'Club member price';
    wrapper.setAttribute('aria-label', label + '. Select for information about how to get this price.');
    wrapper.setAttribute('aria-haspopup', 'dialog');
    wrapper.setAttribute('aria-controls', 'club-popup');
    wrapper.setAttribute('aria-expanded', 'false');
    wrapper.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        (price || wrapper).click();
      }
    }, true);
  }

  function enhancePopup() {
    var pop = qs('#club-popup');
    if (!pop || pop.classList.contains('ce-ygc-pop')) return;
    pop.classList.add('ce-ygc-pop');
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-modal', 'true');
    pop.setAttribute('aria-hidden', 'true');

    var inner = qs('.inner', pop);
    var tw = qs('.text-wrapper', pop);
    var h2 = qs('h2', pop);
    if (h2) h2.id = h2.id || 'ce-ygc-pop-title';
    if (h2) pop.setAttribute('aria-labelledby', h2.id);

    if (inner && !qs('.ce-ygc-pop__head', inner)) {
      var head = document.createElement('div');
      head.className = 'ce-ygc-pop__head';
      head.innerHTML = '<img src="' + LOGO + '" alt="" width="120" height="89">';
      inner.insertBefore(head, inner.firstChild);
    }

    // benefit lines → tick list
    if (tw) {
      var lines = tw.querySelectorAll('.text');
      if (lines.length && !qs('.ce-ygc-pop__list', tw)) {
        var list = document.createElement('ul');
        list.className = 'ce-ygc-pop__list';
        lines[0].parentNode.insertBefore(list, lines[0]);
        for (var i = 0; i < lines.length; i++) {
          var li = document.createElement('li');
          li.className = 'text';
          li.innerHTML = lines[i].innerHTML;
          list.appendChild(li);
          lines[i].parentNode.removeChild(lines[i]);
        }
      }
    }

    var close = qs('.close', pop);
    if (close) {
      close.setAttribute('role', 'button');
      close.setAttribute('tabindex', '0');
      close.setAttribute('aria-label', 'Close');
      close.innerHTML = '&times;';
      close.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); close.click(); }
      });
    }

    var buy = qs('.buy', pop);
    if (buy) {
      buy.setAttribute('role', 'button');
      buy.setAttribute('tabindex', '0');
      buy.textContent = CTA_LABEL;
      buy.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); buy.click(); }
      });
    }
  }

  function wrapPopupOpen(wrapper) {
    var orig = window.showClubPopup;
    if (typeof orig !== 'function') return false;
    if (orig.__ceygc) return true;
    var wrapped = function () {
      var r = orig.apply(this, arguments);
      var pop = qs('#club-popup');
      var buy = pop && qs('.buy', pop);
      if (pop) pop.setAttribute('aria-hidden', 'false');
      wrapper.setAttribute('aria-expanded', 'true');
      if (buy) setTimeout(function () { buy.focus(); }, 450);
      return r;
    };
    wrapped.__ceygc = true;
    window.showClubPopup = wrapped;
    return true;
  }

  function wrapPopupClose(wrapper) {
    var orig = window.closeClubPopup;
    if (typeof orig !== 'function') return false;
    if (orig.__ceygc) return true;
    var wrapped = function () {
      var r = orig.apply(this, arguments);
      var pop = qs('#club-popup');
      if (pop) pop.setAttribute('aria-hidden', 'true');
      wrapper.setAttribute('aria-expanded', 'false');
      wrapper.focus();
      return r;
    };
    wrapped.__ceygc = true;
    window.closeClubPopup = wrapped;
    return true;
  }

  function init() {
    var wrapper = qs('.product-right-wrapper .club-price-wrapper') || qs('.club-price-wrapper');
    if (!wrapper) return false;
    document.documentElement.classList.add(MARK);
    loadFont();
    tagBanner(wrapper);
    enhancePopup();
    var openReady = wrapPopupOpen(wrapper);
    var closeReady = wrapPopupClose(wrapper);
    if (!document.documentElement.dataset.ceygcEscapeBound) {
      document.documentElement.dataset.ceygcEscapeBound = '1';
      document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        var pop = qs('#club-popup');
        if (pop && pop.style.display !== 'none' && typeof window.closeClubPopup === 'function') {
          window.closeClubPopup();
        }
      });
    }
    return openReady && closeReady;
  }

  if (!init()) {
    var tries = 0;
    var t = setInterval(function () {
      if (init() || ++tries > 40) clearInterval(t);
    }, 250);
  }
})();
