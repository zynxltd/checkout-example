<?php

namespace App\Http\Controllers;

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

        return view('demo.tv-live', [
            'cart' => DemoCart::state(),
            'copy' => TvLiveShow::pageCopy(),
            'schedule' => $schedule,
            'upcoming' => TvLiveShow::upcoming(),
            'lineup' => TvLiveShow::lineup(),
            'categories' => TvLiveShow::filterCategories(),
            'youtubeEmbed' => TvLiveShow::youtubeEmbedSrc($schedule['is_live']),
            'youtubeChannelUrl' => TvLiveShow::YOUTUBE_CHANNEL_URL,
            'youtubePoster' => TvLiveShow::youtubePosterUrl(),
            'club_member' => $clubMember,
        ]);
    }
}
