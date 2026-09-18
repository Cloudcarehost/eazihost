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
        return view('hosting.index');
    }

    public function shared(Request $request)
    {
        $currency = session('currency', 'USD');

        $currencyMap = [
            'EUR' => [
                'prefix' => 'eur_prefix',
                'discounted_annually' => 'eur_discounted_annually',
                'discounted_biennially' => 'eur_discounted_biennially',
                'discounted_triennially' => 'eur_discounted_triennially',
                'monthly' => 'eur_monthly',
                'annually' => 'eur_annually',
                'biennially' => 'eur_biennially',
                'triennially' => 'eur_triennially',
                'url_param' => '?currency=3'
            ],
            'AUD' => [
                'prefix' => 'aud_prefix',
                'discounted_annually' => 'aud_discounted_annually',
                'discounted_biennially' => 'aud_discounted_biennially',
                'discounted_triennially' => 'aud_discounted_triennially',
                'monthly' => 'aud_monthly',
                'annually' => 'aud_annually',
                'biennially' => 'aud_biennially',
                'triennially' => 'aud_triennially',
                'url_param' => '?currency=4'
            ],
            'INR' => [
                'prefix' => 'inr_prefix',
                'discounted_annually' => 'inr_discounted_annually',
                'discounted_biennially' => 'inr_discounted_biennially',
                'discounted_triennially' => 'inr_discounted_triennially',
                'monthly' => 'inr_monthly',
                'annually' => 'inr_annually',
                'biennially' => 'inr_biennially',
                'triennially' => 'inr_triennially',
                'url_param' => '?currency=2'
            ],
            'AED' => [
                'prefix' => 'aed_prefix',
                'discounted_annually' => 'aed_discounted_annually',
                'discounted_biennially' => 'aed_discounted_biennially',
                'discounted_triennially' => 'aed_discounted_triennially',
                'monthly' => 'aed_monthly',
                'annually' => 'aed_annually',
                'biennially' => 'aed_biennially',
                'triennially' => 'aed_triennially',
                'url_param' => '?currency=6'
            ],
            'USD' => [
                'prefix' => 'usd_prefix',
                'discounted_annually' => 'usd_discounted_annually',
                'discounted_biennially' => 'usd_discounted_biennially',
                'discounted_triennially' => 'usd_discounted_triennially',
                'monthly' => 'usd_monthly',
                'annually' => 'usd_annually',
                'biennially' => 'usd_biennially',
                'triennially' => 'usd_triennially',
                'url_param' => '?currency=1'
            ]
        ];

        $currencyConfig = $currencyMap[$currency] ?? $currencyMap['USD'];

        $data = DB::table('plans')
            ->select(
                'id',
                'name',
                'slug2',
                'features_json',
                'product_url',
                "{$currencyConfig['prefix']} as usd_prefix",
                "{$currencyConfig['discounted_annually']} as usd_discounted_annually",
                "{$currencyConfig['discounted_biennially']} as usd_discounted_biennially",
                "{$currencyConfig['discounted_triennially']} as usd_discounted_triennially",
                "{$currencyConfig['monthly']} as usd_monthly",
                "{$currencyConfig['annually']} as usd_annually",
                "{$currencyConfig['biennially']} as usd_biennially",
                "{$currencyConfig['triennially']} as usd_triennially",
                DB::raw("'{$currencyConfig['url_param']}' as url_curr_id")
            )
            ->where('slug', 'shared-hosting')
            ->get();

        $blogs = DB::table('blogs')
            //  ->where('type', 'blog')
            ->orderBy('id', 'desc') // or 'created_at'
            ->limit(4)
            ->get();

        return view('hosting.shared', compact('data', 'blogs'));
    }

    public function wordpress(Request $request)
    {
        $currency = session('currency', 'USD');

        $currencyMap = [
            'EUR' => [
                'prefix' => 'eur_prefix',
                'discounted_annually' => 'eur_discounted_annually',
                'discounted_biennially' => 'eur_discounted_biennially',
                'discounted_triennially' => 'eur_discounted_triennially',
                'monthly' => 'eur_monthly',
                'annually' => 'eur_annually',
                'biennially' => 'eur_biennially',
                'triennially' => 'eur_triennially',
                'url_param' => '?currency=3'
            ],
            'AUD' => [
                'prefix' => 'aud_prefix',
                'discounted_annually' => 'aud_discounted_annually',
                'discounted_biennially' => 'aud_discounted_biennially',
                'discounted_triennially' => 'aud_discounted_triennially',
                'monthly' => 'aud_monthly',
                'annually' => 'aud_annually',
                'biennially' => 'aud_biennially',
                'triennially' => 'aud_triennially',
                'url_param' => '?currency=4'
            ],
            'INR' => [
                'prefix' => 'inr_prefix',
                'discounted_annually' => 'inr_discounted_annually',
                'discounted_biennially' => 'inr_discounted_biennially',
                'discounted_triennially' => 'inr_discounted_triennially',
                'monthly' => 'inr_monthly',
                'annually' => 'inr_annually',
                'biennially' => 'inr_biennially',
                'triennially' => 'inr_triennially',
                'url_param' => '?currency=2'
            ],
            'AED' => [
                'prefix' => 'aed_prefix',
                'discounted_annually' => 'aed_discounted_annually',
                'discounted_biennially' => 'aed_discounted_biennially',
                'discounted_triennially' => 'aed_discounted_triennially',
                'monthly' => 'aed_monthly',
                'annually' => 'aed_annually',
                'biennially' => 'aed_biennially',
                'triennially' => 'aed_triennially',
                'url_param' => '?currency=6'
            ],
            'USD' => [
                'prefix' => 'usd_prefix',
                'discounted_annually' => 'usd_discounted_annually',
                'discounted_biennially' => 'usd_discounted_biennially',
                'discounted_triennially' => 'usd_discounted_triennially',
                'monthly' => 'usd_monthly',
                'annually' => 'usd_annually',
                'biennially' => 'usd_biennially',
                'triennially' => 'usd_triennially',
                'url_param' => '?currency=1'
            ]
        ];

        $currencyConfig = $currencyMap[$currency] ?? $currencyMap['USD'];

        $data = DB::table('plans')
            ->select(
                'id',
                'name',
                'slug2',
                'features_json',
                'product_url',
                "{$currencyConfig['prefix']} as usd_prefix",
                "{$currencyConfig['discounted_annually']} as usd_discounted_annually",
                "{$currencyConfig['discounted_biennially']} as usd_discounted_biennially",
                "{$currencyConfig['discounted_triennially']} as usd_discounted_triennially",
                "{$currencyConfig['monthly']} as usd_monthly",
                "{$currencyConfig['annually']} as usd_annually",
                "{$currencyConfig['biennially']} as usd_biennially",
                "{$currencyConfig['triennially']} as usd_triennially",
                DB::raw("'{$currencyConfig['url_param']}' as url_curr_id")
            )
            ->where('slug', 'wordpress-hosting')
            ->get();

        $blogs = DB::table('blogs')
            // ->where('type', 'blog')
            ->orderBy('id', 'desc') // or 'created_at'
            ->limit(4)
            ->get();
        return view('hosting.wordpress', compact('data', 'blogs'));
    }

    public function woocommerce(Request $request)
    {
        $currency = session('currency', 'USD');

        $currencyMap = [
            'EUR' => [
                'prefix' => 'eur_prefix',
                'discounted_annually' => 'eur_discounted_annually',
                'discounted_biennially' => 'eur_discounted_biennially',
                'discounted_triennially' => 'eur_discounted_triennially',
                'monthly' => 'eur_monthly',
                'annually' => 'eur_annually',
                'biennially' => 'eur_biennially',
                'triennially' => 'eur_triennially',
                'url_param' => '?currency=3'
            ],
            'AUD' => [
                'prefix' => 'aud_prefix',
                'discounted_annually' => 'aud_discounted_annually',
                'discounted_biennially' => 'aud_discounted_biennially',
                'discounted_triennially' => 'aud_discounted_triennially',
                'monthly' => 'aud_monthly',
                'annually' => 'aud_annually',
                'biennially' => 'aud_biennially',
                'triennially' => 'aud_triennially',
                'url_param' => '?currency=4'
            ],
            'INR' => [
                'prefix' => 'inr_prefix',
                'discounted_annually' => 'inr_discounted_annually',
                'discounted_biennially' => 'inr_discounted_biennially',
                'discounted_triennially' => 'inr_discounted_triennially',
                'monthly' => 'inr_monthly',
                'annually' => 'inr_annually',
                'biennially' => 'inr_biennially',
                'triennially' => 'inr_triennially',
                'url_param' => '?currency=2'
            ],
            'AED' => [
                'prefix' => 'aed_prefix',
                'discounted_annually' => 'aed_discounted_annually',
                'discounted_biennially' => 'aed_discounted_biennially',
                'discounted_triennially' => 'aed_discounted_triennially',
                'monthly' => 'aed_monthly',
                'annually' => 'aed_annually',
                'biennially' => 'aed_biennially',
                'triennially' => 'aed_triennially',
                'url_param' => '?currency=6'
            ],
            'USD' => [
                'prefix' => 'usd_prefix',
                'discounted_annually' => 'usd_discounted_annually',
                'discounted_biennially' => 'usd_discounted_biennially',
                'discounted_triennially' => 'usd_discounted_triennially',
                'monthly' => 'usd_monthly',
                'annually' => 'usd_annually',
                'biennially' => 'usd_biennially',
                'triennially' => 'usd_triennially',
                'url_param' => '?currency=1'
            ]
        ];

        $currencyConfig = $currencyMap[$currency] ?? $currencyMap['USD'];

        $data = DB::table('plans')
            ->select(
                'id',
                'name',
                'slug2',
                'features_json',
                'product_url',
                "{$currencyConfig['prefix']} as usd_prefix",
                "{$currencyConfig['discounted_annually']} as usd_discounted_annually",
                "{$currencyConfig['discounted_biennially']} as usd_discounted_biennially",
                "{$currencyConfig['discounted_triennially']} as usd_discounted_triennially",
                "{$currencyConfig['monthly']} as usd_monthly",
                "{$currencyConfig['annually']} as usd_annually",
                "{$currencyConfig['biennially']} as usd_biennially",
                "{$currencyConfig['triennially']} as usd_triennially",
                DB::raw("'{$currencyConfig['url_param']}' as url_curr_id")
            )
            ->where('slug', 'woocommerce-hosting')
            ->get();

        $blogs = DB::table('blogs')
            // ->where('type', 'blog')
            ->orderBy('id', 'desc') // or 'created_at'
            ->limit(4)
            ->get();
        return view('hosting.woocommerce', compact('data', 'blogs'));
    }

    public function cloud()
    {
        return view('hosting.cloud');
    }

    public function vps(Request $request)
    {
        $currency = session('currency', 'USD');

        $currencyMap = [
            'EUR' => [
                'prefix' => 'eur_prefix',
                'discounted_quaterly' => 'eur_discounted_quaterly',
                'discounted_semiannually' => 'eur_discounted_semiannually',
                'discounted_annually' => 'eur_discounted_annually',
                'discounted_biennially' => 'eur_discounted_biennially',
                'discounted_triennially' => 'eur_discounted_triennially',
                'quaterly' => 'eur_quarterly',
                'semiannually' => 'eur_semiannually',
                'monthly' => 'eur_monthly',
                'annually' => 'eur_annually',
                'biennially' => 'eur_biennially',
                'triennially' => 'eur_triennially',
                'url_param' => '?currency=3'
            ],
            'AUD' => [
                'prefix' => 'aud_prefix',
                'discounted_quaterly' => 'aud_discounted_quaterly',
                'discounted_semiannually' => 'aud_discounted_semiannually',
                'discounted_annually' => 'aud_discounted_annually',
                'discounted_biennially' => 'aud_discounted_biennially',
                'discounted_triennially' => 'aud_discounted_triennially',
                'quaterly' => 'aud_quarterly',
                'semiannually' => 'aud_semiannually',
                'monthly' => 'aud_monthly',
                'annually' => 'aud_annually',
                'biennially' => 'aud_biennially',
                'triennially' => 'aud_triennially',
                'url_param' => '?currency=4'
            ],
            'INR' => [
                'prefix' => 'inr_prefix',
                'discounted_quaterly' => 'inr_discounted_quaterly',
                'discounted_semiannually' => 'inr_discounted_semiannually',
                'discounted_annually' => 'inr_discounted_annually',
                'discounted_biennially' => 'inr_discounted_biennially',
                'discounted_triennially' => 'inr_discounted_triennially',
                'quaterly' => 'inr_quarterly',
                'semiannually' => 'inr_semiannually',
                'monthly' => 'inr_monthly',
                'annually' => 'inr_annually',
                'biennially' => 'inr_biennially',
                'triennially' => 'inr_triennially',
                'url_param' => '?currency=2'
            ],
            'AED' => [
                'prefix' => 'aed_prefix',
                'discounted_quaterly' => 'aed_discounted_quaterly',
                'discounted_semiannually' => 'aed_discounted_semiannually',
                'discounted_annually' => 'aed_discounted_annually',
                'discounted_biennially' => 'aed_discounted_biennially',
                'discounted_triennially' => 'aed_discounted_triennially',
                'quaterly' => 'aed_quarterly',
                'semiannually' => 'aed_semiannually',
                'monthly' => 'aed_monthly',
                'annually' => 'aed_annually',
                'biennially' => 'aed_biennially',
                'triennially' => 'aed_triennially',
                'url_param' => '?currency=6'
            ],
            'USD' => [
                'prefix' => 'usd_prefix',
                'discounted_quaterly' => 'usd_discounted_quaterly',
                'discounted_semiannually' => 'usd_discounted_semiannually',
                'discounted_annually' => 'usd_discounted_annually',
                'discounted_biennially' => 'usd_discounted_biennially',
                'discounted_triennially' => 'usd_discounted_triennially',
                'quaterly' => 'usd_quarterly',
                'semiannually' => 'usd_semiannually',
                'monthly' => 'usd_monthly',
                'annually' => 'usd_annually',
                'biennially' => 'usd_biennially',
                'triennially' => 'usd_triennially',
                'url_param' => '?currency=1'
            ]
        ];

        $currencyConfig = $currencyMap[$currency] ?? $currencyMap['USD'];

        $data = DB::table('plans')
            ->select(
                'id',
                'name',
                'slug2',
                'features_json',
                'product_url',
                "{$currencyConfig['prefix']} as usd_prefix",
                "{$currencyConfig['discounted_quaterly']} as usd_discounted_quaterly",
                "{$currencyConfig['discounted_semiannually']} as usd_discounted_semiannually",
                "{$currencyConfig['discounted_annually']} as usd_discounted_annually",
                "{$currencyConfig['discounted_biennially']} as usd_discounted_biennially",
                "{$currencyConfig['discounted_triennially']} as usd_discounted_triennially",
                "{$currencyConfig['quaterly']} as usd_quarterly",
                "{$currencyConfig['semiannually']} as usd_semiannually",
                "{$currencyConfig['monthly']} as usd_monthly",
                "{$currencyConfig['annually']} as usd_annually",
                "{$currencyConfig['biennially']} as usd_biennially",
                "{$currencyConfig['triennially']} as usd_triennially",
                DB::raw("'{$currencyConfig['url_param']}' as url_curr_id")
            )
            ->where('slug', 'vps-hosting')
            ->get();
        $blogs = DB::table('blogs')
            //  ->where('type', 'blog')
            ->orderBy('id', 'desc') // or 'created_at'
            ->limit(4)
            ->get();
        return view('hosting.vps', compact('data', 'blogs'));
    }

    public function dedicated(Request $request)
    {
        $currency = session('currency', 'USD');

        $currencyMap = [
            'EUR' => [
                'prefix' => 'eur_prefix',
                'discounted_quaterly' => 'eur_discounted_quaterly',
                'discounted_semiannually' => 'eur_discounted_semiannually',
                'discounted_annually' => 'eur_discounted_annually',
                'discounted_biennially' => 'eur_discounted_biennially',
                'discounted_triennially' => 'eur_discounted_triennially',
                'quaterly' => 'eur_quarterly',
                'semiannually' => 'eur_semiannually',
                'monthly' => 'eur_monthly',
                'annually' => 'eur_annually',
                'biennially' => 'eur_biennially',
                'triennially' => 'eur_triennially',
                'url_param' => '?currency=3'
            ],
            'AUD' => [
                'prefix' => 'aud_prefix',
                'discounted_quaterly' => 'aud_discounted_quaterly',
                'discounted_semiannually' => 'aud_discounted_semiannually',
                'discounted_annually' => 'aud_discounted_annually',
                'discounted_biennially' => 'aud_discounted_biennially',
                'discounted_triennially' => 'aud_discounted_triennially',
                'quaterly' => 'aud_quarterly',
                'semiannually' => 'aud_semiannually',
                'monthly' => 'aud_monthly',
                'annually' => 'aud_annually',
                'biennially' => 'aud_biennially',
                'triennially' => 'aud_triennially',
                'url_param' => '?currency=4'
            ],
            'INR' => [
                'prefix' => 'inr_prefix',
                'discounted_quaterly' => 'inr_discounted_quaterly',
                'discounted_semiannually' => 'inr_discounted_semiannually',
                'discounted_annually' => 'inr_discounted_annually',
                'discounted_biennially' => 'inr_discounted_biennially',
                'discounted_triennially' => 'inr_discounted_triennially',
                'quaterly' => 'inr_quarterly',
                'semiannually' => 'inr_semiannually',
                'monthly' => 'inr_monthly',
                'annually' => 'inr_annually',
                'biennially' => 'inr_biennially',
                'triennially' => 'inr_triennially',
                'url_param' => '?currency=2'
            ],
            'AED' => [
                'prefix' => 'aed_prefix',
                'discounted_quaterly' => 'aed_discounted_quaterly',
                'discounted_semiannually' => 'aed_discounted_semiannually',
                'discounted_annually' => 'aed_discounted_annually',
                'discounted_biennially' => 'aed_discounted_biennially',
                'discounted_triennially' => 'aed_discounted_triennially',
                'quaterly' => 'aed_quarterly',
                'semiannually' => 'aed_semiannually',
                'monthly' => 'aed_monthly',
                'annually' => 'aed_annually',
                'biennially' => 'aed_biennially',
                'triennially' => 'aed_triennially',
                'url_param' => '?currency=6'
            ],
            'USD' => [
                'prefix' => 'usd_prefix',
                'discounted_quaterly' => 'usd_discounted_quaterly',
                'discounted_semiannually' => 'usd_discounted_semiannually',
                'discounted_annually' => 'usd_discounted_annually',
                'discounted_biennially' => 'usd_discounted_biennially',
                'discounted_triennially' => 'usd_discounted_triennially',
                'quaterly' => 'usd_quarterly',
                'semiannually' => 'usd_semiannually',
                'monthly' => 'usd_monthly',
                'annually' => 'usd_annually',
                'biennially' => 'usd_biennially',
                'triennially' => 'usd_triennially',
                'url_param' => '?currency=1'
            ]
        ];

        $currencyConfig = $currencyMap[$currency] ?? $currencyMap['USD'];

        $data = DB::table('plans')
            ->select(
                'id',
                'name',
                'slug2',
                'features_json',
                'product_url',
                "{$currencyConfig['prefix']} as usd_prefix",
                "{$currencyConfig['discounted_quaterly']} as usd_discounted_quaterly",
                "{$currencyConfig['discounted_semiannually']} as usd_discounted_semiannually",
                "{$currencyConfig['discounted_annually']} as usd_discounted_annually",
                "{$currencyConfig['discounted_biennially']} as usd_discounted_biennially",
                "{$currencyConfig['discounted_triennially']} as usd_discounted_triennially",
                "{$currencyConfig['quaterly']} as usd_quarterly",
                "{$currencyConfig['semiannually']} as usd_semiannually",
                "{$currencyConfig['monthly']} as usd_monthly",
                "{$currencyConfig['annually']} as usd_annually",
                "{$currencyConfig['biennially']} as usd_biennially",
                "{$currencyConfig['triennially']} as usd_triennially",
                DB::raw("'{$currencyConfig['url_param']}' as url_curr_id")
            )
            ->where('slug', 'dedicated-server')
            ->get();
        $blogs = DB::table('blogs')
            // ->where('type', 'blog')
            ->orderBy('id', 'desc') // or 'created_at'
            ->limit(4)
            ->get();
        return view('hosting.dedicated', compact('data', 'blogs'));
    }

    public function nodejs(Request $request)
    {
        $currency = session('currency', 'USD');

        $currencyMap = [
            'EUR' => [
                'prefix' => 'eur_prefix',
                'discounted_annually' => 'eur_discounted_annually',
                'discounted_biennially' => 'eur_discounted_biennially',
                'discounted_triennially' => 'eur_discounted_triennially',
                'monthly' => 'eur_monthly',
                'annually' => 'eur_annually',
                'biennially' => 'eur_biennially',
                'triennially' => 'eur_triennially',
                'url_param' => '?currency=3'
            ],
            'AUD' => [
                'prefix' => 'aud_prefix',
                'discounted_annually' => 'aud_discounted_annually',
                'discounted_biennially' => 'aud_discounted_biennially',
                'discounted_triennially' => 'aud_discounted_triennially',
                'monthly' => 'aud_monthly',
                'annually' => 'aud_annually',
                'biennially' => 'aud_biennially',
                'triennially' => 'aud_triennially',
                'url_param' => '?currency=4'
            ],
            'INR' => [
                'prefix' => 'inr_prefix',
                'discounted_annually' => 'inr_discounted_annually',
                'discounted_biennially' => 'inr_discounted_biennially',
                'discounted_triennially' => 'inr_discounted_triennially',
                'monthly' => 'inr_monthly',
                'annually' => 'inr_annually',
                'biennially' => 'inr_biennially',
                'triennially' => 'inr_triennially',
                'url_param' => '?currency=2'
            ],
            'AED' => [
                'prefix' => 'aed_prefix',
                'discounted_annually' => 'aed_discounted_annually',
                'discounted_biennially' => 'aed_discounted_biennially',
                'discounted_triennially' => 'aed_discounted_triennially',
                'monthly' => 'aed_monthly',
                'annually' => 'aed_annually',
                'biennially' => 'aed_biennially',
                'triennially' => 'aed_triennially',
                'url_param' => '?currency=6'
            ],
            'USD' => [
                'prefix' => 'usd_prefix',
                'discounted_annually' => 'usd_discounted_annually',
                'discounted_biennially' => 'usd_discounted_biennially',
                'discounted_triennially' => 'usd_discounted_triennially',
                'monthly' => 'usd_monthly',
                'annually' => 'usd_annually',
                'biennially' => 'usd_biennially',
                'triennially' => 'usd_triennially',
                'url_param' => '?currency=1'
            ]
        ];

        $currencyConfig = $currencyMap[$currency] ?? $currencyMap['USD'];

        $data = DB::table('plans')
            ->select(
                'id',
                'name',
                'slug2',
                'features_json',
                'product_url',
                "{$currencyConfig['prefix']} as usd_prefix",
                "{$currencyConfig['discounted_annually']} as usd_discounted_annually",
                "{$currencyConfig['discounted_biennially']} as usd_discounted_biennially",
                "{$currencyConfig['discounted_triennially']} as usd_discounted_triennially",
                "{$currencyConfig['monthly']} as usd_monthly",
                "{$currencyConfig['annually']} as usd_annually",
                "{$currencyConfig['biennially']} as usd_biennially",
                "{$currencyConfig['triennially']} as usd_triennially",
                DB::raw("'{$currencyConfig['url_param']}' as url_curr_id")
            )
            ->where('slug', 'nodejs-hosting')
            ->get();
        $blogs = DB::table('blogs')
            // ->where('type', 'blog')
            ->orderBy('id', 'desc') // or 'created_at'
            ->limit(4)
            ->get();
        return view('hosting.nodejs', compact('data', 'blogs'));
    }

    public function reseller(Request $request)
    {
        $currency = session('currency', 'USD');

        $currencyMap = [
            'EUR' => [
                'prefix' => 'eur_prefix',
                'discounted_annually' => 'eur_discounted_annually',
                'discounted_biennially' => 'eur_discounted_biennially',
                'discounted_triennially' => 'eur_discounted_triennially',
                'monthly' => 'eur_monthly',
                'annually' => 'eur_annually',
                'biennially' => 'eur_biennially',
                'triennially' => 'eur_triennially',
                'url_param' => '?currency=3'
            ],
            'AUD' => [
                'prefix' => 'aud_prefix',
                'discounted_annually' => 'aud_discounted_annually',
                'discounted_biennially' => 'aud_discounted_biennially',
                'discounted_triennially' => 'aud_discounted_triennially',
                'monthly' => 'aud_monthly',
                'annually' => 'aud_annually',
                'biennially' => 'aud_biennially',
                'triennially' => 'aud_triennially',
                'url_param' => '?currency=4'
            ],
            'INR' => [
                'prefix' => 'inr_prefix',
                'discounted_annually' => 'inr_discounted_annually',
                'discounted_biennially' => 'inr_discounted_biennially',
                'discounted_triennially' => 'inr_discounted_triennially',
                'monthly' => 'inr_monthly',
                'annually' => 'inr_annually',
                'biennially' => 'inr_biennially',
                'triennially' => 'inr_triennially',
                'url_param' => '?currency=2'
            ],
            'AED' => [
                'prefix' => 'aed_prefix',
                'discounted_annually' => 'aed_discounted_annually',
                'discounted_biennially' => 'aed_discounted_biennially',
                'discounted_triennially' => 'aed_discounted_triennially',
                'monthly' => 'aed_monthly',
                'annually' => 'aed_annually',
                'biennially' => 'aed_biennially',
                'triennially' => 'aed_triennially',
                'url_param' => '?currency=6'
            ],
            'USD' => [
                'prefix' => 'usd_prefix',
                'discounted_annually' => 'usd_discounted_annually',
                'discounted_biennially' => 'usd_discounted_biennially',
                'discounted_triennially' => 'usd_discounted_triennially',
                'monthly' => 'usd_monthly',
                'annually' => 'usd_annually',
                'biennially' => 'usd_biennially',
                'triennially' => 'usd_triennially',
                'url_param' => '?currency=1'
            ]
        ];

        $currencyConfig = $currencyMap[$currency] ?? $currencyMap['USD'];

        $data = DB::table('plans')
            ->select(
                'id',
                'name',
                'slug2',
                'features_json',
                'product_url',
                "{$currencyConfig['prefix']} as usd_prefix",
                "{$currencyConfig['discounted_annually']} as usd_discounted_annually",
                "{$currencyConfig['discounted_biennially']} as usd_discounted_biennially",
                "{$currencyConfig['discounted_triennially']} as usd_discounted_triennially",
                "{$currencyConfig['monthly']} as usd_monthly",
                "{$currencyConfig['annually']} as usd_annually",
                "{$currencyConfig['biennially']} as usd_biennially",
                "{$currencyConfig['triennially']} as usd_triennially",
                DB::raw("'{$currencyConfig['url_param']}' as url_curr_id")
            )
            ->where('slug', 'reseller-hosting')
            ->get();
        $blogs = DB::table('blogs')
            // ->where('type', 'blog')
            ->orderBy('id', 'desc') // or 'created_at'
            ->limit(4)
            ->get();
        return view('hosting.reseller', compact('data', 'blogs'));
    }

    public function compare()
    {
        return view('hosting.compare');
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
