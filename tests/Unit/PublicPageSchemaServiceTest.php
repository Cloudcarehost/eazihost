<?php

use App\Services\PublicPageSchemaService;
use Illuminate\Http\Request;

it('uses the appropriate public page type and connected canonical URLs', function ($path, $type) {
    $schema = (new PublicPageSchemaService())->graph(Request::create('http://cloudcarehost.com'.$path.'?utm_source=test'),
        'Hosting &amp; help', 'Description', 'https://www.cloudcarehost.com/hero.webp');
    $graph = $schema['@graph'];
    expect($graph[2]['@type'])->toBe($type)
        ->and($graph[2]['url'])->toBe('https://www.cloudcarehost.com'.$path)
        ->and($graph[2]['name'])->toBe('Hosting & help')
        ->and($graph[2]['inLanguage'])->toBe('en-US')
        ->and($graph[2]['isPartOf']['@id'])->toBe($graph[1]['@id'])
        ->and($graph[1]['publisher']['@id'])->toBe($graph[0]['@id']);
})->with([
    ['/', 'WebPage'], ['/about-us', 'AboutPage'], ['/contact', 'ContactPage'],
    ['/blog', 'CollectionPage'], ['/knowledge-base', 'CollectionPage'], ['/privacy-policy', 'WebPage'],
]);

it('keeps the organization and website on the staging domain', function () {
    $schema = (new PublicPageSchemaService())->graph(Request::create('https://staging.cloudcarehost.com/about-us'),
        'About', 'Description', 'https://staging.cloudcarehost.com/hero.webp');
    expect($schema['@graph'][0]['url'])->toBe('https://staging.cloudcarehost.com/')
        ->and($schema['@graph'][2]['url'])->toBe('https://staging.cloudcarehost.com/about-us');
});
