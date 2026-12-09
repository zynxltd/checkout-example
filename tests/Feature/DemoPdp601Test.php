<?php

namespace Tests\Feature;

use Tests\TestCase;

class DemoPdp601Test extends TestCase
{
    public function test_demo_pdp_loads_with_601_assets(): void
    {
        $response = $this->get(route('demo.pdp'));

        $response->assertOk();
        $response->assertSee('css/yg-pdp-601.css', false);
        $response->assertSee('js/yg-pdp-601.js', false);
        $response->assertSee('css/yg-live-pdp.css', false);
    }

    public function test_demo_pdp_renders_exact_601_source_sections(): void
    {
        $response = $this->get(route('demo.pdp'));

        $response->assertOk();
        $response->assertSee('footerCards', false);
        $response->assertSee('cards footer-sprite visa', false);
        $response->assertSee('linked-items-wrapper', false);
        $response->assertSee('Customers Also Bought', false);
        $response->assertSee("showVideo('2102043916')", false);
        $response->assertSee('player.vimeo.com/video/2102043916', false);
        $response->assertSee('data-handpicked-item', false);
    }
}
