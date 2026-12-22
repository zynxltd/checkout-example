<?php

namespace App\Http\Middleware;

use App\Support\PrototypeLinks;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Links to yougarden.com, or anywhere else, open this site's own pages instead. */
class KeepLinksInPrototype
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $content = $response->getContent();

        if (is_string($content) && ! $request->is('cms', 'cms/*', 'admin', 'admin/*') && (str_contains($content, 'yougarden.com') || str_contains($content, '<a '))) {
            $response->setContent(PrototypeLinks::rewrite($content));
        }

        return $response;
    }
}
