<?php

namespace Tests\Feature;

use App\Cms\Products;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    public function test_it_shows_what_was_saved_and_ignores_anything_else(): void
    {
        $this->get('/wishlist')->assertOk()->assertSee('Nothing saved yet')->assertDontSee('data-cl-card', false);
        $this->withUnencryptedCookie('yg_wishlist', '511603.PA021.NOPE.<b>.511603')->get('/wishlist')->assertOk()
            ->assertSeeInOrder(['Pair of holly trees', 'Purple Sensation'])->assertDontSee('NOPE')->assertDontSee('<b>', false);
    }

    public function test_header_renders_saved_count_before_javascript_runs(): void
    {
        $this->get('/')->assertOk()->assertSee('data-wish-link hidden', false);
        $this->withUnencryptedCookie('yg_wishlist', '511603.PA021..invalid!')
            ->get('/')->assertOk()->assertDontSee('data-wish-link hidden', false)
            ->assertSee('data-wish-count>2</span>', false);
    }

    public function test_hearts_replace_quick_view_everywhere(): void
    {
        foreach (['/', '/sale', '/perennial-plants-and-flowers', '/search?q=rose', '/shop/garden-plants/roses', '/products/511603/pair-of-holly-trees-with-pinecone-planters'] as $url) {
            $html = $this->get($url)->assertOk()->assertSee('data-wish="', false)->getContent();
            $this->assertDoesNotMatchRegularExpression('~quick.?view~i', $html, $url);
        }
        foreach (array_keys(Products::all()) as $sku) {
            $this->assertMatchesRegularExpression('~^[A-Za-z0-9]+$~', (string) $sku); // the cookie joins them with dots
        }
    }
}
