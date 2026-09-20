<x-hosting-layout title="Fast & Reliable WooCommerce Hosting" description="Build, manage, and grow your online store with WooCommerce hosting designed for speed, security, and dependable performance.">
    @section('title', 'WooCommerce Hosting | Fast & Secure Store Hosting - cloudcarehost')
    @section('meta_description', 'Fast & Reliable WooCommerce Hosting. Speed, security, free SSL, free migration, Cloudflare CDN, and 24/7 human support by cloudcarehost.')
    @section('meta_keywords', 'woocommerce hosting, managed woocommerce hosting, best hosting for woocommerce, secure woocommerce hosting, free migration, litespeed caching, cloudflare cdn')
    @section('meta_author', 'cloudcarehost')

    <style>
        /* Unique WooCommerce page aesthetic (premium + brutal/minimal mix). */
        .wcpm-page {
            font-family: 'Poppins', sans-serif;
            color: #0b1220;
            background: #ffffff;
            overflow-x: hidden;
        }
        .wcpm-container {
            max-width: 1200px;
            margin: 0 auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* 1) Minimal hero grid pattern */
        .wcpm-hero-bg {
            background:
                radial-gradient(800px 420px at 20% 10%, rgba(14,165,233,0.12), transparent 55%),
                radial-gradient(620px 380px at 80% 25%, rgba(99,102,241,0.10), transparent 55%),
                repeating-linear-gradient(90deg, rgba(15,23,42,0.04) 0px, rgba(15,23,42,0.04) 1px, transparent 1px, transparent 28px),
                repeating-linear-gradient(0deg, rgba(15,23,42,0.03) 0px, rgba(15,23,42,0.03) 1px, transparent 1px, transparent 28px);
        }

        /* 2) Brutal USP strip cards */
        .wcpm-usp {
            background: linear-gradient(180deg, #0b1220 0%, #0a0f1b 100%);
            color: #ffffff;
            border-top: 1px solid rgba(255,255,255,0.08);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .wcpm-usp-card {
            border: 2px solid rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.04);
            border-radius: 18px;
            padding: 14px 16px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            transform: translateZ(0);
        }
        .wcpm-usp-card::after {
            content: '';
            position: absolute;
            inset: -40px;
            background: radial-gradient(circle at 30% 30%, rgba(14,165,233,0.30), transparent 55%);
            opacity: 0.65;
            pointer-events: none;
        }
        .wcpm-usp-card > * { position: relative; z-index: 1; }

        /* 3) Premium plan cards (bento + offset border) */
        .wcpm-plan-card {
            position: relative;
            border-radius: 26px;
            border: 1px solid rgba(2,132,199,0.22);
            background: linear-gradient(180deg, #f8fbff 0%, #ffffff 60%);
            box-shadow:
                0 18px 55px rgba(2,132,199,0.10),
                0 2px 0 rgba(2,132,199,0.18);
            overflow: hidden;
        }
        .wcpm-plan-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(450px 220px at 20% -10%, rgba(14,165,233,0.20), transparent 60%),
                radial-gradient(380px 220px at 100% 0%, rgba(99,102,241,0.14), transparent 55%),
                repeating-linear-gradient(90deg, rgba(2,132,199,0.05) 0, rgba(2,132,199,0.05) 1px, transparent 1px, transparent 22px);
            opacity: 0.8;
            pointer-events: none;
        }
        .wcpm-plan-card > * { position: relative; z-index: 1; }

        /* 4) Halftone-paper section */
        .wcpm-paper {
            background:
                radial-gradient(circle at 15% 10%, rgba(14,165,233,0.10), transparent 45%),
                radial-gradient(circle at 80% 15%, rgba(99,102,241,0.08), transparent 50%),
                repeating-radial-gradient(circle at 0 0, rgba(15,23,42,0.04) 0 1px, transparent 1px 12px);
        }

        /* Shared button style (unique to this page) */
        .wcpm-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            border-radius: 999px;
            font-weight: 800;
            border: 2px solid rgba(14,165,233,0.25);
            background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
            color: #ffffff !important;
            box-shadow: 0 16px 40px rgba(14,165,233,0.22);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .wcpm-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 60px rgba(14,165,233,0.30);
        }

        .wcpm-subtle-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 999px;
            font-weight: 800;
            border: 1.5px solid rgba(15,23,42,0.12);
            background: #ffffff;
            color: #0b1220 !important;
            transition: transform .2s ease, border-color .2s ease, background .2s ease;
        }
        .wcpm-subtle-btn:hover {
            transform: translateY(-2px);
            border-color: rgba(14,165,233,0.35);
            background: rgba(14,165,233,0.04);
        }

        /* FAQ */
        .wcpm-faq-item { border-top: 1px solid rgba(15,23,42,0.10); }
        .wcpm-faq-btn { width: 100%; text-align: left; padding: 18px 0; display: flex; justify-content: space-between; gap: 14px; font-weight: 800; }
        .wcpm-faq-content { display: none; padding-bottom: 18px; color: #334155; }
        .wcpm-faq-item.open .wcpm-faq-content { display: block; }
        .wcpm-faq-item.open i { transform: rotate(180deg); }
    </style>

    <div class="wcpm-page">
        {{-- HERO (Minimalism) --}}
        <section class="wcpm-hero-bg">
            <div class="wcpm-container py-16 lg:py-24">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/70 border border-sky-200 shadow-sm mb-6">
                            <i class="fas fa-cube text-sky-500"></i>
                            <span class="text-sm font-bold text-slate-800">WooCommerce-Optimized Infrastructure</span>
                        </div>

                        <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight leading-[1.05] mb-5">
                            Fast &amp; Reliable WooCommerce Hosting
                        </h1>
                        <p class="text-lg md:text-xl text-slate-600 mb-10 leading-relaxed max-w-2xl">
                            Build, manage, and grow your online store with WooCommerce hosting designed for speed, security, and dependable performance. cloudcarehost gives your store the reliable infrastructure and support it needs to deliver a smooth shopping experience.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#wc-plans" class="wcpm-btn">
                                Get WooCommerce Hosting
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="#wc-what-is" class="wcpm-subtle-btn">
                                Learn what makes it WooCommerce-ready
                                <i class="fas fa-circle-info text-sky-500"></i>
                            </a>
                        </div>

                        <div class="mt-10 flex flex-wrap gap-3 text-sm">
                            <span class="px-4 py-2 rounded-full bg-white/70 border border-slate-200 text-slate-700 font-semibold">NVMe + LiteSpeed</span>
                            <span class="px-4 py-2 rounded-full bg-white/70 border border-slate-200 text-slate-700 font-semibold">Free SSL &amp; Migration</span>
                            <span class="px-4 py-2 rounded-full bg-white/70 border border-slate-200 text-slate-700 font-semibold">Cloudflare CDN</span>
                        </div>
                    </div>

                    <div class="lg:col-span-5 relative flex justify-center mt-10 lg:mt-0">
                        <div class="absolute -inset-6 bg-gradient-to-br from-sky-200/50 via-transparent to-indigo-200/40 blur-2xl rounded-full -z-10"></div>

                        {{-- Minimal vector image --}}
                        <svg viewBox="0 0 640 480" class="w-full h-auto max-w-[520px] drop-shadow-2xl" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <rect x="48" y="52" width="544" height="376" rx="22" stroke="#0ea5e9" stroke-width="3" opacity="0.35"/>
                            <path d="M120 160H520" stroke="#0ea5e9" stroke-width="3" opacity="0.25"/>
                            <path d="M120 214H460" stroke="#6366f1" stroke-width="3" opacity="0.25"/>
                            <path d="M120 268H500" stroke="#0ea5e9" stroke-width="3" opacity="0.25"/>
                            <path d="M120 322H430" stroke="#6366f1" stroke-width="3" opacity="0.25"/>

                            <rect x="130" y="120" width="110" height="56" rx="16" stroke="#0b1220" stroke-width="2" opacity="0.25"/>
                            <path d="M160 148h50" stroke="#0b1220" stroke-width="2" opacity="0.25"/>

                            <rect x="264" y="110" width="246" height="78" rx="20" fill="rgba(14,165,233,0.10)" stroke="rgba(14,165,233,0.35)" stroke-width="2"/>
                            <path d="M294 148h186" stroke="#0ea5e9" stroke-width="4" stroke-linecap="round"/>

                            <path d="M120 372c34-52 76-86 130-96 76-14 145 18 220 20 44 1 92-12 150-46" stroke="#6366f1" stroke-width="5" stroke-linecap="round" opacity="0.30"/>

                            <g opacity="0.9">
                                <rect x="90" y="392" width="150" height="34" rx="17" fill="rgba(14,165,233,0.18)" stroke="rgba(14,165,233,0.45)" stroke-width="2"/>
                                <rect x="260" y="392" width="120" height="34" rx="17" fill="rgba(99,102,241,0.15)" stroke="rgba(99,102,241,0.42)" stroke-width="2"/>
                                <rect x="398" y="392" width="152" height="34" rx="17" fill="rgba(14,165,233,0.10)" stroke="rgba(14,165,233,0.35)" stroke-width="2"/>
                            </g>
                        </svg>

                        <div class="mt-6 text-sm text-slate-600 flex items-start gap-3">
                            <i class="fas fa-lock text-sky-500 mt-1"></i>
                            <span><strong class="text-slate-900">Premium stack:</strong> speed, security, and dependable performance designed for WooCommerce workloads.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- USP STRIP (Brutalism-inspired stamp style) --}}
        <section class="wcpm-usp">
            <div class="wcpm-container py-10">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/15">
                            <i class="fas fa-bolt text-sky-300"></i>
                            <span class="font-bold text-sm uppercase tracking-wider">WooCommerce Hosting Highlights</span>
                        </div>
                    </div>
                    <div class="text-slate-200 font-semibold text-sm lg:text-base">
                        Built for storefront speed, checkout reliability, and secure transactions.
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach([
                        'NVMe SSD Storage',
                        'LiteSpeed Web Server',
                        'Free SSL',
                        'Free Migration',
                        'Cloudflare CDN',
                        '24/7 Support'
                    ] as $usp)
                        <div class="wcpm-usp-card">
                            <div class="flex items-start justify-between gap-4">
                                <div class="font-extrabold text-base leading-tight">
                                    {{ $usp }}
                                </div>
                                <span class="shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 border border-white/15">
                                    <i class="fas fa-check text-sky-300"></i>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Brutal vector image (stamp) --}}
                <div class="mt-10 hidden lg:block">
                    <svg viewBox="0 0 900 140" class="w-full h-auto opacity-85" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <filter id="rough">
                                <feTurbulence type="fractalNoise" baseFrequency="0.8" numOctaves="2" stitchTiles="stitch" result="noise"/>
                                <feDisplacementMap in="SourceGraphic" in2="noise" scale="2" xChannelSelector="R" yChannelSelector="G"/>
                            </filter>
                        </defs>
                        <g filter="url(#rough)" fill="none">
                            <path d="M38 70h814" stroke="rgba(255,255,255,0.18)" stroke-width="8" stroke-linecap="square"/>
                            <path d="M70 70h780" stroke="rgba(14,165,233,0.25)" stroke-width="4" stroke-dasharray="14 10" stroke-linecap="square"/>
                            <path d="M120 35l50 70-50 70" stroke="rgba(99,102,241,0.35)" stroke-width="6" stroke-linejoin="bevel"/>
                            <path d="M780 35l-50 70 50 70" stroke="rgba(14,165,233,0.35)" stroke-width="6" stroke-linejoin="bevel"/>
                        </g>
                        <text x="450" y="95" text-anchor="middle" font-family="Poppins, sans-serif" font-size="30" font-weight="900" fill="rgba(255,255,255,0.25)" letter-spacing="2">
                            PREMIUM STACK • NO-NONSENSE SUPPORT
                        </text>
                    </svg>
                </div>
            </div>
        </section>

        {{-- PLANS --}}
        <section id="wc-plans" class="py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-5xl font-extrabold mb-4">WooCommerce Hosting Plans</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        Choose a WooCommerce hosting plan with the right performance, resources, and flexibility to support your store at every stage of growth.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($data as $plan)
                        @php
                            $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                            $price = $plan->usd_monthly ?? 0;
                            $prefix = $plan->usd_prefix ?? '$';
                        @endphp

                        <div class="wcpm-plan-card p-7 md:p-8 {{ $loop->index == 1 ? 'ring-2 ring-sky-300' : '' }}">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-2xl font-extrabold text-slate-900">{{ $plan->name }}</h3>
                                    @if($loop->index == 1)
                                        <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full bg-sky-500 text-white text-xs font-bold uppercase tracking-wider">
                                            Most Popular
                                        </div>
                                    @endif
                                </div>
                                <div class="w-12 h-12 rounded-2xl border border-sky-200 bg-white/70 flex items-center justify-center">
                                    <i class="fas fa-shopping-cart text-sky-500 text-xl"></i>
                                </div>
                            </div>

                            <div class="mt-6">
                                <div class="flex items-baseline justify-between gap-4">
                                    <div>
                                        <div class="text-4xl font-black text-slate-900">
                                            {{ $prefix }}{{ number_format((float)$price, 2) }}
                                            <span class="text-base font-bold text-slate-500">/mo</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2 text-sm text-slate-600 font-semibold">
                                    Optimized for smooth catalog + cart + checkout workloads.
                                </div>
                            </div>

                            <ul class="mt-6 space-y-3 text-sm">
                                @if(is_array($features) && count($features) > 0)
                                    @foreach(array_slice($features, 0, 6) as $feature)
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex w-6 h-6 rounded-full bg-sky-50 border border-sky-100 items-center justify-center">
                                                <i class="fas fa-check text-sky-500 text-xs"></i>
                                            </span>
                                            <span class="text-slate-700">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @else
                                    <li class="flex items-start gap-3">
                                        <span class="mt-1 inline-flex w-6 h-6 rounded-full bg-sky-50 border border-sky-100 items-center justify-center">
                                            <i class="fas fa-check text-sky-500 text-xs"></i>
                                        </span>
                                        <span class="text-slate-700">Performance + security tuned for WooCommerce</span>
                                    </li>
                                @endif
                            </ul>

                            <div class="mt-7 flex flex-col gap-3">
                                <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}"
                                   class="wcpm-btn !px-6 !py-3 text-sm"
                                   style="font-size:14px;">
                                    Select Plan
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                                <p class="text-xs text-slate-500 font-semibold">
                                    Includes SSL, migration assistance, and 24/7 human support.
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- WHAT IS WOO COMMERCE HOSTING --}}
        <section id="wc-what-is" class="wcpm-paper py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-6">
                        <h2 class="text-3xl md:text-4xl font-extrabold mb-6">What Is WooCommerce Hosting?</h2>
                        <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                            WooCommerce hosting is web hosting optimized to run WooCommerce stores with the performance, security, resources, and scalability needed for online shopping. Unlike basic hosting, it is designed to support the dynamic workloads created by products, carts, customer accounts, orders, payments, and checkout processes.
                        </p>
                        <p class="text-lg text-slate-600 mb-0 leading-relaxed">
                            For a WooCommerce store, the hosting environment matters because your website is doing more than serving pages. It is constantly working with WordPress, WooCommerce, databases, PHP processes, plugins, and customer activity.
                        </p>
                    </div>

                    <div class="lg:col-span-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach([
                                ['WordPress Compatibility','WooCommerce runs on WordPress, so the hosting environment needs to support WordPress reliably. A compatible setup helps the store, themes, plugins, and WordPress core work together without unnecessary server-side limitations.'],
                                ['WooCommerce Compatibility','WooCommerce adds ecommerce functionality such as product catalogs, shopping carts, checkout, orders, and inventory management. WooCommerce hosting provides an environment suited to these dynamic operations, helping stores remain responsive as their product catalog and customer activity increase.'],
                                ['Database Requirements','Every WooCommerce store relies heavily on its database to manage products, orders, customers, settings, and other store information. Reliable database performance is therefore essential for keeping product pages, account areas, search, cart, and checkout responsive.'],
                                ['PHP Resources','WooCommerce and many WordPress plugins depend on PHP to process requests and run store functionality. Adequate CPU, RAM, PHP workers, and support for modern PHP versions can help your store handle multiple requests efficiently, particularly during busy periods.'],
                                ['Performance','A fast WooCommerce store creates less friction between browsing and buying. NVMe SSD storage, LiteSpeed, caching, CDN delivery, and a well-configured server can reduce loading times and help pages respond smoothly as visitors browse products or move through checkout.'],
                                ['Security','An online store handles valuable business and customer information, making security a core hosting requirement. Features such as SSL, server-level protection, malware detection, firewalls, secure backups, and regular monitoring can add important layers of protection around your WooCommerce website.'],
                                ['Scalability','As your store grows, so do its products, visitors, orders, and resource requirements. Good WooCommerce hosting should make it possible to increase resources as needed, allowing the hosting environment to keep pace with growing traffic and store activity without forcing an unnecessary migration to a completely different platform.']
                            ] as $box)
                                <div class="bg-white/90 backdrop-blur border border-slate-200 rounded-3xl p-6 shadow-sm h-full">
                                    <div class="flex items-start gap-4">
                                        <span class="w-11 h-11 rounded-3xl bg-sky-50 border border-sky-100 flex items-center justify-center shrink-0">
                                            <i class="fas fa-layer-group text-sky-500"></i>
                                        </span>
                                        <div>
                                            <h3 class="font-extrabold text-slate-900 mb-2">{{ $box[0] }}</h3>
                                            <p class="text-[13px] text-slate-600 leading-relaxed">{{ $box[1] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- WHY SPECIALIZED HOSTING --}}
        <section class="py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Why Does Your WooCommerce Store Need Specialized Hosting?</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        WooCommerce stores handle more than regular websites. They process products, customer accounts, orders, inventory, carts, payments, and plugins, making reliable hosting essential for smooth store operations.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <div class="lg:col-span-5 bg-slate-950 text-white rounded-3xl p-8 relative overflow-hidden">
                        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-sky-500/25 via-transparent to-transparent"></div>
                        <div class="relative">
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/15">
                                <i class="fas fa-database text-sky-300"></i>
                                <span class="font-bold text-sm uppercase tracking-wider">Store workloads, not just pages</span>
                            </div>

                            <h3 class="text-2xl font-extrabold mt-6 mb-4">Where hosting makes the difference</h3>
                            <div class="space-y-4">
                                @foreach([
                                    ['WooCommerce Stores Are Database-Driven','WooCommerce constantly reads and updates database information, including products, customers, orders, inventory, carts, and checkout details. A well-optimized database environment helps these requests process efficiently.'],
                                    ['Dynamic Pages Need More Server Resources','Pages such as product searches, customer accounts, carts, and checkout require server-side processing. Sufficient CPU, RAM, PHP resources, and database capacity help keep these functions responsive.'],
                                    ['Traffic Spikes Can Affect Store Performance','Sales, promotions, and product launches can bring sudden traffic increases. Hosting with adequate resources, caching, CDN support, and scalability helps your store handle busy periods without unnecessary slowdowns.'],
                                    ['Slow Checkout Can Affect Revenue','Checkout is where browsing turns into a purchase. Slow page responses or delays during cart and checkout can frustrate customers and contribute to abandoned orders. Reliable hosting helps keep the buying process quick and consistent.']
                                ] as $item)
                                    <div class="flex items-start gap-4">
                                        <span class="w-9 h-9 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center font-black text-sky-300">
                                            <i class="fas fa-bolt"></i>
                                        </span>
                                        <div>
                                            <h4 class="font-extrabold text-white mb-1">{{ $item[0] }}</h4>
                                            <p class="text-slate-200 text-sm leading-relaxed">{{ $item[1] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-3xl border border-slate-200 bg-white p-8">
                            <h3 class="text-2xl font-extrabold mb-4">A hosting environment built for ecommerce behavior</h3>
                            <p class="text-slate-600 leading-relaxed mb-6 text-lg">
                                When your store is under load, performance depends on more than storage. It relies on how the server handles PHP workers, database queries, caching layers, and delivery of static assets. Specialized WooCommerce hosting aligns these pieces so your store stays responsive from first click to final checkout.
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                @foreach([
                                    'Database-first optimization',
                                    'PHP worker efficiency',
                                    'Cache strategy for dynamic pages',
                                    'CDN delivery for fast storefront assets',
                                    'Security layers for ecommerce',
                                    'Scalable resources as orders grow'
                                ] as $t)
                                    <div class="rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-2xl bg-white border border-slate-200 flex items-center justify-center">
                                            <i class="fas fa-check text-sky-500 text-xs"></i>
                                        </span>
                                        <span class="font-bold text-slate-700 text-sm">{{ $t }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-8">
                                <a href="#wc-plans" class="wcpm-btn !px-5 !py-3 text-sm">
                                    Get WooCommerce Hosting
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- WHY CHOOSE CLOUDCAREHOST --}}
        <section class="py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Why Choose cloudcarehost for WooCommerce Hosting?</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        cloudcarehost combines WooCommerce-focused infrastructure, modern performance technology, security, and responsive support to give online stores a dependable hosting foundation. From launching a new store to handling growing traffic, the environment is built to support the demands of ecommerce.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-5">
                        <div class="bg-white border border-slate-200 rounded-3xl p-8 h-full">
                            <h3 class="text-2xl font-extrabold mb-5">WooCommerce-optimized environment</h3>
                            <ul class="space-y-4">
                                @foreach([
                                    'A hosting setup designed to support WordPress, WooCommerce, plugins, products, orders, and dynamic store functionality.',
                                    'Faster storage helps your store access files and data more efficiently, supporting quicker page responses.',
                                    'LiteSpeed and caching technology help deliver WooCommerce pages faster while reducing unnecessary server workload.',
                                    'Delivers static website content from locations closer to visitors, helping improve loading times for customers in different regions.',
                                    'Protect customer connections and strengthen your store with SSL and essential security protection.',
                                    'Move an existing WooCommerce store to cloudcarehost without handling the migration process alone.',
                                    'Get assistance from a technical support team whenever hosting issues or questions arise.',
                                    'Upgrade hosting resources as your product catalog and traffic increase.'
                                ] as $line)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-1 w-9 h-9 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center">
                                            <i class="fas fa-check text-sky-500"></i>
                                        </span>
                                        <p class="text-slate-700 leading-relaxed text-sm md:text-base">{{ $line }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 h-full">
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-8">
                                <div class="flex items-start gap-4">
                                    <span class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center shrink-0">
                                        <i class="fas fa-bolt text-sky-500 text-xl"></i>
                                    </span>
                                    <div>
                                        <h3 class="text-xl font-extrabold mb-2">Built for Fast WooCommerce Store Performance</h3>
                                        <p class="text-slate-600 text-sm leading-relaxed">
                                            Store speed can influence how customers browse products, interact with your website, and complete purchases. cloudcarehost uses a performance-focused hosting stack to help WooCommerce stores load efficiently and remain responsive under everyday workloads.
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-6 space-y-3">
                                    @foreach([
                                        'NVMe SSD Storage: Faster data access for responsive pages.',
                                        'LiteSpeed Web Server: Efficient handling for dynamic requests.',
                                        'Advanced Caching: Reduces repeated processing for faster delivery.',
                                        'Optimized PHP & PHP Workers: Efficient processing during busy periods.',
                                        'Cloudflare CDN: Static assets delivered closer to visitors.',
                                        'Optimized Database Performance: Helps manage products, orders, inventory, and more.',
                                        'HTTP/2 & modern web technologies: Smoother resource loading.',
                                    ] as $x)
                                        <div class="flex items-center gap-3">
                                            <i class="fas fa-circle-check text-sky-500 text-sm"></i>
                                            <span class="text-sm font-semibold text-slate-700">{{ $x }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Security card includes vector image (Secure Brutalism) --}}
                            <div class="rounded-3xl bg-slate-950 text-white p-8 relative overflow-hidden border border-white/10">
                                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-emerald-400/25 via-transparent to-transparent pointer-events-none"></div>
                                <div class="relative">
                                    <div class="flex items-start gap-4">
                                        <span class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                                            <i class="fas fa-shield-halved text-emerald-300 text-xl"></i>
                                        </span>
                                        <div>
                                            <h3 class="text-xl font-extrabold mb-2">Secure Hosting for Your WooCommerce Store</h3>
                                            <p class="text-slate-200 text-sm leading-relaxed">
                                                Protect your store, customer data, and business operations with multiple layers of security built into your cloudcarehost hosting environment.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6">
                                        {{-- Security vector image --}}
                                        <svg viewBox="0 0 420 200" class="w-full h-auto mb-6" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <defs>
                                                <filter id="wcpm-sec-noise">
                                                    <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" stitchTiles="stitch" />
                                                    <feDisplacementMap in="SourceGraphic" scale="3" />
                                                </filter>
                                            </defs>
                                            <g filter="url(#wcpm-sec-noise)">
                                                <path d="M210 20c60 0 120 30 120 30v60c0 65-52 98-120 120-68-22-120-55-120-120V50s60-30 120-30z"
                                                      fill="rgba(16,185,129,0.14)" stroke="rgba(52,211,153,0.7)" stroke-width="6"/>
                                                <path d="M170 105l24 24 56-66" fill="none" stroke="rgba(34,197,94,0.95)" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M120 60h180" stroke="rgba(14,165,233,0.35)" stroke-width="4" stroke-dasharray="10 10"/>
                                                <circle cx="310" cy="60" r="8" fill="rgba(14,165,233,0.55)"/>
                                            </g>
                                        </svg>

                                        <div class="space-y-3 text-sm">
                                            @foreach([
                                                'Free SSL Certificate',
                                                'Web Application Firewall',
                                                'Malware Protection',
                                                'DDoS Protection',
                                                'Secure Server Infrastructure',
                                                'Automated Backups',
                                                'Account & Website Isolation'
                                            ] as $s)
                                                <div class="flex items-start gap-3">
                                                    <i class="fas fa-check text-emerald-300 mt-1"></i>
                                                    <span class="font-semibold text-slate-100">{{ $s }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- EVERYTHING YOU NEED --}}
        <section class="wcpm-paper py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Everything You Need to Manage Your WooCommerce Store</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        cloudcarehost gives you the hosting foundation to run your WooCommerce store while WooCommerce provides the tools to manage your day-to-day ecommerce operations.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-6">
                        <div class="rounded-3xl border border-slate-200 bg-white p-8">
                            <h3 class="text-2xl font-extrabold mb-4">WooCommerce essentials</h3>
                            <div class="space-y-4">
                                @foreach([
                                    ['WordPress & WooCommerce', 'Run WordPress and WooCommerce together on a hosting environment built for online stores.'],
                                    ['Product Management', 'Add products, organize categories, manage prices, and keep your inventory up to date.'],
                                    ['Payment Gateways', 'Connect supported payment methods and give customers a convenient way to complete purchases.'],
                                    ['Shipping & Tax', 'Configure shipping methods, delivery options, and tax settings based on your store\'s requirements.'],
                                    ['Themes & Plugins', 'Customize your store and add new functionality with WooCommerce-compatible themes and plugins.'],
                                    ['Customer Accounts', 'Let customers manage their profiles, addresses, orders, and account information from one place.']
                                ] as $item)
                                    <div class="flex items-start gap-4">
                                        <span class="w-10 h-10 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center shrink-0">
                                            <i class="fas fa-layer-group text-sky-500"></i>
                                        </span>
                                        <div>
                                            <h4 class="font-extrabold text-slate-900 mb-1">{{ $item[0] }}</h4>
                                            <p class="text-slate-600 text-sm leading-relaxed">{{ $item[1] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <div class="rounded-3xl bg-slate-950 text-white p-8 relative overflow-hidden">
                            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-sky-500/22 via-transparent to-transparent pointer-events-none"></div>
                            <div class="relative">
                                <h3 class="text-2xl font-extrabold mb-4">Built for the WooCommerce Ecosystem</h3>
                                <p class="text-slate-200 text-sm md:text-base leading-relaxed mb-6">
                                    WooCommerce works with a wide range of tools that help store owners build, sell, optimize, and manage their businesses. cloudcarehost provides a hosting environment that supports the core WordPress and WooCommerce stack along with the themes, plugins, and services commonly used to extend an online store.
                                </p>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach([
                                        'WordPress & WooCommerce: Build the foundation of your store with WordPress and WooCommerce.',
                                        'Themes & Elementor: Create and customize storefronts using compatible themes and page-building tools.',
                                        'Payment & Shipping Plugins: Add payment methods and shipping functionality suited to your customers and products.',
                                        'SEO & Analytics Tools: Optimize product pages, monitor traffic, and understand how visitors interact with your store.',
                                        'Caching & Performance Plugins: Improve website performance with compatible caching and optimization tools.',
                                        'Security Plugins: Add additional website-level security controls alongside your hosting protection.'
                                    ] as $t)
                                        <div class="rounded-2xl bg-white/5 border border-white/10 px-4 py-3">
                                            <div class="flex items-start gap-3">
                                                <i class="fas fa-check text-sky-300 mt-1"></i>
                                                <p class="text-sm font-semibold text-slate-100 leading-relaxed">{{ $t }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-8">
                                    <a href="#wc-plans" class="wcpm-btn !px-6 !py-3 text-sm">
                                        Get WooCommerce Hosting
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- WooCommerce Hosting for Every Type of Online Store --}}
        <section class="py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">WooCommerce Hosting for Every Type of Online Store</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        Whether you're launching your first product or managing an established ecommerce business, cloudcarehost provides WooCommerce hosting designed to support different store sizes and business models.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach([
                        ['Small Business Stores','Launch a professional online store without taking on unnecessary hosting complexity.','fa-store'],
                        ['Growing Ecommerce Stores','Support increasing products, visitors, orders, and resource requirements as your business expands.','fa-rocket'],
                        ['High-Traffic WooCommerce Stores','Get a hosting environment designed to handle higher visitor volumes and demanding store activity.','fa-bolt'],
                        ['Product Catalog Websites','Manage large product collections with hosting suited to database-driven WooCommerce websites.','fa-list'],
                        ['Digital Product Stores','Sell downloads, memberships, courses, software, and other digital products through WooCommerce.','fa-file'],
                        ['Subscription-Based Stores','Support recurring products and subscription services with a reliable hosting foundation.','fa-sync'],
                        ['B2B WooCommerce Stores','Build online ordering experiences for business customers, wholesale buyers, and trade-focused ecommerce operations.','fa-handshake']
                    ] as $t)
                        <div class="rounded-3xl border border-slate-200 bg-white p-7 hover:translate-y-[-2px] transition-transform">
                            <div class="flex items-start gap-4">
                                <span class="w-12 h-12 rounded-2xl bg-sky-50 border border-sky-100 flex items-center justify-center shrink-0">
                                    <i class="fas {{ $t[2] }} text-sky-500 text-xl"></i>
                                </span>
                                <div>
                                    <h3 class="text-xl font-extrabold text-slate-900 mb-2">{{ $t[0] }}</h3>
                                    <p class="text-slate-600 text-sm leading-relaxed">{{ $t[1] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Migrate Your WooCommerce Store to cloudcarehost --}}
        <section class="wcpm-paper py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Migrate Your WooCommerce Store to cloudcarehost</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        Moving a live WooCommerce store does not have to mean rebuilding everything from scratch. cloudcarehost helps make the transition straightforward, with a guided migration process designed to keep your store's files, database, products, and essential settings intact.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-7">
                        <div class="bg-white border border-slate-200 rounded-3xl p-8">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                @foreach([
                                    ['1','Choose Your WooCommerce Hosting Plan','Select the cloudcarehost plan that matches your store\'s current requirements and expected growth.'],
                                    ['2','Our Team Helps Move Your Store','Share the necessary hosting details with our team, and we\'ll help transfer your WooCommerce website and its associated data to cloudcarehost.'],
                                    ['3','Test Your Store Before Going Live','Before switching over, your store can be checked for important functionality such as products, pages, plugins, customer accounts, cart, and checkout.'],
                                    ['4','Update DNS & Launch','Once everything is ready, update your domain\'s DNS records to point to cloudcarehost and bring your WooCommerce store live.']
                                ] as $step)
                                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 relative overflow-hidden">
                                        <div class="absolute -top-6 -right-6 w-24 h-24 bg-sky-500/10 rounded-full"></div>
                                        <div class="relative">
                                            <div class="inline-flex items-center gap-3 mb-3">
                                                <div class="w-12 h-12 rounded-2xl bg-sky-500 text-white font-black flex items-center justify-center">
                                                    <span>{{ $step[0] }}</span>
                                                </div>
                                                <div class="text-sm font-extrabold text-slate-900">{{ $step[1] }}</div>
                                            </div>
                                            <p class="text-slate-600 text-sm leading-relaxed">{{ $step[2] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="rounded-3xl bg-slate-950 text-white p-8 border border-white/10">
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/15">
                                <i class="fas fa-user-tie text-sky-300"></i>
                                <span class="font-bold text-sm uppercase tracking-wider">Free Migration Assistance</span>
                            </div>
                            <h3 class="text-2xl font-extrabold mt-6 mb-4">Less hassle, zero guesswork</h3>
                            <p class="text-slate-200 leading-relaxed text-sm md:text-base mb-6">
                                Moving a live ecommerce store requires careful handling of data consistency, plugins, and database connections. cloudcarehost migration support helps transfer your setup so you can test before you go live.
                            </p>

                            <div class="space-y-4 text-sm">
                                @foreach([
                                    'Guided migration process for files + database',
                                    'Testing before DNS cutover',
                                    'Checkout and customer flows validated',
                                    'Secure transfer with expert support'
                                ] as $m)
                                    <div class="flex items-start gap-3">
                                        <i class="fas fa-check text-emerald-300 mt-1"></i>
                                        <span class="font-semibold text-slate-100">{{ $m }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-8">
                                <a href="{{ route('contact') }}" class="wcpm-btn !px-6 !py-3 text-sm">
                                    Talk to Migration Support
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- COMPARISONS --}}
        <section class="py-16 lg:py-24">
            <div class="wcpm-container">
                <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4">WooCommerce Hosting vs Regular Web Hosting</h2>
                <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-10">
                    Regular web hosting can be suitable for blogs, portfolios, and simple business websites. A WooCommerce store has different requirements because it handles products, customer accounts, orders, carts, checkout activity, and database-driven requests.
                </p>

                <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-[820px] w-full">
                            <thead class="bg-slate-50">
                                <tr class="text-left">
                                    <th class="px-6 py-4 font-extrabold text-slate-900">Feature</th>
                                    <th class="px-6 py-4 font-extrabold text-slate-900">WooCommerce Hosting</th>
                                    <th class="px-6 py-4 font-extrabold text-slate-900">Regular Web Hosting</th>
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
                                    <tr class="{{ $loop->odd ? 'bg-white' : 'bg-slate-50' }}">
                                        <td class="px-6 py-4 font-bold text-slate-800">{{ $r[0] }}</td>
                                        <td class="px-6 py-4 text-slate-700">{{ $r[1] }}</td>
                                        <td class="px-6 py-4 text-slate-700">{{ $r[2] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-10 bg-sky-50 border border-sky-100 rounded-3xl p-8 max-w-4xl mx-auto">
                    <p class="text-slate-700 leading-relaxed text-lg">
                        The key difference is the workload. A regular website mainly delivers content, while a WooCommerce store needs to process ongoing customer and transaction activity. Choosing hosting that is prepared for those demands can give your store a more dependable foundation for growth.
                    </p>
                </div>
            </div>
        </section>

        <section class="wcpm-paper py-16 lg:py-24">
            <div class="wcpm-container">
                <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4">WooCommerce Hosting vs VPS Hosting: Which Is Right for You?</h2>
                <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-12">
                    The right hosting depends on your store\'s size, traffic, technical requirements, and how much server management you want to handle. WooCommerce hosting is usually the simpler choice for store owners, while VPS hosting offers greater control and dedicated resources for more demanding workloads.
                </p>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    @foreach([
                        ['WooCommerce Hosting','Small businesses launching an online store','New WooCommerce websites','Growing ecommerce stores','Store owners who prefer a managed hosting environment','Businesses that want to focus on selling rather than server administration.'],
                        ['VPS Hosting','Larger or high-traffic WooCommerce stores','Businesses with specific server configurations','Developers and technical teams','Stores requiring greater control over the server environment','Websites with higher CPU, RAM, or processing requirements.'],
                        ['Dedicated Server','Very high-traffic ecommerce stores','Large and resource-intensive databases','Enterprise WooCommerce workloads','Businesses requiring maximum dedicated server resources','Dedicated hosting provides an entire physical server for your business, making it suitable for stores with substantial traffic and consistently demanding workloads.']
                    ] as $col)
                        <div class="rounded-3xl border border-slate-200 bg-white p-8">
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-50 border border-slate-200">
                                <i class="fas fa-layer-group text-sky-500"></i>
                                <span class="font-extrabold text-slate-900 text-sm">{{ $col[0] }}</span>
                            </div>
                            <h3 class="text-xl font-extrabold mt-5 mb-4">Best for</h3>
                            <ul class="space-y-3 text-sm text-slate-700">
                                @foreach(array_slice($col, 1) as $b)
                                    <li class="flex items-start gap-3">
                                        <i class="fas fa-check text-sky-500 mt-1 text-xs"></i>
                                        <span class="leading-relaxed">{{ $b }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 bg-slate-950 text-white rounded-3xl p-8 max-w-4xl mx-auto">
                    <p class="text-slate-200 leading-relaxed text-lg">
                        For most small and growing stores, specialized WooCommerce hosting offers a simpler starting point. As traffic, orders, and resource requirements increase, moving to VPS or dedicated hosting can provide additional capacity and control.
                    </p>
                </div>
            </div>
        </section>

        {{-- How WooCommerce Hosting Affects SEO and Store Performance --}}
        <section class="py-16 lg:py-24">
            <div class="wcpm-container">
                <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4">How WooCommerce Hosting Affects SEO and Store Performance</h2>
                <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-10">
                    WooCommerce hosting can influence SEO indirectly by affecting server response times, page performance, website availability, and the overall experience visitors have on your store. Hosting is not a standalone ranking shortcut, but a slow or unreliable server can make it harder to deliver a fast, accessible website.
                </p>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-5">
                        <div class="rounded-3xl border border-slate-200 bg-white p-8">
                            <h3 class="text-2xl font-extrabold mb-4">Key performance signals</h3>
                            <div class="space-y-5">
                                @foreach([
                                    ['TTFB','Time to First Byte measures how quickly a visitor\'s browser receives the first byte of data from your server. Server resources, application processing, database performance, and network conditions can all influence TTFB. For WooCommerce stores, efficient server processing can help reduce delays before a page begins loading.'],
                                    ['LCP','Largest Contentful Paint measures how quickly the main visible content on a page loads. A capable hosting environment can help deliver server responses and website resources efficiently, while image optimization, caching, and frontend performance also play important roles.'],
                                    ['INP','Interaction to Next Paint measures how responsive a website feels when visitors interact with it. WooCommerce stores often include interactive elements such as product filters, carts, account areas, and checkout fields, so efficient processing can contribute to a more responsive experience.'],
                                    ['CLS','Cumulative Layout Shift measures unexpected movement of page content while a page loads. Hosting alone does not determine CLS, but reliable resource delivery combined with properly sized images, fonts, and page elements can help create a more stable layout.'],
                                ] as $m)
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                        <div class="flex items-center justify-between">
                                            <div class="text-xs font-extrabold uppercase tracking-wider text-sky-600">{{ $m[0] }}</div>
                                            <i class="fas fa-sparkles text-sky-500"></i>
                                        </div>
                                        <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $m[1] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-3xl bg-slate-950 text-white p-8 relative overflow-hidden border border-white/10">
                            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-sky-500/20 via-transparent to-transparent pointer-events-none"></div>

                            <div class="relative">
                                <h3 class="text-2xl font-extrabold mb-5">From hosting foundation to customer experience</h3>
                                <p class="text-slate-200 leading-relaxed text-sm md:text-base mb-6">
                                    Hosting is a foundation. From there, factors such as website code, images, themes, plugins, caching, and content also determine the final page experience.
                                </p>

                                {{-- Minimal vector image (performance chart style) --}}
                                <svg viewBox="0 0 620 240" class="w-full h-auto mb-8" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="wcpm-chart" x1="0" y1="0" x2="1" y2="0">
                                            <stop offset="0" stop-color="rgba(14,165,233,0.9)"/>
                                            <stop offset="1" stop-color="rgba(99,102,241,0.9)"/>
                                        </linearGradient>
                                    </defs>
                                    <rect x="20" y="20" width="580" height="200" rx="18" fill="rgba(255,255,255,0.04)" stroke="rgba(255,255,255,0.12)"/>
                                    <path d="M60 175C120 120 160 110 220 112C280 114 300 95 340 88C390 80 420 95 460 84C505 72 535 56 585 44"
                                          stroke="url(#wcpm-chart)" stroke-width="7" stroke-linecap="round" fill="none"/>
                                    <circle cx="60" cy="175" r="10" fill="rgba(14,165,233,0.95)"/>
                                    <circle cx="220" cy="112" r="10" fill="rgba(99,102,241,0.95)"/>
                                    <circle cx="340" cy="88" r="10" fill="rgba(14,165,233,0.95)"/>
                                    <circle cx="460" cy="84" r="10" fill="rgba(99,102,241,0.95)"/>
                                    <circle cx="585" cy="44" r="10" fill="rgba(14,165,233,0.95)"/>
                                    <text x="60" y="215" font-family="Poppins, sans-serif" font-size="14" fill="rgba(255,255,255,0.7)">TTFB</text>
                                    <text x="220" y="215" font-family="Poppins, sans-serif" font-size="14" fill="rgba(255,255,255,0.7)">LCP</text>
                                    <text x="340" y="215" font-family="Poppins, sans-serif" font-size="14" fill="rgba(255,255,255,0.7)">INP</text>
                                    <text x="460" y="215" font-family="Poppins, sans-serif" font-size="14" fill="rgba(255,255,255,0.7)">CLS</text>
                                    <text x="585" y="215" font-family="Poppins, sans-serif" font-size="14" fill="rgba(255,255,255,0.7)">Availability</text>
                                </svg>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach([
                                        ['Mobile Performance','Many customers browse and shop from smartphones, making mobile performance particularly important for ecommerce. A fast server, CDN, caching, optimized images, and a responsive website can work together to create a smoother mobile shopping experience.'],
                                        ['Website Availability','An online store needs to be accessible when customers are ready to shop. Reliable infrastructure, monitoring, security protection, and appropriate resources can help reduce unexpected downtime and keep your WooCommerce store available.']
                                    ] as $extra)
                                        <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                                            <h4 class="font-extrabold mb-2 text-slate-50">{{ $extra[0] }}</h4>
                                            <p class="text-slate-200 text-sm leading-relaxed">{{ $extra[1] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-7">
                                    <a href="#wc-plans" class="wcpm-btn !px-6 !py-3 text-sm">
                                        Get WooCommerce Hosting
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- How to Choose the Best WooCommerce Hosting --}}
        <section class="wcpm-paper py-16 lg:py-24">
            <div class="wcpm-container">
                <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4">How to Choose the Best WooCommerce Hosting</h2>
                <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-12">
                    Choosing WooCommerce hosting is about more than finding the cheapest plan. Your hosting should have enough resources for your store today, while giving you room to handle more products, visitors, and orders tomorrow. Use this checklist before choosing a provider.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach([
                        'Check Server Resources',
                        'Choose Fast Storage',
                        'Check Caching',
                        'Check CDN Availability',
                        'Look at Security',
                        'Check Scalability',
                        'Check Migration Support',
                        'Evaluate Technical Support',
                        'Check Uptime',
                        'Compare Total Value'
                    ] as $idx => $title)
                        @php
                            $desc = [
                                'Look at the CPU, RAM, storage, and PHP resources included with the plan. A WooCommerce store needs enough capacity to handle dynamic requests, database activity, plugins, and customer traffic.',
                                'NVMe SSD storage can provide faster data access than traditional storage. This can help your store respond more quickly when loading website files and retrieving data.',
                                'Caching reduces the amount of work your server needs to perform for repeated requests. Make sure the hosting environment supports caching that works properly with WooCommerce\'s dynamic pages.',
                                'A CDN can deliver static website resources from servers closer to your visitors. This is particularly useful when customers access your store from different locations.',
                                'Check for essential protection such as SSL, firewalls, malware protection, DDoS protection, and regular backups. Ecommerce stores handle valuable customer and business information, so security should never be an afterthought.',
                                'Your hosting should be able to grow with your store. Look for flexible resources or upgrade options that can accommodate increasing traffic, products, and order volumes.',
                                'Moving an existing WooCommerce store can involve transferring files, databases, configurations, and other store data. Free migration assistance can make the transition considerably easier.',
                                'When your store is online, hosting problems can quickly become business problems. Look for responsive 24/7 technical support that can help when something goes wrong.',
                                'Reliable availability matters for ecommerce. Review the provider\'s uptime commitment and understand what infrastructure and monitoring are used to keep websites accessible.',
                                'Don\'t compare hosting plans on price alone. Consider the resources, performance features, security, backups, migration assistance, support, and scalability included in the package. The best WooCommerce hosting is the one that provides the right overall value for your store\'s needs.'
                            ][$idx];
                        @endphp
                        <div class="rounded-3xl border border-slate-200 bg-white p-7 relative overflow-hidden">
                            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-sky-500/10"></div>
                            <div class="relative">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-950 text-white flex items-center justify-center font-black">
                                        {{ $idx + 1 }}
                                    </div>
                                    <div>
                                        <h3 class="font-extrabold text-slate-900 mb-2">{{ $title }}</h3>
                                        <p class="text-sm text-slate-600 leading-relaxed">{{ $desc }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Data Center + Testimonials + Launch + Support + FAQs --}}
        <section class="py-16 lg:py-24">
            <div class="wcpm-container">
                <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4">Global Data Centers</h2>
                <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-10">
                    Common Data Center section: secure infrastructure with reliable performance so your WooCommerce store stays responsive across regions.
                </p>
                <div class="mb-14 flex justify-center"><img src="{{ asset('images/cch dc.jpeg') }}" alt="CloudCareHost Global Data Centers - High Performance Web Hosting Infrastructure" title="CloudCareHost Global Data Centers" loading="lazy" class="w-full max-w-full h-auto rounded-xl shadow-lg border border-slate-200"></div>
                <p class="hidden">
                </p>

                <div class="rounded-3xl border border-slate-200 bg-white p-8 mb-14">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                        <div class="lg:col-span-7">
                            <h3 class="text-2xl font-extrabold mb-3">Secure, monitored infrastructure</h3>
                            <p class="text-slate-600 leading-relaxed text-lg">
                                cloudcarehost uses modern hosting infrastructure and continuous monitoring practices to help reduce downtime and improve store responsiveness. With fast storage, optimized server tech, and global delivery support, your storefront can stay ready for customers.
                            </p>
                        </div>
                        <div class="lg:col-span-5 rounded-3xl bg-slate-950 text-white p-7 border border-white/10">
                            <h4 class="text-xl font-extrabold mb-3">24/7 Support</h4>
                            <p class="text-slate-200 leading-relaxed text-sm mb-6">
                                Friendly human technical support that helps with hosting questions, migration needs, and store performance concerns.
                            </p>
                            <a href="{{ route('contact') }}" class="wcpm-btn !px-6 !py-3 text-sm">
                                Contact Us
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">What Store Owners Say</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        Real feedback from store owners who moved to cloudcarehost.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach([
                        ['A much smoother move than expected','We moved our WooCommerce store to cloudcarehost and the whole process was surprisingly straightforward. The migration support took a lot of pressure off our team, and the store has been running smoothly since.','Emily Carter','London, UK'],
                        ['The support has been genuinely helpful','What stood out for us was the support. Whenever we had a hosting-related question, we got a clear answer instead of being sent through endless help articles. That makes a big difference when you\'re running an online store.','Daniel Wong','Singapore'],
                        ['Our store feels noticeably quicker','We were looking for better performance without making our setup overly complicated. After moving to cloudcarehost, our WooCommerce store feels much more responsive, especially when browsing products and moving through the site.','Sofia Martinez','Madrid, Spain'],
                        ['A solid hosting setup for a growing store','Our store has been growing steadily, so we needed hosting that could keep up without becoming difficult to manage. cloudcarehost has given us the performance and flexibility we were looking for, along with support when we need it.','Liam Thompson','Melbourne, Australia'],
                    ] as $t)
                        <div class="rounded-3xl border border-slate-200 bg-white p-7 relative overflow-hidden">
                            <div class="absolute -top-10 -left-10 w-24 h-24 rounded-full bg-sky-500/10"></div>
                            <div class="relative">
                                <div class="text-amber-500 mb-3">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                                <div class="font-extrabold text-slate-900 mb-3">{{ $t[0] }}</div>
                                <p class="text-slate-600 leading-relaxed text-sm md:text-base mb-5">{{ $t[1] }}</p>
                                <div class="font-bold text-slate-900">{{ $t[2] }}</div>
                                <div class="text-sm text-slate-500 font-semibold">{{ $t[3] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- More Than Hosting + Launch --}}
        <section class="wcpm-paper py-16 lg:py-24">
            <div class="wcpm-container">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-4">More Than Hosting for Your WooCommerce Store</h2>
                <p class="text-lg text-slate-600 max-w-4xl leading-relaxed mb-10">
                    Your hosting should make running an online store easier, not add another technical burden. cloudcarehost brings together the performance, security, reliability, and support WooCommerce stores need, with flexible resources that can keep pace as the business grows.
                </p>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-7 rounded-3xl border border-slate-200 bg-white p-8">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @foreach([
                                ['Performance','Get a performance-focused hosting environment with NVMe SSD storage, LiteSpeed, caching, and Cloudflare CDN to help your store load quickly and respond smoothly.','fa-bolt'],
                                ['Security','Protect your store with SSL, web application firewall protection, malware protection, DDoS protection, and automated backups.','fa-shield-halved'],
                                ['Reliability','Keep your store available for customers with dependable infrastructure designed to support consistent website performance.','fa-network-wired'],
                                ['Migration','Moving from another host? cloudcarehost provides free migration assistance to help transfer your existing WooCommerce store with less hassle.','fa-exchange-alt'],
                                ['Scalability','As your traffic, products, and orders increase, you can upgrade your hosting resources to match your store\'s changing requirements.','fa-layer-group'],
                                ['Support','Get 24/7 human technical support when you need help with your hosting environment, migration, or technical issues.','fa-headset']
                            ] as $card)
                                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 hover:-translate-y-1 transition-transform">
                                    <div class="flex items-start gap-4">
                                        <span class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center shrink-0">
                                            <i class="fas {{ $card[2] }} text-sky-500 text-xl"></i>
                                        </span>
                                        <div>
                                            <div class="font-extrabold text-slate-900 mb-2">{{ $card[0] }}</div>
                                            <p class="text-slate-600 text-sm leading-relaxed">{{ $card[1] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:col-span-5 rounded-3xl bg-slate-950 text-white p-8 border border-white/10">
                        <h3 class="text-2xl font-extrabold mb-4">Launch with confidence</h3>
                        <p class="text-slate-200 leading-relaxed mb-8">
                            Premium hosting only matters if your store stays stable when customers are ready to buy.
                        </p>
                        <div class="space-y-4">
                            @foreach(['Fast store performance','Secure checkout and customer data','Reliable uptime and monitoring','Free migration support','Scalable resources when you grow'] as $x)
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-check text-sky-300 mt-1"></i>
                                    <span class="font-semibold text-slate-100">{{ $x }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-8">
                            <a href="#wc-launch" class="wcpm-btn !px-6 !py-3 text-sm">
                                Launch Your Store
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="wc-launch" class="py-16 lg:py-24">
            <div class="wcpm-container">
                <h2 class="text-3xl md:text-4xl font-extrabold text-center mb-4">Launch Your WooCommerce Store in 3 Simple Steps</h2>
                <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-12">
                    Getting started doesn't need to be complicated. Choose your hosting, set up your store, and get ready to sell.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach([
                        ['Step 1','Choose Your Plan','Pick the cloudcarehost WooCommerce hosting plan that fits your store\'s current needs and expected growth.','fa-layer-group'],
                        ['Step 2','Install or Migrate WooCommerce','Start a new WooCommerce store or move your existing website to cloudcarehost with help from our migration team.','fa-exchange-alt'],
                        ['Step 3','Add Products & Start Selling','Customize your storefront, add your products, configure payments and shipping, and launch your store for customers.','fa-rocket']
                    ] as $s)
                        <div class="rounded-3xl border border-slate-200 bg-white p-8 relative overflow-hidden">
                            <div class="absolute -top-12 right-6 w-24 h-24 bg-sky-500/10 rounded-full"></div>
                            <div class="relative">
                                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-50 border border-slate-200">
                                    <i class="fas {{ $s[3] }} text-sky-500"></i>
                                    <span class="font-black text-slate-900 text-sm">{{ $s[1] }}</span>
                                </div>
                                <h3 class="text-xl font-extrabold text-slate-900 mt-5 mb-3">{{ $s[0] }}</h3>
                                <p class="text-slate-600 text-sm leading-relaxed">{{ $s[2] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- SUPPORT + CONTACT --}}
        <section class="wcpm-paper py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <div class="lg:col-span-7 rounded-3xl border border-slate-200 bg-white p-8">
                        <h2 class="text-3xl font-extrabold mb-3">Support Section</h2>
                        <p class="text-slate-600 text-lg leading-relaxed mb-6 max-w-2xl">
                            Common Support section: get help with WooCommerce hosting, migration questions, performance tuning, security checks, and store configuration—24/7.
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach([
                                ['24/7 Human Technical Support','Get a real support team whenever you need help.'],
                                ['WooCommerce Setup Help','We assist with common store configuration and hosting questions.'],
                                ['Speed & Caching Guidance','We help keep storefronts responsive during real traffic.'],
                                ['Security & Backup Support','SSL, protection, and recovery checks when you need them.']
                            ] as $x)
                                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-5">
                                    <h3 class="font-extrabold text-slate-900 mb-2">{{ $x[0] }}</h3>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $x[1] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:col-span-5 rounded-3xl bg-slate-950 text-white p-8 border border-white/10">
                        <h2 class="text-3xl font-extrabold mb-3">Contact Us Section</h2>
                        <p class="text-slate-200 text-lg leading-relaxed mb-7">
                            Common Contact us section: tell us what you need and we will guide you to the right WooCommerce hosting plan and migration path.
                        </p>

                        <div class="space-y-4 text-sm">
                            @foreach(['Quick answers for hosting questions','Free WooCommerce migration support','Plan recommendations for your store stage'] as $k)
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-check text-sky-300 mt-1"></i>
                                    <span class="font-semibold">{{ $k }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8">
                            <a href="{{ route('contact') }}" class="wcpm-btn !px-6 !py-3 text-sm">
                                Contact cloudcarehost
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQS --}}
        <section class="py-16 lg:py-24">
            <div class="wcpm-container">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Frequently Asked Questions</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                        Quick answers about WooCommerce hosting, performance, security, migration, and compatibility.
                    </p>
                </div>

                <div class="max-w-3xl mx-auto">
                    @foreach([
                        ['What is WooCommerce hosting?','WooCommerce hosting is web hosting optimized for WooCommerce stores. It provides the server resources, performance features, security, and scalability needed to run products, carts, checkout, orders, and other ecommerce functions smoothly.'],
                        ['What is the difference between WordPress hosting and WooCommerce hosting?','WordPress hosting is designed for general WordPress websites, while WooCommerce hosting is better suited to the demands of online stores. WooCommerce hosting typically focuses more on database performance, server resources, caching, security, and handling dynamic ecommerce activity.'],
                        ['Is WooCommerce hosting suitable for beginners?','Yes. WooCommerce hosting can be a good choice for beginners because it provides a hosting environment designed for online stores without requiring extensive server management. With cloudcarehost, beginners also get technical support when they need assistance.'],
                        ['Can I migrate my existing WooCommerce website to cloudcarehost?','Yes. cloudcarehost provides free WooCommerce migration assistance to help move your existing store, including its website files and database. The store can be tested before the final DNS switch.'],
                        ['Does WooCommerce hosting include SSL?','Yes. cloudcarehost WooCommerce hosting includes a free SSL certificate, which encrypts the connection between your website and visitors and helps protect data exchanged during browsing and checkout.'],
                        ['Can WooCommerce hosting handle high traffic?','Yes, provided the hosting plan has sufficient resources for the traffic and workload. cloudcarehost offers scalable resources, along with performance features such as LiteSpeed, caching, NVMe SSD storage, and Cloudflare CDN to help WooCommerce stores handle increasing demand.'],
                        ['What hosting is best for a growing WooCommerce store?','The best WooCommerce hosting for a growing store should provide reliable performance, sufficient CPU and RAM, fast storage, caching, security, backups, responsive support, and room to upgrade resources. cloudcarehost combines these capabilities to provide a flexible hosting foundation as your store grows.']
                    ] as $faq)
                        <div class="wcpm-faq-item">
                            <button type="button" class="wcpm-faq-btn">
                                <span>{{ $faq[0] }}</span>
                                <i class="fas fa-chevron-down transition-transform"></i>
                            </button>
                            <div class="wcpm-faq-content">
                                <p class="leading-relaxed">{{ $faq[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.wcpm-faq-item').forEach(item => {
                const btn = item.querySelector('.wcpm-faq-btn');
                btn.addEventListener('click', function () {
                    const isOpen = item.classList.contains('open');
                    document.querySelectorAll('.wcpm-faq-item').forEach(i => i.classList.remove('open'));
                    if (!isOpen) item.classList.add('open');
                });
            });
        });
    </script>

    @push('schema')
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "What is WooCommerce hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "WooCommerce hosting is web hosting optimized for WooCommerce stores. It provides the server resources, performance features, security, and scalability needed to run products, carts, checkout, orders, and other ecommerce functions smoothly."
          }
        },
        {
          "@@type": "Question",
          "name": "What is the difference between WordPress hosting and WooCommerce hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "WordPress hosting is designed for general WordPress websites, while WooCommerce hosting is better suited to the demands of online stores. WooCommerce hosting typically focuses more on database performance, server resources, caching, security, and handling dynamic ecommerce activity."
          }
        },
        {
          "@@type": "Question",
          "name": "Is WooCommerce hosting suitable for beginners?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. WooCommerce hosting can be a good choice for beginners because it provides a hosting environment designed for online stores without requiring extensive server management. With cloudcarehost, beginners also get technical support when they need assistance."
          }
        },
        {
          "@@type": "Question",
          "name": "Can I migrate my existing WooCommerce website to cloudcarehost?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. cloudcarehost provides free WooCommerce migration assistance to help move your existing store, including its website files and database. The store can be tested before the final DNS switch."
          }
        },
        {
          "@@type": "Question",
          "name": "Does WooCommerce hosting include SSL?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. cloudcarehost WooCommerce hosting includes a free SSL certificate, which encrypts the connection between your website and visitors and helps protect data exchanged during browsing and checkout."
          }
        },
        {
          "@@type": "Question",
          "name": "Can WooCommerce hosting handle high traffic?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes, provided the hosting plan has sufficient resources for the traffic and workload. cloudcarehost offers scalable resources, along with performance features such as LiteSpeed, caching, NVMe SSD storage, and Cloudflare CDN to help WooCommerce stores handle increasing demand."
          }
        },
        {
          "@@type": "Question",
          "name": "What hosting is best for a growing WooCommerce store?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "The best WooCommerce hosting for a growing store should provide reliable performance, sufficient CPU and RAM, fast storage, caching, security, backups, responsive support, and room to upgrade resources. cloudcarehost combines these capabilities to provide a flexible hosting foundation as your store grows."
          }
        }
      ]
    }
    </script>
    @endpush
</x-hosting-layout>

