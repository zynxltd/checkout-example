# Basket club promo — cleaned Crazy Egg variants (25 Nov 2026)

| Crazy Egg | Files | Source |
|-----------|-------|--------|
| Variant 1 (club promo v1) | `basket-club-variant1-v3.css` + `.js` | V3 — logo + purple banner, radio cards + Add to Basket |
| Variant 2 (club promo v2) | `basket-club-variant2-v5.css` + `.js` | V5 — 3-column purple panel with icons |
| Variant 3 (club promo v3) | `basket-club-variant3-v4.css` + `.js` | V4 — two-panel, pill buttons |

Paste the `.css` into **Edit CSS** and the `.js` into **Edit Script** for each variant. Runs on `vieword.csp` only.

## Fixes made (all three)

1. **Wrong club SKUs.** The scripts used `ST007814` / `ST003182`. Live codes on /item-p-820001 are
   **`ST0007014`** (Auto Renewal) and **`ST0003182`** (One Year). Add to Basket would have added the
   wrong product or nothing.
2. **Images hosted on a local domain.** `BASE = https://yg-cart-drawer-demo.test/...` only resolves on
   your Mac — visitors saw broken images. All images are now **embedded in the JS** (data URIs), so
   nothing needs hosting. Total ~26–31 KB per script.
3. **Sharper logos.** Variant 1's big logo is now a 2× version from the master artwork (was 143 px
   shown at 184 px). Mobile badges use the higher-res sidebar artwork.
4. **Sidebar width** no longer frozen to a pixel width at load (broke on resize/rotate) — now 100%.
5. Run-once guard (V1, V3), dead CSS removed (V5 `#ygbc5-choose::before`, duplicate vars), keyboard
   focus outlines added for the radio cards / buttons.

Checked: no JS errors, images load, Auto-renew → `ST0007014`, One year → `ST0003182` (desktop 1280 +
mobile 390, mocked basket page). Gelica (Typekit kit `hrf1tkz`) loads on yougarden.com.

## Hosting alternative

If you'd rather not embed: upload the PNGs in `basket-club-promo-s3-assets/` to your S3 bucket
(e.g. `https://s3.amazonaws.com/YouGarden/Web/...` like other site images), then swap the data URIs for
those URLs. Must be HTTPS and on a public host — not a `.test` domain.

## Update (25 Nov 2026, pm)

- **Right column: the site's own "Join Our Club Today And Save: £X" box is kept, untouched, in all
  three variants.** The scripts used to replace it with a club badge + "Save MORE!" bar; they no
  longer restyle, rewrite or hide `.clubSavingWrapper` (JS stub + the CSS rules that targeted it removed).
- Variant 2's run-once guard now uses `data-ygbc5-init` (it relied on the removed Save MORE element).
