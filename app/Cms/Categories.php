<?php

namespace App\Cms;

use App\Support\PhotoMenu;

/**
 * A page for every category in the menu, at /shop/{path}. Products are matched by the words in the category's name, or picked by hand in the CMS.
 * A few categories have a designed page of their own (PAGES).
 */
class Categories
{
    /** path => route of its own page */
    private const PAGES = [
        'garden-plants' => 'demo.listing.garden-plants',
        'garden-plants/perennial-plants-and-flowers' => 'demo.listing.perennials',
        'outdoor-living/gifts/christmas' => 'demo.christmas',
    ];

    /** path => product category (Products 'categories') */
    private const TAGS = [
        'garden-plants/perennial-plants-and-flowers' => 'perennials',
        'garden-plants/garden-bulbs' => 'bulbs',
        'garden-plants/garden-bulbs/spring-flowering-bulbs' => 'bulbs',
        'grow-your-own-fruit-and-veg/fruit-trees' => 'fruit-trees',
        'outdoor-living/gifts' => 'christmas',
        'outdoor-living/gifts/christmas' => 'christmas',
    ];

    /** Words too general to match a product by */
    private const COMMON = ['plant', 'garden', 'and', 'more', 'other', 'the', 'with', 'for', 'tree', 'bush', 'shrub', 'bulb', 'tuber', 'hardy', 'indoor', 'outdoor', 'flowering', 'foliage', 'large', 'spring', 'summer', 'autumn', 'winter', 'potted', 'bare', 'root', 'standard', 'collection', 'kit', 'evergreen', 'statement', 'hedging', 'instant', 'ready', 'duo', 'family', 'popular', 'most', 'use', 'care', 'all', 'gift', 'wrapped', 'ornamental', 'drop', 'pod', 'pre', 'planted', 'cutting', 'border', 'ground', 'cover', 'shade', 'loving', 'tolerant', 'container', 'veg', 'fruit', 'vegetable', 'bedding', 'berry', 'pro', 'plug', 'house', 'houseplant', 'celebration', 'charity', 'memorial', 'climbing', 'seed', 'christmas', 'protection', 'organic', 'gardening', 'hand', 'feeder'];

    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        return Cms::make()->remember('categories', static function (): array {
            $all = self::defaults();
            foreach (Cms::make()->ids('category') as $path) {
                if ($saved = Cms::make()->get('category/'.$path)) {
                    $all[$path] = ['path' => $path] + $saved + self::blank($path, '');
                }
            }

            return $all;
        });
    }

    /** @return array<string, mixed> */
    public static function blank(string $path, string $title): array
    {
        return ['path' => $path, 'title' => $title, 'status' => 'live', 'intro' => '', 'image' => '', 'match' => self::words($title), 'products' => [], 'read_more' => [], 'seo_heading' => '', 'seo_intro' => '', 'seo_more_heading' => '', 'seo_more' => '', 'seo_title' => '', 'seo_description' => ''];
    }

    /** Words from the category's page on yougarden.com: heading, intro, more_heading, more, title, description. @return array<string, string>|null */
    public static function live(string $path): ?array
    {
        return Cms::make()->remember('category-content', static fn (): array => json_decode((string) file_get_contents(base_path('data/category-content.json')), true) ?: [])[$path] ?? null;
    }

    /** Fills the words left empty with those from the live site. @param array<string, mixed> $c @return array<string, mixed> */
    public static function withLive(array $c): array
    {
        $live = self::live($c['path']) ?? [];
        foreach (['seo_heading' => 'heading', 'seo_intro' => 'intro', 'seo_more_heading' => 'more_heading', 'seo_more' => 'more', 'seo_title' => 'title', 'seo_description' => 'description'] as $field => $from) {
            $c[$field] = ($c[$field] ?? '') ?: ($live[$from] ?? '');
        }

        return $c;
    }

    /** @return array<string, mixed>|null */
    public static function find(string $path): ?array
    {
        return self::all()[trim(strtolower($path), '/')] ?? null;
    }

    /** @return array<string, mixed>|null */
    public static function default(string $path): ?array
    {
        return self::defaults()[$path] ?? null;
    }

    public static function url(string $path): string
    {
        return isset(self::PAGES[$path]) ? route(self::PAGES[$path], [], false) : route('demo.category', ['path' => $path], false);
    }

    public static function pageRoute(string $path): ?string
    {
        return self::PAGES[$path] ?? null;
    }

    /** SKUs of a category and everything under it. @return list<string> */
    public static function skus(string $path): array
    {
        return Cms::make()->remember('category-skus:'.$path, static function () use ($path): array {
            $c = self::all()[$path];
            $found = [];
            if ($c['products']) {
                foreach ($c['products'] as $sku) {
                    if ($p = Products::find($sku)) {
                        $found[$p['sku']] = true;
                    }
                }
            } else {
                $words = array_filter(array_map(trim(...), explode(',', $c['match'])));
                $pattern = $words ? '~\b(?:'.implode('|', array_map(static fn (string $w): string => preg_quote($w, '~'), $words)).')(?:s|es)?\b~iu' : null;
                $tag = self::TAGS[$path] ?? null;
                foreach (Products::live() as $sku => $p) {
                    // Not the variety in quotes: Tulip 'Apricot Foxx' is not an apricot
                    $name = preg_replace("~(?<=^|\s)['‘][^'’]+['’](?=[\s,]|$)~u", '', $p['name']);
                    if (($pattern && preg_match($pattern, (string) $name)) || ($tag && in_array($tag, $p['categories'], true)) || in_array($path, $p['categories'], true)) {
                        $found[$sku] = true;
                    }
                }
                foreach (self::children($path) as $child) {
                    $found += array_fill_keys(self::skus($child), true);
                }
            }

            return array_values(array_filter(array_map(strval(...), array_keys($found)), static fn (string $sku): bool => isset(Products::live()[$sku])));
        });
    }

    /** Direct sub-categories that are live. @return list<string> */
    public static function children(string $path): array
    {
        return array_values(array_filter(array_keys(self::all()), static fn (string $p): bool => $p !== $path && self::all()[$p]['status'] === 'live' && self::parent($p) === $path));
    }

    /** The nearest category above, skipping levels that have no page. */
    public static function parent(string $path): ?string
    {
        while (str_contains($path, '/')) {
            $path = substr($path, 0, (int) strrpos($path, '/'));
            if (isset(self::all()[$path])) {
                return $path;
            }
        }

        return null;
    }

    /** Home > ... for a category. @return list<array{label: string, url: string}> */
    public static function crumbs(string $path): array
    {
        $crumbs = [];
        while ($path = self::parent($path)) {
            array_unshift($crumbs, ['label' => self::all()[$path]['title'], 'url' => self::url($path)]);
        }

        return [['label' => 'Home', 'url' => route('demo.home', [], false)], ...$crumbs];
    }

    /** Breadcrumb for a product: its most specific category. @param array<string, mixed> $p @return list<array{label: string, url: string}> */
    public static function forProduct(array $p): array
    {
        $tags = array_flip(array_unique(self::TAGS));
        foreach ($p['categories'] as $c) {
            $path = isset(self::all()[$c]) ? $c : ($tags[$c] ?? null);
            if ($path && isset(self::all()[$path])) {
                return [...self::crumbs($path), ['label' => self::all()[$path]['title'], 'url' => self::url($path)]];
            }
        }
        if (in_array('sale', $p['categories'], true)) {
            return [...self::crumbs(''), ['label' => 'Sale', 'url' => route('demo.sale', [], false)]];
        }

        return self::crumbs('');
    }

    /** @return array<string, array<string, mixed>> */
    private static function defaults(): array
    {
        return Cms::make()->remember('categories:defaults', static function (): array {
            $all = [];
            $add = static function (?string $url, string $title, string $image = '') use (&$all): void {
                $path = trim((string) parse_url((string) $url, PHP_URL_PATH), '/');
                if ($path === '') {
                    return;
                }
                $all[$path] ??= self::blank($path, $title);
                if ($image !== '') {
                    $all[$path]['image'] = $all[$path]['image'] ?: Links::image($image);
                }
            };
            foreach (PhotoMenu::live() as $item) {
                $add($item['url'], $item['label'] === 'All plants' ? 'Garden plants' : $item['label']);
                foreach (array_merge(...$item['columns']) as $group) {
                    foreach ($group['links'] as $l) {
                        $add($l['url'], $l['label']);
                    }
                    $add($group['url'], $group['title']);
                }
                foreach ($item['photos'] as $p) {
                    $add($p['url'], $p['label'], $p['image']);
                }
            }
            // Photos sit on a different name for a few categories the menu lists twice
            $all['garden-plants/climbing-plants']['match'] = 'clematis, honeysuckle, jasmine, passion flower, wisteria';
            $all['garden-plants/roses']['match'] = 'rose';
            // Where one word of the name would bring in the wrong plants
            foreach ([
                'garden-plants/roses/climbing-roses' => 'climbing rose, 2019 climbing', 'garden-plants/roses/standard-roses' => 'standard rose',
                'outdoor-living/bird-feeders-and-feed' => 'bird feeder, bird feed, bird food', 'outdoor-living/grass-seed-and-lawncare' => 'grass seed, lawn',
                'outdoor-living/plant-protection-and-pest-control/tree-stakes-and-ties' => 'tree stake, tree tie',
                'trees-and-shrubs/garden-trees/flowering-cherry' => 'flowering cherry',
                'trees-and-shrubs/hedging-plants/bare-root-hedging-plants/bird-cherry-hedging-plants' => 'bird cherry', 'trees-and-shrubs/hedging-plants/bare-root-hedging-plants/dog-rose-hedging-plants' => 'dog rose',
                'trees-and-shrubs/hedging-plants/bare-root-hedging-plants/hazel-hedging-plants' => 'hazel hedging', 'trees-and-shrubs/hedging-plants/bare-root-hedging-plants/mixed-native-hedging' => 'native hedging',
                'trees-and-shrubs/mediterranean-plants-for-uk-gardens/citrus-trees-and-plants/orange-trees' => 'orange tree',
            ] as $path => $match) {
                if (isset($all[$path])) {
                    $all[$path]['match'] = $match;
                }
            }
            ksort($all);

            return $all;
        });
    }

    /** "Daffodils and narcissi" => "daffodil, narcissi" */
    private static function words(string $title): string
    {
        $words = [];
        foreach (preg_split('~[^a-z\']+~', strtolower($title), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $w) {
            $one = preg_replace(['~ies$~', '~(ss|us|is)$~', '~s$~'], ['y', '$1#', ''], $w);
            $one = rtrim((string) $one, '#');
            if (strlen($one) > 2 && ! in_array($one, self::COMMON, true) && ! in_array($w, self::COMMON, true)) {
                $words[] = $one;
            }
        }

        return implode(', ', array_unique($words));
    }
}
