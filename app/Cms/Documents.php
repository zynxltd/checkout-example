<?php

namespace App\Cms;

use App\Cms\Schema as S;
use App\Services\DemoCart;
use App\Services\TvLiveShow;
use App\Support\FeefoScore;
use App\Support\PhotoMenu;
use App\Support\PhotoMenuV2;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Everything that can be edited in the CMS: its fields, its starting content and the page it shows on. */
class Documents
{
    /** One-off documents, in sidebar order: key => [label, group] */
    public const SINGLE = [
        'home' => ['Home page', 'Pages'], 'hub' => ['Garden plants', 'Pages'], 'club' => ['Join the Club', 'Pages'], 'tv' => ['YouGarden TV', 'Pages'],
        'texts' => ['Basket, account and search', 'Pages'],
        'listing/sale' => ['Sale', 'Shop'], 'listing/new' => ['New in', 'Shop'], 'listing/christmas' => ['Christmas', 'Shop'],
        'listing/perennials' => ['Perennials', 'Shop'], 'listing/price' => ['Shop by price', 'Shop'],
        'menu' => ['Menu bar', 'On every page'], 'menu-v2' => ['Menu bar, version 2', 'On every page'], 'header' => ['Header', 'On every page'], 'footer' => ['Footer', 'On every page'], 'settings' => ['Settings', 'On every page'],
    ];

    private const HUB_BANNER = '/images/home-preview/live/hero-slide-garden-poster.jpg';

    /** The tabs of the editor: tab => its fields. Types without any show as one page. */
    private const SECTIONS = [
        'home' => ['Banners' => ['offers', 'delivery_bar'], 'Categories' => ['cats_title', 'cats', 'sale_tile'], 'Products and prices' => ['tabs', 'prices_title', 'prices'], 'Club and catalogue' => ['club', 'catalogue'], 'Reviews and welcome' => ['reviews', 'welcome'], 'Garden tips' => ['tips_title', 'tips'], 'Google' => ['page_title', 'seo_description', 'heading']],
        'product' => ['Name and price' => ['name', 'status', 'price', 'was_price', 'variant', 'in_stock', 'variants', 'tagline'], 'Pictures' => ['image', 'gallery', 'vimeo_id'], 'Words' => ['bullet_points', 'description', 'features', 'care', 'tips', 'delivery', 'planting_months', 'flowering_months', 'fruiting_months'], 'Where it shows' => ['categories', 'card_label', 'card_price', 'card_discount', 'also_bought', 'handpicked'], 'Reviews' => ['rating', 'reviews', 'popular_views'], 'Google' => ['seo_title', 'seo_description']],
        'page' => ['Content' => ['title', 'status', 'type', 'date', 'topic', 'intro', 'image', 'body'], 'Google' => ['seo_title', 'seo_description']],
        'category' => ['Name and banner' => ['title', 'status', 'intro', 'image', 'read_more'], 'Words' => ['seo_heading', 'seo_intro', 'seo_more_heading', 'seo_more'], 'Products' => ['match', 'products'], 'Google' => ['seo_title', 'seo_description']],
        'listing' => ['Top of the page' => ['title', 'kicker', 'lede', 'read_more', 'banner_image'], 'Products' => ['grid_title', 'products'], 'Filter buttons' => ['filters_label', 'filters'], 'Google' => ['page_title', 'seo_description']],
        'menu' => ['Menu buttons' => ['items'], 'New and Sale buttons' => ['buttons']],
        'menu-v2' => ['Menu buttons' => ['items'], 'New and Sale buttons' => ['buttons']],
        'footer' => ['Links' => ['columns'], 'Guarantee' => ['guarantee_title', 'guarantee_points', 'guarantee_link', 'guarantee_url', 'guarantee_image'], 'Social and company' => ['social', 'payments_title', 'legal']],
        'hub' => ['Top of the page' => ['title', 'subtitle', 'seo_intro', 'banner_image'], 'Category tiles' => ['tiles'], 'Questions' => ['faqs'], 'Google' => ['page_title', 'seo_description']],
        'club' => ['Top of the page' => ['title', 'eyebrow', 'opening', 'intro'], 'Memberships' => ['auto_title', 'auto_text', 'manual_title', 'manual_text'], 'Benefits' => ['benefits_title', 'benefits_intro', 'benefits', 'note'], 'Google' => ['page_title', 'seo_description']],
        'tv' => ['Content' => ['title', 'heading', 'intro'], 'Google' => ['page_title', 'seo_description']],
        'texts' => ['Basket' => ['basket_title', 'basket_empty'], 'Plant Finder' => ['finder_title', 'finder_intro'], 'Sign in' => ['login_title', 'login_intro'], 'Blog' => ['blog_title', 'blog_intro']],
    ];

    /** @return list<array{id: string, label: string, fields: list<string>}> */
    public static function sections(string $key): array
    {
        $type = explode('/', $key, 2)[0];
        $has = array_keys(self::fields(isset(self::SINGLE[$key]) ? $key : $type));
        $out = [];
        $used = [];
        foreach (self::SECTIONS[$type] ?? [] as $label => $names) {
            if ($names = array_values(array_intersect($names, $has))) {
                $out[] = ['id' => Str::slug($label), 'label' => $label, 'fields' => $names];
                array_push($used, ...$names);
            }
        }
        if ($out && $rest = array_values(array_diff($has, $used))) { // a field nobody put in a tab still has to show
            $out[] = ['id' => 'more', 'label' => 'More', 'fields' => $rest];
        }

        return $out;
    }

    /** What the "Edit this page" button on the site opens, or null where there is nothing to edit. */
    public static function keyForRequest(Request $request): ?string
    {
        $name = (string) $request->route()?->getName();
        foreach (Listings::KEYS as $id => [, $route]) {
            if ($route === $name) {
                return 'listing/'.$id;
            }
        }
        $key = match ($name) {
            'demo.home' => 'home', 'demo.listing.garden-plants' => 'hub', 'demo.club' => 'club', 'demo.tv-live' => 'tv',
            'demo.basket', 'demo.plant-finder', 'demo.account.login', 'demo.blog' => 'texts',
            'demo.product' => 'product/'.(Products::find((string) $request->route('sku'))['sku'] ?? ''), 'demo.pdp' => 'product/'.(Products::find(DemoCart::PDP_SKU)['sku'] ?? ''),
            'demo.category' => 'category/'.trim(strtolower((string) $request->route('path')), '/'),
            'demo.page', 'demo.blog.post' => 'page/'.$request->route('slug'),
            default => ($slug = array_search($name, Pages::FIXED, true)) ? 'page/'.$slug : '',
        };

        return $key !== '' && self::find($key) ? $key : null;
    }

    /**
     * Everything the CMS search can open. Tabs are listed too, with the names of their fields, so "logo" or "social" finds the right screen.
     *
     * @return list<array{label: string, small: string, url: string, words: string, image: string}>
     */
    public static function index(): array
    {
        $list = [];
        $add = static function (string $label, string $small, string $url, string $words = '', string $image = '') use (&$list): void {
            $list[] = ['label' => $label, 'small' => $small, 'url' => $url, 'words' => $words, 'image' => $image === '' ? '' : asset($image)];
        };
        foreach (self::SINGLE as $key => [$label, $group]) {
            $url = route('cms.edit', $key, false);
            $fields = self::fields($key);
            $names = static fn (array $keys): string => implode(' ', array_map(static fn (string $k): string => $fields[$k]['label'], $keys));
            $sections = self::sections($key);
            $add($label, $group, $url, $sections ? '' : $names(array_keys($fields)));
            foreach ($sections as $s) {
                $add($label.': '.$s['label'], $group, $url.'#'.$s['id'], $names($s['fields']));
            }
        }
        $add('Pictures', 'Upload and delete', route('cms.pictures', [], false), 'images photos');
        foreach (Pages::all() as $p) {
            $add($p['title'], $p['type'] === 'blog' ? 'Blog post' : 'Information page', route('cms.edit', 'page/'.$p['slug'], false), $p['slug']);
        }
        foreach (Categories::all() as $path => $c) {
            $parent = Categories::parent($path);
            $add($c['title'], 'Category'.($parent ? ' in '.Categories::all()[$parent]['title'] : ''), route('cms.edit', 'category/'.$path, false), $path);
        }
        foreach (Products::all() as $p) {
            $add($p['name'], 'Product, SKU '.$p['sku'], route('cms.edit', 'product/'.$p['sku'], false), implode(' ', array_column($p['variants'], 'sku')), $p['image']);
        }

        return $list;
    }

    /** A document's content: the saved version or the default. @return array<string, mixed> */
    public static function data(string $key): array
    {
        $data = Cms::make()->doc($key, static fn (): array => self::default($key));

        // Older Club documents predate some of its fields
        return match ($key) {
            'club' => $data + Club::defaults(),
            'hub' => $data + ['banner_image' => self::HUB_BANNER], // and older Garden plants ones its banner
            default => $data,
        };
    }

    /**
     * @return array{key: string, title: string, fields: array<string, array<string, mixed>>, data: array<string, mixed>, default: ?array<string, mixed>, preview: string, help: string, deletable: bool, back: string}|null
     */
    public static function find(string $key): ?array
    {
        [$type, $id] = array_pad(explode('/', $key, 2), 2, '');
        $make = static fn (string $title, array $fields, array $data, ?array $default, string $preview, string $help = '', string $back = ''): array => [
            'key' => $key, 'title' => $title, 'fields' => $fields, 'data' => $data, 'default' => $default, 'preview' => $preview, 'help' => $help, 'deletable' => $default === null, 'back' => $back,
        ];

        if (isset(self::SINGLE[$key])) {
            $preview = match (true) {
                $key === 'listing/price' => route('demo.price', ['max' => 10], false),
                $type === 'listing' => route(Listings::KEYS[$id][1], [], false),
                $key === 'hub' => route('demo.listing.garden-plants', [], false),
                $key === 'club' => route('demo.club', [], false),
                $key === 'tv' => route('demo.tv-live', [], false),
                $key === 'texts' => route('demo.basket', [], false),
                default => route('demo.home', [], false),
            };

            return $make(self::SINGLE[$key][0], self::fields($key), self::data($key), self::default($key), $preview, self::HELP[$key] ?? '');
        }

        if ($type === 'product' && ($p = Products::all()[$id] ?? null)) {
            return $make($p['name'], self::fields('product'), $p, Products::default($id), Products::url($p), 'SKU '.$p['sku'], 'products');
        }
        if ($type === 'page' && ($p = Pages::find($id))) {
            return $make($p['title'], self::fields('page'), $p, Pages::default($id), Pages::url($p), '', 'pages');
        }
        if ($type === 'category' && ($c = Categories::all()[$id] ?? null)) {
            $own = Categories::pageRoute($id);

            return $make($c['title'], self::fields('category'), Categories::withLive($c), ($default = Categories::default($id)) ? Categories::withLive($default) : null, Categories::url($id), $own ? 'This category has a designed page of its own, under Pages. Edit its words and products there.' : '', 'categories');
        }

        return null;
    }

    private const HELP = [
        'home' => 'Set dates on each banner or leave both blank to use its seasonal setting. If no banners are active, the homepage skips the hero.',
        'menu-v2' => 'The menu shoppers see, ordered by GA4 views and sales. Each row is one button on the green bar. Open one to change its photos, offer and columns of links.',
        'menu' => 'Version 1, the earlier menu. See it with ?menu=v1 at the end of a link. Each row is one button on the green bar. Open one to change its photos, offer and columns of links.',
        'listing/sale' => 'Words in "Filters" link a product to the round filter buttons, for example: garden clearance.',
        'listing/price' => 'Products are added by themselves, from their prices. Use {price} where the amount should go.',
        'settings' => 'These apply to the whole site.',
    ];

    /** @return array<string, mixed> */
    private static function default(string $key): array
    {
        $r = static fn (string $name, array $p = []): string => route($name, $p, false);

        return match ($key) {
            'menu' => PhotoMenu::defaults(),
            'menu-v2' => PhotoMenuV2::defaults(),
            'header' => [
                'promises' => [
                    ['image' => '/images/usp_bar/icon_4_YG.png', 'text' => 'Rated '.FeefoScore::RATING.'/5 From '.FeefoScore::roundedReviews().' Reviews'],
                    ['image' => '/images/usp_bar/icon_3_YG.png', 'text' => 'Double Guarantee On Hardy Plants'],
                    ['image' => '/images/usp_bar/icon_1_YG.png', 'text' => 'Trusted By Over 800k Gardeners'],
                ],
                'logo' => '/images/yougarden-logo.png', 'search_placeholder' => 'Search plants, trees or outdoor living',
            ],
            'footer' => [
                'guarantee_title' => 'Our double guarantee to you',
                'guarantee_points' => ["If you're not totally happy with your order, return it within 30 days and we'll replace or refund in full!", "Should any hardy plant fail to thrive thereafter, we'll replace free of charge - you just pay the P&P"],
                'guarantee_link' => 'Lifetime guarantee', 'guarantee_url' => $r('demo.lifetime-guarantee'), 'guarantee_image' => '/images/home-preview/mobile-shop/bulb-clearance-wide.jpg',
                'columns' => array_map(static fn (string $title, array $links): array => ['title' => $title, 'links' => array_map(static fn (array $l): array => ['label' => $l[0], 'url' => $l[1]], $links)], ['Help', 'Garden advice', 'Shopping'], [
                    [['Customer Services', $r('demo.page', ['customer-services'])], ['Delivery', $r('demo.standard-delivery')], ['Track Order', $r('demo.account.orders')], ['Lifetime Guarantee', $r('demo.lifetime-guarantee')], ['Contact Us', $r('demo.page', ['contact-us'])], ['Catalogue Request', $r('demo.page', ['catalogue-request'])], ['Fast Order', $r('demo.page', ['fast-order'])], ['Join The Team', $r('demo.page', ['join-the-team'])], ['Wholesale Enquiries', $r('demo.page', ['wholesale-enquiries'])]],
                    [['Jobs To Do This Month', $r('demo.page', ['jobs-to-do-this-month'])], ['Plant Care Instructions', $r('demo.page', ['plant-care-instructions'])], ['Plant Finder', $r('demo.plant-finder')], ['Affiliate Programme', $r('demo.page', ['affiliate-programme'])], ['Videos', $r('demo.page', ['videos'])], ['Blog', $r('demo.blog')]],
                    [['eGift Vouchers', $r('demo.page', ['egift-vouchers'])], ['About Us', $r('demo.about-us')], ['Terms & Conditions', $r('demo.page', ['terms-and-conditions'])], ['Privacy policy', $r('demo.page', ['privacy-policy'])], ['Cookie policy', $r('demo.page', ['cookie-policy'])], ['Modern Slavery Policy', $r('demo.page', ['modern-slavery-policy'])], ['YouGarden Reviews', $r('demo.page', ['yougarden-reviews'])], ['Discount Codes', $r('demo.page', ['discount-codes'])]],
                ]),
                'payments_title' => 'All major payments accepted',
                'social' => array_map(static fn (string $n): array => ['network' => $n, 'url' => $r('demo.page', ['follow-us']).'#'.$n], ['youtube', 'facebook', 'instagram', 'pinterest']),
                'legal' => ['Registered Company Name: YouGarden. Registered Company Address: Eventus House, Sunderland Road, Market Deeping, Peterborough, PE6 8FD.', 'Registered Company Number: 07864712. Registered in England & Wales.', 'YouGarden is a Shopping @ Home Limited Company.'],
            ],
            'settings' => ['per_page' => 24],
            'home' => Home::defaults(),
            'hub' => self::hub(),
            'tv' => ['page_title' => 'YouGarden TV | Watch live from the Potting Shed', 'seo_description' => ''] + TvLiveShow::pageCopy() + ['title' => 'Live from the Potting Shed'],
            'club' => Club::defaults(),
            'texts' => [
                'basket_title' => 'Your Shopping Basket', 'basket_empty' => 'Your shopping basket is empty.',
                'finder_title' => 'Plant Finder', 'finder_intro' => 'Use the filters to find plants that suit your garden — by planting, flowering or fruiting time, category and characteristics.',
                'login_title' => 'Welcome back', 'login_intro' => 'Sign in to track orders, manage delivery details, and access Club offers.',
                'blog_title' => 'Garden tips and inspiration', 'blog_intro' => 'Seasonal jobs, plant care and ideas from our growers.',
            ],
            default => Listings::default(substr($key, 8)),
        };
    }

    /** @return array<string, mixed> */
    private static function hub(): array
    {
        $h = DemoCart::gardenPlantsHub();

        return [
            'page_title' => $h['title'].' | Outdoor Plants for Sale UK — YouGarden', 'seo_description' => $h['subtitle'], 'title' => $h['title'], 'subtitle' => $h['subtitle'], 'seo_intro' => $h['seo_intro'], 'banner_image' => self::HUB_BANNER,
            'tiles' => array_map(static fn (array $t): array => ['label' => $t['label'], 'url' => (string) Links::internal($t['url']), 'image' => Links::image($t['image'])], $h['tiles']),
            'faqs' => $h['faqs'],
        ];
    }

    /** @return array<string, array<string, mixed>> */
    public static function fields(string $type): array
    {
        $seo = [
            'page_title' => S::field('text', 'Browser and Google title', ['max' => 150]),
            'seo_description' => S::field('area', 'Google description', ['max' => 400, 'help' => 'One or two sentences shown under the title in search results.']),
        ];
        $status = S::field('select', 'Status', ['options' => ['live' => 'Live', 'hidden' => 'Hidden']]);

        return match ($type) {
            'header' => [
                'promises' => S::list('Promises above the logo', 'Promise', ['text' => S::field('text', 'Text', ['required' => true]), 'image' => S::field('image', 'Icon', ['help' => 'Leave empty for the purple Club star.'])], ['title' => 'text', 'min' => 1, 'max' => 4]),
                'logo' => S::field('image', 'Logo', ['required' => true]),
                'search_placeholder' => S::field('text', 'Words in the search box', ['max' => 80]),
            ],
            'menu', 'menu-v2' => [
                'items' => S::list('Menu buttons', 'Menu button', [
                    'label' => S::field('text', 'Name', ['required' => true, 'max' => 40]),
                    'url' => S::field('url', 'Link', ['required' => true]),
                    'photos' => S::list('Photos along the top', 'Photo', ['label' => S::field('text', 'Name', ['required' => true]), 'image' => S::field('image', 'Picture', ['required' => true]), 'url' => S::field('url', 'Link', ['required' => true])], ['title' => 'label', 'max' => 5]),
                    'offer' => S::group('Offer on the right', ['title' => S::field('text', 'Title'), 'image' => S::field('image', 'Picture'), 'url' => S::field('url', 'Link')], ['help' => 'Leave the title empty to hide it.']),
                    'columns' => S::list('Columns of links', 'Column', [
                        'groups' => S::list('Groups in this column', 'Group', [
                            'title' => S::field('text', 'Heading', ['required' => true]), 'url' => S::field('url', 'Heading link', ['help' => 'Can be left empty.']),
                            'links' => S::list('Links', 'Link', ['label' => S::field('text', 'Name', ['required' => true]), 'url' => S::field('url', 'Link', ['required' => true])], ['title' => 'label', 'compact' => true]),
                        ], ['title' => 'title']),
                    ], ['title' => 'groups.0.title', 'max' => 6]),
                    'phone_image' => S::field('image', 'Picture in the phone menu', ['help' => 'Leave empty to use the first photo.']),
                ], ['title' => 'label', 'min' => 1, 'max' => 10]),
                'buttons' => S::list('Coloured buttons at the end', 'Button', ['label' => S::field('text', 'Name', ['required' => true, 'max' => 20]), 'url' => S::field('url', 'Link', ['required' => true]), 'colour' => S::field('select', 'Colour', ['options' => ['purple' => 'Purple', 'red' => 'Red']])], ['title' => 'label', 'max' => 2]),
            ],
            'footer' => [
                'guarantee_title' => S::field('text', 'Guarantee heading'), 'guarantee_points' => S::field('lines', 'Guarantee points', ['help' => 'One per line.']),
                'guarantee_link' => S::field('text', 'Button words'), 'guarantee_url' => S::field('url', 'Button link'), 'guarantee_image' => S::field('image', 'Picture'),
                'columns' => S::list('Columns of links', 'Column', ['title' => S::field('text', 'Heading', ['required' => true]), 'links' => S::list('Links', 'Link', ['label' => S::field('text', 'Name', ['required' => true]), 'url' => S::field('url', 'Link', ['required' => true])], ['title' => 'label', 'compact' => true])], ['title' => 'title', 'max' => 4]),
                'payments_title' => S::field('text', 'Payments heading'),
                'social' => S::list('Social icons', 'Icon', ['network' => S::field('select', 'Network', ['options' => ['youtube' => 'YouTube', 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'pinterest' => 'Pinterest']]), 'url' => S::field('url', 'Link', ['required' => true])], ['title' => 'network']),
                'legal' => S::field('lines', 'Company details', ['help' => 'One per line.']),
            ],
            'settings' => [
                'per_page' => S::field('number', 'Products on each page of a category', ['min' => 4, 'max' => 100, 'whole' => true, 'help' => 'Page numbers show when a category has more than this.']),
            ],
            'home' => Home::fields($seo),
            'club' => Club::fields($seo),
            'hub' => $seo + [
                'title' => S::field('text', 'Heading', ['required' => true]), 'subtitle' => S::field('text', 'Line under the heading'), 'seo_intro' => S::field('lines', 'Introduction', ['help' => 'One paragraph per line. Opens with Read more.']),
                'banner_image' => S::field('image', 'Banner picture', ['required' => true]),
                'tiles' => S::list('Category tiles', 'Tile', ['label' => S::field('text', 'Name', ['required' => true]), 'image' => S::field('image', 'Picture', ['required' => true]), 'url' => S::field('url', 'Link', ['required' => true])], ['title' => 'label']),
                'faqs' => S::list('Questions', 'Question', ['question' => S::field('text', 'Question', ['required' => true]), 'answer' => S::field('area', 'Answer', ['required' => true])], ['title' => 'question']),
            ],
            'tv' => $seo + ['title' => S::field('text', 'Main heading', ['required' => true]), 'heading' => S::field('text', 'Show times'), 'intro' => S::field('area', 'Introduction')],
            'texts' => [
                'basket_title' => S::field('text', 'Basket: heading'), 'basket_empty' => S::field('text', 'Basket: when it is empty'),
                'finder_title' => S::field('text', 'Plant Finder: heading'), 'finder_intro' => S::field('area', 'Plant Finder: introduction'),
                'login_title' => S::field('text', 'Sign in: heading'), 'login_intro' => S::field('area', 'Sign in: introduction'),
                'blog_title' => S::field('text', 'Blog: heading'), 'blog_intro' => S::field('area', 'Blog: introduction'),
            ],
            'product' => [
                'name' => S::field('text', 'Name', ['required' => true, 'max' => 150]), 'status' => $status,
                'tagline' => S::field('text', 'Line under the name'),
                'image' => S::field('image', 'Main picture', ['required' => true]),
                'gallery' => S::list('Gallery', 'Picture', ['image' => S::field('image', 'Picture', ['required' => true]), 'alt' => S::field('text', 'Describe the picture', ['help' => 'For screen readers and Google.'])], ['title' => 'alt', 'help' => 'Leave empty to show just the main picture.']),
                'vimeo_id' => S::field('text', 'Vimeo video number', ['max' => 20]),
                'price' => S::field('number', 'Price, £'), 'was_price' => S::field('number', 'Was price, £', ['blank' => true]), 'variant' => S::field('text', 'Pack size', ['help' => 'For example: 3 x 9cm pots']),
                'in_stock' => S::field('bool', 'In stock'),
                'variants' => S::list('Pack options', 'Pack', ['label' => S::field('text', 'Pack size', ['required' => true]), 'sku' => S::field('text', 'SKU', ['required' => true, 'max' => 20]), 'price' => S::field('number', 'Price, £'), 'was_price' => S::field('number', 'Was price, £', ['blank' => true]), 'out_of_stock' => S::field('bool', 'Out of stock')], ['title' => 'label', 'help' => 'Only when there is a choice of packs. These prices are used instead of the one above.']),
                'card_label' => S::field('select', 'Word before the price on cards', ['options' => ['Just' => 'Just', 'From' => 'From']]),
                'card_price' => S::field('number', 'Different price on cards, £', ['blank' => true, 'help' => 'For "From" prices. Leave empty to show the real price.']),
                'card_discount' => S::field('number', 'Percent off on cards', ['blank' => true, 'max' => 99, 'whole' => true, 'help' => 'Leave empty to work it out from the was price.']),
                'categories' => S::field('tags', 'Show in', ['options' => self::productCategories()]),
                'bullet_points' => S::field('lines', 'Key points', ['help' => 'One per line. Leave empty for the standard ones: pack size, returns, delivery and Club saving.']),
                'features' => S::list('Feature icons', 'Feature', ['label' => S::field('text', 'Words', ['required' => true]), 'image' => S::field('image', 'Icon')], ['title' => 'label']),
                'description' => S::field('html', 'Description'), 'care' => S::field('html', 'Care information'), 'tips' => S::field('html', 'Top tips'), 'delivery' => S::field('html', 'Delivery information', ['help' => 'Leave empty for the standard wording.']),
                'planting_months' => S::field('tags', 'Planting months', ['options' => array_combine(Products::MONTHS, Products::MONTHS)]),
                'flowering_months' => S::field('tags', 'Flowering months', ['options' => array_combine(Products::MONTHS, Products::MONTHS)]),
                'fruiting_months' => S::field('tags', 'Fruiting months', ['options' => array_combine(Products::MONTHS, Products::MONTHS)]),
                'also_bought' => S::field('products', 'Customers also bought'), 'handpicked' => S::field('products', 'Handpicked for your garden', ['help' => 'Leave empty to pick similar products automatically.']),
                'rating' => S::field('number', 'Star rating', ['blank' => true, 'max' => 5]), 'reviews' => S::field('number', 'Number of reviews', ['blank' => true, 'max' => 1000000, 'whole' => true]), 'popular_views' => S::field('number', 'Recently viewed count', ['blank' => true, 'max' => 1000000, 'whole' => true, 'help' => 'Leave empty to hide the Popular badge.']),
                'seo_title' => S::field('text', 'Browser and Google title'), 'seo_description' => S::field('area', 'Google description', ['max' => 400]),
            ],
            'page' => [
                'title' => S::field('text', 'Title', ['required' => true, 'max' => 150]), 'status' => $status,
                'type' => S::field('select', 'Kind', ['options' => ['page' => 'Information page', 'blog' => 'Blog post']]),
                'intro' => S::field('area', 'Introduction'), 'image' => S::field('image', 'Picture'), 'date' => S::field('text', 'Date', ['date' => true, 'max' => 10, 'help' => 'Blog posts only.']), 'topic' => S::field('text', 'Topic', ['max' => 40, 'help' => 'Blog posts only: the button it shows under, such as Plant care.']),
                'body' => S::field('html', 'Content', ['tall' => true]),
                'seo_title' => S::field('text', 'Browser and Google title'), 'seo_description' => S::field('area', 'Google description', ['max' => 400]),
            ],
            'category' => [
                'title' => S::field('text', 'Name', ['required' => true, 'max' => 100]), 'status' => $status, 'intro' => S::field('area', 'Short introduction', ['help' => 'Leave empty to show the introduction under Words.']), 'image' => S::field('image', 'Banner picture', ['help' => 'Leave empty to use the first product.']),
                'seo_heading' => S::field('text', 'Banner: heading', ['max' => 200]), 'seo_intro' => S::field('html', 'Banner: introduction', ['help' => 'The start shows; the rest opens with Read more.']),
                'seo_more_heading' => S::field('text', 'Under the products: heading', ['max' => 200]), 'seo_more' => S::field('html', 'Under the products: text', ['tall' => true]),
                'match' => S::field('text', 'Find products with these words in the name', ['help' => 'Separate with commas. Sub-categories are always included.']),
                'products' => S::field('products', 'Or pick the products', ['help' => 'When you pick any here, only these show.']),
                'read_more' => S::field('lines', 'Read more text', ['help' => 'One paragraph per line.']),
                'seo_title' => S::field('text', 'Browser and Google title'), 'seo_description' => S::field('area', 'Google description', ['max' => 400]),
            ],
            'listing/price' => $seo + [
                'kicker' => S::field('text', 'Small label'), 'title' => S::field('text', 'Heading', ['required' => true]), 'lede' => S::field('area', 'Introduction'), 'read_more' => S::field('lines', 'Read more text', ['help' => 'One paragraph per line.']),
                'banner_image' => S::field('image', 'Banner picture'), 'filters_label' => S::field('text', 'Heading over the filters'),
            ],
            default => $seo + [
                'kicker' => S::field('text', 'Small label'), 'title' => S::field('text', 'Heading', ['required' => true]), 'lede' => S::field('area', 'Introduction'), 'read_more' => S::field('lines', 'Read more text', ['help' => 'One paragraph per line.']),
                'banner_image' => S::field('image', 'Banner picture', ['required' => true]), 'filters_label' => S::field('text', 'Heading over the filters'),
                'filters' => S::list('Round filter buttons', 'Filter', ['label' => S::field('text', 'Name', ['required' => true]), 'filter' => S::field('text', 'Filter word', ['required' => true, 'help' => 'One word. "all" shows everything.']), 'image' => S::field('image', 'Picture', ['required' => true])], ['title' => 'label']),
                'grid_title' => S::field('text', 'Heading over the products'),
                'products' => S::list('Products, in order', 'Product', [
                    'sku' => S::field('products', 'Product', ['single' => true, 'required' => true]), 'filters' => S::field('text', 'Filters', ['help' => 'Filter words, with a space between.']),
                    'badge' => S::field('text', 'Badge', ['max' => 20]), 'badge_colour' => S::field('select', 'Badge colour', ['options' => ['new' => 'Purple', 'best' => 'Yellow', 'xmas' => 'Red', 'gift' => 'Green']]), 'note' => S::field('text', 'Small line above the name'),
                ] + ($type === 'listing/perennials' ? ['position' => S::field('text', 'Position', ['help' => 'sun, part or shade']), 'season' => S::field('text', 'Season', ['help' => 'winter, spring, summer, autumn or foliage']), 'colour' => S::field('text', 'Colour', ['help' => 'blue, purple, pink, red, orange, yellow, white, mixed or foliage'])] : []), ['title' => 'sku', 'compact' => true]),
            ],
        };
    }

    /** @return array<string, string> */
    private static function productCategories(): array
    {
        $list = ['perennials' => 'Perennials', 'bulbs' => 'Bulbs', 'fruit-trees' => 'Fruit trees', 'christmas' => 'Christmas', 'new' => 'New in', 'sale' => 'Sale', 'picks' => 'Top picks'];
        foreach (Categories::all() as $path => $c) {
            if (Categories::pageRoute($path) === null) {
                $list[$path] = $c['title'].(($parent = Categories::parent($path)) ? ' ('.Categories::all()[$parent]['title'].')' : '');
            }
        }

        return $list;
    }
}
