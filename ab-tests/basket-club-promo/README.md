# Basket Club Promo (Crazy Egg)

CE CSS/JS for Discount Club on `vieword.csp`.

**URL:** `https://www.yougarden.com/csp/yougdn/web/vieword.csp`

## Asset naming

| File | Looks like | Used for |
|---|---|---|
| `yg-club-logo-c.png` | Circular purple **C** + leaf | V4 / V5 mark |
| `yg-club-logo-stack.png` | Stacked **YOUGARDEN DISCOUNT CLUB** badge | V3 banner |
| `yg-club-logo-pill.png` | Horizontal pill wordmark | Sidebar + mobile badge |
| `yg-club-icon-plant.png` | Plant icon | Benefit row |
| `yg-club-icon-vouchers.png` | Voucher icon | Benefit row |
| `yg-club-icon-van.png` | Van icon | Benefit row |
| `yg-blooming-fast-logo.png` | Blooming Fast mark | SPF strip |

S3 upload zip: `basket-club-promo-s3-assets.zip` (those 7 files). Set each variant’s `BASE` to the CDN folder that contains `assets/`.

## Variants

| Variant | Files | Layout |
|---|---|---|
| **V1** | `v1.js` + `v1.css` | Icon · benefit icons · radios · More Info · sidebar “Join to Save an Extra £X” |
| **V2** | `v2.js` + `v2.css` | Icon · dual ATC pills · More Info Here · sidebar primary + **Save MORE!** |
| **V3** | `v3.js` + `v3.css` | Stack logo · option cards · Add to Basket / More Info · sidebar pill + **SAVE MORE!** |
| **V4** | `v4.js` + `v4.css` | C logo (inlined) · two-panel / mobile pill |
| **V5** | `v5.js` + `v5.css` | C logo · benefits · radios · sidebar pill |

## Live hooks

- Mount after `.buttonPromoWrapper`
- Saving from `.clubSaving`
- ATC: `doAjaxBag` → `ST007814` (auto) / `ST003182` (one-off)

## CE setup

Paste matching CSS + JS into one variation. Do not combine variants on the same visitor.
