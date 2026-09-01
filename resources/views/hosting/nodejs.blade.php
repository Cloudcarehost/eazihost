<x-hosting-layout title="High Availability Cloud Provider" description="Step into the online world with hosting optimized for performance and user-friendliness."> @section('title', 'Node.js Hosting | Fast & Scalable App Hosting - CloudCareHost') @section('meta_description', 'Deploy and scale your Node.js apps with SSD storage, high-speed servers, and 24/7 support. Reliable Node.js hosting for developers and businesses.') @section('meta_keywords', 'node.js hosting, node.js server hosting, scalable node hosting, deploy node apps, fast node.js hosting, affordable node.js hosting') @section('meta_author', 'Cloud Care Host') <div class="mb-12"> <!-- Hero Section --> <section class="bg-white relative overflow-hidden py-18" > <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.08) 0%, transparent 70%);"></div> <div class="container max-w-screen-xl mx-auto mx-auto mx-auto px-4 flex flex-col lg:flex-row lg:space-x-4 items-center relative z-10"> <div class="lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left animate__animated animate__fadeInDown"> <h1 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight"> Blazing Fast & Developer-Friendly</h1> <h1 class="text-gray-900">Up to 75% Off on the Fastest Node.js Hosting</h1> <p class="text-lg text-gray-600 mb-8 animate__animated animate__fadeInDown animate__delay-1s"> Experience lightning-fast performance, seamless app deployment, and expert support built for JavaScript developers worldwide. Perfect for production apps, testing environments, or high-traffic projects. </p> <!-- <div class="max-w-lg mx-auto lg:mx-0 mb-6 animate__animated animate__fadeInUp animate__delay-1s"> <form class="flex flex-col sm:flex-row gap-0 sm:gap-0 shadow-xl rounded-lg overflow-hidden"> <input type="text" placeholder="Find your perfect domain name..." class="flex-grow px-5 py-4 focus:outline-none text-gray-700"> <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 px-6 py-4 font-medium transition-colors">Search</button> </form> </div> --> <div class="flex flex-wrap justify-center mb-8 lg:justify-start gap-3 animate__animated animate__fadeIn animate__delay-2s"> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" > Instant Node.js App Deployment</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" > Latest Versions: 16.x, 18.x, 20.x, 22.x, 24.x</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" >Git Integration for Seamless Deployments</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" >Full Terminal & SSH Access</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700" >Expert Node.js Support 24×7</span> <!-- <span class="bg-white px-4 py-2 rounded-full text-sm font-medium shadow-sm">cPanel + WHM</span> --> </div> @php $startingPrice = null; $maxDiscount = 0; $currencyPrefix = '$'; foreach($data as $plan) { $price = null; $discount = 0; if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { $price = $plan->usd_triennially / 36; $discount = $plan->usd_discounted_triennially ?? 0; } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { $price = $plan->usd_biennially / 24; $discount = $plan->usd_discounted_biennially ?? 0; } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { $price = $plan->usd_annually / 12; $discount = $plan->usd_discounted_annually ?? 0; } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { $price = $plan->usd_monthly; $discount = 0; } if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { $startingPrice = $price; $maxDiscount = $discount; $currencyPrefix = $plan->usd_prefix; } } @endphp @if($startingPrice !== null) <div class="mb-6 text-left"> <span class="text-xs text-neutral-400 block uppercase tracking-wider mb-1 font-semibold">Starting at</span> <div class="flex items-baseline gap-2 flex-wrap"> <span class="text-3xl font-extrabold text-gray-900 font-poppins"> {!! $currencyPrefix !!}{{ number_format($startingPrice, 2) }}<span class="text-sm font-normal text-neutral-400">/mo*</span> </span> @if($maxDiscount > 0) <span class="bg-primary/10 text-primary text-xs font-semibold px-2.5 py-1 rounded-full border border-gray-200 border-primary/20"> Save {{ $maxDiscount }}% </span> @endif </div> </div> @endif <a href="#plansData" class="btn-accent text-white block w-47 text-gray-900 text-center py-2 px-4 rounded-lg font-medium transition-colors"> View Hosting Plans </a> </div> <div class="lg:w-1/2 animate__animated animate__fadeInRight animate__delay-1s"> <x-vector-illustration name="nodejs-hosting" alt="Cloud Hosting Illustration" class="max-w-full animate-float" /> </div> </div> </section> <!-- Billing Toggle --> <section class="bg-white py-10 lg:py-20"> <div id="plansData" class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl md:text-4xl font-bold font-poppins text-center mb-4 text-gray-900">Host Your Node.js Apps Without Limits</h2> <p class="text-gray-600 text-lg text-center max-w-2xl mx-auto mb-8"> Experience lightning-fast performance, full control, and rock-solid reliability. CloudCareHost gives developers the freedom and support to focus on building, not troubleshooting. </p> <div id="plans" class="flex justify-center mb-8"> <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full"> <button data-period="monthly" class="px-4 py-2 rounded-md font-medium billing-btn bg-primary-hover text-white">Monthly</button> <button data-period="annually" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> Yearly @if(($data[0]->usd_discounted_annually ?? 0) > 0) (Save {{ $data[0]->usd_discounted_annually }}%) @endif </button> <button data-period="biennially" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> 2 Years @if(($data[0]->usd_discounted_biennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_biennially }}%) @endif </button> <button data-period="triennially" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> 3 Years @if(($data[0]->usd_discounted_triennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_triennially }}%) @endif </button> </div> </div> <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"> @foreach($data as $plan)
<div class="plan-card p-6 md:p-8 lg:p-10 flex flex-col transform transition-all duration-300 {{ !empty($plan->is_featured) ? 'lg:scale-105 z-10 scale-100' : '' }} relative h-full bg-[#f3f6fa] rounded-[24px] lg:rounded-[36px]" style="border: 2px solid #0EA5E9; box-shadow: 12px 12px 24px rgba(163, 177, 198, 0.4), -12px -12px 24px rgba(255, 255, 255, 0.8), inset 4px 4px 10px rgba(255, 255, 255, 0.7), inset -4px -4px 10px rgba(163, 177, 198, 0.1);" data-plan="{{ $plan->slug2 ?? '' }}">
    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg shadow-sky-500/30">{{ $plan->badge_text }}</span></div>
    @endif
    <h3 class="text-2xl font-bold text-gray-900 mb-2 text-center">{{ $plan->name }}</h3>
    
    <!-- Discount Badge -->
    <div class="text-center h-[28px] mb-2">
        <div class="bg-[#0EA5E9] text-white text-xs font-bold px-3 py-1 rounded-full inline-block discount-badge hidden shadow-md">
            Save <span class="discount-percent">{{ $plan->usd_discounted_annually ?? 0 }}</span>%
        </div>
    </div>

    <!-- Pricing Area -->
    <div class="text-center mb-6 h-[80px]">
        <div class="text-4xl font-black text-[#0EA5E9] mb-1 flex items-center justify-center">
            <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span class="text-xl text-gray-500 font-medium">/mo</span>
        </div>
        <p class="text-sm text-gray-500 plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
        <div class="text-xs text-gray-500 line-through mt-0.5 original-price font-medium" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
    </div>

    <ul class="text-left space-y-4 mb-8 flex-1 mt-2">
        @php
            $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
        @endphp
        @if(is_array($features))
            @foreach($features as $feature)
            <li><i class="fas fa-check text-[#10B981] mr-2 text-lg"></i> <span class="text-gray-700 font-medium text-sm">{{ $feature }}</span></li>
            @endforeach
        @endif
    </ul>
    
    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="w-full mt-auto py-4 text-white hover:text-white visited:text-white text-center rounded-full font-bold shadow-[8px_8px_16px_rgba(14,165,233,0.3),-8px_-8px_16px_rgba(255,255,255,0.8),inset_4px_4px_8px_rgba(255,255,255,0.2),inset_-4px_-4px_8px_rgba(0,0,0,0.1)] hover:-translate-y-0.5 hover:shadow-[10px_10px_20px_rgba(14,165,233,0.4),-10px_-10px_20px_rgba(255,255,255,0.9),inset_4px_4px_8px_rgba(255,255,255,0.3),inset_-4px_-4px_8px_rgba(0,0,0,0.1)] transition-all bg-[#0EA5E9] block border-none outline-none">
        Select Plan
    </a>
</div>
@endforeach </div> </div> </section> <script> document.addEventListener('DOMContentLoaded', function () { const billingButtons = document.querySelectorAll('.billing-btn'); const defaultPeriod = 'monthly'; // Function to safely get element or return null function safeQuerySelector(selector, parent = document) { try { return parent.querySelector(selector); } catch (e) { console.error('Error selecting element:', e); return null; } } // Function to update all plan prices function updatePrices(period) { // Update button styles billingButtons.forEach(btn => { if (btn && btn.dataset.period === period) { btn.classList.remove('bg-transparent', 'text-gray-600', 'bg-primary-hover', 'bg-primary', 'text-white'); btn.classList.add('bg-primary-hover', 'text-white'); } else if (btn) { btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white'); btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white'); btn.classList.add('bg-transparent', 'text-gray-600'); } }); // Update plan prices - safely handle cases where elements might not exist const planCards = document.querySelectorAll('.plan-card'); planCards.forEach(card => { if (!card) return; const priceElement = safeQuerySelector('.plan-price', card); const totalElement = safeQuerySelector('.plan-total', card); const originalPriceElement = safeQuerySelector('.original-price', card); const discountBadge = safeQuerySelector('.discount-badge', card); // Check if all required elements exist if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) { console.warn('Missing pricing elements in plan card'); return; } // Get the price data from data attributes const curr = priceElement.dataset.curr; const monthlyPrice = parseFloat(priceElement.dataset.monthly); const periodPrice = parseFloat(priceElement.dataset[period]); console.log("Hitesh", curr); // Validate prices if (isNaN(monthlyPrice) || isNaN(periodPrice)) { console.error('Invalid price data for period:', period); return; } // Calculate the equivalent monthly price for display let months = 1; if (period === 'annually') months = 12; if (period === 'biennially') months = 24; if (period === 'triennially') months = 36; const equivalentMonthlyPrice = (periodPrice / months).toFixed(2); // Update the displayed price priceElement.textContent = `${curr}${equivalentMonthlyPrice}`; // Update the billing description if (totalElement.dataset[period]) { totalElement.textContent = totalElement.dataset[period]; } // Update the original price if applicable if (originalPriceElement.dataset[period]) { originalPriceElement.textContent = originalPriceElement.dataset[period]; } else { originalPriceElement.textContent = ''; } // Show/hide discount badge for non-monthly periods if (period === 'monthly') { discountBadge.classList.add('hidden'); } else { // Calculate the actual discount percentage const fullPrice = monthlyPrice * months; const discountPercent = Math.round((1 - (periodPrice / fullPrice)) * 100); const discountPercentElement = safeQuerySelector('.discount-percent', discountBadge); if (discountPercentElement) { discountPercentElement.textContent = discountPercent; } if (discountPercent > 0) { discountBadge.classList.remove('hidden'); } else { discountBadge.classList.add('hidden'); } } }); } // Set up click events for billing period buttons billingButtons.forEach(button => { if (button) { button.addEventListener('click', function () { const period = this.dataset.period; updatePrices(period); }); } }); // Initialize with default period only if we have billing buttons if (billingButtons.length > 0) { updatePrices(defaultPeriod); } }); // Handle currency API errors gracefully if (typeof loadCurrencies === 'function') { // Wrap the currency loading in a try-catch try { loadCurrencies(); } catch (e) { console.error('Error loading currencies:', e); // You might want to hide currency switcher or show a message const currencySwitcher = document.querySelector('.currency-switcher'); if (currencySwitcher) { currencySwitcher.style.display = 'none'; } } } </script> <style> .discount-badge.hidden { display: none !important; } </style> <!-- Section 1: Hero/Intro Section --> <section class="bg-white py-16" > <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.06) 0%, transparent 70%);"></div> <div class="container mx-auto px-4 max-w-6xl relative z-10"> <div class="flex flex-col md:flex-row items-center"> <div class="md:w-1/2 mb-10 md:mb-0"> <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-gray-900">Deploy Your Node.js App Effortlessly</h1> <p class="text-lg md:text-xl mb-8 text-gray-600">CloudCareHost makes Node.js hosting simple and powerful. Upload your app or connect from Git, install dependencies in a few clicks, and get your project live instantly. Enjoy blazing-fast performance, full control, and built-in tools like PM2, SSL, and caching, all designed so you can focus on building, not configuring.</p> <!-- <button class="bg-primary hover:bg-primary text-gray-900 font-bold py-3 px-8 rounded-lg transition duration-300 transform hover:scale-105">Get Started Now</button> --> </div> <div class="md:w-1/2 flex justify-center"> <div class="rounded-xl p-8 w-full max-w-md" > <div class="rounded-lg p-6 mb-4" > <div class="flex items-center mb-4"> <div class="w-3 h-3 rounded-full bg-primary mr-2"></div> <div class="w-3 h-3 rounded-full bg-primary mr-2"></div> <div class="w-3 h-3 rounded-full bg-primary"></div> </div> <div class="bg-white rounded p-4 font-mono text-sm text-primary"> <p>$ npm start</p> <p class="">Server running on port 3000</p> <p class="text-gray-500">> Your app is live!</p> </div> </div> </div> </div> </div> </div> </section> 
<!-- Section 2: Features Section -->
<section class="bg-gray-50 py-10 lg:py-24 border-y border-gray-200/80 relative overflow-hidden z-10">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-primary/5 via-transparent to-transparent pointer-events-none"></div>
    <div class="container mx-auto px-4 max-w-screen-xl relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-xs uppercase tracking-wider mb-4 border border-gray-200 border-primary/20">
                JavaScript Optimized
            </span>
            <h2 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight">
                Developer-Friendly <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-600">Hosting Environment</span>
            </h2>
            <p class="text-lg text-gray-600 leading-relaxed">
                Everything you need to write, host, and scale Node.js applications with zero friction.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
            <!-- Feature 1 -->
            <div class="bg-white/80 backdrop-blur hover:bg-white border border-gray-200/80 hover:border-primary/30 shadow-sm hover:shadow-xl rounded-2xl p-8 transition-all duration-300 hover:-translate-y-1 flex flex-col group text-center items-center">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 border border-gray-200 border-primary/20 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900">Quick Deployment</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Get your application live online in just a few simple clicks.</p>
            </div>
            <!-- Feature 2 -->
            <div class="bg-white/80 backdrop-blur hover:bg-white border border-gray-200/80 hover:border-primary/30 shadow-sm hover:shadow-xl rounded-2xl p-8 transition-all duration-300 hover:-translate-y-1 flex flex-col group text-center items-center">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 border border-gray-200 border-primary/20 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900">Full Control</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-sans">SSH access and terminal tools let you manage your environment.</p>
            </div>
            <!-- Feature 3 -->
            <div class="bg-white/80 backdrop-blur hover:bg-white border border-gray-200/80 hover:border-primary/30 shadow-sm hover:shadow-xl rounded-2xl p-8 transition-all duration-300 hover:-translate-y-1 flex flex-col group text-center items-center">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 border border-gray-200 border-primary/20 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900">Git Ready</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Connect GitHub or GitLab and configure instant deployments.</p>
            </div>
            <!-- Feature 4 -->
            <div class="bg-white/80 backdrop-blur hover:bg-white border border-gray-200/80 hover:border-primary/30 shadow-sm hover:shadow-xl rounded-2xl p-8 transition-all duration-300 hover:-translate-y-1 flex flex-col group text-center items-center">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 border border-gray-200 border-primary/20 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900">Flexible Config</h3>
                <p class="text-sm text-gray-600 leading-relaxed">Switch Node.js versions and monitor PM2 logs in real-time.</p>
            </div>
            <!-- Feature 5 -->
            <div class="bg-white/80 backdrop-blur hover:bg-white border border-gray-200/80 hover:border-primary/30 shadow-sm hover:shadow-xl rounded-2xl p-8 transition-all duration-300 hover:-translate-y-1 flex flex-col group text-center items-center">
                <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 border border-gray-200 border-primary/20 transition-transform duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900">Expert Support</h3>
                <p class="text-sm text-gray-600 leading-relaxed font-sans">24/7 specialized help from JavaScript backend experts.</p>
            </div>
        </div>
    </div>
</section>


<!-- Section 3: Why Choose Us Section -->
<section class="bg-white py-10 lg:py-24 relative overflow-hidden z-10">
    <div class="container mx-auto px-4 max-w-screen-xl relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <!-- Left Content: List of Benefits -->
            <div class="lg:w-1/2">
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary font-bold text-xs uppercase tracking-wider mb-4">
                    Enterprise Class
                </span>
                <h2 class="text-3xl md:text-4xl font-bold mb-6 text-gray-900 leading-tight">
                    Why Developers Choose Our Node.js Hosting
                </h2>
                <p class="text-lg text-gray-600 mb-10 leading-relaxed">
                    We are not just another hosting provider; we are your performance partner. With full-stack control, rock-solid security, and speeds that keep up with your ideas, we make sure your apps run like a dream.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <!-- Benefit 1 -->
                    <div class="flex items-start bg-gray-50/50 p-4 rounded-xl border border-gray-200 border-gray-100 hover:border-primary/20 transition-all duration-300">
                        <div class="bg-primary/15 text-primary rounded-lg p-2.5 mr-4 flex-shrink-0">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-sm">Faster Load Times</h3>
                            <p class="text-gray-600 text-xs leading-relaxed">Our advanced caching tech makes your application load in a flash.</p>
                        </div>
                    </div>
                    <!-- Benefit 2 -->
                    <div class="flex items-start bg-gray-50/50 p-4 rounded-xl border border-gray-200 border-gray-100 hover:border-primary/20 transition-all duration-300">
                        <div class="bg-primary/15 text-primary rounded-lg p-2.5 mr-4 flex-shrink-0">
                            <i class="fas fa-lock text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-sm">Autopilot Security</h3>
                            <p class="text-gray-600 text-xs leading-relaxed">Every plan comes with free SSL, keeping your users secure from the start.</p>
                        </div>
                    </div>
                    <!-- Benefit 3 -->
                    <div class="flex items-start bg-gray-50/50 p-4 rounded-xl border border-gray-200 border-gray-105 hover:border-primary/20 transition-all duration-300">
                        <div class="bg-primary/15 text-primary rounded-lg p-2.5 mr-4 flex-shrink-0">
                            <i class="fas fa-hdd text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-sm">NVMe SSD Storage</h3>
                            <p class="text-gray-600 text-xs leading-relaxed">High-performance drives make sure your application data moves instantly.</p>
                        </div>
                    </div>
                    <!-- Benefit 4 -->
                    <div class="flex items-start bg-gray-50/50 p-4 rounded-xl border border-gray-200 border-gray-100 hover:border-primary/20 transition-all duration-300">
                        <div class="bg-primary/15 text-primary rounded-lg p-2.5 mr-4 flex-shrink-0">
                            <i class="fas fa-shield-alt text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-sm">Active Firewall</h3>
                            <p class="text-gray-600 text-xs leading-relaxed">A smart security stack works behind the scenes to stop malicious threats.</p>
                        </div>
                    </div>
                    <!-- Benefit 5 -->
                    <div class="flex items-start bg-gray-50/50 p-4 rounded-xl border border-gray-200 border-gray-100 hover:border-primary/20 transition-all duration-300">
                        <div class="bg-primary/15 text-primary rounded-lg p-2.5 mr-4 flex-shrink-0">
                            <i class="fas fa-sync text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-sm">Automated Backups</h3>
                            <p class="text-gray-600 text-xs leading-relaxed">Daily backups allow you to easily roll back and recover in single click.</p>
                        </div>
                    </div>
                    <!-- Benefit 6 -->
                    <div class="flex items-start bg-gray-50/50 p-4 rounded-xl border border-gray-200 border-gray-100 hover:border-primary/20 transition-all duration-300">
                        <div class="bg-primary/15 text-primary rounded-lg p-2.5 mr-4 flex-shrink-0">
                            <i class="fas fa-rocket text-xs"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-sm">Go Live in Seconds</h3>
                            <p class="text-gray-600 text-xs leading-relaxed font-sans">Deploy Node.js instantly without command line delays or configuration blocks.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content: CTA Box -->
            <div class="lg:w-1/2 flex justify-center w-full">
                <div class="bg-gray-50 border border-gray-200 rounded-3xl p-10 max-w-md w-full shadow-lg relative overflow-hidden group">
                    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-primary/5 via-transparent to-transparent pointer-events-none"></div>
                    <div class="text-center mb-8 relative z-10">
                        <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 border border-gray-200 border-primary/20 transition-transform duration-300 group-hover:scale-110">
                            <i class="fas fa-rocket text-2xl text-primary"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Ready to Deploy?</h3>
                        <p class="text-sm text-gray-600 leading-relaxed font-sans">Get the speed, freedom and professional support you need for your Node.js apps.</p>
                    </div>
                    <div class="space-y-4 relative z-10 mb-8 font-sans">
                        <div class="flex items-center text-sm">
                            <i class="fas fa-check-circle text-primary mr-3 text-lg"></i>
                            <span class="text-gray-700 font-medium">Free Website Migration</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="fas fa-check-circle text-primary mr-3 text-lg"></i>
                            <span class="text-gray-700 font-medium">24/7/365 Expert Developer Support</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="fas fa-check-circle text-primary mr-3 text-lg"></i>
                            <span class="text-gray-705 font-medium">Extensive Knowledge Base & Docs</span>
                        </div>
                    </div>
                    <a href="#plans" class="btn-accent text-white w-full text-center py-4 rounded-xl font-bold transition duration-300 block shadow-[0_4px_14px_0_rgba(168,85,247,0.3)] hover:shadow-[0_6px_20px_0_rgba(168,85,247,0.5)]">
                        Start Building Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section --> <div class="rounded-xl p-8 px-18 bg-white" > <h2 class="text-3xl font-bold font-poppins mb-8 text-center text-gray-900">Frequently Asked Questions</h2> <div class="space-y-4"> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-900"> <span>What makes Node.js hosting different from regular hosting?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p> Node.js hosting is designed for JavaScript apps, offering features like background process handling, multiple version switching, PM2 process management, and real-time monitoring.</p> </div> </div> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-900"> <span>Can I host multiple apps on one plan?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>Yes, our plans support multiple Node.js apps from a single dashboard.</p> </div> </div> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-900"> <span>Which Node.js versions do you support?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>We support all major versions, including 11, 12, 14, 16, 18, 19, 20, 22, and 24.</p> </div> </div> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-900"> <span>Do you offer free migrations?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>Yes, we provide free migrations with no downtime, even for complex apps.</p> </div> </div> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-900"> <span>Is Node.js hosting right for me?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>Node.js hosting is ideal if you require speed, scalability, and real-time performance for applications such as chatbots, APIs, or live streaming.</p> </div> </div> </div> </div> <!-- Blog Section --> <section class="bg-white py-10 lg:py-20"> <div class="container max-w-screen-xl mx-auto px-4"> <!-- Heading + Button --> <div class="flex justify-between items-center mb-10"> <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Find out About VPS Web Hosting Tips</h2> <a href="{{ url('/articles') }}" class="btn-accent text-white px-6 py-2 rounded-lg transition"> View all posts </a> </div> <!-- Cards Grid --> @if($blogs->isNotEmpty()) <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"> @foreach($blogs as $blog) <div class="rounded-xl overflow-hidden transition hover:border-primary/30" > <img src="{{ asset($blog->thumbnail) }}" alt="{{ $blog->title }}" class="w-full h-40 object-cover"> <div class="p-5"> <p class="text-sm text-gray-500 font-semibold">CloudCareHost</p> <h3 class="text-lg font-semibold mb-2 "> @php $path = $blog->type === 'blog' ? 'single-articles/' . $blog->slug : ($blog->type === 'kb' ? 'knowledge-base/' . $blog->slug : '#'); @endphp <a href="{{ url($path) }}" class="hover:text-primary"> {{ Str::limit($blog->title, 70) }} </a> </h3> <span class="text-gray-500 text-sm"> {{-- Example: You can fetch category name if you join categories --}} {{ $blog->type ?? 'General' }} </span> </div> </div> @endforeach </div> @endif </div> </section> <script> document.addEventListener('DOMContentLoaded', function () { // FAQ toggle functionality const faqToggles = document.querySelectorAll('.faq-toggle'); faqToggles.forEach(toggle => { toggle.addEventListener('click', function () { const content = this.parentElement.querySelector('.faq-content'); const icon = this.querySelector('i'); content.classList.toggle('hidden'); icon.classList.toggle('rotate-180'); }); }); }); </script> @push('schema')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "ItemList", "name": "Node.js Hosting Plans", "itemListElement": [
@foreach($data as $index => $plan)
{ "@@type": "Product", "position": {{ $index + 1 }}, "name": "{{ $plan->name }}", "description": "Node.js hosting with SSH access, Git support and scalable performance.", "url": "{{ $plan->product_url }}", "image": "{{ asset('images/vectors/nodejs-hosting.svg') }}", "sku": "{{ $plan->slug2 }}", "brand": { "@@type": "Brand", "name": "CloudCareHost" }, "offers": { "@@type": "Offer", "priceCurrency": "USD", "price": "{{ $plan->usd_monthly }}", "availability": "https://schema.org/InStock", "url": "{{ $plan->product_url }}" }
}{{ !$loop->last ? ',' : '' }}
@endforeach ]
}
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "FAQPage", "mainEntity": [ { "@@type": "Question", "name": "What is Node.js hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "Node.js hosting allows you to deploy and run JavaScript applications on a server environment optimized for asynchronous event-driven applications." } }, { "@@type": "Question", "name": "Can I run multiple Node.js applications?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. You can run multiple Node.js apps and manage them via Node version selector, terminal and process manager." } }, { "@@type": "Question", "name": "Do you support the latest Node.js versions?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. We support multiple Node.js versions including 16.x, 18.x, 20.x, 22.x and newer releases." } }, { "@@type": "Question", "name": "Is SSH access available?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. All Node.js hosting plans come with full SSH access for developers." } } ]
}
</script>
@endpush @include('hosting.partials.collection-plans') </x-hosting-layout>
