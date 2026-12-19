<?php

namespace App\Http\Controllers;

use App\Cms\Documents;
use App\Cms\Listings;
use App\Cms\Search;
use App\Services\DemoCart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function perennials(): View
    {
        return DemoController::listing(Listings::landing('perennials'));
    }

    /** /shop-by-price?max=5, 10 or 20: every product under that price, not only sale items. */
    public function shopByPrice(Request $request): View
    {
        $max = $request->integer('max');

        return DemoController::listing(Listings::price(in_array($max, [5, 10, 20], true) ? $max : 20));
    }

    public function search(Request $request): View
    {
        return DemoController::listing(Listings::search(mb_substr(trim($request->string('q')->toString()), 0, 80)));
    }

    public function suggest(Request $request): JsonResponse
    {
        $q = mb_substr(trim($request->string('q')->toString()), 0, 80);

        return response()->json($q === '' ? Search::popular() : Search::suggest($q));
    }

    public function gardenPlants(): View
    {
        DemoCart::seed();
        $hub = Documents::data('hub');

        return view('demo.garden-plants', [
            'cart' => DemoCart::state(),
            'hub' => $hub + ['breadcrumb' => [['label' => 'Home', 'url' => route('demo.home'), 'icon' => 'home'], ['label' => $hub['title'], 'url' => null]]],
        ]);
    }
}
