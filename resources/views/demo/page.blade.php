{{-- Information pages (/pages/..., /about-us, /standard-delivery, /lifetime-guarantee) and blog posts (/blog/...). Content: CMS, Pages.
     A page with more than words has a part of its own in partials/info/{slug}, shown above the words --}}
@extends('demo.layout')

@php
    $blog = $page['type'] === 'blog';
    $month = $page['slug'] === 'jobs-to-do-this-month' ? \App\Cms\Pages::monthlyJobs(now()->month) : null;
    $intro = $page['intro'] ?: ($month['intro'] ?? '');
@endphp

@section('title', $page['seo_title'] ?: $page['title'].' | YouGarden')
@section('description', $page['seo_description'] ?: $intro)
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
            @if ($blog)<a href="{{ route('demo.blog') }}">Blog</a> <span aria-hidden="true">/</span>@endif
            <span aria-current="page">{{ $page['title'] }}</span>
        </nav>

        <header @class(['cp-hero', 'cp-hero--plain' => ! $page['image']])>
            <div class="cp-hero__copy">
                @if ($blog)
                    <p class="cp-hero__kicker"><a href="{{ route('demo.blog') }}{{ $page['topic'] ? '#'.\Illuminate\Support\Str::slug($page['topic']) : '' }}">{{ $page['topic'] ?: 'Blog' }}</a></p>
                @elseif ($group)
                    <p class="cp-hero__kicker"><span>{{ $group['title'] }}</span></p>
                @endif
                <h1>{{ $page['title'] }}</h1>
                @if ($intro)<p class="cp-hero__intro">{{ $intro }}</p>@endif
                @if ($blog && $page['date'])<p class="cp-hero__date">{{ \Illuminate\Support\Carbon::parse($page['date'])->format('j F Y') }}</p>@endif
            </div>
            @if ($page['image'])<div class="cp-hero__media"><img src="{{ asset($page['image']) }}" alt=""></div>@endif
        </header>

        <div @class(['cp__cols', 'cp__cols--post' => $blog])>
            @if ($group || $contents)
                <aside class="cp-side">
                    @if ($contents)
                        <details class="cp-side__box cp-side__box--contents" open>
                            <summary>On this page</summary>
                            <ul>
                                @foreach ($contents as $id => $heading)
                                    <li><a href="#{{ $id }}">{{ $heading }}</a></li>
                                @endforeach
                            </ul>
                        </details>
                    @endif
                    @if ($group)
                        <nav class="cp-side__box" aria-label="{{ $group['title'] }}">
                            <p>{{ $group['title'] }}</p>
                            <ul>
                                @foreach ($group['links'] as $link)
                                    <li><a href="{{ $link['url'] }}" @if ($link['url'] === \App\Cms\Pages::url($page)) aria-current="page" @endif>{{ $link['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </nav>
                    @endif
                </aside>
            @endif

            <article class="cp__main">
                @includeIf('demo.partials.info.'.$page['slug'])
                @if (trim($page['body']) !== '')<div class="cp__body">{!! $page['body'] !!}</div>@endif
            </article>
        </div>

        @if ($blog && $related)
            <section class="cp-more" aria-labelledby="cp-more-title">
                <h2 id="cp-more-title">More like this</h2>
                @include('demo.partials.info.posts', ['posts' => $related])
            </section>
        @endif

        @if (! $blog && ! in_array($page['slug'], ['customer-services', 'contact-us'], true))
            <section class="cp-ask" aria-labelledby="cp-ask-title">
                <div><h2 id="cp-ask-title">Need a hand?</h2><p>Answers to common questions, and the team if you need them.</p></div>
                <a class="cp-btn" href="{{ route('demo.page', 'customer-services') }}">Visit the help centre</a>
                <a class="cp-btn cp-btn--line" href="{{ route('demo.page', 'contact-us') }}">Contact us</a>
            </section>
        @endif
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
