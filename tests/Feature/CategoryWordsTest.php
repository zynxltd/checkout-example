<?php

namespace Tests\Feature;

use App\Cms\Categories;
use Tests\TestCase;

class CategoryWordsTest extends TestCase
{
    public function test_category_pages_carry_the_live_words(): void
    {
        $this->get('/shop/trees-and-shrubs')->assertOk()->assertSee('Discover the Perfect Trees and Shrubs for Your Garden')->assertSee('More about Trees and Shrubs')
            ->assertSee('href="/shop/trees-and-shrubs/garden-trees/japanese-acer-trees"', false)->assertSee('<title>Shrubs &amp; Trees for Sale', false);
        foreach (['/garden-plants', '/perennial-plants-and-flowers', '/christmas', '/new'] as $url) {
            $this->get($url)->assertOk()->assertSee('class="cl-about"', false);
        }
        foreach (array_keys(Categories::all()) as $path) {
            $this->assertNotEmpty(Categories::live($path)['more'] ?? '', $path);
        }
    }
}
