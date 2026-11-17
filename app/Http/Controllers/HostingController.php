<?php

namespace App\Http\Controllers;

use App\Services\PlanCollectionService;
use App\Services\SiteMediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HostingController extends Controller
{
    public function __construct(
        private readonly PlanCollectionService $planCollections,
        private readonly SiteMediaService $siteMedia
    ) {}

    public function index()
    {
        $hostingCards = [
            ['name' => 'Shared Hosting', 'collection' => 'shared-hosting', 'route' => 'hosting.shared', 'icon' => 'fa-server', 'description' => 'A reliable, easy-to-manage foundation for personal sites, blogs, and small businesses.'],
            ['name' => 'WordPress Hosting', 'collection' => 'wordpress-hosting', 'route' => 'hosting.wordpress', 'icon' => 'fa-wordpress', 'description' => 'WordPress-ready hosting with practical tools for speed, security, and everyday site management.'],
            ['name' => 'WooCommerce Hosting', 'collection' => 'woocommerce-hosting', 'route' => 'hosting.woocommerce', 'icon' => 'fa-cart-shopping', 'description' => 'Give your online store dependable performance as your products and customer traffic grow.'],
            ['name' => 'VPS Hosting', 'collection' => 'vps-hosting', 'route' => 'hosting.vps', 'icon' => 'fa-cube', 'description' => 'Get dedicated resources and greater control for applications and growing websites.'],
            ['name' => 'Dedicated Server Hosting', 'collection' => 'dedicated-server', 'route' => 'hosting.dedicated', 'icon' => 'fa-database', 'description' => 'Run demanding workloads on dedicated hardware with room to configure your environment.'],
            ['name' => 'Node.js Hosting', 'collection' => 'nodejs-hosting', 'route' => 'hosting.nodejs', 'icon' => 'fa-code', 'description' => 'Deploy Node.js applications with a hosting plan designed for modern development workflows.'],
            ['name' => 'Reseller Hosting', 'collection' => 'reseller-hosting', 'route' => 'hosting.reseller', 'icon' => 'fa-people-arrows-left-right', 'description' => 'Start offering hosting to your own customers with tools to manage multiple accounts.'],
        ];

        $pricing = $this->planCollections->startingPrices(
            array_column($hostingCards, 'collection'),
            session('currency')
        );
        $currency = $pricing['currency'];
        foreach ($hostingCards as &$card) {
            $card['starting_price'] = $pricing['starting_prices'][$card['collection']]['amount'] ?? null;
            $card['currency_symbol'] = $currency?->symbol ?? '$';
            $card['decimal_places'] = (int) ($currency?->decimal_places ?? 2);
        }
        unset($card);

        return view('hosting.index', compact('hostingCards'));
    }

    public function hostingPrices(Request $request)
    {
        $collections = [
            'shared-hosting', 'wordpress-hosting', 'woocommerce-hosting', 'vps-hosting',
            'dedicated-server', 'nodejs-hosting', 'reseller-hosting',
        ];
        $pricing = $this->planCollections->startingPrices(
            $collections,
            (string) $request->query('currency', '')
        );

        if (!$pricing['currency']) {
            return response()->json(['ok' => false, 'message' => 'No active currency configuration found.'], 500);
        }

        return response()->json([
            'ok' => true,
            'currency' => [
                'code' => $pricing['currency']->code,
                'symbol' => $pricing['currency']->symbol,
                'decimal_places' => (int) $pricing['currency']->decimal_places,
            ],
            'starting_prices' => $pricing['starting_prices'],
        ]);
    }

    public function shared(Request $request)
    {
        return $this->legacyHostingPage('shared-hosting', 'hosting.shared');
    }

    public function wordpress(Request $request)
    {
        return $this->legacyHostingPage('wordpress-hosting', 'hosting.wordpress');
    }

    public function woocommerce(Request $request)
    {
        return $this->legacyHostingPage('woocommerce-hosting', 'hosting.woocommerce');
    }

    public function cloud()
    {
        return view('hosting.cloud');
    }

    public function vps(Request $request)
    {
        return $this->legacyHostingPage('vps-hosting', 'hosting.vps');
    }

    public function dedicated(Request $request)
    {
        return $this->legacyHostingPage('dedicated-server', 'hosting.dedicated');
    }

    public function nodejs(Request $request)
    {
        return $this->legacyHostingPage('nodejs-hosting', 'hosting.nodejs');
    }

    public function reseller(Request $request)
    {
        return $this->legacyHostingPage('reseller-hosting', 'hosting.reseller');
    }

    private function legacyHostingPage(string $collectionSlug, string $view)
    {
        $pageData = $this->planCollections->legacyPage($collectionSlug, session('currency'));
        $data = $pageData['plans'];
        $billingCycles = $pageData['billing_cycles'];
        $defaultBillingCycle = $pageData['default_billing_cycle'];
        $blogs = DB::table('blogs')->orderBy('id', 'desc')->limit(4)->get();

        return view($view, compact('data', 'blogs', 'billingCycles', 'defaultBillingCycle', 'collectionSlug'));
    }

    public function compare()
    {
        return response()
            ->view('hosting.compare')
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function checkout($plan)
    {
        if (!in_array($plan, ['starter', 'pro', 'business', 'business-cloud'])) {
            abort(404);
        }

        return view('hosting.checkout', compact('plan'));
    }

    public function process(Request $request)
    {
        // Process the payment and create the hosting account
        // This would integrate with your payment processor

        return redirect()->route('hosting.success');
    }

    public function userHome(Request $request)
    {
        /*
         * LANDING PAGE CHANGE:
         *
         * The old implementation read currency-specific pricing columns
         * directly from plans. Pricing is now normalized into plan_prices,
         * with currencies and billing_cycles as related tables.
         *
         * localStorage is browser-only, so the initial server render uses
         * USD. The frontend will replace the pricing after it reads the
         * saved/detected currency.
         */
        $currencyCode = session('currency');
        $pageData = $this->planCollections->legacyPage('homepage', $currencyCode);
        $data = $pageData['plans'];
        $billingCycles = $pageData['billing_cycles'];
        $defaultBillingCycle = $pageData['default_billing_cycle'];
        $heroImage = $this->siteMedia->resolve(
            'homepage.hero.primary',
            'images/vectors/homepage-hero.svg',
            'CloudCareHost live hosting performance dashboard'
        );

        $blogs = DB::table('blogs')
            ->orderBy('id', 'desc')
            ->limit(4)
            ->get();

        return view('user.home', compact(
            'data',
            'billingCycles',
            'defaultBillingCycle',
            'heroImage',
            'blogs'
        ));
    }

    /**
     * Read the four homepage plans from the normalized local database.
     *
     * WHMCS is never called during website rendering.
     */
    private function getLandingPagePlans(?string $currencyCode = null)
    {
        $currencyCode = strtoupper(trim((string) $currencyCode));

        $currency = null;

        if ($currencyCode !== '') {
            $currency = DB::table('currencies')
                ->where('code', $currencyCode)
                ->where('is_active', 1)
                ->first([
                'id',
                'code',
                'name',
                'symbol',
                'decimal_places',
            ]);
        }

        if (!$currency) {
            $currency = DB::table('currencies')
                ->where('is_active', 1)
                ->where('is_default', 1)
                ->first([
                    'id',
                    'code',
                    'name',
                    'symbol',
                    'decimal_places',
                ]);
        }

        if (!$currency) {
            $currency = DB::table('currencies')
                ->where('is_active', 1)
                ->orderBy('id')
                ->first([
                    'id',
                    'code',
                    'name',
                    'symbol',
                    'decimal_places',
                ]);
        }

        if (!$currency) {
            return collect();
        }

        /*
         * One query loads all homepage plans and all pricing rows for the
         * selected currency. No query is performed per plan/cycle.
         */
        $plans = DB::table('plans as p')
            ->join(
                'plan_groups as pg',
                'pg.id',
                '=',
                'p.plan_group_id'
            )
            ->join('plan_collection_items as pci', 'pci.plan_id', '=', 'p.id')
            ->join('plan_collections as pc', function ($join) {
                $join->on('pc.id', '=', 'pci.plan_collection_id')
                    ->where('pc.slug', '=', 'homepage')
                    ->where('pc.is_active', '=', 1);
            })
            ->leftJoin(
                'plan_prices as pp',
                function ($join) use ($currency) {
                    $join->on('pp.plan_id', '=', 'p.id')
                        ->where('pp.currency_id', '=', $currency->id);
                }
            )
            ->leftJoin(
                'billing_cycles as bc',
                'bc.id',
                '=',
                'pp.billing_cycle_id'
            )
            ->where('p.is_active', 1)
            ->where('pci.is_visible', 1)
            ->where('pg.is_active', 1)
            ->select(
                'p.id',
                'p.name',
                'p.slug',
                'p.product_url',
                'p.pay_type',
                'pci.is_featured',
                'pci.badge_text',
                'pci.sort_order',
                'pg.slug as group_slug',
                'pg.name as group_name'
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS monthly',
                ['monthly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS quarterly',
                ['quarterly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS semiannually',
                ['semiannually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS annually',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS biennially',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS triennially',
                ['triennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS annually_save',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS biennially_save',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS triennially_save',
                ['triennially']
            )
            ->groupBy(
                'p.id',
                'p.name',
                'p.slug',
                'p.product_url',
                'p.pay_type',
                'pci.is_featured',
                'pci.badge_text',
                'pci.sort_order',
                'pg.slug',
                'pg.name'
            )
            ->orderBy('pci.sort_order')
            ->orderBy('p.id')
            ->get();

        if ($plans->isEmpty()) {
            return collect();
        }

        /*
         * One additional query for all features of the four plans.
         */
        $planIds = $plans->pluck('id')->all();

        $featureRows = DB::table('plan_features')
            ->whereIn('plan_id', $planIds)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get([
                'id',
                'plan_id',
                'name',
                'value',
                'sort_order',
            ])
            ->groupBy('plan_id');

        /*
         * Return an object shape compatible with the existing homepage
         * Blade for now. The database itself remains normalized.
         */
        return $plans->map(function ($plan) use ($featureRows, $currency) {
            $monthly = $this->nullablePrice($plan->monthly);
            $quarterly = $this->nullablePrice($plan->quarterly);
            $semiannually = $this->nullablePrice($plan->semiannually);
            $annually = $this->nullablePrice($plan->annually);
            $biennially = $this->nullablePrice($plan->biennially);
            $triennially = $this->nullablePrice($plan->triennially);

            $features = collect($featureRows->get($plan->id, []))
                ->map(function ($feature) {
                    $text = trim((string) ($feature->name ?? ''));

                    if ($text === '') {
                        $text = trim((string) ($feature->value ?? ''));
                    }

                    return $text;
                })
                ->filter(fn ($feature) => $feature !== '')
                ->values()
                ->all();

            return (object) [
                'id' => $plan->id,
                'name' => $plan->name,
                'slug' => $plan->slug,
                'slug2' => $plan->slug,
                'group_slug' => $plan->group_slug,
                'group_name' => $plan->group_name,
                'product_url' => $plan->product_url,
                'pay_type' => $plan->pay_type,
                'is_featured' => (bool) $plan->is_featured,
                'badge_text' => $plan->badge_text,

                'currency_code' => $currency->code,
                'currency_symbol' => $currency->symbol,

                /*
                 * Temporary aliases for the current Blade.
                 * These values now come from plan_prices.
                 */
                'usd_prefix' => $currency->symbol,
                'usd_monthly' => $monthly,
                'usd_quarterly' => $quarterly,
                'usd_semiannually' => $semiannually,
                'usd_annually' => $annually,
                'usd_biennially' => $biennially,
                'usd_triennially' => $triennially,

                'usd_discounted_monthly' => 0,
                'usd_discounted_quaterly' => $this->getDiscountPercentage($monthly, $quarterly, 3),
                'usd_discounted_semiannually' => $this->getDiscountPercentage($monthly, $semiannually, 6),
                'usd_discounted_annually' => (float) ($plan->annually_save ?? 0),
                'usd_discounted_biennially' => (float) ($plan->biennially_save ?? 0),
                'usd_discounted_triennially' => (float) ($plan->triennially_save ?? 0),

                /*
                 * Compatibility for the current Blade.
                 * The source is plan_features, not plans.features_json.
                 */
                'features_json' => json_encode(
                    $features,
                    JSON_UNESCAPED_UNICODE
                ),

                /* Pricing is no longer selected through the old WHMCS
                 * ?currency=ID URL parameter. Keep empty temporarily
                 * until the CTA is switched to the new rendering flow.
                 */
                'url_curr_id' => '',
            ];
        });
    }

    private function nullablePrice($price): ?float
    {
        if ($price === null || $price === '' || !is_numeric($price)) {
            return null;
        }

        $price = (float) $price;

        return $price >= 0 ? $price : null;
    }

    private function getDiscountPercentage(
        ?float $monthly,
        ?float $periodPrice,
        int $months
    ): int {
        if (
            $monthly === null ||
            $periodPrice === null ||
            $monthly <= 0 ||
            $periodPrice < 0 ||
            $months <= 0
        ) {
            return 0;
        }

        $regularTotal = $monthly * $months;

        if ($regularTotal <= 0) {
            return 0;
        }

        $discount = (($regularTotal - $periodPrice) / $regularTotal) * 100;

        return max(0, (int) round($discount));
    }
}
