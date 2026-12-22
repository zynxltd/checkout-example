@php
    $groups = [
        'Content' => ['home', 'pages', 'hub', 'club', 'tv'],
        'Catalogue' => ['products', 'categories', 'import'],
        'Collections' => [],
        'Site layout' => ['header', 'menu', 'menu-v2', 'footer', 'texts'],
        'Tools' => ['pictures', 'settings'],
    ];
    $links = [
        'dashboard' => ['Dashboard', route('cms.home'), request()->routeIs('cms.home')],
        'import' => ['Import products', route('cms.import'), request()->routeIs('cms.import')],
        'pictures' => ['Picture library', route('cms.pictures'), request()->routeIs('cms.pictures')],
    ];
    foreach (['products' => 'Products', 'categories' => 'Categories', 'pages' => 'Pages & blog'] as $type => $label) {
        $links[$type] = [$label, route('cms.list', $type), $listType === $type];
    }
    $labels = ['header' => 'Header & USPs', 'menu' => 'Navigation menu', 'menu-v2' => 'Navigation menu v2', 'texts' => 'Basket, account & search', 'club' => 'Discount Club'];
    foreach (\App\Cms\Documents::SINGLE as $key => [$name, $group]) {
        $links[$key] = [$labels[$key] ?? $name, route('cms.edit', $key), $here === $key];
        if ($group === 'Shop') {
            $groups['Collections'][] = $key;
        } elseif (! in_array($key, array_merge(...array_values($groups)), true)) {
            $groups[$group === 'Pages' ? 'Content' : 'Site layout'][] = $key;
        }
    }
    $icons = [
        'dashboard' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'home' => 'M2 11 12 3l10 8M5 9v12h5v-7h4v7h5V9',
        'pages' => 'M5 2h10l5 5v15H5zM14 2v6h6M9 12h7M9 16h5',
        'hub' => 'M3 21 15 9M6 18C0 6 14 6 21 3c0 12-5 20-15 15Z',
        'club' => 'M12 2l3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1Z',
        'tv' => 'M3 5h18v13H3zM9 21h6M10 9l5 2.5-5 2.5Z',
        'products' => 'M3 7l9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10M7.5 4.5l9 5',
        'categories' => 'M3 5h7l2 3h9v12H3z',
        'import' => 'M12 16V3M6 9l6-6 6 6M3 15v6h18v-6',
        'header' => 'M3 4h18v16H3zM3 10h18M7 7h3',
        'menu' => 'M4 6h16M4 12h16M4 18h16',
        'menu-v2' => 'M4 6h16M4 12h16M4 18h16',
        'footer' => 'M3 4h18v16H3zM3 14h18M7 17h3',
        'texts' => 'M4 6V4h16v2M12 4v16M8 20h8',
        'pictures' => 'M3 4h18v16H3zM3 17l5-5 4 4 4-5 5 6M9 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0',
        'settings' => 'M3 7h4m4 0h10M3 17h10m4 0h4M11 7a2 2 0 1 1-4 0 2 2 0 1 1 4 0M17 17a2 2 0 1 1-4 0 2 2 0 1 1 4 0',
    ];
@endphp
<nav class="side" id="side" aria-label="CMS">
    <div class="side-filter">
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
        <input type="search" aria-label="Filter menu" placeholder="Filter menu" autocomplete="off">
    </div>
    <div data-matches hidden></div>
    <div data-navigation>
    @foreach (['Overview' => ['dashboard']] + $groups as $name => $keys)
        @unless($loop->first)
            <details data-group="{{ $name }}" @if($name !== 'Collections' || in_array($here, $keys, true)) open @endif>
                <summary>{{ $name }}</summary>
        @endunless
        @foreach ($keys as $key)
            @php([$label, $href, $active] = $links[$key])
            <div class="side-row" data-key="{{ $key }}">
            <a href="{{ $href }}" @if($active) aria-current="page" @endif>
                <svg aria-hidden="true" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="{{ $icons[$key] ?? 'M3 3h9l10 10-9 9L3 12zM8 8h.1' }}"/>
                </svg>
                {{ $label }}
            </a>
            @if($key !== 'dashboard')
                <button type="button" class="side-pin" aria-label="Pin {{ $label }}" aria-pressed="false" title="Pin to shortcuts">
                    <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8">
                        <path d="M8 3h8l-1 8 4 4H5l4-4zM12 15v7"/>
                    </svg>
                </button>
            @endif
            </div>
            @if($key === 'dashboard')
                <details data-pinned open hidden><summary>Pinned</summary><div></div></details>
            @endif
        @endforeach
        @unless($loop->first)
            </details>
        @endunless
    @endforeach
    </div>
</nav>
