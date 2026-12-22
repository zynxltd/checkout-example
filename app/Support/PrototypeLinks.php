<?php

namespace App\Support;

use App\Cms\Categories;
use App\Cms\Links;
use App\Cms\Pages;
use App\Cms\Products;

/**
 * Keeps clicks inside the prototype. The page data holds yougarden.com's own paths (the Feefo ratings are looked up by them);
 * App\Http\Middleware\KeepLinksInPrototype sends every page through here on the way out.
 * Products, categories and information pages each open their own page here. Links to any other site are kept on this one too.
 */
class PrototypeLinks
{
    /** Live path pattern => [route, parameters]. The first match wins. Products and menu categories are looked up before this list. */
    private const MAP = [
        '~^/?$~' => ['demo.home', []],
        '~^/item-p-82000\d/~' => ['demo.club', []],
        '~^/item-[ps]-22000[1-8]/~' => ['demo.page', ['slug' => 'egift-vouchers']],
        '~^/item-[ps]-~' => ['demo.pdp', []],
        '~^/blog/category/gardening-calendar~' => ['demo.page', ['slug' => 'jobs-to-do-this-month']],
        '~^/blog/category/plant-care-guides~' => ['demo.page', ['slug' => 'plant-care-instructions']],
        '~^/blog\b~' => ['demo.blog', []],
        '~^/plant-finder~' => ['demo.plant-finder', []],
        '~^/track-order~' => ['demo.account.orders', []],
        '~^/tv-live~' => ['demo.tv-live', []],
        '~^/about~' => ['demo.about-us', []],
        '~^/join\b~' => ['demo.page', ['slug' => 'join-the-team']],
        '~^/wholesale~' => ['demo.page', ['slug' => 'wholesale-enquiries']],
        '~^/you-garden-reviews~' => ['demo.page', ['slug' => 'yougarden-reviews']],
        '~^/contact~' => ['demo.page', ['slug' => 'contact-us']],
        '~^/(sale|bulb-clearance)\b~' => ['demo.sale', []],
        '~^/new\b~' => ['demo.new', []],
        '~christmas~' => ['demo.christmas', []],
        '~/gifts\b~' => ['demo.christmas', ['type' => 'gifts']],
    ];

    /** Files, not pages: pictures, styles and documents keep their address. */
    private const FILES = '~\.(jpe?g|png|webp|svg|gif|css|js|pdf|xml|ico|woff2?)$~i';

    /** This site's page for a yougarden.com path. */
    public static function forPath(string $path): string
    {
        $path = strtolower((string) preg_replace('~[?#].*$~', '', $path));
        if (($code = Products::code($path)) && ($product = Products::find($code))) {
            return url(Products::url($product));
        }
        if ($category = Categories::find($path)) {
            return url(Categories::url($category['path']));
        }
        // /privacy-policy.htm and the like
        if (($page = Pages::find((string) preg_replace('~^/|\.html?$|/$~', '', $path))) && $page['status'] === 'live') {
            return url(Pages::url($page));
        }
        // Blog posts; the monthly ones carry a number or a year on yougarden.com
        if (preg_match('~^/blog/([\w-]+)/?$~', $path, $m)) {
            foreach ([$m[1], (string) preg_replace('~-(?:20\d\d|\d)$~', '', $m[1])] as $slug) {
                if (($post = Pages::find($slug)) && $post['type'] === 'blog' && $post['status'] === 'live') {
                    return url(Pages::url($post));
                }
            }
        }
        foreach (self::MAP as $pattern => [$route, $parameters]) {
            if (preg_match($pattern, $path)) {
                return route($route, $parameters);
            }
        }
        // A category deeper than the menu goes: open the nearest one above it
        $up = trim($path, '/');
        while (str_contains($up, '/')) {
            $up = substr($up, 0, (int) strrpos($up, '/'));
            if (Categories::find($up)) {
                return url(Categories::url($up));
            }
        }

        return route('demo.home');
    }

    /** Rewrites a page (or a JSON reply that carries HTML). */
    public static function rewrite(string $content): string
    {
        // No link leaves the site, and none opens a new tab
        return preg_replace_callback('~<a\b[^>]*>~i', static function (array $m): string {
            $tag = (string) preg_replace('~\s(?:target=(["\'])_blank\1|rel=(["\'])noopener(?: noreferrer)?\2)~i', '', self::urls($m[0]));

            return (string) preg_replace_callback('~(\shref=")(https?://[^"]*)~i', static function (array $h): string {
                $url = html_entity_decode($h[2], ENT_QUOTES);

                return $h[1].e(Links::internal($url) === null ? Links::replacement($url) : $url);
            }, $tag);
        }, self::urls($content)) ?? $content;
    }

    private static function urls(string $text): string
    {
        // Slashes may be JSON-escaped (\/)
        return preg_replace_callback('~https?:(\\\\?)/\\\\?/(?:www\.)?yougarden\.com((?:\\\\?/|&amp;|[\w\-.\~%?=\#+,:!])*)~', static function (array $m): string {
            $path = html_entity_decode(str_replace('\\/', '/', $m[2]));
            if (preg_match(self::FILES, (string) strtok($path, '?#'))) {
                return $m[0];
            }
            $url = self::forPath($path);

            return $m[1] === '' ? e($url) : str_replace(['/', '&'], ['\\/', '\\u0026'], $url);
        }, $text) ?? $text;
    }
}
