<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreviewLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'demo-preview.auth_enabled' => true,
            'demo-preview.username' => 'web',
            'demo-preview.password' => 'letmein2',
        ]);
    }

    public function test_home_redirects_to_login_when_unauthenticated(): void
    {
        $this->get('/')
            ->assertRedirect(route('demo.login', ['redirect' => url('/')]));
    }

    public function test_valid_credentials_grant_access(): void
    {
        $this->post('/login', [
            'username' => 'web',
            'password' => 'letmein2',
        ])->assertRedirect(route('demo.home'));

        $this->get('/')->assertOk();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->post('/login', [
            'username' => 'web',
            'password' => 'wrong',
        ])->assertSessionHasErrors('username');

        $this->get('/')->assertRedirect();
    }

    public function test_auth_can_be_disabled_via_config(): void
    {
        config(['demo-preview.auth_enabled' => false]);

        $this->get('/')->assertOk();
    }

    public function test_homepage_shows_top_categories_and_price_links_without_feefo_reviews(): void
    {
        config(['demo-preview.auth_enabled' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="pdp-feefo-reviews"', false)
            ->assertSee('id="site-footer"', false)
            ->assertSeeInOrder(['id="ms-tab-christmas"', 'id="ms-tab-perennials"', 'id="ms-tab-fruit-trees"', 'id="ms-tab-bulbs"'], false)
            ->assertDontSee('id="ms-tab-sale"', false)
            ->assertDontSee('id="ms-tab-new"', false)
            ->assertSee('View details')
            ->assertDontSee('with Club')
            ->assertSee('Shop all sale')
            ->assertSee('Shop all new')
            ->assertSee('Shop by price')
            ->assertSee('£5')
            ->assertSee('£10')
            ->assertSee('£20');
    }

    public function test_shop_by_price_shows_full_price_products_as_well_as_sale_items(): void
    {
        config(['demo-preview.auth_enabled' => false]);

        $this->get('/')->assertSee(route('demo.price', ['max' => 10]), false);
        $this->get('/shop-by-price?max=10')->assertOk()->assertSee('Everything under £10')->assertSee('Tulip');
        $this->get('/shop-by-price?max=abc')->assertOk()->assertSee('Everything under £20');
    }

    public function test_demo_account_credentials_grant_preview_and_account_access(): void
    {
        $this->post('/login', [
            'username' => 'demo',
            'password' => 'password',
            'redirect' => route('demo.account.home'),
        ])->assertRedirect(route('demo.account.home'));

        $this->get('/account')->assertOk();
        $this->get('/')->assertOk();
    }
}
