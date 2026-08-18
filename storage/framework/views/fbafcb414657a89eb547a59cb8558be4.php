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
<?php $__env->startSection('title', 'CloudCareHost: Fast, Secure & Reliable Web Hosting'); ?>
<?php $__env->startSection('meta_description', 'Choose reliable web hosting with fast performance, strong security, free SSL, migration assistance, 24/7 support, and flexible hosting solutions for every website.'); ?>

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
    border-radius: 2rem;
    overflow: hidden;
    position: relative;
    box-shadow: 0 4px 24px rgba(0,0,0,0.03);
    border: 1px solid rgba(226, 232, 240, 0.6);
    transition: box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1), transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    min-height: 0;
}
.bento-card:hover {
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}
.bento-card-art {
    position: absolute;
    right: 0.75rem;
    bottom: 0.75rem;
    width: 5.5rem;
    max-height: 5.5rem;
    opacity: 0.85;
    pointer-events: none;
}
@media (min-width: 640px) {
    .bento-card-art {
        width: 6.5rem;
        max-height: 6.5rem;
    }
}
@media (min-width: 1024px) {
    .bento-card-art {
        width: 7.5rem;
        max-height: 7.5rem;
    }
}
.bento-card-art--lg {
    width: 8rem;
    max-height: 8rem;
}
@media (min-width: 768px) {
    .bento-card-art--lg {
        width: 10rem;
        max-height: 10rem;
    }
}
@media (min-width: 1024px) {
    .bento-card-art--lg {
        width: 11rem;
        max-height: 11rem;
    }
}

.text-gradient {
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
</style>

<!-- 1. HERO SECTION & 2. TRUST SECTION -->
<section class="bg-hero-gradient section-hero relative border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-12 items-center mb-12">
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm">
                    <span class="w-2 h-2 bg-primary rounded-full"></span>
                    Fast, Secure &amp; Reliable Web Hosting
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight font-poppins leading-tight mb-6">
                    Reliable Hosting for Every Website
                </h1>

                <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto lg:mx-0 mb-8">
                    Build and grow online with fast, secure hosting, flexible resources, and dependable support designed to keep websites performing smoothly from day one.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#plans" class="cch-btn cch-btn-lg">Get Started</a>
                    <a href="#solutions" class="cch-btn cch-btn-lg cch-btn-outline">Explore Solutions</a>
                </div>
            </div>

            <div class="flex justify-center lg:justify-end w-full">
                <div class="relative w-full max-w-md sm:max-w-lg lg:max-w-xl">
                    <div class="absolute -top-8 right-0 w-40 h-40 bg-sky-200/50 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
                    <div class="absolute -bottom-6 left-4 w-28 h-28 bg-sky-100/70 rounded-full blur-2xl pointer-events-none" aria-hidden="true"></div>
                    <div class="clay-card p-3 relative z-10">
                        <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'homepage-hero','alt' => 'CloudCareHost live hosting performance dashboard','class' => 'w-full h-auto rounded-2xl animate-float','loading' => 'eager']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'homepage-hero','alt' => 'CloudCareHost live hosting performance dashboard','class' => 'w-full h-auto rounded-2xl animate-float','loading' => 'eager']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center max-w-4xl mx-auto">
            <!-- Domain search -->
            <div class="max-w-3xl mx-auto mb-16">
                <form action="<?php echo e(route('domain-name')); ?>" method="GET" class="flex flex-col sm:flex-row gap-3 bg-white border border-gray-200 rounded-2xl p-2 shadow-sm">
                    <div class="flex flex-grow items-center px-4 py-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-search text-gray-400 mr-3"></i>
                        <input type="text" name="domain" placeholder="Find your perfect domain (.com, .net, .io)..." class="w-full bg-transparent border-none outline-none text-gray-800 font-medium placeholder-gray-400">
                    </div>
                    <button type="submit" class="cch-btn cch-btn-lg shrink-0 rounded-xl">Search Domain</button>
                </form>
            </div>

            <!-- 2. TRUST SECTION -->
            <div class="max-w-5xl mx-auto">
                <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 font-poppins mb-8">Hosting You Can Count On</h2>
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
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Hosting Plans for Every Need</h2>
            <p class="text-neutral-500 text-xl">Choose a plan that fits your website today and gives you room to grow tomorrow. Compare flexible hosting options and find the right balance of resources, performance, and value.</p>
            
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
                        <div class="absolute top-0 right-0 left-0 h-1.5 bg-gradient-to-r from-sky-500 to-sky-300 z-20"></div>
                        <div class="absolute top-6 right-6 z-20">
                            <span class="px-3 py-1 bg-gradient-to-r from-sky-500 to-sky-300 text-white text-xs font-bold rounded-full shadow-lg">MOST POPULAR</span>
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
                        
                        <a href="<?php echo e($plan->product_url); ?><?php echo e($plan->url_curr_id); ?>" class="w-full py-4 text-center rounded-xl <?php echo e($loop->index == 1 ? 'bg-primary text-white hover:bg-primary-hover shadow-xl hover:bg-primary' : 'bg-blue-50 text-blue-700 hover:bg-primary hover:text-white'); ?> font-bold transition-colors mb-8">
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
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Why Choose CloudCareHost?</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 mt-12">
            <div class="clay-card p-8 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
                    <i class="fas fa-rocket text-3xl text-sky-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Built for Better Website Performance</h3>
                <p class="text-neutral-500 leading-relaxed font-medium text-sm">SSD-powered servers and performance-focused infrastructure help websites load quickly and handle everyday traffic with confidence.</p>
            </div>
            <div class="clay-card p-8 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-3xl text-emerald-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Protection That Works Behind the Scenes</h3>
                <p class="text-neutral-500 leading-relaxed font-medium text-sm">Free SSL, DDoS protection, firewalls, and regular monitoring add multiple layers of protection without making website management complicated.</p>
            </div>
            <div class="clay-card p-8 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
                    <i class="fas fa-headset text-3xl text-blue-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Real Help, Whenever It Matters</h3>
                <p class="text-neutral-500 leading-relaxed font-medium text-sm">Get access to 24/7 technical support when you need help with hosting, migration, setup, or unexpected issues.</p>
            </div>
            <div class="clay-card p-8 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
                    <i class="fas fa-chart-line text-3xl text-orange-500"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Hosting That Grows With You</h3>
                <p class="text-neutral-500 leading-relaxed font-medium text-sm">Start with the resources your website needs today and move to more powerful hosting as traffic, applications, and business demands increase.</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. HOSTING SOLUTIONS GRID (Bento Box) -->
<section id="solutions" class="py-12 md:py-16 bg-white relative border-b border-gray-100">
    <div class="container max-w-screen-xl mx-auto px-4">
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins mb-4 text-center">Hosting Solutions for Every Website</h2>
        <p class="text-neutral-500 text-lg text-center max-w-3xl mx-auto mb-8 md:mb-10 font-medium">Whether it is a new website, growing business, online store, or resource-heavy application, CloudCareHost offers hosting solutions suited to different website requirements.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 [grid-auto-rows:minmax(0,auto)]">
            <!-- Shared Hosting (Large) -->
            <a href="<?php echo e(route('hosting.shared')); ?>" class="bento-card col-span-1 md:col-span-2 md:row-span-2 lg:row-span-2 group relative bg-gradient-to-br from-blue-50 to-white">
                <div class="bento-card-art bento-card-art--lg">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'shared-hosting','alt' => 'Shared hosting performance dashboard','class' => 'w-full h-full object-contain rounded-xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'shared-hosting','alt' => 'Shared hosting performance dashboard','class' => 'w-full h-full object-contain rounded-xl']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                </div>
                <div class="p-6 md:p-8 flex flex-col gap-6 relative z-10 min-h-[280px] lg:min-h-full">
                    <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center shadow-sm shrink-0">
                        <i class="fas fa-server text-blue-600 text-xl"></i>
                    </div>
                    <div class="flex-1 pr-0 sm:pr-28 md:pr-32 lg:pr-36">
                        <h3 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-3 font-poppins">Shared Hosting</h3>
                        <p class="text-neutral-500 font-medium text-base md:text-lg leading-relaxed">An affordable starting point for personal websites, blogs, portfolios, and small business websites that need reliable everyday hosting.</p>
                    </div>
                    <div class="font-bold text-blue-600 flex items-center gap-2 group-hover:gap-4 transition-all shrink-0">
                        Explore Shared Plans <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>
            
            <!-- WordPress Hosting -->
            <a href="<?php echo e(route('hosting.wordpress')); ?>" class="bento-card group relative bg-gradient-to-br from-[#0073AA]/10 to-white">
                <div class="bento-card-art">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'wordpress-hosting','alt' => 'WordPress hosting dashboard','class' => 'w-full h-full object-contain rounded-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wordpress-hosting','alt' => 'WordPress hosting dashboard','class' => 'w-full h-full object-contain rounded-lg']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                </div>
                <div class="p-6 flex flex-col gap-4 relative z-10">
                    <i class="fab fa-wordpress text-3xl text-[#0073AA] shrink-0"></i>
                    <div class="pr-0 sm:pr-24">
                        <h3 class="text-xl font-bold text-gray-900 font-poppins mb-2">WordPress Hosting</h3>
                        <p class="text-neutral-500 text-sm font-medium leading-relaxed">Optimized hosting for WordPress websites, offering a convenient environment for creating, managing, and growing content-driven websites.</p>
                    </div>
                </div>
            </a>

            <!-- Cloud Hosting -->
            <a href="<?php echo e(route('hosting.vps')); ?>" class="bento-card group relative bg-gradient-to-br from-sky-100/80 to-white">
                <div class="bento-card-art">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'cloud-hosting','alt' => 'Cloud hosting metrics dashboard','class' => 'w-full h-full object-contain rounded-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cloud-hosting','alt' => 'Cloud hosting metrics dashboard','class' => 'w-full h-full object-contain rounded-lg']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                </div>
                <div class="p-6 flex flex-col gap-4 relative z-10">
                    <div class="w-12 h-12 bg-sky-100 rounded-2xl flex items-center justify-center shrink-0">
                        <i class="fas fa-cloud text-sky-600 text-xl"></i>
                    </div>
                    <div class="pr-0 sm:pr-24">
                        <h3 class="text-xl font-bold text-gray-900 font-poppins mb-2">Cloud Hosting</h3>
                        <p class="text-neutral-500 text-sm font-medium leading-relaxed">Flexible cloud infrastructure for websites that need scalable resources, dependable performance, and room to handle changing demands.</p>
                    </div>
                    <div class="font-bold text-sky-600 flex items-center gap-2 group-hover:gap-3 transition-all shrink-0">
                        Explore Cloud Hosting <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>
            
            <!-- VPS Hosting -->
            <a href="<?php echo e(route('hosting.vps')); ?>" class="bento-card md:row-span-2 lg:row-span-2 group relative bg-gray-900 text-white border-gray-800">
                <div class="absolute inset-0 opacity-20 rounded-[2rem]" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.35' fill-rule='evenodd'%3E%3Cpath d='M0 40L40 0H20L0 20M40 40V20L20 40'/%3E%3C/g%3E%3C/svg%3E&quot;);"></div>
                <div class="bento-card-art opacity-60">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'vps-hosting','alt' => 'VPS resource usage dashboard','class' => 'w-full h-full object-contain rounded-xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'vps-hosting','alt' => 'VPS resource usage dashboard','class' => 'w-full h-full object-contain rounded-xl']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                </div>
                <div class="p-6 flex flex-col gap-5 relative z-10 min-h-[260px] lg:min-h-full">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                        <i class="fas fa-hdd text-white text-xl"></i>
                    </div>
                    <div class="flex-1 pr-0 sm:pr-24">
                        <h3 class="text-2xl font-bold text-white font-poppins mb-2">VPS Hosting</h3>
                        <p class="text-neutral-300 font-medium text-sm leading-relaxed">Get dedicated resources and greater control with VPS hosting designed for websites, applications, and projects that need more power.</p>
                    </div>
                    <div class="font-bold text-white flex items-center gap-2 shrink-0">
                        View Premium VPS <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>

            <!-- Reseller Hosting -->
            <a href="<?php echo e(route('hosting.reseller')); ?>" class="bento-card group relative bg-purple-50/50">
                <div class="bento-card-art">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'reseller-hosting','alt' => 'Reseller hosting panel dashboard','class' => 'w-full h-full object-contain rounded-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'reseller-hosting','alt' => 'Reseller hosting panel dashboard','class' => 'w-full h-full object-contain rounded-lg']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                </div>
                <div class="p-6 flex flex-col gap-4 relative z-10">
                    <i class="fas fa-users-cog text-3xl text-purple-600 shrink-0"></i>
                    <div class="pr-0 sm:pr-24">
                        <h3 class="text-xl font-bold text-gray-900 font-poppins mb-2">Reseller Hosting</h3>
                        <p class="text-neutral-500 text-sm font-medium leading-relaxed">Launch your own hosting business with reseller plans that let agencies, developers, and entrepreneurs manage hosting for multiple clients.</p>
                    </div>
                </div>
            </a>
            
            <!-- Dedicated Servers (Wide) -->
            <a href="<?php echo e(route('hosting.dedicated')); ?>" class="bento-card col-span-1 md:col-span-2 group relative bg-gradient-to-r from-orange-50 to-white">
                <div class="bento-card-art hidden sm:block">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'dedicated-hosting','alt' => 'Dedicated server metrics dashboard','class' => 'w-full h-full object-contain rounded-xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'dedicated-hosting','alt' => 'Dedicated server metrics dashboard','class' => 'w-full h-full object-contain rounded-xl']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                </div>
                <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center gap-5 relative z-10">
                    <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center shrink-0">
                        <i class="fas fa-microchip text-orange-600 text-2xl"></i>
                    </div>
                    <div class="flex-1 pr-0 sm:pr-28 md:pr-32">
                        <h3 class="text-2xl font-bold text-gray-900 font-poppins mb-2">Dedicated Servers</h3>
                        <p class="text-neutral-500 font-medium leading-relaxed">Get an entire physical server for demanding workloads, high-traffic websites, and applications that require dedicated computing resources.</p>
                    </div>
                </div>
            </a>
            
            <!-- Domain Registration -->
            <a href="<?php echo e(route('domain-name')); ?>" class="bento-card col-span-1 md:col-span-2 lg:col-span-1 group relative bg-teal-50/30">
                <div class="bento-card-art">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'domain','alt' => 'Domain registration dashboard','class' => 'w-full h-full object-contain rounded-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'domain','alt' => 'Domain registration dashboard','class' => 'w-full h-full object-contain rounded-lg']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
                </div>
                <div class="p-6 relative z-10">
                    <div class="pr-0 sm:pr-28">
                        <h3 class="text-2xl font-bold text-gray-900 font-poppins mb-2">Domain Registration</h3>
                        <p class="text-neutral-500 font-medium leading-relaxed">Find and register the right domain name for your brand, website, or project and establish a memorable identity online.</p>
                    </div>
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
                <h2 class="text-4xl md:text-5xl font-extrabold font-poppins leading-[1.2]">Built for Speed <br>from the <span class="text-blue-500">Ground Up</span></h2>
                <p class="text-neutral-400 text-xl font-medium leading-relaxed">
                    A fast website starts with the infrastructure behind it. CloudCareHost combines modern server technology, efficient caching, and optimized delivery to help websites load smoothly and respond quickly.
                </p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6 pt-6">
                    <div class="flex items-start gap-4">
                        <i class="fas fa-microchip text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">NVMe SSD Storage</h4>
                            <p class="text-neutral-500 text-sm mt-1">High-speed NVMe storage helps websites access files, databases, and application data quickly for responsive day-to-day performance.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fas fa-bolt text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">LiteSpeed Enterprise</h4>
                            <p class="text-neutral-500 text-sm mt-1">LiteSpeed Enterprise is built to handle web requests efficiently, helping websites deliver pages faster while managing heavy traffic more effectively.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fas fa-wifi text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">HTTP/3</h4>
                            <p class="text-neutral-500 text-sm mt-1">HTTP/3 uses a modern network protocol designed for faster and more reliable communication between browsers and web servers, particularly on variable connections.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fab fa-php text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">PHP 8.x</h4>
                            <p class="text-neutral-500 text-sm mt-1">Support for modern PHP versions gives compatible websites access to improved processing efficiency, security updates, and the latest PHP capabilities.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fas fa-database text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">Redis Cache</h4>
                            <p class="text-neutral-500 text-sm mt-1">Redis caching keeps frequently requested data readily available, reducing repeated processing and helping dynamic websites respond more efficiently.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fas fa-globe text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">CDN Integration</h4>
                            <p class="text-neutral-500 text-sm mt-1">CDN compatibility helps deliver website content from locations closer to visitors, reducing the distance data needs to travel and improving content delivery.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 sm:col-span-2">
                        <i class="fas fa-network-wired text-2xl text-blue-500 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-lg">Optimized Network</h4>
                            <p class="text-neutral-500 text-sm mt-1">A performance-focused network helps move website data efficiently between visitors and hosting infrastructure, supporting consistent access across different locations.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-center relative">
                <div class="clay-card p-3 w-full max-w-lg">
                    <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'hosting-hero','alt' => 'Web hosting performance dashboard','class' => 'w-full rounded-[1.75rem]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'hosting-hero','alt' => 'Web hosting performance dashboard','class' => 'w-full rounded-[1.75rem]']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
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
            <h2 class="text-3xl md:text-5xl font-black font-poppins uppercase tracking-widest text-orange-100">Security That Protects Your Business</h2>
            <p class="text-lg md:text-xl font-bold mt-4 max-w-3xl">Your website holds more than pages and files. It can carry customer information, business data, emails, and important account details. CloudCareHost brings multiple layers of protection together to help keep your website and hosting environment safer.</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#2563eb] transition-all hover:-translate-y-2 group">
                <i class="fas fa-lock text-4xl mb-4 text-gray-900 group-hover:text-blue-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Free SSL</h3>
                <p class="text-sm font-bold text-gray-700">Secure data exchanged between your website and visitors with SSL encryption, while giving visitors the familiar HTTPS connection they expect.</p>
            </div>
            
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#dc2626] transition-all hover:-translate-y-2 group">
                <i class="fas fa-spider text-4xl mb-4 text-gray-900 group-hover:text-red-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Malware Scanner</h3>
                <p class="text-sm font-bold text-gray-700">Regularly scan your hosting environment for suspicious files and potential malware, helping identify security concerns before they become bigger problems.</p>
            </div>
            
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#16a34a] transition-all hover:-translate-y-2 group">
                <i class="fas fa-filter text-4xl mb-4 text-gray-900 group-hover:text-green-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Web Application Firewall</h3>
                <p class="text-sm font-bold text-gray-700">A Web Application Firewall helps inspect incoming web traffic and filter suspicious requests before they reach your website or application.</p>
            </div>
            
            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#9333ea] transition-all hover:-translate-y-2 group">
                <i class="fas fa-shield-virus text-4xl mb-4 text-gray-900 group-hover:text-purple-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">DDoS Protection</h3>
                <p class="text-sm font-bold text-gray-700">Help keep your website accessible during unwanted traffic surges with protection designed to reduce the impact of distributed denial-of-service attacks.</p>
            </div>

            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#2563eb] transition-all hover:-translate-y-2 group">
                <i class="fas fa-history text-4xl mb-4 text-gray-900 group-hover:text-blue-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Daily Backups</h3>
                <p class="text-sm font-bold text-gray-700">Keep recent copies of important website data available for recovery, giving you an additional safety net when something goes wrong.</p>
            </div>

            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#16a34a] transition-all hover:-translate-y-2 group">
                <i class="fas fa-user-shield text-4xl mb-4 text-gray-900 group-hover:text-green-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Account Isolation</h3>
                <p class="text-sm font-bold text-gray-700">Separate hosting accounts help limit the impact of problems within one account, adding another layer of protection to the hosting environment.</p>
            </div>

            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#dc2626] transition-all hover:-translate-y-2 group">
                <i class="fas fa-envelope-open-text text-4xl mb-4 text-gray-900 group-hover:text-red-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">Secure Email</h3>
                <p class="text-sm font-bold text-gray-700">Protect business communication with secure email hosting designed to keep messages, accounts, and sensitive correspondence better protected during everyday use.</p>
            </div>

            <div class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_#000] hover:shadow-[12px_12px_0px_#9333ea] transition-all hover:-translate-y-2 group">
                <i class="fas fa-key text-4xl mb-4 text-gray-900 group-hover:text-purple-600"></i>
                <h3 class="text-xl font-black uppercase tracking-wide border-b-2 border-black pb-2 mb-3">2FA</h3>
                <p class="text-sm font-bold text-gray-700">Add an extra verification step to your account login, making it harder for unauthorized users to access your hosting account even if a password is exposed.</p>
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
                <p class="text-lg font-medium">Behind every website is an infrastructure that matters. CloudCareHost uses performance-focused hosting infrastructure designed to provide dependable resources, stable connectivity, and the foundation websites need to stay available.</p>
                
                <ul class="space-y-4 pt-4">
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-server text-blue-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Premium Data Centers</strong>
                            <span class="text-sm">Host websites on professionally managed data center infrastructure built to provide dependable server performance and reliable access to hosted services.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-building text-emerald-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Tier III Infrastructure</strong>
                            <span class="text-sm">Tier III data center infrastructure is designed with redundancy and maintainability in mind, helping keep critical systems available during maintenance and infrastructure changes.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-network-wired text-purple-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Redundant Network</strong>
                            <span class="text-sm">Network redundancy provides alternative paths for data traffic, helping maintain connectivity and reduce the impact of individual network component failures.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-microchip text-orange-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Enterprise Hardware</strong>
                            <span class="text-sm">Reliable server hardware provides the processing power, memory, and storage performance needed to support websites, applications, databases, and business workloads.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-plug text-emerald-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Multiple Power Sources</strong>
                            <span class="text-sm">Redundant power arrangements help protect critical hosting equipment against individual power-related disruptions and support continued operation of the infrastructure.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-check-circle text-blue-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">99.9% Uptime</strong>
                            <span class="text-sm">A 99.9% uptime commitment gives businesses a clear availability benchmark and reflects the importance of keeping websites accessible to their visitors.</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-4 bg-white p-4 rounded-xl border border-gray-200 shadow-sm transition-shadow">
                        <i class="fas fa-globe-americas text-sky-400 text-2xl w-8 text-center"></i>
                        <div>
                            <strong class="text-gray-900 block">Global Connectivity</strong>
                            <span class="text-sm">Well-connected hosting infrastructure helps websites serve visitors across different locations while providing dependable network access for everyday browsing and online services.</span>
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
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins mb-4 text-center">Hosting Solutions for Every Industry</h2>
        <p class="text-neutral-500 text-lg text-center max-w-3xl mx-auto mb-8 md:mb-10 font-medium">Different websites come with different demands. CloudCareHost provides hosting options that can support everything from simple business websites to growing online stores, professional projects, and resource-intensive applications.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-store text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Small Businesses</h3>
                <p class="text-neutral-500 font-medium">Give your business a dependable online presence with hosting suited to company websites, service pages, contact forms, and everyday business needs.</p>
            </div>
            
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Online Stores</h3>
                <p class="text-neutral-500 font-medium">Support ecommerce websites with hosting resources designed to handle product pages, customer visits, transactions, and the activity that comes with an online store.</p>
            </div>
            
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-pen-nib text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Bloggers &amp; Creators</h3>
                <p class="text-neutral-500 font-medium">Create a reliable home for blogs, portfolios, publications, and personal projects with hosting that gives content creators room to build their audience.</p>
            </div>

            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-code text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Agencies &amp; Developers</h3>
                <p class="text-neutral-500 font-medium">Manage websites and client projects with flexible hosting options that provide the resources and control needed for development and ongoing maintenance.</p>
            </div>

            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-lightbulb text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Startups</h3>
                <p class="text-neutral-500 font-medium">Build your digital presence on hosting that can adapt as your website, applications, traffic, and business requirements begin to expand.</p>
            </div>
            
            <div class="neumorphic p-8 flex flex-col items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-sky-500 to-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-poppins text-gray-900">Growing Websites</h3>
                <p class="text-neutral-500 font-medium">Move beyond basic hosting when your website needs additional resources, stronger performance, or greater control to support its next stage of growth.</p>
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
                    <h2 class="text-4xl md:text-5xl font-extrabold font-poppins leading-[1.2]">Free WordPress Migration</h2>
                    <p class="text-neutral-400 text-lg max-w-lg mx-auto md:mx-0 font-medium pb-2">
                        Moving your WordPress website to a new host does not have to be complicated. CloudCareHost handles the migration carefully, from transferring your files and database to checking your website before the final switch.
                    </p>
                    <ul class="text-neutral-300 text-sm space-y-2 max-w-lg mx-auto md:mx-0 text-left md:text-left">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-sky-400"></i> Complete file &amp; database transfer</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-sky-400"></i> WordPress setup &amp; configuration</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-sky-400"></i> Post-migration testing</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-sky-400"></i> Minimal disruption during the switch</li>
                    </ul>
                    <a href="<?php echo e(route('website-migration')); ?>" class="inline-block px-8 py-4 rounded-xl font-bold bg-primary hover:bg-primary-hover text-white transition-colors shadow-lg mt-4">
                        Migrate Your Website
                    </a>
                </div>
                
                <div class="flex-shrink-0 w-full max-w-xs md:max-w-sm">
                    <div class="rounded-[1.75rem] p-3 bg-white shadow-xl">
                        <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'migration','alt' => 'Website migration progress dashboard','class' => 'w-full rounded-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'migration','alt' => 'Website migration progress dashboard','class' => 'w-full rounded-2xl']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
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
            <h2 class="text-4xl font-extrabold text-gray-900 font-poppins mb-4">Hosting Features at a Glance</h2>
            <p class="text-neutral-500 text-lg font-medium max-w-2xl mx-auto">See what comes with CloudCareHost hosting and how each feature supports a faster, safer, and easier website management experience.</p>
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
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">NVMe SSD Storage</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Standard SATA/SSD</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 text-gray-900 font-bold">Fast NVMe storage helps websites access files and data quickly for smoother performance.</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">LiteSpeed</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Apache / Nginx</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 text-gray-900 font-bold">LiteSpeed web server technology helps process requests efficiently and deliver website content faster.</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Free SSL</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Paid Add-ons</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 font-bold text-emerald-600">Free SSL encrypts visitor connections and helps keep website data protected over HTTPS.</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Daily Backup</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Weekly / Manual</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 font-bold text-emerald-600">Daily backups create recent copies of website data for added recovery and peace of mind.</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Malware Protection</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Limited / Optional</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 font-bold text-emerald-600">Malware protection helps detect and reduce common threats that can put website files at risk.</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">Free Migration</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Time-consuming DIY</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 font-bold text-emerald-600">Free migration assistance makes moving an existing website to CloudCareHost simpler and less stressful.</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-b border-r border-gray-100 text-gray-700">24/7 Support</td>
                            <td class="p-5 text-center border-b border-r border-gray-100 text-neutral-400">Limited Hours</td>
                            <td class="p-5 text-center border-b border-blue-50 bg-blue-50/50 text-gray-900 font-bold">24/7 support gives customers access to technical assistance whenever hosting issues need attention.</td>
                        </tr>
                        <tr>
                            <td class="p-5 border-r border-gray-100 text-gray-700">One-Click Apps</td>
                            <td class="p-5 text-center border-r border-gray-100 text-neutral-400">Manual Setup</td>
                            <td class="p-5 text-center bg-blue-50/50 text-gray-900 font-bold">One-click app installation makes it easier to deploy popular applications without complicated manual setup.</td>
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
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Trusted by Businesses Worldwide</h2>
        <p class="text-neutral-500 text-lg mt-4 max-w-2xl mx-auto">From new websites to growing online businesses, customers choose CloudCareHost for dependable hosting, responsive support, and a hosting experience built around their needs.</p>
        <h3 class="text-2xl font-bold text-gray-900 font-poppins mt-8">What Our Customers Say</h3>
        <p class="text-neutral-400 text-base mt-2 max-w-2xl mx-auto">Real experiences from website owners, businesses, developers, and teams who trust CloudCareHost to host their websites and online projects.</p>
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
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-sky-500 to-sky-300"></div>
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
                                <?php if (isset($component)) { $__componentOriginal06a347f940e5db96463c78c90b7ebca1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal06a347f940e5db96463c78c90b7ebca1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.vector-illustration','data' => ['name' => 'support-agent','alt' => 'CloudCareHost support agent','class' => 'w-12 h-12 rounded-full border-2 border-white shadow-sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('vector-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'support-agent','alt' => 'CloudCareHost support agent','class' => 'w-12 h-12 rounded-full border-2 border-white shadow-sm']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $attributes = $__attributesOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__attributesOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal06a347f940e5db96463c78c90b7ebca1)): ?>
<?php $component = $__componentOriginal06a347f940e5db96463c78c90b7ebca1; ?>
<?php unset($__componentOriginal06a347f940e5db96463c78c90b7ebca1); ?>
<?php endif; ?>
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
        <div class="text-center max-w-3xl mx-auto mb-10">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 font-poppins mb-4">Growing With Websites Around the World</h2>
            <p class="text-neutral-500 font-medium">Good hosting is measured by more than server specifications. It is about the websites hosted, customers supported, and trust built over time. Here are a few numbers that show the reach of CloudCareHost.</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8 divide-x divide-gray-200">
            <div class="text-center px-4">
                <div class="text-3xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-200 mb-2 font-poppins">5,000+</div>
                <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Websites Hosted</div>
                <p class="text-xs text-neutral-400 mt-2 hidden md:block">Thousands of websites rely on CloudCareHost to keep their online presence up and running.</p>
            </div>
            <div class="text-center px-4">
                <div class="text-3xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-emerald-200 mb-2 font-poppins">99.9%</div>
                <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Uptime</div>
                <p class="text-xs text-neutral-400 mt-2 hidden md:block">A strong uptime record helps businesses keep their websites available when customers come looking for them.</p>
            </div>
            <div class="text-center px-4">
                <div class="text-3xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-sky-500 to-sky-200 mb-2 font-poppins">24/7</div>
                <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Support</div>
                <p class="text-xs text-neutral-400 mt-2 hidden md:block">Hosting does not follow a 9-to-5 schedule, which is why technical assistance is available around the clock.</p>
            </div>
            <div class="text-center px-4">
                <div class="text-3xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-orange-200 mb-2 font-poppins">15+</div>
                <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Hosting Solutions</div>
                <p class="text-xs text-neutral-400 mt-2 hidden md:block">From shared hosting to VPS, cloud, dedicated, and reseller solutions, customers have options for different website needs.</p>
            </div>
            <div class="text-center px-4 col-span-2 md:col-span-1">
                <div class="text-3xl md:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-purple-200 mb-2 font-poppins">10+</div>
                <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Countries Served</div>
                <p class="text-xs text-neutral-400 mt-2 hidden md:block">CloudCareHost supports website owners and businesses across multiple countries, bringing its hosting services to a growing global audience.</p>
            </div>
        </div>
    </div>
</section>

<!-- 16. FAQ SECTION (Clean Minimalist Accordion) -->
<section class="py-12 md:py-16 bg-white border-b border-gray-100">
    <div class="container max-w-screen-md mx-auto px-4">
        <div class="text-center mb-8 md:mb-10 space-y-4">
            <h2 class="text-4xl font-extrabold text-gray-900 font-poppins">Frequently Asked Questions About CloudCareHost Hosting</h2>
        </div>
        
        <div class="space-y-4">
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Which hosting should I choose for my website?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    The right hosting depends on your website's size, traffic, technical requirements, and expected growth. Shared hosting suits smaller websites, while WordPress, VPS, cloud, and dedicated hosting provide different levels of performance, resources, and control.
                </div>
            </div>
            
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Does CloudCareHost provide free website migration?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Yes, CloudCareHost offers free migration assistance for eligible websites. The migration team can help transfer your website and hosting data to CloudCareHost and check the setup before the final switch.
                </div>
            </div>
            
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Is SSL included with CloudCareHost hosting?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Yes, SSL is included with eligible CloudCareHost hosting plans. An SSL certificate encrypts the connection between your website and visitors and enables HTTPS, helping protect information exchanged through your website.
                </div>
            </div>
            
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Can I upgrade my hosting plan later?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Yes, you can upgrade your hosting as your website grows. Moving to a plan with more resources can provide additional capacity when your traffic, applications, storage requirements, or overall hosting needs increase.
                </div>
            </div>
            
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">Do you support WordPress websites?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Yes, CloudCareHost supports WordPress websites and offers WordPress hosting designed for users who want a hosting environment suited to running and managing WordPress.
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
                <button class="faq-toggle w-full px-6 py-5 flex justify-between items-center text-left focus:outline-none">
                    <span class="font-bold text-gray-900 text-lg">What is the difference between VPS and shared hosting?</span>
                    <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6 text-neutral-500 leading-relaxed font-medium">
                    Shared hosting places multiple websites on the same server environment, making it suitable for many smaller websites. VPS hosting provides dedicated portions of server resources and greater control, making it a better fit for websites with higher resource requirements or specific technical needs.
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