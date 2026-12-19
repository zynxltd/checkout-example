<?php

namespace App\Support;

/**
 * Data for the /new, /christmas and /sale campaign landings (resources/views/demo/partials/campaign-landing.blade.php).
 *
 * New + Christmas lines mirror yougarden.com (names, prices, RRPs, product photos on the YouGarden S3 bucket).
 * Each product is normalised to one card shape so the three pages share a template, CSS and JS.
 */
class CampaignLanding
{
    /** Demo basket SKUs — Quick View "Add to basket" needs a SKU the demo cart knows. */
    private const DEMO_SKUS = ['401842', '402156', '403891', '404220', '510317', '404221', '501004'];

    public static function s3(string $code): string
    {
        return 'https://s3.amazonaws.com/YouGarden/Web/500x500/'.$code.'.jpg';
    }

    /**
     * One card shape for every campaign page.
     *
     * @param  array<string, mixed>  $p
     * @return array<string, mixed>
     */
    public static function card(array $p, int $index): array
    {
        $price = (float) ($p['price'] ?? 0);
        $was = isset($p['was']) && (float) $p['was'] > $price ? (float) $p['was'] : null;
        $discount = (int) ($p['discount'] ?? ($was ? floor((1 - $price / $was) * 100) : 0));
        $ratingSource = $p['live_url'] ?? $p['url'] ?? null;
        if (empty($p['rating']) && ($live = ProductRatings::forUrl($ratingSource))) {
            $p['rating'] = $live['rating'];
            $p['reviews'] = $live['reviews'];
        }

        return [
            'name' => (string) $p['name'],
            'url' => (string) ($p['url'] ?? route('demo.pdp')),
            'image' => (string) $p['image'],
            'price' => $price,
            'price_label' => (string) ($p['price_label'] ?? 'Just'),
            'was_price' => $was,
            'save' => $was ? round($was - $price, 2) : 0,
            'discount' => $discount,
            'rating' => isset($p['rating']) ? (float) $p['rating'] : null,
            'reviews' => isset($p['reviews']) ? (int) $p['reviews'] : null,
            'out_of_stock' => ! empty($p['out_of_stock']),
            'low_stock' => ! empty($p['low_stock']),
            'flag' => $p['flag'] ?? null,          // ['label' => 'New', 'tone' => 'new|best|xmas|gift|dark']
            'meta' => $p['meta'] ?? null,          // small line above the title, e.g. "Added this week"
            'tags' => array_values($p['tags'] ?? []),
            'attrs' => $p['attrs'] ?? [],
            'order' => $index,
            'live_path' => (string) $ratingSource,
            'sku' => (string) ($p['sku'] ?? self::DEMO_SKUS[$index % count(self::DEMO_SKUS)]),
            'variant' => (string) ($p['variant'] ?? '1 × item'),
            'blurb' => (string) ($p['blurb'] ?? ''),
            'description' => (string) ($p['description'] ?? ''),
            'gallery' => $p['gallery'] ?? [['image' => (string) $p['image'], 'alt' => (string) $p['name']]],
            'features' => $p['features'] ?? null,
        ];
    }

    /** @return array<string, mixed> */
    public static function newArrivals(): array
    {
        $rows = [
            // code, name, path, label, price, rrp, tags, added
            ['510424', "Hydrangea paniculata 'Littlelight' Standard", '/item-p-510424/hydrangea-paniculata-littlelight-standard', 'Just', 39.99, 44.99, ['trees'], 'This week'],
            ['630411', 'Gladioli Summer Collection', '/item-p-630411/gladioli-summer-collection', 'Just', 29.95, 49.95, ['bulbs'], 'This week'],
            ['PA130790', 'Aegean Planter Bowl - Powder Blue', '/item-s-pa130790/aegean-planter-bowl--powder-blue', 'From', 14.99, 29.98, ['pots'], 'This week'],
            ['511778', "Magnolia 'Meganolia'", '/item-p-511778/magnolia-meganolia', 'Just', 39.99, 69.99, ['trees'], 'This week'],
            ['630405', "Dahlia 'Duet'", '/item-p-630405/dahlia-duet', 'Just', 9.99, 12.99, ['bulbs'], 'Last week'],
            ['PA130792', 'Honey Pot Planters - Cream', '/item-s-pa130792/honey-pot-planters--cream', 'From', 9.99, 19.98, ['pots'], 'Last week'],
            ['780299', "Harkness Rose 'Parkinson's Resilience'", '/item-p-780299/harkness-rose-parkinsons-resilience', 'Just', 30.99, null, ['roses'], 'Last week'],
            ['630170', "Scadoxus multiflorus 'Blood Lily'", '/item-p-630170/scadoxus-multiflorus-blood-lily', 'Just', 12.99, 14.99, ['bulbs'], 'Last week'],
            ['340027', "Avocado Tree 'Hass'", '/item-p-340027/avocado-tree-hass', 'Just', 39.99, 49.99, ['trees'], 'This month'],
            ['630410', "Gladioli 'Wine and Roses'", '/item-p-630410/gladioli-wine-and-roses', 'Just', 9.99, null, ['bulbs'], 'This month'],
            ['120073', 'Four Tier Greenhouse', '/item-p-120073/four-tier-greenhouse', 'Just', 29.99, null, ['kit'], 'This month'],
            ['580049', 'Hosta Bare Root Collection', '/item-p-580049/hosta-bare-root-collection', 'Just', 12.99, 14.99, ['bulbs'], 'This month'],
            ['630403', "Begonia 'Picotee' Mixed", '/item-p-630403/begonia-picotee-mixed', 'Just', 9.99, 12.99, ['bulbs'], 'This month'],
            ['630404', "Nerine bowdenii 'Pink'", '/item-p-630404/nerine-bowdenii-pink', 'Just', 12.99, 14.99, ['bulbs'], 'This month'],
            ['630409', "Gladioli 'Prima Verde'", '/item-p-630409/gladioli-prima-verde', 'Just', 9.99, null, ['bulbs'], 'This month'],
            ['120121', 'Four Tier Garden Shelf', '/item-p-120121/four-tier-garden-shelf', 'Just', 17.99, null, ['kit'], 'This month'],
        ];

        $products = array_map(static function (array $r, int $i): array {
            [$code, $name, $path, $label, $price, $rrp, $tags, $added] = $r;
            $tags[] = $added === 'This week' ? 'week' : 'earlier';

            return self::card([
                'name' => $name,
                'url' => route('demo.pdp'),
                'live_url' => $path,
                'image' => self::s3($code),
                'price_label' => $label,
                'price' => $price,
                'was' => $rrp,
                'tags' => $tags,
                'flag' => ['label' => 'New', 'tone' => 'new'],
                'meta' => 'Added '.strtolower($added),
                'blurb' => 'New to YouGarden this season.',
            ], $i);
        }, $rows, array_keys($rows));

        $count = count($products);

        return [
            'key' => 'new',
            'crumb' => 'New',
            'hero' => [
                'kicker' => 'Just landed',
                'title' => 'New in at YouGarden',
                'lede' => 'The latest plants, bulbs and garden kit to join the range, picked by our growers and ready to order now.',
                'cta' => 'Shop all '.$count.' new lines',
                'points' => ['Fresh additions every week', 'Free 30 day refund & replacement', 'Double guarantee on hardy plants'],
                'mosaic' => [self::s3('510424'), self::s3('630411'), self::s3('PA130790')],
            ],
            'cats_label' => 'Shop new by type',
            'cats' => [
                ['label' => 'All new', 'filter' => 'all', 'image' => self::s3('630411')],
                ['label' => 'This week', 'filter' => 'week', 'image' => self::s3('511778')],
                ['label' => 'Bulbs & tubers', 'filter' => 'bulbs', 'image' => self::s3('630405')],
                ['label' => 'Trees & shrubs', 'filter' => 'trees', 'image' => self::s3('510424')],
                ['label' => 'Roses', 'filter' => 'roses', 'image' => self::s3('780299')],
                ['label' => 'Pots & planters', 'filter' => 'pots', 'image' => self::s3('PA130792')],
                ['label' => 'Greenhouses', 'filter' => 'kit', 'image' => self::s3('120073')],
            ],
            'sort' => [
                ['value' => 'order', 'label' => 'Newest first'],
                ['value' => 'price-asc', 'label' => 'Price: low to high'],
                ['value' => 'price-desc', 'label' => 'Price: high to low'],
                ['value' => 'discount', 'label' => 'Biggest saving'],
            ],
            'grid_title' => 'All new arrivals',
            'products' => $products,
            'seo' => [
                'title' => 'New plants and garden products',
                'body' => [
                    'Our New range is where you will find every plant, bulb and product that has just joined YouGarden. From standard hydrangeas and magnolias to summer-flowering bulbs, roses and patio pots, each new line is chosen by our team for easy growing and reliable results in UK gardens.',
                    'New products are added every week, so check back often. Every order is covered by our free 30 day refund and replacement promise, and hardy plants come with our double guarantee.',
                ],
            ],
        ];
    }

    /** @return array<string, mixed> */
    public static function christmas(): array
    {
        $rows = [
            // code, name, path, price, rrp, tags, flag
            ['170020', 'Potted Norway Spruce Christmas Tree', '/item-p-170020/potted-norway-spruce-christmas-tree', 34.99, 39.99, ['trees'], ['Real tree', 'xmas']],
            ['170033', 'Fresh Christmas Wreath', '/item-p-170033/fresh-christmas-wreath', 24.99, 34.99, ['decor'], ['Fresh cut', 'xmas']],
            ['170061', 'Christmas Gift Wrapped Norway Spruce Tree', '/item-p-170061/christmas-gift-wrapped-norway-spruce-tree', 39.99, 52.99, ['trees', 'gifts'], ['Gift wrapped', 'gift']],
            ['161180', "Amaryllis 'Christmas Star' Growing Kit", '/item-p-161180/amaryllis-christmas-star-growing-kit', 12.99, 14.99, ['indoor', 'gifts'], ['Gift idea', 'gift']],
            ['511603', "Standard Holly Trees with Premium 'Pinecone' Planters", '/item-p-511603/standard-holly-trees-with-premium-pinecone-planters', 54.96, 99.96, ['trees'], ['Best seller', 'best']],
            ['160452', 'Snowflake Light Up Stakes - Warm White', '/item-p-160452/snowflake-light-up-stakes--warm-white', 14.99, 19.99, ['lights'], null],
            ['800362', "Christmas Cactus 'Quartet'", '/item-p-800362/christmas-cactus-quartet', 14.99, 19.99, ['indoor'], null],
            ['510818', "Christmas Flowering Camellia 'Yuletide'", '/item-p-510818/christmas-flowering-camellia-yuletide', 29.99, 34.99, ['indoor', 'gifts'], null],
            ['170068', 'Snowflake Curtain Lights - Warm White', '/item-p-170068/snowflake-curtain-lights--warm-white', 24.99, null, ['lights'], ['New', 'new']],
            ['160890', "Amaryllis 'Snow Queen' Complete Growing Kit", '/item-p-160890/amaryllis-snow-queen-complete-growing-kit', 12.99, 14.99, ['indoor', 'gifts'], ['Gift idea', 'gift']],
            ['160934', 'Canterbury Belles Classic LED String Lights', '/item-p-160934/canterbury-belles-classic-led-string-lights', 24.99, 34.99, ['lights'], null],
            ['600583', 'Amaryllis Bulb Collection', '/item-p-600583/amaryllis-bulb-collection', 29.97, 44.97, ['indoor'], ['New', 'new']],
            ['170067', 'InLit Sparkly Artificial Fir Tree, 85cm Tall', '/item-p-170067/inlit-sparkly-artificial-fir-tree-85cm-tall', 19.99, 24.99, ['lights', 'decor'], ['New', 'new']],
            ['170070', 'InLit Spinning DecoBauble - Ruby', '/item-p-170070/inlit-spinning-decobauble--ruby', 22.99, 24.99, ['decor', 'lights'], ['New', 'new']],
            ['790440', "Gift Wrapped Harkness Rose 'Season's Greetings'", '/item-p-790440/gift-wrapped-harkness-rose-seasons-greetings', 29.99, null, ['gifts'], ['Gift wrapped', 'gift']],
            ['160906', 'Christmas Tree Stand', '/item-p-160906/christmas-tree-stand', 9.99, 29.99, ['trees', 'decor'], null],
        ];

        $products = array_map(static function (array $r, int $i): array {
            [$code, $name, $path, $price, $rrp, $tags, $flag] = $r;

            return self::card([
                'name' => $name,
                'url' => route('demo.pdp'),
                'live_url' => $path,
                'image' => self::s3($code),
                'price_label' => 'Just',
                'price' => $price,
                'was' => $rrp,
                'tags' => $tags,
                'flag' => $flag ? ['label' => $flag[0], 'tone' => $flag[1]] : null,
                'blurb' => 'Order by Friday 18 December for Christmas delivery.',
            ], $i);
        }, $rows, array_keys($rows));

        return [
            'key' => 'christmas',
            'crumb' => 'Christmas',
            'hero' => [
                'kicker' => 'The Christmas Shop',
                'title' => 'Bring Christmas magic home',
                'lede' => 'Real potted trees, fresh wreaths, festive lights and gifts that keep on growing long after the decorations come down.',
                'cta' => 'Shop Christmas',
                'points' => ['Order by Fri 18 Dec for Christmas delivery', 'Gift wrapping on selected lines', 'Free 30 day refund & replacement'],
                'mosaic' => [self::s3('170020'), self::s3('170033'), self::s3('161180')],
                'deadline' => '2026-12-18',
                'deadline_label' => 'Christmas delivery',
            ],
            'cats_label' => 'Shop Christmas by category',
            'cats' => [
                ['label' => 'All Christmas', 'filter' => 'all', 'image' => self::s3('170061')],
                ['label' => 'Real trees', 'filter' => 'trees', 'image' => self::s3('170020')],
                ['label' => 'Wreaths & decor', 'filter' => 'decor', 'image' => self::s3('170033')],
                ['label' => 'Festive lights', 'filter' => 'lights', 'image' => self::s3('170068')],
                ['label' => 'Indoor plants & bulbs', 'filter' => 'indoor', 'image' => self::s3('800362')],
                ['label' => 'Gifts', 'filter' => 'gifts', 'image' => self::s3('161180')],
            ],
            'sort' => [
                ['value' => 'order', 'label' => 'Recommended'],
                ['value' => 'price-asc', 'label' => 'Price: low to high'],
                ['value' => 'price-desc', 'label' => 'Price: high to low'],
                ['value' => 'discount', 'label' => 'Biggest saving'],
            ],
            'grid_title' => 'All Christmas',
            'products' => $products,
            'seo' => [
                'title' => 'Christmas trees, wreaths, lights and gifts',
                'body' => [
                    'Christmas is the season to slow down, celebrate and fill your home with warmth. Our Christmas Shop brings together real potted Norway spruce trees you can plant out in the new year, fresh-cut wreaths for the front door, festive lights for windows and gardens, and flowering gifts like amaryllis and Christmas cactus.',
                    'Order by Friday 18 December for delivery before Christmas. Selected trees and roses arrive gift wrapped, and every order is covered by our free 30 day refund and replacement promise.',
                ],
            ],
        ];
    }

    /**
     * Category page (/perennial-plants-and-flowers) — same layout as the campaign pages, plus
     * a breadcrumb trail and "Refine" dropdowns (position, flowering season, colour).
     *
     * @return array<string, mixed>
     */
    public static function perennials(): array
    {
        $rows = [
            // code, name, path, label, price, % off (live), group, position, season, colour, new
            ['PA153', "Geranium 'Rozanne' - RHS Plant of the Centenary", '/item-s-pa153/geranium-rozanne--rhs-plant-of-the-centenary', 'From', 9.99, 33, 'geraniums', ['sun', 'part'], ['summer', 'autumn'], ['blue'], false],
            ['PA561464', "Hellebore 'Christmas Carol'", '/item-s-pa561464/hellebore-christmas-carol', 'From', 14.99, 11, 'hellebores', ['part', 'shade'], ['winter'], ['white'], true],
            ['PA017', "Agapanthus 'Poppin' Purple'", '/item-s-pa017/agapanthus-poppin-purple', 'From', 12.99, 35, 'agapanthus', ['sun'], ['summer'], ['blue'], false],
            ['580104', "Echinacea 'Breeders' Mix", '/item-p-580104/echinacea-breeders-mix', 'Just', 9.99, 23, 'summer', ['sun'], ['summer', 'autumn'], ['pink', 'yellow', 'mixed'], false],
            ['561309', "Hellebore 'Double Ellen' Collection", '/item-p-561309/hellebore-double-ellen-collection', 'Just', 34.94, 41, 'hellebores', ['part', 'shade'], ['winter', 'spring'], ['mixed'], false],
            ['580158', "Hosta 'Red Ninja'", '/item-p-580158/hosta-red-ninja', 'Just', 19.99, 0, 'hostas', ['part', 'shade'], ['summer'], ['foliage'], true],
            ['PA185', "Imperata 'Red Baron' - Blood Grass", '/item-s-pa185/imperata-red-baron--blood-grass', 'From', 4.99, 70, 'ferns', ['sun', 'part'], ['foliage'], ['red'], false],
            ['561379', "'Perfect Poppy' Papaver Collection", '/item-p-561379/perfect-poppy-papaver-collection', 'Just', 12.97, 56, 'summer', ['sun'], ['summer'], ['pink', 'red', 'mixed'], true],
            ['PA021', "Allium 'Purple Sensation'", '/item-s-pa021/allium-purple-sensation', 'From', 4.99, 33, 'summer', ['sun'], ['spring', 'summer'], ['purple'], false],
            ['PA015', "Agapanthus 'Fireworks'", '/item-s-pa015/agapanthus-fireworks', 'From', 12.99, 35, 'agapanthus', ['sun'], ['summer'], ['blue', 'white'], false],
            ['561373', 'Prolific Copper Shield Fern', '/item-p-561373/prolific-copper-shield-fern', 'Just', 4.99, 66, 'ferns', ['part', 'shade'], ['foliage'], ['foliage'], true],
            ['PA147', "Geranium 'Storm Cloud'", '/item-s-pa147/geranium-storm-cloud', 'From', 9.99, 33, 'geraniums', ['sun', 'part'], ['summer'], ['purple'], false],
            ['561390', "Lupin 'Manhattan Lights'", '/item-p-561390/lupin-manhattan-lights', 'Just', 7.99, 38, 'summer', ['sun'], ['summer'], ['yellow', 'purple'], true],
            ['PA106', 'Creeping Carpet Phlox Collection', '/item-s-pa106/creeping-carpet-phlox-collection', 'From', 9.99, 37, 'summer', ['sun'], ['spring'], ['pink', 'purple', 'mixed'], false],
            ['PA457', "Hosta 'Party Streamers'", '/item-s-pa457/hosta-party-streamers', 'From', 12.99, 35, 'hostas', ['part', 'shade'], ['summer'], ['foliage'], false],
            ['PA571', "Geum 'Orange Pumpkin'", '/item-s-pa571/geum-orange-pumpkin', 'From', 11.99, 30, 'summer', ['sun', 'part'], ['spring', 'summer'], ['orange'], false],
            ['580157', 'Daylily Rainbow Collection', '/item-p-580157/daylily-rainbow-collection', 'Just', 12.99, 13, 'summer', ['sun'], ['summer'], ['mixed'], true],
            ['PA122', "Colourful Dryopteris 'Jurassic Gold'", '/item-s-pa122/colourful-dryopteris-jurassic-gold', 'From', 6.99, 50, 'ferns', ['part', 'shade'], ['foliage'], ['foliage'], false],
            ['PA229', "Ophiopogon 'Black Dragon Grass'", '/item-s-pa229/ophiopogon-black-dragon-grass', 'From', 11.99, 30, 'ferns', ['sun', 'part'], ['foliage'], ['foliage'], false],
            ['580107', "Gypsophila paniculata 'Baby's Breath'", '/item-p-580107/gypsophila-paniculata-babys-breath', 'Just', 9.99, 23, 'summer', ['sun'], ['summer'], ['white'], false],
        ];

        $products = array_map(static function (array $r, int $i): array {
            [$code, $name, $path, $label, $price, $pct, $group, $pos, $season, $colour, $isNew] = $r;
            $was = $pct > 0 ? round($price / (1 - $pct / 100), 2) : null;

            return self::card([
                'name' => $name,
                'url' => route('demo.pdp'),
                'live_url' => $path,
                'image' => self::s3($code),
                'price_label' => $label,
                'price' => $price,
                'was' => $was,
                'discount' => $pct,
                'tags' => [$group],
                'attrs' => ['position' => $pos, 'season' => $season, 'colour' => $colour],
                'flag' => $isNew ? ['label' => 'New', 'tone' => 'new'] : null,
                'blurb' => 'Hardy perennial: comes back year after year.',
            ], $i);
        }, $rows, array_keys($rows));

        return [
            'key' => 'category',
            'crumb' => 'Perennial Plants & Flowers',
            'crumbs' => [
                ['label' => 'Home', 'url' => route('demo.home')],
                ['label' => 'Garden Plants', 'url' => route('demo.listing.garden-plants')],
            ],
            'hero' => [
                'kicker' => 'Garden Plants',
                'title' => 'Perennial Plants & Flowers',
                'lede' => 'Beautiful perennials for a colourful, low-maintenance garden: dependable plants that come back bigger and better every year.',
                'cta' => 'Shop all '.count($products).' perennials',
                'points' => ['Hardy in UK gardens', 'Double guarantee on hardy plants', 'Free 30 day refund & replacement'],
                'mosaic' => [self::s3('PA153'), self::s3('561309'), self::s3('PA017')],
            ],
            'cats_label' => 'Shop perennials by type',
            'cats' => [
                ['label' => 'All perennials', 'filter' => 'all', 'image' => self::s3('PA106')],
                ['label' => 'Hellebores', 'filter' => 'hellebores', 'image' => self::s3('PA561464')],
                ['label' => 'Agapanthus', 'filter' => 'agapanthus', 'image' => self::s3('PA017')],
                ['label' => 'Hardy geraniums', 'filter' => 'geraniums', 'image' => self::s3('PA153')],
                ['label' => 'Hostas', 'filter' => 'hostas', 'image' => self::s3('580158')],
                ['label' => 'Ferns & grasses', 'filter' => 'ferns', 'image' => self::s3('PA122')],
                ['label' => 'Summer colour', 'filter' => 'summer', 'image' => self::s3('580104')],
            ],
            'refine' => [
                ['id' => 'position', 'label' => 'Position', 'options' => ['sun' => 'Full sun', 'part' => 'Partial shade', 'shade' => 'Shade']],
                ['id' => 'season', 'label' => 'Season of interest', 'options' => ['winter' => 'Winter', 'spring' => 'Spring', 'summer' => 'Summer', 'autumn' => 'Autumn', 'foliage' => 'Year-round foliage']],
                ['id' => 'colour', 'label' => 'Colour', 'options' => ['blue' => 'Blue', 'purple' => 'Purple', 'pink' => 'Pink', 'red' => 'Red', 'orange' => 'Orange', 'yellow' => 'Yellow', 'white' => 'White', 'mixed' => 'Mixed', 'foliage' => 'Foliage']],
            ],
            'sort' => [
                ['value' => 'order', 'label' => 'Popularity'],
                ['value' => 'price-asc', 'label' => 'Price: low to high'],
                ['value' => 'price-desc', 'label' => 'Price: high to low'],
                ['value' => 'discount', 'label' => 'Biggest saving'],
                ['value' => 'name', 'label' => 'Name A–Z'],
            ],
            'grid_title' => 'All perennials',
            'products' => $products,
            'seo' => [
                'title' => 'Hardy perennial plants for UK gardens',
                'body' => [
                    'Perennials are the backbone of any well-planned garden. These dependable plants return year after year, filling borders, beds and containers with long-lasting colour, shape and texture. Whether you love classic cottage garden perennials or prefer bold, architectural varieties, there is a perennial plant for every space, style and skill level.',
                    'Many hardy perennials thrive in typical UK conditions, shrugging off cold winters and bursting back into life each spring. Long-flowering perennials such as hardy geraniums keep borders vibrant through summer, hellebores brighten the darkest months, and shade-lovers like hostas and ferns bring texture to tricky corners. Every plant is selected for reliability, performance and ease of care.',
                ],
            ],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $deals  DemoController::sale() deals
     * @return array<string, mixed>
     */
    public static function sale(array $deals): array
    {
        $products = array_map(static function (array $d, int $i): array {
            return self::card(array_merge($d, [
                'price' => $d['price_value'] ?? 0,
                'price_label' => $d['price_label'] ?? 'Just',
                'was' => $d['was_price'] ?? null,
                'discount' => $d['discount'] ?? 0,
                'tags' => $d['categories'] ?? [],
                'flag' => ! empty($d['bestseller']) ? ['label' => 'Best seller', 'tone' => 'best'] : null,
            ]), $i);
        }, $deals, array_keys($deals));

        $maxOff = max(array_map(static fn ($p) => (int) $p['discount'], $products) ?: [0]);
        $images = array_column($products, 'image');

        return [
            'key' => 'sale',
            'crumb' => 'Sale',
            'hero' => [
                'kicker' => 'Sale now on',
                'title' => 'Up to '.$maxOff.'% off',
                'lede' => 'Garden favourites, best sellers and end-of-line plants at their lowest prices, while stocks last.',
                'cta' => 'Shop all '.count($products).' offers',
                'points' => ['Limited stock at these prices', 'Free 30 day refund & replacement', 'Double guarantee on hardy plants'],
                'mosaic' => array_slice($images, 0, 3),
            ],
            'cats_label' => 'Shop the sale',
            'cats' => [
                ['label' => 'All offers', 'filter' => 'all', 'image' => $images[0] ?? ''],
                ['label' => 'Best sellers', 'filter' => 'bestsellers', 'image' => $images[1] ?? ''],
                ['label' => 'Garden plants', 'filter' => 'garden', 'image' => $images[2] ?? ''],
                ['label' => 'Fruit', 'filter' => 'fruit', 'image' => $images[3] ?? ''],
                ['label' => 'Bare root', 'filter' => 'bare-root', 'image' => $images[8] ?? ''],
                ['label' => 'Clearance', 'filter' => 'clearance', 'image' => $images[5] ?? ''],
            ],
            'sort' => [
                ['value' => 'discount', 'label' => 'Biggest saving'],
                ['value' => 'order', 'label' => 'Recommended'],
                ['value' => 'price-asc', 'label' => 'Price: low to high'],
                ['value' => 'price-desc', 'label' => 'Price: high to low'],
                ['value' => 'rating', 'label' => 'Top rated'],
            ],
            'grid_title' => 'All sale offers',
            'products' => $products,
            'seo' => [
                'title' => 'Garden plant sale',
                'body' => [
                    'Shop the YouGarden sale for reduced prices on perennials, shrubs, roses, fruit and outdoor living. Our sale includes customer favourites alongside clearance lines, so popular plants can sell out quickly.',
                    'Sale plants come with the same quality promise as the rest of the range: a free 30 day refund and replacement, and our double guarantee on hardy plants.',
                ],
            ],
        ];
    }

    /**
     * Every home page product under £5, £10 or £20 (App\Support\HomeProducts), full price and sale together, cheapest first.
     *
     * @return array<string, mixed>
     */
    public static function shopByPrice(int $max): array
    {
        $types = ['bulbs' => 'Bulbs', 'perennials' => 'Perennials', 'fruit-trees' => 'Fruit trees', 'christmas' => 'Christmas', 'new' => 'New in', 'sale' => 'Sale'];
        $found = [];
        foreach (HomeProducts::TABS as $tab => $rows) {
            foreach ($rows as $sku => [$name, $price, $was, $code, $path, $variant]) {
                $sku = (string) $sku;
                [$from, $label, $off, $rating, $reviews] = HomeProducts::CARDS[$sku] ?? [$price, 'Just', $was ? (int) floor((1 - $price / $was) * 100) : null, null, null];
                if ($from >= $max) {
                    continue;
                }
                $found[$sku] ??= [
                    'sku' => $sku,
                    'name' => $name,
                    'url' => 'https://www.yougarden.com'.$path,
                    'image' => self::s3($code),
                    'price' => $from,
                    'price_label' => $label,
                    'was' => $off ? $was : null,
                    'discount' => (int) $off,
                    'rating' => $reviews ? $rating : null,
                    'reviews' => $reviews ?: null,
                    'variant' => $variant,
                    'tags' => [],
                ];
                $found[$sku]['tags'][] = $tab;
            }
        }
        usort($found, static fn (array $a, array $b): int => $a['price'] <=> $b['price']);
        $products = array_map(static fn (array $p, int $i): array => self::card($p, $i), $found, array_keys($found));

        $cats = [['label' => 'Everything', 'filter' => 'all', 'image' => $products[0]['image'] ?? '']];
        foreach ($types as $tag => $label) {
            $inType = array_values(array_filter($products, static fn (array $p): bool => in_array($tag, $p['tags'], true)));
            if ($inType) {
                $cats[] = ['label' => $label, 'filter' => $tag, 'image' => $inType[intdiv(count($inType), 2)]['image']];
            }
        }

        return [
            'key' => 'category',
            'crumb' => 'Under £'.$max,
            'hero' => [
                'kicker' => 'Shop by price',
                'title' => 'Everything under £'.$max,
                'lede' => 'Plants, bulbs, trees and gifts from across the range, all under £'.$max.'.',
                'cta' => 'Shop all '.count($products),
                'points' => [],
                'mosaic' => array_slice(array_column($cats, 'image'), 1, 3),
            ],
            'cats_label' => 'Shop under £'.$max,
            'cats' => $cats,
            'sort' => [
                ['value' => 'order', 'label' => 'Price: low to high'],
                ['value' => 'price-desc', 'label' => 'Price: high to low'],
                ['value' => 'discount', 'label' => 'Biggest saving'],
                ['value' => 'rating', 'label' => 'Top rated'],
            ],
            'grid_title' => 'Everything under £'.$max,
            'products' => $products,
        ];
    }
}
