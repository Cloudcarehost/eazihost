<?php

use App\Http\Controllers\SiteMediaController;
use App\Services\SiteMediaRegistry;
use App\Services\SiteMediaService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

uses(Tests\TestCase::class);

it('does not reuse a media URL cached on localhost', function () {
    config(['cache.default' => 'array']);
    Schema::shouldReceive('hasTable')->with('site_media')->andReturn(true);
    $key = 'shared-hosting.hero.primary';
    Cache::put('site_media.record.'.$key, ['_missing' => true]);
    Cache::put('site_media.url.v2.'.$key, 'http://127.0.0.1:8000/images/default.svg');
    URL::forceRootUrl('https://staging.cloudcarehost.com');
    URL::forceScheme('https');

    try {
        $service = new SiteMediaService(new SiteMediaRegistry());
        expect($service->url($key, 'images/default.svg'))
            ->toBe('https://staging.cloudcarehost.com/images/default.svg');
    } finally {
        URL::forceRootUrl(null);
        URL::forceScheme(null);
    }
});

it('serves an uploaded image even when a fallback URL was previously cached', function () {
    config(['cache.default' => 'array']);
    Schema::shouldReceive('hasTable')->with('site_media')->andReturn(true);
    Storage::fake('public');
    $key = 'dedicated-server.hero.primary';
    $path = 'site-media/dedicated-server/hero/primary-test.webp';
    Cache::put('site_media.record.'.$key, [
        'disk' => 'public', 'path' => $path, 'is_active' => true,
    ]);
    Cache::put('site_media.url.v2.'.$key, 'http://127.0.0.1:8000/images/default.svg');
    $service = new SiteMediaService(new SiteMediaRegistry());

    $service->url($key, 'images/default.svg');
    Storage::disk('public')->put($path, 'webp-content');

    expect($service->url($key, 'images/default.svg'))->toBe('/site-media/'.$path);
});

it('serves an uploaded site image without requiring a public storage symlink', function () {
    Storage::fake('public');
    Storage::disk('public')->put('site-media/homepage/hero/primary-test.webp', 'webp-content');

    $response = (new SiteMediaController())->file('site-media/homepage/hero/primary-test.webp');

    expect($response->headers->get('content-type'))->toBe('image/webp')
        ->and($response->headers->get('cache-control'))->toContain('immutable')
        ->and($response->getFile()->getPathname())
        ->toBe(Storage::disk('public')->path('site-media/homepage/hero/primary-test.webp'));

    unset($response);
});

it('does not expose files outside the managed site-media directory', function () {
    Storage::fake('public');
    Storage::disk('public')->put('private.webp', 'private-content');

    expect(fn () => (new SiteMediaController())->file('private.webp'))
        ->toThrow(NotFoundHttpException::class);
});
