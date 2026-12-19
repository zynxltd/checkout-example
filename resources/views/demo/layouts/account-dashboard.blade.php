@extends('demo.layout')

@section('body_class', 'demo-account demo-account--dashboard demo-account--secured')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-account.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-account.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-account-dashboard.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-account-dashboard.css') }}">
@endpush

@section('content')
<div class="demo-site demo-site--account">
    @include('demo.partials.site-chrome', ['cart' => $cart, 'show_trust' => true])

    <div class="demo-account-dash" id="account-dash-root">
        <div class="demo-account-dash__content">
            @include('demo.partials.account-sidebar', [
                'active' => $active ?? 'home',
                'user' => $user,
                'club_member' => $club_member ?? false,
            ])

            <main class="demo-account-dash__main" id="account-dashboard-main">
                <button type="button" class="demo-account-nav-toggle yg-account-menu" id="account-nav-toggle" aria-controls="account-nav" aria-expanded="false">Account menu</button>
                <h1 class="demo-account-page-title">@yield('account_banner', 'Your account')</h1>
                @yield('account_content')
            </main>
        </div>
    </div>

    @include('demo.partials.live-footer')
</div>

@include('demo.partials.account-prototype-tools', [
    'club_member' => $club_member ?? false,
])

<div class="demo-account-page-spinner" id="demo-account-page-spinner" hidden>
    @include('demo.partials.account-spinner', ['class' => 'demo-spinner--page'])
    <span class="demo-account-page-spinner__label">Loading your account</span>
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/demo-prototype-stack.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-prototype-stack.js') }}" defer></script>
    <script src="{{ asset('js/demo-postcode-lookup.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-postcode-lookup.js') }}" defer></script>
    <script src="{{ asset('js/demo-account-loading.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-account-loading.js') }}" defer></script>
@endpush
