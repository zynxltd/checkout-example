<?php

namespace App\Cms;

use App\Support\FeefoScore;

/** Information pages and blog posts, one document each: "page/{slug}". */
class Pages
{
    /** Pages with their own address and styling: slug => route */
    public const FIXED = ['about-us' => 'demo.about-us', 'standard-delivery' => 'demo.standard-delivery', 'lifetime-guarantee' => 'demo.lifetime-guarantee'];

    public const BLANK = ['slug' => '', 'type' => 'page', 'status' => 'live', 'title' => '', 'intro' => '', 'image' => '', 'date' => '', 'body' => '', 'seo_title' => '', 'seo_description' => ''];

    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        return Cms::make()->remember('pages', static function (): array {
            $all = self::defaults();
            foreach (Cms::make()->ids('page') as $slug) {
                if ($saved = Cms::make()->get('page/'.$slug)) {
                    $all[$slug] = ['slug' => $slug] + $saved + self::BLANK;
                }
            }

            return $all;
        });
    }

    /** @return array<string, mixed>|null */
    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /** @return array<string, mixed>|null */
    public static function default(string $slug): ?array
    {
        return self::defaults()[$slug] ?? null;
    }

    /** @param array<string, mixed> $p */
    public static function url(array $p): string
    {
        return match (true) {
            isset(self::FIXED[$p['slug']]) => route(self::FIXED[$p['slug']], [], false),
            $p['type'] === 'blog' => route('demo.blog.post', $p['slug'], false),
            default => route('demo.page', $p['slug'], false),
        };
    }

    /** Live posts, newest first. @return list<array<string, mixed>> */
    public static function posts(): array
    {
        $posts = array_values(array_filter(self::all(), static fn (array $p): bool => $p['type'] === 'blog' && $p['status'] === 'live'));
        usort($posts, static fn (array $a, array $b): int => $b['date'] <=> $a['date']);

        return $posts;
    }

    /** @return array<string, array<string, mixed>> */
    private static function defaults(): array
    {
        return Cms::make()->remember('pages:defaults', static function (): array {
            $all = [];
            $add = static function (string $slug, string $title, string $body, string $intro = '', array $more = []) use (&$all): void {
                $all[$slug] = ['slug' => $slug, 'title' => $title, 'body' => $body, 'intro' => $intro] + $more + self::BLANK;
            };
            foreach (['about-us' => ['About us', 'About Us — YouGarden'], 'standard-delivery' => ['Standard delivery', ''], 'lifetime-guarantee' => ['Our Lifetime Guarantee', '']] as $slug => [$title, $seo]) {
                $data = $slug === 'about-us' ? ['collections' => self::collections()] : [];
                $html = view('cms.defaults.'.$slug, $data)->render();
                $add($slug, $title, str_replace(rtrim(url('/'), '/').'/', '/', $html), '', ['seo_title' => $seo]);
            }

            $contact = '<p>Email <a href="mailto:cs@yougarden.com">cs@yougarden.com</a> or call <a href="tel:08446569569">0844 6 569 569</a>. If it is about an order, please have your order number ready.</p>';
            $approved = '<p><strong>To do:</strong> paste the approved wording from the live site here, in the CMS under Information and blog.</p>';
            $add('customer-services', 'Customer services', '<h2>Your order</h2><ul><li><a href="/account/orders">Track an order</a></li><li><a href="/standard-delivery">Delivery information</a></li><li><a href="/lifetime-guarantee">Our double guarantee</a></li></ul><h2>Get in touch</h2>'.$contact, 'Help with orders, delivery and looking after your plants.');
            $add('contact-us', 'Contact us', $contact.'<h2>By post</h2><p>YouGarden, Eventus House, Sunderland Road, Market Deeping, Peterborough, PE6 8FD.</p>', 'We are happy to help with your order or your garden.');
            $add('catalogue-request', 'Request a catalogue', '<p>Our catalogue is free and full of seasonal plants, bulbs and offers.</p><p>To have one posted to you, email your name and address to <a href="mailto:cs@yougarden.com">cs@yougarden.com</a> or call <a href="tel:08446569569">0844 6 569 569</a>.</p>', 'Browse the range at home, then order online, by phone or by post.', ['image' => '/images/home-preview/mobile-shop/catalogue-christmas-winter.jpg']);
            $add('fast-order', 'Fast order', '<p>The code is next to each product in the catalogue and on the product page.</p>', 'Ordering from the catalogue? Type in the product codes and they go straight into your basket.');
            $add('join-the-team', 'Join the team', '<p>We are a busy team based at our nursery in Lincolnshire and our office in Market Deeping.</p><p>To ask about current vacancies, email <a href="mailto:cs@yougarden.com">cs@yougarden.com</a>.</p>', 'Love gardening? Come and grow with us.');
            $add('wholesale-enquiries', 'Wholesale enquiries', '<p>Tell us what you need, how many and when, and we will come back to you.</p>'.$contact, 'Buying plants for a business or in large numbers?');
            $add('affiliate-programme', 'Affiliate programme', '<p>If you run a gardening website, blog or newsletter, you can earn commission by recommending YouGarden.</p>'.$contact, 'Share plants you love and earn on every sale.');
            $add('egift-vouchers', 'eGift vouchers', '<p>An eGift voucher lets them choose their own plants, at the right time of year for their garden.</p><p>Got one to spend? Enter the code under Voucher in your <a href="/basket">basket</a>.</p>'.$contact, 'The easy present for anyone with a garden, balcony or windowsill.');
            $add('discount-codes', 'Discount codes', '<h2>How to use a code</h2><ul><li>Offer codes come with our emails and catalogues. Enter one in your <a href="/basket">basket</a>.</li><li>You can use one offer code per order.</li><li>Gift vouchers are separate: enter those in the Voucher box.</li></ul><h2>Save on every order</h2><p><a href="/discount-club">Join the Club</a> for 15% off plants and accessories all year.</p>', 'Where to find our offer codes and how to use them.');
            $add('yougarden-reviews', 'YouGarden reviews', '<p><strong>Rated '.FeefoScore::RATING.' out of 5</strong> from '.number_format(FeefoScore::REVIEWS).' service reviews, collected independently by Feefo.</p>'.implode('', array_map(static fn (array $q): string => '<blockquote><p>'.e($q['text']).'</p><p>'.$q['stars'].' stars, '.$q['date'].'</p></blockquote>', FeefoScore::QUOTES)), 'What customers say about ordering from us.');
            $add('videos', 'Videos', '<p>Join our hosts live from the Potting Shed every Thursday from 2pm and Sunday from 11am, with growing advice and show-only offers.</p><p><a href="/tv-live">Watch YouGarden TV</a></p>', 'Planting advice and new arrivals, on film.');
            $add('follow-us', 'Follow us', '<p>Find us by searching for these names in each app:</p><ul><li id="youtube">YouTube: YouGarden</li><li id="facebook">Facebook: YouGardenUK</li><li id="instagram">Instagram: yougardenuk</li><li id="pinterest">Pinterest: yougardenltd</li></ul>', 'Growing tips, new plants and what is happening at the nursery.');
            $add('jobs-to-do-this-month', 'Jobs to do this month', '<h2>In the garden</h2><ul><li>Plant bare root roses, hedging and fruit trees while they are dormant, as long as the ground is not frozen.</li><li>Finish planting tulips.</li><li>Prune apple and pear trees. Leave plums and cherries until summer.</li><li>Raise pots on feet so they drain, and wrap them if a hard frost is due.</li></ul><h2>Indoors</h2><ul><li>Water houseplants less often, and keep them away from radiators and cold draughts.</li><li>Keep cyclamen and Christmas cactus somewhere bright and cool.</li></ul>', 'A short list for December and January.');
            $add('plant-care-instructions', 'Plant care instructions', '<h2>When your plants arrive</h2><p>Unpack them straight away, stand them somewhere light and sheltered, and water if the compost feels dry.</p><h2>Planting out</h2><ul><li>Dig a hole twice as wide as the pot and just as deep.</li><li>Set the plant level with the soil around it, firm gently and water well.</li><li>Water regularly through the first summer, even plants that like dry soil.</li></ul><h2>Bare roots</h2><p>Soak the roots in a bucket of water for an hour or two, then plant the same day if you can. If the ground is frozen, keep the roots covered in damp compost until it thaws.</p>', 'Simple steps to get new plants off to a good start.');
            foreach (['terms-and-conditions' => 'Terms & conditions', 'privacy-policy' => 'Privacy policy', 'cookie-policy' => 'Cookie policy', 'modern-slavery-policy' => 'Modern slavery policy'] as $slug => $title) {
                $add($slug, $title, $approved);
            }

            $post = static fn (string $image, string $date): array => ['type' => 'blog', 'image' => '/images/home-preview/mobile-shop/'.$image, 'date' => $date];
            $add('gardening-jobs-for-december', 'Gardening jobs for December', '<p>December is quieter, but a few dry hours outside now will pay off in spring.</p><h2>Plant while it is dormant</h2><p>Bare root roses, hedging and fruit trees settle in well over winter. Plant them on any day the ground is not frozen or waterlogged.</p><h2>Protect what is tender</h2><p>Move citrus and other tender plants somewhere frost free and bright. Wrap pots that have to stay outside, and raise them so water drains away.</p><h2>Tidy, but not too much</h2><p>Clear leaves from lawns and ponds. Leave some seed heads and a corner of leaves for birds and insects.</p>', 'What to plant, protect and tidy this month.', $post('jobs-december.jpg', '2026-12-01'));
            $add('plant-of-the-month-december', 'Plant of the month: standard holly tree', '<p>Holly is evergreen and hardy, and a trained standard looks smart all year, not only at Christmas.</p><h2>Where to put it</h2><p>Either side of a front door in sun or part shade. In pots, use a heavy container so it does not blow over.</p><h2>Looking after it</h2><p>Water when the top of the compost feels dry, feed in spring, and trim the head lightly in late summer to keep it round.</p><p><a href="/products/511603">See our pair of holly trees</a></p>', 'A smart evergreen for either side of the front door.', $post('plant-of-the-month-december.jpg', '2026-12-01'));
            $add('plant-care-guides', 'Getting new plants off to a good start', '<p>Most problems with new plants come down to water: too little in summer, too much in winter.</p><p>Read our <a href="/pages/plant-care-instructions">plant care instructions</a> for what to do on the day your plants arrive, or use the <a href="/plant-finder">Plant Finder</a> to choose plants that suit your garden.</p>', 'Simple advice to help your plants thrive.', $post('plant-care.jpg', '2026-11-15'));

            return $all;
        });
    }

    /** @return list<array{title: string, url: string, image: string}> */
    private static function collections(): array
    {
        $rows = [
            ['Garden Plants', 'garden-plants', '401842.jpg'], ['Perennial Plants & Flowers', 'garden-plants/perennial-plants-and-flowers', '402156.jpg'],
            ['Roses', 'garden-plants/roses', '403891.jpg'], ['Climbing Plants', 'garden-plants/climbing-plants', '404220.jpg'],
            ['Garden Trees', 'trees-and-shrubs/garden-trees', '510317.png'], ['Houseplants', 'houseplants', '402156.jpg'],
            ['Garden Bulbs', 'garden-plants/garden-bulbs', '403891.jpg'], ['Fruits and Veg', 'grow-your-own-fruit-and-veg', '401842.jpg'],
        ];

        return array_map(static fn (array $r): array => ['title' => $r[0], 'url' => Categories::url($r[1]), 'image' => 'images/products/'.$r[2]], $rows);
    }
}
