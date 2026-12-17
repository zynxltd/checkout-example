# Crazy Egg — New header + nav (v2)

**Files:** `crazyegg-header-nav-v2.css` + `crazyegg-header-nav-v2.js`
**Live:** https://www.yougarden.com/ (replaces `#head-scroll` → `#header` + `#desktopNav`)

## Hypothesis

One clean, rebuilt header — big central search, labelled utilities, a mega panel that shows every sub-category at once, and a header that stays reachable while scrolling — gets more visitors into categories and search and lifts conversion versus the current Magento header.

| Arm | Treatment |
|-----|-----------|
| **Control** | Live Magento header (no code) |
| **Variant** | New header built from the live DOM (this test) |

## What the variant does

**Desktop ≥1001px**
- Logo | pill search (Luigi autocomplete, moved in — not cloned) | YouGarden TV · Club · Sign in / My account · Basket (count + £ total)
- Green nav from the live menu feed. NEW (purple), Christmas (red), Sale (pink) as pills; YouGarden TV moved out of the bar into utilities
- Mega panel: all level-1 + level-2 categories visible at once (4-col grid), "Shop all X" button, page dim behind
- Account hover: Sign in / Create an account (or the logged-in links Magento renders)
- Basket hover: the **live** `#mini-basket-show` re-homed under the new basket (only when it has items)
- After scrolling past the top row: fixed compact bar (mini logo + nav + search + basket)

**Mobile / tablet ≤1000px**
- Menu (opens the native Magento menu) | logo | account | basket + count
- Full-width search pill → opens Luigi's mobile search overlay
- Scrollable category chips (Christmas, Sale, NEW first)
- Sticky: hides on scroll down, slides back on scroll up

## Data sources (no hard-coded IA)

| Piece | Source |
|-------|--------|
| Menu | `#desktopNav ul.menu` → `li.top` → `.main-cats` → `#right-block-{id} .sub-cat-block > .sub-cats` |
| Search | `#ltw-app[data-luma*=":form"]` moved into header; `#ltw-app[data-luma*="mobilesearch"]` parked in body |
| Basket | `#mini-basket-totals`, `#mini-basket-item-total`, `#mobile-basket-qty` (MutationObserver + 3s poll) |
| Account / Club | `#desktopTop .top-acc-block` links |
| Logo / basket icon | Live `#logo img` and `#top-basket img.basket-icon` |

Fail-safe: the live header is only hidden once the JS has mounted (`html.ce-yh-on`), and the search has a plain `/search/results/?search=` fallback until Luigi loads.

## Crazy Egg setup

1. Variation Custom CSS → paste `crazyegg-header-nav-v2.css`
2. Variation Custom JS → paste `crazyegg-header-nav-v2.js`
3. Control = no change
4. Do **not** run alongside any other `crazyegg-header-*`, `crazyegg-nav-*`, `crazyegg-desktop-nav-megamenu.*` or `crazyegg-mobile-search-usp.*` variant
5. Goals: clicks on `#ce-yh .ce-yh__top`, `.ce-yh__panel a`, `.ce-yh__chip`, search submissions, basket page views

## QA (checked on live homepage, 24 Nov 2026)

- [x] Desktop 1366: layout, mega panel (Garden Plants), sticky compact bar
- [x] Luigi autocomplete opens from the new search (desktop)
- [x] Mobile 390: layout, chips, burger opens Magento menu, search pill opens Luigi overlay
- [x] Mobile sticky hide-on-down / show-on-up
- [x] Basket badge + total update when Magento totals change
- [ ] Add a real item to basket → badge updates + hover mini-basket shows items
- [ ] Logged-in state: account label/links correct
- [ ] Check PLP, PDP, basket and checkout pages (header shouldn't fight any page-specific CSS)
- [ ] 1001–1240px: nav fits on one line (labels on TV/Club hide)
- [ ] Safari iOS: no zoom on search focus, sticky behaves
