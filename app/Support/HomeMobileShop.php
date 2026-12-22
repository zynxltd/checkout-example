<?php

namespace App\Support;

use App\Cms\Documents;
use App\Cms\Products;
use Illuminate\Support\Str;

/**
 * Shopify-style home page, phone to desktop (the default at /). The previous home page is at /home-old.
 * View: resources/views/demo/partials/home-mobile-shop.blade.php · Styles: public/css/home-mobile-shop.css
 */
class HomeMobileShop
{
    /** Hero only: sku => [name, price, RRP, image code, path, variant]. The tabs' products are in HomeProducts. */
    public const PRODUCTS = [
        '530199' => ['Patio standard roses, set of four', 29.96, 79.96, '530199', '/item-p-530199/premium-patio-standard-roses-collection', '4 x bare roots'],
    ];

    /** Suggested home banner, for review: ?hero=suggested. The current banner stays the default */
    public static function isSuggestedHero(): bool
    {
        return request()->query('hero') === 'suggested';
    }

    /**
     * A sitewide offer leads, with two products beside it, and nothing moves by itself.
     * New Year offer: 15% off sitewide, code YGSW15, ends 1 January.
     *
     * @return list<array<string, mixed>>
     */
    private static function suggestedOffers(): array
    {
        $s3 = 'https://s3.amazonaws.com/YouGarden/Web/600x600/';

        return [
            ['id' => 'promo', 'title' => 'New Year, new garden', 'line' => '15% off everything.', 'code' => 'YGSW15', 'ends' => 'Ends 1 January', 'badge' => ['15%', 'off'], 'promise' => 'Double guarantee on hardy plants',
                'cta' => 'Shop all plants', 'short' => 'New Year 15% off', 'alt' => 'A border full of colourful perennials', 'close' => $s3.'530022.jpg', 'photo' => $s3.'PA206.jpg', 'tile' => $s3.'PA206.jpg',
                'product' => ['sku' => '', 'url' => route('demo.listing.garden-plants', [], false), 'price' => 0, 'was' => 0]],
            ['id' => 'lemon', 'title' => 'Sicilian lemon trees', 'line' => 'Fresh lemons from your own patio.', 'tag' => 'Best seller',
                'cta' => 'Shop lemon trees', 'short' => 'Sicilian lemon trees', 'alt' => 'Lemon tree in a pot on a patio', 'close' => $s3.'PA680020_2.jpg', 'photo' => $s3.'PA680020.jpg', 'tile' => $s3.'PA680020.jpg',
                'product' => self::product('680020')],
            ['id' => 'orchard', 'title' => 'Mini orchard', 'line' => 'Three bare root fruit trees to plant this winter.', 'tag' => 'Plant by March',
                'cta' => 'Shop the orchard', 'short' => 'Mini orchard, 3 trees', 'alt' => 'Fruit trees trained along a garden fence', 'close' => $s3.'300004_2.jpg', 'photo' => $s3.'300004_1.jpg', 'tile' => $s3.'300004_2.jpg',
                'product' => self::product('300004')],
        ];
    }

    /** Close-up beside the main photo in the home banner, for offers whose small-card photo is the main photo. SKU => picture */
    private const CLOSE_UPS = ['680020' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA680020_2.jpg'];

    /** @return array<string, array<int, mixed>> */
    private static function products(): array
    {
        static $all;

        return $all ??= array_replace(self::PRODUCTS, ...array_values(HomeProducts::TABS));
    }

    /** Christmas page until the delivery cut-off (midnight, Sunday 20 December 2026), then the after-Christmas one. ?season=christmas or ?season=after shows either */
    private static function isChristmas(): bool
    {
        return match (request('season')) {
            'christmas' => true,
            'after' => false,
            default => now('Europe/London')->lessThan('2026-12-21 00:00:00'),
        };
    }

    /** The home page as edited in the CMS (document "home", App\Cms\Home), ready for the template. @return array<string, mixed> */
    public static function viewData(): array
    {
        $doc = Documents::data('home');
        $christmas = self::isChristmas();
        $now = static fn (array $row): bool => $row['season'] === 'always' || $row['season'] === ($christmas ? 'christmas' : 'after');
        $cards = static fn (array $skus): array => array_values(array_filter(array_map(self::product(...), $skus)));

        $offers = [];
        $today = now('Europe/London')->toDateString();
        foreach ($doc['offers'] as $i => $o) {
            $start = $o['start_date'] ?? '';
            $end = $o['end_date'] ?? '';
            if ($start === '' && $end === '' ? ! $now($o) : ($today < $start || ($end !== '' && $today > $end))) {
                continue;
            }
            if ($product = self::product($o['product'])) {
                $o = array_filter($o, static fn (string $v): bool => $v !== '');
                $o['photo'] ??= $product['image'];
                // No wide photo: the whole square photo with a close-up beside it, instead of one photo blown up
                $close = self::CLOSE_UPS[$o['product']] ?? $o['tile'] ?? '';
                $o['close'] = $close === $o['photo'] ? '' : str_replace('/Web/500x500/', '/Web/600x600/', $close);
                $o['photo'] = str_replace('/Web/500x500/', '/Web/600x600/', $o['photo']);
                $offers[] = ['id' => 'offer-'.$i, 'product' => $product] + $o + ['line' => '', 'alt' => ''];
            }
        }
        if (self::isSuggestedHero()) {
            $offers = self::suggestedOffers();
        }
        $tabs = [];
        foreach (array_filter($doc['tabs'], $now) as $t) {
            if ($products = $cards($t['products'])) {
                usort($products, static fn (array $a, array $b): int => $a['sold_out'] <=> $b['sold_out']); // sold out last
                $id = Str::slug($t['label']) ?: 'tab';
                $tabs[] = ['id' => in_array($id, array_column($tabs, 'id'), true) ? $id.'-'.count($tabs) : ($id === 'new-in' ? 'new' : $id), 'products' => $products] + $t;
            }
        }
        $shown = array_merge([], ...array_map(static fn (array $t): array => array_column($t['products'], 'sku'), $tabs));

        return ['mobile_shop' => [
            'christmas' => $christmas,
            'offers' => $offers,
            'tabs' => $tabs,
            // Recently viewed tab (returning visitors): cards for products that are not in one of the other tabs
            'spare' => $cards(array_diff(array_map(strval(...), array_keys(Products::live())), $shown)),
            // Prototype only: shown with ?visitor=returning when nothing has been viewed yet
            'viewed_examples' => ['680020', '530211', '561309', '630050', '300004', '560739'],
        ] + $doc];
    }

    /** @return array<string, mixed>|null */
    private static function product(string $sku): ?array
    {
        $p = Products::find($sku);
        if (! $p || $p['status'] !== 'live') {
            return null;
        }
        $pack = Products::mainPack($p);

        return [
            'sku' => $p['sku'], 'name' => $p['name'], 'price' => (float) $pack['price'], 'was' => (float) $pack['was_price'],
            'card' => Products::cardPrice($p) + ['rating' => $p['rating'], 'reviews' => $p['reviews']],
            'image' => asset($p['image']), 'url' => Products::url($p), 'sold_out' => ! Products::inStock($p),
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
