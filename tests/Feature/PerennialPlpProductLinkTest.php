<?php

namespace Tests\Feature;

use Tests\TestCase;

class PerennialPlpProductLinkTest extends TestCase
{
    public function test_perennial_product_cards_each_link_to_their_own_product_page(): void
    {
        $response = $this->get(route('demo.listing.perennials'));

        $response->assertOk();

        preg_match_all('/class="cl-card__link"[^>]*href="([^"]+)"/', $response->getContent(), $matches);

        $this->assertNotEmpty($matches[1], 'Expected at least one product card link');

        $this->assertSame($matches[1], array_unique($matches[1]));
        foreach ($matches[1] as $href) {
            $this->assertStringStartsWith('/products/', $href);
        }
        $this->get($matches[1][0])->assertOk()->assertSee('Rozanne');
    }
}
