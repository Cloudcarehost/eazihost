<?php if (isset($component)) { $__componentOriginalc70e50215ec6fab5854c8f254692436b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc70e50215ec6fab5854c8f254692436b = $attributes; } ?>
<?php $component = App\View\Components\HostingLayout::resolve(['title' => 'Powerful Dedicated Servers Made Simple','description' => 'Step into the online world with hosting optimized for performance and user-friendliness.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('hosting-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\HostingLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title', 'Dedicated Server Hosting | Powerful & Customizable - CloudCareHost'); ?>
    <?php $__env->startSection('meta_description', 'Power your business with dedicated servers. Enjoy SSD storage, root access, DDoS protection, and 24/7 support with flexible, scalable plans.'); ?>
    <?php $__env->startSection('meta_keywords', 'dedicated server hosting, dedicated servers for business, best dedicated hosting, affordable dedicated servers, secure dedicated hosting, managed dedicated servers'); ?>
    <?php $__env->startSection('meta_author', 'Cloud Care Host'); ?>


    <div class="mb-12">

        <!-- Hero Section -->
        <section class="bg-black relative overflow-hidden" style="background: #0b0f19;">
            <div class="absolute inset-0" style="background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(99, 102, 241, 0.08) 0%, transparent 70%);"></div>
            <div
                class="container max-w-screen-xl mx-auto px-4 py-18 flex flex-col lg:flex-row lg:space-x-4 items-center relative z-10">
                <div class="lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left animate__animated animate__fadeInDown">
                    <h1 class="text-3xl md:text-5xl font-bold font-montserrat text-white mb-6 leading-tight">
                        Powerful Dedicated Servers Made Simple</h1>
                    <p class="text-lg text-gray-400 mb-8 animate__animated animate__fadeInDown animate__delay-1s">
                        Get full control, high speed, and reliable performance, all with friendly support from real
                        people. CloudCareHost gives
                        you a server that's 100% yours, perfect for big websites, apps, and businesses that need more.
                    </p>

                    <div
                        class="flex flex-wrap justify-center mb-8 lg:justify-start gap-3 animate__animated animate__fadeIn animate__delay-2s">
                        <span style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);" class="text-gray-300 px-4 py-2 rounded-full text-sm font-medium">
                            Fast & Secure</span>
                        <span style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);" class="text-gray-300 px-4 py-2 rounded-full text-sm font-medium">
                            Full Access</span>
                        <span style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);" class="text-gray-300 px-4 py-2 rounded-full text-sm font-medium">Help When You Need
                            It</span>
                        <span style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);" class="text-gray-300 px-4 py-2 rounded-full text-sm font-medium">Easy to Set
                            Up</span>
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
                    <img src="<?php echo e(asset('images/dedicated_hero.png')); ?>" alt="Cloud Hosting Illustration"
                        class="max-w-full animate-float">
                </div>
            </div>
        </section>

        <!-- Billing Toggle -->
        <section class="bg-black py-20">
            <div id="plansData" class="container max-w-screen-xl mx-auto px-4">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center mb-4 text-white">Dedicated Servers Made for
                    High-Performance Hosting</h2>
                <p class="text-gray-400 text-lg text-center max-w-2xl mx-auto mb-6">
                    Power your websites, apps, and business with CloudCareHost Dedicated Servers delivering unmatched
                    speed, security, and
                    reliability for ultimate performance and control.
                </p>

                <div class="flex justify-center mb-8">
                    <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
                        <button data-period="monthly"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-orange-600 text-white">Monthly</button>
                        <button data-period="quarterly"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-400">
                            Quarterly <?php if(($data[0]->usd_discounted_quaterly ?? 0) > 0): ?> (Save <?php echo e($data[0]->usd_discounted_quaterly); ?>%) <?php endif; ?>
                        </button>
                        <button data-period="semiannually"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-400">
                            Semi-Annually <?php if(($data[0]->usd_discounted_semiannually ?? 0) > 0): ?> (Save <?php echo e($data[0]->usd_discounted_semiannually); ?>%) <?php endif; ?>
                        </button>
                        <button data-period="annually"
                            class="px-4 py-2 rounded-md font-medium billing-btn bg-transparent text-gray-400">
                            Yearly <?php if(($data[0]->usd_discounted_annually ?? 0) > 0): ?> (Save <?php echo e($data[0]->usd_discounted_annually); ?>%) <?php endif; ?>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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
                                                data-quarterly="<?php echo e($plan->usd_quarterly); ?>"
                                                data-semiannually="<?php echo e($plan->usd_semiannually); ?>"
                                                data-annually="<?php echo e($plan->usd_annually); ?>"
                                                data-curr="<?php echo e($plan->usd_prefix); ?>"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_monthly); ?></span>
                                            <span class="text-sm font-normal text-gray-500">/mo</span>
                                        </div>
                                        <p class="text-sm text-gray-500 plan-total" data-monthly="Billed monthly"
                                            data-quarterly="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_quarterly); ?> billed quarterly"
                                            data-semiannually="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_semiannually); ?> billed semi-annually"
                                            data-annually="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_annually); ?> billed yearly">
                                            Billed monthly
                                        </p>
                                        <div class="text-xs text-gray-500 line-through mt-1 original-price" data-monthly=""
                                            data-quarterly="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 3, 2)); ?>"
                                            data-semiannually="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 6, 2)); ?>"
                                            data-annually="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 12, 2)); ?>">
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
                                        <?php if(($plan->usd_discounted_quaterly ?? 0) > 0): ?>
                                        <div class="flex justify-between py-1 border-b border-gray-700/50">
                                            <span>Quarterly</span>
                                            <span class="font-medium"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_quarterly); ?> <span
                                                    class="text-red-400">(<?php echo e($plan->usd_discounted_quaterly); ?>%
                                                    OFF)</span></span>
                                        </div>
                                        <?php endif; ?>
                                        <div class="flex justify-between py-1">
                                            <span>Semi-Annually</span>
                                            <span class="font-medium"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_semiannually); ?> <span
                                                    class="text-red-400">(<?php echo e($plan->usd_discounted_semiannually); ?>%
                                                    OFF)</span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <div class="plan-card" data-plan="dedicated-custom">
                        <div
                            class="plan-card-dark rounded-3xl overflow-hidden transition-all duration-300">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-xl font-bold text-white">Custom Dedicated Hosting</h3>
                                    <span
                                        class="bg-orange-500/20 text-orange-300 text-xs font-semibold px-2.5 py-0.5 rounded">Enterprise</span>
                                </div>

                                <div class="mb-6">
                                    <div class="text-3xl font-bold mb-1 text-white">
                                        <span class="plan-price">Custom Pricing</span>
                                    </div>
                                    <p class="text-sm text-gray-500 plan-total">Tailored to your business needs</p>
                                </div>

                                <ul class="space-y-2 mb-6">
                                    <li class="flex items-start">
                                        <i class="fas fa-cogs text-orange-400 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-400">Customizable CPU, RAM & Storage</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-server text-orange-400 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-400">Dedicated Bare-Metal Servers</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-network-wired text-orange-400 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-400">High-Speed Network & Bandwidth</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-shield-alt text-orange-400 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-400">Advanced Security & DDoS Protection</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-life-ring text-orange-400 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-400">24/7 Expert Support</span>
                                    </li>
                                    <li class="flex items-start">
                                        <i class="fas fa-sync-alt text-orange-400 mt-1 mr-2 text-sm"></i>
                                        <span class="text-gray-400">Flexible Upgrade Options</span>
                                    </li>
                                </ul>

                                <a href="https://clients.cloudcarehost.com/contact.php"
                                    class="btn-accent block w-full text-white text-center py-2 px-4 rounded-lg font-medium transition-colors">
                                    Contact Us for Custom Plan
                                </a>

                                <!-- Info Note -->
                                <div class="mt-4 text-xs text-gray-500">
                                    <p>Get a personalized quote based on your requirements. Perfect for businesses,
                                        enterprises, and high-traffic websites.</p>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        if (period === 'quarterly') months = 3;
                        if (period === 'semiannually') months = 6;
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
                            const discountPercent = Math.round(Math.max(0, (1 - (periodPrice / fullPrice)) * 100));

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

        <!-- Stats Banner Section -->
        <section class="bg-black py-16">
            <div style="background: rgba(99, 102, 241, 0.1); border-top: 1px solid rgba(99, 102, 241, 0.2); border-bottom: 1px solid rgba(99, 102, 241, 0.2);" class="py-6">
                <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 text-center gap-6">
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-server text-2xl text-orange-400"></i>
                        <span class="font-semibold text-white">99.99% UPTIME</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-undo text-2xl text-orange-400"></i>
                        <span class="font-semibold text-white">MONEY-BACK GUARANTEE</span>
                    </div>
                    <div class="flex items-center justify-center space-x-2">
                        <i class="fas fa-bolt text-2xl text-orange-400"></i>
                        <span class="font-semibold text-white">ULTRA-FAST PLATFORM</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose CloudCareHost Section -->
        <section class="bg-black py-16">
            <div class="container max-w-screen-xl mx-auto px-4">
                <!-- Section Header -->
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4 text-white">Why Choose CloudCareHost Dedicated Servers?</h2>
                    <p class="text-xl text-gray-400 max-w-3xl mx-auto">Experience unparalleled performance, security,
                        and
                        control with our enterprise-grade dedicated server solutions</p>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                    <!-- Feature 1 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">Complete Control, Zero Limits</h3>
                        <p class="text-gray-400">With a dedicated server, you're in charge. Install any software,
                            customize your
                            environment, and manage resources your way with no noisy neighbors or restrictions.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">Unmatched Performance</h3>
                        <p class="text-gray-400">Our servers are equipped with high-frequency CPUs, DDR4/DDR5 RAM, and
                            NVMe SSDs
                            to deliver the power your applications demand.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">Enterprise-Grade Security</h3>
                        <p class="text-gray-400">We take your data seriously. Every dedicated server includes
                            hardware-level
                            isolation, firewall protection, and optional DDoS mitigation.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">Global Datacenter Reach</h3>
                        <p class="text-gray-400">Deploy your dedicated server closer to your audience. Choose from
                            multiple
                            Tier-III+ datacenter locations across the globe.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">Scalable to Fit Any Business</h3>
                        <p class="text-gray-400">Start with what you need and upgrade anytime. Our dedicated hosting
                            scales with
                            your business, ensuring no downtime.</p>
                    </div>

                    <!-- Feature 6 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">Expert Support 24/7</h3>
                        <p class="text-gray-400">Stuck somewhere? Our real engineers are available 24/7 via chat or
                            ticket.
                            We're here to assist, from setup to scaling.</p>
                    </div>

                    <!-- Feature 7 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">OS & Panel Flexibility</h3>
                        <p class="text-gray-400">Run the OS of your choice: Linux, Windows, or custom ISOs. Plus, choose
                            from
                            popular control panels like cPanel, Plesk, or HestiaCP.</p>
                    </div>

                    <!-- Feature 8 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-5 group-hover:bg-orange-500/30 transition-colors">
                            <svg class="w-8 h-8 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 text-white">Automated Backups Available</h3>
                        <p class="text-gray-400">Safeguard your data with optional daily or weekly backup plans, restore
                            files
                            or full system snapshots in just a few clicks.</p>
                    </div>
                </div>

                <!-- CTA Button -->
                <!-- <div class="text-center mt-12">
                    <a href="#"
                        class="inline-block bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-300 transform hover:scale-105">
                        Explore Dedicated Server Plans
                    </a>
                </div> -->
            </div>
        </section>

        <!-- Dedicated Servers Section -->
        <section class="bg-black py-16">
            <div class="container max-w-screen-xl mx-auto px-4">
                <!-- Heading -->
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">What Makes Dedicated Servers the
                        Backbone of High-Performance Hosting?</h2>
                    <p class="text-lg text-gray-400 max-w-3xl mx-auto">Experience unparalleled power, control, and
                        reliability with our enterprise-grade dedicated server solutions</p>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                    <!-- Feature 1 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-orange-500/30 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Run Demanding Applications</h3>
                        <p class="text-gray-400">Have apps that need serious muscle? No problem. Our UK dedicated
                            servers deliver the raw performance and stability you need for heavy workloads, custom
                            software, and complex environments without breaking a sweat.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-green-500/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-green-500/30 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Power Your Online Store</h3>
                        <p class="text-gray-400">Your eCommerce site deserves better than shared resources. With our
                            dedicated servers, your store gets faster load times, smoother checkouts, and room to grow
                            even during sales spikes.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-purple-500/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-purple-500/30 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Build Hybrid Infrastructure</h3>
                        <p class="text-gray-400">Combine powerful hardware with flexible cloud tools ideal for dev
                            setups, SaaS, or business apps.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div
                        class="dark-card rounded-xl p-6 transition-all duration-300 group">
                        <div
                            class="w-14 h-14 bg-orange-500/20 rounded-lg flex items-center justify-center mb-6 group-hover:bg-orange-500/30 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Solve Complex IT Challenges</h3>
                        <p class="text-gray-400">Managing remote teams, large databases, or enterprise systems? Our
                            servers give you full control and high availability, making it easier to handle critical IT
                            operations with confidence.</p>
                    </div>

                </div>

                <!-- CTA Button -->
                <!-- <div class="text-center mt-12">
                    <a href="#"
                        class="bg-orange-600 hover:bg-orange-700 text-white font-medium px-8 py-3 rounded-lg transition inline-flex items-center">
                        Explore Dedicated Server Plans
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                </div> -->
            </div>
        </section>

        <!-- FAQ Section -->
        <div class="section-darker py-16">
            <div class="container max-w-screen-xl mx-auto px-4">
                <div class="dark-card rounded-xl p-8 px-18">
                    <h2 class="text-3xl font-bold font-montserrat mb-8 text-center text-white">Frequently Asked Questions</h2>

                    <div class="space-y-4">
                        <div class="border-b border-gray-700/50 pb-4">
                            <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                                <span>Who should use a dedicated server?</span>
                                <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                            </button>
                            <div class="mt-2 text-gray-400 hidden faq-content">
                                <p>Dedicated servers are ideal for businesses or developers who need: </br>
                                    High performance for heavy apps </br>
                                    Full control and root access </br>
                                    Reliable hosting for large websites or eCommerce stores </br>
                                    Better security for sensitive data
                                </p>
                            </div>
                        </div>

                        <div class="border-b border-gray-700/50 pb-4">
                            <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                                <span>Where are your datacenters located?</span>
                                <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                            </button>
                            <div class="mt-2 text-gray-400 hidden faq-content">
                                <p>We offer global datacenter locations so you can host your server close to your audience for
                                    faster performance and lower latency.</p>
                            </div>
                        </div>

                        <div class="border-b border-gray-700/50 pb-4">
                            <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                                <span>How long does it take to set up a dedicated server?</span>
                                <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                            </button>
                            <div class="mt-2 text-gray-400 hidden faq-content">
                                <p>Most servers are deployed within a few hours, depending on the configuration you choose.</p>
                            </div>
                        </div>

                        <div class="pb-4">
                            <button class="flex justify-between items-center w-full text-left font-medium text-gray-100 faq-toggle">
                                <span>Can I install a control panel on my dedicated server?</span>
                                <i class="fas fa-chevron-down transition-transform text-gray-400"></i>
                            </button>
                            <div class="mt-2 text-gray-400 hidden faq-content">
                                <p>Absolutely! Our dedicated servers support popular control panels like cPanel, Plesk,
                                    CyberPanel, Hestia, Cloudpanel, and
                                    ISPManager. If you buy a license from us, we'll take care of the installation for free, so
                                    you don't have to worry about
                                    setup.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Section -->
        <section class="bg-black py-20">
            <div class="container max-w-screen-xl mx-auto px-4">
                <!-- Heading + Button -->
                <div class="flex justify-between items-center mb-10">
                    <h2 class="text-2xl md:text-3xl font-bold text-white">Find out About Dedicated Web Hosting Tips</h2>
                    <a href="<?php echo e(url('/articles')); ?>"
                        class="btn-accent text-white px-6 py-2 rounded-lg transition">
                        View all posts
                    </a>
                </div>

                <!-- Cards Grid -->
                <?php if($blogs->isNotEmpty()): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="dark-card rounded-xl overflow-hidden transition">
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
  "name": "Dedicated Server Hosting Plans",
  "itemListElement": [
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
{
  "@type": "Product",
  "position": <?php echo e($index+1); ?>,
  "name": "<?php echo e($plan->name); ?>",
  "url": "<?php echo e($plan->product_url); ?>",
  "image": "<?php echo e(asset('images/dedicated.webp')); ?>",
  "description": "High-performance dedicated server hosting plan with full root access and enterprise-grade hardware.",
  "sku": "<?php echo e($plan->slug2); ?>",
  "brand": {
    "@type": "Brand",
    "name": "CloudCareHost"
  },
  "offers": {
    "@type": "Offer",
    "priceCurrency": "USD",
    "price": "<?php echo e($plan->usd_monthly); ?>",
    "availability": "https://schema.org/InStock",
    "url": "<?php echo e($plan->product_url); ?>",
    "priceValidUntil": "2035-12-31",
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
      "name": "Who should use a dedicated server?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Dedicated servers are ideal for businesses or developers who need high performance applications, full root access, reliable hosting for large websites or eCommerce stores, and enhanced security for sensitive data."
      }
    },
    {
      "@type": "Question",
      "name": "Where are your datacenters located?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "We offer global datacenter locations so you can host your server close to your audience for faster performance and lower latency."
      }
    },
    {
      "@type": "Question",
      "name": "How long does it take to set up a dedicated server?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Most dedicated servers are deployed within a few hours depending on the configuration selected."
      }
    },
    {
      "@type": "Question",
      "name": "Can I install a control panel on my dedicated server?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Our dedicated servers support cPanel, Plesk, CyberPanel, HestiaCP, CloudPanel and ISPManager. If you purchase a license from us we will install it for free."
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
<?php /**PATH C:\xampp\htdocs\website\resources\views/hosting/dedicated.blade.php ENDPATH**/ ?>