@extends('demo.layout')

@section('title', $page['seo_title'] ?: $page['title'].' — YouGarden')
@section('description', $page['seo_description'])

@section('body_class', 'demo-lifetime-guarantee')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-pdp-reviews-footer.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-pdp-reviews-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-standard-delivery.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-standard-delivery.css') }}">
@endpush

@section('content')
<div class="demo-site">
    @include('demo.partials.site-chrome', ['cart' => $cart, 'show_trust' => true])

    <main class="demo-delivery-main">
        <nav class="demo-delivery__crumb" aria-label="Breadcrumb">
            <a href="{{ route('demo.home') }}">Home</a>
            <span class="demo-delivery__crumb-sep">/</span>
            <span aria-current="page">Lifetime Guarantee</span>
        </nav>

        {!! $page['body'] !!}
    </main>

    @include('demo.partials.site-shell-footer', ['feefo' => $feefo])
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection

@push('scripts')
@endpush
