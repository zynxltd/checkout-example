<?php

namespace Tests\Feature;

use App\Cms\Listings;
use Tests\TestCase;

class GardenPlantsPageTest extends TestCase
{
    public function test_every_type_links_to_its_category_and_the_products_are_below(): void
    {
        $page = Listings::gardenPlants();
        $response = $this->get(route('demo.listing.garden-plants'))->assertOk()->assertSee('data-cl-refine="type"', false)->assertSee($page['faqs'][0]['question']);

        foreach ($page['cats'] as $tile) {
            $response->assertSee('class="cl-cat" href="'.$tile['url'].'"', false);
        }
        $this->assertSame(count($page['products']), substr_count($response->getContent(), 'class="cl-card__link"'));
    }

    public function test_a_plant_shows_once_and_every_type_filter_finds_something(): void
    {
        $page = Listings::gardenPlants();
        $names = array_map(static fn (array $p): string => (string) preg_replace('~[^a-z0-9]+~', ' ', strtolower($p['name'])), $page['products']);
        $this->assertSame($names, array_unique($names));

        $found = array_merge(...array_map(static fn (array $p): array => $p['attrs']['type'], $page['products']));
        $this->assertNotEmpty($page['refine'][0]['options']);
        foreach (array_keys($page['refine'][0]['options']) as $type) {
            $this->assertContains($type, $found);
        }
    }
}
