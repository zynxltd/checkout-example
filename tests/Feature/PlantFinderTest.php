<?php

namespace Tests\Feature;

use App\Support\PlantCatalogue;
use Tests\TestCase;

class PlantFinderTest extends TestCase
{
    public function test_finder_renders_calendar_and_real_product_links(): void
    {
        $this->get('/plant-finder')->assertOk()->assertSee('data-finder-form', false)
            ->assertSee('Flowering time')->assertSee('Wildlife Friendly')->assertSee('/products/', false);
    }

    public function test_finder_cards_and_pagination_are_compact(): void
    {
        $response = $this->get('/plant-finder?page=2');
        $shrubs = $this->get('/shop/trees-and-shrubs/garden-shrubs')->assertOk();
        foreach ([$shrubs, $response] as $listing) {
            $listing->assertSee('css/campaign-landing.css')->assertSee('css/yg-shop-pages.css')
                ->assertSeeInOrder(['cl-card__media', 'cl-card__title', 'cl-card__rating', 'cl-card__price', 'cl-card__cta', 'data-wish='], false);
        }
        $response->assertOk()->assertSee('data-filter-open', false)
            ->assertSee('data-filter-drawer', false)
            ->assertDontSee('class="cl-roundel', false)->assertDontSee('class="cl-flag', false)
            ->assertSeeInOrder(['Previous page', 'Page 2 of', 'Next page'], false)
            ->assertDontSee('Go to page', false);

        preg_match_all('/<span class="cl-card__body">(.*?)<span class="cl-card__price">/s', $response->getContent(), $cards);
        $this->assertCount(12, $cards[1]);
        $this->assertStringContainsString('feefo-rating-stars', implode('', $cards[1]));
    }

    public function test_combined_filters_sort_and_partial_response_agree(): void
    {
        $expected = PlantCatalogue::all()->filter(fn ($plant) =>
            in_array('jun', $plant->flowering_times) && in_array('pots', $plant->features)
            && in_array('hardy', $plant->features) && in_array('bulb', $plant->categories)
        )->sort(fn ($a, $b) => $a->price <=> $b->price ?: strnatcasecmp($a->name, $b->name));
        $this->assertNotEmpty($expected);
        $url = '/plant-finder?category=bulb&flowering_time=jun&features[]=hardy&features[]=pots&sort=price_asc';
        $this->getJson($url, ['X-Finder-Partial' => '1'])->assertOk()->assertJsonPath('total', $expected->count())
            ->assertJsonStructure(['results', 'chips', 'drawerFooter']);
        $this->get($url)->assertOk()->assertSee('Flowers in June')
            ->assertSeeInOrder($expected->take(12)->map(fn ($plant) => $plant->shop_url)->values()->all(), false);
    }

    public function test_filters_are_validated_and_pagination_preserves_sort(): void
    {
        $this->get('/plant-finder?fruiting_time=invalid')->assertRedirect()->assertSessionHasErrors('fruiting_time');
        $this->get('/plant-finder?sort=price_desc&page=2')->assertOk()->assertSee('sort=price_desc')
            ->assertSee('Previous page')->assertSee('/products/', false);
    }

    public function test_empty_results_offer_a_reset_and_chip_removal_keeps_other_filters(): void
    {
        $result = $this->getJson('/plant-finder?features[]=edible&features[]=hardy&features[]=frost&category=bulb&fruiting_time=jan', ['X-Finder-Partial' => '1']);
        $result->assertOk()->assertJsonPath('total', 0);
        $this->assertStringContainsString('Clear all filters', $result->json('results'));
        $this->assertStringContainsString('Fruits in January', $result->json('chips'));
        $this->assertStringContainsString('category=bulb', $result->json('chips'));
    }
}
