<?php

namespace App\Support;

use App\Cms\Categories;
use App\Cms\Links;
use App\Cms\Products;
use App\Cms\Search;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * The search box's suggestions, from the same Luigi's Box account as yougarden.com. Read only.
 * Only what has a page here is shown. If Luigi's Box does not answer, the site's own search fills the box.
 */
class LuigisBox
{
    private const URL = 'https://live.luigisbox.com/autocomplete/v2';

    private const TRACKER = '650921-837084';

    /** @return array{queries: list<array<string, string>>, categories: list<array<string, string>>, products: list<array<string, mixed>>, all: string} */
    public static function suggest(string $q): array
    {
        $hits = self::hits($q);
        $queries = $categories = $products = $loose = [];
        $named = Search::products($q);
        $rank = 0;
        foreach ($hits as $hit) {
            $title = html_entity_decode(strip_tags((string) ($hit['title'] ?? '')), ENT_QUOTES);
            if ($hit['type'] === 'query' && count($queries) < 3 && Search::products($title)) {
                $queries[] = ['label' => $title, 'url' => route('demo.search', ['q' => $title])];
            } elseif ($hit['type'] === 'category' && count($categories) < 6 && ($c = Categories::find((string) $hit['url'])) && $c['status'] === 'live') {
                $categories[$c['path']] = ['label' => $c['title'], 'url' => Categories::url($c['path'])];
            } elseif ($hit['type'] === 'item') {
                $rank++;
                if (($p = Products::find((string) $hit['url'])) && isset($named[$p['sku']])) {
                    $products[$p['sku']] = $p;
                } elseif ($p && $p['status'] === 'live' && $rank <= 12) { // further down they have little to do with the words typed
                    $loose[$p['sku']] = $p;
                }
            }
        }
        $products += $named + $loose;
        if (! $categories) {
            $categories = array_slice(array_filter(Search::suggest($q), static fn (array $s): bool => $s['meta'] === 'Category'), 0, 6);
        }

        return [
            'queries' => $queries,
            'categories' => array_values($categories),
            'products' => array_values(array_map(self::card(...), array_slice($products, 0, 7, true))),
            'all' => route('demo.search', ['q' => $q]),
        ];
    }

    /** @return list<array{type: string, url: string, title: string}> */
    private static function hits(string $q): array
    {
        $key = 'luigis-box:'.md5(mb_strtolower($q));
        if (is_array($known = Cache::get($key))) {
            return $known;
        }
        // Asks for more than it shows, as this site has part of the range
        $answer = rescue(static fn () => Http::timeout(3)->connectTimeout(2)->get(self::URL, ['q' => $q, 'tracker_id' => self::TRACKER, 'type' => 'item:60,query:8,category:12', 'hit_fields' => 'title'])->throw()->json('hits'), null, false);
        if (! is_array($answer)) {
            return [];
        }
        $hits = array_map(static fn (array $h): array => ['type' => (string) $h['type'], 'url' => (string) $h['url'], 'title' => (string) ($h['attributes']['title'] ?? '')], $answer);
        Cache::put($key, $hits, now()->addHour());

        return $hits;
    }

    /** @param array<string, mixed> $p @return array<string, mixed> */
    private static function card(array $p): array
    {
        $price = Products::cardPrice($p);

        return [
            'name' => $p['name'], 'url' => Products::url($p), 'image' => asset(Links::image($p['image'])),
            'text' => \Illuminate\Support\Str::limit(trim((string) preg_replace('~\s+~u', ' ', html_entity_decode(strip_tags(str_replace('</p>', ' ', (string) $p['description'])), ENT_QUOTES))), 130),
            'label' => $price['label'] === 'Just' ? '' : $price['label'], 'price' => '£'.number_format($price['price'], 2), 'was' => $price['was'] ? '£'.number_format($price['was'], 2) : '',
        ];
    }
}
