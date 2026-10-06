<?php

use App\Http\Middleware\SearchEngineIndexing;
use App\Support\SearchIndexing;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

uses(Tests\TestCase::class);

it('renders an explicit robots meta tag for the request host', function (string $host, string $directives) {
    $this->app->instance('request', Request::create('https://'.$host.'/shared-hosting'));

    expect(view('modern.partials.search-indexing')->render())
        ->toContain('<meta name="robots" content="'.$directives.'">');
})->with([
    ['cloudcarehost.com', 'index, follow'],
    ['www.cloudcarehost.com', 'index, follow'],
    ['staging.cloudcarehost.com', 'noindex, nofollow, noarchive'],
    ['preview.cloudcarehost.com', 'noindex, nofollow, noarchive'],
]);

it('decides indexing from the exact request host', function (string $host, bool $allowed) {
    config(['app.env' => 'production', 'app.url' => 'https://cloudcarehost.com']);
    expect(SearchIndexing::allowed(Request::create('https://'.$host.'/shared-hosting')))
        ->toBe($allowed);
})->with([
    ['cloudcarehost.com', true],
    ['www.cloudcarehost.com', true],
    ['staging.cloudcarehost.com', false],
    ['www.staging.cloudcarehost.com', false],
    ['preview.cloudcarehost.com', false],
    ['cloudcarehost.com.example.org', false],
    ['localhost', false],
]);

it('adds noindex across staging application response types', function (string $path, int $status) {
    $request = Request::create('https://staging.cloudcarehost.com'.$path);
    $response = (new SearchEngineIndexing())->handle($request,
        fn () => new Response('content', $status));

    expect($response->getStatusCode())->toBe($status)
        ->and($response->headers->get('X-Robots-Tag'))->toBe('noindex, nofollow, noarchive');
})->with([
    ['/shared-hosting', 200],
    ['/dedicated-server', 200],
    ['/api/content', 200],
    ['/site-media/site-media/home/hero/test.webp', 200],
    ['/redirect', 302],
    ['/missing', 404],
    ['/error', 500],
]);

it('preserves production page restrictions without adding staging rules', function () {
    $middleware = new SearchEngineIndexing();
    $request = Request::create('https://cloudcarehost.com/shared-hosting');
    $response = $middleware->handle($request, fn () => new Response('content'));
    expect($response->headers->has('X-Robots-Tag'))->toBeFalse();

    $restricted = $middleware->handle($request,
        fn () => new Response('admin', 200, ['X-Robots-Tag' => 'noindex']));
    expect($restricted->headers->get('X-Robots-Tag'))->toBe('noindex');
});

it('serves domain-specific robots without advertising staging sitemaps', function () {
    $middleware = new SearchEngineIndexing();
    $next = fn () => throw new RuntimeException('Robots should be served by middleware');
    $staging = $middleware->handle(Request::create('https://staging.cloudcarehost.com/robots.txt'), $next);
    $live = $middleware->handle(Request::create('https://cloudcarehost.com/robots.txt'), $next);

    expect($staging->getContent())->toBe("User-agent: *\nAllow: /\n")
        ->and($staging->headers->get('X-Robots-Tag'))->toContain('noindex')
        ->and($live->getContent())->toContain('Sitemap: https://www.cloudcarehost.com/sitemap.xml')
        ->and($live->headers->has('X-Robots-Tag'))->toBeFalse();
});

it('hides staging XML sitemaps while preserving live sitemaps', function (string $path) {
    $middleware = new SearchEngineIndexing();
    $next = fn () => new Response('<urlset/>', 200, ['Content-Type' => 'application/xml']);
    $staging = $middleware->handle(Request::create('https://staging.cloudcarehost.com'.$path), $next);
    $live = $middleware->handle(Request::create('https://cloudcarehost.com'.$path), $next);

    expect($staging->getStatusCode())->toBe(404)
        ->and($staging->headers->get('X-Robots-Tag'))->toContain('noindex')
        ->and($live->getStatusCode())->toBe(200)
        ->and($live->getContent())->toBe('<urlset/>');
})->with(['/sitemap.xml', '/blog/sitemap.xml', '/knowledge-base/sitemap.xml']);
