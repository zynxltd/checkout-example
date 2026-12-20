@php
    $here = request()->route('key');
    $listType = request()->route('type') ?? ['product' => 'products', 'page' => 'pages', 'category' => 'categories'][strtok((string) $here, '/')] ?? null;
    $v = fn (string $f) => asset($f).'?v='.\App\Support\AssetVersion::of($f);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title') | YouGarden CMS</title>
    <link rel="stylesheet" href="{{ $v('css/cms.css') }}">
</head>
<body>
<a class="skip-main" href="#workspace">Skip to content</a>
<header class="top">
    <button type="button" class="side-switch" aria-controls="side" aria-expanded="true" aria-label="Toggle sidebar" title="Toggle sidebar">
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="2" y="4" width="20" height="16" rx="3"/><path d="M9 4v16M5 9h1M5 12h1"/>
        </svg>
    </button>
    <button type="button" class="top__menu" data-side-toggle aria-expanded="false" aria-controls="side">Menu</button>
    <a class="top__name" href="{{ route('cms.home') }}">YouGarden <span>CMS</span></a>
    <div class="find-all" data-find-all="{{ route('cms.find') }}">
        <input type="search" role="combobox" aria-expanded="false" aria-controls="find-all-list" aria-autocomplete="list" autocomplete="off" aria-label="Find anything to edit" placeholder="Find a page, product or setting">
        <kbd aria-hidden="true">/</kbd>
        <ul id="find-all-list" role="listbox" hidden></ul>
    </div>
    <a class="top__site" href="{{ route('demo.home') }}" target="_blank">View site</a>
    @if (\App\Http\Controllers\CmsAuth::signedIn())
        <form method="post" action="{{ route('cms.logout') }}">@csrf<button type="submit">Sign out</button></form>
    @endif
</header>
<div class="shell">
    @include('cms.sidebar')
    <main class="main" id="workspace" tabindex="-1">
        @if (session('done'))<p class="note note--ok" role="status">{{ session('done') }}</p>@endif
        @if (session('problem') || $errors->any())<p class="note note--bad" role="alert">{{ session('problem') ?: $errors->first() }}</p>@endif
        @yield('main')
    </main>
</div>
<script src="{{ $v('js/cms-nav.js') }}"></script>
@stack('scripts')
</body>
</html>
