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

<x-hosting-layout title="Fast, Secure & Affordable Shared Hosting" description="Step into the online world with hosting optimized for performance and user-friendliness.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Shared Hosting from $1.13/mo | No Hidden Costs')
@section('meta_description', 'Cheap shared hosting without the surprises. Start at $1.13/mo with free SSL, daily backups, fast performance & reliable support for your website.')
@section('meta_keywords', 'shared hosting, cpanel hosting, best shared hosting, affordable shared hosting, fast shared hosting')
@section('meta_author', 'CloudCareHost')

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

/* Accent buttons — solid #0EA5E9 */
.sh-btn {
    display: inline-flex; align-items: center; justify-content: center;
    background: #0EA5E9 !important;
    color: #ffffff !important; font-weight: 800; padding: 1.2rem 3rem; border-radius: 99px;
    box-shadow: 0 8px 18px -4px rgba(14, 165, 233, 0.35) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid #0EA5E9 !important;
}
.sh-btn:hover { 
    transform: translateY(-3px) scale(1.02);
    background: #0284c7 !important;
    border-color: #0284c7 !important;
    box-shadow: 0 12px 24px -4px rgba(14, 165, 233, 0.45) !important;
}

/* Soft Neumorphic Panels */
.organic-panel {
    background: #ffffff !important;
    border-radius: 24px !important;
    border: 1px solid #0EA5E9 !important;
    box-shadow: 0 15px 35px -5px rgba(226, 232, 240, 0.5), 0 5px 15px rgba(0,0,0,0.02) !important;
    transition: all 0.4s ease;
    position: relative; z-index: 10;
}
.organic-panel:hover {
    border-color: #0EA5E9 !important;
    transform: translateY(-5px);
    box-shadow: 0 25px 45px -5px rgba(14,165,233,0.15) !important;
}

/* Wide Glass Bento Boxes */
.glass-box {
    background: #ffffff !important;
    backdrop-filter: blur(20px);
    border: 1px solid #0EA5E9 !important;
    border-radius: 32px !important;
    position: relative; z-index: 10;
}

/* Standardizing the Colors for Light Background */
.sh-page .bg-sky-100, .sh-page .bg-emerald-100, .sh-page .bg-emerald-50, .sh-page .bg-indigo-100, .sh-page .bg-indigo-50, .sh-page .bg-rose-100, .sh-page .bg-rose-50, .sh-page .bg-amber-100, .sh-page .bg-amber-50 {
    background: #f8fafc !important;
}

/* White content canvas; section boundaries are defined by spacing. */
.sh-page .bg-white,
.sh-page .sh-support-card {
    background: #ffffff !important;
}

.sh-page > section:not(.sh-hero-bg) {
    background: #ffffff !important;
    border: 0 !important;
    box-shadow: none !important;
}

/* Tighten the transition from contact details to customer reviews. */
.sh-page > section:has(+ .cch-reviews) {
    padding-bottom: 1rem;
}

.sh-page > .cch-reviews {
    padding-top: 1rem;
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

    .shared-plans-track > .plan-card.is-featured,
    .shared-plans-track > .plan-card.is-featured:hover {
        transform: scale(1.05) !important;
        z-index: 20;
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
.table-custom { width: 100%; border-collapse: separate; border-spacing: 0; }
.table-custom th { background: #f8fafc !important; color: #334155 !important; border-bottom: 1px solid #e2e8f0; padding: 1rem 1.5rem; text-align: left; font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.table-custom td { background: #ffffff !important; border-bottom: 1px solid #f1f5f9 !important; padding: 1.25rem 1.5rem; font-size: .9375rem; line-height: 1.6; color: #475569; vertical-align: middle; }
.table-custom tbody tr:last-child td { border-bottom: 0 !important; }
.table-custom tbody tr:hover td { background: #f8fafc !important; }
.table-custom tbody tr.is-current td { background: #f0f9ff !important; }

/* Global Section Spacing */
.pt-6 pb-10 md:pt-8 md:pb-16 { padding: 6rem 0; position: relative; z-index: 10; border: none !important; }

</style>

<div class="sh-page bg-white">
    {{-- 1. HERO SECTION --}}
    <section class="bg-hero-gradient section-hero sh-hero-bg pt-8 md:pt-12 pb-10 md:pb-14">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="hosting-hero-copy lg:col-span-7 text-left">
                    <h1 class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span> Shared Web Hosting</h1> <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 tracking-tight text-gray-900 leading-tight">Fast, Secure & Affordable Shared Hosting</h2>
                    <p class="text-lg md:text-xl text-slate-700 mb-10 leading-relaxed font-medium max-w-2xl mx-0">
                        Launch your website with reliable shared web hosting built for speed, security, and simplicity. Get cPanel, free SSL, fast SSD-powered performance, daily backups, and 24/7 expert support, all at a price that fits your budget.
                    </p>
                    @if($startingPrice !== null)
<div class="mb-8">
    <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
    <div class="text-4xl font-extrabold text-gray-900 font-poppins">
        <div class="hosting-hero-price flex items-center justify-start flex-wrap gap-3">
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

<div class="hosting-hero-actions flex flex-col sm:flex-row items-center justify-center gap-5">
                        <a href="#plansData" class="sh-btn text-lg border-none hover:text-white visited:text-white text-white">Get Started Today</a>
                    </div>
                </div>
                <div class="lg:col-span-5 relative">
                    <x-site-image media-key="shared-hosting.hero.primary" id="hero" class="w-full drop-shadow-2xl animate-float" loading="eager" />
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TRUST STRIP --}}
    <section class="hosting-trust-strip">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="hosting-trust-box">
                <div class="hosting-trust-grid">
                    <div class="hosting-trust-item"><i class="fas fa-server"></i><span>99.9% Uptime</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-lock"></i><span>Secure Infrastructure</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-headset"></i><span>24/7 Support</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. EVERYTHING YOU NEED TO HOST YOUR WEBSITE --}}
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white ">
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
    <section id="plansData" class="pt-2 pb-16 md:pt-4 md:pb-24 bg-white">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-6">Choose the Shared Hosting Plan That Fits Your Website</h2>
                <p class="text-lg text-slate-600">Pick a plan based on your website&apos;s traffic, storage needs, and expected growth.</p>
            </div>
            
            <div id="plans" class="flex justify-center mb-12">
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
                        <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span class="plan-price-suffix">/mo</span>
                    </div>
                    <div class="discount-badge hidden">Save <span class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%</div>
                    <p class="plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
                    <div class="original-price" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
                    <ul class="text-left space-y-4 mb-8 flex-1">
                        @php
                             $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                        @endphp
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
        {{-- 5. WHAT IS SHARED HOSTING --}}
    <section class="py-16 md:py-24 bg-white relative overflow-hidden">
        <!-- Abstract background elements -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-sky-50 rounded-full blur-3xl opacity-60 -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-indigo-50 rounded-full blur-3xl opacity-60 translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>

        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <!-- Header section redesigned -->
            <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-16 mb-24 max-w-6xl mx-auto">
                <!-- Left: Heading -->
                <div class="lg:w-5/12 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-50 border border-sky-100 text-sm font-bold text-sky-600 mb-6 shadow-sm">
                        <i class="fas fa-server"></i> The Basics
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-extrabold text-slate-900 leading-[1.15]">What Is<br class="hidden lg:block"/> Shared Hosting?</h2>
                </div>
                
                <!-- Right: Text with styled elements -->
                <div class="lg:w-7/12 relative">
                    <div class="absolute -left-8 top-2 bottom-2 w-1.5 bg-gradient-to-b from-sky-400 to-indigo-500 rounded-full hidden lg:block"></div>
                    <p class="text-lg text-slate-700 leading-relaxed mb-6 font-medium text-center lg:text-left">
                        <strong class="text-slate-900 text-xl block mb-2">The concept is simple:</strong> 
                        Shared hosting is a type of web hosting where multiple websites use the resources of the same physical server. Instead of paying for an entire server, you share the server infrastructure with other websites.
                    </p>
                    <div class="bg-white border-2 border-slate-100 p-6 rounded-2xl shadow-[0_8px_30px_rgba(15,23,42,0.04)] relative">
                        <div class="absolute -top-3 -right-3 text-sky-200 text-4xl opacity-50"><i class="fas fa-quote-right"></i></div>
                        <p class="text-base text-slate-600 leading-relaxed relative z-10 text-center lg:text-left">
                            This makes shared hosting a practical and affordable choice for <span class="text-sky-600 font-semibold">personal websites, blogs, startups, and small businesses</span>. With CloudCareHost, the technical side is handled for you, so you can focus on building your website.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- How it works: Premium Step-by-Step Box -->
            <div class="bg-slate-900 rounded-[2rem] p-8 lg:p-12 mb-24 relative overflow-hidden shadow-2xl border border-slate-800">
                <!-- Decorative Glows -->
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-sky-500/10 blur-[100px] rounded-full pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-indigo-500/10 blur-[80px] rounded-full pointer-events-none"></div>
                
                <div class="relative z-10 text-center mb-12">
                    <h3 class="text-2xl lg:text-3xl font-bold text-white mb-4">How Does Shared Hosting Work?</h3>
                    <p class="text-white text-sm lg:text-base max-w-2xl mx-auto">Think of shared hosting like an apartment building. The building provides the main infrastructure, while each resident has their own private space and locked door.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative z-10">
                    <!-- Connecting Line for Desktop -->
                    <div class="hidden md:block absolute top-[40%] left-[10%] right-[10%] h-[2px] bg-gradient-to-r from-transparent via-slate-700 to-transparent z-0"></div>
                    
                    @foreach([
                        ['fa-hdd', '1. The Server', 'A powerful physical server provides the computing power and network connection.'],
                        ['fa-cubes', '2. Shared Resources', 'Resources are distributed safely among multiple isolated hosting accounts.'],
                        ['fa-globe', '3. Multiple Websites', 'Websites operate smoothly side-by-side without seeing each other\'s files.'],
                        ['fa-user-shield', '4. Individual Control', 'You get your own control panel to manage just your website securely.']
                    ] as $index => $item)
                    <div class="bg-slate-800/80 backdrop-blur-md border border-slate-700 text-center p-6 rounded-2xl z-10 hover:-translate-y-2 hover:border-sky-500/50 hover:shadow-[0_10px_30px_rgba(14,165,233,0.15)] transition-all duration-300 group">
                        <div class="w-16 h-16 mx-auto bg-slate-900 border border-slate-700 rounded-full flex justify-center items-center text-slate-300 text-2xl mb-4 group-hover:text-sky-400 group-hover:border-sky-500/30 transition-colors shadow-inner relative z-10">
                            <i class="fas {{ $item[0] }}"></i>
                        </div>
                        <h4 class="font-bold text-white mb-2">{{ $item[1] }}</h4>
                        <p class="text-xs text-white leading-relaxed">{{ $item[2] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Why Is Shared Hosting Affordable & Is it Right For You -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 max-w-7xl mx-auto">
                <!-- Left: Affordable -->
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Why Is Shared Hosting Affordable?</h2>
                    <p class="text-slate-600 mb-8">By sharing infrastructure, we keep costs low while maintaining premium performance.</p>
                    <div class="space-y-6">
                        @foreach([
                            ['Infrastructure costs are shared', 'The cost of server hardware, networking, data center facilities, and other infrastructure is spread across multiple hosting accounts.'],
                            ['Server management is handled by us', 'CloudCareHost takes care of essential server maintenance, allowing you to manage your website without becoming an administrator.'],
                            ['No dedicated hardware is required', 'You get the hosting resources needed for your website without the massive expense of renting a complete physical server.'],
                            ['No advanced administration needed', 'You can manage common website tasks through our intuitive control panel instead of dealing with complex server commands.']
                        ] as $item)
                        <div class="bg-slate-50 border border-slate-200 p-6 rounded-2xl hover:border-sky-300 hover:shadow-md transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-10 h-10 bg-white rounded-lg border border-slate-200 shadow-sm flex items-center justify-center flex-shrink-0 group-hover:bg-sky-50 group-hover:border-sky-200 transition-colors">
                                <i class="fas fa-check text-sky-500"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-1">{{ $item[0] }}</h4>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $item[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Right for You -->
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Is Shared Hosting Right for You?</h2>
                    <p class="text-slate-600 mb-8">A good starting point when you need dependable website hosting without the cost or technical work of a VPS.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach([
                            ['Personal Websites', 'fa-user', 'Create a website for your portfolio, personal projects, or hobbies.'],
                            ['Blogs', 'fa-pen', 'Publish articles and content with hosting that is simple to manage.'],
                            ['Small Business', 'fa-store', 'Professional online presence with hosting for company websites.'],
                            ['Freelancers', 'fa-code', 'Host portfolio websites and client projects straightforwardly.'],
                            ['Startups', 'fa-rocket', 'Get your new business online without committing to high costs.'],
                            ['WordPress', 'fab fa-wordpress', 'Run WordPress websites with tools needed for installation.']
                        ] as $item)
                        <div class="flex flex-col items-start gap-3 bg-white p-6 rounded-2xl border border-slate-200 hover:border-sky-300 hover:shadow-md transition-all duration-300">
                            <div class="w-10 h-10 rounded-xl bg-sky-50 flex justify-center items-center text-sky-600 shadow-sm shrink-0">
                                <i class="fas {{ $item[1] }}"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 mb-1 text-sm">{{ $item[0] }}</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $item[2] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- 7. POWERFUL FEATURES & PERFORMANCE & SECURITY & MANAGEMENT --}}
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white ">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            {{-- Powerful Features --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-32">
                <div class="order-2 lg:order-1 flex justify-center p-8 bg-white rounded-[3rem] border border-sky-100 shadow-sm relative overflow-hidden">
                    <div class="absolute inset-0 bg-[radial-gradient(#bae6fd_1px,transparent_1px)] [background-size:20px_20px] opacity-30"></div>
                    <x-site-image media-key="shared-hosting.features.performance" id="features" class="w-full max-w-md relative z-10 drop-shadow-xl animate-float" />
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
                            <div class="w-8 h-8 rounded-full bg-white0 text-white flex justify-center items-center font-bold shrink-0">{{ $index + 1 }}</div>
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
                        <div class="flex gap-4 p-4 organic-panel border-none shadow-none hover:bg-white transition-colors">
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
                    <x-site-image media-key="shared-hosting.features.security" class="w-full max-w-md drop-shadow-2xl" />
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
                        <div class="bg-white border border-gray-200 shadow-sm p-5 rounded-xl">
                            <h5 class="font-bold text-slate-900 mb-2">{{ $item[0] }}</h5>
                            <p class="text-xs text-slate-600">{{ $item[1] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="glass-box bg-white border-sky-100 p-8 lg:p-12 rounded-[2rem]">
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
                        <a href="#plansData" class="sh-btn text-sm w-full font-bold py-3 hover:text-white border-transparent">Start Your Website With CloudCareHost</a>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    {{-- 12. SHARED VS OTHER TYPES --}}
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white ">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-5 text-center leading-tight">Shared Hosting vs Other Types of Web Hosting</h2>
            <p class="text-center text-slate-600 text-base md:text-lg leading-relaxed max-w-3xl mx-auto mb-12 md:mb-14">Not every website needs the same level of hosting resources. Shared hosting, WordPress hosting, VPS hosting, and dedicated servers are designed for different workloads, budgets, and levels of technical control.</p>
            
            <div class="overflow-x-auto mb-14 md:mb-20 bg-white rounded-2xl border border-slate-200 shadow-[0_8px_30px_rgba(15,23,42,0.06)] max-w-5xl mx-auto">
                <table class="table-custom min-w-[760px]">
                    <colgroup>
                        <col class="w-[22%]">
                        <col class="w-[36%]">
                        <col class="w-[24%]">
                        <col class="w-[18%]">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>Hosting Type</th>
                            <th>Best For</th>
                            <th>Resources</th>
                            <th>Management</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="is-current">
                            <td class="font-bold !text-sky-600">Shared Hosting</td>
                            <td>Personal sites, blogs, small businesses, portfolios</td>
                            <td>Shared server resources</td>
                            <td>Easy</td>
                        </tr>
                        <tr>
                            <td class="font-bold !text-slate-900">WordPress Hosting</td>
                            <td>WordPress websites</td>
                            <td>Optimized for WordPress</td>
                            <td>Easy</td>
                        </tr>
                        <tr>
                            <td class="font-bold !text-slate-900">VPS Hosting</td>
                            <td>Growing websites, applications, higher-traffic projects</td>
                            <td>Dedicated virtual resources</td>
                            <td>Moderate to advanced</td>
                        </tr>
                        <tr>
                            <td class="font-bold !text-slate-900">Dedicated Server</td>
                            <td>Large websites and demanding applications</td>
                            <td>Entire physical server</td>
                            <td>Advanced</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                <div class="h-full p-7 lg:p-8 bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-sky-200 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 ring-1 ring-sky-100 flex items-center justify-center text-lg mb-5"><i class="fas fa-server" aria-hidden="true"></i></div>
                    <h4 class="text-lg font-bold text-slate-900 mb-4 leading-snug">Shared Hosting vs VPS Hosting</h4>
                    <p class="text-[15px] text-slate-600 leading-relaxed mb-4">Shared hosting places multiple websites on the same server, while VPS hosting gives your website a dedicated portion of virtualized server resources.</p>
                    <p class="text-[15px] text-slate-600 leading-relaxed pt-4 border-t border-slate-100">Choose shared hosting when you want an affordable, easy-to-manage environment for a personal website, blog, portfolio, or small business site.</p>
                </div>
                <div class="h-full p-7 lg:p-8 bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-sky-200 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 ring-1 ring-sky-100 flex items-center justify-center text-lg mb-5"><i class="fas fa-hdd" aria-hidden="true"></i></div>
                    <h4 class="text-lg font-bold text-slate-900 mb-4 leading-snug">Shared Hosting vs Dedicated Server</h4>
                    <p class="text-[15px] text-slate-600 leading-relaxed mb-4">With shared hosting, server resources are shared among multiple hosting accounts. A dedicated server gives you an entire physical server for your website or applications.</p>
                    <p class="text-[15px] text-slate-600 leading-relaxed pt-4 border-t border-slate-100">Shared hosting is usually the better starting point when keeping costs and technical management low matters.</p>
                </div>
                <div class="h-full p-7 lg:p-8 bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-sky-200 transition-all duration-300">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 ring-1 ring-sky-100 flex items-center justify-center text-lg mb-5"><i class="fab fa-wordpress" aria-hidden="true"></i></div>
                    <h4 class="text-lg font-bold text-slate-900 mb-4 leading-snug">Shared Hosting vs WordPress Hosting</h4>
                    <p class="text-[15px] text-slate-600 leading-relaxed mb-4">Shared hosting is a general-purpose hosting environment that can support different website platforms and applications. WordPress hosting is specifically configured around WordPress websites.</p>
                    <p class="text-[15px] text-slate-600 leading-relaxed pt-4 border-t border-slate-100">Choose shared hosting for flexibility and affordability. Choose WordPress hosting for a WordPress-focused environment.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 13. WHEN TO UPGRADE --}}
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white -mt-8 rounded-t-[3rem] relative z-10 overflow-hidden ">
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
                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-sky-500"><i class="fas fa-arrow-up"></i></div>
                            <span class="text-slate-800 font-bold text-sm">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="flex justify-center p-8 bg-sky-100 rounded-full bg-opacity-40 border-8 border-white/50 shadow-inner">
                    <x-site-image media-key="shared-hosting.upgrade.primary" id="upgrade" class="w-full max-w-lg drop-shadow-xl animate-float" />
                </div>
            </div>

            <div class="organic-panel p-8 md:p-12 flex flex-col md:flex-row justify-between items-center bg-white border-sky-100 shadow-md">
                <div class="mb-6 md:mb-0 md:mr-6 text-center md:text-left">
                    <h3 class="text-2xl font-bold mb-2 text-slate-900">A Simple Upgrade Path</h3>
                    <p class="text-slate-600 text-sm max-w-md">Start with shared hosting while your website has modest requirements. Move to VPS hosting when you need additional resources and control. Consider a dedicated server for maximum capacity.</p>
                </div>
                <div class="flex flex-wrap justify-center items-center gap-3 bg-white px-6 md:px-8 py-4 rounded-full border border-slate-200">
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
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white ">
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
@include('partials.free-website-migration')

    {{-- 16. HOSTING SUPPORT WHEN YOU NEED IT --}}
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white ">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-center">
                <div class="lg:col-span-1">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Hosting Support When You Need It</h2>
                    <p class="text-slate-600 mb-8 leading-relaxed">Good web hosting is not only about the server. When you have a question, face a hosting issue, or need help with a website move, having access to useful support can save time and frustration.</p>
                    <p class="text-slate-600 mb-8 leading-relaxed">CloudCareHost provides support resources and technical assistance to help you manage your hosting account with greater confidence.</p>
                </div>
                <div class="lg:col-span-2 relative">
                    <div class="relative grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach([
                            ['24/7 Support', 'fa-clock', 'Get help around the clock when you need assistance with your hosting account, website setup, configuration, or common hosting-related issues.', 'sky'],
                            ['Knowledge Base', 'fa-book', 'Find practical guides and answers for common hosting tasks, troubleshooting steps, website management, and other frequently asked questions.', 'indigo'],
                            ['Technical Assistance', 'fa-tools', 'When a hosting issue requires more than a quick guide, our support team can help investigate the problem and guide you toward a solution.', 'amber'],
                            ['Migration Assistance', 'fa-exchange-alt', 'Moving from another hosting provider? Get assistance with the migration process, including website files, databases, and basic configuration.', 'emerald'],
                            ['Hosting Account Support', 'fa-user', 'Need help managing your hosting account or understanding a hosting feature? Our team can assist with account-related questions and everyday tasks.', 'violet']
                        ] as $index => $item)
                        @php
                            $tones = [
                                'sky' => 'bg-sky-500/10 text-sky-600 ring-sky-500/20',
                                'indigo' => 'bg-indigo-500/10 text-indigo-600 ring-indigo-500/20',
                                'amber' => 'bg-amber-500/10 text-amber-600 ring-amber-500/20',
                                'emerald' => 'bg-emerald-500/10 text-emerald-600 ring-emerald-500/20',
                                'violet' => 'bg-violet-500/10 text-violet-600 ring-violet-500/20',
                            ];
                            $featured = $index === 0;
                        @endphp
                        <div class="sh-support-card group relative overflow-hidden rounded-3xl border border-white/70 backdrop-blur-xl ring-1 ring-slate-900/5 shadow-[0_8px_32px_rgba(15,23,42,0.06)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(14,165,233,0.14)] {{ $featured ? 'sm:col-span-2 p-7 md:p-8' : 'p-6' }}">
                            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
                            @if ($featured)
                                <i aria-hidden="true" class="fas fa-headset pointer-events-none absolute -right-4 -top-4 text-[9rem] text-sky-500/10 transition-transform duration-500 group-hover:scale-105"></i>
                            @endif
                            <div class="relative {{ $featured ? 'flex flex-col sm:flex-row sm:items-center gap-5' : '' }}">
                                @if ($featured)
                                    <div class="w-14 h-14 shrink-0 rounded-2xl bg-sky-500 text-white flex items-center justify-center text-xl shadow-lg shadow-sky-500/30">
                                        <i class="fas {{ $item[1] }}"></i>
                                    </div>
                                @else
                                    <div class="w-12 h-12 rounded-2xl ring-1 flex items-center justify-center text-lg mb-4 {{ $tones[$item[3]] }}">
                                        <i class="fas {{ $item[1] }}"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-bold text-slate-900 {{ $featured ? '!text-xl md:!text-2xl font-extrabold mb-2' : 'mb-2' }}">{{ $item[0] }}</h4>
                                    <p class="text-slate-600 leading-relaxed {{ $featured ? 'text-[15px] max-w-xl' : 'text-sm' }}">{{ $item[2] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

@include('partials.global-datacenters-contact')

    {{-- 18. TESTIMONIALS --}}
    @include('partials.customer-testimonials')


    {{-- 19. HOW TO CHOOSE THE RIGHT PLAN --}}
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white ">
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

            <div class="bg-white border border-gray-200 p-6 rounded-2xl text-center max-w-4xl mx-auto shadow-sm">
                <p class="font-bold text-slate-800 text-sm"><i class="fas fa-lightbulb text-amber-500 mr-2 text-lg"></i> <span class="uppercase tracking-wider text-xs">Quick Tip:</span> Choose a plan based on your website's actual workload, not simply the lowest price or the largest storage number. The right shared hosting plan should give you enough resources for your current needs while leaving a sensible path for growth.</p>
            </div>
        </div>
    </section>


    {{-- 21. FAQS --}}
    <section class="pt-6 pb-10 md:pt-8 md:pb-16 bg-white">
        <div class="max-w-3xl mx-auto px-4">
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
                    <button class="sh-faq-toggle w-full px-6 py-5 flex items-center justify-between text-left font-bold text-slate-900 hover:bg-white transition-colors">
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
                    b.classList.remove('bg-[#0EA5E9]', 'bg-white0', 'bg-primary-hover', 'text-white');
                    b.classList.add('bg-transparent', 'text-slate-600', 'text-gray-600');
                });
                btn.classList.remove('bg-transparent', 'text-slate-600', 'text-gray-600');
                btn.classList.add('bg-primary-hover', 'text-white');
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
