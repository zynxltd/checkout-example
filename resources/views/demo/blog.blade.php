@extends('demo.layout')

@section('title', $texts['blog_title'].' | YouGarden')
@section('description', $texts['blog_intro'])
@section('body_class', 'demo-content-page')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-content-page.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-content-page.css') }}">
@endpush

@section('content')
<div class="demo-site">
    @include('demo.partials.site-chrome', ['cart' => $cart, 'show_trust' => true])

    <main class="cp cp--wide">
        <nav class="cp__crumb" aria-label="Breadcrumb"><a href="{{ route('demo.home') }}">Home</a> <span aria-hidden="true">/</span> <span aria-current="page">Blog</span></nav>
        <header class="cp__head"><h1>{{ $texts['blog_title'] }}</h1><p>{{ $texts['blog_intro'] }}</p></header>
        <div class="cp-posts">
            @foreach ($posts as $post)
                <a class="cp-post" href="{{ \App\Cms\Pages::url($post) }}">
                    @if ($post['image'])<img src="{{ asset($post['image']) }}" alt="" width="640" height="360" loading="lazy">@endif
                    <strong>{{ $post['title'] }}</strong>
                    <span>{{ $post['intro'] }}</span>
                </a>
            @endforeach
        </div>
    </main>

    @include('demo.partials.live-footer')
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection
