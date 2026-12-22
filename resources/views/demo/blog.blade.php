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

    <main class="cp" data-blog>
        <nav class="cp__crumb" aria-label="Breadcrumb"><a href="{{ route('demo.home') }}">Home</a> <span aria-hidden="true">/</span> <span aria-current="page">Blog</span></nav>
        <header class="cp-hero">
            <div class="cp-hero__copy">
                <p class="cp-hero__kicker"><span>Blog</span></p>
                <h1>{{ $texts['blog_title'] }}</h1>
                <p class="cp-hero__intro">{{ $texts['blog_intro'] }}</p>
                @if ($posts)<p><a class="cp-btn" href="{{ \App\Cms\Pages::url($posts[0]) }}">Read the latest</a></p>@endif
            </div>
            <div class="cp-hero__media"><img src="{{ asset($posts[0]['image'] ?? 'images/home-preview/live/79-4.jpg') }}" alt=""></div>
        </header>
        <div class="cp-topics" role="group" aria-label="Show posts about">
            <button type="button" aria-pressed="true" data-blog-topic="">All posts</button>
            @foreach (array_unique(array_filter(array_column($posts, 'topic'))) as $topic)
                <button type="button" aria-pressed="false" data-blog-topic="{{ \Illuminate\Support\Str::slug($topic) }}">{{ $topic }}</button>
            @endforeach
        </div>
        @include('demo.partials.info.posts', ['posts' => $posts])
    </main>

    @include('demo.partials.live-footer')
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/yg-content-page.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-content-page.js') }}" defer></script>
@endpush
