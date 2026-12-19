<?php

namespace App\Http\Controllers;

use App\Cms\Products;
use App\Services\DemoCart;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Saved products. The list is a cookie of SKUs on the visitor's device, newest first, so it needs no account. */
class WishlistController extends Controller
{
    public const COOKIE = 'yg_wishlist';

    public function show(Request $request): View
    {
        DemoCart::seed();
        $saved = $request->cookie(self::COOKIE);
        $products = [];
        foreach (array_slice(array_unique(explode('.', is_string($saved) ? $saved : '')), 0, 100) as $sku) {
            $p = $sku === '' ? null : Products::find($sku);
            if ($p && $p['status'] === 'live') {
                $products[$p['sku']] = Products::card($p, count($products));
            }
        }

        return view('demo.wishlist', ['cart' => DemoCart::state(), 'products' => array_values($products)]);
    }
}
