{{-- Real PayPal / Amazon Pay / Apple Pay / Google Pay buttons, drawn by Stripe (yg-stripe.js).
     They replace the mock-up's buttons once Stripe says which ones this customer can use. --}}
@if(\App\Services\StripePayments::enabled() && $cart['total'] > 0)
<div class="yg-stripe-express" id="yg-stripe-express"></div>
<p class="yg-stripe-error" id="yg-stripe-express-error" role="alert" hidden></p>
@endif
