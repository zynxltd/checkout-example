<?php

namespace App\Http\Controllers;

use App\Services\DemoCart;
use App\Services\StripePayments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StripeController extends Controller
{
    /** Start a payment, from an express button or from "Pay now". */
    public function intent(Request $request): JsonResponse
    {
        abort_unless(StripePayments::enabled(), 404);

        DemoCart::seed();
        $cart = DemoCart::state();

        if ($cart['is_empty']) {
            return response()->json(['error' => 'Your basket is empty.'], 422);
        }

        // The basket changed since the page loaded (another tab, say): never charge a total the customer hasn't seen.
        if ($request->integer('amount') !== StripePayments::pence($cart['total'])) {
            return response()->json([
                'error' => 'Your basket has changed. We are refreshing the page so you can check the total.',
                'reload' => true,
            ], 409);
        }

        $problems = CheckoutController::checkoutProblems($request, false);
        // A wallet order has to say where to deliver, even when the customer is signed in.
        if ($problems === [] && $request->boolean('express')
            && (! $request->filled('billing_address1') || ! $request->filled('billing_postcode') || ! $request->filled('email'))) {
            $problems[] = 'We need your email and delivery address. Please choose them in the payment window, or use the checkout form.';
        }
        if ($problems !== []) {
            return response()->json(['error' => implode(' ', $problems)], 422);
        }

        try {
            return response()->json(StripePayments::start($request->except(['_token', 'amount', 'card_number'])));
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['error' => 'We could not start your payment. You have not been charged. Please try again.'], 502);
        }
    }

    /** Stripe sends the customer back here. The order is only placed once Stripe itself says it is paid. */
    public function return(Request $request): RedirectResponse
    {
        abort_unless(StripePayments::enabled(), 404);

        $id = $request->string('payment_intent')->toString();

        if ($url = StripePayments::doneUrl($id)) {
            return redirect()->to($url);
        }

        $pending = StripePayments::pending($id);
        if (! $pending) {
            return $this->backToCheckout('We could not match that payment to your basket. Please contact us before paying again.');
        }

        try {
            $intent = StripePayments::fetch($id);
        } catch (\Throwable $e) {
            report($e);

            return $this->backToCheckout('We could not check your payment just now. Please contact us before paying again.');
        }

        if ($intent['status'] === 'processing') {
            return $this->backToCheckout('Your payment is still being processed. Please do not pay again.');
        }

        if ($intent['status'] !== 'succeeded'
            || (int) $intent['amount_received'] !== $pending['amount']
            || $intent['currency'] !== 'gbp') {
            return $this->backToCheckout('Your payment was not completed, so you have not been charged. Please try again.');
        }

        $url = CheckoutController::confirmationUrl(StripePayments::placeOrder($intent, $pending));
        StripePayments::markDone($id, $url);

        return redirect()->to($url);
    }

    private function backToCheckout(string $message): RedirectResponse
    {
        return redirect()->route('demo.checkout')->with('checkout_notice', $message);
    }
}
