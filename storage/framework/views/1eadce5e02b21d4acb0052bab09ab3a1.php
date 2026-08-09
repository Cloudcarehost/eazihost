<?php if (isset($component)) { $__componentOriginalc70e50215ec6fab5854c8f254692436b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc70e50215ec6fab5854c8f254692436b = $attributes; } ?>
<?php $component = App\View\Components\HostingLayout::resolve(['title' => 'High Availability Cloud Provider','description' => 'Step into the online world with hosting optimized for performance and user-friendliness.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('hosting-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\HostingLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title', 'Node.js Hosting | Fast & Scalable App Hosting - CloudCareHost'); ?>
    <?php $__env->startSection('meta_description', 'Deploy and scale your Node.js apps with SSD storage, high-speed servers, and 24/7 support. Reliable Node.js hosting for developers and businesses.'); ?>
    <?php $__env->startSection('meta_keywords', 'node.js hosting, node.js server hosting, scalable node hosting, deploy node apps, fast node.js hosting, affordable node.js hosting'); ?>
    <?php $__env->startSection('meta_author', 'Cloud Care Host'); ?>

    <div class="mb-12">

        <!-- Hero Section -->
        <section class="bg-black bg-[#101010] relative overflow-hidden py-18" style="background: #0b0f19;">
            <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.08) 0%, transparent 70%);"></div>
            <div
                class="container max-w-screen-xl mx-auto mx-auto mx-auto px-4 flex flex-col lg:flex-row lg:space-x-4 items-center relative z-10">
                <div class="lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left animate__animated animate__fadeInDown">
                    <h1 class="text-3xl md:text-5xl font-bold font-montserrat text-white mb-6 leading-tight">
                        Blazing Fast & Developer-Friendly</h1>
                    <h1 class="text-white">Up to 75% Off on the Fastest Node.js Hosting</h1>
                    <p class="text-lg text-gray-400 mb-8 animate__animated animate__fadeInDown animate__delay-1s">

                        Experience lightning-fast performance, seamless app deployment, and expert support built for
                        JavaScript developers worldwide. Perfect for production apps, testing environments, or
                        high-traffic projects.

                    </p>

                    <!-- <div class="max-w-lg mx-auto lg:mx-0 mb-6 animate__animated animate__fadeInUp animate__delay-1s">
                    <form class="flex flex-col sm:flex-row gap-0 sm:gap-0 shadow-xl rounded-lg overflow-hidden">
                        <input type="text" placeholder="Find your perfect domain name..."
                            class="flex-grow px-5 py-4 focus:outline-none text-gray-700">
                        <button type="submit"
                            class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-4 font-medium transition-colors">Search</button>
                    </form>
                </div> -->

                    <div
                        class="flex flex-wrap justify-center mb-8 lg:justify-start gap-3 animate__animated animate__fadeIn animate__delay-2s">
                        <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-300" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">
                            Instant Node.js App Deployment</span>
                        <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-300" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">
                            Latest Versions: 16.x, 18.x, 20.x, 22.x, 24.x</span>
                        <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-300" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">Git Integration for
                            Seamless Deployments</span>

                        <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-300" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">Full Terminal & SSH
                            Access</span>
                        <span class="px-4 py-2 rounded-full text-sm font-medium text-gray-300" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">Expert Node.js
                            Support 24×7</span>
                        <!-- <span class="bg-white px-4 py-2 rounded-full text-sm font-medium shadow-sm">cPanel + WHM</span> -->

                    </div>

                    <?php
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
                    ?>

                    <?php if($startingPrice !== null): ?>
                        <div class="mb-6 text-left">
                            <span class="text-xs text-neutral-400 block uppercase tracking-wider mb-1 font-semibold">Starting at</span>
                            <div class="flex items-baseline gap-2 flex-wrap">
                                <span class="text-3xl font-extrabold text-white font-montserrat">
                                    <?php echo e($currencyPrefix); ?><?php echo e(number_format($startingPrice, 2)); ?><span class="text-sm font-normal text-neutral-400">/mo*</span>
                                </span>
                                <?php if($maxDiscount > 0): ?>
                                    <span class="bg-green-500/10 text-green-400 text-xs font-semibold px-2.5 py-1 rounded-full border border-green-500/20">
                                        Save <?php echo e($maxDiscount); ?>%
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <a href="#plansData"
                        class="btn-accent block w-47 text-white text-center py-2 px-4 rounded-lg font-medium transition-colors">
                        View Hosting Plans
                    </a>
                </div>

                <div class="lg:w-1/2 animate__animated animate__fadeInRight animate__delay-1s">
                    <img src="<?php echo e(asset('images/nodejs_hero.png')); ?>" alt="Cloud Hosting Illustration"
                        class="max-w-full animate-float">
                </div>
            </div>
        </section>

        <!-- Billing Toggle -->
        <section class="bg-black bg-[#101010] py-20">
            <div id="plansData" class="container max-w-screen-xl mx-auto px-4">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">Host Your Node.js Apps
                    Without Limits</h2>
                <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-8">
                    Experience lightning-fast performance, full control, and rock-solid reliability. CloudCareHost gives
                    developers the freedom and support to focus on building, not troubleshooting.
                </p>

                <div id="plans" class="flex justify-center mb-8">
                    <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
                        <button data-period="monthly"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-orange-600 text-white">Monthly</button>
                        <button data-period="annually"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-400">
                            Yearly <?php if(($data[0]->usd_discounted_annually ?? 0) > 0): ?> (Save <?php echo e($data[0]->usd_discounted_annually); ?>%) <?php endif; ?>
                        </button>
                        <button data-period="biennially"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-400">
                            2 Years <?php if(($data[0]->usd_discounted_biennially ?? 0) > 0): ?> (Save <?php echo e($data[0]->usd_discounted_biennially); ?>%) <?php endif; ?>
                        </button>
                        <button data-period="triennially"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-400">
                            3 Years <?php if(($data[0]->usd_discounted_triennially ?? 0) > 0): ?> (Save <?php echo e($data[0]->usd_discounted_triennially); ?>%) <?php endif; ?>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="plan-card" data-plan="<?php echo e($plan->slug2); ?>">
                            <div
                                class="plan-card-dark rounded-3xl overflow-hidden transition-all duration-300" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1.5rem;">
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <h3 class="text-xl font-bold text-white"><?php echo e($plan->name); ?></h3>
                                        <?php if($loop->first): ?>
                                            <span
                                                class="bg-orange-500/20 text-orange-300 text-xs font-semibold px-2.5 py-0.5 rounded">Popular</span>
                                        <?php elseif($loop->index == 1): ?>
                                            <span
                                                class="bg-orange-500/20 text-orange-300 text-xs font-semibold px-2.5 py-0.5 rounded">BEST
                                                VALUE</span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Discount Badge - Only show for non-monthly periods -->
                                    <div
                                        class="bg-red-500 text-white text-sm font-bold px-3 py-1 rounded-full inline-block mb-3 discount-badge hidden">
                                        Save <span class="discount-percent"><?php echo e($plan->usd_discounted_annually); ?></span>%
                                    </div>

                                    <div class="mb-6">
                                        <div class="text-3xl font-bold mb-1 text-white">
                                            <span class="plan-price" data-monthly="<?php echo e($plan->usd_monthly); ?>"
                                                data-annually="<?php echo e($plan->usd_annually); ?>"
                                                data-biennially="<?php echo e($plan->usd_biennially); ?>"
                                                data-triennially="<?php echo e($plan->usd_triennially); ?>"
                                                data-curr="<?php echo e($plan->usd_prefix); ?>"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_monthly); ?></span>
                                            <span class="text-sm font-normal text-gray-500">/mo</span>
                                        </div>
                                        <p class="text-sm text-gray-500 plan-total" data-monthly="Billed monthly"
                                            data-annually="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_annually); ?> billed yearly"
                                            data-biennially="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_biennially); ?> billed every 2 years"
                                            data-triennially="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_triennially); ?> billed every 3 years">
                                            Billed monthly
                                        </p>
                                        <div class="text-xs text-gray-500 line-through mt-1 original-price" data-monthly=""
                                            data-annually="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 12, 2)); ?>"
                                            data-biennially="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 24, 2)); ?>"
                                            data-triennially="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 36, 2)); ?>">
                                        </div>
                                    </div>

                                    <ul class="space-y-2 mb-6">
                                        <?php
    $features = json_decode($plan->features_json);
                                        ?>
                                        <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="flex items-start">
                                                <i class="fas fa-check-circle text-orange-400 mt-1 mr-2 text-sm"></i>
                                                <span class="text-gray-400"><?php echo e($feature); ?></span>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>

                                    <a href="<?php echo e($plan->product_url); ?>"
                                        class="btn-accent block w-full text-white text-center py-2 px-4 rounded-lg font-medium transition-colors">
                                        Get Started
                                    </a>

                                    <!-- Other Billing Options -->
                                    <div class="mt-4 text-xs text-gray-500">
                                        <?php if(($plan->usd_discounted_biennially ?? 0) > 0): ?>
                                        <div class="flex justify-between py-1 /50">
                                            <span>2 Years</span>
                                            <span class="font-medium"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_biennially); ?> <span
                                                    class="text-red-500">(<?php echo e($plan->usd_discounted_biennially); ?>%
                                                    OFF)</span></span>
                                        </div>
                                        <?php endif; ?>
                                        <?php if(($plan->usd_discounted_triennially ?? 0) > 0): ?>
                                        <div class="flex justify-between py-1">
                                            <span>3 Years</span>
                                            <span class="font-medium"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_triennially); ?> <span
                                                    class="text-red-500">(<?php echo e($plan->usd_discounted_triennially); ?>%
                                                    OFF)</span></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <script>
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
                        console.log("Hitesh", curr);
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
        </script>
        <style>
            .discount-badge.hidden {
                display: none !important;
            }
        </style>

        <!-- Section 1: Hero/Intro Section -->
        <section class="bg-black bg-[#101010] py-16" style="background: #0b0f19;">
            <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.06) 0%, transparent 70%);"></div>
            <div class="container mx-auto px-4 max-w-6xl relative z-10">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-1/2 mb-10 md:mb-0">
                        <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight text-white">Deploy Your Node.js App
                            Effortlessly</h1>
                        <p class="text-lg md:text-xl mb-8 text-gray-400">CloudCareHost makes Node.js hosting simple and
                            powerful. Upload your app or connect from Git, install dependencies in a few clicks, and get
                            your project live instantly. Enjoy blazing-fast performance, full control, and built-in
                            tools like PM2, SSL, and caching, all designed so you can focus on building, not
                            configuring.</p>
                        <!-- <button
                            class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg transition duration-300 transform hover:scale-105">Get
                            Started Now</button> -->
                    </div>
                    <div class="md:w-1/2 flex justify-center">
                        <div class="rounded-xl p-8 w-full max-w-md" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
                            <div class="rounded-lg p-6 mb-4" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(55, 65, 81, 0.3);">
                                <div class="flex items-center mb-4">
                                    <div class="w-3 h-3 rounded-full bg-red-500 mr-2"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500 mr-2"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                                <div class="bg-black rounded p-4 font-mono text-sm text-green-400">
                                    <p>$ npm start</p>
                                    <p class="text-white">Server running on port 3000</p>
                                    <p class="text-gray-500">> Your app is live!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2: Features Section -->
        <section class="bg-black bg-[#101010] py-16">
            <div class="container mx-auto px-4 max-w-6xl">
                <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-white">Developer-Friendly Hosting
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="dark-card rounded-xl p-6 hover:border-orange-500/30 transition duration-300" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
                        <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white">Quick Deployment</h3>
                        <p class="text-gray-400">Get your app live in just a few clicks.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="dark-card rounded-xl p-6 hover:border-orange-500/30 transition duration-300" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
                        <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white">Full Control</h3>
                        <p class="text-gray-400">SSH access and terminal commands let you manage your environment.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="dark-card rounded-xl p-6 hover:border-orange-500/30 transition duration-300" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white">Git Ready</h3>
                        <p class="text-gray-400">Connect GitHub, GitLab, and deploy instantly.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="dark-card rounded-xl p-6 hover:border-orange-500/30 transition duration-300" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
                        <div class="w-12 h-12 bg-yellow-500/20 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white">Flexible Management</h3>
                        <p class="text-gray-400">Switch Node.js versions, define custom startup files, and monitor logs
                            in real-time.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="dark-card rounded-xl p-6 hover:border-orange-500/30 transition duration-300" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
                        <div class="w-12 h-12 bg-red-500/20 rounded-lg flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-2 text-white">Expert Support</h3>
                        <p class="text-gray-400">24/7 help from Node.js specialists whenever you need it.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3: Why Choose Us Section -->
        <section class="bg-black bg-[#101010] py-16">
            <div class="container mx-auto px-4 max-w-6xl">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-1/2 mb-10 md:mb-0">
                        <h2 class="text-3xl md:text-4xl font-bold mb-6 text-white">Why Developers Choose Our Node.js
                            Hosting</h2>
                        <p class="text-lg text-gray-400 mb-8">We are not just another hosting provider; we are your
                            performance partner. With full-stack control, rock-solid security, and speeds that keep up
                            with your ideas, we make sure your apps run like a dream.</p>

                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-green-500/20 rounded-full p-2 mr-4 mt-1">
                                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white mb-1">Faster Load Times, Happier Users</h3>
                                    <p class="text-gray-400">Our caching tech makes your app load in a flash, keeping
                                        visitors and search engines happy.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-orange-500/20 rounded-full p-2 mr-4 mt-1">
                                    <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white mb-1">Security You Don't Have to Think About</h3>
                                    <p class="text-gray-400">Every plan comes with free SSL, so your site is safe and
                                        trusted right from the start.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-purple-500/20 rounded-full p-2 mr-4 mt-1">
                                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white mb-1">Storage That Keeps Up With You</h3>
                                    <p class="text-gray-400">NVMe/SSD drives mean your data moves fast, no waiting
                                        around.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-red-500/20 rounded-full p-2 mr-4 mt-1">
                                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white mb-1">Protection on Autopilot</h3>
                                    <p class="text-gray-400">A smart firewall works in the background to stop hackers
                                        before they cause trouble.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-yellow-500/20 rounded-full p-2 mr-4 mt-1">
                                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white mb-1">Your Safety Net</h3>
                                    <p class="text-gray-400">Daily backups mean you can roll back and recover anytime if
                                        something goes wrong.</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-orange-500/20 rounded-full p-2 mr-4 mt-1">
                                    <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white mb-1">Go Live in Seconds</h3>
                                    <p class="text-gray-400">One click and your Node.js app is online, no tech
                                        headaches, no wasted time.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="md:w-1/2 flex justify-center">
                        <div
                            class="rounded-xl p-8 w-full max-w-md" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem;">
                            <div class="text-center mb-6">
                                <div
                                    class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-white">Ready to Get Started?</h3>
                            </div>

                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-400 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-300">Free Website Migration</span>
                                </div>

                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-400 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-300">24×7 Live Chat, Email, & Phone Support</span>
                                </div>

                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-400 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-gray-300">Extensive Node.js Knowledge Base</span>
                                </div>
                                <a href="#plans"
                                    class="btn-accent w-full text-white font-bold py-3 px-4 rounded-lg mt-8 transition duration-300 block text-center">Start
                                    Building with CloudCareHost</a>
                            </div>

                            
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <div class="rounded-xl p-8 px-18 section-darker" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5);">
            <h2 class="text-3xl font-bold font-montserrat mb-8 text-center text-white">Frequently Asked Questions</h2>

            <div class="space-y-4">
                <div class="/50 pb-4">
                    <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-100">
                        <span>What makes Node.js hosting different from regular hosting?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </button>
                    <div class="mt-2 text-gray-400 hidden faq-content">
                        <p> Node.js hosting is designed for JavaScript apps, offering features like background process
                            handling, multiple version switching, PM2 process management, and real-time monitoring.</p>
                    </div>
                </div>

                <div class="/50 pb-4">
                    <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-100">
                        <span>Can I host multiple apps on one plan?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </button>
                    <div class="mt-2 text-gray-400 hidden faq-content">
                        <p>Yes, our plans support multiple Node.js apps from a single dashboard.</p>
                    </div>
                </div>

                <div class="/50 pb-4">
                    <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-100">
                        <span>Which Node.js versions do you support?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </button>
                    <div class="mt-2 text-gray-400 hidden faq-content">
                        <p>We support all major versions, including 11, 12, 14, 16, 18, 19, 20, 22, and 24.</p>
                    </div>
                </div>

                <div class="/50 pb-4">
                    <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-100">
                        <span>Do you offer free migrations?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </button>
                    <div class="mt-2 text-gray-400 hidden faq-content">
                        <p>Yes, we provide free migrations with no downtime, even for complex apps.</p>
                    </div>
                </div>

                <div class="/50 pb-4">
                    <button class="flex justify-between items-center w-full text-left font-medium faq-toggle text-gray-100">
                        <span>Is Node.js hosting right for me?</span>
                        <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                    </button>
                    <div class="mt-2 text-gray-400 hidden faq-content">
                        <p>Node.js hosting is ideal if you require speed, scalability, and real-time performance for
                            applications such as chatbots, APIs, or live streaming.</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Blog Section -->
        <section class="bg-black bg-[#101010] py-20">
            <div class="container max-w-screen-xl mx-auto px-4">
                <!-- Heading + Button -->
                <div class="flex justify-between items-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-white">Find out About VPS Web Hosting Tips</h2>
                    <a href="<?php echo e(url('/articles')); ?>"
                        class="btn-accent text-white px-6 py-2 rounded-lg transition">
                        View all posts
                    </a>
                </div>

                <!-- Cards Grid -->
                <?php if($blogs->isNotEmpty()): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="rounded-xl overflow-hidden transition hover:border-orange-500/30" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5);">
                                <img src="<?php echo e(asset($blog->thumbnail)); ?>" alt="<?php echo e($blog->title); ?>"
                                    class="w-full h-40 object-cover">
                                <div class="p-5">
                                    <p class="text-sm text-gray-500 font-semibold">CloudCareHost</p>

                                    <h3 class="text-lg font-semibold mb-2 text-gray-100">
                                        <?php
        $path = $blog->type === 'blog'
            ? 'single-articles/' . $blog->slug
            : ($blog->type === 'kb'
                ? 'knowledge-base/' . $blog->slug
                : '#');
                                        ?>
                                        <a href="<?php echo e(url($path)); ?>" class="hover:text-orange-400">
                                            <?php echo e(Str::limit($blog->title, 70)); ?>

                                        </a>
                                    </h3>

                                    <span class="text-gray-500 text-sm">
                                        
                                        <?php echo e($blog->type ?? 'General'); ?>

                                    </span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </div>
                <?php endif; ?>
            </div>
        </section>

        <script>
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
        </script>

        <?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Node.js Hosting Plans",
  "itemListElement": [
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
{
  "@type": "Product",
  "position": <?php echo e($index + 1); ?>,
  "name": "<?php echo e($plan->name); ?>",
  "description": "Node.js hosting with SSH access, Git support and scalable performance.",
  "url": "<?php echo e($plan->product_url); ?>",
  "image": "<?php echo e(asset('images/nodejs.webp')); ?>",
  "sku": "<?php echo e($plan->slug2); ?>",
  "brand": { "@type": "Brand", "name": "CloudCareHost" },
  "offers": {
    "@type": "Offer",
    "priceCurrency": "USD",
    "price": "<?php echo e($plan->usd_monthly); ?>",
    "availability": "https://schema.org/InStock",
    "url": "<?php echo e($plan->product_url); ?>"
  }
}<?php echo e(!$loop->last ? ',' : ''); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  ]
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is Node.js hosting?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Node.js hosting allows you to deploy and run JavaScript applications on a server environment optimized for asynchronous event-driven applications."
      }
    },
    {
      "@type": "Question",
      "name": "Can I run multiple Node.js applications?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. You can run multiple Node.js apps and manage them via Node version selector, terminal and process manager."
      }
    },
    {
      "@type": "Question",
      "name": "Do you support the latest Node.js versions?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We support multiple Node.js versions including 16.x, 18.x, 20.x, 22.x and newer releases."
      }
    },
    {
      "@type": "Question",
      "name": "Is SSH access available?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. All Node.js hosting plans come with full SSH access for developers."
      }
    }
  ]
}
</script>
<?php $__env->stopPush(); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc70e50215ec6fab5854c8f254692436b)): ?>
<?php $attributes = $__attributesOriginalc70e50215ec6fab5854c8f254692436b; ?>
<?php unset($__attributesOriginalc70e50215ec6fab5854c8f254692436b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc70e50215ec6fab5854c8f254692436b)): ?>
<?php $component = $__componentOriginalc70e50215ec6fab5854c8f254692436b; ?>
<?php unset($__componentOriginalc70e50215ec6fab5854c8f254692436b); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\website\resources\views/hosting/nodejs.blade.php ENDPATH**/ ?>