<?php if (isset($component)) { $__componentOriginalc70e50215ec6fab5854c8f254692436b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc70e50215ec6fab5854c8f254692436b = $attributes; } ?>
<?php $component = App\View\Components\HostingLayout::resolve(['title' => 'Build Faster, Rank Higher with WordPress Hosting That Delivers','description' => 'Step into the online world with hosting optimized for performance and user-friendliness.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('hosting-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\HostingLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
        <?php $__env->startSection('title', 'Managed WordPress Hosting | Fast, Secure & Hassle-Free - CloudCareHost'); ?>
    <?php $__env->startSection('meta_description', 'Enjoy optimized WordPress hosting with SSD storage, LiteSpeed servers, free SSL, daily backups, and 24/7 support. Built for bloggers, agencies, and businesses.'); ?>
    <?php $__env->startSection('meta_keywords', 'wordpress hosting, fast wordpress hosting, managed wordpress hosting, secure wordpress hosting, wordpress hosting with ssl, affordable wordpress hosting'); ?>
    <?php $__env->startSection('meta_author', 'Cloud Care Host'); ?>
    
    <div class="mb-12">

        <!-- <section class="bg-black bg-[#101010] relative -to-br text-white">
            <div class="absolute inset-0 bg-black/30"></div>
            <div
                class="relative container mx-auto px-6 lg:px-20 py-20 lg:py-28 flex flex-col lg:flex-row items-center gap-12">
                <div class="flex-1 text-center lg:text-left">
                    <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6">
                        Power Your Online Presence with <span class="text-yellow-300">CloudCareHost</span>
                    </h1>
                    <p class="text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl">
                        Secure, reliable, and blazing-fast hosting solutions designed for businesses, developers, and
                        eCommerce success.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <a href="#plans"
                            class="bg-yellow-400 text-black font-semibold px-6 py-3 rounded-xl shadow-lg hover:bg-yellow-300 transition">
                            🚀 Get Started
                        </a>
                        <a href="#learn-more"
                            class="bg-white/20 border border-white/30 px-6 py-3 rounded-xl font-semibold hover:bg-white/30 transition">
                            Learn More
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-12">
                        <div class="p-4 /10 backdrop-blur-md rounded-xl shadow-lg">
                            <h3 class="font-bold text-xl mb-2">⚡ Optimized Speed</h3>
                            <p class="text-sm text-gray-200">Enjoy lightning-fast load times with our high-performance
                                servers.</p>
                        </div>
                        <div class="p-4 /10 backdrop-blur-md rounded-xl shadow-lg">
                            <h3 class="font-bold text-xl mb-2">🔒 Secure & Reliable</h3>
                            <p class="text-sm text-gray-200">99.9% uptime guarantee with advanced security protocols.
                            </p>
                        </div>
                        <div class="p-4 /10 backdrop-blur-md rounded-xl shadow-lg">
                            <h3 class="font-bold text-xl mb-2">🌍 Global Support</h3>
                            <p class="text-sm text-gray-200">24/7 expert support available anytime, anywhere.</p>
                        </div>
                    </div>
                </div>

                <div class="flex-1 relative">
                    <img src="https://cdn-icons-png.flaticon.com/512/4228/4228696.png" alt="Hosting Illustration"
                        class="w-full max-w-md mx-auto drop-shadow-2xl">
                    <div
                        class="absolute -bottom-6 -right-6 bg-yellow-400 text-black px-5 py-2 rounded-xl font-semibold shadow-lg">
                        ⭐ Recommended by Professionals
                    </div>
                </div>
            </div>
        </section> -->


        <!-- Hero Section -->
        <section style="background: #0b0f19;" class="bg-black bg-[#101010] py-18 relative overflow-hidden">
            <div style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.08) 0%, transparent 70%); position: absolute; inset: 0;"></div>
            <div
                class="relative container max-w-screen-xl mx-auto mx-auto mx-auto px-4 flex flex-col lg:flex-row lg:space-x-4 items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left animate__animated animate__fadeInDown">
                    <h1 class="text-3xl md:text-5xl font-bold font-montserrat text-white mb-6 leading-tight">
                        Build Faster, Rank Higher with WordPress Hosting That Delivers</h1>
                    <p class="text-lg text-gray-400 mb-8 animate__animated animate__fadeInDown animate__delay-1s">
                        Don't let slow websites hold you back. Our hosting is fine-tuned for WordPress to give you
                        blazing speed, bulletproof security, and effortless site management, all backed by real human
                        support.</p>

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
                        <span style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);" class="px-4 py-2 rounded-full text-sm font-medium text-gray-300">
                            Optimized for WordPress</span>
                        <span style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);" class="px-4 py-2 rounded-full text-sm font-medium text-gray-300">
                            Rock-Solid Security</span>
                        <!-- <span class="bg-white px-4 py-2 rounded-full text-sm font-medium shadow-sm">24/7 Support</span> -->

                        <span style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);" class="px-4 py-2 rounded-full text-sm font-medium text-gray-300">Expert Support You
                            Can Trust</span>
                        <!-- <span class="bg-white px-4 py-2 rounded-full text-sm font-medium shadow-sm">cPanel + WHM</span> -->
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
                    <img src="<?php echo e(asset('images/wordpress_hero.png')); ?>" alt="Cloud Hosting Illustration"
                        class="max-w-full animate-float">
                </div>
            </div>
        </section>

        <!-- Description Section -->
        <!-- <div class="mb-12">
            <h2 class="text-3xl font-bold font-montserrat mb-6">Shared Hosting Solutions</h2>
            <p class="text-gray-600 mb-6">Our shared hosting plans are perfect for individuals and small businesses
                looking for an affordable way to get online. With our easy-to-use control panel and one-click installs,
                you can have your website up and running in minutes.</p>

            <div class="bg-orange-50 border-l-4 border-orange-600 p-4 mb-6">
                <h3 class="font-bold text-orange-800 mb-2">Best For:</h3>
                <ul class="list-disc list-inside text-gray-700">
                    <li>Personal websites and blogs</li>
                    <li>Small business websites</li>
                    <li>Portfolio sites</li>
                    <li>Low-traffic websites</li>
                </ul>
            </div>

            <h3 class="text-xl font-bold mb-4">Key Features:</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>99.9% Uptime Guarantee</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Free SSL Certificate</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Unlimited Bandwidth</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>100+ One-Click Installs</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>Free Website Migration</span>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                    <span>24/7 Customer Support</span>
                </div>
            </div>
        </div> -->

        <!-- Billing Cycle Toggle -->
        <!-- <div class="mb-8">
            <div class="flex items-center justify-between mb-4 max-w-md mx-auto">
                <span class="font-medium">Billing Cycle</span>
                <div class="flex items-center">
                    <span class="mr-3">Monthly</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" id="billing-toggle">
                        <div
                            class="w-11 h-6 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-["'] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-orange-600">
                        </div>
                        <span class="ml-3">Yearly (Save 50%)</span>
                    </label>
                </div>
            </div>
        </div> -->

        <!-- Plans Grid Section -->
        <!-- <h3 class="text-2xl font-bold mb-6 text-center">Choose Your Shared Hosting Plan</h3> -->

        <!-- <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h3><?php echo e($plan->name); ?></h3>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> -->

        <!-- Billing Toggle -->
        <section class="bg-black bg-[#101010] py-20">
            <div id="plansData" class="container max-w-screen-xl mx-auto px-4">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">WordPress Hosting for
                    Creators, Businesses, and Dreamers</h2>
                <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-6">
                    CloudCareHost delivers fast, reliable WordPress hosting for everyone from bloggers to brands. You
                    focus on content and growth, we handle the tech.
                </p>

                <div class="flex justify-center mb-8">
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

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="plan-card" data-plan="<?php echo e($plan->slug2); ?>">
                            <div
                                class="plan-card-dark rounded-3xl overflow-hidden transition-all duration-300">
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
                                                    class="text-red-400">(<?php echo e($plan->usd_discounted_biennially); ?>%
                                                    OFF)</span></span>
                                        </div>
                                        <?php endif; ?>
                                        <?php if(($plan->usd_discounted_triennially ?? 0) > 0): ?>
                                        <div class="flex justify-between py-1">
                                            <span>3 Years</span>
                                            <span class="font-medium"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_triennially); ?> <span
                                                    class="text-red-400">(<?php echo e($plan->usd_discounted_triennially); ?>%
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

        <!-- <h3><?php echo e($data[0]->name); ?></h3> -->


        <!-- Performance Section -->
        <!-- <div class="rounded-xl shadow-md p-8 mb-16">
            <h2 class="text-3xl font-bold font-montserrat mb-8 text-center">Performance Optimized</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 text-2xl mx-auto mb-4">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">SSD Storage</h3>
                    <p class="text-gray-600">Our servers use lightning-fast SSD storage for up to 20x faster load
                        times
                        compared to traditional HDDs.</p>
                </div>
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 text-2xl mx-auto mb-4">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">LiteSpeed Web Server</h3>
                    <p class="text-gray-600">LiteSpeed provides superior performance with lower resource usage
                        compared to
                        Apache.</p>
                </div>
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center text-orange-600 text-2xl mx-auto mb-4">
                        <i class="fas fa-memory"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Advanced Caching</h3>
                    <p class="text-gray-600">Built-in caching mechanisms ensure your visitors get the fastest
                        possible
                        experience.</p>
                </div>
            </div>
        </div> -->

        <!-- Section -->
        <section class="bg-black bg-[#101010] py-16">
            <div style="background: rgba(99, 102, 241, 0.08);" class="text-white py-6">
                <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 text-center gap-6">
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-server text-2xl text-orange-400"></i>
                        <span class="font-semibold">99.99% UPTIME</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-undo text-2xl text-orange-400"></i>
                        <span class="font-semibold">MONEY-BACK GUARANTEE</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-bolt text-2xl text-orange-400"></i>
                        <span class="font-semibold">ULTRA-FAST PLATFORM</span>
                    </div>
                </div>
            </div>
            <div
                class="container max-w-screen-xl mx-auto px-6 mb-8 mt-12 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

                <!-- Left Content -->
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        Why Choose Our WordPress Hosting?
                    </h2>

                    <!-- Lead paragraph (similar style to your original) -->
                    <p class="text-gray-400 text-lg mb-6">
                        A slow or unreliable site can cost you traffic, sales, and credibility. Our hosting is
                        purpose-built for
                        WordPress to give you everything you need to launch fast, stay secure, and scale with
                        confidence.
                    </p>

                    <!-- Feature list with check icons -->
                    <ul class="space-y-4 mb-6">
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-1">
                                <!-- green check icon -->
                                <svg class="w-6 h-6 text-orange-400" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <circle cx="12" cy="12" r="12" fill="currentColor" opacity="0.12" />
                                    <path d="M7 12.5l2.5 2.5L17 7" stroke="currentColor" stroke-width="1.75"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <p class="text-gray-400">
                                <strong class="text-gray-100">Ultra-fast performance</strong> with SSD / NVMe storage
                                for lightning page loads.
                            </p>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-1">
                                <svg class="w-6 h-6 text-orange-400" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <circle cx="12" cy="12" r="12" fill="currentColor" opacity="0.12" />
                                    <path d="M7 12.5l2.5 2.5L17 7" stroke="currentColor" stroke-width="1.75"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <p class="text-gray-400">
                                <strong class="text-gray-100">Seamless WordPress compatibility</strong> — works with all
                                popular themes & plugins.
                            </p>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-1">
                                <svg class="w-6 h-6 text-orange-400" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <circle cx="12" cy="12" r="12" fill="currentColor" opacity="0.12" />
                                    <path d="M7 12.5l2.5 2.5L17 7" stroke="currentColor" stroke-width="1.75"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <p class="text-gray-400">
                                <strong class="text-gray-100">Free SSL, daily backups, and advanced security</strong> to
                                protect your site and data.
                            </p>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-1">
                                <svg class="w-6 h-6 text-orange-400" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <circle cx="12" cy="12" r="12" fill="currentColor" opacity="0.12" />
                                    <path d="M7 12.5l2.5 2.5L17 7" stroke="currentColor" stroke-width="1.75"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <p class="text-gray-400">
                                <strong class="text-gray-100">One-click WordPress installs & effortless updates</strong>
                                — get online in minutes.
                            </p>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 mt-1">
                                <svg class="w-6 h-6 text-orange-400" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <circle cx="12" cy="12" r="12" fill="currentColor" opacity="0.12" />
                                    <path d="M7 12.5l2.5 2.5L17 7" stroke="currentColor" stroke-width="1.75"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <p class="text-gray-400">
                                <strong class="text-gray-100">Built-in caching & CDN integration</strong> for
                                consistently fast global delivery.
                            </p>
                        </li>
                    </ul>

                    <p class="text-gray-400">
                        No matter the size of your website, our platform scales to support your vision — honest pricing,
                        expert support,
                        and hassle-free migration included.
                    </p>

                    <!-- <p class="text-gray-500 mb-6">
                        Boost your sales and internet presence, and improve your bottom line with web hosting features
                        designed for your web project.
                    </p> -->
                    <!-- <a href="#"
                        class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-8 py-4 rounded-lg shadow-md transition">
                        Get Started Now
                    </a> -->
                </div>

                <!-- Right Image -->
                <div class="flex justify-center">
                    <img src="<?php echo e(asset('images/wordpress1.webp')); ?>" alt="Web Hosting Illustration"
                        class="max-w-md w-full">
                </div>

            </div>
            <h2 class="text-3xl font-bold font-montserrat mb-8 text-center text-white">Why CloudCareHost WordPress Hosting?</h2>
            <div class="container max-w-screen-xl mx-auto px-4">
                <!-- Top Features -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center mb-16">
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-tags"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Affordable Pricing</h3>
                        <p class="text-gray-400">No hidden fees or surprise charges.</p>
                    </div>
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Reliable Support</h3>
                        <p class="text-gray-400">24/7 live chat, email, and ticket support.</p>
                    </div>
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Stress-Free Hosting</h3>
                        <p class="text-gray-400">Focus on your content or business, not server management.</p>
                    </div>
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Fast Setup</h3>
                        <p class="text-gray-400">Get your website online in minutes.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center mb-16">
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-database"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Automatic Backups</h3>
                        <p class="text-gray-400">Daily backups to protect your data.</p>
                    </div>
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-shield-virus"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Malware Protection</h3>
                        <p class="text-gray-400">Keep your website safe from threats.</p>
                    </div>
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Email Hosting</h3>
                        <p class="text-gray-400">Professional email accounts with your domain.</p>
                    </div>
                    <div>
                        <div class="text-orange-400 text-3xl mb-4">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-2 text-white">Analytics & Metrics</h3>
                        <p class="text-gray-400">Track performance and optimize your website easily.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="bg-black bg-[#101010] py-14">
            <div class="container max-w-screen-xl mx-auto mx-auto mx-auto px-4">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-10 text-white">Feature-Rich WordPress
                    Hosting
                </h2>
                <!-- <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-16">From domains to hosting, we've got
                    you
                    covered</p> -->

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Speed that Powers Growth -->
                    <div class="dark-card p-8 rounded-xl">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center text-orange-400 text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <h3 class="text-xl font-bold text-center mb-3 text-white">Speed that Powers Growth</h3>
                        <p class="text-gray-400 text-center mb-4">Speed isn't just nice to have—it's essential for SEO
                            rankings and
                            conversions. Our servers are tuned for:</p>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Next-gen PHP & MySQL optimization</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Built-in caching technology</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Lightweight, performance-focused stack</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Global CDN support</span>
                            </li>
                        </ul>
                        <p class="text-gray-300 font-medium mt-4 text-center">Result: Faster sites, better rankings,
                            happier visitors.
                        </p>
                    </div>

                    <!-- Security You Can Count On -->
                    <div class="dark-card p-8 rounded-xl">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center text-orange-400 text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="text-xl font-bold text-center mb-3 text-white">Security You Can Count On</h3>
                        <p class="text-gray-400 text-center mb-4">Your website's safety is our top priority. From launch
                            to growth,
                            you're fully protected:</p>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Free SSL certificates for all sites</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Daily backups & instant restore points</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>DDoS & brute force protection</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Real-time malware scanning and firewalls</span>
                            </li>
                        </ul>
                        <p class="text-gray-300 font-medium mt-4 text-center">Sleep easy knowing your site is safe.</p>
                    </div>

                    <!-- Effortless Website Management -->
                    <div class="dark-card p-8 rounded-xl">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center text-orange-400 text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h3 class="text-xl font-bold text-center mb-3 text-white">Effortless Website Management</h3>
                        <p class="text-gray-400 text-center mb-4">You don't need to be a tech wizard to run a great
                            site:</p>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Simple, intuitive control panel</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>One-click WordPress install and updates</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Staging sites for testing changes before going live</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Automatic plugin & theme updates</span>
                            </li>
                        </ul>
                        <p class="text-gray-300 font-medium mt-4 text-center">We manage the heavy lifting while you
                            focus on creating.
                        </p>
                    </div>

                    <!-- Support That Feels Human -->
                    <div class="dark-card p-8 rounded-xl">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center text-orange-400 text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="text-xl font-bold text-center mb-3 text-white">Support That Feels Human</h3>
                        <p class="text-gray-400 text-center mb-4">Whether it's a plugin issue or a performance tweak,
                            our team is here
                            24/7:</p>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Chat, email, or ticket support</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>WordPress-savvy experts</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Fast response times and step-by-step guidance</span>
                            </li>
                        </ul>
                        <p class="text-gray-300 font-medium mt-4 text-center">We treat your website like our own.</p>
                    </div>

                    <!-- Perfect for Every WordPress Project -->
                    <div class="dark-card p-8 rounded-xl">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center text-orange-400 text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);">
                            <i class="fab fa-wordpress"></i>
                        </div>
                        <h3 class="text-xl font-bold text-center mb-3 text-white">Perfect for Every WordPress Project</h3>
                        <p class="text-gray-400 text-center mb-4">Whatever you're building, CloudCareHost makes it easy:
                        </p>
                        <ul class="text-gray-400 text-sm space-y-2">
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Personal blogs & portfolios</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Business & agency websites</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Membership & community sites</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Digital product stores</span>
                            </li>
                            <li class="flex items-start">
                                <span class="text-orange-400 mr-2">✓</span>
                                <span>Nonprofits, events, and educational platforms</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Additional Card (if needed) -->
                    <div class="dark-card p-8 rounded-xl">
                        <div
                            class="w-20 h-20 rounded-full flex items-center justify-center text-orange-400 text-3xl mb-6 mx-auto" style="background: rgba(99, 102, 241, 0.1);">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h3 class="text-xl font-bold text-center mb-3 text-white">Ready to Launch?</h3>
                        <p class="text-gray-400 text-center">Join creators, entrepreneurs, and brands who trust
                            CloudCareHost for a faster, safer, and more reliable WordPress experience.
                        </p>
                        <div class="text-center mt-6">
                            <a href="#"
                                class="inline-block text-orange-400 hover:text-orange-300 px-6 py-3 rounded-lg font-medium transition-colors">Get
                                Get started today—set up your WordPress site in minutes, risk-free!</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <!-- FAQ Section -->
        <div class="section-dark py-16">
            <div class="container max-w-screen-xl mx-auto px-4" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(55, 65, 81, 0.5); border-radius: 1rem; padding: 2rem;">
                <h2 class="text-3xl font-bold font-montserrat mb-8 text-center text-white">Frequently Asked Questions</h2>

                <div class="space-y-4">
                    <div class="/50 pb-4">
                        <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                            <span>Do you offer 1-click WordPress installation?</span>
                            <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                        </button>
                        <div class="mt-2 text-gray-400 hidden faq-content">
                            <p>Yes! WordPress is just one click away in our control panel. You'll have a site running in
                                minutes.</p>
                        </div>
                    </div>

                    <div class="/50 pb-4">
                        <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                            <span>Is this hosting beginner-friendly?</span>
                            <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                        </button>
                        <div class="mt-2 text-gray-400 hidden faq-content">
                            <p>Absolutely. Our platform is designed for beginners and pros alike, with easy site management,
                                automatic updates, and a user-friendly dashboard.</p>
                        </div>
                    </div>

                    <div class="/50 pb-4">
                        <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                            <span>How fast is your WordPress hosting?</span>
                            <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                        </button>
                        <div class="mt-2 text-gray-400 hidden faq-content">
                            <p>We use SSD/NVMe storage, built-in caching, optimized PHP, and CDN support for ultra-fast load
                                times and peak performance.</p>
                        </div>
                    </div>

                    <div class="/50 pb-4">
                        <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                            <span>Can I install any plugin or theme?</span>
                            <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                        </button>
                        <div class="mt-2 text-gray-400 hidden faq-content">
                            <p>Yes! You can use any WordPress-compatible plugin or theme, whether free or premium.</p>
                        </div>
                    </div>

                    <div class="/50 pb-4">
                        <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                            <span>Is your hosting scalable?</span>
                            <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                        </button>
                        <div class="mt-2 text-gray-400 hidden faq-content">
                            <p>Yes. As your site grows, you can upgrade your plan without downtime. Perfect for blogs
                                starting small and scaling big.</p>
                        </div>
                    </div>

                    <div class="pb-4">
                        <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                            <span>Can you migrate my existing site?</span>
                            <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                        </button>
                        <div class="mt-2 text-gray-400 hidden faq-content">
                            <p>Yes! We provide free website migration with zero downtime. Our team will handle everything
                                for you.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Section -->
        <section class="bg-black bg-[#101010] py-20">
            <div class="container max-w-screen-xl mx-auto px-4">
                <!-- Heading + Button -->
                <div class="flex justify-between items-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-white">Find out About WordPress Web Hosting Tips</h2>
                    <a href="<?php echo e(url('/articles')); ?>"
                        class="btn-accent text-white px-6 py-2 rounded-lg transition">
                        View all posts
                    </a>
                </div>

                <!-- Cards Grid -->
                <?php if($blogs->isNotEmpty()): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="dark-card rounded-xl overflow-hidden">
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
                                        <a href="<?php echo e(url($path)); ?>" class="hover:text-orange-400 transition-colors">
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
  "name": "Managed WordPress Hosting Plans",
  "itemListElement": [
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
{
  "@type": "Product",
  "position": <?php echo e($index + 1); ?>,
  "name": "<?php echo e($plan->name); ?>",
  "description": "Managed WordPress hosting with high speed, SSD storage, backups and security.",
  "url": "<?php echo e($plan->product_url); ?>",
  "image": "<?php echo e(asset('images/wordpress.webp')); ?>",
  "sku": "<?php echo e($plan->slug2); ?>",
  "brand": {
    "@type": "Brand",
    "name": "CloudCareHost"
  },
  "offers": {
    "@type": "Offer",
    "url": "<?php echo e($plan->product_url); ?>",
    "priceCurrency": "USD",
    "price": "<?php echo e($plan->usd_monthly); ?>",
    "availability": "https://schema.org/InStock",
    "businessFunction": "https://schema.org/ProvideService"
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
      "name": "What is Managed WordPress Hosting?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Managed WordPress hosting is optimized specifically for WordPress websites and includes performance tuning, automatic updates, enhanced security, and expert support."
      }
    },
    {
      "@type": "Question",
      "name": "Is Managed WordPress Hosting good for beginners?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. It removes the technical work like updates, security, and backups so beginners can focus on content and growth."
      }
    },
    {
      "@type": "Question",
      "name": "Will you migrate my WordPress website for free?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Our team will migrate your existing WordPress website to CloudCareHost at no additional cost with zero downtime."
      }
    },
    {
      "@type": "Question",
      "name": "Do I get a free SSL certificate?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. All Managed WordPress hosting plans include free SSL certificates for secure browsing and SEO benefits."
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
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\website\resources\views/hosting/wordpress.blade.php ENDPATH**/ ?>