<x-hosting-layout title="Fast, Secure & Affordable Shared Hosting" description="Step into the online world with hosting optimized for performance and user-friendliness.">
@section('title', 'Shared Hosting with cPanel | Affordable & Reliable - CloudCareHost')
@section('meta_description', 'Get easy-to-use shared hosting with cPanel, SSD storage, free SSL, and 24/7 support. Perfect for personal websites, startups, and small businesses.')
@section('meta_keywords', 'shared hosting, cpanel hosting, best shared hosting, affordable shared hosting, fast shared hosting')
@section('meta_author', 'Cloud Care Host')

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
             $discount = $plan->usd_discounted_monthly ?? 0;
        }
        if ($price !== null && ($startingPrice === null || $price < $startingPrice)) {
             $startingPrice = $price;
             $maxDiscount = $discount;
             $currencyPrefix = $plan->usd_prefix;
        }
    }
@endphp

<style>
/* ---------------------------------------------------------
   Crisp Premium Neumorphic Light Theme 
   --------------------------------------------------------- */
.sh-page {
    background-color: #ffffff;
    color: #0f172a !important;
    font-family: 'Poppins', sans-serif;
    overflow-x: hidden;
    position: relative;
}

/* Crisp Ambient Background Details */
.sh-page::before {
    content: ''; position: absolute; top: -5%; left: 0%; width: 100%; height: 80vh;
    background: linear-gradient(180deg, #f0f9ff 0%, rgba(255,255,255,0) 100%);
    z-index: 0; pointer-events: none;
}

/* Ensure Text Stays Dark & Readable */
.sh-page h1, .sh-page h2, .sh-page h3, .sh-page h4, .sh-page h5, .sh-page h6 { color: #0f172a !important; }
.sh-page p, .sh-page span, .sh-page li, .sh-page td { color: #475569 !important; }
.sh-page strong, .sh-page th { color: #1e293b !important; }
.sh-page .text-white { color: #ffffff !important; } /* Except Buttons/Badges */

/* Hero Section */
.sh-hero-bg {
    position: relative;
    padding-bottom: 6rem;
    z-index: 10;
}

/* Beautiful Neumorphic Buttons */
.sh-btn {
    display: inline-flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #0ea5e9, #6366f1) !important;
    color: #ffffff !important; font-weight: 800; padding: 1.2rem 3rem; border-radius: 99px;
    box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.4), 0 4px 6px -2px rgba(99, 102, 241, 0.3) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
}
.sh-btn:hover { 
    transform: translateY(-3px) scale(1.02); 
    box-shadow: 0 15px 30px -5px rgba(14, 165, 233, 0.5) !important; 
}

/* Soft Neumorphic Panels */
.organic-panel {
    background: #ffffff !important;
    border-radius: 24px !important;
    border: 1px solid rgba(226, 232, 240, 0.8) !important;
    box-shadow: 0 15px 35px -5px rgba(226, 232, 240, 0.5), 0 5px 15px rgba(0,0,0,0.02) !important;
    transition: all 0.4s ease;
    position: relative; z-index: 10;
}
.organic-panel:hover {
    border-color: rgba(14,165,233,0.3) !important;
    transform: translateY(-5px);
    box-shadow: 0 25px 45px -5px rgba(14,165,233,0.15) !important;
}

/* Wide Glass Bento Boxes */
.glass-box {
    background: rgba(248, 250, 252, 0.7) !important;
    backdrop-filter: blur(20px);
    border: 1px solid rgba(226, 232, 240, 0.9) !important;
    border-radius: 32px !important;
    position: relative; z-index: 10;
}

/* Standardizing the Colors for Light Background */
.bg-sky-100, .bg-sky-50, .bg-emerald-100, .bg-emerald-50, .bg-indigo-100, .bg-indigo-50, .bg-rose-100, .bg-rose-50, .bg-amber-100, .bg-amber-50 {
    background: #f8fafc !important;
    border: 1px solid #f1f5f9;
}

/* Bento Plan Cards / Pricing */
.plan-card {
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 24px !important;
    box-shadow: 0 10px 25px -5px rgba(226,232,240,0.5) !important;
}
.plan-card.is-featured {
    border-color: #0ea5e9 !important;
    background: #ffffff !important;
    box-shadow: 0 20px 40px rgba(14,165,233,0.15) !important;
    z-index: 20;
}

/* Shared-hosting plan carousel (desktop only). */
.shared-plans-carousel {
    position: relative;
}

.shared-plans-carousel-controls {
    display: none;
}

@media (min-width: 1024px) {
    .shared-plans-carousel-controls {
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
        margin: 0;
        position: absolute;
        right: 0;
        top: 0;
        z-index: 30;
    }

    .shared-plans-carousel-status {
        color: #64748b;
        font-size: 0.8rem;
        font-weight: 600;
        margin-right: 0.25rem;
    }

    .shared-plans-carousel-controls:not([hidden]) {
        display: flex;
    }

    .shared-plans-carousel-button {
        align-items: center;
        background: #f1f5f9;
        border: 0;
        border-radius: 9999px;
        color: #0f172a;
        cursor: pointer;
        display: inline-flex;
        height: 3rem;
        justify-content: center;
        transition: background-color 0.2s ease, color 0.2s ease, opacity 0.2s ease;
        width: 3rem;
    }

    .shared-plans-carousel-button:hover:not(:disabled) {
        background: #e2e8f0;
    }

    .shared-plans-carousel-button:focus-visible {
        outline: 3px solid rgba(14, 165, 233, 0.35);
        outline-offset: 2px;
    }

    .shared-plans-carousel-button:disabled {
        color: #94a3b8;
        cursor: default;
        opacity: 0.55;
    }

    .shared-plans-track {
        display: flex;
        flex-wrap: nowrap;
        gap: 1.5rem;
        overflow-x: auto;
        overscroll-behavior-inline: contain;
        /* The featured card is enlarged only on desktop. This space keeps its
           transformed edges and badge inside the scroll viewport. */
        padding: 3rem 1rem;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -ms-overflow-style: none;
        -webkit-overflow-scrolling: touch;
    }

    .shared-plans-track::-webkit-scrollbar {
        display: none;
    }

    .shared-plans-track > .plan-card {
        flex: 0 0 calc((100% - 4.5rem) / 4);
        scroll-snap-align: start;
    }

    /* Leave a deliberate glimpse of the next card when more than four plans
       exist so visitors can discover horizontal scrolling without guessing. */
    .shared-plans-track.has-extra-plans > .plan-card {
        flex-basis: calc((100% - 4.5rem) / 4.25);
    }

    /* The arrows occupy this same reserved area instead of adding a second
       vertical gap between the billing selector and the cards. */
    .shared-plans-track.has-extra-plans {
        padding-top: 5rem;
    }
}

/* Custom Table Adjustments */
.table-custom th { background: #f8fafc !important; color: #0f172a !important; border-bottom: 2px solid #e2e8f0; }
.table-custom td { background: #ffffff !important; border-bottom: 1px solid #f1f5f9 !important; }

/* Global Section Spacing */
.section-spacing { padding: 6rem 0; position: relative; z-index: 10; border: none !important; background: transparent !important; }

</style>

<div class="sh-page">
    {{-- 1. HERO SECTION --}}
    <section class="sh-hero-bg pt-32">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 text-center lg:text-left">
                    <span class="inline-block py-1.5 px-5 rounded-full bg-white text-sm font-bold text-sky-600 mb-6 shadow-sm border border-sky-100">Starter & Small Business Ready</span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 tracking-tight text-slate-900 leading-tight">Fast, Secure & Affordable <span class="bg-clip-text text-transparent bg-gradient-to-r from-sky-500 to-indigo-600">Shared Hosting</span></h1>
                    <p class="text-lg md:text-xl text-slate-700 mb-10 leading-relaxed font-medium max-w-2xl mx-auto lg:mx-0">
                        Launch your website with reliable shared web hosting built for speed, security, and simplicity. Get cPanel, free SSL, fast SSD-powered performance, daily backups, and 24/7 expert support, all at a price that fits your budget.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-5">
                        <a href="#plansData" class="sh-btn text-lg border-none hover:text-white visited:text-white text-white">Get Started Today</a>
                    </div>
                </div>
                <div class="lg:col-span-5 relative">
                    <img src="{{ asset('images/vectors/shared-hosting.svg') }}?v={{ time() }}" alt="Shared Hosting" class="w-full drop-shadow-2xl animate-float">
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TRUST STRIP --}}
    <section class="py-8 bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4 flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-60 hover:opacity-100 transition-opacity duration-300">
            <div class="font-bold text-slate-600 text-lg flex items-center gap-2"><i class="fas fa-server text-sky-500 text-xl"></i> 99.9% Uptime</div>
            <div class="font-bold text-slate-600 text-lg flex items-center gap-2"><i class="fas fa-lock text-emerald-500 text-xl"></i> Secure Infrastructure</div>
            <div class="font-bold text-slate-600 text-lg flex items-center gap-2"><i class="fas fa-headset text-indigo-500 text-xl"></i> 24/7 Support</div>
        </div>
    </section>

    {{-- 3. EVERYTHING YOU NEED TO HOST YOUR WEBSITE --}}
    <section class="section-spacing bg-sky-50 border-b border-white">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-900 mb-6">Everything You Need to Host Your Website</h2>
                <p class="text-lg text-slate-600">From launching your first website to managing a growing business site, CloudCareHost gives you the essential tools and support you need in one shared hosting plan.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['Fast Website Performance', 'fa-bolt', 'sky', 'Keep your pages responsive with performance-focused hosting designed to handle everyday website traffic smoothly.'],
                    ['Reliable Uptime', 'fa-arrow-up', 'emerald', 'Keep your website available when visitors need it, with dependable server infrastructure built for consistent performance.'],
                    ['Easy to Manage', 'fa-sliders-h', 'indigo', 'Manage your website, domains, files, databases, and email from a simple control panel without needing advanced technical skills.'],
                    ['Built-In Security', 'fa-shield-alt', 'rose', 'Protect your website with essential security features such as SSL and server-level protection, helping keep your website and visitor data safer.'],
                    ['Free Website Migration', 'fa-exchange-alt', 'amber', 'Moving from another hosting provider? Our team can help transfer your website to CloudCareHost, making the switch easier and less stressful.'],
                    ['24/7 Expert Support', 'fa-user-tie', 'sky', 'Get help whenever you need it. Our support team is available around the clock to help with hosting issues, website setup, and technical questions.']
                ] as $item)
                <div class="organic-panel p-8 text-center group border border-sky-100">
                    <div class="w-16 h-16 mx-auto bg-{{ $item[2] }}-50 rounded-2xl flex items-center justify-center text-{{ $item[2] }}-500 text-2xl mb-6 shadow-sm">
                        <i class="fas {{ $item[1] }}"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $item[0] }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $item[3] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. PLANS & PRICING --}}
    <section class="section-spacing bg-white" id="plansData">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-6">Choose the Shared Hosting Plan That Fits Your Website</h2>
                <p class="text-lg text-slate-600">Pick a plan based on your website&apos;s traffic, storage needs, and expected growth.</p>
            </div>
            
            <div id="plans" class="flex justify-center mb-12 lg:mb-0">
                <div class="flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full bg-slate-50 shadow-sm border border-slate-200">
                    <button data-period="monthly" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-sky-500 text-white transition-colors">Monthly</button>
                    <button data-period="annually" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-transparent text-slate-600 transition-colors cursor-pointer">
                        Yearly @if(($data[0]->usd_discounted_annually ?? 0) > 0) <span class="text-xs ml-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md relative -top-0.5">Save {{ $data[0]->usd_discounted_annually }}%</span> @endif
                    </button>
                    <button data-period="biennially" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-transparent text-slate-600 transition-colors cursor-pointer">
                        2 Years @if(($data[0]->usd_discounted_biennially ?? 0) > 0) <span class="text-xs ml-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md relative -top-0.5">Save {{ $data[0]->usd_discounted_biennially }}%</span> @endif
                    </button>
                    <button data-period="triennially" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-transparent text-slate-600 transition-colors cursor-pointer">
                        3 Years @if(($data[0]->usd_discounted_triennially ?? 0) > 0) <span class="text-xs ml-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md relative -top-0.5">Save {{ $data[0]->usd_discounted_triennially }}%</span> @endif
                    </button>
                </div>
            </div>

            <div class="shared-plans-carousel">
                <div class="shared-plans-carousel-controls" data-shared-plans-controls hidden>
                    <span class="shared-plans-carousel-status" data-shared-plans-status aria-live="polite"></span>
                    <button type="button" class="shared-plans-carousel-button" data-shared-plans-previous aria-label="Show previous shared hosting plan">
                        <i class="fas fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="shared-plans-carousel-button" data-shared-plans-next aria-label="Show next shared hosting plan">
                        <i class="fas fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="shared-plans-track grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-shared-plans-track>
                    @foreach($data as $plan)
                    <div class="plan-card p-8 flex flex-col transform transition-all duration-300 relative {{ !empty($plan->is_featured) ? 'is-featured lg:scale-105 scale-100 border-sky-400' : '' }}" data-plan="{{ $plan->slug2 ?? '' }}">
                    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
                    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                        <span class="bg-gradient-to-r from-sky-400 to-sky-600 text-white text-[11px] font-black px-5 py-1.5 rounded-full uppercase tracking-wider shadow-lg">{{ $plan->badge_text }}</span>
                    </div>
                    @endif
                    <h3 class="text-2xl font-black text-slate-900 mb-2 text-center">{{ $plan->name }}</h3>
                    
                    <div class="text-center h-[28px] mb-4">
                        <div class="bg-rose-100 text-rose-700 text-xs font-bold px-3 py-1 rounded-full inline-block discount-badge hidden">
                            Save <span class="discount-percent">{{ $plan->usd_discounted_annually ?? 0 }}</span>%
                        </div>
                    </div>

                    <div class="text-center mb-8 h-[90px]">
                        <div class="text-4xl font-extrabold text-sky-600 mb-1 flex items-center justify-center">
                            <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span>
                            <span class="text-lg text-slate-500 font-medium ml-1 mt-2">/mo</span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
                        <div class="text-xs text-slate-400 line-through mt-1 original-price font-semibold" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
                    </div>

                    <ul class="text-left space-y-4 mb-8 flex-1">
                        @php
                             $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                        @endphp
                        @if(is_array($features))
                            @foreach($features as $feature)
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-emerald-500 mt-1"></i>
                                <span class="text-slate-700 font-medium text-[13px]">{{ $feature }}</span>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                    
                    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="block w-full py-3.5 text-center bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white rounded-xl font-bold transition-all border border-sky-100 shadow-sm visited:text-sky-600">
                        Select Plan
                    </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- 5. WHAT IS SHARED HOSTING --}}
    <section class="section-spacing bg-white border-t border-slate-100 overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 text-center">What Is Shared Hosting?</h2>
            <p class="text-center font-medium text-slate-600 max-w-3xl mx-auto mb-6">Shared hosting is a type of web hosting where multiple websites use the resources of the same physical server. Instead of paying for an entire server, you share the server infrastructure with other websites, which makes shared hosting a practical and affordable choice for personal websites, blogs, startups, and small businesses.</p>
            <p class="text-center font-medium text-slate-600 max-w-3xl mx-auto mb-16">With CloudCareHost, the technical side is handled for you, so you can focus on building and managing your website rather than maintaining a server.</p>
            
            <div class="glass-box p-8 lg:p-12 mb-16 bg-gradient-to-tr from-sky-50 to-white">
                <h3 class="text-xl font-bold text-center mb-10">How Does Shared Hosting Work?</h3>
                <p class="text-center text-sm mb-8 text-slate-600">Think of shared hosting like an apartment building. The building provides the main infrastructure, while each resident has their own private space.</p>
                <div class="flex flex-col md:flex-row items-baseline justify-between gap-6 relative">
                    <div class="hidden md:block absolute top-[25%] left-10 right-10 h-1 bg-sky-200 border-t border-dashed border-sky-400 z-0"></div>
                    
                    @foreach([
                        ['fa-server', '1. Server', 'A physical server provides the computing power, storage, network connection, and other resources needed to run websites.'],
                        ['fa-microchip', '2. Shared Resources', 'The server\'s resources are distributed among multiple hosting accounts according to the hosting setup and plan.'],
                        ['fa-globe', '3. Multiple Websites', 'Different websites can operate on the same server while keeping their files, databases, email accounts, and settings separate.'],
                        ['fa-users', '4. Individual Hosting Accounts', 'Each customer gets their own hosting account and management tools to control their website without managing the entire server.']
                    ] as $index => $item)
                    <div class="bg-white border text-center p-6 rounded-2xl shadow-sm z-10 w-full md:w-1/4 relative border-sky-100 flex-1">
                        <div class="w-16 h-16 mx-auto bg-sky-100 rounded-full flex justify-center items-center text-sky-500 text-2xl mb-4"><i class="fas {{ $item[0] }}"></i></div>
                        <h4 class="font-bold text-slate-900 mb-2">{{ $item[1] }}</h4>
                        <p class="text-xs text-slate-600">{{ $item[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center max-w-3xl mx-auto mb-16 mt-24">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Why Is Shared Hosting Affordable?</h2>
                <p class="text-slate-600">Shared hosting keeps costs lower because you are not paying for an entire server by yourself.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                @foreach([
                    ['Infrastructure costs are shared', 'The cost of server hardware, networking, data center facilities, and other infrastructure is spread across multiple hosting accounts.'],
                    ['Server management is handled by the provider', 'CloudCareHost takes care of essential server maintenance, allowing you to manage your website without becoming a server administrator.'],
                    ['No dedicated hardware is required', 'You get the hosting resources needed for your website without the expense of renting a complete physical server.'],
                    ['No advanced server administration is required', 'You can manage common website tasks through the hosting control panel instead of dealing with complex server commands and configurations.']
                ] as $item)
                <div class="flex items-start gap-4">
                    <i class="fas fa-check-circle text-sky-500 mt-1 text-xl"></i>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-1">{{ $item[0] }}</h4>
                        <p class="text-sm text-slate-600">{{ $item[1] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-24">
                <div class="lg:col-span-3 text-center mb-6">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Is Shared Hosting Right for You?</h2>
                    <p class="text-slate-600">Shared hosting is a good starting point when you need dependable website hosting without the cost or technical work of managing a VPS or dedicated server.</p>
                </div>
                @foreach([
                    ['Personal Websites', 'fa-user', 'Create a website for your portfolio, personal projects, hobbies, or online presence without paying for resources you may not need.'],
                    ['Blogs', 'fa-pen', 'Publish articles, guides, news, or other content with hosting that is simple to manage and easy to scale as your audience grows.'],
                    ['Small Business Websites', 'fa-store', 'Give your business a professional online presence with hosting for company websites, service pages, contact forms, and business email.'],
                    ['Freelancers', 'fa-code', 'Host portfolio websites and client projects in an environment that keeps website management straightforward.'],
                    ['Startups', 'fa-rocket', 'Get your new business online without committing to the higher cost and complexity of a dedicated server from day one.'],
                    ['WordPress Websites', 'fab fa-wordpress', 'Run WordPress websites with the hosting environment and management tools needed for installation, updates, databases, files, and everyday website administration.']
                ] as $item)
                <div class="flex items-start gap-4 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-white flex justify-center items-center text-sky-500 shadow-sm shrink-0 text-lg mt-1">
                        <i class="fas {{ $item[1] }}"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-1">{{ $item[0] }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $item[2] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- 7. POWERFUL FEATURES & PERFORMANCE & SECURITY & MANAGEMENT --}}
    <section class="section-spacing bg-slate-50 border-t border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            {{-- Powerful Features --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-32">
                <div class="order-2 lg:order-1 flex justify-center p-8 bg-sky-50 rounded-[3rem] border border-sky-100 shadow-sm relative overflow-hidden">
                    <div class="absolute inset-0 bg-[radial-gradient(#bae6fd_1px,transparent_1px)] [background-size:20px_20px] opacity-30"></div>
                    <img src="{{ asset('images/vectors/cloud-hosting.svg') }}?v={{ time() }}" alt="Powerful Features" class="w-full max-w-md relative z-10 drop-shadow-xl animate-float">
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Powerful Features, Fast Resources</h2>
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed">You shouldn't need to be a server expert to run a website. CloudCareHost shared hosting brings the essential hosting tools into one straightforward environment, giving you more control without the complexity.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        @foreach([
                            'Fast SSD or NVMe Storage',
                            'Optimized Web Server Tech',
                            'Latest PHP Versions',
                            'MySQL & Database Support',
                            'One-Click Application Install',
                            'Intuitive Control Panel',
                            'Cron Jobs',
                            'FTP & SFTP Access'
                        ] as $item)
                        <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-slate-100 shadow-sm">
                            <i class="fas fa-check-circle text-sky-500 shrink-0"></i>
                            <span class="text-slate-700 font-bold text-sm">{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Built for Faster Websites --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-32">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Shared Hosting Built for Faster Websites</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed">Website speed matters from the moment someone lands on your page. Slow loading can frustrate visitors, increase drop-offs, and make everyday website management feel harder than it should. CloudCareHost combines fast storage, server optimization, caching, and modern hosting technology to give your website a responsive environment.</p>
                    
                    <div class="space-y-6">
                        @foreach([
                            ['Fast Server Infrastructure', 'Your website needs more than just storage space. It needs an infrastructure that can respond quickly when visitors request pages, images, files, or database content. CloudCareHost uses performance-focused server infrastructure to keep everyday website workloads running smoothly.'],
                            ['Optimized Caching', 'Caching allows frequently requested website content to be served faster instead of being generated from scratch every time. With the right caching setup, pages can load more quickly and your server can handle repeated requests more efficiently.'],
                            ['Content Delivery Support', 'Visitors may come from different cities or countries, so distance can affect how quickly website content reaches them. Content delivery support helps serve static website assets such as images, CSS, and JavaScript from locations closer to your visitors.']
                        ] as $index => $item)
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-sky-500 text-white flex justify-center items-center font-bold shrink-0">{{ $index + 1 }}</div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-1">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600">{{ $item[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="organic-panel p-8 lg:p-12 border border-slate-200 shadow-lg bg-white">
                    <h3 class="text-2xl font-bold text-slate-900 mb-6">Latest Technology Stack</h3>
                    <p class="text-slate-600 mb-6 text-sm">A fast website depends on more than one feature. CloudCareHost brings together modern technologies across the hosting environment, including:</p>
                    <ul class="space-y-4">
                        @foreach([
                            'Modern PHP versions for better compatibility with current websites and applications',
                            'Optimized databases to handle website queries efficiently',
                            'Web server optimization for smoother request processing',
                            'Fast SSD or NVMe storage for quicker file and data access',
                            'Caching to reduce unnecessary processing and improve page response times'
                        ] as $item)
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check text-sky-500 mt-1"></i>
                            <span class="text-slate-700 text-sm leading-relaxed">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            
            {{-- Security --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-32 bg-white rounded-3xl p-8 lg:p-12 border border-slate-100 shadow-sm">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Protect Your Website with Built-In Hosting Security</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed">A website can face unwanted traffic, malware, automated attacks, and other online threats at any time. CloudCareHost includes essential security layers natively.</p>
                    
                    <div class="space-y-4">
                        @foreach([
                            ['Free SSL Certificate', 'fa-lock', 'Secure connections between your website and its visitors.'],
                            ['Malware & Threat Protection', 'fa-shield-virus', 'Detect and reduce common security threats affecting files.'],
                            ['DDoS Protection', 'fa-network-wired', 'Filter malicious traffic and keep legitimate requests flowing.'],
                            ['Regular Backups', 'fa-history', 'Keep copies of your website data to restore when needed.']
                        ] as $item)
                        <div class="flex gap-4 p-4 organic-panel border-none shadow-none hover:bg-slate-50 transition-colors">
                            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-500 flex justify-center items-center shrink-0 border border-emerald-100">
                                <i class="fas {{ $item[1] }} text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-1">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600">{{ $item[2] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-center w-full">
                    <img src="{{ asset('images/vectors/ssl-security.svg') }}?v={{ time() }}" alt="Hosting Security" class="w-full max-w-md drop-shadow-2xl">
                </div>
            </div>

            {{-- Manage Without Technical Complexity & 4 Steps --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Manage Your Website Without Technical Complexity</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed">You shouldn't need to understand server administration just to manage a website. CloudCareHost gives you practical tools for handling everyday hosting tasks, from uploading files and creating email accounts to managing domains and databases.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach([
                            ['Easy Hosting Dashboard', 'Access the tools you need from a centralized hosting interface. Manage your website and hosting settings without having to work directly with complicated server commands.'],
                            ['One-Click WordPress Installation', 'Starting a WordPress website doesn\'t have to involve a lengthy manual setup. Install WordPress quickly and move on to choosing your theme, adding content, and building your site.'],
                            ['File Management', 'Upload, download, move, rename, edit, and organize website files through the hosting file manager. It is useful when you need to make quick changes without opening a separate FTP application.'],
                            ['Database Management', 'Create and manage databases needed by WordPress, PHP applications, and other database-driven websites.'],
                            ['Email Management', 'Create professional email accounts using your domain and manage mailboxes from your hosting panel.'],
                            ['Domain Management', 'Manage the domains and website addresses connected to your hosting account from one place. Add domains, configure settings, and keep your web presence organized.']
                        ] as $item)
                        <div class="bg-slate-100 p-5 rounded-xl">
                            <h5 class="font-bold text-slate-900 mb-2">{{ $item[0] }}</h5>
                            <p class="text-xs text-slate-600">{{ $item[1] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="glass-box bg-sky-50 border-sky-100 p-8 lg:p-12 rounded-[2rem]">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Launch Your Website in 4 Simple Steps</h2>
                    <p class="text-slate-600 mb-8 text-sm">Getting a website online does not have to involve complicated server setup. With CloudCareHost shared hosting, you can go from choosing your plan to publishing your website in a few straightforward steps.</p>
                    
                    <div class="space-y-6">
                        @foreach([
                            ['Step 1: Choose a Shared Hosting Plan', 'Start with a shared hosting plan that matches your website\'s needs. Consider your expected traffic, number of websites, storage requirements, email accounts, and the applications you plan to run.'],
                            ['Step 2: Connect or Register a Domain', 'Choose a domain name that represents your website or business. You can register a new domain or connect a domain you already own by pointing it to your CloudCareHost hosting account.'],
                            ['Step 3: Build Your Website', 'Now bring your website to life. Install WordPress, upload your existing website files, or use another supported application to create your pages, add content, and customize your site.'],
                            ['Step 4: Publish and Grow', 'Check your pages, forms, links, images, and mobile experience before going live. Once everything looks right, publish your website and keep improving it as your visitors and business grow.']
                        ] as $index => $item)
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white text-sky-600 font-bold flex justify-center items-center text-sm shrink-0 border border-sky-100 shadow-sm">{{ $index + 1 }}</div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-1">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600">{{ $item[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-8 text-center">
                        <a href="#plansData" class="sh-btn text-sm w-full font-bold py-3 hover:text-white border-transparent">Start Your Website with CloudCareHost</a>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    {{-- 12. SHARED VS OTHER TYPES --}}
    <section class="section-spacing bg-white border-y border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-extrabold text-slate-900 mb-6 text-center">Shared Hosting vs Other Types of Web Hosting</h2>
            <p class="text-center text-slate-600 max-w-3xl mx-auto mb-12">Not every website needs the same level of hosting resources. Shared hosting, WordPress hosting, VPS hosting, and dedicated servers are designed for different workloads, budgets, and levels of technical control.</p>
            
            <div class="overflow-x-auto mb-16 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm max-w-4xl mx-auto">
                <table class="table-custom min-w-[700px]">
                    <thead>
                        <tr>
                            <th>Hosting Type</th>
                            <th>Best For</th>
                            <th>Resources</th>
                            <th>Management</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-bold text-sky-600">Shared Hosting</td>
                            <td>Personal sites, blogs, small businesses, portfolios</td>
                            <td>Shared server resources</td>
                            <td>Easy</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-700">WordPress Hosting</td>
                            <td>WordPress websites</td>
                            <td>Optimized for WordPress</td>
                            <td>Easy</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-700">VPS Hosting</td>
                            <td>Growing websites, applications, higher-traffic projects</td>
                            <td>Dedicated virtual resources</td>
                            <td>Moderate to advanced</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-700">Dedicated Server</td>
                            <td>Large websites and demanding applications</td>
                            <td>Entire physical server</td>
                            <td>Advanced</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6 bg-slate-50 rounded-xl border border-slate-100">
                    <h4 class="font-bold text-slate-900 mb-3">Shared Hosting vs VPS Hosting</h4>
                    <p class="text-sm text-slate-600 mb-3">Shared hosting places multiple websites on the same server, while VPS hosting gives your website a dedicated portion of virtualized server resources.</p>
                    <p class="text-sm text-slate-600">Choose shared hosting when you want an affordable, easy-to-manage environment for a personal website, blog, portfolio, or small business site.</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-xl border border-slate-100">
                    <h4 class="font-bold text-slate-900 mb-3">Shared Hosting vs Dedicated Server</h4>
                    <p class="text-sm text-slate-600 mb-3">With shared hosting, server resources are shared among multiple hosting accounts. A dedicated server gives you an entire physical server for your website or applications.</p>
                    <p class="text-sm text-slate-600">Shared hosting is usually the better starting point when keeping costs and technical management low matters.</p>
                </div>
                <div class="p-6 bg-slate-50 rounded-xl border border-slate-100">
                    <h4 class="font-bold text-slate-900 mb-3">Shared Hosting vs WordPress Hosting</h4>
                    <p class="text-sm text-slate-600 mb-3">Shared hosting is a general-purpose hosting environment that can support different website platforms and applications. WordPress hosting is specifically configured around WordPress websites.</p>
                    <p class="text-sm text-slate-600">Choose shared hosting for flexibility and affordability. Choose WordPress hosting for a WordPress-focused environment.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 13. WHEN TO UPGRADE --}}
    <section class="section-spacing bg-sky-50 -mt-8 rounded-t-[3rem] relative z-10 overflow-hidden border-b border-sky-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-16">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">When Is It Time to Upgrade Your Shared Hosting?</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed">Shared hosting is a practical choice for many websites, but your hosting needs can change as your website grows. More visitors, heavier applications, larger databases, and greater control can eventually make VPS or dedicated hosting a better fit.</p>
                    
                    <ul class="space-y-4">
                        @foreach([
                            'Website Traffic Continues to Grow',
                            'Resource Requirements Increase',
                            'Applications Need More Processing Power',
                            'You Need Greater Server Control',
                            'Your Website Requires Custom Configurations'
                        ] as $item)
                        <li class="flex items-center gap-4 bg-white px-6 py-4 rounded-xl shadow-sm border border-slate-100 hover:border-sky-300 transition-colors">
                            <div class="w-8 h-8 rounded-full bg-sky-50 flex items-center justify-center text-sky-500"><i class="fas fa-arrow-up"></i></div>
                            <span class="text-slate-800 font-bold text-sm">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="flex justify-center p-8 bg-sky-100 rounded-full bg-opacity-40 border-8 border-white/50 shadow-inner">
                    <img src="{{ asset('images/vectors/vps-hosting.svg') }}?v={{ time() }}" alt="Upgrade Hosting" class="w-full max-w-lg drop-shadow-xl animate-float">
                </div>
            </div>

            <div class="organic-panel p-8 md:p-12 flex flex-col md:flex-row justify-between items-center bg-white border-sky-100 shadow-md">
                <div class="mb-6 md:mb-0 md:mr-6 text-center md:text-left">
                    <h3 class="text-2xl font-bold mb-2 text-slate-900">A Simple Upgrade Path</h3>
                    <p class="text-slate-600 text-sm max-w-md">Start with shared hosting while your website has modest requirements. Move to VPS hosting when you need additional resources and control. Consider a dedicated server for maximum capacity.</p>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-3 bg-slate-50 px-6 md:px-8 py-4 rounded-full border border-slate-200">
                    <span class="font-bold text-slate-800 text-sm md:text-base">Shared</span>
                    <i class="fas fa-chevron-right text-sky-500"></i>
                    <span class="font-bold text-sky-600 text-sm md:text-base">VPS</span>
                    <i class="fas fa-chevron-right text-sky-500"></i>
                    <span class="font-bold text-slate-800 text-sm md:text-base">Dedicated</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 14. WHY CHOOSE CLOUDCAREHOST --}}
    <section class="section-spacing bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-extrabold text-center text-slate-900 mb-6">Why Choose CloudCareHost for Shared Hosting?</h2>
            <p class="text-center text-slate-600 max-w-3xl mx-auto mb-16">Finding the right shared hosting provider is about more than server space. You need an environment that is easy to use, performs well, provides essential security, and gives you access to help when something goes wrong. CloudCareHost brings these essentials together in one hosting platform.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['Hosting Designed for Growing Websites', 'CloudCareHost gives you a practical starting point, with the option to move to a more powerful hosting solution as your resource needs increase.'],
                    ['Performance-Focused Infrastructure', 'CloudCareHost uses fast storage, optimized server technology, caching support, and modern software to create a rapid environment.'],
                    ['Easy for Beginners', 'With an easy-to-use hosting control panel, you can handle everyday tasks without needing advanced technical knowledge.'],
                    ['Security Built Into the Environment', 'CloudCareHost includes essential hosting security measures such as SSL, threat protection, firewall capabilities, and backups.'],
                    ['Human Support When You Need It', 'CloudCareHost provides 24/7 support so you can reach a real support team for hosting-related questions and technical issues.'],
                    ['A Complete Hosting Ecosystem', 'You can start simple and upgrade securely when your website genuinely needs more power and flexibility.']
                ] as $item)
                <div class="group">
                    <h5 class="text-lg font-bold text-slate-900 mb-2 flex items-center gap-2"><i class="fas fa-check text-sky-500"></i> {{ $item[0] }}</h5>
                    <p class="text-sm text-slate-600 pl-6 border-l-2 border-transparent group-hover:border-sky-300 transition-colors">{{ $item[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- 15. MOVE YOUR WEBSITE --}}
    <section class="section-spacing bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="glass-box p-8 lg:p-12 mb-16 bg-gradient-to-tr from-emerald-50 to-white">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-6 text-center">Move Your Website to CloudCareHost with Confidence</h2>
                <p class="text-center font-medium text-slate-700 max-w-2xl mx-auto mb-10">Changing web hosts can feel complicated when your website already has files, databases, email accounts, and settings in place. CloudCareHost helps make the transition easier with free website migration assistance.</p>
                
                <h3 class="text-xl font-bold text-center mb-10">How Website Migration Works</h3>
                <div class="flex flex-col md:flex-row items-baseline justify-between gap-6 relative">
                    <div class="hidden md:block absolute top-[25%] left-10 right-10 h-1 bg-emerald-200 border-t border-dashed border-emerald-400 z-0"></div>
                    
                    @foreach([
                        ['fa-edit', 'Submit Request', 'Tell our team about your existing website and hosting setup.'],
                        ['fa-search', 'Website Review', 'We review the website, files, databases, and hosting requirements.'],
                        ['fa-exchange-alt', 'Migration', 'Your website files and required databases are securely transferred.'],
                        ['fa-check-circle', 'Testing', 'We check the migrated website to ensure essential functions work.'],
                        ['fa-rocket', 'Go Live', 'Once verified, point the domain and begin serving visitors.']
                    ] as $index => $item)
                    <div class="bg-white border text-center p-6 rounded-2xl shadow-sm z-10 w-full md:w-1/5 relative border-emerald-100 flex-1">
                        <div class="w-12 h-12 mx-auto bg-emerald-100 rounded-full flex justify-center items-center text-emerald-500 text-xl mb-4"><i class="fas {{ $item[0] }}"></i></div>
                        <h4 class="font-bold text-slate-900 text-sm mb-2">{{ $item[1] }}</h4>
                        <p class="text-[11px] text-slate-600">{{ $item[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-16 text-center max-w-3xl mx-auto mb-8">
                <h3 class="text-2xl font-bold text-slate-900 mb-4">What Can Be Migrated?</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach([
                    ['Existing Website Migration', 'Move an existing website from another hosting provider to CloudCareHost.'],
                    ['Database Migration', 'Transfer databases for WordPress, PHP websites, and ecommerce stores.'],
                    ['File Transfer', 'Move your website files, folders, images, scripts, and other required content.'],
                    ['Basic Configuration Support', 'Get assistance with essential hosting settings needed for setup.'],
                    ['Post-Migration Verification', 'The website is checked after migration to identify common issues.']
                ] as $item)
                <div class="bg-slate-50 p-4 rounded-xl text-center border border-slate-100">
                    <h5 class="font-bold text-slate-900 text-sm mb-2">{{ $item[0] }}</h5>
                    <p class="text-xs text-slate-600">{{ $item[1] }}</p>
                </div>
                @endforeach
            </div>

        </div>
    </section>

    {{-- 16. HOSTING SUPPORT WHEN YOU NEED IT --}}
    <section class="section-spacing bg-white border-t border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-center">
                <div class="lg:col-span-1">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Hosting Support When You Need It</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed">Good web hosting is not only about the server. When you have a question, face a hosting issue, or need help with a website move, having access to useful support can save time and frustration.</p>
                    <p class="text-slate-600 mb-8 leading-relaxed">CloudCareHost provides support resources and technical assistance to help you manage your hosting account with greater confidence.</p>
                </div>
                <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach([
                        ['24/7 Support', 'fa-clock', 'Get help around the clock when you need assistance with your hosting account, website setup, configuration, or common hosting-related issues.'],
                        ['Knowledge Base', 'fa-book', 'Find practical guides and answers for common hosting tasks, troubleshooting steps, website management, and other frequently asked questions.'],
                        ['Technical Assistance', 'fa-tools', 'When a hosting issue requires more than a quick guide, our support team can help investigate the problem and guide you toward a solution.'],
                        ['Migration Assistance', 'fa-exchange-alt', 'Moving from another hosting provider? Get assistance with the migration process, including website files, databases, and basic configuration.'],
                        ['Hosting Account Support', 'fa-user', 'Need help managing your hosting account or understanding a hosting feature? Our team can assist with account-related questions and everyday tasks.']
                    ] as $item)
                    <div class="bg-slate-50 p-6 rounded-xl border border-slate-100 flex gap-4">
                        <i class="fas {{ $item[1] }} text-sky-500 text-xl mt-1 shrink-0"></i>
                        <div>
                            <h4 class="font-bold text-slate-900 mb-2">{{ $item[0] }}</h4>
                            <p class="text-sm text-slate-600">{{ $item[2] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 17. DATACENTER --}}
    <section class="section-spacing bg-slate-900 text-white border-t border-slate-800">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-4xl font-extrabold mb-8">Global Data Centers</h2>
            <div class="max-w-3xl mx-auto">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-8 backdrop-blur-sm">
                    <i class="fas fa-globe-americas text-4xl text-sky-400 mb-4"></i>
                    <h3 class="text-2xl font-bold mb-4">Secure & Fast Infrastructure</h3>
                    <p class="text-slate-400 font-medium leading-relaxed mb-6">Our network of data centers ensures your shared hosting is delivered securely, with continuous performance monitoring and low latency connectivity to keep your website fast for visitors around the world.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 18. TESTIMONIALS --}}
    <section class="section-spacing bg-white border-y border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">What Our Customers Say</h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto mb-12">Real hosting experiences come from different kinds of websites, businesses, and projects.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left">
                <div class="organic-panel p-6 border-t-4 border-sky-500">
                    <div class="flex text-amber-400 mb-3 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-slate-600 italic font-medium mb-4 text-sm">&quot;Using CloudCareHost for around four months for my AI agent. The uptime has been good so far, and whenever I needed help, the support team responded quickly. Overall, the experience has been smooth.&quot;</p>
                    <div class="font-bold text-slate-900 text-sm">Yash Patil</div>
                    <div class="text-xs text-sky-600 font-bold">AI Developer | India</div>
                </div>
                
                <div class="organic-panel p-6 border-t-4 border-indigo-500">
                    <div class="flex text-amber-400 mb-3 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-slate-600 italic font-medium mb-4 text-sm">&quot;I moved my small online store because I wanted something easier to manage. The setup was straightforward, and having the hosting, email, and website management in one place has made things much simpler for me.&quot;</p>
                    <div class="font-bold text-slate-900 text-sm">Aisha Rahman</div>
                    <div class="text-xs text-indigo-600 font-bold">Online Store Owner | United Kingdom</div>
                </div>

                <div class="organic-panel p-6 border-t-4 border-emerald-500">
                    <div class="flex text-amber-400 mb-3 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                    <p class="text-slate-600 italic font-medium mb-4 text-sm">&quot;I use CloudCareHost for a few smaller client websites. What I like most is that I can manage the usual hosting tasks without spending a lot of time dealing with the server itself. Support has also been helpful when I’ve had questions.&quot;</p>
                    <div class="font-bold text-slate-900 text-sm">Kenji Nakamura</div>
                    <div class="text-xs text-emerald-600 font-bold">Freelance Web Developer | Japan</div>
                </div>

                <div class="organic-panel p-6 border-t-4 border-rose-500">
                    <div class="flex text-amber-400 mb-3 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-slate-600 italic font-medium mb-4 text-sm">&quot;I was looking for affordable hosting for my blog without going for a VPS. WordPress setup was easy, the control panel is familiar, and the website has been running well for my current traffic. It has been a good fit for what I need right now.&quot;</p>
                    <div class="font-bold text-slate-900 text-sm">Arjun Mehta</div>
                    <div class="text-xs text-rose-600 font-bold">WordPress Blogger | India</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 19. HOW TO CHOOSE THE RIGHT PLAN --}}
    <section class="section-spacing bg-sky-50 border-b border-sky-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 text-center">How to Choose the Right Shared Hosting Plan</h2>
            <p class="text-center text-slate-600 max-w-3xl mx-auto mb-16">The cheapest shared hosting plan is not always the right one. Your choice should match the number of websites you want to run, the storage you need, your expected traffic, and the features you will actually use. A little planning now can save you from upgrading sooner than expected.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                @foreach([
                    ['How many websites do you need to host?', 'Start by counting the websites you plan to run under the same hosting account. If you are launching a single business website or blog, a basic single-website plan may be sufficient. If you manage multiple websites, look for a plan that allows the number of domains or websites you need.'],
                    ['How much storage does your website need?', 'Consider your website files, images, videos, databases, emails, and future content. A simple company website may need relatively little storage, while an e-commerce store, photography website, or media-heavy site can use considerably more. Choose enough space for your current website without paying for capacity you are unlikely to use.'],
                    ['Do you need business email?', 'If you want professional email addresses using your own domain, check whether the hosting plan includes email accounts and how much mailbox storage is provided. For a business website, having an address such as hello@yourdomain.com can be more practical than relying on a personal email service.'],
                    ['Do you need higher performance resources?', 'Think about your website\'s expected traffic and workload. A small blog with modest traffic has different requirements from an ecommerce store receiving regular orders. If you expect more visitors, database activity, or resource-heavy plugins and applications, compare the CPU, RAM, storage, and other resource limits of each plan.'],
                    ['Will your website grow quickly?', 'Don\'t choose a plan based only on what you need today. If you are launching a new business, online store, popular blog, or content website, your traffic and storage requirements may increase over time. Check whether your provider makes it easy to upgrade to a larger shared hosting plan or move to VPS hosting when your website outgrows the current setup.'],
                    ['Do you need advanced backup and security features?', 'Look beyond the words "secure hosting" and check exactly what is included. Useful features can include SSL certificates, malware protection, firewall protection, DDoS protection, server monitoring, and regular backups. Also check backup frequency, retention, and whether you can restore your website when something goes wrong.']
                ] as $choose)
                <div class="glass-box bg-white p-6 md:p-8">
                    <h4 class="font-bold text-slate-900 mb-3 text-lg"><i class="fas fa-question-circle text-sky-500 mr-2"></i>{{ $choose[0] }}</h4>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $choose[1] }}</p>
                </div>
                @endforeach
            </div>

            <div class="bg-indigo-50 border border-indigo-100 p-6 rounded-2xl text-center max-w-4xl mx-auto shadow-sm">
                <p class="font-bold text-slate-800 text-sm"><i class="fas fa-lightbulb text-amber-500 mr-2 text-lg"></i> <span class="uppercase tracking-wider text-xs">Quick Tip:</span> Choose a plan based on your website's actual workload, not simply the lowest price or the largest storage number. The right shared hosting plan should give you enough resources for your current needs while leaving a sensible path for growth.</p>
            </div>
        </div>
    </section>

    {{-- 20. SUPPORT & CONTACT (SIMULATED) --}}
    <section class="section-spacing bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-extrabold text-slate-900 mb-8">Need Help Deciding?</h2>
            <div class="flex flex-col md:flex-row justify-center items-center gap-6">
                <div class="p-6 bg-slate-50 border border-slate-200 rounded-xl max-w-md w-full">
                    <i class="fas fa-headset text-3xl text-sky-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">24/7 Expert Support</h3>
                    <p class="text-slate-600 text-sm mb-4">Our support team is available around the clock to help with any questions you have.</p>
                    <a href="{{ route('contact') }}" class="sh-btn text-sm w-full font-bold justify-center border-transparent !py-2.5">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 21. FAQS --}}
    <section class="section-spacing bg-white">
        <div class="container max-w-screen-md mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">Frequently Asked Questions</h2>
            </div>
            
            <div class="space-y-4">
                @foreach([
                    ['Is shared hosting good for beginners?', 'Yes. Shared hosting is one of the easiest hosting options for beginners because the hosting provider manages the server infrastructure, while you manage your website through a hosting control panel.'],
                    ['Can I host a WordPress website on shared hosting?', 'Yes. WordPress works well on shared hosting, especially for blogs, portfolios, business websites, and smaller online stores. You can install WordPress, manage its files and database, and run your website from the hosting account.'],
                    ['Is shared hosting secure?', 'Shared hosting can be secure when the hosting provider uses appropriate security measures. Features such as SSL, malware protection, firewalls, DDoS protection, backups, and server monitoring can help protect your website. You should also keep WordPress, plugins, themes, and other applications updated.'],
                    ['How many websites can I host?', 'It depends on the shared hosting plan. Some plans support one website, while others allow multiple websites or domains. Check the specific plan\'s website and domain limits before purchasing.'],
                    ['Can I upgrade my hosting plan later?', 'Yes. Most hosting providers offer larger shared hosting plans or other hosting options as your requirements increase. With CloudCareHost, you can move to a more powerful hosting solution when your website needs additional resources.'],
                    ['What happens if my website outgrows shared hosting?', 'You can upgrade to VPS hosting or another higher-resource solution. This gives your website access to more resources and greater control than a typical shared hosting environment.'],
                    ['Does shared hosting include email hosting?', 'It can. Many shared hosting plans include domain-based email accounts, but the number of mailboxes and available storage depends on the plan. Check the plan details to see exactly what is included.'],
                    ['Do I need technical knowledge to use shared hosting?', 'No. You do not need advanced server administration skills for most shared hosting tasks. A control panel lets you handle common activities such as managing files, domains, databases, email accounts, SSL, and applications.'],
                    ['Can CloudCareHost migrate my existing website?', 'Yes. CloudCareHost provides website migration assistance for customers moving an existing website to its hosting environment. Depending on the website, migration can include files, databases, and basic configuration.'],
                    ['What is the difference between shared hosting and VPS hosting?', 'Shared hosting places multiple websites on the same server and is generally easier and more affordable to manage. VPS hosting provides dedicated virtual resources and greater server control, making it better suited to websites with higher resource requirements or custom configurations.']
                ] as $index => $faq)
                <div class="organic-panel !p-0 overflow-hidden border-slate-200">
                    <button class="sh-faq-toggle w-full px-6 py-5 flex items-center justify-between text-left font-bold text-slate-900 hover:bg-slate-50 transition-colors">
                        <span class="pr-8">{{ $faq[0] }}</span>
                        <i class="fas fa-plus text-sky-500 transition-transform duration-300"></i>
                    </button>
                    <div class="sh-faq-content hidden px-6 pb-5 text-slate-600 font-medium leading-relaxed">
                        {{ $faq[1] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Billing Buttons Toggle (simulated)
        const billingBtns = document.querySelectorAll('.billing-btn');
        billingBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                billingBtns.forEach(b => {
                    b.classList.remove('bg-sky-500', 'text-white');
                    b.classList.add('bg-transparent', 'text-slate-600');
                });
                btn.classList.remove('bg-transparent', 'text-slate-600');
                btn.classList.add('bg-sky-500', 'text-white');
                // You can add logic here to update prices based on data-period if needed
            });
        });

        // FAQ Toggle Logic
        document.querySelectorAll('.sh-faq-toggle').forEach(toggle => {
            toggle.addEventListener('click', function () {
                const content = this.nextElementSibling;
                const icon = this.querySelector('i');
                
                document.querySelectorAll('.sh-faq-content').forEach(c => {
                    if(c !== content && !c.classList.contains('hidden')) {
                        c.classList.add('hidden');
                        const otherIcon = c.previousElementSibling.querySelector('i');
                        if (otherIcon) {
                            otherIcon.classList.remove('fa-minus', 'rotate-180');
                            otherIcon.classList.add('fa-plus');
                        }
                    }
                });

                if(content.classList.contains('hidden')) {
                    content.classList.remove('hidden');
                    icon.classList.remove('fa-plus');
                    icon.classList.add('fa-minus', 'rotate-180');
                } else {
                    content.classList.add('hidden');
                    icon.classList.remove('fa-minus', 'rotate-180');
                    icon.classList.add('fa-plus');
                }
            });
        });

        const planTrack = document.querySelector('[data-shared-plans-track]');
        const planControls = document.querySelector('[data-shared-plans-controls]');
        const planStatus = document.querySelector('[data-shared-plans-status]');
        const previousPlanButton = document.querySelector('[data-shared-plans-previous]');
        const nextPlanButton = document.querySelector('[data-shared-plans-next]');
        const desktopPlans = window.matchMedia('(min-width: 1024px)');

        if (planTrack && planControls && planStatus && previousPlanButton && nextPlanButton) {
            const atEnd = () => planTrack.scrollLeft + planTrack.clientWidth >= planTrack.scrollWidth - 2;

            const updatePlanControls = () => {
                const cards = Array.from(planTrack.querySelectorAll(':scope > .plan-card'));
                const hasExtraPlans = desktopPlans.matches && cards.length > 4;
                planTrack.classList.toggle('has-extra-plans', hasExtraPlans);

                const canScroll = hasExtraPlans && planTrack.scrollWidth > planTrack.clientWidth + 2;
                planControls.hidden = !canScroll;
                previousPlanButton.disabled = !canScroll || planTrack.scrollLeft <= 2;
                nextPlanButton.disabled = !canScroll || atEnd();

                if (canScroll && cards.length) {
                    const styles = window.getComputedStyle(planTrack);
                    const gap = parseFloat(styles.columnGap || styles.gap) || 0;
                    const step = cards[0].getBoundingClientRect().width + gap;
                    const firstVisible = Math.min(cards.length, Math.max(1, Math.round(planTrack.scrollLeft / step) + 1));
                    const lastVisible = Math.min(cards.length, firstVisible + 3);
                    planStatus.textContent = `Showing ${firstVisible}\u2013${lastVisible} of ${cards.length}`;
                } else {
                    planStatus.textContent = '';
                }
            };

            const scrollOnePlan = direction => {
                const firstCard = planTrack.querySelector('.plan-card');
                if (!firstCard) return;

                const styles = window.getComputedStyle(planTrack);
                const gap = parseFloat(styles.columnGap || styles.gap) || 0;
                planTrack.scrollBy({
                    left: direction * (firstCard.getBoundingClientRect().width + gap),
                    behavior: 'smooth'
                });
            };

            previousPlanButton.addEventListener('click', () => scrollOnePlan(-1));
            nextPlanButton.addEventListener('click', () => scrollOnePlan(1));
            planTrack.addEventListener('scroll', updatePlanControls, { passive: true });

            const planObserver = new MutationObserver(updatePlanControls);
            planObserver.observe(planTrack, { childList: true });

            if (typeof desktopPlans.addEventListener === 'function') {
                desktopPlans.addEventListener('change', updatePlanControls);
            } else {
                desktopPlans.addListener(updatePlanControls);
            }

            window.addEventListener('resize', updatePlanControls, { passive: true });
            window.addEventListener('load', updatePlanControls, { once: true });
            requestAnimationFrame(updatePlanControls);
        }
    });
</script>
@include('hosting.partials.collection-plans')
</x-hosting-layout>
