<?php

namespace App\Support;

/**
 * The category menu (default). The previous one is $yhNav in site-chrome-argos: ?menu=current.
 * Order from GA4 page views, 19 Sep - 17 Dec 2026: Perennials 36,108, Spring bulbs 21,562 and Roses 14,425 each beat Garden Plants (10,455).
 * Links are yougarden.com's own category pages, 18 Dec 2026. Bulbs peak in autumn: swap with Bedding in spring.
 */
class PhotoMenu
{
    /** Which version this browser sees: "v1", or anything else for version 2 (the default). Set by ?menu= and Prototype tools > Menu */
    public const COOKIE = 'yg_menu';

    private const YG = 'https://www.yougarden.com';

    private const GP = '/garden-plants/';

    private const TS = '/trees-and-shrubs/';

    private const FV = '/grow-your-own-fruit-and-veg/';

    public static function isV2(): bool
    {
        return (request()->query('menu') ?? request()->cookie(self::COOKIE)) !== 'v1';
    }

    /** The menu as edited in the CMS (document "menu", or "menu-v2"). @return array<int, array<string, mixed>> */
    public static function items(): array
    {
        return \App\Cms\Cms::make()->remember(self::isV2() ? 'menu-v2:items' : 'menu:items', static function (): array {
            return array_map(static fn (array $item): array => [
                'id' => 'photo-'.(\Illuminate\Support\Str::slug($item['label']) ?: 'menu'),
                'columns' => array_map(static fn (array $c): array => $c['groups'], $item['columns']),
                'phone_image' => asset($item['phone_image'] ?: ($item['photos'][0]['image'] ?? '')),
                'photos' => array_map(static fn (array $p): array => ['image' => asset($p['image'])] + $p, $item['photos']),
                'offer' => ['image' => asset($item['offer']['image'])] + $item['offer'],
            ] + $item, self::doc()['items']);
        });
    }

    /** @return array<string, mixed> */
    public static function doc(): array
    {
        return self::isV2() ? \App\Cms\Cms::make()->doc('menu-v2', PhotoMenuV2::defaults(...)) : \App\Cms\Cms::make()->doc('menu', self::defaults(...));
    }

    /** The starting menu: yougarden.com's, with every link opening the page on this site. @return array<string, mixed> */
    public static function defaults(): array
    {
        $link = static fn (?string $url): string => $url ? (string) \App\Cms\Links::internal($url) : '';
        $image = \App\Cms\Links::image(...);

        return [
            'items' => array_map(static fn (array $i): array => [
                'label' => $i['label'], 'url' => $link($i['url']), 'phone_image' => $i['label'] === 'Bulbs' ? $image($i['photos'][2]['image']) : '',
                'photos' => array_map(static fn (array $p): array => ['label' => $p['label'], 'url' => $link($p['url']), 'image' => $image($p['image'])], $i['photos']),
                'offer' => ['title' => $i['offer']['title'], 'image' => $image($i['offer']['image']), 'url' => $link($i['offer']['url'])],
                'columns' => array_map(static fn (array $groups): array => ['groups' => array_map(static fn (array $g): array => [
                    'title' => $g['title'], 'url' => $link($g['url']),
                    'links' => array_map(static fn (array $l): array => ['label' => $l['label'], 'url' => $link($l['url'])], $g['links']),
                ], $groups)], $i['columns']),
            ], self::live()),
            'buttons' => [['label' => 'New', 'url' => route('demo.new', [], false), 'colour' => 'purple'], ['label' => 'Sale', 'url' => route('demo.sale', [], false), 'colour' => 'red']],
        ];
    }

    /** yougarden.com's own menu, 18 Dec 2026, with its live addresses. @return array<int, array<string, mixed>> */
    public static function live(): array
    {
        $spring = self::GP.'garden-bulbs/spring-flowering-bulbs/';
        $summer = self::GP.'garden-bulbs/summer-flowering-bulbs/';
        $perennial = self::GP.'perennial-plants-and-flowers/';

        // label, url, five photo links [label, path, image code], offer [title, image code, product path]
        return array_map(self::item(...), [
            ['All plants', '/garden-plants', [['Bedding plants', self::GP.'bedding-plants', 'PA621'], ['Climbers', self::GP.'climbing-plants', 'PA358'], ['Houseplants', '/houseplants', '800414'], ['Hanging baskets', self::GP.'bedding-plants/pre-planted-hanging-baskets', 'PA450024'], ['Shrubs', self::TS.'garden-shrubs', 'PA061']],
                ['Winter clematis', '550372', '/item-p-550372/winter-clematis-collection']],
            ['Perennials', self::GP.'perennial-plants-and-flowers', [['Hellebores', $perennial.'hellebore-plants', '561309_1'], ['Agapanthus', $perennial.'agapanthus-plants', 'PA017_1'], ['Geraniums', $perennial.'perennial-geranium-plants', 'PA154'], ['Peonies', $perennial.'peony-plants', '580004'], ['Hardy perennials', $perennial.'perennial-plants', 'PA206_1']],
                ['Perennial lucky dip', 'PA206', '/item-s-pa206/hardy-perennial-plant-lucky-dip']],
            ['Bulbs', self::GP.'garden-bulbs', [['Tulips', $spring.'tulip-bulbs', '600004'], ['Daffodils', $spring.'daffodil-and-narcissi-bulbs', '600569'], ['Alliums', $spring.'allium-bulbs', 'PA021'], ['Hyacinths', $spring.'hyacinth-bulbs', '630034'], ['Snowdrops', $spring.'snowdrop-bulbs', '600128']],
                ['300 spring bulbs', '630050', '/item-p-630050/complete-300-spring-flowering-bulb-collection']],
            ['Roses', self::GP.'roses', [['Bush roses', self::GP.'roses/bush-and-shrub-roses', '530022'], ['Climbing roses', self::GP.'roses/climbing-roses', '780094'], ['Standard roses', self::GP.'roses/standard-roses', '530199_1'], ['Bare root roses', self::GP.'roses/bare-root-roses', '530316'], ['Potted roses', self::GP.'roses/potted-roses', '780377']],
                ['Best ever roses', '530211', '/item-p-530211/the-best-ever-hybrid-tea-rose-bush-collection']],
            ['Trees & shrubs', '/trees-and-shrubs', [['Garden trees', self::TS.'garden-trees', 'PA062'], ['Hydrangeas', self::TS.'garden-shrubs/hydrangea-plants', 'PA446'], ['Lavender', self::TS.'garden-shrubs/lavender-plants', 'PA510319'], ['Standard trees', self::TS.'garden-trees/standard-trees-and-plants', 'PA060'], ['Mediterranean', self::TS.'mediterranean-plants-for-uk-gardens', 'PA110']],
                ['Winter shrub collection', '500461', '/item-p-500461/the-ultimate-winter-hardy-shrub-collection']],
            ['Fruit & veg', '/grow-your-own-fruit-and-veg', [['Apple trees', self::FV.'fruit-trees/apple-trees', '300004_2'], ['Plum trees', self::FV.'fruit-trees/plum-trees', 'PA269'], ['Cherry trees', self::FV.'fruit-trees/cherry-trees', 'PA068'], ['Peach trees', self::FV.'fruit-trees/peach-trees', '300010'], ['Strawberries', self::FV.'fruit-bushes/strawberry-plants', 'PA485']],
                ['Mini orchard', '300004_1', '/item-p-300004/mini-orchard-fruit-tree-collection']],
            ['Houseplants', '/houseplants', [['Flowering', '/houseplants/indoor-flowering-plants', '800081'], ['Foliage', '/houseplants/indoor-foliage-plants', '800414'], ['Large plants', '/houseplants/large-houseplants', '800421'], ['Carnivorous', '/houseplants/carnivorous-houseplants', '800155'], ['Lemon trees', self::TS.'mediterranean-plants-for-uk-gardens/citrus-trees-and-plants/lemon-trees', 'PA680020_1']],
                ['Peace lily', 'PA439', '/item-s-pa439/peace-lily-spathiphyllum-cupido']],
            ['Pots & garden', '/outdoor-living', [['Pots & planters', '/outdoor-living/pots-and-planters', 'PA799'], ['Compost', '/outdoor-living/compost', 'images/home-preview/cats/compost.jpg'], ['Plant feeds', '/outdoor-living/feeds-and-fertilisers', 'images/home-preview/cats/feeds.jpg'], ['Garden tools', '/outdoor-living/garden-tools', 'images/home-preview/cats/garden-tools.jpg'], ['Bird care', '/outdoor-living/bird-feeders-and-feed', 'images/home-preview/cats/bird-feeders.jpg']],
                ['Four tier greenhouse', '120073', '/item-p-120073/four-tier-greenhouse']],
        ]);
    }

    /** @param array<int, mixed> $row
     * @return array<string, mixed> */
    private static function item(array $row): array
    {
        [$label, $path, $photos, [$title, $image, $product]] = $row;

        return [
            'id' => 'photo-'.\Illuminate\Support\Str::slug($label),
            'label' => $label,
            'url' => self::YG.$path,
            'photos' => array_map(fn (array $p): array => ['label' => $p[0], 'url' => self::YG.$p[1], 'image' => self::image($p[2])], $photos),
            'columns' => self::columns($label),
            'offer' => ['title' => $title, 'image' => self::image($image), 'url' => self::YG.$product],
        ];
    }

    /**
     * Every sub-category in yougarden.com's own menu (18 Dec 2026), as columns of groups.
     * Group: [title, title's path or null, base path, 'page' => 'Label' pairs]. A page starting with / ignores the base path.
     *
     * @return array<int, array<int, array{title: string, url: ?string, links: array<int, array{label: string, url: string}>}>>
     */
    private static function columns(string $label): array
    {
        $bed = self::GP.'bedding-plants/';
        $pop = self::GP.'popular-garden-plants/';
        $bulb = self::GP.'garden-bulbs/';
        $per = self::GP.'perennial-plants-and-flowers/';
        $med = self::TS.'mediterranean-plants-for-uk-gardens/';
        $hedge = self::TS.'hedging-plants/';
        $ol = '/outdoor-living/';
        $care = $ol.'plant-protection-and-pest-control/';
        $house = ['Houseplants', '/houseplants', '/houseplants/', ['indoor-flowering-plants' => 'Flowering houseplants', 'indoor-foliage-plants' => 'Foliage houseplants', 'large-houseplants' => 'Large houseplants', 'carnivorous-houseplants' => 'Carnivorous plants', 'indoor-houseplant-pots' => 'Houseplant pots']];
        $citrus = ['Citrus trees', $med.'citrus-trees-and-plants', $med.'citrus-trees-and-plants/', ['lemon-trees' => 'Lemon trees', 'lime-trees' => 'Lime trees', 'orange-trees' => 'Orange trees']];

        $columns = match ($label) {
            'All plants' => [
                [['Spring bedding', $bed.'spring-bedding-plants', $bed.'spring-bedding-plants/', ['begonia-plants' => 'Begonias', 'busy-lizzie' => 'Busy Lizzies', 'fuchsia-plants-and-fuchsia-trees' => 'Fuchsias', 'gazania-plants' => 'Gazanias', 'geranium-plants' => 'Geraniums', 'lobelia' => 'Lobelia', 'osteospermum' => 'Osteospermum', 'petunia-surfinia' => 'Surfinias and petunias']]],
                [['Autumn bedding', $bed.'autumn-bedding-plants', $bed.'autumn-bedding-plants/', ['pansy-plants' => 'Pansies', 'primrose-plants' => 'Primroses', 'viola-plants' => 'Violas']],
                    ['More bedding', self::GP.'bedding-plants', $bed, ['garden-ready-bedding-plants' => 'Garden ready bedding', 'pro-plug-plants' => 'Pro plug plants', 'pre-planted-hanging-baskets/summer-pre-planted-hanging-baskets-and-pots' => 'Summer hanging baskets', 'pre-planted-hanging-baskets/winter-pre-planted-hanging-baskets-and-pots' => 'Winter hanging baskets']]],
                [['Plants by use', self::GP.'popular-garden-plants', $pop, ['border-plants' => 'Border plants', 'plants-for-containers' => 'Containers', 'plants-for-cutting' => 'Cutting', 'drought-tolerant-plants' => 'Drought tolerant', 'ground-cover-plants' => 'Ground cover', 'plants-for-hanging-baskets' => 'Hanging baskets', 'instant-impact-plants' => 'Instant impact', 'low-maintenance-plants' => 'Low maintenance', 'patio-plants' => 'Patio plants', 'shade-loving-plants' => 'Shade loving']]],
                [['Climbers', self::GP.'climbing-plants', self::GP.'climbing-plants/', ['clematis-plants' => 'Clematis', 'honeysuckle-plants' => 'Honeysuckle', 'jasmine' => 'Jasmine', 'passion-flowers' => 'Passion flowers', 'wisteria-plants' => 'Wisteria']],
                    ['More plants', null, self::GP, ['pond-plants' => 'Pond plants', 'perennial-plants-and-flowers' => 'Perennials', 'garden-bulbs' => 'Bulbs', 'roses' => 'Roses']]],
                [$house],
            ],
            'Perennials' => [
                [['Most popular', null, $per, ['hellebore-plants' => 'Hellebores', 'agapanthus-plants' => 'Agapanthus', 'perennial-geranium-plants' => 'Hardy geraniums', 'peony-plants' => 'Peonies', 'echinacea-plants' => 'Echinacea']]],
                [['More perennials', null, $per, ['chrysanthemum-plants' => 'Chrysanthemums', 'fern-plants' => 'Ferns', 'gerbera-plants' => 'Gerberas', 'perennial-plants' => 'Perennial plants']]],
                [['Plants by use', self::GP.'popular-garden-plants', $pop, ['border-plants' => 'Border plants', 'plants-for-cutting' => 'Cutting', 'drought-tolerant-plants' => 'Drought tolerant', 'ground-cover-plants' => 'Ground cover', 'shade-loving-plants' => 'Shade loving']]],
            ],
            'Bulbs' => [
                [['Spring flowering', $bulb.'spring-flowering-bulbs', $bulb.'spring-flowering-bulbs/', ['tulip-bulbs' => 'Tulips', 'daffodil-and-narcissi-bulbs' => 'Daffodils and narcissi', 'allium-bulbs' => 'Alliums', 'crocus-bulbs' => 'Crocus', 'hyacinth-bulbs' => 'Hyacinths']]],
                [['More spring bulbs', null, $bulb.'spring-flowering-bulbs/', ['snowdrop-bulbs' => 'Snowdrops', 'fritillaria-bulbs' => 'Fritillaria', 'other-spring-flowering-bulbs' => 'Other spring bulbs', 'spring-bulb-collections' => 'Spring bulb collections']]],
                [['Summer flowering', $bulb.'summer-flowering-bulbs', $bulb.'summer-flowering-bulbs/', ['dahlia-tubers' => 'Dahlias', 'lily-bulbs' => 'Lilies', 'begonia-tubers' => 'Begonias', 'other-summer-flowering-bulbs' => 'Other summer bulbs']]],
                [['Easy planting', null, $bulb, ['drop-in-bulb-pods' => 'Drop in bulb pods']]],
            ],
            'Roses' => [
                [['Roses by type', null, self::GP.'roses/', ['bush-and-shrub-roses' => 'Bush and shrub roses', 'climbing-roses' => 'Climbing roses', 'standard-roses' => 'Standard roses']]],
                [['Bare root or potted', null, self::GP.'roses/', ['bare-root-roses' => 'Bare root roses', 'potted-roses' => 'Potted roses']]],
                [['Roses with meaning', null, self::GP.'roses/', ['celebration-roses' => 'Celebration roses', 'charity-roses' => 'Charity roses', 'memorial-roses' => 'Memorial roses']]],
            ],
            'Trees & shrubs' => [
                [['Garden trees', self::TS.'garden-trees', self::TS.'garden-trees/', ['evergreen-trees' => 'Evergreen trees', 'flowering-cherry' => 'Flowering cherry', 'japanese-acer-trees' => 'Japanese acers', 'ornamental-trees' => 'Ornamental trees', 'standard-trees-and-plants' => 'Standard trees']], $citrus],
                [['Garden shrubs', self::TS.'garden-shrubs', self::TS.'garden-shrubs/', ['buddleia-plants-and-bushes' => 'Buddleia', 'daphne-plants' => 'Daphne', 'evergreen-shrubs' => 'Evergreen shrubs', 'flowering-shrubs' => 'Flowering shrubs', 'hibiscus-plants' => 'Hibiscus', 'hydrangea-plants' => 'Hydrangeas', 'lavender-plants' => 'Lavender', 'lilac-plants-and-trees' => 'Lilac', 'magnolia-plants' => 'Magnolias', 'ornamental-grasses' => 'Ornamental grasses', 'ornamental-shrubs' => 'Ornamental shrubs', 'rhododendron-plants' => 'Rhododendrons']]],
                [['Mediterranean', self::TS.'mediterranean-plants-for-uk-gardens', $med, ['bamboo-plants-and-trees' => 'Bamboo', 'banana-plants-and-trees' => 'Banana plants', 'bay-trees' => 'Bay trees', 'callistemon-plants' => 'Callistemon', 'cordyline-plants' => 'Cordyline', 'italian-cypress-trees' => 'Italian cypress', 'mediterranean-flowering-plants-and-shrubs' => 'Flowering plants', 'oleander-plants' => 'Oleander', 'olive-trees' => 'Olive trees', 'palm-trees' => 'Palm trees']]],
                [['Bare root hedging', $hedge.'bare-root-hedging-plants', $hedge.'bare-root-hedging-plants/', ['beech-hedging-plants' => 'Beech', 'bird-cherry-hedging-plants' => 'Bird cherry', 'blackthorn-hedging-plants' => 'Blackthorn', 'dog-rose-hedging-plants' => 'Dog rose', 'field-maple-hedging-plants' => 'Field maple', 'hawthorn-hedging-plants' => 'Hawthorn', 'hazel-hedging-plants' => 'Hazel', 'hornbeam-hedging-plants' => 'Hornbeam', 'mixed-native-hedging' => 'Mixed native', 'privet-hedging-plants' => 'Privet']]],
                [['More hedging', self::TS.'hedging-plants', $hedge, ['instant-hedging' => 'Instant hedging', 'potted-hedging' => 'Potted hedging']],
                    ['Make a statement', null, self::TS, ['statement-plants' => 'Statement plants', 'topiary' => 'Topiary']]],
            ],
            'Fruit & veg' => [
                [['Fruit trees', self::FV.'fruit-trees', self::FV.'fruit-trees/', ['apple-trees' => 'Apple trees', 'apricot-trees' => 'Apricot trees', 'cherry-trees' => 'Cherry trees', 'peach-trees' => 'Peach trees', 'pear-trees' => 'Pear trees', 'plum-trees' => 'Plum trees']]],
                [['More fruit trees', null, self::FV.'fruit-trees/', ['bare-root-fruit-trees' => 'Bare root fruit trees', 'potted-fruit-trees' => 'Potted fruit trees', 'duo-and-family-fruit-trees' => 'Duo and family trees']]],
                [['Fruit bushes', self::FV.'fruit-bushes', self::FV.'fruit-bushes/', ['strawberry-plants' => 'Strawberries', 'raspberry-plants' => 'Raspberries', 'blackberry-plants-and-other-berries' => 'Blackberries and more', 'currant-bushes' => 'Currants', '/grow-your-own-fruit-and-veg/superfruit-plants' => 'Superfruit']]],
                [['Veg and herbs', null, self::FV, ['vegetable-plants' => 'Vegetable plants', 'tomato-plants' => 'Tomato plants', 'seed-potatoes' => 'Seed potatoes', 'herb-plants' => 'Herbs']]],
            ],
            'Houseplants' => [[$house], [$citrus], [['Plant care', null, $ol, ['pots-and-planters' => 'Pots and planters', 'compost' => 'Compost', 'feeds-and-fertilisers' => 'Feeds and fertilisers']]]],
            'Pots & garden' => [
                [['Garden tools', $ol.'garden-tools', $ol.'garden-tools/', ['lawnmowers' => 'Lawnmowers', 'garden-strimmers-and-trimmers' => 'Strimmers and trimmers', 'garden-trolleys-and-hand-trucks' => 'Trolleys and hand trucks', 'the-handy' => 'The Handy', 'webb-garden-power' => 'Webb Garden Power', 'other-tools' => 'Other tools']]],
                [['Protect and water', $ol.'plant-protection-and-pest-control', $care, ['cold-frames-and-frost-protection' => 'Frost protection', 'garden-pest-control' => 'Pest control', 'organic-gardening' => 'Organic gardening', 'tree-stakes-and-ties' => 'Tree stakes and ties', 'water-butts-sprinklers-and-hoses' => 'Water butts and hoses']]],
                [['Feed and grow', null, $ol, ['compost' => 'Compost', 'feeds-and-fertilisers' => 'Feeds and fertilisers', 'grass-seed-and-lawncare' => 'Grass seed and lawn care']]],
                [['Pots and outdoors', null, $ol, ['pots-and-planters' => 'Pots and planters', 'hanging-baskets' => 'Hanging baskets', 'garden-furniture' => 'Garden furniture', 'bird-feeders-and-feed' => 'Bird feeders and feed']]],
                [['Gifts', $ol.'gifts', $ol.'gifts/', ['gift-wrapped-plants' => 'Gift wrapped plants', 'books' => 'Books', 'christmas' => 'Christmas', 'christmas/christmas-gifts' => 'Christmas gifts', 'christmas/trees-wreaths-garlands-and-plants' => 'Trees and wreaths']]],
            ],
        };

        return array_map(fn (array $column): array => array_map(fn (array $g): array => [
            'title' => $g[0],
            'url' => $g[1] ? self::YG.$g[1] : null,
            'links' => array_map(fn (string $page, string $name): array => ['label' => $name, 'url' => self::YG.(str_starts_with($page, '/') ? $page : $g[2].$page)], array_keys($g[3]), $g[3]),
        ], $column), $columns);
    }

    private static function image(string $image): string
    {
        return str_starts_with($image, 'images/') ? asset($image) : "https://s3.amazonaws.com/YouGarden/Web/500x500/{$image}.jpg";
    }
}
