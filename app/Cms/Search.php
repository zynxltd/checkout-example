<?php

namespace App\Cms;

/** Site search: products and categories whose name has every word typed. */
class Search
{
    /** @return array<array-key, array<string, mixed>> */
    public static function products(string $q): array
    {
        return array_filter(Products::live(), static fn (array $p): bool => self::matches($p['name'].' '.$p['sku'], $q));
    }

    /** @return list<array{label: string, meta: string, image: string, url: string}> */
    public static function suggest(string $q): array
    {
        $out = [];
        foreach (Categories::all() as $c) {
            if ($c['status'] === 'live' && self::matches($c['title'], $q)) {
                $image = $c['image'] ?: (Products::live()[Categories::skus($c['path'])[0] ?? '']['image'] ?? '/images/home-preview/cats/garden-plants.jpg');
                $out[$c['title']] ??= ['label' => $c['title'], 'meta' => 'Category', 'image' => asset($image), 'url' => Categories::url($c['path'])];
            }
        }
        $out = array_slice(array_values($out), 0, 4);
        foreach (array_slice(self::products($q), 0, 8 - count($out), true) as $p) {
            $out[] = ['label' => $p['name'], 'meta' => 'Product', 'image' => asset($p['image']), 'url' => Products::url($p)];
        }

        return $out;
    }

    /** Shown before anything is typed. @return list<array{label: string, meta: string, image: string, url: string}> */
    public static function popular(): array
    {
        return array_map(static fn (array $i): array => ['label' => $i['label'], 'meta' => 'Category', 'image' => $i['phone_image'], 'url' => $i['url']], array_slice(\App\Support\PhotoMenu::items(), 0, 6));
    }

    private static function matches(string $text, string $q): bool
    {
        $words = preg_split('~\s+~', trim($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        foreach ($words as $w) {
            $w = strlen($w) > 3 ? rtrim($w, 's') : $w;
            if (! preg_match('~\b'.preg_quote($w, '~').'~iu', $text)) {
                return false;
            }
        }

        return $words !== [];
    }
}
