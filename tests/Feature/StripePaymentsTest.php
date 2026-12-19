<?php

namespace Tests\Feature;

use App\Services\DemoCart;
use App\Services\StripePayments;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class StripePaymentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'demo-preview.auth_enabled' => false,
            'services.stripe.key' => 'pk_test_example',
            'services.stripe.secret' => 'sk_test_example',
        ]);
        Http::preventStrayRequests();
        DemoCart::seed();
    }

    private function customer(array $extra = []): array
    {
        return array_merge([
            'amount' => $this->pence(),
            'email' => 'test@example.com',
            'billing_first_name' => 'Tom',
            'billing_last_name' => 'Tester',
            'billing_address1' => '1 Test Lane',
            'billing_city' => 'Peterborough',
            'billing_postcode' => 'PE1 1AA',
            'payment_method' => 'card',
        ], $extra);
    }

    private function pence(): int
    {
        return StripePayments::pence(DemoCart::state()['total']);
    }

    private function fakeStripe(array $intent = [], string $id = 'pi_1'): void
    {
        $base = ['id' => $id, 'client_secret' => $id.'_secret', 'currency' => 'gbp', 'status' => 'succeeded',
            'amount_received' => $this->pence(),
            'latest_charge' => ['payment_method_details' => ['type' => 'card', 'card' => ['brand' => 'visa', 'last4' => '4242']]]];
        Http::fake(['api.stripe.com/*' => Http::response(array_merge($base, $intent))]);
    }

    public function test_off_without_keys_and_with_live_keys(): void
    {
        config(['services.stripe.key' => 'pk_live_x', 'services.stripe.secret' => 'sk_live_x']);
        $this->assertFalse(StripePayments::enabled());
        $this->get(route('demo.checkout'))->assertOk()->assertDontSee('js.stripe.com', false)->assertSee('name="card_number"', false);
        $this->postJson(route('demo.stripe.intent'), $this->customer())->assertNotFound();

        config(['services.stripe.key' => null, 'services.stripe.secret' => null]);
        $this->assertFalse(StripePayments::enabled());
    }

    public function test_pages_load_stripe_without_leaking_the_secret_or_a_raw_card_field(): void
    {
        foreach (['demo.basket', 'demo.checkout'] as $page) {
            $this->get(route($page))->assertOk()
                ->assertSee('js.stripe.com', false)
                ->assertSee('id="yg-stripe-express"', false)
                ->assertSee('pk_test_example', false)
                ->assertDontSee('sk_test_example', false)
                ->assertDontSee('name="card_number"', false);
        }
    }

    public function test_payment_uses_the_server_total_and_only_the_agreed_methods(): void
    {
        $this->fakeStripe();
        $this->postJson(route('demo.stripe.intent'), $this->customer())->assertOk()->assertJson(['client_secret' => 'pi_1_secret']);

        Http::assertSent(fn ($r) => (int) $r['amount'] === $this->pence()
            && $r['currency'] === 'gbp'
            && $r['allowed_payment_method_types'] === ['card', 'paypal', 'amazon_pay', 'klarna', 'afterpay_clearpay']
            && $r['shipping']['address']['postal_code'] === 'PE1 1AA');
    }

    public function test_changed_total_is_refused(): void
    {
        Http::fake();
        $this->postJson(route('demo.stripe.intent'), $this->customer(['amount' => 1]))->assertStatus(409)->assertJson(['reload' => true]);
        Http::assertNothingSent();
    }

    public function test_express_payment_needs_an_address(): void
    {
        Http::fake();
        $this->postJson(route('demo.stripe.intent'), $this->customer(['express' => true, 'billing_address1' => '']))->assertStatus(422);
        Http::assertNothingSent();
    }

    public function test_paid_order_is_placed_once_even_if_the_basket_changed(): void
    {
        $total = DemoCart::state()['total'];
        $this->fakeStripe(['latest_charge' => ['payment_method_details' => ['type' => 'card',
            'card' => ['brand' => 'visa', 'last4' => '1234', 'wallet' => ['type' => 'apple_pay']]]]]);
        $this->postJson(route('demo.stripe.intent'), $this->customer())->assertOk();

        session(['demo_offer_code' => null, 'demo_cart_items' => array_slice(session('demo_cart_items'), 0, 1)]);

        $url = $this->get(route('demo.stripe.return', ['payment_intent' => 'pi_1']))->assertRedirectContains('/checkout/confirmation')->headers->get('Location');
        $order = DemoCart::lastOrder();
        $this->assertSame($total, $order['total']);
        $this->assertSame('Apple Pay (Visa ending in 1234)', $order['payment_summary']);
        $this->get($url)->assertOk()->assertSee('Apple Pay (Visa ending in 1234)');

        $this->get(route('demo.stripe.return', ['payment_intent' => 'pi_1']))->assertRedirect($url);
        $this->assertSame($order['number'], DemoCart::lastOrder()['number']);
    }

    public function test_unpaid_short_paid_and_unknown_payments_place_no_order(): void
    {
        foreach ([['status' => 'requires_payment_method'], ['status' => 'processing'], ['amount_received' => 1]] as $i => $intent) {
            Http::swap(new \Illuminate\Http\Client\Factory);
            $this->fakeStripe($intent, 'pi_bad'.$i);
            $this->postJson(route('demo.stripe.intent'), $this->customer())->assertOk();
            $this->get(route('demo.stripe.return', ['payment_intent' => 'pi_bad'.$i]))->assertRedirect(route('demo.checkout'));
        }
        $this->get(route('demo.stripe.return', ['payment_intent' => 'pi_someone_else']))->assertRedirect(route('demo.checkout'));

        $this->assertNull(DemoCart::lastOrder());
        $this->assertFalse(DemoCart::state()['is_empty']);
    }

    public function test_checkout_form_cannot_skip_payment(): void
    {
        $this->post(route('demo.checkout.complete'), $this->customer())->assertRedirect(route('demo.checkout'));
        $this->assertNull(DemoCart::lastOrder());
    }
}
