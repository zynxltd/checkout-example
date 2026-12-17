/**
 * Crazy Egg — Basket Club V4 (all devices)
 *
 * Paste into Crazy Egg Variant → Edit Script
 * Pair with: v4.css → Edit CSS
 *
 *   641+  — two-panel (save | benefits + pills)
 *   ≤640  — badge + headline → benefits → pills → Find Out More
 *
 * Images are embedded (data URIs) – no external hosting needed.
 * Cleaned 25 Nov 2026: correct club SKUs (ST0007014 / ST0003182), mobile badge embedded (it
 * still pointed at a local .test domain visitors can't reach), run-once guard.
 */
(function () {
  if (!/vieword\.csp/i.test(location.href || "")) return;

  var ATTR = "data-ygbc4";
  var LAYOUT = "data-ygbc4-layout";
  if (document.documentElement.getAttribute("data-ygbc4-init") === "1") return;
  document.documentElement.setAttribute("data-ygbc4-init", "1");

  var LOGO_C = "data:image/png;base64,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";
  var LOGO_SIDE = "data:image/png;base64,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";
  var LOGO_BADGE_M = "data:image/png;base64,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"; /* same artwork as the old mobile badge, higher resolution */
  var INFO_URL = "/item-p-820001/yg-discount-club-1-year-membership";
  /* Live club SKUs (checked on /item-p-820001 – 25 Nov 2026): auto-renew + one year */
  var ST_AUTO = "ST0007014";
  var ST_ONE = "ST0003182";
  var MQ = "(max-width: 640px)";
  var tries = 0;
  var MAX = 40;
  var mountedLayout = null;

  /* Green circle + purple basket with + */
  var PLUS_SVG =
    '<svg class="ygbc4-plus" viewBox="0 0 36 36" width="32" height="32" aria-hidden="true">' +
    '<circle cx="18" cy="18" r="18" fill="#c5e085" style="fill:#c5e085"/>' +
    /* basket body */
    '<path style="fill:#7b277b" d="M10.2 14.2h15.6l-1.15 11.1c-.12 1.15-1.1 2-2.25 2H13.6c-1.15 0-2.13-.85-2.25-2L10.2 14.2z"/>' +
    /* handle arc */
    '<path d="M13.2 14.2c0-3.2 2.15-5.2 4.8-5.2s4.8 2 4.8 5.2" fill="none" stroke="#7b277b" stroke-width="2.4" stroke-linecap="round" style="stroke:#7b277b"/>' +
    /* plus */
    '<path style="fill:#c5e085" d="M17.05 17.6h1.9v7.2h-1.9z"/>' +
    '<path style="fill:#c5e085" d="M14.4 20.25h7.2v1.9h-7.2z"/>' +
    "</svg>";

  function isMob() {
    return !!(window.matchMedia && window.matchMedia(MQ).matches);
  }

  function loadGelica() {
    if (document.querySelector('link[data-ygbc4-gelica]')) return;
    var link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = "https://use.typekit.net/hrf1tkz.css";
    link.setAttribute("data-ygbc4-gelica", "1");
    document.head.appendChild(link);
  }

  function text(el) {
    return ((el && el.textContent) || "").replace(/\s+/g, " ").trim();
  }

  /** Live club saving from basket summary — never hardcode the amount. */
  function getSaving(wrap) {
    wrap =
      wrap ||
      document.querySelector(".viewordRightWrapper .clubSavingWrapper") ||
      document.querySelector(".clubSavingWrapper");
    if (!wrap) return "£9.00";
    var candidates = [
      wrap.querySelector(".clubSaving"),
      wrap.querySelector("[class*='clubSaving']"),
      wrap.querySelector("a"),
      wrap
    ];
    var i, raw, m, best = null, bestVal = -1, val;
    for (i = 0; i < candidates.length; i++) {
      raw = text(candidates[i]);
      if (!raw) continue;
      /* Prefer the largest £ amount (live save can be £110+; ignore tiny noise) */
      var re = /£\s*([\d,]+(?:\.\d{1,2})?)/g;
      while ((m = re.exec(raw))) {
        val = parseFloat(m[1].replace(/,/g, ""));
        if (!isNaN(val) && val > bestVal) {
          bestVal = val;
          best = "£" + m[1].replace(/,/g, "");
        }
      }
    }
    return best || "£9.00";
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

  function addClub(stno) {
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
    var root = document.getElementById("ygbc4-root");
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
      document.querySelector(".clubSavingWrapper") ||
      (function () {
        var right = document.querySelector(".viewordRightWrapper");
        if (!right) return null;
        var link =
          right.querySelector("a[href*='discount-club']") ||
          right.querySelector("a[href*='820001']") ||
          right.querySelector("a[href*='820005']");
        return link ? link.closest("div") || link.parentElement : null;
      })()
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
    if (wrap.getAttribute("data-ygbc4-side") !== "6" || !wrap.querySelector("#ygbc4-side-save")) {
      restyleSidebar(wrap);
    }
  }

  function bindPills(root) {
    Array.prototype.forEach.call(root.querySelectorAll(".ygbc4-pill"), function (btn) {
      btn.addEventListener("click", function () {
        addClub(btn.getAttribute("data-stno") || ST_AUTO);
      });
    });
  }

  /* Desktop / tablet — two-panel */
  function buildDesk(saving) {
    var root = document.createElement("div");
    root.id = "ygbc4-root";
    root.setAttribute("data-layout", "desk");
    root.innerHTML =
      '<div id="ygbc4-inner">' +
      '<div id="ygbc4-left">' +
      '<img id="ygbc4-logo" src="' +
      LOGO_C +
      '" alt="YouGarden Discount Club" width="56" height="50">' +
      '<div id="ygbc4-copy">' +
      '<p id="ygbc4-eyebrow">Join our club &amp;</p>' +
      '<p id="ygbc4-save">Save ' +
      saving +
      "</p>" +
      '<p id="ygbc4-sub">on this order</p>' +
      "</div>" +
      '<a id="ygbc4-more" href="' +
      INFO_URL +
      '">More Info Here</a>' +
      "</div>" +
      '<div id="ygbc4-right">' +
      '<p id="ygbc4-benefits">Sign Up Today for 15% Off All Plants &amp; Accessories,<br>£20 in Product Vouchers, Free P&amp;P Vouchers &amp; More!</p>' +
      '<div id="ygbc4-actions">' +
      '<button type="button" class="ygbc4-pill" data-stno="' +
      ST_AUTO +
      '">' +
      '<span class="ygbc4-pill-text">Auto Renewal <strong>Now £10</strong> Per Year <span class="ygbc4-was">Was £20</span></span>' +
      PLUS_SVG +
      "</button>" +
      '<button type="button" class="ygbc4-pill" data-stno="' +
      ST_ONE +
      '">' +
      '<span class="ygbc4-pill-text">12 Month Membership <strong>£20</strong> (No Auto Renewal)</span>' +
      PLUS_SVG +
      "</button>" +
      "</div></div></div>";
    bindPills(root);
    return root;
  }

  /* Mobile — badge | headline → benefits → pills → Find Out More */
  function buildMob(saving) {
    var root = document.createElement("div");
    root.id = "ygbc4-root";
    root.setAttribute("data-layout", "mob");
    root.innerHTML =
      '<div id="ygbc4-card">' +
      '<div id="ygbc4-panel">' +
      '<div id="ygbc4-head">' +
      '<img id="ygbc4-logo-m" src="' +
      LOGO_BADGE_M +
      '" alt="YouGarden Discount Club" width="151" height="42">' +
      '<p id="ygbc4-title">' +
      '<span id="ygbc4-title-line1">Join the Club &amp; Save</span>' +
      '<span id="ygbc4-title-line2"><span id="ygbc4-save">' +
      saving +
      "</span> on this order</span>" +
      "</p>" +
      "</div>" +
      '<p id="ygbc4-benefits">Sign Up Today for 15% Off All Plants &amp; Accessories, £20 in Product Vouchers, Free P&amp;P Vouchers &amp; More!</p>' +
      '<div id="ygbc4-actions">' +
      '<button type="button" class="ygbc4-pill" data-stno="' +
      ST_AUTO +
      '">' +
      '<span class="ygbc4-pill-text">Auto Renewal <strong>Now £10</strong> Per Year <span class="ygbc4-was">Was £20</span></span>' +
      PLUS_SVG +
      "</button>" +
      '<button type="button" class="ygbc4-pill" data-stno="' +
      ST_ONE +
      '">' +
      '<span class="ygbc4-pill-text">12 Month Membership <strong>£20</strong> (No Auto Renewal)</span>' +
      PLUS_SVG +
      "</button>" +
      "</div></div>" +
      '<a id="ygbc4-more" href="' +
      INFO_URL +
      '">Find Out More</a>' +
      "</div>";
    bindPills(root);
    return root;
  }

  function clearRoot() {
    var existing = document.getElementById("ygbc4-root");
    if (existing && existing.parentNode) existing.parentNode.removeChild(existing);
    mountedLayout = null;
  }

  function mount(layout) {
    var club = findClubWrap();
    var anchor = mountPoint();
    if (!club) return false;

    var saving = getSaving(club);

    if (clubAlreadyInBasket()) {
      restyleSidebar(club);
      document.documentElement.setAttribute(ATTR, "1");
      document.documentElement.setAttribute(LAYOUT, layout);
      ensureSidebar();
      return true;
    }
    if (!anchor) return false;

    if (mountedLayout !== layout) clearRoot();
    if (!document.getElementById("ygbc4-root")) {
      loadGelica();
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
    setTimeout(ensureSidebar, 3000);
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
    document.documentElement.removeAttribute(LAYOUT);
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
