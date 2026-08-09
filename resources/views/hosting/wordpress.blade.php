<x-hosting-layout title="Managed WordPress Hosting That Just Works"
    description="Fast, secure WordPress hosting with the technical work handled for you. CloudCareHost keeps your website optimized, protected, updated, and ready for your visitors.">
    
    @section('title', 'Managed WordPress Hosting That Just Works | CloudCareHost')
    @section('meta_description', 'Fast, secure WordPress hosting with the technical work handled for you. CloudCareHost keeps your website optimized, protected, updated, and ready for your visitors.')
    @section('meta_keywords', 'managed wordpress hosting, fast wordpress hosting, secure wordpress, woocommerce hosting, cloudcarehost')

    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #050505; color: #f3f4f6; }
        
        .gradient-text {
            background: linear-gradient(135deg, #a855f7, #d8b4fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-accent {
            background: linear-gradient(to right, rgba(168, 85, 247, 0.05), transparent);
            border-left: 4px solid #a855f7;
        }
        
        .hover-lift { transition: transform 0.3s ease; }
        .hover-lift:hover { transform: translateY(-5px); }

        .pricing-card {
            background: rgba(168, 85, 247, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(168, 85, 247, 0.15);
            transition: all 0.3s ease;
        }
        .pricing-card:hover {
            border-color: rgba(168, 85, 247, 0.4);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            transform: translateY(-5px);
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
            color: #a855f7;
            font-weight: bold;
        }

        .blob-1 { position: absolute; top: 10%; right: 5%; width: 300px; height: 300px; background: rgba(168, 85, 247, 0.1); filter: blur(80px); border-radius: 50%; z-index: -1; }
        .blob-2 { position: absolute; bottom: 10%; left: -5%; width: 400px; height: 400px; background: rgba(139, 92, 246, 0.05); filter: blur(100px); border-radius: 50%; z-index: -1; }
    </style>

    @php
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
    @endphp

    <div class="blob-1"></div>
    <div class="blob-2"></div>

    <!-- 1. Hero Section -->
    <section class="bg-black pt-24 pb-16 relative overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl lg:text-5xl font-bold font-montserrat mb-6 text-white leading-tight">
                    <span class="gradient-text">Managed WordPress Hosting</span> That Just Works
                </h1>
                <p class="text-xl text-gray-400 mb-8 leading-relaxed">
                    Fast, secure WordPress hosting with the technical work handled for you. CloudCareHost keeps your website optimized, protected, updated, and ready for your visitors.
                </p>
                
                <ul class="feature-list text-gray-300 mb-8 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                    <li>Fully Managed WordPress</li>
                    <li>Free SSL & Daily Backups</li>
                    <li>Performance-Optimised Servers</li>
                    <li>Expert WordPress Support</li>
                </ul>

                @if($startingPrice !== null)
                    <div class="mb-8">
                        <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
                        <div class="text-4xl font-extrabold text-white font-montserrat">
                            {{$currencyPrefix}}{{ number_format($startingPrice, 2) }}<span class="text-lg text-gray-500 font-normal">/mo</span>
                        </div>
                    </div>
                @endif
                
                <div class="flex flex-col sm:flex-row gap-4 items-center">
                    <a href="#plansData" class="inline-block bg-purple-600 hover:bg-purple-500 text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(168,85,247,0.3)] hover:shadow-[0_0_30px_rgba(168,85,247,0.6)] text-center w-full sm:w-auto">
                        Get Started Now
                    </a>
                    <span class="text-sm text-gray-400"><i class="fas fa-check-circle text-green-500 mr-2"></i> Trusted by Businesses, Agencies & Developers</span>
                </div>
            </div>
            
            <div class="relative hidden lg:flex justify-center items-center">
                <div class="absolute inset-0 bg-purple-500/10 blur-[80px] rounded-full"></div>
                <img src="{{ asset('images/wordpress_hero.png') }}" onerror="this.src='https://illustrations.popsy.co/amber/freelancer.svg'" alt="WordPress Hosting" class="relative z-10 w-full max-w-lg object-contain filter drop-shadow-[0_0_30px_rgba(168,85,247,0.2)] hover-lift">
            </div>
        </div>
    </section>

    <!-- 2. Built-in reliability Section -->
    <section class="bg-black py-16 relative z-10 border-y border-purple-500/10">
        <div class="container mx-auto px-4 max-w-screen-xl">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <p class="text-lg text-gray-300 leading-relaxed">Your WordPress website deserves hosting you can rely on every day. CloudCareHost combines dependable infrastructure, proactive management, and responsive support to keep websites running smoothly as they grow.</p>
                <h3 class="text-2xl font-bold mt-6 text-white">Built-in reliability:</h3>
            </div>
            <div class="flex flex-wrap justify-center gap-6 md:gap-10 text-center text-sm md:text-base">
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-shield-alt"></i></div><span class="font-bold text-white">99.9% Uptime</span><span class="text-xs text-gray-500">Keep your website available when visitors need it.</span></div>
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-lock"></i></div><span class="font-bold text-white">Free SSL</span><span class="text-xs text-gray-500">Protect visitor data with encrypted connections.</span></div>
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-hdd"></i></div><span class="font-bold text-white">NVMe SSD Storage</span><span class="text-xs text-gray-500">Faster storage for responsive website performance.</span></div>
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-bolt"></i></div><span class="font-bold text-white">LiteSpeed Web Server</span><span class="text-xs text-gray-500">Optimized web delivery for quicker page loads.</span></div>
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-sync"></i></div><span class="font-bold text-white">Daily Backups</span><span class="text-xs text-gray-500">Keep recent copies of your website available when needed.</span></div>
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-headset"></i></div><span class="font-bold text-white">24/7 Support</span><span class="text-xs text-gray-500">Get help whenever a hosting issue needs attention.</span></div>
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-exchange-alt"></i></div><span class="font-bold text-white">Free Migration</span><span class="text-xs text-gray-500">Move your existing WordPress website without the usual hassle.</span></div>
                <div class="flex flex-col items-center gap-3 w-40 hover-lift"><div class="w-12 h-12 bg-purple-900/30 rounded-full flex items-center justify-center text-purple-500 text-xl border border-purple-500/20"><i class="fas fa-shield-virus"></i></div><span class="font-bold text-white">Security Protection</span><span class="text-xs text-gray-500">Multiple safeguards help keep your website and data protected.</span></div>
            </div>
        </div>
    </section>

    <!-- 3. Plans Section -->
    <section id="plansData" class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat mb-4 text-white">Choose the Right Managed WordPress Hosting Plan</h2>
                <p class="text-gray-400 max-w-3xl mx-auto text-lg">Whether you’re launching a new website or managing an established business, there’s a plan to match your needs. Pick the resources you need today and scale comfortably as your website grows.</p>
            </div>

            <div class="flex justify-center mb-12">
                <div class="bg-white/5 p-1.5 rounded-xl border border-white/10 inline-flex flex-wrap justify-center gap-1 shadow-lg backdrop-blur-md">
                    <button data-period="monthly" class="billing-btn bg-purple-600 text-white px-6 py-2.5 rounded-lg font-medium transition-all">1 Month</button>
                    <button data-period="annually" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all relative">
                        12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>
                    </button>
                    <button data-period="biennially" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">24 Months</button>
                    <button data-period="triennially" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">36 Months</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($data as $plan)
                    <div class="pricing-card rounded-2xl overflow-hidden flex flex-col" data-plan="{{$plan->slug2}}">
                        @if($loop->index == 1)
                            <div class="text-center py-2 text-xs font-bold text-white uppercase tracking-wider bg-purple-600">
                                Recommended
                            </div>
                        @endif
                        <div class="p-8 flex-grow flex flex-col">
                            <h3 class="text-2xl font-bold mb-4 text-white">{{$plan->name}}</h3>
                            
                            <div class="mb-6 min-h-[90px]">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-gray-400 font-medium text-lg curr-symbol">{{$plan->usd_prefix}}</span>
                                    <span class="text-5xl font-extrabold text-white plan-price" 
                                        data-monthly="{{$plan->usd_monthly}}"
                                        data-quarterly="{{$plan->usd_quarterly ?? ''}}"
                                        data-semiannually="{{$plan->usd_semiannually ?? ''}}"
                                        data-annually="{{$plan->usd_annually}}"
                                        data-biennially="{{$plan->usd_biennially}}"
                                        data-triennially="{{$plan->usd_triennially ?? ''}}"
                                        data-curr="{{$plan->usd_prefix}}">
                                        {{$plan->usd_monthly}}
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
                                @php $features = json_decode($plan->features_json); @endphp
                                @if($features)
                                    @foreach($features as $feature) <li>{{$feature}}</li> @endforeach
                                @endif
                            </ul>
                            
                            <a href="{{$plan->product_url}}" class="block w-full text-center py-3.5 px-4 rounded-xl font-bold transition-all border border-purple-500 text-purple-500 hover:bg-purple-500 hover:text-white mt-auto">
                                Select Plan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. What Is Managed WordPress Hosting? -->
    <section class="bg-black py-20 relative z-10 border-y border-purple-500/10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-12 items-center">
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold font-montserrat text-white mb-6">What Is Managed WordPress Hosting?</h2>
                    <p class="text-gray-400 text-lg leading-relaxed mb-6">
                        Managed WordPress hosting is a hosting service where the provider takes care of the technical side of running a WordPress website. This can include updates, security, backups, performance monitoring, and server maintenance.
                    </p>
                    <p class="text-gray-400 text-lg leading-relaxed">
                        Instead of handling these tasks yourself, you get a managed environment designed to keep your website secure, stable, and running smoothly.
                    </p>
                </div>
                <div class="md:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 rounded-xl p-6 hover-lift">
                        <div class="w-12 h-12 bg-purple-900/30 text-purple-500 flex items-center justify-center rounded-lg mb-4 text-xl"><i class="fas fa-tools"></i></div>
                        <h4 class="font-bold text-white mb-2">Less Technical Work</h4>
                        <p class="text-sm text-gray-400">Forget spending hours on routine hosting tasks. Your WordPress environment is managed for you, leaving more time for your actual business.</p>
                    </div>
                    <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 rounded-xl p-6 hover-lift">
                        <div class="w-12 h-12 bg-purple-900/30 text-purple-500 flex items-center justify-center rounded-lg mb-4 text-xl"><i class="fas fa-rocket"></i></div>
                        <h4 class="font-bold text-white mb-2">Faster Performance</h4>
                        <p class="text-sm text-gray-400">Get a hosting environment built for WordPress with NVMe SSD storage and LiteSpeed Web Server technology for a responsive website.</p>
                    </div>
                    <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 rounded-xl p-6 hover-lift">
                        <div class="w-12 h-12 bg-purple-900/30 text-purple-500 flex items-center justify-center rounded-lg mb-4 text-xl"><i class="fas fa-shield-virus"></i></div>
                        <h4 class="font-bold text-white mb-2">Security & Backups</h4>
                        <p class="text-sm text-gray-400">Keep your website protected with SSL, security-focused infrastructure, and regular backups that give you a reliable recovery option.</p>
                    </div>
                    <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 rounded-xl p-6 hover-lift">
                        <div class="w-12 h-12 bg-purple-900/30 text-purple-500 flex items-center justify-center rounded-lg mb-4 text-xl"><i class="fas fa-headset"></i></div>
                        <h4 class="font-bold text-white mb-2">Expert Support</h4>
                        <p class="text-sm text-gray-400">When something goes wrong, you do not have to figure it out alone. Get help from a team that understands WordPress hosting.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Businesses Prefer & Why CloudCareHost -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">Why Choose Managed WordPress Hosting?</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">Your website needs more than server space. Managed WordPress hosting takes care of the technical work behind the scenes, so you can focus on running your website and growing your business.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <div class="bg-gradient-to-b from-purple-900/10 to-black/40 backdrop-blur-lg border border-purple-500/10 p-8 rounded-2xl text-center hover-lift">
                    <div class="w-16 h-16 bg-purple-900/20 text-purple-400 flex items-center justify-center rounded-full mx-auto mb-6 text-2xl border border-purple-500/20"><i class="fas fa-bullseye"></i></div>
                    <h3 class="text-xl font-bold text-white mb-3">More Focus</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Spend less time managing servers and more time working on your website, customers, and growth.</p>
                </div>
                <div class="bg-gradient-to-b from-purple-900/10 to-black/40 backdrop-blur-lg border border-purple-500/10 p-8 rounded-2xl text-center hover-lift">
                    <div class="w-16 h-16 bg-purple-900/20 text-purple-400 flex items-center justify-center rounded-full mx-auto mb-6 text-2xl border border-purple-500/20"><i class="fas fa-wrench"></i></div>
                    <h3 class="text-xl font-bold text-white mb-3">Less Maintenance</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Routine hosting responsibilities are handled for you instead of becoming another task on your list.</p>
                </div>
                <div class="bg-gradient-to-b from-purple-900/10 to-black/40 backdrop-blur-lg border border-purple-500/10 p-8 rounded-2xl text-center hover-lift">
                    <div class="w-16 h-16 bg-purple-900/20 text-purple-400 flex items-center justify-center rounded-full mx-auto mb-6 text-2xl border border-purple-500/20"><i class="fas fa-peace"></i></div>
                    <h3 class="text-xl font-bold text-white mb-3">Greater Peace of Mind</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Know that your website has backups, security measures, performance-focused infrastructure, and support behind it.</p>
                </div>
            </div>

            <div class="bg-purple-900/10 border border-purple-500/20 rounded-3xl p-10 text-center max-w-4xl mx-auto">
                <h3 class="text-2xl font-bold text-white mb-4">Why CloudCareHost?</h3>
                <p class="text-gray-300 text-lg leading-relaxed">CloudCareHost combines managed WordPress hosting, reliable infrastructure, security, backups, migration assistance, and 24/7 support in one simple hosting solution. You get the freedom of WordPress without having to manage every technical detail behind your website.</p>
            </div>
        </div>
    </section>

    <!-- 6. How Managed WordPress Hosting Works -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center font-montserrat text-white">How Managed WordPress Hosting Works</h2>
            <p class="text-gray-400 text-center text-lg mb-12">Getting started is simple. Choose your plan, launch your WordPress website, and let CloudCareHost take care of the technical work behind it.</p>
            
            <div class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-800 before:to-transparent">
                
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-purple-600 text-white shadow shadow-purple-500/50 flex-shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                        <span class="font-bold">01</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-purple-900/5 backdrop-blur-lg p-6 rounded-2xl border border-purple-500/10 shadow-xl group-hover:border-purple-500/30 transition-colors">
                        <h3 class="font-bold text-white text-lg mb-2">Choose Your Plan</h3>
                        <p class="text-sm text-gray-400">Pick a Managed WordPress Hosting plan with the resources that fit your website.</p>
                    </div>
                </div>

                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-purple-600 text-white shadow shadow-purple-500/50 flex-shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                        <span class="font-bold">02</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-purple-900/5 backdrop-blur-lg p-6 rounded-2xl border border-purple-500/10 shadow-xl group-hover:border-purple-500/30 transition-colors">
                        <h3 class="font-bold text-white text-lg mb-2">Install WordPress</h3>
                        <p class="text-sm text-gray-400">Get your WordPress website up and running without dealing with complicated server setup.</p>
                    </div>
                </div>

                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-purple-600 text-white shadow shadow-purple-500/50 flex-shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                        <span class="font-bold">03</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-purple-900/5 backdrop-blur-lg p-6 rounded-2xl border border-purple-500/10 shadow-xl group-hover:border-purple-500/30 transition-colors">
                        <h3 class="font-bold text-white text-lg mb-2">We Handle the Technical Work</h3>
                        <p class="text-sm text-gray-400">CloudCareHost helps manage updates, security, backups, performance, and routine hosting tasks.</p>
                    </div>
                </div>

                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-black bg-purple-600 text-white shadow shadow-purple-500/50 flex-shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                        <span class="font-bold">04</span>
                    </div>
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-purple-900/5 backdrop-blur-lg p-6 rounded-2xl border border-purple-500/10 shadow-xl group-hover:border-purple-500/30 transition-colors">
                        <h3 class="font-bold text-white text-lg mb-2">Focus on Your Website</h3>
                        <p class="text-sm text-gray-400">Spend your time creating, selling, publishing, and growing while your hosting is managed in the background.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Why Choose CloudCareHost (Detailed) -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">Why Choose CloudCareHost?</h2>
                <p class="text-gray-400 text-lg max-w-3xl mx-auto">Choosing a WordPress host is about more than comparing storage, bandwidth, and monthly prices. The real difference shows up when your website is busy, something needs fixing, or you need help making the right hosting decision.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="border border-purple-500/10 bg-black rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i class="fab fa-wordpress text-4xl text-purple-500 mb-6 group-hover:text-white transition-colors"></i>
                    <h3 class="text-xl font-bold text-white mb-3">WordPress-Focused Hosting</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">CloudCareHost provides hosting specifically suited to WordPress websites, with an environment designed around the way WordPress sites are built, managed, and used.</p>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i class="fas fa-tachometer-alt text-4xl text-purple-500 mb-6 group-hover:text-white transition-colors"></i>
                    <h3 class="text-xl font-bold text-white mb-3">Performance You Can Rely On</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Your hosting infrastructure matters. CloudCareHost uses NVMe SSD storage and LiteSpeed Web Server technology to provide a responsive environment for websites where speed and smooth performance matter.</p>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i class="fas fa-shield-alt text-4xl text-purple-500 mb-6 group-hover:text-white transition-colors"></i>
                    <h3 class="text-xl font-bold text-white mb-3">Security Built Into the Hosting</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Security should not be something you think about only after a problem occurs. CloudCareHost combines SSL, backups, and security-focused hosting practices to help keep WordPress websites protected.</p>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i class="fas fa-headset text-4xl text-purple-500 mb-6 group-hover:text-white transition-colors"></i>
                    <h3 class="text-xl font-bold text-white mb-3">Support From Real People</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">When you need help, you should not have to search through endless documentation before getting an answer. CloudCareHost provides 24/7 support to help customers deal with hosting and website-related issues.</p>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i class="fas fa-chart-line text-4xl text-purple-500 mb-6 group-hover:text-white transition-colors"></i>
                    <h3 class="text-xl font-bold text-white mb-3">Reliable Hosting for Growing Websites</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">A website can start small and become an important part of a business. CloudCareHost provides the infrastructure and hosting resources needed to support that growth without making the setup unnecessarily complicated.</p>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-2xl p-8 hover:-translate-y-2 transition-transform duration-300 group">
                    <i class="fas fa-handshake text-4xl text-purple-500 mb-6 group-hover:text-white transition-colors"></i>
                    <h3 class="text-xl font-bold text-white mb-3">A Hosting Partner, Not Just a Server</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">CloudCareHost aims to make hosting easier to manage from day one. From free website migration to managed WordPress services and ongoing support, the focus is on giving website owners a dependable place to host, manage, and grow their WordPress websites.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Everything Your WordPress Website Needs -->
    <section class="bg-black py-20 relative z-10 border-t border-purple-500/10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold font-montserrat text-white mb-4">Everything Your WordPress Website Needs</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">Good hosting is not just about having more features. What matters is how those features work together to make your website faster, safer, easier to manage, and more dependable.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Items based on user content -->
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl flex gap-4 hover-lift">
                    <div class="text-purple-500 text-3xl"><i class="fas fa-bolt"></i></div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Lightning-Fast Website Performance</h4>
                        <p class="text-xs text-purple-400 mb-2 font-mono">LiteSpeed Web Server & NVMe SSD Storage</p>
                        <p class="text-sm text-gray-400">Give your WordPress website a faster foundation with high-speed NVMe storage and LiteSpeed technology. Together, they help pages load quickly and keep the website responsive.</p>
                    </div>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl flex gap-4 hover-lift">
                    <div class="text-purple-500 text-3xl"><i class="fas fa-shield-virus"></i></div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Advanced Security & Data Protection</h4>
                        <p class="text-xs text-purple-400 mb-2 font-mono">Free SSL & Malware Protection</p>
                        <p class="text-sm text-gray-400">Protect your website and visitor connections with SSL and security measures designed to help detect and prevent common threats before they become bigger problems.</p>
                    </div>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl flex gap-4 hover-lift">
                    <div class="text-purple-500 text-3xl"><i class="fas fa-history"></i></div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Reliable Backups & Easy Recovery</h4>
                        <p class="text-xs text-purple-400 mb-2 font-mono">Daily Backups</p>
                        <p class="text-sm text-gray-400">Keep recent copies of your website available when you need them. Daily backups provide an extra layer of protection against accidental changes, failed updates, or unexpected website issues.</p>
                    </div>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl flex gap-4 hover-lift">
                    <div class="text-purple-500 text-3xl"><i class="fas fa-globe"></i></div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Faster Content Delivery</h4>
                        <p class="text-xs text-purple-400 mb-2 font-mono">CDN & HTTP/3</p>
                        <p class="text-sm text-gray-400">Deliver website content more efficiently to visitors across different locations. CDN support and modern HTTP/3 technology help improve connection speed and overall browsing performance.</p>
                    </div>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl flex gap-4 hover-lift">
                    <div class="text-purple-500 text-3xl"><i class="fas fa-microchip"></i></div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Smarter Performance Optimisation</h4>
                        <p class="text-xs text-purple-400 mb-2 font-mono">Redis & Object Cache</p>
                        <p class="text-sm text-gray-400">Reduce unnecessary database work and speed up repeated requests with advanced caching. Redis and object caching can help WordPress websites respond more efficiently.</p>
                    </div>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl flex gap-4 hover-lift">
                    <div class="text-purple-500 text-3xl"><i class="fas fa-code"></i></div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Modern Development Environment</h4>
                        <p class="text-xs text-purple-400 mb-2 font-mono">PHP 8.x & MariaDB/MySQL</p>
                        <p class="text-sm text-gray-400">Run your WordPress website on a modern software stack with current PHP support and reliable database technologies. This gives developers a solid environment for building and maintaining WordPress websites.</p>
                    </div>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl flex gap-4 hover-lift lg:col-span-3">
                    <div class="text-purple-500 text-3xl"><i class="fas fa-cogs"></i></div>
                    <div>
                        <h4 class="font-bold text-white mb-1">Simple Website Management</h4>
                        <p class="text-xs text-purple-400 mb-2 font-mono">cPanel/Plesk & WordPress Management Tools</p>
                        <p class="text-sm text-gray-400">Manage important hosting and website tasks from a familiar control panel. Make everyday administration easier without having to work directly with complex server configurations.</p>
                    </div>
                </div>
            </div>
            <div class="mt-10 text-center">
                <h4 class="text-xl font-bold text-white mb-2">Built for Reliable Website Delivery</h4>
                <p class="text-gray-400">From storing your website data to delivering pages to visitors, each part of the hosting environment works toward the same goal: a WordPress website that stays fast, accessible, and easier to manage.</p>
            </div>
        </div>
    </section>

    <!-- 9. Managed vs Shared -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-lg mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center font-montserrat text-white">Managed WordPress Hosting vs Shared Hosting</h2>
            <p class="text-gray-400 text-center mb-10 max-w-3xl mx-auto">Shared hosting can be a sensible choice for smaller websites with basic requirements. Managed WordPress hosting is a better fit when you want more hands-off management, WordPress-focused performance, and ongoing technical support.</p>
            <div class="overflow-x-auto rounded-2xl border border-purple-500/10">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="text-xs text-white uppercase bg-purple-900/10 backdrop-blur-md">
                        <tr>
                            <th class="px-6 py-4 font-bold">Feature</th>
                            <th class="px-6 py-4 font-bold bg-purple-900/5 backdrop-blur-lg">Shared Hosting</th>
                            <th class="px-6 py-4 font-bold bg-purple-900/20 text-purple-300">Managed WordPress Hosting</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 bg-black">
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">WordPress Management</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Usually managed by the website owner</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">WordPress-focused management & maintenance</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Performance</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Resources shared between multiple websites</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Resources & environment optimised for WordPress</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Server Environment</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">General-purpose hosting environment</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Tuned specifically for WordPress workloads</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Security</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Basic security features</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Managed security measures & proactive protection</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Backups</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Depends on the hosting plan</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Regular managed backups</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Updates</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Usually handled by the website owner</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">WordPress updates can be handled for you</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Caching</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Basic or plan-dependent caching</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Advanced caching options available</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Technical Support</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">General hosting support</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">WordPress-focused hosting assistance</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Scalability</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Best for smaller, lower-traffic websites</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Better suited to growing WordPress websites</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Ease of Management</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">More hands-on management</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Less technical work for the website owner</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-white font-medium">Best For</td>
                            <td class="px-6 py-4 bg-purple-900/5 backdrop-blur-lg">Personal sites, blogs & smaller websites</td>
                            <td class="px-6 py-4 bg-purple-900/10 font-bold text-purple-400">Businesses, agencies, stores & growing websites</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 10. Performance Optimisation & 11. Security -->
    <section class="bg-black py-20 relative z-10 border-t border-purple-500/10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Performance -->
                <div>
                    <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">Performance Optimisation for Faster WordPress Websites</h2>
                    <p class="text-gray-400 mb-8 leading-relaxed">A fast website feels better to use and gives visitors less reason to leave. CloudCareHost combines performance-focused server technology with caching and modern web protocols to give WordPress websites a strong foundation for faster page delivery.</p>
                    
                    <h3 class="text-xl font-bold text-white mb-4">What Makes Your WordPress Website Faster?</h3>
                    <ul class="space-y-4 mb-8">
                        <li class="flex gap-3"><i class="fas fa-tachometer-alt text-purple-500 mt-1"></i> <div><strong class="text-white">LiteSpeed Web Server:</strong> <span class="text-gray-400">Built for efficient web delivery, LiteSpeed helps WordPress handle requests quickly.</span></div></li>
                        <li class="flex gap-3"><i class="fas fa-hdd text-purple-500 mt-1"></i> <div><strong class="text-white">NVMe SSD Storage:</strong> <span class="text-gray-400">Fast storage helps reduce access time for website files and database data.</span></div></li>
                        <li class="flex gap-3"><i class="fas fa-microchip text-purple-500 mt-1"></i> <div><strong class="text-white">Advanced Caching:</strong> <span class="text-gray-400">Caching reduces repeated work for the server by keeping frequently requested data ready.</span></div></li>
                        <li class="flex gap-3"><i class="fas fa-globe text-purple-500 mt-1"></i> <div><strong class="text-white">CDN Support:</strong> <span class="text-gray-400">Serve static website assets from locations closer to visitors.</span></div></li>
                        <li class="flex gap-3"><i class="fas fa-network-wired text-purple-500 mt-1"></i> <div><strong class="text-white">HTTP/3 Support:</strong> <span class="text-gray-400">Modern connections for efficient web communication.</span></div></li>
                    </ul>
                    <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-xl">
                        <h4 class="font-bold text-white mb-2">Performance That Visitors Can Feel</h4>
                        <p class="text-sm text-gray-400 mb-2">A faster website can help create quicker page loading, smoother browsing on mobile, better interaction, and a stronger user experience. Metrics such as LCP and INP indicate how quickly content appears and feels responsive.</p>
                        <h4 class="font-bold text-white mt-4 mb-2">Why Website Speed Matters</h4>
                        <p class="text-sm text-gray-400">Visitors care about whether the page opens quickly. Better performance can support user engagement, conversions, and SEO.</p>
                    </div>
                </div>

                <!-- Security -->
                <div>
                    <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">Security & Reliability You Can Count On</h2>
                    <p class="text-gray-400 mb-8 leading-relaxed">Your WordPress website is part of your business, so keeping it protected should not be treated as an afterthought. CloudCareHost combines several layers of protection and recovery features to help reduce common risks and keep your website dependable.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl hover-lift">
                            <div class="text-purple-500 text-2xl mb-2"><i class="fas fa-lock"></i></div>
                            <h4 class="font-bold text-white mb-1">SSL Protection</h4>
                            <p class="text-xs text-gray-400">Encrypts the connection between your website and its visitors.</p>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl hover-lift">
                            <div class="text-purple-500 text-2xl mb-2"><i class="fas fa-shield-alt"></i></div>
                            <h4 class="font-bold text-white mb-1">Web Application Firewall</h4>
                            <p class="text-xs text-gray-400">Helps filter unwanted traffic and block malicious requests.</p>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl hover-lift">
                            <div class="text-purple-500 text-2xl mb-2"><i class="fas fa-bug"></i></div>
                            <h4 class="font-bold text-white mb-1">Malware Protection</h4>
                            <p class="text-xs text-gray-400">Scanning helps identify suspicious files and potential threats.</p>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl hover-lift">
                            <div class="text-purple-500 text-2xl mb-2"><i class="fas fa-network-wired"></i></div>
                            <h4 class="font-bold text-white mb-1">DDoS Protection</h4>
                            <p class="text-xs text-gray-400">Defends against traffic floods designed to overwhelm a website.</p>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl hover-lift">
                            <div class="text-purple-500 text-2xl mb-2"><i class="fas fa-key"></i></div>
                            <h4 class="font-bold text-white mb-1">Login Protection</h4>
                            <p class="text-xs text-gray-400">Safeguards administrator accounts from unauthorised access.</p>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl hover-lift">
                            <div class="text-purple-500 text-2xl mb-2"><i class="fas fa-eye"></i></div>
                            <h4 class="font-bold text-white mb-1">Website Monitoring</h4>
                            <p class="text-xs text-gray-400">Helps identify availability or performance problems quickly.</p>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl hover-lift sm:col-span-2 flex items-center gap-4">
                            <div class="text-purple-500 text-3xl"><i class="fas fa-sync"></i></div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Regular Backups</h4>
                                <p class="text-xs text-gray-400">Backups give you a recovery option when something goes wrong, valuable after accidental changes or failed updates.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. A Fully Managed WordPress Experience & 13. Migration -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                
                <!-- Managed Experience -->
                <div class="border border-purple-500/10 bg-black rounded-3xl p-8 md:p-10">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-500 text-xs font-bold uppercase tracking-wider mb-6">
                        <i class="fas fa-magic"></i> Hands-Off Management
                    </div>
                    <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">A Fully Managed WordPress Experience</h2>
                    <p class="text-gray-400 mb-8 leading-relaxed">WordPress gives you plenty of control, but you should not have to spend every week maintaining the technical side of your website. CloudCareHost takes care of routine hosting responsibilities.</p>
                    
                    <ul class="space-y-6">
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-purple-900/30 flex items-center justify-center text-purple-500 flex-shrink-0"><i class="fab fa-wordpress-simple"></i></div>
                            <div><h4 class="font-bold text-white">WordPress Updates</h4><p class="text-sm text-gray-400">Keep the WordPress environment maintained with timely updates.</p></div>
                        </li>
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-purple-900/30 flex items-center justify-center text-purple-500 flex-shrink-0"><i class="fas fa-plug"></i></div>
                            <div><h4 class="font-bold text-white">Plugin Updates</h4><p class="text-sm text-gray-400">Keeping outdated plugins maintained helps keep the site in better shape and secure.</p></div>
                        </li>
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-purple-900/30 flex items-center justify-center text-purple-500 flex-shrink-0"><i class="fas fa-chart-bar"></i></div>
                            <div><h4 class="font-bold text-white">Performance Monitoring</h4><p class="text-sm text-gray-400">Keep an eye on the hosting environment so potential issues do not simply sit unnoticed.</p></div>
                        </li>
                        <li class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-purple-900/30 flex items-center justify-center text-purple-500 flex-shrink-0"><i class="fas fa-tools"></i></div>
                            <div><h4 class="font-bold text-white">Routine Maintenance & Ongoing Optimisation</h4><p class="text-sm text-gray-400">Leave the recurring housekeeping to the managed environment, tuned to the site's needs.</p></div>
                        </li>
                    </ul>
                </div>
                
                <!-- Migration -->
                <div class="flex flex-col justify-center">
                    <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">Free WordPress Migration</h2>
                    <p class="text-gray-400 mb-8 leading-relaxed">Moving a website should not feel like starting from scratch. With CloudCareHost's free WordPress migration service, you can move your existing website to a managed hosting environment with assistance from the technical team.</p>
                    
                    <h3 class="text-xl font-bold text-white mb-4">A Simpler Migration Process</h3>
                    <div class="space-y-4 mb-8">
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl flex gap-4 items-center">
                            <div class="font-bold text-purple-500 text-xl">1.</div>
                            <div><h4 class="font-bold text-white">Share Your Website Details</h4><p class="text-xs text-gray-400">Provide the information needed to begin the migration.</p></div>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl flex gap-4 items-center">
                            <div class="font-bold text-purple-500 text-xl">2.</div>
                            <div><h4 class="font-bold text-white">We Move Your WordPress Website</h4><p class="text-xs text-gray-400">The technical team transfers files, database, and configuration.</p></div>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl flex gap-4 items-center">
                            <div class="font-bold text-purple-500 text-xl">3.</div>
                            <div><h4 class="font-bold text-white">We Check the Website</h4><p class="text-xs text-gray-400">The migrated website is reviewed to make sure components work correctly.</p></div>
                        </div>
                        <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-4 rounded-xl flex gap-4 items-center">
                            <div class="font-bold text-purple-500 text-xl">4.</div>
                            <div><h4 class="font-bold text-white">Go Live With Confidence</h4><p class="text-xs text-gray-400">Once ready, your website is moved with minimal disruption.</p></div>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-bold text-white mb-2">Why Migrate to CloudCareHost?</h3>
                    <p class="text-sm text-gray-400 mb-6">You do not need to spend your weekend figuring out database exports, file transfers, and DNS changes. We handle the technical side.</p>
                    <a href="#plansData" class="inline-block text-center bg-transparent border border-purple-500 text-purple-400 hover:bg-purple-500 hover:text-white font-bold py-3 px-8 rounded-xl transition-colors w-max">Migrate Your WordPress Website</a>
                </div>

            </div>
        </div>
    </section>

    <!-- 14. Is Managed WordPress Hosting Right for You? -->
    <!-- 15. Managed WordPress Hosting for Every Website Type -->
    <section class="bg-black py-20 relative z-10 border-y border-purple-500/10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 font-montserrat text-white">Is Managed WordPress Hosting Right for You?</h2>
                <p class="text-gray-400 text-lg max-w-3xl mx-auto">Managed WordPress hosting makes sense when the website matters enough that you would rather not spend your time maintaining the hosting environment yourself.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-20">
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-2xl hover:border-purple-500/30 transition-colors">
                    <h4 class="font-bold text-white mb-2 text-lg"><i class="fas fa-pen-nib text-purple-500 mr-2"></i> Bloggers</h4>
                    <p class="text-sm text-gray-400">Spend more time writing and publishing instead of dealing with updates, backups, and hosting maintenance.</p>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-2xl hover:border-purple-500/30 transition-colors">
                    <h4 class="font-bold text-white mb-2 text-lg"><i class="fas fa-store text-purple-500 mr-2"></i> Small Businesses</h4>
                    <p class="text-sm text-gray-400">Your website may be responsible for enquiries or appointments. We keep the technical side under control.</p>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-2xl hover:border-purple-500/30 transition-colors">
                    <h4 class="font-bold text-white mb-2 text-lg"><i class="fas fa-building text-purple-500 mr-2"></i> Agencies</h4>
                    <p class="text-sm text-gray-400">Simplify routine administration and get a more consistent environment for your many client WordPress projects.</p>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-2xl hover:border-purple-500/30 transition-colors">
                    <h4 class="font-bold text-white mb-2 text-lg"><i class="fas fa-code text-purple-500 mr-2"></i> Developers</h4>
                    <p class="text-sm text-gray-400">Developers need room to build. We take care of operations while leaving you with the control you need.</p>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-2xl hover:border-purple-500/30 transition-colors">
                    <h4 class="font-bold text-white mb-2 text-lg"><i class="fas fa-shopping-cart text-purple-500 mr-2"></i> WooCommerce Stores</h4>
                    <p class="text-sm text-gray-400">Online stores need dependable performance. We provide the security and maintenance WooCommerce requires.</p>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 p-6 rounded-2xl hover:border-purple-500/30 transition-colors">
                    <h4 class="font-bold text-white mb-2 text-lg"><i class="fas fa-city text-purple-500 mr-2"></i> Enterprises</h4>
                    <p class="text-sm text-gray-400">Reduce day-to-day operational workload while providing a more structured environment for important websites.</p>
                </div>
            </div>

            <div class="text-center mb-10">
                <h3 class="text-2xl font-bold mb-4 font-montserrat text-white">Managed WordPress Hosting for Every Website Type</h3>
                <p class="text-gray-400 max-w-2xl mx-auto">Different websites have different priorities. CloudCareHost provides a managed WordPress environment that can support a wide range of requirements.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Type 1 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">WooCommerce Hosting</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">Built for Online Stores</p>
                    <p class="text-sm text-gray-400 mb-2">WooCommerce websites need a hosting environment that can handle carts, checkout processes, and database activity. Gives store owners a stronger foundation.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: Faster checkout, growing traffic. Best for: Retailers, eCommerce brands.</p>
                </div>
                <!-- Type 2 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">Business Website Hosting</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">A Reliable Home for Your Business Online</p>
                    <p class="text-sm text-gray-400 mb-2">A business website is often the first contact point. It needs to load properly and remain available. Maintain a dependable presence without server admin.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: Lead generation, reliability. Best for: Local businesses, professional firms.</p>
                </div>
                <!-- Type 3 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">WordPress Hosting for Blogs</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">Write More. Manage Less.</p>
                    <p class="text-sm text-gray-400 mb-2">For bloggers and publishers, a managed environment handles routine work, leaving publishers more time to write, edit, and grow their audience.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: SEO-focused sites, faster delivery. Best for: Personal blogs, magazines.</p>
                </div>
                <!-- Type 4 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">WordPress Hosting for Agencies</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">One Environment for Multiple Projects</p>
                    <p class="text-sm text-gray-400 mb-2">Managing several client websites can eat into project time. Managed hosting takes repetitive maintenance off the agency's workload.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: Easier routine maintenance. Best for: Web design agencies, freelancers.</p>
                </div>
                <!-- Type 5 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">Portfolio Website Hosting</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">Showcase Your Work Without the Wait</p>
                    <p class="text-sm text-gray-400 mb-2">Large images and visual assets make performance important. A focused environment helps present work without making visitors wait.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: Media-rich websites. Best for: Designers, photographers, artists.</p>
                </div>
                <!-- Type 6 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">Membership & LMS Hosting</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">Keep Learning Platforms Running Smoothly</p>
                    <p class="text-sm text-gray-400 mb-2">Logged-in users accessing dashboards and lessons need resources. Managed hosting provides the performance foundation these websites need.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: Student portals, member dashboards. Best for: Course creators, schools.</p>
                </div>
                <!-- Type 7 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">High-Traffic WordPress Hosting</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">Ready for Busy Websites</p>
                    <p class="text-sm text-gray-400 mb-2">Large visitor spikes and media-heavy content put pressure on websites. Managed hosting maintains performance and resource usage.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: Resource optimisation, traffic spikes. Best for: Popular blogs, media websites.</p>
                </div>
                <!-- Type 8 -->
                <div class="border-l-4 border-purple-500 pl-6">
                    <h4 class="font-bold text-white text-xl mb-1">WordPress Hosting for Startups</h4>
                    <p class="text-xs text-purple-400 font-mono mb-2">Start Small. Build Without Outgrowing.</p>
                    <p class="text-sm text-gray-400 mb-2">A reliable foundation gives a new business room to build online without taking on unnecessary technical work. Concentrate on launching and testing.</p>
                    <p class="text-xs text-gray-500 italic">Ideal for: Cost-conscious growth. Best for: SaaS companies, founders, new ventures.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 16. AI-Powered WordPress Management -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-400 text-sm font-bold uppercase tracking-wider mb-6 shadow-lg shadow-purple-500/10">
                <i class="fas fa-robot"></i> AI-Powered Management
            </div>
            <h2 class="text-3xl md:text-4xl font-bold mb-6 font-montserrat text-white">Build Smarter WordPress Websites With AI</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-10">
                Build, manage, and improve your WordPress website with smarter tools. AI can simplify routine tasks, speed up development, and help you make better use of your time.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left max-w-5xl mx-auto">
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-white mb-2">Simplify Everyday Tasks</h3>
                    <p class="text-sm text-gray-400">Use AI to streamline WordPress tasks, from creating content to improving existing pages. Spend less time on repetitive work.</p>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-white mb-2">Faster Development</h3>
                    <p class="text-sm text-gray-400">Speed up development with AI-assisted coding, content creation, troubleshooting, and workflow automation.</p>
                </div>
                <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/10 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-white mb-2">Enhanced Hosting</h3>
                    <p class="text-sm text-gray-400">AI can support website management by helping identify issues and streamline tasks, making managing a growing site more efficient.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 17. Data Centers -->
    <section class="bg-black py-16 relative z-10 border-y border-purple-500/10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="bg-purple-900/5 backdrop-blur-lg border border-purple-500/20 rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center gap-8 shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 bg-purple-500/5"></div>
                <div class="md:w-2/3 relative z-10">
                    <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Choose Your Data Center</h2>
                    <h3 class="text-xl font-bold text-purple-400 mb-2">Global Data Centers for Faster WordPress Performance</h3>
                    <p class="text-gray-300 text-sm mb-6 leading-relaxed max-w-2xl">Host your WordPress website closer to your audience with data centers in New York (USA), London (UK), Singapore, and Mumbai (India). A nearby location can help reduce latency and improve website responsiveness, backed by high-speed connectivity, redundant power and networking, and high-availability infrastructure.</p>
                    <div class="flex flex-wrap gap-4">
                        <span class="bg-black/40 text-purple-400 px-3 py-1 rounded text-xs font-bold border border-purple-500/30">New York, USA</span>
                        <span class="bg-black/40 text-purple-400 px-3 py-1 rounded text-xs font-bold border border-purple-500/30">London, UK</span>
                        <span class="bg-black/40 text-purple-400 px-3 py-1 rounded text-xs font-bold border border-purple-500/30">Singapore</span>
                        <span class="bg-black/40 text-purple-400 px-3 py-1 rounded text-xs font-bold border border-purple-500/30">Mumbai, India</span>
                    </div>
                </div>
                <div class="md:w-1/3 flex justify-center opacity-80 relative z-10">
                    <i class="fas fa-globe-americas text-[10rem] text-purple-500/20"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- 18. Testimonials -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">What Our Customers Say</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">Good hosting is important, but good support makes a real difference when something goes wrong. Here’s what customers have to say about their experience with CloudCareHost.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Review 1 -->
                <div class="border border-purple-500/10 bg-black p-6 rounded-xl flex flex-col relative overflow-hidden">
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">“I’ve been using CloudCareHost for my website and the service has been good so far. The support team is quick to respond on chat and they helped me sort out my issue without making things complicated.”</p>
                    <div><h4 class="font-bold text-white text-sm">Rahul M.</h4></div>
                </div>
                <!-- Review 2 -->
                <div class="border border-purple-500/10 bg-black p-6 rounded-xl flex flex-col relative overflow-hidden">
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">“The support has been really helpful. I had a problem with my WordPress website and contacted the team through chat. They checked it and helped me fix it quite quickly. Good service overall.”</p>
                    <div><h4 class="font-bold text-white text-sm">Omar K.</h4></div>
                </div>
                <!-- Review 3 -->
                <div class="border border-purple-500/10 bg-black p-6 rounded-xl flex flex-col relative overflow-hidden">
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">“I moved my website to CloudCareHost recently and the process was quite smooth. I’ve also contacted support a couple of times and they have been quick and helpful each time. Happy with the service.”</p>
                    <div><h4 class="font-bold text-white text-sm">James T.</h4></div>
                </div>
                <!-- Review 4 -->
                <div class="border border-purple-500/10 bg-black p-6 rounded-xl flex flex-col relative overflow-hidden">
                    <div class="flex text-yellow-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">“What I like most is the support. Whenever I have a hosting problem, I can just open the chat and get help. The team understands the issue and doesn’t make you wait around for a simple solution.”</p>
                    <div><h4 class="font-bold text-white text-sm">Priya S.</h4></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 19. Contact Our Team (Common) -->
    <section class="bg-black py-16 relative z-10 border-t border-purple-500/10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-white">Contact Our Team</h2>
                <p class="text-gray-400 text-sm mb-8">Every project has unique requirements, and our team is here to help you choose the right solution. Whether you need hosting advice, migration assistance, or a custom setup, we'll guide you every step of the way.</p>
                <div class="flex flex-wrap justify-center gap-6 mb-8">
                    <a href="mailto:support@cloudcarehost.com" class="flex items-center gap-2 text-white bg-gray-800 hover:bg-gray-700 px-6 py-3 rounded-full transition-colors border border-gray-700"><i class="fas fa-envelope text-purple-500"></i> support@cloudcarehost.com</a>
                    <button onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="flex items-center gap-2 text-white bg-purple-600 hover:bg-purple-500 px-6 py-3 rounded-full transition-colors font-bold shadow-lg shadow-purple-600/30"><i class="fas fa-comments"></i> 24/7 Live Chat</button>
                </div>
            </div>
        </div>
    </section>

    <!-- 20. FAQ Section -->
    <section class="bg-black py-20 relative z-10">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold mb-10 text-center font-montserrat text-white">Frequently Asked Questions</h2>
            <div class="space-y-3">
                <div class="border border-purple-500/10 bg-black rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What Is Managed WordPress Hosting?
                        <i class="fas fa-chevron-down text-purple-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Managed WordPress hosting is a service where the provider handles key technical tasks for your WordPress website. This includes updates, security, backups, performance management, and hosting support.</div>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Is Managed WordPress Hosting Worth It?
                        <i class="fas fa-chevron-down text-purple-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes, especially for businesses and growing websites that do not want to manage hosting tasks themselves. It saves time while providing a more secure, maintained, and performance-focused WordPress environment.</div>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What Is the Difference Between Managed WordPress Hosting and Shared Hosting?
                        <i class="fas fa-chevron-down text-purple-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Managed WordPress hosting is built specifically for WordPress and includes more hands-on management and support. Shared hosting is a general hosting service where website owners typically handle more maintenance themselves.</div>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Is Managed WordPress Hosting Good for WooCommerce?
                        <i class="fas fa-chevron-down text-purple-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes. Managed WordPress hosting provides the performance, security, backups, and support that WooCommerce stores need. It is particularly useful for stores handling regular visitors, orders, and growing product catalogues.</div>
                </div>
                <div class="border border-purple-500/10 bg-black rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Can I Move My Existing WordPress Website to Managed Hosting?
                        <i class="fas fa-chevron-down text-purple-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes, you can migrate an existing WordPress website to managed hosting without rebuilding it. CloudCareHost also provides free migration assistance to make the transfer easier.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Schema Markup -->
    @push('schema')
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "What Is Managed WordPress Hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Managed WordPress hosting is a service where the provider handles key technical tasks for your WordPress website. This includes updates, security, backups, performance management, and hosting support."
          }
        },
        {
          "@@type": "Question",
          "name": "Is Managed WordPress Hosting Worth It?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes, especially for businesses and growing websites that do not want to manage hosting tasks themselves. It saves time while providing a more secure, maintained, and performance-focused WordPress environment."
          }
        },
        {
          "@@type": "Question",
          "name": "What Is the Difference Between Managed WordPress Hosting and Shared Hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Managed WordPress hosting is built specifically for WordPress and includes more hands-on management and support. Shared hosting is a general hosting service where website owners typically handle more maintenance themselves."
          }
        },
        {
          "@@type": "Question",
          "name": "Is Managed WordPress Hosting Good for WooCommerce?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Managed WordPress hosting provides the performance, security, backups, and support that WooCommerce stores need. It is particularly useful for stores handling regular visitors, orders, and growing product catalogues."
          }
        },
        {
          "@@type": "Question",
          "name": "Can I Move My Existing WordPress Website to Managed Hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes, you can migrate an existing WordPress website to managed hosting without rebuilding it. CloudCareHost also provides free migration assistance to make the transfer easier."
          }
        }
      ]
    }
    </script>
    @endpush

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
                        btn.classList.add('bg-purple-600', 'text-white');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    } else {
                        btn.classList.add('text-gray-400', 'hover:text-white');
                        btn.classList.remove('bg-purple-600', 'text-white');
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
</x-hosting-layout>
