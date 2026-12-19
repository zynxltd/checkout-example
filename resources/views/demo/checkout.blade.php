@extends('demo.layout')

@section('title', 'Checkout — YouGarden Prototype')

@section('body_class', 'demo-checkout-page'
    . (!empty($cart['feedback_v40']) ? ' co--v-4-0' : ''))
@section('body_attrs')
data-co-line-count="{{ count($cart['items']) }}"
@endsection

@push('head')
    <link rel="stylesheet" href="{{ asset('css/yg-checkout.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-checkout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-express-live.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-express-live.css') }}">
    <link rel="stylesheet" href="{{ asset('css/yg-cart-drawer.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-cart-drawer.css') }}">
    <style>
        .co--loading .co-content{visibility:hidden}
        .co--loading .co-notice{display:none}
    </style>
@endpush

@section('content')
@php
    $siteHeader = \App\Cms\Documents::data('settings')['site_header_on_checkout'];
    $v40 = !empty($cart['feedback_v40']);
    $hasVoucher = !empty($cart['voucher_code']);
    $hasOffer = !empty($cart['offer_code']);
    $taxEstimate = round(max(0, $cart['total'] * 0.2 / 1.2), 2);
    $clubActive = ($cart['club_member'] || $cart['club_in_cart']);
    $clubSavingsAmount = (float) ($cart['club_member_savings'] ?? 0);
    $showClubSavings = $clubActive && $clubSavingsAmount > 0;
    $showJoinClub = ! $cart['club_member'] && ! $cart['club_in_cart'] && ($cart['club_savings'] ?? 0) > 0;
    $totalSavings = (float) ($cart['total_savings'] ?? 0);
    $payImg = fn (string $file) => asset('images/payments/' . $file);
    $ygPay = fn (string $file) => asset('images/payments/footer/' . $file);
    $stripeOn = \App\Services\StripePayments::enabled() && $cart['total'] > 0;
    $checkoutAccount = $checkout_account ?? null;
    $checkoutBilling = $checkoutAccount['billing'] ?? [];
    $checkoutDelivery = $checkoutAccount['delivery'] ?? [];
@endphp

<div class="co co--loading" id="co-root" aria-busy="true">
    <script>
        (function () {
            var root = document.getElementById('co-root');
            if (!root) return;
            var type = performance.getEntriesByType && performance.getEntriesByType('navigation')[0]?.type;
            if (type && type !== 'navigate') {
                root.classList.remove('co--loading');
                root.classList.add('co--ready');
                root.removeAttribute('aria-busy');
            }
            // Failsafe: never leave the page stuck on skeleton if checkout JS is slow/blocked
            window.setTimeout(function () {
                if (!root.classList.contains('co--loading')) return;
                root.classList.remove('co--loading');
                root.classList.add('co--ready');
                root.removeAttribute('aria-busy');
                root.querySelectorAll('.co-sk').forEach(function (el) { el.remove(); });
            }, 2500);
        })();
    </script>
    @if ($siteHeader)
        @include('demo.partials.site-chrome', ['cart' => $cart, 'show_trust' => true])
    @else
    <header class="co-header">
        <a href="{{ route('demo.home') }}" class="co-header__logo" aria-label="YouGarden home">
            <img src="{{ asset('images/yougarden-logo.png') }}" alt="YouGarden" width="180" height="48">
        </a>
        <span class="co-header__secure"><svg class="co-header__lock" aria-hidden="true" viewBox="0 0 448 512" width="11" height="13"><path fill="currentColor" d="M400 224h-24v-72C376 68.2 307.8 0 224 0S72 68.2 72 152v72H48c-26.5 0-48 21.5-48 48v192c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V272c0-26.5-21.5-48-48-48zm-104 0H152v-72c0-39.7 32.3-72 72-72s72 32.3 72 72v72z"/></svg>Secure checkout</span>
        <a href="{{ route('demo.home') }}" class="co-header__cart" aria-label="Return to shop">
            @include('demo.partials.icon', ['name' => 'cart', 'width' => 24, 'height' => 24])
        </a>
    </header>
    @endif

    <div class="co-layout">
        <main class="co-main">
            @if (session('checkout_notice'))
                <p class="co-notice" role="status">{{ session('checkout_notice') }}</p>
            @endif
            @include('demo.partials.checkout-skeleton')
            <div class="co-content">
            <section class="co-express @if(!empty($cart['checkout_express_row'])) co-express--row @endif" aria-labelledby="co-express-title">
                <h2 id="co-express-title" class="co-express__title">Choose an express checkout</h2>
                <input type="hidden" id="demo-show-apple-pay" value="{{ ($cart['show_apple_pay'] ?? true) ? '1' : '0' }}">
                @include('demo.partials.checkout-express-buttons')
                @include('demo.partials.stripe-express')
            </section>

            @if(!empty($cart['checkout_codes_top']))
            <section @class([
                'co-codes',
                'co-codes--express',
                'co-codes--ticket' => !empty($cart['checkout_codes_ticket']),
            ]) aria-label="Offer codes and vouchers">
                @include('demo.partials.checkout-codes', ['placement' => 'express'])
            </section>
            @endif

            <div class="co-divider" role="separator">
                <span>Or continue below with</span>
            </div>

            <form class="co-form" id="co-form" action="{{ url('/checkout/complete') }}" method="post" novalidate>
                @csrf
                <section class="co-section" id="co-contact-section">
                    <div class="co-section__head">
                        <h2 class="co-section__title">Contact</h2>
                        @if(!$checkoutAccount)
                        @if($v40)
                        <button type="button" class="co-login-cta" id="co-login-toggle">Log in to your account</button>
                        @else
                        <button type="button" class="co-section__link" id="co-login-toggle">Log in</button>
                        @endif
                        @endif
                        <span class="co-section__signed-in" id="co-signed-in" @if(!$checkoutAccount) hidden @endif>@if($checkoutAccount){{ $checkoutAccount['signed_in_label'] ?? 'Signed in' }}@endif</span>
                    </div>

                    <div id="co-login-panel" class="co-login-panel" hidden>
                        <p class="co-login-panel__intro">Sign in to your YouGarden account</p>
                        <label class="co-field">
                            <span class="co-field__label">Email</span>
                            <input type="email" id="co-login-email" class="co-field__input" autocomplete="username">
                        </label>
                        <label class="co-field">
                            <span class="co-field__label">Password</span>
                            <input type="password" id="co-login-password" class="co-field__input" autocomplete="current-password">
                        </label>
                        <button type="button" class="co-login-panel__submit" id="co-login-submit">Sign in</button>
                        <button type="button" class="co-login-panel__guest" id="co-login-guest">Continue as guest</button>
                    </div>

                    <div id="co-contact-guest">
                        <label class="co-field">
                            <span class="co-field__label">Email</span>
                            <input type="email" name="email" id="co-guest-email" class="co-field__input" autocomplete="email" inputmode="email" autocapitalize="off" spellcheck="false" placeholder=" " value="{{ old('email', $checkoutAccount['email'] ?? '') }}">
                        </label>
                        @unless($v40)
                        <label class="co-check co-check--account">
                            <input type="checkbox" name="create_account" id="co-create-account" value="1">
                            <span>Create an account?</span>
                        </label>

                        <div id="co-account-fields" hidden>
                            <p class="co-field__help" id="co-account-help">
                                If you wish to create an account please enter a password below.
                            </p>

                            <div class="co-field-row">
                                <label class="co-field">
                                    <span class="co-field__label">Title</span>
                                    <select name="account_title" id="co-account-title" class="co-field__input co-field__select" autocomplete="honorific-prefix">
                                        <option value="">Please select…</option>
                                        <option value="MR">MR</option>
                                        <option value="MRS">MRS</option>
                                        <option value="MS">MS</option>
                                        <option value="MISS">MISS</option>
                                        <option value="DR">DR</option>
                                    </select>
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Telephone Number</span>
                                    <input type="tel" name="account_phone" id="co-account-phone" class="co-field__input" autocomplete="tel">
                                </label>
                            </div>

                            <div class="co-field-row">
                                <label class="co-field">
                                    <span class="co-field__label">First name</span>
                                    <input type="text" name="account_first_name" id="co-account-first-name" class="co-field__input" autocomplete="given-name">
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Last name</span>
                                    <input type="text" name="account_last_name" id="co-account-last-name" class="co-field__input" autocomplete="family-name">
                                </label>
                            </div>

                            <div class="co-field-row">
                                <label class="co-field">
                                    <span class="co-field__label">Password</span>
                                    <input type="password" name="password" id="co-account-password" class="co-field__input" autocomplete="new-password" placeholder=" " aria-describedby="co-account-help">
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Retype Password</span>
                                    <input type="password" name="password_confirmation" id="co-account-password-confirm" class="co-field__input" autocomplete="new-password" placeholder=" " aria-describedby="co-account-help">
                                </label>
                            </div>
                        </div>
                        <label class="co-check">
                            <input type="checkbox" name="marketing" value="1">
                            <span>I&rsquo;d like to receive email updates with exclusive offers, new launches and sale early access.</span>
                        </label>
                        @endunless
                    </div>
                </section>

                <section class="co-section co-section--billing" id="co-billing-section">
                    <h2 class="co-section__title co-section__title--yg">Billing address</h2>
                    <p class="co-section__note co-section__note--lead">The address where the card is registered</p>

                    @include('demo.partials.checkout-postcode-lookup', [
                        'prefix' => 'billing',
                        'postcode' => old('billing_postcode', $checkoutBilling['postcode'] ?? ''),
                    ])
                    <p class="co-manual-link-wrap">
                        <button type="button" class="co-section__link" id="co-billing-manual-toggle" aria-expanded="{{ $checkoutAccount ? 'true' : 'false' }}" aria-controls="co-billing-fields">
                            {{ $checkoutAccount ? 'Hide manual address' : 'Enter address manually' }}
                        </button>
                    </p>

                    <div id="co-billing-fields" class="co-address-fields" @if(!$checkoutAccount) hidden @endif>
                        <input type="hidden" name="billing_region" value="GB">
                        @if($v40)
                        <label class="co-field">
                            <span class="co-field__label">Title</span>
                            <select name="billing_title" id="co-billing-title" class="co-field__input co-field__select" autocomplete="billing honorific-prefix" required>
                                <option value="">Please select…</option>
                                @foreach (['MR' => 'Mr', 'MRS' => 'Mrs', 'MS' => 'Ms', 'MISS' => 'Miss', 'DR' => 'Dr'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('billing_title', $checkoutBilling['title'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <div class="co-field-row">
                            <label class="co-field">
                                <span class="co-field__label">First name</span>
                                <input type="text" name="billing_first_name" id="co-billing-first-name" class="co-field__input" autocomplete="billing given-name" value="{{ old('billing_first_name', $checkoutBilling['first_name'] ?? '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Last name</span>
                                <input type="text" name="billing_last_name" id="co-billing-last-name" class="co-field__input" autocomplete="billing family-name" value="{{ old('billing_last_name', $checkoutBilling['last_name'] ?? '') }}">
                            </label>
                        </div>
                        <div class="co-field-row co-field-row--address-lines">
                            <label class="co-field">
                                <span class="co-field__label">Address line 1</span>
                                <input type="text" name="billing_address1" id="co-billing-address1" class="co-field__input" autocomplete="billing address-line1" value="{{ old('billing_address1', $checkoutBilling['address1'] ?? '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Address line 2</span>
                                <input type="text" name="billing_address2" id="co-billing-address2" class="co-field__input" autocomplete="billing address-line2" value="{{ old('billing_address2', $checkoutBilling['address2'] ?? '') }}">
                            </label>
                        </div>
                        <div class="co-field-row co-field-row--address-lines">
                            <label class="co-field">
                                <span class="co-field__label">Address line 3 <span class="co-field__optional">(optional)</span></span>
                                <input type="text" name="billing_address3" id="co-billing-address3" class="co-field__input" autocomplete="billing address-line3" value="{{ old('billing_address3', '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Address line 4 <span class="co-field__optional">(optional)</span></span>
                                <input type="text" name="billing_address4" id="co-billing-address4" class="co-field__input" autocomplete="billing address-line4" value="{{ old('billing_address4', '') }}">
                            </label>
                        </div>
                        <label class="co-field">
                            <span class="co-field__label">City</span>
                            <input type="text" name="billing_city" id="co-billing-city" class="co-field__input" autocomplete="billing address-level2" value="{{ old('billing_city', $checkoutBilling['city'] ?? '') }}">
                        </label>
                        <div class="co-field-row co-field-row--phone-dob">
                            <label class="co-field">
                                <span class="co-field__label">Phone</span>
                                <input type="tel" name="billing_phone" id="co-billing-phone" class="co-field__input" autocomplete="billing tel" value="{{ old('billing_phone', $checkoutBilling['phone'] ?? '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Date of birth <span class="co-field__optional">(optional)</span></span>
                                <input type="date" name="billing_dob" id="co-billing-dob" class="co-field__input" autocomplete="bday" value="{{ old('billing_dob', $checkoutBilling['date_of_birth'] ?? '') }}">
                            </label>
                        </div>
                        <p class="co-field__help co-billing-dob-note">Let us know your date of birth, and we may just send you a Birthday surprise.</p>
                        @else
                        <div class="co-field-row">
                            <label class="co-field">
                                <span class="co-field__label">First name</span>
                                <input type="text" name="billing_first_name" id="co-billing-first-name" class="co-field__input" autocomplete="billing given-name" value="{{ old('billing_first_name', $checkoutBilling['first_name'] ?? '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Last name</span>
                                <input type="text" name="billing_last_name" id="co-billing-last-name" class="co-field__input" autocomplete="billing family-name" value="{{ old('billing_last_name', $checkoutBilling['last_name'] ?? '') }}">
                            </label>
                        </div>
                        <div class="co-field-row co-field-row--address-lines">
                            <label class="co-field">
                                <span class="co-field__label">Address</span>
                                <input type="text" name="billing_address1" id="co-billing-address1" class="co-field__input" autocomplete="billing address-line1" value="{{ old('billing_address1', $checkoutBilling['address1'] ?? '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Apartment, suite, etc. (optional)</span>
                                <input type="text" name="billing_address2" id="co-billing-address2" class="co-field__input" autocomplete="billing address-line2" value="{{ old('billing_address2', $checkoutBilling['address2'] ?? '') }}">
                            </label>
                        </div>
                        <label class="co-field">
                            <span class="co-field__label">City</span>
                            <input type="text" name="billing_city" id="co-billing-city" class="co-field__input" autocomplete="billing address-level2" value="{{ old('billing_city', $checkoutBilling['city'] ?? '') }}">
                        </label>
                        <label class="co-field">
                            <span class="co-field__label">Phone</span>
                            <input type="tel" name="billing_phone" id="co-billing-phone" class="co-field__input" autocomplete="billing tel" value="{{ old('billing_phone', $checkoutBilling['phone'] ?? '') }}">
                        </label>
                        @endif
                    </div>
                </section>

                <section class="co-section co-section--delivery" id="co-delivery-section">
                    @php $useAltDelivery = ! empty($checkoutAccount['alternative_delivery']); @endphp
                    <input type="hidden" name="delivery_same_as_billing" id="co-delivery-same-as-billing" value="{{ $useAltDelivery ? '0' : '1' }}">

                    <div class="co-address-head">
                        <div>
                            <h2 class="co-section__title co-section__title--yg">Your delivery</h2>
                            <p class="co-address-status" id="co-delivery-status">{{ $useAltDelivery ? 'Enter a different delivery address below' : 'Your order will be delivered to your billing address' }}</p>
                        </div>
                        <button
                            type="button"
                            class="co-address-toggle"
                            id="co-delivery-toggle"
                            aria-expanded="{{ $useAltDelivery ? 'true' : 'false' }}"
                            aria-controls="co-delivery-fields"
                        >
                            {{ $useAltDelivery ? 'Use billing address' : 'Choose alternative delivery address' }}
                        </button>
                    </div>

                    <div id="co-delivery-fields" class="co-address-fields" @if(!$useAltDelivery) hidden @endif>
                        <input type="hidden" name="delivery_region" value="GB">

                        @include('demo.partials.checkout-postcode-lookup', [
                            'prefix' => 'delivery',
                            'postcode' => old('delivery_postcode', $checkoutDelivery['postcode'] ?? ''),
                        ])
                        <p class="co-manual-link-wrap">
                            <button type="button" class="co-section__link" id="co-delivery-manual-toggle" aria-expanded="{{ $useAltDelivery ? 'true' : 'false' }}" aria-controls="co-delivery-manual-fields">
                                {{ $useAltDelivery ? 'Hide manual address' : 'Enter address manually' }}
                            </button>
                        </p>

                        <div id="co-delivery-manual-fields" @if(!$useAltDelivery) hidden @endif>
                            @if($v40)
                            <label class="co-field">
                                <span class="co-field__label">Title</span>
                                <select name="delivery_title" id="co-delivery-title" class="co-field__input co-field__select" autocomplete="shipping honorific-prefix" required>
                                    <option value="">Please select…</option>
                                    @foreach (['MR' => 'Mr', 'MRS' => 'Mrs', 'MS' => 'Ms', 'MISS' => 'Miss', 'DR' => 'Dr'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('delivery_title', $checkoutDelivery['title'] ?? $checkoutBilling['title'] ?? '') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <div class="co-field-row">
                                <label class="co-field">
                                    <span class="co-field__label">First name</span>
                                    <input type="text" name="delivery_first_name" id="co-delivery-first-name" class="co-field__input" autocomplete="shipping given-name" value="{{ old('delivery_first_name', $checkoutDelivery['first_name'] ?? '') }}">
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Last name</span>
                                    <input type="text" name="delivery_last_name" id="co-delivery-last-name" class="co-field__input" autocomplete="shipping family-name" value="{{ old('delivery_last_name', $checkoutDelivery['last_name'] ?? '') }}">
                                </label>
                            </div>
                            <div class="co-field-row co-field-row--address-lines">
                                <label class="co-field">
                                    <span class="co-field__label">Address line 1</span>
                                    <input type="text" name="delivery_address1" id="co-delivery-address1" class="co-field__input" autocomplete="shipping address-line1" value="{{ old('delivery_address1', $checkoutDelivery['address1'] ?? '') }}">
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Address line 2</span>
                                    <input type="text" name="delivery_address2" id="co-delivery-address2" class="co-field__input" autocomplete="shipping address-line2" value="{{ old('delivery_address2', $checkoutDelivery['address2'] ?? '') }}">
                                </label>
                            </div>
                            <div class="co-field-row co-field-row--address-lines">
                                <label class="co-field">
                                    <span class="co-field__label">Address line 3 <span class="co-field__optional">(optional)</span></span>
                                    <input type="text" name="delivery_address3" id="co-delivery-address3" class="co-field__input" autocomplete="shipping address-line3" value="{{ old('delivery_address3', $checkoutDelivery['address3'] ?? '') }}">
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Address line 4 <span class="co-field__optional">(optional)</span></span>
                                    <input type="text" name="delivery_address4" id="co-delivery-address4" class="co-field__input" autocomplete="shipping address-line4" value="{{ old('delivery_address4', $checkoutDelivery['address4'] ?? '') }}">
                                </label>
                            </div>
                            <label class="co-field">
                                <span class="co-field__label">City</span>
                                <input type="text" name="delivery_city" id="co-delivery-city" class="co-field__input" autocomplete="shipping address-level2" value="{{ old('delivery_city', $checkoutDelivery['city'] ?? '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Phone</span>
                                <input type="tel" name="delivery_phone" id="co-delivery-phone" class="co-field__input" autocomplete="shipping tel" value="{{ old('delivery_phone', $checkoutDelivery['phone'] ?? '') }}">
                            </label>
                            @else
                            <div class="co-field-row">
                                <label class="co-field">
                                    <span class="co-field__label">First name</span>
                                    <input type="text" name="delivery_first_name" id="co-delivery-first-name" class="co-field__input" autocomplete="shipping given-name" value="{{ old('delivery_first_name', $checkoutDelivery['first_name'] ?? '') }}">
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Last name</span>
                                    <input type="text" name="delivery_last_name" id="co-delivery-last-name" class="co-field__input" autocomplete="shipping family-name" value="{{ old('delivery_last_name', $checkoutDelivery['last_name'] ?? '') }}">
                                </label>
                            </div>
                            <div class="co-field-row co-field-row--address-lines">
                                <label class="co-field">
                                    <span class="co-field__label">Address</span>
                                    <input type="text" name="delivery_address1" id="co-delivery-address1" class="co-field__input" autocomplete="shipping address-line1" value="{{ old('delivery_address1', $checkoutDelivery['address1'] ?? '') }}">
                                </label>
                                <label class="co-field">
                                    <span class="co-field__label">Apartment, suite, etc. (optional)</span>
                                    <input type="text" name="delivery_address2" id="co-delivery-address2" class="co-field__input" autocomplete="shipping address-line2" value="{{ old('delivery_address2', $checkoutDelivery['address2'] ?? '') }}">
                                </label>
                            </div>
                            <label class="co-field">
                                <span class="co-field__label">City</span>
                                <input type="text" name="delivery_city" id="co-delivery-city" class="co-field__input" autocomplete="shipping address-level2" value="{{ old('delivery_city', $checkoutDelivery['city'] ?? '') }}">
                            </label>
                            <label class="co-field">
                                <span class="co-field__label">Phone</span>
                                <input type="tel" name="delivery_phone" id="co-delivery-phone" class="co-field__input" autocomplete="shipping tel" value="{{ old('delivery_phone', $checkoutDelivery['phone'] ?? '') }}">
                            </label>
                            @endif
                        </div>
                    </div>

                    <label class="co-check co-check--billing">
                        <input type="checkbox" name="save_info">
                        <span>Save this information for next time</span>
                    </label>
                </section>

                <section class="co-section co-section--yg">
                    <h2 class="co-section__title co-section__title--yg">Sending As A Gift?</h2>
                    <label class="co-check co-check--gift">
                        <input type="checkbox" name="is_gift" id="co-gift-toggle" value="1">
                        <span>If you&rsquo;re sending this order as a gift, please tick here to write a message (optional) and ensure that the delivery receipt is sent without prices showing.</span>
                    </label>
                    <div class="co-gift-message" id="co-gift-message" hidden>
                        <label class="co-field">
                            <span class="co-field__label">Gift message (optional)</span>
                            <textarea name="gift_message" class="co-field__input co-field__textarea" rows="4" maxlength="500" placeholder="Add a personal message for the recipient"></textarea>
                        </label>
                    </div>
                </section>

                <section class="co-section co-section--yg">
                    <h2 class="co-section__title co-section__title--yg">Courier Notes:</h2>
                    <div class="co-courier-field">
                        <input
                            type="text"
                            name="courier_notes"
                            id="co-courier-notes"
                            class="co-field__input co-courier-field__input"
                            maxlength="50"
                            aria-describedby="co-courier-hint co-courier-count"
                        >
                        <span class="co-courier-field__limit" id="co-courier-count">(Max. 50 characters)</span>
                    </div>
                    <p class="co-courier-note" id="co-courier-hint">
                        *Please Note: Instructions entered here will appear on the label for the courier only. If you have any specific instructions for us before we dispatch your order, please email us immediately after placing your order at cs@yougarden.com, or call us on 0844 6 569 569.
                    </p>
                </section>

                <section class="co-section co-section--payment">
                    <h2 class="co-section__title">Payment</h2>
                    <p class="co-section__note co-section__note--lead">All transactions are secure and encrypted.</p>

                    <div class="co-paystack" id="co-paystack">
                        <div class="co-payopt is-selected" data-payopt="card">
                            <label class="co-payopt__row">
                                <input type="radio" name="payment_method" value="card" class="co-payopt__radio" checked>
                                <span class="co-payopt__name">Credit card</span>
                                <span class="co-payopt__marks" aria-hidden="true">
                                    <img class="co-payopt__logo" src="{{ $ygPay('visa.png') }}" alt="Visa">
                                    <img class="co-payopt__logo" src="{{ $ygPay('mastercard.png') }}" alt="Mastercard">
                                    <img class="co-payopt__logo" src="{{ $ygPay('amex.png') }}" alt="American Express">
                                </span>
                            </label>
                            <div class="co-payopt__panel" id="co-payopt-card">
                                @if($stripeOn)
                                {{-- Stripe's own secure fields: card details never reach this site --}}
                                <div class="co-field">
                                    <span class="co-field__label" id="yg-stripe-number-label">Card number</span>
                                    <div class="co-field__input yg-stripe-field" id="yg-stripe-number" aria-labelledby="yg-stripe-number-label"></div>
                                </div>
                                <div class="co-field-row">
                                    <div class="co-field">
                                        <span class="co-field__label" id="yg-stripe-expiry-label">Expiry date (MM / YY)</span>
                                        <div class="co-field__input yg-stripe-field" id="yg-stripe-expiry" aria-labelledby="yg-stripe-expiry-label"></div>
                                    </div>
                                    <div class="co-field">
                                        <span class="co-field__label" id="yg-stripe-cvc-label">Security code</span>
                                        <div class="co-field__input yg-stripe-field" id="yg-stripe-cvc" aria-labelledby="yg-stripe-cvc-label"></div>
                                    </div>
                                </div>
                                @else
                                <label class="co-field">
                                    <span class="co-field__label">Card number</span>
                                    <input type="text" name="card_number" class="co-field__input" inputmode="numeric" autocomplete="cc-number" maxlength="23" placeholder=" ">
                                </label>
                                <div class="co-field-row">
                                    <label class="co-field">
                                        <span class="co-field__label">Expiry date (MM / YY)</span>
                                        <input type="text" class="co-field__input" autocomplete="cc-exp" inputmode="numeric" maxlength="7" placeholder=" ">
                                    </label>
                                    <label class="co-field">
                                        <span class="co-field__label">Security code</span>
                                        <input type="text" class="co-field__input" autocomplete="cc-csc" inputmode="numeric" maxlength="4" placeholder=" ">
                                    </label>
                                </div>
                                @endif
                                <label class="co-field">
                                    <span class="co-field__label">Name on card</span>
                                    <input type="text" class="co-field__input" autocomplete="cc-name">
                                </label>
                            </div>
                        </div>

                        <div class="co-payopt" data-payopt="paypal">
                            <label class="co-payopt__row">
                                <input type="radio" name="payment_method" value="paypal" class="co-payopt__radio">
                                <span class="co-payopt__name">PayPal</span>
                                <img class="co-payopt__logo" src="{{ $ygPay('paypal.png') }}" alt="PayPal">
                            </label>
                        </div>

                        @if($cart['show_clearpay'] ?? false)
                        <div class="co-payopt" data-payopt="clearpay">
                            <label class="co-payopt__row">
                                <input type="radio" name="payment_method" value="clearpay" class="co-payopt__radio">
                                <span class="co-payopt__name">Clearpay</span>
                                <img class="co-payopt__logo" src="{{ $ygPay('clearpay.png') }}" alt="Clearpay">
                            </label>
                        </div>
                        @endif

                        @if($cart['show_klarna'] ?? false)
                        <div class="co-payopt" data-payopt="klarna">
                            <label class="co-payopt__row">
                                <input type="radio" name="payment_method" value="klarna" class="co-payopt__radio">
                                <span class="co-payopt__name">Klarna</span>
                                <span class="co-payopt__klarna-wrap">
                                    <img class="co-payopt__logo" src="{{ $ygPay('klarna.png') }}" alt="Klarna">
                                    <span class="co-payopt__sub">Pay flexibly</span>
                                </span>
                            </label>
                        </div>
                        @endif
                    </div>
                </section>

                @if($v40)
                @include('demo.partials.checkout-marketing-opt-out')
                @endif

                @if($stripeOn)
                <p class="yg-stripe-error" id="yg-stripe-pay-error" role="alert" hidden></p>
                @endif
                <button type="submit" class="co-pay-now" id="co-pay-now">
                    <svg class="co-pay-now__lock" aria-hidden="true" viewBox="0 0 448 512" width="13" height="15"><path fill="currentColor" d="M400 224h-24v-72C376 68.2 307.8 0 224 0S72 68.2 72 152v72H48c-26.5 0-48 21.5-48 48v192c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V272c0-26.5-21.5-48-48-48zm-104 0H152v-72c0-39.7 32.3-72 72-72s72 32.3 72 72v72z"/></svg>
                    <span>Pay now · £{{ number_format($cart['total'], 2) }}</span>
                </button>

                <p class="co-legal">
                    <a href="{{ route('demo.page', 'privacy-policy') }}">Privacy policy</a>
                    <span aria-hidden="true">·</span>
                    <a href="{{ route('demo.page', 'terms-and-conditions') }}">Terms of service</a>
                </p>

                @unless($v40)
                <div class="co-marketing-notice">
                    <p>We would like to tell you about our exclusive offers and new products via email, post and SMS.</p>
                    <p>
                        To opt out and see further details, <a href="{{ route('demo.page', 'privacy-policy') }}">click here</a>.
                        To see how we store and use your data please see our <a href="{{ route('demo.page', 'privacy-policy') }}">privacy policy</a>.
                    </p>
                </div>
                @endunless
            </form>

            </div>{{-- /.co-content --}}
        </main>

        <aside class="co-summary" id="co-summary" aria-label="Order summary">
            @include('demo.partials.checkout-skeleton-summary')
            <button
                type="button"
                class="co-summary__toggle"
                id="co-summary-toggle"
                aria-expanded="false"
                aria-controls="co-summary-panel"
            >
                <span class="co-summary__toggle-left">
                    <span class="co-summary__toggle-label">
                        Order summary
                        <span class="co-summary__toggle-hint">{{ $hasOffer && $hasVoucher ? 'Offer and voucher applied' : 'Add offer or voucher code' }}</span>
                    </span>
                    <svg class="co-summary__chevron" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true">
                        <path d="M2 4.5 6 8l4-3.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="co-summary__toggle-total co-content">£{{ number_format($cart['total'], 2) }}</span>
            </button>
            <div class="co-summary__inner co-content" id="co-summary-panel">
                <ul @class([
                    'co-summary__items',
                    'co-summary__items--scroll' => count($cart['items']) >= 5,
                ])>
                    @foreach($cart['items'] as $item)
                    @include('demo.partials.checkout-summary-item', ['item' => $item, 'allowRemove' => ! $v40])
                    @endforeach
                </ul>

                @if($showJoinClub)
                {{-- Same Club bar as the slide-out drawer (badge + one sentence + Add to basket), always with the larger badge --}}
                <div class="co-club-join co-club-join--v1">
                    <div class="yg-club-bar yg-club-bar--add" role="group" aria-label="YouGarden Discount Club">
                        <div class="yg-club-bar__info">
                            <img class="yg-club-bar__logo" src="{{ asset('ce/basket-club/assets/yg-club-logo.png') }}" alt="YouGarden Discount Club" width="368" height="274">
                            <p class="yg-club-bar__text">Join the Club &amp; <span class="yg-club-bar__save">Save £{{ number_format($cart['club_savings'], 2) }} Today!</span></p>
                        </div>
                        <button
                            type="button"
                            class="yg-club-bar__btn"
                            data-co-club-add
                            data-club-sku="{{ \App\Services\DemoCart::CLUB_SKU_AUTO }}"
                            aria-label="Add Discount Club membership to basket"
                        >
                            Add to basket
                        </button>
                    </div>
                </div>
                @elseif($showClubSavings)
                <div class="co-club-savings" role="status">
                    <img class="co-club-savings__logo" src="{{ asset('ce/basket-club/assets/yg-club-logo.png') }}" alt="YouGarden Discount Club" width="368" height="274">
                    <div class="co-club-savings__body">
                        <p class="co-club-savings__label">Your Club saving</p>
                        <p class="co-club-savings__amount">£{{ number_format($clubSavingsAmount, 2) }}</p>
                    </div>
                    <p class="co-club-savings__note">Included in your subtotal</p>
                </div>
                @endif

                @unless(!empty($cart['checkout_codes_top']))
                @include('demo.partials.checkout-codes', ['placement' => 'summary'])
                @endunless

                <dl class="co-summary__totals">
                    <div class="co-summary__row">
                        <dt>Subtotal</dt>
                        <dd>£{{ number_format($cart['subtotal'], 2) }}</dd>
                    </div>
                    @if($hasOffer && ($cart['offer_discount'] ?? 0) > 0)
                    <div class="co-summary__row co-summary__row--promo">
                        <dt>Offer discount</dt>
                        <dd>−£{{ number_format($cart['offer_discount'], 2) }}</dd>
                    </div>
                    @endif
                    @if($hasVoucher && ($cart['voucher_discount'] ?? 0) > 0)
                    <div class="co-summary__row co-summary__row--promo">
                        <dt>Voucher discount</dt>
                        <dd>−£{{ number_format($cart['voucher_discount'], 2) }}</dd>
                    </div>
                    @endif
                    <div class="co-summary__row">
                        <dt>Delivery</dt>
                        <dd>£{{ number_format($cart['delivery'], 2) }}</dd>
                    </div>
                    @if($totalSavings > 0)
                    <div class="co-summary__row co-summary__row--save co-summary__row--save-total">
                        <dt>Total savings</dt>
                        <dd>£{{ number_format($totalSavings, 2) }}</dd>
                    </div>
                    @endif
                    <div class="co-summary__row co-summary__row--total">
                        <dt>Total</dt>
                        <dd>
                            <span class="co-summary__currency">GBP</span>
                            £{{ number_format($cart['total'], 2) }}
                        </dd>
                    </div>
                </dl>
                <p class="co-summary__tax">Including £{{ number_format($taxEstimate, 2) }} in taxes</p>
            </div>
        </aside>
    </div>

    @if ($siteHeader)
        @include('demo.partials.live-footer')
    @else
    <footer class="co-footer">
        <a href="{{ route('demo.home') }}">← Return to shop</a>
        <span class="co-footer__badge">Prototype checkout</span>
    </footer>
    @endif

    @include('demo.partials.checkout-prototype-tools', ['cart' => $cart])
</div>

@if($showJoinClub)
<div class="co-club-modal" id="co-club-modal" hidden>
    <div class="co-club-modal__overlay" data-co-club-close tabindex="-1" aria-hidden="true"></div>
    <div
        class="co-club-modal__dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="co-club-modal-title"
    >
        <button type="button" class="co-club-modal__close" data-co-club-close aria-label="Close club membership">
            @include('demo.partials.icon', ['name' => 'close', 'width' => 20, 'height' => 20])
        </button>
        <h2 id="co-club-modal-title" class="visually-hidden">YG Discount Club membership</h2>
        @include('demo.partials.club-panel', ['cart' => $cart])
    </div>
</div>
@endif
@endsection

@push('scripts')
    @if($checkoutAccount)
    @php
        $checkoutAccountJs = [
            'loggedIn' => true,
            'email' => $checkoutAccount['email'],
            'signedInLabel' => $checkoutAccount['signed_in_label'],
            'alternativeDelivery' => ! empty($checkoutAccount['alternative_delivery']),
        ];
    @endphp
    <script>
        window.__YG_CHECKOUT_ACCOUNT = @json($checkoutAccountJs);
    </script>
    @endif
    @include('demo.partials.stripe-scripts')
    <script src="{{ asset('js/demo-prototype-stack.js') }}?v={{ \App\Support\AssetVersion::of('js/demo-prototype-stack.js') }}" defer></script>
    <script src="{{ asset('js/yg-checkout.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-checkout.js') }}" defer></script>
@endpush
