<?php

namespace Tests\Feature;

use App\Cms\Products;
use App\Services\TvLiveShow;
use Tests\TestCase;

class ShowAndProductTest extends TestCase
{
    public function test_every_catalogue_product_uses_the_shared_pdp_layout(): void
    {
        $products = Products::live();
        $this->assertNotEmpty($products);
        $paths = array_map(Products::url(...), $products);
        $paths[] = '/pdp';

        foreach ($paths as $path) {
            $response = $this->get($path)->assertOk();
            // The layout script waits for all three containers, even on single-image products.
            foreach (['demo-pdp--yg-live', 'css/yg-shop-pages.css', 'css/yg-pdp-601.css',
                'js/yg-pdp-601.js', 'product-right-wrapper', 'product-tabs-wrapper',
                'id="main-image-carousel"', 'id="demo-add-to-basket"', 'yg-club-logo-pill.png'] as $marker) {
                $this->assertTrue(str_contains($response->getContent(), $marker), "$path is missing $marker");
            }
        }
    }

    public function test_catalogue_aliases_show_the_correct_gallery_video_and_plant_details(): void
    {
        foreach ([['560054', 'PA561464.jpg', 8, '1247207943'], ['560829', 'PA017.jpg', 9, '1148649957']] as [$sku, $photo, $count, $video]) {
            $plant = Products::find($sku);
            $page = Products::page($plant);
            $this->assertCount($count, $page['gallery']);
            $this->assertSame('video', $page['gallery'][1]['type']);
            $this->assertSame($video, (string) $page['vimeo_id']);
            $this->assertNotEmpty($page['features']);
            $this->assertNotEmpty($page['plant_calendar']);
            $this->get(Products::url($plant))->assertOk()->assertSee($photo)
                ->assertSee('data-live-main-dot="'.($count - 1).'"', false);
        }
    }

    public function test_geranium_gallery_and_features(): void
    {
        $plant = Products::find('PA153');
        $page = Products::page($plant);
        $this->assertCount(8, $page['gallery']);
        $this->assertSame('video', $page['gallery'][1]['type']);
        $this->assertCount(6, $page['features']);
        $this->assertSame('flowering', $page['plant_calendar']['seasons'][0]['id']);
        $this->get(Products::url($plant))->assertOk()->assertSee('data-live-main-dot="7"', false)
            ->assertSee('yg-club-logo-pill.png')->assertSee('data-live-qty-input');
    }

    public function test_tv_uses_schedule_and_catalogue(): void
    {
        $show = $this->get('/tv-live')->assertOk()->assertSee('data-tv-calendar')
            ->assertSee('data-tv-sort')->assertSee('data-tv-preview="800362"', false);
        if (! TvLiveShow::schedule()['is_live']) {
            $show->assertSee('Show replay')->assertDontSee('> On air</span>', false);
        }
        $this->assertSame('live', Products::find('800362')['status']);
    }
}
