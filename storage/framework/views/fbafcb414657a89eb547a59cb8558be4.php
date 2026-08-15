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
<?php $__env->startSection('title', 'Premium Cloud & Web Hosting | CloudCareHost'); ?>
<?php $__env->startSection('meta_description', 'Experience ultra-fast NVMe hosting, advanced security, and seamless global infrastructure built for scaling businesses.'); ?>

<style>
/* Advanced Premium UI Styles */
.aurora-bg {
    background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
    position: relative;
    overflow: hidden;
}
.aurora-bg::before, .aurora-bg::after {
    content: '';
    position: absolute;
    filter: blur(100px);
    opacity: 0.5;
    z-index: 0;
    border-radius: 50%;
    animation: float-aurora 25s infinite ease-in-out alternate;
}
.aurora-bg::before {
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(59,130,246,0.3) 0%, transparent 70%);
    top: -100px; left: -100px;
}
.aurora-bg::after {
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(168,85,247,0.2) 0%, transparent 70%);
    bottom: -100px; right: -50px;
    animation-delay: -10s;
}
@keyframes float-aurora {
    0% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(100px, 150px) scale(1.1); }
    100% { transform: translate(-50px, 80px) scale(0.9); }
}

.glass-panel {
    background: rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.7);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
}

.clay-card {
    background: #ffffff;
    border-radius: 2.5rem;
    box-shadow: 
        inset 6px 6px 12px rgba(255,255,255,1),
        inset -6px -6px 12px rgba(0,0,0,0.03),
        10px 10px 20px rgba(0,0,0,0.04),
        -10px -10px 20px rgba(255,255,255,1);
    border: 1px solid rgba(255,255,255,0.8);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.clay-card:hover {
    transform: translateY(-5px);
    box-shadow: 
        inset 6px 6px 12px rgba(255,255,255,1),
        inset -6px -6px 12px rgba(0,0,0,0.02),
        15px 15px 30px rgba(0,0,0,0.06),
        -10px -10px 20px rgba(255,255,255,1);
}

.neumorphic {
    background: #f8fafc;
    border-radius: 1.5rem;
    box-shadow: 
        8px 8px 16px #e2e8f0,
        -8px -8px 16px #ffffff;
    border: 1px solid rgba(255,255,255,0.5);
}

.neumorphic-inset {
    background: #f8fafc;
    border-radius: 1.5rem;
    box-shadow: 
        inset 5px 5px 10px #e2e8f0,
        inset -5px -5px 10px #ffffff;
}

.bento-card {
    background: #ffffff;
    border-radius: 2rem;
    overflow: hidden;
    position: relative;
    box-shadow: 0 4px 24px rgba(0,0,0,0.03);
    border: 1px solid rgba(226, 232, 240, 0.6);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.bento-card:hover {
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    transform: scale(1.02);
}

.text-gradient {
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
</style>

<!-- 1. HERO SECTION & 2. TRUST SECTION -->
<section class="bg-white pt-20 pb-16 lg:pt-28 lg:pb-24 relative z-0 border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto space-y-8">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel text-sm font-bold text-primary mb-2">
                <span class="w-2 h-2 bg-primary rounded-full animate-ping"></span>
                Next-Gen Cloud Infrastructure
            </div>
            
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-gray-900 tracking-tight font-poppins leading-[1.1]">
                Launch faster. <br>
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 text-gradient">Scale instantly.</span>
            </h1>
            
            <p class="text-xl text-neutral-500 max-w-2xl mx-auto font-medium">
                Enterprise-grade website hosting with LiteSpeed, NVMe SSDs, and advanced security. Built for speed, designed for success.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                <a href="#plans" class="px-8 py-4 rounded-2xl bg-gray-900 text-white font-bold text-lg hover:bg-primary transition-colors shadow-2xl hover:shadow-primary/30 transform hover:-translate-y-1">
                    View Hosting Plans
                </a>
                <a href="#solutions" class="px-8 py-4 rounded-2xl bg-white text-gray-900 font-bold text-lg border border-gray-200 hover:border-gray-300 transition-colors shadow-sm hover:shadow-md">
                    Explore Solutions
                </a>
            </div>

            <!-- Neumorphic Domain Search overlapping trust section -->
            <div class="mt-20 max-w-3xl mx-auto">
                <div class="neumorphic p-3 sm:p-4 flex flex-col sm:flex-row gap-3 relative z-20">
                    <form action="<?php echo e(route('domain-name')); ?>" method="GET" class="flex-grow flex items-center neumorphic-inset px-5 py-3 sm:py-0">
                        <i class="fas fa-search text-neutral-400 mr-3"></i>
                        <input type="text" name="domain" placeholder="Find your perfect domain (.com, .net, .io)..." class="w-full bg-transparent border-none outline-none text-gray-700 font-medium placeholder-neutral-400">
                    </form>
                    <button type="submit" class="px-8 py-4 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-blue-800 transition-all cursor-pointer border-none shrink-0">
                        Search Domain
                    </button>
                </div>
            </div>
            
            <!-- 2. TRUST SECTION -->
            <div class="pt-16 max-w-5xl mx-auto">
                <p class="text-sm font-bold text-neutral-400 uppercase tracking-widest mb-8">Trusted by developers and businesses worldwide</p>
                <div class="flex flex-wrap justify-center items-center gap-8 md:gap-10 lg:gap-8 lg:gap-10 opacity-60 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-500">
                    <!-- Trust logos or text -->
                    <div class="flex items-center gap-2"><i class="fab fa-wordpress text-3xl"></i><span class="font-bold text-xl">WordPress</span></div>
                    <div class="flex items-center gap-2"><i class="fab fa-laravel text-3xl"></i><span class="font-bold text-xl">Laravel</span></div>
                    <div class="flex items-center gap-2"><i class="fab fa-react text-3xl"></i><span class="font-bold text-xl">React</span></div>
                    <div class="flex items-center gap-2"><i class="fab fa-node-js text-3xl"></i><span class="font-bold text-xl">Node.js</span></div>
                    <div class="flex items-center gap-2"><i class="fab fa-php text-3xl"></i><span class="font-bold text-xl">PHP 8</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. PLANS SECTION -->
<section id="plans" class="py-12 md:py-16 bg-white relative z-10 border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-10 md:mb-8 md:mb-10 space-y-4">
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Transparent, scaleable pricing</h2>
            <p class="text-neutral-500 text-xl">Power your business without breaking the bank. Zero hidden renewal fees.</p>
            
            <div class="flex justify-center pt-6">
                <!-- Neumorphic Billing Toggle -->
                <div class="neumorphic p-2 inline-flex flex-wrap justify-center gap-2">
                    <button data-period="monthly" class="billing-btn px-6 py-3 rounded-xl font-bold bg-white text-gray-900 shadow-sm transition-all focus:outline-none border-none">Monthly</button>
                    <button data-period="annually" class="billing-btn px-6 py-3 rounded-xl font-bold text-neutral-500 hover:text-gray-800 transition-all focus:outline-none border-none">Yearly (Save <?php echo e($data[0]->usd_discounted_annually); ?>%)</button>
                    <button data-period="biennially" class="billing-btn px-6 py-3 rounded-xl font-bold text-neutral-500 hover:text-gray-800 transition-all focus:outline-none border-none hidden sm:block">2 Years</button>
                    <button data-period="triennially" class="billing-btn px-6 py-3 rounded-xl font-bold text-neutral-500 hover:text-gray-800 transition-all focus:outline-none border-none hidden sm:block">3 Years</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="plan-card" data-plan="<?php echo e($plan->slug2); ?>">
                <!-- Glassmorphic Plan Card inside Claymorphic outer shell for extreme 3D depth -->
                <div class="clay-card p-2 h-full flex flex-col relative overflow-hidden group">
                    <?php if($loop->index == 1): ?>
                        <div class="absolute top-0 right-0 left-0 h-1.5 bg-gradient-to-r from-blue-500 to-purple-500 z-20"></div>
                        <div class="absolute top-6 right-6 z-20">
                            <span class="px-3 py-1 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs font-bold rounded-full shadow-lg">MOST POPULAR</span>
                        </div>
                    <?php endif; ?>
                    <div class="glass-panel rounded-[2rem] p-8 flex-grow flex flex-col h-full bg-white/60 relative z-10">
                        <h3 class="text-2xl font-bold text-gray-900 font-poppins mb-2"><?php echo e($plan->name); ?></h3>
                        
                        <div class="mb-8 mt-4 relative">
                            <div class="discount-badge absolute -top-8 left-0 hidden bg-emerald-100 text-emerald-700 text-xs font-bold px-2 py-1 rounded-md mb-2">
                                Save <span class="discount-percent"><?php echo e($plan->usd_discounted_annually); ?></span>%
                            </div>
                            <div class="flex items-end gap-1">
                                <span class="text-4xl font-extrabold text-gray-900 plan-price tracking-tighter" data-monthly="<?php echo e($plan->usd_monthly); ?>" data-annually="<?php echo e($plan->usd_annually); ?>" data-biennially="<?php echo e($plan->usd_biennially); ?>" data-triennially="<?php echo e($plan->usd_triennially); ?>" data-curr="<?php echo e($plan->usd_prefix); ?>"><?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_monthly); ?></span>
                                <span class="text-neutral-500 font-medium mb-1.5">/mo</span>
                            </div>
                            <p class="text-xs text-neutral-400 mt-2 font-medium plan-total" data-monthly="Billed monthly" data-annually="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_annually); ?> billed yearly" data-biennially="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_biennially); ?> billed every 2 years" data-triennially="<?php echo e($plan->usd_prefix); ?><?php echo e($plan->usd_triennially); ?> billed every 3 years">Billed monthly</p>
                            <p class="text-xs text-neutral-400 line-through mt-0.5 original-price h-4" data-monthly="" data-annually="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 12, 2)); ?>" data-biennially="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 24, 2)); ?>" data-triennially="Originally <?php echo e($plan->usd_prefix); ?><?php echo e(number_format($plan->usd_monthly * 36, 2)); ?>"></p>
                        </div>
                        
                        <a href="<?php echo e($plan->product_url); ?><?php echo e($plan->url_curr_id); ?>" class="w-full py-4 text-center rounded-xl <?php echo e($loop->index == 1 ? 'bg-gray-900 text-white shadow-xl hover:bg-primary' : 'bg-blue-50 text-blue-700 hover:bg-primary hover:text-white'); ?> font-bold transition-colors mb-8">
                            Select Plan
                        </a>
                        
                        <ul class="space-y-4 flex-grow">
                            <?php $features = json_decode($plan->features_json); ?>
                            <?php $__currentLoopData = array_slice($features, 0, 8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start gap-3">
                                <div class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 mt-0.5">
                                    <i class="fas fa-check text-emerald-600 text-[10px]"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-medium"><?php echo e($feature); ?></span>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- 4. WHY CHOOSE (Claymorphism Benefit Blocks) -->
<section class="py-12 md:py-16 relative overflow-hidden bg-white border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-10 md:mb-8 md:mb-10 space-y-4">
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Focus on growing.<br>Let us handle the servers.</h2>
            <p class="text-neutral-500 text-xl font-medium">Instead of simple features, we deliver measurable business benefits.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-8 lg:gap-10 mt-12">
            <!-- Benefit 1 -->
            <div class="clay-card p-10 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
                    <i class="fas fa-rocket text-3xl text-orange-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 font-poppins">Zero Load Delays</h3>
                <p class="text-neutral-500 leading-relaxed font-medium">We utilize custom LiteSpeed caching and enterprise NVMe drives so your visitors never abandon a slow page again.</p>
            </div>
            <!-- Benefit 2 -->
            <div class="clay-card p-10 flex flex-col items-center text-center transform md:-translate-y-8">
                <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-3xl text-emerald-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 font-poppins">Ironclad Security</h3>
                <p class="text-neutral-500 leading-relaxed font-medium">Proactive AI malware scanning and Web Application Firewalls ensure your customer data remains uncompromised.</p>
            </div>
            <!-- Benefit 3 -->
            <div class="clay-card p-10 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
                    <i class="fas fa-map-marked-alt text-3xl text-blue-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 font-poppins">Global Reach</h3>
                <p class="text-neutral-500 leading-relaxed font-medium">With strategic data center placements worldwide, your website performs as if it were hosted next door to every user.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. HOSTING SOLUTIONS GRID (Bento Box) -->
<section id="solutions" class="py-12 md:py-16 bg-white relative border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins mb-8 md:mb-10 text-center">Hosting Solutions for Every Website</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 auto-rows-[200px]">
            <!-- Shared Hosting (Large) -->
            <a href="<?php echo e(route('hosting.shared')); ?>" class="bento-card col-span-1 md:col-span-2 row-span-2 group">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-white -z-10 transition-transform group-hover:scale-105"></div>
                <div class="p-8 h-full flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 shadow-sm">
                            <i class="fas fa-server text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-extrabold text-gray-900 mb-3 font-poppins">Shared Hosting</h3>
                        <p class="text-neutral-500 font-medium text-lg leading-relaxed max-w-sm">The perfect launchpad for personal blogs, portfolios, and small business websites. Easy to manage, affordable, and incredibly fast.</p>
                    </div>
                    <div class="font-bold text-blue-600 flex items-center gap-2 group-hover:gap-4 transition-all">
                        Explore Shared Plans <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>
            
            <!-- WordPress Hosting -->
            <a href="<?php echo e(route('hosting.wordpress')); ?>" class="bento-card col-span-1 lg:col-span-1 row-span-1 group bg-gradient-to-br from-[#0073AA]/10 to-white">
                <div class="p-6 h-full flex flex-col justify-between">
                    <div>
                        <i class="fab fa-wordpress text-3xl text-[#0073AA] mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 font-poppins mb-2">WordPress Hosting</h3>
                        <p class="text-neutral-500 text-sm font-medium leading-relaxed">Turnkey WordPress environments with automated updates.</p>
                    </div>
                </div>
            </a>
            
            <!-- VPS Hosting -->
            <a href="<?php echo e(route('hosting.vps')); ?>" class="bento-card col-span-1 lg:col-span-1 row-span-2 group relative overflow-hidden bg-gray-900">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20"></div>
                <div class="p-6 h-full flex flex-col justify-between relative z-10">
                    <div>
                        <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-hdd text-white text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white font-poppins mb-2">VPS Hosting</h3>
                        <p class="text-neutral-300 font-medium text-sm leading-relaxed mb-4">Dedicated power. Full root access. Maximum flexibility.</p>
                    </div>
                    <div class="font-bold text-white flex items-center gap-2">
                        View Premium VPS <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>

            <!-- Reseller Hosting -->
            <a href="<?php echo e(route('hosting.reseller')); ?>" class="bento-card col-span-1 lg:col-span-1 row-span-1 group">
                <div class="p-6 h-full flex flex-col justify-between bg-purple-50/50">
                    <div>
                        <i class="fas fa-users-cog text-3xl text-purple-600 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-900 font-poppins mb-2">Reseller Hosting</h3>
                        <p class="text-neutral-500 text-sm font-medium">Start your own hosting company effortlessly.</p>
                    </div>
                </div>
            </a>
            
            <!-- Dedicated Servers (Wide) -->
            <a href="<?php echo e(route('hosting.dedicated')); ?>" class="bento-card col-span-1 md:col-span-2 lg:col-span-2 row-span-1 group">
                <div class="absolute inset-0 bg-gradient-to-r from-orange-50 to-white -z-10"></div>
                <div class="p-6 h-full flex flex-col justify-center">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center shrink-0">
                            <i class="fas fa-microchip text-orange-600 text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 font-poppins mb-1">Dedicated Bare Metal Servers</h3>
                            <p class="text-neutral-500 font-medium">Enterprise processing power isolated exclusively for your applications.</p>
                        </div>
                    </div>
                </div>
            </a>
            
            <!-- Domain Registration -->
            <a href="<?php echo e(route('domain-name')); ?>" class="bento-card col-span-1 md:col-span-1 lg:col-span-2 row-span-1 group bg-teal-50/30">
                <div class="p-6 h-full flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 font-poppins mb-2">Domain Registration</h3>
                        <p class="text-neutral-500 font-medium">Claim your branded namespace instantly.</p>
                    </div>
                    <i class="fas fa-globe text-6xl text-teal-100 transform -rotate-12 group-hover:rotate-0 transition-transform duration-500"></i>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- 6. PERFORMANCE & SPEED -->
<section class="py-12 md:py-16 bg-white relative overflow-hidden text-gray-900 border-b border-gray-100">
    <!-- Abstract dark background elements -->
    <div class="absolute top-0 right-0 w-full h-full overflow-hidden pointer-events-none opacity-20">
        <svg class="absolute right-[-10%] top-[-10%] w-[50%] h-[120%]" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path fill="#2563EB" d="M42.7,-74.6C56.6,-68.8,69.9,-60.1,77.5,-48.1C85.1,-36.1,87,-20.8,84.4,-6.2C81.8,8.4,74.7,22.2,66.6,34.2C58.5,46.2,49.4,56.4,38.1,64.2C26.8,72,13.4,77.4,-0.6,78.5C-14.6,79.5,-29.2,76.2,-41.6,69C-54,61.8,-64.1,50.7,-71.4,38.1C-78.7,25.5,-83.1,11.5,-82.1,-2C-81.1,-15.5,-74.7,-28.4,-66.1,-39C-57.5,-49.6,-46.6,-57.9,-34.5,-64.7C-22.4,-71.5,-11.2,-76.8,1.4,-79.2C13.9,-81.6,28.8,-80.4,42.7,-74.6Z" transform="translate(100 100)" />
        </svg>
    </div>
    
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-8 lg:gap-10 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-blue-900/30 text-blue-400 font-bold text-sm tracking-wider uppercase border border-blue-800/50">
                    <i class="fas fa-tachometer-alt"></i> Performance
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold font-poppins leading-[1.2]">Built for speed <br>from the <span class="text-blue-500">ground up</span></h2>
                <p class="text-neutral-400 text-xl font-medium leading-relaxed">
                    We don't compromise on hardware. Our specialized hosting stacks deliver sub-second loading times worldwide.
                </p>
                
                <div class="grid grid-cols-2 gap-x-6 gap-y-6 pt-6">
                    <div class="flex items-start gap-4">
                        <i class="fas fa-microchip text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">NVMe SSD Storage</h4>
                            <p class="text-neutral-500 text-sm mt-1">Up to 20x faster read/write speeds than traditional SSDs.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fab fa-php text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">PHP 8.x + HTTP/3</h4>
                            <p class="text-neutral-500 text-sm mt-1">Maximum request efficiency through the latest web protocols.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fas fa-bolt text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">LiteSpeed Enterprise</h4>
                            <p class="text-neutral-500 text-sm mt-1">Advanced server-level caching dramatically outperforms NGINX/Apache.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fas fa-network-wired text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">Global CDN Ready</h4>
                            <p class="text-neutral-500 text-sm mt-1">Easily cache your static assets across hundreds of edge locations.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-center relative">
                <!-- Data Illustration Glass Container -->
                <div class="w-full max-w-lg aspect-square rounded-[3rem] bg-white border border-gray-200 p-8 shadow-2xl relative">
                    <div class="absolute inset-4 border border-gray-700/50 rounded-[2.5rem] p-6 flex flex-col gap-4">
                        <div class="flex justify-between items-center bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                            <div class="flex items-center gap-3"><span class="w-3 h-3 rounded-full bg-emerald-500 shadow-[0_0_10px_#10b981]"></span><span class="font-mono text-sm">Server Latency</span></div>
                            <span class="font-mono font-bold text-emerald-400">12ms</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                            <div class="flex items-center gap-3"><span class="w-3 h-3 rounded-full bg-blue-500"></span><span class="font-mono text-sm">I/O Speed</span></div>
                            <span class="font-mono font-bold text-blue-400">5.4 GB/s</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                            <div class="flex items-center gap-3"><span class="w-3 h-3 rounded-full bg-purple-500"></span><span class="font-mono text-sm">Cache HIT Ratio</span></div>
                            <span class="font-mono font-bold text-purple-400">98.9%</span>
                        </div>
                        
                        <!-- Mini graphs -->
                        <div class="flex-grow mt-4 flex items-end gap-2 px-2">
                            <div class="flex-1 bg-blue-500/20 hover:bg-blue-500/40 transition-colors rounded-t-lg h-[40%] relative"><div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-mono text-neutral-500">MON</div></div>
                            <div class="flex-1 bg-blue-500/20 hover:bg-blue-500/40 transition-colors rounded-t-lg h-[55%] relative"><div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-mono text-neutral-500">TUE</div></div>
                            <div class="flex-1 bg-blue-500/40 hover:bg-blue-500/60 transition-colors rounded-t-lg h-[70%] relative"><div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-mono text-blue-400">WED</div></div>
                            <div class="flex-1 bg-blue-500/80 hover:bg-blue-500 transition-colors rounded-t-lg h-[95%] shadow-[0_0_20px_rgba(59,130,246,0.3)] relative"><div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-mono text-blue-400 font-bold">THU</div></div>
                            <div class="flex-1 bg-blue-500/30 hover:bg-blue-500/50 transition-colors rounded-t-lg h-[60%] relative"><div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-mono text-neutral-500">FRI</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- 7. SECURITY (Neo-Brutalist Layout) -->
<section class="py-12 md:py-16 bg-white relative border-b border-gray-100">
    <!-- Brutalist background pattern -->
    <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#000 2px, transparent 2px); background-size: 30px 30px;"></div>
    
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
        <div class="bg-black text-white p-8 md:p-12 mb-10 md:mb-8 md:mb-10 shadow-[12px_12px_0px_#f97316] border-4 border-black transform -rotate-1 hover:rotate-0 transition-transform">
            <h2 class="text-4xl md:text-6xl font-black font-poppins uppercase tracking-widest text-orange-100">UNBREAKABLE SECURITY</h2>
            <p class="text-lg md:text-xl font-bold mt-4 max-w-3xl">Military-grade protection mechanisms that keep hackers completely blocked from your environment.</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
            <!-- Brutalist Card 1 -->
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#2563eb] transition-all hover:-translate-y-2 group">
                <i class="fas fa-lock text-4xl mb-4 text-gray-900 group-hover:text-blue-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Free SSL</h3>
                <p class="text-sm font-bold text-gray-700">Bank-level encryption issued automatically to secure site traffic.</p>
            </div>
            
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#dc2626] transition-all hover:-translate-y-2 group">
                <i class="fas fa-spider text-4xl mb-4 text-gray-900 group-hover:text-red-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Malware Scan</h3>
                <p class="text-sm font-bold text-gray-700">24/7 AI-driven scanning to instantly detect and quarantine malicious code.</p>
            </div>
            
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#16a34a] transition-all hover:-translate-y-2 group">
                <i class="fas fa-filter text-4xl mb-4 text-gray-900 group-hover:text-green-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Cloud WAF</h3>
                <p class="text-sm font-bold text-gray-700">Intelligent Web Application Firewall blocking SQL injection and XSS.</p>
            </div>
            
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#9333ea] transition-all hover:-translate-y-2 group">
                <i class="fas fa-shield-virus text-4xl mb-4 text-gray-900 group-hover:text-purple-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">DDoS Protect</h3>
                <p class="text-sm font-bold text-gray-700">Mitigate volumetric traffic attacks up to entirely massive capacities instantly.</p>
            </div>
        </div>
    </div>
</section>

<!-- 8. INFRASTRUCTURE (Tech-focused Glassmorphic) -->
<section class="py-12 md:py-16 bg-white relative overflow-hidden text-gray-700 border-b border-gray-100">
    <div class="absolute inset-0 opacity-20" style="background-image: linear-gradient(rgba(255,255,255,.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.1) 1px, transparent 1px); background-size: 50px 50px;"></div>
    
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-8 lg:gap-10">
            <div class="lg:w-1/2 space-y-6">
                <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins leading-[1.2]">Enterprise Infrastructure <br>You Can Trust</h2>
                <p class="text-lg font-medium">We don't use consumer-grade hardware. Our environments are deployed exclusively inside Tier III+ interconnected datacenters.</p>
                
                <ul class="space-y-4 pt-4">
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-server text-blue-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Premium Datacenters</strong>
                            <span class="text-sm">Located centrally in NASHIK for highly redundant latency optimizations.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-plug text-emerald-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Redundant Power</strong>
                            <span class="text-sm">A/B power feeds with multiple UPS clusters ensure continuous operability.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-network-wired text-purple-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Tier III Architecture</strong>
                            <span class="text-sm">Geographically dispersed architecture built for flawless failovers.</span>
                        </div>
                    </li>
                </ul>
            </div>
            
            <div class="lg:w-1/2">
                <!-- Abstract Isometric Server Block representation using Tailwind transforms -->
                <div class="relative w-full max-w-md mx-auto aspect-square group">
                    <div class="absolute inset-0 bg-blue-600 rounded-3xl opacity-20 blur-3xl group-hover:bg-purple-600 transition-colors duration-1000"></div>
                    <div class="w-full h-full transform rotate-12 rotate-y-[30deg] rotate-x-[20deg] perspective-distant">
                        <div class="w-full h-32 bg-white rounded-xl border border-gray-200 shadow-[20px_20px_0px_rgba(37,99,235,0.15)] transform translate-y-0 group-hover:-translate-y-4 transition-transform duration-500 flex items-center justify-between px-8">
                            <div class="flex gap-3"><div class="w-4 h-4 rounded-full bg-red-500 animate-pulse"></div><div class="w-4 h-4 rounded-full bg-emerald-500"></div></div>
                            <div class="w-32 h-2 bg-gray-100 rounded-full overflow-hidden"><div class="w-2/3 h-full bg-blue-500"></div></div>
                        </div>
                        <div class="w-full h-32 bg-white rounded-xl border border-gray-200 shadow-[20px_20px_0px_rgba(37,99,235,0.15)] transform translate-y-4 group-hover:translate-y-8 transition-transform duration-500 flex items-center justify-between px-8">
                            <div class="flex gap-3"><div class="w-4 h-4 rounded-full bg-emerald-500 animate-pulse"></div><div class="w-4 h-4 rounded-full bg-emerald-500"></div></div>
                            <div class="w-32 h-2 bg-gray-100 rounded-full overflow-hidden"><div class="w-[85%] h-full bg-purple-500"></div></div>
                        </div>
                        <div class="w-full h-32 bg-white rounded-xl border border-gray-200 shadow-[20px_20px_0px_rgba(37,99,235,0.15)] transform translate-y-8 group-hover:translate-y-20 transition-transform duration-500 flex items-center justify-between px-8">
                            <div class="flex gap-3"><div class="w-4 h-4 rounded-full bg-yellow-500 animate-pulse"></div><div class="w-4 h-4 rounded-full bg-emerald-500"></div></div>
                            <div class="w-32 h-2 bg-gray-100 rounded-full overflow-hidden"><div class="w-1/2 h-full bg-emerald-500"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. INDUSTRIES / USE CASES (Soft Neumorphic Masonry) -->
<section class="py-12 md:py-16 bg-white border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins mb-8 md:mb-10 text-center">Hosting Solutions for Every Industry</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- E-Commerce -->
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">E-Commerce & Retail</h3>
                <p class="text-neutral-500 font-medium">PCI-compliant WooCommerce structures handling massive checkout queues and inventory loads seamlessly.</p>
            </div>
            
            <!-- Agencies -->
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-paint-brush text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Agencies & Creators</h3>
                <p class="text-neutral-500 font-medium">Reseller networks enabling agencies to spin up fully white-labeled instances for demanding clients.</p>
            </div>
            
            <!-- SaaS -->
            <div class="neumorphic p-8 flex flex-col items-start gap-4 lg:row-span-2 justify-center lg:items-center text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full flex items-center justify-center text-white shadow-xl shadow-blue-500/30">
                    <i class="fas fa-code text-3xl"></i>
                </div>
                <h3 class="text-3xl font-extrabold font-poppins text-gray-900">SaaS & Startups</h3>
                <p class="text-neutral-500 font-medium text-lg leading-relaxed">Dedicated clusters scaling your monolithic databases and microservices without unpredictable public cloud fees.</p>
            </div>

            <!-- Gaming -->
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-gamepad text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Gaming Communities</h3>
                <p class="text-neutral-500 font-medium">Ultra-low latency, unmetered bandwidth, and active DDoS scrubbing to keep player bases online universally.</p>
            </div>
            
            <!-- Media -->
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-photo-video text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Media Publications</h3>
                <p class="text-neutral-500 font-medium">Caching-heavy architectures powering giant traffic spikes during viral article distributions entirely gracefully.</p>
            </div>
        </div>
    </div>
</section>
<!-- 10. MIGRATION (Floating Abstract CTA) -->
<section class="py-12 md:py-16 bg-white relative overflow-hidden">
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
        <div class="relative rounded-[3rem] p-10 md:p-20 overflow-hidden bg-gray-900 border border-gray-800 shadow-2xl">
            <!-- Background Gradients -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500 rounded-full blur-[100px] opacity-40"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-500 rounded-full blur-[100px] opacity-40"></div>
            
            <div class="flex flex-col md:flex-row items-center gap-8 lg:gap-10 relative z-10">
                <div class="flex-1 space-y-6 text-white text-center md:text-left">
                    <h2 class="text-4xl md:text-5xl font-extrabold font-poppins leading-[1.2]">Switch to CloudCareHost <br>Without Downtime</h2>
                    <p class="text-neutral-400 text-lg max-w-lg mx-auto md:mx-0 font-medium pb-2">
                        Our migration experts will smoothly transfer your databases, emails, and files from your old host entirely free of charge. No headaches, zero data loss.
                    </p>
                    <a href="<?php echo e(route('website-migration')); ?>" class="inline-block px-8 py-4 rounded-xl font-bold bg-white text-gray-900 hover:bg-gray-100 transition-colors shadow-lg">
                        Request Free Migration
                    </a>
                </div>
                
                <div class="flex-shrink-0 animate-[bounce_5s_infinite]">
                    <div class="w-48 h-48 md:w-64 md:h-64 rounded-full border-2 border-dashed border-white/20 flex flex-col items-center justify-center p-6 bg-white/5 backdrop-blur-md">
                        <i class="fas fa-exchange-alt text-4xl md:text-5xl text-blue-400 mb-4"></i>
                        <span class="font-bold text-center text-sm">Automated <br>Transfer Process</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 11. COMPARISON TABLE -->
<section class="py-12 md:py-16 bg-white border-t border-b border-gray-100">
    <div class="container max-w-screen-lg mx-auto px-4">
        <div class="text-center mb-10 md:mb-8 md:mb-10">
            <h2 class="text-4xl font-extrabold text-gray-900 font-poppins mb-4">Compare Our Standards</h2>
            <p class="text-neutral-500 text-lg font-medium">See how we stack up against traditional hosting providers.</p>
        </div>
        
        <div class="bg-white rounded-3xl border border-gray-200 shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="p-6 text-xl font-bold text-gray-900 w-1/3 bg-gray-50 border-b border-r border-gray-200">Feature Highlight</th>
                            <th class="p-6 text-center text-lg font-bold text-neutral-500 bg-gray-50 border-b border-r border-gray-200 w-1/3">Traditional Hosts</th>
                            <th class="p-6 text-center text-xl font-black text-blue-600 bg-blue-50 border-b border-blue-100 w-1/3 shadow-[inset_0_4px_0_#2563eb]">CloudCareHost</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm font-medium">
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Storage Technology</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Standard SATA/SSD</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 text-gray-900 font-bold">Enterprise NVMe SSD</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Web Server</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Apache / Nginx</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 text-gray-900 font-bold">LiteSpeed Enterprise</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Security Certificates</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Paid Add-ons</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 font-bold text-emerald-600"><i class="fas fa-check-circle"></i> Free Unlimited SSL</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Data Backups</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Weekly / Manual</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 font-bold text-emerald-600"><i class="fas fa-check-circle"></i> Daily Automated</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Website Migration</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Time-consuming DIY</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 font-bold text-emerald-600"><i class="fas fa-check-circle"></i> 100% Free Expert Migration</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-r border-gray-100 text-gray-700">Support Availability</td>
                            <td class="p-5 text-center border-r border-gray-100 text-neutral-400">Tier 1 Scripts</td>
                            <td class="p-5 text-center bg-blue-50/50 text-gray-900 font-bold">24/7 Priority System Admins</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- 12. TESTIMONIALS (Glassmorphic Marquee) -->
<section class="py-12 md:py-16 relative overflow-hidden text-center bg-white border-b border-gray-100">
    <div class="absolute inset-0 opacity-30" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'#9C92AC\' fill-opacity=\'0.1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10 mb-8 md:mb-10">
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Loved by 5,000+ creators</h2>
        <p class="text-neutral-400 text-lg mt-4 max-w-2xl mx-auto">Don't take our word for it. Read verified experiences from real site owners.</p>
    </div>
    
    <!-- Scrolling Track -->
    <div class="flex overflow-hidden relative z-10 group pb-8">
        <div class="flex space-x-6 animate-[scroll_40s_linear_infinite] group-hover:pointer-events-none md:group-hover:pause" style="width: max-content;">
            
            <!-- Cards (Duplicated for seamless scrolling effect) -->
            <?php for($i = 0; $i < 2; $i++): ?>
            <div class="w-80 md:w-96 flex-shrink-0">
                <div class="glass-panel bg-white border border-gray-100 shadow-lg rounded-3xl p-8 text-left h-full">
                    <div class="flex text-yellow-400 text-sm mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-600 italic mb-6">"Migrating to their NVMe VPS was the best decision for my e-commerce site. Load times dropped from 3s to 0.8s overnight."</p>
                    <div class="flex items-center gap-3 mt-auto">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500"></div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">Marcus L.</h4>
                            <span class="text-xs text-neutral-500">Shopify Developer</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="w-80 md:w-96 flex-shrink-0">
                <div class="glass-panel bg-white border border-gray-100 shadow-lg rounded-3xl p-8 text-left h-full">
                    <div class="flex text-yellow-400 text-sm mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-600 italic mb-6">"Their 24/7 system admins literally fixed a complex WordPress plugin conflict for me at 3 AM on a Sunday. Incredible support!"</p>
                    <div class="flex items-center gap-3 mt-auto">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">Sarah Jenkins</h4>
                            <span class="text-xs text-neutral-500">Digital Agency Owner</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="w-80 md:w-96 flex-shrink-0">
                <div class="glass-panel bg-white border border-gray-100 shadow-lg rounded-3xl p-8 text-left h-full">
                    <div class="flex text-yellow-400 text-sm mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-600 italic mb-6">"The pricing transparency is refreshing. Most hosts hike up prices on renewal year, but CloudCareHost's structure is perfectly clear."</p>
                    <div class="flex items-center gap-3 mt-auto">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-500 to-pink-500"></div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">David O.</h4>
                            <span class="text-xs text-neutral-500">Tech Blogger</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- End copies -->
            <?php endfor; ?>
            
        </div>
    </div>
    
    <style>
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); } 
        }
        .pause { animation-play-state: paused !important; }
    </style>
</section>
<!-- 13 & 14. SUPPORT & CONTACT (Unified Modern Layout) -->
<section class="py-12 md:py-16 bg-white relative border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="bg-[#f0f4ff] rounded-[3rem] p-10 md:p-16 border border-[#e0e7ff] relative overflow-hidden">
            <!-- Decorative geometry -->
            <div class="absolute -top-10 -right-10 w-64 h-64 bg-white rounded-full opacity-50 mix-blend-overlay"></div>
            <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-white rounded-full opacity-50 mix-blend-overlay"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10 relative z-10 items-center">
                <div class="space-y-6">
                    <h2 class="text-4xl md:text-5xl font-extrabold text-blue-900 font-poppins">We're always here<br>to help you succeed.</h2>
                    <p class="text-blue-700 text-lg max-w-md font-medium">Whether you need help configuring a complex server or just a quick password reset, our L3 support runs 24/7/365.</p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="<?php echo e(route('contact')); ?>" class="px-8 py-4 rounded-xl bg-blue-600 text-white font-bold text-center hover:bg-blue-700 transition shadow-[0_10px_20px_rgba(37,99,235,0.3)]">
                            Contact Sales
                        </a>
                        <a href="<?php echo e(route('contact')); ?>#ticket" class="px-8 py-4 rounded-xl bg-white text-blue-900 font-bold text-center border border-blue-200 hover:bg-blue-50 transition">
                            Open Support Ticket
                        </a>
                    </div>
                </div>
                
                <div class="relative bg-white rounded-2xl p-6 shadow-2xl border border-blue-100 transform md:rotate-3 md:translate-x-4">
                    <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <img src="https://randomuser.me/api/portraits/women/68.jpg" class="w-12 h-12 rounded-full border-2 border-white shadow-sm" alt="Agent">
                                <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full"></span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 leading-tight">Sarah J.</h4>
                                <span class="text-xs text-neutral-500">Cloud Architect</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded">Online</span>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="bg-gray-100 p-3 rounded-xl rounded-tl-sm text-sm text-gray-700 max-w-[85%]">
                            Hi there! Do you need any assistance selecting a server size for your application?
                        </div>
                        <div class="bg-blue-600 p-3 rounded-xl rounded-tr-sm text-sm text-white max-w-[85%] ml-auto shadow-md">
                            Yes, I have a Laravel app expecting 50k visitors/mo.
                        </div>
                        <div class="bg-gray-100 p-3 rounded-xl rounded-tl-sm text-sm text-gray-700 max-w-[85%]">
                            Perfect. I'd recommend our 4GB NVMe VPS. I can help you migrate it right now!
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center">
                        <input type="text" placeholder="Type your message..." class="flex-grow bg-transparent outline-none text-sm text-gray-700" disabled>
                        <i class="fas fa-paper-plane text-blue-600 cursor-not-allowed"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 15. NUMBERS THAT BUILD TRUST (Oversized typography) -->
<section class="py-10 md:py-14 bg-white border-b border-gray-100 relative z-20">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 divide-x divide-gray-200">
            <div class="text-center px-4">
                <div class="text-4xl md:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-200 mb-2 font-poppins">5K+</div>
                <div class="text-sm font-bold text-neutral-400 uppercase tracking-widest">Websites Hosted</div>
            </div>
            <div class="text-center px-4">
                <div class="text-4xl md:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-emerald-200 mb-2 font-poppins">99.9%</div>
                <div class="text-sm font-bold text-neutral-400 uppercase tracking-widest">Uptime SLA</div>
            </div>
            <div class="text-center px-4">
                <div class="text-4xl md:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-purple-200 mb-2 font-poppins">12+</div>
                <div class="text-sm font-bold text-neutral-400 uppercase tracking-widest">Server Locations</div>
            </div>
            <div class="text-center px-4">
                <div class="text-4xl md:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-orange-200 mb-2 font-poppins">24/7</div>
                <div class="text-sm font-bold text-neutral-400 uppercase tracking-widest">Expert Support</div>
            </div>
        </div>
    </div>
</section>

<!-- 16. FAQ SECTION (Clean Minimalist Accordion) -->
<section class="py-12 md:py-16 bg-white border-b border-gray-100">
    <div class="container max-w-screen-md mx-auto px-4">
        <div class="text-center mb-8 md:mb-10 space-y-4">
            <h2 class="text-4xl font-extrabold text-gray-900 font-poppins">Common Questions</h2>
            <p class="text-neutral-500 font-medium text-lg">Got further inquiries? Contact our pre-sales team.</p>
        </div>
        
        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Which hosting should I choose?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    If you are starting a new blog or small business, Shared Hosting is perfect. For high-traffic applications, choose VPS or Dedicated Servers. We recommend Managed WordPress Hosting specifically for WP users.
                </div>
            </div>
            
            <!-- FAQ 2 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Do you migrate websites for free?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Absolutely! Our internal migration experts will transfer your files, databases, and emails from your existing provider to CloudCareHost without any downtime or data loss, entirely free of charge.
                </div>
            </div>
            
            <!-- FAQ 3 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Are SSL certificates included?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Yes, auto-renewing Let's Encrypt SSL certificates are provided free of charge for all domains hosted on our networks. They are installed automatically upon deployment!
                </div>
            </div>
            
            <!-- FAQ 4 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Can I upgrade my plan later?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Yes, CloudCareHost infrastructure is highly scalable. You can easily upgrade from Shared to VPS, or scale up your VPS resources instantaneously from your client area without experiencing application downtime.
                </div>
            </div>
            
            <!-- FAQ 5 -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Do you provide a control panel?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Yes, we provide industry-standard cPanel for Shared Hosting, allowing seamless management over your domains, databases, emails, and file systems.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SCRIPTS -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Dynamic Pricing Logic for Homepage
    const billingButtons = document.querySelectorAll('.billing-btn');
    const defaultPeriod = 'monthly';

    function updatePrices(period) {
        billingButtons.forEach(btn => {
            if (btn.dataset.period === period) {
                btn.classList.add('bg-white', 'text-gray-900', 'shadow-sm');
                btn.classList.remove('text-neutral-500', 'hover:text-gray-800');
            } else {
                btn.classList.remove('bg-white', 'text-gray-900', 'shadow-sm');
                btn.classList.add('text-neutral-500', 'hover:text-gray-800');
            }
        });

        document.querySelectorAll('.plan-card').forEach(card => {
            const priceElement = card.querySelector('.plan-price');
            const totalElement = card.querySelector('.plan-total');
            const originalPriceElement = card.querySelector('.original-price');
            const discountBadge = card.querySelector('.discount-badge');

            if (!priceElement || !totalElement || !originalPriceElement) return;

            const curr = priceElement.dataset.curr;
            const monthlyPrice = parseFloat(priceElement.dataset.monthly);
            const periodPrice = parseFloat(priceElement.dataset[period]);

            if (isNaN(monthlyPrice) || isNaN(periodPrice)) return;

            let months = 1;
            if (period === 'annually') months = 12;
            if (period === 'biennially') months = 24;
            if (period === 'triennially') months = 36;

            priceElement.textContent = `${curr}${(periodPrice / months).toFixed(2)}`;
            totalElement.textContent = totalElement.dataset[period];
            
            if (period === 'monthly') {
                if(discountBadge) discountBadge.classList.add('hidden');
                originalPriceElement.textContent = '';
            } else {
                originalPriceElement.textContent = `Originally ${curr}${(monthlyPrice * months).toFixed(2)}`;
                if(discountBadge) {
                    const diff = ((monthlyPrice * months) - periodPrice) / (monthlyPrice * months);
                    const discountPercentElement = discountBadge.querySelector('.discount-percent');
                    if(discountPercentElement) discountPercentElement.textContent = Math.round(diff * 100);
                    discountBadge.classList.remove('hidden');
                }
            }
        });
    }

    billingButtons.forEach(button => {
        button.addEventListener('click', function () { updatePrices(this.dataset.period); });
    });

    if (billingButtons.length > 0) updatePrices(defaultPeriod);

    // FAQ Toggle Logic
    document.querySelectorAll('.faq-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            const icon = btn.querySelector('i');
            
            // Close all
            document.querySelectorAll('.faq-content').forEach(c => {
                if(c !== content) c.classList.add('hidden');
            });
            document.querySelectorAll('.faq-toggle i').forEach(i => {
                if(i !== icon) {
                    i.classList.add('fa-plus');
                    i.classList.remove('fa-minus', 'rotate-180');
                }
            });

            // Toggle current
            content.classList.toggle('hidden');
            if (content.classList.contains('hidden')) {
                icon.classList.add('fa-plus');
                icon.classList.remove('fa-minus', 'rotate-180');
            } else {
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus', 'rotate-180');
            }
        });
    });
});
</script>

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