@extends('demo.layout')

@section('title', 'Your wishlist | YouGarden')

@section('body_class', 'demo-listing demo-campaign demo-wishlist')

@push('head')
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="{{ asset('css/campaign-landing.css') }}?v={{ \App\Support\AssetVersion::of('css/campaign-landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-shop-pages.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-shop-pages.css') }}">
@endpush

@section('content')
<div class="demo-site demo-site--campaign">
    @include('demo.partials.site-chrome', ['cart' => $cart, 'show_trust' => true])

    <main class="demo-campaign-main">
        <div class="cl wl" data-wishlist>
            <nav class="cl-crumb" aria-label="Breadcrumb">
                <a href="{{ route('demo.home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Wishlist</span>
            </nav>
            <h1 class="wl__title">Your wishlist</h1>
            <p class="wl__note" data-wishlist-note @if (! $products) hidden @endif>Saved on this device. Prices and stock are up to date.</p>
            <div class="cl-grid">
                @foreach ($products as $p)
                    @include('demo.partials.product-card', ['p' => $p, 'early' => $loop->index < 4])
                @endforeach
            </div>
            <div class="wl__empty" data-wishlist-empty @if ($products) hidden @endif>
                <p>Nothing saved yet. Press the heart on any plant to keep it here.</p>
                <a class="wl__btn" href="{{ route('demo.new') }}">See what is new</a>
            </div>
        </div>
    </main>

    @include('demo.partials.site-shell-footer')
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection
