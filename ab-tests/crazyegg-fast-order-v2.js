/**
 * Crazy Egg — Fast Order v2
 * URL: https://www.yougarden.com/fast-order.htm
 *
 * Paste into Crazy Egg Variant → Custom JS
 * Pair with: crazyegg-fast-order-v2.css
 *
 * Changes vs control:
 * - Left-align Fast Order form; restyle rows (Load / qty / product)
 * - Inject product thumbnail when a code is loaded
 * - Right-hand YouGarden Discount Club promo (desktop)
 * - Club promo stacks under the form on mobile
 */
(function () {
  "use strict";

  var ATTR = "data-ce-fast-order-v2";
  var CLUB_URL = "/item-p-820001/yg-discount-club-annual-membership";
  var CLUB_LOGO = "/csp/yougdn/web/images/product/club/page_logo.png";
  var ST_AUTO = "ST007814";
  var ST_ONE = "ST003182";
  var IMG_BASE = "https://s3.amazonaws.com/YouGarden/Web/500x500/";
  var attempts = 0;
  var MAX = 40;

  function onFastOrderPage() {
    return /\/fast-order(?:\.htm)?\/?$/i.test(location.pathname || "");
  }

  function createClubPromo() {
    var promo = document.createElement("aside");
    promo.className = "ce-fo-club";
    promo.setAttribute("aria-label", "YouGarden Discount Club");
    promo.innerHTML =
      '<div class="ce-fo-club__top">' +
      '<img class="ce-fo-club__logo" src="' +
      CLUB_LOGO +
      '" alt="YouGarden Discount Club" width="92" height="70">' +
      '<p class="ce-fo-club__lead">Join our club &amp;<br><strong>Save £9.00</strong><br>on this order</p>' +
      "</div>" +
      '<div class="ce-fo-club__plans" role="radiogroup" aria-label="Club membership options">' +
      '<label class="ce-fo-club__plan is-selected">' +
      '<input type="radio" name="ce-fo-club-plan" value="' +
      ST_AUTO +
      '" checked>' +
      '<span class="ce-fo-club__plan-title">Auto Renewal</span>' +
      '<span class="ce-fo-club__plan-price">Now £10 <span>Per Year</span></span>' +
      '<span class="ce-fo-club__plan-was">Was £20</span>' +
      "</label>" +
      '<label class="ce-fo-club__plan">' +
      '<input type="radio" name="ce-fo-club-plan" value="' +
      ST_ONE +
      '">' +
      '<span class="ce-fo-club__plan-title">One Year</span>' +
      '<span class="ce-fo-club__plan-price">£20</span>' +
      '<span class="ce-fo-club__plan-was">No Auto Renew</span>' +
      "</label>" +
      "</div>" +
      '<div class="ce-fo-club__actions">' +
      '<a class="ce-fo-club__more" href="' +
      CLUB_URL +
      '">More Info</a>' +
      '<button type="button" class="ce-fo-club__atc">Add to Basket</button>' +
      "</div>" +
      '<p class="ce-fo-club__benefits">15% off all Plants &amp; Accessories <span aria-hidden="true">|</span> £20 Voucher <span aria-hidden="true">|</span> 2 × Free P&amp;P Vouchers</p>';

    var radios = promo.querySelectorAll('input[name="ce-fo-club-plan"]');
    Array.prototype.forEach.call(radios, function (radio) {
      radio.addEventListener("change", function () {
        Array.prototype.forEach.call(promo.querySelectorAll(".ce-fo-club__plan"), function (plan) {
          plan.classList.toggle("is-selected", plan.querySelector("input").checked);
        });
      });
    });

    promo.querySelector(".ce-fo-club__atc").addEventListener("click", function () {
      var selected = promo.querySelector('input[name="ce-fo-club-plan"]:checked');
      var stno = selected ? selected.value : ST_AUTO;
      addClub(stno);
    });

    return promo;
  }

  function addClub(stno) {
    /* Fast Order page rarely has doAjaxBag — fall back to club PDP */
    if (typeof window.doAjaxBag === "function") {
      var token = "";
      var nodes = document.querySelectorAll("[onclick*='doAjaxBag']");
      for (var i = 0; i < nodes.length; i++) {
        var m = (nodes[i].getAttribute("onclick") || "").match(
          /doAjaxBag\(\s*['\"]([^'\"]+)['\"]/
        );
        if (m && m[1]) {
          token = m[1];
          break;
        }
      }
      if (token) {
        window.doAjaxBag(token, stno, 1, "", "vieword");
        return;
      }
    }
    location.href = CLUB_URL;
  }

  function enhancePrice(info) {
    if (!info || info.querySelector(".ce-fo-price")) return;
    var priceEl = info.querySelector(".foPrice");
    if (!priceEl) return;

    var raw = (priceEl.textContent || "").replace(/\s+/g, " ").trim();
    if (!raw) return;

    /* Keep live node, wrap was/saving when present in text */
    var wasMatch = raw.match(/was\s*£?\s*([\d,.]+)/i);
    var saveMatch = raw.match(/Saving:?\s*£?\s*([\d,.]+)/i);
    var nowMatch = raw.match(/£\s*([\d,.]+)/);

    if (!wasMatch && !saveMatch) return;

    var wrap = document.createElement("div");
    wrap.className = "ce-fo-price";
    if (nowMatch) {
      var now = document.createElement("span");
      now.className = "ce-fo-price__now";
      now.textContent = "£" + nowMatch[1];
      wrap.appendChild(now);
    }
    if (wasMatch) {
      var was = document.createElement("span");
      was.className = "ce-fo-price__was";
      was.textContent = "was £" + wasMatch[1];
      wrap.appendChild(was);
    }
    if (saveMatch) {
      var save = document.createElement("span");
      save.className = "ce-fo-price__save";
      save.textContent = "Saving: £" + saveMatch[1];
      wrap.appendChild(save);
    }
    priceEl.style.display = "none";
    priceEl.parentNode.insertBefore(wrap, priceEl.nextSibling);
  }

  function addProductImages(form) {
    var rows = form.querySelectorAll(".foRow");
    Array.prototype.forEach.call(rows, function (row) {
      var codeInput = row.querySelector('.col1 input[name^="PNO"]');
      var info = row.querySelector(".col3 .foDescWrapper") || row.querySelector(".col3");
      var description = info && info.querySelector(".foDesc");
      if (!info || !description) return;

      var code = ((codeInput && codeInput.value) || "").trim().toUpperCase();
      if (!/^[A-Z0-9_-]+$/i.test(code)) return;

      enhancePrice(info);

      var current = info.querySelector(".ce-fo-product-image");
      if (current && current.getAttribute("data-product-code") === code) return;
      if (current) current.remove();

      var image = document.createElement("img");
      image.className = "ce-fo-product-image";
      image.setAttribute("data-product-code", code);
      image.alt = (description.textContent || "").replace(/\s+/g, " ").trim();
      image.loading = "lazy";
      image.decoding = "async";
      image.src = IMG_BASE + encodeURIComponent(code) + ".jpg";
      image.onerror = function () {
        if (image.getAttribute("data-fallback") !== "1") {
          image.setAttribute("data-fallback", "1");
          image.src = IMG_BASE + encodeURIComponent(code) + "_1.jpg";
        } else {
          image.remove();
        }
      };

      var descWrap = info.classList.contains("foDescWrapper")
        ? info
        : description.parentNode;
      if (descWrap && descWrap.firstChild) {
        descWrap.insertBefore(image, descWrap.firstChild);
      } else {
        info.insertBefore(image, info.firstChild);
      }
    });
  }

  function stylePlaceholders(form) {
    var inputs = form.querySelectorAll('.col1 input[name^="PNO"]');
    Array.prototype.forEach.call(inputs, function (input) {
      if (!input.getAttribute("placeholder")) {
        input.setAttribute("placeholder", "Input Number");
      }
    });
  }

  function init() {
    if (!onFastOrderPage()) return;
    if (document.documentElement.getAttribute(ATTR) === "1") return;

    var content = document.querySelector(".centralWrapper.text");
    var form = document.getElementById("fastOrderForm");
    var formWrapper = form && form.closest(".foWrapper");
    if (!content || !form || !formWrapper) {
      if (attempts < MAX) {
        attempts += 1;
        window.setTimeout(init, 200);
      }
      return;
    }

    document.documentElement.setAttribute(ATTR, "1");

    var layout = document.createElement("div");
    layout.className = "ce-fo-layout";

    /* Prefer empty native .foRight; otherwise build a two-col shell */
    var nativeRight = content.querySelector(".foRight");
    formWrapper.parentNode.insertBefore(layout, formWrapper);
    layout.appendChild(formWrapper);

    var club = createClubPromo();
    if (nativeRight && !nativeRight.querySelector(".ce-fo-club")) {
      layout.appendChild(nativeRight);
      nativeRight.appendChild(club);
      nativeRight.classList.add("ce-fo-right");
    } else {
      var right = document.createElement("div");
      right.className = "ce-fo-right";
      right.appendChild(club);
      layout.appendChild(right);
    }

    stylePlaceholders(form);
    addProductImages(form);

    if (window.MutationObserver) {
      var observer = new MutationObserver(function () {
        stylePlaceholders(form);
        addProductImages(form);
      });
      observer.observe(form, { childList: true, subtree: true });
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
