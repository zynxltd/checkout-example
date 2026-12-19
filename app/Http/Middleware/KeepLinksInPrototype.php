<?php

namespace App\Http\Middleware;

use App\Support\PrototypeLinks;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Product and category links to yougarden.com open the prototype's own pages instead. */
class KeepLinksInPrototype
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $content = $response->getContent();

        if (is_string($content) && str_contains($content, 'yougarden.com')) {
            $response->setContent(PrototypeLinks::rewrite($content));
        }

        return $response;
    }
}
