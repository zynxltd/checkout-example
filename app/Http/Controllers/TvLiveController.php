<?php

namespace App\Http\Controllers;

use App\Cms\LiveContent;
use App\Cms\Products;
use App\Services\DemoAccount;
use App\Services\DemoCart;
use App\Services\TvLiveShow;
use Illuminate\View\View;

class TvLiveController extends Controller
{
    public function show(): View
    {
        DemoCart::seed();
        session(['demo_drawer_enabled' => true]);

        $schedule = TvLiveShow::schedule();
        $clubMember = DemoAccount::isClubMember();

        $catalogue = DemoCart::catalogue();
        $lineup = [];
        foreach (TvLiveShow::lineup() as $item) {
            $sku = $item['sku'];
            $page = Products::find($sku);
            if (! isset($catalogue[$sku]) || ($page && $page['status'] !== 'live')) {
                continue;
            }
            $pack = $page ? collect($page['variants'])->firstWhere('sku', $sku) : null;
            $item['available'] = ! $page || (Products::inStock($page) && empty($pack['out_of_stock']));
            $item['url'] = $page ? Products::url($page) : null;
            $item['rating'] = $page['rating'] ?? null;
            $item['reviews'] = $page['reviews'] ?? null;
            $item['badge'] = ['NEW' => 'New', 'FREEPP' => 'Free delivery', 'BESTSELLER' => 'Best seller'][pathinfo(LiveContent::all()[$sku]['badge'] ?? '', PATHINFO_FILENAME)] ?? null;
            $lineup[] = array_replace(['show_was' => $item['was_price']] + $item, array_intersect_key($catalogue[$sku], array_flip(['price', 'was_price', 'club_price', 'name', 'variant'])));
        }

        return view('demo.tv-live', [
            'cart' => DemoCart::state(),
            'copy' => \App\Cms\Documents::data('tv'),
            'schedule' => $schedule,
            'upcoming' => TvLiveShow::upcoming(),
            'lineup' => $lineup,
            'categories' => TvLiveShow::filterCategories(),
            'youtubeEmbed' => TvLiveShow::youtubeEmbedSrc($schedule['is_live']),
            'youtubePoster' => TvLiveShow::youtubePosterUrl(),
            'club_member' => $clubMember,
        ]);
    }
}
