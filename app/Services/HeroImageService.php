<?php

namespace App\Services;

use App\Support\CanonicalUrl;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;

final class HeroImageService
{
    public function resolve(string $html, Request $request, ?string $fallback = null): string
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new DOMXPath($document);
        $hero = $xpath->query('//*[@id="hero" and self::img]')->item(0)
            ?? $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " article-hero ")]')->item(0)
            ?? $xpath->query('//section')->item(0);
        $source = '';
        if ($hero) {
            $image = $hero->nodeName === 'img' ? $hero : $xpath->query('.//img[@src]', $hero)->item(0);
            $source = $image?->getAttribute('src') ?? '';
            if (!$source) {
                foreach ($xpath->query('. | .//*[@style]', $hero) as $node) {
                    if (preg_match('~background-image\s*:\s*url\([\'"]?([^\'"\)]+)~i', $node->getAttribute('style'), $match)) {
                        $source = trim($match[1]);
                        break;
                    }
                }
            }
        }
        $source = $source ?: ($fallback ?: '/images/cloudcarehost-logo.jpeg');
        $origin = rtrim(CanonicalUrl::forRequest($request, '/'), '/');
        if (str_starts_with($source, '//')) {
            return 'https:'.$source;
        }
        if (preg_match('~^https?://~i', $source)) {
            $host = strtolower(parse_url($source, PHP_URL_HOST) ?? '');
            if ($host === strtolower($request->getHost()) || $host === 'cloudcarehost.com' || str_ends_with($host, '.cloudcarehost.com')) {
                return $origin.(parse_url($source, PHP_URL_PATH) ?: '/');
            }
            return $source;
        }
        return $origin.'/'.ltrim($source, '/');
    }
}
