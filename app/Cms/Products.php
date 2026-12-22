<?php

namespace App\Cms;

use App\Http\Controllers\DemoController;
use App\Services\DemoCart;
use App\Support\CampaignLanding;
use App\Support\HomeMobileShop;
use App\Support\HomeProducts;
use App\Support\ProductRatings;
use Illuminate\Support\Str;

/**
 * Every product in the shop, one record each. The basket, home page, category pages and product pages all read from here,
 * so a price changed in the CMS changes everywhere. Defaults are gathered from the mock-up's existing data.
 */
class Products
{
    /** A product with nothing filled in. Also the shape a new CMS product starts from. */
    public const BLANK = [
        'sku' => '', 'name' => '', 'status' => 'live', 'categories' => [],
        'tagline' => '', 'image' => '', 'gallery' => [], 'vimeo_id' => '',
        'price' => 0.0, 'was_price' => null, 'variant' => '', 'in_stock' => true, 'variants' => [],
        'card_price' => null, 'card_label' => 'Just', 'card_discount' => null,
        'rating' => null, 'reviews' => null, 'popular_views' => null,
        'bullet_points' => [], 'features' => [],
        'description' => '', 'care' => '', 'tips' => '', 'delivery' => '',
        'planting_months' => [], 'flowering_months' => [], 'fruiting_months' => [],
        'also_bought' => [], 'handpicked' => [],
        'seo_title' => '', 'seo_description' => '',
    ];

    public const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    private const DELIVERY = "<p>Please allow us 3-5 working days to dispatch your order. When your order is dispatched, we'll send you another email with details of how to track it.</p>";

    /** sku => product, hidden ones included. @return array<array-key, array<string, mixed>> */
    public static function all(): array
    {
        return Cms::make()->remember('products', static function (): array {
            $all = self::defaults();
            foreach (Cms::make()->ids('product') as $sku) {
                if ($saved = Cms::make()->get('product/'.$sku)) {
                    $all[$sku] = ['sku' => (string) $sku] + $saved + self::BLANK;
                }
            }

            return $all;
        });
    }

    /** @return array<array-key, array<string, mixed>> */
    public static function live(): array
    {
        return Cms::make()->remember('products:live', static fn () => array_filter(self::all(), static fn (array $p): bool => $p['status'] === 'live'));
    }

    /** By SKU, pack SKU or yougarden.com code, in any case. @return array<string, mixed>|null */
    public static function find(string $code): ?array
    {
        $code = strtoupper($code);
        $sku = self::aliases()[$code] ?? $code;

        return self::all()[$sku] ?? null;
    }

    /** @param  array<string, mixed>  $p */
    public static function url(array $p): string
    {
        return route('demo.product', ['sku' => $p['sku'], 'slug' => Str::slug($p['name']) ?: 'product'], false);
    }

    /** The price, was price and pack the basket charges: the first pack in stock, or the product itself. @param array<string, mixed> $p @return array<string, mixed> */
    public static function mainPack(array $p): array
    {
        $packs = collect($p['variants']);

        return $packs->first(static fn ($v) => empty($v['out_of_stock'])) ?? $packs->first()
            ?? ['label' => $p['variant'], 'sku' => $p['sku'], 'price' => $p['price'], 'was_price' => $p['was_price'], 'out_of_stock' => ! $p['in_stock']];
    }

    /** @param array<string, mixed> $p */
    public static function inStock(array $p): bool
    {
        return $p['in_stock'] && empty(self::mainPack($p)['out_of_stock']);
    }

    /** Price line for a product card. @param array<string, mixed> $p @return array{price: float, label: string, was: ?float, off: ?int} */
    public static function cardPrice(array $p): array
    {
        $pack = self::mainPack($p);
        $price = (float) $pack['price'];
        $was = $pack['was_price'] && (float) $pack['was_price'] > $price ? (float) $pack['was_price'] : null;
        if ($p['card_price'] && (float) $p['card_price'] !== $price) {
            return ['price' => (float) $p['card_price'], 'label' => $p['card_label'] ?: 'From', 'was' => null, 'off' => $p['card_discount'] ?: null];
        }

        return ['price' => $price, 'label' => $p['card_label'] ?: 'Just', 'was' => $was, 'off' => $p['card_discount'] ?: ($was ? (int) floor((1 - $price / $was) * 100) : null)];
    }

    /**
     * Card for the category pages (CampaignLanding::card shape).
     *
     * @param  array<string, mixed>  $p
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    public static function card(array $p, int $index, array $extra = []): array
    {
        $c = self::cardPrice($p);

        return CampaignLanding::card($extra + [
            'sku' => $p['sku'], 'name' => $p['name'], 'url' => self::url($p), 'image' => $p['image'],
            'price' => $c['price'], 'price_label' => $c['label'], 'was' => $c['was'], 'discount' => (int) $c['off'],
            'rating' => $p['rating'], 'reviews' => $p['reviews'], 'out_of_stock' => ! self::inStock($p), 'tags' => $p['categories'],
        ], $index);
    }

    /** Basket entries: one for each pack. @return array<array-key, array<string, mixed>> */
    public static function basketEntries(): array
    {
        $entries = [];
        foreach (self::live() as $p) {
            $packs = $p['variants'] ?: [self::mainPack($p)];
            foreach ($packs as $v) {
                $price = (float) $v['price'];
                $club = round($price * 0.85, 2);
                if (isset($entries[(string) $v['sku']]) && (string) $v['sku'] !== (string) $p['sku']) {
                    continue; // also sold under a page of its own
                }
                $entries[(string) $v['sku']] = [
                    'sku' => (string) $v['sku'], 'name' => $p['name'], 'variant' => $v['label'], 'image' => $p['image'],
                    'price' => $price, 'was_price' => $v['was_price'] ? (float) $v['was_price'] : null,
                    'club_price' => $club, 'club_saving_per_unit' => round($price - $club, 2), 'url' => self::url($p),
                ];
            }
        }

        return $entries;
    }

    /** Everything the product page template needs. @param array<string, mixed> $p @return array<string, mixed> */
    public static function page(array $p): array
    {
        $main = self::mainPack($p);
        $packs = $p['variants'] ?: [$main];
        $live = LiveContent::all()[$p['sku']] ?? [];
        $variants = array_map(static fn (array $v): array => [
            'id' => 'ST'.$v['sku'], 'label' => $v['label'] ?: 'Each', 'sku' => (string) $v['sku'], 'display_sku' => (string) $v['sku'],
            'price' => (float) $v['price'], 'was_price' => $v['was_price'] ? (float) $v['was_price'] : null,
            'club_price' => round($v['price'] * 0.85, 2), 'out_of_stock' => ! empty($v['out_of_stock']) || ! $p['in_stock'],
            'despatch' => $v['despatch'] ?? '',
            'default' => $v['sku'] === $main['sku'],
        ], $packs);

        $gallery = $p['gallery'] ?: [['image' => $p['image'], 'alt' => $p['name']]];
        $gallery = array_map(static fn (array $g): array => [
            'image' => asset($g['image']), 'thumb' => asset(str_replace('/500x500/', '/100x100/', $g['image'])), 'alt' => $g['alt'] ?: $p['name'],
        ], $gallery);
        if ($p['vimeo_id']) {
            $poster = ($live['vimeo_id'] ?? null) === $p['vimeo_id'] ? ($live['video_poster'] ?? null) : null;
            array_splice($gallery, 1, 0, [['image' => $poster ?: $gallery[0]['image'], 'thumb' => $poster ?: $gallery[0]['thumb'], 'alt' => $p['name'].' video', 'type' => 'video', 'vimeo_id' => $p['vimeo_id']]]);
        }

        $sections = array_values(array_filter([
            ['id' => 'description', 'title' => 'Description', 'html' => $p['description'], 'open' => true],
            ['id' => 'top-tips', 'title' => 'Top Tips', 'html' => $p['tips']],
            ['id' => 'care', 'title' => 'Care Information', 'html' => $p['care']],
            ['id' => 'delivery', 'title' => 'Delivery Information', 'html' => $p['delivery'] ?: self::DELIVERY],
            $p['vimeo_id'] ? ['id' => 'video', 'title' => 'Videos', 'html' => '<p>Watch product and growing advice videos for '.e($p['name']).'.</p>'] : null,
        ], static fn (?array $s): bool => $s !== null && trim(strip_tags($s['html'])) !== ''));

        // No words of its own yet: facts that are true of every order, never made-up plant details
        if ($p['description'] === '') {
            array_unshift($sections, ['id' => 'description', 'title' => 'Description', 'open' => true, 'html' => '<p>'.e($p['name']).($main['label'] ? ', supplied as '.e($main['label']) : '').', delivered to your door by YouGarden.</p>']);
        }
        $points = $p['bullet_points'] ?: self::productHighlights($p, $main['label']);

        $calendar = null;
        if ($p['planting_months'] || $p['flowering_months'] || $p['fruiting_months']) {
            $season = static fn (string $id, array $months): array => ['id' => $id, 'ranges' => array_map(static function (string $m): array {
                $i = (int) array_search($m, self::MONTHS, true);

                return ['from' => $i, 'to' => $i];
            }, $months)];
            $calendar = ['months' => self::MONTHS, 'seasons' => array_values(array_filter([$season('planting', $p['planting_months']), $season('flowering', $p['flowering_months']), $season('fruiting', $p['fruiting_months'])], static fn (array $s): bool => $s['ranges'] !== []))];
        }

        $related = static fn (array $skus): array => array_values(array_filter(array_map(self::find(...), $skus), static fn (?array $r): bool => $r !== null && $r['status'] === 'live' && $r['sku'] !== $p['sku']));
        $picks = $related($p['handpicked']) ?: self::similar($p);
        $crumb = Categories::forProduct($p);

        return [
            'sku' => $p['sku'], 'title' => $p['name'], 'page_title' => $p['seo_title'] ?: $p['name'], 'seo_description' => $p['seo_description'] ?: $p['tagline'],
            'tagline' => $p['tagline'], 'rating' => $p['rating'], 'reviews' => $p['reviews'], 'popular_views' => $p['popular_views'], 'vimeo_id' => $p['vimeo_id'] ?: null,
            'badge' => $live['badge'] ?? '', 'preorder' => $live['preorder'] ?? '', 'size_guide' => ! empty($live['size_guide']) || self::isYoungPlant($p),
            'feefo_widget' => empty($live['reviews']) || empty($live['feefo']) ? null : array_combine(['kind', 'code'], explode(':', $live['feefo'])) + ['reviews' => (int) $live['reviews']],
            'variants' => $variants, 'gallery' => $gallery, 'breadcrumb' => $crumb, 'bullet_points' => $points,
            'features' => array_map(static fn (array $f): array => ['label' => $f['label'], 'img' => $f['image'] ? asset($f['image']) : '', 'html' => preg_replace('~\s+(?=(?:Height|Width|Spread|Depth):)~', '<br>', e($f['label']))], $p['features']),
            'plant_calendar' => $calendar, 'content_sections' => $sections,
            'also_bought' => array_map(static function (array $r): array {
                $v = self::mainPack($r);

                return ['sku' => $v['sku'], 'name' => $r['name'], 'variant' => $v['label'], 'price' => $v['price'], 'image' => asset($r['image']), 'url' => self::url($r)];
            }, $related($p['also_bought'])),
            'handpicked' => array_map(static function (array $r): array {
                $c = self::cardPrice($r);

                return ['name' => $r['name'], 'image' => $r['image'], 'url' => self::url($r), 'badge' => null, 'label' => $c['label'], 'price' => '£'.number_format($c['price'], 2), 'save' => $c['off'] ? $c['off'].'%' : ''];
            }, $picks),
        ];
    }

    /** Bedding, and anything sold as plugs or garden ready plants: these get the size guide. Not the hyacinth gift baskets. @param array<string, mixed> $p */
    private static function isYoungPlant(array $p): bool
    {
        return preg_match('~\bplugs?\b|garden ready~i', implode(' ', [$p['variant'], ...array_column($p['variants'], 'label')])) === 1
            || (! in_array('christmas', $p['categories'], true) && in_array((string) $p['sku'], Categories::skus('garden-plants/bedding-plants'), true));
    }

    /** Products that share a category, for "Handpicked for your garden". @param array<string, mixed> $p @return list<array<string, mixed>> */
    private static function similar(array $p): array
    {
        $same = array_filter(self::live(), static fn (array $r): bool => $r['sku'] !== $p['sku'] && self::inStock($r) && array_intersect($r['categories'], $p['categories']));

        return array_slice(array_values($same), 0, 10);
    }

    /** Code (pack SKU, yougarden.com code, picture code) => SKU. @return array<string, string> */
    private static function aliases(): array
    {
        return Cms::make()->remember('products:aliases', static function (): array {
            self::defaults();
            $aliases = Cms::make()->remember('products:default-aliases', static fn () => []);
            foreach (self::all() as $p) {
                foreach ($p['variants'] as $v) {
                    $aliases[strtoupper((string) $v['sku'])] = (string) $p['sku'];
                }
            }
            foreach (array_keys(self::all()) as $sku) {
                $aliases[strtoupper((string) $sku)] = (string) $sku;
            }

            return $aliases;
        });
    }

    /** The product before any CMS edit, or null for one made in the CMS. @return array<string, mixed>|null */
    public static function default(string $sku): ?array
    {
        return self::defaults()[$sku] ?? null;
    }

    /** @return array<array-key, array<string, mixed>> */
    private static function defaults(): array
    {
        return Cms::make()->remember('products:defaults', static function (): array {
            $all = [];
            $aliases = [];
            $add = static function (string $sku, array $codes, array $data, string $category = '') use (&$all, &$aliases): void {
                $codes = array_map(strtoupper(...), array_filter([$sku, ...$codes]));
                foreach ($codes as $code) {
                    if (isset($aliases[$code])) {
                        $sku = $aliases[$code];
                        break;
                    }
                }
                foreach ($codes as $code) {
                    $aliases[$code] ??= $sku;
                }
                $all[$sku] ??= ['sku' => $sku] + $data + self::BLANK;
                if ($category !== '' && ! in_array($category, $all[$sku]['categories'], true)) {
                    $all[$sku]['categories'][] = $category;
                }
            };

            $allium = self::allium();
            $add('PA021', array_column($allium['variants'], 'sku'), $allium, 'perennials');
            $add('PA021', [], [], 'bulbs');

            foreach (['' => HomeMobileShop::PRODUCTS] + HomeProducts::TABS as $tab => $rows) {
                foreach ($rows as $sku => [$name, $price, $was, $image, $path, $variant]) {
                    [$from, $label, $off, $rating, $reviews] = HomeProducts::CARDS[$sku] ?? [$price, 'Just', null, null, null];
                    $other = (float) $from !== (float) $price;
                    $add((string) $sku, [self::code($path), str_starts_with($image, 'images/') ? '' : $image], [
                        'live_path' => $path, 'name' => $name, 'price' => (float) $price, 'was_price' => $was, 'variant' => $variant, 'image' => self::photo($image),
                        'card_price' => $other ? (float) $from : null, 'card_label' => $label, 'card_discount' => $other || ! $was ? ($off ?: null) : null,
                        'rating' => $reviews ? (float) $rating : null, 'reviews' => $reviews ?: null,
                    ], (string) $tab);
                }
            }

            foreach (['new' => CampaignLanding::newArrivals(), 'christmas' => CampaignLanding::christmas(), 'perennials' => CampaignLanding::perennials(), 'sale' => CampaignLanding::sale(DemoController::saleDeals())] as $category => $landing) {
                foreach ($landing['products'] as $c) {
                    $code = self::code($c['live_path']);
                    $add($code, [], [
                        'live_path' => $c['live_path'], 'name' => $c['name'], 'price' => $c['price'], 'was_price' => $c['was_price'], 'variant' => '', 'image' => self::photo($c['image']),
                        'card_label' => $c['price_label'], 'card_discount' => $c['was_price'] ? null : ($c['discount'] ?: null),
                        'rating' => $c['rating'], 'reviews' => $c['reviews'], 'in_stock' => ! $c['out_of_stock'],
                    ], $category);
                }
            }

            foreach (DemoCart::baseCatalogue() as $sku => $c) {
                if (empty($c['is_club'])) {
                    $add((string) $sku, [], ['name' => $c['name'], 'price' => (float) $c['price'], 'was_price' => $c['was_price'] ?? null, 'variant' => (string) ($c['variant'] ?? ''), 'image' => self::photo($c['image'])]);
                }
            }
            foreach (LiveContent::all() as $sku => $live) {
                if (isset($all[$sku])) {
                    $all[$sku] = self::withLive($all[$sku], $live, $aliases);
                }
            }
            Cms::make()->remember('products:default-aliases', static fn () => $aliases);

            return $all;
        });
    }

    /**
     * Fills what the mock-up's own data leaves empty with the words, photos and packs from yougarden.com, and brings prices and stars into line with it.
     * Names stay as they are.
     *
     * @param  array<string, mixed>  $p
     * @param  array<string, mixed>  $live
     * @param  array<string, string>  $aliases
     * @return array<string, mixed>
     */
    private static function withLive(array $p, array $live, array &$aliases): array
    {
        foreach (['tagline', 'variant', 'gallery', 'vimeo_id', 'features', 'bullet_points', 'description', 'care', 'tips', 'delivery', 'planting_months', 'flowering_months', 'fruiting_months', 'also_bought'] as $field) {
            if (empty($p[$field]) && ! empty($live[$field])) {
                $p[$field] = $live[$field];
            }
        }
        if (! empty($live['reviews']) && $live['reviews'] > (int) $p['reviews']) { // Feefo counts some products by pack and some by range: keep the fuller score
            $p['rating'] = $live['rating'];
            $p['reviews'] = $live['reviews'];
        }
        if (! empty($live['sold_out']) && ! isset(LiveContent::STAND_INS[$p['sku']])) {
            $p['in_stock'] = false;
        }
        if (! $p['variants']) {
            if (! isset(LiveContent::STAND_INS[$p['sku']])) {
                $p = self::livePrice($p, $live);
            }
            // A stand-in's packs belong to another product
            $packs = array_values(array_filter($live['variants'] ?? [], static fn (array $v): bool => ! isset(LiveContent::STAND_INS[$p['sku']]) || ($aliases[$v['sku']] ?? $p['sku']) === $p['sku']));
            if (count($packs) > 1) {
                // The pack at the advertised price comes first, so cards, page and basket agree
                usort($packs, static fn (array $a, array $b): int => (! $b['out_of_stock'] && $b['price'] === (float) $p['price']) <=> (! $a['out_of_stock'] && $a['price'] === (float) $p['price']));
                $p['variants'] = $packs;
                if ((float) self::mainPack($p)['price'] !== (float) $p['price']) {
                    $p['card_price'] ??= $p['price'];
                }
                foreach ($packs as $v) {
                    $aliases[$v['sku']] ??= $p['sku'];
                }
            } elseif ($packs && $p['variant'] === '') {
                $p['variant'] = $packs[0]['label'];
            }
        }

        return $p;
    }

    /** The live price, when the mock-up's own is not one the live page sells at. @param array<string, mixed> $p @param array<string, mixed> $live @return array<string, mixed> */
    private static function livePrice(array $p, array $live): array
    {
        $packs = array_values(array_filter($live['variants'] ?? [], static fn (array $v): bool => ! $v['out_of_stock']))
            ?: (empty($live['price']) ? [] : [['price' => $live['price'], 'was_price' => $live['was_price'] ?? null]]);
        if (! $packs || in_array((float) $p['price'], array_map(floatval(...), array_column($packs, 'price')), true)) {
            return $p;
        }
        $pack = array_values(array_filter($packs, static fn (array $v): bool => abs($v['price'] - $p['price']) < 0.05))[0] ?? $packs[0];
        $lowest = (float) min(array_column($packs, 'price'));

        return ['price' => (float) $pack['price'], 'was_price' => $pack['was_price'], 'card_discount' => null, 'card_price' => $p['card_price'] && $lowest < (float) $pack['price'] ? $lowest : null] + $p;
    }

    /** "/item-s-pa185/imperata" => "PA185" */
    public static function code(?string $path): string
    {
        return preg_match('~/item-[ps]-([a-z0-9]+)/~i', (string) $path, $m) ? strtoupper($m[1]) : '';
    }

    private static function photo(string $image): string
    {
        return str_contains($image, '/') ? Links::image($image) : CampaignLanding::s3($image);
    }

    /** Derive highlights only from this product's own data when no copy has been supplied. */
    private static function productHighlights(array $p, string $pack): array
    {
        $points = $pack !== '' ? ['Supplied as '.$pack] : [];
        $labels = array_column($p['features'], 'label');
        $positions = array_intersect_key([
            'Plant In Sunshine' => 'full sun', 'Plant Part Shade' => 'partial shade', 'Plant In Shade' => 'shade',
        ], array_flip($labels));
        if ($positions) {
            $points[] = 'Position: '.implode(' or ', $positions);
        }
        foreach (['flowering_months' => 'Flowering', 'fruiting_months' => 'Fruiting'] as $field => $label) {
            if ($p[$field]) {
                $points[] = $label.': '.implode(', ', $p[$field]);
            }
        }
        foreach (['Perfect In Pots' => 'Suitable for growing in pots', 'RHS Perfect Pollinators' => 'Attracts pollinators',
            'Cut Flower' => 'Suitable for cut flowers', 'Winter Hardy' => 'Winter hardy', 'Protect From Frost' => 'Protect from frost'] as $key => $copy) {
            if (in_array($key, $labels, true)) {
                $points[] = $copy;
            }
        }
        if (count($points) < 3) {
            $points[] = 'Return within 30 days for a replacement or refund';
            $points[] = 'Track your parcel using the link in your dispatch email';
        }

        return array_slice($points, 0, 5);
    }

    /** The one product the mock-up has full details for. @return array<string, mixed> */
    private static function allium(): array
    {
        $p = DemoCart::pdpProduct();
        $html = [];
        foreach ($p['content_sections'] as $s) {
            $html[$s['id']] = self::sectionHtml($s);
        }
        $months = [];
        foreach ($p['plant_calendar']['seasons'] as $s) {
            foreach ($s['ranges'] as $r) {
                $months[$s['id']] = [...$months[$s['id']] ?? [], ...array_slice(self::MONTHS, $r['from'], $r['to'] - $r['from'] + 1)];
            }
        }
        $rating = ProductRatings::forUrl('/item-s-pa021/allium-purple-sensation');

        return [
            'name' => $p['title'], 'tagline' => $p['tagline'], 'price' => $p['price'], 'was_price' => $p['was_price'], 'variant' => $p['pack'], 'image' => $p['image'],
            'gallery' => array_values(array_map(static fn (array $g): array => ['image' => $g['image'], 'alt' => $g['alt']], array_filter($p['gallery'], static fn (array $g): bool => ($g['type'] ?? '') !== 'video'))),
            'vimeo_id' => $p['vimeo_id'],
            'variants' => array_map(static fn (array $v): array => ['label' => $v['label'], 'sku' => $v['sku'], 'price' => $v['price'], 'was_price' => $v['was_price'], 'out_of_stock' => $v['out_of_stock']], $p['variants']),
            'rating' => $rating['rating'] ?? $p['rating'], 'reviews' => $p['reviews'], 'popular_views' => $p['popular_views'],
            'bullet_points' => $p['bullet_points'], 'features' => array_map(static fn (array $f): array => ['label' => $f['label'], 'image' => $f['img']], $p['features']),
            'description' => $html['description'] ?? '', 'care' => $html['care'] ?? '', 'tips' => $html['top-tips'] ?? '', 'delivery' => $html['delivery'] ?? '',
            'planting_months' => $months['planting'] ?? [], 'flowering_months' => $months['flowering'] ?? [],
            'also_bought' => ['401842', '404221', '402156'],
        ];
    }

    /** @param array<string, mixed> $s */
    private static function sectionHtml(array $s): string
    {
        $html = isset($s['heading']) ? '<h3>'.e($s['heading']).'</h3>' : '';
        foreach ($s['paragraphs'] ?? [] as $t) {
            $html .= '<p>'.e($t).'</p>';
        }
        if (! empty($s['bullets'])) {
            $html .= '<ul>'.implode('', array_map(static fn (string $t): string => '<li>'.e($t).'</li>', $s['bullets'])).'</ul>';
        }
        foreach ($s['blocks'] ?? [] as $b) {
            $html .= self::sectionHtml($b);
        }

        return $html;
    }
}
