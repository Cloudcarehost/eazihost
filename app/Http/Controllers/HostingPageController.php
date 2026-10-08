<?php

namespace App\Http\Controllers;

use App\Services\PlanCollectionService;
use App\Services\SiteMediaService;
use App\Services\HostingSeoService;
use Illuminate\Support\Facades\DB;

class HostingPageController extends Controller
{
    private const PAGES = [
        'shared' => ['shared-hosting', 'hosting.shared'],
        'wordpress' => ['wordpress-hosting', 'hosting.wordpress'],
        'woocommerce' => ['woocommerce-hosting', 'hosting.woocommerce'],
        'vps' => ['vps-hosting', 'hosting.vps'],
        'dedicated' => ['dedicated-server', 'hosting.dedicated'],
        'nodejs' => ['nodejs-hosting', 'hosting.nodejs'],
        'reseller' => ['reseller-hosting', 'hosting.reseller'],
        'ssl' => ['ssl', 'user.ssl'],
    ];

    private const HERO_FALLBACKS = [
        'shared-hosting' => 'images/vectors/shared-hosting.svg',
        'wordpress-hosting' => 'images/vectors/wordpress-hosting.svg',
        'woocommerce-hosting' => 'images/vectors/woocommerce-hosting.svg',
        'vps-hosting' => 'images/vectors/vps-hosting.svg',
        'dedicated-server' => 'images/vectors/dedicated-hero.svg',
        'reseller-hosting' => 'images/vectors/reseller-hosting.svg',
        'nodejs-hosting' => 'images/vectors/nodejs-hosting.svg',
        'ssl' => 'images/vectors/ssl-hero.svg',
    ];

    public function __construct(
        private readonly PlanCollectionService $plans,
        private readonly SiteMediaService $siteMedia,
        private readonly HostingSeoService $seo
    ) {}

    public function show(string $page)
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        [$collectionSlug, $view] = self::PAGES[$page];
        
        // Pass session currency to legacyPage so the backend renders the correct currency
        $currencyCode = session('currency');
        $pageData = $this->plans->legacyPage($collectionSlug, $currencyCode);
        
        $data = $pageData['plans'];
        $billingCycles = $pageData['billing_cycles'];
        $defaultBillingCycle = $pageData['default_billing_cycle'];
        $heroImage = $this->siteMedia->resolve(
            $collectionSlug.'.hero.primary',
            self::HERO_FALLBACKS[$collectionSlug] ?? null,
            $pageData['plans']->first()?->name.' hosting illustration'
        );
        $blogs = DB::table('blogs')->orderByDesc('id')->limit(4)->get();

        $html = view($view, compact(
            'data',
            'billingCycles',
            'defaultBillingCycle',
            'heroImage',
            'blogs',
            'collectionSlug'
        ))->render();

        return response($this->seo->render($html, $collectionSlug, $pageData['seo_plan_data'], request()));
    }
}
