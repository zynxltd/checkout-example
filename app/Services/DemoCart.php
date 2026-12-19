<?php

namespace App\Services;

use App\Support\DemoDrawerVariant;
use App\Support\HomeMobileShop;
use App\Support\HomeV2;

class DemoCart
{
    /** SKU used when “Add to basket” is clicked on the demo PDP (yougarden.com item-s-pa255) */
    public const PDP_SKU = '600610';

    /** Auto-renewal yearly club membership (yougarden.com item-p-820005) */
    public const CLUB_SKU_AUTO = '820005';

    /** One-year manual renewal membership (demo) */
    public const CLUB_SKU_MANUAL = '820010';

    /** £1 Superior Plant Food basket upsell (Blooming Fast pre-delivery treatment) */
    public const ROOT_BOOST_SKU = '100201';

    /** @deprecated Use CLUB_SKU_AUTO */
    public const CLUB_SKU = self::CLUB_SKU_AUTO;

    /** @var list<string> */
    private const EXCLUDED_SKUS = ['500001'];

    public const CLUB_PRICE = 10.00;

    public const CLUB_WAS_PRICE = 20.00;

    public const CLUB_MANUAL_PRICE = 20.00;

    public const CLUB_VOUCHER_VALUE = 33.98;

    /** Demo offer code accepted in the cart drawer prototype */
    public const DEMO_OFFER_CODE = 'TEST';

    /** Demo offer code that applies with no monetary discount (status-only) */
    public const DEMO_OFFER_CODE_STATUS = 'EM0000';

    public const DEMO_OFFER_DISCOUNT = 5.50;

    /** Demo voucher code — TEST (same as offer) or legacy VOUCHER */
    public const DEMO_VOUCHER_CODE = 'VOUCHER';

    public const DEMO_VOUCHER_DISCOUNT = 3.30;

    /** Discount Club £5 product vouchers */
    public const CLUB_PRODUCT_VOUCHER_DISCOUNT = 5.00;

    public static function normalizeVoucherCode(string $code): string
    {
        return strtoupper((string) preg_replace('/\s+/', '', trim($code)));
    }

    public static function voucherCodesMatch(?string $left, ?string $right): bool
    {
        $normalizedLeft = self::normalizeVoucherCode((string) $left);
        $normalizedRight = self::normalizeVoucherCode((string) $right);

        return $normalizedLeft !== '' && $normalizedLeft === $normalizedRight;
    }

    public static function isValidOfferCode(string $code): bool
    {
        $normalized = strtoupper(trim($code));

        return in_array($normalized, [self::DEMO_OFFER_CODE, self::DEMO_OFFER_CODE_STATUS], true);
    }

    public static function isValidVoucherCode(string $code): bool
    {
        $normalized = self::normalizeVoucherCode($code);

        if ($normalized === '') {
            return false;
        }

        if (in_array($normalized, [self::DEMO_OFFER_CODE, self::DEMO_VOUCHER_CODE], true)) {
            return true;
        }

        return self::looksLikeClubVoucher($normalized);
    }

    public static function isPostageVoucher(string $code): bool
    {
        return str_starts_with(self::normalizeVoucherCode($code), 'PP');
    }

    /** Gift / postage vouchers are typically 10- or 16-digit numbers. */
    public static function looksLikeGiftVoucher(string $code): bool
    {
        $digits = preg_replace('/\D/', '', trim($code));

        return strlen($digits) === 10 || strlen($digits) === 16;
    }

    /** Club £5 vouchers and postage codes are alphanumeric, often 9–16 characters. */
    public static function looksLikeClubVoucher(string $code): bool
    {
        $normalized = self::normalizeVoucherCode($code);

        if ($normalized === '') {
            return false;
        }

        if (self::isPostageVoucher($normalized)) {
            return strlen($normalized) >= 6 && strlen($normalized) <= 16
                && preg_match('/^[A-Z0-9]+$/', $normalized) === 1;
        }

        $length = strlen($normalized);

        return $length >= 9
            && $length <= 16
            && preg_match('/^[A-Z0-9]+$/', $normalized) === 1;
    }

    /** Basket accepts offer codes only — anything else belongs at checkout. */
    public static function isVoucherOnlyCode(string $code): bool
    {
        if (self::isValidOfferCode($code)) {
            return false;
        }

        $normalized = self::normalizeVoucherCode($code);

        if ($normalized === self::DEMO_VOUCHER_CODE) {
            return true;
        }

        if (self::looksLikeGiftVoucher($code)) {
            return true;
        }

        return self::looksLikeClubVoucher($normalized);
    }

    public static function offerCodeDiscount(?string $code): float
    {
        $normalized = strtoupper(trim((string) $code));

        if ($normalized === self::DEMO_OFFER_CODE) {
            return self::DEMO_OFFER_DISCOUNT;
        }

        return 0.0;
    }

    public static function voucherCodeDiscount(?string $code): float
    {
        if ($code === null || trim($code) === '') {
            return 0.0;
        }

        $normalized = self::normalizeVoucherCode($code);

        if ($normalized === self::DEMO_OFFER_CODE) {
            return self::DEMO_OFFER_DISCOUNT;
        }

        if ($normalized === self::DEMO_VOUCHER_CODE) {
            return self::DEMO_VOUCHER_DISCOUNT;
        }

        if (self::isPostageVoucher($normalized)) {
            return self::DELIVERY;
        }

        if (self::looksLikeClubVoucher($normalized)) {
            return self::CLUB_PRODUCT_VOUCHER_DISCOUNT;
        }

        return 0.0;
    }

    /** @return list<string> */
    public static function clubSkus(): array
    {
        return [self::CLUB_SKU_AUTO, self::CLUB_SKU_MANUAL];
    }

    public const DELIVERY = 6.99;

    public const FREE_DELIVERY_THRESHOLD = 60.00;

    /** Gift progress bar — tier at £50, full gift unlocked at £80 (V2 drawer) */
    public const GIFT_PROGRESS_MILESTONE = 50.00;

    public const GIFT_PROGRESS_MAX = 80.00;

    /** @return array<string, mixed> PDP product shown on the demo product page */
    public static function pdpProduct(): array
    {
        $p = self::catalogue()[self::PDP_SKU];
        $s3 = 'https://s3.amazonaws.com/YouGarden/Web';
        $icons = $s3.'/Icons/test';

        return [
            'sku' => 'PA021',
            'title' => "Allium 'Purple Sensation'",
            'page_title' => "Allium 'Purple Sensation'",
            'tagline' => 'Amazing Hardy Bloomer With Giant Purple Globes That Dazzle Borders And Attract Bees Like Magic',
            'pack' => '12 x Bulbs',
            'price' => $p['price'],
            'was_price' => $p['was_price'] ?? null,
            'save' => 0,
            'club_price' => $p['club_price'],
            'rating' => 4.3,
            'reviews' => 22,
            'image' => $s3.'/500x500/PA021.jpg',
            'image_alt' => 'Allium Purple Sensation',
            'breadcrumb' => [
                ['label' => 'Home', 'url' => route('demo.home'), 'icon' => true],
                ['label' => 'Bulbs', 'url' => route('demo.listing.perennials')],
                ['label' => "Allium 'Purple Sensation'", 'url' => null],
            ],
            'features' => [
                ['label' => 'RHS Garden Merit', 'icon' => 'easy', 'img' => $icons.'/RHSAGM.png', 'html' => 'RHS Garden<br>Merit'],
                ['label' => 'RHS Perfect Pollinators', 'icon' => 'wildlife', 'img' => $icons.'/RHSPOL.png', 'html' => 'RHS Perfect<br>Pollinators'],
                ['label' => 'Perfect In Pots', 'icon' => 'pot', 'img' => $icons.'/pots.png', 'html' => 'Perfect<br>In Pots'],
                ['label' => 'Plant In Sunshine', 'icon' => 'sun', 'img' => $icons.'/sun.png', 'html' => 'Plant<br>In Sunshine'],
                ['label' => 'Winter Hardy', 'icon' => 'frost', 'img' => $icons.'/hardy.png', 'html' => 'Winter<br>Hardy'],
                ['label' => 'Cut Flower', 'icon' => 'easy', 'img' => $icons.'/cutFlowers.png', 'html' => 'Cut<br>Flower'],
                ['label' => 'Easy To Grow', 'icon' => 'easy', 'img' => $icons.'/easyGrow.png', 'html' => 'Easy To Grow'],
                ['label' => 'Width: 10cm Height: 100cm', 'icon' => 'pot', 'img' => $icons.'/growsize.png', 'html' => 'Width: 10cm<br>Height: 100cm'],
            ],
            'bullet_points' => [
                'Striking purple flower globes add structure and bold colour to borders, flowering reliably each year in late spring to early summer',
                'A favourite of pollinators including bees and butterflies, helping support garden biodiversity while delivering long-lasting impact',
                'Tough, hardy and drought-tolerant once established, making it a great choice for low-maintenance, weatherproof planting schemes',
                'Perfect for cutting and drying to enjoy bold purple blooms indoors as well as outside - they look just as spectacular in a vase',
                'Awarded the RHS Award of Garden Merit and recommended as a \'Plant for Pollinators\', so you know you\'re buying with confidence',
            ],
            'dimensions' => 'Width: 10cm · Height: 100cm',
            'category_label' => 'Bulbs',
            'bestseller' => false,
            'popular_views' => 68,
            'in_stock' => true,
            'low_stock' => true,
            'stock_left' => 8,
            'description_excerpt' => 'Talk about dramatic garden flowers! Allium \'Purple Sensation\' sends up bold, perfectly round globes of violet-purple flowers that hover like fireworks over beds and borders.',
            'vimeo_id' => '2102043916',
            'gallery' => [
                ['image' => $s3.'/500x500/PA021.jpg', 'thumb' => $s3.'/100x100/PA021.jpg', 'alt' => 'Allium Purple Sensation'],
                [
                    'image' => 'https://i.vimeocdn.com/video/2102043916-96325e8af993b8794eb69688951dd27c0baf0715b61a936a243dd15a53b52577-d_640?region=us',
                    'thumb' => 'https://i.vimeocdn.com/video/2102043916-96325e8af993b8794eb69688951dd27c0baf0715b61a936a243dd15a53b52577-d_640?region=us',
                    'alt' => 'Allium Purple Sensation video',
                    'type' => 'video',
                    'vimeo_id' => '2102043916',
                ],
                ['image' => $s3.'/500x500/PA021_1.jpg', 'thumb' => $s3.'/100x100/PA021_1.jpg', 'alt' => 'Allium Purple Sensation'],
                ['image' => $s3.'/500x500/PA021_2.jpg', 'thumb' => $s3.'/100x100/PA021_2.jpg', 'alt' => 'Allium Purple Sensation'],
                ['image' => $s3.'/500x500/PA021_3.jpg', 'thumb' => $s3.'/100x100/PA021_3.jpg', 'alt' => 'Allium Purple Sensation'],
                ['image' => $s3.'/500x500/PA021_4.jpg', 'thumb' => $s3.'/100x100/PA021_4.jpg', 'alt' => 'Allium Purple Sensation'],
                ['image' => $s3.'/500x500/PA021_5.jpg', 'thumb' => $s3.'/100x100/PA021_5.jpg', 'alt' => 'Allium Purple Sensation'],
            ],
            'variants' => [
                [
                    'id' => 'ST0024286',
                    'label' => '12 x Bulbs',
                    'sku' => '600610',
                    'display_sku' => '600610',
                    'price' => 9.99,
                    'was_price' => null,
                    'club_price' => 8.49,
                    'out_of_stock' => false,
                    'default' => true,
                ],
                [
                    'id' => 'ST0001730',
                    'label' => '25 x Bulbs',
                    'sku' => '600122',
                    'display_sku' => '600122',
                    'price' => 12.99,
                    'was_price' => null,
                    'club_price' => 11.04,
                    'out_of_stock' => false,
                    'default' => false,
                ],
                [
                    'id' => 'ST560764',
                    'label' => '1 x 9cm Pot',
                    'sku' => '560764',
                    'display_sku' => '560764',
                    'price' => 9.99,
                    'was_price' => null,
                    'club_price' => 8.49,
                    'out_of_stock' => true,
                    'default' => false,
                ],
                [
                    'id' => 'ST560885',
                    'label' => '3 x 9cm Pot',
                    'sku' => '560885',
                    'display_sku' => '560885',
                    'price' => 14.97,
                    'was_price' => 29.97,
                    'club_price' => 12.72,
                    'out_of_stock' => true,
                    'default' => false,
                ],
            ],
            'bulk_tiers' => [],
            'addons' => [
                [
                    'sku' => '501004',
                    'name' => 'Enriched Multi-Purpose Compost',
                    'price' => 7.99,
                    'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100206.jpg',
                ],
                [
                    'sku' => '501001',
                    'name' => 'Blooming Fast Superior Soluble Plant Food',
                    'price' => 4.99,
                    'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100062.jpg',
                ],
            ],
            'similar' => [
                ['name' => "Allium 'Purple Sensation' 25 Bulbs", 'price' => 12.99, 'image' => $s3.'/100x100/PA021.jpg', 'url' => '#'],
                ['name' => "Eryngium 'Blue Hobbit'", 'price' => 14.97, 'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA130.jpg', 'url' => '#'],
                ['name' => "Imperata 'Red Baron'", 'price' => 14.97, 'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA185.jpg', 'url' => '#'],
                ['name' => 'Sicilian Lemon Tree', 'price' => 24.99, 'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA680020.jpg', 'url' => '#'],
            ],
            'specs' => [
                ['label' => 'Flowering period', 'value' => 'May – June'],
                ['label' => 'Planting position', 'value' => 'Full sun'],
                ['label' => 'Eventual height', 'value' => '100cm'],
                ['label' => 'Eventual spread', 'value' => '10cm'],
                ['label' => 'Hardiness', 'value' => 'Winter hardy'],
            ],
            'care_tabs' => [
                [
                    'id' => 'plant',
                    'title' => 'How to plant',
                    'content' => 'Plant allium bulbs in early to mid-autumn in a sheltered, sunny site with well-drained soil, at about four times the bulb diameter deep.',
                ],
                [
                    'id' => 'aftercare',
                    'title' => 'Aftercare',
                    'content' => 'Feed after planting, leave foliage to die back naturally, and divide every 3–4 years when clumps become overcrowded.',
                ],
                [
                    'id' => 'tip',
                    'title' => 'Top tip',
                    'content' => 'Underplant with hostas, ferns or other low-growing hardy perennials to disguise fading leaves.',
                ],
            ],
            'plant_calendar' => [
                'title' => 'Plant Calendar',
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'legend' => [
                    ['id' => 'planting', 'label' => 'Planting Time'],
                    ['id' => 'flowering', 'label' => 'Flowering Time'],
                ],
                'seasons' => [
                    [
                        'id' => 'planting',
                        'short' => 'Plant',
                        'label' => 'Planting Time',
                        // Live Allium: ~Mar–Jun and Sep–Dec
                        'ranges' => [
                            ['from' => 2, 'to' => 5],
                            ['from' => 8, 'to' => 11],
                        ],
                    ],
                    [
                        'id' => 'flowering',
                        'short' => 'Flower',
                        'label' => 'Flowering Time',
                        'ranges' => [['from' => 4, 'to' => 5]],
                    ],
                ],
            ],
            'content_sections' => [
                [
                    'id' => 'description',
                    'title' => 'Description',
                    'open' => true,
                    'paragraphs' => [
                        'Talk about dramatic garden flowers! Allium \'Purple Sensation\' sends up bold, perfectly round globes of violet-purple flowers that hover like fireworks over beds and borders. Whether you\'re creating a modern planting scheme or giving a traditional space a contemporary twist, these architectural blooms make a real impact.',
                        'This is one of the very best ornamental onions you can grow. Year after year, these hardy, low-maintenance bulbs come back stronger, flowering in late spring to early summer. They rise above foliage like purple lollipops, standing tall and proud on upright stems.',
                        'Fully deserving its coveted RHS Award of Garden Merit, you can be sure that this is a proven garden performer, guaranteed to be suitable for UK gardeners at every level of experience. You can therefore plant this in the garden with confidence, for stunning displays for many years to come.',
                        '\'Purple Sensation\' is also recommended by the RHS as a \'Plant for Pollinators\' with flowers that are sure to attract beneficial insects, including bees and butterflies, to the garden.',
                        'These Allium \'Purple Sensation\' bulbs are supplied sized 10/12, ready for autumn planting, while 9cm potted plants can be planted when ground conditions are not frozen or waterlogged.',
                    ],
                ],
                [
                    'id' => 'top-tips',
                    'title' => 'Top Tips',
                    'open' => false,
                    'paragraphs' => [
                        'Underplant with hostas, ferns or other low-growing, hardy perennial plants which will help to disguise the leaves as they fade.',
                    ],
                ],
                [
                    'id' => 'care',
                    'title' => 'Care Information',
                    'open' => false,
                    'blocks' => [
                        [
                            'heading' => 'Planting advice for Alliums:',
                            'bullets' => [
                                'Find a location where the soil drains well and where they will receive full sun.',
                                'Plant allium bulbs in early to mid-autumn in a sheltered site to prevent the top-heavy flower spikes from getting blown over.',
                                'Dig over the soil and remove any weeds before planting.',
                                'Water well after planting, saturating the soil around the bulbs. Once established, alliums are drought tolerant.',
                                'In borders, plant bulbs in early autumn at a depth of about four times the diameter of the bulbs.',
                                'In containers, alliums will do well in deep pots with a good general-purpose potting compost with a handful of horticultural grit added.',
                            ],
                        ],
                        [
                            'heading' => 'Aftercare advice for Alliums:',
                            'bullets' => [
                                'After planting, feed with a general-purpose feed such as our Blooming Fast Superior Soluble Fertiliser.',
                                'Dried flower heads can be removed and made into indoor decorations or left on the plants to self-seed.',
                                'Divide alliums every three to four years or when the plants begin to look overcrowded and blooming decreases.',
                            ],
                        ],
                        [
                            'heading' => 'Pruning and trimming advice for Alliums:',
                            'bullets' => [
                                'The leaves die down at flowering time, so its best to plant alliums where this foliage is masked by that of other plants.',
                                'Avoid removing them while still green, as they provide the bulbs with energy for the following season.',
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'delivery',
                    'title' => 'Delivery Information',
                    'open' => false,
                    'paragraphs' => [
                        'Please allow us 3-5 working days to dispatch your order. Pre-ordered items will be sent as soon as possible after the date quoted and we\'ll generally ship your entire order with your pre-ordered items. When your order is dispatched, we\'ll send you another email with details of how to track it.',
                        'Most orders are sent on a fully-tracked courier service with Yodel. To avoid perishable items being stuck at depots and deteriorating, no signature is required, and our courier is asked to leave your order in a safe place on your property.',
                        'We\'ll send a tracking link when we dispatch your order, so you know when its due to arrive. Please note, once delivered we cannot be held responsible for loss or theft from your property.',
                        'Our experienced nursery team will always send your plants nursery fresh in the perfect condition to thrive when you plant them.',
                    ],
                ],
                [
                    'id' => 'reviews',
                    'title' => 'Reviews',
                    'open' => false,
                    'paragraphs' => [
                        'See Feefo customer ratings and recent reviews for this product below.',
                    ],
                ],
                [
                    'id' => 'video',
                    'title' => 'Videos',
                    'open' => false,
                    'paragraphs' => [
                        'Watch product and growing advice videos for Allium \'Purple Sensation\'.',
                    ],
                ],
            ],
            'also_bought' => [
                [
                    'sku' => '400012',
                    'name' => 'Allium \'Purple Sensation\'',
                    'variant' => '25 x Bulbs',
                    'price' => 12.99,
                    'image' => $s3.'/100x100/PA021.jpg',
                    'url' => route('demo.pdp'),
                ],
                [
                    'sku' => '401842',
                    'name' => 'Upright Zonal Geranium \'Parade\' Mix',
                    'variant' => '12 x plug plants',
                    'price' => 9.99,
                    'image' => asset('images/products/401842.jpg'),
                    'url' => route('demo.listing.perennials'),
                ],
                [
                    'sku' => '404220',
                    'name' => 'Pre-Planted \'Summer Sensation\' Hanging Baskets',
                    'variant' => '1 x 35cm basket',
                    'price' => 24.98,
                    'image' => asset('images/products/404220.jpg'),
                    'url' => route('demo.listing.perennials'),
                ],
            ],
            'handpicked' => [
                [
                    'name' => 'Winter Pansy Top Wave',
                    'image' => 'images/products/404220.jpg',
                    'url' => route('demo.listing.perennials'),
                    'badge' => null,
                    'label' => 'From',
                    'price' => '£9.99',
                ],
                [
                    'name' => 'Wallflower Sugar Rush Mix',
                    'image' => 'images/products/401842.jpg',
                    'url' => route('demo.listing.perennials'),
                    'badge' => null,
                    'label' => 'From',
                    'price' => '£7.99',
                ],
                [
                    'name' => 'Complete 300 Spring Flowering',
                    'image' => 'images/products/402156.jpg',
                    'url' => route('demo.listing.perennials'),
                    'badge' => '50% OFF',
                    'label' => 'From',
                    'price' => '£14.99',
                    'save' => '50%',
                ],
                [
                    'name' => 'The Ultimate Winter Garden Ready',
                    'image' => 'images/products/403891.jpg',
                    'url' => route('demo.listing.perennials'),
                    'badge' => '33% OFF',
                    'label' => 'From',
                    'price' => '£19.99',
                    'save' => '33%',
                ],
            ],
            'feefo' => [
                'rating' => 4.3,
                'max_rating' => 5,
                'review_count' => 22,
                'reviews' => [
                    [
                        'rating' => 5,
                        'title' => 'Stunning globes',
                        'text' => 'Came back strongly and looked incredible in the border — bees loved them.',
                        'author' => 'Trusted Customer',
                        'date' => '14 June 2025',
                    ],
                    [
                        'rating' => 5,
                        'title' => 'Easy and hardy',
                        'text' => 'Planted in autumn, no fuss, great purple colour in May.',
                        'author' => 'Trusted Customer',
                        'date' => '2 May 2025',
                    ],
                    [
                        'rating' => 4,
                        'title' => 'Good value bulbs',
                        'text' => 'Healthy bulbs and reliable flowering. Will order more for next year.',
                        'author' => 'Trusted Customer',
                        'date' => '19 July 2025',
                    ],
                ],
            ],
            'footer' => [
                'columns' => [
                    [
                        'title' => 'Help',
                        'links' => [
                            ['label' => 'Customer Services', 'url' => '#'],
                            ['label' => 'Delivery', 'url' => route('demo.standard-delivery')],
                            ['label' => 'Track Order', 'url' => '#'],
                            ['label' => 'Lifetime Guarantee', 'url' => route('demo.lifetime-guarantee')],
                            ['label' => 'Contact Us', 'url' => '#'],
                            ['label' => 'Catalogue Request', 'url' => '#'],
                            ['label' => 'Fast Order', 'url' => '#'],
                            ['label' => 'Join The Team', 'url' => '#'],
                        ],
                    ],
                    [
                        'title' => 'Garden Advice',
                        'links' => [
                            ['label' => 'Jobs To Do This Month', 'url' => '#'],
                            ['label' => 'Plant Care Instructions', 'url' => '#'],
                            ['label' => 'Plant Finder', 'url' => route('demo.plant-finder')],
                            ['label' => 'Affiliate Programme', 'url' => '#'],
                            ['label' => 'Refer A Friend', 'url' => '#'],
                            ['label' => 'Videos', 'url' => '#'],
                            ['label' => 'Blog', 'url' => '#'],
                        ],
                    ],
                    [
                        'title' => 'Shopping',
                        'links' => [
                            ['label' => 'eGift Vouchers', 'url' => '#'],
                            ['label' => 'About Us', 'url' => route('demo.about-us')],
                            ['label' => 'Terms & Conditions', 'url' => '#'],
                            ['label' => 'Privacy Policy', 'url' => '#'],
                            ['label' => 'Cookie Policy', 'url' => '#'],
                            ['label' => 'Modern Slavery Policy', 'url' => '#'],
                            ['label' => 'YouGarden Reviews', 'url' => '#'],
                            ['label' => 'Sitemap', 'url' => '#'],
                        ],
                    ],
                ],
                'legal' => [
                    'Registered Company Name: YouGarden. Registered Company Address: Eventus House, Sunderland Road, Market Deeping, Peterborough, PE6 8FD.',
                    'Registered Company Number: 07864712. Registered in England & Wales.',
                    'YouGarden is a Shopping @ Home Limited Company.',
                ],
            ],
        ];
    }

    /** @return array<string, mixed> PDP footer columns for sitewide shell */
    public static function siteFooter(): array
    {
        return self::pdpProduct()['footer'];
    }

    /** @return array<string, mixed> Perennial listing page (matches yougarden.com category grid) */
    /** @return list<array<string, mixed>> */
    private static function listingProducts(): array
    {
        $images = [
            'images/products/401842.jpg',
            'images/products/402156.jpg',
            'images/products/403891.jpg',
            'images/products/404220.jpg',
            'images/products/510317.png',
        ];

        $products = [
            [
                'name' => "Hardy Gerbera 'Garvinea' Bright Collection",
                'price_label' => 'Just',
                'price' => 19.99,
                'discount' => 58,
                'reviews' => 325,
                'rating' => 4.8,
            ],
            [
                'name' => 'Summer Flowering Fuchsia Collection',
                'price_label' => 'Just',
                'price' => 14.99,
                'discount' => 50,
                'reviews' => 797,
                'rating' => 4.7,
            ],
            [
                'name' => 'Hardy Mini Tree Daffodil Collection',
                'price_label' => 'Just',
                'price' => 24.99,
                'discount' => 58,
                'reviews' => 544,
                'rating' => 4.9,
            ],
            [
                'name' => 'Black Lace Elderberry Collection',
                'price_label' => 'From',
                'price' => 9.99,
                'discount' => 20,
                'reviews' => 77,
                'rating' => 4.5,
            ],
            [
                'name' => 'Complete Hardy Garden Perennial Collection',
                'price_label' => 'Just',
                'price' => 29.99,
                'discount' => 58,
                'reviews' => 449,
                'rating' => 4.3,
                'featured' => true,
            ],
            [
                'name' => 'Hardy Carefree Lavender Collection',
                'price_label' => 'Just',
                'price' => 9.99,
                'discount' => 58,
                'reviews' => 315,
                'rating' => 4.6,
            ],
            [
                'name' => 'Brilliant Buddleia Collection',
                'price_label' => 'From',
                'price' => 24.99,
                'discount' => 50,
                'reviews' => 292,
                'rating' => 4.4,
                'out_of_stock' => true,
            ],
            [
                'name' => 'Buddleia Sungold Showers Collection',
                'price_label' => 'From',
                'price' => 24.99,
                'discount' => 50,
                'reviews' => 154,
                'rating' => 4.2,
            ],
            [
                'name' => 'Hardy Fragrant Lily Collection',
                'price_label' => 'From',
                'price' => 19.99,
                'discount' => 50,
                'reviews' => 199,
                'rating' => 4.7,
                'out_of_stock' => true,
            ],
            [
                'name' => 'Clematis Collection',
                'price_label' => 'Just',
                'price' => 9.99,
                'discount' => 98,
                'reviews' => 587,
                'rating' => 4.8,
            ],
            [
                'name' => 'Geranium Rosebud Trailing Collection',
                'price_label' => 'From',
                'price' => 14.99,
                'discount' => 37,
                'reviews' => 412,
                'rating' => 4.6,
                'out_of_stock' => true,
            ],
        ];

        return array_map(function (array $product, int $index) use ($images) {
            $image = $images[$index % count($images)];
            $sku = 'PLP'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $price = (float) $product['price'];
            $discount = (int) ($product['discount'] ?? 0);
            $was = $discount > 0 && $discount < 100
                ? round($price / (1 - ($discount / 100)), 2)
                : round($price * 1.4, 2);
            $save = round(max(0, $was - $price), 2);
            $clubPrice = round($price * 0.85, 2);

            $galleryPool = array_values(array_unique([
                $image,
                $images[($index + 1) % count($images)],
                $images[($index + 2) % count($images)],
                $images[($index + 3) % count($images)],
                $images[($index + 4) % count($images)],
            ]));

            $product['sku'] = $sku;
            $product['image'] = $image;
            $product['url'] = route('demo.pdp');
            $product['out_of_stock'] = ! empty($product['out_of_stock']);
            $product['was_price'] = $was;
            $product['save'] = $save;
            $product['club_price'] = $clubPrice;
            $product['variant'] = $product['variant'] ?? '1 × collection';
            $product['blurb'] = $product['blurb'] ?? 'Garden-ready plants from YouGarden — easy to grow, selected for reliable results in UK gardens.';
            $product['description'] = $product['description'] ?? ('Enjoy '.$product['name'].' with strong garden performance and colour you can count on. Supplied ready to plant, with clear care guidance so you get results even if you are new to gardening.');
            $product['popular_views'] = 80 + (($index * 37) % 160);
            $product['low_stock'] = ! $product['out_of_stock'] && in_array($index % 5, [0, 3], true);
            $product['features'] = $product['features'] ?? [
                ['label' => 'Easy To Grow'],
                ['label' => 'Perfect In Pots'],
                ['label' => 'Plant In Sunshine'],
                ['label' => 'Wildlife Friendly'],
            ];
            $product['trust'] = [
                'Free 30-day refund & replacement',
                'Double guarantee on hardy plants',
                'Standard delivery from £'.number_format(self::DELIVERY, 2),
            ];
            $product['gallery'] = array_map(static function (string $src, int $i) use ($product): array {
                return [
                    'image' => $src,
                    'alt' => $product['name'].($i === 0 ? '' : ' — view '.($i + 1)),
                ];
            }, $galleryPool, array_keys($galleryPool));
            $product['variants'] = [
                [
                    'id' => 'collection',
                    'label' => '1 × collection',
                    'sku' => $sku,
                    'price' => $price,
                    'was_price' => $was,
                    'default' => true,
                ],
                [
                    'id' => 'twin',
                    'label' => '2 × collections (save more)',
                    'sku' => $sku,
                    'price' => round($price * 1.85, 2),
                    'was_price' => round($was * 2, 2),
                    'default' => false,
                    'qty' => 2,
                    'badge' => 'Best value',
                ],
            ];

            return $product;
        }, $products, array_keys($products));
    }

    /**
     * Normalise a listing/sale/finder product into Quick View JSON payload.
     *
     * @param  array<string, mixed>  $product
     * @return array<string, mixed>
     */
    public static function quickViewPayload(array $product): array
    {
        $isOutOfStock = ! empty($product['out_of_stock']) || ! empty($product['oos']);
        $price = (float) ($product['price'] ?? $product['price_value'] ?? 0);
        $wasPrice = $product['was_price'] ?? $product['was'] ?? null;
        $image = (string) ($product['image'] ?? 'images/products/401842.jpg');
        $name = (string) ($product['name'] ?? 'Product');
        $sku = (string) ($product['sku'] ?? '401842');

        $gallery = $product['gallery'] ?? null;
        if (! is_array($gallery) || $gallery === []) {
            $pool = [
                $image,
                'images/products/401842.jpg',
                'images/products/402156.jpg',
                'images/products/403891.jpg',
                'images/products/404220.jpg',
            ];
            $gallery = array_map(static function (string $src, int $i) use ($name): array {
                return [
                    'image' => $src,
                    'alt' => $name.($i === 0 ? '' : ' — view '.($i + 1)),
                ];
            }, $pool, array_keys($pool));
        }

        $features = $product['features'] ?? [
            ['label' => 'Easy To Grow'],
            ['label' => 'Perfect In Pots'],
            ['label' => 'Plant In Sunshine'],
        ];

        return [
            'sku' => $sku,
            'name' => $name,
            'image' => str_starts_with($image, 'http') ? $image : asset($image),
            'price' => $price,
            'price_label' => (string) ($product['price_label'] ?? ''),
            'was' => $wasPrice !== null ? (float) $wasPrice : null,
            'save' => (float) ($product['save'] ?? (($wasPrice && $price < $wasPrice) ? ((float) $wasPrice - $price) : 0)),
            'club_price' => (float) ($product['club_price'] ?? round($price * 0.85, 2)),
            'discount' => (int) ($product['discount'] ?? 0),
            'rating' => (float) ($product['rating'] ?? 4.5),
            'reviews' => (int) ($product['reviews'] ?? 0),
            'variant' => (string) ($product['variant'] ?? '1 × collection'),
            'blurb' => (string) ($product['blurb'] ?? 'Selected for the YouGarden show / sale — easy to grow and great value.'),
            'description' => (string) ($product['description'] ?? ('Enjoy '.$name.' with reliable UK garden performance. Supplied ready to plant with clear care guidance.')),
            'url' => (string) ($product['url'] ?? route('demo.pdp')),
            'oos' => $isOutOfStock,
            'popular_views' => (int) ($product['popular_views'] ?? 0),
            'low_stock' => ! empty($product['low_stock']),
            'features' => $features,
            'trust' => $product['trust'] ?? [
                'Free 30-day refund & replacement',
                'Double guarantee on hardy plants',
                'Standard delivery from £'.number_format(self::DELIVERY, 2),
            ],
            'gallery' => array_map(static function (array $g): array {
                $src = (string) ($g['image'] ?? '');

                return [
                    'image' => str_starts_with($src, 'http') ? $src : asset($src),
                    'alt' => (string) ($g['alt'] ?? ''),
                ];
            }, $gallery),
            'variants' => $product['variants'] ?? [],
        ];
    }

    /** @return array<string, array<string, mixed>> */
    public static function listingCatalogueEntries(): array
    {
        $entries = [];
        foreach (self::listingProducts() as $product) {
            $sku = (string) ($product['sku'] ?? '');
            if ($sku === '') {
                continue;
            }
            $price = (float) $product['price'];
            $clubSaving = isset($product['club_price'])
                ? round(max(0, $price - (float) $product['club_price']), 2)
                : round($price * 0.15, 2);
            $clubPrice = isset($product['club_price'])
                ? (float) $product['club_price']
                : round($price - $clubSaving, 2);

            $entries[$sku] = [
                'sku' => $sku,
                'name' => $product['name'],
                'variant' => $product['variant'] ?? '1 × collection',
                'image' => $product['image'],
                'price' => $price,
                'was_price' => (float) ($product['was_price'] ?? $product['price']),
                'club_price' => $clubPrice,
                'club_saving_per_unit' => $clubSaving,
            ];
        }

        return $entries;
    }

    /** @return list<array{id: string, label: string, options: array<string, string>}> */
    public static function listingFilters(): array
    {
        $filter = static function (string $id, string $label, array $options): array {
            return [
                'id' => $id,
                'label' => $label,
                'options' => ['' => 'Any'] + $options,
            ];
        };

        return [
            $filter('availability', 'Availability', [
                'in-stock' => 'In stock',
                'out-of-stock' => 'Out of stock',
            ]),
            $filter('awards', 'Awards', [
                'rhs-agm' => 'RHS Award of Garden Merit',
                'perfect-for-pollinators' => 'Perfect for Pollinators',
            ]),
            $filter('features', 'Features', [
                'fragrant' => 'Fragrant',
                'evergreen' => 'Evergreen',
                'wildlife-friendly' => 'Wildlife Friendly',
            ]),
            $filter('planting_time', 'Planting Time', [
                'spring' => 'Spring',
                'summer' => 'Summer',
                'autumn' => 'Autumn',
            ]),
            $filter('blooming_time', 'Blooming Time', [
                'spring' => 'Spring',
                'summer' => 'Summer',
                'autumn' => 'Autumn',
            ]),
            $filter('fruiting_time', 'Fruiting Time', [
                'summer' => 'Summer',
                'autumn' => 'Autumn',
            ]),
            $filter('planting_position', 'Planting Position', [
                'full-sun' => 'Full Sun',
                'partial-shade' => 'Partial Shade',
                'shade' => 'Shade',
            ]),
            $filter('colours', 'Colours', [
                'pink' => 'Pink',
                'purple' => 'Purple',
                'white' => 'White',
                'yellow' => 'Yellow',
            ]),
        ];
    }

    /** @return list<array{value: string, label: string}> */
    public static function listingSortOptions(): array
    {
        return [
            ['value' => 'popularity', 'label' => 'Popularity'],
            ['value' => 'name-asc', 'label' => 'Name A-Z'],
            ['value' => 'name-desc', 'label' => 'Name Z-A'],
            ['value' => 'price-asc', 'label' => 'Price: Low - High'],
            ['value' => 'price-desc', 'label' => 'Price: High - Low'],
        ];
    }

    public static function listingPage(): array
    {
        return [
            'title' => 'Perennial Plants & Flowers',
            'subtitle' => 'Discover Beautiful Perennials for a Colourful, Low-Maintenance Garden',
            'seo_intro' => [
                'Perennials are the backbone of any well-planned garden. These dependable plants return year after year, filling borders, beds and containers with long-lasting colour, shape and texture. Whether you love classic cottage garden perennials or prefer bold, architectural varieties, there is a perennial plant for every space, style and skill level.',
                'Perennial flowers are incredibly rewarding. Many hardy perennials thrive in typical UK conditions, shrugging off cold winters and bursting back into life each spring. Some produce continuous displays for months on end, while others offer seasonal highlights that mark the rhythm of the gardening year. Long flowering perennials such as hardy geraniums, salvia or coreopsis keep borders vibrant through summer, while late-season stars like rudbeckia and sedum carry gardens into autumn.',
                'Even smaller spaces can benefit from perennial plants. Compact varieties suit pots, patio corners and balcony gardens, delivering reliable colour with little effort. Many perennial flowers are also excellent for pollinators, encouraging bees and butterflies into your outdoor space from spring to autumn. If you are building a border from scratch, a collection of hardy perennials is one of the easiest and most cost-effective ways to achieve instant impact. At YouGarden, you can explore a wide choice of perennial plants UK gardeners rely on, from shade-loving hosta and ferns to sun-loving verbena and echinacea. Every plant is selected for reliability, performance and ease of care, helping you build a garden that looks good from year to year.',
            ],
            'breadcrumb' => [
                ['label' => 'Home', 'url' => route('demo.home'), 'icon' => 'home'],
                ['label' => 'Garden Plants', 'url' => route('demo.listing.garden-plants')],
                ['label' => 'Perennial Plants & Flowers', 'url' => null],
            ],
            'filters' => self::listingFilters(),
            'sort_options' => self::listingSortOptions(),
            'seo_categories' => [
                ['label' => 'Agapanthus Plants', 'url' => '#'],
                ['label' => 'Echinacea Plants', 'url' => '#'],
                ['label' => 'Fern Plants', 'url' => '#'],
                ['label' => 'Geranium Plants', 'url' => '#'],
                ['label' => 'Hellebore Plants', 'url' => '#'],
                ['label' => 'Peony Plants', 'url' => '#'],
            ],
            'products' => self::listingProducts(),
        ];
    }

    /**
     * Category hub mirroring yougarden.com/garden-plants.
     *
     * @return array{
     *     title: string,
     *     subtitle: string,
     *     seo_intro: list<string>,
     *     breadcrumb: list<array{label: string, url: ?string, icon?: string}>,
     *     tiles: list<array{label: string, url: string, image: string}>,
     *     faqs: list<array{question: string, answer: string}>
     * }
     */
    public static function gardenPlantsHub(): array
    {
        $yg = 'https://www.yougarden.com';
        $img = fn (string $file) => 'images/home-preview/garden-plants/'.$file;

        return [
            'title' => 'Garden Plants',
            'subtitle' => 'Discover Beautiful Garden Plants for Every Outdoor Space',
            'seo_intro' => [
                'Garden plants bring life, colour and structure to any outdoor space, whether you’re refreshing a single border or creating a full garden redesign. From vibrant garden flowers that fill pots and beds with seasonal colour to low-maintenance evergreen plants and cottage garden plants that soften the look of pathways and fences, the right choices can transform even the smallest UK garden. Many of our outdoor plants are hardy, reliable and surprisingly easy to grow, giving you dependable results with very little effort.',
                'With so many plants for sale, it’s never been easier to build a display that suits your style. Compact perennials thrive in patio pots, while shrubs and herbaceous favourites settle beautifully into mixed borders. Cottage garden flowers like delphiniums, foxgloves and common flowers such as daisies and primroses bring that classic British charm, while contemporary options like ornamental grasses add movement and texture. Whether you are searching for outdoor plants UK gardeners trust for year-round strength, or quick-impact bedding plants to refresh your containers, there is something here for every home and every level of experience.',
                'At YouGarden, customers can explore a wide selection of garden plants online, including low-cost options for filling borders, hardy perennials for long-term structure, and seasonal stars that impress for months. If you\'re looking to buy plants online, our curated plant range makes it simple to choose varieties that thrive in UK conditions and deliver the results gardeners love.',
            ],
            'breadcrumb' => [
                ['label' => 'Home', 'url' => route('demo.home'), 'icon' => 'home'],
                ['label' => 'Garden Plants', 'url' => null],
            ],
            'tiles' => [
                [
                    'label' => 'Perennial Plants & Flowers',
                    'url' => route('demo.listing.perennials'),
                    'image' => $img('tile-1.jpg'),
                ],
                [
                    'label' => 'Bedding Plants',
                    'url' => $yg.'/garden-plants/bedding-plants',
                    'image' => $img('tile-2.jpg'),
                ],
                [
                    'label' => 'Pre Planted Baskets',
                    'url' => $yg.'/garden-plants/bedding-plants/pre-planted-hanging-baskets',
                    'image' => $img('tile-3.jpg'),
                ],
                [
                    'label' => 'Climbing Plants',
                    'url' => $yg.'/garden-plants/climbing-plants',
                    'image' => $img('tile-4.jpg'),
                ],
                [
                    'label' => 'Roses',
                    'url' => $yg.'/garden-plants/roses',
                    'image' => $img('tile-5.jpg'),
                ],
                [
                    'label' => 'Pond Plants',
                    'url' => $yg.'/garden-plants/pond-plants',
                    'image' => $img('tile-b1.jpg'),
                ],
                [
                    'label' => 'Garden Bulbs',
                    'url' => $yg.'/garden-plants/garden-bulbs',
                    'image' => $img('tile-b2.jpg'),
                ],
                [
                    'label' => 'Drought Tolerant Plants',
                    'url' => $yg.'/garden-plants/popular-garden-plants/drought-tolerant-plants',
                    'image' => $img('tile-b3.jpg'),
                ],
                [
                    'label' => 'Popular Garden Plants',
                    'url' => $yg.'/garden-plants/popular-garden-plants',
                    'image' => $img('tile-b4.jpg'),
                ],
            ],
            'faqs' => [
                [
                    'question' => 'How do I plant a garden?',
                    'answer' => 'Start by looking at the space you have and the conditions it offers. Notice how much sun it gets, whether the soil is heavy or light, and how you want to use the space. Prepare the ground by removing weeds and adding compost to improve structure and drainage. Then choose plants that suit the spot rather than trying to force unsuitable varieties to behave. Plant in groups for impact, water well after planting, and finish with a mulch to keep moisture in and weeds down.',
                ],
                [
                    'question' => 'What can I plant with roses in a garden?',
                    'answer' => 'Roses love good companions. Think airy perennials that won’t compete at the root but will soften the look and fill gaps between flushes of flowers. Lavender, nepeta, hardy geraniums and salvia are classic pairings that provide colour and scent while attracting pollinators. For structure, consider evergreen shrubs or grasses. Just ensure anything you choose enjoys the same sunny, free-draining conditions that roses thrive in.',
                ],
                [
                    'question' => 'How often should I water garden plants?',
                    'answer' => 'Watering depends on weather, soil and plant type. As a guide, most established garden plants only need watering during prolonged spells of hot, dry weather, roughly once or twice a week in summer. Newly planted shrubs, trees and perennials need more regular watering for their first season while roots establish, while plants growing in containers will always require frequent watering, regardless of age. Always water deeply rather than little and often.',
                ],
                [
                    'question' => 'How can I make a small garden look amazing?',
                    'answer' => 'Plenty of thought and planning makes a huge difference to a smaller garden. Fill vertical spaces with climbers, trellises and tall, narrow plants to draw the eye upwards. Choose a neutral colour palette to keep the space feeling cohesive, and use containers to add layers without overwhelming the footprint. Mirrors, seating tucked into corners and paths laid on the diagonal can all make a compact space feel larger.',
                ],
                [
                    'question' => 'What is the best month to plant a garden?',
                    'answer' => 'In the UK, spring and autumn are the prime planting seasons. March, April, September and October offer the ideal combination of mild temperatures and moist soil, giving plants time to root in before the extremes of summer or winter arrive. You can plant throughout the year provided the ground isn’t frozen or waterlogged, but the shoulder months make life easier for you and your plants.',
                ],
                [
                    'question' => 'What is the 70/30 planting rule?',
                    'answer' => 'It’s a simple way to create a balanced, easy-care garden. The idea is that around seventy per cent of your planting should consist of reliable, structural plants such as shrubs, hedges, evergreen plants and long-lived perennials. The remaining thirty per cent can be seasonal colour, annuals or more experimental choices. This mix ensures the garden always looks anchored and intentional, with room for creativity and change each year.',
                ],
            ],
        ];
    }

    /** @return list<string> */
    public static function plantFinderMonths(): array
    {
        return [
            '1' => 'January',
            '2' => 'February',
            '3' => 'March',
            '4' => 'April',
            '5' => 'May',
            '6' => 'June',
            '7' => 'July',
            '8' => 'August',
            '9' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December',
        ];
    }

    /** @return list<array{id: string, label: string}> */
    public static function plantFinderCharacteristics(): array
    {
        return [
            ['id' => 'scented', 'label' => 'Scented / Fragrant'],
            ['id' => 'pots', 'label' => 'Perfect in pots'],
            ['id' => 'shade', 'label' => 'Plant in shade'],
            ['id' => 'sunshine', 'label' => 'Plant in sunshine'],
            ['id' => 'hardy', 'label' => 'Winter hardy'],
            ['id' => 'frost', 'label' => 'Protect from frost'],
            ['id' => 'edible', 'label' => 'Edible'],
            ['id' => 'cut-flower', 'label' => 'Cut flower'],
            ['id' => 'easy', 'label' => 'Easy to grow'],
            ['id' => 'wildlife', 'label' => 'Wildlife friendly'],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function plantFinderProducts(): array
    {
        $images = [
            'images/products/401842.jpg',
            'images/products/402156.jpg',
            'images/products/403891.jpg',
            'images/products/404220.jpg',
            'images/products/510317.png',
        ];

        $products = [
            [
                'name' => "English Lavender 'Hidcote'",
                'price_label' => 'Just',
                'price' => 14.98,
                'discount' => 50,
                'reviews' => 412,
                'rating' => 4.8,
                'category' => 'perennials',
                'planting' => [3, 4, 5, 9],
                'flowering' => [6, 7, 8],
                'fruiting' => [],
                'traits' => ['scented', 'sunshine', 'hardy', 'easy', 'wildlife', 'cut-flower'],
            ],
            [
                'name' => "Apple 'Braeburn' Tree",
                'price_label' => 'Just',
                'price' => 24.99,
                'discount' => 37,
                'reviews' => 189,
                'rating' => 4.6,
                'category' => 'fruit-trees',
                'planting' => [10, 11, 3],
                'flowering' => [4, 5],
                'fruiting' => [9, 10],
                'traits' => ['sunshine', 'hardy', 'edible', 'wildlife'],
            ],
            [
                'name' => "Clematis 'Nelly Moser'",
                'price_label' => 'From',
                'price' => 10.38,
                'discount' => 20,
                'reviews' => 276,
                'rating' => 4.7,
                'category' => 'climbing',
                'planting' => [3, 4, 9, 10],
                'flowering' => [5, 6, 7, 8, 9],
                'fruiting' => [],
                'traits' => ['shade', 'sunshine', 'hardy', 'easy', 'cut-flower'],
            ],
            [
                'name' => "Hydrangea paniculata 'Limelight'",
                'price_label' => 'From',
                'price' => 9.99,
                'discount' => 33,
                'reviews' => 341,
                'rating' => 4.9,
                'category' => 'shrubs',
                'planting' => [3, 4, 10],
                'flowering' => [7, 8, 9],
                'fruiting' => [],
                'traits' => ['shade', 'sunshine', 'hardy', 'easy', 'cut-flower', 'wildlife'],
            ],
            [
                'name' => "Strawberry 'Sweet Colossus'",
                'price_label' => 'From',
                'price' => 9.99,
                'discount' => 50,
                'reviews' => 198,
                'rating' => 4.5,
                'category' => 'fruit-bushes',
                'planting' => [3, 4, 5],
                'flowering' => [5, 6],
                'fruiting' => [6, 7, 8],
                'traits' => ['sunshine', 'pots', 'edible', 'easy'],
            ],
            [
                'name' => 'Citrus Blood Orange Tree',
                'price_label' => 'Just',
                'price' => 29.99,
                'discount' => 25,
                'reviews' => 156,
                'rating' => 4.4,
                'category' => 'citrus',
                'planting' => [4, 5, 6],
                'flowering' => [4, 5],
                'fruiting' => [11, 12, 1, 2],
                'traits' => ['sunshine', 'pots', 'frost', 'edible', 'scented'],
            ],
            [
                'name' => "Echinacea 'Cheyenne Spirit'",
                'price_label' => 'From',
                'price' => 9.99,
                'discount' => 50,
                'reviews' => 223,
                'rating' => 4.7,
                'category' => 'perennials',
                'planting' => [3, 4, 5, 9],
                'flowering' => [7, 8, 9],
                'fruiting' => [],
                'traits' => ['sunshine', 'hardy', 'easy', 'wildlife', 'cut-flower'],
            ],
            [
                'name' => "Foxglove Digitalis 'Illumination Flame'",
                'price_label' => 'From',
                'price' => 14.99,
                'discount' => 37,
                'reviews' => 167,
                'rating' => 4.6,
                'category' => 'perennials',
                'planting' => [3, 4, 5],
                'flowering' => [6, 7, 8],
                'fruiting' => [],
                'traits' => ['shade', 'hardy', 'wildlife', 'cut-flower'],
            ],
            [
                'name' => "Blueberry 'Blueray'",
                'price_label' => 'Just',
                'price' => 9.99,
                'discount' => 0,
                'reviews' => 134,
                'rating' => 4.5,
                'category' => 'fruit-bushes',
                'planting' => [10, 11, 3, 4],
                'flowering' => [5, 6],
                'fruiting' => [7, 8],
                'traits' => ['sunshine', 'pots', 'hardy', 'edible', 'wildlife'],
            ],
            [
                'name' => 'Pre-Planted Fuchsia Trailing Hanging Baskets',
                'price_label' => 'Just',
                'price' => 24.98,
                'discount' => 37,
                'reviews' => 289,
                'rating' => 4.8,
                'category' => 'bedding',
                'planting' => [4, 5, 6],
                'flowering' => [6, 7, 8, 9],
                'fruiting' => [],
                'traits' => ['sunshine', 'pots', 'easy', 'wildlife'],
            ],
            [
                'name' => "Acer palmatum 'Emerald Lace'",
                'price_label' => 'Just',
                'price' => 9.99,
                'discount' => 33,
                'reviews' => 201,
                'rating' => 4.7,
                'category' => 'trees',
                'planting' => [10, 11, 3],
                'flowering' => [4, 5],
                'fruiting' => [],
                'traits' => ['shade', 'sunshine', 'hardy', 'pots'],
            ],
            [
                'name' => "Amaryllis 'Snow Queen' Growing Kit",
                'price_label' => 'Just',
                'price' => 12.99,
                'discount' => 13,
                'reviews' => 98,
                'rating' => 4.3,
                'category' => 'bulbs',
                'planting' => [10, 11, 12],
                'flowering' => [12, 1, 2],
                'fruiting' => [],
                'traits' => ['pots', 'easy', 'cut-flower', 'frost'],
            ],
        ];

        $categoryLabels = [
            'perennials' => 'Perennials',
            'shrubs' => 'Shrubs',
            'trees' => 'Trees',
            'climbing' => 'Climbing',
            'bedding' => 'Bedding',
            'bulbs' => 'Bulbs',
            'fruit-trees' => 'Fruit trees',
            'fruit-bushes' => 'Fruit bushes',
            'citrus' => 'Citrus',
        ];

        return array_map(function (array $product, int $index) use ($images, $categoryLabels) {
            $demoSkus = ['401842', '402156', '403891', '404220', '510317', '404221', '501004'];
            $sku = $demoSkus[$index % count($demoSkus)];
            $product['sku'] = $sku;
            $product['image'] = $images[$index % count($images)];
            $product['url'] = route('demo.pdp');
            $product['category_label'] = $categoryLabels[$product['category']] ?? 'Plants';
            $product['was_price'] = $product['discount'] > 0
                ? round($product['price'] / (1 - ($product['discount'] / 100)), 2)
                : null;
            $product['variant'] = $product['variant'] ?? '1 × plant';
            $product['blurb'] = $product['blurb'] ?? 'Matched by Plant Finder for your space and growing goals.';
            $product['description'] = $product['description'] ?? ('Discover '.$product['name'].' — selected for UK gardens and easy planting success.');
            $product['features'] = $product['features'] ?? array_map(
                static fn (string $trait): array => ['label' => ucwords(str_replace('-', ' ', $trait))],
                array_slice($product['traits'] ?? ['easy'], 0, 4)
            );
            $product['low_stock'] = ($index % 7) === 0;
            $product['popular_views'] = 60 + (($index * 29) % 140);

            return $product;
        }, $products, array_keys($products));
    }

    /** @return list<array<string, mixed>> */
    public static function plantFinderQuiz(): array
    {
        return [
            [
                'id' => 'space',
                'question' => 'Where will you be growing?',
                'hint' => 'Pick the spot you have in mind — we will suggest plants that suit it.',
                'options' => [
                    ['id' => 'any', 'label' => 'Any space', 'desc' => 'Show me everything', 'filters' => []],
                    ['id' => 'garden', 'label' => 'Garden border', 'desc' => 'Beds, borders and lawns', 'filters' => []],
                    ['id' => 'patio', 'label' => 'Patio or pots', 'desc' => 'Containers and planters', 'filters' => ['traits' => ['pots']]],
                    ['id' => 'balcony', 'label' => 'Balcony', 'desc' => 'Compact and easy care', 'filters' => ['traits' => ['pots', 'easy']]],
                ],
            ],
            [
                'id' => 'light',
                'question' => 'How much sun does your spot get?',
                'hint' => 'Most plants thrive in the right light — this narrows your matches fast.',
                'options' => [
                    ['id' => 'any', 'label' => 'Not sure', 'desc' => 'Skip this for now', 'filters' => []],
                    ['id' => 'sun', 'label' => 'Full sunshine', 'desc' => '6+ hours of direct sun', 'filters' => ['traits' => ['sunshine']]],
                    ['id' => 'shade', 'label' => 'Shade', 'desc' => 'Mostly shaded area', 'filters' => ['traits' => ['shade']]],
                    ['id' => 'flexible', 'label' => 'A bit of both', 'desc' => 'Sun or partial shade', 'filters' => []],
                ],
            ],
            [
                'id' => 'goal',
                'question' => 'What are you hoping to grow?',
                'hint' => 'Tell us what you are looking for and we will filter the catalogue.',
                'options' => [
                    ['id' => 'any', 'label' => 'Surprise me', 'desc' => 'All plant types', 'filters' => []],
                    ['id' => 'flowers', 'label' => 'Colourful flowers', 'desc' => 'Blooms and borders', 'filters' => ['category' => 'perennials']],
                    ['id' => 'edible', 'label' => 'Fruit & veg', 'desc' => 'Home-grown harvests', 'filters' => ['traits' => ['edible']]],
                    ['id' => 'easy', 'label' => 'Easy & low fuss', 'desc' => 'Great for beginners', 'filters' => ['traits' => ['easy']]],
                ],
            ],
            [
                'id' => 'season',
                'question' => 'When do you want it to shine?',
                'hint' => 'Choose when you would like flowers, fruit or interest in the garden.',
                'options' => [
                    ['id' => 'any', 'label' => 'Any time', 'desc' => 'Year-round interest', 'filters' => []],
                    ['id' => 'spring', 'label' => 'Spring', 'desc' => 'March – May', 'filters' => ['flowering' => '4']],
                    ['id' => 'summer', 'label' => 'Summer', 'desc' => 'June – August', 'filters' => ['flowering' => '7']],
                    ['id' => 'autumn', 'label' => 'Autumn', 'desc' => 'September – November', 'filters' => ['flowering' => '9']],
                ],
            ],
        ];
    }

    /** @return array<string, mixed> */
    public static function plantFinderPage(): array
    {
        return [
            'title' => 'Plant Finder',
            'intro' => 'Answer a few quick questions and we will suggest plants that suit your space — or jump straight to the filters below.',
            'breadcrumb' => [
                ['label' => 'Home', 'url' => route('demo.home')],
                ['label' => 'Plant Finder', 'url' => null],
            ],
            'months' => self::plantFinderMonths(),
            'categories' => [
                '' => 'All categories',
                'perennials' => 'Perennial Plants & Flowers',
                'shrubs' => 'Garden Shrubs',
                'trees' => 'Garden Trees',
                'climbing' => 'Climbing Plants',
                'bedding' => 'Bedding Plants',
                'bulbs' => 'Garden Bulbs',
                'fruit-trees' => 'Fruit Trees',
                'fruit-bushes' => 'Fruit Bushes',
                'citrus' => 'Citrus Trees & Plants',
            ],
            'characteristics' => self::plantFinderCharacteristics(),
            'sort_options' => [
                ['value' => 'name-asc', 'label' => 'Name A–Z'],
                ['value' => 'name-desc', 'label' => 'Name Z–A'],
                ['value' => 'price-asc', 'label' => 'Price: Low – High'],
                ['value' => 'price-desc', 'label' => 'Price: High – Low'],
            ],
            'quiz' => self::plantFinderQuiz(),
            'trait_labels' => collect(self::plantFinderCharacteristics())->pluck('label', 'id')->all(),
            'products' => self::plantFinderProducts(),
        ];
    }

    public static function catalogue(): array
    {
        // Use + (not array_merge): numeric SKU keys must stay string keys.
        return [
            '600610' => [
                'sku' => '600610',
                'name' => "Allium 'Purple Sensation'",
                'variant' => '12 x Bulbs',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA021.jpg',
                'price' => 9.99,
                'was_price' => null,
                'club_price' => 8.49,
                'club_saving_per_unit' => 1.50,
            ],
            '600122' => [
                'sku' => '600122',
                'name' => "Allium 'Purple Sensation'",
                'variant' => '25 x Bulbs',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA021.jpg',
                'price' => 12.99,
                'was_price' => null,
                'club_price' => 11.04,
                'club_saving_per_unit' => 1.95,
            ],
            '401842' => [
                'sku' => '401842',
                'name' => "Upright Zonal Geranium 'Parade' Mix",
                'variant' => '12 x plug plants',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA151.jpg',
                'price' => 9.99,
                'was_price' => 14.99,
                'club_price' => 8.49,
                'club_saving_per_unit' => 1.50,
            ],
            '402156' => [
                'sku' => '402156',
                'name' => "Eryngium 'Blue Hobbit'",
                'variant' => '1 x 9cm potted plant',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA130.jpg',
                'price' => 14.97,
                'was_price' => 29.97,
                'club_price' => 9.72,
                'club_saving_per_unit' => 5.25,
            ],
            '403891' => [
                'sku' => '403891',
                'name' => "Imperata 'Red Baron' - Blood Grass",
                'variant' => '1 x 2 Litre Pot',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA185.jpg',
                'price' => 14.97,
                'was_price' => 29.97,
                'club_price' => 12.72,
                'club_saving_per_unit' => 2.25,
            ],
            'PA255' => [
                'sku' => 'PA255',
                'name' => "Petunia 'Easy Wave' Ultimate Mix",
                'variant' => '5 x Garden Ready Plants',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA255.jpg',
                'price' => 6.99,
                'was_price' => 9.99,
                'club_price' => 5.94,
                'club_saving_per_unit' => 1.05,
            ],
            'PA256' => [
                'sku' => 'PA256',
                'name' => "Petunia 'Easy Wave' Ultimate Mix",
                'variant' => '10 x Garden Ready Plants',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA255.jpg',
                'price' => 12.99,
                'was_price' => 19.99,
                'club_price' => 11.04,
                'club_saving_per_unit' => 1.95,
            ],
            'PA257' => [
                'sku' => 'PA257',
                'name' => "Petunia 'Easy Wave' Ultimate Mix",
                'variant' => '1 x 35cm Pre-Planted Basket',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA255.jpg',
                'price' => 24.98,
                'was_price' => 39.98,
                'club_price' => 21.23,
                'club_saving_per_unit' => 3.75,
            ],
            '510317' => [
                'sku' => '510317',
                'name' => 'Sicilian Lemon Tree',
                'variant' => '1 x 4 Litre Pot',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA680020.jpg',
                'price' => 24.99,
                'was_price' => 39.99,
                'club_price' => 21.24,
                'club_saving_per_unit' => 3.75,
            ],
            '404220' => [
                'sku' => '404220',
                'name' => "Pre-Planted 'Summer Sensation' Hanging Baskets",
                'variant' => '1 x 35cm basket',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA450186.jpg',
                'price' => 24.98,
                'was_price' => 39.98,
                'club_price' => 21.23,
                'club_saving_per_unit' => 3.75,
            ],
            '404221' => [
                'sku' => '404221',
                'name' => 'Premium Professional Compost',
                'variant' => '2 x 50 Litre Bags',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100100.jpg',
                'price' => 24.98,
                'was_price' => 42.97,
                'club_price' => 21.23,
                'club_saving_per_unit' => 3.75,
            ],
            '501001' => [
                'sku' => '501001',
                'name' => 'Blooming Fast Superior Soluble Plant Food',
                'variant' => '800g tub',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100062.jpg',
                'price' => 4.99,
                'was_price' => 7.99,
                'club_price' => 4.24,
                'club_saving_per_unit' => 0.75,
            ],
            self::ROOT_BOOST_SKU => [
                'sku' => self::ROOT_BOOST_SKU,
                'name' => 'Blooming Fast Pre-Delivery Plant Treatment',
                'variant' => 'Superior Plant Food',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100062.jpg',
                'price' => 1.00,
                'was_price' => 1.00,
                'club_price' => 1.00,
                'club_saving_per_unit' => 0.0,
                'is_root_boost' => true,
            ],
            '501002' => [
                'sku' => '501002',
                'name' => 'Rootgrow Mycorrhizal Fungi',
                'variant' => '360g pouch',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100066.jpg',
                'price' => 3.99,
                'was_price' => 5.99,
                'club_price' => 3.39,
                'club_saving_per_unit' => 0.60,
            ],
            '501003' => [
                'sku' => '501003',
                'name' => 'Bulb Starter Fertiliser with rootgrow',
                'variant' => '1 x 1kg tub',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100087.jpg',
                'price' => 9.99,
                'was_price' => 14.99,
                'club_price' => 8.49,
                'club_saving_per_unit' => 1.50,
            ],
            '501004' => [
                'sku' => '501004',
                'name' => 'Enriched Multi-Purpose Compost',
                'variant' => '40L bag',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100206.jpg',
                'price' => 7.99,
                'was_price' => 11.99,
                'club_price' => 6.79,
                'club_saving_per_unit' => 1.20,
            ],
            '501005' => [
                'sku' => '501005',
                'name' => 'Organic Seaweed Feed',
                'variant' => '1L concentrate',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/150118.jpg',
                'price' => 6.49,
                'was_price' => 9.99,
                'club_price' => 5.52,
                'club_saving_per_unit' => 0.97,
            ],
            '501006' => [
                'sku' => '501006',
                'name' => "Lilac 'Palibin' Tree Feed",
                'variant' => '500g tub',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100085.jpg',
                'price' => 5.99,
                'was_price' => 8.99,
                'club_price' => 5.09,
                'club_saving_per_unit' => 0.90,
            ],
            '501007' => [
                'sku' => '501007',
                'name' => 'Bulb Planter Tool',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/120106.jpg',
                'price' => 9.49,
                'was_price' => 12.99,
                'club_price' => 8.07,
                'club_saving_per_unit' => 1.42,
            ],
            '510471' => [
                'sku' => '510471',
                'name' => 'Pair of Italian Cypress Trees',
                'variant' => '2 x trees',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510471.jpg',
                'price' => 39.98,
                'was_price' => 49.98,
                'club_price' => 33.98,
                'club_saving_per_unit' => 6.00,
            ],
            'PA350' => [
                'sku' => 'PA350',
                'name' => "Lilac 'Palibin' Standard",
                'variant' => '1 x standard tree',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510317.jpg',
                'price' => 24.99,
                'was_price' => null,
                'club_price' => 21.24,
                'club_saving_per_unit' => 3.75,
            ],
            '510759' => [
                'sku' => '510759',
                'name' => "Nandina 'Obsessed' - Sacred Bamboo",
                'variant' => '1 x plant',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510759.jpg',
                'price' => 14.99,
                'was_price' => null,
                'club_price' => 12.74,
                'club_saving_per_unit' => 2.25,
            ],
            '560606' => [
                'sku' => '560606',
                'name' => "Canna 'Tropicanna'",
                'variant' => '1 x plant',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/560606.jpg',
                'price' => 7.99,
                'was_price' => 12.99,
                'club_price' => 6.79,
                'club_saving_per_unit' => 1.20,
            ],
            '510524' => [
                'sku' => '510524',
                'name' => "Japanese Acer 'Taylor'",
                'variant' => '1 x 3 litre pot',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510524.jpg',
                'price' => 34.99,
                'was_price' => 39.99,
                'club_price' => 29.74,
                'club_saving_per_unit' => 5.25,
            ],
            '480120' => [
                'sku' => '480120',
                'name' => "Geranium 'Rozanne'",
                'variant' => '1 x 9cm pot',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/480120.jpg',
                'price' => 19.97,
                'was_price' => 29.97,
                'club_price' => 16.97,
                'club_saving_per_unit' => 3.00,
            ],
            '680130' => [
                'sku' => '680130',
                'name' => "Agapanthus 'Navy Blue'",
                'variant' => '1 x plant',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/680130.jpg',
                'price' => 9.99,
                'was_price' => 14.99,
                'club_price' => 8.49,
                'club_saving_per_unit' => 1.50,
            ],
            self::CLUB_SKU_AUTO => [
                'sku' => self::CLUB_SKU_AUTO,
                'name' => 'YG Discount Club Yearly Subscription Membership',
                'variant' => 'Auto renewal',
                'image' => 'images/club/discount-club-logo.png',
                'price' => self::CLUB_PRICE,
                'was_price' => self::CLUB_WAS_PRICE,
                'is_club' => true,
            ],
            self::CLUB_SKU_MANUAL => [
                'sku' => self::CLUB_SKU_MANUAL,
                'name' => 'YG Discount Club One Year Membership',
                'variant' => '1 year',
                'image' => 'images/club/discount-club-logo.png',
                'price' => self::CLUB_MANUAL_PRICE,
                'was_price' => self::CLUB_WAS_PRICE,
                'is_club' => true,
            ],
        ] + self::listingCatalogueEntries() + TvLiveShow::catalogueEntries() + HomeV2::catalogueEntries() + HomeMobileShop::catalogueEntries();
    }

    public static function hasClubInCart(): bool
    {
        self::seed();

        foreach (session('demo_cart_items', []) as $row) {
            if (in_array((string) ($row['sku'] ?? ''), self::clubSkus(), true)) {
                return true;
            }
        }

        return false;
    }

    public static function syncClubInCartFlag(): void
    {
        session(['demo_club_in_cart' => self::hasClubInCart()]);
    }

    public static function clampDrawerWidth(int $width): int
    {
        $base = 495;
        $steps = (int) round(($width - $base) / 25);
        $width = $base + ($steps * 25);

        return max(400, min(900, $width));
    }

    public static function drawerWidth(): int
    {
        return self::clampDrawerWidth((int) session('demo_drawer_width', 495));
    }

    public static function recoVariant(): string
    {
        $variant = (string) session('demo_reco_variant', 'rows');

        return $variant === 'tiles' ? 'tiles' : 'rows';
    }

    public static function seed(): void
    {
        if (! session()->has('demo_checkout_codes_default_off')) {
            session([
                'demo_checkout_codes_top' => false,
                'demo_checkout_codes_default_off' => true,
            ]);
        }

        if (! session()->has('demo_basket_visual')) {
            session(['demo_basket_visual' => '2']);
        }

        if (! session()->has(DemoDrawerVariant::SESSION_CLUB_STYLE_KEY)) {
            DemoDrawerVariant::setClubBannerStyle('1');
        }

        if (session()->has('demo_cart_items')) {
            return;
        }

        session([
            'demo_cart_items' => [
                ['sku' => '401842', 'qty' => 1],
                ['sku' => '404220', 'qty' => 4],
                ['sku' => '404221', 'qty' => 1],
            ],
            'demo_offer_code' => null,
            'demo_voucher_code' => null,
            'demo_club_in_cart' => false,
            'demo_drawer_enabled' => true,
            'demo_free_delivery_bar' => false,
            'demo_show_upsells' => false,
            'demo_wide_drawer' => false,
            'demo_show_apple_pay' => true,
            'demo_show_clearpay' => false,
            'demo_show_klarna' => false,
            'demo_checkout_codes_top' => false,
        ]);

        DemoDrawerVariant::setEnabled(true);
        DemoDrawerVariant::setV30Enabled(true);
        DemoDrawerVariant::setV40Enabled(true);

        if (! session()->has(DemoDrawerVariant::SESSION_TEST_KEY)) {
            DemoDrawerVariant::setTestVariant('1');
        }

        if (! session()->has(DemoDrawerVariant::SESSION_SHOW_CLUB_KEY)) {
            DemoDrawerVariant::setShowClub(false);
        }

        if (! session()->has(DemoDrawerVariant::SESSION_SHOW_SPF_KEY)) {
            DemoDrawerVariant::setShowRootBoost(true);
        }

        if (! session()->has(DemoDrawerVariant::SESSION_SHOW_OFFER_KEY)) {
            DemoDrawerVariant::setShowOfferCode(true);
        }

        if (! session()->has('demo_drawer_width')) {
            session(['demo_drawer_width' => 495]);
        }

        if (! session()->has('demo_show_upsells')) {
            session(['demo_show_upsells' => false]);
        }

        if (! session()->has('demo_basket_club_desk')) {
            session(['demo_basket_club_desk' => true]);
        }

        if (! session()->has('demo_basket_club_mob')) {
            session(['demo_basket_club_mob' => false]);
        }

        if (! session()->has('demo_basket_spf_desk')) {
            session(['demo_basket_spf_desk' => true]);
        }

        if (! session()->has('demo_basket_spf_mob')) {
            session(['demo_basket_spf_mob' => true]);
        }
    }

    /** Basket page visual: 1 = live vieword, 2 = drawer-aligned (default). */
    public static function basketVisual(): string
    {
        $variant = (string) session('demo_basket_visual', '2');

        return $variant === '1' ? '1' : '2';
    }

    /** Basket page Crazy Egg club promo — locked to V3. */
    public static function basketClubPromo(): string
    {
        return 'v3';
    }

    public static function basketClubDesk(): bool
    {
        return (bool) session('demo_basket_club_desk', true);
    }

    public static function basketClubMob(): bool
    {
        return (bool) session('demo_basket_club_mob', false);
    }

    public static function basketSpfDesk(): bool
    {
        return (bool) session('demo_basket_spf_desk', true);
    }

    public static function basketSpfMob(): bool
    {
        return (bool) session('demo_basket_spf_mob', true);
    }

    public static function hasRootBoostInCart(): bool
    {
        return collect(self::cartLineItems())->contains(
            fn (array $row) => (string) ($row['sku'] ?? '') === self::ROOT_BOOST_SKU
        );
    }

    /** @return array{sku: string, name: string, image: string, price: float, in_basket: bool}|null */
    public static function rootBoostOffer(): ?array
    {
        $product = self::catalogue()[self::ROOT_BOOST_SKU] ?? null;
        if (! $product) {
            return null;
        }

        return [
            'sku' => self::ROOT_BOOST_SKU,
            'name' => (string) $product['name'],
            'image' => (string) $product['image'],
            'price' => (float) $product['price'],
            'in_basket' => self::hasRootBoostInCart(),
        ];
    }

    /** @return list<array{sku: string, name: string, image: string, price: float, from?: bool, in_basket?: bool}> */
    public static function upsellProducts(): array
    {
        return [
            [
                'sku' => '480120',
                'name' => "Geranium 'Rozanne'",
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/480120.jpg',
                'price' => 19.97,
            ],
            [
                'sku' => '560606',
                'name' => "Canna 'Tropicanna'",
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/560606.jpg',
                'price' => 7.99,
            ],
            [
                'sku' => '510524',
                'name' => "Japanese Acer 'Taylor'",
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510524.jpg',
                'price' => 34.99,
            ],
            [
                'sku' => '510471',
                'name' => 'Pair of Italian Cypress Trees',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/510471.jpg',
                'price' => 39.98,
                'from' => true,
            ],
            [
                'sku' => '680130',
                'name' => "Agapanthus 'Navy Blue'",
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/680130.jpg',
                'price' => 9.99,
            ],
            [
                'sku' => 'PA255',
                'name' => "Petunia 'Easy Wave' Ultimate Mix",
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA255.jpg',
                'price' => 6.99,
                'from' => true,
            ],
            [
                'sku' => '403891',
                'name' => "Imperata 'Red Baron' - Blood Grass",
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA185.jpg',
                'price' => 14.97,
            ],
            [
                'sku' => '600610',
                'name' => "Allium 'Purple Sensation'",
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/PA021.jpg',
                'price' => 9.99,
            ],
            [
                'sku' => '501001',
                'name' => 'Blooming Fast Superior Soluble Plant Food',
                'variant' => '800g tub',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100062.jpg',
                'price' => 4.99,
                'from' => true,
            ],
            [
                'sku' => '501002',
                'name' => 'Rootgrow Mycorrhizal Fungi',
                'variant' => '360g pouch',
                'image' => 'https://s3.amazonaws.com/YouGarden/Web/500x500/100066.jpg',
                'price' => 3.99,
                'from' => true,
            ],
        ];
    }

    /** @return list<array{sku: string, name: string, image: string, price: float, from?: bool, in_basket: bool}> */
    public static function upsellsForDrawer(): array
    {
        $inCart = collect(session('demo_cart_items', []))->pluck('sku')->flip();
        $catalogue = self::catalogue();

        return array_map(function (array $upsell) use ($inCart, $catalogue) {
            $upsell['in_basket'] = $inCart->has($upsell['sku']);

            // Fill variant / was price from the catalogue so the cards read like basket lines
            $product = $catalogue[$upsell['sku']] ?? [];
            $upsell['variant'] = $upsell['variant'] ?? ($product['variant'] ?? null);
            $was = (float) ($product['was_price'] ?? 0);
            $upsell['was_price'] = $was > (float) $upsell['price'] ? $was : null;

            return $upsell;
        }, array_slice(self::upsellProducts(), 0, 6));
    }

    /**
     * Post-purchase recommendations (exclude items already in the completed order).
     *
     * @param  list<array{sku?: string}>  $orderItems
     * @return list<array{sku: string, name: string, image: string, price: float, variant?: string, from?: bool}>
     */
    public static function recommendationsForPostPurchase(array $orderItems): array
    {
        $orderedSkus = collect($orderItems)->pluck('sku')->filter()->flip();

        return array_values(array_slice(array_values(array_filter(
            self::upsellProducts(),
            fn (array $product) => ! $orderedSkus->has($product['sku']),
        )), 0, 4));
    }

    /** @return list<array{sku: string, qty: int, variant?: string}> */
    public static function cartLineItems(): array
    {
        $raw = session('demo_cart_items', []);

        if (! is_array($raw)) {
            return [];
        }

        return array_values(array_filter($raw, function ($row) {
            return is_array($row)
                && isset($row['sku'])
                && is_string($row['sku'])
                && $row['sku'] !== ''
                && isset($row['qty'])
                && (int) $row['qty'] > 0;
        }));
    }

    /** @param  list<array{sku: string, qty: int, variant?: string}>  $items */
    public static function setCartLineItems(array $items): void
    {
        session(['demo_cart_items' => array_values($items)]);
        self::syncClubInCartFlag();
    }

    public static function addItem(string $sku, int $qty = 1, ?string $variant = null): void
    {
        self::seed();

        $product = self::catalogue()[$sku] ?? null;
        if (! $product) {
            return;
        }

        $qty = max(1, $qty);
        $variant = trim((string) ($variant ?? $product['variant'] ?? '')) ?: null;
        $items = self::cartLineItems();
        $found = false;

        foreach ($items as $index => $row) {
            if ($row['sku'] === $sku) {
                $items[$index]['qty'] = (int) $row['qty'] + $qty;
                if ($variant && empty($items[$index]['variant'])) {
                    $items[$index]['variant'] = $variant;
                }
                $found = true;
                break;
            }
        }

        if (! $found) {
            $line = ['sku' => $sku, 'qty' => $qty];
            if ($variant) {
                $line['variant'] = $variant;
            }
            $items[] = $line;
        }

        self::setCartLineItems($items);
    }

    public static function addClubMembership(string $sku): void
    {
        self::seed();

        $existingSkus = collect(self::cartLineItems())->pluck('sku')->all();

        self::addItem($sku, 1);

        $afterSkus = collect(self::cartLineItems())->pluck('sku')->all();

        foreach ($existingSkus as $existingSku) {
            if (! in_array($existingSku, $afterSkus, true)) {
                throw new \RuntimeException('Adding club membership removed existing basket lines.');
            }
        }
    }

    /** Pack / size label for a basket line (session override or catalogue default). */
    public static function lineVariant(array $row, array $product): ?string
    {
        $variant = trim((string) ($row['variant'] ?? $product['variant'] ?? ''));

        return $variant !== '' ? $variant : null;
    }

    public static function purgeExcludedItems(): void
    {
        $items = collect(session('demo_cart_items', []))
            ->reject(fn ($row) => in_array($row['sku'], self::EXCLUDED_SKUS, true))
            ->values()
            ->all();

        session(['demo_cart_items' => $items]);
        self::syncClubInCartFlag();
    }

    /**
     * Extra club-member saving per unit (on top of the price already in the basket).
     *
     * @param  array<string, mixed>  $product
     */
    public static function productClubSavingPerUnit(array $product): float
    {
        if (! empty($product['is_club'])) {
            return 0.0;
        }

        if (isset($product['club_saving_per_unit']) && (float) $product['club_saving_per_unit'] > 0) {
            return (float) $product['club_saving_per_unit'];
        }

        $price = (float) ($product['price'] ?? 0);
        $clubPrice = $product['club_price'] ?? null;

        if ($clubPrice !== null && $price > (float) $clubPrice) {
            return round($price - (float) $clubPrice, 2);
        }

        return 0.0;
    }

    /**
     * Unit price charged when club membership is active (member pricing on catalogue lines).
     *
     * @param  array<string, mixed>  $product
     */
    public static function unitPriceForCart(array $product, bool $clubActive): float
    {
        $price = (float) ($product['price'] ?? 0);

        if (! $clubActive || ! empty($product['is_club'])) {
            return $price;
        }

        $clubPrice = $product['club_price'] ?? null;

        if ($clubPrice !== null && (float) $clubPrice < $price) {
            return (float) $clubPrice;
        }

        // Fall back to explicit per-unit club saving when club_price is omitted.
        $saving = 0.0;
        if (isset($product['club_saving_per_unit'])) {
            $saving = (float) $product['club_saving_per_unit'];
        }

        if ($saving > 0 && $saving < $price) {
            return round($price - $saving, 2);
        }

        return $price;
    }

    public static function potentialClubSavings(): float
    {
        self::seed();

        $catalogue = self::catalogue();
        $total = 0.0;

        foreach (session('demo_cart_items', []) as $row) {
            $product = $catalogue[$row['sku']] ?? null;
            if (! $product) {
                continue;
            }
            $perUnit = self::productClubSavingPerUnit($product);
            if ($perUnit > 0) {
                $total += $perUnit * $row['qty'];
            }
        }

        return round($total, 2);
    }

    public static function state(): array
    {
        self::seed();
        self::purgeExcludedItems();
        self::syncClubInCartFlag();

        $catalogue = self::catalogue();
        $clubInCart = self::hasClubInCart();
        $clubActive = $clubInCart || (bool) session('demo_club_member');
        $items = [];
        $subtotal = 0.0;
        $wasTotal = 0.0;
        $clubMemberSavings = 0.0;

        foreach (session('demo_cart_items', []) as $row) {
            $product = $catalogue[$row['sku']] ?? null;
            if (! $product) {
                continue;
            }
            $unitPrice = self::unitPriceForCart($product, $clubActive);
            $line = round($unitPrice * $row['qty'], 2);
            // Only a real "was" price counts as a saving. Without one, compare with the normal price,
            // so the difference is just the Club saving (or nothing).
            $wasUnit = max((float) ($product['was_price'] ?? 0), (float) $product['price'], $unitPrice);
            $lineWas = $wasUnit * $row['qty'];
            $lineSaving = max(0, round($lineWas - $line, 2));
            $lineClubSaving = 0.0;

            if ($clubActive) {
                if (! empty($product['is_club']) && ($product['was_price'] ?? null) !== null) {
                    $lineClubSaving = round(($product['was_price'] - $product['price']) * $row['qty'], 2);
                } elseif (empty($product['is_club']) && $unitPrice < (float) $product['price']) {
                    $lineClubSaving = round(((float) $product['price'] - $unitPrice) * $row['qty'], 2);
                    $clubMemberSavings += $lineClubSaving;
                }
            }

            $items[] = array_merge($product, [
                'qty' => $row['qty'],
                'variant' => self::lineVariant($row, $product),
                'line_total' => $line,
                'unit_price' => $unitPrice,
                'was_price' => $wasUnit,
                'line_saving' => $lineSaving,
                'club_saving' => $lineClubSaving,
                'url' => ! empty($product['is_club'])
                    ? route('demo.account.club')
                    : (string) ($product['url'] ?? route('demo.pdp')),
            ]);
            $subtotal += $line;
            $wasTotal += $lineWas;
        }

        $itemCount = array_sum(array_column(session('demo_cart_items', []), 'qty'));
        $savingsFromWas = max(0, round($wasTotal - $subtotal, 2));
        $potentialClubSavings = self::potentialClubSavings();

        $offerCode = session('demo_offer_code');
        if ($offerCode && ! self::isValidOfferCode($offerCode)) {
            session(['demo_offer_code' => null]);
            $offerCode = null;
        }

        $voucherCode = session('demo_voucher_code');
        if ($voucherCode && ! self::isValidVoucherCode($voucherCode)) {
            session(['demo_voucher_code' => null]);
            $voucherCode = null;
        }

        $offerDiscount = self::offerCodeDiscount($offerCode);
        $voucherDiscount = self::voucherCodeDiscount($voucherCode);
        $delivery = self::DELIVERY;
        // Basket drawer total should exclude delivery (delivery is chosen/confirmed at checkout)
        $basketTotal = round(max(0, $subtotal - $offerDiscount), 2);
        $total = round(max(0, $subtotal + $delivery - $offerDiscount - $voucherDiscount), 2);
        // "Was" minus subtotal includes the Club saving (it's in the line prices). Like the live basket,
        // keep the two apart: Total Saving excludes the Club saving, which every page shows on its own.
        $yourSavings = max(0, round($savingsFromWas - $clubMemberSavings, 2));

        $giftMax = self::GIFT_PROGRESS_MAX;
        $giftMilestone = self::GIFT_PROGRESS_MILESTONE;
        $giftSpendMore = max(0, round($giftMax - $subtotal, 2));
        $giftProgress = min(100, $giftMax > 0 ? ($subtotal / $giftMax) * 100 : 100);
        $giftMilestonePercent = $giftMax > 0 ? ($giftMilestone / $giftMax) * 100 : 50;

        return [
            'items' => $items,
            'is_empty' => count($items) === 0,
            'item_count' => $itemCount,
            'subtotal' => round($subtotal, 2),
            'your_savings' => $yourSavings,
            // Shown as "Total Saving" in the drawer + basket page; includes offer code / voucher
            'total_savings' => round($yourSavings + $offerDiscount + $voucherDiscount, 2),
            'savings_from_was' => $savingsFromWas,
            'delivery' => round($delivery, 2),
            'basket_total' => $basketTotal,
            'total' => $total,
            'offer_code' => $offerCode,
            'offer_discount' => $offerDiscount,
            'voucher_code' => $voucherCode,
            'voucher_discount' => $voucherDiscount,
            'club_member' => (bool) session('demo_club_member'),
            'club_in_cart' => $clubInCart,
            'club_savings' => $potentialClubSavings,
            'club_member_savings' => round($clubMemberSavings, 2),
            'club_price' => self::CLUB_PRICE,
            'club_was_price' => self::CLUB_WAS_PRICE,
            'club_manual_price' => self::CLUB_MANUAL_PRICE,
            'drawer_enabled' => (bool) session('demo_drawer_enabled', true),
            'is_desktop' => request()->boolean('desktop') || ! request()->header('X-Mobile'),
            'gift_progress_max' => $giftMax,
            'gift_progress_milestone' => $giftMilestone,
            'gift_progress_percent' => round($giftProgress, 2),
            'gift_milestone_percent' => round($giftMilestonePercent, 2),
            'gift_spend_more' => $giftSpendMore,
            'gift_qualified' => $giftSpendMore <= 0,
            'gift_milestone_reached' => $subtotal >= $giftMilestone,
            'show_free_delivery_bar' => (bool) session('demo_free_delivery_bar', false),
            'show_upsells' => (bool) session('demo_show_upsells', false),
            'show_welcome_back' => (bool) session('demo_show_welcome_back_v2', true),
            'wide_drawer' => (bool) session('demo_wide_drawer', false),
            'drawer_width' => self::drawerWidth(),
            'reco_variant' => self::recoVariant(),
            'show_apple_pay' => (bool) session('demo_show_apple_pay', true),
            'show_google_pay' => (bool) session('demo_show_google_pay', false),
            'show_clearpay' => (bool) session('demo_show_clearpay', false),
            'show_klarna' => (bool) session('demo_show_klarna', false),
            'show_breakdown' => (bool) session('demo_show_breakdown', true),
            'compact_v21' => DemoDrawerVariant::isActive(),
            'summary_v30' => DemoDrawerVariant::isV30Active(),
            'feedback_v40' => DemoDrawerVariant::isV40Active(),
            // Checkout layout is fixed (prototype toggles removed 09/12/2026):
            // codes stay in the summary sidebar, plain border, express buttons on one row.
            'checkout_codes_top' => false,
            'checkout_codes_ticket' => false,
            'checkout_express_row' => true,
            'upsells' => self::upsellsForDrawer(),
            'test_variant' => DemoDrawerVariant::testVariant(),
            'test_config' => DemoDrawerVariant::testConfig(),
            'basket_visual' => self::basketVisual(),
            'basket_club_promo' => self::basketClubPromo(),
            'root_boost' => self::rootBoostOffer(),
        ];
    }

    /**
     * Simulate checkout completion: snapshot basket, clear cart, store receipt in session.
     *
     * @param  array<string, mixed>  $input
     * @param  string|null  $paidWith  How it was really paid (from Stripe); null for a pretend payment
     * @return array<string, mixed>
     */
    public static function placeOrder(array $input, ?string $paidWith = null): array
    {
        $cart = self::state();

        if ($cart['is_empty']) {
            throw new \InvalidArgumentException('Cart is empty.');
        }

        $countries = config('countries', []);
        $sameAsBilling = filter_var($input['delivery_same_as_billing'] ?? true, FILTER_VALIDATE_BOOLEAN);
        $prefix = $sameAsBilling ? 'billing' : 'delivery';

        $region = (string) ($input[$prefix.'_region'] ?? $input['billing_region'] ?? $input['region'] ?? 'GB');
        $countryName = $countries[$region] ?? $region;

        $firstName = trim((string) ($input[$prefix.'_first_name'] ?? $input['billing_first_name'] ?? $input['first_name'] ?? '')) ?: 'Guest';
        $lastName = trim((string) ($input[$prefix.'_last_name'] ?? $input['billing_last_name'] ?? $input['last_name'] ?? ''));
        $customerName = trim($firstName.' '.$lastName);

        $address1 = trim((string) ($input[$prefix.'_address1'] ?? $input['billing_address1'] ?? $input['address1'] ?? '')) ?: '12 Garden Lane';
        $address2 = trim((string) ($input[$prefix.'_address2'] ?? $input['billing_address2'] ?? $input['address2'] ?? ''));
        $city = trim((string) ($input[$prefix.'_city'] ?? $input['billing_city'] ?? $input['city'] ?? '')) ?: 'Peterborough';
        $postcode = trim((string) ($input[$prefix.'_postcode'] ?? $input['billing_postcode'] ?? $input['postcode'] ?? '')) ?: 'PE6 8FD';
        $phone = trim((string) ($input[$prefix.'_phone'] ?? $input['billing_phone'] ?? $input['phone'] ?? '')) ?: '01733 000000';

        $cardNumber = preg_replace('/\D/', '', (string) ($input['card_number'] ?? ''));
        $last4 = strlen($cardNumber) >= 4 ? substr($cardNumber, -4) : '4242';
        $paymentMethod = (string) ($input['payment_method'] ?? 'card');

        $paymentSummary = $paidWith ?? match ($paymentMethod) {
            'paypal' => 'PayPal',
            'clearpay' => 'Clearpay',
            'klarna' => 'Klarna',
            default => ((str_starts_with($cardNumber, '5') ? 'Mastercard' : 'Visa')).' ending in '.$last4,
        };

        $codeDiscount = (float) ($cart['offer_discount'] ?? 0) + (float) ($cart['voucher_discount'] ?? 0);
        $taxEstimate = round(max(0, $cart['total'] * 0.2 / 1.2), 2);

        $order = [
            'number' => 'YG'.random_int(100000, 999999),
            'confirmation' => strtoupper(substr(bin2hex(random_bytes(5)), 0, 10)),
            'placed_at' => now()->toIso8601String(),
            'email' => trim((string) ($input['email'] ?? '')) ?: 'cs@yougarden.com',
            'first_name' => $firstName,
            'last_name' => $lastName,
            'customer_name' => $customerName,
            'phone' => $phone,
            'shipping_method' => 'Standard delivery',
            'shipping_cost' => $cart['delivery'],
            'payment_method' => $paymentMethod,
            'payment_summary' => $paymentSummary,
            'shipping_address' => [
                'name' => $customerName,
                'line1' => $address1,
                'line2' => $address2,
                'city' => $city,
                'postcode' => $postcode,
                'region' => $region,
                'country' => $countryName,
            ],
            'items' => $cart['items'],
            'item_count' => $cart['item_count'],
            'subtotal' => $cart['subtotal'],
            'your_savings' => $cart['your_savings'],
            'club_member_savings' => $cart['club_member_savings'],
            'offer_code' => $cart['offer_code'],
            'offer_discount' => $cart['offer_discount'],
            'voucher_code' => $cart['voucher_code'],
            'voucher_discount' => $cart['voucher_discount'],
            'code_discount' => $codeDiscount,
            'delivery' => $cart['delivery'],
            'total' => $cart['total'],
            'tax_estimate' => $taxEstimate,
            'club_member' => $cart['club_member'],
            'club_in_cart' => $cart['club_in_cart'],
        ];

        session(['demo_last_order' => $order]);
        session([
            'demo_cart_items' => [],
            'demo_offer_code' => null,
            'demo_voucher_code' => null,
        ]);
        session()->save();

        return $order;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function lastOrder(): ?array
    {
        $order = session('demo_last_order');

        return is_array($order) ? $order : null;
    }
}
