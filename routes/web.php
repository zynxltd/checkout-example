<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlantFinderController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\PreviewLoginController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\TvLiveController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CmsAuth;
use App\Http\Controllers\CmsController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [PreviewLoginController::class, 'show'])->name('demo.login');
Route::post('/login', [PreviewLoginController::class, 'login'])->name('demo.login.submit');
Route::post('/logout', [PreviewLoginController::class, 'logout'])->name('demo.logout');

Route::middleware(['demo.preview', 'demo.drawer-variant'])->group(function () {
    // Shopify-style home page, phone to desktop
    Route::get('/', [DemoController::class, 'homeShopify'])->name('demo.home');
    // Previous home page (phone and desktop), kept for comparison
    Route::get('/home-old', [DemoController::class, 'homeArgos'])->name('demo.home.old');
    Route::get('/home-mobile-old', fn () => redirect()->route('demo.home.old'))->name('demo.home.mobile-old');
    Route::get('/home-shopify', fn () => redirect()->route('demo.home'))->name('demo.home.shopify');
    Route::get('/home-new', [HomeController::class, 'show'])->name('demo.home.new');
    Route::get('/home-classic', fn () => redirect()->route('demo.home'))->name('demo.home.classic');
    Route::get('/home-argos-preview', fn () => redirect()->route('demo.home'))->name('demo.home-argos');
    Route::get('/sale', [DemoController::class, 'sale'])->name('demo.sale');
    Route::get('/new', [DemoController::class, 'arrivals'])->name('demo.new');
    Route::get('/christmas', [DemoController::class, 'christmas'])->name('demo.christmas');
    Route::get('/pdp', [DemoController::class, 'pdp'])->name('demo.pdp');
    Route::get('/item-p-820001/yg-discount-club-annual-membership', [DemoController::class, 'clubPdp'])->name('demo.club');
    Route::get('/discount-club', fn () => redirect()->route('demo.club'))->name('demo.club.short');
    Route::get('/cro/basket-club/{variant}', [DemoController::class, 'basketClubCro'])
        ->where('variant', 'v1|v2|v3')
        ->name('demo.cro.basket-club');
    Route::get('/about-us', [DemoController::class, 'aboutUs'])->name('demo.about-us');
    Route::get('/standard-delivery', [DemoController::class, 'standardDelivery'])->name('demo.standard-delivery');
    Route::get('/lifetime-guarantee', [DemoController::class, 'lifetimeGuarantee'])->name('demo.lifetime-guarantee');
    Route::get('/plant-finder', [PlantFinderController::class, 'index'])->name('demo.plant-finder');
    Route::get('/garden-plants', [ListingController::class, 'gardenPlants'])->name('demo.listing.garden-plants');
    Route::get('/shop-by-price', [ListingController::class, 'shopByPrice'])->name('demo.price');
    Route::get('/perennial-plants-and-flowers', [ListingController::class, 'perennials'])->name('demo.listing.perennials');
    Route::get('/tv-live', [TvLiveController::class, 'show'])->name('demo.tv-live');
    Route::get('/account/login', [AccountController::class, 'login'])->name('demo.account.login');
    Route::get('/account/demo-login/{type?}', [AccountController::class, 'demoLogin'])->name('demo.account.demo-login');
    Route::post('/account/login', [AccountController::class, 'loginSubmit'])->name('demo.account.login.submit');
    Route::get('/account/forgotten-password', [AccountController::class, 'forgottenPassword'])->name('demo.account.forgotten-password');
    Route::post('/account/forgotten-password', [AccountController::class, 'forgottenPasswordSubmit'])->name('demo.account.forgotten-password.submit');
    Route::get('/account/register', [AccountController::class, 'register'])->name('demo.account.register');
    Route::post('/account/register', [AccountController::class, 'registerSubmit'])->name('demo.account.register.submit');
    Route::post('/account/logout', [AccountController::class, 'logout'])->name('demo.account.logout');
    Route::get('/account', [AccountController::class, 'home'])->name('demo.account.home');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('demo.account.orders');
    Route::get('/account/orders/{orderId}', [AccountController::class, 'orderShow'])->name('demo.account.order');
    Route::get('/account/orders/{orderId}/track', [AccountController::class, 'orderTrack'])->name('demo.account.order.track');
    Route::get('/account/information', [AccountController::class, 'information'])->name('demo.account.information');
    Route::get('/account/information/edit', [AccountController::class, 'informationEdit'])->name('demo.account.information.edit');
    Route::post('/account/information', [AccountController::class, 'informationSubmit'])->name('demo.account.information.submit');
    Route::get('/account/delivery', [AccountController::class, 'delivery'])->name('demo.account.delivery');
    Route::get('/account/delivery/amend', [AccountController::class, 'deliveryAmend'])->name('demo.account.delivery.amend');
    Route::post('/account/delivery/amend', [AccountController::class, 'deliveryAmendSubmit'])->name('demo.account.delivery.amend.submit');
    Route::post('/account/delivery/delete', [AccountController::class, 'deliveryDelete'])->name('demo.account.delivery.delete');
    Route::get('/account/club-membership', [AccountController::class, 'club'])->name('demo.account.club');

    Route::get('/products/{sku}/{slug?}', [DemoController::class, 'product'])->where('sku', '[A-Za-z0-9-]+')->name('demo.product');
    Route::get('/shop/{path}', [DemoController::class, 'category'])->where('path', '[A-Za-z0-9/_-]+')->name('demo.category');
    Route::get('/search', [ListingController::class, 'search'])->name('demo.search');
    Route::get('/wishlist', [WishlistController::class, 'show'])->name('demo.wishlist');
    Route::get('/search/suggest', [ListingController::class, 'suggest'])->name('demo.search.suggest');
    Route::get('/pages/{slug}', [DemoController::class, 'page'])->where('slug', '[a-z0-9-]+')->name('demo.page');
    Route::get('/blog', [DemoController::class, 'blog'])->name('demo.blog');
    Route::get('/blog/{slug}', [DemoController::class, 'page'])->where('slug', '[a-z0-9-]+')->name('demo.blog.post');
    Route::post('/fast-order', [DemoController::class, 'fastOrder'])->name('demo.fast-order');

    Route::get('/basket', [DemoController::class, 'basket'])->name('demo.basket');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('demo.checkout');
    Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('demo.checkout.complete');
    Route::post('/checkout/voucher', [CheckoutController::class, 'applyVoucher'])->name('demo.checkout.voucher');
    Route::delete('/checkout/voucher', [CheckoutController::class, 'removeVoucher'])->name('demo.checkout.voucher.remove');
    Route::post('/checkout/stripe/intent', [StripeController::class, 'intent'])->name('demo.stripe.intent');
    Route::get('/checkout/stripe/return', [StripeController::class, 'return'])->name('demo.stripe.return');
    Route::get('/checkout/confirmation', [CheckoutController::class, 'confirmation'])->name('demo.checkout.confirmation');

    Route::prefix('cart')->group(function () {
        Route::get('fragment', [CartController::class, 'fragment']);
        Route::post('add', [CartController::class, 'add']);
        Route::post('qty', [CartController::class, 'updateQty']);
        Route::post('remove', [CartController::class, 'remove']);
        Route::post('code', [CartController::class, 'applyCode']);
        Route::delete('code', [CartController::class, 'removeCode']);
        Route::post('club', [CartController::class, 'addClub']);
        Route::post('toggle-drawer', [CartController::class, 'toggleDrawer']);
        Route::post('toggle-option', [CartController::class, 'toggleOption']);
    });
});

// Pictures uploaded in the CMS
Route::get('/media/{file}', [CmsController::class, 'media'])->where('file', '[A-Za-z0-9._-]+')->name('cms.media');

Route::prefix('cms')->name('cms.')->group(function () {
    Route::get('login', [CmsAuth::class, 'show'])->name('login');
    Route::post('login', [CmsAuth::class, 'login'])->middleware('throttle:10,1')->name('login.submit');

    Route::middleware('cms')->group(function () {
        Route::post('logout', [CmsAuth::class, 'logout'])->name('logout');
        Route::get('/', [CmsController::class, 'dashboard'])->name('home');
        Route::get('list/{type}', [CmsController::class, 'index'])->whereIn('type', ['products', 'pages', 'categories'])->name('list');
        Route::post('list/{type}', [CmsController::class, 'create'])->whereIn('type', ['products', 'pages', 'categories'])->name('create');
        Route::get('edit/{key}', [CmsController::class, 'edit'])->where('key', '.+')->name('edit');
        Route::put('edit/{key}', [CmsController::class, 'save'])->where('key', '.+')->name('save');
        Route::post('undo/{key}', [CmsController::class, 'undo'])->where('key', '.+')->name('undo');
        Route::delete('edit/{key}', [CmsController::class, 'reset'])->where('key', '.+')->name('reset');
        Route::get('pictures', [CmsController::class, 'pictures'])->name('pictures');
        Route::post('pictures', [CmsController::class, 'upload'])->name('upload');
        Route::delete('pictures/{file}', [CmsController::class, 'removePicture'])->where('file', '[A-Za-z0-9._-]+')->name('pictures.delete');
        Route::get('choices', [CmsController::class, 'choices'])->name('choices');
        Route::get('find', [CmsController::class, 'find'])->name('find');
        Route::get('import', [CmsController::class, 'import'])->name('import');
        Route::post('import/{sku}', [CmsController::class, 'importOne'])->where('sku', '[A-Za-z0-9]+')->name('import.one');
        Route::post('draft/{key}', [CmsController::class, 'draft'])->where('key', '.+')->name('draft');
        Route::post('quick/{sku}', [CmsController::class, 'quick'])->where('sku', '[A-Za-z0-9]+')->name('quick');
    });
});

Route::prefix('admin')->controller(\App\Http\Controllers\CommerceController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('login', 'login')->middleware('throttle:6,1');
    Route::post('logout', 'logout');
    Route::get('{space}/{page?}/{id?}', 'show')->whereIn('space',['demo','store']);
    Route::post('{space}/{action}', 'save')->whereIn('space',['demo','store']);
});
