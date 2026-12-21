@extends('demo.layout')

@section('title', 'Plant Finder — YouGarden')

@section('body_class', 'demo-plant-finder demo-listing yg-header-argos')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-listing.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-listing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-reviews-footer.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-pdp-reviews-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/campaign-landing.css') }}?v={{ \App\Support\AssetVersion::of('css/campaign-landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-shop-pages.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-shop-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-plant-finder.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-plant-finder.css') }}">
@endpush

@section('content')
@php $texts = \App\Cms\Documents::data('texts'); @endphp
<div class="demo-site demo-site--plant-finder">
    @include('demo.partials.site-chrome-argos', [
        'cart' => $cart,
        'show_trust' => true,
        'search_placeholder' => 'Search plants, trees or outdoor living',
    ])

    <div class="yg-plant-finder" data-finder>
        <header class="yg-pf-hero">
            <div class="yg-pf-hero__inner">
                <nav class="yg-pf-hero__crumb" aria-label="Breadcrumb">
                    <a href="{{ route('demo.home') }}">Home</a>
                    <span class="yg-pf-hero__crumb-sep">/</span>
                    <span aria-current="page">Plant Finder</span>
                </nav>
                <div class="pf-cover">
                    <div>
                        <h1 class="yg-pf-hero__title">{{ $texts['finder_title'] }}</h1>
                        <p class="yg-pf-hero__intro">{{ $texts['finder_intro'] }}</p>
                    </div>
                    <img src="{{ asset('images/home-preview/garden-plants/tile-1.jpg') }}" width="900" height="900" alt="" fetchpriority="high">
                </div>
            </div>
        </header>

        <div class="yg-pf-page">
            <div class="pf-inline">
                @include('demo.plant-finder.partials.drawer-form')
            </div>
            <div class="pf-shortcuts" aria-label="Quick filters" role="group">
                @foreach (['plant_in_sunshine' => 'Sunny spots', 'plant_in_shade' => 'Shade', 'pots' => 'Pots', 'easy_grow' => 'Easy to grow'] as $key => $label)
                    <button type="button" data-quick="{{ $key }}" aria-pressed="{{ in_array($key, $filters['features'], true) ? 'true' : 'false' }}">
                        <img src="{{ asset('images/finder/'.\App\Support\PlantFinderCatalog::featureIcons()[$key]) }}" width="34" height="34" alt="">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
            <div data-finder-chips class="yg-pf-chips-wrap">
                @include('demo.plant-finder.partials.chips')
            </div>

            <div class="visually-hidden" role="status" data-finder-status></div>
            <main tabindex="-1" class="plant-finder-results" data-finder-results>
                @include('demo.plant-finder.partials.results')
            </main>
        </div>

        <dialog id="filter-drawer" class="finder-drawer" data-filter-drawer aria-labelledby="filter-drawer-title">
            <div class="finder-drawer-header">
                <div>
                    <span class="finder-label">Refine your search</span>
                    <h2 id="filter-drawer-title">Filter plants</h2>
                </div>
                <button type="button" class="finder-drawer-close" data-filter-close aria-label="Close filters">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </button>
            </div>

            <div class="finder-drawer-body"></div>

            <div class="finder-drawer-footer" data-finder-drawer-footer>
                @include('demo.plant-finder.partials.drawer-footer')
            </div>
        </dialog>
    </div>

    @include('demo.partials.live-footer')
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>

<script src="{{ asset('js/demo-plant-finder.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-plant-finder.js') }}" defer></script>
@endsection
