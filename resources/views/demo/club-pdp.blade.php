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
    $classic = request('design') === 'live';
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

    <main class="demo-club-pdp__main {{ $classic ? 'club-classic' : 'club-new' }}">
        @unless($classic)
        <nav class="demo-club-pdp__crumb" aria-label="Breadcrumb">
            <a href="{{ route('demo.home') }}">Home</a>
            <span class="demo-club-pdp__crumb-sep" aria-hidden="true">›</span>
            <span aria-current="page">YG Discount Club Annual Membership</span>
        </nav>

        @endunless
        <header class="club-intro">
            <div class="club-heading">
                <img src="{{ asset('images/club/discount-club-logo.png') }}" width="205" height="153" alt="YouGarden Discount Club">
                <div>
                    <h1>{{ $classic ? ($club['eyebrow'] ?: $club['title']) : $club['title'] }}</h1>
                    @if($classic)
                        <div class="club-opening">{!! $club['intro'] !!}</div>
                    @else
                        <p>{{ $club['eyebrow'] }}</p>
                    @endif
                </div>
            </div>
            @unless($classic)
                <div class="club-pitch">
                    <h2>{{ $club['offer_heading'] }}</h2>
                    <p>{{ $club['offer_summary'] }}</p>
                    <a href="#plans">Compare memberships</a>
                    <a href="#savings">Check your savings</a>
                </div>
            @endunless
            <iframe title="How the YouGarden Discount Club works" src="https://player.vimeo.com/video/1042959854?dnt=1" allow="fullscreen; picture-in-picture" allowfullscreen></iframe>
            @if($classic)
                <div class="club-caption">{!! $club['intro'] !!}</div>
            @endif
        </header>
        @unless($classic)
            <h2 class="club-section" id="plans">Choose your membership</h2>
        @endunless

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
                    aria-label="Add {{ $club['auto_title'] }} to basket">Add to Basket</button>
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
                    aria-label="Add {{ $club['manual_title'] }} to basket">Add to Basket</button>
            </article>
        </section>

        <p class="demo-club-pdp__status" data-club-pdp-status hidden role="status"></p>
        @unless($classic)
            <section id="savings" class="club-calc" aria-labelledby="calc-title">
                <div>
                    <h2 id="calc-title">How much could you save?</h2>
                    <label for="annual-spend">Yearly spend on plants and accessories</label>
                    <input id="annual-spend" type="range" min="0" max="1000" step="10" value="150">
                    <output for="annual-spend" id="spend-value"></output>
                </div>
                <div aria-live="polite">
                    <strong id="net-saving"></strong>
                    <p id="saving-detail"></p>
                    <small>Estimate for auto-renewal. Excludes vouchers, delivery and other discounts.</small>
                </div>
            </section>
        @endunless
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

        @unless($classic)
            <details class="club-more"><summary>About the Discount Club</summary>{!! $club['intro'] !!}</details>
            <a class="club-return" href="#plans">Back to membership options ↑</a>
        @endunless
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
    const spend = document.getElementById('annual-spend');
    if (spend) {
        const fee = @json($auto);
        const money = new Intl.NumberFormat('en-GB', {style: 'currency', currency: 'GBP'});
        function estimate() {
            const discount = Number(spend.value) * 0.15;
            const net = discount - fee;
            spend.setAttribute('aria-valuetext', '£' + spend.value);
            document.getElementById('spend-value').value = '£' + spend.value;
            document.getElementById('net-saving').textContent = net >= 0
                ? 'Save ' + money.format(net) + ' a year after the fee'
                : money.format(-net) + ' short of covering the fee';
            document.getElementById('saving-detail').textContent = money.format(discount) + ' discount less the ' + money.format(fee) + ' annual fee.';
        }
        spend.addEventListener('input', estimate);
        estimate();
    }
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
