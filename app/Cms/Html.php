<?php

namespace App\Cms;

use DOMDocument;
use DOMElement;

/** Cleans text written in the CMS: no scripts, no outside links. Layout, pictures and icons are kept. */
class Html
{
    private const REMOVE = ['script', 'iframe', 'object', 'embed', 'form', 'style', 'link', 'meta', 'base', 'foreignobject'];

    /** @param  list<string>  $outside  Filled with any outside links found, so the editor can be told */
    public static function clean(string $html, array &$outside = []): string
    {
        if (trim($html) === '') {
            return '';
        }
        $doc = new DOMDocument;
        $before = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><div id="cms-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($before);

        foreach (iterator_to_array($doc->getElementsByTagName('*')) as $el) {
            if (in_array(strtolower($el->nodeName), self::REMOVE, true)) {
                $el->parentNode?->removeChild($el);

                continue;
            }
            self::attributes($el, $outside);
        }
        $root = $doc->getElementById('cms-root') ?? $doc->documentElement;
        $out = '';
        foreach ($root?->childNodes ?? [] as $node) {
            $out .= $doc->saveHTML($node);
        }

        return trim($out);
    }

    /** @param  list<string>  $outside */
    private static function attributes(DOMElement $el, array &$outside): void
    {
        foreach (iterator_to_array($el->attributes) as $a) {
            $name = strtolower($a->nodeName);
            $value = trim($a->nodeValue ?? '');
            if (str_starts_with($name, 'on') || ($name !== 'href' && preg_match('~^\s*(javascript|vbscript|data:text)~i', $value))) {
                $el->removeAttribute($a->nodeName);
            } elseif ($name === 'href' || $name === 'xlink:href') {
                $link = Links::internal($value);
                if ($link === null) {
                    $outside[] = $value;
                    $el->removeAttribute($a->nodeName);
                } else {
                    $el->setAttribute($a->nodeName, $link);
                }
            } elseif ($name === 'src') {
                $el->setAttribute('src', Links::image($value));
            } elseif ($name === 'target') {
                $el->removeAttribute('target');
            }
        }
    }
}
