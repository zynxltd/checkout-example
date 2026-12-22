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
            'opening' => 'Join the thousands of happy YouGarden Discount Club Members… Start saving today & for the lifetime of your membership!',
            'intro' => '<p>Become a <strong>YouGarden club member</strong> today and gain access to <strong>15% off</strong> every order you make, now and for the lifetime of your membership! Plus, never miss a deal with our ever-popular <strong>Auto Renewal Yearly Subscription</strong> service!</p>',
            'auto_title' => 'Auto Renewal Yearly Subscription',
            'auto_text' => '12-month club membership. Renewed automatically to ensure you get continued access to leading offers & savings. Plus, the membership price you pay will never go up!',
            'manual_title' => 'One Year Membership',
            'manual_text' => '12-month club membership. Renew your membership manually each year to continue getting great garden benefits.',
            'benefits_title' => 'Club Benefits & Features',
            'benefits_intro' => '<p>YouGarden’s leading gardener loyalty scheme just got better with <strong>bigger discounts</strong> all year round, <strong>more vouchers</strong> to spend and <strong>fantastic content &amp; advice</strong>, helping you get the most out of your garden!</p>',
            'benefits' => [
                ['title' => '15% off all Plants & Accessories', 'image' => '/images/club/benefit-plants.png', 'text' => '<p>We’ve upped the always on discount rate for club members, so we’ll automatically take an <strong>additional 15% off</strong> every plant and accessory order you make, whilst logged into your account, to ensure you always get the <strong>very lowest prices</strong> - for the entire lifetime of your membership!</p>'],
                ['title' => '7.5% off Outdoor Living & Machinery', 'image' => '/images/club/benefit-machinery.png', 'text' => '<p>Not only will you get 15% off every plant and accessory order, you’ll also get 7.5% off every garden machinery order you make, helping you save on <strong>EVERY single product</strong> you buy from YouGarden.com!</p>'],
                ['title' => '£20 in Product Vouchers + 2 x Free P&P Vouchers Worth £6.99 each', 'image' => '/images/club/benefit-vouchers.png', 'text' => '<p>We’ll send you a <strong>Club Pack</strong> which contains details of everything you need to know - including <strong>4 x £5.00 vouchers + 2 x Free P&amp;P Vouchers (worth £6.99 each)</strong> to spend at YouGarden.com on anything you like, across the season.<br><strong>That’s an amazing £33.98 of value!</strong></p>'],
                ['title' => 'Exclusive Offers and Expert Gardening Knowledge', 'image' => '/images/club/benefit-offers.png', 'text' => '<p>You’ll be given <strong>priority access</strong> to brand-new exclusive products at our <strong>very best prices</strong>. We’ll send you insider knowledge and gardening inspiration from our expert team to your inbox each month. Plus, you’ll have access to 7 days a week contact for help &amp; advice!*</p>'],
            ],
            'note' => '<p>*Please note - If you wish to receive all of the additional content from the Club and be kept up to date with the latest news, offers and more, please <a href="/account/login">login</a> to your account and make sure you review your Communications preferences to receive this information as part of your membership</p>',
        ];
    }

    /** @param array<string, array<string, mixed>> $seo @return array<string, array<string, mixed>> */
    public static function fields(array $seo): array
    {
        return $seo + [
            'title' => S::field('text', 'Heading', ['required' => true]), 'eyebrow' => S::field('text', 'Large heading', ['help' => 'Leave empty to use the name above.']), 'opening' => S::field('area', 'Line under the heading'), 'intro' => S::field('html', 'Text under the video'),
            'auto_title' => S::field('text', 'Yearly subscription: name', ['required' => true]), 'auto_text' => S::field('area', 'Yearly subscription: text'),
            'manual_title' => S::field('text', 'One year: name', ['required' => true]), 'manual_text' => S::field('area', 'One year: text'),
            'benefits_title' => S::field('text', 'Benefits: heading'), 'benefits_intro' => S::field('html', 'Benefits: introduction'), 'note' => S::field('html', 'Benefits: small print'),
            'benefits' => S::list('Benefits', 'Benefit', ['title' => S::field('text', 'Title', ['required' => true]), 'image' => S::field('image', 'Icon', ['required' => true]), 'text' => S::field('html', 'Text')], ['title' => 'title']),
        ];
    }
}
