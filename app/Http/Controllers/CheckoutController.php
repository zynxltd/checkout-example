<?php

namespace App\Http\Controllers;

use App\Services\DemoAccount;
use App\Services\DemoCart;
use App\Services\StripePayments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse|Response
    {
        DemoCart::seed();
        $cart = DemoCart::state();

        if ($cart['is_empty']) {
            return redirect()
                ->route('demo.home')
                ->with('checkout_notice', 'Your basket is empty — add items before checkout.');
        }

        $voucherFromUrl = trim($request->string('voucher')->toString());
        if (
            $voucherFromUrl !== ''
            && ! session('demo_voucher_code')
            && DemoCart::isValidVoucherCode($voucherFromUrl)
        ) {
            session(['demo_voucher_code' => DemoCart::normalizeVoucherCode($voucherFromUrl)]);

            return redirect()->route('demo.checkout');
        }

        $cart = DemoCart::state();

        return response()
            ->view('demo.checkout', [
                'cart' => $cart,
                'checkout_account' => DemoAccount::checkoutPrefill(),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function complete(Request $request): RedirectResponse|JsonResponse
    {
        DemoCart::seed();

        if (DemoCart::state()['is_empty']) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'Your basket is empty — add items before checkout.',
                    'redirect' => route('demo.checkout'),
                ], 422);
            }

            return redirect()
                ->route('demo.checkout')
                ->with('checkout_notice', 'Your basket is empty — add items before checkout.');
        }

        $skip = $request->boolean('prototype_skip');

        // With Stripe on, an order with something to pay is only placed once Stripe confirms the payment.
        if (! $skip && StripePayments::enabled() && DemoCart::state()['total'] > 0) {
            $message = 'Your payment did not go through. Please try again.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => $message, 'redirect' => route('demo.checkout')], 402);
            }

            return redirect()->route('demo.checkout')->with('checkout_notice', $message);
        }

        // Backstop for the client-side checks in yg-checkout.js: never place an order from an empty form.
        // Prototype tools "Skip to order confirmation" places the order without the form checks.
        $problems = $skip ? [] : self::checkoutProblems($request, ! StripePayments::enabled());
        if ($problems !== []) {
            $message = 'Please check your details: '.implode(' ', $problems);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => $message,
                    'errors' => $problems,
                    'redirect' => route('demo.checkout'),
                ], 422);
            }

            return redirect()
                ->route('demo.checkout')
                ->with('checkout_notice', $message);
        }

        try {
            $order = DemoCart::placeOrder($request->all());
        } catch (\Throwable $e) {
            report($e);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'Could not complete payment. Please try again.',
                    'redirect' => route('demo.checkout'),
                ], 500);
            }

            return redirect()
                ->route('demo.checkout')
                ->with('checkout_notice', 'Could not complete payment. Please try again.');
        }

        $redirect = self::confirmationUrl($order);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'order_number' => $order['number'] ?? null,
                'redirect' => $redirect,
            ]);
        }

        return redirect()->to($redirect);
    }

    /**
     * Keep the receipt and return its confirmation page address.
     *
     * @param  array<string, mixed>  $order
     */
    public static function confirmationUrl(array $order): string
    {
        $receipt = Str::random(40);
        // Always use file cache — demo/cloud has no database (CACHE_STORE=database 500s).
        try {
            Cache::store('file')->put(self::receiptCacheKey($receipt), $order, now()->addHours(2));
        } catch (\Throwable $e) {
            report($e);
        }

        // Persist + flash backup (survives flaky session writes between pay → confirm).
        session()->flash('demo_checkout_just_placed', true);
        session()->flash('demo_checkout_order', $order);
        session()->save();

        return route('demo.checkout.confirmation', ['receipt' => $receipt]);
    }

    public function confirmation(Request $request): View|RedirectResponse
    {
        DemoCart::seed();

        $order = DemoCart::lastOrder();
        if (! is_array($order) || $order === []) {
            $flashed = session('demo_checkout_order');
            $order = is_array($flashed) ? $flashed : null;
        }

        $receipt = trim($request->string('receipt')->toString());
        if ((! is_array($order) || $order === []) && $receipt !== '') {
            try {
                $cached = Cache::store('file')->get(self::receiptCacheKey($receipt));
            } catch (\Throwable $e) {
                report($e);
                $cached = null;
            }
            if (is_array($cached) && $cached !== []) {
                $order = $cached;
            }
        }

        if (is_array($order) && $order !== [] && ! DemoCart::lastOrder()) {
            session(['demo_last_order' => $order]);
            session()->save();
        }

        if (! is_array($order) || $order === []) {
            // No receipt — resume checkout quietly if the basket is still open.
            if (! DemoCart::state()['is_empty']) {
                return redirect()->route('demo.checkout');
            }

            return redirect()
                ->route('demo.home')
                ->with('checkout_notice', 'No order found — add items and check out when you are ready.');
        }

        return view('demo.confirmation', [
            'order' => $order,
            'cart' => DemoCart::state(),
            'recommendations' => DemoCart::recommendationsForPostPurchase($order['items'] ?? []),
        ]);
    }

    public function applyVoucher(Request $request): JsonResponse
    {
        DemoCart::seed();

        if (DemoCart::state()['is_empty']) {
            return response()->json(['error' => 'Your basket is empty.'], 422);
        }

        $code = trim($request->string('code')->toString());

        if ($code === '') {
            return response()->json(['error' => 'Please enter a voucher code.'], 422);
        }

        if (session('demo_voucher_code')) {
            return response()->json(['error' => 'You can only use one voucher per order.'], 422);
        }

        if (DemoCart::isValidOfferCode($code) && ! DemoCart::isValidVoucherCode($code)) {
            return response()->json([
                'error' => 'This is an offer code — use the "Offer code" field instead.',
            ], 422);
        }

        if (! DemoCart::isValidVoucherCode($code)) {
            if (DemoCart::looksLikeGiftVoucher($code)) {
                return response()->json([
                    'error' => 'This voucher isn\'t valid. Check the number and try again.',
                ], 422);
            }

            return response()->json([
                'error' => 'This voucher isn\'t valid. Check the code and try again.',
            ], 422);
        }

        session(['demo_voucher_code' => DemoCart::normalizeVoucherCode($code)]);

        return response()->json(['ok' => true]);
    }

    public function removeVoucher(Request $request): JsonResponse
    {
        DemoCart::seed();
        session(['demo_voucher_code' => null]);

        return response()->json(['ok' => true]);
    }

    /**
     * Minimal server-side checkout validation (prototype: card expiry/CVC aren't posted).
     *
     * @return list<string>
     */
    public static function checkoutProblems(Request $request, bool $checkCard = true): array
    {
        $problems = [];
        $loggedIn = DemoAccount::checkoutPrefill() !== null;
        $value = static fn (string $key): string => trim((string) $request->input($key, ''));

        if (! $loggedIn) {
            if (! filter_var($value('email'), FILTER_VALIDATE_EMAIL)) {
                $problems[] = 'Enter a valid email address.';
            }
            if ($value('billing_postcode') === '' || $value('billing_address1') === '') {
                $problems[] = 'Enter your billing address.';
            }
        }

        $sameAsBilling = filter_var($request->input('delivery_same_as_billing', true), FILTER_VALIDATE_BOOLEAN);
        if (! $sameAsBilling && ($value('delivery_postcode') === '' || $value('delivery_address1') === '')) {
            $problems[] = 'Enter your delivery address.';
        }

        if ($checkCard && ($value('payment_method') === '' || $value('payment_method') === 'card')) {
            $digits = preg_replace('/\D/', '', $value('card_number'));
            if (strlen($digits) < 13 || strlen($digits) > 19 || ! self::luhn($digits)) {
                $problems[] = 'Enter a valid card number.';
            }
        }

        return $problems;
    }

    private static function luhn(string $digits): bool
    {
        $sum = 0;
        $double = false;
        for ($i = strlen($digits) - 1; $i >= 0; $i--) {
            $d = (int) $digits[$i];
            if ($double) {
                $d *= 2;
                if ($d > 9) {
                    $d -= 9;
                }
            }
            $sum += $d;
            $double = ! $double;
        }

        return $sum % 10 === 0;
    }

    private static function receiptCacheKey(string $receipt): string
    {
        return 'demo_checkout_receipt:'.$receipt;
    }
}
