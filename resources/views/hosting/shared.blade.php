<x-hosting-layout title="Launch Your Website in Minutes with Powerful Shared Hosting" description="Step into the online world with hosting optimized for performance and user-friendliness."> @section('title', 'Shared Hosting with cPanel | Affordable & Reliable - CloudCareHost') @section('meta_description', 'Get easy-to-use shared hosting with cPanel, SSD storage, free SSL, and 24/7 support. Perfect for personal websites, startups, and small businesses.') @section('meta_keywords', 'shared hosting, cpanel hosting, best shared hosting, affordable shared hosting, shared hosting provider, secure shared hosting, fast shared hosting') @section('meta_author', 'Cloud Care Host') <div class="mb-12"> <!-- <section class="bg-white relative bg-gradient-to-br from-sky-50 to-white text-gray-900"> <div class="absolute inset-0 bg-blue-50"></div> <div class="relative container mx-auto px-6 lg:px-20 py-10 lg:py-20 lg:py-28 flex flex-col lg:flex-row items-center gap-12"> <div class="flex-1 text-center lg:text-left"> <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6"> Power Your Online Presence with <span class="text-primary">CloudCareHost</span> </h1> <p class="text-lg lg:text-xl mb-8 text-gray-800 max-w-2xl"> Secure, reliable, and blazing-fast hosting solutions designed for businesses, developers, and eCommerce success. </p> <div class="flex flex-col sm:flex-row items-center gap-4"> <a href="#plans" class="bg-primary text-black font-semibold px-6 py-3 rounded-xl shadow-lg hover:bg-yellow-300 transition"> 🚀 Get Started </a> <a href="#learn-more" class="bg-blue-50 border border-gray-200 border-gray-900 px-6 py-3 rounded-xl font-semibold hover:bg-blue-50 transition"> Learn More </a> </div> <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-12"> <div class="p-4 backdrop-blur-md rounded-xl shadow-lg"> <h3 class="font-bold text-xl mb-2">⚡ Optimized Speed</h3> <p class="text-sm text-gray-800">Enjoy lightning-fast load times with our high-performance servers.</p> </div> <div class="p-4 backdrop-blur-md rounded-xl shadow-lg"> <h3 class="font-bold text-xl mb-2">🔒 Secure & Reliable</h3> <p class="text-sm text-gray-800">99.9% uptime guarantee with advanced security protocols. </p> </div> <div class="p-4 backdrop-blur-md rounded-xl shadow-lg"> <h3 class="font-bold text-xl mb-2">🌍 Global Support</h3> <p class="text-sm text-gray-800">24/7 expert support available anytime, anywhere.</p> </div> </div> </div> <div class="flex-1 relative"> <img src="https://cdn-icons-png.flaticon.com/512/4228/4228696.png" alt="Hosting Illustration" class="w-full max-w-md mx-auto drop-shadow-2xl"> <div class="absolute -bottom-6 -right-6 bg-primary text-black px-5 py-2 rounded-xl font-semibold shadow-lg"> ⭐ Recommended by Professionals </div> </div> </div> </section> --> <!-- Hero Section --> <section class="bg-white relative overflow-hidden" > <div style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.08) 0%, transparent 70%); position: absolute; inset: 0;"></div> <div class="relative py-18"> <div class="container max-w-screen-xl mx-auto mx-auto mx-auto px-4 flex flex-col lg:flex-row lg:space-x-4 items-center"> <div class="lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left animate__animated animate__fadeInDown"> <h1 class="text-3xl md:text-5xl font-bold font-poppins text-gray-900 mb-6 leading-tight"> Launch Your Website in Minutes with Powerful Shared Hosting</h1> <p class="text-lg text-gray-600 mb-8 animate__animated animate__fadeInDown animate__delay-1s"> Step into the online world with hosting optimized for performance and user friendliness.</p> <!-- <div class="max-w-lg mx-auto lg:mx-0 mb-6 animate__animated animate__fadeInUp animate__delay-1s"> <form class="flex flex-col sm:flex-row gap-0 sm:gap-0 shadow-xl rounded-lg overflow-hidden"> <input type="text" placeholder="Find your perfect domain name..." class="flex-grow px-5 py-4 focus:outline-none text-gray-700"> <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 px-6 py-4 font-medium transition-colors">Search</button> </form> </div> --> <div class="flex flex-wrap justify-center mb-8 lg:justify-start gap-3 animate__animated animate__fadeIn animate__delay-2s"> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700"> 99.9% Uptime Guarantee</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700"> Free SSL</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700">24/7 Support</span> <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-700"> cPanel Access</span> <!-- <span class="bg-white px-4 py-2 rounded-full text-sm font-medium shadow-sm">cPanel + WHM</span> --> <!-- <span class="bg-white px-4 py-2 rounded-full text-sm font-medium shadow-sm">cPanel + WHM</span> --> </div> @php $startingPrice = null; $maxDiscount = 0; $currencyPrefix = '$'; foreach($data as $plan) { $price = null; $discount = 0; if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { $price = $plan->usd_triennially / 36; $discount = $plan->usd_discounted_triennially ?? 0; } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { $price = $plan->usd_biennially / 24; $discount = $plan->usd_discounted_biennially ?? 0; } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { $price = $plan->usd_annually / 12; $discount = $plan->usd_discounted_annually ?? 0; } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { $price = $plan->usd_monthly; $discount = 0; } if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { $startingPrice = $price; $maxDiscount = $discount; $currencyPrefix = $plan->usd_prefix; } } @endphp @if($startingPrice !== null) <div class="mb-6 text-left"> <span class="text-xs text-neutral-400 block uppercase tracking-wider mb-1 font-semibold">Starting at</span> <div class="flex items-baseline gap-2 flex-wrap"> <span class="text-3xl font-extrabold text-gray-900 font-poppins"> {{ $currencyPrefix }}{{ number_format($startingPrice, 2) }}<span class="text-sm font-normal text-neutral-400">/mo*</span> </span> @if($maxDiscount > 0) <span class="bg-primary/10 text-primary text-xs font-semibold px-2.5 py-1 rounded-full border border-gray-200 border-primary/20"> Save {{ $maxDiscount }}% </span> @endif </div> </div> @endif <a href="#plansData" class="block w-47 btn-accent text-white text-center py-2 px-4 rounded-lg font-medium transition-colors"> View Hosting Plans </a> </div> <div class="lg:w-1/2 animate__animated animate__fadeInRight animate__delay-1s"> <x-vector-illustration name="shared-hosting" alt="Cloud Hosting Illustration" class="max-w-full animate-float" /> </div> </div> </div> </section> <!-- Description Section --> <!-- <div class="mb-12"> <h2 class="text-3xl font-bold font-poppins mb-6">Shared Hosting Solutions</h2> <p class="text-gray-600 mb-6">Our shared hosting plans are perfect for individuals and small businesses looking for an affordable way to get online. With our easy-to-use control panel and one-click installs, you can have your website up and running in minutes.</p> <div class="bg-blue-50 border-l-4 border-primary-hover p-4 mb-6"> <h3 class="font-bold text-orange-800 mb-2">Best For:</h3> <ul class="list-disc list-inside text-gray-700"> <li>Personal websites and blogs</li> <li>Small business websites</li> <li>Portfolio sites</li> <li>Low-traffic websites</li> </ul> </div> <h3 class="text-xl font-bold mb-4">Key Features:</h3> <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8"> <div class="flex items-start"> <i class="fas fa-check-circle text-primary mt-1 mr-2"></i> <span>99.9% Uptime Guarantee</span> </div> <div class="flex items-start"> <i class="fas fa-check-circle text-primary mt-1 mr-2"></i> <span>Free SSL Certificate</span> </div> <div class="flex items-start"> <i class="fas fa-check-circle text-primary mt-1 mr-2"></i> <span>Unlimited Bandwidth</span> </div> <div class="flex items-start"> <i class="fas fa-check-circle text-primary mt-1 mr-2"></i> <span>100+ One-Click Installs</span> </div> <div class="flex items-start"> <i class="fas fa-check-circle text-primary mt-1 mr-2"></i> <span>Free Website Migration</span> </div> <div class="flex items-start"> <i class="fas fa-check-circle text-primary mt-1 mr-2"></i> <span>24/7 Customer Support</span> </div> </div> </div> --> <!-- Billing Cycle Toggle --> <!-- <div class="mb-8"> <div class="flex items-center justify-between mb-4 max-w-md mx-auto"> <span class="font-medium">Billing Cycle</span> <div class="flex items-center"> <span class="mr-3">Monthly</span> <label class="relative inline-flex items-center cursor-pointer"> <input type="checkbox" class="sr-only peer" id="billing-toggle"> <div class="w-11 h-6 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-gray-900 after:content-["'] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-hover"> </div> <span class="ml-3">Yearly (Save 50%)</span> </label> </div> </div> </div> --> <!-- Plans Grid Section --> <!-- <h3 class="text-2xl font-bold mb-6 text-center">Choose Your Shared Hosting Plan</h3> --> <!-- @foreach($data as $plan) <div class="card mb-3"> <div class="card-body"> <h3>{{ $plan->name }}</h3> </div> </div> @endforeach --> <!-- Billing Toggle --> <section class="bg-white py-10 lg:py-20"> <div id="plansData" class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl md:text-4xl font-bold font-poppins text-center text-gray-900 mb-4">The Right Hosting for Every Stage of Your Journey</h2> <p class="text-gray-600 text-lg text-center max-w-2xl mx-auto mb-8"> Choose a plan that fits your budget, focus on building your website, and watch it grow. Our hosting is built to expand with you, every step of the way. </p> <div id="plans" class="flex justify-center mb-8"> <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full"> <button data-period="monthly" class="px-4 py-2 rounded-md font-medium billing-btn bg-primary-hover text-white">Monthly</button> <button data-period="annually" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> Yearly @if(($data[0]->usd_discounted_annually ?? 0) > 0) (Save {{ $data[0]->usd_discounted_annually }}%) @endif </button> <button data-period="biennially" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> 2 Years @if(($data[0]->usd_discounted_biennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_biennially }}%) @endif </button> <button data-period="triennially" class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-600"> 3 Years @if(($data[0]->usd_discounted_triennially ?? 0) > 0) (Save {{ $data[0]->usd_discounted_triennially }}%) @endif </button> </div> </div> <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"> @foreach($data as $plan)
<div class="plan-card p-6 md:p-8 lg:p-10 flex flex-col transform transition-all duration-300 {{ $loop->index == 1 ? 'lg:scale-105 z-10 scale-100' : '' }} relative h-full bg-[#f3f6fa] rounded-[24px] lg:rounded-[36px]" style="border: 2px solid #0EA5E9; box-shadow: 12px 12px 24px rgba(163, 177, 198, 0.4), -12px -12px 24px rgba(255, 255, 255, 0.8), inset 4px 4px 10px rgba(255, 255, 255, 0.7), inset -4px -4px 10px rgba(163, 177, 198, 0.1);" data-plan="{{ $plan->slug2 ?? '' }}">
    @if($loop->index == 1)
    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg shadow-sky-500/30">Most Popular</span></div>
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
            <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{{ $plan->usd_prefix ?? '$' }}">{{ $plan->usd_prefix ?? '$' }}{{ $plan->usd_monthly ?? 0 }}</span><span class="text-xl text-gray-500 font-medium">/mo</span>
        </div>
        <p class="text-sm text-gray-500 plan-total" data-monthly="Billed monthly" data-annually="{{ $plan->usd_prefix ?? '$' }}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{{ $plan->usd_prefix ?? '$' }}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{{ $plan->usd_prefix ?? '$' }}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
        <div class="text-xs text-gray-500 line-through mt-0.5 original-price font-medium" data-monthly="" data-annually="Originally {{ $plan->usd_prefix ?? '$' }}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {{ $plan->usd_prefix ?? '$' }}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {{ $plan->usd_prefix ?? '$' }}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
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
@endforeach </div> </div> </section> <script>
            document.addEventListener('DOMContentLoaded', function () {
                const billingButtons = document.querySelectorAll('.billing-btn');
                const defaultPeriod = 'monthly';

                // Function to safely get element or return null
                function safeQuerySelector(selector, parent = document) {
                    try {
                        return parent.querySelector(selector);
                    } catch (e) {
                        console.error('Error selecting element:', e);
                        return null;
                    }
                }

                // Function to update all plan prices
                function updatePrices(period) {
                    // Update button styles
                    billingButtons.forEach(btn => {
                        if (btn && btn.dataset.period === period) {
                            btn.classList.remove('bg-transparent', 'text-gray-400');
                            btn.classList.add('bg-orange-600', 'text-white');
                        } else if (btn) {
                            btn.classList.remove('bg-orange-600', 'text-white');
                            btn.classList.add('bg-transparent', 'text-gray-400');
                        }
                    });

                    // Update plan prices - safely handle cases where elements might not exist
                    const planCards = document.querySelectorAll('.plan-card');

                    planCards.forEach(card => {
                        if (!card) return;

                        const priceElement = safeQuerySelector('.plan-price', card);
                        const totalElement = safeQuerySelector('.plan-total', card);
                        const originalPriceElement = safeQuerySelector('.original-price', card);
                        const discountBadge = safeQuerySelector('.discount-badge', card);

                        // Check if all required elements exist
                        if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) {
                            console.warn('Missing pricing elements in plan card');
                            return;
                        }

                        // Get the price data from data attributes
                        
                        const curr = priceElement.dataset.curr;
                        const monthlyPrice = parseFloat(priceElement.dataset.monthly);
                        const periodPrice = parseFloat(priceElement.dataset[period]);
                        console.log("Hitesh",curr);
                        // Validate prices
                        if (isNaN(monthlyPrice) || isNaN(periodPrice)) {
                            console.error('Invalid price data for period:', period);
                            return;
                        }

                        // Calculate the equivalent monthly price for display
                        let months = 1;
                        if (period === 'annually') months = 12;
                        if (period === 'biennially') months = 24;
                        if (period === 'triennially') months = 36;

                        const equivalentMonthlyPrice = (periodPrice / months).toFixed(2);

                        // Update the displayed price
                        priceElement.textContent = `${curr}${equivalentMonthlyPrice}`;

                        // Update the billing description
                        if (totalElement.dataset[period]) {
                            totalElement.textContent = totalElement.dataset[period];
                        }

                        // Update the original price if applicable
                        if (originalPriceElement.dataset[period]) {
                            originalPriceElement.textContent = originalPriceElement.dataset[period];
                        } else {
                            originalPriceElement.textContent = '';
                        }

                        // Show/hide discount badge for non-monthly periods
                        if (period === 'monthly') {
                            discountBadge.classList.add('hidden');
                        } else {
                            // Calculate the actual discount percentage
                            const fullPrice = monthlyPrice * months;
                            const discountPercent = Math.round((1 - (periodPrice / fullPrice)) * 100);

                            const discountPercentElement = safeQuerySelector('.discount-percent', discountBadge);
                            if (discountPercentElement) {
                                discountPercentElement.textContent = discountPercent;
                            }

                            if (discountPercent > 0) {
                                discountBadge.classList.remove('hidden');
                            } else {
                                discountBadge.classList.add('hidden');
                            }
                        }
                    });
                }

                // Set up click events for billing period buttons
                billingButtons.forEach(button => {
                    if (button) {
                        button.addEventListener('click', function () {
                            const period = this.dataset.period;
                            updatePrices(period);
                        });
                    }
                });

                // Initialize with default period only if we have billing buttons
                if (billingButtons.length > 0) {
                    updatePrices(defaultPeriod);
                }
            });

            // Handle currency API errors gracefully
            if (typeof loadCurrencies === 'function') {
                // Wrap the currency loading in a try-catch
                try {
                    loadCurrencies();
                } catch (e) {
                    console.error('Error loading currencies:', e);
                    // You might want to hide currency switcher or show a message
                    const currencySwitcher = document.querySelector('.currency-switcher');
                    if (currencySwitcher) {
                        currencySwitcher.style.display = 'none';
                    }
                }
            }
        </script> <style> .discount-badge.hidden { display: none !important; } </style> <!-- <h3>{{ $data[0]->name }}</h3> --> <!-- Performance Section --> <!-- <div class="rounded-xl shadow-md p-8 mb-16"> <h2 class="text-3xl font-bold font-poppins mb-8 text-center">Performance Optimized</h2> <div class="grid grid-cols-1 md:grid-cols-3 gap-8"> <div class="text-center"> <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-primary-hover text-2xl mx-auto mb-4"> <i class="fas fa-bolt"></i> </div> <h3 class="text-xl font-bold mb-2">SSD Storage</h3> <p class="text-gray-600">Our servers use lightning-fast SSD storage for up to 20x faster load times compared to traditional HDDs.</p> </div> <div class="text-center"> <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-primary-hover text-2xl mx-auto mb-4"> <i class="fas fa-network-wired"></i> </div> <h3 class="text-xl font-bold mb-2">LiteSpeed Web Server</h3> <p class="text-gray-600">LiteSpeed provides superior performance with lower resource usage compared to Apache.</p> </div> <div class="text-center"> <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-primary-hover text-2xl mx-auto mb-4"> <i class="fas fa-memory"></i> </div> <h3 class="text-xl font-bold mb-2">Advanced Caching</h3> <p class="text-gray-600">Built-in caching mechanisms ensure your visitors get the fastest possible experience.</p> </div> </div> </div> --> <!-- Section --> <section class="bg-white py-16"> <div style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(59, 130, 246, 0.1) 100%); border-top: 1px solid rgba(55, 65, 81, 0.5); border-bottom: 1px solid rgba(55, 65, 81, 0.5);" class="text-gray-900 py-6"> <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 text-center gap-6"> <div class="flex items-center justify-center space-x-2"> <i class="fas fa-server text-2xl text-primary"></i> <span class="font-semibold">99.99% UPTIME</span> </div> <div class="flex items-center justify-center space-x-2"> <i class="fas fa-undo text-2xl text-primary"></i> <span class="font-semibold">MONEY-BACK GUARANTEE</span> </div> <div class="flex items-center justify-center space-x-2"> <i class="fas fa-bolt text-2xl text-primary"></i> <span class="font-semibold">ULTRA-FAST PLATFORM</span> </div> </div> </div> <div class="container max-w-screen-xl mx-auto px-6 mb-8 mt-12 grid grid-cols-1 md:grid-cols-2 gap-12 items-center"> <!-- Left Content --> <div> <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"> Top Reasons to Host Your Website with Us </h2> <!-- text-gray-600 text-lg mb-6 --> <p class="text-gray-600 mb-4"> CloudCareHost gives you fast, secure, and reliable shared hosting — built to help your website load faster and make a great first impression. With free SSL, daily backups, and easy cPanel access, managing your site is simple and stress-free. </p> <p class="text-gray-600 mb-4"> Our NVMe SSD-powered servers deliver lightning-fast performance with one-click app installs and optimized uptime. You'll be ready to launch in minutes — with hosting designed to grow with your business or blog. </p> <p class="text-gray-600 mb-4"> Enjoy honest pricing, no hidden charges, and expert support that actually solves your problems. We also include free website migration and a satisfaction guaranteebecause your peace of mind matters. </p> <!-- <p class="text-gray-500 mb-6"> Boost your sales and internet presence, and improve your bottom line with web hosting features designed for your web project. </p> --> <a href="#plans" class="inline-block btn-accent text-white font-semibold px-8 py-4 rounded-lg transition"> Get Started Now </a> </div> <!-- Right Image --> <div class="flex justify-center"> <x-vector-illustration name="shared-hosting" alt="Top Reasons to Host Your Website with Us" class="max-w-md w-full" /> </div> </div> <h2 class="text-3xl font-bold font-poppins mb-8 text-center text-gray-900">Why CloudCareHost Shared Hosting?</h2> <div class="container max-w-screen-xl mx-auto px-4"> <!-- Top Features --> <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center mb-16"> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-tags"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Affordable Pricing</h3> <p class="text-gray-600">No hidden fees or surprise charges.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-headset"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Reliable Support</h3> <p class="text-gray-600">24/7 live chat, email, and ticket support.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-cloud"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Stress-Free Hosting</h3> <p class="text-gray-600">Focus on your content or business, not server management.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-rocket"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Fast Setup</h3> <p class="text-gray-600">Get your website online in minutes.</p> </div> </div> <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center mb-16"> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-database"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Automatic Backups</h3> <p class="text-gray-600">Daily backups to protect your data.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-shield-virus"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Malware Protection</h3> <p class="text-gray-600">Keep your website safe from threats.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-envelope"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Email Hosting</h3> <p class="text-gray-600">Professional email accounts with your domain.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-6 rounded-xl"> <div class="text-primary text-3xl mb-4"> <i class="fas fa-chart-line"></i> </div> <h3 class="text-lg font-bold text-gray-900 mb-2">Analytics & Metrics</h3> <p class="text-gray-600">Track performance and optimize your website easily.</p> </div> </div> </div> </section> <!-- Features Section --> <section class="bg-white py-14"> <div class="container max-w-screen-xl mx-auto mx-auto mx-auto px-4"> <h2 class="text-3xl md:text-4xl font-bold font-poppins text-center text-gray-900 mb-10">Feature-Rich Shared Hosting </h2> <!-- <p class="text-gray-500 text-lg text-center max-w-2xl mx-auto mb-16">From domains to hosting, we've got you covered</p> --> <div class="grid grid-cols-1 md:grid-cols-3 gap-8"> <div class="bg-white border border-gray-200 shadow-sm p-8 rounded-xl"> <div class="w-20 h-20 rounded-full flex items-center justify-center text-primary text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);"> <i class="fas fa-server"></i> </div> <h3 class="text-xl font-bold text-gray-900 text-center mb-3">SSD & NVMe Storage for Lightning-Fast Performance </h3> <p class="text-gray-600 text-center">CloudCareHost uses high-speed SSD and NVMe drives to deliver your website's content instantly. Faster websites reduce bounce rates, increase visitor engagement, and improve SEO rankings.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-8 rounded-xl"> <div class="w-20 h-20 rounded-full flex items-center justify-center text-primary text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);"> <i class="fas fa-shield-alt"></i> </div> <h3 class="text-xl font-bold text-gray-900 text-center mb-3">Easy Website Management</h3> <p class="text-gray-600 text-center">With cPanel + WHM, managing your website, emails, domains, and databases is simple. One-click installers let you launch WordPress, Joomla, or WooCommerce sites in seconds. </p> </div> <div class="bg-white border border-gray-200 shadow-sm p-8 rounded-xl"> <div class="w-20 h-20 rounded-full flex items-center justify-center text-primary text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);"> <i class="fas fa-headset"></i> </div> <h3 class="text-xl font-bold text-gray-900 text-center mb-3">Free SSL Certificates & Security</h3> <p class="text-gray-600 text-center">Every shared hosting account comes with a free SSL certificate. This ensures secure connections, protects user data, and increases trust with your visitors. Additional security features like firewalls, malware scanning, and regular updates keep your site safe.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-8 rounded-xl"> <div class="w-20 h-20 rounded-full flex items-center justify-center text-primary text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);"> <i class="fas fa-server"></i> </div> <h3 class="text-xl font-bold text-gray-900 text-center mb-3">Global Data Centers for Faster Loading</h3> <p class="text-gray-600 text-center">Host your website in the closest data center to your audience. Faster page loads improve user experience, search engine ranking, and conversion rates, whether your visitors are across the city or across the globe.</p> </div> <div class="bg-white border border-gray-200 shadow-sm p-8 rounded-xl"> <div class="w-20 h-20 rounded-full flex items-center justify-center text-primary text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);"> <i class="fas fa-shield-alt"></i> </div> <h3 class="text-xl font-bold text-gray-900 text-center mb-3">Scalable Resources</h3> <p class="text-gray-600 text-center">Start small with shared hosting and scale up as your website grows. When your traffic increases, you can upgrade to VPS or Dedicated Hosting without losing data or experiencing downtime. </p> </div> <div class="bg-white border border-gray-200 shadow-sm p-8 rounded-xl"> <div class="w-20 h-20 rounded-full flex items-center justify-center text-primary text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);"> <i class="fas fa-headset"></i> </div> <h3 class="text-xl font-bold text-gray-900 text-center mb-3">Developer-Friendly Features</h3> <p class="text-gray-600 text-center">Even on shared hosting, you get access to: PHP, MySQL, and Python support SSH access on advanced plans APIs and Git integration WordPress, WooCommerce, Laravel, and other one-click app installations Developers and tech-savvy users can deploy projects efficiently without moving to higher-tier hosting immediately. </p> </div> </div> </div> </section> <!-- FAQ Section --> <div class="section-dark py-12 px-18" > <div class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl font-bold font-poppins mb-8 text-center text-gray-900">Frequently Asked Questions</h2> <div class="space-y-4"> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium text-gray-900 faq-toggle"> <span>What is shared hosting?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>Shared hosting is a type of web hosting where multiple websites share the same server resources. It's the most affordable hosting option and is perfect for small websites, blogs, and personal projects that don't require dedicated resources.</p> </div> </div> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium text-gray-900 faq-toggle"> <span>Can I upgrade my plan later?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>Yes, you can upgrade your shared hosting plan at any time without any downtime. Our support team can help you migrate to a higher plan or even to a VPS or dedicated server when your website grows.</p> </div> </div> <div class="border-b border-gray-200/50 pb-4"> <button class="flex justify-between items-center w-full text-left font-medium text-gray-900 faq-toggle"> <span>Do you offer a money-back guarantee?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>Yes, we offer a 30-day money-back guarantee on all our shared hosting plans. If you're not satisfied with our service, you can cancel within the first 30 days for a full refund. </p> </div> </div> <div class="pb-4"> <button class="flex justify-between items-center w-full text-left font-medium text-gray-900 faq-toggle"> <span>What control panel do you use?</span> <i class="fas fa-chevron-down transition-transform text-gray-600"></i> </button> <div class="mt-2 text-gray-600 hidden faq-content"> <p>We use cPanel, the industry-standard hosting control panel that makes managing your website, emails, databases, and files simple and intuitive.</p> </div> </div> </div> </div> </div> <!-- Blog Section --> <section class="bg-white py-10 lg:py-20"> <div class="container max-w-screen-xl mx-auto px-4"> <!-- Heading + Button --> <div class="flex justify-between items-center mb-10"> <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Find out About Shared Web Hosting Tips</h2> <a href="{{ url('/articles') }}" class="btn-accent text-white px-6 py-2 rounded-lg transition"> View all posts </a> </div> <!-- Cards Grid --> @if($blogs->isNotEmpty()) <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"> @foreach($blogs as $blog) <div class="bg-white border border-gray-200 shadow-sm rounded-xl overflow-hidden"> <img src="{{ asset($blog->thumbnail) }}" alt="{{ $blog->title }}" class="w-full h-40 object-cover"> <div class="p-5"> <p class="text-sm text-gray-500 font-semibold">CloudCareHost</p> <h3 class="text-lg font-semibold  mb-2"> @php $path = $blog->type === 'blog' ? 'single-articles/' . $blog->slug : ($blog->type === 'kb' ? 'knowledge-base/' . $blog->slug : '#'); @endphp <a href="{{ url($path) }}" class="hover:text-primary transition-colors"> {{ Str::limit($blog->title, 70) }} </a> </h3> <span class="text-gray-500 text-sm"> {{-- Example: You can fetch category name if you join categories --}} {{ $blog->type ?? 'General' }} </span> </div> </div> @endforeach </div> @endif </div> </section> <script>
            document.addEventListener('DOMContentLoaded', function () {
                // FAQ toggle functionality
                const faqToggles = document.querySelectorAll('.faq-toggle');

                faqToggles.forEach(toggle => {
                    toggle.addEventListener('click', function () {
                        const content = this.parentElement.querySelector('.faq-content');
                        const icon = this.querySelector('i');
                        content.classList.toggle('hidden');
                        icon.classList.toggle('rotate-180');
                    });
                });
            });
        </script> @push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ItemList",
  "name": "Shared Hosting Plans",
  "itemListElement": [
@foreach($data as $index => $plan)
{
  "@@type": "Product",
  "position": {{ $index + 1 }},
  "name": "{{ $plan->name }}",
  "description": "Shared hosting with cPanel, SSL and SSD storage.",
  "url": "{{ $plan->product_url }}",
  "image": "{{ asset('images/vectors/shared-hosting.svg') }}",
  "sku": "{{ $plan->slug2 }}",
  "brand": { "@@type": "Brand", "name": "CloudCareHost" },
  "offers": {
    "@@type": "Offer",
    "priceCurrency": "USD",
    "price": "{{ $plan->usd_monthly }}",
    "availability": "https://schema.org/InStock",
    "url": "{{ $plan->product_url }}"
  }
}{{ !$loop->last ? ',' : '' }}
@endforeach
  ]
}
</script>
@endpush
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "What is shared hosting?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Shared hosting allows multiple websites to use the same server resources, making it the most affordable hosting solution for beginners and small businesses."
      }
    },
    {
      "@@type": "Question",
      "name": "Is shared hosting good for beginners?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. Shared hosting is easy to use, budget-friendly and perfect for new websites and blogs."
      }
    },
    {
      "@@type": "Question",
      "name": "Do you provide cPanel access?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. All shared hosting plans include full cPanel access to manage websites, emails, and databases."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I upgrade my hosting plan later?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. You can upgrade from shared hosting to VPS or dedicated servers anytime without downtime."
      }
    }
  ]
}
</script>
@endpush </x-hosting-layout>

