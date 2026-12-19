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

        preg_match_all('~https?://(?:www\.)?yougarden\.com(/[^"\'<>\s\\\\&]*)~', $html, $live);
        foreach ($live[1] as $path) {
            $this->assertMatchesRegularExpression('~^/(blog|contact-us)\b|\.htm~', $path);
        }
    }

    public function test_links_go_to_the_matching_page(): void
    {
        $this->assertSame(route('demo.pdp'), PrototypeLinks::forPath('/item-p-511603/standard-holly-trees-with-premium-pinecone-planters'));
        $this->assertSame(route('demo.club'), PrototypeLinks::forPath('/item-p-820001/yg-discount-club-annual-membership'));
        $this->assertSame(route('demo.listing.perennials'), PrototypeLinks::forPath('/garden-plants/perennial-plants-and-flowers'));
        $this->assertNull(PrototypeLinks::forPath('/blog/gardening-jobs-for-december-3/'));
    }
}
