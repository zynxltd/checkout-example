<?php

namespace App\Cms;

/**
 * Describes the fields of a CMS document, for the editor (public/js/cms.js) and for checking what it sends back.
 * Types: text, area, html, image, url, number, bool, select, tags (choices ticked), products (SKUs), lines (one per line), list, group.
 */
class Schema
{
    /** @param array<string, mixed> $more @return array<string, mixed> */
    public static function field(string $type, string $label, array $more = []): array
    {
        return ['type' => $type, 'label' => $label] + $more;
    }

    /** @param array<string, array<string, mixed>> $fields @param array<string, mixed> $more @return array<string, mixed> */
    public static function list(string $label, string $one, array $fields, array $more = []): array
    {
        return ['type' => 'list', 'label' => $label, 'one' => $one, 'fields' => $fields] + $more;
    }

    /** @param array<string, array<string, mixed>> $fields @param array<string, mixed> $more @return array<string, mixed> */
    public static function group(string $label, array $fields, array $more = []): array
    {
        return ['type' => 'group', 'label' => $label, 'fields' => $fields] + $more;
    }

    /**
     * Tidies a submitted document into exactly the described shape. Problems are returned as path => message.
     *
     * @param  array<string, array<string, mixed>>  $fields
     * @param  array<string, string>  $errors
     * @return array<string, mixed>
     */
    public static function clean(array $fields, mixed $data, array &$errors, string $path = ''): array
    {
        $data = is_array($data) ? $data : [];
        $out = [];
        foreach ($fields as $name => $f) {
            $at = $path === '' ? $name : $path.'.'.$name;
            $v = $data[$name] ?? null;
            $out[$name] = match ($f['type']) {
                'list' => self::cleanList($f, $v, $errors, $at),
                'group' => self::clean($f['fields'], $v, $errors, $at),
                default => self::value($f, $v, $errors, $at),
            };
            if (! empty($f['date']) && $out[$name] !== '') {
                $date = $out[$name];
                if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
                    || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
                    $errors[$at] = 'Choose a valid date.';
                } elseif (isset($f['afterField']) && $date < $out[$f['afterField']]) {
                    $errors[$at] = 'End date must be on or after the start date.';
                }
            }
        }

        return $out;
    }

    /** @param array<string, mixed> $f @param array<string, string> $errors @return list<array<string, mixed>> */
    private static function cleanList(array $f, mixed $v, array &$errors, string $at): array
    {
        $rows = [];
        foreach (is_array($v) ? array_values($v) : [] as $i => $row) {
            $rows[] = self::clean($f['fields'], $row, $errors, $at.'.'.$i);
        }
        if (count($rows) < ($f['min'] ?? 0)) {
            $errors[$at] = 'Keep at least '.$f['min'].' '.($f['min'] === 1 ? lcfirst($f['one']) : lcfirst($f['label'])).'.';
        }
        if (isset($f['max']) && count($rows) > $f['max']) {
            $errors[$at] = 'No more than '.$f['max'].' fit here.';
        }

        return $rows;
    }

    /** @param array<string, mixed> $f @param array<string, string> $errors */
    private static function value(array $f, mixed $v, array &$errors, string $at): mixed
    {
        $text = is_scalar($v) ? trim((string) $v) : '';
        if (! empty($f['required']) && ($f['type'] === 'lines' || $f['type'] === 'products' || $f['type'] === 'tags' ? empty($v) : $text === '')) {
            $errors[$at] = 'Please fill this in.';
        }

        switch ($f['type']) {
            case 'bool':
                return filter_var($v, FILTER_VALIDATE_BOOLEAN);
            case 'number':
                if ($text === '') {
                    return empty($f['blank']) ? 0 : null;
                }
                if (! is_numeric($text) || $text < ($f['min'] ?? 0) || $text > ($f['max'] ?? 100000)) {
                    $errors[$at] = 'Please enter a number'.(isset($f['max']) ? ' from '.($f['min'] ?? 0).' to '.$f['max'] : ', 0 or more').'.';

                    return null;
                }

                return empty($f['whole']) ? round((float) $text, 2) : (int) $text;
            case 'url':
                $link = Links::internal($text);
                if ($link === null) {
                    $errors[$at] = 'Links stay on this site. Pick a page from the list, or start with /';

                    return $text;
                }

                return $link;
            case 'image':
                if ($text !== '' && ! preg_match('~^(https://|/(?!/)|images/)[^\s"\'<>]+$~i', $text)) {
                    $errors[$at] = 'Please choose a picture.';
                }

                return Links::image($text);
            case 'select':
                return array_key_exists($text, $f['options']) ? $text : (string) array_key_first($f['options']);
            case 'tags':
                return array_values(array_unique(array_intersect(array_map(strval(...), is_array($v) ? array_filter($v, is_scalar(...)) : []), array_map(strval(...), array_keys($f['options'])))));
            case 'products':
                $skus = [];
                foreach (is_array($v) ? $v : [$text] as $sku) {
                    $sku = is_scalar($sku) ? trim((string) $sku) : '';
                    if ($sku === '') {
                        continue;
                    }
                    $p = Products::find($sku);
                    if (! $p) {
                        $errors[$at] = 'There is no product with the code '.$sku.'.';
                    }
                    $skus[] = (string) ($p['sku'] ?? $sku);
                }

                return empty($f['single']) ? array_values(array_unique($skus)) : ($skus[0] ?? '');
            case 'lines':
                return array_values(array_filter(array_map(static fn (mixed $l): string => is_scalar($l) ? trim((string) $l) : '', is_array($v) ? $v : []), static fn (string $l): bool => $l !== ''));
            case 'html':
                $outside = [];
                $html = Html::clean($text, $outside);
                if ($outside) {
                    $errors[$at] = 'Links stay on this site. Please change the link to '.$outside[0].'.';
                }

                return $html;
            default:
                if (mb_strlen($text) > ($f['max'] ?? 5000)) {
                    $errors[$at] = 'This is too long.';
                }

                return $text;
        }
    }
}
