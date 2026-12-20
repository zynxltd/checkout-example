<?php

namespace App\Cms;

use App\Cms\Schema as S;

/** The Join the Club page document ("club"). Prices come from DemoCart, as the basket charges them. */
class Club
{
    /** @return array<string, mixed> */
    public static function defaults(): array
    {
        return [
            'page_title' => 'YG Discount Club Annual Membership — YouGarden', 'seo_description' => 'Join the YouGarden Discount Club for 15% off plants and accessories on every order.',
            'title' => 'YG Discount Club Annual Membership',
            'eyebrow' => 'Now With More Exclusive Benefits!',
            'offer_heading' => 'Save 15% on plants and accessories',
            'offer_summary' => 'Plus 7.5% off outdoor living and machinery, £20 in product vouchers and two free delivery vouchers.',
            'intro' => '<p>Join the thousands of happy YouGarden Discount Club Members&hellip; Start saving today &amp; for the lifetime of your membership!</p><p>Become a YouGarden club member today and gain access to <strong>15% off</strong> every order you make, now and for the lifetime of your membership! Plus, never miss a deal with our ever-popular Auto Renewal Yearly Subscription service!</p>',
            'auto_title' => 'Auto Renewal Yearly Subscription',
            'auto_text' => '12-month club membership. Renewed automatically to ensure you get continued access to leading offers & savings. Plus, the membership price you pay will never go up!',
            'manual_title' => 'One Year Membership',
            'manual_text' => '12-month club membership. Renew your membership manually each year to continue getting great garden benefits.',
            'benefits_title' => 'Club Benefits & Features',
            'benefits_intro' => 'YouGarden’s leading gardener loyalty scheme just got better with bigger discounts all year round, more vouchers to spend and fantastic content & advice, helping you get the most out of your garden!',
            'benefits' => [
                ['title' => '15% off all Plants & Accessories', 'image' => '/images/club/benefit-plants.png', 'text' => '<p>We&rsquo;ve upped the always on discount rate for club members, so we&rsquo;ll automatically take an additional <strong>15% off</strong> every plant and accessory order you make, whilst logged into your account, to ensure you always get the very lowest prices — for the entire lifetime of your membership!</p>'],
                ['title' => '7.5% off Outdoor Living & Machinery', 'image' => '/images/club/benefit-machinery.png', 'text' => '<p>You&rsquo;ll also get <strong>7.5% off</strong> every garden machinery order you make, helping you save on <strong>EVERY</strong> single product you buy from YouGarden.com!</p>'],
                ['title' => '£20 in Product Vouchers + 2 x Free P&P Vouchers Worth £6.99 each', 'image' => '/images/club/benefit-vouchers.png', 'text' => '<p>We&rsquo;ll send you a Club Pack which contains details of everything you need to know — including <strong>4 x £5.00 vouchers</strong> + <strong>2 x Free P&amp;P Vouchers</strong> (worth £6.99 each) to spend at YouGarden.com on anything you like, across the season. That&rsquo;s an amazing <strong>£33.98 of value!</strong></p>'],
                ['title' => 'Exclusive Offers and Expert Gardening Knowledge', 'image' => '/images/club/benefit-offers.png', 'text' => '<p>Priority access to brand-new exclusive products at our very best prices, plus insider knowledge and gardening inspiration by email.</p>'],
            ],
        ];
    }

    /** @param array<string, array<string, mixed>> $seo @return array<string, array<string, mixed>> */
    public static function fields(array $seo): array
    {
        return $seo + [
            'title' => S::field('text', 'Heading', ['required' => true]), 'eyebrow' => S::field('text', 'Line under the heading'), 'intro' => S::field('html', 'Introduction'),
            'offer_heading' => S::field('text', 'Savings headline', ['required' => true, 'help' => 'The calculator uses 15% off plants and accessories. Changing this text does not change the discount.']),
            'offer_summary' => S::field('area', 'Benefits summary'),
            'auto_title' => S::field('text', 'Yearly subscription: name', ['required' => true]), 'auto_text' => S::field('area', 'Yearly subscription: text'),
            'manual_title' => S::field('text', 'One year: name', ['required' => true]), 'manual_text' => S::field('area', 'One year: text'),
            'benefits_title' => S::field('text', 'Benefits: heading'), 'benefits_intro' => S::field('area', 'Benefits: introduction'),
            'benefits' => S::list('Benefits', 'Benefit', ['title' => S::field('text', 'Title', ['required' => true]), 'image' => S::field('image', 'Icon', ['required' => true]), 'text' => S::field('html', 'Text')], ['title' => 'title']),
        ];
    }
}
