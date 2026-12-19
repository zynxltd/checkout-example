@extends('demo.layout')

@section('title', 'Sign in — YouGarden')

@section('body_class', 'demo-account demo-account--secured')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-drawer-theme.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-drawer-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-account.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-account.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-account-dashboard.css') }}?v={{ \App\Support\AssetVersion::of('css/demo-account-dashboard.css') }}">
@endpush

@section('content')
@php $texts = \App\Cms\Documents::data('texts'); @endphp
<div class="demo-site demo-site--account">
    @include('demo.partials.site-chrome', ['cart' => $cart, 'show_trust' => true])

    <main class="demo-account-main demo-account-main--wide demo-account-main--ready" id="account-main">
        <div class="demo-account-main__content">
        <div class="demo-account-card">
            <nav class="demo-account-card__tabs" aria-label="Account">
                <a href="{{ route('demo.account.login') }}" class="demo-account-card__tab is-active" aria-current="page">Sign in</a>
                <a href="{{ route('demo.account.register') }}" class="demo-account-card__tab">Create account</a>
            </nav>

            <div class="demo-account-card__body">
                <h1 class="demo-account-card__title">{{ $texts['login_title'] }}</h1>
                <p class="demo-account-card__lead">{{ $texts['login_intro'] }}</p>

                <div class="demo-account-demo-login">
                    <p class="demo-account-demo-login__title">Demo logins</p>
                    <p class="demo-account-demo-login__creds">
                        <strong>Guest</strong> —
                        <a class="demo-account-demo-login__link" href="{{ route('demo.account.demo-login', ['type' => 'guest']) }}">{{ config('demo.account_email') }} / {{ config('demo.account_password') }}</a>
                    </p>
                    <p class="demo-account-demo-login__creds">
                        <strong>Club member</strong> —
                        <a class="demo-account-demo-login__link" href="{{ route('demo.account.demo-login', ['type' => 'club']) }}">{{ config('demo.club_account_email') }} / {{ config('demo.club_account_password') }}</a>
                    </p>
                </div>

                <form class="demo-account-form" id="account-login-form" action="{{ route('demo.account.login.submit') }}" method="post" data-demo-form-loading>
                    @csrf
                    <div class="demo-account-field">
                        <label class="demo-account-label" for="account-login-email">Login</label>
                        <input
                            class="demo-account-input"
                            type="text"
                            id="account-login-email"
                            name="email"
                            value="{{ old('email', config('demo.account_email')) }}"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="demo-account-field">
                        <label class="demo-account-label" for="account-login-password">Password</label>
                        <input
                            class="demo-account-input"
                            type="password"
                            id="account-login-password"
                            name="password"
                            value="{{ old('password', config('demo.account_password')) }}"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <a href="{{ route('demo.account.forgotten-password') }}" class="demo-account-forgot">Forgotten your password?</a>

                    @if ($errors->any())
                        <div class="demo-account-errors" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <button type="submit" class="demo-account-submit">Sign in</button>
                </form>

                <div class="demo-account-divider" aria-hidden="true">or</div>

                <p class="demo-account-switch">
                    New to YouGarden?
                    <a href="{{ route('demo.account.register') }}">Create an account</a>
                </p>
            </div>
        </div>

        <aside class="demo-account-perks" aria-label="Account benefits">
            <p class="demo-account-perks__title">Why sign in?</p>
            <ul>
                <li>View order history and tracking</li>
                <li>Save delivery addresses for faster checkout</li>
                <li>Access YouGarden Club member pricing</li>
            </ul>
        </aside>

        </div>
    </main>

    @include('demo.partials.live-footer')
</div>

<div class="demo-account-page-spinner" id="demo-account-page-spinner" hidden>
    @include('demo.partials.account-spinner', ['class' => 'demo-spinner--page'])
    <span class="demo-account-page-spinner__label">Loading your account</span>
</div>

<div id="yg-drawer-mount">
    @include('demo.partials.drawer', ['cart' => $cart])
</div>
@endsection

@push('scripts')
    <script>
        window.__YG_ACCOUNT_LOGIN_DEBUG = {
            ...@json($loginDebug ?? []),
            errors: @json($errors->all()),
        };
    </script>
    <script src="{{ asset('js/demo-account-login-debug.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-account-login-debug.js') }}" defer></script>
    <script src="{{ asset('js/demo-account-loading.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-account-loading.js') }}" defer></script>
@endpush
