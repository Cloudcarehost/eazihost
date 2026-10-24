<?php

namespace App\Http\Middleware;

use App\Support\SearchIndexing;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SearchEngineIndexing
{
    public function handle(Request $request, Closure $next): Response
    {
        $indexable = SearchIndexing::allowed($request);

        if ($request->is('robots.txt')) {
            // Crawlers must be able to fetch pages to read their noindex rule.
            // Disallow alone can leave a staging URL indexed without content.
            $body = "User-agent: *\nAllow: /\n";
            if ($indexable) {
                $body .= "Sitemap: https://www.cloudcarehost.com/sitemap.xml\n";
            }
            $response = response($body, 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'no-store',
            ]);
        } elseif (!$indexable && !app()->environment('local') && $request->is('sitemap.xml', '*/sitemap.xml')) {
            $response = response('', 404, ['Cache-Control' => 'no-store']);
        } else {
            $response = $next($request);
        }

        if (!$indexable) {
            // Covers HTML, redirects, API responses and application-served files.
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        // Preserve any existing page-specific restrictions on production.
        return $response;
    }
}
