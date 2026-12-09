/**
 * Crazy Egg — Superior Plant Food (separate test)
 *
 * Paste into Crazy Egg Variant → Edit Script
 * Pair with: v5-spf.css → Edit CSS
 *
 * Shared SPF banner for club variants 1 & 2.
 * Desktop + tablet + mobile. Own data-ygspf / #ygspf-root
 * (can run alongside club variants).
 *
 * Images are inlined (data URI) – nothing to host. Only external request:
 * the Gelica webfont from Typekit.
 */
(function () {
  if (!/vieword\.csp/i.test(location.href || "")) return;

  var ATTR = "data-ygspf";
  var ST_SPF = "ST0021276";
  var PROD_SPF = "100201";
  var alreadyBooted =
    document.documentElement.getAttribute(ATTR) === "1" &&
    !!document.getElementById("ygspf-root");
  /* Blooming Fast logo – inlined (96×96 PNG, shown at 44px so it stays sharp on retina);
     no external hosting needed */
  var LOGO_BF = "data:image/png;base64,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";
  var tries = 0;
  var MAX = 40;
  var adding = false;

  function loadGelica() {
    if (document.querySelector('link[data-ygspf-gelica]')) return;
    var link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = "https://use.typekit.net/hrf1tkz.css";
    link.setAttribute("data-ygspf-gelica", "1");
    document.head.appendChild(link);
  }

  function mountPoint() {
    return (
      document.querySelector(".viewordLeftWrapper .buttonPromoWrapper") ||
      document.querySelector(".buttonPromoWrapper") ||
      document.querySelector(".viewordLeftWrapper table.mainTable") ||
      document.querySelector("table.mainTable")
    );
  }

  /* Already in bag as “Blooming Fast Pre-Delivery Plant Treatment” (100201). */
  function spfInBasket() {
    if (document.querySelector('a[href*="item-p-' + PROD_SPF + '"]')) return true;
    var scope =
      document.querySelector(".viewordLeftWrapper table.mainTable") ||
      document.querySelector("table.mainTable") ||
      document.querySelector(".viewordLeftWrapper");
    if (!scope) return false;
    var html = scope.innerHTML || "";
    return (
      html.indexOf("item-p-" + PROD_SPF) !== -1 ||
      html.indexOf("Product Code:" + PROD_SPF) !== -1 ||
      /Pre-Delivery Plant Treatment/i.test(html)
    );
  }

  function hideBanner() {
    var root = document.getElementById("ygspf-root");
    if (root && root.parentNode) root.parentNode.removeChild(root);
    /* Still flag so CSS keeps native .promoItemWrapper hidden */
    document.documentElement.setAttribute(ATTR, "1");
  }

  /* Native live SPF CTA — CSS hides .promoItemWrapper; we read its token. */
  function nativeSpfBuy() {
    return (
      document.querySelector(".buttonPromoWrapper .promoBuy") ||
      document.querySelector(".promoItemWrapper .promoBuy") ||
      document.querySelector(".mainButton.promoBuy")
    );
  }

  function spfToken() {
    var btn = nativeSpfBuy();
    var oc = (btn && btn.getAttribute("onclick")) || "";
    var m = oc.match(/doAjaxBag\(\s*['\"]([^'\"]+)['\"]/);
    if (m && m[1]) return m[1];
    /* Fallback: first token on the page */
    var nodes = document.querySelectorAll("[onclick*='doAjaxBag']");
    for (var i = 0; i < nodes.length; i++) {
      var o = nodes[i].getAttribute("onclick") || "";
      var mm = o.match(/doAjaxBag\(\s*['\"]([^'\"]+)['\"]/);
      if (mm && mm[1]) return mm[1];
    }
    return "";
  }

  function markAdding() {
    var cta = document.getElementById("ygspf-cta");
    if (!cta) return;
    cta.disabled = true;
    cta.setAttribute("aria-busy", "true");
    var line = cta.querySelector(".ygspf-cta-line");
    if (line) line.textContent = "Adding…";
  }

  function addSpf(e) {
    if (e) {
      e.preventDefault();
      e.stopPropagation();
      if (e.stopImmediatePropagation) e.stopImmediatePropagation();
    }
    if (adding) return;
    if (typeof window.doAjaxBag !== "function") return;

    var token = spfToken();
    if (!token) return;

    adding = true;
    markAdding();

    /*
     * Call doAjaxBag directly (same args as native .promoBuy).
     * Site success: scrollTop:0 + window.location=window.location.
     * With a #ce-abtest-… hash that self-assign can be a no-op, so the
     * basket table never refreshes — force reload if still here.
     */
    window.doAjaxBag(token, ST_SPF, 1, "", "vieword");
    setTimeout(hideBanner, 350);
    setTimeout(function () {
      try {
        location.reload();
      } catch (err) {}
    }, 700);
  }

  function insertAfter(anchor, node) {
    if (anchor.nextSibling) anchor.parentNode.insertBefore(node, anchor.nextSibling);
    else anchor.parentNode.appendChild(node);
  }


  /* Mobile (≤640px): banner sits just above the "You May Also Like" heading (#upsellsWrapper).
     If a club variant's card is also there, the banner goes directly above it (same order as
     desktop: plant food banner, then club card). Desktop/tablet: under the basket table. */
  var PLACE_MQ = "(max-width: 640px)";
  function clubRoot() {
    return (
      document.getElementById("ygbc5-root") ||
      document.getElementById("ygbc3-root") ||
      document.getElementById("ygbc4-root")
    );
  }
  function placeSpf() {
    var root = document.getElementById("ygspf-root");
    if (!root) return;
    var mob = !!(window.matchMedia && window.matchMedia(PLACE_MQ).matches);
    var up = document.getElementById("upsellsWrapper");
    if (mob && up && up.parentNode) {
      var club = clubRoot();
      var target = club && club.parentNode === up.parentNode && club.nextElementSibling === up ? club : up;
      if (root.nextElementSibling !== target) target.parentNode.insertBefore(root, target);
    } else {
      var anchor = mountPoint();
      if (!anchor) return;
      var c = clubRoot();
      if (c && c.parentNode === anchor.parentNode) {
        if (root.nextElementSibling !== c) c.parentNode.insertBefore(root, c);
      } else if (root.previousElementSibling !== anchor) {
        insertAfter(anchor, root);
      }
    }
  }
  function placeSoon() {
    placeSpf();
    setTimeout(placeSpf, 500);
    setTimeout(placeSpf, 1500);
    setTimeout(placeSpf, 3000);
  }

  function buildSpf() {
    var root = document.createElement("div");
    root.id = "ygspf-root";
    root.innerHTML =
      '<div id="ygspf">' +
      '<div id="ygspf-inner">' +
      '<div id="ygspf-brand">' +
      '<img id="ygspf-logo" src="' + LOGO_BF + '" alt="Blooming Fast" width="44" height="44">' +
      '<p id="ygspf-title">Superior <strong>Plant Food</strong></p>' +
      "</div>" +
      '<div id="ygspf-msg">For better results, treat your plants before we send them to you.</div>' +
      '<button type="button" id="ygspf-cta">' +
      '<span class="ygspf-cta-copy">' +
      '<span class="ygspf-cta-line">Add to Basket</span>' +
      '<span class="ygspf-cta-price">for Just £1</span>' +
      "</span></button>" +
      "</div></div>";
    return root;
  }

  /* Capture-phase delegation — survives CE DOM churn / nested span clicks */
  document.addEventListener(
    "click",
    function (e) {
      var t = e.target;
      if (!t) return;
      var cta =
        t.id === "ygspf-cta"
          ? t
          : t.closest
            ? t.closest("#ygspf-cta")
            : null;
      if (!cta) return;
      addSpf(e);
    },
    true
  );

  function go() {
    var anchor = mountPoint();
    if (!anchor) {
      if (++tries < MAX) setTimeout(go, 250);
      return;
    }

    if (spfInBasket()) {
      hideBanner();
      return;
    }

    if (!document.getElementById("ygspf-root")) {
      loadGelica();
      /* Prefer mounting before club root if both tests run */
      var club =
        document.getElementById("ygbc5-root") ||
        document.getElementById("ygbc3-root") ||
        document.getElementById("ygbc4-root");
      /* (only when the club card is still under the basket table – on mobile the club variants
         move their card down above "You May Also Like", and this banner stays put) */
      if (club && club.parentNode && club.parentNode === anchor.parentNode) club.parentNode.insertBefore(buildSpf(), club);
      else insertAfter(anchor, buildSpf());
    }
    document.documentElement.setAttribute(ATTR, "1");
    placeSoon();
  }

  if (window.matchMedia) {
    var placeMql = window.matchMedia(PLACE_MQ);
    if (placeMql.addEventListener) placeMql.addEventListener("change", placeSpf);
    else if (placeMql.addListener) placeMql.addListener(placeSpf);
  }

  if (alreadyBooted) {
    if (spfInBasket()) hideBanner();
    return;
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", go);
  else go();
})();
