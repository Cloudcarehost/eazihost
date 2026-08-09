<?php if (isset($component)) { $__componentOriginalc70e50215ec6fab5854c8f254692436b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc70e50215ec6fab5854c8f254692436b = $attributes; } ?>
<?php $component = App\View\Components\HostingLayout::resolve(['title' => 'VPS Hosting - High Performance Virtual Private Servers','description' => 'Boost performance with our High Availability VPS hosting. NVMe SSDs, root access, DDoS protection, and 24/7 expert support.'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('hosting-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\HostingLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    
    <?php $__env->startSection('title', 'Managed VPS Hosting for High Performance | CloudCareHost'); ?>
    <?php $__env->startSection('meta_description', 'Launch secure, scalable VPS servers with dedicated resources, complete control, and reliability. 99.9% Guaranteed Uptime and 24/7 Support.'); ?>
    <?php $__env->startSection('meta_keywords', 'vps hosting, managed vps, linux vps, windows vps, nvme vps, scalable vps, cloudcarehost vps'); ?>

    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #050505; color: #f3f4f6; }
        
        .gradient-text {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Unique Section Styles */
        .section-accent {
            background: linear-gradient(to right, rgba(249, 115, 22, 0.05), transparent);
            border-left: 4px solid #f97316;
        }
        .timeline-step {
            position: relative;
            padding-left: 2rem;
            border-left: 2px dashed rgba(249, 115, 22, 0.3);
        }
        .timeline-step::before {
            content: '';
            position: absolute;
            left: -0.4rem;
            top: 0;
            width: 0.8rem;
            height: 0.8rem;
            background: #f97316;
            border-radius: 50%;
            box-shadow: 0 0 10px #f97316;
        }
        
        .hover-lift { transition: transform 0.3s ease; }
        .hover-lift:hover { transform: translateY(-5px); }

        .pricing-card {
            background: rgba(20, 20, 20, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        .pricing-card:hover {
            border-color: rgba(249, 115, 22, 0.4);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            transform: translateY(-5px);
        }

        .icon-box-minimal {
            border-top: 2px solid rgba(249, 115, 22, 0.5);
            background: linear-gradient(180deg, rgba(20, 20, 20, 0.8) 0%, transparent 100%);
            padding: 1.5rem;
            border-radius: 0 0 0.5rem 0.5rem;
            transition: border-color 0.3s ease;
        }
        .icon-box-minimal:hover {
            border-color: #f97316;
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
            color: #f97316;
            font-weight: bold;
        }

        /* Abstract blobs */
        .blob-1 { position: absolute; top: 10%; right: 5%; width: 300px; height: 300px; background: rgba(249,115,22,0.1); filter: blur(80px); border-radius: 50%; z-index: -1; }
        .blob-2 { position: absolute; bottom: 10%; left: -5%; width: 400px; height: 400px; background: rgba(249,115,22,0.05); filter: blur(100px); border-radius: 50%; z-index: -1; }

        .faded-img {
            mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 50%, rgba(0,0,0,0) 100%);
            -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 50%, rgba(0,0,0,0) 100%);
        }
    </style>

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

    <div class="blob-1"></div>
    <div class="blob-2"></div>

    <!-- 1. Hero Section (2-Column) -->
    <section class="bg-black bg-[#101010] pt-24 pb-16 relative overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl lg:text-5xl font-bold font-montserrat mb-6 text-white leading-tight">
                    Managed <span class="gradient-text">VPS Hosting</span> for High Performance
                </h1>
                <p class="text-xl text-gray-400 mb-8 leading-relaxed">
                    Launch secure, scalable VPS servers with dedicated resources, complete control, and reliability.
                </p>
                
                <ul class="feature-list text-gray-300 mb-8 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                    <li>99.9% Guaranteed Uptime</li>
                    <li>High-Speed NVMe Storage</li>
                    <li>Full Root Server Access</li>
                    <li>24/7 Expert Technical Support</li>
                </ul>

                <?php if($startingPrice !== null): ?>
                    <div class="mb-8">
                        <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
                        <div class="text-4xl font-extrabold text-white font-montserrat">
                            <?php echo e($currencyPrefix); ?><?php echo e(number_format($startingPrice, 2)); ?><span class="text-lg text-gray-500 font-normal">/mo</span>
                        </div>
                    </div>
                <?php endif; ?>
                
                <a href="#plansData" class="inline-block bg-orange-600 hover:bg-orange-500 text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(234,88,12,0.3)] hover:shadow-[0_0_30px_rgba(234,88,12,0.6)]">
                    View VPS Plans
                </a>
            </div>
            
            <!-- Hero Image -->
            <div class="relative hidden lg:flex justify-center items-center">
                <div class="absolute inset-0 bg-orange-500/10 blur-[80px] rounded-full"></div>
                <img src="<?php echo e(asset('images/vps_hero.png')); ?>" onerror="this.src='https://illustrations.popsy.co/amber/server-rack.svg'" alt="VPS Server" class="relative z-10 w-full max-w-lg object-contain filter drop-shadow-[0_0_30px_rgba(249,115,22,0.2)] hover-lift">
            </div>
        </div>
    </section>
    
    <!-- 2. Trust Section (Thin Dark Bar) -->
    <section class="bg-black bg-[#101010] py-6 mb-16 relative z-10">
        <div class="container mx-auto px-4 flex flex-wrap justify-center gap-8 md:gap-16 text-center text-sm md:text-base">
            <div class="flex items-center gap-3"><i class="fas fa-shield-alt text-orange-500 text-xl"></i><span class="font-bold tracking-wide text-white">99.9% Uptime Guarantee</span></div>
            <div class="flex items-center gap-3"><i class="fas fa-undo text-orange-500 text-xl"></i><span class="font-bold tracking-wide text-white">7-Day Money-Back Guarantee</span></div>
            <div class="flex items-center gap-3"><i class="fas fa-bolt text-orange-500 text-xl"></i><span class="font-bold tracking-wide text-white">Instant VPS Deployment</span></div>
        </div>
    </section>

    <!-- 3. Plans Section -->
    <section id="plansData" class="bg-black bg-[#101010] py-16 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat mb-4 text-white">Choose the Right VPS Plan for Your Workload</h2>
                <p class="text-gray-400 max-w-3xl mx-auto text-lg">Choose a VPS plan that matches your workload today and scales effortlessly as your business grows. Every plan delivers dedicated resources, complete server control, and reliable performance.</p>
            </div>

            <div class="flex justify-center mb-12">
                <div class="/60 p-1.5 rounded-xl border /50 inline-flex flex-wrap justify-center gap-1 shadow-lg backdrop-blur-md">
                    <button data-period="monthly" class="billing-btn bg-orange-600 text-white px-6 py-2.5 rounded-lg font-medium transition-all">1 Month</button>
                    <button data-period="quarterly" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">3 Months</button>
                    <button data-period="semiannually" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">6 Months</button>
                    <button data-period="annually" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all relative">
                        12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>
                    </button>
                    <button data-period="biennially" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">24 Months</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="pricing-card rounded-2xl overflow-hidden flex flex-col" data-plan="<?php echo e($plan->slug2); ?>">
                        <?php if($loop->index == 1): ?>
                            <div class="text-center py-2 text-xs font-bold text-white uppercase tracking-wider">
                                Recommended
                            </div>
                        <?php endif; ?>
                        <div class="p-8 flex-grow flex flex-col">
                            <h3 class="text-2xl font-bold mb-4 text-white"><?php echo e($plan->name); ?></h3>
                            
                            <div class="mb-6 min-h-[90px]">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-gray-400 font-medium text-lg curr-symbol"><?php echo e($plan->usd_prefix); ?></span>
                                    <span class="text-5xl font-extrabold text-white plan-price" 
                                        data-monthly="<?php echo e($plan->usd_monthly); ?>"
                                        data-quarterly="<?php echo e($plan->usd_quarterly); ?>"
                                        data-semiannually="<?php echo e($plan->usd_semiannually); ?>"
                                        data-annually="<?php echo e($plan->usd_annually); ?>"
                                        data-biennially="<?php echo e($plan->usd_biennially); ?>"
                                        data-curr="<?php echo e($plan->usd_prefix); ?>">
                                        <?php echo e($plan->usd_monthly); ?>

                                    </span>
                                    <span class="text-gray-400">/mo</span>
                                </div>
                                <div class="text-sm mt-2 text-gray-500 min-h-[20px]">
                                    <span class="plan-total-desc">Billed monthly</span>
                                    <span class="original-price line-through ml-2 text-gray-600 hidden"></span>
                                </div>
                                <div class="discount-badge mt-2 hidden">
                                    <span class="bg-green-500/20 text-green-400 border border-green-500/30 text-xs font-bold px-3 py-1 rounded-full">
                                        Save <span class="discount-val">0</span>%
                                    </span>
                                </div>
                            </div>
                            
                            <ul class="feature-list text-gray-300 text-sm space-y-3 mb-8 flex-grow">
                                <?php
                                    $features = json_decode($plan->features_json);
                                ?>
                                <?php if($features): ?>
                                    <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($feature); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </ul>
                            
                            <a href="<?php echo e($plan->product_url); ?>" class="block w-full text-center py-3.5 px-4 rounded-xl font-bold transition-all border border-orange-500 text-orange-500 hover:bg-orange-500 hover:text-white mt-auto">
                                Select Plan
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- 4. What is VPS (Side-by-Side) -->
    <section class="bg-black py-20 relative z-10 overflow-hidden">
        <!-- Background Ambient Glow -->
        <div class="absolute top-1/2 left-1/4 transform -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-orange-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Left Image/Visual -->
                <div class="order-2 lg:order-1 relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-orange-600 to-amber-500 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative bg-[#050505] border border-gray-800 rounded-2xl p-8 overflow-hidden">
                        <!-- Abstract Server Visual -->
                        <div class="flex flex-col gap-4">
                            <!-- Main Server -->
                            <div class="w-full h-16 bg-[#111] rounded-xl border border-gray-700 flex items-center px-6 relative overflow-hidden">
                                <div class="w-3 h-3 rounded-full bg-green-500 shadow-[0_0_10px_#22c55e] mr-4 animate-pulse"></div>
                                <div class="w-2 h-2 rounded-full bg-gray-600 mr-2"></div>
                                <div class="w-2 h-2 rounded-full bg-gray-600 mr-4"></div>
                                <div class="h-2 bg-gray-800 w-1/3 rounded-full"></div>
                            </div>
                            <!-- Splitting animation lines -->
                            <div class="flex justify-center gap-12 py-2">
                                <div class="w-px h-8 bg-gradient-to-b from-orange-500/50 to-transparent"></div>
                                <div class="w-px h-8 bg-gradient-to-b from-orange-500/50 to-transparent"></div>
                                <div class="w-px h-8 bg-gradient-to-b from-orange-500/50 to-transparent"></div>
                            </div>
                            <!-- Virtual Servers -->
                            <div class="grid grid-cols-3 gap-4">
                                <div class="bg-gradient-to-b from-[#111] to-[#0a0a0a] border border-orange-500/30 p-4 rounded-xl flex flex-col items-center shadow-[0_0_15px_rgba(234,88,12,0.1)] group-hover:transform group-hover:-translate-y-2 transition-transform duration-500">
                                    <i class="fas fa-server text-orange-500 mb-2"></i>
                                    <span class="text-xs text-white font-bold mb-1">VPS 1</span>
                                    <div class="w-full h-1 bg-gray-800 rounded-full overflow-hidden mt-1"><div class="w-3/4 h-full bg-orange-500"></div></div>
                                </div>
                                <div class="bg-gradient-to-b from-[#111] to-[#0a0a0a] border border-orange-500/30 p-4 rounded-xl flex flex-col items-center shadow-[0_0_15px_rgba(234,88,12,0.1)] group-hover:transform group-hover:-translate-y-2 transition-transform duration-500 delay-75">
                                    <i class="fas fa-server text-orange-500 mb-2"></i>
                                    <span class="text-xs text-white font-bold mb-1">VPS 2</span>
                                    <div class="w-full h-1 bg-gray-800 rounded-full overflow-hidden mt-1"><div class="w-1/2 h-full bg-orange-500"></div></div>
                                </div>
                                <div class="bg-gradient-to-b from-[#111] to-[#0a0a0a] border border-orange-500/30 p-4 rounded-xl flex flex-col items-center shadow-[0_0_15px_rgba(234,88,12,0.1)] group-hover:transform group-hover:-translate-y-2 transition-transform duration-500 delay-150">
                                    <i class="fas fa-server text-orange-500 mb-2"></i>
                                    <span class="text-xs text-white font-bold mb-1">VPS 3</span>
                                    <div class="w-full h-1 bg-gray-800 rounded-full overflow-hidden mt-1"><div class="w-5/6 h-full bg-orange-500"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Text -->
                <div class="order-1 lg:order-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/20 text-orange-500 text-xs font-bold uppercase tracking-wider mb-6">
                        <i class="fas fa-bolt"></i> The VPS Advantage
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 font-montserrat text-white leading-tight">What Is VPS Hosting?</h2>
                    <p class="text-gray-400 text-lg mb-6 leading-relaxed">
                        VPS (Virtual Private Server) hosting uses KVM virtualization to divide a physical server into multiple completely independent virtual servers. 
                    </p>
                    <p class="text-gray-400 text-lg leading-relaxed mb-8">
                        Unlike shared hosting, each VPS has its own <strong class="text-white">dedicated CPU, RAM, and NVMe storage</strong>, plus full root access. Your server operates in a secure, isolated environment, ensuring that other users on the same physical hardware never impact your performance.
                    </p>
                    
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-orange-500/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-orange-500"><i class="fas fa-check text-xs"></i></div>
                            <span class="text-gray-300">100% Dedicated Resources</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-orange-500/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-orange-500"><i class="fas fa-check text-xs"></i></div>
                            <span class="text-gray-300">Complete Root/Administrator Access</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-orange-500/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-orange-500"><i class="fas fa-check text-xs"></i></div>
                            <span class="text-gray-300">Strict Security & Environment Isolation</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Businesses Choose (Bento Box Layout) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center font-montserrat text-white">Why Businesses Choose VPS Hosting</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Card 1: Tall (Col 1, Row 1-2) - Dedicated Resources -->
                <div class="lg:col-span-1 lg:row-span-2 /40 border rounded-3xl p-8 flex flex-col hover:border-orange-500/30 transition-colors group">
                    <div class="flex-grow flex flex-col items-center justify-center w-full mb-10 pt-8">
                        <div class="bg-[#111] border /50 w-full rounded-2xl p-5 shadow-2xl relative group-hover:-translate-y-2 transition-transform duration-500">
                            <div class="absolute -top-3 -right-3 bg-orange-600 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-lg flex items-center gap-1">
                                <div class="w-1.5 h-1.5 rounded-full animate-pulse"></div> Active
                            </div>
                            <div class="flex justify-between items-center mb-5">
                                <div class="flex space-x-1.5">
                                    <div class="w-2 h-2 rounded-full bg-red-500/50"></div>
                                    <div class="w-2 h-2 rounded-full bg-yellow-500/50"></div>
                                    <div class="w-2 h-2 rounded-full bg-green-500/50"></div>
                                </div>
                                <div class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Server Status</div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between text-xs text-gray-400 mb-1.5"><span>CPU Usage</span><span class="text-orange-500 font-bold">Guaranteed</span></div>
                                    <div class="h-2 w-full rounded-full overflow-hidden"><div class="h-full bg-orange-500 w-[85%] rounded-full"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs text-gray-400 mb-1.5"><span>RAM allocation</span><span class="text-orange-500 font-bold">100% Dedicated</span></div>
                                    <div class="h-2 w-full rounded-full overflow-hidden"><div class="h-full bg-orange-400 w-full rounded-full"></div></div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-xs text-gray-400 mb-1.5"><span>NVMe Storage</span><span class="text-orange-500 font-bold">Isolated</span></div>
                                    <div class="h-2 w-full rounded-full overflow-hidden"><div class="h-full bg-orange-600 w-[60%] rounded-full"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-auto">
                        <h3 class="text-xl font-bold mb-3 text-white">Dedicated Resources</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">Receive guaranteed CPU, RAM, and storage for reliable performance, even during periods of high traffic.</p>
                    </div>
                </div>
                
                <!-- Card 2: Wide (Col 2-3, Row 1) - Full Root Access -->
                <div class="lg:col-span-2 /40 border rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 hover:border-orange-500/30 transition-colors group overflow-hidden">
                    <div class="w-full md:w-1/2 flex justify-center items-center relative h-48 md:h-full">
                        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] /10 to-transparent"></div>
                        <div class="bg-[#050505] border /50 w-full max-w-[280px] rounded-xl shadow-2xl overflow-hidden text-left relative z-10 group-hover:scale-105 transition-transform duration-500">
                            <div class="/80 px-4 py-2.5 flex items-center gap-2 /50">
                                <i class="fas fa-terminal text-gray-400 text-xs"></i>
                                <span class="text-[10px] text-gray-400 font-medium">root@server:~</span>
                            </div>
                            <div class="p-4 text-xs font-mono text-green-400 leading-relaxed">
                                <div class="text-gray-500 mb-2">Login successful.</div>
                                <div class="flex gap-2"><span class="text-orange-500">root@server:~#</span> <span class="text-white">sudo apt update</span></div>
                                <div class="text-gray-400 mt-1">[✓] Packages updated</div>
                                <div class="flex gap-2 mt-2"><span class="text-orange-500">root@server:~#</span> <span class="text-white">systemctl restart</span></div>
                                <div class="flex items-center gap-1 mt-1"><div class="w-2 h-4 bg-orange-500 animate-pulse"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2 text-center md:text-left">
                        <h3 class="text-xl font-bold mb-3 text-white">Full Root Access</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">Install custom software, configure server settings, and manage your VPS with complete administrative control.</p>
                    </div>
                </div>

                <!-- Card 3: Square (Col 2, Row 2) - Secure Server Isolation -->
                <div class="lg:col-span-1 /40 border rounded-3xl p-8 flex flex-col hover:border-orange-500/30 transition-colors group">
                    <div class="flex-grow flex items-center justify-center w-full mb-8 relative h-32">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-24 h-24 border /30 rounded-2xl transform rotate-12 absolute bg-[#0a0a0a] group-hover:rotate-45 transition-transform duration-700"></div>
                            <div class="w-24 h-24 border border-orange-500/20 rounded-2xl transform -rotate-6 absolute bg-[#111] group-hover:-rotate-12 transition-transform duration-700"></div>
                            <div class="w-24 h-24 border rounded-2xl absolute bg-[#1a1a1a] flex items-center justify-center shadow-lg shadow-orange-500/5 group-hover:scale-110 transition-transform duration-500">
                                <i class="fas fa-shield-alt text-4xl text-orange-500 drop-shadow-[0_0_15px_rgba(249,115,22,0.5)]"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-auto">
                        <h3 class="text-xl font-bold mb-3 text-white">Secure Server Isolation</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">Every virtual machine runs independently through a hypervisor, helping improve security and workload isolation.</p>
                    </div>
                </div>

                <!-- Card 4: Square (Col 3, Row 2) - Flexible OS -->
                <div class="lg:col-span-1 /40 border rounded-3xl p-8 flex flex-col hover:border-orange-500/30 transition-colors group">
                    <div class="flex-grow flex items-center justify-center w-full mb-8 h-32 relative">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] /5 to-transparent"></div>
                        <div class="w-14 h-14 bg-[#111] border rounded-2xl flex items-center justify-center absolute transform -translate-x-6 -translate-y-4 shadow-xl z-20 group-hover:-translate-y-6 transition-transform duration-500">
                            <i class="fab fa-ubuntu text-2xl text-orange-500"></i>
                        </div>
                        <div class="w-12 h-12 bg-[#1a1a1a] border rounded-xl flex items-center justify-center absolute transform translate-x-8 translate-y-4 shadow-lg z-10 group-hover:translate-x-10 transition-transform duration-500">
                            <i class="fab fa-windows text-xl text-orange-400"></i>
                        </div>
                        <div class="w-10 h-10 bg-[#050505] border rounded-xl flex items-center justify-center absolute transform translate-x-12 -translate-y-6 opacity-60 shadow-md">
                            <i class="fab fa-centos text-lg text-white"></i>
                        </div>
                    </div>
                    <div class="text-center mt-auto">
                        <h3 class="text-xl font-bold mb-3 text-white">Flexible OS</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">Choose from popular Linux VPS distributions or Windows VPS to match your application requirements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Why Choose CloudCareHost (Accordion & Image layout) -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 font-montserrat text-white">Why Choose CloudCareHost VPS?</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">CloudCareHost VPS combines dedicated resources, modern hardware, and expert support to deliver a hosting environment built for ultimate performance and reliability.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Accordion Left -->
                <div class="space-y-4 pr-0 lg:pr-8">
                    <!-- Item 1 -->
                    <div class="border border-gray-800 rounded-xl overflow-hidden feat-accordion bg-[#0a0a0a] transition-all duration-300 hover:border-gray-700">
                        <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-white flex justify-between items-center focus:outline-none transition-colors border-l-4 border-orange-500 bg-[#111]">
                            <span class="flex items-center gap-3"><i class="fas fa-microchip text-orange-500"></i> Dedicated CPU & RAM</span>
                            <div class="w-6 h-6 rounded-full bg-gray-800 flex items-center justify-center"><i class="fas fa-chevron-up text-orange-500 text-xs transition-transform duration-300"></i></div>
                        </button>
                        <div class="feat-content px-6 pb-5 pt-3 text-gray-400 text-sm leading-relaxed border-l-4 border-orange-500">Your VPS is allocated dedicated processing power and memory, ensuring consistent performance without competing for resources with other users.</div>
                    </div>
                    
                    <!-- Item 2 -->
                    <div class="border border-gray-800 rounded-xl overflow-hidden feat-accordion bg-[#0a0a0a] transition-all duration-300 hover:border-gray-700">
                        <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-300 flex justify-between items-center focus:outline-none transition-colors hover:text-white border-l-4 border-transparent">
                            <span class="flex items-center gap-3"><i class="fas fa-bolt text-gray-500"></i> High-Speed NVMe SSD</span>
                            <div class="w-6 h-6 rounded-full bg-gray-800 flex items-center justify-center"><i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i></div>
                        </button>
                        <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-400 text-sm leading-relaxed border-l-4 border-transparent">Enterprise NVMe storage reduces data access times significantly, helping your websites, applications, and databases respond much faster.</div>
                    </div>
                    
                    <!-- Item 3 -->
                    <div class="border border-gray-800 rounded-xl overflow-hidden feat-accordion bg-[#0a0a0a] transition-all duration-300 hover:border-gray-700">
                        <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-300 flex justify-between items-center focus:outline-none transition-colors hover:text-white border-l-4 border-transparent">
                            <span class="flex items-center gap-3"><i class="fas fa-shield-alt text-gray-500"></i> Enterprise Security & DDoS</span>
                            <div class="w-6 h-6 rounded-full bg-gray-800 flex items-center justify-center"><i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i></div>
                        </button>
                        <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-400 text-sm leading-relaxed border-l-4 border-transparent">Built-in security measures and network-level DDoS mitigation protect your server from common online threats automatically.</div>
                    </div>
                    
                    <!-- Item 4 -->
                    <div class="border border-gray-800 rounded-xl overflow-hidden feat-accordion bg-[#0a0a0a] transition-all duration-300 hover:border-gray-700">
                        <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-300 flex justify-between items-center focus:outline-none transition-colors hover:text-white border-l-4 border-transparent">
                            <span class="flex items-center gap-3"><i class="fas fa-rocket text-gray-500"></i> Instant Deployment</span>
                            <div class="w-6 h-6 rounded-full bg-gray-800 flex items-center justify-center"><i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i></div>
                        </button>
                        <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-400 text-sm leading-relaxed border-l-4 border-transparent">Launch your server in minutes and easily scale up your computing resources whenever your business requirements grow.</div>
                    </div>
                    
                    <!-- Item 5 -->
                    <div class="border border-gray-800 rounded-xl overflow-hidden feat-accordion bg-[#0a0a0a] transition-all duration-300 hover:border-gray-700">
                        <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-300 flex justify-between items-center focus:outline-none transition-colors hover:text-white border-l-4 border-transparent">
                            <span class="flex items-center gap-3"><i class="fas fa-terminal text-gray-500"></i> Full Root Access</span>
                            <div class="w-6 h-6 rounded-full bg-gray-800 flex items-center justify-center"><i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i></div>
                        </button>
                        <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-400 text-sm leading-relaxed border-l-4 border-transparent">Manage your VPS on your terms. Install preferred software, configure services, and completely customize the server environment.</div>
                    </div>
                </div>
                
                <!-- Right UI Mockup -->
                <div class="relative w-full h-[500px] flex items-center justify-center">
                    <div class="absolute inset-0 bg-orange-500/10 blur-[100px] rounded-full pointer-events-none"></div>
                    
                    <!-- Floating Dashboard UI -->
                    <div class="relative w-full max-w-md bg-[#0a0a0a] border border-gray-800 rounded-2xl shadow-2xl overflow-hidden group">
                        <!-- Top Bar -->
                        <div class="bg-[#111] px-4 py-3 border-b border-gray-800 flex items-center justify-between">
                            <div class="flex gap-2">
                                <div class="w-3 h-3 rounded-full bg-gray-700"></div>
                                <div class="w-3 h-3 rounded-full bg-gray-700"></div>
                                <div class="w-3 h-3 rounded-full bg-gray-700"></div>
                            </div>
                            <div class="text-xs text-gray-500 font-mono">CloudCareHost Panel</div>
                        </div>
                        <!-- Content -->
                        <div class="p-6">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-16 h-16 rounded-2xl bg-orange-500/10 border border-orange-500/30 flex items-center justify-center text-orange-500 text-2xl shadow-[0_0_15px_rgba(234,88,12,0.2)] group-hover:scale-110 transition-transform duration-500">
                                    <i class="fas fa-server"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-bold text-lg">srv-production-01</h4>
                                    <div class="flex items-center gap-2 text-xs mt-1">
                                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                        <span class="text-green-500">Running</span>
                                        <span class="text-gray-600">|</span>
                                        <span class="text-gray-400">192.168.1.100</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Stats Grid -->
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-[#111] border border-gray-800 rounded-xl p-4">
                                    <div class="text-xs text-gray-500 mb-2 uppercase tracking-wider">CPU Usage</div>
                                    <div class="flex items-end gap-2 mb-2">
                                        <span class="text-2xl font-bold text-white">12</span><span class="text-gray-400 text-sm mb-1">%</span>
                                    </div>
                                    <div class="w-full h-1 bg-gray-800 rounded-full"><div class="w-[12%] h-full bg-orange-500 rounded-full"></div></div>
                                </div>
                                <div class="bg-[#111] border border-gray-800 rounded-xl p-4">
                                    <div class="text-xs text-gray-500 mb-2 uppercase tracking-wider">RAM Usage</div>
                                    <div class="flex items-end gap-2 mb-2">
                                        <span class="text-2xl font-bold text-white">3.4</span><span class="text-gray-400 text-sm mb-1">GB</span>
                                    </div>
                                    <div class="w-full h-1 bg-gray-800 rounded-full"><div class="w-[45%] h-full bg-orange-500 rounded-full"></div></div>
                                </div>
                            </div>
                            
                            <div class="bg-[#111] border border-gray-800 rounded-xl p-4">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-xs text-gray-500 uppercase tracking-wider">NVMe I/O</span>
                                    <span class="text-xs text-orange-500 font-bold">Ultra Fast</span>
                                </div>
                                <div class="h-10 flex items-end gap-1 opacity-80">
                                    <div class="flex-1 bg-orange-500/20 rounded-t h-[40%]"></div>
                                    <div class="flex-1 bg-orange-500/40 rounded-t h-[60%]"></div>
                                    <div class="flex-1 bg-orange-500/30 rounded-t h-[30%]"></div>
                                    <div class="flex-1 bg-orange-500/60 rounded-t h-[80%]"></div>
                                    <div class="flex-1 bg-orange-500/40 rounded-t h-[50%]"></div>
                                    <div class="flex-1 bg-orange-500 rounded-t h-[100%] shadow-[0_0_10px_orange]"></div>
                                    <div class="flex-1 bg-orange-500/50 rounded-t h-[70%]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <script>
                    document.querySelectorAll('.feat-toggle').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const isActive = btn.classList.contains('bg-[#111]');
                            
                            // Reset all
                            document.querySelectorAll('.feat-accordion').forEach(acc => {
                                const t = acc.querySelector('.feat-toggle');
                                const iconContainer = t.querySelector('div');
                                const icon = iconContainer.querySelector('i');
                                const textIcon = t.querySelector('span i');
                                const span = t.querySelector('span');
                                
                                t.classList.remove('bg-[#111]', 'border-orange-500');
                                t.classList.add('border-transparent', 'text-gray-300', 'hover:text-white');
                                
                                icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
                                icon.classList.replace('text-orange-500', 'text-gray-400');
                                
                                textIcon.classList.remove('text-orange-500');
                                textIcon.classList.add('text-gray-500');
                                
                                t.nextElementSibling.classList.add('hidden');
                                t.nextElementSibling.classList.remove('border-orange-500');
                                t.nextElementSibling.classList.add('border-transparent');
                            });
                            
                            if (!isActive) {
                                // Activate clicked
                                const iconContainer = btn.querySelector('div');
                                const icon = iconContainer.querySelector('i');
                                const textIcon = btn.querySelector('span i');
                                
                                btn.classList.add('bg-[#111]', 'border-orange-500');
                                btn.classList.remove('border-transparent', 'text-gray-300', 'hover:text-white');
                                
                                icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
                                icon.classList.replace('text-gray-400', 'text-orange-500');
                                
                                textIcon.classList.remove('text-gray-500');
                                textIcon.classList.add('text-orange-500');
                                
                                btn.nextElementSibling.classList.remove('hidden', 'border-transparent');
                                btn.nextElementSibling.classList.add('border-orange-500');
                            }
                        });
                    });
                </script>
            </div>
        </div>
    </section>

    <!-- 7. How Does VPS Work (Modern Vertical Timeline) -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 text-center font-montserrat text-white">How Does VPS Hosting Work?</h2>
            <p class="text-gray-400 text-lg text-center mb-16 max-w-2xl mx-auto">VPS hosting uses KVM virtualization to seamlessly split a physical server into completely isolated, high-performance virtual machines.</p>
            
            <div class="relative space-y-8 before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-800 before:to-transparent">
                
                <!-- Step 1 -->
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-gray-900 group-hover:bg-orange-500 text-gray-500 group-hover:text-white shadow-[0_0_0_4px_#000] z-10 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors duration-300">
                        <span class="text-sm font-bold">1</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] bg-[#050505] border border-gray-800 p-6 rounded-2xl group-hover:border-orange-500/50 transition-colors shadow-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-server text-orange-500"></i>
                            <h4 class="font-bold text-xl text-white">Physical Server</h4>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">Enterprise-grade hardware provides the immense computing power and storage needed to host multiple virtual servers efficiently.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-gray-900 group-hover:bg-orange-500 text-gray-500 group-hover:text-white shadow-[0_0_0_4px_#000] z-10 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors duration-300">
                        <span class="text-sm font-bold">2</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] bg-[#050505] border border-gray-800 p-6 rounded-2xl group-hover:border-orange-500/50 transition-colors shadow-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-layer-group text-orange-500"></i>
                            <h4 class="font-bold text-xl text-white">Hypervisor</h4>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">The KVM hypervisor software safely creates and manages securely isolated virtual machines directly on the bare-metal hardware.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-gray-900 group-hover:bg-orange-500 text-gray-500 group-hover:text-white shadow-[0_0_0_4px_#000] z-10 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors duration-300">
                        <span class="text-sm font-bold">3</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] bg-[#050505] border border-gray-800 p-6 rounded-2xl group-hover:border-orange-500/50 transition-colors shadow-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-desktop text-orange-500"></i>
                            <h4 class="font-bold text-xl text-white">Virtual Machine</h4>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">Each VPS runs 100% independently with its own operating system, network stack, and fully customizable server environment.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-gray-900 group-hover:bg-orange-500 text-gray-500 group-hover:text-white shadow-[0_0_0_4px_#000] z-10 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors duration-300">
                        <span class="text-sm font-bold">4</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] bg-[#050505] border border-gray-800 p-6 rounded-2xl group-hover:border-orange-500/50 transition-colors shadow-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-microchip text-orange-500"></i>
                            <h4 class="font-bold text-xl text-white">Dedicated Resources</h4>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">Dedicated CPU, RAM, and NVMe storage are strictly allocated to your VPS, ensuring lightning-fast and predictable performance.</p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-gray-900 group-hover:bg-orange-500 text-gray-500 group-hover:text-white shadow-[0_0_0_4px_#000] z-10 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors duration-300">
                        <span class="text-sm font-bold">5</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] bg-[#050505] border border-gray-800 p-6 rounded-2xl group-hover:border-orange-500/50 transition-colors shadow-lg">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-terminal text-orange-500"></i>
                            <h4 class="font-bold text-xl text-white">Full User Access</h4>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">With root access, you hold the keys. Install custom software, configure the kernel, and manage your hosting without any restrictions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Signs It's Time to Upgrade (Grid with distinct borders) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-4 text-center font-montserrat text-white">Signs It's Time to Upgrade to VPS Hosting</h2>
            <p class="text-center text-gray-400 max-w-3xl mx-auto mb-12">As your website or application grows, shared hosting may no longer provide the performance, flexibility, or control you need. Upgrading to a VPS gives you dedicated resources and greater stability.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="border /30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-tachometer-alt"></i></div>
                    <h4 class="font-bold text-white mb-2">Your Website Loads Slowly</h4>
                    <p class="text-gray-500 text-sm">Growing traffic or resource-intensive applications can affect performance on shared hosting.</p>
                </div>
                <div class="border /30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-chart-line"></i></div>
                    <h4 class="font-bold text-white mb-2">Your Traffic Is Increasing</h4>
                    <p class="text-gray-500 text-sm">A VPS provides dedicated CPU and RAM to handle more visitors without compromising speed.</p>
                </div>
                <div class="border /30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-key"></i></div>
                    <h4 class="font-bold text-white mb-2">You Need Full Root Access</h4>
                    <p class="text-gray-500 text-sm">Install custom software, configure server settings, and manage your environment with complete administrative control.</p>
                </div>
                <div class="border /30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-cogs"></i></div>
                    <h4 class="font-bold text-white mb-2">Special Requirements</h4>
                    <p class="text-gray-500 text-sm">Run custom frameworks, development tools, or software that shared hosting doesn't support.</p>
                </div>
                <div class="border /30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-shopping-cart"></i></div>
                    <h4 class="font-bold text-white mb-2">You Manage an Online Store</h4>
                    <p class="text-gray-500 text-sm">eCommerce websites require reliable performance, security, and consistent uptime to deliver a smooth shopping experience.</p>
                </div>
                <div class="border /30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-shield-alt"></i></div>
                    <h4 class="font-bold text-white mb-2">Security Is a Higher Priority</h4>
                    <p class="text-gray-500 text-sm">An isolated VPS environment helps reduce risks while giving you greater control over security configurations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Who Should Use VPS (Marquee / Pill Tags layout) -->
    <section class="bg-black bg-[#101010] py-12 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="md:w-1/3">
                    <h2 class="text-2xl font-bold font-montserrat text-white">Who Should Use VPS Hosting?</h2>
                    <p class="text-gray-500 text-sm mt-2">A practical choice for individuals and businesses that need greater flexibility, stronger performance, and more control.</p>
                </div>
                <div class="md:w-2/3 flex flex-wrap gap-3">
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">Business Websites</span><span class="text-xs text-gray-400">Consistent performance</span></div>
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">Agencies & Developers</span><span class="text-xs text-gray-400">Custom environments</span></div>
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">High-Traffic Websites</span><span class="text-xs text-gray-400">Handle more visitors</span></div>
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">eCommerce Stores</span><span class="text-xs text-gray-400">Speed and stability</span></div>
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">SaaS Applications</span><span class="text-xs text-gray-400">Scale on demand</span></div>
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">Game Servers</span><span class="text-xs text-gray-400">Low latency uptime</span></div>
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">Enterprise Apps</span><span class="text-xs text-gray-400">Strong isolation</span></div>
                    <div class="/80 px-4 py-2 rounded-lg border /50"><span class="font-bold text-orange-400 text-sm block">AI & LLM Workloads</span><span class="text-xs text-gray-400">Flexible resources</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. Benefits of VPS Hosting (Image + List) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Benefits of VPS Hosting</h2>
                <p class="text-gray-400 mb-8">A VPS gives you more than additional server resources. It gives you the freedom to run your workloads in an environment built around performance, flexibility, and control.</p>
                <ul class="feature-list text-gray-300 space-y-4">
                    <li><strong class="text-white">Better Performance:</strong> Operate more smoothly without competing with other users.</li>
                    <li><strong class="text-white">Dedicated Resources:</strong> Allocated CPU, memory, and storage remain reserved for you.</li>
                    <li><strong class="text-white">Improved Security:</strong> Isolated environment reduces the risk from neighbouring servers.</li>
                    <li><strong class="text-white">Easy Scalability:</strong> Increase resources whenever your requirements change seamlessly.</li>
                    <li><strong class="text-white">Full Root Access:</strong> Install applications and customize settings as needed.</li>
                    <li><strong class="text-white">Custom Configurations:</strong> Create an environment that suits your specific applications.</li>
                    <li><strong class="text-white">High Availability:</strong> Reliable infrastructure keeps your websites accessible.</li>
                    <li><strong class="text-white">Faster Loading:</strong> NVMe storage contributes to quicker response times.</li>
                </ul>
            </div>
            <!-- Image 2 needed per instructions -->
            <div class="relative flex justify-center">
                <div class="absolute inset-0 bg-orange-600/10 blur-[100px] rounded-full"></div>
                <img src="<?php echo e(asset('images/vps_server_rack.png')); ?>" onerror="this.src='https://illustrations.popsy.co/amber/work-from-home.svg'" alt="VPS Server Benefits" class="relative z-10 w-full max-w-md opacity-90 mix-blend-screen filter drop-shadow-xl faded-img hover-lift">
            </div>
        </div>
    </section>

    <!-- 11. How to Choose & VPS vs Shared (Card blocks & Table) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="mb-20">
                <h2 class="text-3xl font-bold mb-4 text-center font-montserrat text-white">How to Choose the Right VPS Plan</h2>
                <p class="text-center text-gray-400 max-w-3xl mx-auto mb-10">The best option depends on the applications you run, the amount of traffic you receive, and how much flexibility you expect to need in the future.</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">CPU Requirements</h4>
                        <p class="text-gray-500 text-sm">High traffic volumes and resource-intensive applications require additional CPU cores.</p>
                    </div>
                    <div class="/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">RAM Allocation</h4>
                        <p class="text-gray-500 text-sm">Larger applications, multiple websites, and database-driven platforms benefit from additional RAM.</p>
                    </div>
                    <div class="/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Storage Capacity</h4>
                        <p class="text-gray-500 text-sm">Consider website size and databases. NVMe storage is preferred for faster read/write speeds.</p>
                    </div>
                    <div class="/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Bandwidth</h4>
                        <p class="text-gray-500 text-sm">Select a plan that aligns with expected traffic levels to maintain a smooth user experience.</p>
                    </div>
                    <div class="/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Managed or Unmanaged</h4>
                        <p class="text-gray-500 text-sm">Managed for maintenance help; Unmanaged for full control and experienced admins.</p>
                    </div>
                    <div class="/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Linux or Windows</h4>
                        <p class="text-gray-500 text-sm">Linux for web servers and open-source; Windows for Microsoft technology stacks.</p>
                    </div>
                </div>
            </div>

            <!-- VS Table -->
            <div class="/30 border rounded-2xl overflow-hidden p-1">
                <div class="bg-[#050505] p-8 md:p-10 rounded-xl">
                    <h2 class="text-2xl font-bold mb-4 font-montserrat text-center text-white">VPS Hosting vs Shared Hosting</h2>
                    <p class="text-center text-gray-500 max-w-2xl mx-auto mb-10 text-sm">Shared hosting works well for smaller websites, while VPS hosting is better suited for growing businesses.</p>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[600px]">
                            <thead>
                                <tr>
                                    <th class="py-3 px-4 font-bold text-sm text-gray-400 w-1/4 border-b border-gray-800">Feature</th>
                                    <th class="py-3 px-4 font-bold text-sm text-gray-400 w-3/8 border-b border-gray-800">Shared Hosting</th>
                                    <th class="py-3 px-4 font-bold text-sm text-orange-400 w-3/8 border-b border-orange-500/30 bg-orange-900/10">VPS Hosting</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                <tr>
                                    <td class="py-4 px-4 font-medium text-white text-sm">Resource Allocation</td>
                                    <td class="py-4 px-4 text-gray-500 text-sm">Shared among multiple users on the same server.</td>
                                    <td class="py-4 px-4 text-gray-300 text-sm bg-orange-900/5">Allocated specifically to your VPS.</td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 font-medium text-white text-sm">Performance</td>
                                    <td class="py-4 px-4 text-gray-500 text-sm">Can vary depending on activity of neighbouring accounts.</td>
                                    <td class="py-4 px-4 text-gray-300 text-sm bg-orange-900/5">Consistent performance, reserved workloads.</td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 font-medium text-white text-sm">Root Access</td>
                                    <td class="py-4 px-4 text-gray-500 text-sm">Administrative access is not available.</td>
                                    <td class="py-4 px-4 text-gray-300 text-sm bg-orange-900/5">Full root access for complete control.</td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 font-medium text-white text-sm">Security</td>
                                    <td class="py-4 px-4 text-gray-500 text-sm">Multiple websites share the same environment.</td>
                                    <td class="py-4 px-4 text-gray-300 text-sm bg-orange-900/5">Isolated virtual environment.</td>
                                </tr>
                                <tr>
                                    <td class="py-4 px-4 font-medium text-white text-sm">Customization</td>
                                    <td class="py-4 px-4 text-gray-500 text-sm">Server settings and software installations are limited.</td>
                                    <td class="py-4 px-4 text-gray-300 text-sm bg-orange-900/5">Install applications and modify configurations freely.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. Infrastructure & Security (Block colors) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="border p-8 md:p-12 rounded-3xl hover: transition-colors">
                <h2 class="text-2xl font-bold mb-4 font-montserrat text-white">High-Performance Infrastructure</h2>
                <p class="text-gray-500 mb-8 text-sm leading-relaxed">Modern hardware, dependable networking, and enterprise-grade technologies designed for stability, speed, and long-term growth.</p>
                <div class="space-y-5">
                    <div class="flex gap-4"><div class="text-orange-500"><i class="fas fa-server"></i></div><div><h4 class="text-white text-sm font-bold">NVMe SSD Storage</h4><p class="text-gray-500 text-xs">Improves data access speeds and reduces latency.</p></div></div>
                    <div class="flex gap-4"><div class="text-orange-500"><i class="fas fa-microchip"></i></div><div><h4 class="text-white text-sm font-bold">AMD EPYC & Intel Xeon</h4><p class="text-gray-500 text-xs">Computing power for complex applications and traffic.</p></div></div>
                    <div class="flex gap-4"><div class="text-orange-500"><i class="fas fa-layer-group"></i></div><div><h4 class="text-white text-sm font-bold">KVM Virtualization</h4><p class="text-gray-500 text-xs">Fully isolated virtual environments for independent VPS functions.</p></div></div>
                    <div class="flex gap-4"><div class="text-orange-500"><i class="fas fa-network-wired"></i></div><div><h4 class="text-white text-sm font-bold">Redundant Network & RAID</h4><p class="text-gray-500 text-xs">Multiple connections and RAID protect data redundancy.</p></div></div>
                </div>
            </div>
            
            <div class="bg-orange-950/20 border border-orange-900/30 p-8 md:p-12 rounded-3xl hover:border-orange-500/50 transition-colors relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 opacity-10 text-[15rem] text-orange-500 pointer-events-none"><i class="fas fa-shield-alt"></i></div>
                <h2 class="text-2xl font-bold mb-4 font-montserrat text-white relative z-10">Advanced Security Features</h2>
                <p class="text-orange-200/50 mb-8 text-sm leading-relaxed relative z-10">Every layer works together to protect your applications and data from potential threats while maintaining reliable performance.</p>
                <div class="space-y-5 relative z-10">
                    <div class="flex gap-4"><div class="text-orange-400"><i class="fas fa-shield-virus"></i></div><div><h4 class="text-white text-sm font-bold">DDoS & Firewall Protection</h4><p class="text-orange-200/50 text-xs">Filters suspicious activity and controls incoming/outgoing traffic.</p></div></div>
                    <div class="flex gap-4"><div class="text-orange-400"><i class="fas fa-bug"></i></div><div><h4 class="text-white text-sm font-bold">Malware Protection</h4><p class="text-orange-200/50 text-xs">Regular security scans help detect harmful files and vulnerabilities.</p></div></div>
                    <div class="flex gap-4"><div class="text-orange-400"><i class="fas fa-history"></i></div><div><h4 class="text-white text-sm font-bold">Automated Backups</h4><p class="text-orange-200/50 text-xs">Ensure files can be restored and create quick rollback points.</p></div></div>
                    <div class="flex gap-4"><div class="text-orange-400"><i class="fas fa-lock"></i></div><div><h4 class="text-white text-sm font-bold">SSL & Access Management</h4><p class="text-orange-200/50 text-xs">Encrypt connections and utilize granular controls and monitoring.</p></div></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. OS & Control Panel (Cards Layout like Screenshot 2) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 space-y-12">
            
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold font-montserrat text-white mb-4">Supported Operating Systems & Control Panels</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Choose from a wide variety of industry-leading operating systems and control panels. Install your preferred environment in minutes.</p>
            </div>

            <!-- OS Card -->
            <div class="bg-[#111] border /60 rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-2 shadow-2xl">
                <!-- Left Content -->
                <div class="p-10 lg:p-14 flex flex-col justify-center">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-orange-500/10 rounded-lg flex items-center justify-center border border-orange-500/20">
                            <i class="fas fa-laptop-code text-orange-500 text-lg"></i>
                        </div>
                        <h3 class="text-3xl font-bold font-montserrat text-white">Operating Systems</h3>
                    </div>
                    <ul class="grid grid-cols-2 gap-y-5 gap-x-4 text-sm text-gray-400 font-medium">
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">Ubuntu</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">Debian</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">AlmaLinux</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">Rocky Linux</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">CentOS</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">Fedora</span></li>
                        <li class="flex gap-3 items-center col-span-2"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="text-orange-400 font-bold">Windows Server</span></li>
                    </ul>
                </div>
                <!-- Right Graphic -->
                <div class="p-10 flex items-center justify-center relative">
                    <div class="absolute inset-0 /5 to-transparent"></div>
                    <div class="flex gap-4 relative z-10 items-center justify-center w-full transform scale-90 lg:scale-100">
                        <!-- Ubuntu -->
                        <div class="w-28 bg-[#1A1A1A] border /60 rounded-2xl p-5 flex flex-col items-center shadow-lg relative transform translate-x-4 hover:-translate-y-2 transition-transform duration-300">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/ubuntu/ubuntu-original.svg" class="w-12 h-12 mb-4" alt="Ubuntu">
                            <span class="text-xs font-bold text-white mb-1">Ubuntu Server</span>
                            <span class="text-[9px] text-gray-500">Version: 22.04</span>
                        </div>
                        <!-- Debian (Center) -->
                        <div class="w-32 bg-[#1A1A1A] border rounded-2xl p-6 flex flex-col items-center shadow-[0_0_40px_rgba(249,115,22,0.15)] relative z-20 hover:-translate-y-2 transition-transform duration-300">
                            <!-- Install OS Badge -->
                            <div class="absolute -right-4 top-4 bg-orange-600 text-white text-[10px] font-bold py-1.5 px-3 rounded-lg shadow-lg flex items-center gap-1.5 whitespace-nowrap z-30">
                                <i class="fas fa-mouse-pointer text-[10px]"></i> Install OS
                            </div>
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/debian/debian-original.svg" class="w-16 h-16 mb-4 drop-shadow-md" alt="Debian">
                            <span class="text-xs font-bold text-white mb-1">Debian</span>
                            <span class="text-[10px] text-gray-500">Version: 11.0</span>
                        </div>
                        <!-- Windows -->
                        <div class="w-28 bg-[#1A1A1A] border /60 rounded-2xl p-5 flex flex-col items-center shadow-lg relative transform -translate-x-4 hover:-translate-y-2 transition-transform duration-300">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/windows8/windows8-original.svg" class="w-12 h-12 mb-4" alt="Windows">
                            <span class="text-xs font-bold text-white mb-1">Windows</span>
                            <span class="text-[9px] text-gray-500">Version: 2022</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Control Panel Card -->
            <div class="bg-[#111] border /60 rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-2 shadow-2xl mt-12">
                <!-- Left Graphic -->
                <div class="p-10 flex items-center justify-center relative overflow-hidden min-h-[350px]">
                    <div class="absolute inset-0 /5 to-transparent"></div>
                    
                    <!-- Base Dashboard Window -->
                    <div class="w-[320px] h-[220px] bg-[#161616] rounded-xl border /50 shadow-2xl flex flex-col relative z-10 transform -translate-x-8 -translate-y-4">
                        <!-- Top Bar -->
                        <div class="h-10 border-b border-gray-800 flex items-center px-4 gap-2">
                            <div class="w-2.5 h-2.5 rounded-full"></div>
                            <div class="w-2.5 h-2.5 rounded-full"></div>
                            <div class="w-2.5 h-2.5 rounded-full"></div>
                        </div>
                        <div class="flex flex-1">
                            <!-- Sidebar -->
                            <div class="w-20 border-r border-gray-800 p-3 space-y-3">
                                <div class="h-2 w-full /80 rounded"></div>
                                <div class="h-2 w-full rounded"></div>
                                <div class="h-2 w-full rounded"></div>
                                <div class="h-2 w-full rounded"></div>
                            </div>
                            <!-- Main Content -->
                            <div class="flex-1 p-5">
                                <div class="text-[10px] font-bold text-gray-500 mb-5">Dashboard</div>
                                <div class="space-y-4">
                                    <div class="h-10 bg-[#1A1A1A] rounded-lg w-full flex items-center px-4 gap-3 border /50">
                                        <div class="w-2 h-2 rounded-full bg-orange-500 shadow-[0_0_5px_#f97316]"></div><div class="h-1.5 w-24 rounded"></div>
                                    </div>
                                    <div class="h-10 bg-[#1A1A1A] rounded-lg w-full flex items-center px-4 gap-3 border /50">
                                        <div class="w-2 h-2 rounded-full"></div><div class="h-1.5 w-20 rounded"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Overlay Grid of Panels -->
                    <div class="absolute z-20 bg-[#1A1A1A] border /60 rounded-2xl p-5 shadow-2xl right-8 bottom-8 transform hover:scale-105 transition-transform duration-500">
                        <div class="grid grid-cols-3 gap-3">
                            <div class="w-12 h-12 bg-[#222] border /50 rounded-xl flex items-center justify-center p-2 hover:border-orange-500/50 transition-colors"><img src="https://upload.wikimedia.org/wikipedia/commons/9/91/CPanel_logo.svg" class="opacity-80 hover:opacity-100"></div>
                            <div class="w-12 h-12 bg-[#222] border /50 rounded-xl flex items-center justify-center p-2 hover:border-orange-500/50 transition-colors"><img src="https://cyberpanel.net/wp-content/uploads/2021/04/cyberpanel-logo-white.png" class="opacity-80 hover:opacity-100"></div>
                            <div class="w-12 h-12 bg-[#222] border /50 rounded-xl flex items-center justify-center p-2 hover:border-orange-500/50 transition-colors"><img src="https://upload.wikimedia.org/wikipedia/commons/c/cb/Plesk_logo.svg" class="opacity-80 hover:opacity-100"></div>
                            <div class="w-12 h-12 bg-[#222] border /50 rounded-xl flex items-center justify-center p-2 hover:border-orange-500/50 transition-colors"><img src="https://www.directadmin.com/images/da_logo.png" class="opacity-80 hover:opacity-100"></div>
                            <div class="w-12 h-12 bg-[#222] border /50 rounded-xl flex items-center justify-center p-2 hover:border-orange-500/50 transition-colors"><img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Webmin_logo.png" class="opacity-80 hover:opacity-100"></div>
                            <div class="w-12 h-12 bg-[#222] border /50 rounded-xl flex items-center justify-center p-2 hover:border-orange-500/50 transition-colors"><i class="fas fa-plus text-gray-500 text-sm"></i></div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Content -->
                <div class="p-10 lg:p-14 flex flex-col justify-center">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 bg-orange-500/10 rounded-lg flex items-center justify-center border border-orange-500/20">
                            <i class="fas fa-sliders-h text-orange-500 text-lg"></i>
                        </div>
                        <h3 class="text-3xl font-bold font-montserrat text-white">Control Panels</h3>
                    </div>
                    <ul class="grid grid-cols-2 gap-y-5 gap-x-4 text-sm text-gray-400 font-medium">
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">cPanel</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">Plesk</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">DirectAdmin</span></li>
                        <li class="flex gap-3 items-center"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">Webmin</span></li>
                        <li class="flex gap-3 items-center col-span-2"><div class="w-1.5 h-1.5 rounded-full bg-orange-500 shrink-0 shadow-[0_0_8px_#f97316]"></div><span class="hover:text-white transition-colors cursor-default">CyberPanel</span></li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- 14. Free Website Migration & Custom Config (Banner Layouts like Screenshot 3) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 space-y-16">
            
            <!-- Migration Banner -->
            <div class="bg-[#050505] border rounded-[2rem] p-8 md:p-16 flex flex-col md:flex-row items-center gap-10 shadow-2xl relative overflow-hidden">
                <div class="md:w-1/2 relative z-10">
                    <h3 class="text-4xl font-bold mb-4 text-white font-montserrat">Free Website Migration</h3>
                    <p class="text-gray-300 text-sm mb-8 leading-relaxed max-w-md">Our migration specialists handle the transfer process carefully to minimize downtime and reduce unnecessary interruptions for websites, databases, or an entire server environment.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-2 text-sm text-green-400 font-medium mb-8">
                        <div><i class="far fa-check-circle mr-2"></i> Website & Database migration</div>
                        <div><i class="far fa-check-circle mr-2"></i> Email transfer support</div>
                        <div><i class="far fa-check-circle mr-2"></i> DNS & Server configuration review</div>
                        <div><i class="far fa-check-circle mr-2"></i> Post-migration testing</div>
                    </div>
                    <a href="#plansData" class="inline-block border-2 border-white hover:bg-white hover:text-black text-white font-bold py-2.5 px-8 rounded-lg transition-colors text-sm">
                        Get Started
                    </a>
                </div>
                <!-- Right Image / Graphics -->
                <div class="md:w-1/2 flex justify-end relative z-10">
                    <div class="relative w-full max-w-[400px]">
                        <!-- Background abstract block -->
                        <div class="absolute inset-0 /50 rounded-xl transform translate-x-4 translate-y-4 -z-10"></div>
                        <!-- Woman Image (Using high quality unspash placeholder or falling back) -->
                        <div class="w-full h-[250px] bg-[#1A1A1A] rounded-xl border-4 flex items-center justify-center overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=400&q=80" onerror="this.outerHTML='<i class=\'fas fa-user-headset text-6xl text-gray-600\'></i>'" class="w-full h-full object-cover" alt="Migration Expert">
                        </div>
                        <!-- Floating Badge -->
                        <div class="absolute -left-10 top-1/2 transform -translate-y-1/2 bg-[#1A1A1A] border border-[#333] p-4 rounded-xl shadow-2xl flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                            <div class="w-12 h-12 bg-green-500/10 border-2 border-green-500 rounded-full flex items-center justify-center text-green-500 text-xl"><i class="fas fa-check"></i></div>
                            <div>
                                <div class="text-white text-sm font-bold">Migration</div>
                                <div class="text-gray-400 text-xs">Completed</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Custom Configuration Separate Box -->
            <div class="bg-[#050505] border rounded-[2rem] p-8 md:p-16 text-center max-w-5xl mx-auto shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 /5 to-transparent"></div>
                <div class="relative z-10">
                    <i class="fas fa-tools text-4xl text-orange-500 mb-6 bg-orange-500/10 w-20 h-20 rounded-full inline-flex items-center justify-center"></i>
                    <h3 class="text-3xl font-bold mb-4 text-white font-montserrat">Need a Custom Configuration?</h3>
                    <p class="text-gray-400 text-base mb-10 leading-relaxed max-w-2xl mx-auto">Some projects require more flexibility than standard hosting plans can provide. Our specialists can build a custom environment tailored to your exact requirements.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-300 text-left">
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fas fa-microchip text-orange-500 mb-2 block text-xl"></i> Tailored CPU, RAM, & NVMe storage</div>
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fas fa-shield-alt text-orange-500 mb-2 block text-xl"></i> Backup & security configurations</div>
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fab fa-linux text-orange-500 mb-2 block text-xl"></i> Flexible operating system options</div>
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fas fa-map-marker-alt text-orange-500 mb-2 block text-xl"></i> Data center location options</div>
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fas fa-sliders-h text-orange-500 mb-2 block text-xl"></i> Preferred control panel selection</div>
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fas fa-tachometer-alt text-orange-500 mb-2 block text-xl"></i> Workload-specific optimization</div>
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fas fa-network-wired text-orange-500 mb-2 block text-xl"></i> Dedicated IP addresses</div>
                        <div class="border p-4 rounded-xl hover:border-orange-500/30 transition-colors"><i class="fas fa-arrow-up text-orange-500 mb-2 block text-xl"></i> Resource upgrades whenever required</div>
                    </div>
                    <div class="mt-8">
                        <a href="mailto:support@cloudcarehost.com" class="text-orange-500 font-bold hover:text-orange-400 transition-colors bg-orange-500/10 px-6 py-3 rounded-full border border-orange-500/20">Contact us for custom setup <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    <!-- 15. Global Data Centers & Contact -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="/40 /80 border border-orange-500/20 rounded-3xl p-8 md:p-12 mb-12 flex flex-col md:flex-row items-center gap-8 shadow-2xl">
                <div class="md:w-2/3">
                    <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Global Data Centers for Better Performance</h2>
                    <p class="text-orange-100/70 text-sm mb-6 leading-relaxed max-w-2xl">Deploy your websites and applications closer to your audience with strategically located data centres in New York (USA), London (UK), Singapore, and Mumbai (India). Built to deliver reliable connectivity and low latency.</p>
                    <div class="flex flex-wrap gap-4">
                        <span class="bg-black/40 text-orange-400 px-3 py-1 rounded text-xs font-bold border border-orange-500/30">Built-In DDoS Protection</span>
                        <span class="bg-black/40 text-orange-400 px-3 py-1 rounded text-xs font-bold border border-orange-500/30">Low-Latency Network</span>
                        <span class="bg-black/40 text-orange-400 px-3 py-1 rounded text-xs font-bold border border-orange-500/30">Enterprise Infrastructure</span>
                    </div>
                </div>
                <div class="md:w-1/3 flex justify-center opacity-80">
                    <i class="fas fa-globe-americas text-[10rem] text-orange-500/20 hover:text-orange-500/40 transition-colors"></i>
                </div>
            </div>

            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Contact Our Team</h2>
                <p class="text-gray-400 text-sm mb-8">Every project has unique requirements, and our team is here to help you choose the right solution. Whether you need hosting advice, migration assistance, or a custom setup, we'll guide you every step of the way.</p>
                <div class="flex flex-wrap justify-center gap-6 mb-8">
                    <a href="mailto:support@cloudcarehost.com" class="flex items-center gap-2 text-white bg-gray-800 hover:bg-gray-700 px-6 py-3 rounded-full transition-colors border border-gray-700"><i class="fas fa-envelope text-orange-500"></i> support@cloudcarehost.com</a>
                    <button onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="flex items-center gap-2 text-white bg-orange-600 hover:bg-orange-500 px-6 py-3 rounded-full transition-colors font-bold shadow-lg shadow-orange-600/30"><i class="fas fa-comments"></i> 24/7 Live Chat</button>
                </div>
            </div>
        </div>
    </section>

    <!-- 16. Testimonials (Row of cards) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center font-montserrat text-white">What Our Customers Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="border p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"I moved two business websites from shared hosting to a VPS, and the difference was obvious within the first few days. Page loading times became more consistent, and the migration process was much smoother than I expected."</p>
                    <div><h4 class="font-bold text-white text-sm">Rahul Sharma</h4><span class="text-xs text-gray-600">Pune, India • VPS</span></div>
                </div>
                <div class="border p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"I've been using the shared hosting plan for my portfolio website for more than a year. The setup process was simple, and whenever I needed help, the support team responded quickly."</p>
                    <div><h4 class="font-bold text-white text-sm">Emily Carter</h4><span class="text-xs text-gray-600">Manchester, UK • Shared</span></div>
                </div>
                <div class="border p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"Managing our WordPress store became much easier after switching to managed hosting. Updates, backups, and security tasks are handled for us, which gives us more time to focus on the business."</p>
                    <div><h4 class="font-bold text-white text-sm">Jason Miller</h4><span class="text-xs text-gray-600">Austin, USA • WP Hosting</span></div>
                </div>
                <div class="border p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"Our applications required a dedicated environment with more resources and complete control over the server. Everything was configured exactly as requested, and the transition was completed without any major issues."</p>
                    <div><h4 class="font-bold text-white text-sm">Lucas Schneider</h4><span class="text-xs text-gray-600">Berlin, Germany • Dedicated</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 17. FAQ Section (Minimal Accordion) -->
    <section class="bg-black bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold mb-10 text-center font-montserrat text-white">Frequently Asked Questions</h2>
            <div class="space-y-3">
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What is VPS hosting?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users.</div>
                </div>
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Is VPS hosting better than shared hosting?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting.</div>
                </div>
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What can I host on a VPS?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads.</div>
                </div>
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What is the difference between Linux VPS and Windows VPS?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run.</div>
                </div>
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Does VPS hosting include root access?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions.</div>
                </div>
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Can I upgrade my VPS resources later?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change.</div>
                </div>
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Is VPS hosting secure?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting.</div>
                </div>
                <div class="/60 border rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Does CloudCareHost provide migration assistance?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes. Our team assists with website, database, and server migrations to help simplify the transition process.</div>
                </div>
            </div>
            <div class="text-center mt-12">
                <p class="text-gray-500 text-sm italic">No matter the size of your project, VPS hosting gives you the space, flexibility, and control to grow without the limitations of traditional shared hosting.</p>
            </div>
        </div>
    </section>

    <!-- Schema Markup -->
    <?php $__env->startPush('schema'); ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What is VPS hosting?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users."
          }
        },
        {
          "@type": "Question",
          "name": "Is VPS hosting better than shared hosting?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting."
          }
        },
        {
          "@type": "Question",
          "name": "What can I host on a VPS?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads."
          }
        },
        {
          "@type": "Question",
          "name": "What is the difference between Linux VPS and Windows VPS?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run."
          }
        },
        {
          "@type": "Question",
          "name": "Does VPS hosting include root access?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions."
          }
        },
        {
          "@type": "Question",
          "name": "Can I upgrade my VPS resources later?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change."
          }
        },
        {
          "@type": "Question",
          "name": "Is VPS hosting secure?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting."
          }
        },
        {
          "@type": "Question",
          "name": "Does CloudCareHost provide migration assistance?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Our team assists with website, database, and server migrations to help simplify the transition process."
          }
        }
      ]
    }
    </script>
    <?php $__env->stopPush(); ?>

    <!-- Script for Dynamic Pricing & FAQs -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
            const planCards = document.querySelectorAll('.pricing-card');

            function updatePrices(period) {
                billingBtns.forEach(btn => {
                    if(btn.dataset.period === period) {
                        btn.classList.remove('text-gray-400', 'hover:text-white');
                        btn.classList.add('bg-orange-600', 'text-white');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    } else {
                        btn.classList.add('text-gray-400', 'hover:text-white');
                        btn.classList.remove('bg-orange-600', 'text-white');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    }
                });

                planCards.forEach(card => {
                    const priceEl = card.querySelector('.plan-price');
                    if (!priceEl) return;
                    
                    const monthlyPrice = parseFloat(priceEl.dataset.monthly);
                    const periodPriceStr = priceEl.dataset[period];
                    
                    if (!periodPriceStr || periodPriceStr === "") return;
                    
                    const periodPrice = parseFloat(periodPriceStr);
                    const curr = priceEl.dataset.curr;
                    const descEl = card.querySelector('.plan-total-desc');
                    const origEl = card.querySelector('.original-price');
                    const discountBadge = card.querySelector('.discount-badge');
                    const discountVal = card.querySelector('.discount-val');
                    
                    let displayPrice = 0;
                    let savings = 0;

                    if(period === 'monthly') {
                        displayPrice = monthlyPrice;
                        descEl.textContent = 'Billed monthly';
                        origEl.classList.add('hidden');
                        discountBadge.classList.add('hidden');
                    } else {
                        let months = 1;
                        if(period === 'quarterly') months = 3;
                        if(period === 'semiannually') months = 6;
                        if(period === 'annually') months = 12;
                        if(period === 'biennially') months = 24;
                        if(period === 'triennially') months = 36;
                        
                        displayPrice = periodPrice / months;
                        const normalTotal = monthlyPrice * months;
                        savings = ((normalTotal - periodPrice) / normalTotal) * 100;
                        
                        descEl.textContent = `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;
                        
                        if (savings > 0.01) {
                            origEl.textContent = `${curr}${monthlyPrice.toFixed(2)}`;
                            origEl.classList.remove('hidden');
                            discountVal.textContent = Math.round(savings);
                            discountBadge.classList.remove('hidden');
                        } else {
                            origEl.classList.add('hidden');
                            discountBadge.classList.add('hidden');
                        }
                    }
                    
                    priceEl.textContent = displayPrice.toFixed(2);
                });
            }

            billingBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    updatePrices(btn.dataset.period);
                });
            });

            updatePrices('annually');
        });
    </script>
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
<?php /**PATH C:\xampp\htdocs\website\resources\views/hosting/vps.blade.php ENDPATH**/ ?>