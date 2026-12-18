{{-- Shopify-style home page, phone to desktop. Data: App\Support\HomeMobileShop · Styles: css/home-mobile-shop.css --}}
@php
    $ms = $mobile_shop;
    $money = fn (float $v): string => '£'.number_format($v, 2);
    $hideClub = ! empty($cart['club_member']) || ! empty($cart['club_in_cart']);
    $clubSave = $hideClub ? 0 : (float) ($cart['club_savings'] ?? 0);
@endphp
{{-- Full-width hero (desktop) is the default. For the boxed one: Prototype tools → Home page → untick Full-width hero, or add ?hero=boxed to the link.
     The choice is kept in this browser; the link wins over it. The small script runs before the hero shows, so it does not jump --}}
<main class="ms{{ request('hero') === 'boxed' ? '' : ' ms--hero-full' }}{{ request('visitor') === 'returning' ? ' ms--returning' : '' }}" data-ms>
    {{-- New visitor is the default. Returning visitor: Prototype tools → Home page, or add ?visitor=returning to the link. Live: a returning cookie or a signed-in customer.
         As with the hero, the choice is kept in this browser and the link wins --}}
    <script>try { if (! /[?&]visitor=/.test(location.search) && localStorage.getItem('yg-home-visitor') === 'returning') document.currentScript.parentNode.classList.add('ms--returning'); } catch (e) {}</script>
    <script>try { if (! /[?&]hero=/.test(location.search) && localStorage.getItem('yg-home-hero-v2') === 'boxed') document.currentScript.parentNode.classList.remove('ms--hero-full'); } catch (e) {}</script>
    {{-- Three offers, moving on every 6 seconds (not on phones: swipe only); the button pauses them, and they hold still under the mouse, a finger or keyboard focus.
         Phones and tablets: a slider, swipe or use the dots. Desktop (from 1180px): the arrows open the next one; the small cards link straight to their product. --}}
    <section class="ms-hero" aria-label="Featured offers">
        <div class="ms-stage" data-ms-stage>
        <div class="ms-panels" data-ms-panels data-open="{{ $ms['offers'][0]['id'] }}">
            @foreach ($ms['offers'] as $offer)
                @php($save = round($offer['product']['was'] - $offer['product']['price']))
                <article class="ms-panel ms-panel--{{ $offer['id'] }}{{ $loop->first ? ' is-open' : '' }}" data-ms-panel="{{ $offer['id'] }}" data-sku="{{ $offer['product']['sku'] }}">
                    <div class="ms-big">
                        <div class="ms-big__copy">
                            <h2>{{ $offer['title'] }}</h2>
                            <p class="ms-big__line">{{ $offer['line'] }}</p>
                            <a class="ms-btn ms-btn--rose" href="{{ $offer['product']['url'] }}" target="_blank" rel="noopener">{{ $offer['cta'] }}<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                        </div>
                        @isset($offer['wide'])
                            <div class="ms-big__art"><img src="{{ $offer['wide'] }}{{ $loop->first ? '?v='.\App\Support\AssetVersion::of('images/home-preview/mobile-shop/hero-patio-roses-wide.webp') : '' }}" alt="{{ $offer['alt'] }}" width="1142" height="600" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif></div>
                        @else
                            <div class="ms-big__art"><div class="ms-big__pair"><img src="{{ $offer['photos'][0] }}" alt="{{ $offer['alt'] }}" width="500" height="500" loading="lazy"><img src="{{ $offer['photos'][1] }}" alt="" width="500" height="500" loading="lazy"></div><p class="ms-roundel" aria-hidden="true">Save <b>£{{ $save }}</b></p></div>
                        @endisset
                    </div>
                    <a class="ms-tile" href="{{ $offer['product']['url'] }}" target="_blank" rel="noopener"><img src="{{ $offer['tile'] }}" alt="" width="500" height="500" loading="lazy"><strong>{{ $offer['short'] }}</strong><span>Shop now <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span></a>
                </article>
            @endforeach
        </div>
        {{-- Desktop only. Phones and tablets swipe, or use the dots --}}
        <button type="button" class="ms-hero__arrow ms-hero__arrow--prev" data-ms-hero-step="-1" aria-label="Previous offer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
        <button type="button" class="ms-hero__arrow ms-hero__arrow--next" data-ms-hero-step="1" aria-label="Next offer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        <div class="ms-hero__nav">
            <div class="ms-dots">
                @foreach ($ms['offers'] as $offer)
                    <button type="button" data-ms-dot="{{ $offer['id'] }}" aria-label="Offer {{ $loop->iteration }}: {{ $offer['title'] }}"></button>
                @endforeach
            </div>
            <button type="button" class="ms-pause" data-ms-pause aria-label="Pause the offers"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="ms-pause__on" d="M8 5v14M16 5v14"/><path class="ms-pause__off" d="M8 5l11 7-11 7z"/></svg></button>
        </div>
        </div>
    </section>

    <section class="ms-section" aria-labelledby="ms-cats-title" data-ms-carousel>
        <div class="ms-cathead">
            <h2 class="ms-title" id="ms-cats-title">Shop by category</h2>
            {{-- Phones only: opens the mobile menu, which starts on its "Shop by category" list --}}
            <button type="button" class="ms-viewall" data-mobile-nav-trigger aria-haspopup="dialog" aria-controls="demo-mobile-nav">View all</button>
            <div class="ms-arrows">
                <button type="button" data-ms-prev aria-label="Previous categories" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button type="button" data-ms-next aria-label="More categories"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
        <div class="ms-cats" id="ms-cats" data-ms-rail>
            {{-- Sale leads: the most opened page from the homepage in GA4 --}}
            <a class="ms-cat ms-cat--sale" href="{{ route('demo.sale') }}" aria-label="Sale from 49p, Shop all sale">
                <span class="ms-cat__big"><b>Sale</b> from 49p</span>
                <span>Shop all sale</span>
            </a>
            @foreach ($ms['cats'] as $cat)
                <a class="ms-cat" href="{{ $cat['url'] }}" target="_blank" rel="noopener">
                    <img src="{{ asset($cat['image']) }}" alt="" width="160" height="160" loading="lazy">
                    <span>{{ $cat['label'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Shop by price: each card opens everything under that price --}}
    <section class="ms-section ms-prices" aria-labelledby="ms-price-title">
        <h2 class="ms-title" id="ms-price-title">Shop by price</h2>
        <div class="ms-prices__grid">
            @foreach ($ms['prices'] as $band)
                <a class="ms-price" href="{{ route('demo.price', ['max' => $band['max']]) }}">
                    <span class="ms-price__copy">
                        <strong><small>Under</small> £{{ $band['max'] }}</strong>
                        <span class="ms-price__btn">Shop now</span>
                    </span>
                    <img src="{{ $band['image'] }}" alt="" width="500" height="500" loading="lazy">
                </a>
            @endforeach
        </div>
    </section>

    {{-- Product carousels. Cards match yougarden.com's category pages: saving roundel, Feefo stars, Just / From price, View details --}}
    <svg width="0" height="0" style="position: absolute" aria-hidden="true"><symbol id="ms-star" viewBox="0 0 28 27"><path d="m9.692 9.111-9.087.674a.66.66 0 0 0-.379 1.162l5.025 4.258c2.642-.777 4.48-3.27 4.44-6.096l.001.002"/><path d="m26.912 9.798-9.093-.674-3.45-8.442a.661.661 0 0 0-1.224 0l-1.613 3.951c.58 1.075.939 2.312 1.035 3.658.27 3.737-1.917 7.252-5.399 8.553l.018.014-2.166 8.859a.66.66 0 0 0 .99.719l7.748-4.8 7.75 4.8a.66.66 0 0 0 .99-.72l-2.166-8.858 6.959-5.895a.66.66 0 0 0-.38-1.163v-.002"/></symbol></svg>
    <section class="ms-section ms-tabbed" aria-label="Featured plants" data-ms-tabs>
        <div class="ms-arrows">
            <button type="button" data-ms-prev aria-label="Previous products" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" data-ms-next aria-label="More products"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
        <div class="ms-tabs" role="tablist" aria-label="Featured plants">
            {{-- Returning visitors only: first, and open. The script below shows it and fills it in --}}
            <button type="button" role="tab" id="ms-tab-viewed" aria-controls="ms-panel-viewed" aria-selected="false" tabindex="-1" data-ms-viewed-tab hidden>Recently viewed</button>
            @foreach ($ms['tabs'] as $tab)
                <button type="button" role="tab" id="ms-tab-{{ $tab['id'] }}" aria-controls="ms-panel-{{ $tab['id'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless ($loop->first) tabindex="-1" @endunless>{{ $tab['label'] }}</button>
            @endforeach
        </div>
        <div role="tabpanel" id="ms-panel-viewed" aria-labelledby="ms-tab-viewed" hidden>
            <div class="ms-grid" data-ms-rail data-ms-viewed></div>
        </div>
        <template data-ms-spare>
            @foreach ($ms['spare'] as $p)
                @include('demo.partials.home-product-card', ['p' => $p])
            @endforeach
        </template>
        @foreach ($ms['tabs'] as $tab)
            <div role="tabpanel" id="ms-panel-{{ $tab['id'] }}" aria-labelledby="ms-tab-{{ $tab['id'] }}" @unless ($loop->first) hidden @endunless>
                <div class="ms-grid" data-ms-rail>
                    @foreach ($tab['products'] as $p)
                        @include('demo.partials.home-product-card', ['p' => $p])
                    @endforeach
                </div>
                <a class="ms-btn ms-btn--line ms-more" href="{{ $tab['url'] }}">{{ $tab['more'] }}</a>
            </div>
        @endforeach
    </section>

    {{-- Feefo service score and two real reviews: App\Support\FeefoScore --}}
    <section class="ms-section ms-reviews" aria-labelledby="ms-reviews-title">
        <div class="ms-reviews__box">
            <div class="ms-reviews__score">
                <h2 class="ms-title" id="ms-reviews-title">Rated {{ \App\Support\FeefoScore::RATING }} out of 5</h2>
                <div class="ms-stars">
                    @include('demo.partials.feefo-stars-live', ['rating' => \App\Support\FeefoScore::RATING, 'reviews' => \App\Support\FeefoScore::REVIEWS, 'hideCount' => true])
                    <img src="{{ asset('images/usp_bar/icon_4_YG.png') }}" alt="Feefo" width="78" height="26" loading="lazy">
                </div>
                <p>{{ number_format(\App\Support\FeefoScore::REVIEWS) }} service reviews</p>
            </div>
            @foreach (\App\Support\FeefoScore::QUOTES as $quote)
                <figure>
                    <blockquote>&ldquo;{{ $quote['text'] }}&rdquo;</blockquote>
                    <figcaption>{{ $quote['stars'] }} stars, {{ $quote['date'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- Under the Feefo reviews for SEO. Hidden for returning visitors in CSS, so it is always in the page --}}
    <section class="ms-section ms-about">
        <h2><img src="{{ asset('images/home-preview/philosophy-leaf-left.png') }}" alt="" width="153" height="59" loading="lazy"><span>Welcome to YouGarden <small>Where gardening is for everyone!</small></span><img src="{{ asset('images/home-preview/philosophy-leaf-right.png') }}" alt="" width="152" height="59" loading="lazy"></h2>
        <p>Easy-to-grow plants for gardens, balconies and patios, picked to give great results with very little experience.</p>
    </section>

    {{-- Club and catalogue, side by side on desktop --}}
    <div class="ms-banners">
    {{-- Same banner as yougarden.com; hidden for Club members and when Club is in the basket.
         With plants in the basket it shows the saving in pounds. yg-cart-drawer.js keeps [data-club-saving] up to date --}}
    <a class="ms-club" href="{{ $club_banner['url'] }}" data-ms-club @if ($hideClub) hidden @endif>
        <img class="ms-club__photo" src="{{ asset('images/home-preview/mobile-shop/club-photo.jpg') }}" alt="" width="813" height="510" loading="lazy">
        <span class="ms-club__copy"><strong>Join the club!</strong><b class="{{ $clubSave ? 'is-saved' : '' }}" data-club-saving data-club-default="15% Off" data-club-saved="Save {save}">{{ $clubSave ? 'Save '.$money($clubSave) : '15% Off' }}</b><span data-club-saving data-club-default="Plants &amp; Accessories" data-club-saved="on this basket">{{ $clubSave ? 'on this basket' : 'Plants & Accessories' }}</span><em>Find Out More</em></span>
    </a>

    {{-- Catalogue banner from yougarden.com: swap the image and link with each new catalogue --}}
    <a class="ms-catalogue" href="https://content.yudu.com/web/433ma/0A44t64/YouGardenWinter2026/index.html" target="_blank" rel="noopener">
        <img src="{{ asset('images/home-preview/mobile-shop/catalogue-christmas-winter.jpg') }}" alt="Christmas and Winter catalogue out now. Browse the catalogue" width="1300" height="415" loading="lazy">
    </a>
    </div>

    {{-- Same artwork as yougarden.com (16:9 images, words included): one large card and four small. Swap the images and links each month.
         Plant care and Plant Finder have no artwork yet, so .ms-promo copies the style with live text; replace them with an <img> once made --}}
    <section class="ms-section ms-month" aria-labelledby="ms-month-title" data-ms-carousel>
        <div class="ms-month__head">
            <div class="ms-month__copy">
                <h2 class="ms-title" id="ms-month-title">Garden tips and inspiration</h2>
            </div>
            <div class="ms-arrows" aria-label="Garden inspiration controls">
                <button type="button" data-ms-prev aria-label="Previous cards" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button type="button" data-ms-next aria-label="Next cards"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
        <div class="ms-tips" data-ms-rail role="region" aria-label="Garden tips and inspiration" tabindex="0">
            <a class="ms-tips__lead" href="https://www.yougarden.com/blog/gardening-jobs-for-december-3/" target="_blank" rel="noopener"><img src="{{ asset('images/home-preview/mobile-shop/jobs-december.jpg') }}" alt="Gardening jobs for December" width="853" height="480" loading="lazy"></a>
            <a href="https://www.yougarden.com/blog/plant-of-the-month-december-2026/" target="_blank" rel="noopener"><img src="{{ asset('images/home-preview/mobile-shop/plant-of-the-month-december.jpg') }}" alt="Plant of the month: standard holly tree" width="853" height="480" loading="lazy"></a>
            <a class="ms-promo ms-promo--green" href="https://www.yougarden.com/blog/category/plant-care-guides/" target="_blank" rel="noopener"><span><strong>Plant Care Guides</strong>Simple advice to help your plants thrive<b>Read More<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></b></span><img src="{{ asset('images/home-preview/mobile-shop/plant-care.jpg') }}" alt="" width="500" height="500" loading="lazy"></a>
            <a class="ms-promo" href="{{ route('demo.plant-finder') }}"><span><strong>Plant Finder</strong>Find the right plants for your garden<b>Get Started<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></b></span><img src="{{ asset('images/home-preview/live/79-4.jpg') }}" alt="" width="500" height="500" loading="lazy"></a>
            <a href="{{ route('demo.tv-live') }}"><img src="{{ asset('images/home-preview/live/78-1.jpg') }}" alt="YouGarden TV: every Thursday from 2pm" width="640" height="360" loading="lazy"></a>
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
    // Prototype tools: full-width hero on or off. Keeps the link in step, so it can be copied and shared
    var wide = document.getElementById('toggle-home-hero-full');
    if (wide) {
        wide.checked = root.classList.contains('ms--hero-full');
        wide.addEventListener('change', function () {
            root.classList.toggle('ms--hero-full', wide.checked);
            try { localStorage.setItem('yg-home-hero-v2', wide.checked ? 'full' : 'boxed'); } catch (e) {}
            var url = new URL(location.href);
            if (wide.checked) url.searchParams.delete('hero'); else url.searchParams.set('hero', 'boxed');
            history.replaceState(history.state, '', url);
        });
    }

    var all = function (s, el) { return Array.prototype.slice.call((el || root).querySelectorAll(s)); };

    var calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var phone = matchMedia('(max-width: 767.98px)'); // the hero stays still; the edge of the next offer shows there is more
    var flat = matchMedia('(min-width: 1180px)'); // desktop: one wide offer, two tiles. Below that: a slider

    // Hero: moves on every 6 seconds. Mouse over, touch, keyboard focus or the button holds it; hovering a card does not open it
    var box = root.querySelector('[data-ms-panels]'), dots = all('[data-ms-dot]'), panels = all('[data-ms-panel]'), home = box.dataset.open;
    var EVERY = 6000, timer, held = false, focused = false, stage = root.querySelector('[data-ms-stage]'), pauseBtn = stage.querySelector('[data-ms-pause]'), paused = calm;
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
        dots.forEach(function (d) { d.setAttribute('aria-current', d.dataset.msDot === id ? 'true' : 'false'); });
    };
    // Open an offer. On the slider that means sliding to it; the scroll listener below then marks it open
    var go = function (id, jump) {
        var p = panels.filter(function (x) { return x.dataset.msPanel === id; })[0];
        if (flat.matches) return open(id);
        box.scrollTo({ left: p.offsetLeft - panels[0].offsetLeft, behavior: jump || calm ? 'instant' : 'smooth' });
        if (jump) open(id);
    };
    // The offer before or after the open one, going round
    var step = function (by) {
        var at = panels.findIndex(function (p) { return p.dataset.msPanel === box.dataset.open; });
        go(panels[(at + by + panels.length) % panels.length].dataset.msPanel);
    };
    all('[data-ms-hero-step]').forEach(function (b) {
        b.addEventListener('click', function () { step(+b.dataset.msHeroStep); play(); });
    });
    // Restart the 6 seconds, or stop while something holds it
    var play = function () {
        clearTimeout(timer);
        if (phone.matches || paused || held || focused || document.hidden) return;
        timer = setTimeout(function () { step(1); play(); }, EVERY);
    };
    var hold = function (on) { held = on; play(); };
    stage.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hold(true); });
    stage.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') hold(false); });
    box.addEventListener('touchstart', function () { hold(true); }, { passive: true });
    ['touchend', 'touchcancel'].forEach(function (t) { box.addEventListener(t, function () { hold(false); }, { passive: true }); });
    stage.addEventListener('focusin', function (e) { focused = e.target.matches(':focus-visible'); play(); });
    stage.addEventListener('focusout', function () { focused = false; play(); });
    document.addEventListener('visibilitychange', play);
    var showPause = function () {
        pauseBtn.classList.toggle('is-paused', paused);
        pauseBtn.setAttribute('aria-label', paused ? 'Play the offers' : 'Pause the offers');
    };
    pauseBtn.addEventListener('click', function () { paused = !paused; showPause(); play(); });
    // Slider: follow the swipe
    var settle;
    box.addEventListener('scroll', function () {
        if (flat.matches) return;
        clearTimeout(timer);
        clearTimeout(settle);
        settle = setTimeout(function () {
            open(panels[Math.max(0, Math.min(panels.length - 1, Math.round(box.scrollLeft / box.clientWidth)))].dataset.msPanel);
            play();
        }, 120);
    }, { passive: true });
    dots.forEach(function (d) { d.addEventListener('click', function () { go(d.dataset.msDot); play(); }); });
    var reset = function () { box.scrollLeft = 0; go(home, true); showPause(); play(); };
    flat.addEventListener('change', reset);
    phone.addEventListener('change', play);
    reset();

    // Recently viewed, for returning visitors. Opening a product here or on a category page adds it (yg-recent-products: product codes, newest first)
    // The cards are copies of the ones in the other tabs, plus the spare ones in the template
    var examples = @json($ms['viewed_examples']), viewedTab = root.querySelector('[data-ms-viewed-tab]'), viewedRail = root.querySelector('[data-ms-viewed]'), cards = {};
    all('.ms-card[data-sku]').concat(all('.ms-card[data-sku]', root.querySelector('[data-ms-spare]').content)).forEach(function (c) { cards[c.dataset.sku] = cards[c.dataset.sku] || c; });
    var viewed = function () { try { return JSON.parse(localStorage.getItem('yg-recent-products')) || []; } catch (e) { return []; } };
    var showViewed = function () {
        var list = viewed().filter(function (sku) { return cards[sku]; });
        list = list.concat(examples.filter(function (sku) { return list.indexOf(sku) < 0; })).slice(0, 20); // live: drop the examples
        if (viewedRail.dataset.list === list.join()) return;
        viewedRail.dataset.list = list.join();
        viewedRail.textContent = '';
        list.forEach(function (sku) { viewedRail.appendChild(document.importNode(cards[sku], true)); });
        viewedRail.scrollLeft = 0;
        window.dispatchEvent(new Event('resize')); // the arrows check whether there is more to see
    };
    ['click', 'auxclick'].forEach(function (type) {
        root.addEventListener(type, function (e) {
            var link = e.target.closest('a'), item = link && link.closest('[data-sku]');
            if (!item || e.button > 1) return;
            try { localStorage.setItem('yg-recent-products', JSON.stringify([item.dataset.sku].concat(viewed().filter(function (sku) { return sku !== item.dataset.sku; })).slice(0, 30))); } catch (err) {}
        });
    });
    showViewed();
    window.addEventListener('pageshow', showViewed);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) showViewed(); });

    // Carousels (categories, recently viewed, and the open product tab): arrows move most of a screen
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

    // Mouse: drag a carousel to swipe it. Touch screens and trackpads already swipe by themselves
    all('[data-ms-rail]').forEach(function (r) {
        var from = null, start, moved, lastX, lastT, speed;
        r.addEventListener('dragstart', function (e) { e.preventDefault(); }); // stops the browser dragging the photo or link
        r.addEventListener('pointerdown', function (e) {
            moved = false;
            if (e.pointerType !== 'mouse' || e.button || r.scrollWidth <= r.clientWidth + 1) return;
            from = lastX = e.clientX; lastT = e.timeStamp; start = r.scrollLeft; speed = 0;
        });
        window.addEventListener('pointermove', function (e) {
            if (from === null || e.pointerType !== 'mouse') return;
            if (!e.buttons) return drop();
            if (!moved && Math.abs(e.clientX - from) < 6) return; // a small wobble is still a click
            if (!moved) { moved = true; r.classList.add('is-dragging'); }
            speed = (lastX - e.clientX) / Math.max(1, e.timeStamp - lastT);
            lastX = e.clientX; lastT = e.timeStamp;
            r.scrollLeft = start + from - e.clientX;
        });
        var drop = function () {
            if (from === null) return;
            from = null;
            if (!moved) return;
            // Carry on a little, then settle on the nearest card
            var card = r.children[1].offsetLeft - r.children[0].offsetLeft, most = r.scrollWidth - r.clientWidth;
            var to = Math.round((r.scrollLeft + speed * 250) / card) * card;
            r.scrollTo({ left: Math.max(0, Math.min(most, to)), behavior: calm ? 'instant' : 'smooth' });
            setTimeout(function () { r.classList.remove('is-dragging'); }, 450);
        };
        window.addEventListener('pointerup', drop);
        window.addEventListener('pointercancel', drop);
        // The end of a drag must not open the card under the pointer
        r.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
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
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () { select(tab); });
        tab.addEventListener('keydown', function (e) {
            var step = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
            if (!step) return;
            e.preventDefault();
            var shown = tabs.filter(function (t) { return !t.hidden; });
            select(shown[(shown.indexOf(tab) + step + shown.length) % shown.length], true);
        });
    });

    // New or returning visitor. Returning: the product tabs start with Recently viewed, and open on it
    var visitors = Array.prototype.slice.call(document.querySelectorAll('[name="home-visitor"]'));
    var showVisitor = function (returning) {
        root.classList.toggle('ms--returning', returning);
        visitors.forEach(function (v) { v.checked = (v.value === 'returning') === returning; });
        viewedTab.hidden = !returning || !viewedRail.children.length;
        select(tabs.filter(function (t) { return !t.hidden; })[0]);
    };
    showVisitor(root.classList.contains('ms--returning'));
    visitors.forEach(function (v) {
        v.addEventListener('change', function () {
            var returning = v.value === 'returning', url = new URL(location.href);
            showVisitor(returning);
            try { localStorage.setItem('yg-home-visitor', v.value); } catch (e) {}
            if (returning) url.searchParams.set('visitor', 'returning'); else url.searchParams.delete('visitor');
            history.replaceState(history.state, '', url);
            window.scrollTo({ top: 0, behavior: calm ? 'instant' : 'smooth' });
        });
    });
    // Prototype tools: current or new menu (partials/photo-menu)
    document.querySelectorAll('[name="home-menu"]').forEach(function (r) {
        r.checked = (r.value === 'new') === document.documentElement.classList.contains('nav-photo');
        r.addEventListener('change', function () {
            var url = new URL(location.href);
            document.documentElement.classList.toggle('nav-photo', r.value === 'new');
            try { localStorage.setItem('yg-menu', r.value); } catch (e) {}
            if (r.value === 'current') url.searchParams.set('menu', 'current'); else url.searchParams.delete('menu');
            history.replaceState(history.state, '', url);
            window.scrollTo({ top: 0, behavior: calm ? 'instant' : 'smooth' });
        });
    });
    // Prototype tools: Christmas or after Christmas. The server picks the offers and tabs, so this reloads
    document.querySelectorAll('[name="home-season"]').forEach(function (r) {
        r.addEventListener('change', function () {
            var url = new URL(location.href);
            url.searchParams.set('season', r.value);
            location.href = url;
        });
    });

    // Club banner goes once Club is in the basket
    document.addEventListener('yg:cart-updated', function (e) {
        var cart = e.detail || {}, box = root.querySelector('[data-ms-club]');
        if (box && cart.subtotal != null) box.hidden = !!(cart.club_member || cart.club_in_cart);
    });
})();
</script>
@endpush
