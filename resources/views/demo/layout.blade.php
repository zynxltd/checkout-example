<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'YouGarden — Cart Drawer V2 Prototype')</title>
    @hasSection('description')
    <meta name="description" content="@yield('description')">
    @endif
    @if ($kit = config('demo.adobe_fonts_kit'))
    <link rel="preconnect" href="https://use.typekit.net" crossorigin>
    <link rel="stylesheet" href="https://use.typekit.net/{{ $kit }}.css">
    @endif
    <link rel="stylesheet" href="{{ asset('css/yg-fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-site.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home-argos-preview.css') }}?v={{ \App\Support\AssetVersion::of('css/home-argos-preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-cart-drawer.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-cart-drawer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-header-v2.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-header-v2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-photo-menu.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-photo-menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-header-float.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-header-float.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-wishlist.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-wishlist.css') }}">
    @stack('head')
</head>
<body class="@yield('body_class') yg-header-argos" @yield('body_attrs')>
    @yield('content')
    <script>
        window.__YG_CART_DRAWER_ENABLED = @json((bool) session('demo_drawer_enabled', true));
        window.YG_DEMO_ROUTES = {
            checkout: @json(route('demo.checkout')),
            basket: @json(route('demo.basket')),
            checkoutComplete: @json(route('demo.checkout.complete')),
            checkoutVoucher: @json(route('demo.checkout.voucher')),
            checkoutVoucherRemove: @json(route('demo.checkout.voucher.remove')),
            checkoutConfirmation: @json(route('demo.checkout.confirmation')),
            search: @json(route('demo.search')),
            suggest: @json(route('demo.search.suggest')),
            fragment: @json(url('/cart/fragment')),
            add: @json(url('/cart/add')),
            qty: @json(url('/cart/qty')),
            remove: @json(url('/cart/remove')),
            code: @json(url('/cart/code')),
            removeCode: @json(url('/cart/code')),
            club: @json(url('/cart/club')),
            toggleDrawer: @json(url('/cart/toggle-drawer')),
            toggleOption: @json(url('/cart/toggle-option')),
        };
    </script>
    <script src="{{ asset('js/yg-cart-drawer.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-cart-drawer.js') }}" defer></script>
    <script src="{{ asset('js/yg-drawer-theme.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-drawer-theme.js') }}" defer></script>
    <script src="{{ asset('js/demo-search-suggest.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-search-suggest.js') }}" defer></script>
    <script src="{{ asset('js/demo-usp.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-usp.js') }}" defer></script>
    <script src="{{ asset('js/demo-mobile-nav.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-mobile-nav.js') }}" defer></script>
    <script src="{{ asset('js/yg-argos-nav.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-argos-nav.js') }}" defer></script>
    <script src="{{ asset('js/yg-header-v2.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-header-v2.js') }}" defer></script>
    <script src="{{ asset('js/yg-wishlist.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-wishlist.js') }}" data-page="{{ route('demo.wishlist') }}" defer></script>
    @stack('scripts')
</body>
</html>
