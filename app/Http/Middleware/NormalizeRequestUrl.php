<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class NormalizeRequestUrl
{
    /**
     * Handle an incoming request.
     *
     * Ensures URLs are clean, never expose /public, and normalize trailing slashes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Force the root URL to the request origin without /public.
        // This ensures route(), url(), asset(), and paginators never generate URLs with /public.
        // Honor HTTPS forwarded by loopback reverse proxies/tunnels (e.g. cloudflared/ssh tunnels).
        $scheme = $request->getScheme();
        $httpHost = $request->getHttpHost();
        $remoteAddr = (string) $request->server('REMOTE_ADDR');
        $isHttpsTunnelHost = str_ends_with($httpHost, '.lhr.life')
            || str_ends_with($httpHost, '.trycloudflare.com')
            || str_ends_with($httpHost, '.serveousercontent.com')
            || str_ends_with($httpHost, '.serveo.net')
            || str_ends_with($httpHost, '.ngrok-free.app');
        if (in_array($remoteAddr, ['127.0.0.1', '::1'], true)
            && (strtolower((string) $request->header('X-Forwarded-Proto')) === 'https' || $isHttpsTunnelHost)) {
            $scheme = 'https';
            URL::forceScheme('https');
        }
        $host = $scheme . '://' . $httpHost;
        URL::forceRootUrl($host);

        // Only redirect idempotent GET and HEAD requests.
        if (!in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $uri = $request->getRequestUri();
        $path = $request->getPathInfo();

        // 2. Strip /public or /public/ from requested URLs (e.g. /public/blog/ -> /blog)
        if (preg_match('#^/public(?:/.*|\?.*|$)?$#i', $uri)) {
            $cleanUri = preg_replace('#^/public(?:/|(?=\?|$))#i', '/', $uri);
            $cleanUri = '/' . ltrim($cleanUri, '/');

            $parts = explode('?', $cleanUri, 2);
            $cleanPath = rtrim($parts[0], '/');
            if ($cleanPath === '') {
                $cleanPath = '/';
            }
            $target = $cleanPath . (isset($parts[1]) && $parts[1] !== '' ? '?' . $parts[1] : '');

            return redirect($target, 301);
        }

        // 3. Normalize trailing slashes on all non-root paths (e.g. /blog/ -> /blog)
        if ($path !== '/' && str_ends_with($path, '/')) {
            $cleanPath = rtrim($path, '/');
            $queryString = $request->getQueryString();
            $target = $cleanPath . ($queryString ? '?' . $queryString : '');

            return redirect($target, 301);
        }

        return $next($request);
    }
}
