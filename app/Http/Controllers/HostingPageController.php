<?php

namespace App\Http\Controllers;

use App\Services\PlanCollectionService;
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

    public function __construct(private readonly PlanCollectionService $plans)
    {
    }

    public function show(string $page)
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        [$collectionSlug, $view] = self::PAGES[$page];
        
        // Pass session currency to legacyPage so the backend renders the correct currency
        $currencyCode = session('currency');
        $pageData = $this->plans->legacyPage($collectionSlug, $currencyCode);
        
        $data = $pageData['plans'];
        $billingCycles = $pageData['billing_cycles'];
        $blogs = DB::table('blogs')->orderByDesc('id')->limit(4)->get();

        return view($view, compact('data', 'billingCycles', 'blogs', 'collectionSlug'));
    }
}
