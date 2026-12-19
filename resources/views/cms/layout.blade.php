@php
    $cmsGroups = collect(\App\Cms\Documents::SINGLE)->map(fn ($d, $key) => ['key' => $key, 'label' => $d[0], 'group' => $d[1]])->groupBy('group');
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
<header class="top">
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
    <nav class="side" id="side" aria-label="CMS">
        <a href="{{ route('cms.home') }}" @if (request()->routeIs('cms.home')) aria-current="page" @endif>Start</a>
        @foreach (['Pages', 'Shop', 'On every page'] as $group)
            <p>{{ $group }}</p>
            @if ($group === 'Shop')
                @foreach (['products' => 'Products', 'categories' => 'Categories'] as $type => $label)
                    <a href="{{ route('cms.list', $type) }}" @if ($listType === $type) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            @endif
            @foreach ($cmsGroups[$group] as $i)
                <a href="{{ route('cms.edit', $i['key']) }}" @if ($here === $i['key']) aria-current="page" @endif>{{ $i['label'] }}</a>
            @endforeach
            @if ($group === 'Pages')
                <a href="{{ route('cms.list', 'pages') }}" @if ($listType === 'pages') aria-current="page" @endif>Information and blog</a>
            @endif
        @endforeach
        <p>Files</p>
        <a href="{{ route('cms.pictures') }}" @if (request()->routeIs('cms.pictures')) aria-current="page" @endif>Pictures</a>
    </nav>
    <main class="main">
        @if (session('done'))<p class="note note--ok" role="status">{{ session('done') }}</p>@endif
        @if (session('problem') || $errors->any())<p class="note note--bad" role="alert">{{ session('problem') ?: $errors->first() }}</p>@endif
        @yield('main')
    </main>
</div>
<script src="{{ $v('js/cms-nav.js') }}"></script>
@stack('scripts')
</body>
</html>
