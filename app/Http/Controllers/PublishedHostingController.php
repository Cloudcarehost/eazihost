<?php
namespace App\Http\Controllers;
use App\Services\PlanCollectionService;
use App\Services\SiteMediaService;
use App\Services\HostingSeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class PublishedHostingController extends Controller
{
    public function __construct(private readonly PlanCollectionService $plans, private readonly SiteMediaService $siteMedia, private readonly HostingSeoService $seo) {}
    public function shared()
    {
        $collectionSlug = 'shared-hosting';
        $pageData = $this->plans->legacyPage($collectionSlug, session('currency'));
        $data = $pageData['plans'];
        $billingCycles = $pageData['billing_cycles'];
        $defaultBillingCycle = $pageData['default_billing_cycle'];
        $heroImage = $this->siteMedia->resolve('shared-hosting.hero.primary', 'images/vectors/shared-hosting.svg', 'Shared hosting');
        $blogs = DB::table('blogs')->orderByDesc('id')->limit(4)->get();
        $html = view('hosting.shared', compact('data','billingCycles','defaultBillingCycle','heroImage','blogs','collectionSlug'))->render();
        return response($this->seo->render($html, $collectionSlug, $pageData['seo_plan_data'], request()));
    }
    public function wordpress()
    {
        $collectionSlug = 'wordpress-hosting';
        $pageData = $this->plans->legacyPage($collectionSlug, session('currency'));
        $data = $pageData['plans'];
        $billingCycles = $pageData['billing_cycles'];
        $defaultBillingCycle = $pageData['default_billing_cycle'];
        $heroImage = $this->siteMedia->resolve('wordpress-hosting.hero.primary', 'images/vectors/wordpress-hosting.svg', 'WordPress hosting');
        $blogs = DB::table('blogs')->orderByDesc('id')->limit(4)->get();
        $html = view('hosting.wordpress', compact('data','billingCycles','defaultBillingCycle','heroImage','blogs','collectionSlug'))->render();
        return response($this->seo->render($html, $collectionSlug, $pageData['seo_plan_data'], request()));
    }
    public function home(Request $request)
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
        $pageData = $this->plans->legacyPage('homepage', $currencyCode);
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

    public function plansData(Request $request)
    {
        $collectionSlug = trim((string) $request->query('collection', 'homepage'));

        if (!DB::table('plan_collections')->where('slug', $collectionSlug)->where('is_active', 1)->exists()) {
            return response()->json([
                'ok' => false,
                'message' => 'Plan collection not found.',
            ], 404);
        }

        $result = $this->plans->get(
            $collectionSlug,
            (string) $request->query('currency', '')
        );

        if (!$result['currency']) {
            return response()->json([
                'ok' => false,
                'message' => 'No active currency configuration found.',
            ], 500);
        }

        $currency = $result['currency'];

        return response()->json([
            'ok' => true,
            'collection' => $collectionSlug,
            'currency' => [
                'id' => $currency->id,
                'whmcs_currency_id' => $currency->whmcs_currency_id,
                'code' => $currency->code,
                'name' => $currency->name,
                'symbol' => $currency->symbol,
                'decimal_places' => $currency->decimal_places,
                'exchange_rate' => $currency->exchange_rate,
            ],
            'billing_cycles' => $result['billing_cycles'],
            'default_billing_cycle' => $result['default_billing_cycle'],
            'starting_price' => $result['starting_price'],
            'plans' => $result['plans'],
            'offer_catalog' => $this->seo->catalog(
                $collectionSlug,
                $result,
                $this->seo->pageUrl($request, $collectionSlug)
            ),
        ]);
    }
}
