/**
 * Crazy Egg — Basket Club V5 (all devices) — Variant 2
 *
 * Paste into Crazy Egg Variant → Edit Script
 * Pair with: v5.css → Edit CSS
 *
 * Desktop/tablet: 3-col (logo | benefits | radios)
 * Mobile ≤640: lead | radios+ATC
 * SPF is a separate test: v5-spf.css + v5-spf.js
 *
 * Images are embedded (data URIs) – no external hosting needed.
 * Cleaned 25 Nov 2026: correct club SKUs (ST0007014 / ST0003182), embedded images (the old
 * BASE pointed at a local .test domain visitors can't reach), mobile badge uses the sharper
 * sidebar artwork, sidebar width no longer frozen in px.
 */

(function () {
  if (!/vieword\.csp/i.test(location.href || "")) return;
  if (document.documentElement.getAttribute("data-ygbc5-init") === "1") return;
  document.documentElement.setAttribute("data-ygbc5-init", "1");

  var ATTR = "data-ygbc5";
  /* Embedded images (YouGarden Discount Club artwork + benefit icons) */
  var LOGO_C = "data:image/png;base64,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";
  var LOGO_SIDE = "data:image/png;base64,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";
  var LOGO_BADGE_M = LOGO_SIDE; /* same artwork as the old mobile badge, higher resolution */
  var ICO_PLANT = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADgAAABPCAYAAAC+oQZnAAAE80lEQVR42tVc73XbOAxH/Pw92sDa4LRBtMGpE1Sd4LzBKRt4g6oTnDpBmQmqbMBMcMwEvA+leijKPyApUTLe40us0DR/BPADSDB+0FrDnUoFAB0ANKg9kj7PD3cGsDagegD4g9H/7V4AtgBwBYA/Q4AAQALA0/LgfAfABjxhJO8AIEybzc/lPd+WPkcF2ADAzQHsCwBMpoVkPiLAAQD+tmjrZppiaH0RdT4YKwoLeTwzgR1ag40Bh2n+1TCmTPDbReTpoOCezXMJaaHkJ8C9w4QN3CcAGDPGxIAezgfwuUdEJK2h/JywgmMi7GmiE9FclwlusYifBLMnQBq8P6FAvSpA0FqXbrXWWun/ZVxxbInGbbXWuwAc0SSU1roK9G+11h1z4bBUWms4G2dviXolaWvuBj6i19dAAO8B4DOTXVsSQ9Viokr7RWmtJ611z1jtUBvQuDLQtyfzCJnyhPrelueAHgoziDBNOgCPi31n+kgfMMsYcBXp32CAM0VN3tiav1HAAg/EaI3NRxz9sFXNDMu5uiwDzOSXgYDh8IJMdGACxJOYPJqQZLJVpGUMFCA2h5o52ZYMKhgTwex5dfQRxPebyIX7jZWXXxTDL2yrPUaYkqAxirSby48Cc1A+a6KrOyUQR0806eqnPP5HSYW70FMoptomWWWCdPkkFp8WxoTPdJq97UP6ABNyfKyJADhFMqaNkZ2WY5vgHBhUOMgIM6BgAuwS/I6GEW+65/KDNjCwcuSHvYeRKcAgQVhaZwHnXRRXPBEe1poDZCAdiYMgmpoi491gSSGDGvdpoPWAFB6QV4epTyTQa8ZnLZY1p4BzbZcEc1VHB8jGQSaDI7cVEVmTjwPYABtGShUCadNM5wBYM/LeRWvX2BDGiTFjAkhpAVg5Ju3buSx9bqlbNe7EJ2YatviGcPiW0HyRxqyz9qAxxwvSc3SA2VU5NAgWsrBpc4jchmUBXMxVESfvGQGYAqwtGupMn3qrM6CYkzAXow3G+VuicZqZDMykfBeAWEsj4xzHls3IhN1CdsupTbSm1aTgUQPABRUre3Nq/Q86oq+KHTFvtHID0aLc6KB3Uw2GRBpNviGNAgB8YJafV5HTxvUHIOBgpRoEW86MEleDfvr62J7b5N+I+b07Kk7KLOCc6oN9ICgfRa4pPmi75VBSXlAp7JHR/yHWRFvyYcJiHjGFyjnxhoSreFOjiz7ZPjiUJgUGM8ujsOghJASwPej9NVwHjAYo70hBKhdgBce8M8pWxtnBevhqx+gA23gWwJcY7A4Qv+kCAN8PbKJzionOHOc9gLxyQphrN1GZfdxAsomXlQM3V3qUtL+a1/Ma+8HOUxUq2URCyRy01sE4ON+j38UEenmQwP8UE/tiU7WXg8VFsTZA5bjNt0dq9r7FkcW8M8AsTjgxtyh7mmhbEuAT7HP1OYlguACFJxeEQhfXk0/kThGnW3sBrHO2cqcE5y5NNJcSAOVOGozava8FsNnJPNWWAOedNFjnHvmnaPCyk4nKUhosmXTXpQBSJy+R0VTEWuatAZYmmobEYbU1wNKxsFtj431K3Ic1BcD16PWYOlBMCbuCX4uXX+HH/9aKDB9rCHEt325wIb7flAAIBtBfBcPEW+7/FZ4S6u5fCwB7hx9XUJrcg6/UWxYt+qKMp8xKLvZvRb7VIFvWvEZSO9I4tefx43/+tYGjkqFhvwAAAABJRU5ErkJggg==";
  var ICO_VOUCHER = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAF4AAABNCAMAAAAYTiNpAAADAFBMVEX///////////////////////////////8AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAcSv+CAAABAHRSTlMA/MoqqWlKigAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAh3s6rQAAAvBJREFUeNq1WdliwyAMKz7//4+bk8PclOZl6bY4QpZlQz+fhUuU8fOvS9x56Z+ik3P/i49wRAY+48v+6FdcPm70+PkfYu6sHquAzcScwen9tJt+T0wQkOwlBmK576SfE2I8PZvo15QY/zvaJnabSdmVW3nq1KGhRrcRI2c4Z1S6zQWeeJC8lDcpRv0tx+Fljwu8YSCmn0wqVomhJJtuH3q2YsfobfJrTVGmxUtEHJYiu+zxk9OvIb5oeJHIEjE5/XffElEPBBXG2iRYe4wrmKJ/8pcw+XsacAGqZ4TjJZ5AohdpnrEBeyyr82BdKcSma/yhNj1VYgrxxccGn15sSVa6yXnpRw2UEKb4OvbYLQhN8prF4IY94qj/n7Avp2b7d1oj5pX2Tfc9yGrGdbkVUI8YCdJ2IPXGUnJT3zdGYFuwaMProAsY/R0PYkHJZCmGrj2+sIuMWGQGZ5pbrLkAR4woNgotwW5QlImJE0nNUoifznFSLnbkTH/tOoOAFHp9Yxh2Lk0y0saMGKzor80OliuKMmJq+mubrL4PQ7uAZWHwDYzbcKUKgJW+79eBvYqeH2B8/tgsPYsmK6Mv+ahWKJkHu4XpMWBi37ukvMODlX1BwER+eODiDk9XyId8PHnpugyVCYB4ed+RYHodxZTpk4aV4bTYssQs5+4Dj+XwLPmZDWukq8MXLwuG8DZekmZhmnrHILmCuoX4nLFTSuElYBwdqJrlUpymItNwUxIam6Y4bWy8Js0WO7rkbpk0uRdeZtmxXkwlgUlnWKz7ApmZTppLnLOHlwz0uyxuQpg1tzO8hFG00K0hwTtZuPHYX5yNOOELZrgRzXdZJfQQD7pj4APbFdhxMjUcn40wH0ZR6M9d8qiXh3bv0Z6CePjkbKyhB0Zg4tuCR5ptu4z1J9NtjZDreR1OZOOspbZdGdLfwMFlwex/hB1pDUDNRiDSn+KeM29d1t94e1jT35BCHa3qb/As8PdEdk6n9Q/fT3m9/Aj7C/S4DQ7rXOF4AAAAAElFTkSuQmCC";
  var ICO_VAN = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGIAAAA6CAYAAABLeIyUAAAEQUlEQVR42u1c7XGjMBB9ZvzfXAXWVWCuAnMVhKvApAOnguM6cCoI1wGp4EgHpII4HeAKdD+8OIrCh8SHEUY7oxlsjGH1tHq7q0ULzjk0xAMQAPAxvqQD/F86ljILRSAYgBjAFrct7zTQMhOB8GikrDAf+XFtMFSAyABs6PgEYE/AHEfsKJcGSF/CSK+NYBnMJCAYgDfh4TwA+Q1bgjjofgFIrnVjp+F8IBwfbhwEAIikKRmmAOEP6KWYKKMNNFUgTmN4EnMSp8FbWs3IGuTp6GgSECKJzUFc04GYi0WwsfhiaS2iEoiDptubdnF36+IIPlZwY0gc0UZOBGDU19TExporR5ZNx+tXAH6Tdbh9ADFHfgCARYv2jaLwZ+F/trr95lh+6CUITCgL8ZOmp8K64q5A+BYItF3TCIXPO1UwmjjiNDOO6EMSAPcSGGEbIFwAa2sNnSQG8CB8fmoCw7H88EnvjNz2ppYqjPIDgL8SGL4OEHPlh1DDfd1Sx2YNbmoogZFUpdetRXRbf9iQdXgNYLwKcUbp752GYM5yRD9g+BIYsWxJZSmO4ovXa69SjSy84/XFen5ck9k9CksLrwRQXmYRNn7olt6o845y6t/SgM+x/PBlAHaVpxqryCQw7grgHMsPg8iujAeEfo0gFSxYixiuYmNXk4U9AHih4zUAzynxj4HzGkSOeeWITgN5VHFN9F1IsLTWcNHXHYAvUJOrE/vYW1p+GLzKHApAuI61CJhQMfKJrG0MMZ6DkJVZhF2DuL7kjmAmK2sNo1nEBYi5FguYwhGXqcmfafmMcWRtPSZDyNrGEIaQ9UbIkVu5rkW8F1MTs/yAsdYvLn2+HGBaYjhXvbnCgnl2YxXjXfX7mpHlnPv8QyLOOVo2l3Me83JJ6Twm3PrU70ufOz2lNlyKP3aoLj9JJ+5qNumXtHwP4+K+HntYIDko1ARtJlyMoKLfVkO/UB78jmQFYcs5c6f422CinLDrce07FBbgToUlLQmIFzq5phN7DQ8q6GGRxJStIFCS6glavKftV4DiSxvLRCJZy+ShIrFAPJHGdYyuCbj50kW/TLMPLymOFOdS8lObzKHiNY+CRYSYTsClqx9r4JN36uuwrtKP0bTkKbwE/1248VvDQ74IpuoD+NfjjgZpz51/R8d/aOrQ1S8R/uNR8qbySn01femowrTCCvPLpdjElcw2MixWYNKzu5r6hRXXN7aF5lZycv3mPT7KQliJW5ZKph0LHoip2w6lAqE+C2TdpF+Ic5VfIQ9a72q3GDUyeYWKI00mMM/QCJrRaBajZtYQcct9kujet+3DJiU3LutYj3N+kBRTBW/MFlZ4OXvyMH3y/Mp0a5XO6ZJ3SSrmzJRaXnHen0huKajQoU4Obe/X9WH3Gg8bTzDxV5foU5kRMBRZVxF4gI/9YFeSa5pQO0486eeXuPVH0i2/1r6vVgaW/+l71WqA0BtKAAAAAElFTkSuQmCC";

  var INFO_URL = "/item-p-820001/yg-discount-club-1-year-membership";
  /* Live club SKUs (checked on /item-p-820001 – 25 Nov 2026): auto-renew + one year */
  var ST_AUTO = "ST0007014";
  var ST_ONE = "ST0003182";
  var tries = 0;
  var MAX = 40;

  function loadGelica() {
    if (document.querySelector('link[data-ygbc5-gelica]')) return;
    var link = document.createElement("link");
    link.rel = "stylesheet";
    link.href = "https://use.typekit.net/hrf1tkz.css";
    link.setAttribute("data-ygbc5-gelica", "1");
    document.head.appendChild(link);
  }

  function text(el) {
    return ((el && el.textContent) || "").replace(/\s+/g, " ").trim();
  }

  function getSaving(wrap) {
    wrap = wrap || document.querySelector(".viewordRightWrapper .clubSavingWrapper") || document.querySelector(".clubSavingWrapper");
    if (!wrap) return "£9.00";
    var nodes = [wrap.querySelector(".clubSaving"), wrap.querySelector("a"), wrap];
    var i, raw, m;
    for (i = 0; i < nodes.length; i++) {
      raw = text(nodes[i]);
      if (!raw) continue;
      m = raw.match(/£\s*([\d,]+(?:\.\d{1,2})?)/);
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
    return /ST0007014|ST0003182|Discount Club|820001|820005/i.test(table.innerText || "");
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
    var root = document.getElementById("ygbc5-root");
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

  function benefit(src, label) {
    return (
      '<div class="ygbc5-benefit">' +
      '<img src="' + src + '" alt="" width="68" height="68">' +
      '<p class="ygbc5-benefit-label">' + label + "</p></div>"
    );
  }

  function buildPromo(saving) {
    var root = document.createElement("div");
    root.id = "ygbc5-root";
    root.innerHTML =
      '<div id="ygbc5-inner">' +
      '<img id="ygbc5-logo" src="' + LOGO_C + '" alt="YouGarden Discount Club" width="72" height="65">' +
      '<div id="ygbc5-lead">' +
      '<img id="ygbc5-logo-m" src="' + LOGO_BADGE_M + '" alt="YouGarden Discount Club" width="138" height="38">' +
      '<div id="ygbc5-copy">' +
      '<p id="ygbc5-eyebrow">Join our club &amp;</p>' +
      '<p id="ygbc5-save">Save ' + saving + "</p>" +
      '<p id="ygbc5-sub">on this order</p>' +
      '<a id="ygbc5-more" href="' + INFO_URL + '">More Info</a>' +
      "</div></div>" +
      '<div id="ygbc5-benefits">' +
      benefit(ICO_PLANT, "<strong>15% Off</strong>All Plants and Accessories") +
      benefit(ICO_VOUCHER, "<strong>£20</strong>In Vouchers") +
      benefit(ICO_VAN, "<strong>2 x Free</strong>P&amp;P Vouchers<span class=\"ygbc5-worth\">(Worth £6.99 Each)</span>") +
      "</div>" +
      '<p id="ygbc5-benefits-line" aria-hidden="true">' +
      "<span>15% off all Plants &amp; Accessories</span>" +
      '<span class="ygbc5-sep" aria-hidden="true">|</span>' +
      "<span>£20 Voucher</span>" +
      '<span class="ygbc5-sep" aria-hidden="true">|</span>' +
      "<span>2 x Free P&amp;P Vouchers</span>" +
      "</p>" +
      '<div id="ygbc5-choose" role="radiogroup" aria-label="Club membership options">' +
      '<label class="ygbc5-opt is-selected" data-stno="' + ST_AUTO + '">' +
      '<input type="radio" name="ygbc5-plan" value="' + ST_AUTO + '" checked>' +
      '<span class="ygbc5-radio" aria-hidden="true"></span>' +
      '<span class="ygbc5-opt-text">' +
      '<span class="ygbc5-opt-title">Auto Renewal</span>' +
      '<span class="ygbc5-opt-price">Now £10</span>' +
      '<span class="ygbc5-opt-meta">Per Year <span class="ygbc5-was">Was £20</span></span>' +
      "</span></label>" +
      '<label class="ygbc5-opt" data-stno="' + ST_ONE + '">' +
      '<input type="radio" name="ygbc5-plan" value="' + ST_ONE + '">' +
      '<span class="ygbc5-radio" aria-hidden="true"></span>' +
      '<span class="ygbc5-opt-text">' +
      '<span class="ygbc5-opt-title">One Year</span>' +
      '<span class="ygbc5-opt-row">' +
      '<span class="ygbc5-opt-price">£20</span>' +
      '<span class="ygbc5-opt-meta">No Auto Renew</span>' +
      "</span></span></label>" +
      '<button type="button" id="ygbc5-atc">Add to Basket</button>' +
      "</div></div>";

    var opts = root.querySelectorAll(".ygbc5-opt");
    function sync() {
      Array.prototype.forEach.call(opts, function (o) {
        o.classList.toggle("is-selected", !!(o.querySelector("input") && o.querySelector("input").checked));
      });
    }
    function selectedStno() {
      var checked = root.querySelector('input[name="ygbc5-plan"]:checked');
      return checked ? checked.value : ST_AUTO;
    }
    Array.prototype.forEach.call(opts, function (lab) {
      lab.addEventListener("change", sync);
      lab.addEventListener("click", function (e) {
        e.preventDefault();
        var input = lab.querySelector("input");
        if (input) input.checked = true;
        sync();
        /* Select only — Add to Basket button adds selected plan */
      });
    });
    var atc = root.querySelector("#ygbc5-atc");
    if (atc) {
      atc.addEventListener("click", function (e) {
        e.preventDefault();
        addClub(selectedStno());
      });
    }
    return root;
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
    if (wrap.getAttribute("data-ygbc5-side") !== "3" || !wrap.querySelector("#ygbc5-side-save")) {
      restyleSidebar(wrap);
    }
  }

  function go() {
    var club = findClubWrap();
    var anchor = mountPoint();
    if (!club) {
      if (++tries < MAX) setTimeout(go, 250);
      return;
    }
    var saving = getSaving(club);

    if (clubAlreadyInBasket()) {
      restyleSidebar(club);
      document.documentElement.setAttribute(ATTR, "1");
      ensureSidebar();
      setTimeout(ensureSidebar, 500);
      setTimeout(ensureSidebar, 1500);
      setTimeout(ensureSidebar, 3000);
      return;
    }
    if (!anchor) {
      if (++tries < MAX) setTimeout(go, 250);
      return;
    }
    if (!document.getElementById("ygbc5-root")) {
      loadGelica();
      insertAfter(anchor, buildPromo(saving));
    }
    placeSoon();
    restyleSidebar(club);
    document.documentElement.setAttribute(ATTR, "1");
    ensureSidebar();
    setTimeout(ensureSidebar, 500);
    setTimeout(ensureSidebar, 1500);
    setTimeout(ensureSidebar, 3000);
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", go);
  else go();

  if (window.matchMedia) {
    var placeMql = window.matchMedia(PLACE_MQ);
    if (placeMql.addEventListener) placeMql.addEventListener("change", placeRoot);
    else if (placeMql.addListener) placeMql.addListener(placeRoot);
  }
})();
