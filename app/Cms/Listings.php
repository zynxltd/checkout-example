<?php

namespace App\Cms;

use App\Http\Controllers\DemoController;
use App\Support\CampaignLanding;

/** Category pages (PLPs): the five designed ones, edited as "listing/{key}" documents, and the general one for every other category. */
class Listings
{
    /** key => [name in the CMS, route] */
    public const KEYS = [
        'sale' => ['Sale', 'demo.sale'],
        'new' => ['New in', 'demo.new'],
        'christmas' => ['Christmas', 'demo.christmas'],
        'perennials' => ['Perennials', 'demo.listing.perennials'],
        'price' => ['Shop by price', 'demo.price'],
    ];

    private const TITLES = [
        'sale' => 'Sale | Save on garden favourites | YouGarden',
        'new' => 'New In | New plants, bulbs and garden kit | YouGarden',
        'christmas' => 'Christmas Shop | Trees, wreaths, lights and gifts | YouGarden',
        'perennials' => 'Perennial Plants & Flowers | Hardy Perennials UK | YouGarden',
        'price' => 'Plants under £{price} | YouGarden',
    ];

    /** @return array<string, mixed> */
    private static function raw(string $key): array
    {
        return Cms::make()->remember('listing-raw:'.$key, static fn (): array => match ($key) {
            'sale' => CampaignLanding::sale(DemoController::saleDeals()),
            'new' => CampaignLanding::newArrivals(),
            'christmas' => CampaignLanding::christmas(),
            'perennials' => CampaignLanding::perennials(),
        });
    }

    /** @return array<string, mixed> */
    public static function default(string $key): array
    {
        if ($key === 'price') {
            return [
                'page_title' => self::TITLES['price'], 'seo_description' => '', 'kicker' => 'Shop by price', 'title' => 'Everything under £{price}',
                'lede' => 'Plants, bulbs, trees and gifts from across the range, all under £{price}.', 'read_more' => [], 'banner_image' => '', 'filters_label' => 'Shop under £{price}',
            ];
        }
        $l = self::raw($key);

        return [
            'page_title' => self::TITLES[$key], 'seo_description' => $l['hero']['lede'],
            'kicker' => $l['hero']['kicker'], 'title' => $l['hero']['title'], 'lede' => $l['hero']['lede'],
            'read_more' => $l['seo']['body'], 'banner_image' => Links::image($l['hero']['mosaic'][0]),
            'filters_label' => $l['cats_label'],
            'filters' => array_map(static fn (array $c): array => ['label' => $c['label'], 'filter' => $c['filter'], 'image' => Links::image($c['image'])], $l['cats']),
            'grid_title' => $l['grid_title'],
            'products' => array_values(array_map(static fn (array $p): array => [
                'sku' => Products::find(Products::code($p['live_path']))['sku'],
                'filters' => implode(' ', $p['tags']),
                'badge' => $p['flag']['label'] ?? '', 'badge_colour' => $p['flag']['tone'] ?? 'new', 'note' => (string) $p['meta'],
                'position' => implode(' ', $p['attrs']['position'] ?? []), 'season' => implode(' ', $p['attrs']['season'] ?? []), 'colour' => implode(' ', $p['attrs']['colour'] ?? []),
            ], $l['products'])),
        ];
    }

    /** @return array<string, mixed> */
    public static function doc(string $key): array
    {
        return Cms::make()->doc('listing/'.$key, static fn (): array => self::default($key));
    }

    /** Page data in CampaignLanding's shape. @return array<string, mixed> */
    public static function landing(string $key, int $max = 0): array
    {
        $doc = self::doc($key);
        $l = self::raw($key);
        $products = [];
        foreach ($doc['products'] as $row) {
            $p = Products::find($row['sku']);
            if (! $p || $p['status'] !== 'live' || ($max > 0 && Products::cardPrice($p)['price'] >= $max)) {
                continue;
            }
            $split = static fn (string $s): array => preg_split('~[\s,]+~', $s, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $products[$p['sku']] ??= Products::card($p, count($products), [
                'tags' => $split($row['filters']),
                'flag' => $row['badge'] !== '' ? ['label' => $row['badge'], 'tone' => $row['badge_colour']] : null,
                'meta' => $row['note'] ?: null,
                'attrs' => array_filter(['position' => $split($row['position'] ?? ''), 'season' => $split($row['season'] ?? ''), 'colour' => $split($row['colour'] ?? '')]),
            ]);
        }

        return [
            'hero' => ['kicker' => $doc['kicker'], 'title' => $doc['title'], 'lede' => $doc['lede'], 'mosaic' => [$doc['banner_image']]] + $l['hero'],
            'seo' => ['body' => $doc['read_more']] + self::below(['perennials' => 'garden-plants/perennial-plants-and-flowers', 'christmas' => 'outdoor-living/gifts/christmas', 'new' => 'new'][$key] ?? ''), 'cats_label' => $doc['filters_label'], 'cats' => $doc['filters'],
            'grid_title' => $max > 0 ? 'Sale offers under £'.$max : $doc['grid_title'], 'products' => array_values($products),
            'page_title' => $doc['page_title'], 'seo_description' => $doc['seo_description'],
        ] + $l;
    }

    /** /shop-by-price: everything live under that price, cheapest first. @return array<string, mixed> */
    public static function price(int $max): array
    {
        $doc = array_map(static fn (mixed $v): mixed => is_string($v) ? str_replace('{price}', (string) $max, $v) : $v, self::doc('price'));
        $found = array_filter(Products::live(), static fn (array $p): bool => Products::cardPrice($p)['price'] < $max);
        uasort($found, static fn (array $a, array $b): int => Products::cardPrice($a)['price'] <=> Products::cardPrice($b)['price']);
        $products = self::cards($found);
        $cats = [['label' => 'Everything', 'filter' => 'all', 'image' => $products[0]['image'] ?? '']];
        foreach (['bulbs' => 'Bulbs', 'perennials' => 'Perennials', 'fruit-trees' => 'Fruit trees', 'christmas' => 'Christmas', 'new' => 'New in', 'sale' => 'Sale'] as $tag => $label) {
            $in = array_values(array_filter($products, static fn (array $p): bool => in_array($tag, $p['tags'], true)));
            if ($in) {
                $cats[] = ['label' => $label, 'filter' => $tag, 'image' => $in[intdiv(count($in), 2)]['image']];
            }
        }

        return self::page([
            'key' => 'category', 'crumb' => 'Under £'.$max, 'doc' => $doc, 'cats' => $cats, 'products' => $products,
            'grid_title' => $doc['title'], 'image' => $doc['banner_image'] ?: ($cats[1]['image'] ?? ''), 'first_sort' => 'Price: low to high',
        ]);
    }

    /** Any other category. @param array<string, mixed> $c @return array<string, mixed> */
    public static function category(array $c): array
    {
        $c = Categories::withLive($c);
        $path = $c['path'];
        $skus = Categories::skus($path);
        $note = '';
        for ($from = $path; ! $skus && ($from = Categories::parent($from));) {
            $skus = Categories::skus($from);
            $note = 'We have no '.lcfirst($c['title']).' to show just now. Here are more from '.lcfirst(Categories::all()[$from]['title']).'.';
        }
        if (! $skus) {
            $skus = array_map(strval(...), array_keys(Products::live()));
            $note = 'We have no '.lcfirst($c['title']).' to show just now. Here is the rest of the range.';
        }
        $products = self::cards(array_intersect_key(Products::live(), array_flip($skus)));

        $cats = [];
        if ($note === '') {
            foreach (Categories::children($path) as $child) {
                $in = array_flip(Categories::skus($child));
                if ($in && count($in) < count($products)) {
                    $tag = str_replace('/', '-', $child);
                    foreach ($products as &$p) {
                        if (isset($in[$p['sku']])) {
                            $p['tags'][] = $tag;
                            $image ??= $p['image'];
                        }
                    }
                    unset($p);
                    $cats[] = ['label' => Categories::all()[$child]['title'], 'filter' => $tag, 'image' => Categories::all()[$child]['image'] ?: $image];
                    unset($image);
                }
            }
        }
        $image = $c['image'] ?: ($products[0]['image'] ?? '');

        return self::page([
            'key' => 'category', 'crumb' => $c['title'], 'crumbs' => Categories::crumbs($path),
            'doc' => ['kicker' => Categories::parent($path) ? Categories::all()[Categories::parent($path)]['title'] : 'Shop', 'title' => $c['title'],
                'lede' => $c['intro'] ?: 'Easy-to-grow plants and garden favourites, picked by our growers and delivered to your door.', 'read_more' => $c['read_more'], 'filters_label' => 'Shop by type',
                'page_title' => str_contains($c['seo_title'], 'YouGarden') ? $c['seo_title'] : ($c['seo_title'] ?: $c['title']).' | YouGarden', 'seo_description' => $c['seo_description'] ?: $c['intro']],
            'cats' => $cats ? [['label' => 'All', 'filter' => 'all', 'image' => $image], ...$cats] : [],
            'seo' => ['heading' => $c['seo_heading'], 'html' => $c['intro'] === '' && ! $c['read_more'] ? $c['seo_intro'] : '', 'more_heading' => $c['seo_more_heading'], 'more' => $c['seo_more']],
            'products' => $products, 'grid_title' => $note === '' ? 'All '.lcfirst($c['title']) : 'You might also like', 'image' => $image, 'note' => $note, 'first_sort' => 'Recommended',
        ]);
    }

    /** /garden-plants: its category tiles, then every garden plant, best reviewed first. @return array<string, mixed> */
    public static function gardenPlants(): array
    {
        $hub = Documents::data('hub');
        $l = self::category(Categories::find('garden-plants') ?? Categories::blank('garden-plants', $hub['title']));

        // Popular garden plants is a mix of the other types
        $types = array_diff_key(array_column($l['cats'], 'label', 'filter'), ['all' => '', 'garden-plants-popular-garden-plants' => '']);
        $prices = [5, 10, 20];

        // Many 5 star reviews count for more than one. No reviews counts as an average 4
        $score = static fn (array $p): float => ((float) $p['rating'] * (int) $p['reviews'] + 80) / ((int) $p['reviews'] + 20);
        usort($l['products'], static fn (array $a, array $b): int => [$a['out_of_stock'], $score($b), $a['price']] <=> [$b['out_of_stock'], $score($a), $b['price']]);

        $products = [];
        foreach ($l['products'] as $p) {
            // The same plant can be in the range under several codes: show it once
            $name = preg_replace('~[^a-z0-9]+~', ' ', strtolower($p['name']));
            $products[$name] ??= ['order' => count($products), 'attrs' => [
                'type' => array_values(array_intersect(array_keys($types), $p['tags'])),
                'price' => array_values(array_filter($prices, static fn (int $max): bool => $p['price'] < $max)),
            ]] + $p;
        }

        return [
            'crumb' => $hub['title'],
            'hero' => ['kicker' => '', 'title' => $hub['title'], 'lede' => $hub['subtitle'], 'mosaic' => [$hub['banner_image']]],
            'seo' => ['body' => $hub['seo_intro']] + self::below('garden-plants'),
            'cats_label' => 'Shop by type', 'cats' => $hub['tiles'],
            'refine' => [
                ['id' => 'type', 'label' => 'Type', 'options' => $types],
                ['id' => 'price', 'label' => 'Price', 'options' => array_combine($prices, array_map(static fn (int $max): string => 'Under £'.$max, $prices))],
            ],
            'grid_title' => 'All '.strtolower($hub['title']), 'products' => array_values($products), 'faqs' => $hub['faqs'],
            'page_title' => $hub['page_title'], 'seo_description' => $hub['seo_description'],
        ] + $l;
    }

    /** The words under the products on a designed page. @return array<string, string> */
    private static function below(string $path): array
    {
        $c = $path === '' ? null : Categories::live($path);

        return $c ? ['more_heading' => $c['more_heading'], 'more' => $c['more']] : [];
    }

    /** /search @return array<string, mixed> */
    public static function search(string $q): array
    {
        $products = $q === '' ? [] : self::cards(Search::products($q));

        return self::page([
            'key' => 'category', 'crumb' => 'Search',
            'doc' => ['kicker' => 'Search', 'title' => $q === '' ? 'Search the shop' : 'Results for “'.$q.'”', 'lede' => $products ? 'Plants and garden products that match your search.' : 'We could not find anything for that. Try a shorter word, or browse the menu above.', 'read_more' => [], 'filters_label' => '', 'page_title' => 'Search | YouGarden', 'seo_description' => ''],
            'cats' => [], 'products' => $products, 'grid_title' => 'Products', 'image' => $products[0]['image'] ?? '/images/home-preview/cats/garden-plants.jpg', 'first_sort' => 'Best match',
        ]);
    }

    /** @param array<array-key, array<string, mixed>> $products @return list<array<string, mixed>> */
    private static function cards(array $products): array
    {
        $cards = [];
        foreach ($products as $p) {
            $cards[] = Products::card($p, count($cards));
        }

        return $cards;
    }

    /** @param array<string, mixed> $x @return array<string, mixed> */
    private static function page(array $x): array
    {
        $d = $x['doc'];

        return [
            'key' => $x['key'], 'crumb' => $x['crumb'], 'crumbs' => $x['crumbs'] ?? [['label' => 'Home', 'url' => route('demo.home', [], false)]],
            'hero' => ['kicker' => $d['kicker'], 'title' => $d['title'], 'lede' => $d['lede'], 'mosaic' => array_filter([$x['image']])],
            'seo' => ['body' => $d['read_more']] + ($x['seo'] ?? []), 'cats_label' => $d['filters_label'], 'cats' => $x['cats'], 'note' => $x['note'] ?? '',
            'sort' => [['value' => 'order', 'label' => $x['first_sort']], ['value' => 'price-asc', 'label' => 'Price: low to high'], ['value' => 'price-desc', 'label' => 'Price: high to low'], ['value' => 'discount', 'label' => 'Biggest saving'], ['value' => 'rating', 'label' => 'Top rated'], ['value' => 'name', 'label' => 'Name A–Z']],
            'grid_title' => $x['grid_title'], 'products' => $x['products'], 'page_title' => $d['page_title'], 'seo_description' => $d['seo_description'],
        ];
    }
}
