<?php

namespace App\Cms;

/** Words copied from yougarden.com's information pages, blog and help centre on 22 December 2026 (data/info-content.json): starting content underneath the CMS. */
class InfoContent
{
    /** @return array{pages: array<string, array<string, string>>, posts: array<string, array<string, string>>, help: list<array{title: string, items: list<array{id: string, q: string, a: string}>}>, videos: list<array{vimeo: string, image: string, title: string, text: string}>} */
    public static function all(): array
    {
        return Cms::make()->remember('info-content', static fn (): array => json_decode((string) file_get_contents(base_path('data/info-content.json')), true));
    }
}
