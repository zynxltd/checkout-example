<?php

namespace App\Support;

/**
 * Keeps clicks inside the prototype. The page data holds yougarden.com's own paths (the Feefo ratings are looked up by them);
 * App\Http\Middleware\KeepLinksInPrototype sends every page through here on the way out.
 * Products open the prototype product page, categories the closest listing page.
 */
class PrototypeLinks
{
    /** Live path pattern => [route, parameters]. The first match wins. ?type= opens a listing on one of its own filters. */
    private const MAP = [
        '~^/?$~' => ['demo.home', []],
        '~^/item-p-82000\d/~' => ['demo.club', []],
        '~^/item-[ps]-~' => ['demo.pdp', []],
        '~^/plant-finder~' => ['demo.plant-finder', []],
        '~^/track-order~' => ['demo.account.orders', []],
        '~^/tv-live~' => ['demo.tv-live', []],
        '~^/(sale|bulb-clearance)\b~' => ['demo.sale', []],
        '~^/new\b~' => ['demo.new', []],
        '~christmas~' => ['demo.christmas', []],
        '~/gifts\b~' => ['demo.christmas', ['type' => 'gifts']],
        '~^/garden-plants/?$~' => ['demo.listing.garden-plants', []],
        '~hellebore~' => ['demo.listing.perennials', ['type' => 'hellebores']],
        '~agapanthus~' => ['demo.listing.perennials', ['type' => 'agapanthus']],
        '~perennial-geranium~' => ['demo.listing.perennials', ['type' => 'geraniums']],
        '~fern-plants~' => ['demo.listing.perennials', ['type' => 'ferns']],
        '~bulb|tuber~' => ['demo.price', ['max' => 20, 'type' => 'bulbs']],
        '~^/(grow-your-own-fruit-and-veg|fruits-and-veg)/?$|fruit-(trees|bushes)~' => ['demo.price', ['max' => 20, 'type' => 'fruit-trees']],
        '~/roses\b~' => ['demo.new', ['type' => 'roses']],
        '~^/trees-and-shrubs\b~' => ['demo.new', ['type' => 'trees']],
        '~^/outdoor-living\b|houseplant-pots~' => ['demo.new', ['type' => 'pots']],
    ];

    /** Pages the prototype does not have (blog, policies, help): these stay on yougarden.com. */
    private const LIVE_ONLY = '~^/(blog|contact-us)\b|\.html?$|\.(jpe?g|png|webp|svg|gif|css|js|pdf|xml|ico|woff2?)$|^/csp/~i';

    /** The prototype page for a yougarden.com path, or null when it has none. */
    public static function forPath(string $path): ?string
    {
        $path = strtolower((string) preg_replace('~[?#].*$~', '', $path));
        foreach (self::MAP as $pattern => [$route, $parameters]) {
            if (preg_match($pattern, $path)) {
                return preg_match('~^/(blog|csp)/~', $path) ? null : route($route, $parameters);
            }
        }

        return preg_match(self::LIVE_ONLY, $path) ? null : route('demo.listing.perennials');
    }

    /** Rewrites a page (or a JSON reply that carries HTML). */
    public static function rewrite(string $content): string
    {
        // Rewritten links also lose target="_blank": they open in the same tab, as on a real shop
        $content = preg_replace_callback('~<a\b[^>]*>~i', static function (array $m): string {
            // An <a> marked data-live-link is meant to open yougarden.com
            if (str_contains($m[0], 'data-live-link')) {
                return str_replace('www.yougarden.com', 'www.yougarden.com#live#', $m[0]);
            }
            $tag = self::urls($m[0]);

            return $tag === $m[0] ? $tag : (string) preg_replace('~\s(?:target="_blank"|rel="noopener(?: noreferrer)?")~i', '', $tag);
        }, $content) ?? $content;

        return str_replace('#live#', '', self::urls($content));
    }

    private static function urls(string $text): string
    {
        // Slashes may be JSON-escaped (\/)
        return preg_replace_callback('~https?:(\\\\?)/\\\\?/(?:www\.)?yougarden\.com(?!\#live)((?:\\\\?/|&amp;|[\w\-.\~%?=\#+,:!])*)~', static function (array $m): string {
            $url = self::forPath(str_replace('\\/', '/', $m[2]));
            if ($url === null) {
                return $m[0];
            }

            return $m[1] === '' ? e($url) : str_replace(['/', '&'], ['\\/', '\\u0026'], $url);
        }, $text) ?? $text;
    }
}
