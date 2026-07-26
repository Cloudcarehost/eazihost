<?php if (isset($component)) { $__componentOriginal951024bfcf58033c82ac11d797616473 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal951024bfcf58033c82ac11d797616473 = $attributes; } ?>
<?php $component = App\View\Components\UserLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('user-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\UserLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title', 'Web Hosting & Domain Services | Fast, Secure & Reliable - CloudCareHost'); ?>
    <?php $__env->startSection('meta_description', 'Fast and secure hosting from CloudCareHost. Get shared, VPS, and dedicated servers, domain registration, SSL certificates, and 24/7 support.'); ?>
    <?php $__env->startSection('meta_keywords', 'web hosting, cloud hosting, vps hosting, high availability vps, dedicated server hosting, reseller hosting, wordpress hosting, buy domain name, secure ssl certificates, best hosting provider'); ?>
    <?php $__env->startSection('meta_author', 'Cloud Care Host'); ?>

    <!-- Hero Section (UltaHost-Inspired Main Banner Card) -->
    <section class="relative overflow-hidden py-12 md:py-16 bg-black">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="relative bg-[#0d0d0d] border border-white/5 rounded-[2.5rem] p-8 md:p-16 overflow-hidden">
                <!-- Background subtle glow -->
                <div class="absolute right-0 top-0 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">
                    <!-- Left Column: Content -->
                    <div class="lg:col-span-7 space-y-6 text-left">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/10 text-orange-400 border border-orange-500/20">
                            <span class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-ping"></span>
                            Next-Generation NVMe SSD Hosting
                        </div>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight font-montserrat">
                            Reliable hosting <br>
                            built for your <br>
                            <span class="bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 bg-clip-text text-transparent">
                                success
                            </span>
                        </h1>
                        <p class="text-lg text-neutral-400 max-w-xl leading-relaxed">
                            CloudCareHost delivers web hosting, cloud infrastructure, and development services from Nashik, India. We keep your sites fast and your data secure.
                        </p>

                        <div class="flex flex-wrap gap-4 pt-4">
                            <a href="#plansData" class="btn-accent px-8 py-4 rounded-xl font-bold text-white shadow-lg shadow-orange-500/20 transition-all hover:shadow-orange-500/30">
                                Get started
                            </a>
                            <a href="#what-we-offer" class="px-8 py-4 rounded-xl font-bold text-gray-300 hover:text-white transition-all border border-neutral-800 hover:bg-neutral-900 bg-black/40">
                                Learn more
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Video/Image Graphic -->
                    <div class="lg:col-span-5 flex justify-center">
                        <div class="relative rounded-2xl overflow-hidden border border-white/5 w-full aspect-[4/3] bg-neutral-900 flex items-center justify-center group">
                            <img src="<?php echo e(asset('images/shared_hero.png')); ?>" alt="CloudCareHost Success illustration" class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                            <!-- Play button overlay -->
                            <div class="relative z-10 w-16 h-16 bg-white text-black rounded-full flex items-center justify-center shadow-2xl cursor-pointer transform group-hover:scale-110 transition-transform">
                                <i class="fas fa-play text-lg ml-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Domain Registration TLD Section -->
    <section class="py-12 bg-black border-t border-white/5">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="bg-[#0d0d0d] border border-white/5 rounded-3xl p-8 max-w-4xl mx-auto">
                <h3 class="text-xl font-extrabold text-white text-center mb-6 font-montserrat">Find Your Perfect Domain Name</h3>
                <form action="<?php echo e(route('domain-name')); ?>" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="domain" required class="flex-grow bg-black border border-white/10 rounded-xl px-5 py-4 text-white focus:outline-none focus:border-orange-500/80 text-sm" placeholder="Enter your ideal domain name (e.g. mybrand.com)...">
                    <button type="submit" class="btn-accent px-8 py-4 rounded-xl font-bold text-sm">Search Domain</button>
                </form>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 text-center">
                    <div class="p-3 bg-black/40 border border-white/5 rounded-xl">
                        <div class="text-sm font-bold text-white">.com</div>
                        <div class="text-xs text-orange-400 mt-0.5">$9.50/yr</div>
                    </div>
                    <div class="p-3 bg-black/40 border border-white/5 rounded-xl">
                        <div class="text-sm font-bold text-white">.net</div>
                        <div class="text-xs text-orange-400 mt-0.5">$11.00/yr</div>
                    </div>
                    <div class="p-3 bg-black/40 border border-white/5 rounded-xl">
                        <div class="text-sm font-bold text-white">.org</div>
                        <div class="text-xs text-orange-400 mt-0.5">$12.00/yr</div>
                    </div>
                    <div class="p-3 bg-black/40 border border-white/5 rounded-xl">
                        <div class="text-sm font-bold text-white">.in</div>
                        <div class="text-xs text-orange-400 mt-0.5">$6.99/yr</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core: What We Offer Section (4 styled columns with images at bottom) -->
    <section id="what-we-offer" class="py-20 bg-black">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <span class="text-sm font-bold uppercase tracking-widest text-neutral-500">Core</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-white font-montserrat">What we offer</h2>
                <p class="text-neutral-400 text-lg">Everything you need to build and run your online presence.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1: Hosting -->
                <div class="flex flex-col bg-[#0d0d0d] border border-white/5 rounded-2xl overflow-hidden hover:border-orange-500/30 transition-all group duration-300">
                    <div class="p-6 flex-grow space-y-4">
                        <span class="text-xs font-semibold text-neutral-500">Hosting</span>
                        <h3 class="text-xl font-bold text-white group-hover:text-orange-400 transition-colors">Web hosting that stays online</h3>
                        <p class="text-neutral-400 text-sm">Shared, WordPress, and WooCommerce hosting with daily backups.</p>
                        <a href="<?php echo e(route('hosting.shared')); ?>" class="inline-flex items-center text-xs font-bold text-white pt-2 hover:underline">
                            Explore <i class="fas fa-chevron-right ml-1 text-[9px] transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                    <div class="h-44 w-full bg-neutral-900 overflow-hidden relative border-t border-white/5">
                        <img src="<?php echo e(asset('images/shared_hero.png')); ?>" alt="Shared Hosting" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <!-- Card 2: Cloud -->
                <div class="flex flex-col bg-[#0d0d0d] border border-white/5 rounded-2xl overflow-hidden hover:border-orange-500/30 transition-all group duration-300">
                    <div class="p-6 flex-grow space-y-4">
                        <span class="text-xs font-semibold text-neutral-500">Cloud</span>
                        <h3 class="text-xl font-bold text-white group-hover:text-orange-400 transition-colors">VPS and cloud infrastructure</h3>
                        <p class="text-neutral-400 text-sm">Full root access, SSD storage, and DDoS protection included.</p>
                        <a href="<?php echo e(route('hosting.vps')); ?>" class="inline-flex items-center text-xs font-bold text-white pt-2 hover:underline">
                            Explore <i class="fas fa-chevron-right ml-1 text-[9px] transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                    <div class="h-44 w-full bg-neutral-900 overflow-hidden relative border-t border-white/5">
                        <img src="<?php echo e(asset('images/vps_hero.png')); ?>" alt="VPS Hosting" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <!-- Card 3: Development (Highlighted with purple border and dots) -->
                <div class="flex flex-col bg-[#0d0d0d] border border-orange-600/50 rounded-2xl overflow-hidden hover:border-orange-500 transition-all relative group duration-300 shadow-[0_0_30px_rgba(37,99,235,0.15)]">
                    <!-- Left and Right border center dots -->
                    <div class="absolute left-[-4px] top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-orange-500"></div>
                    <div class="absolute right-[-4px] top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-orange-500"></div>

                    <div class="p-6 flex-grow space-y-4">
                        <span class="text-xs font-semibold text-orange-400">Development</span>
                        <h3 class="text-xl font-bold text-white group-hover:text-orange-400 transition-colors">Custom web and mobile apps</h3>
                        <p class="text-neutral-400 text-sm">WordPress, Laravel, React, and more built to your specifications.</p>
                        <a href="<?php echo e(route('development')); ?>" class="inline-flex items-center text-xs font-bold text-orange-400 pt-2 hover:underline">
                            Explore <i class="fas fa-chevron-right ml-1 text-[9px] transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                    <div class="h-44 w-full bg-neutral-900 overflow-hidden relative border-t border-white/5">
                        <img src="<?php echo e(asset('images/home_hero.png')); ?>" alt="Custom Development" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <!-- Card 4: Support -->
                <div class="flex flex-col bg-[#0d0d0d] border border-white/5 rounded-2xl overflow-hidden hover:border-orange-500/30 transition-all group duration-300">
                    <div class="p-6 flex-grow space-y-4">
                        <span class="text-xs font-semibold text-neutral-500">Support</span>
                        <h3 class="text-xl font-bold text-white group-hover:text-orange-400 transition-colors">Help when you need it</h3>
                        <p class="text-neutral-400 text-sm">24/7 support, free migrations, and security monitoring.</p>
                        <a href="<?php echo e(route('contact')); ?>" class="inline-flex items-center text-xs font-bold text-white pt-2 hover:underline">
                            Explore <i class="fas fa-chevron-right ml-1 text-[9px] transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                    <div class="h-44 w-full bg-neutral-900 overflow-hidden relative border-t border-white/5">
                        <img src="<?php echo e(asset('images/shared_hero.png')); ?>" alt="Help Support" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Plans Section -->
    <section id="plansData" class="py-20 bg-black border-t border-white/5">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center text-white mb-4">The Right Hosting for Every Stage of Your Journey</h2>
            <p class="text-neutral-400 text-lg text-center max-w-2xl mx-auto mb-10">
                Choose a plan that fits your budget. Our hosting is built to expand with you, every step of the way.
            </p>

            <div id="plansData1" class="flex justify-center mb-12">
                <div class="billing-toggle-dark flex flex-wrap justify-center gap-2 p-1.5 bg-[#0d0d0d] border border-white/5 rounded-full max-w-3xl mx-auto">
                    <button data-period="monthly" class="billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-white bg-orange-600 border border-orange-500/30">Monthly</button>
                    <button data-period="annually" class="billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-neutral-400 hover:text-white bg-[#141414] border border-white/5">Annually -<?php echo e($data[0]->usd_discounted_annually); ?>%</button>
                    <button data-period="biennially" class="billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-neutral-400 hover:text-white bg-[#141414] border border-white/5">Biennially -<?php echo e($data[0]->usd_discounted_biennially); ?>%</button>
                    <button data-period="triennially" class="billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-neutral-400 hover:text-white bg-[#141414] border border-white/5">Triennial -<?php echo e($data[0]->usd_discounted_triennially); ?>%</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="plan-card" data-plan="<?php echo e($plan->slug2); ?>">
                        <div class="plan-card-dark bg-[#0d0d0d] border border-white/5">
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-xl font-bold text-white font-montserrat"><?php echo e($plan->name); ?></h3>
                                    <?php if($loop->first): ?>
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-orange-500/10 text-orange-400 border border-orange-500/20">Popular</span>
                                    <?php elseif($loop->index == 1): ?>
                                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-orange-500/10 text-orange-400 border border-orange-500/20">BEST VALUE</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Discount Badge -->
                                <div class="text-white text-sm font-bold px-3 py-1 rounded-full inline-block mb-3 discount-badge hidden" style="background: linear-gradient(135deg, #1d4ed8, #2563eb);">
                                    Save <span class="discount-percent"><?php echo e($plan->usd_discounted_annually); ?></span>%
                                </div>

                                <div class="mb-6">
                                    <div class="text-3xl font-bold text-white mb-1">
                                        <span class="plan-price font-montserrat" data-monthly="<?php echo e($plan->usd_monthly); ?>"
                                            data-annually="<?php echo e($plan->usd_annually); ?>"
                                            data-biennially="<?php echo e($plan->usd_biennially); ?>"
                                            data-triennially="<?php echo e($plan->usd_triennially); ?>"
                                            data-curr="<?php echo e($plan->usd_prefix); ?>"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_monthly); ?></span>
                                        <span class="text-sm font-normal text-neutral-500">/mo</span>
                                    </div>
                                    <p class="text-sm text-neutral-400 plan-total" data-monthly="Billed monthly"
                                        data-annually="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_annually); ?> billed yearly"
                                        data-biennially="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_biennially); ?> billed every 2 years"
                                        data-triennially="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_triennially); ?> billed every 3 years">
                                        Billed monthly
                                    </p>
                                    <div class="text-xs text-neutral-500 line-through mt-1 original-price" data-monthly=""
                                        data-annually="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 12, 2)); ?>"
                                        data-biennially="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 24, 2)); ?>"
                                        data-triennially="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 36, 2)); ?>">
                                    </div>
                                </div>

                                <ul class="space-y-2.5 mb-6 border-t border-white/5 pt-4">
                                    <?php
                                        $features = json_decode($plan->features_json);
                                    ?>
                                    <?php $__currentLoopData = array_slice($features, 0, 9); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="flex items-start text-neutral-400 text-sm">
                                            <i class="fas fa-check-circle text-orange-500 mt-0.5 mr-2 text-sm"></i>
                                            <span><?php echo e($feature); ?></span>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>

                                <a href="<?php echo e($plan->product_url); ?><?php echo e($plan->url_curr_id); ?>"
                                    class="btn-accent block w-full py-3 rounded-xl font-bold text-center">
                                    Get Started
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Why Choose CloudCareHost (Core technological advantages) -->
    <section class="py-20 bg-black border-t border-white/5">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <span class="text-sm font-bold uppercase tracking-widest text-neutral-500">Speed & Power</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-white font-montserrat">Why Choose Us?</h2>
                <p class="text-neutral-400 text-lg">We deliver performance, security, and scalability with zero compromises.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6">
                        <i class="fas fa-bolt text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">20x Faster NVMe Storage</h3>
                    <p class="text-neutral-400 text-sm leading-relaxed">Your databases and page assets load instantly with cutting-edge NVMe SSD storage arrays configured for extreme speed.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6">
                        <i class="fas fa-shipping-fast text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Free Website Migrations</h3>
                    <p class="text-neutral-400 text-sm leading-relaxed">No complex configurations needed. Our experts move your databases, files, and emails securely with zero downtime.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6">
                        <i class="fas fa-shield-virus text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Advanced WAF & Malware Scanner</h3>
                    <p class="text-neutral-400 text-sm leading-relaxed">Keep threats away. We scan your account files 24/7/365 to block code injections and trojans immediately.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6">
                        <i class="fas fa-globe-americas text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">12+ Global Server Locations</h3>
                    <p class="text-neutral-400 text-sm leading-relaxed">Choose server zones close to your visitors for lightning-fast network pathways and decreased load latency.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6">
                        <i class="fas fa-server text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">99.99% Uptime Guarantee</h3>
                    <p class="text-neutral-400 text-sm leading-relaxed">Sleep soundly knowing our clustered physical architectures are monitored around the clock to avoid hardware failures.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-400 mb-6">
                        <i class="fas fa-headset text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">24/7/365 Expert Support</h3>
                    <p class="text-neutral-400 text-sm leading-relaxed">Get friendly, direct assistance from certified sysadmins via live chat and support tickets in under 2 minutes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section (Everything a Business Needs Online) -->
    <section class="py-20 bg-black border-t border-white/5">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left text content -->
                <div class="lg:col-span-7 space-y-8 text-left">
                    <div class="space-y-3">
                        <span class="text-sm font-bold uppercase tracking-widest text-neutral-500">Services</span>
                        <h2 class="text-4xl md:text-5xl font-extrabold text-white font-montserrat leading-tight">Everything a business <br>needs online</h2>
                        <div class="p-4 border border-orange-600/30 bg-[#0d0d0d] rounded-xl max-w-xl">
                            <p class="text-neutral-300 text-sm">
                                From domain registration to enterprise software, CloudCareHost handles the technical side so you can focus on growing.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a href="<?php echo e(route('development')); ?>" class="px-5 py-2.5 rounded-lg text-sm font-bold bg-[#1a1a1a] text-white hover:bg-neutral-800 transition-colors border border-white/5">
                            View all
                        </a>
                        <a href="<?php echo e(route('contact')); ?>" class="inline-flex items-center text-sm font-bold text-neutral-400 hover:text-white transition-colors">
                            Contact us <i class="fas fa-chevron-right ml-1.5 text-xs"></i>
                        </a>
                    </div>

                    <div class="pt-6 border-t border-white/5 max-w-xl">
                        <h3 class="text-lg font-bold text-white mb-2">04 Enterprise software</h3>
                        <p class="text-neutral-400 text-sm">ERP and CRM systems, mobile apps, and backend development for complex business needs.</p>
                    </div>
                </div>

                <!-- Right Side: Collaboration image -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full aspect-[4/3] rounded-3xl overflow-hidden border border-white/5 bg-neutral-900">
                        <img src="<?php echo e(asset('images/vps_hero.png')); ?>" alt="Everything a business needs online" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- High-Performance Technology Stack Carousel -->
    <section class="py-16 bg-black border-t border-white/5 overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 text-center mb-8">
            <h3 class="text-xl font-extrabold text-white font-montserrat">Optimized for Your Favorite Frameworks</h3>
        </div>
        <div class="tech-scroll-container">
            <div class="tech-scroll flex gap-8">
                <?php $__currentLoopData = ['Laravel' => 'fab fa-laravel text-red-500', 'React' => 'fab fa-react text-orange-400', 'Vue.js' => 'fab fa-vuejs text-green-400', 'Node.js' => 'fab fa-node-js text-green-500', 'Python' => 'fab fa-python text-yellow-400', 'WordPress' => 'fab fa-wordpress text-orange-400', 'Angular' => 'fab fa-angular text-red-500', 'Docker' => 'fab fa-docker text-orange-400', 'AWS' => 'fab fa-aws text-orange-400', 'PHP' => 'fab fa-php text-purple-400', 'JavaScript' => 'fab fa-js-square text-yellow-400']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="tech-item flex flex-col items-center">
                    <div class="tech-icon w-14 h-14 bg-[#0d0d0d] border border-white/5 rounded-xl flex items-center justify-center mb-2">
                        <i class="<?php echo e($icon); ?> text-2xl"></i>
                    </div>
                    <span class="text-xs text-neutral-400"><?php echo e($name); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Support Section -->
    <section class="py-20 bg-black border-t border-white/5">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6 text-left">
                <span class="text-sm font-bold uppercase tracking-widest text-neutral-500">Support</span>
                <h2 class="text-3xl md:text-5xl font-extrabold font-montserrat text-white">Here to help 24/7</h2>
                <ul class="space-y-4 text-neutral-400 text-lg">
                    <li class="flex items-start">
                        <span class="text-orange-500 mr-3 mt-1"><i class="fas fa-check"></i></span>
                        Access expert support whenever you need it via live chat and email
                    </li>
                    <li class="flex items-start">
                        <span class="text-orange-500 mr-3 mt-1"><i class="fas fa-check"></i></span>
                        Our specialists are fluent in 8+ languages so you can be sure communication will be smooth
                    </li>
                    <li class="flex items-start">
                        <span class="text-orange-500 mr-3 mt-1"><i class="fas fa-check"></i></span>
                        Spend less time waiting, our speedy support team typically responds in under 2 minutes
                    </li>
                </ul>
            </div>

            <div class="bg-[#0d0d0d] border border-white/5 p-6 rounded-2xl relative shadow-2xl">
                <div class="text-white text-sm px-4 py-2.5 rounded-xl flex justify-between items-center bg-orange-600 font-bold">
                    <span class="flex items-center">
                        <span class="w-2.5 h-2.5 bg-emerald-400 rounded-full mr-2 animate-pulse"></span> Active
                    </span>
                    <button><i class="fas fa-times"></i></button>
                </div>
                <div class="p-4 space-y-4">
                    <div class="flex items-start space-x-3">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="user" class="w-10 h-10 rounded-full border border-white/10">
                        <div class="p-3 rounded-xl max-w-xs text-white bg-orange-600/30 text-sm">
                            Hello, I would like to migrate my website to CloudCareHost.
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 justify-end">
                        <div class="p-3 rounded-xl max-w-xs text-sm text-neutral-300 bg-neutral-900 border border-white/5">
                            Hi, I'll be glad to help you out. It's just three simple steps. Let me show you how.
                        </div>
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="support" class="w-10 h-10 rounded-full border border-white/10">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-black border-t border-white/5">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-center text-white mb-4">What Our Customers Say</h2>
            <p class="text-neutral-400 text-lg text-center max-w-2xl mx-auto mb-16">Join 50,000+ happy customers worldwide</p>

            <div class="flex overflow-x-auto gap-8 py-4 px-2 -mx-2" id="testimonialSlider">
                <div class="flex-shrink-0 w-full sm:w-96 bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="mb-6">
                        <div class="text-yellow-400 mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-neutral-300 italic text-sm">"Cloud Care Host made migrating my website effortless. Their support team was incredibly helpful and the performance is outstanding."</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white">Sarah J.</h4>
                        <p class="text-neutral-500 text-xs mt-1">Small Business Owner</p>
                    </div>
                </div>

                <div class="flex-shrink-0 w-full sm:w-96 bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="mb-6">
                        <div class="text-yellow-400 mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-neutral-300 italic text-sm">"I've been using Cloud Care Host for all my client projects. The uptime is reliable and the pricing is very competitive."</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white">Michael T.</h4>
                        <p class="text-neutral-500 text-xs mt-1">Web Developer</p>
                    </div>
                </div>

                <div class="flex-shrink-0 w-full sm:w-96 bg-[#0d0d0d] border border-white/5 p-8 rounded-2xl">
                    <div class="mb-6">
                        <div class="text-yellow-400 mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="text-neutral-300 italic text-sm">"The one-click WordPress installation saved me so much time. My blog has never loaded faster!"</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white">Emily R.</h4>
                        <p class="text-neutral-500 text-xs mt-1">Blogger</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-black border-t border-white/5">
        <div class="bg-[#0d0d0d] border border-white/5 p-8 py-12 max-w-4xl mx-auto rounded-3xl">
            <h2 class="text-3xl font-bold font-montserrat text-white mb-8 text-center">Frequently Asked Questions</h2>

            <div class="space-y-4">
                <div class="pb-4 border-b border-white/5">
                    <button class="flex justify-between items-center w-full text-left font-medium text-white faq-toggle">
                        <span>What is shared hosting?</span>
                        <i class="fas fa-chevron-down transition-transform text-neutral-500"></i>
                    </button>
                    <div class="mt-2 text-neutral-400 text-sm hidden faq-content">
                        <p>Shared hosting is a type of web hosting where multiple websites share the same server resources. It's the most affordable hosting option and is perfect for small websites, blogs, and personal projects.</p>
                    </div>
                </div>

                <div class="pb-4 border-b border-white/5">
                    <button class="flex justify-between items-center w-full text-left font-medium text-white faq-toggle">
                        <span>Can I upgrade my plan later?</span>
                        <i class="fas fa-chevron-down transition-transform text-neutral-500"></i>
                    </button>
                    <div class="mt-2 text-neutral-400 text-sm hidden faq-content">
                        <p>Yes, you can upgrade your shared hosting plan at any time without any downtime. Our support team can help you migrate to a higher plan when your website grows.</p>
                    </div>
                </div>

                <div class="pb-4 border-b border-white/5">
                    <button class="flex justify-between items-center w-full text-left font-medium text-white faq-toggle">
                        <span>Do you offer a money-back guarantee?</span>
                        <i class="fas fa-chevron-down transition-transform text-neutral-500"></i>
                    </button>
                    <div class="mt-2 text-neutral-400 text-sm hidden faq-content">
                        <p>Yes, we offer a 30-day money-back guarantee on all our shared hosting plans. If you're not satisfied with our service, you can cancel within the first 30 days for a full refund.</p>
                    </div>
                </div>

                <div>
                    <button class="flex justify-between items-center w-full text-left font-medium text-white faq-toggle">
                        <span>What control panel do you use?</span>
                        <i class="fas fa-chevron-down transition-transform text-neutral-500"></i>
                    </button>
                    <div class="mt-2 text-neutral-400 text-sm hidden faq-content">
                        <p>We use cPanel, the industry-standard hosting control panel that makes managing your website, emails, databases, and files simple and intuitive.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Original JavaScript Toggle Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const billingButtons = document.querySelectorAll('.billing-btn');
            const defaultPeriod = 'monthly';

            function safeQuerySelector(selector, parent = document) {
                try { return parent.querySelector(selector); }
                catch (e) { return null; }
            }

            function updatePrices(period) {
                billingButtons.forEach(btn => {
                    if (btn && btn.dataset.period === period) {
                        btn.className = 'billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-white bg-orange-600 border border-orange-500/30';
                        btn.style.boxShadow = '0 0 15px rgba(59, 130, 246, 0.3)';
                    } else if (btn) {
                        btn.className = 'billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-neutral-400 hover:text-white bg-[#141414] border border-white/5';
                        btn.style.boxShadow = 'none';
                    }
                });

                const planCards = document.querySelectorAll('.plan-card');
                planCards.forEach(card => {
                    if (!card) return;
                    const priceElement = safeQuerySelector('.plan-price', card);
                    const totalElement = safeQuerySelector('.plan-total', card);
                    const originalPriceElement = safeQuerySelector('.original-price', card);
                    const discountBadge = safeQuerySelector('.discount-badge', card);

                    if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) return;

                    const curr = priceElement.dataset.curr;
                    const monthlyPrice = parseFloat(priceElement.dataset.monthly);
                    const periodPrice = parseFloat(priceElement.dataset[period]);

                    if (isNaN(monthlyPrice) || isNaN(periodPrice)) return;

                    let months = 1;
                    if (period === 'annually') months = 12;
                    if (period === 'biennially') months = 24;
                    if (period === 'triennially') months = 36;

                    const equivalentMonthlyPrice = (periodPrice / months).toFixed(2);
                    priceElement.textContent = `${curr}${equivalentMonthlyPrice}`;

                    if (totalElement.dataset[period]) totalElement.textContent = totalElement.dataset[period];
                    
                    if (period === 'monthly') {
                        discountBadge.classList.add('hidden');
                        originalPriceElement.textContent = '';
                    } else {
                        const originalFullPrice = (monthlyPrice * months).toFixed(2);
                        originalPriceElement.textContent = `Originally ${curr}${originalFullPrice}`;
                        
                        const discountPercent = Math.round((1 - (periodPrice / (monthlyPrice * months))) * 100);
                        const discountPercentElement = safeQuerySelector('.discount-percent', discountBadge);
                        if (discountPercentElement) discountPercentElement.textContent = discountPercent;
                        discountBadge.classList.remove('hidden');
                    }
                });
            }

            billingButtons.forEach(button => {
                if (button) button.addEventListener('click', function () { updatePrices(this.dataset.period); });
            });

            if (billingButtons.length > 0) updatePrices(defaultPeriod);
        });

        // FAQ Toggle script
        document.querySelectorAll('.faq-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const content = btn.nextElementSibling;
                const icon = btn.querySelector('i');
                content.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            });
        });
    </script>

    <?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "url": "<?php echo e(url('/')); ?>",
      "name": "CloudCareHost",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "<?php echo e(url('/')); ?>/search?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "CloudCareHost",
      "url": "<?php echo e(url('/')); ?>",
      "logo": "<?php echo e(asset('images/logo.png')); ?>",
      "description": "CloudCareHost is a next-generation hosting provider delivering fast, secure and affordable hosting solutions worldwide.",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Plot No H 16, MIDC Rd, Near Ambad Gaon",
        "addressLocality": "Nashik",
        "addressRegion": "Maharashtra",
        "postalCode": "422010",
        "addressCountry": "IN"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+91 8788217891",
        "contactType": "customer support",
        "availableLanguage": ["English", "Hindi"]
      },
      "sameAs": [
        "https://www.facebook.com/people/Cloudcarehost/61582345975481/?rdid=fdB1s43WYREAAgv2&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1BYMmk2GUJ%2F",
        "https://www.instagram.com/cloudcarehost/",
        "https://www.linkedin.com/company/cloud-care-host/"
      ]
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Product",
      "name": "Shared Web Hosting",
      "image": "<?php echo e(asset('images/shared_hero.png')); ?>",
      "description": "Fast and secure shared hosting with SSD storage, free SSL, cPanel, daily backups, and 24/7 expert support.",
      "brand": {
        "@type": "Brand",
        "name": "CloudCareHost"
      },
      "sku": "CCH-SHARED",
      "category": "Web Hosting",
      "offers": {
        "@type": "AggregateOffer",
        "offerCount": "<?php echo e(count($data)); ?>",
        "priceCurrency": "USD",
        "lowPrice": "<?php echo e($data->min('usd_monthly')); ?>",
        "highPrice": "<?php echo e($data->max('usd_monthly')); ?>",
        "availability": "https://schema.org/InStock",
        "url": "<?php echo e(url()->current()); ?>"
      }
    }
    </script>
    <?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal951024bfcf58033c82ac11d797616473)): ?>
<?php $attributes = $__attributesOriginal951024bfcf58033c82ac11d797616473; ?>
<?php unset($__attributesOriginal951024bfcf58033c82ac11d797616473); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal951024bfcf58033c82ac11d797616473)): ?>
<?php $component = $__componentOriginal951024bfcf58033c82ac11d797616473; ?>
<?php unset($__componentOriginal951024bfcf58033c82ac11d797616473); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\website\resources\views/user/home.blade.php ENDPATH**/ ?>