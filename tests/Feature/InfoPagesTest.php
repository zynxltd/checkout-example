<?php

namespace Tests\Feature;

use App\Cms\Links;
use App\Cms\Pages;
use App\Cms\Products;
use App\Services\DemoCart;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InfoPagesTest extends TestCase
{
    public function test_every_page_and_post_opens_and_its_links_stay_here(): void
    {
        foreach (Pages::all() as $page) {
            $html = str_replace('\\/', '/', $this->get(Pages::url($page))->assertOk()->assertSee('cp-hero', false)->getContent());
            $main = substr($html, (int) strpos($html, '<main'), (int) strpos($html, '</main>') - (int) strpos($html, '<main'));
            $this->assertStringNotContainsString('To do:', $main);
            preg_match_all('~<a\b[^>]*\shref="([^"]*)"~', $main, $links);
            foreach ($links[1] as $href) {
                $this->assertNotNull(Links::internal(html_entity_decode($href)), $page['slug'].': '.$href);
            }
        }
        $this->get('/blog')->assertOk()->assertSee('data-blog-topic="plant-care"', false);
        $this->get('/pages/customer-services')->assertSee('Where is my order?')->assertSee('0333 210 0099');
    }

    public function test_search_box_shows_what_luigis_box_finds_here(): void
    {
        $hit = static fn (string $type, string $url, string $title): array => ['type' => $type, 'url' => $url, 'attributes' => ['title' => $title]];
        Http::fake(['live.luigisbox.com/*' => Http::response(['hits' => [
            $hit('item', '999999', 'Not sold here'), $hit('item', '540376', "<em>Rose</em> 'Art Deco'"),
            $hit('category', '/garden-plants/roses', '<em>Roses</em>'), $hit('category', '/no-such-category', 'Nothing'), $hit('query', 'roses', '<em>Roses</em>'),
        ]])]);
        $found = $this->getJson('/search/suggest?q=art+deco+roses')->assertOk()->json();
        $this->assertSame(Products::url(Products::find('540376')), $found['products'][0]['url']);
        $this->assertSame(['Roses'], array_column($found['categories'], 'label'));
        $this->assertSame(['Roses'], array_column($found['queries'], 'label'));
        $this->assertStringNotContainsString('Not sold here', json_encode($found));
    }

    public function test_gift_vouchers_go_in_the_basket_and_the_site_code_works(): void
    {
        $this->get('/pages/egift-vouchers')->assertSee('data-cp-add="220008"', false);
        $this->postJson('/cart/add', ['sku' => '220003', 'qty' => 1])->assertOk();
        $this->assertContains('220003', array_column(session('demo_cart_items'), 'sku'));
        $this->assertTrue(DemoCart::isValidOfferCode('ygsw12'));
        $this->assertSame(12.0, DemoCart::offerCodeDiscount('YGSW12', 100));
    }
}
