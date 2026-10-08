<x-user-layout>
<!-- cch-page-presentation:v2 -->
    @section('title', 'Buy SSL Certificate | Secure Your Website with HTTPS - CloudCareHost')
    @section('meta_description', 'Protect your website data, enable HTTPS, and give visitors confidence with SSL certificates from CloudCareHost.')
    @section('meta_keywords', 'buy ssl certificate, website ssl security, ssl for website, https ssl certificate, affordable ssl certificates, wildcard ssl, trusted ssl provider')

    <link rel="stylesheet" href="{{ asset('css/service-page-spacing.css') }}?v=20261004">
    <div class="cch-ssl-page cch-spacing-page">
    <!-- Hero Section -->
    <section class="relative bg-white text-gray-900 overflow-hidden pt-4 pb-16 lg:pt-8 lg:pb-24">
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div class="hosting-hero-copy max-w-2xl text-left">
                    <h1 class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span>Secure Your Website</h1>
                    <h2 class="text-4xl md:text-6xl font-bold font-poppins mb-6 leading-tight text-gray-900">
                        SSL Certificates for Secure Websites
                    </h2>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Protect website data, enable HTTPS, and give visitors confidence with SSL certificates from CloudCareHost. Secure connections help keep sensitive information encrypted while displaying the HTTPS padlock that visitors expect from a trustworthy website.
                    </p>
                    <div class="hosting-hero-actions flex flex-wrap justify-center gap-4">
                        <a href="#plans-section" class="bg-primary hover:bg-primary-hover text-white px-8 py-4 rounded-lg font-bold transition-all duration-300 transform hover:-translate-y-1 shadow-lg shadow-primary/30 flex items-center">
                            Get SSL Certificate <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="flex justify-center lg:justify-end relative">
                    <div class="relative w-full max-w-md xl:max-w-lg">
                        <x-site-image media-key="ssl.hero.primary" id="hero" class="relative z-10 w-full h-auto object-contain" loading="eager" width="1448" height="1086">
                            <img src="{{ asset('images/ssl-human-hero-v2.webp') }}" srcset="{{ asset('images/ssl-human-hero-v2.webp') }} 800w, {{ asset('images/ssl-human-hero-v2@2x.webp') }} 1448w" sizes="(min-width: 1024px) 512px, 90vw" alt="Security professional helping protect a website with SSL encryption" id="hero" width="1448" height="1086" class="relative z-10 w-full h-auto object-contain" loading="eager" decoding="async" fetchpriority="high">
                        </x-site-image>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Section -->
    <section class="py-12 bg-white relative z-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
                <div class="flex flex-col items-center text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-sky-50 text-sky-500 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-sky-500 group-hover:text-white transition-all duration-300 shadow-sm">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 leading-tight">Strong Website<br>Encryption</h3>
                </div>
                <div class="flex flex-col items-center text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-green-500 group-hover:text-white transition-all duration-300 shadow-sm">
                        <i class="fas fa-lock text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 leading-tight">HTTPS<br>Security</h3>
                </div>
                <div class="flex flex-col items-center text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-purple-500 group-hover:text-white transition-all duration-300 shadow-sm">
                        <i class="fas fa-bolt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 leading-tight">Easy<br>Installation</h3>
                </div>
                <div class="flex flex-col items-center text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-orange-500 group-hover:text-white transition-all duration-300 shadow-sm">
                        <i class="fas fa-user-shield text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 leading-tight">Protect<br>Customer Data</h3>
                </div>
                <div class="flex flex-col items-center text-center group">
                    <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300 shadow-sm">
                        <i class="fas fa-headset text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 leading-tight">Expert<br>Support</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Plans Section -->
    <section id="plans-section" class="py-24 bg-white relative scroll-mt-20" style="background-color: #ffffff !important;">
        <div class="container mx-auto px-6 max-w-screen-xl">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6">Choose the Right SSL Certificate</h2>
                <p class="text-lg text-gray-600">Choose the right SSL certificate for your website's security and validation needs. Compare our plans to find the best option for your website.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
                @foreach($data as $plan)
                <div class="plan-card bg-white rounded-2xl p-6 shadow-md hover:shadow-xl shadow-gray-200/50 transition-all duration-300 border border-gray-100 flex flex-col relative {{ !empty($plan->is_featured) ? 'mt-3 lg:mt-0' : '' }}" data-plan="{{ $plan->slug2 ?? '' }}">
                    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
                    <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 bg-primary text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-sm whitespace-nowrap z-20">{{ $plan->badge_text }}</div>
                    @endif
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
                    
                    <div class="plan-price-row flex items-baseline my-6">
                        <span class="plan-price text-5xl font-extrabold text-gray-900 tracking-tight" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span>
                        <span class="plan-price-suffix text-gray-500 font-medium ml-2 text-lg">/mo</span>
                    </div>
                    
                    <div class="discount-badge hidden mb-2 text-sm font-semibold text-green-600 bg-green-50 inline-block px-3 py-1 rounded-full w-max">Save <span class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%</div>
                    <p class="plan-total text-sm text-gray-500 font-medium mb-1" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
                    <div class="original-price text-sm text-gray-400 line-through mb-6" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
                    
                    <ul class="text-left space-y-4 mb-8 flex-1">
                        @php
                            $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                        @endphp
                        @if(is_array($features))
                            @foreach($features as $feature)
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-primary mt-1 mr-3"></i>
                                <span class="text-gray-700">{{ $feature }}</span>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                    
                    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="block w-full py-4 text-center rounded-xl font-bold transition-all duration-300 {{ !empty($plan->is_featured) ? 'bg-primary text-white hover:bg-primary-hover shadow-lg shadow-primary/30' : 'bg-gray-100 text-gray-900 hover:bg-gray-200' }}">
                        Select Plan
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- What Is an SSL Certificate? -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-screen-xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-20">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 font-poppins">What Is an SSL Certificate?</h2>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        An SSL certificate encrypts the connection between a website and its visitors, protecting information such as login credentials, contact details, and payment data. It also enables HTTPS and helps visitors recognize that the website uses a trusted, secure connection.
                    </p>
                </div>
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-lg shadow-gray-100/50 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 text-primary opacity-5 text-9xl">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 relative z-10">Which SSL Certificate Is Right for Your Website?</h3>
                    <p class="text-gray-600 mb-6 relative z-10">The right SSL certificate depends on how the website is structured, how many domains it covers, and the type of information it handles. Use the following guide to identify the most suitable option.</p>
                </div>
            </div>

            <!-- Guide grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Personal -->
                <div class="bg-white rounded-xl p-8 border border-gray-100 hover:border-primary hover:shadow-xl shadow-md transition-all duration-300 group">
                    <div class="w-14 h-14 bg-sky-50 text-sky-500 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-2xl shadow-sm">
                        <i class="fas fa-user"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">If You Have a Personal Website</h4>
                    <p class="text-gray-600">A single-domain SSL certificate is generally suitable for a personal website, blog, portfolio, or small site that uses one domain.</p>
                </div>
                <!-- Business -->
                <div class="bg-white rounded-xl p-8 border border-gray-100 hover:border-primary hover:shadow-xl shadow-md transition-all duration-300 group">
                    <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-2xl shadow-sm">
                        <i class="fas fa-building"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">If You Run a Business Website</h4>
                    <p class="text-gray-600">A single-domain SSL certificate can protect a standard business website. For organizations that need stronger identity verification, a certificate with business validation may be a better fit.</p>
                </div>
                <!-- Subdomains -->
                <div class="bg-white rounded-xl p-8 border border-gray-100 hover:border-primary hover:shadow-xl shadow-md transition-all duration-300 group">
                    <div class="w-14 h-14 bg-purple-50 text-purple-500 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-2xl shadow-sm">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">If You Have Multiple Subdomains</h4>
                    <p class="text-gray-600">A wildcard SSL certificate can secure a main domain and its subdomains under one certificate. It is useful for websites using addresses such as www, blog, shop, or login on the same domain.</p>
                </div>
                <!-- Multiple Domains -->
                <div class="bg-white rounded-xl p-8 border border-gray-100 hover:border-primary hover:shadow-xl shadow-md transition-all duration-300 group">
                    <div class="w-14 h-14 bg-green-50 text-green-500 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-2xl shadow-sm">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">If You Manage Multiple Domains</h4>
                    <p class="text-gray-600">A multi-domain SSL certificate can protect several different domains with one certificate, making it useful for businesses managing multiple websites or domain names.</p>
                </div>
                <!-- Sensitive -->
                <div class="bg-white rounded-xl p-8 border border-gray-100 hover:border-primary hover:shadow-xl shadow-md transition-all duration-300 group md:col-span-2 lg:col-span-2">
                    <div class="w-14 h-14 bg-red-50 text-red-500 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-2xl shadow-sm">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">If Your Website Handles Sensitive Customer Transactions</h4>
                    <p class="text-gray-600">Choose an SSL certificate that matches the security and validation requirements of the website. For online stores, payment pages, customer portals, and other sites handling sensitive information, HTTPS with a properly configured SSL certificate is essential for protecting data in transit and establishing visitor trust.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SSL Certificate Comparison -->
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10 max-w-screen-xl">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-5xl font-bold font-poppins mb-6 text-gray-900">SSL Certificate Comparison</h2>
                <p class="text-lg text-gray-600">Different SSL certificates are designed for different website structures and validation needs. Compare the main options below to identify which certificate fits the website.</p>
            </div>
            
            <div class="overflow-x-auto bg-white rounded-2xl border border-gray-200 shadow-xl shadow-gray-200/50">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="p-6 font-bold text-lg text-gray-900 w-1/4">SSL Certificate Type</th>
                            <th class="p-6 font-bold text-lg text-gray-900 w-1/4">Best For</th>
                            <th class="p-6 font-bold text-lg text-gray-900 w-1/4">Domains Covered</th>
                            <th class="p-6 font-bold text-lg text-gray-900 w-1/4">Main Advantage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="p-6 font-bold text-sky-600 group-hover:text-sky-700">Single-Domain SSL</td>
                            <td class="p-6 text-gray-600">Personal and business websites</td>
                            <td class="p-6 text-gray-600">One domain</td>
                            <td class="p-6 text-gray-600">Simple protection for a single website</td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="p-6 font-bold text-purple-600 group-hover:text-purple-700">Wildcard SSL</td>
                            <td class="p-6 text-gray-600">Websites with multiple subdomains</td>
                            <td class="p-6 text-gray-600">One domain and its subdomains</td>
                            <td class="p-6 text-gray-600">Protects multiple subdomains with one certificate</td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="p-6 font-bold text-green-600 group-hover:text-green-700">Multi-Domain SSL</td>
                            <td class="p-6 text-gray-600">Businesses managing several domains</td>
                            <td class="p-6 text-gray-600">Multiple domains</td>
                            <td class="p-6 text-gray-600">Secures multiple domain names under one certificate</td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="p-6 font-bold text-orange-600 group-hover:text-orange-700">Business Validation SSL</td>
                            <td class="p-6 text-gray-600">Businesses that need organizational verification</td>
                            <td class="p-6 text-gray-600">Typically one domain</td>
                            <td class="p-6 text-gray-600">Adds business identity verification during issuance</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-sm text-gray-500 mt-8 text-center italic">The exact domain coverage, validation level, and supported features depend on the certificate plan and certificate authority.</p>
        </div>
    </section>

    <!-- Why SSL Matters -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-screen-xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1 relative">
                    <div class="grid grid-cols-1 gap-6 relative z-10">
                        <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-200 border border-gray-100 flex items-start gap-5 transform transition-transform hover:-translate-y-1">
                            <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center shrink-0 mt-1 text-xl"><i class="fas fa-exchange-alt"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">1. Protects Data in Transit</h4>
                                <p class="text-gray-600 text-sm mt-2">SSL/TLS encryption helps prevent unauthorized parties from reading information exchanged between a visitor and the website while it is being transmitted.</p>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-200 border border-gray-100 flex items-start gap-5 lg:ml-12 transform transition-transform hover:-translate-y-1">
                            <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center shrink-0 mt-1 text-xl"><i class="fas fa-lock"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">2. Enables HTTPS</h4>
                                <p class="text-gray-600 text-sm mt-2">An SSL certificate enables a website to use HTTPS. Modern browsers use HTTPS to indicate that the connection is protected by encryption.</p>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-200 border border-gray-100 flex items-start gap-5 transform transition-transform hover:-translate-y-1">
                            <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center shrink-0 mt-1 text-xl"><i class="fas fa-shield-check"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">3. Builds Visitor Trust</h4>
                                <p class="text-gray-600 text-sm mt-2">The HTTPS indicator gives visitors a clear signal that the website uses an encrypted connection. This can be particularly important for websites where users sign in or submit forms.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6 font-poppins">Why SSL Certificates Matter</h2>
                    <p class="text-lg text-gray-600 mb-10 leading-relaxed">
                        An SSL certificate does more than place HTTPS in a browser's address bar. It establishes an encrypted connection between the visitor's browser and the website, helping protect information while it travels across the internet.
                    </p>
                    <ul class="space-y-8">
                        <li class="flex items-start">
                            <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0 mr-4 mt-1">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-xl">4. Protects Login & Form Data</h4>
                                <p class="text-gray-600 mt-2">Websites often receive usernames, passwords, contact details, and other information through forms. HTTPS helps encrypt this data while it travels between the browser and server.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center shrink-0 mr-4 mt-1">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-xl">5. Supports Website Security</h4>
                                <p class="text-gray-600 mt-2">SSL/TLS is an important part of a broader website security strategy. It helps secure communication, alongside strong passwords, software updates, firewalls, and malware protection.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- How Does an SSL Work -->
    <section class="py-24 bg-white relative">
        <div class="container mx-auto px-6 max-w-screen-xl">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6 font-poppins">How Does an SSL Certificate Work?</h2>
                <p class="text-lg text-gray-600">An SSL certificate works with the TLS protocol to authenticate a website and establish an encrypted connection between the visitor's browser and the web server. The process happens in a few steps when someone visits an HTTPS website.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-20 relative">
                <!-- Connecting line for desktop -->
                <div class="hidden lg:block absolute top-12 left-0 w-full h-0.5 bg-gray-200 z-0"></div>
                
                <!-- Step 1 -->
                <div class="relative z-10 bg-white p-8 rounded-2xl border border-gray-100 shadow-xl shadow-gray-200/50 text-center transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-primary/30 group">
                    <div class="w-16 h-16 mx-auto bg-white border-4 border-gray-100 text-gray-900 rounded-full flex items-center justify-center font-bold text-2xl mb-6 shadow-sm group-hover:border-primary group-hover:text-primary group-hover:scale-110 transition-all">1</div>
                    <h4 class="font-bold text-gray-900 text-lg mb-3">Visitor Opens Your Website</h4>
                    <p class="text-gray-600 text-sm">A visitor enters the website address or clicks a link. If the website uses HTTPS, the browser begins establishing a secure connection.</p>
                </div>
                
                <!-- Step 2 -->
                <div class="relative z-10 bg-white p-8 rounded-2xl border border-gray-100 shadow-xl shadow-gray-200/50 text-center transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-primary/30 group">
                    <div class="w-16 h-16 mx-auto bg-white border-4 border-gray-100 text-gray-900 rounded-full flex items-center justify-center font-bold text-2xl mb-6 shadow-sm group-hover:border-primary group-hover:text-primary group-hover:scale-110 transition-all">2</div>
                    <h4 class="font-bold text-gray-900 text-lg mb-3">Website Presents Certificate</h4>
                    <p class="text-gray-600 text-sm">The server sends its SSL/TLS certificate to the browser. The browser checks if the certificate is valid, trusted, and not expired.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 bg-white p-8 rounded-2xl border border-gray-100 shadow-xl shadow-gray-200/50 text-center transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-primary/30 group">
                    <div class="w-16 h-16 mx-auto bg-white border-4 border-gray-100 text-gray-900 rounded-full flex items-center justify-center font-bold text-2xl mb-6 shadow-sm group-hover:border-primary group-hover:text-primary group-hover:scale-110 transition-all">3</div>
                    <h4 class="font-bold text-gray-900 text-lg mb-3">Secure Connection Is Established</h4>
                    <p class="text-gray-600 text-sm">After checks pass, the browser and server use the TLS handshake to agree on encryption parameters and establish session keys.</p>
                </div>

                <!-- Step 4 -->
                <div class="relative z-10 bg-white p-8 rounded-2xl border border-gray-100 shadow-xl shadow-gray-200/50 text-center transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:border-primary/30 group">
                    <div class="w-16 h-16 mx-auto bg-primary border-4 border-primary text-white rounded-full flex items-center justify-center font-bold text-2xl mb-6 shadow-lg shadow-primary/30 group-hover:scale-110 transition-all">4</div>
                    <h4 class="font-bold text-gray-900 text-lg mb-3">Data Is Transmitted Securely</h4>
                    <p class="text-gray-600 text-sm">Information exchanged between the browser and server is encrypted during transmission, preventing attackers from reading or altering data.</p>
                </div>
            </div>

            <div class="bg-gradient-to-r from-sky-50 to-indigo-50 rounded-3xl p-10 lg:p-16 border border-sky-100 shadow-inner">
                <div class="flex flex-col md:flex-row gap-10 items-center">
                    <div class="md:w-1/3 text-center">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-white shadow-lg text-primary mb-6">
                            <i class="fas fa-shield-alt text-4xl"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 font-poppins">SSL vs TLS:<br>What's the Difference?</h3>
                    </div>
                    <div class="md:w-2/3 border-l-0 md:border-l-2 border-gray-200 md:pl-10">
                        <p class="text-gray-700 mb-6 text-lg">SSL and TLS are protocols used to secure communication between a browser and a web server, but TLS is the modern successor to SSL. SSL is now obsolete, while current secure connections use TLS.</p>
                        <p class="text-gray-700 text-lg">The term "SSL certificate" remains widely used because it is familiar and commonly used when referring to website security certificates. Technically, modern SSL certificates are used to establish secure connections through TLS. For website owners, the important point is simple: an SSL certificate helps a website establish HTTPS.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Types of SSL -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-screen-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-20">
                <div class="lg:col-span-4 lg:sticky lg:top-24 h-max">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 font-poppins">Types of SSL Certificates</h2>
                    <p class="text-gray-600 text-lg mb-8">SSL certificates differ mainly in how the website is validated and how many domains or subdomains the certificate can secure. Choosing the right type depends on the website's identity requirements and domain structure.</p>
                    <x-site-image media-key="ssl.security.primary" id="ssl-types" class="w-full h-auto object-contain" loading="lazy" width="1448" height="1086">
                            <img src="{{ asset('images/ssl-encrypted-connection-v2.webp') }}" srcset="{{ asset('images/ssl-encrypted-connection-v2.webp') }} 800w, {{ asset('images/ssl-encrypted-connection-v2@2x.webp') }} 1448w" sizes="(min-width: 1024px) 512px, 90vw" alt="SSL encryption protecting data between a browser and a web server" id="ssl-types" width="1448" height="1086" class="w-full h-auto object-contain" loading="lazy" decoding="async" >
                        </x-site-image>
                </div>
                <div class="lg:col-span-8 space-y-6">
                    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
                        <h4 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors flex items-center">
                            <i class="fas fa-globe text-primary/60 mr-3 text-xl"></i> Domain Validated SSL
                        </h4>
                        <p class="text-gray-600 leading-relaxed">Domain Validated SSL, or DV SSL, verifies that the applicant controls the domain. It is generally suitable for blogs, personal websites, landing pages, portfolios, and other websites that need standard HTTPS protection without organizational validation.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
                        <h4 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors flex items-center">
                            <i class="fas fa-building text-primary/60 mr-3 text-xl"></i> Organization Validated SSL
                        </h4>
                        <p class="text-gray-600 leading-relaxed">Organization Validated SSL, or OV SSL, verifies domain control and performs additional checks on the organization behind the website. It is a suitable option for businesses and organizations that want their website security certificate to include verified organizational information.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
                        <h4 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors flex items-center">
                            <i class="fas fa-shield-check text-primary/60 mr-3 text-xl"></i> Extended Validation SSL
                        </h4>
                        <p class="text-gray-600 leading-relaxed">Extended Validation SSL, or EV SSL, involves a more extensive verification process for the organization. It is intended for organizations that require a higher level of identity verification. Modern browsers do not generally display a separate EV indicator, so EV should not be chosen solely for a visual badge.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
                        <h4 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors flex items-center">
                            <i class="fas fa-sitemap text-primary/60 mr-3 text-xl"></i> Wildcard SSL
                        </h4>
                        <p class="text-gray-600 leading-relaxed">Wildcard SSL protects a primary domain and its subdomains with a single certificate. For example, one certificate can cover example.com and subdomains such as blog.example.com or shop.example.com, depending on the configuration.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow group">
                        <h4 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors flex items-center">
                            <i class="fas fa-layer-group text-primary/60 mr-3 text-xl"></i> Multi-Domain SSL
                        </h4>
                        <p class="text-gray-600 leading-relaxed">Multi-Domain SSL, also known as a SAN certificate, allows multiple domain names to be secured under one certificate. It can simplify certificate management for businesses that operate several domains or websites.</p>
                    </div>
                </div>
            </div>

            <!-- SSL for Every Type -->
            <div class="mb-20">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 text-center font-poppins">SSL Certificates for Every Type of Website</h2>
                <p class="text-center text-gray-600 max-w-3xl mx-auto mb-12">SSL protection is useful for almost any website that communicates with visitors over the internet. The certificate type and coverage can vary depending on the website’s structure and security requirements.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-sky-50 text-sky-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">Business Websites</h4>
                        <p class="text-gray-600 text-sm">Secure company websites with HTTPS and protect information exchanged through contact forms, login areas, and other interactive features.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">Ecommerce Websites</h4>
                        <p class="text-gray-600 text-sm">Online stores need HTTPS across customer-facing pages, particularly where shoppers create accounts, enter personal information, or proceed through checkout.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fab fa-wordpress"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">WordPress Websites</h4>
                        <p class="text-gray-600 text-sm">WordPress websites can use SSL to enable HTTPS across the site, helping protect login credentials, contact forms, and visitor communication.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fas fa-pen-nib"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">Blogs</h4>
                        <p class="text-gray-600 text-sm">Blogs can use a standard SSL certificate to serve content over HTTPS and provide visitors with a secure browsing connection.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-green-50 text-green-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">SaaS Websites</h4>
                        <p class="text-gray-600 text-sm">SaaS platforms commonly handle account credentials and application data, making HTTPS an essential part of securing communication.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-red-50 text-red-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">Web Applications</h4>
                        <p class="text-gray-600 text-sm">Web applications use HTTPS to protect data exchanged between browsers and application servers, particularly when users authenticate.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-teal-50 text-teal-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">Multiple Subdomains</h4>
                        <p class="text-gray-600 text-sm">Websites with separate subdomains can use Wildcard SSL to simplify certificate coverage across services such as app, blog, store, or support.</p>
                    </div>
                    <div class="bg-white p-8 rounded-2xl shadow-sm shadow-gray-200 border border-gray-200 hover:border-primary hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-xl">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 text-xl mb-3">Multiple Domains</h4>
                        <p class="text-gray-600 text-sm">Organizations managing several domain names can use Multi-Domain SSL to secure multiple domains under a single certificate.</p>
                    </div>
                </div>
            </div>
            
            <!-- Ecommerce Specific -->
            <div class="bg-white border border-gray-200 text-gray-900 rounded-3xl p-10 lg:p-16 relative overflow-hidden shadow-lg">
                <div class="absolute right-0 bottom-0 opacity-5 transform translate-x-1/4 translate-y-1/4">
                    <i class="fas fa-shopping-cart text-9xl"></i>
                </div>
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-1">
                        <h3 class="text-3xl font-bold mb-6 font-poppins text-gray-900">SSL Certificates for Ecommerce Websites</h3>
                        <p class="text-gray-600 text-lg mb-8 leading-relaxed">For an ecommerce website, HTTPS is essential wherever customers interact with the store. An SSL certificate helps establish an encrypted connection between the shopper’s browser and the website, protecting information while it is transmitted.</p>
                        <a href="#plans-section" class="inline-block bg-primary text-white hover:bg-primary-hover px-6 py-3 rounded-lg font-bold transition-colors shadow-md">Secure Your Store</a>
                    </div>
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h5 class="text-xl font-bold mb-2 flex items-center text-gray-900"><i class="fas fa-lock text-primary mr-3"></i> HTTPS</h5>
                            <p class="text-gray-600 text-sm">SSL enables HTTPS, allowing ecommerce pages to communicate with visitors through an encrypted TLS connection.</p>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2 flex items-center text-gray-900"><i class="fas fa-shield-alt text-primary mr-3"></i> Secure Customer Communication</h5>
                            <p class="text-gray-600 text-sm">Customer information submitted through account pages and contact forms can be encrypted while traveling between the browser and server.</p>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2 flex items-center text-gray-900"><i class="fas fa-credit-card text-primary mr-3"></i> Checkout Security</h5>
                            <p class="text-gray-600 text-sm">Checkout pages should always use HTTPS to protect information exchanged during the purchase process.</p>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2 flex items-center text-gray-900"><i class="fas fa-key text-primary mr-3"></i> Login Protection</h5>
                            <p class="text-gray-600 text-sm">HTTPS helps protect usernames and passwords from being exposed while they are transmitted between the customer’s browser and the website.</p>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2 flex items-center text-gray-900"><i class="fas fa-handshake text-primary mr-3"></i> Customer Trust</h5>
                            <p class="text-gray-600 text-sm">The HTTPS indicator gives shoppers a clear signal that the website uses an encrypted connection, vital for conversions.</p>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2 flex items-center text-gray-900"><i class="fas fa-money-check-alt text-primary mr-3"></i> Payment-Page Security</h5>
                            <p class="text-gray-600 text-sm">Payment pages should be served over HTTPS. SSL/TLS protects the connection between the customer and website.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    
    <!-- SEO & Trust & Install -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-screen-xl">
            <!-- SEO & Trust -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-24">
                <!-- SEO -->
                <div>
                    <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 font-poppins">Does SSL Affect SEO?</h3>
                    <p class="text-lg text-gray-600 mb-8">Yes. HTTPS is a confirmed Google ranking signal, but SSL alone does not guarantee higher search rankings. Its SEO value is part of a broader picture that includes technical health, content quality, relevance, performance, and user experience.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center shrink-0 mr-4 mt-1">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">HTTPS as Standard</h4>
                                <p class="text-gray-600 text-sm mt-1">An SSL certificate enables HTTPS, which allows the website to communicate with browsers through an encrypted TLS connection. HTTPS is now the standard for modern websites.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center shrink-0 mr-4 mt-1">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">Browser Security Warnings</h4>
                                <p class="text-gray-600 text-sm mt-1">Browsers may display security warnings when users access pages that are not served securely, particularly when sensitive information is involved. These warnings can discourage visitors.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center shrink-0 mr-4 mt-1">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">HTTP to HTTPS Migration</h4>
                                <p class="text-gray-600 text-sm mt-1">A successful HTTPS migration should be treated as a technical SEO change. Website owners should install the certificate, 301 redirect HTTP URLs to HTTPS, update internal links, and update canonical URLs and XML sitemaps.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trust -->
                <div class="bg-white rounded-3xl p-10 border border-gray-200 shadow-md">
                    <h3 class="text-3xl font-bold text-gray-900 mb-6 font-poppins">How SSL Builds Website Trust</h3>
                    <p class="text-gray-700 mb-8">SSL/TLS helps create a secure connection between the visitor and website. While encryption works behind the scenes, HTTPS provides a visible signal that the connection is protected.</p>
                    
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-100 flex items-center">
                            <i class="fas fa-lock text-sky-500 text-2xl w-10 text-center mr-4"></i>
                            <div>
                                <h5 class="font-bold text-gray-900">SSL/TLS & HTTPS</h5>
                                <p class="text-sm text-gray-600">Replaces an unsecured HTTP connection with an encrypted connection visible in the browser.</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-100 flex items-center">
                            <i class="fas fa-shield-alt text-sky-500 text-2xl w-10 text-center mr-4"></i>
                            <div>
                                <h5 class="font-bold text-gray-900">Secure Connection</h5>
                                <p class="text-sm text-gray-600">Helps protect data in transit from being easily intercepted or modified.</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-100 flex items-center">
                            <i class="fas fa-user-check text-sky-500 text-2xl w-10 text-center mr-4"></i>
                            <div>
                                <h5 class="font-bold text-gray-900">Greater Visitor Confidence</h5>
                                <p class="text-sm text-gray-600">Visitors are more likely to feel comfortable interacting, logging in, or submitting details.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Installation -->
            <div class="bg-white border border-gray-200 text-gray-900 p-10 lg:p-16 rounded-3xl relative overflow-hidden shadow-xl shadow-gray-200">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <div>
                        <h3 class="text-3xl md:text-4xl font-bold mb-6 font-poppins text-gray-900">How to Install an SSL Certificate</h3>
                        <p class="text-gray-600 text-lg mb-8">Installing an SSL certificate involves validating the domain, installing the certificate on the web server, and configuring the website to use HTTPS. The exact steps can vary depending on the certificate type and hosting environment.</p>
                        
                        <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200">
                            <h4 class="text-xl font-bold mb-4 flex items-center text-gray-900"><i class="fas fa-headset text-primary mr-3"></i> Need Help Installing Your SSL?</h4>
                            <p class="text-gray-600 mb-6">Get help with SSL validation, installation, HTTPS configuration, and certificate-related issues from the CloudCareHost support team.</p>
                            <a href="{{ route('contact') }}" class="btn-accent bg-primary hover:bg-primary-hover text-white px-8 py-4 rounded-xl font-bold transition-all shadow-md inline-flex items-center">
                                Get SSL Support <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex">
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold shrink-0 mr-4 border border-primary/20">1</div>
                            <div>
                                <h5 class="font-bold text-gray-900 text-lg">Purchase Your SSL Certificate</h5>
                                <p class="text-sm text-gray-600 mt-1">Choose an SSL certificate based on the domains/subdomains and validation level required.</p>
                            </div>
                        </div>
                        <div class="flex">
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold shrink-0 mr-4 border border-primary/20">2</div>
                            <div>
                                <h5 class="font-bold text-gray-900 text-lg">Complete the Required Validation</h5>
                                <p class="text-sm text-gray-600 mt-1">The certificate authority verifies control of the domain and organization details.</p>
                            </div>
                        </div>
                        <div class="flex">
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold shrink-0 mr-4 border border-primary/20">3</div>
                            <div>
                                <h5 class="font-bold text-gray-900 text-lg">Generate or Provide the CSR</h5>
                                <p class="text-sm text-gray-600 mt-1">A Certificate Signing Request contains information required to request an SSL certificate.</p>
                            </div>
                        </div>
                        <div class="flex">
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold shrink-0 mr-4 border border-primary/20">4</div>
                            <div>
                                <h5 class="font-bold text-gray-900 text-lg">Install the Certificate</h5>
                                <p class="text-sm text-gray-600 mt-1">Once issued, install the certificate and intermediate certificates on your web server.</p>
                            </div>
                        </div>
                        <div class="flex">
                            <div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold shrink-0 mr-4 border border-primary/20">5</div>
                            <div>
                                <h5 class="font-bold text-gray-900 text-lg">Configure HTTPS & Test</h5>
                                <p class="text-sm text-gray-600 mt-1">Configure the website for HTTPS, test for mixed-content warnings, and redirect HTTP to HTTPS.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose CloudCareHost & Who Needs SSL -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-screen-xl">
            <!-- Why Choose -->
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6 font-poppins">Why Choose CloudCareHost for SSL Certificates?</h2>
                <p class="text-lg text-gray-600">CloudCareHost provides SSL solutions designed to make website security easier to manage, whether the certificate is being installed on a straightforward website or a more complex hosting environment.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-24">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center hover:-translate-y-2 hover:shadow-md transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-sky-50 text-sky-500 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:bg-sky-500 group-hover:text-white transition-colors"><i class="fas fa-shield-check"></i></div>
                    <h4 class="font-bold text-gray-900 mb-3 text-lg">Reliable SSL Solutions</h4>
                    <p class="text-sm text-gray-600">Establish encrypted HTTPS connections effortlessly.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center hover:-translate-y-2 hover:shadow-md transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-blue-50 text-blue-500 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:bg-blue-500 group-hover:text-white transition-colors"><i class="fas fa-sliders-h"></i></div>
                    <h4 class="font-bold text-gray-900 mb-3 text-lg">Simple Management</h4>
                    <p class="text-sm text-gray-600">Manage the certificate lifecycle with a straightforward process for purchasing, validation, and renewal.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center hover:-translate-y-2 hover:shadow-md transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-purple-50 text-purple-500 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:bg-purple-500 group-hover:text-white transition-colors"><i class="fas fa-user-tie"></i></div>
                    <h4 class="font-bold text-gray-900 mb-3 text-lg">Expert Assistance</h4>
                    <p class="text-sm text-gray-600">Get help with common SSL requirements such as CSR generation, installation, and HTTPS configuration.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center hover:-translate-y-2 hover:shadow-md transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-orange-50 text-orange-500 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:bg-orange-500 group-hover:text-white transition-colors"><i class="fas fa-layer-group"></i></div>
                    <h4 class="font-bold text-gray-900 mb-3 text-lg">Flexible Options</h4>
                    <p class="text-sm text-gray-600">Select an SSL based on the website’s domain structure, including options for single and multiple domains.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 text-center hover:-translate-y-2 hover:shadow-md transition-all duration-300 group">
                    <div class="w-16 h-16 mx-auto bg-green-50 text-green-500 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:bg-green-500 group-hover:text-white transition-colors"><i class="fas fa-server"></i></div>
                    <h4 class="font-bold text-gray-900 mb-3 text-lg">Hosting Compatibility</h4>
                    <p class="text-sm text-gray-600">Configure for supported hosting environments, establishing HTTPS without changing existing setup.</p>
                </div>
            </div>

            <!-- Who Needs SSL -->
            <div class="bg-white rounded-3xl p-10 lg:p-16 shadow-xl shadow-gray-200 border border-gray-200">
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 font-poppins">Who Needs an SSL Certificate?</h2>
                    <p class="text-lg text-gray-600">An SSL certificate is useful for any website that needs to serve pages securely over HTTPS. It is especially important for websites where visitors log in, submit information, create accounts, make purchases, or interact with web applications.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary text-2xl mt-1 mr-4"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-lg mb-2">Business Owners</h5>
                            <p class="text-gray-600 text-sm">Secure contact forms, account areas, and appointment systems while serving the website over HTTPS.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary text-2xl mt-1 mr-4"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-lg mb-2">Ecommerce Stores</h5>
                            <p class="text-gray-600 text-sm">Need HTTPS across customer-facing pages, particularly during checkout where customers submit transaction information.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary text-2xl mt-1 mr-4"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-lg mb-2">Bloggers</h5>
                            <p class="text-gray-600 text-sm">SSL allows content to be delivered over HTTPS, providing visitors with the secure browsing experience expected from modern websites.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary text-2xl mt-1 mr-4"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-lg mb-2">Developers</h5>
                            <p class="text-gray-600 text-sm">Building websites, APIs, and web applications can use SSL/TLS to secure communication between browsers and servers.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary text-2xl mt-1 mr-4"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-lg mb-2">Agencies</h5>
                            <p class="text-gray-600 text-sm">Web agencies managing websites for multiple clients can use different SSL options based on each site's domain structure.</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-primary text-2xl mt-1 mr-4"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-lg mb-2">Online Businesses</h5>
                            <p class="text-gray-600 text-sm">SaaS platforms and membership sites handle account credentials, making HTTPS an important part of their security setup.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 max-w-4xl">
            <h2 class="text-3xl md:text-4xl font-bold font-poppins mb-12 text-center text-gray-900">Frequently Asked Questions About SSL Certificates</h2>
            
            <div class="space-y-4">
                <!-- Q1 -->
                <details class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" open>
                    <summary class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900 p-6">
                        <span class="text-lg">Why Do I Need an SSL Certificate?</span>
                        <span class="transition group-open:rotate-180">
                            <i class="fas fa-chevron-down text-primary"></i>
                        </span>
                    </summary>
                    <div class="text-gray-600 p-6 pt-0">
                        <p>An SSL certificate enables HTTPS and encrypts data exchanged between a visitor’s browser and your website. It helps protect information such as login credentials and form submissions while giving visitors a secure connection.</p>
                    </div>
                </details>

                <!-- Q2 -->
                <details class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <summary class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900 p-6">
                        <span class="text-lg">Does SSL Make My Website HTTPS?</span>
                        <span class="transition group-open:rotate-180">
                            <i class="fas fa-chevron-down text-primary"></i>
                        </span>
                    </summary>
                    <div class="text-gray-600 p-6 pt-0">
                        <p>Yes. An SSL certificate allows a website to use HTTPS by establishing a secure TLS connection between the browser and web server. The website must also be correctly configured to serve its pages through HTTPS.</p>
                    </div>
                </details>

                <!-- Q3 -->
                <details class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <summary class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900 p-6">
                        <span class="text-lg">Which SSL Certificate Is Best for My Website?</span>
                        <span class="transition group-open:rotate-180">
                            <i class="fas fa-chevron-down text-primary"></i>
                        </span>
                    </summary>
                    <div class="text-gray-600 p-6 pt-0">
                        <p>The best SSL certificate depends on your website’s domain structure and validation requirements. A Single-Domain SSL suits one domain, Wildcard SSL covers a domain and its subdomains, and Multi-Domain SSL can protect multiple domain names.</p>
                    </div>
                </details>

                <!-- Q4 -->
                <details class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <summary class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900 p-6">
                        <span class="text-lg">What Is a Wildcard SSL Certificate?</span>
                        <span class="transition group-open:rotate-180">
                            <i class="fas fa-chevron-down text-primary"></i>
                        </span>
                    </summary>
                    <div class="text-gray-600 p-6 pt-0">
                        <p>A Wildcard SSL certificate secures a primary domain and its subdomains with one certificate. For example, a certificate for example.com can also cover subdomains such as blog.example.com and shop.example.com, subject to the certificate’s coverage.</p>
                    </div>
                </details>

                <!-- Q5 -->
                <details class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <summary class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900 p-6">
                        <span class="text-lg">Can One SSL Certificate Protect Multiple Domains?</span>
                        <span class="transition group-open:rotate-180">
                            <i class="fas fa-chevron-down text-primary"></i>
                        </span>
                    </summary>
                    <div class="text-gray-600 p-6 pt-0">
                        <p>Yes. A Multi-Domain SSL certificate can protect multiple domain names under one certificate. This can simplify certificate management for businesses operating several domains or websites.</p>
                    </div>
                </details>

                <!-- Q6 -->
                <details class="group bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <summary class="flex justify-between items-center font-bold cursor-pointer list-none text-gray-900 p-6">
                        <span class="text-lg">How Do I Install an SSL Certificate?</span>
                        <span class="transition group-open:rotate-180">
                            <i class="fas fa-chevron-down text-primary"></i>
                        </span>
                    </summary>
                    <div class="text-gray-600 p-6 pt-0">
                        <p>To install an SSL certificate, purchase the certificate, complete the required domain or organization validation, generate or provide a CSR when required, install the issued certificate on the server, configure HTTPS, and test the website. The exact installation process depends on the hosting environment and certificate type.</p>
                    </div>
                </details>
            </div>
        </div>
    </section>

@include('partials.global-datacenters-contact')

    <style>
        details > summary::-webkit-details-marker { display: none; }
        html { scroll-behavior: smooth; }
        .floating-animation { animation: float 6s ease-in-out infinite; }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>

    @push('schema')
    <script type="application/ld+json">
    { 
        "@@context": "https://schema.org", 
        "@@type": "FAQPage", 
        "mainEntity": [ 
            { "@@type": "Question", "name": "Why Do I Need an SSL Certificate?", "acceptedAnswer": { "@@type": "Answer", "text": "An SSL certificate enables HTTPS and encrypts data exchanged between a visitor’s browser and your website. It helps protect information such as login credentials and form submissions while giving visitors a secure connection." } }, 
            { "@@type": "Question", "name": "Does SSL Make My Website HTTPS?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. An SSL certificate allows a website to use HTTPS by establishing a secure TLS connection between the browser and web server." } }, 
            { "@@type": "Question", "name": "Which SSL Certificate Is Best for My Website?", "acceptedAnswer": { "@@type": "Answer", "text": "The best SSL certificate depends on your website’s domain structure and validation requirements. A Single-Domain SSL suits one domain, Wildcard SSL covers a domain and its subdomains, and Multi-Domain SSL can protect multiple domain names." } }, 
            { "@@type": "Question", "name": "What Is a Wildcard SSL Certificate?", "acceptedAnswer": { "@@type": "Answer", "text": "A Wildcard SSL certificate secures a primary domain and its subdomains with one certificate." } }, 
            { "@@type": "Question", "name": "Can One SSL Certificate Protect Multiple Domains?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. A Multi-Domain SSL certificate can protect multiple domain names under one certificate." } },
            { "@@type": "Question", "name": "How Do I Install an SSL Certificate?", "acceptedAnswer": { "@@type": "Answer", "text": "To install an SSL certificate, purchase the certificate, complete the required domain or organization validation, generate or provide a CSR when required, install the issued certificate on the server, configure HTTPS, and test the website." } }
        ]
    }
    </script>
    @endpush

    @include('hosting.partials.collection-plans')
    </div>
</x-user-layout>
