{{-- Information pages (/pages/...) and blog posts (/blog/...). Content: CMS, Pages --}}
@extends('demo.layout')

@section('title', $page['seo_title'] ?: $page['title'].' | YouGarden')
@section('description', $page['seo_description'] ?: $page['intro'])
@section('body_class', 'demo-content-page')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-content-page.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-content-page.css') }}">
@endpush

@section('content')
<div class="demo-site">
    @include('demo.partials.site-chrome', ['cart' => $cart, 'show_trust' => true])

    <main class="cp">
        <nav class="cp__crumb" aria-label="Breadcrumb">
            <a href="{{ route('demo.home') }}">Home</a> <span aria-hidden="true">/</span>
            @if ($page['type'] === 'blog')<a href="{{ route('demo.blog') }}">Blog</a> <span aria-hidden="true">/</span>@endif
            <span aria-current="page">{{ $page['title'] }}</span>
        </nav>
        <article>
            <header class="cp__head">
                <h1>{{ $page['title'] }}</h1>
                @if ($page['intro'])<p>{{ $page['intro'] }}</p>@endif
                @if ($page['type'] === 'blog' && $page['date'])<p class="cp__date">{{ \Illuminate\Support\Carbon::parse($page['date'])->format('j F Y') }}</p>@endif
            </header>
            @if ($page['image'])<img class="cp__image" src="{{ asset($page['image']) }}" alt="">@endif
            @includeWhen($page['slug'] === 'fast-order', 'demo.partials.fast-order')
            <div class="cp__body">{!! $page['body'] !!}</div>
        </article>
    </main>

    @include('demo.partials.live-footer')
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection
