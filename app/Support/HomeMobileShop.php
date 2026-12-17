<?php

namespace App\Support;

/**
 * Shopify-style home page, phone to desktop (the default at /). The previous home page is at /home-old.
 * View: resources/views/demo/partials/home-mobile-shop.blade.php · Styles: public/css/home-mobile-shop.css
 */
class HomeMobileShop
{
    private const YG = 'https://www.yougarden.com';

    /** Hero only: sku => [name, price, RRP, image code, path, variant]. The tabs' products are in HomeProducts. */
    private const PRODUCTS = [
        '530199' => ['Patio standard roses, set of four', 29.96, 79.96, '530199', '/item-p-530199/premium-patio-standard-roses-collection', '4 x bare roots'],
    ];

    /** @return array<string, array<int, mixed>> */
    private static function products(): array
    {
        static $all;

        return $all ??= array_replace(self::PRODUCTS, ...array_values(HomeProducts::TABS));
    }

    /** @return array<string, mixed> */
    public static function viewData(): array
    {
        $pick = fn (array $skus): array => array_map(fn (int|string $sku): array => self::product((string) $sku), $skus);
        $cat = fn (string $label, string $path, string $image): array => ['label' => $label, 'url' => self::YG.$path, 'image' => 'images/home-preview/'.$image];

        return ['mobile_shop' => [
            // Hero: the first is open, the others are tiles. Desktop: hover opens a tile. All in stock on yougarden.com, 17 Dec 2026.
            // qty = how many plants are in the set; the banner works out the price of each
            // wide = ready-made banner artwork (curve and Save badge included); photos = two product photos, curve and badge added in CSS
            'offers' => [
                ['id' => 'roses', 'title' => 'Four patio roses', 'line' => 'Red, yellow, pink and white.', 'qty' => 4, 'short' => 'Patio roses, set of 4', 'cta' => 'Shop patio roses', 'alt' => 'Four standard roses in terracotta pots', 'wide' => asset('images/home-preview/mobile-shop/hero-patio-roses-wide.webp'), 'tile' => self::image('530199_1'), 'product' => self::product('530199')],
                ['id' => 'holly', 'title' => 'Pair of holly trees', 'line' => 'Dress your door for Christmas.', 'qty' => 2, 'short' => 'Pair of holly trees', 'cta' => 'Shop holly trees', 'alt' => 'Front door with a wreath and two standard holly trees', 'wide' => asset('images/home-preview/mobile-shop/hero-holly-door-wide.webp'), 'tile' => self::image('511603'), 'product' => self::product('511603')],
                ['id' => 'cactus', 'title' => 'Christmas cactus', 'line' => 'A gift that comes back every year.', 'short' => 'Christmas cactus', 'cta' => 'Shop cactus', 'alt' => "Christmas cactus 'Quartet' in a pot", 'photos' => [self::image('800362'), self::image('800362_5')], 'tile' => self::image('800362'), 'product' => self::product('800362')],
            ],
            // Most viewed first (GA4, 10-16 Dec 2026). Phones show the first four until View all is tapped
            'cats' => [
                $cat('Perennials', '/garden-plants/perennial-plants-and-flowers', 'live/79-3.jpg'),
                $cat('Fruit trees', '/grow-your-own-fruit-and-veg/fruit-trees', 'cats/plum-trees.jpg'),
                $cat('Bulbs', '/garden-plants/garden-bulbs', 'cats/bulbs.jpg'),
                $cat('Roses', '/garden-plants/roses', 'live/80-1.jpg'),
                $cat('Houseplants', '/houseplants', 'cats/houseplants.jpg'),
                $cat('Pots', '/outdoor-living/pots-and-planters', 'live/80-4.jpg'),
                $cat('Fruit & veg', '/grow-your-own-fruit-and-veg', 'cats/fruit-veg.jpg'),
                $cat('Shrubs', '/trees-and-shrubs/garden-shrubs', 'cats/shrubs.jpg'),
                $cat('Plant feeds', '/outdoor-living/feeds-and-fertilisers', 'cats/feeds-fertilisers.jpg'),
                $cat('Climbers', '/garden-plants/climbing-plants', 'cats/climbing.jpg'),
                $cat('Seed potatoes', '/grow-your-own-fruit-and-veg/seed-potatoes', 'cats/seed-potatoes.jpg'),
                $cat('Acers', '/trees-and-shrubs/garden-trees/japanese-acer-trees', 'live/80-2.jpg'),
            ],
            // The four most viewed categories in GA4 (Sale 22,542 views, Christmas 12,683, New 12,031, Perennials 8,496), plus top picks. Christmas leads in December.
            'tabs' => [
                ['id' => 'christmas', 'label' => 'Christmas', 'more' => 'View all Christmas', 'url' => route('demo.christmas'), 'products' => $pick(array_keys(HomeProducts::TABS['christmas']))],
                ['id' => 'sale', 'label' => 'Sale', 'more' => 'View the whole sale', 'url' => route('demo.sale'), 'products' => $pick(array_keys(HomeProducts::TABS['sale']))],
                ['id' => 'new', 'label' => 'New', 'more' => 'View all new plants', 'url' => route('demo.new'), 'products' => $pick(array_keys(HomeProducts::TABS['new']))],
                ['id' => 'perennials', 'label' => 'Perennials', 'more' => 'View all perennials', 'url' => self::YG.'/garden-plants/perennial-plants-and-flowers', 'products' => $pick(array_keys(HomeProducts::TABS['perennials']))],
                ['id' => 'picks', 'label' => 'Top picks', 'more' => 'View all top picks', 'url' => self::YG.'/garden-plants/popular-garden-plants', 'products' => $pick(array_keys(HomeProducts::TABS['picks']))],
            ],
        ]];
    }

    /** @return array<string, mixed> */
    private static function product(string $sku): array
    {
        [$name, $price, $was, $image, $path] = self::products()[$sku];

        return [
            'sku' => $sku,
            'name' => $name,
            'price' => $price,
            'was' => $was,
            'off' => $was ? (int) floor((1 - $price / $was) * 100) : null,
            'club' => round($price * 0.85, 2),
            'image' => self::image($image),
            'url' => $path ? self::YG.$path : route('demo.christmas'),
        ];
    }

    private static function image(string $image): string
    {
        return str_starts_with($image, 'images/') ? asset($image) : "https://s3.amazonaws.com/YouGarden/Web/500x500/{$image}.jpg";
    }

    /**
     * Basket entries for products not already in the demo catalogue (merged last in DemoCart::catalogue(), so existing entries win).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function catalogueEntries(): array
    {
        $entries = [];
        foreach (self::products() as $sku => [$name, $price, $was, $image, , $variant]) {
            $sku = (string) $sku;
            $club = round($price * 0.85, 2);
            $entries[$sku] = [
                'sku' => $sku,
                'name' => $name,
                'variant' => $variant,
                'image' => self::image($image),
                'price' => $price,
                'was_price' => $was,
                'club_price' => $club,
                'club_saving_per_unit' => round($price - $club, 2),
            ];
        }

        return $entries;
    }
}
