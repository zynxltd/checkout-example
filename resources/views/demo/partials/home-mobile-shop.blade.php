{{-- Shopify-style home page, phone to desktop. Data: App\Support\HomeMobileShop · Styles: css/home-mobile-shop.css --}}
@php
    $ms = $mobile_shop;
    $money = fn (float $v): string => '£'.number_format($v, 2);
    $hideClub = ! empty($cart['club_member']) || ! empty($cart['club_in_cart']);
@endphp
<main class="ms" data-ms>
    {{-- Three offers, all on show: the first open, the others as photo tiles. Phones and tablets: tiles sit underneath.
         Desktop (from 1180px): hover a tile and it opens to the full banner while the others shrink; it stays open until another is hovered. --}}
    <section class="ms-hero" aria-label="Featured offers">
        <div class="ms-panels" data-ms-panels data-open="{{ $ms['offers'][0]['id'] }}">
            @foreach ($ms['offers'] as $offer)
                @php($save = round($offer['product']['was'] - $offer['product']['price']))
                <article class="ms-panel ms-panel--{{ $offer['id'] }}{{ $loop->first ? ' is-open' : '' }}" data-ms-panel="{{ $offer['id'] }}">
                    <div class="ms-big">
                        <div class="ms-big__copy">
                            <h2>{{ $offer['title'] }}</h2>
                            <p class="ms-big__line">{{ $offer['line'] }}</p>
                            <p><strong>{{ $money($offer['product']['price']) }}</strong><s>RRP {{ $money($offer['product']['was']) }}</s>@isset($offer['qty'])<b><span>Only </span>{{ $money($offer['product']['price'] / $offer['qty']) }} each</b>@endisset</p>
                            <a class="ms-btn ms-btn--rose" href="{{ $offer['product']['url'] }}" target="_blank" rel="noopener">{{ $offer['cta'] }}<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                        </div>
                        @isset($offer['wide'])
                            <div class="ms-big__art"><img src="{{ $offer['wide'] }}{{ $loop->first ? '?v='.\App\Support\AssetVersion::of('images/home-preview/mobile-shop/hero-patio-roses-wide.webp') : '' }}" alt="{{ $offer['alt'] }}" width="1142" height="600" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif></div>
                        @else
                            <div class="ms-big__art"><div class="ms-big__pair"><img src="{{ $offer['photos'][0] }}" alt="{{ $offer['alt'] }}" width="500" height="500" loading="lazy"><img src="{{ $offer['photos'][1] }}" alt="" width="500" height="500" loading="lazy"></div><p class="ms-roundel" aria-hidden="true">Save <b>£{{ $save }}</b></p></div>
                        @endisset
                    </div>
                    <a class="ms-tile" href="{{ $offer['product']['url'] }}" target="_blank" rel="noopener"><img src="{{ $offer['tile'] }}" alt="" width="500" height="500" loading="lazy"><em>Save £{{ $save }}</em><strong>{{ $offer['short'] }}</strong><span>{{ $money($offer['product']['price']) }} <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span></a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="ms-section" aria-labelledby="ms-cats-title" data-ms-carousel>
        <div class="ms-cathead">
            <h2 class="ms-title" id="ms-cats-title">Shop by category</h2>
            <button type="button" class="ms-viewall" data-ms-all aria-expanded="false" aria-controls="ms-cats"><span data-ms-all-label>View all</span><span class="ms-viewall__more"> categories</span></button>
            <div class="ms-arrows">
                <button type="button" data-ms-prev aria-label="Previous categories" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button type="button" data-ms-next aria-label="More categories"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
        <div class="ms-cats" id="ms-cats" data-ms-rail>
            @foreach ($ms['cats'] as $cat)
                <a class="ms-cat" href="{{ $cat['url'] }}" target="_blank" rel="noopener">
                    <img src="{{ asset($cat['image']) }}" alt="" width="160" height="160" loading="lazy">
                    <span>{{ $cat['label'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Sale and New, side by side on desktop. The New links open /new already filtered by type --}}
    <div class="ms-strips">
        <section class="ms-strip" aria-labelledby="ms-sale-title">
            <h2 id="ms-sale-title">Sale<span class="ms-strip__comma">,</span> <span class="ms-strip__sub">from 49p</span></h2>
            <a class="ms-strip__all" href="{{ route('demo.sale') }}"><span>Shop all sale</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
        </section>
        <section class="ms-strip ms-strip--new" aria-labelledby="ms-new-title">
            <h2 id="ms-new-title">New in <span class="ms-strip__sub ms-strip__sub--phone">just landed</span></h2>
            <a class="ms-strip__all" href="{{ route('demo.new') }}"><span>Shop all new</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
        </section>
        <section class="ms-strip ms-strip--price" aria-labelledby="ms-price-title">
            <h2 id="ms-price-title">Shop by price</h2>
            @foreach ([5, 10, 20] as $max)
                <a href="{{ route('demo.sale', ['max' => $max]) }}"><span>Under </span>£{{ $max }}</a>
            @endforeach
        </section>
    </div>

    <section class="ms-section ms-tabbed" aria-label="Featured plants" data-ms-tabs>
        <div class="ms-arrows">
            <button type="button" data-ms-prev aria-label="Previous products" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" data-ms-next aria-label="More products"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
        <div class="ms-tabs" role="tablist" aria-label="Featured plants">
            @foreach ($ms['tabs'] as $tab)
                <button type="button" role="tab" id="ms-tab-{{ $tab['id'] }}" aria-controls="ms-panel-{{ $tab['id'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless ($loop->first) tabindex="-1" @endunless>{{ $tab['label'] }}</button>
            @endforeach
        </div>
        @foreach ($ms['tabs'] as $tab)
            <div role="tabpanel" id="ms-panel-{{ $tab['id'] }}" aria-labelledby="ms-tab-{{ $tab['id'] }}" @unless ($loop->first) hidden @endunless>
                <div class="ms-grid" data-ms-rail>
                    @foreach ($tab['products'] as $p)
                        <article class="ms-card">
                            <a class="ms-card__photo" href="{{ $p['url'] }}" tabindex="-1" aria-hidden="true">
                                <img src="{{ $p['image'] }}" alt="" width="500" height="500" loading="lazy">
                                @if ($p['off'])
                                    <span class="ms-card__off">Save {{ $p['off'] }}%</span>
                                @endif
                            </a>
                            <h3 class="ms-card__name"><a href="{{ $p['url'] }}">{{ $p['name'] }}</a></h3>
                            <p class="ms-card__price{{ $p['was'] ? ' is-sale' : '' }}"><strong>{{ $money($p['price']) }}</strong>@if ($p['was']) <s>RRP {{ $money($p['was']) }}</s>@endif</p>
                            <p class="ms-card__club">{{ $money($p['club']) }} with Club</p>
                            <button type="button" class="ms-card__add" data-add-to-basket data-pdp-sku="{{ $p['sku'] }}" aria-label="Add {{ $p['name'] }} to basket">Add to basket</button>
                        </article>
                    @endforeach
                </div>
                <a class="ms-btn ms-btn--line ms-more" href="{{ $tab['url'] }}">{{ $tab['more'] }}</a>
            </div>
        @endforeach
    </section>

    <section class="ms-section ms-about">
        <h2><img src="{{ asset('images/home-preview/philosophy-leaf-left.png') }}" alt="" width="153" height="59" loading="lazy"><span>Welcome to YouGarden <small>Where gardening is for everyone!</small></span><img src="{{ asset('images/home-preview/philosophy-leaf-right.png') }}" alt="" width="152" height="59" loading="lazy"></h2>
        <p>That's right; you do not even need a garden to get growing. Many of our plants can be grown on balconies, small patios and decking, so you can catch the growing bug, and even grow your own freshest fruit and vegetables too.</p>
        <p>We have only chosen plants that are easy to grow and will give successful results with a minimum of experience. From the thousands of plants available, we have picked those that really work and perform. We have done the sifting and choosing for you, to bring you the best.</p>
    </section>

    {{-- Club and catalogue, side by side on desktop --}}
    <div class="ms-banners">
    {{-- Same banner as yougarden.com; hidden for Club members and when Club is in the basket --}}
    <a class="ms-club" href="{{ $club_banner['url'] }}" data-ms-club aria-label="Join the Club: 15% off plants and accessories" @if ($hideClub) hidden @endif>
        <img class="ms-club__full" src="{{ asset($club_banner['image']) }}" alt="" width="1300" height="510" loading="lazy">
        <img class="ms-club__photo" src="{{ asset('images/home-preview/mobile-shop/club-photo.jpg') }}" alt="" width="813" height="510" loading="lazy">
        <span class="ms-club__copy"><strong>Join the club!</strong><b>15% Off</b>Plants &amp; Accessories<em>Find Out More</em></span>
    </a>

    {{-- Catalogue banner from yougarden.com: swap the image and link with each new catalogue --}}
    <a class="ms-catalogue" href="https://content.yudu.com/web/433ma/0A44t64/YouGardenWinter2026/index.html" target="_blank" rel="noopener">
        <img src="{{ asset('images/home-preview/mobile-shop/catalogue-christmas-winter.jpg') }}" alt="Christmas and Winter catalogue out now. Browse the catalogue" width="1300" height="415" loading="lazy">
    </a>
    </div>

    {{-- Six cards. Swap the jobs and plant of the month images and links each month; the two .ms-promo cards have live text --}}
    <section class="ms-section ms-month" aria-labelledby="ms-month-title" data-ms-carousel>
        <div class="ms-month__head">
            <div class="ms-month__copy">
                <h2 class="ms-title" id="ms-month-title">Garden tips and inspiration</h2>
                <p class="ms-month__intro">Find the right plants, discover what to grow next and get seasonal advice.</p>
            </div>
            <div class="ms-arrows" aria-label="Garden inspiration controls">
                <button type="button" data-ms-prev aria-label="Previous cards" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button type="button" data-ms-next aria-label="Next cards"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
        <div class="ms-promos" data-ms-rail role="region" aria-label="Garden tips and inspiration" tabindex="0">
            <a class="ms-promo" href="{{ route('demo.plant-finder') }}"><span><strong>Plant Finder</strong>Find the right plants for your garden<b>Get Started<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></b></span><img src="{{ asset('images/home-preview/live/79-4.jpg') }}" alt="" width="500" height="500" loading="lazy"></a>
            <a href="https://www.yougarden.com/blog/gardening-jobs-for-december-3/" target="_blank" rel="noopener"><img src="{{ asset('images/home-preview/mobile-shop/jobs-december.jpg') }}" alt="Gardening jobs for December" width="853" height="480" loading="lazy"></a>
            <a href="https://www.yougarden.com/blog/plant-of-the-month-december-2026/" target="_blank" rel="noopener"><img src="{{ asset('images/home-preview/mobile-shop/plant-of-the-month-december.jpg') }}" alt="Plant of the month: standard holly tree" width="853" height="480" loading="lazy"></a>
            <a class="ms-promo ms-promo--green" href="https://www.yougarden.com/blog/category/plant-care-guides/" target="_blank" rel="noopener"><span><strong>Plant Care Guides</strong>Simple advice to help your plants thrive<b>Read More<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></b></span><img src="{{ asset('images/home-preview/mobile-shop/plant-care.jpg') }}" alt="" width="500" height="500" loading="lazy"></a>
            <a href="{{ route('demo.tv-live') }}"><img src="{{ asset('images/home-preview/live/78-1.jpg') }}" alt="YouGarden TV: every Thursday from 2pm" width="640" height="360" loading="lazy"></a>
            <a href="https://www.yougarden.com/blog/" target="_blank" rel="noopener"><img src="{{ asset('images/home-preview/live/78-2.jpg') }}" alt="YouGarden Blog: inspiration and tips" width="640" height="360" loading="lazy"></a>
        </div>
    </section>

    {{-- Hidden for now: remove "hidden" to bring the email sign-up strip back --}}
    <section class="ms-signup" aria-labelledby="ms-signup-title" hidden>
        <h2 id="ms-signup-title">Get growing tips and offers</h2>
        <p>Seasonal advice, new plants and offers by email.</p>
        {{-- Prototype only: nothing is sent --}}
        <form data-ms-signup>
            <input type="email" id="ms-signup-email" aria-label="Email address" name="email" placeholder="Enter your email address" autocomplete="email" required>
            <button type="submit">Sign up</button>
        </form>
        <p class="ms-signup__done" role="status" data-ms-signup-done></p>
    </section>
</main>

@push('scripts')
<script>
(function () {
    var root = document.querySelector('[data-ms]');
    if (!root) return;
    var all = function (s, el) { return Array.prototype.slice.call((el || root).querySelectorAll(s)); };

    var calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var flat = matchMedia('(min-width: 1180px)'); // desktop: tiles open on hover

    // Hero: hovering a tile opens it to the full banner; it stays open until another is hovered
    var box = root.querySelector('[data-ms-panels]'), panels = all('[data-ms-panel]'), home = box.dataset.open, wait;
    var open = function (id) {
        box.dataset.open = id;
        panels.forEach(function (p) {
            var on = p.dataset.msPanel === id, tile = p.querySelector('.ms-tile');
            p.classList.toggle('is-open', on);
            p.querySelector('.ms-big').inert = !on;
            // Stays clickable when open (the whole banner is the link), but the button is enough for keyboards and screen readers
            tile.tabIndex = on ? -1 : 0;
            if (on) tile.setAttribute('aria-hidden', 'true'); else tile.removeAttribute('aria-hidden');
        });
    };
    var openSoon = function (id) { clearTimeout(wait); wait = setTimeout(function () { open(id); }, 110); };
    panels.forEach(function (p) {
        p.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse' && flat.matches) openSoon(p.dataset.msPanel); });
    });
    box.addEventListener('pointerleave', function () { clearTimeout(wait); }); // the last one opened stays open
    open(home);
    flat.addEventListener('change', function () { open(home); });

    // Carousels (categories, and the open product tab): arrows move most of a screen
    var syncs = all('[data-ms-carousel], [data-ms-tabs]').map(function (box) {
        var prev = box.querySelector('[data-ms-prev]'), next = box.querySelector('[data-ms-next]');
        var rail = function () { return all('[data-ms-rail]', box).filter(function (r) { return r.offsetParent; })[0]; };
        var sync = function () {
            var r = rail();
            if (!r) return;
            prev.disabled = r.scrollLeft < 8;
            next.disabled = r.scrollLeft + r.clientWidth > r.scrollWidth - 8;
        };
        var slide = function (dir) { rail().scrollBy({ left: dir * rail().clientWidth * 0.9, behavior: calm ? 'instant' : 'smooth' }); };
        prev.addEventListener('click', function () { slide(-1); });
        next.addEventListener('click', function () { slide(1); });
        all('[data-ms-rail]', box).forEach(function (r) { r.addEventListener('scroll', sync, { passive: true }); });
        window.addEventListener('resize', sync);
        sync();
        return sync;
    });

    // Show every category at once
    var allCats = root.querySelector('[data-ms-all]');
    allCats.addEventListener('click', function () {
        var on = allCats.parentNode.parentNode.classList.toggle('is-all');
        allCats.setAttribute('aria-expanded', on ? 'true' : 'false');
        allCats.querySelector('[data-ms-all-label]').textContent = on ? 'Show fewer' : 'View all';
        syncs.forEach(function (sync) { sync(); });
    });

    // Email sign-up (prototype: confirms, sends nothing)
    var signup = root.querySelector('[data-ms-signup]');
    signup.addEventListener('submit', function (e) {
        e.preventDefault();
        signup.hidden = true;
        root.querySelector('[data-ms-signup-done]').textContent = 'Thanks, you are signed up.';
    });

    // Tabs (tap, or left/right arrow keys)
    var tabs = all('[role="tab"]');
    function select(tab, focus) {
        tabs.forEach(function (t) {
            var on = t === tab;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
        });
        syncs.forEach(function (sync) { sync(); });
        var bar = tab.parentNode;
        bar.scrollTo({ left: tab.offsetLeft - bar.offsetLeft - (bar.clientWidth - tab.offsetWidth) / 2, behavior: 'smooth' });
        if (focus) tab.focus({ preventScroll: true });
    }
    tabs.forEach(function (tab, i) {
        tab.addEventListener('click', function () { select(tab); });
        tab.addEventListener('keydown', function (e) {
            var step = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
            if (step) { e.preventDefault(); select(tabs[(i + step + tabs.length) % tabs.length], true); }
        });
    });

    // Club banner goes once Club is in the basket; buttons confirm the add
    var last = null;
    root.addEventListener('click', function (e) { last = e.target.closest('[data-add-to-basket]'); });
    document.addEventListener('yg:cart-updated', function (e) {
        var cart = e.detail || {}, box = root.querySelector('[data-ms-club]');
        if (box && cart.subtotal != null) box.hidden = !!(cart.club_member || cart.club_in_cart);
        if (last) {
            var btn = last, text = btn.textContent;
            last = null;
            btn.textContent = 'Added';
            btn.classList.add('is-added');
            setTimeout(function () { btn.textContent = text; btn.classList.remove('is-added'); }, 2500);
        }
    });
})();
</script>
@endpush
