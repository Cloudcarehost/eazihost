@php 
$startingPrice = null; 
$maxDiscount = 0; 
$currencyPrefix = '$'; 
foreach($data as $plan) { 
    $price = null; 
    $discount = 0; 
    if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { 
        $price = $plan->usd_triennially / 36; 
        $discount = $plan->usd_discounted_triennially ?? 0; 
    } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { 
        $price = $plan->usd_biennially / 24; 
        $discount = $plan->usd_discounted_biennially ?? 0; 
    } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { 
        $price = $plan->usd_annually / 12; 
        $discount = $plan->usd_discounted_annually ?? 0; 
    } elseif (isset($plan->usd_semiannually) && $plan->usd_semiannually > 0) { 
        $price = $plan->usd_semiannually / 6; 
        $discount = $plan->usd_discounted_semiannually ?? 0; 
    } elseif (isset($plan->usd_quarterly) && $plan->usd_quarterly > 0) { 
        $price = $plan->usd_quarterly / 3; 
        $discount = $plan->usd_discounted_quaterly ?? 0; 
    } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { 
        $price = $plan->usd_monthly; 
        $discount = 0; 
    } 
    if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { 
        $startingPrice = $price; 
        $maxDiscount = $discount; 
        $currencyPrefix = $plan->usd_prefix; 
    } 
} 
@endphp

<x-hosting-layout title="Start Your Own Web Hosting Business with Reseller Hosting" description="Launch a white-label hosting business with WHM, cPanel, scalable resources, and cloudcarehost infrastructure behind your brand.">
@section('title', 'Reseller Hosting | Launch Your Own Hosting Business')
@section('meta_description', 'Start your own hosting business with powerful reseller hosting. Sell hosting under your brand, manage clients with ease & grow recurring revenue.')
@section('meta_keywords', 'reseller hosting, white label reseller hosting, start hosting business, WHM cPanel reseller, sell web hosting, cloudcarehost reseller')
@section('meta_author', 'cloudcarehost')

<style>
    html { scroll-behavior: smooth; }
    .rs-spine { position: relative; }
    .rs-spine::before {
        content: '';
        position: absolute;
        left: 1.15rem;
        top: 0.5rem;
        bottom: 0.5rem;
        width: 2px;
        background: linear-gradient(to bottom, #0ea5e9, #bae6fd);
    }
    @media (min-width: 768px) {
        .rs-spine::before { left: 50%; transform: translateX(-1px); }
    }
    .rs-step-num {
        width: 2.35rem;
        height: 2.35rem;
        border-radius: 999px;
        background: #0ea5e9;
        color: #fff;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1;
        box-shadow: 0 0 0 6px #fff;
        flex-shrink: 0;
    }
    .rs-growth {
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    @media (min-width: 768px) {
        .rs-growth { flex-direction: row; align-items: stretch; }
        .rs-growth-item { flex: 1; }
        .rs-growth-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            width: 100%;
            height: 3px;
            background: #bae6fd;
            z-index: 0;
        }
    }
    .discount-badge.hidden { display: none !important; }
</style>

@php
    $startingPrice = null;
    $maxDiscount = 0;
    $currencyPrefix = '$';
    foreach($data as $plan) {
        $price = null;
        $discount = 0;
        if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) {
            $price = $plan->usd_triennially / 36;
            $discount = $plan->usd_discounted_triennially ?? 0;
        } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) {
            $price = $plan->usd_biennially / 24;
            $discount = $plan->usd_discounted_biennially ?? 0;
        } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) {
            $price = $plan->usd_annually / 12;
            $discount = $plan->usd_discounted_annually ?? 0;
        } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) {
            $price = $plan->usd_monthly;
            $discount = 0;
        }
        if ($price !== null && ($startingPrice === null || $price < $startingPrice)) {
            $startingPrice = $price;
            $maxDiscount = $discount;
            $currencyPrefix = $plan->usd_prefix;
        }
    }
@endphp

{{-- 1. HERO — branded storefront mock, not a standard two-column vector --}}
<section class="bg-hero-gradient relative border-b border-sky-100">
    <div class="container max-w-screen-xl mx-auto px-4 py-10 md:py-12 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 text-center lg:text-left">
                <h1 class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span> White-Label Reseller Hosting</h1> <h2 class="text-4xl md:text-5xl lg:text-[3.25rem] font-extrabold font-poppins text-gray-900 leading-[1.15] mb-5">
                    Build Your Hosting Business with Reseller Hosting
                </h2>
                <p class="text-lg text-gray-600 mb-8 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Build and grow your own hosting brand with reliable reseller hosting from cloudcarehost. Get the resources, control, and hosting infrastructure you need to offer professional web hosting plans to your customers under your own brand.
                </p>
                @if($startingPrice !== null)
                <div class="mb-8">
                    <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
                    <div class="text-4xl font-extrabold text-gray-900 font-poppins">
                        <div class="flex items-center justify-center lg:justify-start gap-3">
                            <div class="hero-price-container">
                                <span class="hero-currency">{!! $currencyPrefix !!}</span><span class="hero-price">{{ number_format($startingPrice, 2) }}</span><span class="text-lg text-gray-500 font-normal">/mo</span>
                            </div>
                            <div class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center text-sm font-bold text-red-600 bg-red-50 px-2 py-1 rounded">
                                Save <span class="hero-discount-percent ml-1">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                <div class="flex justify-center lg:justify-start mb-8">
                    <a href="#plansData" class="cch-btn cch-btn-lg">Start Reselling Hosting</a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <x-site-image media-key="reseller-hosting.hero.primary" id="hero"
                    class="w-full max-h-[480px] object-contain animate-float" loading="eager">
                <div class="bg-white rounded-[1.75rem] border border-sky-100 shadow-[0_24px_60px_rgba(14,165,233,0.12)] overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-3 bg-slate-900 text-white">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                            <span class="text-sm font-bold tracking-wide">YOURBRAND.host</span>
                        </div>
                        <span class="text-[10px] uppercase tracking-widest text-sky-300 font-semibold">Client portal</span>
                    </div>
                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between text-xs text-gray-400 font-semibold uppercase tracking-wider px-1">
                            <span>Package</span><span>Accounts</span>
                        </div>
                        @foreach([['Starter Sites', '18 live'], ['Business Plus', '9 live'], ['Agency Bundle', '4 live']] as $row)
                        <div class="flex items-center justify-between rounded-xl bg-sky-50/70 border border-sky-100 px-4 py-3">
                            <div>
                                <p class="font-bold text-gray-900 text-sm">{{ $row[0] }}</p>
                                <p class="text-xs text-gray-500">Sold under your brand</p>
                            </div>
                            <span class="text-sky-600 font-bold text-sm">{{ $row[1] }}</span>
                        </div>
                        @endforeach
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs text-gray-500">WHM · cPanel · Private NS</span>
                            <span class="text-xs font-bold text-emerald-600">Online</span>
                        </div>
                    </div>
                </div>
                </x-site-image>
            </div>
        </div>
    </div>
</section>

{{-- 2. TRUST STRIP --}}
<section class="hosting-trust-strip">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="hosting-trust-box">
            <div class="hosting-trust-grid">
                <div class="hosting-trust-item"><i class="fas fa-cogs"></i><span>WHM + cPanel included</span></div>
                <div class="hosting-trust-item"><i class="fas fa-tag"></i><span>100% white-label branding</span></div>
                <div class="hosting-trust-item"><i class="fas fa-server"></i><span>99.9% uptime target</span></div>
                <div class="hosting-trust-item"><i class="fas fa-globe"></i><span>Private name servers</span></div>
                <div class="hosting-trust-item"><i class="fas fa-headset"></i><span>24/7 human support</span></div>
            </div>
        </div>
    </div>
</section>

{{-- 3. PLANS --}}
<section id="plansData" class="py-16 lg:py-20" class="bg-white">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4">Choose the Right Reseller Hosting Plan for Your Business</h2>
            <p class="text-gray-600 text-lg">Flexible reseller hosting plans with the resources, performance, and control you need to build and grow your hosting business.</p>
        </div>
        <div class="flex justify-center mb-10">
            <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
                @include('components.billing-cycle-buttons')
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($data as $plan)
            <div class="plan-card flex flex-col relative h-full bg-white rounded-2xl p-6 shadow-md hover:shadow-xl border border-gray-100" data-plan="{{ $plan->slug2 ?? '' }}" style="background-color: #ffffff !important;">
                @if(!empty($plan->is_featured) && !empty($plan->badge_text))
                <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                    <span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">{{ $plan->badge_text }}</span>
                </div>
                @endif
                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
                <div class="plan-price-row">
                    <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span class="plan-price-suffix">/mo</span>
                </div>
                <div class="discount-badge hidden">Save <span class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%</div>
                <p class="plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
                <div class="original-price" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
                <ul class="text-left space-y-4 mb-8 flex-1">
                    @php $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : []; @endphp
                    @if(is_array($features))
                        @foreach($features as $feature)
                        <li><i class="fas fa-check text-green-500 mr-2"></i> {{ $feature }}</li>
                        @endforeach
                    @endif
                </ul>
                <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="w-full clay-btn py-4 text-white">Select Plan</a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. WHAT IS RESELLER HOSTING — vertical process spine --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-5">What Is Reseller Hosting, and How Does It Work?</h2>
            <p class="text-lg text-gray-600 leading-relaxed">
                Reseller hosting lets you buy hosting resources from a hosting provider and offer them to your own customers under your brand. You can create hosting packages, manage separate customer accounts, set your own pricing, and build hosting services around your business.
            </p>
            <p class="text-lg text-gray-600 leading-relaxed mt-4">
                cloudcarehost provides the underlying hosting infrastructure, while you manage the customer-facing side of your hosting business. This makes reseller hosting a practical choice for web designers, developers, digital agencies, entrepreneurs, and businesses looking to add hosting to their existing services.
            </p>
        </div>
        @php
            $flow = [
                ['title' => 'Get Your Reseller Resources', 'desc' => 'Choose a reseller hosting plan with the storage, bandwidth, and other resources that fit your business requirements.'],
                ['title' => 'Create Your Hosting Packages', 'desc' => 'Divide your available resources into hosting plans based on the needs of your customers. You can create different packages for websites of different sizes and requirements.'],
                ['title' => 'Set Up Customer Accounts', 'desc' => 'Create individual hosting accounts for your customers and manage their resources separately from your reseller control panel.'],
                ['title' => 'Sell Under Your Brand', 'desc' => 'Present your hosting services using your own business name, pricing, and customer experience. Your customers can purchase hosting as a service from your brand.'],
                ['title' => 'Grow Your Hosting Business', 'desc' => 'As your customer base grows, you can manage more accounts and expand your hosting offerings according to your business needs.'],
            ];
        @endphp
        <ol class="max-w-2xl mx-auto relative pl-14 md:pl-16">
            <span class="absolute left-[1.15rem] top-3 bottom-0 w-0.5 bg-gradient-to-b from-sky-500 to-sky-100" aria-hidden="true"></span>
            @foreach($flow as $i => $item)
            <li class="relative pb-10 last:pb-0">
                <span class="rs-step-num absolute scale-[0.85] md:scale-100 -left-[3.7rem] md:-left-16 top-0">{{ $i + 1 }}</span>
                <p class="font-bold text-gray-900 text-lg md:text-xl">{{ $item['title'] }}</p>
                <p class="text-gray-600 mt-2">{{ $item['desc'] }}</p>
            </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 5. WHY CHOOSE — numbered manifesto rows, not a 6-card grid --}}
<section class="bg-sky-50/60 py-16 lg:py-20 border-y border-sky-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-12 max-w-3xl">Build a Hosting Business Without Managing Servers</h2>
        <div class="divide-y divide-sky-100 bg-white rounded-3xl border border-sky-100 overflow-hidden">
            @foreach([
                ['01', 'Start Without Infrastructure Investment', 'Use ready-to-deploy hosting infrastructure instead of building your own server environment. You can start offering hosting services with the resources included in your reseller plan.'],
                ['02', 'Create Your Own Hosting Brand', 'Present hosting as a natural part of your business. Build your packages around your brand name, service experience, and the customers you serve.'],
                ['03', 'Set Your Own Hosting Prices', 'Create packages and pricing that suit your business model. You have the flexibility to decide how you structure your hosting services and what you offer in each plan.'],
                ['04', 'Manage Multiple Clients from One Platform', 'Keep your customer hosting accounts organized from a central reseller environment. Create, manage, and maintain separate hosting accounts as your client base grows.'],
                ['05', 'Scale as Your Business Grows', 'Start with a plan that matches your current requirements and expand your hosting resources as your business gains more customers and websites.'],
                ['06', 'Focus on Customers, Not Server Hardware', 'Spend more time building customer relationships, improving your services, and growing your business while the hosting infrastructure is managed by your hosting provider.'],
            ] as $row)
            <div class="grid grid-cols-12 gap-4 px-6 md:px-10 py-7 items-start hover:bg-sky-50/50 transition-colors">
                <span class="col-span-12 md:col-span-1 font-black text-sky-400 text-2xl leading-none mb-2 md:mb-0">{{ $row[0] }}</span>
                <div class="col-span-12 md:col-span-11 md:grid md:grid-cols-5 md:gap-8">
                    <h3 class="md:col-span-2 font-bold text-gray-900 text-lg mb-2 md:mb-0">{{ $row[1] }}</h3>
                    <p class="md:col-span-3 text-gray-600">{{ $row[2] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. WHITE-LABEL — brand kit + comparison table --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4 max-w-3xl">Build Your Own Hosting Brand with White-Label Reseller Hosting</h2>
        <p class="text-gray-600 text-lg mb-12 max-w-2xl">Clients see your company, not ours. That is the difference between referring traffic and running a hosting line of business.</p>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-6">What White Label Can Help You Control</h3>
                <ul class="space-y-4">
                    @foreach([
                        ['Your hosting packages', 'Create plans based on the resources and services your customers need.'],
                        ['Your service pricing', 'Set pricing that fits your business model and target market.'],
                        ['Your client relationships', 'Communicate directly with customers and manage their hosting services as part of your business.'],
                        ['Your hosting brand', 'Build recognition around your own business name instead of presenting another hosting company as the service provider.'],
                        ['Your business identity', 'Give your hosting services a consistent look and experience that matches your existing brand.'],
                        ['Private name servers', 'Use private name servers to create a more branded hosting experience for your customers.']
                    ] as $item)
                    <li class="flex items-start gap-3 bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <span class="w-1.5 h-full min-h-[30px] bg-sky-500 rounded-full shrink-0"></span>
                        <div>
                            <span class="font-bold text-gray-900 block mb-1">{{ $item[0] }}</span>
                            <span class="text-sm text-gray-600 leading-relaxed">{{ $item[1] }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-3xl bg-slate-900 text-white p-8">
                <p class="text-[11px] uppercase tracking-[0.2em] text-sky-300 mb-3">Brand preview</p>
                <p class="text-2xl font-extrabold mb-2">Northline Hosting</p>
                <p class="text-slate-400 text-sm mb-6">ns1.northlinehosting.com · ns2.northlinehosting.com</p>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between border-b border-white/10 pb-2"><span>Invoice from</span><span class="font-semibold">Northline, not cloudcarehost</span></div>
                    <div class="flex justify-between border-b border-white/10 pb-2"><span>Support channel</span><span class="font-semibold">Your team first</span></div>
                    <div class="flex justify-between"><span>Client dashboard</span><span class="font-semibold">Your brand experience</span></div>
                </div>
            </div>
        </div>

        <h3 class="text-xl font-bold text-gray-900 mb-4">Traditional Affiliate Model vs White-Label Reseller Hosting</h3>
        <p class="text-gray-600 mb-6 max-w-3xl">The two models serve different business goals. An affiliate model is primarily designed for referring customers to another hosting provider, while white-label reseller hosting gives you greater control over the hosting service you offer.</p>
        <div class="overflow-x-auto rounded-2xl border border-slate-200">
            <table class="w-full text-left text-sm min-w-[640px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-5 py-4 font-bold text-gray-500 w-1/2">Traditional Affiliate Model</th>
                        <th class="px-5 py-4 font-bold text-sky-700 bg-sky-50 w-1/2">White-Label Reseller Hosting</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['Refer customers to another hosting provider.', 'Sell hosting as part of your own business'],
                        ['Earn through referral commissions.', 'Set your own hosting prices'],
                        ['Customers purchase directly from the provider', 'You manage the customer relationship.'],
                        ['The provider owns the customer-facing service', 'Build your own hosting service experience.'],
                        ['Limited control over branding', 'Present hosting under your own brand'],
                        ['Focus on generating referrals', 'Build a recurring hosting service']
                    ] as $row)
                    <tr>
                        <td class="px-5 py-4 text-gray-500">{{ $row[0] }}</td>
                        <td class="px-5 py-4 text-gray-900 font-medium bg-sky-50/40">{{ $row[1] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- 7. WHM + CPANEL — dual console mock --}}
<section class="bg-slate-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-12 text-center">Manage Your Reseller Hosting Business with cPanel &amp; WHM</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden">
                <div class="bg-slate-800 text-white px-5 py-3 flex items-center justify-between">
                    <span class="font-mono text-sm">WHM · Reseller</span>
                    <span class="text-[10px] uppercase tracking-widest text-sky-300">Admin</span>
                </div>
                <div class="p-7">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">WHM for Reseller Management</h3>
                    <p class="text-sm text-gray-500 mb-5">Use WHM to:</p>
                    <ul class="space-y-3 text-gray-700">
                        @foreach([
                            ['Create client accounts', 'Set up separate hosting accounts for each customer.'],
                            ['Create hosting packages', 'Build packages with defined storage, bandwidth, and account resources.'],
                            ['Allocate resources', 'Assign resources according to the requirements of each hosting package.'],
                            ['Manage account access', 'Manage individual customer accounts and their hosting services from WHM.'],
                            ['Monitor account usage', 'Keep track of resource usage across the accounts you manage.'],
                            ['Manage hosting services', 'Maintain your reseller environment through a centralized management interface.']
                        ] as $item)
                        <li class="flex gap-3 items-start">
                            <span class="font-mono text-sky-500 text-xs mt-1 shrink-0">WHM&gt;</span>
                            <div>
                                <span class="font-bold block text-gray-800">{{ $item[0] }}</span>
                                <span class="text-xs text-gray-500">{{ $item[1] }}</span>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden">
                <div class="bg-sky-600 text-white px-5 py-3 flex items-center justify-between">
                    <span class="font-mono text-sm">cPanel · Client</span>
                    <span class="text-[10px] uppercase tracking-widest text-sky-100">End user</span>
                </div>
                <div class="p-7">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">cPanel for Your Clients</h3>
                    <p class="text-sm text-gray-500 mb-5">They can manage:</p>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach([
                            ['Files', 'Upload, organize, and manage website files.'],
                            ['Domains', 'Add and manage domains and related hosting settings.'],
                            ['Email Accounts', 'Create professional email addresses and manage mail settings.'],
                            ['Databases', 'Create and manage databases required by their websites and applications.'],
                            ['SSL', 'Manage SSL certificates and website security settings.'],
                            ['Backups', 'Access available backup and restoration tools for their hosting account.'],
                            ['Applications', 'Manage supported website applications and hosting configurations.']
                        ] as $item)
                        <div class="rounded-xl bg-sky-50 border border-sky-100 p-3">
                            <h4 class="text-sm font-bold text-gray-900 mb-1">{{ $item[0] }}</h4>
                            <p class="text-xs text-gray-500 leading-snug">{{ $item[1] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 8. PERFORMANCE — infrastructure stack --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4">Reliable Hosting Infrastructure for Your Customers</h2>
        <p class="text-gray-600 text-lg mb-10 max-w-3xl">Your customers expect their websites to load smoothly and remain accessible throughout the day. cloudcarehost Reseller Hosting is built on reliable hosting infrastructure designed to deliver the performance and resources your hosting business needs.</p>
        <div class="max-w-3xl mx-auto space-y-3">
            @foreach([
                ['Fast Storage Technology', 'High-speed storage helps websites access files and data efficiently, supporting faster website response times and smoother hosting performance.'],
                ['High-Performance Server Infrastructure', 'Reliable server resources provide a strong foundation for hosting multiple customer websites and applications from your reseller environment.'],
                ['Advanced Caching', 'Caching technology helps serve frequently requested website content more efficiently, contributing to faster page delivery and a smoother visitor experience.'],
                ['Scalable Resources', 'Choose a reseller hosting plan that matches your current business requirements and move to greater resources as your customer portfolio expands.'],
                ['Global Data Centers', 'Strategically located data centers help you select a hosting environment closer to your target customers, supporting better regional connectivity and website performance.'],
            ] as $i => $layer)
            <div class="flex items-center gap-5 rounded-2xl border border-sky-100 bg-gradient-to-r from-sky-50 to-white px-6 py-5" style="margin-left: {{ $i * 12 }}px">
                <span class="text-sky-400 font-black text-sm w-8">L{{ $i + 1 }}</span>
                <div>
                    <h3 class="font-bold text-gray-900">{{ $layer[0] }}</h3>
                    <p class="text-sm text-gray-600">{{ $layer[1] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 9. SECURITY — concentric rings, not 6 cards --}}
<section class="bg-slate-900 text-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins mb-4">Keep Your Customers’ Websites Protected</h2>
        <p class="text-slate-300 text-lg mb-12 max-w-3xl">A dependable hosting business starts with a secure foundation. cloudcarehost Reseller Hosting includes essential security and reliability features that help safeguard customer websites, hosting accounts, and data while supporting a stable hosting environment.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-8">
            @foreach([
                ['Free SSL Certificates', 'Help your customers secure website connections with SSL certificates, providing encrypted communication between their websites and visitors.'],
                ['Malware Protection', 'Security tools help identify and protect hosting environments against common malware threats, helping you maintain a cleaner hosting environment for your customers.'],
                ['Web Application Firewall', 'Add an extra layer of protection for websites by filtering potentially harmful web traffic before it reaches supported applications.'],
                ['DDoS Protection', 'Protection against distributed denial-of-service attacks helps keep hosting infrastructure available when websites receive unwanted traffic.'],
                ['Regular Backups', 'Maintain backup copies of website data so customers have a practical recovery option when they need to restore their hosting content.'],
                ['Server Monitoring', 'Continuous infrastructure monitoring helps identify server-level issues and supports the reliable operation of your reseller hosting environment.'],
            ] as $item)
            <div class="border-l-2 border-sky-400 pl-5">
                <h3 class="font-bold text-lg mb-2">{{ $item[0] }}</h3>
                <p class="text-slate-400 text-sm leading-relaxed">{{ $item[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 10. GROWTH JOURNEY --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-5 text-center">Start Small. Add Customers. Scale Your Hosting Business.</h2>
        <p class="text-center text-gray-600 mb-12 max-w-3xl mx-auto text-lg">Your hosting business can grow at its own pace. Start with the resources that match your current customer base, add new accounts as demand increases, and upgrade your hosting infrastructure when your business reaches the next stage.</p>
        <div class="relative flex flex-col md:flex-row md:items-start gap-6 md:gap-0">
            @foreach([
                ['10 Clients', 'Set up your first customer accounts and establish your hosting services under your own brand.'],
                ['50 Clients', 'Manage a growing customer base with organized hosting packages and centralized account management.'],
                ['100+ Clients', 'Expand your service portfolio as more businesses and website owners choose your hosting plans.'],
                ['Growing Agency', 'Add hosting to your web design, development, digital marketing, or maintenance services and create a broader offering for your clients.'],
                ['Larger Hosting Infrastructure', 'Move to higher resources and larger reseller plans as your customer portfolio and hosting requirements continue to grow.']
            ] as $i => $item)
            <div class="flex-1 relative text-center px-2">
                @if(!$loop->last)
                <div class="hidden md:block absolute top-5 left-1/2 right-0 h-0.5 bg-sky-200"></div>
                @endif
                <div class="relative z-10 mx-auto w-10 h-10 rounded-full bg-sky-500 text-white font-bold flex items-center justify-center mb-3">{{ $i + 1 }}</div>
                <p class="font-bold text-gray-900 mb-1">{{ $item[0] }}</p>
                <p class="text-xs text-gray-500">{{ $item[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. WHO SHOULD USE — constellation of roles --}}
<section class="bg-sky-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4 text-center">Who Should Use Reseller Hosting?</h2>
        <p class="text-gray-600 text-center max-w-3xl mx-auto mb-10 text-lg">Reseller hosting is a practical choice for businesses and professionals who want to offer web hosting as part of their services. It is especially useful when you manage websites for multiple customers and want hosting, website services, and client management under one business.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
            @foreach([
                ['Web Designers', 'Offer hosting alongside website design and give clients a convenient place to host their new websites.'],
                ['Web Development Agencies', 'Add hosting to your development services and manage multiple client websites through a centralized reseller environment.'],
                ['Freelancers', 'Create an additional service offering by providing hosting to website clients without setting up your own server infrastructure.'],
                ['Digital Marketing Agencies', 'Bundle hosting with SEO, website management, advertising, and other digital services to create a more complete client offering.'],
                ['Entrepreneurs', 'Launch a hosting business under your own brand with reseller resources and the tools needed to manage customer accounts.'],
                ['IT Consultants', 'Provide hosting as part of your IT and website services while managing customer accounts from a single reseller platform.']
            ] as $role)
            <div class="bg-white rounded-2xl border border-sky-100 p-6 shadow-sm">
                <h3 class="font-bold text-gray-900 text-lg mb-2">{{ $role[0] }}</h3>
                <p class="text-sm text-gray-600">{{ $role[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 12. COMPARISON TABLE --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4 text-center">Which Hosting Solution Is Right for You?</h2>
        <p class="text-center text-gray-600 mb-8 max-w-3xl mx-auto text-lg">The right hosting solution depends on what you are hosting and how you plan to manage it. Shared hosting is designed for individual websites, reseller hosting is built for businesses managing hosting accounts for customers, and VPS hosting provides dedicated virtual server resources with greater control.</p>
        <div class="overflow-x-auto rounded-2xl border border-slate-200">
            <table class="w-full text-sm text-left min-w-[800px]">
                <thead>
                    <tr class="bg-slate-900 text-white">
                        <th class="px-4 py-4 font-semibold">Feature</th>
                        <th class="px-4 py-4 font-semibold bg-sky-600">Reseller Hosting</th>
                        <th class="px-4 py-4 font-semibold">Shared Hosting</th>
                        <th class="px-4 py-4 font-semibold">VPS Hosting</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['Primary Use', 'Sell and manage hosting for multiple customers', 'Host your own website', 'Host websites and applications with dedicated virtual resources'],
                        ['Best For', 'Agencies, freelancers, entrepreneurs, and hosting businesses', 'Personal websites, blogs, and small business websites', 'Growing websites, applications, and resource-intensive projects'],
                        ['Customer Accounts', 'Create and manage multiple client accounts', 'Typically designed for your own website account', 'Create and manage websites within your VPS environment'],
                        ['Branding', 'Build hosting services under your own brand', 'Provider-branded hosting service', 'Your own server environment and applications'],
                        ['Management', 'WHM with cPanel accounts', 'cPanel or provider control panel', 'VPS control panel or server administration tools'],
                        ['Resource Allocation', 'Allocate resources across customer hosting packages', 'Resources shared within the hosting environment', 'Dedicated virtual CPU, RAM, and storage allocations'],
                        ['Server Control', 'Reseller-level management', 'Limited server-level control', 'Greater server-level control and configuration flexibility'],
                        ['Scalability', 'Expand resources as your customer base grows', 'Suitable for smaller hosting requirements', 'Scale VPS resources based on application needs'],
                        ['Ideal Business Model', 'Recurring hosting services for multiple customers', 'Hosting your own website', 'Managing your own server environment and applications']
                    ] as $row)
                    <tr>
                        <td class="px-4 py-4 font-bold text-gray-900">{{ $row[0] }}</td>
                        <td class="px-4 py-4 text-gray-900 font-medium bg-sky-50">{{ $row[1] }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $row[2] }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $row[3] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-center text-sm text-gray-500 mt-6 max-w-4xl mx-auto">In simple terms: Choose shared hosting when you need hosting for your own website, reseller hosting when you want to provide hosting to your customers, and VPS hosting when you need greater control and dedicated virtual resources for your own websites or applications.</p>
    </div>
</section>

{{-- 13. RESELLER VS OWN SERVER — two ledgers --}}
<section class="bg-slate-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4 text-center">Why Use Reseller Hosting Instead of Managing Your Own Servers?</h2>
        <p class="text-center text-gray-600 mb-10 max-w-3xl mx-auto text-lg">Launching a hosting business is easier when the infrastructure is already in place. With cloudcarehost Reseller Hosting, you can build your hosting brand, create your own plans, and manage customer accounts without taking on the full responsibility of running a server environment.<br><br>Instead of investing your time and budget into server infrastructure, you can put your attention where it matters most: attracting customers, delivering great service, and growing your business.</p>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 rounded-3xl overflow-hidden border border-slate-200">
            <div class="bg-white p-8 md:p-10">
                <p class="text-[11px] font-bold uppercase tracking-widest text-sky-600 mb-5">Reseller Hosting Gives You</p>
                <ul class="space-y-5">
                    @foreach([
                        ['A Cost-Efficient Starting Point', 'Begin your hosting business with a reseller plan and the resources you need to serve your first customers.'],
                        ['Ready Hosting Infrastructure', 'Use an established hosting environment without setting up and maintaining physical server hardware yourself.'],
                        ['Quick Business Setup', 'Create your hosting packages, configure customer accounts, and start offering hosting services through a ready-to-use management platform.'],
                        ['Centralized Management', 'Manage your hosting packages, customer accounts, and allocated resources through WHM from one convenient interface.'],
                        ['Simple Day-to-Day Management', 'Use WHM and cPanel to handle reseller and customer-level hosting tasks without building a server management system from scratch.'],
                        ['Infrastructure Backed by Your Provider', 'Your hosting provider takes care of the underlying infrastructure, giving you more time to focus on your customers and business.']
                    ] as $item)
                    <li class="flex gap-3 items-start text-gray-800">
                        <i class="fas fa-plus text-sky-500 mt-1 shrink-0"></i>
                        <div>
                            <span class="font-bold block">{{ $item[0] }}</span>
                            <span class="text-sm text-gray-600 mt-1 block">{{ $item[1] }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-slate-900 text-white p-8 md:p-10">
                <p class="text-[11px] font-bold uppercase tracking-widest text-sky-300 mb-5">Running Your Own Server Means Managing</p>
                <ul class="space-y-5 text-slate-200">
                    @foreach([
                        ['Server Infrastructure', 'Plan, configure, maintain, and manage your own hosting environment and its supporting systems.'],
                        ['Server Configuration', 'Handle operating systems, software, networking, services, and other technical configurations.'],
                        ['Security & Updates', 'Maintain server security, apply system updates, manage access, and keep hosting services properly configured.'],
                        ['Performance Monitoring', 'Monitor server resources, services, performance, and availability to maintain a dependable hosting environment.'],
                        ['Infrastructure Expenses', 'Budget for hardware or cloud infrastructure, software, networking, storage, backups, and ongoing administration.'],
                        ['Technical Administration', 'Handle system-level tasks that require knowledge of Linux, networking, security, virtualization, and server administration.']
                    ] as $item)
                    <li class="flex gap-3 items-start">
                        <i class="fas fa-minus text-slate-500 mt-1 shrink-0"></i>
                        <div>
                            <span class="font-bold block">{{ $item[0] }}</span>
                            <span class="text-sm text-slate-400 mt-1 block">{{ $item[1] }}</span>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <p class="text-center text-gray-500 mt-8 max-w-2xl mx-auto">For most new hosting businesses, reseller hosting offers a practical way to enter the market while keeping the focus on customers and growth.</p>
    </div>
</section>

{{-- 14. 5 STEPS — staircase --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4">Start Your Hosting Business in 5 Simple Steps</h2>
        <p class="text-gray-600 mb-12 max-w-3xl text-lg">Turn your hosting idea into a service your customers can buy. cloudcarehost gives you the hosting foundation and management tools, while you shape the brand, packages, pricing, and customer experience.</p>
        <div class="space-y-4">
            @foreach([
                ['01', 'Choose Your Reseller Hosting Plan', 'Start with a plan that matches your business goals. Consider the number of websites you want to host, required storage, bandwidth, and the resources you expect your customers to use.'],
                ['02', 'Create Your Hosting Brand', 'Give your hosting service its own identity. Choose your business name, establish your brand presentation, and decide how you want customers to experience your hosting service.'],
                ['03', 'Build Your Hosting Packages', 'Create packages around different customer requirements. Define the resources and features included in each plan, then set pricing that fits your business model.'],
                ['04', 'Add & Manage Customer Accounts', 'Create individual hosting accounts for your customers through WHM. Assign the right package to each account and manage your customer hosting environment from one central platform.'],
                ['05', 'Grow Your Hosting Business', 'Start bringing customers to your hosting service and build long-term relationships. As your customer base expands, increase your hosting resources and introduce packages that support your growing business.'],
            ] as $i => $step)
            <div class="flex flex-col md:flex-row md:items-center gap-4 md:gap-8 rounded-2xl border border-slate-100 bg-slate-50 px-6 py-5" style="margin-left: min({{ $i * 2 }}rem, 6rem)">
                <span class="text-sky-500 font-black uppercase tracking-wider text-sm w-20 shrink-0">{{ $step[0] }}</span>
                <h3 class="font-bold text-gray-900 text-lg md:w-72 shrink-0">{{ $step[1] }}</h3>
                <p class="text-gray-600">{{ $step[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 15. WHY CLOUDCAREHOST — editorial list --}}
<section class="bg-sky-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4">
                <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 sticky top-28">Why Resellers Choose cloudcarehost</h2>
            </div>
            <div class="lg:col-span-8 space-y-8">
                <p class="text-gray-600 mb-8 text-lg">Your hosting business needs more than server space. cloudcarehost gives you the infrastructure, tools, and support to create a hosting service that fits your brand and grows with your customer base.</p>
                @foreach([
                    ['Performance You Can Sell', 'Give your customers a hosting experience built around responsive performance, fast storage, and reliable infrastructure. Offer hosting plans that are ready for the websites and applications your customers rely on.'],
                    ['Infrastructure We Manage', 'cloudcarehost takes care of the underlying hosting infrastructure, so you can spend more time managing your services, serving customers, and building your business.'],
                    ['Built to Scale', 'Start with the resources your business needs today and expand as your customer base grows. Our reseller hosting plans give you room to develop your hosting services over time.'],
                    ['Security-First Hosting', 'Keep customer websites within a hosting environment supported by essential security features, including SSL, malware protection, firewall protection, DDoS protection, backups, and server monitoring.'],
                    ['Human Support', 'Get assistance from a real support team when you need help with your hosting environment. Our team is here to support your hosting operations and help you keep your customer services running smoothly.'],
                    ['Transparent Service', 'Know what you are getting from your hosting plan. Clear resources, straightforward features, and an easy-to-understand hosting environment help you build your services with confidence.'],
                    ['Global Growth Potential', 'Build a hosting brand that can serve customers beyond your local market. With reliable infrastructure and scalable resources, you can develop your hosting business around customers in different regions.'],
                ] as $item)
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $item[0] }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $item[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 16. MIGRATION --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="rounded-[2rem] bg-slate-900 text-white p-8 md:p-14">
            <h2 class="text-3xl md:text-4xl font-extrabold font-poppins mb-4 max-w-3xl">Already Reselling Hosting? Move Your Business to cloudcarehost.</h2>
            <p class="text-slate-300 mb-10 max-w-3xl">Switch your existing hosting business to cloudcarehost with a simple, organized migration process. Our team reviews your current setup, plans the transfer, and helps move eligible accounts to your new reseller environment.</p>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                @foreach([
                    ['Share Your Hosting Details', 'Tell us about your current server, control panel, accounts, domains, and hosting requirements.'],
                    ['Review Your Setup', 'We assess your environment and identify the websites, emails, databases, and accounts ready for migration.'],
                    ['Plan the Migration', 'We prepare the transfer based on your account structure and hosting requirements.'],
                    ['Move Eligible Accounts', 'Your approved hosting accounts and associated data are transferred to cloudcarehost.'],
                    ['Test & Verify', 'Websites, databases, email services, and other key components are checked after migration.'],
                    ['Go Live', 'Complete the required DNS or nameserver updates and start managing your hosting business with cloudcarehost.']
                    ] as $i => $step)
                <li class="flex gap-3 items-start bg-slate-800 p-4 rounded-xl border border-slate-700">
                    <span class="text-sky-400 font-black mt-1">{{ sprintf('%02d', $i + 1) }}</span>
                    <div>
                        <span class="font-bold text-white block mb-1">{{ $step[0] }}</span>
                        <span class="text-sm text-slate-400">{{ $step[1] }}</span>
                    </div>
                </li>
                @endforeach
            </ol>
            <a href="{{ route('website-migration') }}" class="inline-block bg-[#0EA5E9] hover:bg-[#0284c7] text-white font-bold px-8 py-3.5 rounded-xl border border-[#0EA5E9]">Talk to Our Migration Team</a>
        </div>
    </div>
</section>

{{-- 17. DATA CENTERS --}}
<section class="bg-sky-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl font-extrabold font-poppins text-gray-900 mb-3">Global Data Centers for Better Performance</h2>
        <p class="text-gray-600 mb-10 max-w-2xl">Place client sites closer to their visitors. Locations are selected for connectivity and low-latency access, with DDoS protection on the network layer.</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                ['New York', 'USA'],
                ['London', 'UK'],
                ['Singapore', 'APAC'],
                ['Mumbai', 'India'],
            ] as $dc)
            <div class="bg-white rounded-2xl border border-sky-100 p-6 text-center">
                <p class="text-xs uppercase tracking-widest text-sky-500 font-bold mb-1">{{ $dc[1] }}</p>
                <p class="text-xl font-extrabold text-gray-900">{{ $dc[0] }}</p>
            </div>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-3 mt-8">
            <span class="text-xs font-bold uppercase tracking-wide bg-white border border-sky-100 text-sky-700 px-3 py-1.5 rounded-lg">Built-in DDoS protection</span>
            <span class="text-xs font-bold uppercase tracking-wide bg-white border border-sky-100 text-sky-700 px-3 py-1.5 rounded-lg">Low-latency network</span>
            <span class="text-xs font-bold uppercase tracking-wide bg-white border border-sky-100 text-sky-700 px-3 py-1.5 rounded-lg">Enterprise infrastructure</span>
        </div>
        <div class="mt-12 flex justify-center"><img src="{{ asset('images/cch dc.jpeg') }}" alt="CloudCareHost Global Data Centers - High Performance Web Hosting Infrastructure" title="CloudCareHost Global Data Centers" loading="lazy" class="w-full max-w-full h-auto rounded-xl shadow-lg border border-sky-100"></div>
    </div>
</section>

{{-- 18. TESTIMONIALS --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4">Trusted by Businesses Building with cloudcarehost</h2>
            <p class="text-gray-600 text-lg">Hosting businesses, agencies, and independent professionals choose cloudcarehost for reliable infrastructure, straightforward management, and responsive support.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Getting started was much easier than I expected. I was able to set up my hosting packages and start managing client accounts without spending days figuring everything out.', 'Aarav Mehta', 'India'],
                ['I wanted to add hosting to my web development services, and the reseller setup made the process pretty straightforward. The support team has also been helpful whenever I had a question.', 'Daniel Brooks', 'United Kingdom'],
                ['What I like most is having everything in one place. Managing different client accounts is simple, and I can focus more on the business instead of dealing with server administration.', 'Michael Carter', 'United States'],
                ['We started with a small reseller plan and have gradually added more customers. The setup has been smooth, and having room to increase our resources has been useful as the business grows.', 'Lucas Ferreira', 'Brazil'],
            ] as $t)
            <blockquote class="bg-slate-50 border border-slate-100 rounded-2xl p-6 relative">
                <i class="fas fa-quote-left text-sky-200 text-3xl absolute top-4 right-4"></i>
                <p class="text-gray-700 italic mb-6 relative z-10">“{{ $t[0] }}”</p>
                <footer class="text-sm font-bold text-gray-900">{{ $t[1] }}</footer>
                <p class="text-xs text-gray-500">{{ $t[2] }}</p>
            </blockquote>
            @endforeach
        </div>
    </div>
</section>

{{-- 19 + 20. SUPPORT + CONTACT --}}
<section class="bg-slate-50 py-16 lg:py-20 border-t border-slate-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-3xl font-extrabold font-poppins text-gray-900 mb-4">Support When You Are the Host</h2>
                <p class="text-gray-600 mb-6">You stay the first contact for your customers. When the issue is platform-level, cloudcarehost is available around the clock so you are not debugging hardware alone.</p>
                <ul class="space-y-2 text-gray-700">
                    <li>Live chat for urgent account and server questions</li>
                    <li>Guides for WHM, DNS, and common client requests</li>
                    <li>Migration assistance for eligible accounts</li>
                </ul>
            </div>
            <div>
                <h2 class="text-3xl font-extrabold font-poppins text-gray-900 mb-4">Contact Our Team</h2>
                <p class="text-gray-600 mb-6">Need help choosing a reseller pool, nameservers, or a move from another provider? Reach us before you buy or after you are live.</p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="mailto:support@cloudcarehost.com" class="cch-btn cch-btn-outline text-center">support@cloudcarehost.com</a>
                    <button type="button" onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="cch-btn text-center">24/7 Live Chat</button>
                </div>
                <a href="{{ route('contact') }}" class="inline-block mt-4 text-sky-600 font-semibold">Open the contact form →</a>
            </div>
        </div>
    </div>
</section>

{{-- 21. FAQ --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-3xl mx-auto px-4">
        <h2 class="text-3xl font-extrabold font-poppins text-gray-900 mb-10 text-center">Frequently Asked Questions</h2>
        <div class="space-y-3">
            @foreach([
                ['What is reseller hosting?', 'Reseller hosting lets you purchase hosting resources from a hosting provider and sell them to your own customers under your brand. You can create hosting packages, manage client accounts, and set your own pricing.'],
                ['Can I start my own hosting business with reseller hosting?', 'Yes. Reseller hosting provides the hosting infrastructure and management tools you need to start offering web hosting services without building your own server infrastructure.'],
                ['Can I sell hosting under my own brand?', 'Yes. With white-label reseller hosting, you can offer hosting under your own business name and create your own packages, pricing, and customer experience.'],
                ['Do I need technical knowledge to use reseller hosting?', 'Basic hosting knowledge is helpful, but you do not need advanced server administration skills. WHM helps you manage reseller functions, while cPanel gives your customers an easy way to manage their individual hosting accounts.'],
                ['What is the difference between reseller hosting and shared hosting?', 'Shared hosting is generally designed for hosting your own website, while reseller hosting is designed for managing and selling multiple hosting accounts to customers under your business.'],
                ['Can I create multiple hosting accounts?', 'Yes. Reseller hosting allows you to create separate hosting accounts for your customers and assign them to the hosting packages you have configured.'],
                ['Can I upgrade my reseller hosting plan?', 'Yes. You can upgrade your reseller hosting plan when your business requires additional storage, bandwidth, accounts, or other resources. The available upgrade options depend on your hosting provider.'],
                ['Is reseller hosting suitable for web agencies?', 'Yes. Reseller hosting is well suited to web agencies that manage multiple client websites and want to include hosting as part of their website design, development, maintenance, or digital services.'],
                ['Can I migrate from another reseller hosting provider?', 'Yes. You can migrate eligible websites and hosting accounts from another provider to cloudcarehost. Our migration team can review your existing setup and help plan the transfer.'],
                ['How do I make money with reseller hosting?', 'You make money by purchasing reseller hosting resources and creating your own hosting packages at prices that support your business model. You can sell hosting directly to customers or bundle it with services such as web design, development, maintenance, and digital marketing.']
            ] as $faq)
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <button type="button" class="faq-toggle w-full text-left px-5 py-4 font-bold text-gray-900 bg-slate-50 hover:bg-sky-50 flex justify-between items-center gap-4">
                    <span>{{ $faq[0] }}</span>
                    <i class="fas fa-plus text-sky-500 shrink-0"></i>
                </button>
                <div class="faq-content hidden px-5 py-4 text-gray-600 text-sm leading-relaxed border-t border-slate-100">{{ $faq[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
(function () {
    function initResellerPage() {
        const billingButtons = document.querySelectorAll('.billing-btn');
        const defaultPeriod = document.querySelector('[data-default-billing-cycle="true"]')?.dataset.period
            || billingButtons[0]?.dataset.period;

        function updatePrices(period) {
            billingButtons.forEach(btn => {
                if (btn.dataset.period === period) {
                    btn.classList.remove('bg-transparent', 'text-slate-600', 'text-gray-600');
                    btn.classList.add('bg-primary-hover', 'text-white');
                } else {
                    btn.classList.remove('bg-[#0EA5E9]', 'bg-sky-500', 'bg-primary-hover', 'text-white');
                    btn.classList.add('bg-transparent', 'text-gray-600');
                }
            });

            document.querySelectorAll('.plan-card').forEach(card => {
                const priceElement = card.querySelector('.plan-price');
                const totalElement = card.querySelector('.plan-total');
                const originalPriceElement = card.querySelector('.original-price');
                const discountBadge = card.querySelector('.discount-badge');
                if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) return;

                const curr = priceElement.dataset.curr;
                const monthlyPrice = parseFloat(priceElement.dataset.monthly) || 0;
                let periodPrice = parseFloat(priceElement.dataset[period]);
                if (isNaN(periodPrice)) periodPrice = monthlyPrice;

                const activeButton = Array.from(billingButtons)
                    .find(button => button.dataset.period === period);
                const months = Number(activeButton?.dataset.months) || 1;

                priceElement.textContent = `${curr}${(periodPrice / months).toFixed(2)}`;
                if (totalElement.dataset[period]) totalElement.textContent = totalElement.dataset[period];
                originalPriceElement.textContent = originalPriceElement.dataset[period] || '';

                if (period === 'monthly') {
                    discountBadge.classList.add('hidden');
                } else {
                    const fullPrice = monthlyPrice * months;
                    const discountPercent = fullPrice > 0 ? Math.round((1 - (periodPrice / fullPrice)) * 100) : 0;
                    const el = card.querySelector('.discount-percent');
                    if (el) el.textContent = discountPercent;
                    discountBadge.classList.toggle('hidden', discountPercent <= 0);
                }
            });
        }

        billingButtons.forEach(button => {
            button.addEventListener('click', function () { updatePrices(this.dataset.period); });
        });
        if (defaultPeriod) updatePrices(defaultPeriod);

        document.querySelectorAll('.faq-toggle').forEach(toggle => {
            toggle.addEventListener('click', function () {
                const content = this.nextElementSibling;
                const icon = this.querySelector('i');
                content.classList.toggle('hidden');
                icon.classList.toggle('fa-plus');
                icon.classList.toggle('fa-minus');
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initResellerPage);
    } else {
        initResellerPage();
    }
})();
</script>

@push('schema')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "Product", "name": "Reseller Hosting", "description": "White-label reseller hosting with WHM, cPanel, and cloudcarehost infrastructure.", "url": "{{ url()->current() }}", "image": "{{ asset('images/vectors/reseller-hosting.svg') }}", "brand": { "@@type": "Brand", "name": "cloudcarehost" }, "sku": "CCH-RESELLER", "category": "Web Hosting", "offers": [ @foreach($data as $plan) { "@@type": "Offer", "name": "{{ $plan->name }}", "priceCurrency": "USD", "price": "{{ $plan->usd_monthly }}", "availability": "https://schema.org/InStock", "url": "{{ $plan->product_url }}" }@if(!$loop->last),@endif @endforeach ] }
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "FAQPage", "mainEntity": [ { "@@type": "Question", "name": "What is reseller hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "Reseller hosting lets you buy a pool of hosting resources and split it into separate accounts that you sell under your own brand." } }, { "@@type": "Question", "name": "Can I sell hosting under my own brand?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. White-label reseller hosting is built so clients see your packages, pricing, nameservers, and support." } }, { "@@type": "Question", "name": "Do I need technical knowledge to use reseller hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "You should be comfortable with domains and cPanel-level tasks. You do not need to administer physical servers." } }, { "@@type": "Question", "name": "What is WHM?", "acceptedAnswer": { "@@type": "Answer", "text": "WHM is the reseller control panel used to create packages, add accounts, and allocate resources." } }, { "@@type": "Question", "name": "Can I migrate from another reseller hosting provider?", "acceptedAnswer": { "@@type": "Answer", "text": "Often yes. Share your current setup with the cloudcarehost migration team to review eligible accounts." } } ] }
</script>
@endpush
@include('hosting.partials.collection-plans')
</x-hosting-layout>
