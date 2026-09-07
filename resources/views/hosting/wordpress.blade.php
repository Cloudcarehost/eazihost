<x-hosting-layout title="Managed WordPress Hosting That Just Works"
    description="Fast, secure WordPress hosting with the technical work handled for you. CloudCareHost keeps your website optimized, protected, updated, and ready for your visitors.">
    @section('title', 'Managed WordPress Hosting That Just Works | CloudCareHost') @section('meta_description', 'Fast,
    secure WordPress hosting with the technical work handled for you. CloudCareHost keeps your website optimized,
    protected, updated, and ready for your visitors.') @section('meta_keywords', 'managed wordpress hosting, fast
        wordpress hosting, secure wordpress, woocommerce hosting, cloudcarehost') <style>
            html {
                scroll-behavior: smooth;
            }

            body {
                color: #111827;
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
        </style> @php
            $startingPrice = null;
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
            }
        @endphp <div class="blob-1"></div>
        <div class="blob-2"></div> <!-- 1. Hero Section -->
        <section class="bg-white pt-6 lg:pt-16 pb-10 sm:pb-12 lg:pb-16 relative overflow-hidden">
            <div
                class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-12 lg:mt-0">
                <div>
                    <h1 class="text-4xl lg:text-5xl font-bold font-poppins mb-6 text-gray-900 leading-tight"> <span
                            class="gradient-text">Managed WordPress Hosting</span> That Just Works </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed"> Fast, secure WordPress hosting with the technical
                        work handled for you. CloudCareHost keeps your website optimized, protected, updated, and ready for
                        your visitors. </p>
                    <ul class="feature-list text-gray-700 mb-8 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                        <li>Fully Managed WordPress</li>
                        <li>Free SSL & Daily Backups</li>
                        <li>Performance-Optimised Servers</li>
                        <li>Expert WordPress Support</li>
                    </ul>
                    @if ($startingPrice !== null)
                        <div class="mb-8" data-hosting-starting-price> <span
                                class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting
                                From</span>
                            <div class="text-4xl font-extrabold text-gray-900 font-poppins"> <span
                                    data-starting-price-amount>{!! $currencyPrefix !!}{{ number_format($startingPrice, 2) }}</span><span
                                    class="text-lg text-gray-500 font-normal">/mo</span> </div>
                        </div>
                    @endif
                    <div class="flex flex-col sm:flex-row gap-4 items-center mt-12 lg:mt-0"> <a href="#plansData"
                            class="inline-block bg-primary hover:bg-primary text-gray-900 font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(168,85,247,0.3)] hover:shadow-[0_0_30px_rgba(168,85,247,0.6)] text-center w-full sm:w-auto">
                            Get Started Now </a> <span class="text-sm text-gray-600"><i
                                class="fas fa-check-circle text-primary mr-2"></i> Trusted by Businesses, Agencies &
                            Developers</span> </div>
                </div>
                <div class="relative flex w-full justify-center items-center mt-12 lg:mt-0">
                    <div class="absolute inset-0 bg-primary/10 blur-[80px] rounded-full"></div> <x-site-image
                        media-key="wordpress-hosting.hero.primary" id="hero"
                        class="relative z-10 w-full max-w-lg object-contain filter drop-shadow-[0_0_30px_rgba(168,85,247,0.2)] hover-lift"
                        loading="eager" />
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
        <section class="bg-white py-10 lg:py-24 relative z-10 overflow-hidden border-y border-gray-200/50">
            <div class="container mx-auto px-4 max-w-screen-xl relative z-10">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <span
                        class="inline-block py-1 px-3 rounded-full bg-blue-50 text-blue-600 font-bold text-xs uppercase tracking-wider mb-4 border border-gray-200 border-blue-100">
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
        <!-- 3. Plans Section -->-> <section id="plansData" class="py-10 lg:py-20 relative z-10"
            style="background-color:#f3f6fa;">
            <div class="container max-w-screen-xl mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold font-poppins mb-4 text-gray-900">Choose the Right Managed
                        WordPress Hosting Plan</h2>
                    <p class="text-gray-600 max-w-3xl mx-auto text-lg">Whether you’re launching a new website or managing
                        an established business, there’s a plan to match your needs. Pick the resources you need today and
                        scale comfortably as your website grows.</p>
                </div>
                <div class="flex justify-center mb-12">
                    <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
                        @include('components.billing-cycle-buttons') </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($data as $plan)
                        <div class="plan-card flex flex-col transform transition-all duration-300 {{ !empty($plan->is_featured) ? 'scale-105 z-10' : '' }} relative h-full"
                            data-plan="{{ $plan->slug2 ?? '' }}">
                            @if (!empty($plan->is_featured) && !empty($plan->badge_text))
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
                                    $features =
                                        isset($plan->features_json) && !empty($plan->features_json)
                                            ? json_decode($plan->features_json, true)
                                            : [];
                                @endphp
                                @if (is_array($features))
                                    @foreach ($features as $feature)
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
        <section class="bg-white py-10 lg:py-20 relative z-10 border-y border-primary/10">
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
        <section class="bg-white py-10 lg:py-20 relative z-10">
            <div class="container max-w-screen-xl mx-auto px-4">
                <div class="text-center mb-16"> <span
                        class="inline-block py-1 px-3 rounded-full bg-blue-50 text-blue-600 font-bold text-xs uppercase tracking-wider mb-4 border border-gray-200 border-blue-100">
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
        <section class="bg-white py-10 lg:py-24 relative z-10">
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
        <section class="bg-white py-10 lg:py-20 relative z-10">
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
                        <p class="text-gray-600 text-sm leading-relaxed">CloudCareHost aims to make hosting easier to
                            manage from day one. From free website migration to managed WordPress services and ongoing
                            support, the focus is on giving website owners a dependable place to host, manage, and grow
                            their WordPress websites.</p>
                    </div>
                </div>
            </div>
        </section> <!-- 8. Everything Your WordPress Website Needs -->
        <section class="bg-white py-10 lg:py-24 relative z-10 border-y border-gray-100 overflow-hidden">
            <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
                <div class="text-center mb-20 max-w-3xl mx-auto">
                    <span
                        class="inline-block py-1 px-3 rounded-full bg-blue-50 text-blue-600 font-bold text-xs uppercase tracking-wider mb-4 border border-gray-200 border-blue-100">
                        Complete Stack
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">Everything
                        Your WordPress Website Needs</h2>
                    <p class="text-gray-600 text-lg leading-relaxed">Good hosting is not just about having more features.
                        What matters is how those features work together to make your website faster, safer, easier to
                        manage, and more dependable.</p>
                </div>

                <div class="relative max-w-5xl mx-auto">
                    <!-- Central Line for Desktop, Left Line for Mobile -->
                    <div
                        class="absolute left-8 md:left-1/2 top-0 bottom-0 w-1 bg-gradient-to-b from-blue-100 via-blue-200 to-transparent transform md:-translate-x-1/2 rounded-full">
                    </div>

                    <div class="space-y-12">
                        <!-- Item 1 (Left on Desktop) -->
                        <div
                            class="flex flex-col md:flex-row items-start md:items-center justify-between w-full relative group">
                            <!-- Icon node -->
                            <div
                                class="absolute left-8 md:left-1/2 top-4 md:top-1/2 transform -translate-x-1/2 md:-translate-y-1/2 w-16 h-16 bg-white rounded-full border-4 border-blue-100 shadow-xl flex items-center justify-center z-10 group-hover:border-blue-500 group-hover:scale-110 transition-all duration-500">
                                <i class="fas fa-bolt text-2xl text-blue-600"></i>
                            </div>

                            <!-- Content Card -->
                            <div
                                class="w-full md:w-[45%] pl-24 md:pl-0 md:pr-16 text-left md:text-right group-hover:-translate-y-2 transition-transform duration-300">
                                <div
                                    class="bg-white p-8 rounded-3xl border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group-hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-shadow">
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-2">LiteSpeed &
                                        NVMe SSD</p>
                                    <h4 class="text-xl font-bold text-gray-900 mb-3">Lightning-Fast Website Performance
                                    </h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">Give your WordPress website a faster
                                        foundation with high-speed NVMe storage and LiteSpeed technology to load quickly and
                                        keep responsive.</p>
                                </div>
                            </div>
                            <div class="hidden md:block md:w-[45%]"></div>
                        </div>

                        <!-- Item 2 (Right on Desktop) -->
                        <div
                            class="flex flex-col md:flex-row-reverse items-start md:items-center justify-between w-full relative group">
                            <div
                                class="absolute left-8 md:left-1/2 top-4 md:top-1/2 transform -translate-x-1/2 md:-translate-y-1/2 w-16 h-16 bg-white rounded-full border-4 border-blue-100 shadow-xl flex items-center justify-center z-10 group-hover:border-blue-500 group-hover:scale-110 transition-all duration-500">
                                <i class="fas fa-shield-virus text-2xl text-blue-600"></i>
                            </div>
                            <div
                                class="w-full md:w-[45%] pl-24 md:pl-16 md:pr-0 text-left group-hover:-translate-y-2 transition-transform duration-300">
                                <div
                                    class="bg-white p-8 rounded-3xl border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group-hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-shadow">
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-2">Free SSL &
                                        Malware Protection</p>
                                    <h4 class="text-xl font-bold text-gray-900 mb-3">Advanced Security & Data Protection
                                    </h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">Protect connections and prevent
                                        threats before they become problems with robust safeguards that seamlessly layer
                                        over your website.</p>
                                </div>
                            </div>
                            <div class="hidden md:block md:w-[45%]"></div>
                        </div>

                        <!-- Item 3 (Left on Desktop) -->
                        <div
                            class="flex flex-col md:flex-row items-start md:items-center justify-between w-full relative group">
                            <div
                                class="absolute left-8 md:left-1/2 top-4 md:top-1/2 transform -translate-x-1/2 md:-translate-y-1/2 w-16 h-16 bg-white rounded-full border-4 border-blue-100 shadow-xl flex items-center justify-center z-10 group-hover:border-blue-500 group-hover:scale-110 transition-all duration-500">
                                <i class="fas fa-history text-2xl text-blue-600"></i>
                            </div>
                            <div
                                class="w-full md:w-[45%] pl-24 md:pl-0 md:pr-16 text-left md:text-right group-hover:-translate-y-2 transition-transform duration-300">
                                <div
                                    class="bg-white p-8 rounded-3xl border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group-hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-shadow">
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-2">Daily Backups
                                    </p>
                                    <h4 class="text-xl font-bold text-gray-900 mb-3">Reliable Backups & Easy Recovery</h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">An extra layer of protection against
                                        accidental changes or unexpected updates, ensuring a recent functional copy is
                                        always available.</p>
                                </div>
                            </div>
                            <div class="hidden md:block md:w-[45%]"></div>
                        </div>

                        <!-- Item 4 (Right on Desktop) -->
                        <div
                            class="flex flex-col md:flex-row-reverse items-start md:items-center justify-between w-full relative group">
                            <div
                                class="absolute left-8 md:left-1/2 top-4 md:top-1/2 transform -translate-x-1/2 md:-translate-y-1/2 w-16 h-16 bg-white rounded-full border-4 border-blue-100 shadow-xl flex items-center justify-center z-10 group-hover:border-blue-500 group-hover:scale-110 transition-all duration-500">
                                <i class="fas fa-globe text-2xl text-blue-600"></i>
                            </div>
                            <div
                                class="w-full md:w-[45%] pl-24 md:pl-16 md:pr-0 text-left group-hover:-translate-y-2 transition-transform duration-300">
                                <div
                                    class="bg-white p-8 rounded-3xl border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group-hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-shadow">
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-2">CDN & HTTP/3
                                    </p>
                                    <h4 class="text-xl font-bold text-gray-900 mb-3">Faster Content Delivery</h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">Deliver website content efficiently
                                        across different locations globally using modern connection speed protocols.</p>
                                </div>
                            </div>
                            <div class="hidden md:block md:w-[45%]"></div>
                        </div>

                        <!-- Item 5 (Left on Desktop) -->
                        <div
                            class="flex flex-col md:flex-row items-start md:items-center justify-between w-full relative group">
                            <div
                                class="absolute left-8 md:left-1/2 top-4 md:top-1/2 transform -translate-x-1/2 md:-translate-y-1/2 w-16 h-16 bg-white rounded-full border-4 border-blue-100 shadow-xl flex items-center justify-center z-10 group-hover:border-blue-500 group-hover:scale-110 transition-all duration-500">
                                <i class="fas fa-microchip text-2xl text-blue-600"></i>
                            </div>
                            <div
                                class="w-full md:w-[45%] pl-24 md:pl-0 md:pr-16 text-left md:text-right group-hover:-translate-y-2 transition-transform duration-300">
                                <div
                                    class="bg-white p-8 rounded-3xl border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group-hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-shadow">
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-2">Redis Object
                                        Cache</p>
                                    <h4 class="text-xl font-bold text-gray-900 mb-3">Smarter Performance Optimisation</h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">Reduce unnecessary database work and
                                        speed up repeated requests to help dynamic WordPress websites respond more
                                        efficiently.</p>
                                </div>
                            </div>
                            <div class="hidden md:block md:w-[45%]"></div>
                        </div>

                        <!-- Item 6 (Right on Desktop) -->
                        <div
                            class="flex flex-col md:flex-row-reverse items-start md:items-center justify-between w-full relative group">
                            <div
                                class="absolute left-8 md:left-1/2 top-4 md:top-1/2 transform -translate-x-1/2 md:-translate-y-1/2 w-16 h-16 bg-white rounded-full border-4 border-blue-100 shadow-xl flex items-center justify-center z-10 group-hover:border-blue-500 group-hover:scale-110 transition-all duration-500">
                                <i class="fas fa-code text-2xl text-blue-600"></i>
                            </div>
                            <div
                                class="w-full md:w-[45%] pl-24 md:pl-16 md:pr-0 text-left group-hover:-translate-y-2 transition-transform duration-300">
                                <div
                                    class="bg-white p-8 rounded-3xl border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group-hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-shadow">
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-2">Modern PHP &
                                        MariaDB</p>
                                    <h4 class="text-xl font-bold text-gray-900 mb-3">Modern Development Environment</h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">Run your WordPress website on a modern
                                        software stack with current support and reliable database technologies naturally
                                        built-in.</p>
                                </div>
                            </div>
                            <div class="hidden md:block md:w-[45%]"></div>
                        </div>

                        <!-- Item 7 (Left on Desktop) -->
                        <div
                            class="flex flex-col md:flex-row items-start md:items-center justify-between w-full relative group">
                            <div
                                class="absolute left-8 md:left-1/2 top-4 md:top-1/2 transform -translate-x-1/2 md:-translate-y-1/2 w-16 h-16 bg-white rounded-full border-4 border-blue-100 shadow-xl flex items-center justify-center z-10 group-hover:border-blue-500 group-hover:scale-110 transition-all duration-500">
                                <i class="fas fa-cogs text-2xl text-blue-600"></i>
                            </div>
                            <div
                                class="w-full md:w-[45%] pl-24 md:pl-0 md:pr-16 text-left md:text-right group-hover:-translate-y-2 transition-transform duration-300">
                                <div
                                    class="bg-white p-8 rounded-3xl border border-gray-200 border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] group-hover:shadow-[0_8px_30px_rgb(20,110,245,0.12)] transition-shadow">
                                    <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-2">Management
                                        Tools</p>
                                    <h4 class="text-xl font-bold text-gray-900 mb-3">Simple Website Management</h4>
                                    <p class="text-gray-600 leading-relaxed text-sm">Manage important hosting and website
                                        tasks from a familiar control panel. Make everyday administration drastically
                                        simpler.</p>
                                </div>
                            </div>
                            <div class="hidden md:block md:w-[45%]"></div>
                        </div>

                    </div>
                </div>

                <div
                    class="mt-20 text-center max-w-3xl mx-auto bg-blue-50 p-8 rounded-3xl border border-gray-200 border-blue-100 shadow-sm relative overflow-hidden">
                    <h4 class="text-2xl font-bold text-gray-900 mb-3 relative z-10">Built for Reliable Website Delivery
                    </h4>
                    <p class="text-gray-700 text-lg relative z-10">From storing data to delivering pages to visitors, each
                        part of the hosting environment consistently works toward the same goal: a fast, accessible
                        WordPress website.</p>
                    <i
                        class="fab fa-wordpress text-9xl text-blue-500/10 absolute -right-4 -bottom-4 z-0 pointer-events-none transform -rotate-12"></i>
                </div>
            </div>
        </section>

        <!-- 9. Managed vs Shared -->
        <section class="bg-white py-10 lg:py-20 relative z-10">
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
                                <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Resources & environment optimised
                                    for WordPress</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-gray-900 font-medium">Server Environment</td>
                                <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">General-purpose hosting environment
                                </td>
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
                                <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Advanced caching options
                                    available</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-gray-900 font-medium">Technical Support</td>
                                <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">General hosting support</td>
                                <td class="px-6 py-4 bg-primary/5 font-bold text-primary">WordPress-focused hosting
                                    assistance</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-gray-900 font-medium">Scalability</td>
                                <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Best for smaller, lower-traffic
                                    websites</td>
                                <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Better suited to growing
                                    WordPress websites</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-gray-900 font-medium">Ease of Management</td>
                                <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">More hands-on management</td>
                                <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Less technical work for the
                                    website owner</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-gray-900 font-medium">Best For</td>
                                <td class="px-6 py-4 bg-primary/5 backdrop-blur-lg">Personal sites, blogs & smaller
                                    websites</td>
                                <td class="px-6 py-4 bg-primary/5 font-bold text-primary">Businesses, agencies, stores &
                                    growing websites</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section> <!-- 10. Performance Optimisation & 11. Security -->
        <section class="bg-white py-10 lg:py-24 relative z-10 border-t border-gray-100 overflow-hidden">
            <div class="container max-w-screen-xl mx-auto px-4 relative z-10">

                <!-- Top Title -->
                <div class="text-center mb-16 max-w-3xl mx-auto">
                    <span
                        class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 font-bold text-xs uppercase tracking-wider mb-4 border border-gray-200 border-indigo-100">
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
                                        Performance Optimisation<br><span class="text-blue-600">For Faster Websites</span>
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
                                <h4 class="font-bold text-sm mb-2 flex items-center gap-2"><i
                                        class="fas fa-chart-line"></i> Performance Visitors Can Feel</h4>
                                <p class="text-xs text-blue-100 leading-relaxed font-medium">Better INP and LCP metrics
                                    mean smoother browsing. Website speed heavily impacts user engagement, trust, and even
                                    SEO rankings.</p>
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
                                class="md:col-span-2 md:row-span-2 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-8 shadow-xl text-white relative overflow-hidden group hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-600/20 transition-all flex flex-col justify-end">
                                <div
                                    class="absolute -right-4 -bottom-4 opacity-[0.08] transform group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-700">
                                    <i class="fas fa-history text-9xl"></i>
                                </div>
                                <div
                                    class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-xl mb-auto relative z-10">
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
                                    <p class="text-xs text-gray-500 leading-relaxed">Instantly identifies availability
                                        drops and performance bottlenecks around the clock.</p>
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
                                class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-50 border border-gray-200 border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-wider mb-6 shadow-sm">
                                <i class="fas fa-magic"></i> Hands-Off Management
                            </div>
                            <h2 class="text-3xl lg:text-4xl font-bold mb-6 font-poppins text-gray-900 leading-tight">A
                                Fully Managed <span class="text-blue-600">WordPress Experience</span></h2>
                            <p class="text-gray-600 mb-8 leading-relaxed text-lg">WordPress gives you plenty of control,
                                but you should not have to spend every week maintaining the technical side of your website.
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
                                <p class="text-sm text-gray-500 leading-relaxed">Keep a close eye on the hosting
                                    environment so potential issues do not simply sit unnoticed.</p>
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

                <!-- Migration (VPS Page Style) -->
                <div
                    class="bg-white border border-gray-200 border-gray-100 rounded-[2.5rem] p-8 md:p-12 lg:p-16 flex flex-col md:flex-row items-center gap-12 lg:gap-16 shadow-[0_8px_30px_rgb(0,0,0,0.05)] relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(20,110,245,0.08)] transition-all">
                    <div class="md:w-1/2 relative z-10">
                        <span
                            class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-green-50 text-green-600 font-bold text-xs uppercase tracking-wider mb-6 border border-gray-200 border-green-100 shadow-sm">
                            <i class="fas fa-truck-moving"></i> Seamless Transition
                        </span>
                        <h3 class="text-4xl lg:text-5xl font-bold mb-6 text-gray-900 font-poppins">Free WordPress Migration
                        </h3>
                        <p class="text-gray-600 text-lg mb-8 leading-relaxed max-w-lg">Moving a website should not feel
                            like starting from scratch. Our migration specialists handle the transfer process carefully. We
                            migrate files, database, and configuration natively with zero downtime.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-4 text-sm text-blue-600 font-bold mb-10">
                            <div class="flex items-center mt-12 lg:mt-0"><i class="far fa-check-circle mr-3 text-lg"></i>
                                File & Database transfer</div>
                            <div class="flex items-center mt-12 lg:mt-0"><i class="far fa-check-circle mr-3 text-lg"></i>
                                Environment optimization</div>
                            <div class="flex items-center mt-12 lg:mt-0"><i class="far fa-check-circle mr-3 text-lg"></i>
                                Post-migration testing</div>
                            <div class="flex items-center mt-12 lg:mt-0"><i class="far fa-check-circle mr-3 text-lg"></i>
                                Absolutely Zero downtime</div>
                        </div>
                        <a href="#plansData"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-8 rounded-xl transition-all shadow-lg hover:shadow-blue-600/30 hover:-translate-y-1">
                            Migrate Your Website <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <!-- Right Image / Graphics -->
                    <div class="md:w-1/2 flex justify-center md:justify-end relative z-10 w-full">
                        <div class="relative w-full max-w-[450px]">
                            <!-- Background abstract block -->
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-blue-50 to-blue-100 rounded-[2rem] transform translate-x-6 translate-y-6 -z-10 border border-gray-200 border-blue-200 group-hover:translate-x-8 group-hover:translate-y-8 transition-transform duration-500">
                            </div>
                            <!-- Hero Image -->
                            <div
                                class="w-full h-[320px] lg:h-[350px] bg-white rounded-[2rem] border-[6px] border-white shadow-xl flex items-center justify-center overflow-hidden">
                                <x-site-image media-key="wordpress-hosting.migration.primary" id="migration"
                                    class="w-full h-full object-contain p-6 hover:scale-105 transition-transform duration-700" />
                            </div>
                            <!-- Floating Badge -->
                            <div class="absolute -left-6 lg:-left-12 top-1/2 transform -translate-y-1/2 bg-white border border-gray-200 border-gray-100 p-4 lg:p-5 rounded-2xl shadow-2xl flex items-center gap-4 animate-bounce hover:scale-105 transition-transform"
                                style="animation-duration: 4s;">
                                <div
                                    class="w-12 h-12 lg:w-14 lg:h-14 bg-green-50 border-2 border-green-500 rounded-full flex items-center justify-center text-green-500 text-xl lg:text-2xl">
                                    <i class="fas fa-check"></i></div>
                                <div>
                                    <div class="text-gray-900 text-sm lg:text-base font-bold">Migration</div>
                                    <div class="text-gray-500 text-xs lg:text-sm font-medium">Completed</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 14. Is Managed WordPress Hosting Right for You? -->
        <section class="bg-white py-10 lg:py-24 relative z-10 border-t border-gray-100 overflow-hidden">
            <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
                <div class="text-center mb-16 max-w-3xl mx-auto">
                    <h2 class="text-4xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">Is Managed
                        WordPress Hosting Right for You?</h2>
                    <p class="text-gray-600 text-lg leading-relaxed">Managed WordPress hosting makes sense when your
                        website matters enough that you'd rather not spend time maintaining the hosting environment
                        yourself.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Role 1 -->
                    <div
                        class="group relative rounded-[2.5rem] overflow-hidden bg-gray-900 h-[340px] flex items-end shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <x-site-image media-key="wordpress-hosting.audiences.bloggers" id="audiences"
                            class="absolute inset-0 w-full h-full object-contain p-8 opacity-70 group-hover:opacity-90 group-hover:scale-105 transition-all duration-700" />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
                        <div
                            class="relative z-10 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl mb-5 shadow-lg group-hover:bg-blue-500 transition-colors">
                                <i class="fas fa-pen-nib"></i></div>
                            <h3 class="text-3xl font-bold text-white mb-2 font-poppins drop-shadow-md">Bloggers</h3>
                            <p
                                class="text-gray-300 text-sm leading-relaxed opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 transition-opacity duration-300 delay-100">
                                Spend profoundly more time writing and publishing instead of dealing with updates, backups,
                                and hosting maintenance.</p>
                        </div>
                    </div>

                    <!-- Role 2 -->
                    <div
                        class="group relative rounded-[2.5rem] overflow-hidden bg-gray-900 h-[340px] flex items-end shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <x-site-image media-key="wordpress-hosting.audiences.small-businesses"
                            class="absolute inset-0 w-full h-full object-contain p-8 opacity-70 group-hover:opacity-90 group-hover:scale-105 transition-all duration-700" />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
                        <div
                            class="relative z-10 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl mb-5 shadow-lg group-hover:bg-blue-500 transition-colors">
                                <i class="fas fa-store"></i></div>
                            <h3 class="text-3xl font-bold text-white mb-2 font-poppins drop-shadow-md">Small Businesses
                            </h3>
                            <p
                                class="text-gray-300 text-sm leading-relaxed opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 transition-opacity duration-300 delay-100">
                                Your website drives crucial enquiries and appointments. We consistently keep the technical
                                side completely under robust control.</p>
                        </div>
                    </div>

                    <!-- Role 3 -->
                    <div
                        class="group relative rounded-[2.5rem] overflow-hidden bg-gray-900 h-[340px] flex items-end shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <x-site-image media-key="wordpress-hosting.audiences.agencies"
                            class="absolute inset-0 w-full h-full object-contain p-8 opacity-70 group-hover:opacity-90 group-hover:scale-105 transition-all duration-700" />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
                        <div
                            class="relative z-10 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl mb-5 shadow-lg group-hover:bg-blue-500 transition-colors">
                                <i class="fas fa-building"></i></div>
                            <h3 class="text-3xl font-bold text-white mb-2 font-poppins drop-shadow-md">Agencies</h3>
                            <p
                                class="text-gray-300 text-sm leading-relaxed opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 transition-opacity duration-300 delay-100">
                                Simplify massive routine administration and get a much more consistent environment for
                                multiple client WordPress projects rapidly.</p>
                        </div>
                    </div>

                    <!-- Role 4 -->
                    <div
                        class="group relative rounded-[2.5rem] overflow-hidden bg-gray-900 h-[340px] flex items-end shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <x-site-image media-key="wordpress-hosting.audiences.developers"
                            class="absolute inset-0 w-full h-full object-contain p-8 opacity-70 group-hover:opacity-90 group-hover:scale-105 transition-all duration-700" />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
                        <div
                            class="relative z-10 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl mb-5 shadow-lg group-hover:bg-blue-500 transition-colors">
                                <i class="fas fa-code"></i></div>
                            <h3 class="text-3xl font-bold text-white mb-2 font-poppins drop-shadow-md">Developers</h3>
                            <p
                                class="text-gray-300 text-sm leading-relaxed opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 transition-opacity duration-300 delay-100">
                                Developers effectively need robust room to natively build. We seamlessly take care of
                                operations while leaving you direct full control.</p>
                        </div>
                    </div>

                    <!-- Role 5 -->
                    <div
                        class="group relative rounded-[2.5rem] overflow-hidden bg-gray-900 h-[340px] flex items-end shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <x-site-image media-key="wordpress-hosting.audiences.stores"
                            class="absolute inset-0 w-full h-full object-contain p-8 opacity-70 group-hover:opacity-90 group-hover:scale-105 transition-all duration-700" />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
                        <div
                            class="relative z-10 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl mb-5 shadow-lg group-hover:bg-blue-500 transition-colors">
                                <i class="fas fa-shopping-cart"></i></div>
                            <h3 class="text-3xl font-bold text-white mb-2 font-poppins drop-shadow-md">WooCommerce</h3>
                            <p
                                class="text-gray-300 text-sm leading-relaxed opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 transition-opacity duration-300 delay-100">
                                Intensive online stores undeniably need significantly dependable performance. We flawlessly
                                provide the exact uncompromising security required.</p>
                        </div>
                    </div>

                    <!-- Role 6 -->
                    <div
                        class="group relative rounded-[2.5rem] overflow-hidden bg-gray-900 h-[340px] flex items-end shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                        <x-site-image media-key="wordpress-hosting.audiences.enterprises"
                            class="absolute inset-0 w-full h-full object-contain p-8 opacity-70 group-hover:opacity-90 group-hover:scale-105 transition-all duration-700" />
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>
                        <div
                            class="relative z-10 p-8 w-full transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <div
                                class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-2xl mb-5 shadow-lg group-hover:bg-blue-500 transition-colors">
                                <i class="fas fa-city"></i></div>
                            <h3 class="text-3xl font-bold text-white mb-2 font-poppins drop-shadow-md">Enterprises</h3>
                            <p
                                class="text-gray-300 text-sm leading-relaxed opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100 transition-opacity duration-300 delay-100">
                                Acutely reduce day-to-day operational workload while gracefully providing a deeply
                                structured environment perfectly suited for heavily loaded important websites.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 15. Managed WordPress Hosting for Every Website Type (Sticky Magazine Layout) -->
        <section class="bg-gray-50 py-10 lg:py-24 relative z-10 border-y border-gray-200/50 overflow-hidden">
            <div
                class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-blue-100/40 via-transparent to-transparent pointer-events-none">
            </div>

            <div class="container max-w-screen-xl mx-auto px-4 relative z-10">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                    <!-- Left Sticky Sidebar (Image & Info) -->
                    <div class="lg:col-span-5 lg:sticky top-28 space-y-8">
                        <div>
                            <h2 class="text-4xl font-bold font-poppins text-gray-900 mb-6 leading-tight">Managed WordPress
                                Hosting <span class="text-blue-600 block mt-2 text-3xl">for Every Website Type</span></h2>
                            <p class="text-gray-600 text-lg leading-relaxed">Different websites precisely have utterly
                                different priorities. CloudCareHost inherently provides a managed WordPress ecosystem
                                customized to heavily absolutely support diverse, massively high-performance rigid
                                requirements.</p>
                        </div>

                        <!-- Premium Image Container -->
                        <div
                            class="relative w-full h-[400px] lg:h-[500px] rounded-[2.5rem] p-3 bg-white shadow-xl shadow-blue-900/5 border border-gray-200 border-gray-100 z-10 transform hover:scale-[1.02] transition-transform duration-700">
                            <div
                                class="absolute inset-0 bg-blue-600 rounded-[2.5rem] transform -rotate-3 scale-[0.98] -z-10 opacity-10">
                            </div>
                            <x-site-image media-key="wordpress-hosting.use-cases.primary" id="use-cases"
                                class="w-full h-full object-contain p-6 rounded-[2rem]" />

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
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">WooCommerce
                                        Hosting</h3>
                                    <i
                                        class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                                </div>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                    <div class="overflow-hidden">
                                        <div class="pt-4 pb-2">
                                            <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">WooCommerce
                                                websites immensely need a highly resilient hosting environment that can
                                                reliably elegantly handle dynamic shopping carts, aggressive checkout
                                                processes, and consistently intense database activity.</p>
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
                                            <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">A business
                                                website is frequently exclusively the first vital contact point. It reliably
                                                comprehensively needs to intelligently load properly and unquestionably
                                                reliably remain entirely rapidly fully constantly available instantly.</p>
                                            <span
                                                class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">A
                                                Reliable Home for Business</span>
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
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">Hosting for Blogs
                                        & Agencies</h3>
                                    <i
                                        class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                                </div>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                    <div class="overflow-hidden">
                                        <div class="pt-4 pb-2">
                                            <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">For highly
                                                impactful bloggers and deeply intricate agencies, a masterfully actively
                                                rigorously efficiently completely managed complex environment completely
                                                vastly comprehensively expertly significantly inherently reliably handles
                                                routine background maintenance.</p>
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
                                <i class="fas fa-project-diagram"></i></div>
                            <div class="w-full pt-2">
                                <div class="flex items-center justify-between w-full">
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">High-Traffic &
                                        Enterprise</h3>
                                    <i
                                        class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                                </div>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                    <div class="overflow-hidden">
                                        <div class="pt-4 pb-2">
                                            <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Extremely
                                                intensely absolutely exceptionally heavily immense vastly fiercely radically
                                                fundamentally completely fiercely comprehensively large sharply immensely
                                                incredibly remarkably uniquely deeply visitor spikes incredibly thoroughly
                                                completely hugely fully extensively vastly rigorously effectively profoundly
                                                put immense pressure on websites.</p>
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
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 font-poppins">LMS & Portfolio
                                        Hosting</h3>
                                    <i
                                        class="fas fa-chevron-down text-gray-300 lg:group-hover:text-blue-500 group-[.is-active]:text-blue-500 transform rotate-0 lg:group-hover:rotate-180 group-[.is-active]:rotate-180 transition-transform duration-500"></i>
                                </div>
                                <div
                                    class="grid grid-rows-[0fr] lg:group-hover:grid-rows-[1fr] group-[.is-active]:grid-rows-[1fr] transition-[grid-template-rows] duration-500 opacity-0 lg:group-hover:opacity-100 group-[.is-active]:opacity-100">
                                    <div class="overflow-hidden">
                                        <div class="pt-4 pb-2">
                                            <p class="text-gray-600 leading-relaxed mb-4 text-sm md:text-base">Logged-in
                                                significantly highly profoundly deeply massively specifically explicitly
                                                reliably accurately effectively exclusively perfectly rapidly specifically
                                                securely correctly strongly exactly effectively intensely greatly distinctly
                                                users deeply uniquely precisely thoroughly incredibly reliably accurately
                                                absolutely explicitly thoroughly intensely inherently vastly extensively
                                                uniquely accessing intensely profoundly exactly precisely flawlessly heavily
                                                correctly rapidly perfectly carefully entirely perfectly absolutely.</p>
                                            <span
                                                class="inline-block text-xs font-bold text-blue-600 uppercase tracking-wider bg-blue-50 px-4 py-1.5 rounded-full border border-gray-200 border-blue-100">Learning
                                                Platforms & Media</span>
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
        <section class="bg-white py-10 lg:py-20 relative z-10">
            <div class="container max-w-screen-xl mx-auto px-4 relative z-10 text-center">
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 border border-gray-200 border-primary/20 text-primary text-sm font-bold uppercase tracking-wider mb-6 shadow-lg shadow-purple-500/10">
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
        <section class="bg-white py-16 relative z-10 border-y border-primary/10">
            <div class="container max-w-screen-xl mx-auto px-4">
                <div
                    class="bg-primary/5 backdrop-blur-lg border border-gray-200 border-primary/20 rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center gap-8 shadow-2xl relative overflow-hidden">
                    <div class="absolute inset-0 bg-primary/5"></div>
                    <div class="md:w-2/3 relative z-10">
                        <h2 class="text-3xl font-bold mb-4 font-poppins text-gray-900">Choose Your Data Center</h2>
                        <h3 class="text-xl font-bold text-primary mb-2">Global Data Centers for Faster WordPress
                            Performance</h3>
                        <p class="text-gray-700 text-sm mb-6 leading-relaxed max-w-2xl">Host your WordPress website closer
                            to your audience with data centers in <span class="text-primary font-bold">New York
                                (USA)</span>, <span class="text-primary font-bold">London (UK)</span>, <span
                                class="text-primary font-bold">Singapore</span>, and <span
                                class="text-primary font-bold">Mumbai (India)</span>. A nearby location can help reduce
                            latency and improve website responsiveness, backed by high-speed connectivity, redundant power
                            and networking, and high-availability infrastructure.</p>
                        <div class="flex flex-wrap gap-4"> <span
                                class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold border border-gray-200 border-primary/30">New
                                York, USA</span> <span
                                class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold border border-gray-200 border-primary/30">London,
                                UK</span> <span
                                class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold border border-gray-200 border-primary/30"><span
                                    class="text-primary font-bold">Singapore</span> <span
                                    class="bg-blue-50 text-primary px-3 py-1 rounded text-xs font-bold border border-gray-200 border-primary/30">Mumbai,
                                    India</span> </div>
                    </div>
                    <div class="md:w-1/3 flex justify-center opacity-80 relative z-10"> <i
                            class="fas fa-globe-americas text-[10rem] text-primary/20"></i> </div>
                </div>
            </div>
        </section> <!-- 18. Testimonials -->
        <section class="bg-white py-10 lg:py-20 relative z-10">
            <div class="container max-w-screen-xl mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold mb-4 font-poppins text-gray-900">What Our Customers Say</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Good hosting is important, but good support makes a
                        real difference when something goes wrong. Here’s what customers have to say about their experience
                        with CloudCareHost.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"> <!-- Review 1 -->
                    <div
                        class="border border-gray-200 border-primary/10 bg-white p-6 rounded-xl flex flex-col relative overflow-hidden">
                        <div class="flex text-primary mb-4 text-xs"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="text-gray-600 text-sm italic mb-6 flex-grow">“I’ve been using CloudCareHost for my
                            website and the service has been good so far. The support team is quick to respond on chat and
                            they helped me sort out my issue without making things complicated.”</p>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">Rahul M.</h4>
                        </div>
                    </div> <!-- Review 2 -->
                    <div
                        class="border border-gray-200 border-primary/10 bg-white p-6 rounded-xl flex flex-col relative overflow-hidden">
                        <div class="flex text-primary mb-4 text-xs"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="text-gray-600 text-sm italic mb-6 flex-grow">“The support has been really helpful. I had
                            a problem with my WordPress website and contacted the team through chat. They checked it and
                            helped me fix it quite quickly. Good service overall.”</p>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">Omar K.</h4>
                        </div>
                    </div> <!-- Review 3 -->
                    <div
                        class="border border-gray-200 border-primary/10 bg-white p-6 rounded-xl flex flex-col relative overflow-hidden">
                        <div class="flex text-primary mb-4 text-xs"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="text-gray-600 text-sm italic mb-6 flex-grow">“I moved my website to CloudCareHost
                            recently and the process was quite smooth. I’ve also contacted support a couple of times and
                            they have been quick and helpful each time. Happy with the service.”</p>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">James T.</h4>
                        </div>
                    </div> <!-- Review 4 -->
                    <div
                        class="border border-gray-200 border-primary/10 bg-white p-6 rounded-xl flex flex-col relative overflow-hidden">
                        <div class="flex text-primary mb-4 text-xs"><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i></div>
                        <p class="text-gray-600 text-sm italic mb-6 flex-grow">“What I like most is the support. Whenever I
                            have a hosting problem, I can just open the chat and get help. The team understands the issue
                            and doesn’t make you wait around for a simple solution.”</p>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">Priya S.</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section> <!-- 19. Contact Our Team (Common) -->
        <section class="bg-white py-16 relative z-10 border-t border-primary/10">
            <div class="container max-w-screen-xl mx-auto px-4">
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-3xl font-bold mb-4 font-poppins text-gray-900">Contact Our Team</h2>
                    <p class="text-gray-600 text-sm mb-8">Every project has unique requirements, and our team is here to
                        help you choose the right solution. Whether you need hosting advice, migration assistance, or a
                        custom setup, we'll guide you every step of the way.</p>
                    <div class="flex flex-wrap justify-center gap-6 mb-8"> <a href="mailto:support@cloudcarehost.com"
                            class="flex items-center gap-2 text-gray-900 bg-white hover:bg-gray-700 px-6 py-3 rounded-full transition-colors border border-gray-200"><i
                                class="fas fa-envelope text-primary"></i> support@cloudcarehost.com</a> <button
                            onclick="window.Tawk_API ? Tawk_API.toggle() : false"
                            class="flex items-center gap-2 text-gray-900 bg-primary hover:bg-primary px-6 py-3 rounded-full transition-colors font-bold shadow-lg shadow-primary/30"><i
                                class="fas fa-comments"></i> 24/7 Live Chat</button> </div>
                </div>
            </div>
        </section> <!-- 20. FAQ Section -->
        <section class="bg-white py-10 lg:py-20 relative z-10">
            <div class="container max-w-screen-md mx-auto px-4">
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
                            particularly useful for stores handling regular visitors, orders, and growing product
                            catalogues.</div>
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
            "text": "Yes. Managed WordPress hosting provides the performance, security, backups, and support that WooCommerce stores need. It is particularly useful for stores handling regular visitors, orders, and growing product catalogues."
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
    </script>
        @endpush <!-- Script for Dynamic Pricing & FAQs -->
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
                    icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' :
                        'rotate(180deg)';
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

            document.querySelectorAll('.group').forEach(el => {
                el.addEventListener('click', function() {
                    this.classList.toggle('is-active');
                });
            });
            const defaultBillingButton = document.querySelector('[data-default-billing-cycle="true"]') ||
                billingBtns[0];
            if (defaultBillingButton) updatePrices(defaultBillingButton.dataset.period);
        </script>
        @include('hosting.partials.collection-plans')
    </x-hosting-layout>
