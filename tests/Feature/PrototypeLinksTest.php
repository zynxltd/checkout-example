<?php

namespace Tests\Feature;

use App\Support\PrototypeLinks;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PrototypeLinksTest extends TestCase
{
    /** @return array<string, array{string}> */
    public static function pages(): array
    {
        $pages = ['/', '/home-old', '/home-new', '/sale', '/new', '/christmas', '/pdp', '/garden-plants', '/shop-by-price?max=20', '/perennial-plants-and-flowers', '/tv-live'];

        return array_combine($pages, array_map(static fn (string $p): array => [$p], $pages));
    }

    #[DataProvider('pages')]
    public function test_product_and_category_links_stay_in_the_prototype(string $page): void
    {
        $html = str_replace('\\/', '/', $this->get($page)->assertOk()->getContent());

        preg_match_all('~<a\b[^>]*\shref="([^"]*)"~', $html, $links);
        $this->assertNotEmpty($links[1]);
        foreach ($links[1] as $href) {
            $this->assertNotNull(\App\Cms\Links::internal(html_entity_decode($href)), $href.' leaves the site');
        }
    }

    public function test_links_go_to_the_matching_page(): void
    {
        $this->assertSame(url('/products/511603/pair-of-holly-trees-with-pinecone-planters'), PrototypeLinks::forPath('/item-p-511603/standard-holly-trees-with-premium-pinecone-planters'));
        $this->assertSame(route('demo.club'), PrototypeLinks::forPath('/item-p-820001/yg-discount-club-annual-membership'));
        $this->assertSame(route('demo.listing.perennials'), PrototypeLinks::forPath('/garden-plants/perennial-plants-and-flowers'));
        $this->assertSame(route('demo.blog.post', 'gardening-jobs-for-december'), PrototypeLinks::forPath('/blog/gardening-jobs-for-december-3/'));
        $this->assertSame(route('demo.category', 'garden-plants/roses'), PrototypeLinks::forPath('/garden-plants/roses'));
        $this->assertSame(route('demo.page', 'privacy-policy'), PrototypeLinks::forPath('/privacy-policy.htm'));
    }
}
