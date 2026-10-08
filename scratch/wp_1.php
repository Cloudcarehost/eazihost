<x-hosting-layout title="Managed WordPress Hosting for Fast, Secure & High-Performance Websites"
    description="Managed WordPress Hosting that delivers blazing-fast speeds, rock-solid security, and effortless management with CloudCareHost.">
    
    @section('title', 'Managed WordPress Hosting | Fast, Secure & Reliable | CloudCareHost')
    @section('meta_description', 'High-performance Managed WordPress Hosting with LiteSpeed, NVMe storage, free SSL, daily backups, and expert 24/7 support.')
    @section('meta_keywords', 'managed wordpress hosting, fast wordpress hosting, secure wordpress, woocommerce hosting, cloudcarehost')

    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #050505; color: #f3f4f6; }
        
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-accent {
            background: linear-gradient(to right, rgba(59, 130, 246, 0.05), transparent);
            border-left: 4px solid #3b82f6;
        }
        
        .timeline-step {
            position: relative;
            padding-left: 2rem;
            border-left: 2px dashed rgba(59, 130, 246, 0.3);
        }
        .timeline-step::before {
            content: '';
            position: absolute;
            left: -0.4rem;
            top: 0;
            width: 0.8rem;
            height: 0.8rem;
            background: #3b82f6;
            border-radius: 50%;
            box-shadow: 0 0 10px #3b82f6;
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
            border-color: rgba(59, 130, 246, 0.4);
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
            color: #3b82f6;
            font-weight: bold;
        }

        .blob-1 { position: absolute; top: 10%; right: 5%; width: 300px; height: 300px; background: rgba(59, 130, 246, 0.1); filter: blur(80px); border-radius: 50%; z-index: -1; }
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
    <section class="bg-black bg-[#101010] pt-24 pb-16 relative overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl lg:text-5xl font-bold font-montserrat mb-6 text-white leading-tight">
                    Managed WordPress Hosting for <span class="gradient-text">Fast, Secure & High-Performance</span> Websites
                </h1>
                <p class="text-xl text-gray-400 mb-8 leading-relaxed">
                    Stop worrying about updates, speed, or security. CloudCareHost manages your WordPress infrastructure so you can focus on growing your website.
                </p>
                
                <ul class="feature-list text-gray-300 mb-8 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2">
                    <li>LiteSpeed Powered</li>
                    <li>Free Daily Backups</li>
                    <li>Free SSL & Migration</li>
                    <li>24/7 WordPress Experts</li>
                </ul>

                @if($startingPrice !== null)
                    <div class="mb-8">
                        <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
                        <div class="text-4xl font-extrabold text-white font-montserrat">
                            {{ $currencyPrefix }}{{ number_format($startingPrice, 2) }}<span class="text-lg text-gray-500 font-normal">/mo</span>
                        </div>
                    </div>
                @endif
                
                <a href="#plansData" class="inline-block bg-blue-600 hover:bg-blue-500 text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(59,130,246,0.3)] hover:shadow-[0_0_30px_rgba(59,130,246,0.6)]">
                    View Hosting Plans
                </a>
            </div>
            
            <div class="relative hidden lg:flex justify-center items-center">
                <div class="absolute inset-0 bg-blue-500/10 blur-[80px] rounded-full"></div>
                <img src="{{ asset('images/wordpress_hero.png') }}" onerror="this.src='https://illustrations.popsy.co/amber/freelancer.svg'" alt="WordPress Hosting" class="relative z-10 w-full max-w-lg object-contain filter drop-shadow-[0_0_30px_rgba(59,130,246,0.2)] hover-lift">
            </div>
        </div>
    </section>
    
    <!-- 2. Trust Section -->
    <section class="bg-black bg-[#101010] py-6 mb-16 relative z-10">
        <div class="container mx-auto px-4 flex flex-wrap justify-center gap-6 md:gap-10 text-center text-sm md:text-base">
            <div class="flex items-center gap-2"><i class="fas fa-shield-alt text-blue-500"></i><span class="font-bold text-white">99.9% Uptime</span></div>
            <div class="flex items-center gap-2"><i class="fas fa-lock text-blue-500"></i><span class="font-bold text-white">Free SSL</span></div>
            <div class="flex items-center gap-2"><i class="fas fa-microchip text-blue-500"></i><span class="font-bold text-white">NVMe SSD Storage</span></div>
            <div class="flex items-center gap-2"><i class="fas fa-bolt text-blue-500"></i><span class="font-bold text-white">LiteSpeed Server</span></div>
            <div class="flex items-center gap-2"><i class="fas fa-sync text-blue-500"></i><span class="font-bold text-white">Daily Backups</span></div>
            <div class="flex items-center gap-2"><i class="fas fa-headset text-blue-500"></i><span class="font-bold text-white">24/7 Support</span></div>
            <div class="flex items-center gap-2"><i class="fas fa-exchange-alt text-blue-500"></i><span class="font-bold text-white">Free Migration</span></div>
        </div>
    </section>

    <!-- 3. Plans Section -->
    <section id="plansData" class="bg-black bg-[#101010] py-16 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat mb-4 text-white">Managed WordPress Plans</h2>
                <p class="text-gray-400 max-w-3xl mx-auto text-lg">Scalable, secure, and optimized for peak WordPress performance.</p>
            </div>

            <div class="flex justify-center mb-12">
                <div class="/60 p-1.5 rounded-xl border /50 inline-flex flex-wrap justify-center gap-1 shadow-lg backdrop-blur-md">
                    <button data-period="monthly" class="billing-btn bg-blue-600 text-white px-6 py-2.5 rounded-lg font-medium transition-all">1 Month</button>
                    <button data-period="quarterly" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">3 Months</button>
                    <button data-period="semiannually" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">6 Months</button>
                    <button data-period="annually" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all relative">
                        12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>
                    </button>
                    <button data-period="biennially" class="billing-btn text-gray-400 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">24 Months</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($data as $plan)
                    <div class="pricing-card rounded-2xl overflow-hidden flex flex-col" data-plan="{{ $plan->slug2 }}">
                        @if($loop->index == 1)
                            <div class="text-center py-2 text-xs font-bold text-white uppercase tracking-wider bg-blue-600/20 text-blue-400">
                                Recommended
                            </div>
                        @endif
                        <div class="p-8 flex-grow flex flex-col">
                            <h3 class="text-2xl font-bold mb-4 text-white">{{ $plan->name }}</h3>
                            
                            <div class="mb-6 min-h-[90px]">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-gray-400 font-medium text-lg curr-symbol">{{ $plan->usd_prefix }}</span>
                                    <span class="text-5xl font-extrabold text-white plan-price" 
                                        data-monthly="{{ $plan->usd_monthly }}"
                                        data-quarterly="{{ $plan->usd_quarterly }}"
                                        data-semiannually="{{ $plan->usd_semiannually }}"
                                        data-annually="{{ $plan->usd_annually }}"
                                        data-biennially="{{ $plan->usd_biennially }}"
                                        data-curr="{{ $plan->usd_prefix }}">
                                        {{ $plan->usd_monthly }}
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
                                    @foreach($features as $feature) <li>{{ $feature }}</li> @endforeach
                                @endif
                            </ul>
                            
                            <a href="{{ $plan->product_url }}" class="block w-full text-center py-3.5 px-4 rounded-xl font-bold transition-all border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white mt-auto">
                                Select Plan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. Quick Answer Section (AI Overview Optimization) -->
    <section class="bg-black py-16 relative z-10">
        <div class="container max-w-screen-md mx-auto px-4">
            <div class="border border-gray-800 bg-[#0a0a0a] rounded-2xl p-8 relative shadow-[0_0_30px_rgba(59,130,246,0.05)] text-center hover:border-blue-500/30 transition-colors duration-300">
                <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 bg-blue-600 text-white px-4 py-1 rounded-full text-sm font-bold shadow-lg flex items-center gap-2">
                    <i class="fas fa-info-circle"></i> AI Quick Answer
                </div>
                <h2 class="text-2xl font-bold mb-4 text-white mt-4">What is Managed WordPress Hosting?</h2>
                <p class="text-gray-300 text-lg leading-relaxed">
                    Managed WordPress hosting is a specialized service where the host handles all technical aspects of running WordPress—including security, speed optimization, daily backups, and core updates. This allows website owners to focus entirely on content and business growth without worrying about server maintenance.
                </p>
            </div>
        </div>
    </section>

    <!-- 5. Problem-Solution Section -->
    <section class="bg-[#101010] py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold mb-12 text-center font-montserrat text-white">Why Upgrade to Managed Hosting?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                <div class="border border-red-500/20 bg-[#161010] rounded-2xl p-8 relative hover-lift">
                    <div class="absolute top-0 right-0 p-4 text-red-500/10 text-5xl"><i class="fas fa-times-circle"></i></div>
                    <h3 class="text-xl font-bold text-red-400 mb-6 flex items-center gap-3"><i class="fas fa-exclamation-triangle"></i> Common Hosting Challenges</h3>
                    <ul class="space-y-4 text-gray-300">
                        <li class="flex items-start gap-3"><i class="fas fa-times text-red-500 mt-1"></i> <span>Slow loading speeds frustrating your visitors</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times text-red-500 mt-1"></i> <span>Constant fear of malware and hackers</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times text-red-500 mt-1"></i> <span>Wasting hours troubleshooting plugin conflicts</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times text-red-500 mt-1"></i> <span>Losing data because backups failed</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-times text-red-500 mt-1"></i> <span>No expert help when your site goes offline</span></li>
                    </ul>
                </div>
                
                <div class="border border-green-500/20 bg-[#101610] rounded-2xl p-8 relative hover-lift">
                    <div class="absolute top-0 right-0 p-4 text-green-500/10 text-5xl"><i class="fas fa-check-circle"></i></div>
                    <h3 class="text-xl font-bold text-green-400 mb-6 flex items-center gap-3"><i class="fas fa-check-double"></i> The Managed Solution</h3>
                    <ul class="space-y-4 text-gray-300">
                        <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> <span>Lightning-fast LiteSpeed and NVMe performance</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> <span>Proactive WAF, malware scanning & DDoS protection</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> <span>Automated updates managed by our system</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> <span>Daily automated backups with 1-click restore</span></li>
                        <li class="flex items-start gap-3"><i class="fas fa-check text-green-500 mt-1"></i> <span>24/7 expert WordPress support at your fingertips</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="bg-[#151515] border border-gray-800 rounded-2xl p-8 text-center max-w-4xl mx-auto shadow-lg relative overflow-hidden">
                <div class="absolute inset-0 bg-blue-600/5"></div>
                <h3 class="text-2xl font-bold text-white mb-4 relative z-10">The CloudCareHost Difference</h3>
                <p class="text-gray-400 mb-0 leading-relaxed relative z-10 text-lg">Businesses choose Managed WordPress Hosting for peace of mind. With CloudCareHost, you don't just get server space; you get an optimized infrastructure designed specifically for WordPress. The outcome? <strong>Better SEO rankings, higher conversion rates, and zero technical headaches.</strong></p>
            </div>
        </div>
    </section>

