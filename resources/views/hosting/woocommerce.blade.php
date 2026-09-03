<x-hosting-layout title="Fast & Reliable WooCommerce Hosting" description="Build, manage, and grow your online store with WooCommerce hosting designed for speed, security, and dependable performance.">
@section('title', 'WooCommerce Hosting | Fast & Secure Store Hosting - CloudCareHost')
@section('meta_description', 'Build, manage, and grow your online store with WooCommerce hosting designed for speed, security, and dependable performance. Free SSL, free migration, LiteSpeed, and 24/7 support.')
@section('meta_keywords', 'woocommerce hosting, managed woocommerce hosting, best hosting for woocommerce, affordable woocommerce hosting, secure woocommerce hosting, woocommerce optimized hosting')
@section('meta_author', 'Cloud Care Host')

<style>
    .wcm-page { font-family: 'Poppins', sans-serif; color: #0f172a; background: #ffffff; overflow-x: hidden; }
    .wcm-wrap { max-width: 1180px; margin: 0 auto; padding-left: 1rem; padding-right: 1rem; }
    .wcm-cta {
        display: inline-flex; align-items: center; justify-content: center; gap: 10px;
        background: #0EA5E9; color: #fff !important; font-weight: 700;
        padding: 14px 24px; border-radius: 999px; border: 1px solid #0EA5E9;
        box-shadow: 0 8px 20px rgba(14,165,233,.22); transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }
    .wcm-cta:hover { transform: translateY(-2px); background: #0284c7; border-color: #0284c7; box-shadow: 0 12px 28px rgba(14,165,233,.32); color: #fff !important; }
    .wcm-ghost {
        display: inline-flex; align-items: center; gap: 8px; font-weight: 700;
        padding: 12px 20px; border-radius: 999px; border: 1px solid #0EA5E9; background: #fff; color: #0EA5E9 !important;
    }
    .wcm-ghost:hover { background: #0EA5E9; color: #fff !important; }
    .wcm-stamp {
        display: inline-flex; align-items: center; gap: 8px;
        background: #e0f2fe; color: #0369a1; border-radius: 999px;
        font-weight: 700; font-size: 12px; letter-spacing: .04em;
        padding: 6px 14px; border: 1px solid #0EA5E9;
    }
    .wcm-hero {
        background:
            radial-gradient(900px 380px at 0% 0%, rgba(14,165,233,.12), transparent 55%),
            radial-gradient(700px 360px at 100% 10%, rgba(14,165,233,.12), transparent 50%),
            linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }
    .wcm-usp {
        background: #ffffff;
        color: #0f172a;
    }
    .wcm-usp-item {
        background: #f8fafc; border: 1px solid #0EA5E9;
        border-radius: 0.75rem; padding: 0.8rem 1rem;
        font-weight: 700; font-size: 0.875rem; letter-spacing: .01em;
        display: flex; align-items: center; gap: 10px;
        color: #0f172a;
    }
    .wcm-usp-item i { color: #0EA5E9; }
    .wcm-card { background: #fff; border: 1px solid #0EA5E9; border-radius: 1.5rem; box-shadow: 0 10px 30px rgba(15,23,42,.04); }
    .wcm-num {
        width: 44px; height: 44px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        background: #0EA5E9; color: #fff; font-weight: 800; border: 1px solid #0EA5E9;
    }
    .wcm-offset { position: relative; }
    .wcm-offset > * { position: relative; z-index: 1; }

    /* Unique section skins */
    .wcm-s-what { background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%); }
    .wcm-s-special {
        background:
            radial-gradient(600px 280px at 20% 0%, rgba(99,102,241,.35), transparent 60%),
            radial-gradient(500px 240px at 90% 80%, rgba(14,165,233,.28), transparent 55%),
            #0b1220;
        color: #fff;
    }
    .wcm-s-choose { background: #ffffff; }
    .wcm-s-manage { background: linear-gradient(160deg, #ecfeff 0%, #ffffff 55%, #f0fdf4 100%); }
    .wcm-s-types { background: #0f172a; color: #fff; }
    .wcm-s-migrate { background: #ffffff; }
    .wcm-s-compare { background: linear-gradient(180deg, #f1f5f9, #ffffff); }
    .wcm-s-vps { background: #ffffff; }
    .wcm-s-seo {
        background:
            radial-gradient(500px 240px at 80% 0%, rgba(16,185,129,.12), transparent 50%),
            #f8fafc;
    }
    .wcm-s-checklist { background: #ffffff; }
    .wcm-s-dc {
        background:
            radial-gradient(circle at 30% 50%, rgba(14,165,233,.22), transparent 45%),
            linear-gradient(135deg, #0f172a, #312e81);
        color: #fff;
    }
    .wcm-s-quotes { background: linear-gradient(180deg, #eef2ff, #ffffff); }
    .wcm-s-more { background: #ffffff; }
    .wcm-s-launch { background: linear-gradient(90deg, #eef2ff, #e0f2fe); }
    .wcm-s-help { background: #0b1220; color: #fff; }
    .wcm-s-faq { background: #ffffff; }

    .wcm-glass { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); border-radius: 1.5rem; backdrop-filter: blur(12px); }
    .wcm-faq-item { border: 1px solid #0EA5E9; border-radius: 1rem; margin-bottom: 10px; background: #f8fafc; overflow: hidden; }
    .wcm-faq-btn { width: 100%; text-align: left; padding: 16px 18px; display: flex; justify-content: space-between; gap: 16px; font-weight: 700; }
    .wcm-faq-content { display: none; padding: 0 18px 18px; color: #475569; }
    .wcm-faq-item.open { background: #fff; border-color: #0EA5E9; }
    .wcm-faq-item.open .wcm-faq-content { display: block; }
    .wcm-faq-item.open i { transform: rotate(180deg); }
    .discount-badge.hidden { display: none !important; }
    @media (max-width: 767px) {
        .wcm-cta, .wcm-ghost { width: 100%; }
    }
</style>

<div class="wcm-page">

    {{-- HERO --}}
    <section class="wcm-hero">
        <div class="wcm-wrap py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6">
                    <div class="wcm-stamp mb-6"><i class="fas fa-bag-shopping"></i> Store-ready hosting</div>
                    <h1 class="text-4xl md:text-5xl lg:text-[56px] font-black leading-[1.08] tracking-tight mb-6">Fast &amp; Reliable WooCommerce Hosting</h1>
                    <p class="text-lg md:text-xl text-slate-600 leading-relaxed mb-8 max-w-xl">
                        Build, manage, and grow your online store with WooCommerce hosting designed for speed, security, and dependable performance. CloudCareHost gives your store the reliable infrastructure and support it needs to deliver a smooth shopping experience.
                    </p>
                    @php
                        $startingPrice = null; $maxDiscount = 0; $currencyPrefix = '$';
                        foreach($data as $plan) {
                            $price = null; $discount = 0;
                            if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { $price = $plan->usd_triennially / 36; $discount = $plan->usd_discounted_triennially ?? 0; }
                            elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { $price = $plan->usd_biennially / 24; $discount = $plan->usd_discounted_biennially ?? 0; }
                            elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { $price = $plan->usd_annually / 12; $discount = $plan->usd_discounted_annually ?? 0; }
                            elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { $price = $plan->usd_monthly; $discount = 0; }
                            if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { $startingPrice = $price; $maxDiscount = $discount; $currencyPrefix = $plan->usd_prefix; }
                        }
                    @endphp
                    @if($startingPrice !== null)
                        <div class="mb-7">
                            <span class="text-xs uppercase tracking-widest font-bold text-[#7a7288] block mb-1">Starting at</span>
                            <div class="flex items-baseline gap-3 flex-wrap">
                                <span class="text-3xl font-black">{!! $currencyPrefix !!}{{ number_format($startingPrice, 2) }}<span class="text-base font-semibold text-[#7a7288]">/mo*</span></span>
                                @if($maxDiscount > 0)
                                    <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full">Save {{ $maxDiscount }}%</span>
                                @endif
                            </div>
                        </div>
                    @endif
                    <div>
                        <a href="#plansData" class="wcm-cta">Get WooCommerce Hosting <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="lg:col-span-6 flex justify-center">
                    {{-- Vector 1: modern storefront --}}
                    <svg viewBox="0 0 640 480" class="w-full max-w-[540px] h-auto drop-shadow-xl" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <linearGradient id="wcmHeroA" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#0EA5E9"/>
                                <stop offset="100%" stop-color="#0ea5e9"/>
                            </linearGradient>
                        </defs>
                        <rect x="48" y="80" width="340" height="260" rx="28" fill="#fff" stroke="#e2e8f0" stroke-width="2"/>
                        <rect x="48" y="80" width="340" height="70" rx="28" fill="url(#wcmHeroA)"/>
                        <rect x="48" y="120" width="340" height="30" fill="url(#wcmHeroA)"/>
                        <text x="78" y="125" font-family="Poppins, sans-serif" font-size="20" font-weight="700" fill="#fff">STOREFRONT</text>
                        <rect x="80" y="178" width="120" height="120" rx="18" fill="#eef2ff"/>
                        <rect x="224" y="178" width="120" height="120" rx="18" fill="#e0f2fe"/>
                        <circle cx="140" cy="228" r="20" fill="#fff" stroke="#0EA5E9" stroke-width="4"/>
                        <rect x="246" y="208" width="76" height="10" rx="5" fill="#94a3b8"/>
                        <rect x="246" y="230" width="56" height="10" rx="5" fill="#94a3b8"/>
                        <rect x="246" y="252" width="66" height="10" rx="5" fill="#0ea5e9"/>
                        <rect x="300" y="48" width="260" height="180" rx="24" fill="#0f172a"/>
                        <rect x="324" y="72" width="212" height="132" rx="16" fill="#1e293b"/>
                        <path d="M348 168h36l16-42h86l20 42h28" fill="none" stroke="#38bdf8" stroke-width="6" stroke-linejoin="round" stroke-linecap="round"/>
                        <circle cx="398" cy="186" r="12" fill="#0EA5E9"/>
                        <circle cx="482" cy="186" r="12" fill="#0EA5E9"/>
                        <rect x="430" y="280" width="160" height="100" rx="20" fill="#fff" stroke="#e2e8f0" stroke-width="2"/>
                        <text x="454" y="328" font-family="Poppins, sans-serif" font-size="15" font-weight="700" fill="#0f172a">CHECKOUT</text>
                        <text x="454" y="354" font-family="Poppins, sans-serif" font-size="12" fill="#0EA5E9">Fast · Encrypted</text>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    {{-- USP STRIP --}}
    <section class="hosting-trust-strip">
        <div class="wcm-wrap">
            <div class="hosting-trust-box">
                <div class="hosting-trust-grid">
                    @foreach([
                        ['fa-database', 'NVMe SSD Storage'],
                        ['fa-bolt', 'LiteSpeed Web Server'],
                        ['fa-lock', 'Free SSL'],
                        ['fa-exchange-alt', 'Free Migration'],
                        ['fa-cloud', 'Cloudflare CDN'],
                        ['fa-headset', '24/7 Support'],
                    ] as $usp)
                        <div class="hosting-trust-item"><i class="fas {{ $usp[0] }}"></i><span>{{ $usp[1] }}</span></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- PLANS (existing pricing + billing cycles) --}}
    <section class="bg-white py-14 lg:py-20">
        <div id="plansData" class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-black text-center text-gray-900 mb-4">WooCommerce Hosting Plans</h2>
            <p class="text-gray-600 text-lg text-center max-w-3xl mx-auto mb-8">Choose a WooCommerce hosting plan with the right performance, resources, and flexibility to support your store at every stage of growth.</p>
            <div id="plans" class="flex justify-center mb-8">
                <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
                    <button data-period="monthly" class="px-4 py-2 rounded-md font-medium billing-btn bg-primary-hover text-white">Monthly</button>
                    <button data-period="annually" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> Yearly @if(($data[0]->usd_discounted_annually ?? 0) > 0) (Save {{ $data[0]->usd_discounted_annually }}%) @endif </button>
                    <button data-period="biennially" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> 2 Years @if(($data[0]->usd_discounted_biennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_biennially }}%) @endif </button>
                    <button data-period="triennially" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> 3 Years @if(($data[0]->usd_discounted_triennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_triennially }}%) @endif </button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($data as $plan)
<div class="plan-card p-6 md:p-8 lg:p-10 flex flex-col transform transition-all duration-300 {{ !empty($plan->is_featured) ? 'lg:scale-105 z-10 scale-100' : '' }} relative h-full bg-[#f3f6fa] rounded-[24px] lg:rounded-[36px]" style="border: 1px solid #0EA5E9; box-shadow: 12px 12px 24px rgba(163, 177, 198, 0.4), -12px -12px 24px rgba(255, 255, 255, 0.8), inset 4px 4px 10px rgba(255, 255, 255, 0.7), inset -4px -4px 10px rgba(163, 177, 198, 0.1);" data-plan="{{ $plan->slug2 ?? '' }}">
    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg shadow-sky-500/30">{{ $plan->badge_text }}</span></div>
    @endif
    <h3 class="text-2xl font-bold text-gray-900 mb-2 text-center">{{ $plan->name }}</h3>
    <div class="text-center h-[28px] mb-2">
        <div class="bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full inline-block discount-badge hidden shadow-md">
            Save <span class="discount-percent">{{ $plan->usd_discounted_annually ?? 0 }}</span>%
        </div>
    </div>
    <div class="text-center mb-6 h-[80px]">
        <div class="text-4xl font-black text-[#0EA5E9] mb-1 flex items-center justify-center">
            <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span class="text-xl text-gray-500 font-medium">/mo</span>
        </div>
        <p class="text-sm text-gray-500 plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
        <div class="text-xs text-gray-500 line-through mt-0.5 original-price font-medium" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
    </div>
    <ul class="text-left space-y-4 mb-8 flex-1 mt-2">
        @php $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : []; @endphp
        @if(is_array($features))
            @foreach($features as $feature)
            <li><i class="fas fa-check text-[#10B981] mr-2 text-lg"></i> <span class="text-gray-700 font-medium text-sm">{{ $feature }}</span></li>
            @endforeach
        @endif
    </ul>
    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="w-full mt-auto py-4 text-white hover:text-white visited:text-white text-center rounded-full font-bold shadow-[8px_8px_16px_rgba(14,165,233,0.3),-8px_-8px_16px_rgba(255,255,255,0.8),inset_4px_4px_8px_rgba(255,255,255,0.2),inset_-4px_-4px_8px_rgba(0,0,0,0.1)] hover:-translate-y-0.5 hover:shadow-[10px_10px_20px_rgba(14,165,233,0.4),-10px_-10px_20px_rgba(255,255,255,0.9),inset_4px_4px_8px_rgba(255,255,255,0.3),inset_-4px_-4px_8px_rgba(0,0,0,0.1)] transition-all bg-[#0EA5E9] block border border-[#0EA5E9] outline-none">Select Plan</a>
</div>
            @endforeach
            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const billingButtons = document.querySelectorAll('.billing-btn');
        const defaultPeriod = 'monthly';
        function safeQuerySelector(selector, parent = document) {
            try { return parent.querySelector(selector); } catch (e) { return null; }
        }
        function updatePrices(period) {
            billingButtons.forEach(btn => {
                if (btn && btn.dataset.period === period) {
                    btn.classList.remove('bg-transparent', 'text-gray-600', 'bg-primary-hover', 'bg-primary', 'text-white');
                    btn.classList.add('bg-primary-hover', 'text-white');
                } else if (btn) {
                    btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white');
                    btn.classList.add('bg-transparent', 'text-gray-600');
                }
            });
            document.querySelectorAll('.plan-card').forEach(card => {
                if (!card) return;
                const priceElement = safeQuerySelector('.plan-price', card);
                const totalElement = safeQuerySelector('.plan-total', card);
                const originalPriceElement = safeQuerySelector('.original-price', card);
                const discountBadge = safeQuerySelector('.discount-badge', card);
                if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) return;
                const curr = priceElement.dataset.curr;
                const monthlyPrice = parseFloat(priceElement.dataset.monthly);
                const periodPrice = parseFloat(priceElement.dataset[period]);
                if (isNaN(monthlyPrice) || isNaN(periodPrice)) return;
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
                    const discountPercent = Math.round((1 - (periodPrice / (monthlyPrice * months))) * 100);
                    const discountPercentElement = safeQuerySelector('.discount-percent', discountBadge);
                    if (discountPercentElement) discountPercentElement.textContent = discountPercent;
                    discountBadge.classList.toggle('hidden', !(discountPercent > 0));
                }
            });
        }
        billingButtons.forEach(button => {
            if (button) button.addEventListener('click', function () { updatePrices(this.dataset.period); });
        });
        if (billingButtons.length > 0) updatePrices(defaultPeriod);
        if (typeof loadCurrencies === 'function') {
            try { loadCurrencies(); } catch (e) {
                const currencySwitcher = document.querySelector('.currency-switcher');
                if (currencySwitcher) currencySwitcher.style.display = 'none';
            }
        }
    });
    </script>

    {{-- WHAT IS WOOCOMMERCE HOSTING — BENTO --}}
    <section class="wcm-s-what py-16 lg:py-24">
        <div class="wcm-wrap">
            <div class="max-w-3xl mb-12">
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-indigo-600 mb-3">The foundation</p>
                <h2 class="text-3xl md:text-4xl font-black mb-5 leading-tight text-slate-900">What Is WooCommerce Hosting?</h2>
                <p class="text-lg text-slate-600 leading-relaxed mb-4">WooCommerce hosting is web hosting optimized to run WooCommerce stores with the performance, security, resources, and scalability needed for online shopping. Unlike basic hosting, it is designed to support the dynamic workloads created by products, carts, customer accounts, orders, payments, and checkout processes.</p>
                <p class="text-lg text-slate-600 leading-relaxed">For a WooCommerce store, the hosting environment matters because your website is doing more than serving pages. It is constantly working with WordPress, WooCommerce, databases, PHP processes, plugins, and customer activity.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4 md:gap-5">
                {{-- Large: WordPress Compatibility --}}
                <div class="md:col-span-2 xl:col-span-4 xl:row-span-2 bg-white rounded-[1.75rem] border border-slate-200/80 p-7 md:p-9 shadow-sm min-h-[280px] flex flex-col">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-5">
                        <i class="fas fa-wordpress text-xl"></i>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-black text-slate-900 mb-3">WordPress Compatibility</h3>
                    <p class="text-slate-600 text-base leading-relaxed flex-1">WooCommerce runs on WordPress, so the hosting environment needs to support WordPress reliably. A compatible setup helps the store, themes, plugins, and WordPress core work together without unnecessary server-side limitations.</p>
                </div>

                {{-- Tall accent: WooCommerce Compatibility --}}
                <div class="xl:col-span-2 xl:row-span-2 bg-gradient-to-br from-indigo-600 to-sky-500 rounded-[1.75rem] p-7 md:p-8 text-white shadow-lg shadow-indigo-500/20 min-h-[280px] flex flex-col">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center mb-5">
                        <i class="fas fa-bag-shopping text-xl"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-black mb-3">WooCommerce Compatibility</h3>
                    <p class="text-indigo-50 text-sm md:text-base leading-relaxed">WooCommerce adds ecommerce functionality such as product catalogs, shopping carts, checkout, orders, and inventory management. WooCommerce hosting provides an environment suited to these dynamic operations, helping stores remain responsive as their product catalog and customer activity increase.</p>
                </div>

                <div class="xl:col-span-2 bg-white rounded-[1.75rem] border border-slate-200/80 p-7 shadow-sm min-h-[200px]">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Database Requirements</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">Every WooCommerce store relies heavily on its database to manage products, orders, customers, settings, and other store information. Reliable database performance is therefore essential for keeping product pages, account areas, search, cart, and checkout responsive.</p>
                </div>

                <div class="xl:col-span-2 bg-white rounded-[1.75rem] border border-slate-200/80 p-7 shadow-sm min-h-[200px]">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">PHP Resources</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">WooCommerce and many WordPress plugins depend on PHP to process requests and run store functionality. Adequate CPU, RAM, PHP workers, and support for modern PHP versions can help your store handle multiple requests efficiently, particularly during busy periods.</p>
                </div>

                <div class="xl:col-span-2 bg-slate-900 rounded-[1.75rem] p-7 text-white shadow-lg min-h-[200px] border border-slate-800">
                    <div class="w-11 h-11 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center mb-4">
                        <i class="fas fa-gauge-high"></i>
                    </div>
                    <h3 class="text-xl font-black mb-2">Performance</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">A fast WooCommerce store creates less friction between browsing and buying. NVMe SSD storage, LiteSpeed, caching, CDN delivery, and a well-configured server can reduce loading times and help pages respond smoothly as visitors browse products or move through checkout.</p>
                </div>

                <div class="md:col-span-1 xl:col-span-3 bg-white rounded-[1.75rem] border border-slate-200/80 p-7 md:p-8 shadow-sm min-h-[200px]">
                    <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Security</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">An online store handles valuable business and customer information, making security a core hosting requirement. Features such as SSL, server-level protection, malware detection, firewalls, secure backups, and regular monitoring can add important layers of protection around your WooCommerce website.</p>
                </div>

                <div class="md:col-span-1 xl:col-span-3 bg-gradient-to-br from-slate-50 to-indigo-50 rounded-[1.75rem] border border-indigo-100 p-7 md:p-8 shadow-sm min-h-[200px]">
                    <div class="w-11 h-11 rounded-xl bg-white text-indigo-600 flex items-center justify-center mb-4 shadow-sm">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Scalability</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">As your store grows, so do its products, visitors, orders, and resource requirements. Good WooCommerce hosting should make it possible to increase resources as needed, allowing the hosting environment to keep pace with growing traffic and store activity without forcing an unnecessary migration to a completely different platform.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- WHY SPECIALIZED --}}
    <section class="wcm-s-special py-16 lg:py-24">
        <div class="wcm-wrap">
            <div class="max-w-3xl mb-12">
                <h2 class="text-3xl md:text-4xl font-black mb-5">Why Does Your WooCommerce Store Need Specialized Hosting?</h2>
                <p class="text-lg text-violet-100 leading-relaxed">WooCommerce stores handle more than regular websites. They process products, customer accounts, orders, inventory, carts, payments, and plugins, making reliable hosting essential for smooth store operations.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach([
                    ['WooCommerce Stores Are Database-Driven','WooCommerce constantly reads and updates database information, including products, customers, orders, inventory, carts, and checkout details. A well-optimized database environment helps these requests process efficiently.'],
                    ['Dynamic Pages Need More Server Resources','Pages such as product searches, customer accounts, carts, and checkout require server-side processing. Sufficient CPU, RAM, PHP resources, and database capacity help keep these functions responsive.'],
                    ['Traffic Spikes Can Affect Store Performance','Sales, promotions, and product launches can bring sudden traffic increases. Hosting with adequate resources, caching, CDN support, and scalability helps your store handle busy periods without unnecessary slowdowns.'],
                    ['Slow Checkout Can Affect Revenue','Checkout is where browsing turns into a purchase. Slow page responses or delays during cart and checkout can frustrate customers and contribute to abandoned orders. Reliable hosting helps keep the buying process quick and consistent.']
                ] as $i => $item)
                    <div class="wcm-glass p-7">
                        <div class="text-sky-300 font-black text-sm mb-3">0{{ $i + 1 }}</div>
                        <h3 class="text-xl font-black mb-3">{{ $item[0] }}</h3>
                        <p class="text-violet-100 text-sm leading-relaxed">{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- WHY CHOOSE --}}
    <section class="wcm-s-choose py-16 lg:py-24">
        <div class="wcm-wrap">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-black mb-4">Why Choose CloudCareHost for WooCommerce Hosting?</h2>
                <p class="text-lg text-slate-600 leading-relaxed">CloudCareHost combines WooCommerce-focused infrastructure, modern performance technology, security, and responsive support to give online stores a dependable hosting foundation. From launching a new store to handling growing traffic, the environment is built to support the demands of ecommerce.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-14">
                @foreach([
                    ['WooCommerce-Optimized Hosting Environment','A hosting setup designed to support WordPress, WooCommerce, plugins, products, orders, and dynamic store functionality.'],
                    ['NVMe SSD Storage','Faster storage helps your store access files and data more efficiently, supporting quicker page responses.'],
                    ['LiteSpeed Web Server & Caching','LiteSpeed and caching technology help deliver WooCommerce pages faster while reducing unnecessary server workload.'],
                    ['Cloudflare CDN','Delivers static website content from locations closer to visitors, helping improve loading times for customers in different regions.'],
                    ['Free SSL & Website Security','Protect customer connections and strengthen your store with SSL and essential security protection.'],
                    ['Free WooCommerce Migration','Move an existing WooCommerce store to CloudCareHost without handling the migration process alone.'],
                    ['24/7 Human Technical Support','Get assistance from a technical support team whenever hosting issues or questions arise.'],
                    ['Scalable Resources','Upgrade your hosting resources as your product catalog, traffic, and order volume increase.']
                ] as $row)
                    <div class="wcm-card p-6 flex gap-4">
                        <span class="w-10 h-10 shrink-0 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center"><i class="fas fa-check text-xs"></i></span>
                        <div>
                            <h3 class="font-black mb-1">{{ $row[0] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $row[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="wcm-card p-8">
                    <h3 class="text-2xl font-black mb-3">Built for Fast WooCommerce Store Performance</h3>
                    <p class="text-slate-600 mb-6 leading-relaxed">Store speed can influence how customers browse products, interact with your website, and complete purchases. CloudCareHost uses a performance-focused hosting stack to help WooCommerce stores load efficiently and remain responsive under everyday workloads.</p>
                    <ul class="space-y-3 text-sm">
                        @foreach([
                            ['NVMe SSD Storage','Provides faster data access than traditional storage, helping improve overall server responsiveness.'],
                            ['LiteSpeed Web Server','Built to handle web requests efficiently and deliver dynamic content with lower processing overhead.'],
                            ['Advanced Caching','Stores frequently requested content to reduce repeated processing and improve page delivery.'],
                            ['Optimized PHP & PHP Workers','Helps WooCommerce process dynamic requests efficiently, particularly when multiple visitors are active.'],
                            ['Cloudflare CDN','Distributes static content across a global network to reduce the distance between your store and its visitors.'],
                            ['Optimized Database Performance','Helps WooCommerce efficiently manage products, customers, orders, inventory, and other store data.'],
                            ['HTTP/2 & Modern Web Technologies','Supports efficient connections and modern methods of delivering website resources for a smoother browsing experience.']
                        ] as $p)
                            <li class="border-t-2 border-[#16111f]/10 pt-3"><strong class="block text-[#16111f]">{{ $p[0] }}</strong><span class="text-slate-600">{{ $p[1] }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="rounded-3xl bg-slate-950 text-white p-8">
                    <h3 class="text-2xl font-black mb-3">Secure Hosting for Your WooCommerce Store</h3>
                    <p class="text-violet-100 mb-6 leading-relaxed">Protect your store, customer data, and business operations with multiple layers of security built into your CloudCareHost hosting environment.</p>
                    {{-- Vector 2: brutalist shield --}}
                    <svg viewBox="0 0 420 160" class="w-full h-auto mb-6" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M210 12l130 40v48c0 52-48 78-130 96C128 178 80 152 80 100V52L210 12z" fill="#7c3aed" stroke="#fde68a" stroke-width="6"/>
                        <path d="M162 88l28 28 68-72" fill="none" stroke="#fde68a" stroke-width="10" stroke-linecap="square"/>
                    </svg>
                    <ul class="space-y-4 text-sm">
                        @foreach([
                            ['Free SSL Certificate','Encrypt customer data and create a secure connection across your WooCommerce store.'],
                            ['Web Application Firewall','Filter suspicious web traffic and help block malicious requests before they reach your website.'],
                            ['Malware Protection','Detect and protect your store against malicious files and harmful website activity.'],
                            ['DDoS Protection','Help keep your store accessible by mitigating traffic attacks designed to overwhelm your server.'],
                            ['Secure Server Infrastructure','Run your WooCommerce store on a hosting environment built with security and reliability in mind.'],
                            ['Automated Backups','Keep regular copies of your website data so your store can be restored when needed.'],
                            ['Account & Website Isolation','Help contain security issues by keeping websites and hosting accounts separated from one another.']
                        ] as $s)
                            <li><strong class="block text-amber-300">{{ $s[0] }}</strong><span class="text-violet-100">{{ $s[1] }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- EVERYTHING YOU NEED --}}
    <section class="wcm-s-manage py-16 lg:py-24">
        <div class="wcm-wrap">
            <div class="max-w-3xl mb-12">
                <h2 class="text-3xl md:text-4xl font-black mb-4">Everything You Need to Manage Your WooCommerce Store</h2>
                <p class="text-lg text-slate-600 leading-relaxed">CloudCareHost gives you the hosting foundation to run your WooCommerce store while WooCommerce provides the tools to manage your day-to-day ecommerce operations.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-12">
                @foreach([
                    ['WordPress & WooCommerce','Run WordPress and WooCommerce together on a hosting environment built for online stores.'],
                    ['Product Management','Add products, organize categories, manage prices, and keep your inventory up to date.'],
                    ['Payment Gateways','Connect supported payment methods and give customers a convenient way to complete purchases.'],
                    ['Shipping & Tax','Configure shipping methods, delivery options, and tax settings based on your store\'s requirements.'],
                    ['Themes & Plugins','Customize your store and add new functionality with WooCommerce-compatible themes and plugins.'],
                    ['Customer Accounts','Let customers manage their profiles, addresses, orders, and account information from one place.']
                ] as $e)
                    <div class="rounded-2xl bg-white/90 border border-cyan-100 p-6 shadow-sm">
                        <h3 class="font-black text-lg mb-2">{{ $e[0] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $e[1] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="wcm-card p-8 lg:p-10">
                <h3 class="text-2xl font-black mb-3">Built for the WooCommerce Ecosystem</h3>
                <p class="text-slate-600 leading-relaxed mb-8 max-w-3xl">WooCommerce works with a wide range of tools that help store owners build, sell, optimize, and manage their businesses. CloudCareHost provides a hosting environment that supports the core WordPress and WooCommerce stack along with the themes, plugins, and services commonly used to extend an online store.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach([
                        ['WordPress & WooCommerce','Build the foundation of your store with WordPress and WooCommerce.'],
                        ['Themes & Elementor','Create and customize storefronts using compatible themes and page-building tools.'],
                        ['Payment & Shipping Plugins','Add payment methods and shipping functionality suited to your customers and products.'],
                        ['SEO & Analytics Tools','Optimize product pages, monitor traffic, and understand how visitors interact with your store.'],
                        ['Caching & Performance Plugins','Improve website performance with compatible caching and optimization tools.'],
                        ['Security Plugins','Add additional website-level security controls alongside your hosting protection.']
                    ] as $eco)
                        <div class="flex gap-3 items-start border-l-4 border-violet-600 pl-4 py-1">
                            <div>
                                <div class="font-black">{{ $eco[0] }}</div>
                                <p class="text-sm text-slate-600">{{ $eco[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- STORE TYPES — BENTO --}}
    <section class="wcm-s-types py-16 lg:py-24">
        <div class="wcm-wrap">
            <div class="text-center max-w-3xl mx-auto mb-14">
                <h2 class="text-3xl md:text-4xl font-black mb-4 text-white">WooCommerce Hosting for Every Type of Online Store</h2>
                <p class="text-lg text-slate-200 leading-relaxed">Whether you're launching your first product or managing an established ecommerce business, CloudCareHost provides WooCommerce hosting designed to support different store sizes and business models.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4 md:gap-5 auto-rows-fr">
                {{-- Large feature tile --}}
                <div class="md:col-span-2 xl:col-span-4 xl:row-span-2 bg-white rounded-[1.75rem] p-7 md:p-9 shadow-xl shadow-black/20 flex flex-col justify-between min-h-[280px]">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-5">
                            <i class="fas fa-store text-2xl"></i>
                        </div>
                        <h3 class="text-2xl md:text-3xl font-black text-slate-900 mb-3">Small Business Stores</h3>
                        <p class="text-slate-500 text-base leading-relaxed mb-6 max-w-lg">Launch a professional online store without taking on unnecessary hosting complexity.</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['Ideal for first launches','Simple setup','Managed environment','Room to grow'] as $tag)
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sky-50 text-sky-700 text-xs font-bold"><i class="fas fa-check text-[10px]"></i>{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                    <a href="#plansData" class="mt-8 inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-[#0EA5E9] text-[#0EA5E9] font-bold hover:bg-sky-50 transition-colors w-fit">Get Started</a>
                </div>

                <div class="xl:col-span-2 bg-gradient-to-br from-indigo-600 to-sky-500 rounded-[1.75rem] p-7 text-white shadow-xl shadow-indigo-900/30 min-h-[200px] flex flex-col">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center mb-4"><i class="fas fa-chart-line text-xl"></i></div>
                    <h3 class="text-xl font-black mb-2">Growing Ecommerce Stores</h3>
                    <p class="text-indigo-50 text-sm leading-relaxed flex-1">Support increasing products, visitors, orders, and resource requirements as your business expands.</p>
                </div>

                <div class="xl:col-span-2 bg-white rounded-[1.75rem] p-7 shadow-xl shadow-black/20 min-h-[200px] flex flex-col">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4"><i class="fas fa-bolt text-xl"></i></div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">High-Traffic WooCommerce Stores</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Get a hosting environment designed to handle higher visitor volumes and demanding store activity.</p>
                </div>

                <div class="xl:col-span-2 bg-white rounded-[1.75rem] p-7 shadow-xl shadow-black/20 min-h-[210px] flex flex-col">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4"><i class="fas fa-boxes-stacked text-xl"></i></div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Product Catalog Websites</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Manage large product collections with hosting suited to database-driven WooCommerce websites.</p>
                </div>

                <div class="xl:col-span-2 bg-slate-900 rounded-[1.75rem] p-7 text-white shadow-xl shadow-black/40 min-h-[210px] flex flex-col border border-white/10">
                    <div class="w-12 h-12 rounded-2xl bg-sky-500/20 text-sky-300 flex items-center justify-center mb-4"><i class="fas fa-file-arrow-down text-xl"></i></div>
                    <h3 class="text-xl font-black mb-2">Digital Product Stores</h3>
                    <p class="text-slate-300 text-sm leading-relaxed">Sell downloads, memberships, courses, software, and other digital products through WooCommerce.</p>
                </div>

                <div class="xl:col-span-2 bg-white rounded-[1.75rem] p-7 shadow-xl shadow-black/20 min-h-[210px] flex flex-col">
                    <div class="w-12 h-12 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center mb-4"><i class="fas fa-arrows-rotate text-xl"></i></div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Subscription-Based Stores</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Support recurring products and subscription services with a reliable hosting foundation.</p>
                </div>

                {{-- Wide bottom tile --}}
                <div class="md:col-span-2 xl:col-span-6 bg-white rounded-[1.75rem] p-7 md:p-9 shadow-xl shadow-black/20">
                    <div class="flex flex-col md:flex-row md:items-center gap-6 md:gap-10">
                        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0"><i class="fas fa-handshake text-2xl"></i></div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-black text-slate-900 mb-2">B2B WooCommerce Stores</h3>
                            <p class="text-slate-500 leading-relaxed max-w-3xl">Build online ordering experiences for business customers, wholesale buyers, and trade-focused ecommerce operations.</p>
                        </div>
                        <a href="#plansData" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#0EA5E9] text-white font-bold hover:bg-[#0284c7] border border-[#0EA5E9] transition-colors shrink-0">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MIGRATE --}}
    <section id="wcm-migrate" class="wcm-s-migrate py-16 lg:py-24">
        <div class="wcm-wrap">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-black mb-4 text-slate-900">Migrate Your WooCommerce Store to CloudCareHost</h2>
                <p class="text-lg text-slate-600 leading-relaxed">Moving a live WooCommerce store does not have to mean rebuilding everything from scratch. CloudCareHost helps make the transition straightforward, with a guided migration process designed to keep your store's files, database, products, and essential settings intact.</p>
            </div>

            <div class="bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(15,23,42,0.08)] border border-slate-100 overflow-hidden mb-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    <div class="lg:col-span-7 p-8 md:p-10 lg:p-12 flex flex-col justify-center">
                        <h3 class="text-2xl md:text-3xl font-black text-slate-900 mb-3">Free WooCommerce Migration</h3>
                        <p class="text-slate-500 text-base md:text-lg leading-relaxed mb-6 max-w-xl">Switch from your current host with expert help. We move your store carefully so you can test before going live and keep downtime to a minimum.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mb-8">
                            @foreach([
                                'Website & Database migration',
                                'Products, orders & settings',
                                'DNS & Server configuration review',
                                'Post-migration testing'
                            ] as $point)
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-sky-500 text-white flex items-center justify-center shrink-0"><i class="fas fa-check text-[10px]"></i></span>
                                    <span class="text-sky-700 font-semibold text-sm">{{ $point }}</span>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl border border-[#0EA5E9] text-[#0EA5E9] font-bold hover:bg-sky-50 transition-colors w-fit">Get Started</a>
                    </div>
                    <div class="lg:col-span-5 bg-gradient-to-br from-slate-50 to-sky-50 p-8 md:p-10 flex items-center justify-center relative min-h-[300px]">
                        <div class="relative w-full max-w-[300px]">
                            <div class="rounded-2xl bg-white border border-slate-200 shadow-lg p-5">
                                <div class="space-y-3 text-sm mb-4">
                                    <div class="flex justify-between"><span class="text-slate-600">Files Transferred</span><span class="text-emerald-600 font-bold">100%</span></div>
                                    <div class="flex justify-between"><span class="text-slate-600">Database Sync</span><span class="text-sky-600 font-bold">Complete</span></div>
                                    <div class="flex justify-between"><span class="text-slate-600">DNS &amp; SSL Verified</span><span class="text-indigo-600 font-bold">Done</span></div>
                                </div>
                                <div class="flex justify-between text-xs text-slate-500 mb-1"><span>Migration progress</span><span>98%</span></div>
                                <div class="h-2.5 rounded-full bg-slate-100 overflow-hidden"><div class="h-full w-[98%] bg-sky-500 rounded-full"></div></div>
                            </div>
                            <div class="absolute -left-4 bottom-8 bg-white rounded-xl shadow-xl border border-slate-100 px-4 py-3 flex items-center gap-3">
                                <span class="w-9 h-9 rounded-full bg-sky-500 text-white flex items-center justify-center"><i class="fas fa-check"></i></span>
                                <span class="text-sm font-bold text-slate-800">Migration Completed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach([
                    ['Step 1','Choose Your WooCommerce Hosting Plan','Select the CloudCareHost plan that matches your store\'s current requirements and expected growth.'],
                    ['Step 2','Our Team Helps Move Your Store','Share the necessary hosting details with our team, and we\'ll help transfer your WooCommerce website and its associated data to CloudCareHost.'],
                    ['Step 3','Test Your Store Before Going Live','Before switching over, your store can be checked for important functionality such as products, pages, plugins, customer accounts, cart, and checkout.'],
                    ['Step 4','Update DNS & Launch','Once everything is ready, update your domain\'s DNS records to point to CloudCareHost and bring your WooCommerce store live.']
                ] as $step)
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 flex gap-4">
                        <div class="wcm-num shrink-0">{{ $loop->iteration }}</div>
                        <div>
                            <div class="text-xs font-extrabold uppercase tracking-widest text-sky-600 mb-1">{{ $step[0] }}</div>
                            <h3 class="font-black text-lg mb-1 text-slate-900">{{ $step[1] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $step[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- VS REGULAR --}}
    <section class="wcm-s-compare py-16 lg:py-24">
        <div class="wcm-wrap">
            <h2 class="text-3xl md:text-4xl font-black text-center mb-4">WooCommerce Hosting vs Regular Web Hosting</h2>
            <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-10 leading-relaxed">Regular web hosting can be suitable for blogs, portfolios, and simple business websites. A WooCommerce store has different requirements because it handles products, customer accounts, orders, carts, checkout activity, and database-driven requests.</p>
            <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-[820px] w-full text-sm">
                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th class="px-5 py-4 text-left font-black">Feature</th>
                            <th class="px-5 py-4 text-left font-black">WooCommerce Hosting</th>
                            <th class="px-5 py-4 text-left font-black">Regular Web Hosting</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['WooCommerce Optimization','Environment configured for WooCommerce workloads','General-purpose hosting'],
                            ['eCommerce Performance','Built to support dynamic store activity','Primarily designed for standard websites'],
                            ['Dynamic Database Workloads','Better suited to frequent product, order, and customer data requests','Suitable for lighter database workloads'],
                            ['Caching','Performance caching suited to ecommerce environments','Standard website caching'],
                            ['eCommerce Security','Security considerations for online stores and customer data','General website security'],
                            ['Scalability','Resources can be increased as store demands grow','Depends on the hosting plan and infrastructure'],
                            ['Migration Assistance','Dedicated WooCommerce migration support','May require manual migration'],
                            ['Store Support','Support focused on hosting and WooCommerce-related requirements','General hosting support']
                        ] as $r)
                            <tr class="border-t border-slate-100 {{ $loop->odd ? 'bg-slate-50' : 'bg-white' }}">
                                <td class="px-5 py-4 font-black">{{ $r[0] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $r[1] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $r[2] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-8 max-w-3xl mx-auto text-slate-600 leading-relaxed text-lg border-l-4 border-violet-600 pl-5">The key difference is the workload. A regular website mainly delivers content, while a WooCommerce store needs to process ongoing customer and transaction activity. Choosing hosting that is prepared for those demands can give your store a more dependable foundation for growth.</p>
        </div>
    </section>

    {{-- VS VPS --}}
    <section class="wcm-s-vps py-16 lg:py-24">
        <div class="wcm-wrap">
            <h2 class="text-3xl md:text-4xl font-black text-center mb-4">WooCommerce Hosting vs VPS Hosting: Which Is Right for You?</h2>
            <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-12 leading-relaxed">The right hosting depends on your store's size, traffic, technical requirements, and how much server management you want to handle. WooCommerce hosting is usually the simpler choice for store owners, while VPS hosting offers greater control and dedicated resources for more demanding workloads.</p>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="wcm-card p-8">
                    <div class="wcm-stamp mb-5">Managed start</div>
                    <h3 class="text-2xl font-black mb-4">WooCommerce Hosting</h3>
                    <p class="text-xs font-extrabold uppercase tracking-widest mb-3">Best for</p>
                    <ul class="space-y-2 text-sm text-slate-600 mb-6">
                        <li>Small businesses launching an online store</li>
                        <li>New WooCommerce websites</li>
                        <li>Growing ecommerce stores</li>
                        <li>Store owners who prefer a managed hosting environment</li>
                        <li>Businesses that want to focus on selling rather than server administration</li>
                    </ul>
                    <p class="text-sm leading-relaxed text-slate-600">WooCommerce hosting is a practical starting point when the priority is getting a store online with the right hosting environment without taking on complex server management.</p>
                </div>
                <div class="wcm-card p-8">
                    <div class="wcm-stamp mb-5" style="background:#c4b5fd">More control</div>
                    <h3 class="text-2xl font-black mb-4">VPS Hosting</h3>
                    <p class="text-xs font-extrabold uppercase tracking-widest mb-3">Best for</p>
                    <ul class="space-y-2 text-sm text-slate-600 mb-6">
                        <li>Larger or high-traffic WooCommerce stores</li>
                        <li>Businesses with specific server configurations</li>
                        <li>Developers and technical teams</li>
                        <li>Stores requiring greater control over the server environment</li>
                        <li>Websites with higher CPU, RAM, or processing requirements</li>
                    </ul>
                    <p class="text-sm leading-relaxed text-slate-600">A VPS gives you more control over the server environment, making it useful when your store has outgrown standard hosting or requires custom configurations.</p>
                </div>
                <div class="rounded-3xl bg-slate-950 text-white p-8">
                    <div class="wcm-stamp mb-5">Maximum isolation</div>
                    <h3 class="text-2xl font-black mb-4">Dedicated Server</h3>
                    <p class="text-xs font-extrabold uppercase tracking-widest mb-3 text-amber-300">Best for</p>
                    <ul class="space-y-2 text-sm text-violet-100 mb-6">
                        <li>Very high-traffic ecommerce stores</li>
                        <li>Large and resource-intensive databases</li>
                        <li>Enterprise WooCommerce workloads</li>
                        <li>Businesses requiring maximum dedicated server resources</li>
                    </ul>
                    <p class="text-sm leading-relaxed text-violet-100">Dedicated hosting provides an entire physical server for your business, making it suitable for stores with substantial traffic and consistently demanding workloads.</p>
                </div>
            </div>
            <p class="mt-10 max-w-3xl mx-auto text-center text-slate-600 text-lg leading-relaxed">For most small and growing stores, specialized WooCommerce hosting offers a simpler starting point. As traffic, orders, and resource requirements increase, moving to VPS or dedicated hosting can provide additional capacity and control.</p>
        </div>
    </section>

    {{-- SEO / PERFORMANCE --}}
    <section class="wcm-s-seo py-16 lg:py-24">
        <div class="wcm-wrap">
            <h2 class="text-3xl md:text-4xl font-black text-center mb-4">How WooCommerce Hosting Affects SEO and Store Performance</h2>
            <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-6 leading-relaxed">WooCommerce hosting can influence SEO indirectly by affecting server response times, page performance, website availability, and the overall experience visitors have on your store. Hosting is not a standalone ranking shortcut, but a slow or unreliable server can make it harder to deliver a fast, accessible website.</p>
            <p class="text-slate-600 text-center max-w-3xl mx-auto mb-12 leading-relaxed">A strong hosting environment gives your website a better technical foundation. From there, factors such as website code, images, themes, plugins, caching, and content also determine the final page experience.</p>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-5 space-y-4">
                    @foreach([
                        ['TTFB','Time to First Byte measures how quickly a visitor\'s browser receives the first byte of data from your server. Server resources, application processing, database performance, and network conditions can all influence TTFB. For WooCommerce stores, efficient server processing can help reduce delays before a page begins loading.'],
                        ['LCP','Largest Contentful Paint measures how quickly the main visible content on a page loads. A capable hosting environment can help deliver server responses and website resources efficiently, while image optimization, caching, and frontend performance also play important roles.'],
                        ['INP','Interaction to Next Paint measures how responsive a website feels when visitors interact with it. WooCommerce stores often include interactive elements such as product filters, carts, account areas, and checkout fields, so efficient processing can contribute to a more responsive experience.'],
                        ['CLS','Cumulative Layout Shift measures unexpected movement of page content while a page loads. Hosting alone does not determine CLS, but reliable resource delivery combined with properly sized images, fonts, and page elements can help create a more stable layout.']
                    ] as $m)
                        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                            <div class="font-black text-violet-700 tracking-widest text-sm mb-2">{{ $m[0] }}</div>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $m[1] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="lg:col-span-7 rounded-3xl bg-slate-950 text-white p-8">
                    <h3 class="text-2xl font-black mb-4">Hosting foundation → shopping experience</h3>
                    {{-- Vector 4: minimal chart --}}
                    <svg viewBox="0 0 620 220" class="w-full h-auto mb-8" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="16" y="16" width="588" height="188" fill="none" stroke="#fde68a" stroke-width="4"/>
                        <path d="M50 170C110 128 170 120 230 108C290 96 340 88 400 70C460 52 520 46 580 32" fill="none" stroke="#c4b5fd" stroke-width="8"/>
                        <circle cx="50" cy="170" r="8" fill="#fde68a"/>
                        <circle cx="230" cy="108" r="8" fill="#fde68a"/>
                        <circle cx="400" cy="70" r="8" fill="#fde68a"/>
                        <circle cx="580" cy="32" r="8" fill="#fde68a"/>
                    </svg>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div class="border-2 border-white/20 p-5">
                            <h4 class="font-black mb-2">Mobile Performance</h4>
                            <p class="text-sm text-violet-100 leading-relaxed">Many customers browse and shop from smartphones, making mobile performance particularly important for ecommerce. A fast server, CDN, caching, optimized images, and a responsive website can work together to create a smoother mobile shopping experience.</p>
                        </div>
                        <div class="border-2 border-white/20 p-5">
                            <h4 class="font-black mb-2">Website Availability</h4>
                            <p class="text-sm text-violet-100 leading-relaxed">An online store needs to be accessible when customers are ready to shop. Reliable infrastructure, monitoring, security protection, and appropriate resources can help reduce unexpected downtime and keep your WooCommerce store available.</p>
                        </div>
                    </div>
                    <p class="text-violet-100 leading-relaxed">CloudCareHost provides the hosting foundation your WooCommerce store needs to deliver a fast, stable, and dependable shopping experience, while your website's theme, plugins, content, and optimization determine how that foundation performs in practice.</p>
                    <a href="#plansData" class="wcm-cta mt-7">Get WooCommerce Hosting <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    {{-- HOW TO CHOOSE --}}
    <section class="wcm-s-checklist py-16 lg:py-24">
        <div class="wcm-wrap">
            <h2 class="text-3xl md:text-4xl font-black text-center mb-4">How to Choose the Best WooCommerce Hosting</h2>
            <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-12 leading-relaxed">Choosing WooCommerce hosting is about more than finding the cheapest plan. Your hosting should have enough resources for your store today, while giving you room to handle more products, visitors, and orders tomorrow. Use this checklist before choosing a provider.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach([
                    ['Check Server Resources','Look at the CPU, RAM, storage, and PHP resources included with the plan. A WooCommerce store needs enough capacity to handle dynamic requests, database activity, plugins, and customer traffic.'],
                    ['Choose Fast Storage','NVMe SSD storage can provide faster data access than traditional storage. This can help your store respond more quickly when loading website files and retrieving data.'],
                    ['Check Caching','Caching reduces the amount of work your server needs to perform for repeated requests. Make sure the hosting environment supports caching that works properly with WooCommerce\'s dynamic pages.'],
                    ['Check CDN Availability','A CDN can deliver static website resources from servers closer to your visitors. This is particularly useful when customers access your store from different locations.'],
                    ['Look at Security','Check for essential protection such as SSL, firewalls, malware protection, DDoS protection, and regular backups. Ecommerce stores handle valuable customer and business information, so security should never be an afterthought.'],
                    ['Check Scalability','Your hosting should be able to grow with your store. Look for flexible resources or upgrade options that can accommodate increasing traffic, products, and order volumes.'],
                    ['Check Migration Support','Moving an existing WooCommerce store can involve transferring files, databases, configurations, and other store data. Free migration assistance can make the transition considerably easier.'],
                    ['Evaluate Technical Support','When your store is online, hosting problems can quickly become business problems. Look for responsive 24/7 technical support that can help when something goes wrong.'],
                    ['Check Uptime','Reliable availability matters for ecommerce. Review the provider\'s uptime commitment and understand what infrastructure and monitoring are used to keep websites accessible.'],
                    ['Compare Total Value','Don\'t compare hosting plans on price alone. Consider the resources, performance features, security, backups, migration assistance, support, and scalability included in the package. The best WooCommerce hosting is the one that provides the right overall value for your store\'s needs.']
                ] as $c)
                    <div class="wcm-card p-6 flex gap-4">
                        <div class="wcm-num shrink-0">{{ $loop->iteration }}</div>
                        <div>
                            <h3 class="font-black mb-2">{{ $c[0] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $c[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- DATA CENTER --}}
    <section class="wcm-s-dc py-16 lg:py-24">
        <div class="wcm-wrap">
            <div class="text-center max-w-3xl mx-auto mb-14">
                <h2 class="text-3xl md:text-4xl font-black mb-4 text-white">Global Data Centers</h2>
                <h3 class="text-xl font-black text-sky-300 mb-4">Secure &amp; Fast Infrastructure</h3>
                <p class="text-slate-200 text-lg leading-relaxed">Our network of data centers is built to keep WooCommerce stores available and responsive. Professional facilities, redundancy, and continuous monitoring help deliver secure hosting with low-latency connectivity for customers shopping from different regions.</p>
            </div>

            <div class="bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(15,23,42,0.18)] overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
                    <div class="lg:col-span-7 p-8 md:p-10 lg:p-12 flex flex-col justify-center">
                        <h3 class="text-2xl md:text-3xl font-black text-slate-900 mb-3">Enterprise-grade hosting facilities</h3>
                        <p class="text-slate-500 text-base md:text-lg leading-relaxed mb-6 max-w-xl">CloudCareHost runs WooCommerce stores on infrastructure designed for uptime, security, and consistent performance when customers are ready to buy.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mb-8">
                            @foreach([
                                'Global low-latency connectivity',
                                'Redundant power systems',
                                'Climate-controlled facilities',
                                'Monitored network paths'
                            ] as $point)
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-sky-500 text-white flex items-center justify-center shrink-0"><i class="fas fa-check text-[10px]"></i></span>
                                    <span class="text-sky-700 font-semibold text-sm">{{ $point }}</span>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl border border-[#0EA5E9] text-[#0EA5E9] font-bold hover:bg-sky-50 transition-colors w-fit">Get Started</a>
                    </div>
                    <div class="lg:col-span-5 bg-gradient-to-br from-slate-50 to-indigo-50 p-8 md:p-10 flex items-center justify-center relative min-h-[280px]">
                        <div class="relative w-full max-w-[300px]">
                            <div class="rounded-2xl bg-white border border-slate-200 shadow-lg p-5">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="font-bold text-slate-800 text-sm">Data center status</span>
                                    <span class="text-emerald-600 text-xs font-bold">Online</span>
                                </div>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between"><span class="text-slate-500">Power redundancy</span><span class="text-emerald-600 font-semibold">Active</span></div>
                                    <div class="flex justify-between"><span class="text-slate-500">Cooling systems</span><span class="text-sky-600 font-semibold">Stable</span></div>
                                    <div class="flex justify-between"><span class="text-slate-500">Network routes</span><span class="text-indigo-600 font-semibold">Multi-path</span></div>
                                </div>
                                <div class="mt-5">
                                    <div class="flex justify-between text-xs text-slate-500 mb-1"><span>Availability</span><span>99.9%</span></div>
                                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full w-[96%] bg-sky-500 rounded-full"></div></div>
                                </div>
                            </div>
                            <div class="absolute -left-3 -bottom-4 bg-white rounded-xl shadow-xl border border-slate-100 px-4 py-3 flex items-center gap-3">
                                <span class="w-9 h-9 rounded-full bg-sky-500 text-white flex items-center justify-center"><i class="fas fa-globe-americas"></i></span>
                                <span class="text-sm font-bold text-slate-800">Global ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="wcm-s-quotes py-16 lg:py-24">
        <div class="wcm-wrap">
            <h2 class="text-3xl md:text-4xl font-black text-center mb-12">What Store Owners Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach([
                    ['A much smoother move than expected','We moved our WooCommerce store to CloudCareHost and the whole process was surprisingly straightforward. The migration support took a lot of pressure off our team, and the store has been running smoothly since.','Emily Carter','London, UK'],
                    ['The support has been genuinely helpful','What stood out for us was the support. Whenever we had a hosting-related question, we got a clear answer instead of being sent through endless help articles. That makes a big difference when you\'re running an online store.','Daniel Wong','Singapore'],
                    ['Our store feels noticeably quicker','We were looking for better performance without making our setup overly complicated. After moving to CloudCareHost, our WooCommerce store feels much more responsive, especially when browsing products and moving through the site.','Sofia Martinez','Madrid, Spain'],
                    ['A solid hosting setup for a growing store','Our store has been growing steadily, so we needed hosting that could keep up without becoming difficult to manage. CloudCareHost has given us the performance and flexibility we were looking for, along with support when we need it.','Liam Thompson','Melbourne, Australia']
                ] as $t)
                    <blockquote class="wcm-card p-7">
                        <div class="text-amber-500 mb-3 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                        <h3 class="font-black text-lg mb-3">“{{ $t[0] }}”</h3>
                        <p class="text-slate-600 leading-relaxed mb-5">{{ $t[1] }}</p>
                        <footer class="font-black">{{ $t[2] }} <span class="font-semibold text-violet-700">| {{ $t[3] }}</span></footer>
                    </blockquote>
                @endforeach
            </div>
        </div>
    </section>

    {{-- MORE THAN HOSTING --}}
    <section class="wcm-s-more py-16 lg:py-24">
        <div class="wcm-wrap">
            <h2 class="text-3xl md:text-4xl font-black mb-4 max-w-3xl">More Than Hosting for Your WooCommerce Store</h2>
            <p class="text-lg text-slate-600 max-w-3xl mb-10 leading-relaxed">Your hosting should make running an online store easier, not add another technical burden. CloudCareHost brings together the performance, security, reliability, and support WooCommerce stores need, with flexible resources that can keep pace as the business grows.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach([
                    ['Performance','Get a performance-focused hosting environment with NVMe SSD storage, LiteSpeed, caching, and Cloudflare CDN to help your store load quickly and respond smoothly.','fa-gauge-high'],
                    ['Security','Protect your store with SSL, web application firewall protection, malware protection, DDoS protection, and automated backups.','fa-shield-halved'],
                    ['Reliability','Keep your store available for customers with dependable infrastructure designed to support consistent website performance.','fa-server'],
                    ['Migration','Moving from another host? CloudCareHost provides free migration assistance to help transfer your existing WooCommerce store with less hassle.','fa-truck'],
                    ['Scalability','As your traffic, products, and orders increase, you can upgrade your hosting resources to match your store\'s changing requirements.','fa-layer-group'],
                    ['Support','Get 24/7 human technical support when you need help with your hosting environment, migration, or technical issues.','fa-headset']
                ] as $card)
                    <div class="rounded-2xl bg-gradient-to-br from-slate-50 to-white border border-slate-200 p-6 hover:shadow-lg transition-shadow">
                        <i class="fas {{ $card[2] }} text-indigo-600 text-xl mb-3"></i>
                        <h3 class="font-black text-lg mb-2">{{ $card[0] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $card[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3 STEPS --}}
    <section class="wcm-s-launch py-16 lg:py-24">
        <div class="wcm-wrap">
            <h2 class="text-3xl md:text-4xl font-black text-center mb-4">Launch Your WooCommerce Store in 3 Simple Steps</h2>
            <p class="text-lg text-slate-600 text-center max-w-2xl mx-auto mb-12">Getting started doesn't need to be complicated. Choose your hosting, set up your store, and get ready to sell.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['Step 1','Choose Your Plan','Pick the CloudCareHost WooCommerce hosting plan that fits your store\'s current needs and expected growth.'],
                    ['Step 2','Install or Migrate WooCommerce','Start a new WooCommerce store or move your existing website to CloudCareHost with help from our migration team.'],
                    ['Step 3','Add Products & Start Selling','Customize your storefront, add your products, configure payments and shipping, and launch your store for customers.']
                ] as $s)
                    <div class="wcm-offset">
                        <div class="wcm-card p-8 h-full">
                            <div class="wcm-num mb-5">{{ $loop->iteration }}</div>
                            <p class="text-xs font-extrabold uppercase tracking-widest text-violet-700 mb-1">{{ $s[0] }}</p>
                            <h3 class="text-xl font-black mb-3">{{ $s[1] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $s[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SUPPORT + CONTACT --}}
    <section class="wcm-s-help py-16 lg:py-20">
        <div class="wcm-wrap grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="rounded-3xl border border-white/15 bg-white/5 p-8">
                <h2 class="text-3xl font-black mb-3">24/7 Human Support</h2>
                <p class="text-violet-100 leading-relaxed mb-6">Our support team is available around the clock for WooCommerce hosting questions, migration help, performance issues, and store configuration. You talk to people who understand ecommerce workloads—not a maze of canned articles.</p>
                <ul class="space-y-2 text-sm text-violet-100">
                    <li><i class="fas fa-check text-amber-300 mr-2"></i> Hosting and control-panel assistance</li>
                    <li><i class="fas fa-check text-amber-300 mr-2"></i> Migration and go-live checks</li>
                    <li><i class="fas fa-check text-amber-300 mr-2"></i> Speed, caching, and security guidance</li>
                </ul>
            </div>
            <div class="wcm-glass p-8">
                <h2 class="text-3xl font-black mb-3">Contact Us</h2>
                <p class="leading-relaxed mb-6 font-medium">Tell us about your store, traffic, and catalog size. We’ll point you to the right WooCommerce hosting plan and a migration path that fits how you sell.</p>
                <a href="{{ route('contact') }}" class="wcm-cta">Contact CloudCareHost <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    {{-- FAQS --}}
    <section class="wcm-s-faq py-16 lg:py-24">
        <div class="wcm-wrap max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-black text-center mb-10">Frequently Asked Questions</h2>
            <div>
                @foreach([
                    ['What is WooCommerce hosting?','WooCommerce hosting is web hosting optimized for WooCommerce stores. It provides the server resources, performance features, security, and scalability needed to run products, carts, checkout, orders, and other ecommerce functions smoothly.'],
                    ['What is the difference between WordPress hosting and WooCommerce hosting?','WordPress hosting is designed for general WordPress websites, while WooCommerce hosting is better suited to the demands of online stores. WooCommerce hosting typically focuses more on database performance, server resources, caching, security, and handling dynamic ecommerce activity.'],
                    ['Is WooCommerce hosting suitable for beginners?','Yes. WooCommerce hosting can be a good choice for beginners because it provides a hosting environment designed for online stores without requiring extensive server management. With CloudCareHost, beginners also get technical support when they need assistance.'],
                    ['Can I migrate my existing WooCommerce website to CloudCareHost?','Yes. CloudCareHost provides free WooCommerce migration assistance to help move your existing store, including its website files and database. The store can be tested before the final DNS switch.'],
                    ['Does WooCommerce hosting include SSL?','Yes. CloudCareHost WooCommerce hosting includes a free SSL certificate, which encrypts the connection between your website and visitors and helps protect data exchanged during browsing and checkout.'],
                    ['Can WooCommerce hosting handle high traffic?','Yes, provided the hosting plan has sufficient resources for the traffic and workload. CloudCareHost offers scalable resources, along with performance features such as LiteSpeed, caching, NVMe SSD storage, and Cloudflare CDN to help WooCommerce stores handle increasing demand.'],
                    ['What hosting is best for a growing WooCommerce store?','The best WooCommerce hosting for a growing store should provide reliable performance, sufficient CPU and RAM, fast storage, caching, security, backups, responsive support, and room to upgrade resources. CloudCareHost combines these capabilities to provide a flexible hosting foundation as your store grows.']
                ] as $faq)
                    <div class="wcm-faq-item">
                        <button type="button" class="wcm-faq-btn">
                            <span>{{ $faq[0] }}</span>
                            <i class="fas fa-chevron-down text-violet-700 transition-transform"></i>
                        </button>
                        <div class="wcm-faq-content leading-relaxed">{{ $faq[1] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.wcm-faq-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const item = this.parentElement;
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.wcm-faq-item').forEach(i => i.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        });
    });
});
</script>

@push('schema')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "ItemList", "name": "WooCommerce Hosting Plans", "itemListElement": [
@foreach($data as $index => $plan)
{ "@@type": "Product", "position": {{ $index + 1 }}, "name": "{{ $plan->name }}", "description": "WooCommerce hosting optimized for online stores, security and speed.", "url": "{{ $plan->product_url }}", "image": "{{ asset('images/vectors/woocommerce-hosting.svg') }}", "sku": "{{ $plan->slug2 }}", "brand": { "@@type": "Brand", "name": "CloudCareHost" }, "offers": { "@@type": "Offer", "priceCurrency": "USD", "price": "{{ $plan->usd_monthly }}", "availability": "https://schema.org/InStock", "url": "{{ $plan->product_url }}" } }{{ !$loop->last ? ',' : '' }}
@endforeach
] }
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "FAQPage", "mainEntity": [
{ "@@type": "Question", "name": "What is WooCommerce hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "WooCommerce hosting is web hosting optimized for WooCommerce stores. It provides the server resources, performance features, security, and scalability needed to run products, carts, checkout, orders, and other ecommerce functions smoothly." } },
{ "@@type": "Question", "name": "What is the difference between WordPress hosting and WooCommerce hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "WordPress hosting is designed for general WordPress websites, while WooCommerce hosting is better suited to the demands of online stores. WooCommerce hosting typically focuses more on database performance, server resources, caching, security, and handling dynamic ecommerce activity." } },
{ "@@type": "Question", "name": "Is WooCommerce hosting suitable for beginners?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. WooCommerce hosting can be a good choice for beginners because it provides a hosting environment designed for online stores without requiring extensive server management." } },
{ "@@type": "Question", "name": "Can I migrate my existing WooCommerce website to CloudCareHost?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. CloudCareHost provides free WooCommerce migration assistance to help move your existing store, including its website files and database." } },
{ "@@type": "Question", "name": "Does WooCommerce hosting include SSL?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. CloudCareHost WooCommerce hosting includes a free SSL certificate." } },
{ "@@type": "Question", "name": "Can WooCommerce hosting handle high traffic?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes, provided the hosting plan has sufficient resources. CloudCareHost offers scalable resources plus LiteSpeed, caching, NVMe SSD, and Cloudflare CDN." } },
{ "@@type": "Question", "name": "What hosting is best for a growing WooCommerce store?", "acceptedAnswer": { "@@type": "Answer", "text": "Look for reliable performance, sufficient CPU and RAM, fast storage, caching, security, backups, support, and room to upgrade. CloudCareHost combines these for growing stores." } }
] }
</script>
@endpush
@include('hosting.partials.collection-plans')
</x-hosting-layout>
