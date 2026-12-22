<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->encryptCookies(except: [\App\Http\Controllers\WishlistController::COOKIE, \App\Support\PhotoMenu::COOKIE]); // written by js/yg-wishlist.js and the header

        $middleware->web(append: [\App\Http\Middleware\CmsOnSite::class, \App\Http\Middleware\KeepLinksInPrototype::class]);

        $middleware->alias([
            'cms' => \App\Http\Middleware\RequireCmsAuth::class,
            'demo.preview' => \App\Http\Middleware\RequirePreviewAuth::class,
            'demo.drawer-variant' => \App\Http\Middleware\ApplyDemoDrawerVariant::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || ($request->is('cms/*') && $request->expectsJson()),
        );
    })->create();
