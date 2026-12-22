<?php

namespace Tests\Feature;

use App\Cms\Categories;
use App\Support\PhotoMenuV2;
use Tests\TestCase;

class PhotoMenuV2Test extends TestCase
{
    public function test_version_2_shows_unless_version_1_is_asked_for(): void
    {
        $this->get('/garden-plants')->assertOk()->assertSee('pm--v2', false)->assertSee('Shop all bedding');
        $this->get('/garden-plants?menu=v1')->assertOk()->assertDontSee('pm--v2', false);
        $this->withUnencryptedCookie('yg_menu', 'v1')->get('/garden-plants')->assertOk()->assertDontSee('pm--v2', false);
        $this->withUnencryptedCookie('yg_menu', 'v1')->get('/garden-plants?menu=v2')->assertOk()->assertSee('pm--v2', false);
    }

    public function test_every_link_goes_to_a_real_page_and_every_menu_is_complete(): void
    {
        foreach (PhotoMenuV2::defaults()['items'] as $item) {
            $this->assertCount(5, $item['photos'], $item['label']);
            $this->assertNotSame('', $item['offer']['title'], $item['label'].' has no offer');
            $urls = [$item['url'], $item['offer']['url'], ...array_column($item['photos'], 'url')];
            foreach ($item['columns'] as $column) {
                foreach ($column['groups'] as $group) {
                    array_push($urls, ...array_filter([$group['url']]), ...array_column($group['links'], 'url'));
                }
            }
            foreach (array_unique($urls) as $url) {
                if (str_starts_with($url, '/shop/')) {
                    $this->assertNotNull(Categories::find(substr($url, 6)), $url);
                } else {
                    $this->get($url)->assertOk();
                }
            }
        }
    }
}
