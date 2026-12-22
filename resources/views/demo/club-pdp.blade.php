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
    $plans = [
        ['auto', \App\Services\DemoCart::CLUB_SKU_AUTO, \App\Services\DemoCart::CLUB_PRICE, 'leaf-left.jpg'],
        ['manual', \App\Services\DemoCart::CLUB_SKU_MANUAL, \App\Services\DemoCart::CLUB_MANUAL_PRICE, 'leaf-right.webp'],
    ];
@endphp
<div class="demo-site demo-site--argos-home">
    @include('demo.partials.site-chrome-argos', [
        'cart' => $cart,
        'show_trust' => true,
        'search_placeholder' => 'Search plants, trees or outdoor living',
        'shop_menu' => $shop_menu,
        'trending_links' => $trending_links,
    ])

    {{-- Same design and artwork as yougarden.com/item-p-820001 --}}
    <main class="club-page">
        <header class="club-top">
            <img class="club-top__branch" src="{{ asset('images/club/left-hand-branch.png') }}" alt="" width="300" height="300">
            <img class="club-top__logo" src="{{ asset('images/club/discount-club-logo.png') }}" alt="YouGarden Discount Club" width="1360" height="1012">
            <div class="club-top__words">
                <h1>{{ $club['eyebrow'] ?: $club['title'] }}</h1>
                <p>{{ $club['opening'] }}</p>
            </div>
            <img class="club-top__branch" src="{{ asset('images/club/right-hand-branch.webp') }}" alt="" width="300" height="300">
        </header>

        <section class="club-video" aria-label="About the Club">
            <iframe title="How the YouGarden Discount Club works" src="https://player.vimeo.com/video/1042959854?dnt=1" allow="fullscreen; picture-in-picture" allowfullscreen></iframe>
            <div class="club-video__words">{!! $club['intro'] !!}</div>
        </section>

        <section class="club-plans" id="plans" aria-label="Membership options">
            <div class="club-plans__in">
                @foreach ($plans as [$plan, $sku, $price, $leaf])
                    <article class="club-plan club-plan--{{ $plan }}">
                        <img class="club-plan__leaf" src="{{ asset('images/club/'.$leaf) }}" alt="" width="97" height="283" loading="lazy">
                        <h2>{{ $club[$plan.'_title'] }}</h2>
                        <p>{{ $club[$plan.'_text'] }}</p>
                        <p class="club-plan__price">
                            @if ($price < $was)<s>Was £{{ number_format($was) }}</s> Now @endif£{{ number_format($price) }} per year
                        </p>
                        <button type="button" data-club-pdp-add data-club-sku="{{ $sku }}" aria-label="Add {{ $club[$plan.'_title'] }} to basket">Add to basket</button>
                    </article>
                @endforeach
            </div>
            <p class="club-status" data-club-pdp-status hidden role="status"></p>
        </section>

        <section class="club-benefits" aria-labelledby="club-benefits-title">
            <h2 id="club-benefits-title">{{ $club['benefits_title'] }}</h2>
            <div class="club-benefits__intro">{!! $club['benefits_intro'] !!}</div>
            <ul>
                @foreach ($club['benefits'] as $benefit)
                    <li>
                        <img src="{{ asset($benefit['image']) }}" alt="" width="165" height="175" loading="lazy">
                        <h3>{{ $benefit['title'] }}</h3>
                        {!! $benefit['text'] !!}
                    </li>
                @endforeach
            </ul>
            <div class="club-benefits__note">{!! $club['note'] !!}</div>
        </section>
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
                btn.disabled = false;
                await window.YGCartDrawer?.refresh();
                window.YGCartDrawer?.open('add_to_basket');
            } catch (err) {
                setStatus('Could not add membership. Please try again.', true);
                btn.disabled = false;
            }
        });
    });
})();
</script>
@endpush
