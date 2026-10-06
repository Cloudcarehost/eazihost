<?php

namespace App\Support;

use Illuminate\Http\Request;

final class CanonicalUrl
{
    public static function forRequest(Request $request, ?string $preferred = null): string
    {
        $host = strtolower(rtrim($request->getHost(), '.'));
        $origin = SearchIndexing::allowed($request)
            ? 'https://www.cloudcarehost.com'
            : $request->getSchemeAndHttpHost();
        $path = $request->getPathInfo();

        if ($preferred) {
            $parts = parse_url($preferred);
            if (is_array($parts)) {
                $preferredHost = strtolower(rtrim($parts['host'] ?? '', '.'));
                $internal = $preferredHost === '' || $preferredHost === $host
                    || $preferredHost === 'localhost' || $preferredHost === '127.0.0.1'
                    || $preferredHost === 'cloudcarehost.com'
                    || str_ends_with($preferredHost, '.cloudcarehost.com');

                // Keep intentional external article canonicals intact.
                if (!$internal && in_array($parts['scheme'] ?? '', ['https', 'http'], true)) {
                    return $preferred;
                }
                if ($internal) {
                    $path = $parts['path'] ?? '/';
                }
            }
        }

        return $origin.'/'.ltrim($path, '/');
    }
}
