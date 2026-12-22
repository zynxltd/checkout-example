<?php

namespace App\Http\Controllers;

use App\Cms\Categories;
use App\Cms\Documents;
use App\Cms\Listings;
use App\Cms\Pages;
use App\Cms\Products;
use App\Services\DemoArgosNav;
use App\Services\DemoCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoController extends Controller
{
    public function basket(): View
    {
        DemoCart::seed();

        return view('demo.basket', [
            'cart' => DemoCart::state(),
        ]);
    }

    public function standardDelivery(): View
    {
        return self::info(self::cmsPage('standard-delivery'));
    }

    public function lifetimeGuarantee(): View
    {
        return self::info(self::cmsPage('lifetime-guarantee'));
    }

    /** @return array<string, mixed> */
    private static function siteFeefo(): array
    {
        $product = DemoCart::pdpProduct();

        return [
            'rating' => 4.3,
            'max_rating' => 5,
            'review_count' => 12465,
            'reviews' => $product['feefo']['reviews'],
        ];
    }

    /** Default home page: Shopify-style layout, phone to desktop. The previous one is homeArgos (/home-old). */
    public function homeShopify(): View
    {
        return $this->homeArgos()->with(\App\Support\HomeMobileShop::viewData());
    }

    public function homeArgos(): View
    {
        DemoCart::seed();

        $yg = 'https://www.yougarden.com';

        return view('demo.home-argos', [
            'cart' => DemoCart::state(),
            'feefo' => self::siteFeefo(),
            'shop_menu' => DemoArgosNav::shopMenu($yg),
            'trending_links' => DemoArgosNav::trendingLinks($yg),
            'categories' => [
                [
                    'label' => 'New arrivals',
                    'url' => route('demo.new'),
                    'image' => 'images/home-preview/cats/new.jpg',
                ],
                [
                    'label' => 'Christmas',
                    'url' => route('demo.christmas'),
                    'image' => 'images/home-preview/cats/gifts.jpg',
                ],
                [
                    'label' => 'Top deals',
                    'url' => route('demo.sale'),
                    'sale' => true,
                ],
                [
                    'label' => 'Garden plants',
                    'url' => route('demo.listing.garden-plants'),
                    'image' => 'images/home-preview/cats/garden-plants.jpg',
                ],
                [
                    'label' => 'Roses',
                    'url' => 'https://www.yougarden.com/garden-plants/roses',
                    'image' => 'images/home-preview/cats/roses.jpg',
                ],
                [
                    'label' => 'Trees & shrubs',
                    'url' => 'https://www.yougarden.com/trees-and-shrubs',
                    'image' => 'images/home-preview/cats/trees.jpg',
                ],
                [
                    'label' => 'Mediterranean',
                    'url' => 'https://www.yougarden.com/trees-and-shrubs/mediterranean-plants-for-uk-gardens',
                    'image' => 'images/home-preview/cats/mediterranean.jpg',
                ],
                [
                    'label' => 'Fruits & veg',
                    'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg',
                    'image' => 'images/home-preview/cats/fruit-veg.jpg',
                ],
                [
                    'label' => 'Houseplants',
                    'url' => 'https://www.yougarden.com/houseplants',
                    'image' => 'images/home-preview/cats/houseplants.jpg',
                ],
                [
                    'label' => 'Outdoor living',
                    'url' => 'https://www.yougarden.com/outdoor-living',
                    'image' => 'images/home-preview/cats/outdoor.jpg',
                ],
                [
                    'label' => 'Fruit trees',
                    'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg/fruit-trees',
                    'image' => 'images/home-preview/cats/fruit-trees.jpg',
                ],
                [
                    'label' => 'Perennials',
                    'url' => route('demo.listing.perennials'),
                    'image' => 'images/home-preview/cats/perennials.jpg',
                ],
                [
                    'label' => 'Climbing plants',
                    'url' => 'https://www.yougarden.com/garden-plants/climbing-plants',
                    'image' => 'images/home-preview/cats/climbing.jpg',
                ],
                [
                    'label' => 'Autumn bedding',
                    'url' => 'https://www.yougarden.com/garden-plants/bedding-plants/autumn-bedding-plants',
                    'image' => 'images/home-preview/cats/autumn-bedding.jpg',
                ],
                [
                    'label' => 'Bulbs',
                    'url' => 'https://www.yougarden.com/garden-plants/garden-bulbs',
                    'image' => 'images/home-preview/cats/bulbs.jpg',
                ],
                [
                    'label' => 'Drought tolerant',
                    'url' => 'https://www.yougarden.com/garden-plants/popular-garden-plants/drought-tolerant-plants',
                    'image' => 'images/home-preview/cats/drought.jpg',
                ],
                [
                    'label' => 'Feeds',
                    'url' => 'https://www.yougarden.com/outdoor-living/feeds-and-fertilisers',
                    'image' => 'images/home-preview/cats/feeds.jpg',
                ],
            ],
            'hero_slides' => [
                [
                    'image' => 'images/home-preview/live/hero-2.jpg',
                    'alt' => 'Orange and Lemon Collection',
                    // Mobile (700px and under): yougarden.com's own 800x600 mobile banner, as on the live homepage
                    'mobile' => [
                        'image' => 'images/home-preview/live/mobile/hero-bulb-clearance.jpg',
                        'alt' => 'Bulb clearance: up to 80% off. Shop now',
                        'url' => 'https://www.yougarden.com/bulb-clearance',
                    ],
                    'url' => 'https://www.yougarden.com/item-p-300326/citrus-orange-and-lemon-tree-collection-with-feed',
                    'cta_theme' => 'forest',
                    'ctas' => [
                        ['label' => 'Shop citrus trees', 'url' => 'https://www.yougarden.com/item-p-300326/citrus-orange-and-lemon-tree-collection-with-feed'],
                        ['label' => 'Shop Mediterranean', 'url' => 'https://www.yougarden.com/trees-and-shrubs/mediterranean-plants-for-uk-gardens'],
                        ['label' => 'Shop fruit trees', 'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg/fruit-trees'],
                        ['label' => 'Shop feeds', 'url' => 'https://www.yougarden.com/outdoor-living/feeds-and-fertilisers'],
                    ],
                ],
                [
                    'image' => 'images/home-preview/live/hero-3.jpg',
                    'alt' => "Wallflower 'Sugar Rush' Mix",
                    'mobile' => [
                        'image' => 'images/home-preview/live/mobile/hero-holly-trees.jpg',
                        'alt' => 'Pair of standard holly trees with planters: save £45. Shop now',
                        'url' => 'https://www.yougarden.com/item-p-511603/standard-holly-trees-with-premium-pinecone-planters',
                    ],
                    'url' => 'https://www.yougarden.com/item-s-pa372/wallflower-sugar-rush-mix?Option=PA372',
                    'cta_theme' => 'stone',
                    'ctas' => [
                        ['label' => 'Shop wallflowers', 'url' => 'https://www.yougarden.com/item-s-pa372/wallflower-sugar-rush-mix?Option=PA372'],
                        ['label' => 'Shop autumn bedding', 'url' => 'https://www.yougarden.com/garden-plants/bedding-plants/autumn-bedding-plants'],
                        ['label' => 'Shop garden plants', 'url' => route('demo.listing.perennials')],
                        ['label' => 'Shop the sale', 'url' => route('demo.sale')],
                    ],
                ],
            ],
            // Previous lifestyle hero kept at images/home-preview/hero-garden-original-backup.jpg
            // Below-the-fold modules mirrored from live yougarden.com homepage
            // First 5 = static layouts; extras power category carousels
            // 21 tiles → Variant 5 circle strip gets 3 slides at 7-up; Variant 1 uses first 12 at 4-up
            'row4' => [
                [
                    'label' => 'Mediterranean Plants',
                    'url' => 'https://www.yougarden.com/trees-and-shrubs/mediterranean-plants-for-uk-gardens',
                    'image' => 'images/home-preview/live/79-1.jpg',
                ],
                [
                    'label' => 'Garden Shrubs',
                    'url' => 'https://www.yougarden.com/trees-and-shrubs/garden-shrubs',
                    'image' => 'images/home-preview/live/79-2.jpg',
                ],
                [
                    'label' => 'Perennials',
                    'url' => 'https://www.yougarden.com/garden-plants/perennial-plants-and-flowers',
                    'image' => 'images/home-preview/live/79-3.jpg',
                ],
                [
                    'label' => 'Drought Tolerant Plants',
                    'url' => 'https://www.yougarden.com/garden-plants/popular-garden-plants/drought-tolerant-plants',
                    'image' => 'images/home-preview/live/79-4.jpg',
                ],
                [
                    'label' => 'Roses',
                    'url' => 'https://www.yougarden.com/garden-plants/roses',
                    'image' => 'images/home-preview/live/80-1.jpg',
                ],
                [
                    'label' => 'Climbing Plants',
                    'url' => 'https://www.yougarden.com/garden-plants/climbing-plants',
                    'image' => 'images/home-preview/live/81-1.jpg',
                ],
                [
                    'label' => 'Fruit & Veg',
                    'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg',
                    'image' => 'images/home-preview/live/81-2.jpg',
                ],
                [
                    'label' => 'Autumn Planting Bulbs',
                    'url' => 'https://www.yougarden.com/garden-plants/garden-bulbs/spring-flowering-bulbs',
                    'image' => 'images/home-preview/live/81-3.jpg',
                ],
                [
                    'label' => 'Feeds & Fertilisers',
                    'url' => 'https://www.yougarden.com/outdoor-living/feeds-and-fertilisers',
                    'image' => 'images/home-preview/live/81-4.jpg',
                ],
                [
                    'label' => 'Houseplants',
                    'url' => 'https://www.yougarden.com/houseplants',
                    'image' => 'images/home-preview/live/80-5.jpg',
                ],
                [
                    'label' => 'Trees & Shrubs',
                    'url' => 'https://www.yougarden.com/trees-and-shrubs',
                    'image' => 'images/home-preview/live/80-2.jpg',
                ],
                [
                    'label' => 'Bedding Plants',
                    'url' => 'https://www.yougarden.com/garden-plants/bedding-plants',
                    'image' => 'images/home-preview/live/80-3.jpg',
                ],
                [
                    'label' => 'Outdoor Living',
                    'url' => 'https://www.yougarden.com/outdoor-living',
                    'image' => 'images/home-preview/cats/outdoor.jpg',
                ],
                [
                    'label' => 'Fruit Trees',
                    'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg/fruit-trees',
                    'image' => 'images/home-preview/cats/fruit-trees.jpg',
                ],
                [
                    'label' => 'Japanese Acers',
                    'url' => 'https://www.yougarden.com/trees-and-shrubs/garden-trees/japanese-acer-trees',
                    'image' => 'images/home-preview/cats/acers.jpg',
                ],
                [
                    'label' => 'Hanging Baskets',
                    'url' => 'https://www.yougarden.com/garden-plants/bedding-plants/pre-planted-hanging-baskets',
                    'image' => 'images/home-preview/cats/hanging-baskets.jpg',
                ],
                [
                    'label' => 'Herbs',
                    'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg/herbs',
                    'image' => 'images/home-preview/cats/herbs.jpg',
                ],
                [
                    'label' => 'Pots & Planters',
                    'url' => 'https://www.yougarden.com/outdoor-living/pots-and-planters',
                    'image' => 'images/home-preview/cats/pots-planters.jpg',
                ],
                [
                    'label' => 'Garden Tools',
                    'url' => 'https://www.yougarden.com/outdoor-living/garden-tools',
                    'image' => 'images/home-preview/cats/garden-tools.jpg',
                ],
                [
                    'label' => 'Bird Care',
                    'url' => 'https://www.yougarden.com/outdoor-living/bird-care',
                    'image' => 'images/home-preview/cats/bird-feeders.jpg',
                ],
                [
                    'label' => 'Gifts',
                    'url' => 'https://www.yougarden.com/gifts',
                    'image' => 'images/home-preview/cats/gifts.jpg',
                ],
            ],
            // Mobile homepage only (Dec 2026 heatmap changes)
            // Mobile only. Top four = most-visited categories straight from the home page on phones (GA4, 19 Nov - 16 Dec 2026)
            'mobile_cats' => [
                ['label' => 'Roses', 'url' => 'https://www.yougarden.com/garden-plants/roses', 'image' => 'images/home-preview/live/80-1.jpg'],
                ['label' => 'Fruit Trees', 'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg/fruit-trees', 'image' => 'images/home-preview/cats/plum-trees.jpg'],
                ['label' => 'Perennials', 'url' => 'https://www.yougarden.com/garden-plants/perennial-plants-and-flowers', 'image' => 'images/home-preview/live/79-3.jpg'],
                ['label' => 'Christmas', 'url' => 'https://www.yougarden.com/outdoor-living/gifts/christmas', 'image' => 'images/home-v2/christmas-tree.webp'],
            ],
            'mobile_more_cats' => [
                ['label' => 'Garden Bulbs', 'url' => 'https://www.yougarden.com/garden-plants/garden-bulbs', 'image' => 'images/home-preview/cats/bulbs.jpg'],
                ['label' => 'Pots & Planters', 'url' => 'https://www.yougarden.com/outdoor-living/pots-and-planters', 'image' => 'images/home-preview/live/80-4.jpg'],
                ['label' => 'Garden Shrubs', 'url' => 'https://www.yougarden.com/trees-and-shrubs/garden-shrubs', 'image' => 'images/home-preview/cats/shrubs.jpg'],
                ['label' => 'Fruit & Veg', 'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg', 'image' => 'images/home-preview/cats/fruit-veg.jpg'],
                ['label' => 'Houseplants', 'url' => 'https://www.yougarden.com/houseplants', 'image' => 'images/home-preview/cats/houseplants.jpg'],
                ['label' => 'Acers', 'url' => 'https://www.yougarden.com/trees-and-shrubs/garden-trees/japanese-acer-trees', 'image' => 'images/home-preview/cats/acers.jpg'],
            ],
            // Christmas delivery bar (mobile), same deadline as the live site; hides itself once the deadline passes
            'show_xmas_bar' => now('Europe/London')->lessThan('2026-12-21 00:00:00'),
            'price_links' => [
                // Photos are real sale items in each band: Coronilla £9.99, Magnolia 'Susan' £19.99
                ['label' => 'Under £10', 'url' => route('demo.sale', ['max' => 10]), 'image' => 'images/home-preview/sale/coronilla-citrina.jpg'],
                ['label' => 'Under £20', 'url' => route('demo.sale', ['max' => 20]), 'image' => 'images/home-preview/sale/magnolia-susan.jpg'],
            ],
            'customer_favourites' => [
                'headline' => 'Customer favourites',
                'headline_url' => 'https://www.yougarden.com/garden-plants/popular-garden-plants',
                // 'sku' + 'photo' = shown on mobile, with the real product photo and a working Add to basket
                'products' => [
                    [
                        'name' => "Pair of Italian Cypress Trees",
                        'sku' => '510471',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510471.jpg',
                        'url' => 'https://www.yougarden.com/item-p-510471/pair-of-italian-cypress-trees',
                        'image' => 'images/home-preview/cats/mediterranean.jpg',
                        'price' => '£39.98',
                        'saving' => 20,
                    ],
                    [
                        'name' => "Canna 'Tropicanna'",
                        'sku' => '560606',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/560606.jpg',
                        'url' => 'https://www.yougarden.com/item-p-560606/canna-tropicanna',
                        'image' => 'images/home-preview/live/79-1.jpg',
                        'price' => '£7.99',
                        'saving' => 38,
                    ],
                    [
                        'name' => "Lilac 'Palibin' Standard",
                        'sku' => 'PA350',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510317.jpg',
                        'url' => 'https://www.yougarden.com/item-p-510317/lilac-palibin-standard',
                        'image' => 'images/home-preview/live/80-1.jpg',
                        'price' => '£24.99',
                        'saving' => 38,
                    ],
                    [
                        'name' => "Japanese Acer 'Taylor'",
                        'sku' => '510524',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510524.jpg',
                        'url' => 'https://www.yougarden.com/item-p-510524/japanese-acer-taylor',
                        'image' => 'images/home-preview/cats/acers.jpg',
                        'price' => '£34.99',
                        'saving' => 13,
                    ],
                    [
                        'name' => "Imperata 'Red Baron' - Blood Grass",
                        'sku' => '403891',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA185.jpg',
                        'url' => 'https://www.yougarden.com/item-p-560017/imperata-red-baron--blood-grass',
                        'image' => 'images/home-preview/live/79-2.jpg',
                        'price' => '£14.97',
                        'saving' => 50,
                    ],
                    [
                        'name' => "Geranium 'Rozanne' - RHS Plant of the Centenary",
                        'sku' => '480120',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/480120.jpg',
                        'url' => 'https://www.yougarden.com/item-p-480120/geranium-rozanne--rhs-plant-of-the-centenary',
                        'image' => 'images/home-preview/live/81-2.jpg',
                        'price' => '£19.97',
                        'saving' => 33,
                    ],
                    [
                        'name' => "Nandina 'Obsessed' - Sacred Bamboo",
                        'sku' => '510759',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510759.jpg',
                        'url' => 'https://www.yougarden.com/item-p-510759/nandina-obsessed--sacred-bamboo',
                        'image' => 'images/home-preview/live/81-3.jpg',
                        'price' => '£14.99',
                        'saving' => 25,
                    ],
                    [
                        'name' => "Pair of Standard Olive Trees",
                        'url' => 'https://www.yougarden.com/item-p-680130/pair-of-standard-olive-trees',
                        'image' => 'images/home-preview/live/79-4.jpg',
                        'price' => '£29.99',
                        'saving' => 25,
                    ],
                    [
                        'name' => "Hydrangea 'Annabelle'",
                        'url' => 'https://www.yougarden.com/item-p-510262/hydrangea-annabelle',
                        'image' => 'images/home-preview/live/80-3.jpg',
                        'price' => '£14.99',
                        'saving' => 25,
                    ],
                    [
                        'name' => "Photinia 'Red Robin' Hedge",
                        'url' => 'https://www.yougarden.com/item-p-500002/photinia-red-robin',
                        'image' => 'images/home-preview/live/80-4.jpg',
                        'price' => '£19.99',
                        'saving' => 33,
                    ],
                    [
                        'name' => "Agapanthus 'Navy Blue'",
                        'sku' => '680130',
                        'photo' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/680130.jpg',
                        'url' => 'https://www.yougarden.com/item-p-560082/agapanthus-navy-blue',
                        'image' => 'images/home-preview/cats/bulbs.jpg',
                        'price' => '£9.99',
                        'saving' => 33,
                    ],
                    [
                        'name' => "Wisteria sinensis",
                        'url' => 'https://www.yougarden.com/item-p-550018/wisteria-sinensis',
                        'image' => 'images/home-preview/cats/climbing.jpg',
                        'price' => '£14.99',
                        'saving' => 25,
                    ],
                    [
                        'name' => "Echinacea 'Pink Parasol'",
                        'url' => 'https://www.yougarden.com/item-p-560055/echinacea-pink-parasol',
                        'image' => 'images/home-preview/live/81-1.jpg',
                        'price' => '£12.99',
                        'saving' => 35,
                    ],
                    [
                        'name' => "Lavender 'Hidcote'",
                        'url' => 'https://www.yougarden.com/item-p-550185/lavender-hidcote',
                        'image' => 'images/home-preview/cats/herbs.jpg',
                        'price' => '£9.99',
                        'saving' => 33,
                    ],
                    [
                        'name' => "Bay Tree Standards Twin Pack",
                        'url' => 'https://www.yougarden.com/item-p-680089/bay-tree-standards-twin-pack',
                        'image' => 'images/home-preview/live/80-5.jpg',
                        'price' => '£29.99',
                        'saving' => 25,
                    ],
                    [
                        'name' => "Clematis 'Nelly Moser'",
                        'url' => 'https://www.yougarden.com/item-p-550008/clematis-nelly-moser',
                        'image' => 'images/home-preview/live/78-2.jpg',
                        'price' => '£9.99',
                        'saving' => 33,
                    ],
                ],
            ],
            'philosophy_copy' => "That's right; you do not even need a garden to get growing. Many of our plants can be grown on balconies, small patios and decking, so you can catch the growing bug, and even grow your own freshest fruit and vegetables too.\n\nWe have only chosen plants that are easy to grow and will give successful results with a minimum of experience. From the thousands of plants available, we have picked those that really work and perform. We have done the sifting and choosing for you, to bring you the best.",
            'catalogue_banner' => [
                'url' => 'https://content.yudu.com/web/433ma/0A44t64/2026-Summer-Sale/html/index.html',
                'image' => 'images/home-preview/live/66.jpg',
                'label' => 'New Catalogue',
            ],
            'featured_grid' => [
                'featured' => [
                    'label' => 'Roses',
                    'url' => 'https://www.yougarden.com/garden-plants/roses',
                    'image' => 'images/home-preview/live/80-1.jpg',
                ],
                'tiles' => [
                    [
                        'label' => 'Acers',
                        'url' => 'https://www.yougarden.com/trees-and-shrubs/garden-trees/japanese-acer-trees',
                        'image' => 'images/home-preview/live/80-2.jpg',
                    ],
                    [
                        'label' => 'Autumn Bedding',
                        'url' => 'https://www.yougarden.com/garden-plants/bedding-plants/autumn-bedding-plants',
                        'image' => 'images/home-preview/live/80-3.jpg',
                    ],
                    [
                        'label' => 'Pots & Planters',
                        'url' => 'https://www.yougarden.com/outdoor-living/pots-and-planters',
                        'image' => 'images/home-preview/live/80-4.jpg',
                    ],
                    [
                        'label' => 'Houseplants',
                        'url' => 'https://www.yougarden.com/houseplants',
                        'image' => 'images/home-preview/live/80-5.jpg',
                    ],
                ],
            ],
            'row4_secondary' => [
                [
                    'label' => 'Climbing Plants',
                    'url' => 'https://www.yougarden.com/garden-plants/climbing-plants',
                    'image' => 'images/home-preview/live/81-1.jpg',
                ],
                [
                    'label' => 'Fruit & Veg',
                    'url' => 'https://www.yougarden.com/grow-your-own-fruit-and-veg',
                    'image' => 'images/home-preview/live/81-2.jpg',
                ],
                [
                    'label' => 'Autumn Planting Bulbs',
                    'url' => 'https://www.yougarden.com/garden-plants/garden-bulbs/spring-flowering-bulbs',
                    'image' => 'images/home-preview/live/81-3.jpg',
                ],
                [
                    'label' => 'Feeds & Fertilisers',
                    'url' => 'https://www.yougarden.com/outdoor-living/feeds-and-fertilisers',
                    'image' => 'images/home-preview/live/81-4.jpg',
                ],
            ],
            'sale_banner' => [
                'url' => route('demo.sale'),
                'image' => 'images/home-preview/live/70.jpg',
                'label' => 'Sale',
            ],
            'blog_promos' => [
                [
                    'url' => 'https://www.yougarden.com/blog/plant-of-the-month-july-2026/',
                    'image' => 'images/home-preview/live/64-1.jpg',
                    'label' => 'Plant of the Month — July 2026',
                ],
                [
                    'url' => 'https://www.yougarden.com/blog/gardening-jobs-for-july/',
                    'image' => 'images/home-preview/live/64-2.jpg',
                    'label' => 'Gardening jobs for July',
                ],
            ],
            'club_banner' => [
                'url' => route('demo.club'),
                'image' => 'images/home-preview/live/77.jpg',
                'label' => 'Join the YouGarden Club',
            ],
            'media_promos' => [
                [
                    'url' => route('demo.tv-live'),
                    'image' => 'images/home-preview/live/78-1.jpg',
                    'label' => 'YouGarden TV Live',
                ],
                [
                    'url' => 'https://www.yougarden.com/blog/',
                    'image' => 'images/home-preview/live/78-2.jpg',
                    'label' => 'YouGarden Blog',
                ],
            ],
        ]);
    }

    /**
     * CRO-optimised /sale landing page.
     * Above-the-fold: category image strip + PLP filters, then sale product grid.
     */
    /** Sale products as listed on yougarden.com. @return list<array<string, mixed>> */
    public static function saleDeals(): array
    {
        $yg = 'https://www.yougarden.com';
        $img = fn (string $file) => 'images/home-preview/sale/'.$file;

        $deal = function (
            string $name,
            string $url,
            string $image,
            string $price,
            int $discount,
            array $categories,
            float $rating,
            int $reviews,
            bool $bestseller = false,
            bool $featured = false,
            bool $outOfStock = false,
        ) use ($img): array {
            return [
                'name' => $name,
                'url' => $url,
                'image' => $img($image),
                'price' => $price,
                'discount' => $discount,
                'categories' => $categories,
                'rating' => $rating,
                'reviews' => $reviews,
                'bestseller' => $bestseller,
                'featured' => $featured,
                'out_of_stock' => $outOfStock,
            ];
        };

        $topDeals = [
            $deal(
                "Imperata 'Red Baron' — Blood Grass",
                $yg.'/item-p-560017/imperata-red-baron--blood-grass',
                'imperata-red-baron.jpg',
                'From £9.99',
                58,
                ['bestsellers', 'garden', 'clearance'],
                4.7,
                312,
                true,
                true,
            ),
            $deal(
                "The 'Best Ever' Hybrid Tea Rose Bush Collection",
                $yg.'/item-p-780034/the-best-ever-hybrid-tea-rose-bush-collection',
                'rose-best-ever.jpg',
                'Just £9.99',
                66,
                ['bestsellers', 'roses'],
                4.6,
                891,
                true,
                true,
            ),
            $deal(
                "Geranium 'Rozanne' — RHS Plant of the Centenary",
                $yg.'/item-p-480120/geranium-rozanne--rhs-plant-of-the-centenary',
                'geranium-rozanne.jpg',
                'From £9.99',
                33,
                ['bestsellers', 'garden'],
                4.8,
                1240,
                true,
            ),
            $deal(
                'Strawberry Plants — Sweet Summer Collection',
                $yg.'/item-p-320011/strawberry-plants',
                'sale-strawberries.jpg',
                'From £9.99',
                40,
                ['fruit', 'bestsellers'],
                4.5,
                478,
                true,
            ),
        ];

        $moreDeals = [
            $deal(
                "Rudbeckia 'Goldsturm'",
                $yg.'/item-p-560076/rudbeckia-goldsturm',
                'rudbeckia-goldsturm.jpg',
                'Just £14.97',
                50,
                ['garden', 'clearance'],
                4.4,
                186,
            ),
            $deal(
                "Nandina 'Obsessed' — Sacred Bamboo",
                $yg.'/item-p-510759/nandina-obsessed--sacred-bamboo',
                'nandina-obsessed.jpg',
                'Just £14.99',
                25,
                ['garden'],
                4.3,
                94,
                false,
                false,
                true,
            ),
            $deal(
                "Plum 'Victoria'",
                $yg.'/item-p-300025/plum-victoria',
                'sale-plum.jpg',
                'From £19.99',
                30,
                ['fruit', 'bare-root'],
                4.6,
                265,
            ),
            $deal(
                'Pre-Planted Tumbling Tom Tomato Baskets',
                $yg.'/item-p-280006/pre-planted-tumbling-tom-mix-tomato-hanging-baskets',
                'sale-tomatoes.jpg',
                'Just £19.99',
                33,
                ['fruit', 'garden'],
                4.5,
                512,
            ),
            $deal(
                'Pair of Italian Cypress Trees',
                $yg.'/item-p-510471/pair-of-italian-cypress-trees',
                'italian-cypress.jpg',
                'From £24.99',
                20,
                ['garden', 'bare-root'],
                4.4,
                733,
                false,
                false,
                true,
            ),
            $deal(
                'Bottlebrush Plant Callistemon citrinus',
                $yg.'/item-p-510046/bottlebrush-plant-callistemon-citrinus',
                'bottlebrush.jpg',
                'Just £19.99',
                20,
                ['bestsellers', 'garden'],
                4.5,
                401,
                true,
            ),
            $deal(
                "Ophiopogon 'Black Dragon Grass'",
                $yg.'/item-p-560219/ophiopogon-black-dragon-grass',
                'black-dragon-grass.jpg',
                'From £9.99',
                16,
                ['garden', 'clearance'],
                4.2,
                67,
            ),
            $deal(
                'Pond Plant Collection',
                $yg.'/item-p-560559/pond-plant-collection',
                'pond-collection.jpg',
                'Just £24.99',
                28,
                ['garden', 'clearance'],
                4.3,
                118,
            ),
            $deal(
                "Coronilla glauca 'Citrina'",
                $yg.'/item-p-511488/coronilla-glauca-citrina',
                'coronilla-citrina.jpg',
                'From £9.99',
                33,
                ['garden'],
                4.4,
                152,
            ),
            $deal(
                "Cordyline 'Charlie Boy'",
                $yg.'/item-p-680295/cordyline-charlie-boy',
                'cordyline-charlie.jpg',
                'From £14.99',
                37,
                ['garden', 'clearance'],
                4.3,
                89,
            ),
            $deal(
                "Magnolia 'Susan'",
                $yg.'/item-p-510157/magnolia-susan',
                'magnolia-susan.jpg',
                'Just £19.99',
                20,
                ['garden', 'bare-root'],
                4.5,
                210,
            ),
            $deal(
                'Acorn Planters 25cm Copper Tone × 4',
                $yg.'/item-p-130361/acorn-planters-25cm-copper-tone-x-4',
                'acorn-planters.jpg',
                'Just £14.96',
                37,
                ['clearance'],
                4.1,
                54,
            ),
        ];

        // Sale items under £5 from yougarden.com/sale, 17 Dec 2026 (added last so the demo basket items above keep their order)
        $underFive = array_map(static fn (array $d): array => [
            'name' => $d[0],
            'url' => $yg.'/item-p-'.$d[1],
            'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/'.substr($d[1], 0, 6).'.jpg',
            'price' => $d[2],
            'discount' => $d[3],
            'categories' => ['garden', 'clearance'],
            'rating' => null,
            'reviews' => null,
            'bestseller' => false,
            'featured' => false,
            'out_of_stock' => false,
        ], [
            ['Save our Bees', '160779/save-our-bees', 'Just £0.49', 91],
            ['Mixed Allium Bulbs', '600614/mixed-allium-bulbs', 'Just £1.99', 80],
            ["Allium sphaerocephalon 'Drumsticks'", '600137/allium-sphaerocephalon-drumsticks', 'Just £1.99', 80],
            ["Muscari 'Rainbow' Mixed", '600621/muscari-rainbow-mixed', 'Just £1.99', 80],
            ['Miniature Daffodil Mix', '600317/miniature-daffodil-mix', 'Just £2.99', 70],
            ["Tulip 'Apricot Foxx'", '600004/tulip-apricot-foxx', 'Just £3.49', 65],
            ['Mixed Hyacinths', '630034/mixed-hyacinths', 'Just £3.99', 60],
            ["Tulip 'Spring Tapestry'", '600623/tulip-spring-tapestry', 'Just £4.99', 61],
        ]);

        $allDeals = array_merge($topDeals, $moreDeals, $underFive);
        $demoSkus = ['401842', '402156', '403891', '404220', '510317', '404221', '501004'];

        return array_map(static function (array $deal, int $index) use ($demoSkus): array {
            $priceText = (string) ($deal['price'] ?? '');
            preg_match('/(\d+(?:\.\d+)?)/', $priceText, $priceMatch);
            $priceValue = isset($priceMatch[1]) ? (float) $priceMatch[1] : 9.99;
            $discount = (int) ($deal['discount'] ?? 0);
            $was = $discount > 0 ? round($priceValue / (1 - ($discount / 100)), 2) : null;
            $sku = $demoSkus[$index % count($demoSkus)];

            $deal['sku'] = $sku;
            $deal['price_value'] = $priceValue;
            $deal['price_label'] = str_contains(strtolower($priceText), 'from') ? 'From' : 'Just';
            $deal['was_price'] = $was;
            $deal['save'] = $was ? round($was - $priceValue, 2) : 0;
            $deal['club_price'] = round($priceValue * 0.85, 2);
            $deal['variant'] = '1 × sale item';
            $deal['blurb'] = 'Sale offer — limited stock while the deal lasts.';
            $deal['description'] = 'Shop '.$deal['name'].' at a reduced sale price. A YouGarden favourite with reliable garden performance.';
            $deal['features'] = [
                ['label' => 'Sale price'],
                ['label' => 'Easy To Grow'],
                ['label' => 'UK delivery'],
            ];
            $deal['popular_views'] = 90 + (($index * 41) % 120);
            $deal['low_stock'] = empty($deal['out_of_stock']) && ($index % 5 === 0);
            $deal['gallery'] = [
                ['image' => $deal['image'], 'alt' => $deal['name']],
                ['image' => 'images/products/401842.jpg', 'alt' => $deal['name'].' — view 2'],
                ['image' => 'images/products/402156.jpg', 'alt' => $deal['name'].' — view 3'],
                ['image' => 'images/products/403891.jpg', 'alt' => $deal['name'].' — view 4'],
                ['image' => 'images/products/404220.jpg', 'alt' => $deal['name'].' — view 5'],
            ];

            return $deal;
        }, $allDeals, array_keys($allDeals));
    }

    public function sale(): View
    {
        // "Shop by price" links: /sale?max=5, 10, 20 or 30
        $max = (int) request()->query('max', 0);

        return self::listing(Listings::landing('sale', in_array($max, [5, 10, 20, 30], true) ? $max : 0));
    }

    public function arrivals(): View
    {
        return self::listing(Listings::landing('new'));
    }

    public function christmas(): View
    {
        return self::listing(Listings::landing('christmas'));
    }

    /** @param array<string, mixed> $landing */
    public static function listing(array $landing, string $view = 'demo.campaign-page'): View
    {
        DemoCart::seed();

        return view($view, [
            'cart' => DemoCart::state(),
            'shop_menu' => DemoArgosNav::shopMenu(),
            'trending_links' => DemoArgosNav::trendingLinks(),
            'landing' => $landing,
        ]);
    }

    /** /shop/{path}: any category in the menu or made in the CMS. */
    public function category(string $path): View|RedirectResponse
    {
        $c = Categories::find($path);
        abort_if(! $c || ($c['status'] !== 'live' && ! CmsAuth::signedIn()), 404);
        if ($c['path'] !== $path || Categories::pageRoute($c['path'])) {
            return redirect()->to(Categories::url($c['path']), 301);
        }

        return self::listing(Listings::category($c));
    }

    public function product(string $sku, ?string $slug = null): View|RedirectResponse
    {
        $p = Products::find($sku);
        abort_if(! $p || ($p['status'] !== 'live' && ! CmsAuth::signedIn()), 404);
        if ('/'.ltrim(request()->path(), '/') !== Products::url($p)) {
            return redirect()->to(Products::url($p), 301);
        }

        return self::productPage($p);
    }

    /** @param array<string, mixed> $p */
    private static function productPage(array $p): View
    {
        DemoCart::seed();

        return view('demo.pdp', ['cart' => DemoCart::state(), 'product' => Products::page($p) + ['feefo' => $p['sku'] === 'PA021' ? DemoCart::pdpProduct()['feefo'] : ($p['reviews'] ? ['rating' => (float) $p['rating'], 'max_rating' => 5, 'review_count' => (int) $p['reviews'], 'reviews' => []] : null)]]);
    }

    /** /pages/{slug} and /blog/{slug} */
    public function page(string $slug): View|RedirectResponse
    {
        $page = self::cmsPage($slug);
        if ('/'.ltrim(request()->path(), '/') !== Pages::url($page)) {
            return redirect()->to(Pages::url($page), 301);
        }

        return self::info($page);
    }

    /** An information page or a blog post. @param array<string, mixed> $page */
    private static function info(array $page): View
    {
        DemoCart::seed();
        [$page['body'], $contents] = $page['type'] === 'blog' ? [$page['body'], []] : Pages::contents($page['body']);
        $posts = Pages::posts();
        $related = array_slice(array_values(array_filter($posts, static fn (array $p): bool => $p['slug'] !== $page['slug'] && $p['topic'] === $page['topic'])), 0, 3);

        return view('demo.page', ['cart' => DemoCart::state(), 'page' => $page, 'contents' => $contents, 'posts' => $posts, 'related' => $related, 'group' => $page['type'] === 'page' ? Pages::group(Pages::url($page)) : null]);
    }

    public function blog(): View
    {
        DemoCart::seed();

        return view('demo.blog', ['cart' => DemoCart::state(), 'texts' => Documents::data('texts'), 'posts' => Pages::posts()]);
    }

    /** Fast order form: product codes straight into the basket. */
    public function fastOrder(Request $request): RedirectResponse
    {
        $request->validate(['codes' => 'array|max:20', 'codes.*' => 'nullable|string|max:20', 'qty' => 'array|max:20', 'qty.*' => 'nullable|integer|min:1|max:99']);
        DemoCart::seed();
        $missing = [];
        $added = 0;
        foreach ($request->input('codes', []) as $i => $code) {
            $code = strtoupper(trim((string) $code));
            if ($code === '') {
                continue;
            }
            $p = Products::find($code);
            $pack = $p ? (collect($p['variants'])->firstWhere('sku', $code) ?? Products::mainPack($p)) : null;
            if (! $p || $p['status'] !== 'live' || ! $p['in_stock'] || ! empty($pack['out_of_stock'])) {
                $missing[] = $code;

                continue;
            }
            DemoCart::addItem((string) $pack['sku'], (int) ($request->input('qty.'.$i) ?: 1));
            $added++;
        }
        if ($missing || ! $added) {
            return back()->withInput($request->only('codes', 'qty'))->with('fast_order', ($added ? $added.' added to your basket. ' : '').($missing ? 'We could not find, or are out of stock of: '.implode(', ', $missing).'.' : 'Please enter at least one product code.'));
        }

        return redirect()->route('demo.basket');
    }

    /** @return array<string, mixed> */
    private static function cmsPage(string $slug): array
    {
        $page = Pages::find($slug);
        abort_if(! $page || ($page['status'] !== 'live' && ! CmsAuth::signedIn()), 404);

        return $page;
    }

    public function aboutUs(): View
    {
        return self::info(self::cmsPage('about-us'));
    }

    public function clubPdp(): View
    {
        DemoCart::seed();

        return view('demo.club-pdp', [
            'cart' => DemoCart::state(),
            'club' => Documents::data('club'),
            'shop_menu' => DemoArgosNav::shopMenu(),
            'trending_links' => DemoArgosNav::trendingLinks(),
        ]);
    }

    public function basketClubCro(string $variant): View
    {
        abort_unless(in_array($variant, ['v1', 'v2', 'v3'], true), 404);

        return view('demo.cro.basket-club', [
            'variant' => $variant,
            'assetBase' => asset('ce/basket-club'),
            'saving' => '£9.00',
        ]);
    }

    public function pdp(Request $request): View
    {
        DemoCart::seed();

        if ($request->has('drawer')) {
            session(['demo_drawer_enabled' => $request->boolean('drawer')]);
        }
        if ($request->has('delivery_bar')) {
            session(['demo_free_delivery_bar' => $request->boolean('delivery_bar')]);
        }
        if ($request->has('upsells')) {
            session(['demo_show_upsells' => $request->boolean('upsells')]);
        }
        if ($request->has('wide')) {
            session(['demo_wide_drawer' => $request->boolean('wide')]);
        }

        $p = Products::find('PA021');
        abort_if(! $p, 404);

        return self::productPage($p);
    }
}
