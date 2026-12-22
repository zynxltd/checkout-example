<?php

namespace App\Support;

use App\Cms\Categories;
use App\Cms\Links;
use App\Cms\Products;

/**
 * Version 2 of the category menu, the default. ?menu=v1, or Prototype tools > Menu, shows version 1. Edited in the CMS as "menu-v2".
 *
 * Built from GA4, 1 Jan - 21 Dec 2026. Page views include sub-pages. Sales are the share of the 1,000 best-selling products
 * (73% of all product sales), put into types by product name, so they are a guide:
 *
 *   Trees & shrubs 614k views, 34% of sales · Perennials 296k, 15% · Bedding 277k, 16% · Fruit & veg 334k, 10%
 *   Bulbs 157k, 7% · Roses 138k, 4% · Pots & garden 235k, 6% · Houseplants 92k, 2% (inside More plants) · Climbers 58k, 3% (the same)
 *
 * In each menu: photos are the most viewed or best-selling types, links run from most to least viewed, the offer is a best seller,
 * and pages hardly anyone opens (single hedging plants, books, lawnmowers ...) are left to their category page.
 */
class PhotoMenuV2
{
    private const S3 = 'https://s3.amazonaws.com/YouGarden/Web/500x500/';

    private const CATS = 'images/home-preview/cats/';

    /** Same shape as PhotoMenu::defaults(). @return array<string, mixed> */
    public static function defaults(): array
    {
        $gp = 'garden-plants/';
        $bed = $gp.'bedding-plants/';
        $use = $gp.'popular-garden-plants/';
        $per = $gp.'perennial-plants-and-flowers/';
        $spring = $gp.'garden-bulbs/spring-flowering-bulbs/';
        $summer = $gp.'garden-bulbs/summer-flowering-bulbs/';
        $rose = $gp.'roses/';
        $shrub = 'trees-and-shrubs/garden-shrubs/';
        $tree = 'trees-and-shrubs/garden-trees/';
        $med = 'trees-and-shrubs/mediterranean-plants-for-uk-gardens/';
        $hedge = 'trees-and-shrubs/hedging-plants/';
        $fv = 'grow-your-own-fruit-and-veg/';
        $ol = 'outdoor-living/';

        return [
            'items' => [
                self::item('Trees & shrubs', 'trees-and-shrubs', [
                    ['Mediterranean', rtrim($med, '/'), 'PA110'], ['Flowering shrubs', $shrub.'flowering-shrubs', 'PA061'], ['Evergreen shrubs', $shrub.'evergreen-shrubs', self::CATS.'shrubs.jpg'],
                    ['Japanese acers', $tree.'japanese-acer-trees', self::CATS.'acers.jpg'], ['Standard trees', $tree.'standard-trees-and-plants', 'PA060'],
                ], ['Sicilian lemon trees', '680020'], [
                    [['Garden shrubs', rtrim($shrub, '/'), [$shrub.'flowering-shrubs' => 'Flowering shrubs', $shrub.'evergreen-shrubs' => 'Evergreen shrubs', $shrub.'hydrangea-plants' => 'Hydrangeas', $shrub.'hibiscus-plants' => 'Hibiscus', $shrub.'ornamental-grasses' => 'Ornamental grasses', $shrub.'lilac-plants-and-trees' => 'Lilac', $shrub.'buddleia-plants-and-bushes' => 'Buddleia', $shrub.'lavender-plants' => 'Lavender']]],
                    [['Garden trees', rtrim($tree, '/'), [$tree.'evergreen-trees' => 'Evergreen trees', $tree.'standard-trees-and-plants' => 'Standard trees', $tree.'japanese-acer-trees' => 'Japanese acers', $tree.'flowering-cherry' => 'Flowering cherry', $tree.'ornamental-trees' => 'Ornamental trees']]],
                    [['Mediterranean', rtrim($med, '/'), [$med.'citrus-trees-and-plants/lemon-trees' => 'Lemon trees', $med.'oleander-plants' => 'Oleander', $med.'palm-trees' => 'Palm trees', $med.'italian-cypress-trees' => 'Italian cypress', $med.'olive-trees' => 'Olive trees', $med.'citrus-trees-and-plants' => 'All citrus trees', $med.'banana-plants-and-trees' => 'Banana plants', $med.'bay-trees' => 'Bay trees']]],
                    [['Hedging', rtrim($hedge, '/'), [$hedge.'potted-hedging' => 'Potted hedging', $hedge.'instant-hedging' => 'Instant hedging', $hedge.'bare-root-hedging-plants' => 'Bare root hedging']],
                        ['Make a statement', null, ['trees-and-shrubs/statement-plants' => 'Statement plants', 'trees-and-shrubs/topiary' => 'Topiary']]],
                ]),
                self::item('Perennials', rtrim($per, '/'), [
                    ['Hardy geraniums', $per.'perennial-geranium-plants', 'PA154'], ['Peonies', $per.'peony-plants', '580004'], ['Agapanthus', $per.'agapanthus-plants', 'PA017_1'],
                    ['Hellebores', $per.'hellebore-plants', '561309_1'], ['Shade loving', $use.'shade-loving-plants', '580158'],
                ], ['Perennial lucky dip', '561046'], [
                    [['Popular perennials', null, [$per.'perennial-plants' => 'Hardy perennials', $per.'perennial-geranium-plants' => 'Hardy geraniums', $per.'peony-plants' => 'Peonies', $per.'agapanthus-plants' => 'Agapanthus', $per.'echinacea-plants' => 'Echinacea']]],
                    [['More perennials', null, [$per.'fern-plants' => 'Ferns', $per.'hellebore-plants' => 'Hellebores', $per.'gerbera-plants' => 'Gerberas', $per.'chrysanthemum-plants' => 'Chrysanthemums']]],
                    [['Right for your garden', rtrim($use, '/'), [$use.'shade-loving-plants' => 'Shade loving', $use.'drought-tolerant-plants' => 'Drought tolerant', $use.'low-maintenance-plants' => 'Low maintenance', $use.'border-plants' => 'Border plants', $use.'ground-cover-plants' => 'Ground cover']]],
                    [['Good partners', null, [$shrub.'ornamental-grasses' => 'Ornamental grasses', $gp.'garden-bulbs' => 'Bulbs', $gp.'climbing-plants' => 'Climbers']]],
                ]),
                self::item('Bedding', rtrim($bed, '/'), [
                    ['Garden ready plants', $bed.'garden-ready-bedding-plants', 'PA621'], ['Pro plug plants', $bed.'pro-plug-plants', 'PA151'], ['Hanging baskets', $bed.'pre-planted-hanging-baskets', 'PA450024'],
                    ['Spring bedding', $bed.'spring-bedding-plants', '630403'], ['Autumn bedding', $bed.'autumn-bedding-plants', self::CATS.'autumn-bedding.jpg'],
                ], ["Petunia 'Easy Wave'", 'PA255'], [
                    [['Choose your size', null, [$bed.'garden-ready-bedding-plants' => 'Garden ready plants', $bed.'pro-plug-plants' => 'Pro plug plants', $bed.'pre-planted-hanging-baskets' => 'Pre-planted baskets']]],
                    [['Spring and summer', $bed.'spring-bedding-plants', [$bed.'spring-bedding-plants/begonia-plants' => 'Begonias', $bed.'spring-bedding-plants/geranium-plants' => 'Geraniums', $bed.'spring-bedding-plants/fuchsia-plants-and-fuchsia-trees' => 'Fuchsias', $bed.'spring-bedding-plants/petunia-surfinia' => 'Surfinias and petunias', $bed.'spring-bedding-plants/osteospermum' => 'Osteospermum', $bed.'spring-bedding-plants/lobelia' => 'Lobelia', $bed.'spring-bedding-plants/busy-lizzie' => 'Busy Lizzies']]],
                    [['Autumn and winter', $bed.'autumn-bedding-plants', [$bed.'autumn-bedding-plants/pansy-plants' => 'Pansies', $bed.'autumn-bedding-plants/primrose-plants' => 'Primroses', $bed.'autumn-bedding-plants/viola-plants' => 'Violas']]],
                    [['Pots and baskets', null, [$use.'patio-plants' => 'Patio plants', $use.'plants-for-containers' => 'Plants for containers', $use.'plants-for-hanging-baskets' => 'Plants for baskets', $bed.'pre-planted-hanging-baskets/winter-pre-planted-hanging-baskets-and-pots' => 'Winter baskets', $bed.'pre-planted-hanging-baskets/summer-pre-planted-hanging-baskets-and-pots' => 'Summer baskets']]],
                ]),
                self::item('Fruit & veg', rtrim($fv, '/'), [
                    ['Fruit trees', $fv.'fruit-trees', self::CATS.'plum-trees.jpg'], ['Vegetable plants', $fv.'vegetable-plants', self::CATS.'vegetables.jpg'], ['Tomato plants', $fv.'tomato-plants', self::CATS.'tomatoes.jpg'],
                    ['Superfruit', $fv.'superfruit-plants', self::CATS.'superfruit.jpg'], ['Strawberries', $fv.'fruit-bushes/strawberry-plants', 'PA485'],
                ], ['Sweet Summer strawberries', '320011'], [
                    [['Fruit trees', $fv.'fruit-trees', [$fv.'fruit-trees/bare-root-fruit-trees' => 'Bare root fruit trees', $fv.'fruit-trees/potted-fruit-trees' => 'Potted fruit trees', $fv.'fruit-trees/duo-and-family-fruit-trees' => 'Duo and family trees']]],
                    [['Trees by fruit', null, [$fv.'fruit-trees/cherry-trees' => 'Cherry trees', $fv.'fruit-trees/apple-trees' => 'Apple trees', $fv.'fruit-trees/peach-trees' => 'Peach trees', $fv.'fruit-trees/plum-trees' => 'Plum trees', $fv.'fruit-trees/apricot-trees' => 'Apricot trees', $fv.'fruit-trees/pear-trees' => 'Pear trees']]],
                    [['Fruit bushes', $fv.'fruit-bushes', [$fv.'superfruit-plants' => 'Superfruit', $fv.'fruit-bushes/strawberry-plants' => 'Strawberries', $fv.'fruit-bushes/blackberry-plants-and-other-berries' => 'Blackberries and more', $fv.'fruit-bushes/raspberry-plants' => 'Raspberries', $fv.'fruit-bushes/currant-bushes' => 'Currants']]],
                    [['Veg and herbs', null, [$fv.'vegetable-plants' => 'Vegetable plants', $fv.'tomato-plants' => 'Tomato plants', $fv.'herb-plants' => 'Herbs', $fv.'seed-potatoes' => 'Seed potatoes']]],
                ]),
                self::item('Bulbs', $gp.'garden-bulbs', [
                    ['Tulips', $spring.'tulip-bulbs', '600004'], ['Daffodils', $spring.'daffodil-and-narcissi-bulbs', '600569'], ['Alliums', $spring.'allium-bulbs', 'PA021'],
                    ['Dahlias', $summer.'dahlia-tubers', '630405'], ['Drop in bulb pods', $gp.'garden-bulbs/drop-in-bulb-pods', '630187'],
                ], ['300 spring bulbs', '630050'], [
                    [['Spring flowering', rtrim($spring, '/'), [$spring.'tulip-bulbs' => 'Tulips', $spring.'daffodil-and-narcissi-bulbs' => 'Daffodils and narcissi', $spring.'spring-bulb-collections' => 'Spring bulb collections', $spring.'allium-bulbs' => 'Alliums']]],
                    [['More spring bulbs', null, [$spring.'snowdrop-bulbs' => 'Snowdrops', $spring.'crocus-bulbs' => 'Crocus', $spring.'hyacinth-bulbs' => 'Hyacinths', $spring.'fritillaria-bulbs' => 'Fritillaria', $spring.'other-spring-flowering-bulbs' => 'Other spring bulbs']]],
                    [['Summer flowering', rtrim($summer, '/'), [$summer.'dahlia-tubers' => 'Dahlias', $summer.'lily-bulbs' => 'Lilies', $summer.'begonia-tubers' => 'Begonias', $summer.'other-summer-flowering-bulbs' => 'Other summer bulbs']]],
                    [['Easy planting', null, [$gp.'garden-bulbs/drop-in-bulb-pods' => 'Drop in bulb pods']]],
                ], self::CATS.'bulbs.jpg'),
                self::item('Roses', rtrim($rose, '/'), [
                    ['Bare root roses', $rose.'bare-root-roses', '530316'], ['Climbing roses', $rose.'climbing-roses', '780094'], ['Potted roses', $rose.'potted-roses', '780377'],
                    ['Bush roses', $rose.'bush-and-shrub-roses', '530211'], ['Standard roses', $rose.'standard-roses', '530199_1'],
                ], ['Old English shrub roses', '530022'], [
                    [['Bare root or potted', null, [$rose.'bare-root-roses' => 'Bare root roses', $rose.'potted-roses' => 'Potted roses']]],
                    [['Roses by type', null, [$rose.'climbing-roses' => 'Climbing roses', $rose.'bush-and-shrub-roses' => 'Bush and shrub roses', $rose.'standard-roses' => 'Standard roses']]],
                    [['Roses with meaning', null, [$rose.'memorial-roses' => 'Memorial roses', $rose.'celebration-roses' => 'Celebration roses', $rose.'charity-roses' => 'Charity roses']]],
                ]),
                self::item('Pots & garden', rtrim($ol, '/'), [
                    ['Compost', $ol.'compost', self::CATS.'compost.jpg'], ['Pots and planters', $ol.'pots-and-planters', 'PA799'], ['Hanging baskets', $ol.'hanging-baskets', self::CATS.'hanging-baskets.jpg'],
                    ['Garden furniture', $ol.'garden-furniture', self::CATS.'garden-furniture.jpg'], ['Plant feeds', $ol.'feeds-and-fertilisers', self::CATS.'feeds.jpg'],
                ], ['Professional compost', '404221'], [
                    [['Pots and compost', null, [$ol.'compost' => 'Compost', $ol.'pots-and-planters' => 'Pots and planters', $ol.'hanging-baskets' => 'Hanging baskets', $ol.'feeds-and-fertilisers' => 'Feeds and fertilisers']]],
                    [['Enjoy your garden', null, [$ol.'garden-furniture' => 'Garden furniture', $ol.'bird-feeders-and-feed' => 'Bird feeders and feed']]],
                    [['Tools and protection', null, [$ol.'garden-tools' => 'Garden tools', $ol.'plant-protection-and-pest-control' => 'Plant protection', $ol.'grass-seed-and-lawncare' => 'Grass seed and lawn care']]],
                    [['Gifts', $ol.'gifts', [$ol.'gifts/christmas' => 'Christmas', $ol.'gifts/gift-wrapped-plants' => 'Gift wrapped plants']]],
                ]),
                self::item('More plants', rtrim($gp, '/'), [
                    ['Shade loving', $use.'shade-loving-plants', '580158'], ['Houseplants', 'houseplants', '800414'], ['Climbers', $gp.'climbing-plants', 'PA358'],
                    ['Drought tolerant', $use.'drought-tolerant-plants', self::CATS.'drought.jpg'], ['Patio plants', $use.'patio-plants', 'images/products/404220.jpg'],
                ], ['Peace lily', '800396'], [
                    [['Right for your garden', rtrim($use, '/'), [$use.'shade-loving-plants' => 'Shade loving', $use.'drought-tolerant-plants' => 'Drought tolerant', $use.'low-maintenance-plants' => 'Low maintenance', $use.'patio-plants' => 'Patio plants', $use.'plants-for-containers' => 'Containers', $use.'border-plants' => 'Borders']]],
                    [['Houseplants', 'houseplants', ['houseplants/indoor-foliage-plants' => 'Foliage houseplants', 'houseplants/indoor-flowering-plants' => 'Flowering houseplants', 'houseplants/large-houseplants' => 'Large houseplants', 'houseplants/indoor-houseplant-pots' => 'Houseplant pots', 'houseplants/carnivorous-houseplants' => 'Carnivorous plants']]],
                    [['Climbers', $gp.'climbing-plants', [$gp.'climbing-plants/clematis-plants' => 'Clematis', $gp.'climbing-plants/jasmine' => 'Jasmine', $gp.'climbing-plants/wisteria-plants' => 'Wisteria', $gp.'climbing-plants/passion-flowers' => 'Passion flowers', $gp.'climbing-plants/honeysuckle-plants' => 'Honeysuckle']],
                        ['Water gardens', null, [$gp.'pond-plants' => 'Pond plants']]],
                    [['Help me choose', null, ['/plant-finder' => 'Plant Finder', '/shop-by-price?max=5' => 'Under £5', '/shop-by-price?max=10' => 'Under £10', '/shop-by-price?max=20' => 'Under £20']]],
                ]),
            ],
            'buttons' => [['label' => 'New', 'url' => route('demo.new', [], false), 'colour' => 'purple'], ['label' => 'Sale', 'url' => route('demo.sale', [], false), 'colour' => 'red']],
        ];
    }

    /**
     * @param list<array{string, string, string}> $photos [name, category, picture]
     * @param array{string, string} $offer [title, SKU]
     * @param list<list<array{string, ?string, array<string, string>}>> $columns groups of [heading, its category, category => name]
     * @return array<string, mixed>
     */
    private static function item(string $label, string $path, array $photos, array $offer, array $columns, string $phoneImage = ''): array
    {
        $product = Products::find($offer[1]);

        return [
            'label' => $label, 'url' => self::url($path), 'phone_image' => $phoneImage === '' ? '' : Links::image($phoneImage),
            'photos' => array_map(static fn (array $p): array => ['label' => $p[0], 'url' => self::url($p[1]), 'image' => self::image($p[2])], $photos),
            'offer' => $product ? ['title' => $offer[0], 'image' => $product['image'], 'url' => Products::url($product)] : ['title' => '', 'image' => '', 'url' => ''],
            'columns' => array_map(static fn (array $groups): array => ['groups' => array_map(static fn (array $g): array => [
                'title' => $g[0], 'url' => $g[1] === null ? '' : self::url($g[1]),
                'links' => array_map(static fn (string $to, string $name): array => ['label' => $name, 'url' => self::url($to)], array_keys($g[2]), $g[2]),
            ], $groups)], $columns),
        ];
    }

    /** A category's page, or an address that starts with "/" as it is */
    private static function url(string $path): string
    {
        return str_starts_with($path, '/') ? $path : Categories::url($path);
    }

    private static function image(string $image): string
    {
        return Links::image(str_contains($image, '/') ? $image : self::S3.$image.'.jpg');
    }
}
