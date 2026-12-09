/**
 * Crazy Egg — Basket Club V3 (all devices) — Variant 1
 *
 * Paste into Crazy Egg Variant → Edit Script
 * Pair with: v3.css → Edit CSS
 *
 *   ≤640  — logo + overlapping purple banner → radios + ATC
 *   641+  — logo/banner + 1×3 (tablet styles in CSS)
 * SPF is a separate test: v5-spf.css + v5-spf.js
 *
 * Images are embedded (data URIs) – no external hosting needed.
 * Cleaned 25 Nov 2026: correct club SKUs (ST0007014 / ST0003182), embedded images (the old
 * BASE pointed at a local .test domain visitors can't reach), sharper 2x logo, sidebar width
 * no longer frozen in px, run-once guard.
 */
(function () {
  if (!/vieword\.csp/i.test(location.href || "")) return;

  var ATTR = "data-ygbc3";
  var LAYOUT = "data-ygbc3-layout";
  if (document.documentElement.getAttribute("data-ygbc3-init") === "1") return;
  document.documentElement.setAttribute("data-ygbc3-init", "1");

  /* Embedded images (YouGarden Discount Club artwork) */
  var LOGO = "data:image/png;base64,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";
  var LOGO_SIDE = "data:image/png;base64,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";
  var INFO_URL = "/item-p-820001/yg-discount-club-1-year-membership";
  /* Live club SKUs (checked on /item-p-820001 – 25 Nov 2026): auto-renew + one year */
  var ST_AUTO = "ST0007014";
  var ST_ONE = "ST0003182";
  var MQ = "(max-width: 640px)";
  var tries = 0;
  var MAX = 40;
  var mountedLayout = null;

  function isMob() {
    return !!(window.matchMedia && window.matchMedia(MQ).matches);
  }

  function loadGelica() {
    if (document.querySelector('link[data-ygbc3-gelica]')) return;
    var link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = "https://use.typekit.net/hrf1tkz.css";
    link.setAttribute("data-ygbc3-gelica", "1");
    document.head.appendChild(link);
  }

  function text(el) {
    return ((el && el.textContent) || "").replace(/\s+/g, " ").trim();
  }

  function getSaving(wrap) {
    wrap =
      wrap ||
      document.querySelector(".viewordRightWrapper .clubSavingWrapper") ||
      document.querySelector(".clubSavingWrapper");
    if (!wrap) return "£9.00";
    var nodes = [wrap.querySelector(".clubSaving"), wrap.querySelector("a"), wrap];
    for (var i = 0; i < nodes.length; i++) {
      var raw = text(nodes[i]);
      if (!raw) continue;
      var m = raw.match(/£\s*([\d,]+(?:\.\d{1,2})?)/);
      if (m) return "£" + m[1].replace(/,/g, "");
    }
    return "£9.00";
  }

  function getToken() {
    var nodes = document.querySelectorAll("[onclick*='doAjaxBag']");
    for (var i = 0; i < nodes.length; i++) {
      var oc = nodes[i].getAttribute("onclick") || "";
      var m = oc.match(/doAjaxBag\(\s*['\"]([^'\"]+)['\"]/);
      if (m && m[1]) return m[1];
    }
    return "";
  }

  function clubAlreadyInBasket() {
    var table = document.querySelector("table.mainTable");
    if (!table) return false;
    return /ST0007014|ST0003182|Discount Club|820001|820005/i.test(
      table.innerText || ""
    );
  }

  function mountPoint() {
    return (
      document.querySelector(".viewordLeftWrapper .buttonPromoWrapper") ||
      document.querySelector(".buttonPromoWrapper") ||
      document.querySelector(".viewordLeftWrapper table.mainTable") ||
      document.querySelector("table.mainTable")
    );
  }

  function addToBasket(stno) {
    var token = getToken();
    if (!token || typeof window.doAjaxBag !== "function") {
      location.href = INFO_URL;
      return;
    }
    window.doAjaxBag(token, stno, 1, "", "vieword");
  }

  function insertAfter(anchor, node) {
    if (anchor.nextSibling) anchor.parentNode.insertBefore(node, anchor.nextSibling);
    else anchor.parentNode.appendChild(node);
  }

  /* Mobile (≤640px): the club card sits just above the "You May Also Like" heading
     (#upsellsWrapper, right-hand column) instead of under the basket table.
     Desktop/tablet: back in its normal place after the basket table. */
  var PLACE_MQ = "(max-width: 640px)";
  function placeRoot() {
    var root = document.getElementById("ygbc3-root");
    if (!root) return;
    var mob = !!(window.matchMedia && window.matchMedia(PLACE_MQ).matches);
    var up = document.getElementById("upsellsWrapper");
    if (mob && up && up.parentNode) {
      if (root.nextElementSibling !== up) up.parentNode.insertBefore(root, up);
      root.setAttribute("data-place", "upsells");
    } else {
      var a = mountPoint();
      /* only move it back if it's in the other column – the plant food banner may sit
         between the basket table and this card, which is fine */
      if (a && a !== root && root.parentNode !== a.parentNode) insertAfter(a, root);
      root.setAttribute("data-place", "basket");
    }
  }
  function placeSoon() {
    placeRoot();
    setTimeout(placeRoot, 500);
    setTimeout(placeRoot, 1500);
    setTimeout(placeRoot, 3000);
  }

  function findClubWrap() {
    return (
      document.querySelector(".viewordRightWrapper .clubSavingWrapper") ||
      document.querySelector(".clubSavingWrapper")
    );
  }

  /* The site's own "Join Our Club Today And Save: £X" box in the right column is left exactly as
     the site renders it (no restyle, not hidden). Kept as a stub so existing calls still work. */
  function restyleSidebar(wrap) {
    return !!(wrap || findClubWrap());
  }

  function ensureSidebar() {
    var wrap = findClubWrap();
    if (!wrap) return;
    if (wrap.getAttribute("data-ygbc3-side") !== "5" || !wrap.querySelector("#ygbc3-side-save")) {
      restyleSidebar(wrap);
    }
  }

  function bindOpts(root, selectedClass) {
    var opts = root.querySelectorAll("#ygbc3-opt-auto, #ygbc3-opt-one");
    function sync() {
      Array.prototype.forEach.call(opts, function (card) {
        var input = card.querySelector("input");
        card.classList.toggle(selectedClass, !!(input && input.checked));
      });
    }
    Array.prototype.forEach.call(opts, function (card) {
      card.addEventListener("click", function (e) {
        e.preventDefault();
        var input = card.querySelector("input");
        if (input) input.checked = true;
        sync();
      });
    });
    root.addEventListener("change", sync);
    root.querySelector("#ygbc3-atc").addEventListener("click", function (e) {
      e.preventDefault();
      var checked = root.querySelector('input[name="ygbc3-plan"]:checked');
      addToBasket(checked ? checked.value : ST_AUTO);
    });
  }

  /* Desktop / tablet — logo | banner + 1×3 */
  function buildDesk(saving) {
    var root = document.createElement("div");
    root.id = "ygbc3-root";
    root.setAttribute("data-layout", "desk");
    root.innerHTML =
      '<div id="ygbc3-top">' +
      '<span id="ygbc3-logo-wrap">' +
      '<img id="ygbc3-logo" src="' +
      LOGO +
      '" alt="YouGarden Discount Club" width="184" height="137">' +
      "</span>" +
      '<div id="ygbc3-banner">' +
      '<div id="ygbc3-copy">' +
      '<p id="ygbc3-title">Join the YouGarden Club &amp; <span id="ygbc3-save">Save ' +
      saving +
      "</span> on this order</p>" +
      '<p id="ygbc3-benefits">' +
      "<span>15% off all Plants &amp; Accessories</span>" +
      '<span class="ygbc3-sep" aria-hidden="true"></span>' +
      "<span>£20 in Product Vouchers</span>" +
      '<span class="ygbc3-sep" aria-hidden="true"></span>' +
      "<span>2 x Free P&amp;P Vouchers</span>" +
      "</p></div></div></div>" +
      '<div id="ygbc3-body" role="radiogroup" aria-label="Club membership options">' +
      '<label id="ygbc3-opt-auto" class="ygbc3-is-selected">' +
      '<input type="radio" name="ygbc3-plan" value="' +
      ST_AUTO +
      '" checked>' +
      '<span class="ygbc3-radio" aria-hidden="true"></span>' +
      '<span class="ygbc3-opt-text">' +
      '<span class="ygbc3-opt-main">£10 / Year Auto-Renew</span>' +
      '<span class="ygbc3-opt-meta">Per Year <span class="ygbc3-was">Was £20</span></span>' +
      "</span></label>" +
      '<label id="ygbc3-opt-one">' +
      '<input type="radio" name="ygbc3-plan" value="' +
      ST_ONE +
      '">' +
      '<span class="ygbc3-radio" aria-hidden="true"></span>' +
      '<span class="ygbc3-opt-text">' +
      '<span class="ygbc3-opt-main">£20 One-Off</span>' +
      '<span class="ygbc3-opt-meta">12 months | No Renewal</span>' +
      "</span></label>" +
      '<div id="ygbc3-cta">' +
      '<button type="button" id="ygbc3-atc">Add to Basket</button>' +
      '<a id="ygbc3-more" href="' +
      INFO_URL +
      '">More Info</a>' +
      "</div></div>";

    bindOpts(root, "ygbc3-is-selected");
    return root;
  }

  /* Mobile — logo overlapping banner → compact radios + ATC */
  function buildMob(saving) {
    var root = document.createElement("div");
    root.id = "ygbc3-root";
    root.setAttribute("data-layout", "mob");
    root.innerHTML =
      '<div id="ygbc3-top">' +
      '<span id="ygbc3-logo-wrap">' +
      '<img id="ygbc3-logo" src="' +
      LOGO +
      '" alt="YouGarden Discount Club" width="148" height="110">' +
      "</span>" +
      '<div id="ygbc3-banner"><div id="ygbc3-copy">' +
      '<p id="ygbc3-title">Join the Club &amp; <span id="ygbc3-save">Save ' +
      saving +
      " Today!</span></p>" +
      '<p id="ygbc3-benefits">' +
      "<span>15% off all Plants &amp; Accessories</span>" +
      '<span class="ygbc3-br">' +
      "<span>£20 Voucher</span>" +
      '<span class="ygbc3-sep" aria-hidden="true"></span>' +
      "<span>2 x Free P&amp;P Vouchers</span>" +
      "</span></p>" +
      "</div></div></div>" +
      '<div id="ygbc3-body" role="radiogroup" aria-label="Club membership options">' +
      '<label id="ygbc3-opt-auto" class="ygbc3-is-selected" data-stno="' +
      ST_AUTO +
      '">' +
      '<input type="radio" name="ygbc3-plan" value="' +
      ST_AUTO +
      '" checked>' +
      '<span class="ygbc3-radio" aria-hidden="true"></span>' +
      '<span class="ygbc3-opt-text">' +
      '<span class="ygbc3-opt-title">Auto Renew</span>' +
      '<span class="ygbc3-opt-price">£10</span>' +
      '<span class="ygbc3-opt-meta">Per year <span class="ygbc3-was">Was £20</span></span>' +
      "</span></label>" +
      '<label id="ygbc3-opt-one" data-stno="' +
      ST_ONE +
      '">' +
      '<input type="radio" name="ygbc3-plan" value="' +
      ST_ONE +
      '">' +
      '<span class="ygbc3-radio" aria-hidden="true"></span>' +
      '<span class="ygbc3-opt-text">' +
      '<span class="ygbc3-opt-title">One-Off</span>' +
      '<span class="ygbc3-opt-price">£20</span>' +
      '<span class="ygbc3-opt-meta">12 Months<br>No Renewal</span>' +
      "</span></label>" +
      '<div id="ygbc3-cta">' +
      '<button type="button" id="ygbc3-atc">Add to Basket</button>' +
      '<a id="ygbc3-more" href="' +
      INFO_URL +
      '">More Info</a>' +
      "</div></div>";

    bindOpts(root, "ygbc3-is-selected");
    return root;
  }

  function clearRoot() {
    var existing = document.getElementById("ygbc3-root");
    if (existing && existing.parentNode) existing.parentNode.removeChild(existing);
    mountedLayout = null;
  }

  function mount(layout) {
    var club = findClubWrap();
    var anchor = mountPoint();
    if (!club) return false;
    if (clubAlreadyInBasket()) {
      restyleSidebar(club);
      document.documentElement.setAttribute(ATTR, "1");
      document.documentElement.setAttribute(LAYOUT, layout);
      ensureSidebar();
      return true;
    }
    if (!anchor) return false;

    if (mountedLayout !== layout) clearRoot();
    if (!document.getElementById("ygbc3-root")) {
      loadGelica();
      var saving = getSaving(club);
      insertAfter(anchor, layout === "mob" ? buildMob(saving) : buildDesk(saving));
      mountedLayout = layout;
    }
    placeSoon();

    restyleSidebar(club);
    document.documentElement.setAttribute(ATTR, "1");
    document.documentElement.setAttribute(LAYOUT, layout);
    ensureSidebar();
    setTimeout(ensureSidebar, 500);
    setTimeout(ensureSidebar, 1500);
    return true;
  }

  function go() {
    var layout = isMob() ? "mob" : "desk";
    if (mount(layout)) return;
    if (++tries < MAX) setTimeout(go, 250);
  }

  function onBreakpointChange() {
    tries = 0;
    clearRoot();
    document.documentElement.removeAttribute(ATTR);
    go();
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", go);
  else go();

  if (window.matchMedia) {
    var mql = window.matchMedia(MQ);
    if (mql.addEventListener) mql.addEventListener("change", onBreakpointChange);
    else if (mql.addListener) mql.addListener(onBreakpointChange);
  }
})();
