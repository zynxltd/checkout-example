<?php

namespace Tests\Feature;

use App\Cms\Cms;
use App\Cms\Documents;
use App\Cms\Products;
use App\Cms\Schema;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CmsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['cms.username' => 'tom', 'cms.password' => 'a-long-password']);
    }

    public function test_club_layouts_and_editor_shortcuts(): void
    {
        $this->signIn();
        $this->get('/cms')->assertOk()->assertSee('Header and USPs')->assertSee('Discount Club');
        $this->get('/cms/edit/club')->assertOk()->assertSee('Jump to field')->assertSee('Compare live layout');
        foreach (['new', 'live'] as $layout) {
            $page = $this->get(route('demo.club', $layout === 'live' ? ['design' => 'live'] : []));
            $page->assertOk()->assertSee('player.vimeo.com/video/1042959854')
                ->assertSee('Now £10 Per Year')->assertSee('£20 Per Year');
            $this->assertSame(2, substr_count($page->getContent(), 'data-club-sku="'));
            $this->assertSame($layout === 'new', str_contains($page->getContent(), 'id="annual-spend"'));
        }
    }

    private function signIn(): void
    {
        $this->post('/cms/login', ['username' => 'tom', 'password' => 'a-long-password'])->assertRedirect('/cms');
    }

    /** Save as the editor does. @param array<string, mixed> $changes */
    private function save(string $key, array $changes): TestResponse
    {
        $doc = Documents::find($key);

        return $this->putJson('/cms/edit/'.$key, ['data' => array_replace($doc['data'], $changes), 'rev' => md5(json_encode($doc['data']))]);
    }

    public function test_it_needs_the_right_login(): void
    {
        $this->get('/cms')->assertRedirect('/cms/login');
        $this->putJson('/cms/edit/home', [])->assertUnauthorized();
        $this->post('/cms/login', ['username' => 'tom', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->get('/cms')->assertRedirect('/cms/login');
        $this->signIn();
        $this->get('/cms')->assertOk();
        config(['cms.password' => 'changed']);
        $this->get('/cms')->assertRedirect('/cms/login');
    }

    public function test_with_no_password_it_is_off_unless_on_a_local_machine(): void
    {
        config(['cms.password' => '']);
        $this->get('/cms')->assertRedirect('/cms/login');
        $this->get('/cms/login')->assertOk()->assertSee('switched off');
        $this->post('/cms/login', ['username' => 'tom', 'password' => 'x'])->assertSessionHasErrors();
        $this->app['env'] = 'local';
        $this->get('/cms')->assertOk();
    }

    /** @return array<string, array{string}> */
    public static function documents(): array
    {
        $keys = [...array_keys(Documents::SINGLE), 'product/PA021', 'product/511603', 'page/about-us', 'page/privacy-policy', 'category/garden-plants/roses'];

        return array_combine($keys, array_map(static fn (string $k): array => [$k], $keys));
    }

    #[DataProvider('documents')]
    public function test_everything_opens_and_saves_unchanged(string $key): void
    {
        $this->signIn();
        $this->get('/cms/edit/'.$key)->assertOk();
        $before = $this->get(Documents::find($key)['preview'])->assertOk()->getContent();
        $this->save($key, [])->assertOk();
        $this->assertNotNull(Cms::make()->get($key));
        $after = $this->get(Documents::find($key)['preview'])->assertOk()->getContent();
        $words = static fn (string $html): string => preg_replace('~\s+~', ' ', html_entity_decode(strip_tags(preg_replace('~<(script|style)\b.*?</\1>~s', '', $html)), ENT_QUOTES | ENT_HTML5));
        $this->assertSame($words($before), $words($after));
    }

    public function test_a_price_change_shows_everywhere(): void
    {
        $this->signIn();
        $this->save('product/511603', ['name' => 'Holly pair', 'price' => 41.5])->assertOk();
        $this->get('/products/511603/holly-pair')->assertOk()->assertSee('41.50');
        $this->get('/products/511603/old-name')->assertRedirect('/products/511603/holly-pair');
        $this->get('/christmas')->assertSee('Holly pair')->assertSee('41.50');
        $this->get('/?season=christmas')->assertSee('41.50');
        $this->postJson('/cart/add', ['sku' => '511603'])->assertOk()->assertSee('41.50');
    }

    public function test_home_hero_schedule_is_inclusive_in_london_and_overrides_season(): void
    {
        $this->signIn();
        $offer = Documents::data('home')['offers'][0];
        $offer['season'] = 'christmas';
        $offer['start_date'] = '2027-06-02';
        $offer['end_date'] = '2027-06-01';
        $this->save('home', ['offers' => [$offer]])->assertJsonValidationErrors('offers.0.end_date');
        $offer['end_date'] = '2027-06-02';
        $this->save('home', ['offers' => [$offer]])->assertOk();
        $this->travelTo(now()->parse('2027-06-01 22:59:59 UTC'));
        $this->get('/')->assertOk()->assertDontSee('data-ms-panel=', false);
        $this->travelTo(now()->parse('2027-06-01 23:00:00 UTC'));
        $this->get('/')->assertOk()->assertSee('data-ms-panel=', false)->assertDontSee('data-ms-pause', false)
            ->assertDontSee('hero-patio-roses-wide.webp?v=', false);
        $this->travelTo(now()->parse('2027-06-02 22:59:59 UTC'));
        $this->get('/')->assertSee('data-ms-panel=', false);
        $this->travelTo(now()->parse('2027-06-02 23:00:00 UTC'));
        $this->get('/')->assertDontSee('data-ms-panel=', false);
    }

    public function test_menu_footer_and_home_edits_show_on_the_site(): void
    {
        $this->signIn();
        $menu = Documents::data('menu-v2');
        $menu['items'][3]['label'] = 'Rose garden';
        $menu['items'][3]['photos'][0]['image'] = '/media/new-rose.jpg';
        $this->save('menu-v2', $menu)->assertOk();
        $this->get('/pages/contact-us')->assertSee('Rose garden')->assertSee('/media/new-rose.jpg', false);

        $footer = Documents::data('footer');
        array_unshift($footer['columns'][0]['links'], ['label' => 'Ask a gardener', 'url' => '/pages/contact-us']);
        $this->save('footer', $footer)->assertOk();
        $this->get('/account/login')->assertSee('Ask a gardener');

        $this->save('home', ['welcome' => ['title' => 'Hello growers', 'subtitle' => '', 'text' => '']])->assertOk();
        $this->get('/')->assertSee('Hello growers');
    }

    public function test_outside_links_and_scripts_are_refused(): void
    {
        $this->signIn();
        $footer = Documents::data('footer');
        $footer['columns'][0]['links'][0]['url'] = 'https://example.com/x';
        $this->save('footer', $footer)->assertStatus(422)->assertJsonStructure(['errors' => ['columns.0.links.0.url']]);
        $this->save('page/contact-us', ['body' => '<p>Hi <a href="https://example.com">there</a></p>'])->assertStatus(422);
        $this->save('page/contact-us', ['body' => '<p onclick="x()">Café £5</p><script>alert(1)</script><a href="javascript:alert(1)">x</a>'])->assertStatus(422);
        $this->save('page/contact-us', ['body' => '<p onclick="x()">Café £5</p><script>alert(1)</script><img src="x" onerror="y()">'])->assertOk();
        $this->get('/pages/contact-us')->assertSee('Café £5', false)->assertDontSee('onclick="x()"', false)->assertDontSee('alert(1)', false)->assertDontSee('onerror', false);
    }

    public function test_making_hiding_and_deleting(): void
    {
        $this->signIn();
        $this->post('/cms/list/products', ['name' => 'Test rose', 'sku' => 'zz1'])->assertRedirect('/cms/edit/product/ZZ1');
        $this->post('/cms/list/products', ['name' => 'Again', 'sku' => 'ZZ1'])->assertSessionHasErrors('sku');
        $this->post('/cms/logout');
        $this->get('/products/ZZ1/test-rose')->assertNotFound();
        $this->signIn();
        $this->get('/products/ZZ1/test-rose')->assertOk();
        $this->save('product/ZZ1', ['image' => ''])->assertStatus(422);
        $this->save('product/ZZ1', ['status' => 'live', 'price' => 7.5, 'image' => '/images/products/401842.jpg'])->assertOk();
        $this->get('/shop/garden-plants/roses')->assertSee('Test rose');
        $this->delete('/cms/edit/product/ZZ1')->assertRedirect('/cms/list/products');
        $this->get('/products/ZZ1/test-rose')->assertNotFound();

        $this->post('/cms/list/pages', ['name' => 'Spring show', 'kind' => 'blog'])->assertRedirect('/cms/edit/page/spring-show');
        $this->save('page/spring-show', ['status' => 'live'])->assertOk();
        $this->get('/blog')->assertSee('Spring show');
        $this->get('/pages/spring-show')->assertRedirect('/blog/spring-show');
        $this->post('/cms/list/categories', ['name' => 'Wild flowers', 'parent' => 'garden-plants'])->assertRedirect('/cms/edit/category/garden-plants/wild-flowers');
        $this->save('category/garden-plants/wild-flowers', ['status' => 'live', 'products' => ['511603']])->assertOk();
        $this->get('/shop/garden-plants/wild-flowers')->assertOk()->assertSee('holly trees');
    }

    public function test_undo_reset_and_two_people_editing(): void
    {
        $this->signIn();
        $rev = md5(json_encode(Documents::data('settings')));
        $this->save('settings', ['per_page' => 8])->assertOk();
        $this->putJson('/cms/edit/settings', ['data' => ['per_page' => 50], 'rev' => $rev])->assertStatus(409);
        $this->save('settings', ['per_page' => 12])->assertOk();
        $this->post('/cms/undo/settings');
        $this->assertSame(8, Documents::data('settings')['per_page']);
        $this->delete('/cms/edit/settings');
        $this->assertSame(24, Documents::data('settings')['per_page']);
        $this->save('settings', ['per_page' => 'lots'])->assertStatus(422);
    }

    public function test_pictures(): void
    {
        $this->signIn();
        $src = $this->postJson('/cms/pictures', ['picture' => UploadedFile::fake()->image('My rose!.jpg', 20, 20)])->assertOk()->json('src');
        $this->assertMatchesRegularExpression('~^/media/my-rose-\w{6}\.jpg$~', $src);
        $this->get($src)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->postJson('/cms/pictures', ['picture' => UploadedFile::fake()->createWithContent('x.jpg', '<?php echo 1;')])->assertStatus(422);
        $this->save('product/511603', ['image' => $src])->assertOk();
        $this->delete('/cms/pictures/'.basename($src))->assertSessionHas('problem');
        $this->get('/cms/pictures')->assertOk();
        $this->get('/media/..%2Fcontent%2Fhome.json')->assertNotFound();
    }

    public function test_lists_search_and_categories_page_numbers(): void
    {
        $this->signIn();
        foreach (['products', 'pages', 'categories'] as $type) {
            $this->get('/cms/list/'.$type)->assertOk();
        }
        $this->get('/cms/list/products?q=holly')->assertSee('Pair of holly trees')->assertDontSee('Sicilian');
        $this->get('/shop-by-price?max=20')->assertSee('data-per-page="24"', false)->assertDontSee('Quick view');
        $this->get('/search/suggest?q=rose')->assertOk()->assertJsonFragment(['label' => 'Roses']);
        $this->get('/search?q=zzzz')->assertOk()->assertSee('could not find anything');
    }

    public function test_damaged_content_falls_back_to_the_default(): void
    {
        Storage::disk('cms')->put('content/home.json', '{broken');
        $this->get('/')->assertOk()->assertSee('Welcome to YouGarden');
    }

    public function test_missing_fields_cannot_break_a_page(): void
    {
        $errors = [];
        $clean = Schema::clean(Documents::fields('home'), ['offers' => [['title' => 'x']]], $errors);
        $this->assertNotEmpty($errors);
        $this->assertSame('', $clean['offers'][0]['line']);
        $this->assertNotEmpty(Products::live());
    }

    public function test_fast_order_adds_to_the_basket(): void
    {
        $this->post('/fast-order', ['codes' => ['511603', ''], 'qty' => [2, 1]])->assertRedirect('/basket');
        $this->get('/basket')->assertSee('holly trees');
        $this->from('/pages/fast-order')->post('/fast-order', ['codes' => ['nope'], 'qty' => [1]])->assertRedirect('/pages/fast-order')->assertSessionHas('fast_order');
    }

    public function test_the_preview_shows_a_draft_without_saving_it(): void
    {
        $this->signIn();
        $data = array_replace(Documents::data('home'), ['welcome' => ['title' => 'Only a draft', 'subtitle' => '', 'text' => '']]);
        $this->postJson('/cms/draft/home', ['data' => $data])->assertOk();
        $this->get('/?cms_preview=1')->assertOk()->assertSee('Only a draft');
        $this->get('/')->assertOk()->assertDontSee('Only a draft');
        $this->assertNull(Cms::make()->get('home'));
        $this->postJson('/cms/draft/product/511603', ['data' => ['tagline' => 'Draft line'] + Products::all()['511603']])->assertOk();
        $this->get(Products::url(Products::all()['511603']).'?cms_preview=1')->assertOk()->assertSee('Draft line');

        $this->post('/cms/logout');
        $this->get('/?cms_preview=1')->assertDontSee('Only a draft')->assertDontSee('Edit this page');
        $this->postJson('/cms/draft/home', ['data' => $data])->assertUnauthorized();
    }

    public function test_the_edit_button_opens_the_right_screen_for_editors_only(): void
    {
        $this->get('/sale')->assertDontSee('Edit this page');
        $this->signIn();
        foreach (['/' => 'home', '/sale' => 'listing/sale', '/pdp' => 'product/PA021', '/products/511603/pair-of-holly-trees-with-pinecone-planters' => 'product/511603', '/shop/garden-plants/roses' => 'category/garden-plants/roses', '/pages/contact-us' => 'page/contact-us', '/about-us' => 'page/about-us', '/basket' => 'texts'] as $url => $key) {
            $this->get($url)->assertOk()->assertSee(route('cms.edit', $key, false).'"', false);
        }
    }

    public function test_quick_changes_from_the_product_list(): void
    {
        $this->signIn();
        $original = Products::all()['511603']['price'];
        $this->get('/cms/list/products?q=511603')->assertOk()
            ->assertSee('£'.number_format($original, 2))->assertDontSee('name="price"', false)
            ->assertSee('name="in_stock"', false);
        $this->postJson('/cms/quick/511603', ['field' => 'price', 'value' => '31.25'])->assertStatus(422);
        $this->postJson('/cms/quick/511603', ['field' => 'in_stock', 'value' => '0'])->assertOk();
        $this->assertSame($original, Products::all()['511603']['price']);
        $this->assertFalse(Products::all()['511603']['in_stock']);
        foreach ([['price', ''], ['price', '-4'], ['name', 'x']] as [$field, $value]) {
            $this->postJson('/cms/quick/511603', ['field' => $field, 'value' => $value])->assertStatus(422);
        }
        $this->postJson('/cms/quick/PA021', ['field' => 'price', 'value' => '1'])->assertStatus(422);
        $this->get('/cms')->assertSee('Pair of holly trees')->assertSee('out of stock');
        $this->get('/cms/list/products?in=garden-plants/roses')->assertOk()->assertSee('Rose of the Year')->assertDontSee('Pair of holly');
    }

    public function test_search_and_tabs_cover_everything(): void
    {
        $this->signIn();
        $found = collect($this->getJson('/cms/find')->assertOk()->json());
        $this->assertTrue($found->contains(fn (array $x): bool => $x['label'] === 'Footer: Social and company' && str_contains($x['words'], 'Social icons')));
        foreach ($found->where('label', '!=', 'Pictures') as $x) {
            $this->assertNotNull(Documents::find(str_replace('/cms/edit/', '', strtok($x['url'], '#'))), $x['url']);
        }
        foreach ([...array_keys(Documents::SINGLE), 'product/511603', 'page/about-us', 'category/houseplants'] as $key) {
            $tabs = Documents::sections($key);
            $this->assertNotContains('more', array_column($tabs, 'id'), $key);
            if ($tabs) {
                $this->assertEqualsCanonicalizing(array_keys(Documents::find($key)['fields']), array_merge(...array_column($tabs, 'fields')));
            }
        }
    }

    public function test_every_product_page_has_the_same_design(): void
    {
        foreach (['511603', '300165', '600004'] as $sku) {
            $this->get(Products::url(Products::all()[$sku]))->assertOk()->assertSee('demo-pdp--yg-live', false)->assertSee('yg-pdp-601.js', false)->assertSee('class="points"', false)->assertSee('tab-content-description', false);
        }
        $this->assertNotContains('600004', \App\Cms\Categories::skus('grow-your-own-fruit-and-veg/fruit-trees')); // Tulip 'Apricot Foxx'
    }
}
