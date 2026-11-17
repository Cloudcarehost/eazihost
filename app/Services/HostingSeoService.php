<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;

final class HostingSeoService
{
    private const NAMES = [
        'shared-hosting' => 'Shared Hosting',
        'wordpress-hosting' => 'WordPress Hosting',
        'woocommerce-hosting' => 'WooCommerce Hosting',
        'vps-hosting' => 'VPS Hosting',
        'dedicated-server' => 'Dedicated Server Hosting',
        'nodejs-hosting' => 'Node.js Hosting',
        'reseller-hosting' => 'Reseller Hosting',
        'ssl' => 'SSL Certificates',
    ];

    public function pageUrl(Request $request, string $slug): string
    {
        $path = $slug === 'ssl' ? '/ssl-certificates' : '/'.rawurlencode($slug);

        return \App\Support\CanonicalUrl::forRequest($request, $path);
    }

    /** Prices are actual billing-period totals, not advertised monthly equivalents. */
    public function catalog(string $slug, array $pageData, string $pageUrl): ?array
    {
        if (!isset(self::NAMES[$slug])) {
            return null;
        }

        $origin = $this->origin($pageUrl);
        $items = [];
        foreach ($pageData['plans'] as $plan) {
            $offers = [];
            $code = $plan['currency']['code'] ?? null;
            if (!is_string($code) || !preg_match('/^[A-Z]{3}$/', $code)) {
                continue;
            }
            $checkout = $this->absoluteUrl($plan['product_url'] ?? '', $origin) ?? $pageUrl.'#plansData';
            foreach ($pageData['billing_cycles'] as $cycle) {
                $cycle = (array) $cycle;
                $price = $plan['prices'][$cycle['code']] ?? null;
                if (!is_numeric($price) || !is_finite((float) $price) || (float) $price < 0) {
                    continue;
                }
                $months = max(1, (int) $cycle['months']);
                $offers[] = [
                    '@type' => 'Offer',
                    '@id' => $pageUrl.'#offer-'.$plan['id'].'-'.$cycle['code'],
                    'name' => $plan['name'].' — '.$cycle['name'],
                    'url' => $checkout,
                    'price' => (float) $price,
                    'priceCurrency' => $code,
                    'description' => 'Total charge for a '.$months.'-month billing period.',
                    'priceSpecification' => [
                        '@type' => 'UnitPriceSpecification',
                        'price' => (float) $price,
                        'priceCurrency' => $code,
                        'billingDuration' => 'P'.$months.'M',
                    ],
                    'seller' => ['@id' => $origin.'/#organization'],
                    'itemOffered' => [
                        '@type' => 'Service',
                        '@id' => $pageUrl.'#plan-'.$plan['id'],
                        'name' => $plan['name'],
                        'serviceType' => self::NAMES[$slug],
                        'identifier' => (string) $plan['slug'],
                        'url' => $pageUrl.'#plansData',
                        'provider' => ['@id' => $origin.'/#organization'],
                    ],
                ];
            }
            if ($offers !== []) {
                $items[] = [
                    '@type' => 'OfferCatalog',
                    'name' => $plan['name'],
                    'itemListElement' => $offers,
                ];
            }
        }

        return [
            '@type' => 'OfferCatalog',
            '@id' => $pageUrl.'#plans',
            'name' => self::NAMES[$slug].' Plans',
            'itemListElement' => $items,
        ];
    }

    /** Build SEO from the exact rendered content so FAQ edits cannot drift. */
    public function render(string $html, string $slug, array $pageData, Request $request): string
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
        $title = $this->text($xpath->evaluate('string(//head/title)'));
        $description = $this->text($xpath->evaluate('string(//head/meta[@name="description"]/@content)'));
        $url = $this->pageUrl($request, $slug);
        $origin = $this->origin($url);
        $image = (new HeroImageService())->resolve($html, $request);
        $organization = ['@type' => 'Organization', 'name' => 'CloudCareHost'];

        // Replace old page scripts with one graph, preserving company details.
        foreach ($xpath->query('//script[@type="application/ld+json"]') as $script) {
            $old = json_decode($script->textContent, true);
            foreach (is_array($old) ? ($old['@graph'] ?? [$old]) : [] as $node) {
                if (($node['@type'] ?? null) === 'Organization') {
                    $organization = $node;
                    unset($organization['@context']);
                }
            }
        }
        $organization['@id'] = $origin.'/#organization';
        $organization['url'] = $origin.'/';
        $organization['logo'] = $origin.'/images/cloudcarehost-logo.jpeg';
        $graph = [
            $organization,
            [
                '@type' => 'WebSite', '@id' => $origin.'/#website',
                'url' => $origin.'/', 'name' => 'CloudCareHost',
                'inLanguage' => 'en-US',
                'publisher' => ['@id' => $organization['@id']],
            ],
            [
                '@type' => 'CollectionPage', '@id' => $url.'#webpage',
                'url' => $url, 'name' => $title, 'description' => $description,
                'inLanguage' => 'en-US',
                'isPartOf' => ['@id' => $origin.'/#website'],
                'breadcrumb' => ['@id' => $url.'#breadcrumb'],
                'mainEntity' => ['@id' => $url.'#service'],
                'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image],
            ],
            [
                '@type' => 'BreadcrumbList', '@id' => $url.'#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $origin.'/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => self::NAMES[$slug], 'item' => $url],
                ],
            ],
        ];
        $service = [
            '@type' => 'Service', '@id' => $url.'#service',
            'name' => self::NAMES[$slug], 'serviceType' => self::NAMES[$slug],
            'url' => $url, 'description' => $description, 'image' => $image,
            'provider' => ['@id' => $organization['@id']],
            'mainEntityOfPage' => ['@id' => $url.'#webpage'],
        ];
        $catalog = $this->catalog($slug, $pageData, $url);
        if ($catalog && $catalog['itemListElement'] !== []) {
            $service['hasOfferCatalog'] = $catalog;
        }
        $graph[] = $service;
        $questions = [];
        foreach ($xpath->query('//button[following-sibling::*[contains(@class,"faq-content")]]') as $button) {
            $answer = $xpath->query('following-sibling::*[contains(@class,"faq-content")][1]', $button)->item(0);
            if ($answer) {
                $this->question($questions, $button->textContent, $answer->textContent);
            }
        }
        foreach ($xpath->query('//*[contains(concat(" ",normalize-space(@class)," ")," nj-faq ")]//details') as $details) {
            $summary = $xpath->query('./summary', $details)->item(0);
            $answer = '';
            foreach ($details->childNodes as $child) {
                if ($child->nodeName !== 'summary') {
                    $answer .= ' '.$child->textContent;
                }
            }
            if ($summary) {
                $this->question($questions, $summary->textContent, $answer);
            }
        }
        if ($questions !== []) {
            $graph[2]['hasPart'] = ['@id' => $url.'#faq'];
            $graph[] = [
                '@type' => 'FAQPage', '@id' => $url.'#faq', 'url' => $url,
                'isPartOf' => ['@id' => $url.'#webpage'],
                'mainEntity' => array_values($questions),
            ];
        }
        $html = preg_replace('~<script\b[^>]*type=["\']application/ld\+json["\'][^>]*>.*?</script>~is', '', $html);
        $html = preg_replace('~<link\b(?=[^>]*rel=["\']canonical["\'])[^>]*>~i', '', $html);
        $html = preg_replace('~<meta\b(?=[^>]*name=["\']title["\'])[^>]*>~i', '', $html);
        $html = preg_replace('~<meta\b(?=[^>]*(?:property|name)=["\'](?:og:|twitter:)[^"\']*["\'])[^>]*>~i', '', $html);
        $head = '<link rel="canonical" href="'.e($url).'">'."\n";
        $head .= '<meta name="title" content="'.e($title).'">'."\n";
        foreach ([
            'og:type' => 'website', 'og:site_name' => 'CloudCareHost',
            'og:title' => $slug === 'shared-hosting' ? 'Shared hosting for growing sites | Cloudcarehost' : $title,
            'og:description' => $description, 'og:url' => $url, 'og:image' => $image,
            'twitter:card' => 'summary_large_image', 'twitter:title' => $title,
            'twitter:description' => $description, 'twitter:image' => $image,
        ] as $name => $value) {
            $attribute = str_starts_with($name, 'og:') ? 'property' : 'name';
            $head .= '<meta '.$attribute.'="'.$name.'" content="'.e($value).'">'."\n";
        }
        $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $head .= '<script id="hosting-schema" type="application/ld+json">'.$json.'</script>'."\n";

        return preg_replace('~</head>~i', $head.'</head>', $html, 1);
    }

    private function question(array &$questions, string $question, string $answer): void
    {
        $question = $this->text($question);
        $answer = $this->text($answer);
        if ($question !== '' && $answer !== '') {
            $questions[$question] = ['@type' => 'Question', 'name' => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
        }
    }

    private function text(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private function origin(string $url): string
    {
        $parts = parse_url($url);
        return $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
    }

    private function absoluteUrl(string $url, string $origin): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }
        if (str_starts_with($url, '//')) {
            return 'https:'.$url;
        }
        if (preg_match('~^https?://~i', $url)) {
            return $url;
        }
        if (parse_url($url, PHP_URL_SCHEME) !== null) {
            return null;
        }
        return $origin.'/'.ltrim($url, '/');
    }
}
