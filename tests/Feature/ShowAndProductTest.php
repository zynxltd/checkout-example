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
        $this->assertCount(9, $page['features']);
        $this->assertSame(['planting', 'flowering'], array_column($page['plant_calendar']['seasons'], 'id'));
        $this->get(Products::url($plant))->assertOk()->assertSee('data-live-main-dot="7"', false)
            ->assertSee('yg-club-logo-pill.png')->assertSee('data-live-qty-input');
    }

    public function test_product_pages_carry_the_live_badge_preorder_size_guide_and_packs(): void
    {
        $this->get(Products::url(Products::find('630403')))->assertOk()->assertSee('Go On, Dress Up Your Pots!')->assertSee('Frills upon frills!')
            ->assertSee('Overlays/Product_Page_Overlay/NEW.png')->assertSee('Late January 2027')->assertSee('size-guide-dialog', false)->assertDontSee('api.feefo.com', false);
        $this->get(Products::url(Products::find('160718')))->assertOk()->assertDontSee('size-guide-dialog', false);
        $this->get(Products::url(Products::find('PA255')))->assertOk()->assertSee('id="size-guide-dialog"', false)
            ->assertSee('option-row-ST400620', false)->assertDontSee('Out of stock</button>', false)->assertSee('05/03/2027')
            ->assertSee('class="feefo-product-stars-widget" data-parent-product-sku="PA255"', false)->assertSee('class="feefo-review-widget-product" data-parent-product-sku="PA255"', false)
            ->assertSee('api.feefo.com/api/javascript/you-garden', false);
    }

    public function test_products_sold_out_on_the_live_site_cannot_be_bought(): void
    {
        $plant = Products::find('160452');
        $this->assertFalse(Products::inStock($plant));
        $this->get(Products::url($plant))->assertOk()->assertSee('Out of stock</button>', false);
    }

    public function test_the_club_price_opens_the_club_popup(): void
    {
        $this->get(Products::url(Products::find('PA255')))->assertOk()->assertSee('id="club-popup"', false)->assertSee('Add membership to basket')
            ->assertSee('Just £10')->assertSee('renewed automatically');
    }

    public function test_tv_uses_schedule_and_catalogue(): void
    {
        $show = $this->get('/tv-live')->assertOk()->assertSee('data-tv-calendar')
            ->assertSee('data-tv-sort')->assertSee('data-sku="540376"', false)->assertSee('View details')->assertDontSee('How YouGarden TV works')
            ->assertSee('youtube.com/embed/', false)->assertSee('Watch our Live Shows every Thursday');
        $this->assertSame(32, substr_count($show->getContent(), 'data-tv-card'));
        $this->get(Products::url(Products::find('540376')))->assertOk()->assertSee('Art Deco');
        if (! TvLiveShow::schedule()['is_live']) {
            $show->assertSee('Watch the latest show')->assertDontSee('On air now');
        }
        $this->assertSame('live', Products::find('800362')['status']);
    }
}
