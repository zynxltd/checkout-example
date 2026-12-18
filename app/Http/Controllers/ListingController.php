<?php

namespace App\Http\Controllers;

use App\Services\DemoArgosNav;
use App\Services\DemoCart;
use App\Support\CampaignLanding;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    /**
     * Category page — same layout as /new, /christmas and /sale (App\Support\CampaignLanding).
     */
    public function perennials(): View
    {
        DemoCart::seed();
        $yg = 'https://www.yougarden.com';

        return view('demo.listing', [
            'cart' => DemoCart::state(),
            'shop_menu' => DemoArgosNav::shopMenu($yg),
            'trending_links' => DemoArgosNav::trendingLinks($yg),
            'search_placeholder' => 'Search perennial plants',
            'landing' => CampaignLanding::perennials(),
        ]);
    }

    /**
     * Shop by price — /shop-by-price?max=5, 10 or 20: every product under that price, not only sale items.
     */
    public function shopByPrice(Request $request): View
    {
        DemoCart::seed();
        $yg = 'https://www.yougarden.com';
        $max = $request->integer('max');

        return view('demo.price', [
            'cart' => DemoCart::state(),
            'shop_menu' => DemoArgosNav::shopMenu($yg),
            'trending_links' => DemoArgosNav::trendingLinks($yg),
            'search_placeholder' => 'Search plants, trees or outdoor living',
            'landing' => CampaignLanding::shopByPrice(in_array($max, [5, 10, 20], true) ? $max : 20),
        ]);
    }

    public function gardenPlants(): View
    {
        DemoCart::seed();

        return view('demo.garden-plants', [
            'cart' => DemoCart::state(),
            'hub' => DemoCart::gardenPlantsHub(),
        ]);
    }
}
