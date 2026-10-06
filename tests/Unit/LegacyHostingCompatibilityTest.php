<?php

use App\Http\Controllers\HostingController;
use App\Http\Controllers\SSLController;
use App\Services\PlanCollectionService;
use App\Services\SiteMediaService;
use App\Support\BillingCycleCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

uses(Tests\TestCase::class);

it('renders existing hosting designs using normalized pricing without querying legacy plan columns', function ($method, $slug, $view) {
    session()->put('currency', 'INR');
    $request = Request::create('https://www.cloudcarehost.com/'.$slug);
    $this->app->instance('request', $request);
    $plans = Mockery::mock(PlanCollectionService::class)->makePartial();
    $plans->shouldReceive('get')->once()->with($slug, 'INR')->andReturn([
        'currency' => (object) ['symbol' => '₹'],
        'billing_cycles' => collect(), 'default_billing_cycle' => 'monthly', 'starting_price' => 12,
        'plans' => collect([[
            'id' => 101, 'slug' => 'entry', 'name' => 'Entry test plan',
            'product_url' => 'https://clients.cloudcarehost.com/cart.php?a=add&pid=101&currency=2',
            'features' => [['text' => '4 GB RAM']],
            'prices' => array_fill_keys(BillingCycleCatalog::codes(), 12),
            'discounts' => array_fill_keys(BillingCycleCatalog::codes(), 0),
        ]]),
    ]);
    if ($method === 'ssl') {
        $response = (new SSLController())->ssl($plans);
    } else {
        $query = Mockery::mock();
        $query->shouldReceive('orderBy')->once()->with('id', 'desc')->andReturnSelf();
        $query->shouldReceive('limit')->once()->with(4)->andReturnSelf();
        $query->shouldReceive('get')->once()->andReturn(collect());
        DB::shouldReceive('table')->once()->with('blogs')->andReturn($query);
        $response = (new HostingController($plans, app(SiteMediaService::class)))->{$method}($request);
    }
    expect($response->name())->toBe($view)
        ->and($response->getData()['data']->first()->usd_monthly)->toBe(12)
        ->and($response->getData()['data']->first()->slug2)->toBe('entry')
        ->and($response->render())->toContain('Entry test plan');
})->with([
    ['woocommerce', 'woocommerce-hosting', 'hosting.woocommerce'],
    ['dedicated', 'dedicated-server', 'hosting.dedicated'],
    ['nodejs', 'nodejs-hosting', 'hosting.nodejs'],
    ['reseller', 'reseller-hosting', 'hosting.reseller'],
    ['ssl', 'ssl', 'user.ssl'],
]);
