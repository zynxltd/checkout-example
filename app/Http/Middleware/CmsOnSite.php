<?php

namespace App\Http\Middleware;

use App\Cms\Cms;
use App\Cms\Documents;
use App\Http\Controllers\CmsAuth;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/** For CMS editors only: shows unsaved drafts inside the CMS preview, and an "Edit this page" button on the site. */
class CmsOnSite
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') || $request->is('cms', 'cms/*', 'admin', 'admin/*', 'media/*') || ! CmsAuth::allowed()) {
            return $next($request);
        }

        $preview = $request->query('cms_preview') !== null;
        if ($preview && is_array($draft = Cache::get(self::cacheKey()))) {
            Cms::make()->showDraft($draft['key'], $draft['data']);
        }

        $response = $next($request);
        if ($preview) {
            app()->forgetInstance(Cms::class); // the draft is for this page only
        }
        $html = $response->getContent();
        if ($response->getStatusCode() !== 200 || ! is_string($html) || ! str_contains($html, '</body>')) {
            return $response;
        }
        if ($preview) {
            $response->headers->set('Cache-Control', 'no-store');
        } elseif ($key = Documents::keyForRequest($request)) {
            $at = strrpos($html, '</body>');
            $response->setContent(substr($html, 0, $at).view('cms.edit-button', ['key' => $key])->render().substr($html, $at));
        }

        return $response;
    }

    /** One draft per visitor: the one on their screen. */
    public static function cacheKey(): string
    {
        return 'cms-draft:'.hash('sha256', session()->token());
    }
}
