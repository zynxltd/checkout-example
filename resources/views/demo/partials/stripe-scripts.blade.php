@if(\App\Services\StripePayments::enabled() && ! $cart['is_empty'] && $cart['total'] > 0)
<link rel="stylesheet" href="{{ asset('css/yg-stripe.css') }}?v={{ \App\Support\AssetVersion::of('css/yg-stripe.css') }}">
<script>window.__YG_STRIPE = @json(\App\Services\StripePayments::browserConfig($cart));</script>
{{-- Stripe requires its script to come from js.stripe.com --}}
<script src="https://js.stripe.com/endive/stripe.js" defer></script>
<script src="{{ asset('js/yg-stripe.js') }}?v={{ \App\Support\AssetVersion::of('js/yg-stripe.js') }}" defer></script>
@endif
