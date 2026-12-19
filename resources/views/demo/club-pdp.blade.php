@extends('demo.layout')

@section('title', $club['page_title'])
@section('description', $club['seo_description'])

@section('body_class', 'demo-club-pdp')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-club-pdp.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-club-pdp.css') }}">
@endpush

@section('content')
@php
    $was = \App\Services\DemoCart::CLUB_WAS_PRICE;
    $auto = \App\Services\DemoCart::CLUB_PRICE;
    $manual = \App\Services\DemoCart::CLUB_MANUAL_PRICE;
@endphp
<div class="demo-site demo-site--argos-home">
    @include('demo.partials.site-chrome-argos', [
        'cart' => $cart,
        'show_trust' => true,
        'search_placeholder' => 'Search plants, trees or outdoor living',
        'shop_menu' => $shop_menu,
        'trending_links' => $trending_links,
    ])

    <main class="demo-club-pdp__main">
        <nav class="demo-club-pdp__crumb" aria-label="Breadcrumb">
            <a href="{{ route('demo.home') }}">Home</a>
            <span class="demo-club-pdp__crumb-sep" aria-hidden="true">›</span>
            <span aria-current="page">YG Discount Club Annual Membership</span>
        </nav>

        <header class="demo-club-pdp__hero">
            <div class="demo-club-pdp__hero-media">
                <img
                    class="demo-club-pdp__logo"
                    src="{{ asset('images/club/discount-club-logo.png') }}"
                    alt="YouGarden Discount Club"
                    width="420"
                    height="168"
                >
            </div>
            <div class="demo-club-pdp__hero-copy">
                <p class="demo-club-pdp__sku">Item code: 820001</p>
                <h1 class="demo-club-pdp__title">{{ $club['title'] }}</h1>
                <p class="demo-club-pdp__eyebrow">{{ $club['eyebrow'] }}</p>
                <div class="demo-club-pdp__lede">{!! $club['intro'] !!}</div>
            </div>
        </header>

        <section class="demo-club-pdp__offers" aria-label="Membership options">
            <article class="demo-club-pdp__offer demo-club-pdp__offer--auto">
                <h2 class="demo-club-pdp__offer-title">{{ $club['auto_title'] }}</h2>
                <p class="demo-club-pdp__offer-desc">{{ $club['auto_text'] }}</p>
                <p class="demo-club-pdp__offer-price">
                    <span class="demo-club-pdp__was">WAS £{{ number_format($was, 0) }}</span>
                    <span class="demo-club-pdp__now">Now £{{ number_format($auto, 0) }} Per Year</span>
                </p>
                <button
                    type="button"
                    class="demo-club-pdp__btn demo-club-pdp__btn--pink"
                    data-club-pdp-add
                    data-club-sku="{{ \App\Services\DemoCart::CLUB_SKU_AUTO }}"
                >Add to Basket</button>
            </article>

            <article class="demo-club-pdp__offer demo-club-pdp__offer--manual">
                <h2 class="demo-club-pdp__offer-title">{{ $club['manual_title'] }}</h2>
                <p class="demo-club-pdp__offer-desc">{{ $club['manual_text'] }}</p>
                <p class="demo-club-pdp__offer-price demo-club-pdp__offer-price--single">
                    <span class="demo-club-pdp__now demo-club-pdp__now--purple">£{{ number_format($manual, 0) }} Per Year</span>
                </p>
                <button
                    type="button"
                    class="demo-club-pdp__btn demo-club-pdp__btn--purple"
                    data-club-pdp-add
                    data-club-sku="{{ \App\Services\DemoCart::CLUB_SKU_MANUAL }}"
                >Add to Basket</button>
            </article>
        </section>

        <section class="demo-club-pdp__benefits" aria-labelledby="demo-club-benefits-title">
            <h2 class="demo-club-pdp__benefits-title" id="demo-club-benefits-title">{{ $club['benefits_title'] }}</h2>
            <p class="demo-club-pdp__benefits-intro">{{ $club['benefits_intro'] }}</p>

            <ul class="demo-club-pdp__benefit-grid">
                @foreach ($club['benefits'] as $benefit)
                    <li class="demo-club-pdp__benefit">
                        <img class="demo-club-pdp__benefit-icon" src="{{ asset($benefit['image']) }}" alt="" width="72" height="72" loading="lazy">
                        <h3 class="demo-club-pdp__benefit-title">{{ $benefit['title'] }}</h3>
                        <div class="demo-club-pdp__benefit-text">{!! $benefit['text'] !!}</div>
                    </li>
                @endforeach
            </ul>
        </section>

        <p class="demo-club-pdp__status" data-club-pdp-status hidden role="status"></p>
    </main>

    @include('demo.partials.site-shell-footer')
    <div id="yg-drawer-mount">
        @include('demo.partials.drawer', ['cart' => $cart])
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var buttons = document.querySelectorAll('[data-club-pdp-add]');
    var status = document.querySelector('[data-club-pdp-status]');
    if (!buttons.length || !window.YG_DEMO_ROUTES || !window.YG_DEMO_ROUTES.club) return;

    function token() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function setStatus(message, isError) {
        if (!status) return;
        status.hidden = !message;
        status.textContent = message || '';
        status.classList.toggle('is-error', !!isError);
    }

    buttons.forEach(function (btn) {
        btn.addEventListener('click', async function () {
            if (btn.disabled) return;
            btn.disabled = true;
            setStatus('Adding membership…', false);
            try {
                var res = await fetch(window.YG_DEMO_ROUTES.club, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token(),
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ sku: btn.getAttribute('data-club-sku') || '' }),
                });
                var data = await res.json().catch(function () { return {}; });
                if (!res.ok) {
                    setStatus(data.error || 'Could not add membership.', true);
                    btn.disabled = false;
                    return;
                }
                setStatus('Membership added to basket.', false);
                if (window.YGCartDrawer && typeof window.YGCartDrawer.applyCartResponse === 'function') {
                    window.YGCartDrawer.applyCartResponse(data, { keepOpen: true });
                } else if (data.html && document.querySelector('[data-cart-drawer]')) {
                    location.reload();
                } else {
                    location.href = window.YG_DEMO_ROUTES.checkout || '/checkout';
                }
            } catch (err) {
                setStatus('Could not add membership. Please try again.', true);
                btn.disabled = false;
            }
        });
    });
})();
</script>
@endpush
