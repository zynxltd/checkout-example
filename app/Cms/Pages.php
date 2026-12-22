<?php

namespace App\Cms;

use Illuminate\Support\Str;

/** Information pages and blog posts, one document each: "page/{slug}". */
class Pages
{
    /** Pages with their own address and styling: slug => route */
    public const FIXED = ['about-us' => 'demo.about-us', 'standard-delivery' => 'demo.standard-delivery', 'lifetime-guarantee' => 'demo.lifetime-guarantee'];

    public const BLANK = ['slug' => '', 'type' => 'page', 'status' => 'live', 'title' => '', 'intro' => '', 'image' => '', 'date' => '', 'topic' => '', 'body' => '', 'seo_title' => '', 'seo_description' => ''];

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
            $info = InfoContent::all();
            $pic = static fn (string $image): array => ['image' => '/images/home-preview/'.$image];
            foreach (['about-us' => ['About YouGarden', 'Our philosophy: gardening for everyone.', 'About YouGarden | Gardening for Everyone', 'live/hero-slide-garden-poster.jpg'], 'standard-delivery' => ['Standard delivery', 'Nursery fresh plants, tracked to your door.', 'Standard Delivery | YouGarden', 'live/hero-slide-baskets-poster.jpg'], 'lifetime-guarantee' => ['Our Lifetime Guarantee', 'Great quality plants, and a promise to match. Twice.', 'Our Lifetime Guarantee | YouGarden', 'mobile-shop/fruit-trees.jpg']] as $slug => [$title, $intro, $seo, $image]) {
                $add($slug, $title, trim(view('cms.defaults.'.$slug)->render()), $intro, ['seo_title' => $seo] + $pic($image));
            }

            $phones = '<ul class="cp-cards cp-cards--contact">'
                .'<li><h3>Customer service</h3><p><a class="cp-big" href="tel:03332100099">0333 210 0099</a></p><p>Monday to Saturday, 8am to 6pm. Have your order number or full billing address ready to help us find your order.</p></li>'
                .'<li><h3>Order by phone</h3><p><a class="cp-big" href="tel:08446569569">0844 6 569 569</a></p><p>Monday to Saturday 8am to 6pm, and Sunday 10am to 4pm in peak season. Calls cost up to 7p per minute plus your network access charge.</p></li>'
                .'<li><h3>Email</h3><p><a class="cp-big" href="mailto:cs@yougarden.com">cs@yougarden.com</a></p><p>We aim to respond within one working day, but this can increase to three working days during the peak season.</p></li>'
                .'</ul>';
            $add('customer-services', 'Customer services', '<h2>Talk to us</h2>'.$phones, 'Find an answer straight away, or get in touch with the team.', $pic('live/79-4.jpg'));
            $add('contact-us', 'Contact us', $phones, 'We’re always happy to help with an order, a delivery or a question before you buy.', $pic('live/79-1.jpg'));
            $add('catalogue-request', 'Request a catalogue', '<h2>What’s inside</h2><ul><li>Seasonal plant and bulb collections</li><li>Gardening essentials</li><li>Exclusive offers</li></ul><p>If you’ve recently ordered from us, you may receive a catalogue automatically with your delivery.</p>', 'Our latest catalogue, posted to you free of charge.', $pic('mobile-shop/bulb-clearance-wide.jpg'));
            $add('fast-order', 'Fast order', '<p>Please note any special prices will be applied at checkout with your offer code.</p>', 'Shopping in a hurry, or ordering straight from the printed catalogue? Simply enter the item numbers.', $pic('live/81-3.jpg'));
            $add('join-the-team', 'Join the team', '<p>Thank you for your interest in working with us. <strong>Unfortunately, we currently do not have any vacancies</strong> but do please check back again soon.</p><p><a class="cp-video" href="#vimeo-353337624">Watch: see how the nursery works</a></p><p>We firmly believe that gardening really is for everyone however big or small your plot. As a team of keen gardeners ourselves, with over 100 years’ horticultural experience between us, we are totally committed to making sure you receive great quality products, supported by the service you deserve, delivered ‘nursery fresh’ in a timely way and all at great value for money!</p>', 'Keen gardeners, growing together.', $pic('live/hero-slide-hanging-poster.jpg'));
            $add('wholesale-enquiries', 'YouGarden Wholesale', '<p>We here at YouGarden have you covered, we offer competitive pricing on larger orders to meet the needs of your business. Whether you’re working on a large-scale project or need to restock your inventory, we have what you need.</p><h2>Tell us what you need</h2><p>Email <a href="mailto:wholesale@yougarden.com">wholesale@yougarden.com</a> with:</p><ol class="cp-steps cp-steps--short"><li><h3>The products you’re interested in</h3></li><li><h3>The quantity required</h3></li><li><h3>When you would like them delivered</h3></li><li><h3>Your contact and business details</h3></li></ol><p>We do not offer trade accounts or credit terms: all orders must be paid in full before dispatch.</p><p><a class="cp-video" href="#vimeo-353337624">Watch: see how the nursery works</a></p>', 'Are you a landscaper, member of a local council, or other professional looking for bulk quantities of plants and products?', $pic('live/hero-slide-tulips-poster.jpg'));
            $add('affiliate-programme', 'Affiliate programme', '<ul class="cp-facts"><li><strong>Free to join</strong> and managed through Affiliate Window</li><li><strong>Unlimited commission</strong> on referred sales to our website</li><li><strong>Merchant 5686</strong> is our number on Affiliate Window</li></ul><p>Thank you for your interest in our affiliate programme. If you publish a website, blog or social media site and think your customers might be interested in the YouGarden product range, you could earn unlimited commission on referred sales to our website.</p><p>For full details and to apply, please look up YouGarden on Affiliate Window.</p><p>Kind regards,<br>Richard Llewellyn<br>Affiliate Relations Manager</p>', 'Share plants you love and earn on every sale.', $pic('live/81-1.jpg'));
            $add('egift-vouchers', 'eGift vouchers', '<h2>How it works</h2><ol class="cp-steps"><li><h3>Choose an amount</h3><p>From £5 to £100.</p></li><li><h3>We email it to you</h3><p>We will e-mail you a unique voucher code so you can forward it on to the recipient yourself, or print it.</p></li><li><h3>They choose their plants</h3><p>Vouchers are redeemable against all products available on YouGarden.com, and valid for a full 12 months from purchase.</p></li></ol><h2>Good to know</h2><ul><li>Only one voucher can be redeemed per order.</li><li>If you don’t use the full value in one go, the remaining balance stays on the code for future use, within the 12 months.</li><li>Gift vouchers cannot be exchanged for cash.</li><li>Expired vouchers cannot be reissued or extended.</li></ul>', 'Struggling for the perfect gift? An ideal present for any garden lover.', $pic('mobile-shop/rose-best-ever.jpg'));
            $add('discount-codes', 'YouGarden discount codes', '<p class="cp-code"><strong>12% off</strong> your order <a class="cp-code__copy" href="#copy-YGSW12">YGSW12</a></p><p class="cp-note">Offer Codes are independent to any other promotion and limited to one per household per order. Promotional offers apply across all products (unless stated otherwise at the bottom of their description) except the following categories - Outdoor Living, Instant Hedging, Compost, Christmas, Gifts and Charity Roses. YouGarden reserves the right to cancel or invalidate all offer codes, offers &amp; vouchers.</p>'.$info['pages']['discount-codes']['body'], 'Official codes and offers, verified and regularly updated.', $pic('live/80-3.jpg') + ['seo_title' => $info['pages']['discount-codes']['seo_title'], 'seo_description' => $info['pages']['discount-codes']['seo_description']]);
            $add('yougarden-reviews', 'YouGarden reviews', '<p>Caring for and delivering millions of live plants has its challenges and one we look to improve every day. Receiving trusted independent reviews is so important at YouGarden, it’s why we partnered with Feefo to ensure we receive customer feedback to help us improve and continue to offer a great service and quality products.</p>', 'What customers say about ordering from us.', $pic('live/80-1.jpg'));
            $add('videos', 'Videos', '', 'Useful ‘How To’ guides with all of our top tips, as well as planting and care advice.', $pic('mobile-shop/yougarden-tv.jpg'));
            $add('follow-us', 'Follow us', '', 'Growing tips, new plants and what is happening at the nursery.', $pic('live/80-2.jpg'));
            $add('jobs-to-do-this-month', 'Jobs to do this month', '', '', $pic('mobile-shop/tip-jobs-december.jpg'));
            $add('plant-care-instructions', 'Plant care instructions', '', 'Guides from our gardeners to planting, pruning and looking after your plants.', $pic('mobile-shop/plant-care.jpg'));
            foreach (['terms-and-conditions' => 'Terms & conditions', 'privacy-policy' => 'Privacy policy', 'cookie-policy' => 'Cookie policy', 'modern-slavery-policy' => 'Modern slavery policy'] as $slug => $title) {
                $add($slug, $title, $info['pages'][$slug]['body'], '', ['seo_description' => $info['pages'][$slug]['seo_description']]);
            }
            foreach ($info['posts'] as $slug => $post) {
                $all[$slug] = ['slug' => $slug, 'type' => 'blog'] + $post + self::BLANK;
            }

            return $all;
        });
    }

    /** The month's post from the blog, for "Jobs to do this month". @return array<string, mixed>|null */
    public static function monthlyJobs(int $month): ?array
    {
        $post = self::find('gardening-jobs-for-'.strtolower(date('F', mktime(0, 0, 0, $month, 1))));

        return $post && $post['status'] === 'live' ? $post : null;
    }

    /** The footer column a page belongs to: its heading and the other links in it. @return array{title: string, links: list<array{label: string, url: string}>}|null */
    public static function group(string $url): ?array
    {
        foreach (Documents::data('footer')['columns'] as $column) {
            foreach ($column['links'] as $link) {
                if (Links::internal($link['url']) === $url) {
                    return $column;
                }
            }
        }

        return null;
    }

    /** Gives each h2 an id, for "On this page". @return array{0: string, 1: array<string, string>} the body, and id => heading */
    public static function contents(string $body): array
    {
        $list = [];
        $body = (string) preg_replace_callback('~<h2>(.*?)</h2>~s', static function (array $m) use (&$list): string {
            $words = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES), " :\n");
            $id = 'part-'.(Str::slug($words) ?: count($list));
            $list[$id] = $words;

            return '<h2 id="'.$id.'">'.$m[1].'</h2>';
        }, $body);

        return [$body, count($list) >= 4 && strlen($body) > 6000 ? $list : []];
    }
}
