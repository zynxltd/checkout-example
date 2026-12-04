<?php

namespace App\Support;

use App\Services\TvLiveShow;

/**
 * Homepage (v2) content — offers, top picks and sale lines as listed on yougarden.com on 4 Dec 2026
 * (product codes, names, prices and % off copied from the live homepage; photos from the live S3 bucket).
 */
class HomeV2
{
    private const YG = 'https://www.yougarden.com';

    /** Hero offers (live homepage carousel, prices from each product page). */
    private const HERO = [
        ['sku' => '170020', 'name' => 'Potted Norway Spruce Christmas Tree', 'variant' => '1 x 80-100cm potted tree', 'price' => 34.99, 'rrp' => 39.99, 'url' => '/item-p-170020/potted-norway-spruce-christmas-tree', 'photo' => 'images/home-v2/christmas-tree.webp', 'line' => 'The Christmas centrepiece you\'ll be happy to bring back every year', 'kicker' => 'The Christmas Shop', 'theme' => 'red'],
        ['sku' => '511603', 'name' => "Standard Holly Trees with 'Pinecone' Planters", 'variant' => '2 x 65-90cm standards with 2 x 34cm pots', 'price' => 54.96, 'rrp' => 99.96, 'url' => '/item-p-511603/standard-holly-trees-with-premium-pinecone-planters', 'photo' => 'images/home-v2/holly-door.webp', 'line' => 'Welcome your Christmas guests in style with this exquisite pair', 'kicker' => '2 x trees with planters', 'theme' => 'green'],
        ['sku' => '530199', 'name' => 'Premium Patio Standard Roses Collection', 'variant' => '4 x bare roots', 'price' => 29.96, 'rrp' => 79.96, 'url' => '/item-p-530199/premium-patio-standard-roses-collection', 'photo' => 'images/home-v2/patio-roses.webp', 'line' => 'Four premium roses for summer-long displays, year after year', 'kicker' => '4 x standard bare roots', 'theme' => 'cream'],
    ];

    /** "Top Picks — most popular" rail. off = % off shown on live. img = S3 code when it differs from the SKU. */
    private const TOP_PICKS = [
        ['sku' => '300165', 'name' => "Duo Fruit Tree - Peach 'Redhaven' & Apricot 'Early Orange'", 'price' => 24.99, 'off' => 29, 'url' => '/item-p-300165/duo-fruit-tree--peach-redhaven-and-apricot-early-orange'],
        ['sku' => 'PA021', 'name' => "Allium 'Purple Sensation'", 'price' => 4.99, 'off' => 0, 'url' => '/item-s-pa021/allium-purple-sensation'],
        ['sku' => '550372', 'name' => 'Winter Clematis Collection', 'price' => 19.97, 'off' => 33, 'url' => '/item-p-550372/winter-clematis-collection'],
        ['sku' => '800362', 'name' => "Christmas Cactus 'Quartet'", 'price' => 14.99, 'off' => 25, 'url' => '/item-p-800362/christmas-cactus-quartet'],
        ['sku' => 'PA680020', 'name' => 'Sicilian Lemon 4-Season Trees', 'price' => 24.99, 'off' => 0, 'url' => '/item-s-pa680020/sicilian-lemon-4-season-trees'],
        ['sku' => '530211', 'name' => "The 'Best Ever' Hybrid Tea Rose Bush Collection", 'price' => 19.95, 'off' => 60, 'url' => '/item-p-530211/the-best-ever-hybrid-tea-rose-bush-collection'],
        ['sku' => '561464', 'img' => 'PA561464', 'name' => "Hellebore 'Christmas Carol'", 'price' => 14.99, 'off' => 0, 'url' => '/item-s-pa561464/hellebore-christmas-carol'],
        ['sku' => '630121', 'name' => 'Red Amaryllis Bulb', 'price' => 11.99, 'off' => 20, 'url' => '/item-p-630121/red-amaryllis-bulb'],
        ['sku' => '300063', 'name' => "Duo Fruit Tree - Apple 'Bramley' & 'Braeburn'", 'price' => 24.99, 'off' => 29, 'url' => '/item-p-300063/duo-fruit-tree--apple-bramley-and-braeburn'],
        ['sku' => '561309', 'name' => "Hellebore 'Double Ellen' Collection", 'price' => 34.94, 'off' => 42, 'url' => '/item-p-561309/hellebore-double-ellen-collection'],
        ['sku' => 'PA068', 'name' => 'Cherry Stella Tree', 'price' => 14.99, 'off' => 0, 'url' => '/item-s-pa068/cherry-stella-tree'],
        ['sku' => 'PA185', 'name' => "Imperata 'Red Baron' - Blood Grass", 'price' => 4.99, 'off' => 0, 'url' => '/item-s-pa185/imperata-red-baron--blood-grass'],
    ];

    /** Bulb sale rail (live homepage "SALE" carousel). */
    private const SALE = [
        ['sku' => '630126', 'name' => 'Complete Allium Collection', 'price' => 8.99, 'off' => 55, 'url' => '/item-p-630126/complete-allium-collection'],
        ['sku' => '600155', 'name' => "Chionodoxa luciliae 'Glory of the Snow'", 'price' => 3.49, 'off' => 65, 'url' => '/item-p-600155/chionodoxa-lucilaea-glory-of-the-snow'],
        ['sku' => '630187', 'name' => 'Tulip & Muscari Drop In Bulb Kit', 'price' => 9.99, 'off' => 33, 'url' => '/item-p-630187/tulip-and-muscari-drop-in-bulb-kit'],
        ['sku' => '600582', 'name' => 'Collared Daffodil Mix', 'price' => 5.49, 'off' => 45, 'url' => '/item-p-600582/collared-daffodil-mix'],
        ['sku' => '630029', 'name' => 'Miniature Daffodils', 'price' => 9.99, 'off' => 50, 'url' => '/item-p-630029/miniature-daffodils'],
        ['sku' => '600552', 'name' => "Allium 'Pink Jewel'", 'price' => 5.49, 'off' => 45, 'url' => '/item-p-600552/allium-pink-jewel'],
        ['sku' => '600567', 'name' => "Iris 'Harmony'", 'price' => 5.99, 'off' => 40, 'url' => '/item-p-600567/iris-harmony'],
        ['sku' => '630125', 'name' => "Dwarf Gladiolus nanus 'Lipstick' Mix", 'price' => 5.99, 'off' => 40, 'url' => '/item-p-630125/dwarf-gladiolus-nanus-lipstick-mix'],
    ];

    public static function s3(string $code): string
    {
        return 'https://s3.amazonaws.com/YouGarden/Web/500x500/'.$code.'.jpg';
    }

    /** @return list<array<string, mixed>> */
    public static function hero(): array
    {
        return array_map(static fn (array $p): array => $p + [
            'image' => self::s3($p['sku']),
            'href' => self::YG.$p['url'],
            'save' => round($p['rrp'] - $p['price'], 2),
        ], self::HERO);
    }

    /** @return list<array<string, mixed>> */
    public static function topPicks(): array
    {
        return array_map([self::class, 'card'], self::TOP_PICKS);
    }

    /** @return list<array<string, mixed>> */
    public static function sale(): array
    {
        return array_map([self::class, 'card'], self::SALE);
    }

    /** @param  array<string, mixed>  $p */
    private static function card(array $p): array
    {
        return [
            'sku' => $p['sku'],
            'name' => $p['name'],
            'image' => self::s3($p['img'] ?? $p['sku']),
            'href' => self::YG.$p['url'],
            'price' => (float) $p['price'],
            'club_price' => round($p['price'] * 0.85, 2),
            'off' => (int) $p['off'],
            'rating' => ProductRatings::forUrl($p['url']),
        ];
    }

    /** Shop-by-category circles, in the order of the live homepage tiles. */
    public static function categories(): array
    {
        $c = 'images/home-preview/cats/';

        return [
            ['label' => 'Christmas', 'url' => route('demo.christmas'), 'image' => $c.'gifts.jpg', 'tone' => 'xmas'],
            ['label' => 'Sale', 'url' => route('demo.sale'), 'image' => null, 'tone' => 'sale'],
            ['label' => 'New in', 'url' => route('demo.new'), 'image' => $c.'new.jpg', 'tone' => 'new'],
            ['label' => 'Roses', 'url' => self::YG.'/garden-plants/roses', 'image' => $c.'roses.jpg'],
            ['label' => 'Spring bulbs', 'url' => self::YG.'/garden-plants/garden-bulbs/spring-flowering-bulbs', 'image' => $c.'bulbs.jpg'],
            ['label' => 'Fruit trees', 'url' => self::YG.'/grow-your-own-fruit-and-veg/fruit-trees', 'image' => $c.'fruit-trees.jpg'],
            ['label' => 'Perennials', 'url' => route('demo.listing.perennials'), 'image' => $c.'perennials.jpg'],
            ['label' => 'Shrubs', 'url' => self::YG.'/trees-and-shrubs/garden-shrubs', 'image' => $c.'mediterranean.jpg'],
            ['label' => 'Houseplants', 'url' => self::YG.'/houseplants', 'image' => $c.'houseplants.jpg'],
            ['label' => 'Acers', 'url' => self::YG.'/trees-and-shrubs/garden-trees/japanese-acer-trees', 'image' => $c.'acers.jpg'],
            ['label' => 'Pots & planters', 'url' => self::YG.'/outdoor-living/pots-and-planters', 'image' => $c.'pots-planters.jpg'],
            ['label' => 'Compost & feeds', 'url' => self::YG.'/outdoor-living/feeds-and-fertilisers', 'image' => $c.'feeds.jpg'],
        ];
    }

    /** Next YouGarden TV show for the TV tile. */
    public static function nextShow(): ?array
    {
        return TvLiveShow::upcoming()[0] ?? null;
    }

    /**
     * Basket entries for homepage products not already in the demo catalogue (merged in DemoCart::catalogue()).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function catalogueEntries(): array
    {
        $entries = [];
        foreach (array_merge(self::HERO, self::TOP_PICKS, self::SALE) as $p) {
            if (isset($entries[$p['sku']])) {
                continue;
            }
            $price = (float) $p['price'];
            $club = round($price * 0.85, 2);
            $entries[$p['sku']] = [
                'sku' => $p['sku'],
                'name' => $p['name'],
                'variant' => $p['variant'] ?? '',
                'image' => self::s3($p['img'] ?? $p['sku']),
                'price' => $price,
                'was_price' => isset($p['rrp']) ? (float) $p['rrp'] : null,
                'club_price' => $club,
                'club_saving_per_unit' => round($price - $club, 2),
            ];
        }

        return $entries;
    }
}
