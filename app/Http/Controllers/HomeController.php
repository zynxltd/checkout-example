<?php

namespace App\Http\Controllers;

use App\Services\DemoAccount;
use App\Services\DemoCart;
use App\Support\HomeV2;
use Illuminate\View\View;

/** New homepage (v2), previewed at /home-new. The default homepage at / is the classic one (DemoController::homeArgos). */
class HomeController extends Controller
{
    public function show(): View
    {
        DemoCart::seed();
        session(['demo_drawer_enabled' => true]);

        return view('demo.home-v2', [
            'cart' => DemoCart::state(),
            'club_member' => DemoAccount::isClubMember(),
            'hero' => HomeV2::hero(),
            'categories' => HomeV2::categories(),
            'top_picks' => HomeV2::topPicks(),
            'sale' => HomeV2::sale(),
            'next_show' => HomeV2::nextShow(),
        ]);
    }
}
