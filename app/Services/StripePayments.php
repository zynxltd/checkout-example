<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Stripe payments for the basket and checkout.
 *
 * Off until STRIPE_KEY and STRIPE_SECRET hold TEST keys. Live keys are ignored on purpose:
 * the basket still uses demo products and nothing would be despatched.
 */
class StripePayments
{
    private const API = 'https://api.stripe.com/v1';

    private const API_VERSION = '2026-12-16.endive';

    /** Apple Pay and Google Pay are part of "card"; Stripe calls Clearpay "afterpay_clearpay". Link is left out on purpose. */
    public const METHODS = ['card', 'paypal', 'amazon_pay', 'klarna', 'afterpay_clearpay'];

    private const PENDING = 'stripe_pending';

    private const DONE = 'stripe_done';

    private const CART_KEYS = ['demo_cart_items', 'demo_offer_code', 'demo_voucher_code'];

    public static function enabled(): bool
    {
        return str_starts_with((string) config('services.stripe.key'), 'pk_test_')
            && str_starts_with((string) config('services.stripe.secret'), 'sk_test_');
    }

    public static function pence(float $pounds): int
    {
        return (int) round($pounds * 100);
    }

    /**
     * What the browser needs. Never includes the secret key.
     *
     * @param  array<string, mixed>  $cart
     * @return array<string, mixed>
     */
    public static function browserConfig(array $cart): array
    {
        $amount = self::pence($cart['total']);
        $delivery = min($amount, self::pence($cart['delivery']));

        return [
            'key' => config('services.stripe.key'),
            'amount' => $amount,
            'delivery' => $delivery,
            'goods' => $amount - $delivery,
            'methods' => self::METHODS,
            'showApplePay' => (bool) ($cart['show_apple_pay'] ?? true),
            'intentUrl' => route('demo.stripe.intent'),
            'returnUrl' => route('demo.stripe.return'),
        ];
    }

    /**
     * Start a payment for the basket as it is now. The amount always comes from the server.
     *
     * @param  array<string, mixed>  $customer
     * @return array{client_secret: string, amount: int}
     */
    public static function start(array $customer): array
    {
        $cart = DemoCart::state();
        $amount = self::pence($cart['total']);

        $params = [
            'amount' => $amount,
            'currency' => 'gbp',
            'allowed_payment_method_types' => self::METHODS,
            'description' => 'YouGarden prototype order',
            'metadata' => ['items' => $cart['item_count']],
        ];
        // Express buttons send the wallet's own address to Stripe; setting it here as well would clash.
        if (empty($customer['express']) && $shipping = self::shipping($customer)) {
            $params['shipping'] = $shipping;
        }

        $intent = self::http()->asForm()->post('/payment_intents', $params)->throw()->json();

        // Remember exactly what is being paid for, so changing the basket in another tab can't change the order.
        $pending = session(self::PENDING, []);
        $pending[$intent['id']] = [
            'amount' => $amount,
            'customer' => $customer,
            'cart' => collect(self::CART_KEYS)->mapWithKeys(fn ($key) => [$key => session($key)])->all(),
        ];
        session([self::PENDING => array_slice($pending, -5, null, true)]);

        return ['client_secret' => $intent['client_secret'], 'amount' => $amount];
    }

    /** @return array<string, mixed>|null */
    public static function pending(string $intentId): ?array
    {
        return session(self::PENDING, [])[$intentId] ?? null;
    }

    /** Confirmation page for a payment that already became an order (customer refreshed the page). */
    public static function doneUrl(string $intentId): ?string
    {
        return session(self::DONE, [])[$intentId] ?? null;
    }

    /** @return array<string, mixed> */
    public static function fetch(string $intentId): array
    {
        return self::http()
            ->get('/payment_intents/'.rawurlencode($intentId), ['expand' => ['latest_charge']])
            ->throw()
            ->json();
    }

    /**
     * @param  array<string, mixed>  $intent
     * @param  array<string, mixed>  $pending
     * @return array<string, mixed>
     */
    public static function placeOrder(array $intent, array $pending): array
    {
        session($pending['cart']);

        return DemoCart::placeOrder($pending['customer'], self::summary($intent));
    }

    public static function markDone(string $intentId, string $url): void
    {
        session()->forget(self::PENDING);
        session([self::DONE => [$intentId => $url]]);
        session()->save();
    }

    /** @param  array<string, mixed>  $intent */
    public static function summary(array $intent): string
    {
        $details = $intent['latest_charge']['payment_method_details'] ?? [];

        $names = ['paypal' => 'PayPal', 'amazon_pay' => 'Amazon Pay', 'klarna' => 'Klarna', 'afterpay_clearpay' => 'Clearpay'];
        if (isset($names[$details['type'] ?? ''])) {
            return $names[$details['type']];
        }

        $card = $details['card'] ?? [];
        $brand = ['visa' => 'Visa', 'mastercard' => 'Mastercard', 'amex' => 'American Express'][$card['brand'] ?? ''] ?? 'Card';
        $text = isset($card['last4']) ? $brand.' ending in '.$card['last4'] : $brand;

        return match ($card['wallet']['type'] ?? null) {
            'apple_pay' => 'Apple Pay ('.$text.')',
            'google_pay' => 'Google Pay ('.$text.')',
            default => $text,
        };
    }

    /**
     * @param  array<string, mixed>  $customer
     * @return array<string, mixed>|null
     */
    private static function shipping(array $customer): ?array
    {
        $same = filter_var($customer['delivery_same_as_billing'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $get = fn (string $key) => trim((string) ($customer[($same ? 'billing_' : 'delivery_').$key] ?? ''));

        $name = trim($get('first_name').' '.$get('last_name'));
        if ($name === '' || $get('address1') === '') {
            return null;
        }

        return [
            'name' => $name,
            'address' => array_filter([
                'line1' => $get('address1'),
                'line2' => $get('address2'),
                'city' => $get('city'),
                'postal_code' => $get('postcode'),
                'country' => $get('region') ?: 'GB',
            ]),
        ];
    }

    private static function http(): PendingRequest
    {
        return Http::baseUrl(self::API)
            ->withToken((string) config('services.stripe.secret'))
            ->withHeaders(['Stripe-Version' => self::API_VERSION])
            ->timeout(20);
    }
}
