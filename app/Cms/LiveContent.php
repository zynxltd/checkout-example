<?php

namespace App\Cms;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Facades\Http;

/**
 * Words, photos, features and packs copied from each product's page on yougarden.com into data/product-content.json,
 * as starting content underneath anything edited in the CMS. Run from /cms/import on a local machine. Read only: nothing is sent to the live site.
 */
class LiveContent
{
    private const FILE = 'data/product-content.json';

    /** Mock-up codes that mean something else on the live site => the live page that matches. Its prices are not used. */
    public const STAND_INS = [
        '780034' => '/item-p-530211/the-best-ever-hybrid-tea-rose-bush-collection',
        '510317' => '/item-s-pa680020/sicilian-lemon-4-season-trees',
        '403891' => '/item-s-pa185/imperata-red-baron-blood-grass',
    ];

    private const TAGS = '<p><br><strong><b><em><i><ul><ol><li><h2><h3><h4><table><thead><tbody><tr><th><td>';

    /** sku => content. @return array<array-key, array<string, mixed>> */
    public static function all(): array
    {
        return Cms::make()->remember('live-content', static function (): array {
            $path = base_path(self::FILE);

            return is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
        });
    }

    /** The live page for one of our SKUs, or null for the mock-up's own made-up codes. */
    public static function url(string $sku): ?string
    {
        $path = self::STAND_INS[$sku] ?? Products::default($sku)['live_path'] ?? '';
        if (str_starts_with($path, '/item-') && Products::code($path)) {
            return 'https://www.yougarden.com'.$path;
        }

        return match (true) {
            ctype_digit($sku) => 'https://www.yougarden.com/item-p-'.$sku.'/x',
            str_starts_with($sku, 'PA') => 'https://www.yougarden.com/item-s-'.strtolower($sku).'/x',
            default => null,
        };
    }

    /** Fetch one product and store it. @return array<string, mixed>|null  null when yougarden.com has no such page */
    public static function import(string $sku, bool $mediaOnly = false): ?array
    {
        $url = self::url($sku);
        if ($url === null) {
            return null;
        }
        $response = Http::timeout(25)->withUserAgent('YouGarden mock-up product import')->get($url);
        if ($response->status() === 404) {
            return null;
        }
        $body = $response->throw()->body();
        $found = self::parse($body);
        if ($found !== null) {
            $found += self::stars($body) ?? array_intersect_key(self::all()[$sku] ?? [], ['rating' => 1, 'reviews' => 1]);
        }
        if ($found !== null && $mediaOnly) {
            $found = array_intersect_key($found, array_flip([
                'gallery', 'vimeo_id', 'video_poster', 'features', 'planting_months', 'flowering_months', 'fruiting_months',
            ]));
            if (! array_filter($found)) {
                return null;
            }
            $found = (self::all()[$sku] ?? []) + $found;
        }
        if ($found !== null) {
            self::store($sku, $found);
        }

        return $found;
    }

    /** What the live page's Feefo widgets ask for: "parent:PA255" for a range, "product:630403" for one product, or "" */
    private static function feefoCode(string $html): string
    {
        return preg_match('~feefo-product-stars-widget"[^>]*data-(parent-)?product-sku="([^"]+)"~', $html, $m) ? ($m[1] ? 'parent' : 'product').':'.$m[2] : '';
    }

    /** The Feefo score the live page shows, or null if Feefo did not answer. @return array{rating: ?float, reviews: ?int}|null */
    private static function stars(string $html): ?array
    {
        [$kind, $code] = explode(':', self::feefoCode($html)) + [1 => ''];
        if ($code === '') {
            return null;
        }
        $answer = rescue(static fn () => Http::timeout(15)->get('https://api.feefo.com/widgets-review-service/reviews/summary/product', [
            ($kind === 'parent' ? 'parent_product_sku' : 'product_sku') => $code, 'origin' => 'www.yougarden.com', 'merchant_identifier' => 'you-garden',
            'since_period' => 'ALL', 'feefo_parameters' => 'include', 'importedReviews' => 'true',
        ])->throw()->json(), null, false);
        if (! is_array($answer)) {
            return null;
        }
        $count = (int) ($answer['meta']['count'] ?? 0);

        return ['rating' => $count ? (float) $answer['rating']['rating'] : null, 'reviews' => $count ?: null];
    }

    /** @param array<string, mixed> $content */
    private static function store(string $sku, array $content): void
    {
        $all = self::all();
        $all[$sku] = $content;
        ksort($all, SORT_STRING);
        $json = json_encode($all, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        file_put_contents(base_path(self::FILE).'.tmp', $json, LOCK_EX);
        rename(base_path(self::FILE).'.tmp', base_path(self::FILE));
        app()->forgetInstance(Cms::class);
    }

    /** @return array<string, mixed>|null */
    public static function parse(string $html): ?array
    {
        if (! mb_check_encoding($html, 'UTF-8')) { // most live pages are Windows-1252
            $html = mb_convert_encoding($html, 'UTF-8', 'Windows-1252');
        }
        $doc = new DOMDocument;
        $before = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?>'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($before);
        $x = new DOMXPath($doc);
        $has = static fn (string $class): string => "contains(concat(' ', normalize-space(@class), ' '), ' {$class} ')";
        $all = static fn (string $query, ?DOMNode $in = null): array => iterator_to_array($x->query($query, $in) ?: [], false);
        $one = static fn (string $query, ?DOMNode $in = null): ?DOMElement => ($n = $all($query, $in)[0] ?? null) instanceof DOMElement ? $n : null;
        $text = static fn (?DOMNode $n): string => $n ? trim((string) preg_replace('~[\s\x{00A0}]+~u', ' ', $n->textContent)) : '';

        $name = $text($one('//*['.$has('product-heading-wrapper').']//h1'));
        if ($name === '') {
            return null;
        }

        $gallery = [];
        foreach ($all('//*[@id="main-image-carousel"]//img['.$has('mainImg').']') as $img) {
            $src = $img->getAttribute('data-lazy') ?: $img->getAttribute('src');
            if (str_starts_with($src, 'https://')) {
                $gallery[$src] = ['image' => $src, 'alt' => trim($img->getAttribute('alt'))];
            }
        }
        $video = $one('//*[@id="main-image-carousel"]//*[contains(@onclick, "showVideo(")]');
        $vimeo = preg_match('~showVideo\(\D*(\d+)~', (string) $video?->getAttribute('onclick'), $m) ? $m[1] : '';
        $frame = $one('//*[@id="tab-content-video"]//iframe[contains(@src, "vimeo")]');
        if ($vimeo === '' && preg_match('~video/(\d+)~', (string) $frame?->getAttribute('src'), $m)) {
            $vimeo = $m[1];
        }

        $features = [];
        foreach ($all('//*[@id="product-features-carousel"]//*['.$has('icon').']') as $icon) {
            $label = $text($one('.//*['.$has('icon-desc').']', $icon));
            $words = $one('.//*['.$has('icon-desc').']', $icon);
            if ($words) { // a line break between words has no space of its own
                $label = trim((string) preg_replace('~\s+~u', ' ', strip_tags(str_ireplace(['<br>', '<br/>'], ' ', (string) $doc->saveHTML($words)))));
                $label = html_entity_decode($label, ENT_QUOTES | ENT_HTML5);
            }
            $src = $one('.//img', $icon)?->getAttribute('src') ?? '';
            if ($label !== '') {
                $features[$label] = ['label' => $label, 'image' => str_starts_with($src, 'https://') ? $src : ''];
            }
        }

        $months = ['plant' => [], 'flower' => [], 'fruit' => []];
        foreach ($all('//table['.$has('blooming-table').']//tr') as $row) {
            foreach ($all('./td', $row) as $i => $cell) {
                foreach ($months as $kind => $list) {
                    if ($i < 12 && str_contains($cell->getAttribute('class'), 'shade-'.$kind)) {
                        $months[$kind][$i] = Products::MONTHS[$i];
                    }
                }
            }
        }

        $packs = [];
        foreach ($all('//*['.$has('option-row').']') as $row) { // out of stock rows have no id
            $title = $text($one('.//*['.$has('title').']', $row));
            $price = $text($one('.//*['.$has('price').']', $row));
            if (! preg_match('~SKU\s*([A-Z0-9]+)~i', $title, $sku) || ! preg_match('~£\s*([\d,]+\.\d\d)~', $price, $now)) {
                continue;
            }
            preg_match('~RRP\s*£\s*([\d,]+\.\d\d)~', $price, $was);
            preg_match('~Despatched from\s*(\d\d/\d\d/\d{4})~i', $title, $from);
            $packs[] = [
                'label' => trim((string) preg_replace('~\s*-\s*SKU.*$~i', '', $title)), 'sku' => strtoupper($sku[1]), 'price' => (float) str_replace(',', '', $now[1]),
                'was_price' => isset($was[1]) ? (float) str_replace(',', '', $was[1]) : null,
                'out_of_stock' => str_contains($row->getAttribute('class'), 'discont') || stripos($title, 'out of stock') !== false,
                'despatch' => $from[1] ?? '',
            ];
        }

        $linked = [];
        foreach ($all('//*['.$has('linked-item').']') as $item) {
            if (preg_match('~Item:\s*([A-Z0-9]+)~i', $text($item), $m)) {
                $linked[] = strtoupper($m[1]);
            }
        }

        $tab = static function (string ...$ids) use ($one, $doc): string {
            foreach ($ids as $id) {
                if ($node = $one('//*[@id="tab-content-'.$id.'"]')) {
                    return self::words(implode('', array_map(static fn (DOMNode $n): string => (string) $doc->saveHTML($n), iterator_to_array($node->childNodes, false))));
                }
            }

            return '';
        };

        $buy = $one('//*['.$has('buy-button').']');
        $preorder = $buy && str_contains($buy->getAttribute('class'), 'pre-order-msg') ? $text($one('.//span', $buy)) : '';
        $overlay = $one('//*['.$has('overlay-wrapper').']//img')?->getAttribute('src') ?? '';
        $right = $text($one('//*['.$has('price-wrapper').'][.//*['.$has('pno-wrapper').']]'));
        $money = static fn (string $pattern): ?float => preg_match($pattern, $right, $m) ? (float) str_replace(',', '', $m[1]) : null;

        return [
            'name' => $name, 'sold_out' => ! $buy || stripos($text($buy), 'out of stock') !== false, 'badge' => str_starts_with($overlay, 'https://') ? $overlay : '', 'preorder' => $preorder, 'feefo' => self::feefoCode($html),
            'size_guide' => $one('//*['.$has('view-size-guide').']') !== null,
            'price' => $money('~(?<!RRP )£\s*([\d,]+\.\d\d)~'), 'was_price' => $money('~RRP\s*£\s*([\d,]+\.\d\d)~'),
            'tagline' => $text($one('//*['.$has('product-heading-wrapper').']//*['.$has('sub-head').']')),
            'variant' => trim(explode('|', $text($one('//*['.$has('pno-wrapper').']')))[0]),
            'gallery' => array_values($gallery), 'vimeo_id' => $vimeo, 'features' => array_values($features),
            'video_poster' => $video ? ($one('.//img', $video)?->getAttribute('src') ?? '') : '',
            'bullet_points' => array_values(array_filter(array_map($text, $all('//*['.$has('points').']//li')))),
            'description' => $tab('description'), 'care' => $tab('care'), 'tips' => $tab('tips', 'top-tips'), 'delivery' => $tab('delivery'),
            'planting_months' => array_values($months['plant']), 'flowering_months' => array_values($months['flower']), 'fruiting_months' => array_values($months['fruit']),
            'variants' => $packs, 'also_bought' => array_values(array_unique($linked)),
        ];
    }

    /** Text with simple formatting only. */
    private static function words(string $html): string
    {
        $html = (string) preg_replace('~<(script|style|iframe)\b.*?</\1>|<!--.*?-->~is', '', $html);
        $html = str_ireplace(['<div', '</div>'], ['<p', '</p>'], $html);
        $html = strip_tags($html, self::TAGS);
        $html = (string) preg_replace('~<(\w+)\s[^>]*>~', '<$1>', $html); // no styles or classes from the live page
        $html = (string) preg_replace(['~[ \t\r\n\x{00A0}]+~u', '~(?:<p>\s*)+(?=<p>)|<p>\s*</p>~', '~(?:\s*</p>){2,}~'], [' ', '', '</p>'], $html);
        $html = trim($html);
        if ($html !== '' && ! str_starts_with($html, '<')) {
            $html = '<p>'.$html;
        }

        return Html::clean($html);
    }
}
