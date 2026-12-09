<?php

namespace Tests\Feature;

use Tests\TestCase;

class PerennialPlpProductLinkTest extends TestCase
{
    public function test_perennial_product_cards_link_to_demo_pdp(): void
    {
        $response = $this->get(route('demo.listing.perennials'));

        $response->assertOk();

        preg_match_all('/class="cl-card__link"[^>]*href="([^"]+)"/', $response->getContent(), $matches);

        $this->assertNotEmpty($matches[1], 'Expected at least one product card link');

        $pdp = route('demo.pdp');
        foreach ($matches[1] as $href) {
            $this->assertSame($pdp, $href);
        }
    }
}
