{{-- Shopify-style home page, phone to desktop. Data: App\Support\HomeMobileShop · Styles: css/home-mobile-shop.css --}}
@php
    $ms = $mobile_shop;
    $money = fn (float $v): string => '£'.number_format($v, 2);
    $hideClub = ! empty($cart['club_member']) || ! empty($cart['club_in_cart']);
    $clubSave = $hideClub ? 0 : (float) ($cart['club_savings'] ?? 0);
@endphp
{{-- Full-width hero (desktop). ?hero=boxed in the link shows the boxed one --}}
<main class="ms{{ request('hero') === 'boxed' ? '' : ' ms--hero-full' }}{{ request('visitor') === 'returning' ? ' ms--returning' : '' }}" data-ms>
    {{-- New visitor is the default. Returning visitor: add ?visitor=returning to the link. Live: a returning cookie or a signed-in customer --}}
    {{-- Three offers, moving on every 6 seconds (not on phones: swipe only); the button pauses them, and they hold still under the mouse, a finger or keyboard focus.
         Phones and tablets: a slider, swipe or use the dots. Desktop (from 1180px): the arrows, a swipe or a drag open the next one; the small cards link straight to their product. --}}
    @if ($ms['offers'])
    <section class="ms-hero" aria-label="Featured offers">
        @php($still = \App\Support\HomeMobileShop::isSuggestedHero()) {{-- the suggested banner does not move by itself --}}
        <div class="ms-stage{{ $still ? ' ms-stage--still' : '' }}" data-ms-stage @if ($still) data-ms-still @endif>
        <div class="ms-panels ms-panels--{{ count($ms['offers']) }}" data-ms-panels data-open="{{ $ms['offers'][0]['id'] }}">
            @foreach ($ms['offers'] as $offer)
                @php([$save, $just] = [max(0, round($offer['product']['was'] - $offer['product']['price'])), $offer['product']['card']['label'] ?? 'Just'])
                <article class="ms-panel ms-panel--{{ $offer['id'] }}{{ $loop->first ? ' is-open' : '' }}" data-ms-panel="{{ $offer['id'] }}" data-sku="{{ $offer['product']['sku'] }}">
                    <div class="ms-big">
                        <div class="ms-big__copy">
                            <h2>{{ $offer['title'] }}</h2>
                            <p class="ms-big__line">{{ $offer['line'] }}</p>
                            @isset($offer['code'])
                                <p class="ms-big__code"><b>Code </b><strong>{{ $offer['code'] }}</strong><span>{{ $offer['ends'] }}</span></p>
                            @else
                            <p class="ms-big__price">{{ $just }} <strong>{{ $money($offer['product']['price']) }}</strong>@if ($save) <s>RRP {{ $money($offer['product']['was']) }}</s>@endif</p>
                            @endisset
                            <a class="ms-btn ms-btn--rose" href="{{ $offer['product']['url'] }}">{{ $offer['cta'] }}<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                            @isset($offer['promise'])<p class="ms-big__promise"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>{{ $offer['promise'] }}</p>@endisset
                        </div>
                        @isset($offer['wide'])
                            <div class="ms-big__art"><img src="{{ asset($offer['wide']) }}" alt="{{ $offer['alt'] }}" width="1142" height="600" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif></div>
                        @else
                            <div class="ms-big__art"><div class="ms-big__one{{ $offer['close'] ? ' ms-big__one--pair' : '' }}">@if ($offer['close'])<img class="ms-big__close" src="{{ asset($offer['close']) }}" alt="" width="600" height="600" loading="lazy">@endif<img src="{{ asset($offer['photo']) }}" alt="{{ $offer['alt'] }}" width="600" height="600" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif></div>@isset($offer['badge'])<p class="ms-roundel ms-roundel--promo" aria-hidden="true"><b>{{ $offer['badge'][0] }}</b> {{ $offer['badge'][1] }}</p>@elseif ($save)<p class="ms-roundel" aria-hidden="true">Save <b>£{{ $save }}</b></p>@endisset</div>
                        @endisset
                    </div>
                    <a class="ms-tile" href="{{ $offer['product']['url'] }}"><img src="{{ asset($offer['tile']) }}" alt="" width="500" height="500" loading="lazy">@isset($offer['tag'])<i class="ms-tile__tag">{{ $offer['tag'] }}</i>@endisset<strong>{{ $offer['short'] }}</strong><em>{{ isset($offer['code']) ? 'Code '.$offer['code'] : $just.' '.$money($offer['product']['price']) }}@if ($save)<b>Save £{{ $save }}</b>@endif</em><span>Shop now <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span></a>
                </article>
            @endforeach
        </div>
        @if (count($ms['offers']) > 1)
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
        @endif
        </div>
    </section>
    @endif

    <section class="ms-section" aria-labelledby="ms-cats-title" data-ms-carousel>
        <div class="ms-cathead">
            <h2 class="ms-title" id="ms-cats-title">{{ $ms['cats_title'] }}</h2>
            {{-- Phones only: opens the mobile menu, which starts on its "Shop by category" list --}}
            <button type="button" class="ms-viewall" data-mobile-nav-trigger aria-haspopup="dialog" aria-controls="demo-mobile-nav">View all</button>
            <div class="ms-arrows">
                <button type="button" data-ms-prev aria-label="Previous categories" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button type="button" data-ms-next aria-label="More categories"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
        <div class="ms-cats" id="ms-cats" data-ms-rail>
            {{-- Sale leads: the most opened page from the homepage in GA4 --}}
            <a class="ms-cat ms-cat--sale" href="{{ $ms['sale_tile']['url'] }}" aria-label="{{ $ms['sale_tile']['big'] }} {{ $ms['sale_tile']['rest'] }}, {{ $ms['sale_tile']['small'] }}">
                <span class="ms-cat__big"><b>{{ $ms['sale_tile']['big'] }}</b> {{ $ms['sale_tile']['rest'] }}</span>
                <span>{{ $ms['sale_tile']['small'] }}</span>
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
        <h2 class="ms-title" id="ms-price-title">{{ $ms['prices_title'] }}</h2>
        <div class="ms-prices__grid">
            @foreach ($ms['prices'] as $band)
                <a class="ms-price" href="{{ route('demo.price', ['max' => $band['max']]) }}">
                    <span class="ms-price__copy">
                        <strong><small>Under</small> £{{ $band['max'] }}</strong>
                        <span class="ms-price__btn">Shop now<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                    </span>
                    <span class="ms-price__art"><img src="{{ asset($band['image']) }}" alt="" width="500" height="500" loading="lazy"></span>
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

    {{-- Feefo service score and two real reviews --}}
    @if ($ms['reviews']['show'])
    <section class="ms-section ms-reviews" aria-labelledby="ms-reviews-title">
        <div class="ms-reviews__box">
            <div class="ms-reviews__score">
                <h2 class="ms-title" id="ms-reviews-title">Rated {{ $ms['reviews']['rating'] }} out of 5</h2>
                <div class="ms-stars">
                    @include('demo.partials.feefo-stars-live', ['rating' => $ms['reviews']['rating'], 'reviews' => $ms['reviews']['count'], 'hideCount' => true])
                    <img src="{{ asset('images/usp_bar/icon_4_YG.png') }}" alt="Feefo" width="78" height="26" loading="lazy">
                </div>
                <p>{{ number_format($ms['reviews']['count']) }} service reviews</p>
            </div>
            @foreach ($ms['reviews']['quotes'] as $quote)
                <figure>
                    <blockquote>&ldquo;{{ $quote['text'] }}&rdquo;</blockquote>
                    <figcaption>{{ $quote['stars'] }} stars, {{ $quote['date'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Under the Feefo reviews for SEO. Hidden for returning visitors in CSS, so it is always in the page --}}
    <section class="ms-section ms-about">
        <h2><img src="{{ asset('images/home-preview/philosophy-leaf-left.png') }}" alt="" width="153" height="59" loading="lazy"><span>{{ $ms['welcome']['title'] }} <small>{{ $ms['welcome']['subtitle'] }}</small></span><img src="{{ asset('images/home-preview/philosophy-leaf-right.png') }}" alt="" width="152" height="59" loading="lazy"></h2>
        @foreach (preg_split('/\R\s*\R/', $ms['welcome']['text'], -1, PREG_SPLIT_NO_EMPTY) as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </section>

    {{-- Club and catalogue, side by side on desktop --}}
    <div class="ms-banners">
    {{-- Same banner as yougarden.com; hidden for Club members and when Club is in the basket.
         With plants in the basket it shows the saving in pounds. yg-cart-drawer.js keeps [data-club-saving] up to date --}}
    @if ($ms['club']['image'] === '/images/home-preview/mobile-shop/club-banner.webp')
        <a class="ms-club-banner" href="{{ $ms['club']['url'] }}" data-ms-club @if ($hideClub) hidden @endif>
            <img src="{{ asset($ms['club']['image']) }}" alt="{{ $ms['club']['title'] }} {{ $ms['club']['offer'] }} {{ $ms['club']['line'] }}. {{ $ms['club']['button'] }}" width="1300" height="510" loading="lazy">
            <span data-club-saving data-club-default="" data-club-saved="Save {save} on this basket">{{ $clubSave ? 'Save '.$money($clubSave).' on this basket' : '' }}</span>
        </a>
    @else
        <a class="ms-club" href="{{ $ms['club']['url'] }}" data-ms-club @if ($hideClub) hidden @endif>
            <img class="ms-club__photo" src="{{ asset($ms['club']['image']) }}" alt="" width="813" height="510" loading="lazy">
            <span class="ms-club__copy"><strong>{{ $ms['club']['title'] }}</strong><b class="{{ $clubSave ? 'is-saved' : '' }}" data-club-saving data-club-default="{{ $ms['club']['offer'] }}" data-club-saved="Save {save}">{{ $clubSave ? 'Save '.$money($clubSave) : $ms['club']['offer'] }}</b><span data-club-saving data-club-default="{{ $ms['club']['line'] }}" data-club-saved="on this basket">{{ $clubSave ? 'on this basket' : $ms['club']['line'] }}</span><em>{{ $ms['club']['button'] }}</em></span>
        </a>
    @endif

    {{-- Catalogue banner from yougarden.com: swap the image and link with each new catalogue --}}
    @if ($ms['catalogue']['image'])
    <a class="ms-catalogue" href="{{ $ms['catalogue']['url'] }}">
        <img src="{{ asset($ms['catalogue']['image']) }}" alt="{{ $ms['catalogue']['alt'] }}" width="1300" height="415" loading="lazy">
    </a>
    @endif
    </div>

    {{-- Same artwork as yougarden.com (16:9 images, words included): one large card and four small. Swap the images and links each month.
         Plant care and Plant Finder have no artwork yet, so .ms-promo copies the style with live text; replace them with an <img> once made --}}
    <section class="ms-section ms-month" aria-labelledby="ms-month-title" data-ms-carousel>
        <div class="ms-month__head">
            <div class="ms-month__copy">
                <h2 class="ms-title" id="ms-month-title">{{ $ms['tips_title'] }}</h2>
            </div>
            <div class="ms-arrows" aria-label="Garden inspiration controls">
                <button type="button" data-ms-prev aria-label="Previous cards" disabled><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
                <button type="button" data-ms-next aria-label="Next cards"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            </div>
        </div>
        <div class="ms-tips" data-ms-rail role="region" aria-label="Garden tips and inspiration" tabindex="0">
            @foreach ($ms['tips'] as $tip)
                @if ($tip['title'] === '')
                    <a @if ($loop->first) class="ms-tips__lead" @endif href="{{ $tip['url'] }}"><img src="{{ asset($tip['image']) }}" alt="{{ $tip['text'] }}" width="853" height="480" loading="lazy"></a>
                @else
                    <a class="ms-promo{{ $tip['green'] ? ' ms-promo--green' : '' }}{{ $loop->first ? ' ms-tips__lead' : '' }}" href="{{ $tip['url'] }}"><span><strong>{{ $tip['title'] }}</strong>{{ $tip['text'] }}@if ($tip['button'])<b>{{ $tip['button'] }}<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></b>@endif</span><img src="{{ asset($tip['image']) }}" alt="" width="500" height="500" loading="lazy"></a>
                @endif
            @endforeach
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
    var phone = matchMedia('(max-width: 767.98px)'); // no dots or pause button here: the hero goes round once, then stops. A swipe stops it too
    var flat = matchMedia('(min-width: 1180px)'); // desktop: one wide offer, two tiles. Below that: a slider

    @if (count($ms['offers']) > 1)
    // Hero: moves on every 6 seconds. Mouse over, touch, keyboard focus or the button holds it; hovering a card does not open it
    var box = root.querySelector('[data-ms-panels]'), dots = all('[data-ms-dot]'), panels = all('[data-ms-panel]'), home = box.dataset.open;
    var EVERY = 6000, timer, held = false, focused = false, stage = root.querySelector('[data-ms-stage]'), pauseBtn = stage.querySelector('[data-ms-pause]'), paused = calm || stage.hasAttribute('data-ms-still'), turns = 0;
    // Desktop: the open offer is always on the left, where its stone panel runs into the header. It fades over the last one, so the curve
    // and badge seem to stay put while the photo and words change; the small cards move along. --o is each card's place in the row
    var place = function (id) {
        var at = panels.findIndex(function (p) { return p.dataset.msPanel === id; });
        panels.forEach(function (p, i) { p.style.setProperty('--o', (i - at + panels.length) % panels.length); });
    };
    var change = function (id) {
        var was = panels.filter(function (p) { return p.classList.contains('is-open'); })[0], now = panels.filter(function (p) { return p.dataset.msPanel === id; })[0];
        var left = function (p) { return p.getBoundingClientRect().left; }, from = panels.map(left);
        var last = was.querySelector('.ms-big').cloneNode(true), card = now.cloneNode(true), edge = left(box), small = now.offsetWidth, by = small + parseFloat(getComputedStyle(box).columnGap);
        all('.ms-ghost').forEach(function (g) { g.remove(); });
        // The card that is opening carries on out of the row, so no gap shows behind it
        card.className = 'ms-panel ms-ghost';
        card.querySelector('.ms-big').remove();
        card.inert = true;
        card.setAttribute('aria-hidden', 'true');
        card.removeAttribute('data-ms-panel');
        card.style.cssText = 'position:absolute;z-index:0;top:0;width:' + small + 'px;left:' + (left(now) - edge) + 'px';
        var back = now.style.getPropertyValue('--o') === '2';
        place(id);
        last.classList.add('ms-ghost');
        last.inert = true;
        last.setAttribute('aria-hidden', 'true');
        now.insertBefore(last, now.firstChild);
        var big = now.querySelector('.ms-big:not(.ms-ghost)'), how = { duration: 650, easing: 'cubic-bezier(.3, .7, .2, 1)' };
        big.animate([{ opacity: 0 }, { opacity: 1 }], how).onfinish = function () { last.remove(); card.remove(); };
        // The old words clear first, then the new ones come in
        last.querySelector('.ms-big__copy').animate([{ opacity: 1 }, { opacity: 0 }], { duration: 160, fill: 'forwards' });
        big.querySelector('.ms-big__copy').animate([{ opacity: 0, transform: 'translateX(-24px)' }, { opacity: 1, transform: 'none' }], { duration: 420, delay: 200, easing: 'ease-out', fill: 'backwards' });
        box.appendChild(card);
        card.animate([{ transform: 'none' }, { transform: 'translateX(' + (back ? by : -by) + 'px)' }], how);
        panels.forEach(function (p, i) {
            if (p === now) return;
            var x = p === was ? (back ? -by : by) : from[i] - left(p);
            p.animate([{ transform: 'translateX(' + x + 'px)' }, { transform: 'none' }], how);
        });
    };
    var open = function (id) {
        if (flat.matches && !calm && id !== box.dataset.open) change(id); else place(id);
        box.dataset.open = id;
        panels.forEach(function (p) {
            var on = p.dataset.msPanel === id, tile = p.querySelector('.ms-tile');
            p.classList.toggle('is-open', on);
            p.querySelector('.ms-big:not(.ms-ghost)').inert = !on;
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
    // Desktop: swipe on a touchscreen, two fingers sideways on a trackpad, or drag with the mouse. Phones and tablets scroll the slider itself
    if (!stage.hasAttribute('data-ms-still')) {
        var start = null, dragged = false, quiet, wheeled = 0, spent = false;
        box.addEventListener('pointerdown', function (e) {
            dragged = false;
            start = flat.matches && e.button === 0 ? [e.clientX, e.clientY] : null;
        });
        window.addEventListener('pointermove', function (e) {
            if (!start) return;
            var x = e.clientX - start[0], y = e.clientY - start[1];
            if (Math.abs(x) + Math.abs(y) > 10) dragged = true;
            if (Math.abs(x) < 50 || Math.abs(x) < Math.abs(y)) return;
            start = null;
            step(x < 0 ? 1 : -1);
            play();
        });
        ['pointerup', 'pointercancel'].forEach(function (t) {
            window.addEventListener(t, function () { start = null; setTimeout(function () { dragged = false; }); });
        });
        // A drag is not a click on the card under it
        box.addEventListener('click', function (e) { if (dragged) { e.preventDefault(); e.stopPropagation(); } }, true);
        box.addEventListener('dragstart', function (e) { if (flat.matches) e.preventDefault(); });
        // One offer per trackpad swipe, however long it runs on
        box.addEventListener('wheel', function (e) {
            if (!flat.matches || Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return;
            e.preventDefault();
            clearTimeout(quiet);
            quiet = setTimeout(function () { wheeled = 0; spent = false; }, 160);
            wheeled += e.deltaX;
            if (spent || Math.abs(wheeled) < 40) return;
            spent = true;
            step(wheeled > 0 ? 1 : -1);
            play();
        }, { passive: false });
    }
    // Restart the 6 seconds, or stop while something holds it
    var play = function () {
        clearTimeout(timer);
        if ((phone.matches && turns >= panels.length) || paused || held || focused || document.hidden) return;
        timer = setTimeout(function () { turns++; step(1); play(); }, EVERY);
    };
    var hold = function (on) { held = on; play(); };
    stage.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') hold(true); });
    stage.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') hold(false); });
    box.addEventListener('touchstart', function () { if (phone.matches) turns = panels.length; hold(true); }, { passive: true });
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
    @endif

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
    viewedTab.hidden = !root.classList.contains('ms--returning') || !viewedRail.children.length;
    select(tabs.filter(function (t) { return !t.hidden; })[0]);

    // Club banner goes once Club is in the basket
    document.addEventListener('yg:cart-updated', function (e) {
        var cart = e.detail || {}, box = root.querySelector('[data-ms-club]');
        if (box && cart.subtotal != null) box.hidden = !!(cart.club_member || cart.club_in_cart);
    });
})();
</script>
@endpush
