<?php

namespace App\Http\Middleware;

use App\Http\Controllers\CmsAuth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireCmsAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (CmsAuth::signedIn() || CmsAuth::openLocally()) {
            $response = $next($request);
            $response->headers->set('X-Robots-Tag', 'noindex');
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

            return $response;
        }

        return $request->expectsJson()
            ? response()->json(['message' => 'You have been signed out. Sign in again in another tab, then press Save.'], 401)
            : redirect()->guest(route('cms.login'));
    }
}
