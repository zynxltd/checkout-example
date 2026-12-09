@extends('demo.layouts.account-dashboard')

@section('title', 'Your account — YouGarden')

@section('account_banner', 'Your account')

@section('account_content')
@php
    $orders = $user['orders'] ?? [];
    $orderCount = count($orders);
    $latest = $orders[0] ?? null;
    $latestItem = $latest['items'][0] ?? null;
    $latestItemCount = $latest ? array_sum(array_map(static fn ($i) => (int) ($i['qty'] ?? 0), $latest['items'] ?? [])) : 0;
    $addresses = $user['delivery_addresses'] ?? [];
    $defaultDelivery = collect($addresses)->firstWhere('is_default', true) ?? ($addresses[0] ?? null);
    $club = $user['club'] ?? null;
    $isClub = ! empty($club_member) && ! empty($club);
    $openVouchers = $isClub
        ? count(array_filter(array_merge($club['product_vouchers'] ?? [], $club['postage_vouchers'] ?? []), static fn ($v) => empty($v['applied'])))
        : 0;
    $firstName = trim((string) ($user['first_name'] ?? '')) ?: $user['display_name'];
    $statusClass = static function (?string $status): string {
        $s = strtolower((string) $status);
        if (str_contains($s, 'complete') || str_contains($s, 'delivered')) {
            return 'is-complete';
        }
        if (str_contains($s, 'dispatch') || str_contains($s, 'transit')) {
            return 'is-dispatched';
        }

        return 'is-processing';
    };
@endphp

<div class="acc-home">
    <header class="acc-home__hello">
        <h2 class="acc-home__title">Hello {{ $firstName }}</h2>
        <p class="acc-home__lead">Here&rsquo;s a snapshot of your account. Track orders, update your details and manage delivery addresses.</p>
        @if (! empty($user['account_number']))
            <p class="acc-home__meta">Account number <strong>{{ $user['account_number'] }}</strong></p>
        @endif
    </header>

    <nav class="acc-tiles" aria-label="Account shortcuts">
        <a class="acc-tile" href="{{ route('demo.account.orders') }}">
            <span class="acc-tile__icon demo-account-nav__icon demo-account-nav__icon--orders" aria-hidden="true"></span>
            <span class="acc-tile__label">Orders</span>
            <span class="acc-tile__meta">{{ $orderCount }} {{ \Illuminate\Support\Str::plural('order', $orderCount) }}</span>
        </a>
        <a class="acc-tile" href="{{ route('demo.account.information') }}">
            <span class="acc-tile__icon demo-account-nav__icon demo-account-nav__icon--info" aria-hidden="true"></span>
            <span class="acc-tile__label">Account information</span>
            <span class="acc-tile__meta">Details, password &amp; preferences</span>
        </a>
        <a class="acc-tile" href="{{ route('demo.account.delivery') }}">
            <span class="acc-tile__icon demo-account-nav__icon demo-account-nav__icon--delivery" aria-hidden="true"></span>
            <span class="acc-tile__label">Delivery addresses</span>
            <span class="acc-tile__meta">{{ count($addresses) }} saved</span>
        </a>
        <a class="acc-tile acc-tile--club" href="{{ route('demo.account.club') }}">
            <span class="acc-tile__icon demo-account-nav__icon demo-account-nav__icon--club" aria-hidden="true"></span>
            @if ($isClub)
                <span class="acc-tile__label">Club membership</span>
                <span class="acc-tile__meta">{{ $openVouchers }} {{ \Illuminate\Support\Str::plural('voucher', $openVouchers) }} to use</span>
            @else
                <span class="acc-tile__label">Join the Club</span>
                <span class="acc-tile__meta">Save up to 15% on plants</span>
            @endif
        </a>
    </nav>

    @if ($latest)
        <section class="acc-card" aria-labelledby="acc-latest-title">
            <div class="acc-card__head">
                <h3 class="acc-card__title" id="acc-latest-title">Latest order</h3>
                <a class="acc-card__link" href="{{ route('demo.account.orders') }}">All orders</a>
            </div>
            <div class="acc-order{{ ($latestItem && ! empty($latestItem['image'])) ? '' : ' acc-order--no-img' }}">
                @if ($latestItem && ! empty($latestItem['image']))
                    <img class="acc-order__img" src="{{ asset($latestItem['image']) }}" alt="" width="72" height="72" loading="lazy">
                @endif
                <div class="acc-order__info">
                    <p class="acc-order__id">{{ $latest['id'] }}</p>
                    <p class="acc-order__items">
                        {{ $latestItem['name'] ?? '' }}
                        @if ($latestItemCount > 1)
                            <span class="acc-order__more">· {{ $latestItemCount }} items</span>
                        @endif
                    </p>
                    <p class="acc-order__meta">Ordered {{ $latest['date'] }} · £{{ number_format((float) $latest['value'], 2) }}</p>
                </div>
                <span class="acc-status {{ $statusClass($latest['status'] ?? '') }}">{{ $latest['status'] }}</span>
            </div>
            <div class="acc-card__actions">
                <a class="acc-btn acc-btn--primary" href="{{ route('demo.account.order', $latest['id']) }}">View order</a>
                @if (! empty($latest['tracking']))
                    <a class="acc-btn acc-btn--outline" href="{{ route('demo.account.order.track', $latest['id']) }}">Track delivery</a>
                @endif
            </div>
        </section>
    @endif

    @include('demo.partials.account-promo-banner', ['promo' => $promo ?? null])

    <div class="acc-grid">
        <section class="acc-card" aria-labelledby="acc-contact-title">
            <div class="acc-card__head">
                <h3 class="acc-card__title" id="acc-contact-title">Contact information</h3>
                <a class="acc-card__link" href="{{ route('demo.account.information.edit') }}">Edit</a>
            </div>
            <div class="acc-card__body">
                <p>{{ $user['display_name'] }}</p>
                <p><a href="mailto:{{ $user['email'] }}">{{ $user['email'] }}</a></p>
                @if (! empty($user['phone']))
                    <p>{{ $user['phone'] }}</p>
                @endif
            </div>
        </section>

        <section class="acc-card" aria-labelledby="acc-invoice-title">
            <div class="acc-card__head">
                <h3 class="acc-card__title" id="acc-invoice-title">Invoice address</h3>
                <a class="acc-card__link" href="{{ route('demo.account.information.edit') }}">Edit</a>
            </div>
            <div class="acc-card__body">
                <p>{{ $user['display_name'] }}</p>
                @if (! empty($user['business_name']))
                    <p>{{ $user['business_name'] }}</p>
                @endif
                <p class="acc-pre">{{ \App\Services\DemoAccount::formattedAddress($user['invoice_address']) }}</p>
            </div>
        </section>

        <section class="acc-card" aria-labelledby="acc-delivery-title">
            <div class="acc-card__head">
                <h3 class="acc-card__title" id="acc-delivery-title">Default delivery address</h3>
                <a class="acc-card__link" href="{{ route('demo.account.delivery') }}">Manage</a>
            </div>
            <div class="acc-card__body">
                @if ($defaultDelivery)
                    <p>{{ $defaultDelivery['name'] }}</p>
                    @if (! empty($defaultDelivery['business_name']))
                        <p>{{ $defaultDelivery['business_name'] }}</p>
                    @endif
                    <p class="acc-pre">{{ \App\Services\DemoAccount::formattedDeliveryAddress($defaultDelivery) }}</p>
                @else
                    <p>No delivery address saved yet.</p>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
