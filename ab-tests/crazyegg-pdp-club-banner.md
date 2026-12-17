# Crazy Egg — PDP Club price banner

**Pages:** product pages with the purple Club Member Price banner

**Example:** https://www.yougarden.com/item-p-300004/mini-orchard-fruit-tree-collection

## Variant

Load `crazyegg-pdp-club-banner.js` and `crazyegg-pdp-club-banner.css` in the Crazy Egg
variant. The banner stays an information link: the visible "See how to get this price"
cue makes its click behaviour clearer and opens the existing Club popup. It does not add
a product Add to Basket control, since the member price is conditional.

The popup is restyled in Club purple with a badge header, benefit list, price panel, and
clear membership Add to Basket CTA. The existing popup content and basket action remain
in place. Enter/Space activate the banner and popup controls; Escape closes the popup.

## Control and measurement

Leave the control arm unchanged; it needs no custom JS or CSS. The live PDP already sends
`pdp_club_banner_click` to GA4 when the banner is clicked. The popup Add to Basket CTA is
also already tagged in GTM/GA4, per the existing setup. This experiment intentionally
does not push additional `dataLayer` events or require new GA4 tags, avoiding duplicate
counts.

Compare the existing GA4 event rates alongside Crazy Egg's control/variant results. If
the current GA4 tags do not already include Crazy Egg's variant assignment, use Crazy
Egg to split results; adding a GA4 variant dimension would require a separate GTM change.

## Member status

The public PDP DOM has no member-status flag or data attribute. The local demo app does
have server-side `DemoAccount::isClubMember()` session state, and uses it in account
navigation, but the live PDP's logged-in member state cannot be confirmed from the
anonymous product page. This design therefore avoids member-only wording or logic and
keeps the existing popup available to every visitor.
