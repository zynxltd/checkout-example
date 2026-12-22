<?php

namespace App\Cms;

use App\Cms\Schema as S;
use App\Support\FeefoScore;
use App\Support\HomeProducts;

/** The home page document ("home"). Shown by App\Support\HomeMobileShop. */
class Home
{
    private const SEASON = ['always' => 'All year', 'christmas' => 'Before Christmas', 'after' => 'After Christmas'];

    /** @return array<string, mixed> */
    public static function defaults(): array
    {
        $big = '/images/home-preview/mobile-shop/';
        $s3 = static fn (string $code): string => 'https://s3.amazonaws.com/YouGarden/Web/500x500/'.$code.'.jpg';
        $offer = static fn (string $season, string $title, string $line, string $short, string $cta, string $alt, string $wide, string $photo, string $tile, string $sku): array => compact('title', 'line', 'short', 'cta', 'alt', 'wide', 'photo', 'tile') + ['product' => $sku, 'season' => $season];
        $cat = static fn (string $label, string $path, string $image): array => ['label' => $label, 'url' => Categories::url($path), 'image' => '/images/home-preview/'.$image];
        $tab = static fn (string $season, string $label, string $more, string $url, string $key): array => ['label' => $label, 'season' => $season, 'products' => array_map(strval(...), array_keys(HomeProducts::TABS[$key])), 'more' => $more, 'url' => $url];
        $r = static fn (string $name, array $p = []): string => route($name, $p, false);

        return [
            'page_title' => 'YouGarden Home - Mock up', 'seo_description' => 'Easy-to-grow plants for gardens, balconies and patios, delivered to your door.', 'heading' => 'Buy plants online at YouGarden',
            'delivery_bar' => 'Christmas delivery: order by midnight Sun 20 Dec',
            'offers' => [
                $offer('always', 'Four patio roses', 'Red, yellow, pink and white.', 'Patio roses, set of 4', 'Shop patio roses', 'Four standard roses in terracotta pots', $big.'hero-patio-roses-wide.webp', '', $s3('530199_1'), '530199'),
                $offer('christmas', 'Pair of holly trees', 'Dress your door for Christmas.', 'Pair of holly trees', 'Shop holly trees', 'Front door with a wreath and two standard holly trees', $big.'hero-holly-door-wide.webp', '', $s3('511603'), '511603'),
                $offer('christmas', 'Christmas cactus', 'A gift that comes back every year.', 'Christmas cactus', 'Shop cactus', "Christmas cactus 'Quartet' in a pot", '', $s3('800362'), $s3('800362'), '800362'),
                $offer('after', 'Sicilian lemon trees', 'Fresh lemons from your own patio.', 'Sicilian lemon trees', 'Shop lemon trees', 'Lemon tree in a pot on a patio', '', $s3('PA680020'), $s3('PA680020'), '680020'),
                $offer('after', 'Mini orchard', 'Three bare root fruit trees to plant this winter.', 'Mini orchard, 3 trees', 'Shop the orchard', 'Fruit trees trained along a garden fence', '', $s3('300004_1'), $s3('300004_2'), '300004'),
            ],
            'cats_title' => 'Shop by category',
            'sale_tile' => ['big' => 'Sale', 'rest' => 'from 49p', 'small' => 'Shop all sale', 'url' => $r('demo.sale')],
            'cats' => [
                $cat('Perennials', 'garden-plants/perennial-plants-and-flowers', 'live/79-3.jpg'), $cat('Fruit trees', 'grow-your-own-fruit-and-veg/fruit-trees', 'cats/plum-trees.jpg'),
                $cat('Bulbs', 'garden-plants/garden-bulbs', 'cats/bulbs.jpg'), $cat('Roses', 'garden-plants/roses', 'live/80-1.jpg'),
                $cat('Shrubs', 'trees-and-shrubs/garden-shrubs', 'cats/shrubs.jpg'), $cat('Houseplants', 'houseplants', 'cats/houseplants.jpg'),
                $cat('Pots', 'outdoor-living/pots-and-planters', 'live/80-4.jpg'), $cat('Fruit & veg', 'grow-your-own-fruit-and-veg', 'cats/fruit-veg.jpg'),
                $cat('Plant feeds', 'outdoor-living/feeds-and-fertilisers', 'cats/feeds-fertilisers.jpg'), $cat('Climbers', 'garden-plants/climbing-plants', 'cats/climbing.jpg'),
                $cat('Seed potatoes', 'grow-your-own-fruit-and-veg/seed-potatoes', 'cats/seed-potatoes.jpg'), $cat('Acers', 'trees-and-shrubs/garden-trees/japanese-acer-trees', 'live/80-2.jpg'),
            ],
            'prices_title' => 'Shop by price',
            'prices' => [['max' => '5', 'image' => $s3('600137')], ['max' => '10', 'image' => $s3('560739')], ['max' => '20', 'image' => $s3('530211')]],
            'tabs' => [
                $tab('christmas', 'Christmas', 'View all Christmas', $r('demo.christmas'), 'christmas'), $tab('always', 'New in', 'View all new', $r('demo.new'), 'new'),
                $tab('always', 'Perennials', 'View all perennials', $r('demo.listing.perennials'), 'perennials'),
                $tab('always', 'Fruit trees', 'View all fruit trees', Categories::url('grow-your-own-fruit-and-veg/fruit-trees'), 'fruit-trees'), $tab('always', 'Bulbs', 'View all bulbs', Categories::url('garden-plants/garden-bulbs'), 'bulbs'),
            ],
            'reviews' => ['show' => true, 'rating' => FeefoScore::RATING, 'count' => FeefoScore::REVIEWS, 'quotes' => array_map(static fn (array $q): array => ['text' => $q['text'], 'stars' => $q['stars'], 'date' => $q['date']], FeefoScore::QUOTES)],
            'welcome' => ['title' => 'Welcome to YouGarden', 'subtitle' => 'Where gardening is for everyone!', 'text' => "That's right; you do not even need a garden to get growing. Many of our plants can be grown on balconies, small patios and decking, so you can catch the growing bug, and even grow your own freshest fruit and vegetables too.\n\nWe have only chosen plants that are easy to grow and will give successful results with a minimum of experience. From the thousands of plants available, we have picked those that really work and perform. We have done the sifting and choosing for you, to bring you the best."],
            'club' => ['title' => 'Join the club!', 'offer' => '15% Off', 'line' => 'Plants & Accessories', 'button' => 'Find Out More', 'image' => $big.'club-banner.webp', 'url' => $r('demo.club')],
            'catalogue' => ['image' => $big.'catalogue-christmas-winter.jpg', 'alt' => 'Christmas and Winter catalogue out now. Browse the catalogue', 'url' => $r('demo.page', ['catalogue-request'])],
            'tips_title' => 'Garden tips and inspiration',
            'tips' => [
                ['title' => '', 'text' => 'Gardening jobs for December', 'button' => '', 'image' => $big.'jobs-december.jpg', 'url' => $r('demo.blog.post', ['gardening-jobs-for-december']), 'green' => false],
                ['title' => '', 'text' => 'Plant of the month: standard holly tree', 'button' => '', 'image' => $big.'plant-of-the-month-december.jpg', 'url' => $r('demo.blog.post', ['plant-of-the-month-december']), 'green' => false],
                ['title' => 'Plant Care Guides', 'text' => 'Simple advice to help your plants thrive', 'button' => 'Read More', 'image' => $big.'plant-care.jpg', 'url' => $r('demo.page', ['plant-care-instructions']), 'green' => true],
                ['title' => 'Plant Finder', 'text' => 'Find the right plants for your garden', 'button' => 'Get Started', 'image' => '/images/home-preview/live/79-4.jpg', 'url' => $r('demo.plant-finder'), 'green' => false],
                ['title' => '', 'text' => 'YouGarden TV: every Thursday from 2pm', 'button' => '', 'image' => '/images/home-preview/live/78-1.jpg', 'url' => $r('demo.tv-live'), 'green' => false],
            ],
        ];
    }

    /** @param array<string, array<string, mixed>> $seo @return array<string, array<string, mixed>> */
    public static function fields(array $seo): array
    {
        $season = S::field('select', 'When to show', ['options' => self::SEASON]);
        $text = static fn (string $label, array $more = []): array => S::field('text', $label, $more);
        $need = ['required' => true];

        return $seo + [
            'heading' => $text('Main heading, for Google and screen readers', $need),
            'delivery_bar' => $text('Christmas delivery bar', ['help' => 'Shows until Christmas. Words before the colon are bold. Leave empty to hide it.']),
            'offers' => S::list('Banners', 'Banner', [
                'title' => $text('Title', $need), 'season' => $season,
                'start_date' => $text('Start date', ['date' => true, 'help' => 'Optional. Starts at midnight UK time. Dates override the seasonal setting.']),
                'end_date' => $text('End date', ['date' => true, 'afterField' => 'start_date', 'help' => 'Includes the whole day. Leave blank for no end date.']),
                'line' => $text('Line under the title'), 'cta' => $text('Button words', $need), 'product' => S::field('products', 'Product', ['single' => true, 'required' => true]),
                'wide' => S::field('image', 'Wide banner picture', ['help' => 'Finished artwork with the curve and Save badge. Leave empty to use the product photo below instead.']), 'photo' => S::field('image', 'Product photo'), 'alt' => $text('Describe the picture'),
                'short' => $text('Small card: name', $need), 'tile' => S::field('image', 'Small card: picture', $need),
            ], ['title' => 'title', 'min' => 1, 'max' => 8, 'help' => 'Three at a time look best on desktop.']),
            'cats_title' => $text('Categories: heading', $need),
            'sale_tile' => S::group('Sale tile', ['big' => $text('Large word'), 'rest' => $text('Words after it'), 'small' => $text('Line underneath'), 'url' => S::field('url', 'Link', $need)]),
            'cats' => S::list('Category tiles', 'Category', ['label' => $text('Name', $need), 'image' => S::field('image', 'Picture', $need), 'url' => S::field('url', 'Link', $need)], ['title' => 'label', 'min' => 1]),
            'prices_title' => $text('Shop by price: heading'),
            'prices' => S::list('Price cards', 'Price card', ['max' => S::field('select', 'Under', ['options' => ['5' => '£5', '10' => '£10', '20' => '£20']]), 'image' => S::field('image', 'Picture', $need)], ['title' => 'max', 'max' => 3]),
            'tabs' => S::list('Product tabs', 'Tab', ['label' => $text('Name', $need), 'season' => $season, 'products' => S::field('products', 'Products, in order', $need), 'more' => $text('Button words', $need), 'url' => S::field('url', 'Button link', $need)], ['title' => 'label', 'min' => 1, 'max' => 8]),
            'reviews' => S::group('Feefo reviews', ['show' => S::field('bool', 'Show this block'), 'rating' => S::field('number', 'Score out of 5', ['max' => 5]), 'count' => S::field('number', 'Number of reviews', ['max' => 10000000, 'whole' => true]), 'quotes' => S::list('Reviews', 'Review', ['text' => S::field('area', 'Review', $need), 'stars' => S::field('number', 'Stars', ['min' => 1, 'max' => 5, 'whole' => true]), 'date' => $text('Date')], ['title' => 'text', 'max' => 2, 'help' => 'Use real Feefo reviews, word for word.'])]),
            'welcome' => S::group('Welcome text', ['title' => $text('Heading'), 'subtitle' => $text('Line under it'), 'text' => S::field('area', 'Text')]),
            'club' => S::group('Club banner', ['title' => $text('Heading'), 'offer' => $text('Offer'), 'line' => $text('Line under it'), 'button' => $text('Button words'), 'image' => S::field('image', 'Picture', $need), 'url' => S::field('url', 'Link', $need)], ['help' => 'When there are plants in the basket, the offer shows the saving in pounds instead.']),
            'catalogue' => S::group('Catalogue banner', ['image' => S::field('image', 'Picture'), 'alt' => $text('Describe the picture'), 'url' => S::field('url', 'Link', $need)], ['help' => 'Remove the picture to hide it.']),
            'tips_title' => $text('Garden tips: heading'),
            'tips' => S::list('Garden tips', 'Card', ['title' => $text('Title', ['help' => 'Leave empty when the words are part of the picture.']), 'text' => $text('Text, or a description of the picture', $need), 'button' => $text('Button words'), 'image' => S::field('image', 'Picture', $need), 'url' => S::field('url', 'Link', $need), 'green' => S::field('bool', 'Green card')], ['title' => 'text', 'help' => 'The first card is the large one.']),
        ];
    }
}
