<?php

namespace App\Http\Controllers;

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

        $lineup = [];
        foreach (TvLiveShow::lineup() as $i => $item) {
            $page = Products::find($item['sku']);
            if ($page && $page['status'] === 'live') {
                $lineup[] = $item + ['card' => Products::card($page, $i)];
            }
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
