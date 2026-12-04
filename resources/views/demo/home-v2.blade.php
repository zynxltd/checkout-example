@extends('demo.layout')

@section('title', 'Buy Plants Online from YouGarden | Online Garden Centre')

@section('body_class', 'demo-home-v2')

@push('head')
    <meta name="description" content="Easy-to-grow plants, trees, bulbs and Christmas favourites delivered to your door, with a free 30 day refund and our double guarantee on hardy plants.">
    <link rel="preload" as="image" href="{{ $hero[0]['image'] }}">
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ filemtime(public_path('css/yg-drawer-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-reviews-footer.css') }}?v={{ filemtime(public_path('css/demo-pdp-reviews-footer.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/home-v2.css') }}?v={{ filemtime(public_path('css/home-v2.css')) }}">
@endpush

@section('content')
@php
    $money = fn (float $v): string => '£'.number_format($v, 2);
    $main = $hero[0];
    $side = array_slice($hero, 1, 2);
    $member = ! empty($club_member);
@endphp
<div class="demo-site demo-site--home-v2">
    @include('demo.partials.site-chrome', [
        'cart' => $cart,
        'show_trust' => true,
    ])

    <main class="hv" id="main">
        {{-- ---------- hero: one clear seasonal message + the three live offers ---------- --}}
        <section class="hv-hero" aria-labelledby="hv-hero-title">
            <div class="hv-hero__main">
                <div class="hv-hero__copy">
                    <p class="hv-kicker">The Christmas Shop</p>
                    <h1 class="hv-hero__title" id="hv-hero-title">Bring Christmas magic to your home and garden</h1>
                    <p class="hv-hero__lede">Real Christmas trees, holly standards, wreaths and festive plants, delivered straight to your door.</p>
                    <div class="hv-hero__actions">
                        <a class="hv-btn hv-btn--light" href="{{ route('demo.christmas') }}">Shop Christmas</a>
                        <a class="hv-link hv-link--light" href="{{ route('demo.sale') }}">See all offers</a>
                    </div>
                </div>
                <a class="hv-hero__feature" href="{{ $main['href'] }}">
                    <img src="{{ $main['image'] }}" alt="{{ $main['name'] }}" width="500" height="500" fetchpriority="high">
                    <span class="hv-tag">
                        <span class="hv-tag__save">Save {{ $money($main['save']) }}</span>
                        <span class="hv-tag__name">{{ $main['name'] }}</span>
                        <span class="hv-tag__price"><strong>{{ $money($main['price']) }}</strong> <s>RRP {{ $money($main['rrp']) }}</s></span>
                    </span>
                </a>
            </div>

            <div class="hv-hero__side">
                @foreach ($side as $offer)
                    <a class="hv-offer" href="{{ $offer['href'] }}">
                        <img src="{{ $offer['image'] }}" alt="" width="500" height="500" loading="eager">
                        <span class="hv-offer__body">
                            <span class="hv-offer__save">Save {{ $money($offer['save']) }}</span>
                            <span class="hv-offer__name">{{ $offer['name'] }}</span>
                            <span class="hv-offer__meta">{{ $offer['variant'] }}</span>
                            <span class="hv-offer__price"><strong>{{ $money($offer['price']) }}</strong> <s>RRP {{ $money($offer['rrp']) }}</s></span>
                            <span class="hv-offer__cta">Shop now <span aria-hidden="true">→</span></span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- ---------- shop by category ---------- --}}
        <section class="hv-cats" aria-labelledby="hv-cats-title">
            <h2 class="hv-h2 visually-hidden" id="hv-cats-title">Shop by category</h2>
            <ul class="hv-cats__track" data-hv-scroller>
                @foreach ($categories as $cat)
                    <li>
                        <a class="hv-cat{{ ! empty($cat['tone']) ? ' hv-cat--'.$cat['tone'] : '' }}" href="{{ $cat['url'] }}">
                            <span class="hv-cat__img">
                                @if ($cat['image'])
                                    <img src="{{ asset($cat['image']) }}" alt="" width="160" height="160" loading="lazy">
                                @else
                                    <span class="hv-cat__sale">Up to<br><strong>65%</strong>off</span>
                                @endif
                            </span>
                            <span class="hv-cat__label">{{ $cat['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- ---------- top picks ---------- --}}
        @include('demo.partials.home-v2-rail', [
            'id' => 'top-picks',
            'title' => 'Top picks this week',
            'sub' => 'Our most popular plants right now',
            'link' => ['label' => 'Shop best sellers', 'url' => 'https://www.yougarden.com/garden-plants/popular-garden-plants'],
            'items' => $top_picks,
            'flag' => 'Most popular',
        ])

        {{-- ---------- club ---------- --}}
        @if ($member)
            <section class="hv-club hv-club--member" aria-label="YouGarden Club">
                <img class="hv-club__logo" src="{{ asset('images/club/discount-club-logo.png') }}" alt="YouGarden Discount Club" width="140" height="80" loading="lazy">
                <p class="hv-club__text"><strong>Welcome back, Club member.</strong> Your 15% discount is applied to every plant and accessory in your basket.</p>
                <a class="hv-btn hv-btn--purple" href="{{ route('demo.account.home') }}">My account</a>
            </section>
        @else
            <section class="hv-club" aria-labelledby="hv-club-title">
                <img class="hv-club__logo" src="{{ asset('images/club/discount-club-logo.png') }}" alt="" width="140" height="80" loading="lazy">
                <div class="hv-club__copy">
                    <h2 class="hv-club__title" id="hv-club-title">Save 15% on every order with the YouGarden Club</h2>
                    <ul class="hv-club__perks">
                        <li><strong>15% off</strong> all plants &amp; accessories</li>
                        <li><strong>£20</strong> in product vouchers</li>
                        <li><strong>2 x free P&amp;P</strong> vouchers</li>
                    </ul>
                </div>
                <div class="hv-club__buy">
                    <p class="hv-club__price"><s>£20</s> <strong>£10</strong> a year</p>
                    <a class="hv-btn hv-btn--purple" href="{{ route('demo.club') }}">Join the Club</a>
                </div>
            </section>
        @endif

        {{-- ---------- two promos: bulbs offer + TV ---------- --}}
        <section class="hv-promos" aria-label="More from YouGarden">
            <a class="hv-promo hv-promo--bulbs" href="https://www.yougarden.com/garden-plants/garden-bulbs/3-for-2-bulb-packs-offer">
                <img src="{{ \App\Support\HomeV2::s3('200549') }}" alt="" width="500" height="500" loading="lazy">
                <span class="hv-promo__body">
                    <span class="hv-kicker">Bulb packs</span>
                    <span class="hv-promo__title">3 for 2 on spring bulbs</span>
                    <span class="hv-promo__text">Buy any three bulb packs and only pay for two.</span>
                    <span class="hv-link">Shop the offer <span aria-hidden="true">→</span></span>
                </span>
            </a>
            <a class="hv-promo hv-promo--tv" href="{{ route('demo.tv-live') }}">
                <span class="hv-promo__body">
                    <span class="hv-kicker hv-kicker--tv"><span class="hv-tv">TV</span> YouGarden TV</span>
                    <span class="hv-promo__title">Live from the Potting Shed</span>
                    <span class="hv-promo__text">Expert advice, show-only offers and free gifts for live viewers.</span>
                    @if ($next_show)
                        <span class="hv-promo__next">
                            @if ($next_show['is_live'])
                                <span class="hv-dot" aria-hidden="true"></span> Live now
                            @else
                                Next show: <strong>{{ $next_show['day'] }} {{ $next_show['time'] }}</strong>
                            @endif
                        </span>
                    @endif
                    <span class="hv-link">Watch &amp; shop the show <span aria-hidden="true">→</span></span>
                </span>
            </a>
        </section>

        {{-- ---------- sale ---------- --}}
        @include('demo.partials.home-v2-rail', [
            'id' => 'bulb-sale',
            'title' => 'Bulb sale — up to 65% off',
            'sub' => 'Spring-flowering bulbs, reduced',
            'link' => ['label' => 'Shop the sale', 'url' => route('demo.sale')],
            'items' => $sale,
            'flag' => 'Sale',
            'tone' => 'sale',
        ])

        {{-- ---------- why YouGarden ---------- --}}
        <section class="hv-trust" aria-labelledby="hv-trust-title">
            <h2 class="hv-h2" id="hv-trust-title">Shop with confidence</h2>
            <ul class="hv-trust__grid">
                <li>
                    <span class="hv-trust__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="26" height="26"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3zm-3 9l2 2 4-4"/></svg>
                    </span>
                    <strong>Double guarantee</strong>
                    <span>Not totally happy? Return within 30 days for a replacement or full refund. If a hardy plant fails to thrive after that, we'll replace it free — you just pay P&amp;P.</span>
                </li>
                <li>
                    <span class="hv-trust__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="26" height="26"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 21c5-3 8-7 8-12a8 8 0 0 0-16 0c0 5 3 9 8 12zm0-12v6m-3-3l3-3 3 3"/></svg>
                    </span>
                    <strong>Easy to grow</strong>
                    <span>From thousands of plants we've picked the ones that really perform, so you get great results even with little experience.</span>
                </li>
                <li>
                    <span class="hv-trust__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="26" height="26"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v9H3zm11 3h4l3 3v3h-7zM7 19a2 2 0 1 0 0-.1M18 19a2 2 0 1 0 0-.1"/></svg>
                    </span>
                    <strong>Straight to your door</strong>
                    <span>Affordable plants delivered straight to your door, ready to plant.</span>
                </li>
                <li>
                    <span class="hv-trust__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="26" height="26"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4l-5.2 2.7 1-5.8L3.5 9.2l5.9-.9z"/></svg>
                    </span>
                    <strong>10 years of trusted service</strong>
                    <span>Feefo Trusted Service award, based on independent customer reviews.</span>
                </li>
            </ul>
        </section>

        {{-- ---------- about (SEO) ---------- --}}
        <section class="hv-about" aria-labelledby="hv-about-title">
            <h2 class="hv-h2" id="hv-about-title">Plants that are easy to grow, delivered to your door</h2>
            <div class="hv-about__body" id="hv-about-body" data-collapsed="true">
                <p>YouGarden is an online garden centre for everyone. We have only chosen plants that are easy to grow and will give successful results with a minimum of experience. From the thousands of plants available, we have picked those that really work and perform — we have done the sifting and choosing for you, to bring you the best.</p>
                <p>That's right; you do not even need a garden to get growing. Many of our plants can be grown on balconies, small patios and decking, so you can catch the growing bug, and even grow your own freshest fruit and vegetables too.</p>
                <p>Shop roses, perennials, shrubs, fruit trees, spring bulbs, houseplants and outdoor living essentials, with new plants added every week and seasonal favourites for Christmas.</p>
            </div>
            <button type="button" class="hv-about__toggle" data-hv-more aria-expanded="false" aria-controls="hv-about-body">Read more</button>
        </section>
    </main>

    @include('demo.partials.site-shell-footer')
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection

@push('scripts')
    <script>window.__YG_CART_DRAWER_ENABLED = true;</script>
    <script src="{{ asset('js/home-v2.js') }}?v={{ filemtime(public_path('js/home-v2.js')) }}" defer></script>
@endpush
