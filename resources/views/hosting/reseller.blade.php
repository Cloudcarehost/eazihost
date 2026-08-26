<x-hosting-layout title="Start Your Own Web Hosting Business with Reseller Hosting" description="Launch a white-label hosting business with WHM, cPanel, scalable resources, and CloudCareHost infrastructure behind your brand.">
@section('title', 'Reseller Hosting with WHM & cPanel | Start Your Hosting Business - CloudCareHost')
@section('meta_description', 'Start your own web hosting business with CloudCareHost reseller hosting. Sell under your brand with WHM, cPanel, white-label tools, SSL, backups, and 24/7 support.')
@section('meta_keywords', 'reseller hosting, white label reseller hosting, start hosting business, WHM cPanel reseller, sell web hosting, CloudCareHost reseller')
@section('meta_author', 'Cloud Care Host')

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
    <div class="container max-w-screen-xl mx-auto px-4 py-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 text-center lg:text-left">
                <p class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-sky-600 mb-5">
                    <span class="w-8 h-px bg-sky-400"></span> White-label hosting
                </p>
                <h1 class="text-4xl md:text-5xl lg:text-[3.25rem] font-extrabold font-poppins text-gray-900 leading-[1.15] mb-5">
                    Start Your Own Web Hosting Business with Reseller Hosting
                </h1>
                <p class="text-lg text-gray-600 mb-8 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Sell hosting under your brand while CloudCareHost runs the servers. Create packages, add clients in WHM, and grow recurring revenue without buying hardware.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start mb-8">
                    <a href="#plansData" class="cch-btn cch-btn-lg">View Reseller Plans</a>
                    <a href="{{ route('contact') }}" class="cch-btn cch-btn-lg cch-btn-outline">Talk to Sales</a>
                </div>
                @if($startingPrice !== null)
                <p class="text-sm text-gray-500">
                    Plans from <span class="font-extrabold text-gray-900 text-xl">{!! $currencyPrefix !!}{{ number_format($startingPrice, 2) }}</span><span class="text-gray-400">/mo</span>
                    @if($maxDiscount > 0)
                    <span class="ml-2 text-sky-600 font-semibold">Save up to {{ $maxDiscount }}%</span>
                    @endif
                </p>
                @endif
            </div>

            <div class="lg:col-span-6">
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
            </div>
        </div>
    </div>
</section>

{{-- 2. TRUST STRIP — ticker, not icon boxes --}}
<section class="border-y border-sky-100 bg-white">
    <div class="container max-w-screen-xl mx-auto px-4 py-4">
        <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm font-semibold text-gray-700">
            <span class="text-sky-600">WHM + cPanel included</span>
            <span class="hidden sm:inline text-sky-200">|</span>
            <span>100% white-label branding</span>
            <span class="hidden sm:inline text-sky-200">|</span>
            <span>99.9% uptime target</span>
            <span class="hidden md:inline text-sky-200">|</span>
            <span class="hidden md:inline">Private name servers</span>
            <span class="hidden lg:inline text-sky-200">|</span>
            <span class="hidden lg:inline">24/7 human support</span>
        </div>
    </div>
</section>

{{-- 3. PLANS --}}
<section id="plansData" class="bg-slate-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-10">
            <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4">Choose the Right Reseller Hosting Plan for Your Business</h2>
            <p class="text-gray-600 text-lg">Pick the resource pool that matches how many client accounts you plan to host, then create your own packages on top of it.</p>
        </div>
        <div class="flex justify-center mb-10">
            <div class="inline-flex flex-wrap justify-center rounded-full bg-white border border-sky-100 p-1.5 gap-1 shadow-sm">
                <button data-period="monthly" class="billing-btn px-5 py-2 rounded-full font-medium bg-sky-500 text-white">Monthly</button>
                <button data-period="annually" class="billing-btn px-5 py-2 rounded-full font-medium bg-transparent text-slate-600">
                    Yearly @if(($data[0]->usd_discounted_annually ?? 0) > 0) (Save {{ $data[0]->usd_discounted_annually }}%) @endif
                </button>
                <button data-period="biennially" class="billing-btn px-5 py-2 rounded-full font-medium bg-transparent text-slate-600">
                    2 Years @if(($data[0]->usd_discounted_biennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_biennially }}%) @endif
                </button>
                <button data-period="triennially" class="billing-btn px-5 py-2 rounded-full font-medium bg-transparent text-slate-600">
                    3 Years @if(($data[0]->usd_discounted_triennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_triennially }}%) @endif
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($data as $plan)
            <div class="plan-card bg-white rounded-2xl border {{ $loop->index == 1 ? 'border-sky-500 ring-4 ring-sky-100' : 'border-slate-200' }} p-7 flex flex-col relative" data-plan="{{ $plan->slug2 ?? '' }}">
                @if($loop->index == 1)
                <span class="absolute -top-3 left-6 bg-sky-500 text-white text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Most Popular</span>
                @endif
                <h3 class="text-xl font-extrabold text-gray-900 mb-1">{{ $plan->name }}</h3>
                <div class="h-6 mb-2">
                    <span class="discount-badge hidden text-xs font-bold text-sky-600">Save <span class="discount-percent">{{ $plan->usd_discounted_annually ?? 0 }}</span>%</span>
                </div>
                <div class="mb-6">
                    <div class="flex items-end gap-1">
                        <span class="plan-price text-4xl font-black text-gray-900" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span>
                        <span class="text-gray-400 mb-1">/mo</span>
                    </div>
                    <p class="text-sm text-gray-500 plan-total mt-1" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
                    <p class="text-xs text-gray-400 line-through original-price" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></p>
                </div>
                <ul class="space-y-3 mb-8 flex-1">
                    @php $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : []; @endphp
                    @if(is_array($features))
                        @foreach($features as $feature)
                        <li class="flex gap-2 text-sm text-gray-700"><i class="fas fa-check text-sky-500 mt-0.5"></i>{{ $feature }}</li>
                        @endforeach
                    @endif
                </ul>
                <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="cch-btn w-full text-center">Select Plan</a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. WHAT IS RESELLER HOSTING — vertical process spine --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center mb-14">
            <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-5">What Is Reseller Hosting and How Does It Work?</h2>
            <p class="text-lg text-gray-600 leading-relaxed">
                Reseller hosting is a way to sell web hosting under your own brand using server space you purchase from CloudCareHost. You receive a pool of resources, split it into client accounts with WHM, and your customers manage their sites in cPanel — while we operate the infrastructure.
            </p>
        </div>
        @php
            $flow = [
                'CloudCareHost Infrastructure',
                'You Purchase Reseller Resources',
                'Create Your Hosting Packages',
                'Create Separate Client Accounts',
                'Sell Hosting Under Your Brand',
                'Grow Your Hosting Business',
            ];
        @endphp
        <ol class="max-w-xl mx-auto relative pl-14">
            <span class="absolute left-[1.15rem] top-3 bottom-3 w-0.5 bg-gradient-to-b from-sky-500 to-sky-100" aria-hidden="true"></span>
            @foreach($flow as $i => $label)
            <li class="relative pb-10 last:pb-0">
                <span class="rs-step-num absolute -left-14 top-0">{{ $i + 1 }}</span>
                <p class="font-bold text-gray-900 text-lg pt-1">{{ $label }}</p>
                @if(!$loop->last)
                <p class="text-sky-500 text-xs font-bold tracking-widest uppercase mt-2">Next</p>
                @endif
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
                ['01', 'Start Without Infrastructure Investment', 'Begin with a reseller pool instead of buying servers, racks, or a data-center contract.'],
                ['02', 'Create Your Own Hosting Brand', 'Present packages, invoices, and support under the name your clients already trust.'],
                ['03', 'Set Your Own Hosting Prices', 'You decide retail rates, discounts, and how hosting sits alongside your other services.'],
                ['04', 'Manage Multiple Clients from One Platform', 'WHM keeps every account, package, and resource limit in one control layer.'],
                ['05', 'Scale as Your Business Grows', 'Add accounts and upgrade the reseller pool when demand increases — without a hardware refresh.'],
                ['06', 'Focus on Customers, Not Server Hardware', 'We handle the platform. You handle relationships, delivery, and growth.'],
            ] as $row)
            <div class="grid grid-cols-12 gap-4 px-6 md:px-10 py-7 items-start hover:bg-sky-50/50 transition-colors">
                <span class="col-span-2 md:col-span-1 font-black text-sky-400 text-2xl leading-none">{{ $row[0] }}</span>
                <div class="col-span-10 md:col-span-11 md:grid md:grid-cols-5 md:gap-8">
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
                    @foreach(['Your hosting packages', 'Your service pricing', 'Your client relationships', 'Your hosting brand', 'Your business identity', 'Private name servers'] as $item)
                    <li class="flex items-center gap-3 text-gray-800 font-medium">
                        <span class="w-1.5 h-8 bg-sky-500 rounded-full shrink-0"></span>{{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-3xl bg-slate-900 text-white p-8">
                <p class="text-[11px] uppercase tracking-[0.2em] text-sky-300 mb-3">Brand preview</p>
                <p class="text-2xl font-extrabold mb-2">Northline Hosting</p>
                <p class="text-slate-400 text-sm mb-6">ns1.northlinehosting.com · ns2.northlinehosting.com</p>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between border-b border-white/10 pb-2"><span>Invoice from</span><span class="font-semibold">Northline, not CloudCareHost</span></div>
                    <div class="flex justify-between border-b border-white/10 pb-2"><span>Support channel</span><span class="font-semibold">Your team first</span></div>
                    <div class="flex justify-between"><span>Client dashboard</span><span class="font-semibold">Your brand experience</span></div>
                </div>
            </div>
        </div>

        <h3 class="text-xl font-bold text-gray-900 mb-6">Traditional Affiliate Model VS White-Label Reseller Hosting</h3>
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
                        ['Send customers to another provider', 'Sell services under your business'],
                        ['Limited control over pricing', 'Create your own pricing'],
                        ['Another brand handles customers', 'You manage client relationships'],
                        ['Commission-based', 'Build recurring revenue'],
                        ['Limited branding', 'Your brand experience'],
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
                        @foreach(['Create client accounts', 'Create hosting packages', 'Allocate resources', 'Suspend or terminate accounts', 'Monitor account usage', 'Manage hosting services'] as $item)
                        <li class="flex gap-3"><span class="font-mono text-sky-500 text-xs mt-1">WHM&gt;</span>{{ $item }}</li>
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
                        @foreach(['Files', 'Domains', 'Email accounts', 'Databases', 'SSL', 'Backups', 'Applications'] as $item)
                        <div class="rounded-xl bg-sky-50 border border-sky-100 px-3 py-3 text-sm font-semibold text-gray-800">{{ $item }}</div>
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
        <p class="text-gray-600 text-lg mb-10 max-w-2xl">What you sell is only as strong as the stack underneath it. This is the layer your clients never have to see.</p>
        <div class="max-w-3xl mx-auto space-y-3">
            @foreach([
                ['Fast Storage Technology', 'NVMe-backed storage for quicker site and database response.'],
                ['High-Performance Server Infrastructure', 'Modern CPU platforms sized for many concurrent client sites.'],
                ['Advanced Caching', 'Caching layers that help busy WordPress and storefront sites stay snappy.'],
                ['Scalable Resources', 'Grow disk, accounts, and traffic capacity as your reseller business expands.'],
                ['Global Data Centers', 'Place workloads closer to visitors in key regions.'],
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
        <p class="text-slate-300 text-lg mb-12 max-w-2xl">Protection sits in layers around every account you create. Your clients get HTTPS, backups, and filtering without a separate security product for every site.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-8">
            @foreach([
                ['Free SSL Certificates', 'Encrypt logins, forms, and checkout pages by default.'],
                ['Malware Protection', 'Help catch malicious files before they spread across accounts.'],
                ['Web Application Firewall', 'Filter common web attacks before they reach client sites.'],
                ['DDoS Protection', 'Absorb noisy traffic so one spike is less likely to take everyone offline.'],
                ['Regular Backups', 'Keep restore points for when a plugin, deploy, or edit goes wrong.'],
                ['Server Monitoring', 'Watch the platform so issues are spotted before clients feel them.'],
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
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-12 text-center">Start Small. Add Customers. Scale Your Hosting Business.</h2>
        <div class="relative flex flex-col md:flex-row md:items-start gap-6 md:gap-0">
            @foreach(['10 Clients', '50 Clients', '100+ Clients', 'Growing Agency', 'Larger Hosting Infrastructure'] as $i => $label)
            <div class="flex-1 relative text-center px-2">
                @if(!$loop->last)
                <div class="hidden md:block absolute top-5 left-1/2 right-0 h-0.5 bg-sky-200"></div>
                @endif
                <div class="relative z-10 mx-auto w-10 h-10 rounded-full bg-sky-500 text-white font-bold flex items-center justify-center mb-3">{{ $i + 1 }}</div>
                <p class="font-bold text-gray-900">{{ $label }}</p>
            </div>
            @endforeach
        </div>
        <p class="text-center text-gray-500 mt-10 max-w-2xl mx-auto">You do not need a data center on day one. Add accounts as work comes in, then upgrade the reseller pool when the book of business needs more room.</p>
    </div>
</section>

{{-- 11. WHO SHOULD USE — constellation of roles --}}
<section class="bg-sky-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-4 text-center">Who Should Use Reseller Hosting?</h2>
        <p class="text-gray-600 text-center max-w-2xl mx-auto mb-10">It fits anyone who already talks to website owners and wants hosting as a billed service, not a side referral.</p>
        <div class="flex flex-wrap justify-center gap-4 max-w-4xl mx-auto">
            @foreach(['Web Designers', 'Web Development Agencies', 'Freelancers', 'Digital Marketing Agencies', 'Entrepreneurs', 'IT Consultants'] as $role)
            <span class="px-6 py-3 rounded-full bg-white border border-sky-200 text-gray-900 font-semibold shadow-sm">{{ $role }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- 12. COMPARISON TABLE --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-8 text-center">Which Hosting Solution Is Right for You?</h2>
        <div class="overflow-x-auto rounded-2xl border border-slate-200">
            <table class="w-full text-sm text-left min-w-[720px]">
                <thead>
                    <tr class="bg-slate-900 text-white">
                        <th class="px-4 py-4 font-semibold">Question</th>
                        <th class="px-4 py-4 font-semibold">Shared Hosting</th>
                        <th class="px-4 py-4 font-semibold bg-sky-600">Reseller Hosting</th>
                        <th class="px-4 py-4 font-semibold">VPS Hosting</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['Best for', 'One site or a few personal sites', 'Selling hosting to many clients', 'Apps that need dedicated resources'],
                        ['Who manages accounts', 'You, for yourself', 'You, for your customers', 'You, as the server admin'],
                        ['WHM / multi-account', 'No', 'Yes', 'Optional / custom setup'],
                        ['Your brand on invoices', 'CloudCareHost', 'Your business', 'Usually your server, your rules'],
                        ['Typical next step', 'Upgrade plan or move to VPS', 'Larger reseller pool or VPS', 'More cores, RAM, or dedicated'],
                    ] as $row)
                    <tr>
                        <td class="px-4 py-4 font-bold text-gray-900">{{ $row[0] }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $row[1] }}</td>
                        <td class="px-4 py-4 text-gray-900 font-medium bg-sky-50">{{ $row[2] }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $row[3] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-center text-sm text-gray-500 mt-4">Need isolated compute instead of client accounts? See <a href="{{ route('hosting.vps') }}" class="text-sky-600 font-semibold">VPS hosting</a>. Starting with one website? See <a href="{{ route('hosting.shared') }}" class="text-sky-600 font-semibold">shared hosting</a>.</p>
    </div>
</section>

{{-- 13. RESELLER VS OWN SERVER — two ledgers --}}
<section class="bg-slate-50 py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-10 text-center">Why Use Reseller Hosting Instead of Managing Your Own Servers?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0 rounded-3xl overflow-hidden border border-slate-200">
            <div class="bg-white p-8 md:p-10">
                <p class="text-xs font-bold uppercase tracking-widest text-sky-600 mb-3">With Reseller Hosting</p>
                <ul class="space-y-4">
                    @foreach(['Lower initial investment', 'No physical server management', 'Faster setup', 'Centralized account management', 'Easier for beginners', 'Infrastructure support available'] as $item)
                    <li class="flex gap-3 text-gray-800"><i class="fas fa-plus text-sky-500 mt-1"></i>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-slate-900 text-white p-8 md:p-10">
                <p class="text-xs font-bold uppercase tracking-widest text-sky-300 mb-3">With Your Own Server</p>
                <ul class="space-y-4 text-slate-200">
                    @foreach(['Higher technical responsibility', 'Server configuration', 'Security management', 'Monitoring requirements', 'Hardware or cloud infrastructure costs', 'Advanced system administration knowledge'] as $item)
                    <li class="flex gap-3"><i class="fas fa-minus text-slate-500 mt-1"></i>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- 14. 5 STEPS — staircase --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 mb-12">Start Your Hosting Business in 5 Simple Steps</h2>
        <div class="space-y-4">
            @foreach([
                ['Step 1', 'Choose a Reseller Hosting Plan', 'Match storage, accounts, and traffic to the clients you already have — and a little room to grow.'],
                ['Step 2', 'Create Your Hosting Brand', 'Set the name, nameservers, and how invoices and support should appear to customers.'],
                ['Step 3', 'Configure Hosting Packages', 'In WHM, define the plans you will sell: disk, email, domains, and limits.'],
                ['Step 4', 'Add Your Customers', 'Create cPanel accounts, point domains, and hand over login details.'],
                ['Step 5', 'Grow Your Business', 'Add services, raise prices where value is clear, and upgrade the reseller pool when you hit the ceiling.'],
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
                <h2 class="text-3xl md:text-4xl font-extrabold font-poppins text-gray-900 sticky top-28">Why Resellers Choose CloudCareHost</h2>
            </div>
            <div class="lg:col-span-8 space-y-8">
                @foreach([
                    ['Performance You Can Sell', 'Clients notice load time. Fast storage, caching, and a serious web stack give you something defensible in a sales conversation.'],
                    ['Infrastructure We Manage', 'Patching, capacity, and platform work stay with us so you are not on-call for the hypervisor.'],
                    ['Built to Scale', 'Start with a practical pool of resources and expand when your book of clients expands.'],
                    ['Security-First Hosting', 'SSL, backups, filtering, and monitoring are part of the environment you resell — not an afterthought.'],
                    ['Human Support', 'When a ticket is bigger than cPanel, you can reach people who know the platform.'],
                    ['Transparent Service', 'Clear plans, clear limits, and no mystery about what your customers are running on.'],
                    ['Global Growth Potential', 'Serve clients in more than one region as your agency or hosting brand stretches beyond a local market.'],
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
            <h2 class="text-3xl md:text-4xl font-extrabold font-poppins mb-4 max-w-3xl">Already Reselling Hosting? Move Your Business to CloudCareHost.</h2>
            <p class="text-slate-300 mb-10 max-w-2xl">Bring eligible accounts across with a planned cutover. We review what you have, move what we can, then test before you point production traffic.</p>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                @foreach(['Share your existing hosting details', 'Review your migration requirements', 'Plan the transfer', 'Move eligible accounts', 'Test and verify', 'Go live'] as $i => $step)
                <li class="flex gap-3">
                    <span class="text-sky-400 font-black">{{ sprintf('%02d', $i + 1) }}</span>
                    <span>{{ $step }}</span>
                </li>
                @endforeach
            </ol>
            <a href="{{ route('website-migration') }}" class="inline-block bg-sky-500 hover:bg-sky-600 text-white font-bold px-8 py-3.5 rounded-xl">Talk to Our Migration Team</a>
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
    </div>
</section>

{{-- 18. TESTIMONIALS --}}
<section class="bg-white py-16 lg:py-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-3xl font-extrabold font-poppins text-gray-900 mb-10">What Resellers and Agencies Say</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['I moved client sites onto a reseller pool and finally billed hosting as our product, not a referral. WHM made new accounts routine.', 'Priya N.', 'Agency owner · Pune'],
                ['Support answered when a DNS change went wrong on a Friday. That is what I need if I am the face of hosting for my clients.', 'Daniel K.', 'Freelance designer · Manchester'],
                ['White-label nameservers were the piece that made us look like a real host. Clients never ask who is “behind” the server now.', 'Sofia M.', 'Studio lead · Austin'],
            ] as $t)
            <blockquote class="border-t-4 border-sky-500 pt-6">
                <p class="text-gray-700 italic mb-4">“{{ $t[0] }}”</p>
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
                <p class="text-gray-600 mb-6">You stay the first contact for your customers. When the issue is platform-level, CloudCareHost is available around the clock so you are not debugging hardware alone.</p>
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
                ['What is reseller hosting?', 'Reseller hosting lets you buy a pool of hosting resources and split it into separate accounts that you sell under your own brand. CloudCareHost runs the servers; you create packages and client logins in WHM.'],
                ['Can I start my own hosting business with reseller hosting?', 'Yes. You do not need to own a data center. A reseller plan, a brand, and packages in WHM are enough to start selling hosting to clients.'],
                ['Can I sell hosting under my own brand?', 'Yes. White-label reseller hosting is built for that: your packages, your pricing, your nameservers, and your client relationship.'],
                ['Do I need technical knowledge to use reseller hosting?', 'You should be comfortable with domains, DNS, and cPanel-level tasks. You do not need to administer physical servers. WHM handles account creation, and our team supports the platform.'],
                ['What is the difference between reseller hosting and shared hosting?', 'Shared hosting is for your own website. Reseller hosting is for creating many client accounts from one resource pool and selling them as a service.'],
                ['What is WHM?', 'WebHost Manager is the reseller control panel. You use it to create hosting packages, add or suspend accounts, and allocate resources across customers.'],
                ['What is cPanel?', 'cPanel is the control panel each client typically receives. They use it for files, email, domains, databases, SSL, backups, and applications.'],
                ['Can I create multiple hosting accounts?', 'Yes. That is the point of reseller hosting. Limits depend on the plan you buy and the packages you define in WHM.'],
                ['Can I upgrade my reseller hosting plan?', 'Yes. As you add customers you can move to a larger resource pool without starting over.'],
                ['Is reseller hosting suitable for web agencies?', 'Yes. Agencies often bundle hosting with design or development so clients have one vendor for the site and the server account.'],
                ['Can I migrate from another reseller hosting provider?', 'Often yes. Share your current setup with our migration team so we can review which accounts can move and how DNS should switch.'],
                ['How do I make money with reseller hosting?', 'You buy wholesale capacity and sell packages at retail. Recurring monthly or yearly fees from clients become the hosting line of your business.'],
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
        const defaultPeriod = 'monthly';

        function updatePrices(period) {
            billingButtons.forEach(btn => {
                if (btn.dataset.period === period) {
                    btn.classList.remove('bg-transparent', 'text-slate-600');
                    btn.classList.add('bg-sky-500', 'text-white');
                } else {
                    btn.classList.remove('bg-sky-500', 'text-white');
                    btn.classList.add('bg-transparent', 'text-slate-600');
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

                let months = 1;
                if (period === 'annually') months = 12;
                if (period === 'biennially') months = 24;
                if (period === 'triennially') months = 36;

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
        if (billingButtons.length) updatePrices(defaultPeriod);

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
{ "@@context": "https://schema.org", "@@type": "Product", "name": "Reseller Hosting", "description": "White-label reseller hosting with WHM, cPanel, and CloudCareHost infrastructure.", "url": "{{ url()->current() }}", "image": "{{ asset('images/vectors/reseller-hosting.svg') }}", "brand": { "@@type": "Brand", "name": "CloudCareHost" }, "sku": "CCH-RESELLER", "category": "Web Hosting", "offers": [ @foreach($data as $plan) { "@@type": "Offer", "name": "{{ $plan->name }}", "priceCurrency": "USD", "price": "{{ $plan->usd_monthly }}", "availability": "https://schema.org/InStock", "url": "{{ $plan->product_url }}" }@if(!$loop->last),@endif @endforeach ] }
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "FAQPage", "mainEntity": [ { "@@type": "Question", "name": "What is reseller hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "Reseller hosting lets you buy a pool of hosting resources and split it into separate accounts that you sell under your own brand." } }, { "@@type": "Question", "name": "Can I sell hosting under my own brand?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. White-label reseller hosting is built so clients see your packages, pricing, nameservers, and support." } }, { "@@type": "Question", "name": "Do I need technical knowledge to use reseller hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "You should be comfortable with domains and cPanel-level tasks. You do not need to administer physical servers." } }, { "@@type": "Question", "name": "What is WHM?", "acceptedAnswer": { "@@type": "Answer", "text": "WHM is the reseller control panel used to create packages, add accounts, and allocate resources." } }, { "@@type": "Question", "name": "Can I migrate from another reseller hosting provider?", "acceptedAnswer": { "@@type": "Answer", "text": "Often yes. Share your current setup with the CloudCareHost migration team to review eligible accounts." } } ] }
</script>
@endpush
</x-hosting-layout>
