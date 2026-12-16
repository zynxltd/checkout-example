@php
    $expressPay = fn (string $file) => asset('images/payments/express/' . $file);
@endphp
@if($cart['show_google_pay'] ?? false)
@include('demo.partials.express-device')
@endif
<div class="co-express__buttons">
    <button
        type="button"
        class="co-express-btn co-express-btn--paypal co-express-btn--live"
        data-express="paypal"
        aria-label="PayPal Checkout"
    >@include('demo.partials.express-paypal-live')</button>
    <div class="co-express-amz">
        <button
            type="button"
            class="co-express-btn co-express-btn--amazon co-express-btn--live"
            data-express="amazon"
            aria-label="Pay with Amazon - Use your Amazon account"
        >@include('demo.partials.express-amazon-pay-live')</button>
        <span class="co-express-amz__tagline">@include('demo.partials.express-amazon-pay-microtext')</span>
    </div>
    @if(($cart['show_apple_pay'] ?? true))
    <button
        type="button"
        class="co-express-btn co-express-btn--apple co-express-btn--apple-svg"
        data-express="apple"
        aria-label="Apple Pay"
    >
        {{-- Inline SVG stays sharp on retina; CSS-bg SVGs crop badly in the 3-up row --}}
        <span class="co-express-btn__artwork" aria-hidden="true">
            @include('demo.partials.apple-pay-button-svg')
        </span>
    </button>
    @endif
    @if($cart['show_google_pay'] ?? false)
    <button
        type="button"
        class="co-express-btn co-express-btn--apple co-express-btn--apple-svg yg-gpay"
        data-express="gpay"
        aria-label="Google Pay"
    >@include('demo.partials.express-google-pay-live')</button>
    @endif
</div>
