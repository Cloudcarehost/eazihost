<?php

use App\Http\Middleware\NormalizeRequestUrl;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

uses(Tests\TestCase::class);

it('forces root URL to request origin and strips public from generated URLs', function () {
    $middleware = new NormalizeRequestUrl();
    $request = Request::create('https://cloudcarehost.com/blog');
    $middleware->handle($request, fn () => new Response('ok'));

    expect(route('blog'))->toBe('https://cloudcarehost.com/blog')
        ->and(url('/blog'))->toBe('https://cloudcarehost.com/blog');
});

it('redirects requests with /public prefix to clean URLs', function (string $uri, string $expectedTarget) {
    $middleware = new NormalizeRequestUrl();
    $request = Request::create('https://cloudcarehost.com'.$uri);
    $response = $middleware->handle($request, fn () => new Response('ok'));

    expect($response->isRedirect())->toBeTrue()
        ->and($response->getStatusCode())->toBe(301)
        ->and($response->headers->get('Location'))->toBe($expectedTarget);
})->with([
    ['/public/blog', '/blog'],
    ['/public/blog/', '/blog'],
    ['/public', '/'],
    ['/public/', '/'],
    ['/public/shared-hosting?currency=USD', '/shared-hosting?currency=USD'],
    ['/public/blog/article-slug/', '/blog/article-slug'],
]);

it('redirects trailing slashes to clean URLs', function (string $uri, string $expectedTarget) {
    $middleware = new NormalizeRequestUrl();
    $request = Request::create('https://cloudcarehost.com'.$uri);
    $response = $middleware->handle($request, fn () => new Response('ok'));

    expect($response->isRedirect())->toBeTrue()
        ->and($response->getStatusCode())->toBe(301)
        ->and($response->headers->get('Location'))->toBe($expectedTarget);
})->with([
    ['/blog/', '/blog'],
    ['/blog/?page=2', '/blog?page=2'],
    ['/shared-hosting/', '/shared-hosting'],
    ['/blog/some-article/', '/blog/some-article'],
]);

it('allows clean URLs without redirecting', function (string $uri) {
    $middleware = new NormalizeRequestUrl();
    $request = Request::create('https://cloudcarehost.com'.$uri);
    $response = $middleware->handle($request, fn () => new Response('ok'));

    expect($response->isRedirect())->toBeFalse()
        ->and($response->getContent())->toBe('ok');
})->with([
    ['/'],
    ['/blog'],
    ['/blog?page=2'],
    ['/shared-hosting'],
    ['/blog/some-article'],
]);
