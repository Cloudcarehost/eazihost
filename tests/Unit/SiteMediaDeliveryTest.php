<?php

use App\Http\Controllers\SiteMediaController;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

uses(Tests\TestCase::class);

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
