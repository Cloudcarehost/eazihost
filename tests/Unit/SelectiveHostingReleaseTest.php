<?php

use App\Services\HostingSeoService;
use Illuminate\Http\Request;

uses(Tests\TestCase::class);

it('renders the new admin navigation and login layout with production dependencies', function () {
    \Illuminate\Support\Facades\Auth::setUser(new \App\Models\User(['name' => 'Admin', 'email' => 'admin@example.com']));
    $html = view('components.admin-layout', ['slot' => '<p>Admin content</p>'])->render();
    expect($html)->toContain('Admin content', route('admin.leads.index'), route('admin.email-templates.index'));
    expect(view('layouts.guest', ['slot' => '<p>Login content</p>'])->render())->toContain('Login content');
});

it('renders one connected schema graph in each production public layout', function ($layout) {
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/about-us'));
    $html = view($layout, ['slot' => '<section><h1>About</h1><img src="/images/hero.webp"></section>', 'meta' => []])->render();
    preg_match_all('~<script[^>]*type="application/ld\+json"[^>]*>(.*?)</script>~s', $html, $matches);
    expect($matches[1])->toHaveCount(1);
    $schema = json_decode($matches[1][0], true, 512, JSON_THROW_ON_ERROR);
    expect(array_column($schema['@graph'], '@type'))->toBe(['Organization', 'WebSite', 'AboutPage'])
        ->and($schema['@graph'][2]['primaryImageOfPage']['url'])->toBe('https://www.cloudcarehost.com/images/hero.webp')
        ->and($html)->toContain('font-size: 18px !important;');
})->with(['layouts.modern-userapp', 'layouts.legacy-userapp']);

it('renders the released hosting pages with production includes and metadata', function ($slug, $view) {
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/'.$slug));
    $html = view($view, [
        'data' => collect(), 'billingCycles' => collect(), 'defaultBillingCycle' => 'monthly',
        'heroImage' => null, 'blogs' => collect(), 'collectionSlug' => $slug,
    ])->render();
    $html = (new HostingSeoService())->render($html, $slug,
        ['plans' => collect(), 'billing_cycles' => collect()], request());

    expect($html)->toContain('content="index, follow"')
        ->and($html)->toContain('href="https://www.cloudcarehost.com/'.$slug.'"')
        ->and(substr_count($html, 'rel="canonical"'))->toBe(1);
    if ($slug === 'shared-hosting') {
        expect($html)->toContain('property="og:title" content="Shared hosting for growing sites | Cloudcarehost"');
    } else {
        expect($html)->toContain('Managed WordPress Hosting That Just Works');
    }
})->with([
    ['shared-hosting', 'hosting.shared'], ['wordpress-hosting', 'hosting.wordpress'],
]);

it('renders the VPS design with the production partials', function () {
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/vps-hosting'));
    $html = view('hosting.vps', [
        'data' => collect(), 'billingCycles' => collect(), 'defaultBillingCycle' => 'monthly',
        'heroImage' => null, 'blogs' => collect(), 'collectionSlug' => 'vps-hosting',
    ])->render();
    expect($html)->toContain('Who Should Use VPS Hosting?', 'grid grid-cols-2 md:flex', 'w-64 md:w-80');
});

it('renders article designs and valid schema without changing other page layouts', function ($type, $view) {
    $article = new \App\Models\Blog([
        'id' => 1, 'type' => $type, 'slug' => 'test-article', 'title' => 'Test article',
        'content' => '<p>Test content</p>', 'published_at' => now(), 'updated_at' => now(),
    ]);
    $article->id = 1;
    $article->setRelation('user', null)->setRelation('category', null)->setRelation('tags', collect());
    $this->mock(\App\Services\PromotionService::class, fn ($mock) => $mock->shouldReceive('forSlot')->andReturn(null));
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/'.($type === 'kb' ? 'knowledge-base' : 'blog').'/test-article'));
    $html = view($view, [
        $type === 'kb' ? 'kb' : 'blog' => $article,
        'seo' => ['title' => 'Test article', 'description' => 'Test description', 'canonical' => request()->url(), 'image' => 'https://www.cloudcarehost.com/images/cloudcarehost-logo.jpeg'],
        'articleContent' => $article->content, 'tableOfContents' => [], 'relatedBlogs' => collect(), 'relatedKbs' => collect(),
    ])->render();
    expect($html)->toContain('article-hero', 'Test article');
    preg_match_all('~<script[^>]*type="application/ld\+json"[^>]*>(.*?)</script>~s', $html, $matches);
    foreach ($matches[1] as $json) {
        expect(json_decode($json, true, 512, JSON_THROW_ON_ERROR))->toBeArray();
    }
})->with([['blog', 'user.single-blog'], ['kb', 'user.single-kb']]);
