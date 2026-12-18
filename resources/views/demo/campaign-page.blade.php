{{-- Shared shell for the campaign landings (/new, /christmas, /sale). Pages extend this and set the title. --}}
@extends('demo.layout')

@section('body_class', 'demo-listing demo-campaign demo-campaign--'.$landing['key'])

@push('head')
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-reviews-footer.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-pdp-reviews-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-listing.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-listing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/campaign-landing.css') }}?v={{ \App\Support\AssetVersion::of('css/campaign-landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-shop-pages.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-shop-pages.css') }}">
@endpush

@section('content')
<div class="demo-site demo-site--campaign">
    @include('demo.partials.site-chrome', [
        'cart' => $cart,
        'show_trust' => true,
        'search_placeholder' => $search_placeholder ?? null,
        'shop_menu' => $shop_menu,
        'trending_links' => $trending_links,
    ])

    <main class="demo-campaign-main">
        @include('demo.partials.campaign-landing', ['landing' => $landing])
    </main>

    @include('demo.partials.site-shell-footer')

    <button type="button" class="demo-listing-back-top" id="demo-listing-back-top" aria-label="Back to top">↑</button>
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>

@include('demo.partials.listing-quick-view')

<div class="demo-prototype-stack" id="demo-listing-prototype-stack">
    <button type="button" class="demo-prototype-stack__dock" data-prototype-dock aria-expanded="false" aria-controls="demo-listing-prototype-stack-body">Prototype tools</button>
    <div class="demo-prototype-stack__body" id="demo-listing-prototype-stack-body">
        <div class="demo-prototype-stack__bar">
            <span class="demo-prototype-stack__bar-title">Prototype tools</span>
            <button type="button" class="demo-prototype-stack__minimize" data-prototype-minimize aria-label="Minimise prototype tools">Minimise</button>
        </div>
        <div class="demo-prototype-stack__content">
            @include('demo.partials.prototype-tools-shared')
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/demo-prototype-stack.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-prototype-stack.js') }}" defer></script>
    <script src="{{ asset('js/demo-listing-quick-view.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-listing-quick-view.js') }}" defer></script>
    <script src="{{ asset('js/campaign-landing.js') }}?v={{ \App\Support\AssetVersion::of('js/campaign-landing.js') }}" defer></script>
@endpush
