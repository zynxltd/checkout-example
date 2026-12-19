<?php

namespace App\Cms;

use App\Support\PrototypeLinks;

/** Every link on the site stays on the site. */
class Links
{
    /** The address as a path on this site ("/sale"), or null when it belongs to another site. */
    public static function internal(string $url): ?string
    {
        $url = trim($url);
        if ($url === '' || preg_match('~^(#|\?|/(?!/)|mailto:|tel:)~i', $url)) {
            return $url;
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return null;
        }
        if (in_array($host, [strtolower((string) parse_url(url('/'), PHP_URL_HOST)), strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST))], true)) {
            return self::relative($url);
        }
        if (preg_match('~(^|\.)yougarden\.com$~', $host)) {
            return $host === 'support.yougarden.com' ? route('demo.page', 'customer-services', false) : self::relative(PrototypeLinks::forPath((string) (parse_url($url, PHP_URL_PATH) ?: '/')));
        }

        return null;
    }

    /** Where a link to another site goes instead. */
    public static function replacement(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return match (true) {
            (bool) preg_match('~(youtube|facebook|instagram|pinterest|tiktok|twitter|x)\.(com|co\.uk)$~', $host) => route('demo.page', 'follow-us', false),
            str_contains($host, 'yudu.com') => route('demo.page', 'catalogue-request', false),
            str_contains($host, 'whistl') => route('demo.account.orders', [], false),
            default => route('demo.home', [], false),
        };
    }

    public static function relative(string $url): string
    {
        $parts = parse_url($url);

        return ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '').(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }

    /** Pictures on this site are stored without the host name, so saved content works on any address. */
    public static function image(string $src): string
    {
        $src = trim($src);
        $host = rtrim(url('/'), '/').'/';
        if (str_starts_with($src, $host)) {
            $src = '/'.substr($src, strlen($host));
        }

        return str_starts_with($src, 'images/') ? '/'.$src : $src;
    }

    /** Everything a CMS editor can link to, for the address picker. @return list<array{label: string, url: string}> */
    public static function choices(): array
    {
        $list = [
            ['Home page', route('demo.home', [], false)], ['Sale', route('demo.sale', [], false)], ['New in', route('demo.new', [], false)],
            ['Christmas', route('demo.christmas', [], false)], ['Garden plants', route('demo.listing.garden-plants', [], false)],
            ['Perennials', route('demo.listing.perennials', [], false)],
            ['Under £5', route('demo.price', ['max' => 5], false)], ['Under £10', route('demo.price', ['max' => 10], false)], ['Under £20', route('demo.price', ['max' => 20], false)],
            ['Plant Finder', route('demo.plant-finder', [], false)], ['YouGarden TV', route('demo.tv-live', [], false)], ['Join the Club', route('demo.club', [], false)],
            ['Delivery', route('demo.standard-delivery', [], false)], ['Lifetime guarantee', route('demo.lifetime-guarantee', [], false)], ['About us', route('demo.about-us', [], false)],
            ['Blog', route('demo.blog', [], false)], ['Basket', route('demo.basket', [], false)], ['My account', route('demo.account.home', [], false)], ['My orders', route('demo.account.orders', [], false)], ['Wishlist', route('demo.wishlist', [], false)],
        ];
        foreach (Pages::all() as $p) {
            if (! isset(Pages::FIXED[$p['slug']])) {
                $list[] = [($p['type'] === 'blog' ? 'Blog: ' : 'Page: ').$p['title'], Pages::url($p)];
            }
        }
        foreach (Categories::all() as $c) {
            $list[] = ['Category: '.$c['title'], Categories::url($c['path'])];
        }
        foreach (Products::all() as $p) {
            $list[] = ['Product: '.$p['name'].' ('.$p['sku'].')', Products::url($p)];
        }

        return array_map(static fn (array $r): array => ['label' => $r[0], 'url' => $r[1]], $list);
    }
}
