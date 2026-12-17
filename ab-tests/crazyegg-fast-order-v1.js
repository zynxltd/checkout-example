/**
 * Crazy Egg — Fast Order v1
 * Pair with: crazyegg-fast-order-v1.css
 */
(function () {
  'use strict';

  var ATTR = 'data-ce-fast-order-v1';
  var CLUB_URL = '/item-p-820001/yg-discount-club-annual-membership';
  var CLUB_LOGO = '/csp/yougdn/web/images/product/club/page_logo.png';
  var attempts = 0;

  function createClubPromo() {
    var promo = document.createElement('aside');
    promo.className = 'ce-fast-order-club';
    promo.setAttribute('aria-label', 'YouGarden Discount Club');
    promo.innerHTML =
      '<div class="ce-fast-order-club__header">' +
      '<img src="' + CLUB_LOGO + '" alt="YouGarden Discount Club" width="92" height="70">' +
      '<p>Join our club &amp;<br><strong>Save &pound;9.00</strong><br>on this order</p>' +
      '</div>' +
      '<ul class="ce-fast-order-club__benefits">' +
      '<li>15% off all Plants &amp; Accessories</li>' +
      '<li>&pound;20 in Product Vouchers</li>' +
      '<li>2 x Free P&amp;P Vouchers</li>' +
      '</ul>' +
      '<div class="ce-fast-order-club__plans">' +
      '<div><strong>&pound;10 / Year Auto-Renew</strong><small>Per year. Was &pound;20</small></div>' +
      '<div><strong>&pound;20 One-Off</strong><small>12 months, no renewal</small></div>' +
      '</div>' +
      '<a class="ce-fast-order-club__cta" href="' + CLUB_URL + '">Choose Membership</a>' +
      '<a class="ce-fast-order-club__more" href="' + CLUB_URL + '">More Info</a>';
    return promo;
  }

  function addProductImages(form) {
    var rows = form.querySelectorAll('.foRow');
    Array.prototype.forEach.call(rows, function (row) {
      var codeInput = row.querySelector('.col1 input[name^="PNO"]');
      var info = row.querySelector('.col3 .foDescWrapper');
      var description = info && info.querySelector('.foDesc');
      if (!info || !description) return;

      var code = (codeInput && codeInput.value || '').trim();
      if (!/^[a-z0-9_-]+$/i.test(code)) return;

      var current = info.querySelector('.ce-fast-order-product-image');
      if (current && current.getAttribute('data-product-code') === code) return;
      if (current) current.remove();

      var image = document.createElement('img');
      image.className = 'ce-fast-order-product-image';
      image.setAttribute('data-product-code', code);
      image.alt = description.textContent.trim();
      image.loading = 'lazy';
      image.decoding = 'async';
      image.src = 'https://s3.amazonaws.com/YouGarden/Web/500x500/' + encodeURIComponent(code) + '.jpg';
      image.onerror = function () {
        if (image.getAttribute('data-fallback') !== '1') {
          image.setAttribute('data-fallback', '1');
          image.src = 'https://s3.amazonaws.com/YouGarden/Web/500x500/' + encodeURIComponent(code) + '_1.jpg';
        } else {
          image.remove();
        }
      };
      info.insertBefore(image, info.firstChild);
    });
  }

  function init() {
    if (!/\/fast-order(?:\.htm)?\/?$/.test(window.location.pathname)) return;
    if (document.documentElement.getAttribute(ATTR) === '1') return;

    var content = document.querySelector('.centralWrapper.text');
    var form = document.getElementById('fastOrderForm');
    var formWrapper = form && form.closest('.foWrapper');
    if (!content || !form || !formWrapper) {
      if (attempts < 30) {
        attempts += 1;
        window.setTimeout(init, 200);
      } else {
        console.error('[CE Fast Order v1] Could not find the live fast-order form.');
      }
      return;
    }

    var layout = document.createElement('div');
    layout.className = 'ce-fast-order-layout';
    formWrapper.parentNode.insertBefore(layout, formWrapper);
    layout.appendChild(formWrapper);
    layout.appendChild(createClubPromo());
    document.documentElement.setAttribute(ATTR, '1');

    addProductImages(form);
    if (window.MutationObserver) {
      var observer = new MutationObserver(function () {
        addProductImages(form);
      });
      observer.observe(form, { childList: true, subtree: true });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
