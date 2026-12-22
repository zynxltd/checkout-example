<?php

namespace Tests\Feature;

use App\Cms\LiveContent;
use Tests\TestCase;

class LiveContentTest extends TestCase
{
    public function test_it_reads_a_live_product_page(): void
    {
        $cells = static fn (string $kind, array $on): string => implode('', array_map(static fn (int $i): string => '<td class="'.(in_array($i, $on, true) ? 'shade-'.$kind : '').'"></td>', range(0, 11)));
        $html = <<<'HTML'
<html><body><div class="main-image-carousel" id="main-image-carousel"><div><img src="https://s3.amazonaws.com/YouGarden/Web/500x500/1.jpg" alt="One" class="mainImg"></div>
<div onclick="showVideo('1142053321');" class="video"><img src="https://i.vimeocdn.com/x"></div><div><img src="https://s3.amazonaws.com/YouGarden/Web/500x500/1_1.jpg" alt="" class="mainImg"></div></div>
<div class="product-heading-wrapper"><h1>Hellebore 'Double Ellen' Café</h1><div class="sub-head">Grow &amp; enjoy</div></div><div class="pno-wrapper">6 x 9cm Pots &nbsp; <span class="pipe">|</span> SKU: 1</div>
<div id="product-features-carousel"><div><div class="icon"><img src="https://s3.amazonaws.com/i/pots.png"><div class="icon-desc">Perfect<br>In Pots</div></div></div></div>
<div class="overlay-wrapper"><img src="https://s3.amazonaws.com/NEW.png"></div><div class="view-size-guide" id="size-guide">SIZE GUIDE</div><div class="buy-button pre-order-msg">PRE ORDER<br><span>Late January 2027</span></div>
<div class="points"><ul> <li>Point one</li><li> Point  two </li></ul></div>
<div class="option-row " id="option-row-ST1"><div class="title">1 x 9cm Pot <span class="sku">- SKU 561027</span> <span class="preorder-msg"> - *Despatched from <strong>05/03/2027</strong></span></div><div class="price">Just: <span>£12.99</span> <span class="rrp">RRP £19.98</span></div></div>
<div class="option-row discont"><div class="title">3 x Pots <span class="sku">- SKU 561028</span></div><div class="price">ONLY: <span>£1,024.99</span></div></div>
<div class="linked-item" id="item_2"><div class="pno"> Item: 300001 </div></div>
<div id="tab-content-description"><p class="x" style="color:red">Lovely <a href="https://example.com">plant</a></p> <p></p><script>bad()</script><p>£5 &lt;b&gt;</p></div><div id="tab-content-tips">Remove old leaves.</div>
<table class="blooming-table"><tr><th>J</th></tr><tr>PLANT</tr><tr>FRUIT</tr></table></body></html>
HTML;
        $found = LiveContent::parse(str_replace(['PLANT', 'FRUIT'], [$cells('plant', [0, 11]), $cells('fruit', [6])], $html));

        $this->assertSame("Hellebore 'Double Ellen' Café", $found['name']);
        $this->assertSame('Grow & enjoy', $found['tagline']);
        $this->assertSame('6 x 9cm Pots', $found['variant']);
        $this->assertCount(2, $found['gallery']);
        $this->assertSame('1142053321', $found['vimeo_id']);
        $this->assertSame([['label' => 'Perfect In Pots', 'image' => 'https://s3.amazonaws.com/i/pots.png']], $found['features']);
        $this->assertSame(['Point one', 'Point two'], $found['bullet_points']);
        $this->assertSame(['label' => '1 x 9cm Pot', 'sku' => '561027', 'price' => 12.99, 'was_price' => 19.98, 'out_of_stock' => false, 'despatch' => '05/03/2027'], $found['variants'][0]);
        $this->assertSame([1024.99, true], [$found['variants'][1]['price'], $found['variants'][1]['out_of_stock']]);
        $this->assertSame(['300001'], $found['also_bought']);
        $this->assertSame(['https://s3.amazonaws.com/NEW.png', 'Late January 2027', true], [$found['badge'], $found['preorder'], $found['size_guide']]);
        $this->assertStringContainsString('they’re', LiveContent::parse(mb_convert_encoding('<div class="product-heading-wrapper"><h1>x</h1><div class="sub-head">they’re</div></div>', 'Windows-1252', 'UTF-8'))['tagline']);
        $this->assertSame('<p>Lovely plant</p> <p>£5 &lt;b&gt;</p>', $found['description']);
        $this->assertSame('<p>Remove old leaves.</p>', $found['tips']);
        $this->assertSame([['Jan', 'Dec'], ['Jul']], [$found['planting_months'], $found['fruiting_months']]);
        $this->assertNull(LiveContent::parse('<h1>Ooops... A 404 Error</h1>'));
    }

    public function test_the_import_is_only_on_a_local_machine(): void
    {
        config(['cms.username' => 'tom', 'cms.password' => 'a-long-password']);
        $this->post('/cms/login', ['username' => 'tom', 'password' => 'a-long-password']);
        $this->get('/cms/import')->assertNotFound();
        $this->postJson('/cms/import/511603')->assertNotFound();
    }
}
