<?php

namespace App\Http\Controllers;

use App\Services\DemoArgosNav;
use App\Services\DemoCart;
use App\Support\CampaignLanding;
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

    public function gardenPlants(): View
    {
        DemoCart::seed();

        return view('demo.garden-plants', [
            'cart' => DemoCart::state(),
            'hub' => DemoCart::gardenPlantsHub(),
        ]);
    }
}
