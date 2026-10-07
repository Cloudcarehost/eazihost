<x-hosting-layout title="Managed WordPress Hosting That Just Works"
    description="Fast, secure WordPress hosting with the technical work handled for you. CloudCareHost keeps your website optimized, protected, updated, and ready for your visitors.">
<!-- cch-page-presentation:v2 -->
    @section('title', 'Cheap Managed WordPress Hosting | Fast & Secure')
    @section('meta_description', 'Looking for cheap managed WordPress hosting? Get hassle-free management, fast speeds, free SSL & reliable support to keep your site running smoothly.')
    @section('meta_keywords', 'managed wordpress hosting, fast wordpress hosting, secure wordpress, woocommerce hosting, CloudCareHost')
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            color: #111827;
        }

        /* Keep the content below the hero on a seamless white canvas. */
        .wp-page {
            background: #ffffff;
        }

        .wp-page > section:not(.section-hero) {
            background: #ffffff !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        .wp-page > section:not(.section-hero) > .absolute.inset-0.pointer-events-none {
            display: none;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--color-primary), #60A5FA);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-accent {
            background: linear-gradient(to right, rgba(20, 110, 245, 0.05), transparent);
            border-left: 4px solid var(--color-primary);
        }

        .hover-lift {
            transition: transform 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
        }

        .pricing-card {
            background: rgba(20, 110, 245, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(20, 110, 245, 0.15);
            transition: all 0.3s ease;
        }

        .pricing-card:hover {
            border-color: rgba(20, 110, 245, 0.4);
            box-shadow: 0 10px 30px rgba(20, 110, 245, 0.15);
            transform: translateY(-5px);
        }

        .feature-list li {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 0.75rem;
        }

        .feature-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--color-primary);
            font-weight: bold;
        }

        .blob-1 {
            position: absolute;
            top: 10%;
            right: 5%;
            width: 300px;
            height: 300px;
            background: rgba(20, 110, 245, 0.1);
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
        }

        .blob-2 {
            position: absolute;
            bottom: 10%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(20, 110, 245, 0.05);
            filter: blur(100px);
            border-radius: 50%;
            z-index: -1;
        }
    </style>
    @php $startingPrice = null;
        $maxDiscount = 0;
        $currencyPrefix = '$';
        foreach ($data as $plan) {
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
    } @endphp
    <div class="blob-1"></div>
    <div class="blob-2"></div> <!-- 1. Hero Section -->
    <div class="wp-page">
    <section class="bg-hero-gradient section-hero pt-6 lg:pt-10 pb-10 sm:pb-12 lg:pb-16 relative overflow-hidden">
        <div
            class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-12 lg:mt-0">
            <div class="hosting-hero-copy text-left">
                <h1
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm">
                    <span class="w-2 h-2 bg-primary rounded-full shrink-0"></span> Managed WordPress Hosting</h1>
                <h2 class="text-4xl lg:text-5xl font-bold font-poppins mb-6 text-gray-900 leading-tight"> Managed WordPress Hosting That Just Works </h2>
                <p class="text-xl text-gray-600 mb-8 leading-relaxed"> Fast, secure WordPress hosting with the technical
                    work handled for you. CloudCareHost keeps your website optimized, protected, updated, and ready for
                    your visitors. </p>
                <ul class="feature-list text-gray-700 mb-8 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                    <li>Fully Managed WordPress</li>
                    <li>Free SSL & Daily Backups</li>
                    <li>Performance-Optimized Servers</li>
                    <li>Expert WordPress Support</li>
                </ul> @if($startingPrice !== null)
                    <div class="mb-8"> <span
                            class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
                        <div class="text-4xl font-extrabold text-gray-900 font-poppins">
                            <div class="hosting-hero-price flex items-center justify-start flex-wrap gap-3">
                                <div class="hero-price-container">
                                    <span class="hero-currency">{!! $currencyPrefix !!}</span><span
                                        class="hero-price">{{ number_format($startingPrice, 2) }}</span><span
                                        class="text-lg text-gray-500 font-normal">/mo</span>
                                </div>
                                <div
                                    class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center text-sm font-bold text-red-600 bg-red-50 px-2 py-1 rounded">
                                    Save <span
                                        class="hero-discount-percent ml-1">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%
                                </div>
                            </div>
                        </div>
                </div> @endif <div class="hosting-hero-actions flex flex-col gap-4 items-center justify-center mt-12 lg:mt-0"> <a
                        href="#plansData"
                        class="inline-block bg-primary hover:bg-primary !text-white hover:!text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(168,85,247,0.3)] hover:shadow-[0_0_30px_rgba(168,85,247,0.6)] text-center w-auto">
                        Get Started Now </a> <span class="text-sm text-gray-600 self-start"><i
                            class="fas fa-check-circle text-primary mr-2"></i> Trusted by Businesses, Agencies &
                        Developers</span> </div>
            </div>
            <div class="relative flex w-full justify-center items-center mt-12 lg:mt-0">
                <div class="absolute inset-0 bg-primary/10 blur-[80px] rounded-full"></div> <img
                    src="{{ asset('images/wordpress-hero-enhanced-v2.webp') }}" srcset="{{ asset('images/wordpress-hero-enhanced-v2.webp') }} 768w, {{ asset('images/wordpress-hero-enhanced-v2@2x.webp') }} 1536w" sizes="(min-width: 1280px) 600px, (min-width: 1024px) 48vw, (min-width: 768px) 672px, 92vw" fetchpriority="high" alt="WordPress hosting with a site editor, performance, security, and room to grow" width="1536" height="1024"
                    class="relative z-10 w-full max-w-2xl h-auto object-contain drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)]" loading="eager" decoding="async">
            </div>
        </div>
    </section>
    <section class="hosting-trust-strip relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="hosting-trust-box">
                <div class="hosting-trust-grid">
                    <div class="hosting-trust-item"><i class="fas fa-server"></i><span>99.9% Uptime</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-shield-alt"></i><span>Managed Security</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-rocket"></i><span>WordPress Optimized</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-headset"></i><span>24/7 Expert Support</span></div>
                </div>
            </div>
        </div>
    </section>
    <!-- 2. Built-in reliability Section -->
    <section class="bg-white py-8 lg:py-16 !pt-8 relative z-10 overflow-hidden">
        <div class="container mx-auto px-4 max-w-screen-xl relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span>
                    Enterprise Infrastructure
                </span>
                <h2 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">
                    Built-in <span class="text-blue-600">Reliability & Performance</span>
                </h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Your WordPress website deserves hosting you can rely on every day. CloudCareHost combines dependable
                    infrastructure, proactive management, and responsive support to keep websites running smoothly as
                    they grow.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-0 max-w-5xl mx-auto">
                <!-- Left Column Items -->
                <div class="flex flex-col">
                    <!-- Card 1 -->
                    <div
                        class="group border-t border-gray-200 py-6 relative overflow-hidden transition-all duration-300">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div class="flex items-start gap-5 cursor-default">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-shield-alt text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    99.9% Uptime</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Keep your website available when
                                            visitors need it most. Our infrastructure is designed for maximum
                                            redundancy.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div
                        class="group border-t border-gray-200 py-6 relative overflow-hidden transition-all duration-300">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div class="flex items-start gap-5 cursor-default">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-lock text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    Free SSL</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Protect visitor data with robust
                                            encrypted connections seamlessly included across all plans.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div
                        class="group border-t border-gray-200 py-6 relative overflow-hidden transition-all duration-300">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div class="flex items-start gap-5 cursor-default">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-hdd text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    NVMe SSD Storage</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Blazing fast storage for highly
                                            responsive website performance, handling requests efficiently.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card 4 -->
                    <div
                        class="group border-t border-gray-200 py-6 relative overflow-hidden transition-all duration-300">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div class="flex items-start gap-5 cursor-default">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-bolt text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    LiteSpeed Server</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Optimized web delivery for
                                            significantly quicker page loads and handling heavy traffic spikes.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="md:hidden border-t border-gray-200"></div>
                </div>

                <!-- Right Column Items -->
                <div class="flex flex-col">
                    <!-- Card 5 -->
                    <div
                        class="group border-t border-gray-200 py-6 relative overflow-hidden transition-all duration-300 md:border-t-transparent md:-mt-[1px] md:pt-[25px]">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div
                            class="flex items-start gap-5 cursor-default md:border-t md:border-gray-200 md:-mx-4 md:px-4 md:-ml-0 md:pl-0 md:pt-6">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-sync text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    Daily Backups</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Keep recent copies of your website
                                            safely available when needed with completely seamless restores.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card 6 -->
                    <div
                        class="group border-t border-gray-200 py-6 relative overflow-hidden transition-all duration-300">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div class="flex items-start gap-5 cursor-default">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-headset text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    24/7 Support</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Get expert help around the clock
                                            whenever a hosting issue arises from real human experts.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card 7 -->
                    <div
                        class="group border-t border-gray-200 py-6 relative overflow-hidden transition-all duration-300">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div class="flex items-start gap-5 cursor-default">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-exchange-alt text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    Free Migration</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Move your existing WordPress
                                            website without the usual hassle manually. We take care of it entirely.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Card 8 -->
                    <div
                        class="group border-t border-b border-gray-200 py-6 relative overflow-hidden transition-all duration-300">
                        <div
                            class="absolute bottom-0 left-0 w-1/3 h-[3px] bg-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left">
                        </div>
                        <div class="flex items-start gap-5 cursor-default">
                            <div
                                class="flex-shrink-0 w-14 h-14 rounded-full flex items-center justify-center transition-colors duration-300 group-hover:bg-green-100 group-hover:text-gray-900 text-gray-700">
                                <i class="fas fa-shield-virus text-2xl"></i>
                            </div>
                            <div
                                class="flex flex-col w-full pt-3 lg:group-hover:pt-0 group-[.is-active]:pt-0 transition-all duration-300">
                                <h3 class="text-xl font-bold text-gray-900 transition-all duration-300 leading-none">
                                    Security Protection</h3>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-all duration-300 ease-in-out opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 mt-0 lg:group-hover:mt-3 group-[.is-active]:mt-3">
                                    <div class="overflow-hidden">
                                        <p class="text-gray-600 leading-relaxed pb-3">Multiple robust safeguards help
                                            keep your website data completely protected against malware and threats.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- 3. Plans Section --> <section id="plansData" class="bg-white py-8 lg:py-16 !pt-8 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-poppins mb-4 text-gray-900">Choose the Right Managed
                    WordPress Hosting Plan</h2>
                <p class="text-gray-600 max-w-3xl mx-auto text-lg">Whether you’re launching a new website or managing an
                    established business, there’s a plan to match your needs. Pick the resources you need today and
                    scale comfortably as your website grows.</p>
            </div>
            <div class="flex justify-center mb-12">
                <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
                    @include('components.billing-cycle-buttons') </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"> @foreach($data as $plan)
                <div class="plan-card flex flex-col relative h-full bg-white rounded-2xl p-6 shadow-md hover:shadow-xl border border-gray-100"
                    data-plan="{{ $plan->slug2 ?? '' }}" style="background-color: #ffffff !important;">
                    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
                        <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span
                                class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg shadow-sky-500/30">{{ $plan->badge_text }}</span>
                        </div>
                    @endif
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
                    <div class="plan-price-row">
                        <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}"
                            data-quarterly="{{ $plan->usd_quarterly ?? '' }}"
                            data-semiannually="{{ $plan->usd_semiannually ?? '' }}"
                            data-annually="{{ $plan->usd_annually ?? 0 }}"
                            data-biennially="{{ $plan->usd_biennially ?? 0 }}"
                            data-triennially="{{ $plan->usd_triennially ?? 0 }}"
                            data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span
                            class="plan-price-suffix">/mo</span>
                    </div>
                    <div class="discount-badge hidden">Save <span
                            class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%
                    </div>
                    <p class="plan-total" data-monthly="Billed monthly"
                        data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly"
                        data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years"
                        data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">
                        Billed monthly</p>
                    <div class="original-price" data-monthly=""
                        data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp"
                        data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp"
                        data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp">
                    </div>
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

                    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}"
                        class="w-full clay-btn py-4 text-white">
                        Select Plan
                    </a>
                </div>
            @endforeach
            </div>
        </div>
    </section> <!-- 4. What Is Managed WordPress Hosting? -->
    <section class="bg-white py-10 lg:py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-12 items-center mt-12 lg:mt-0">
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold font-poppins text-gray-900 mb-6">What Is Managed WordPress Hosting?
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6"> Managed WordPress hosting is a hosting
                        service where the provider takes care of the technical side of running a WordPress website. This
                        can include updates, security, backups, performance monitoring, and server maintenance. </p>
                    <p class="text-gray-600 text-lg leading-relaxed"> Instead of handling these tasks yourself, you get
                        a managed environment designed to keep your website secure, stable, and running smoothly. </p>
                </div>
                <div class="md:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div
                        class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/10 rounded-xl p-6 hover-lift">
                        <div
                            class="w-12 h-12 bg-primary/10 text-primary flex items-center justify-center rounded-lg mb-4 text-xl">
                            <i class="fas fa-tools"></i></div>
                        <h4 class="font-bold text-gray-900 mb-2">Less Technical Work</h4>
                        <p class="text-sm text-gray-600">Forget spending hours on routine hosting tasks. Your WordPress
                            environment is managed for you, leaving more time for your actual business.</p>
                    </div>
                    <div
                        class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/10 rounded-xl p-6 hover-lift">
                        <div
                            class="w-12 h-12 bg-primary/10 text-primary flex items-center justify-center rounded-lg mb-4 text-xl">
                            <i class="fas fa-rocket"></i></div>
                        <h4 class="font-bold text-gray-900 mb-2">Faster Performance</h4>
                        <p class="text-sm text-gray-600">Get a hosting environment built for WordPress with NVMe SSD
                            storage and LiteSpeed Web Server technology for a responsive website.</p>
                    </div>
                    <div
                        class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/10 rounded-xl p-6 hover-lift">
                        <div
                            class="w-12 h-12 bg-primary/10 text-primary flex items-center justify-center rounded-lg mb-4 text-xl">
                            <i class="fas fa-shield-virus"></i></div>
                        <h4 class="font-bold text-gray-900 mb-2">Security & Backups</h4>
                        <p class="text-sm text-gray-600">Keep your website protected with SSL, security-focused
                            infrastructure, and regular backups that give you a reliable recovery option.</p>
                    </div>
                    <div
                        class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/10 rounded-xl p-6 hover-lift">
                        <div
                            class="w-12 h-12 bg-primary/10 text-primary flex items-center justify-center rounded-lg mb-4 text-xl">
                            <i class="fas fa-headset"></i></div>
                        <h4 class="font-bold text-gray-900 mb-2">Expert Support</h4>
                        <p class="text-sm text-gray-600">When something goes wrong, you do not have to figure it out
                            alone. Get help from a team that understands WordPress hosting.</p>
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- 5. Why Businesses Prefer & Why CloudCareHost -->
    <section class="bg-white py-8 lg:py-16 !pt-8 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16"> <span
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span>
                    The Better Way to Host </span>
                <h2 class="text-3xl md:text-4xl font-bold font-poppins text-gray-900 mb-4">Why Choose Managed WordPress
                    Hosting?</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Your website needs more than server space. Managed
                    WordPress hosting takes care of the technical work behind the scenes, so you can focus on running
                    your website and growing your business.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10 mb-16">
                <div
                    class="bg-white rounded-3xl p-8 border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-all duration-300 hover:-translate-y-2 group relative overflow-hidden">
                    <div
                        class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500">
                    </div>
                    <div class="flex items-center justify-between mb-8 relative z-10">
                        <div
                            class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 transform -rotate-6 group-hover:rotate-0 shadow-sm border border-gray-200 border-blue-100 group-hover:border-blue-600">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div
                            class="text-gray-100 font-bold text-6xl opacity-60 font-poppins group-hover:text-blue-50 transition-colors tracking-tighter">
                            01</div>
                    </div>
                    <h3
                        class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors relative z-10">
                        More Focus</h3>
                    <p class="text-gray-600 text-sm leading-relaxed relative z-10">Spend less time managing servers and
                        more time working on your website, customers, and overall business growth.</p>
                </div>

                <div
                    class="bg-white rounded-3xl p-8 border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-all duration-300 hover:-translate-y-2 group relative overflow-hidden">
                    <div
                        class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500">
                    </div>
                    <div class="flex items-center justify-between mb-8 relative z-10">
                        <div
                            class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 transform -rotate-6 group-hover:rotate-0 shadow-sm border border-gray-200 border-blue-100 group-hover:border-blue-600">
                            <i class="fas fa-wrench"></i>
                        </div>
                        <div
                            class="text-gray-100 font-bold text-6xl opacity-60 font-poppins group-hover:text-blue-50 transition-colors tracking-tighter">
                            02</div>
                    </div>
                    <h3
                        class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors relative z-10">
                        Less Maintenance</h3>
                    <p class="text-gray-600 text-sm leading-relaxed relative z-10">Routine hosting responsibilities are
                        handled for you instead of becoming another tedious task on your busy schedule.</p>
                </div>

                <div
                    class="bg-white rounded-3xl p-8 border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-all duration-300 hover:-translate-y-2 group relative overflow-hidden">
                    <div
                        class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500">
                    </div>
                    <div class="flex items-center justify-between mb-8 relative z-10">
                        <div
                            class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300 transform -rotate-6 group-hover:rotate-0 shadow-sm border border-gray-200 border-blue-100 group-hover:border-blue-600">
                            <i class="fas fa-peace"></i>
                        </div>
                        <div
                            class="text-gray-100 font-bold text-6xl opacity-60 font-poppins group-hover:text-blue-50 transition-colors tracking-tighter">
                            03</div>
                    </div>
                    <h3
                        class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors relative z-10">
                        Greater Peace of Mind</h3>
                    <p class="text-gray-600 text-sm leading-relaxed relative z-10">Know that your website has backups,
                        security measures, performance-focused infrastructure, and dedicated support.</p>
                </div>
            </div>

            <div
                class="bg-blue-50 border border-gray-200 border-blue-100 rounded-[2.5rem] p-10 md:p-14 text-center max-w-4xl mx-auto shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-10">
                    <i class="fab fa-wordpress text-8xl text-blue-600"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Why CloudCareHost?</h3>
                    <p class="text-gray-700 text-lg leading-relaxed">CloudCareHost combines managed WordPress hosting,
                        reliable infrastructure, security, backups, migration assistance, and 24/7 expert support in one
                        simple hosting solution. You get the freedom of WordPress without having to manage every
                        technical detail behind your website.</p>
                </div>
            </div>
        </div>
    </section> <!-- 6. How Managed WordPress Hosting Works -->
    <section class="bg-white py-8 lg:py-16 !pt-4 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center font-poppins text-gray-900">How Managed WordPress Hosting
                Works</h2>
            <p class="text-gray-600 text-center text-lg mb-16 max-w-3xl mx-auto">Getting started is simple. Choose your
                plan, launch your WordPress website, and let CloudCareHost take care of the technical work behind it.
            </p>

            <div class="relative">
                <!-- Horizontal Connecting Line (Desktop Only) -->
                <div
                    class="hidden md:block absolute top-8 left-[10%] right-[10%] h-0.5 bg-gradient-to-r from-transparent via-gray-200 to-transparent z-0">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center text-center group">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="font-bold text-xl">01</span>
                        </div>
                        <div
                            class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-200 border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                            <h3 class="font-bold text-gray-900 text-lg mb-3">Choose Your Plan</h3>
                            <p class="text-sm text-gray-600">Pick a Managed WordPress Hosting plan with the resources
                                that fit your website.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center text-center group">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="font-bold text-xl">02</span>
                        </div>
                        <div
                            class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-200 border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                            <h3 class="font-bold text-gray-900 text-lg mb-3">Install WordPress</h3>
                            <p class="text-sm text-gray-600">Get your WordPress website up and running without dealing
                                with complicated server setup.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center text-center group">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="font-bold text-xl">03</span>
                        </div>
                        <div
                            class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-200 border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                            <h3 class="font-bold text-gray-900 text-lg mb-3">We Handle the Technical Work</h3>
                            <p class="text-sm text-gray-600">CloudCareHost helps manage updates, security, backups,
                                performance, and routine hosting tasks.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="flex flex-col items-center text-center group">
                        <div
                            class="flex items-center justify-center w-16 h-16 rounded-full border-4 border-white bg-primary text-white shadow-xl shadow-primary/20 mb-6 group-hover:scale-110 transition-transform duration-300">
                            <span class="font-bold text-xl">04</span>
                        </div>
                        <div
                            class="bg-gray-50/50 hover:bg-white p-6 rounded-2xl border border-gray-200 border-gray-100 shadow-lg hover:shadow-xl group-hover:border-primary/30 transition-all w-full h-full">
                            <h3 class="font-bold text-gray-900 text-lg mb-3">Focus on Your Website</h3>
                            <p class="text-sm text-gray-600">Spend your time creating, selling, publishing, and growing
                                while your hosting is managed in the background.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- 7. Why Choose CloudCareHost (Detailed) -->
    <section class="bg-white py-8 lg:py-16 !pt-4 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold font-poppins text-gray-900 mb-4">Why Choose CloudCareHost?
                </h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">Choosing a WordPress host is about more than
                    comparing storage, bandwidth, and monthly prices. The real difference shows up when your website is
                    busy, something needs fixing, or you need help making the right hosting decision.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="border border-gray-200 border-primary/10 bg-white rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i
                        class="fab fa-wordpress text-4xl text-primary mb-6 group-hover:text-gray-900 transition-colors"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">WordPress-Focused Hosting</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">CloudCareHost provides hosting specifically suited
                        to WordPress websites, with an environment designed around the way WordPress sites are built,
                        managed, and used.</p>
                </div>
                <div
                    class="border border-gray-200 border-primary/10 bg-white rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i
                        class="fas fa-tachometer-alt text-4xl text-primary mb-6 group-hover:text-gray-900 transition-colors"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Performance You Can Rely On</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Your hosting infrastructure matters. CloudCareHost
                        uses NVMe SSD storage and LiteSpeed Web Server technology to provide a responsive environment
                        for websites where speed and smooth performance matter.</p>
                </div>
                <div
                    class="border border-gray-200 border-primary/10 bg-white rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i
                        class="fas fa-shield-alt text-4xl text-primary mb-6 group-hover:text-gray-900 transition-colors"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Security Built Into the Hosting</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Security should not be something you think about
                        only after a problem occurs. CloudCareHost combines SSL, backups, and security-focused hosting
                        practices to help keep WordPress websites protected.</p>
                </div>
                <div
                    class="border border-gray-200 border-primary/10 bg-white rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i
                        class="fas fa-headset text-4xl text-primary mb-6 group-hover:text-gray-900 transition-colors"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Support From Real People</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">When you need help, you should not have to search
                        through endless documentation before getting an answer. CloudCareHost provides 24/7 support to
                        help customers deal with hosting and website-related issues.</p>
                </div>
                <div
                    class="border border-gray-200 border-primary/10 bg-white rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i
                        class="fas fa-chart-line text-4xl text-primary mb-6 group-hover:text-gray-900 transition-colors"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Reliable Hosting for Growing Websites</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">A website can start small and become an important
                        part of a business. CloudCareHost provides the infrastructure and hosting resources needed to
                        support that growth without making the setup unnecessarily complicated.</p>
                </div>
                <div
                    class="border border-gray-200 border-primary/10 bg-white rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i
                        class="fas fa-handshake text-4xl text-primary mb-6 group-hover:text-gray-900 transition-colors"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">A Hosting Partner, Not Just a Server</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">CloudCareHost aims to make hosting easier to manage
                        from day one. From free website migration to managed WordPress services and ongoing support, the
                        focus is on giving website owners a dependable place to host, manage, and grow their WordPress
                        websites.</p>
                </div>
            </div>
        </div>
    </section> <!-- 8. Everything Your WordPress Website Needs -->
    <style>
        .wp-suite { padding: 2rem 0 3rem; background: #fff; }
        .wp-suite-shell { display: grid; grid-template-columns: .85fr 2fr; border: 1px solid #e6edf5; border-radius: 32px; background: #f7f9fc; box-shadow: 12px 12px 32px rgba(148,163,184,.16), -8px -8px 24px #fff, inset 2px 2px 3px #fff, inset -2px -2px 5px rgba(148,163,184,.1); overflow: hidden; }
        .wp-suite-intro { padding: 2.5rem 2rem; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; align-items: flex-start; justify-content: center; }
        .wp-suite-eyebrow { color: var(--color-primary); text-transform: uppercase; letter-spacing: .14em; font-size: .6875rem; font-weight: 700; margin-bottom: 1rem; }
        .wp-suite-intro h2 { color: #0f172a; font-size: clamp(1.6rem, 2.3vw, 2.15rem); line-height: 1.22; font-weight: 700; letter-spacing: -.035em; margin: 0 0 1rem; }
        .wp-suite-intro p { font-size: .875rem; color: #64748b; line-height: 1.7; margin: 0; }
        .wp-suite-emblem { width: 76px; height: 76px; border-radius: 24px; display: grid; place-items: center; color: var(--color-primary); background: #edf4fd; border: 1px solid rgba(255,255,255,.9); box-shadow: 7px 7px 14px rgba(148,163,184,.25), -6px -6px 14px #fff, inset 3px 3px 6px #fff, inset -3px -3px 6px rgba(148,163,184,.18); margin-bottom: 1.75rem; transform: rotate(-6deg); }
        .wp-suite-emblem svg { transform: rotate(6deg); }
        .wp-suite-features { padding: 1.5rem 2rem; }
        .wp-suite-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 2rem; margin: 0; padding: 0; list-style: none; }
        .wp-suite-feature { display: flex; align-items: flex-start; gap: .875rem; padding: 1.125rem 0; border-bottom: 1px solid #e2e8f0; }
        .wp-suite-icon { display: grid; place-items: center; flex: 0 0 40px; height: 40px; border-radius: 13px; color: var(--color-primary); background: #f2f6fc; box-shadow: 4px 4px 8px rgba(148,163,184,.2), -4px -4px 8px #fff, inset 1px 1px 2px #fff; transition: transform .2s; }
        .wp-suite-feature:hover .wp-suite-icon { transform: translateY(-2px); }
        .wp-suite-feature h3 { margin: 0 0 .25rem; color: #1e293b; font-size: .9375rem; font-weight: 700; line-height: 1.4; }
        .wp-suite-feature p { margin: 0; color: #64748b; font-size: .8125rem; line-height: 1.6; }
        .wp-suite-note { display: flex; align-items: center; gap: .5rem; margin-top: 1rem; color: #475569; font-size: .75rem; line-height: 1.6; }
        .wp-suite-note svg { flex-shrink: 0; color: var(--color-primary); }
        @media (max-width: 1023px) { .wp-suite-shell { grid-template-columns: 1fr; } .wp-suite-intro { border-right: 0; border-bottom: 1px solid #e2e8f0; padding: 1.75rem 2rem; } .wp-suite-emblem { display: none; } .wp-suite-intro h2 { max-width: 600px; } }
        @media (max-width: 639px) { .wp-suite-shell { border-radius: 24px; } .wp-suite-intro { padding: 1.5rem; } .wp-suite-features { padding: .5rem 1.5rem 1.5rem; } .wp-suite-list { grid-template-columns: 1fr; } .wp-suite-feature { padding: 1rem 0; } .wp-suite-note { align-items: flex-start; } }
        @media (prefers-reduced-motion: reduce) { .wp-suite-icon { transition: none; } .wp-suite-feature:hover .wp-suite-icon { transform: none; } }
    </style>
    <section class="wp-suite relative z-10" aria-labelledby="wp-suite-title">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="wp-suite-shell">
                <div class="wp-suite-intro">
                    <div class="wp-suite-emblem" aria-hidden="true">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"/></svg>
                    </div>
                    <span class="wp-suite-eyebrow">The complete WordPress stack</span>
                    <h2 id="wp-suite-title" class="font-poppins">Everything Your WordPress Website Needs</h2>
                    <p>Speed, security, and everyday simplicity. Every layer works together so you can focus on your website.</p>
                </div>
                <div class="wp-suite-features">
                    <ul class="wp-suite-list">
                        <li class="wp-suite-feature">
                            <span class="wp-suite-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z"/></svg></span>
                            <div><h3>LiteSpeed & NVMe SSD</h3><p>A faster foundation for responsive pages and smooth browsing.</p></div>
                        </li>
                        <li class="wp-suite-feature">
                            <span class="wp-suite-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-6"/></svg></span>
                            <div><h3>SSL & malware protection</h3><p>Secure connections and safeguards against website threats.</p></div>
                        </li>
                        <li class="wp-suite-feature">
                            <span class="wp-suite-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11a9 9 0 1 1 2 7M3 4v7h7m2-4v5l3 2"/></svg></span>
                            <div><h3>Daily backups</h3><p>Keep recent copies ready for recovery after unexpected changes.</p></div>
                        </li>
                        <li class="wp-suite-feature">
                            <span class="wp-suite-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></svg></span>
                            <div><h3>CDN & HTTP/3</h3><p>Deliver content efficiently to visitors across different locations.</p></div>
                        </li>
                        <li class="wp-suite-feature">
                            <span class="wp-suite-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 6-6 6 6 6m8-12 6 6-6 6m-3-15-2 18"/></svg></span>
                            <div><h3>Modern PHP & MariaDB</h3><p>A dependable software stack for your WordPress applications.</p></div>
                        </li>
                        <li class="wp-suite-feature">
                            <span class="wp-suite-icon"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h9m4 0h3M4 17h3m4 0h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/></svg></span>
                            <div><h3>Simple management tools</h3><p>Handle everyday hosting tasks from a familiar control panel.</p></div>
                        </li>
                    </ul>
                    <p class="wp-suite-note"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Built together for a fast, secure, and dependable WordPress website.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Managed vs Shared -->
    <section class="bg-white py-8 lg:py-16 !pt-8 relative z-10">
        <div class="container max-w-screen-lg mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center font-poppins text-gray-900">Managed WordPress Hosting vs
                Shared Hosting</h2>
            <p class="text-gray-600 text-center mb-10 max-w-3xl mx-auto">Shared hosting can be a sensible choice for
                smaller websites with basic requirements. Managed WordPress hosting is a better fit when you want more
                hands-off management, WordPress-focused performance, and ongoing technical support.</p>
            <div class="overflow-x-auto rounded-2xl border border-gray-200 border-primary/10">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="text-xs text-gray-900 uppercase bg-primary/5 backdrop-blur-md">
                        <tr>
                            <th class="px-6 py-4 font-bold">Feature</th>
                            <th class="px-6 py-4 font-bold bg-primary/5 backdrop-blur-lg">Shared Hosting</th>
                            <th class="px-6 py-4 font-bold bg-primary/10 text-primary">Managed WordPress Hosting</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">WordPress Management</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Usually managed by the website owner
                            </td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">WordPress-focused management &
                                maintenance</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Performance</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Resources shared between multiple
                                websites</td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Resources & environment optimized
                                for WordPress</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Server Environment</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">General-purpose hosting environment</td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Tuned specifically for WordPress
                                workloads</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Security</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Basic security features</td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Managed security measures &
                                proactive protection</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Backups</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Depends on the hosting plan</td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Regular managed backups</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Updates</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Usually handled by the website owner
                            </td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">WordPress updates can be handled
                                for you</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Caching</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Basic or plan-dependent caching</td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Advanced caching options available
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Technical Support</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">General hosting support</td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">WordPress-focused hosting
                                assistance</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Scalability</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Best for smaller, lower-traffic websites
                            </td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Better suited to growing WordPress
                                websites</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Ease of Management</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">More hands-on management</td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Less technical work for the
                                website owner</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-900 font-medium">Best For</td>
                            <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Personal sites, blogs & smaller websites
                            </td>
                            <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Businesses, agencies, stores &
                                growing websites</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section> <!-- 10. Performance Optimization & 11. Security -->
    <section class="bg-white py-8 lg:py-16 !pt-8 relative z-10  overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">

            <!-- Top Title -->
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span>
                    Core Foundation
                </span>
                <h2 class="text-4xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">Fast. Secure.
                    Uncompromised.</h2>
                <p class="text-gray-600 text-lg leading-relaxed">Your WordPress website is part of your business.
                    CloudCareHost combines several layers of protection, recovery features, and advanced caching
                    protocols to keep your website completely dependable and lightning-fast.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

                <!-- Left Column: Performance (5 Columns wide) -->
                <div class="lg:col-span-5 flex flex-col h-full">
                    <div
                        class="bg-gray-50 rounded-[2.5rem] p-8 md:p-10 border border-gray-200 relative shadow-inner overflow-hidden flex-grow flex flex-col justify-between group">
                        <div
                            class="absolute top-0 right-0 p-8 opacity-[0.03] transform group-hover:scale-110 group-hover:rotate-12 transition-transform duration-700">
                            <i class="fas fa-rocket text-[14rem]"></i>
                        </div>

                        <div class="relative z-10">
                            <div class="mb-10">
                                <h2
                                    class="text-2xl md:text-3xl font-bold font-poppins text-gray-900 mb-4 tracking-tight">
                                    Performance Optimization<br><span class="text-blue-600">For Faster Websites</span>
                                </h2>
                                <p class="text-gray-600 leading-relaxed text-sm">A fast website feels better to use and
                                    gives visitors less reason to leave. We combine precise server technology and
                                    caching protocols for instant page delivery.</p>
                            </div>

                            <div class="space-y-4">
                                <div
                                    class="bg-white p-4 lg:p-5 rounded-2xl border border-gray-200 border-gray-100 shadow-sm hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all group/item flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors flex-shrink-0">
                                        <i class="fas fa-tachometer-alt"></i></div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">LiteSpeed Web Server</h4>
                                        <p class="text-xs text-gray-500">Built for highly efficient and rapid web
                                            delivery.</p>
                                    </div>
                                </div>

                                <div
                                    class="bg-white p-4 lg:p-5 rounded-2xl border border-gray-200 border-gray-100 shadow-sm hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all group/item flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors flex-shrink-0">
                                        <i class="fas fa-hdd"></i></div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">NVMe SSD Storage</h4>
                                        <p class="text-xs text-gray-500">Fast storage reduces file and database access
                                            times.</p>
                                    </div>
                                </div>

                                <div
                                    class="bg-white p-4 lg:p-5 rounded-2xl border border-gray-200 border-gray-100 shadow-sm hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all group/item flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors flex-shrink-0">
                                        <i class="fas fa-microchip"></i></div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">Advanced Object Caching</h4>
                                        <p class="text-xs text-gray-500">Keeps frequent data ready to reduce server
                                            load.</p>
                                    </div>
                                </div>

                                <div
                                    class="bg-white p-4 lg:p-5 rounded-2xl border border-gray-200 border-gray-100 shadow-sm hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all group/item flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover/item:bg-blue-600 group-hover/item:text-white transition-colors flex-shrink-0">
                                        <i class="fas fa-globe"></i></div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm">CDN & HTTP/3 Support</h4>
                                        <p class="text-xs text-gray-500">Modern asset delivery from locations closer to
                                            visitors.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-8 relative z-10 bg-blue-600 text-white p-6 rounded-2xl shadow-xl shadow-blue-500/20 border border-gray-200 border-blue-500 hover:-translate-y-1 transition-transform">
                            <h4 class="font-bold text-sm mb-2 flex items-center gap-2"><i class="fas fa-chart-line"></i>
                                Performance Visitors Can Feel</h4>
                            <p class="text-xs text-blue-100 leading-relaxed font-medium">Better INP and LCP metrics mean
                                smoother browsing. Website speed heavily impacts user engagement, trust, and even SEO
                                rankings.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Security Bento Grid (7 Columns wide) -->
                <div class="lg:col-span-7 flex flex-col">
                    <div class="mb-8">
                        <h2 class="text-2xl md:text-3xl font-bold font-poppins text-gray-900 mb-2 tracking-tight">
                            Security & Reliability</h2>
                        <p class="text-gray-500 text-sm">Multi-layered protection keeping your data entirely
                            uncompromised.</p>
                    </div>

                    <div
                        class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[minmax(140px,auto)] flex-grow">

                        <!-- 1. SSL -->
                        <div
                            class="md:col-span-2 bg-white rounded-3xl p-6 border border-gray-200 hover:border-blue-500 shadow-sm hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-all group flex flex-col justify-center gap-3 relative overflow-hidden">
                            <div
                                class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors relative z-10">
                                <i class="fas fa-lock"></i></div>
                            <div class="relative z-10">
                                <h4 class="font-bold text-gray-900 text-sm mb-1">SSL Protection</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Encrypts the entire connection between
                                    your website and its visitors continuously.</p>
                            </div>
                        </div>

                        <!-- 2. WAF -->
                        <div
                            class="md:col-span-2 bg-white rounded-3xl p-6 border border-gray-200 hover:border-indigo-500 shadow-sm hover:shadow-[0_8px_30px_rgb(99,102,241,0.12)] transition-all group flex flex-col justify-center gap-3 relative overflow-hidden">
                            <div
                                class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors relative z-10">
                                <i class="fas fa-shield-alt"></i></div>
                            <div class="relative z-10">
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Web Application Firewall</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Actively filters unwanted traffic
                                    streams and precisely blocks malicious requests.</p>
                            </div>
                        </div>

                        <!-- 3. Backups (HERO CARD - Spans 2 Rows, Col 1-2) -->
                        <div
                            class="md:col-span-2 md:row-span-2 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden group hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-600/20 transition-all flex flex-col justify-start">
                            <div
                                class="absolute -right-4 -bottom-4 opacity-[0.08] transform group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-700">
                                <i class="fas fa-history text-9xl"></i>
                            </div>
                            <div
                                class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-xl mb-4 relative z-10">
                                <i class="fas fa-sync"></i></div>
                            <div class="relative z-10 mt-6">
                                <h4 class="font-bold text-2xl mb-2">Automated Backups</h4>
                                <p class="text-sm text-blue-100 leading-relaxed">Daily backups give you a reliable
                                    recovery option after accidental changes or failed updates. Keep recent copies
                                    safely available without any effort.</p>
                            </div>
                        </div>

                        <!-- 4. Malware -->
                        <div
                            class="md:col-span-2 bg-white rounded-3xl p-6 border border-gray-200 hover:border-rose-500 shadow-sm hover:shadow-[0_8px_30px_rgb(244,63,94,0.12)] transition-all group flex flex-col justify-center gap-3 relative overflow-hidden">
                            <div
                                class="w-10 h-10 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center group-hover:bg-rose-500 group-hover:text-white transition-colors relative z-10">
                                <i class="fas fa-bug"></i></div>
                            <div class="relative z-10">
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Malware Protection</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Routine deep scanning helps rapidly
                                    identify suspicious files and potential threats.</p>
                            </div>
                        </div>

                        <!-- 5. Monitoring -->
                        <div
                            class="md:col-span-2 bg-white rounded-3xl p-6 border border-gray-200 hover:border-sky-500 shadow-sm hover:shadow-[0_8px_30px_rgb(14,165,233,0.12)] transition-all group flex flex-col justify-center gap-3 relative overflow-hidden">
                            <div
                                class="w-10 h-10 rounded-full bg-sky-50 text-sky-500 flex items-center justify-center group-hover:bg-sky-500 group-hover:text-white transition-colors relative z-10">
                                <i class="fas fa-eye"></i></div>
                            <div class="relative z-10">
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Website Monitoring</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Instantly identifies availability drops
                                    and performance bottlenecks around the clock.</p>
                            </div>
                        </div>

                        <!-- 6. DDoS -->
                        <div
                            class="md:col-span-2 bg-white rounded-3xl p-6 border border-gray-200 hover:border-purple-500 shadow-sm hover:shadow-[0_8px_30px_rgb(168,85,247,0.12)] transition-all group flex flex-col justify-center gap-3 relative overflow-hidden">
                            <div
                                class="w-10 h-10 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors relative z-10">
                                <i class="fas fa-network-wired"></i></div>
                            <div class="relative z-10">
                                <h4 class="font-bold text-gray-900 text-sm mb-1">DDoS Mitigation</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Effectively defends infrastructure
                                    against brutal traffic floods designed to overwhelm.</p>
                            </div>
                        </div>

                        <!-- 7. Login -->
                        <div
                            class="md:col-span-2 bg-white rounded-3xl p-6 border border-gray-200 hover:border-amber-500 shadow-sm hover:shadow-[0_8px_30px_rgb(245,158,11,0.12)] transition-all group flex flex-col justify-center gap-3 relative overflow-hidden">
                            <div
                                class="w-10 h-10 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-colors relative z-10">
                                <i class="fas fa-key"></i></div>
                            <div class="relative z-10">
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Login Protection</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">Safeguards critical administrator
                                    accounts from malicious and unauthorized brute-force access.</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 12. A Fully Managed WordPress Experience & 13. Migration -->
    <section class="bg-white py-10 lg:py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 space-y-16 lg:space-y-20">

            <!-- Managed Experience (Expanded) -->
            <div
                class="border border-gray-200 border-gray-100 bg-white rounded-[2.5rem] p-8 md:p-12 lg:p-16 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all">
                <div
                    class="absolute top-0 right-0 p-8 opacity-[0.02] transform group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-700 pointer-events-none">
                    <i class="fas fa-magic text-[20rem]"></i>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center relative z-10">
                    <div class="lg:col-span-5">
                        <div
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm">
                            <i class="fas fa-magic"></i> Hands-Off Management
                        </div>
                        <h2 class="text-3xl lg:text-4xl font-bold mb-6 font-poppins text-gray-900 leading-tight">A Fully
                            Managed <span class="text-blue-600">WordPress Experience</span></h2>
                        <p class="text-gray-600 mb-8 leading-relaxed text-lg">WordPress gives you plenty of control, but
                            you should not have to spend every week maintaining the technical side of your website.
                            CloudCareHost takes care of routine hosting responsibilities so you can get back to
                            business.</p>
                    </div>
                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div
                            class="bg-white border border-gray-200 border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-200 transition-all group/card">
                            <div
                                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5 group-hover/card:bg-blue-600 group-hover/card:text-white transition-colors text-xl">
                                <i class="fab fa-wordpress-simple"></i></div>
                            <h4 class="font-bold text-gray-900 mb-2">WordPress Updates</h4>
                            <p class="text-sm text-gray-500 leading-relaxed">Keep the WordPress environment securely
                                maintained with timely core updates handled automatically.</p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-200 transition-all group/card">
                            <div
                                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5 group-hover/card:bg-blue-600 group-hover/card:text-white transition-colors text-xl">
                                <i class="fas fa-plug"></i></div>
                            <h4 class="font-bold text-gray-900 mb-2">Plugin Updates</h4>
                            <p class="text-sm text-gray-500 leading-relaxed">Keeping outdated plugins rigorously
                                maintained helps keep the site seamlessly stable and secure.</p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-200 transition-all group/card">
                            <div
                                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5 group-hover/card:bg-blue-600 group-hover/card:text-white transition-colors text-xl">
                                <i class="fas fa-chart-bar"></i></div>
                            <h4 class="font-bold text-gray-900 mb-2">Performance Monitoring</h4>
                            <p class="text-sm text-gray-500 leading-relaxed">Keep a close eye on the hosting environment
                                so potential issues do not simply sit unnoticed.</p>
                        </div>
                        <div
                            class="bg-white border border-gray-200 border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-200 transition-all group/card">
                            <div
                                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-5 group-hover/card:bg-blue-600 group-hover/card:text-white transition-colors text-xl">
                                <i class="fas fa-tools"></i></div>
                            <h4 class="font-bold text-gray-900 mb-2">Routine Maintenance</h4>
                            <p class="text-sm text-gray-500 leading-relaxed">Leave the recurring housekeeping strictly
                                to the expert managed environment, tuned precisely.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    @include('partials.free-website-migration')

    <!-- 14. Is Managed WordPress Hosting Right for You? -->
    <style>
        .wp-audience-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.5rem; }
        .wp-audience { padding: 1rem; border-radius: 28px; background: #111827; box-shadow: 0 10px 24px rgba(15,23,42,.12); height: 350px; overflow: hidden; }
        .wp-audience:focus-visible { outline: 3px solid var(--color-primary); outline-offset: 4px; }
        .wp-audience-image { height: 242px; overflow: hidden; background: #fff; border-radius: 18px; transition: height .3s ease; }
        .wp-audience-image img { width: 100%; height: 100%; object-fit: contain; }
        .wp-audience-copy { padding: 1rem .375rem 0; }
        .wp-audience h3 { margin: 0; color: #fff; font-size: 1.375rem; line-height: 1.35; font-weight: 700; }
        .wp-audience-description { display: grid; grid-template-rows: 0fr; opacity: 0; transition: grid-template-rows .3s ease, opacity .3s ease; }
        .wp-audience-description > div { overflow: hidden; }
        .wp-audience-description p { margin: .5rem 0 0; color: #d1d5db; font-size: .875rem; line-height: 1.6; }
        .wp-audience:hover .wp-audience-image, .wp-audience:focus .wp-audience-image { height: 180px; }
        .wp-audience:hover .wp-audience-description, .wp-audience:focus .wp-audience-description { grid-template-rows: 1fr; opacity: 1; }
        @media (max-width: 1023px) { .wp-audience-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 639px) { .wp-audience-grid { grid-template-columns: 1fr; gap: 1rem; } }
        @media (hover: none) { .wp-audience { height: auto; } .wp-audience .wp-audience-image { height: 210px; } .wp-audience-description { grid-template-rows: 1fr; opacity: 1; } .wp-audience-copy { padding-bottom: .5rem; } }
        @media (prefers-reduced-motion: reduce) { .wp-audience-image, .wp-audience-description { transition: none; } }
    </style>
    <section id="audiences" class="bg-white py-8 lg:py-16 !pt-10 relative z-10" aria-labelledby="wp-audiences-title">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-10 max-w-3xl mx-auto">
                <h2 id="wp-audiences-title" class="text-4xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">Is Managed WordPress Hosting Right for You?</h2>
                <p class="text-gray-600 text-lg leading-relaxed">Managed WordPress hosting makes sense when your website matters enough that you'd rather not spend time maintaining the hosting environment yourself.</p>
            </div>
            <div class="wp-audience-grid">
                <article class="wp-audience" tabindex="0" aria-labelledby="wp-audience-bloggers">
                    <div class="wp-audience-image">
                        <x-site-image media-key="wordpress-hosting.audiences.bloggers" fallback="images/wordpress-audiences/bloggers.webp" alt="A blogger writing an article at a laptop" width="768" height="512">
                            <img src="{{ asset('images/wordpress-audiences/bloggers.webp') }}" alt="A blogger writing an article at a laptop" width="768" height="512" loading="lazy" decoding="async">
                        </x-site-image>
                    </div>
                    <div class="wp-audience-copy">
                        <h3 id="wp-audience-bloggers" class="font-poppins">Bloggers</h3>
                        <div class="wp-audience-description"><div><p>Spend more time writing and publishing while we handle updates, backups, and hosting maintenance.</p></div></div>
                    </div>
                </article>
                <article class="wp-audience" tabindex="0" aria-labelledby="wp-audience-small-businesses">
                    <div class="wp-audience-image">
                        <x-site-image media-key="wordpress-hosting.audiences.small-businesses" fallback="images/wordpress-audiences/small-businesses.webp" alt="A small business owner managing their shop website" width="768" height="512">
                            <img src="{{ asset('images/wordpress-audiences/small-businesses.webp') }}" alt="A small business owner managing their shop website" width="768" height="512" loading="lazy" decoding="async">
                        </x-site-image>
                    </div>
                    <div class="wp-audience-copy">
                        <h3 id="wp-audience-small-businesses" class="font-poppins">Small Businesses</h3>
                        <div class="wp-audience-description"><div><p>Keep enquiries and appointments flowing with dependable hosting and less technical work.</p></div></div>
                    </div>
                </article>
                <article class="wp-audience" tabindex="0" aria-labelledby="wp-audience-agencies">
                    <div class="wp-audience-image">
                        <x-site-image media-key="wordpress-hosting.audiences.agencies" fallback="images/wordpress-audiences/agencies.webp" alt="An agency team planning client websites" width="768" height="512">
                            <img src="{{ asset('images/wordpress-audiences/agencies.webp') }}" alt="An agency team planning client websites" width="768" height="512" loading="lazy" decoding="async">
                        </x-site-image>
                    </div>
                    <div class="wp-audience-copy">
                        <h3 id="wp-audience-agencies" class="font-poppins">Agencies</h3>
                        <div class="wp-audience-description"><div><p>Simplify routine administration and manage client WordPress projects in a consistent environment.</p></div></div>
                    </div>
                </article>
                <article class="wp-audience" tabindex="0" aria-labelledby="wp-audience-developers">
                    <div class="wp-audience-image">
                        <x-site-image media-key="wordpress-hosting.audiences.developers" fallback="images/wordpress-audiences/developers.webp" alt="A developer working on code at a desk" width="768" height="512">
                            <img src="{{ asset('images/wordpress-audiences/developers.webp') }}" alt="A developer working on code at a desk" width="768" height="512" loading="lazy" decoding="async">
                        </x-site-image>
                    </div>
                    <div class="wp-audience-copy">
                        <h3 id="wp-audience-developers" class="font-poppins">Developers</h3>
                        <div class="wp-audience-description"><div><p>Focus on building and customizing your website while we take care of hosting operations.</p></div></div>
                    </div>
                </article>
                <article class="wp-audience" tabindex="0" aria-labelledby="wp-audience-woocommerce">
                    <div class="wp-audience-image">
                        <x-site-image media-key="wordpress-hosting.audiences.stores" fallback="images/wordpress-audiences/woocommerce.webp" alt="An online shop owner preparing customer orders" width="768" height="512">
                            <img src="{{ asset('images/wordpress-audiences/woocommerce.webp') }}" alt="An online shop owner preparing customer orders" width="768" height="512" loading="lazy" decoding="async">
                        </x-site-image>
                    </div>
                    <div class="wp-audience-copy">
                        <h3 id="wp-audience-woocommerce" class="font-poppins">WooCommerce</h3>
                        <div class="wp-audience-description"><div><p>Support your online store with reliable performance, secure connections, and daily backups.</p></div></div>
                    </div>
                </article>
                <article class="wp-audience" tabindex="0" aria-labelledby="wp-audience-enterprises">
                    <div class="wp-audience-image">
                        <x-site-image media-key="wordpress-hosting.audiences.enterprises" fallback="images/wordpress-audiences/enterprises.webp" alt="An enterprise team with connected business infrastructure" width="768" height="512">
                            <img src="{{ asset('images/wordpress-audiences/enterprises.webp') }}" alt="An enterprise team with connected business infrastructure" width="768" height="512" loading="lazy" decoding="async">
                        </x-site-image>
                    </div>
                    <div class="wp-audience-copy">
                        <h3 id="wp-audience-enterprises" class="font-poppins">Enterprises</h3>
                        <div class="wp-audience-description"><div><p>Reduce day-to-day hosting work for demanding business websites and important applications.</p></div></div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 15. Managed WordPress Hosting for Every Website Type (Sticky Magazine Layout) -->
    <section class="bg-white py-10 lg:py-24 relative z-10 overflow-hidden">
        <div
            class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-blue-100/40 via-transparent to-transparent pointer-events-none">
        </div>

        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-stretch">

                <!-- Left column matches the card stack height -->
                <div class="lg:col-span-5 flex flex-col gap-8 lg:h-full">
                    <div>
                        <h2 class="text-4xl font-bold font-poppins text-gray-900 mb-6 leading-tight">Managed WordPress
                            Hosting <span class="text-blue-600 block mt-2 text-3xl">for Every Website Type</span></h2>
                        <p class="text-gray-600 text-lg leading-relaxed">Different websites have different priorities. A store needs dependable checkout performance. A business website needs to turn visitors into enquiries. An agency may need to manage several client projects at once. CloudCareHost provides a managed WordPress environment that can support a wide range of website requirements.</p>
                    </div>

                    <!-- Premium Image Container -->
                    <div
                        class="relative w-full h-[400px] lg:h-auto lg:min-h-[500px] lg:flex-1 rounded-[2.5rem] p-3 bg-white shadow-xl shadow-blue-900/5 border border-gray-200 border-gray-100 z-10">
                        <div
                            class="absolute inset-0 bg-blue-600 rounded-[2.5rem] transform -rotate-3 scale-[0.98] -z-10 opacity-10">
                        </div>
                        <img src="{{ asset('images/managed-wordpress-hosting.webp') }}"
                            alt="Managed WordPress Hosting for Every Website Type"
                            class="w-full h-full object-contain rounded-[2.2rem]"
                            loading="lazy" decoding="async">

                        <div
                            class="absolute top-8 right-8 w-16 h-16 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-blue-600 text-3xl shadow-xl border border-gray-200 border-white">
                            <i class="fab fa-wordpress"></i>
                        </div>
                    </div>
                </div>

                <!-- Right Scrolling Column (The Types with Accordion) -->
                <div class="lg:col-span-7 space-y-4 relative z-10">

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-shopping-cart"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">WooCommerce Hosting
                                </h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">WooCommerce websites need a hosting environment that can handle more than static pages. Product catalogues, customer accounts, carts, checkout processes, and database activity all place demands on the server.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Managed WordPress hosting gives store owners a stronger foundation for running their online business while reducing the amount of technical maintenance they have to handle themselves.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Faster product and checkout experiences</li>
                                            <li>Better website responsiveness</li>
                                            <li>Secure customer transactions</li>
                                            <li>Growing product catalogues and traffic</li>
                                            <li>Ongoing WordPress management</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> Online stores, retailers, subscription businesses, and growing eCommerce brands.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">Built
                                            for Online Stores</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-building"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">Business Website
                                    Hosting</h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">A business website is often the first place a potential customer encounters your company. It needs to load properly, look professional, and remain available when people are ready to contact you.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Managed WordPress hosting helps businesses maintain a dependable online presence without adding server administration to the daily workload.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Fast-loading business pages</li>
                                            <li>Professional website performance</li>
                                            <li>Lead generation and enquiry forms</li>
                                            <li>Reliable website availability</li>
                                            <li>Strong security and backup protection</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> Local businesses, service companies, consultants, professional firms, and growing brands.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">A
                                            Reliable Home for Your Business Online</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-pen-nib"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">WordPress Hosting for Blogs</h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">For bloggers and publishers, the website should support the content rather than become another project to maintain.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">A managed WordPress environment handles much of the routine hosting work, leaving publishers more time to write, edit, publish, and grow their audience.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Content publishing</li>
                                            <li>SEO-focused websites</li>
                                            <li>Faster article delivery</li>
                                            <li>Easier WordPress management</li>
                                            <li>Regular website updates</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> Personal blogs, professional writers, publishers, magazines, and content websites.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">Write
                                            More. Manage Less.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-users"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">WordPress Hosting for Agencies</h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Agencies often manage several WordPress websites at once. Keeping every site updated, backed up, secure, and performing properly can eat into valuable project time.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Managed hosting can take some of that repetitive maintenance off the agency's workload while providing a dependable environment for client websites.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Multiple WordPress projects</li>
                                            <li>Easier routine maintenance</li>
                                            <li>Consistent hosting management</li>
                                            <li>Client website support</li>
                                            <li>Scalable agency operations</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> Web design agencies, marketing agencies, freelancers, and development teams.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">One
                                            Hosting Environment for Multiple Client Projects</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-images"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">Portfolio Website Hosting</h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">A portfolio website is all about presentation. Large images, project galleries, videos, and visual assets can make performance particularly important.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">A performance-focused WordPress hosting environment helps creative professionals present their work without making visitors wait unnecessarily for pages and images to appear.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Faster image delivery</li>
                                            <li>Responsive portfolio pages</li>
                                            <li>Reliable website availability</li>
                                            <li>Professional online presentation</li>
                                            <li>Media-rich WordPress websites</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> Designers, photographers, architects, artists, developers, and creative professionals.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">Showcase
                                            Your Work Without the Wait</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-project-diagram"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">High-Traffic WordPress Hosting</h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">When traffic increases, the hosting environment has to keep up. Large visitor spikes, database requests, dynamic pages, and media-heavy content can put pressure on a WordPress website.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Managed hosting helps businesses stay focused on their audience while the hosting environment is maintained with performance and resource usage in mind.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Resource optimisation</li>
                                            <li>Advanced caching</li>
                                            <li>High visitor volumes</li>
                                            <li>Traffic spikes</li>
                                            <li>Reliable website delivery</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> Publishers, established businesses, media websites, popular blogs, and high-traffic WordPress platforms.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">Ready
                                            for Busy Websites</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-graduation-cap"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">Membership &amp; LMS Hosting</h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Membership websites and learning platforms have a different workload from ordinary business sites. Logged-in users may access dashboards, lessons, profiles, quizzes, downloads, and other dynamic content at the same time.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">A properly managed WordPress hosting environment can provide the resources and performance foundation these websites need as their user base grows.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Student portals</li>
                                            <li>Online courses</li>
                                            <li>Member dashboards</li>
                                            <li>Logged-in user activity</li>
                                            <li>Growing learning communities</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> Course creators, training companies, schools, coaches, membership communities, and educational businesses.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">Keep
                                            Learning Platforms Running Smoothly</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="group bg-white p-6 md:p-8 rounded-[2rem] md:rounded-[2.5rem] border border-gray-200 border-gray-100 shadow-[0_4px_15px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all flex gap-6 items-start hover:-translate-y-1 relative overflow-hidden cursor-default">
                        <div
                            class="absolute left-0 top-0 bottom-0 w-2 md:w-3 bg-gradient-to-b from-blue-400 to-blue-600 transform scale-y-0 origin-top group-hover:scale-y-100 transition-transform duration-500">
                        </div>
                        <div
                            class="w-14 h-14 md:w-16 md:h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl md:text-3xl flex-shrink-0 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-gray-200 border-blue-100 group-hover:bg-blue-600 group-hover:text-white">
                            <i class="fas fa-rocket"></i></div>
                        <div class="w-full pt-2">
                            <div class="flex items-center justify-between w-full">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">WordPress Hosting for Startups</h3>
                                <i
                                    class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                            </div>
                            <div
                                class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                <div class="overflow-hidden">
                                    <div class="pt-4 pb-2">
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Startups need to watch their budgets, but cutting corners on the website can create problems later. A reliable hosting foundation gives a new business room to build its online presence without taking on unnecessary technical work.</p>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Managed WordPress hosting lets a startup concentrate on launching, testing, marketing, and finding customers while the hosting environment takes care of the routine work.</p>
                                        <p class="text-gray-900 font-semibold mb-2 text-sm">Ideal for:</p>
                                        <ul class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 list-disc pl-5 space-y-1">
                                            <li>Simple website launches</li>
                                            <li>Easy resource upgrades</li>
                                            <li>Cost-conscious growth</li>
                                            <li>Performance-focused infrastructure</li>
                                            <li>A foundation built for future expansion</li>
                                        </ul>
                                        <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base"><span class="font-semibold text-gray-900">Best suited for:</span> New businesses, SaaS companies, founders, early-stage brands, and growing online ventures.</p>
                                        <span
                                            class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">Start
                                            Small. Build Without Outgrowing Your Hosting Too Soon.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- 16. AI-Powered WordPress Management -->
    <section class="bg-white py-8 lg:py-16 !pt-8 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 text-center">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm">
                <i class="fas fa-robot"></i> AI-Powered Management </div>
            <h2 class="text-3xl md:text-4xl font-bold mb-6 font-poppins text-gray-900">Build Smarter WordPress Websites
                With AI</h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-10"> Build, manage, and improve your WordPress website
                with smarter tools. AI can simplify routine tasks, speed up development, and help you make better use of
                your time. </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left max-w-5xl mx-auto">
                <div class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/10 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Simplify Everyday Tasks</h3>
                    <p class="text-sm text-gray-600">Use AI to streamline WordPress tasks, from creating content to
                        improving existing pages. Spend less time on repetitive work.</p>
                </div>
                <div class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/10 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Faster Development</h3>
                    <p class="text-sm text-gray-600">Speed up development with AI-assisted coding, content creation,
                        troubleshooting, and workflow automation.</p>
                </div>
                <div class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/10 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Enhanced Hosting</h3>
                    <p class="text-sm text-gray-600">AI can support website management by helping identify issues and
                        streamline tasks, making managing a growing site more efficient.</p>
                </div>
            </div>
        </div>
    </section> <!-- 17. Data Centers -->

    @include('partials.global-datacenters-contact')
    @include('partials.customer-testimonials')
 <!-- 19. Contact Our Team (Common) -->
    <section class="bg-white py-10 lg:py-20 relative z-10">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-10 text-center font-poppins text-gray-900">Frequently Asked Questions</h2>
            <div class="space-y-3">
                <div class="border border-gray-200 border-primary/10 bg-white rounded-lg overflow-hidden"> <button
                        class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
                        What Is Managed WordPress Hosting? <i
                            class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Managed WordPress hosting is a
                        service where the provider handles key technical tasks for your WordPress website. This includes
                        updates, security, backups, performance management, and hosting support.</div>
                </div>
                <div class="border border-gray-200 border-primary/10 bg-white rounded-lg overflow-hidden"> <button
                        class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
                        Is Managed WordPress Hosting Worth It? <i
                            class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Yes, especially for businesses and
                        growing websites that do not want to manage hosting tasks themselves. It saves time while
                        providing a more secure, maintained, and performance-focused WordPress environment.</div>
                </div>
                <div class="border border-gray-200 border-primary/10 bg-white rounded-lg overflow-hidden"> <button
                        class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
                        What Is the Difference Between Managed WordPress Hosting and Shared Hosting? <i
                            class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Managed WordPress hosting is built
                        specifically for WordPress and includes more hands-on management and support. Shared hosting is
                        a general hosting service where website owners typically handle more maintenance themselves.
                    </div>
                </div>
                <div class="border border-gray-200 border-primary/10 bg-white rounded-lg overflow-hidden"> <button
                        class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
                        Is Managed WordPress Hosting Good for WooCommerce? <i
                            class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Yes. Managed WordPress hosting
                        provides the performance, security, backups, and support that WooCommerce stores need. It is
                        particularly useful for stores handling regular visitors, orders, and growing product catalogs.
                    </div>
                </div>
                <div class="border border-gray-200 border-primary/10 bg-white rounded-lg overflow-hidden"> <button
                        class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
                        Can I Move My Existing WordPress Website to Managed Hosting? <i
                            class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Yes, you can migrate an existing
                        WordPress website to managed hosting without rebuilding it. CloudCareHost also provides free
                        migration assistance to make the transfer easier.</div>
                </div>
            </div>
        </div>
    </section> <!-- Schema Markup --> @push('schema')
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "FAQPage",
          "mainEntity": [
            {
              "@@type": "Question",
              "name": "What Is Managed WordPress Hosting?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Managed WordPress hosting is a service where the provider handles key technical tasks for your WordPress website. This includes updates, security, backups, performance management, and hosting support."
              }
            },
            {
              "@@type": "Question",
              "name": "Is Managed WordPress Hosting Worth It?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes, especially for businesses and growing websites that do not want to manage hosting tasks themselves. It saves time while providing a more secure, maintained, and performance-focused WordPress environment."
              }
            },
            {
              "@@type": "Question",
              "name": "What Is the Difference Between Managed WordPress Hosting and Shared Hosting?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Managed WordPress hosting is built specifically for WordPress and includes more hands-on management and support. Shared hosting is a general hosting service where website owners typically handle more maintenance themselves."
              }
            },
            {
              "@@type": "Question",
              "name": "Is Managed WordPress Hosting Good for WooCommerce?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. Managed WordPress hosting provides the performance, security, backups, and support that WooCommerce stores need. It is particularly useful for stores handling regular visitors, orders, and growing product catalogs."
              }
            },
            {
              "@@type": "Question",
              "name": "Can I Move My Existing WordPress Website to Managed Hosting?",
              "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes, you can migrate an existing WordPress website to managed hosting without rebuilding it. CloudCareHost also provides free migration assistance to make the transfer easier."
              }
            }
          ]
        }
    </script> @endpush <!-- Script for Dynamic Pricing & FAQs -->
    <script>
        // executing directly
        // FAQ Accordion
        const faqToggles = document.querySelectorAll('.faq-toggle');
        faqToggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                const content = toggle.nextElementSibling;
                const icon = toggle.querySelector('i');

                document.querySelectorAll('.faq-content').forEach(c => {
                    if (c !== content) c.classList.add('hidden');
                });
                document.querySelectorAll('.faq-toggle i').forEach(i => {
                    if (i !== icon) i.style.transform = 'rotate(0deg)';
                });

                content.classList.toggle('hidden');
                icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
            });
        });

        // Dynamic Pricing
        const billingBtns = document.querySelectorAll('.billing-btn');
        const planCards = document.querySelectorAll('.plan-card');

        function updatePrices(period) {
            billingBtns.forEach(btn => {
                if (btn.dataset.period === period) {
                    btn.classList.remove('text-gray-600', 'hover:text-gray-900');
                    btn.classList.add('bg-primary-hover', 'text-white');
                } else {
                    btn.classList.add('text-gray-600', 'hover:text-gray-900');
                    btn.classList.remove('bg-primary-hover', 'text-white');
                }
            });

            planCards.forEach(card => {
                const priceEl = card.querySelector('.plan-price');
                if (!priceEl) return;

                const monthlyPrice = parseFloat(priceEl.dataset.monthly);
                const periodPriceStr = priceEl.dataset[period];
                const descEl = card.querySelector('.plan-total');
                const origEl = card.querySelector('.original-price');
                const discountBadge = card.querySelector('.discount-badge');
                const discountVal = card.querySelector('.discount-percent');

                if (!periodPriceStr || periodPriceStr === "" || periodPriceStr === "0") {
                    priceEl.textContent = 'N/A';
                    if (descEl) descEl.textContent = 'Not offered';
                    if (origEl) origEl.classList.add('hidden');
                    if (discountBadge) discountBadge.classList.add('hidden');
                    return;
                }

                const periodPrice = parseFloat(periodPriceStr);
                const curr = priceEl.dataset.curr;

                let displayPrice = 0;
                let savings = 0;

                if (period === 'monthly') {
                    displayPrice = monthlyPrice;
                    descEl.textContent = 'Billed monthly';
                    origEl.classList.add('hidden');
                    discountBadge.classList.add('hidden');
                } else {
                    const activeButton = Array.from(billingBtns)
                        .find(button => button.dataset.period === period);
                    const months = Number(activeButton?.dataset.months) || 1;

                    displayPrice = periodPrice / months;
                    const normalTotal = monthlyPrice * months;
                    savings = ((normalTotal - periodPrice) / normalTotal) * 100;

                    descEl.textContent = `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;

                    if (savings > 0.01) {
                        origEl.textContent = `${curr}${normalTotal.toFixed(2)}`;
                        origEl.classList.remove('hidden');
                        discountVal.textContent = Math.round(savings);
                        discountBadge.classList.remove('hidden');
                    } else {
                        origEl.classList.add('hidden');
                        discountBadge.classList.add('hidden');
                    }
                }

                priceEl.textContent = curr + displayPrice.toFixed(2);
            });
        }

        billingBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                updatePrices(btn.dataset.period);
            });
        });

        document.querySelectorAll('.group').forEach(el => { el.addEventListener('click', function () { this.classList.toggle('is-active'); }); });
        const defaultBillingButton = Array.from(billingBtns)
            .find(button => button.dataset.defaultBillingCycle === 'true') || billingBtns[0];
        if (defaultBillingButton) updatePrices(defaultBillingButton.dataset.period);
    </script>
    @include('hosting.partials.collection-plans')
    </div>
</x-hosting-layout>
