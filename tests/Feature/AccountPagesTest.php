<?php

namespace Tests\Feature;

use App\Cms\Links;
use Tests\TestCase;

class AccountPagesTest extends TestCase
{
    public function test_every_signed_in_page_has_the_site_header_and_footer_and_stays_on_the_site(): void
    {
        foreach (['guest', 'club'] as $type) {
            $this->get('/account/demo-login/'.$type)->assertRedirect();
            $todo = ['/account', '/account/information/edit'];
            $seen = [];
            while ($url = array_shift($todo)) {
                if (isset($seen[$url])) {
                    continue;
                }
                $seen[$url] = true;
                $page = $this->get($url);
                $this->assertSame(200, $page->status(), $url." goes to ".$page->headers->get("Location"));
                $html = $page->getContent();
                $this->assertStringContainsString('id="yh"', $html, $url);
                $this->assertStringContainsString('id="site-footer"', $html, $url);
                preg_match_all('~<a\b[^>]*\shref="([^"#]+)"~', $html, $links);
                foreach ($links[1] as $link) {
                    $link = html_entity_decode($link);
                    $this->assertNotNull(Links::internal($link), $link.' on '.$url);
                    $path = (string) parse_url($link, PHP_URL_PATH);
                    if (str_starts_with($path, '/account') && ! str_contains($path, 'log')) {
                        $todo[] = $path.(($query = parse_url($link, PHP_URL_QUERY)) ? '?'.$query : '');
                    }
                }
            }
            $this->assertArrayHasKey('/account/orders/OR15284193/track', $seen);
        }
    }
}
