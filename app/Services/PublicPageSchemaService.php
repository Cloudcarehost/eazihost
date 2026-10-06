<?php

namespace App\Services;

use App\Support\CanonicalUrl;
use Illuminate\Http\Request;

final class PublicPageSchemaService
{
    public function graph(Request $request, string $title, string $description, string $image, ?string $canonical = null): array
    {
        $origin = rtrim(CanonicalUrl::forRequest($request, '/'), '/');
        $url = CanonicalUrl::forRequest($request, $canonical);
        $type = match (trim($request->getPathInfo(), '/')) {
            'about-us' => 'AboutPage',
            'contact', 'contact-us' => 'ContactPage',
            'blog', 'knowledge-base', 'guides', 'hosting' => 'CollectionPage',
            default => 'WebPage',
        };
        return ['@context' => 'https://schema.org', '@graph' => [
            [
                '@type' => 'Organization', '@id' => $origin.'/#organization',
                'name' => 'CloudCareHost', 'url' => $origin.'/',
                'logo' => $origin.'/images/cloudcarehost-logo.jpeg',
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Plot No H 16, MIDC Rd, Near Ambad Gaon',
                    'addressLocality' => 'Nashik', 'addressRegion' => 'Maharashtra', 'postalCode' => '422010', 'addressCountry' => 'IN'],
                'contactPoint' => ['@type' => 'ContactPoint', 'telephone' => '+91 8788217891',
                    'contactType' => 'customer support', 'availableLanguage' => ['English', 'Hindi']],
                'sameAs' => ['https://www.facebook.com/people/cloudcarehost/61582345975481/',
                    'https://www.instagram.com/cloudcarehost/', 'https://www.linkedin.com/company/cloud-care-host/'],
            ],
            [
                '@type' => 'WebSite', '@id' => $origin.'/#website', 'url' => $origin.'/',
                'name' => 'CloudCareHost', 'inLanguage' => 'en-US', 'publisher' => ['@id' => $origin.'/#organization'],
            ],
            [
                '@type' => $type, '@id' => $url.'#webpage', 'url' => $url,
                'name' => html_entity_decode(strip_tags($title), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'description' => html_entity_decode(strip_tags($description), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'inLanguage' => 'en-US', 'isPartOf' => ['@id' => $origin.'/#website'],
                'publisher' => ['@id' => $origin.'/#organization'],
                'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image],
            ],
        ]];
    }
}
