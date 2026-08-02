<x-hosting-layout title="VPS Hosting - High Performance Virtual Private Servers"
    description="Boost performance with our High Availability VPS hosting. NVMe SSDs, root access, DDoS protection, and 24/7 expert support.">
    
    @section('title', 'High Performance VPS Hosting | Fast & Secure - CloudCareHost')
    @section('meta_description', 'High Availability VPS hosting with NVMe SSD storage, full root access, and instant deployment. Scale your business with CloudCareHost.')
    @section('meta_keywords', 'vps hosting, high availability vps, linux vps, windows vps, nvme vps, scalable vps, unmanaged vps, managed vps')

    <style>
        html { scroll-behavior: smooth; }
        .glass-panel {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .gradient-text {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(249, 115, 22, 0.5);
        }
        
        .animated-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .animated-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(249,115,22,0.05) 0%, rgba(17,24,39,0) 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .section-darker {
            background-color: #0b0f19;
        }
        .section-dark {
            background-color: #111827;
        }
        
        /* Checkmarks for tables */
        .check-icon {
            color: #10b981;
            font-size: 1.25rem;
        }
        .cross-icon {
            color: #ef4444;
            font-size: 1.25rem;
        }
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

    <!-- 1. Hero Section -->
    <section class="relative pt-24 pb-20 overflow-hidden section-darker text-white">
        <div class="animated-bg"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="animate__animated animate__fadeInLeft">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full glass-panel text-sm text-orange-400 mb-6 font-semibold border border-orange-500/30">
                    <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                    High Performance Architecture
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-montserrat mb-6 leading-tight">
                    Next-Gen <span class="gradient-text">VPS Hosting</span> for Your Growth
                </h1>
                
                <p class="text-lg text-gray-400 mb-8 max-w-xl">
                    Experience unparalleled speed and reliability. Built with KVM virtualization, NVMe SSDs, and dedicated resources to power your most demanding applications.
                </p>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
                    <div class="flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm text-gray-300">99.9% Uptime</span></div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm text-gray-300">NVMe SSD Storage</span></div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm text-gray-300">Full Root Access</span></div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm text-gray-300">Instant Deployment</span></div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm text-gray-300">DDoS Protection</span></div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm text-gray-300">24/7 Support</span></div>
                </div>

                @if($startingPrice !== null)
                    <div class="mb-8 flex items-end gap-3">
                        <div class="text-gray-400 font-medium mb-1">Starting at</div>
                        <div class="text-4xl font-extrabold text-white font-montserrat">
                            {{ $currencyPrefix }}{{ number_format($startingPrice, 2) }}<span class="text-lg text-gray-500 font-normal">/mo</span>
                        </div>
                    </div>
                @endif
                
                <div class="flex flex-wrap gap-4">
                    <a href="#plansData" class="bg-orange-600 hover:bg-orange-500 text-white font-semibold py-3 px-8 rounded-lg transition-colors shadow-[0_0_15px_rgba(234,88,12,0.4)]">
                        View VPS Plans
                    </a>
                    <a href="#features" class="glass-panel hover:bg-gray-800 text-white font-semibold py-3 px-8 rounded-lg transition-colors">
                        Explore Features
                    </a>
                </div>
            </div>
            
            <div class="animate__animated animate__fadeInRight lg:ml-auto relative">
                <div class="absolute inset-0 bg-orange-500/20 blur-[100px] rounded-full"></div>
                <img src="{{ asset('images/vps_hero.png') }}" alt="VPS Server Infrastructure" class="relative z-10 w-full max-w-lg mx-auto animate-float">
            </div>
        </div>
    </section>

    <!-- 2. Plans Section -->
    <section id="plansData" class="py-20 section-dark">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">VPS Hosting Plans & Pricing</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">Scale your resources instantly. Choose the perfect plan for your application's needs.</p>
            </div>

            <div class="flex justify-center mb-10">
                <div class="glass-panel p-1.5 rounded-xl inline-flex flex-wrap justify-center gap-1 relative z-10 shadow-lg">
                    <button data-period="monthly" class="billing-btn bg-orange-600 text-white px-5 py-2 rounded-lg font-medium transition-all">1 Month</button>
                    <button data-period="quarterly" class="billing-btn text-gray-300 hover:text-white px-5 py-2 rounded-lg font-medium transition-all">3 Months</button>
                    <button data-period="semiannually" class="billing-btn text-gray-300 hover:text-white px-5 py-2 rounded-lg font-medium transition-all">6 Months</button>
                    <button data-period="annually" class="billing-btn text-gray-300 hover:text-white px-5 py-2 rounded-lg font-medium transition-all relative">
                        12 Months <span class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>
                    </button>
                    <button data-period="biennially" class="billing-btn text-gray-300 hover:text-white px-5 py-2 rounded-lg font-medium transition-all">24 Months</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
                @foreach($data as $plan)
                    <div class="plan-card glass-panel rounded-2xl overflow-hidden hover-lift flex flex-col" data-plan="{{ $plan->slug2 }}">
                        @if($loop->index == 1)
                            <div class="bg-gradient-to-r from-orange-600 to-amber-500 text-center py-1.5 text-xs font-bold text-white uppercase tracking-wider">
                                Recommended
                            </div>
                        @endif
                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-2xl font-bold text-white mb-2">{{ $plan->name }}</h3>
                            
                            <!-- Pricing Area -->
                            <div class="my-4 min-h-[90px]">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-gray-400 font-medium text-lg curr-symbol">{{ $plan->usd_prefix }}</span>
                                    <span class="text-4xl font-extrabold text-white plan-price" 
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
                                <div class="text-sm mt-1 text-gray-500 min-h-[20px]">
                                    <span class="plan-total-desc">Billed monthly</span>
                                    <span class="original-price line-through ml-2 text-gray-600 hidden"></span>
                                </div>
                                <div class="discount-badge mt-2 hidden">
                                    <span class="bg-green-500/20 text-green-400 border border-green-500/30 text-xs font-bold px-2.5 py-1 rounded-full">
                                        Save <span class="discount-val">0</span>%
                                    </span>
                                </div>
                            </div>

                            <div class="w-full h-px bg-gray-700/50 my-4"></div>
                            
                            <ul class="space-y-3 mb-8 flex-grow">
                                @php
                                    $features = json_decode($plan->features_json);
                                @endphp
                                @if($features)
                                    @foreach($features as $feature)
                                        <li class="flex items-start text-gray-300">
                                            <i class="fas fa-check text-orange-500 mt-1.5 mr-3 text-sm"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                            
                            <a href="{{ $plan->product_url }}" class="block w-full text-center py-3 px-4 rounded-lg font-bold transition-all border border-orange-500 text-orange-500 hover:bg-orange-500 hover:text-white mt-auto">
                                Select Plan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. Quick Answer Section (AI Overview Optimization) -->
    <section class="py-16 section-darker border-y border-gray-800">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <h2 class="text-3xl font-bold font-montserrat text-white mb-6">What is VPS Hosting?</h2>
                <div class="prose prose-invert max-w-none text-gray-400">
                    <p class="text-lg mb-4">
                        A <strong>Virtual Private Server (VPS)</strong> uses virtualization technology (like a <strong>Hypervisor</strong>) to partition a robust physical server into multiple isolated virtual machines. 
                    </p>
                    <p class="mb-4">
                        Unlike shared hosting where resources are shared among all users, a VPS gives you <strong>dedicated resources</strong> (RAM, CPU, and Disk Space). This means your server's performance is not affected by other users.
                    </p>
                    <p>
                        With <strong>root access</strong>, you have complete control to install custom software, choose your operating system (<strong>Linux VPS</strong> or <strong>Windows VPS</strong>), and configure your server environment exactly to your needs, often utilizing advanced <strong>KVM Virtualization</strong> for maximum stability.
                    </p>
                </div>
            </div>
            
            <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-orange-500/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                <h2 class="text-2xl font-bold font-montserrat text-white mb-6">Why Choose CloudCareHost VPS?</h2>
                <p class="text-gray-400 mb-6">Our infrastructure is engineered for developers, businesses, and high-traffic applications needing raw power and reliability.</p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex gap-3 items-start"><i class="fas fa-microchip text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">Dedicated CPU & RAM</span></div>
                    <div class="flex gap-3 items-start"><i class="fas fa-bolt text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">High-Speed NVMe SSD</span></div>
                    <div class="flex gap-3 items-start"><i class="fas fa-shield-alt text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">DDoS Protection</span></div>
                    <div class="flex gap-3 items-start"><i class="fas fa-rocket text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">Instant Deployment</span></div>
                    <div class="flex gap-3 items-start"><i class="fas fa-terminal text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">Full Root Access</span></div>
                    <div class="flex gap-3 items-start"><i class="fas fa-server text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">99.9% Uptime SLA</span></div>
                    <div class="flex gap-3 items-start"><i class="fas fa-exchange-alt text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">Free Site Migration</span></div>
                    <div class="flex gap-3 items-start"><i class="fas fa-headset text-orange-500 mt-1"></i> <span class="text-gray-300 text-sm">24/7 Expert Support</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. How VPS Hosting Works -->
    <section class="py-20 section-dark">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">How Does VPS Hosting Work?</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-16">A simplified look at how virtualization transforms one powerful server into dedicated environments.</p>
            
            <div class="flex flex-col md:flex-row justify-center items-center gap-6 md:gap-4 relative">
                <!-- Desktop connecting lines -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gray-800 -z-10 -translate-y-1/2"></div>
                
                <div class="glass-panel p-6 rounded-xl w-64 hover-lift bg-gray-900/80">
                    <div class="w-16 h-16 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 border border-gray-700">
                        <i class="fas fa-server text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-white font-bold mb-2">Physical Server</h3>
                    <p class="text-xs text-gray-400">Bare-metal hardware located in enterprise data centers.</p>
                </div>
                
                <i class="fas fa-chevron-right text-orange-500 text-2xl rotate-90 md:rotate-0 bg-gray-900 rounded-full p-1"></i>
                
                <div class="glass-panel p-6 rounded-xl w-64 hover-lift bg-gray-900/80 border-orange-500/30">
                    <div class="w-16 h-16 mx-auto bg-orange-500/20 rounded-full flex items-center justify-center mb-4 border border-orange-500/50">
                        <i class="fas fa-layer-group text-2xl text-orange-400"></i>
                    </div>
                    <h3 class="text-white font-bold mb-2">Hypervisor</h3>
                    <p class="text-xs text-gray-400">Software (KVM) that virtually partitions the physical server.</p>
                </div>
                
                <i class="fas fa-chevron-right text-orange-500 text-2xl rotate-90 md:rotate-0 bg-gray-900 rounded-full p-1"></i>
                
                <div class="glass-panel p-6 rounded-xl w-64 hover-lift bg-gray-900/80">
                    <div class="w-16 h-16 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 border border-gray-700">
                        <i class="fas fa-cubes text-2xl text-green-400"></i>
                    </div>
                    <h3 class="text-white font-bold mb-2">Virtual Machines</h3>
                    <p class="text-xs text-gray-400">Isolated containers with their own OS and dedicated resources.</p>
                </div>

                <i class="fas fa-chevron-right text-orange-500 text-2xl rotate-90 md:rotate-0 bg-gray-900 rounded-full p-1"></i>
                
                <div class="glass-panel p-6 rounded-xl w-64 hover-lift bg-gray-900/80">
                    <div class="w-16 h-16 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 border border-gray-700">
                        <i class="fas fa-user-shield text-2xl text-blue-400"></i>
                    </div>
                    <h3 class="text-white font-bold mb-2">User Access</h3>
                    <p class="text-xs text-gray-400">You get full root access and isolated control over your VM.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Upgrade & 6. Who Should Use -->
    <section class="py-20 section-darker">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                
                <!-- Signs to upgrade -->
                <div>
                    <h2 class="text-3xl font-bold font-montserrat text-white mb-8">Signs It's Time to Upgrade to VPS</h2>
                    <div class="space-y-4">
                        <div class="flex gap-4 glass-panel p-4 rounded-lg items-center">
                            <div class="bg-red-500/20 p-3 rounded-full text-red-400 w-12 h-12 flex items-center justify-center"><i class="fas fa-tachometer-alt"></i></div>
                            <div>
                                <h4 class="text-white font-semibold">Shared Hosting is Slow</h4>
                                <p class="text-gray-400 text-sm">Your website load times are suffering due to shared resources.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 glass-panel p-4 rounded-lg items-center">
                            <div class="bg-blue-500/20 p-3 rounded-full text-blue-400 w-12 h-12 flex items-center justify-center"><i class="fas fa-chart-line"></i></div>
                            <div>
                                <h4 class="text-white font-semibold">Traffic is Increasing</h4>
                                <p class="text-gray-400 text-sm">You are hitting resource limits on your current plan.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 glass-panel p-4 rounded-lg items-center">
                            <div class="bg-orange-500/20 p-3 rounded-full text-orange-400 w-12 h-12 flex items-center justify-center"><i class="fas fa-terminal"></i></div>
                            <div>
                                <h4 class="text-white font-semibold">Need Root Access</h4>
                                <p class="text-gray-400 text-sm">You need to configure the server or install custom software.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 glass-panel p-4 rounded-lg items-center">
                            <div class="bg-green-500/20 p-3 rounded-full text-green-400 w-12 h-12 flex items-center justify-center"><i class="fas fa-lock"></i></div>
                            <div>
                                <h4 class="text-white font-semibold">Need Better Security</h4>
                                <p class="text-gray-400 text-sm">Running eCommerce and need a completely isolated environment.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Who should use -->
                <div>
                    <h2 class="text-3xl font-bold font-montserrat text-white mb-8">Who Should Use VPS Hosting?</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="glass-panel p-5 rounded-xl hover-lift border-t-2 border-t-orange-500">
                            <i class="fas fa-building text-2xl text-gray-300 mb-3"></i>
                            <h4 class="text-white font-semibold mb-1">Business Websites</h4>
                            <p class="text-xs text-gray-400">Professional sites needing high uptime.</p>
                        </div>
                        <div class="glass-panel p-5 rounded-xl hover-lift border-t-2 border-t-blue-500">
                            <i class="fas fa-code text-2xl text-gray-300 mb-3"></i>
                            <h4 class="text-white font-semibold mb-1">Agencies & Devs</h4>
                            <p class="text-xs text-gray-400">Host multiple client sites efficiently.</p>
                        </div>
                        <div class="glass-panel p-5 rounded-xl hover-lift border-t-2 border-t-green-500">
                            <i class="fas fa-shopping-cart text-2xl text-gray-300 mb-3"></i>
                            <h4 class="text-white font-semibold mb-1">eCommerce & SaaS</h4>
                            <p class="text-xs text-gray-400">Secure, fast environment for transactions.</p>
                        </div>
                        <div class="glass-panel p-5 rounded-xl hover-lift border-t-2 border-t-purple-500">
                            <i class="fas fa-brain text-2xl text-gray-300 mb-3"></i>
                            <h4 class="text-white font-semibold mb-1">AI & LLM Apps</h4>
                            <p class="text-xs text-gray-400">Compute-heavy tasks needing dedicated RAM.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 7. VPS Hosting Benefits -->
    <section class="py-20 section-dark">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">Benefits of VPS Hosting</h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-12">Unlock the full potential of your online presence.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="glass-panel p-6 rounded-xl hover-lift text-left">
                    <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center mb-4 text-orange-400 text-xl">
                        <i class="fas fa-fighter-jet"></i>
                    </div>
                    <h4 class="text-white font-bold mb-2">Better Performance</h4>
                    <p class="text-sm text-gray-400">Faster loading times resulting in better SEO and user experience.</p>
                </div>
                <div class="glass-panel p-6 rounded-xl hover-lift text-left">
                    <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center mb-4 text-orange-400 text-xl">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <h4 class="text-white font-bold mb-2">Dedicated Resources</h4>
                    <p class="text-sm text-gray-400">Your RAM and CPU are entirely yours, never shared with others.</p>
                </div>
                <div class="glass-panel p-6 rounded-xl hover-lift text-left">
                    <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center mb-4 text-orange-400 text-xl">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h4 class="text-white font-bold mb-2">Improved Security</h4>
                    <p class="text-sm text-gray-400">Isolated virtual environments prevent cross-site contamination.</p>
                </div>
                <div class="glass-panel p-6 rounded-xl hover-lift text-left">
                    <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center mb-4 text-orange-400 text-xl">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </div>
                    <h4 class="text-white font-bold mb-2">Scalability</h4>
                    <p class="text-sm text-gray-400">Easily upgrade your server resources on the fly as traffic spikes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. How to Choose & 9. Comparison -->
    <section class="py-20 section-darker border-t border-gray-800">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <!-- How to choose -->
                <div class="lg:col-span-5">
                    <h2 class="text-3xl font-bold font-montserrat text-white mb-6">How to Choose the Right VPS Plan</h2>
                    <p class="text-gray-400 mb-6">Not sure which plan fits you? Consider these factors:</p>
                    
                    <ul class="space-y-4">
                        <li class="flex gap-3 items-start">
                            <div class="bg-gray-800 p-2 rounded text-orange-400"><i class="fas fa-microchip"></i></div>
                            <div>
                                <h4 class="text-white font-medium">CPU Requirements</h4>
                                <p class="text-sm text-gray-400">More cores mean better multitasking. Crucial for dynamic sites and gaming servers.</p>
                            </div>
                        </li>
                        <li class="flex gap-3 items-start">
                            <div class="bg-gray-800 p-2 rounded text-orange-400"><i class="fas fa-memory"></i></div>
                            <div>
                                <h4 class="text-white font-medium">RAM Sizing</h4>
                                <p class="text-sm text-gray-400">Determine memory based on concurrent visitors and backend processes (e.g., databases).</p>
                            </div>
                        </li>
                        <li class="flex gap-3 items-start">
                            <div class="bg-gray-800 p-2 rounded text-orange-400"><i class="fas fa-hdd"></i></div>
                            <div>
                                <h4 class="text-white font-medium">Storage (NVMe)</h4>
                                <p class="text-sm text-gray-400">Estimate your OS size, website files, databases, and backup storage needs.</p>
                            </div>
                        </li>
                        <li class="flex gap-3 items-start">
                            <div class="bg-gray-800 p-2 rounded text-orange-400"><i class="fas fa-cogs"></i></div>
                            <div>
                                <h4 class="text-white font-medium">Managed vs Unmanaged</h4>
                                <p class="text-sm text-gray-400">Do you need us to manage updates and security, or are you a sysadmin?</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Comparison Table -->
                <div class="lg:col-span-7">
                    <div class="glass-panel rounded-2xl overflow-hidden shadow-2xl">
                        <div class="p-6 bg-gray-900 border-b border-gray-800">
                            <h3 class="text-xl font-bold text-white text-center">VPS vs Shared Hosting</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-800/50">
                                        <th class="p-4 text-gray-300 font-medium w-2/5">Feature</th>
                                        <th class="p-4 text-gray-300 font-medium text-center w-1/4">Shared Hosting</th>
                                        <th class="p-4 text-white font-bold text-center w-1/3 bg-orange-500/10">VPS Hosting</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-400 text-sm">
                                    <tr class="border-b border-gray-800">
                                        <td class="p-4">Dedicated Resources (CPU/RAM)</td>
                                        <td class="p-4 text-center"><i class="fas fa-times cross-icon"></i></td>
                                        <td class="p-4 text-center bg-orange-500/5"><i class="fas fa-check check-icon"></i></td>
                                    </tr>
                                    <tr class="border-b border-gray-800">
                                        <td class="p-4">Root/Administrator Access</td>
                                        <td class="p-4 text-center"><i class="fas fa-times cross-icon"></i></td>
                                        <td class="p-4 text-center bg-orange-500/5"><i class="fas fa-check check-icon"></i></td>
                                    </tr>
                                    <tr class="border-b border-gray-800">
                                        <td class="p-4">Environment Isolation</td>
                                        <td class="p-4 text-center"><i class="fas fa-times cross-icon"></i></td>
                                        <td class="p-4 text-center bg-orange-500/5"><i class="fas fa-check check-icon"></i></td>
                                    </tr>
                                    <tr class="border-b border-gray-800">
                                        <td class="p-4">Custom Software Installation</td>
                                        <td class="p-4 text-center"><i class="fas fa-times cross-icon"></i></td>
                                        <td class="p-4 text-center bg-orange-500/5"><i class="fas fa-check check-icon"></i></td>
                                    </tr>
                                    <tr class="border-b border-gray-800">
                                        <td class="p-4">Traffic Handling</td>
                                        <td class="p-4 text-center">Low to Medium</td>
                                        <td class="p-4 text-center bg-orange-500/5 font-semibold text-orange-400">High Traffic</td>
                                    </tr>
                                    <tr>
                                        <td class="p-4">Best For</td>
                                        <td class="p-4 text-center text-xs">Small blogs, startups</td>
                                        <td class="p-4 text-center bg-orange-500/5 text-xs text-gray-200">eCommerce, SaaS, Agencies</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 10. Performance & Infrastructure & 11. Security -->
    <section id="features" class="py-20 section-dark">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">Enterprise-Grade Infrastructure</h2>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto">Powered by cutting-edge hardware and proactive security protocols.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Performance -->
                <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <i class="fas fa-server text-9xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-6 relative z-10"><span class="text-orange-400">High-Performance</span> Specs</h3>
                    <ul class="space-y-4 relative z-10">
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-hdd text-orange-500 w-5"></i> <strong>NVMe SSD Storage</strong> for up to 10x faster I/O speeds.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-microchip text-orange-500 w-5"></i> <strong>AMD EPYC & Intel Xeon</strong> latest generation processors.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-layer-group text-orange-500 w-5"></i> <strong>KVM Virtualization</strong> for true hardware isolation.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-network-wired text-orange-500 w-5"></i> <strong>Redundant Network</strong> with Tier III Data Centers.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-database text-orange-500 w-5"></i> <strong>RAID Storage</strong> configurations for data integrity.</li>
                    </ul>
                </div>

                <!-- Security -->
                <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <i class="fas fa-shield-alt text-9xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-6 relative z-10"><span class="text-orange-400">Advanced</span> Security</h3>
                    <ul class="space-y-4 relative z-10">
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-ban text-orange-500 w-5"></i> <strong>DDoS Protection</strong> filters malicious traffic instantly.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-fire-alt text-orange-500 w-5"></i> <strong>Dedicated Firewall</strong> capabilities.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-bug text-orange-500 w-5"></i> <strong>Malware Protection & Security Updates</strong>.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-history text-orange-500 w-5"></i> <strong>Snapshot Recovery</strong> and automated backup systems.</li>
                        <li class="flex items-center gap-3 text-gray-300"><i class="fas fa-lock text-orange-500 w-5"></i> <strong>Free SSL</strong> & robust Access Control.</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- 12. OS & Control Panels -->
    <section class="py-20 section-darker border-y border-gray-800">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold font-montserrat text-white mb-4">Choose Your Stack</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Deploy your favorite Linux distribution or Windows Server, paired with top control panels.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- OS -->
                <div>
                    <h3 class="text-xl font-bold text-white mb-6 text-center">Operating Systems</h3>
                    <div class="flex flex-wrap justify-center gap-6">
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-24 hover-lift">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/ubuntu/ubuntu-plain.svg" class="w-10 h-10 mb-2">
                            <span class="text-xs text-gray-400">Ubuntu</span>
                        </div>
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-24 hover-lift">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/debian/debian-original.svg" class="w-10 h-10 mb-2">
                            <span class="text-xs text-gray-400">Debian</span>
                        </div>
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-24 hover-lift">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/centos/centos-original.svg" class="w-10 h-10 mb-2">
                            <span class="text-xs text-gray-400">CentOS</span>
                        </div>
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-24 hover-lift">
                            <img src="https://img.icons8.com/color/48/000000/linux.png" class="w-10 h-10 mb-2">
                            <span class="text-xs text-gray-400">AlmaLinux</span>
                        </div>
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-24 hover-lift">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/windows8/windows8-original.svg" class="w-10 h-10 mb-2">
                            <span class="text-xs text-gray-400">Windows</span>
                        </div>
                    </div>
                </div>
                
                <!-- Panels -->
                <div>
                    <h3 class="text-xl font-bold text-white mb-6 text-center">Control Panels</h3>
                    <div class="flex flex-wrap justify-center gap-6">
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-28 hover-lift">
                            <i class="fas fa-cogs text-3xl text-orange-500 mb-2"></i>
                            <span class="text-xs text-gray-400">cPanel</span>
                        </div>
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-28 hover-lift">
                            <i class="fas fa-server text-3xl text-blue-500 mb-2"></i>
                            <span class="text-xs text-gray-400">Plesk</span>
                        </div>
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-28 hover-lift">
                            <i class="fas fa-tools text-3xl text-green-500 mb-2"></i>
                            <span class="text-xs text-gray-400">DirectAdmin</span>
                        </div>
                        <div class="flex flex-col items-center bg-gray-900 p-4 rounded-xl border border-gray-800 w-28 hover-lift">
                            <i class="fas fa-rocket text-3xl text-purple-500 mb-2"></i>
                            <span class="text-xs text-gray-400">CyberPanel</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. Website Migration & 15. Custom Plan -->
    <section class="py-20 section-dark">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Migration -->
            <div class="glass-panel p-8 rounded-2xl flex flex-col justify-center items-start relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 opacity-20">
                    <i class="fas fa-exchange-alt text-[150px] text-orange-500"></i>
                </div>
                <div class="bg-orange-500/20 text-orange-400 font-bold px-3 py-1 rounded-full text-xs uppercase tracking-wider mb-4">Free Service</div>
                <h3 class="text-2xl font-bold text-white mb-4">Seamless Website Migration</h3>
                <p class="text-gray-400 mb-6 max-w-md">Moving to a new server shouldn't be stressful. Our expert team will migrate your websites, databases, and emails from your old host to our VPS with zero downtime, completely free of charge.</p>
                <a href="#" class="text-orange-400 hover:text-orange-300 font-medium inline-flex items-center z-10">Learn about migration <i class="fas fa-arrow-right ml-2"></i></a>
            </div>

            <!-- Custom Plan -->
            <div class="bg-gradient-to-br from-orange-600 to-orange-800 p-8 rounded-2xl flex flex-col justify-center items-start text-white shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl -mr-20 -mt-20"></div>
                <h3 class="text-2xl font-bold mb-4 relative z-10">Need a Custom VPS Configuration?</h3>
                <p class="text-orange-100 mb-6 max-w-md relative z-10">Tailored CPU, RAM, NVMe storage, and specific network requirements. Tell us your workload, and our engineers will design a personalized architecture and pricing plan.</p>
                <a href="{{ route('contact') }}" class="bg-white text-orange-700 hover:bg-gray-100 font-bold py-3 px-6 rounded-lg transition-colors shadow-lg relative z-10">
                    Consult an Expert
                </a>
            </div>

        </div>
    </section>

    <!-- 17. FAQ Section -->
    <section class="py-20 section-darker">
        <div class="container max-w-3xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat text-white mb-4">Frequently Asked Questions</h2>
            </div>
            
            <div class="space-y-4">
                <div class="glass-panel rounded-lg">
                    <button class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-semibold text-white">What is VPS Hosting?</span>
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-5 text-gray-400 border-t border-gray-700/50 pt-4">
                        <p>VPS stands for Virtual Private Server. It provides you with dedicated resources (CPU, RAM, storage) on a physical server partitioned by a hypervisor. This guarantees performance isolation, unlike shared hosting.</p>
                    </div>
                </div>

                <div class="glass-panel rounded-lg">
                    <button class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-semibold text-white">Do I get full root access?</span>
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-5 text-gray-400 border-t border-gray-700/50 pt-4">
                        <p>Yes! Every unmanaged and semi-managed VPS plan comes with full root (administrator) access, allowing you complete freedom to install custom software and configure the environment.</p>
                    </div>
                </div>

                <div class="glass-panel rounded-lg">
                    <button class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-semibold text-white">Is it easy to upgrade my VPS?</span>
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-5 text-gray-400 border-t border-gray-700/50 pt-4">
                        <p>Absolutely. Our cloud infrastructure allows you to scale your CPU, RAM, and storage instantly through your client area as your business grows, usually with minimal to no downtime.</p>
                    </div>
                </div>

                <div class="glass-panel rounded-lg">
                    <button class="faq-toggle w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-semibold text-white">What is the difference between Managed and Unmanaged VPS?</span>
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-5 text-gray-400 border-t border-gray-700/50 pt-4">
                        <p>Unmanaged VPS requires you to handle OS updates, security, and software configurations. Managed VPS means our expert team takes care of server maintenance, proactive monitoring, and security patches for you.</p>
                    </div>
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
          "name": "What is VPS Hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "VPS stands for Virtual Private Server. It provides you with dedicated resources (CPU, RAM, storage) on a physical server partitioned by a hypervisor. This guarantees performance isolation, unlike shared hosting."
          }
        },
        {
          "@@type": "Question",
          "name": "Do I get full root access?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes! Every unmanaged and semi-managed VPS plan comes with full root (administrator) access, allowing you complete freedom to install custom software and configure the environment."
          }
        }
      ]
    }
    </script>
    @endpush

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // FAQ Toggle
            const faqToggles = document.querySelectorAll('.faq-toggle');
            faqToggles.forEach(toggle => {
                toggle.addEventListener('click', function () {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('i');
                    
                    // Close all others
                    document.querySelectorAll('.faq-content').forEach(c => {
                        if (c !== content && !c.classList.contains('hidden')) {
                            c.classList.add('hidden');
                            c.previousElementSibling.querySelector('i').classList.remove('rotate-180');
                        }
                    });

                    content.classList.toggle('hidden');
                    icon.classList.toggle('rotate-180');
                });
            });

            // Advanced Dynamic Pricing Script
            const billingBtns = document.querySelectorAll('.billing-btn');
            const planCards = document.querySelectorAll('.plan-card');
            
            function updatePrices(period) {
                // Update Button Styles
                billingBtns.forEach(btn => {
                    if (btn.dataset.period === period) {
                        btn.className = 'billing-btn bg-orange-600 text-white px-5 py-2 rounded-lg font-medium transition-all ' + (btn.dataset.period === 'annually' ? 'relative' : '');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    } else {
                        btn.className = 'billing-btn text-gray-300 hover:text-white px-5 py-2 rounded-lg font-medium transition-all ' + (btn.dataset.period === 'annually' ? 'relative' : '');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    }
                });

                // Get months multiplier
                const monthsMap = {
                    'monthly': 1,
                    'quarterly': 3,
                    'semiannually': 6,
                    'annually': 12,
                    'biennially': 24
                };
                const months = monthsMap[period];

                // Update cards
                planCards.forEach(card => {
                    const priceEl = card.querySelector('.plan-price');
                    const currSymbolEl = card.querySelector('.curr-symbol');
                    const descEl = card.querySelector('.plan-total-desc');
                    const originalPriceEl = card.querySelector('.original-price');
                    const discountBadge = card.querySelector('.discount-badge');
                    const discountVal = card.querySelector('.discount-val');
                    
                    if (!priceEl) return;

                    // Parse data
                    const currPrefix = priceEl.dataset.curr || '$';
                    const monthlyBaseStr = priceEl.dataset.monthly;
                    if(!monthlyBaseStr) return; // If monthly is not present something is wrong
                    const monthlyBase = parseFloat(monthlyBaseStr) || 0;
                    
                    const periodPriceStr = priceEl.dataset[period];
                    
                    // If plan doesn't support this period, fallback to monthly
                    if (!periodPriceStr || periodPriceStr === "") {
                        return;
                    }

                    const periodPrice = parseFloat(periodPriceStr);
                    const equivalentMonthly = (periodPrice / months).toFixed(2);
                    
                    // Format currency symbol
                    currSymbolEl.textContent = currPrefix;
                    priceEl.textContent = equivalentMonthly;

                    // Update description text
                    if(period === 'monthly') {
                        descEl.textContent = 'Billed monthly';
                        originalPriceEl.classList.add('hidden');
                        discountBadge.classList.add('hidden');
                    } else {
                        descEl.textContent = `${currPrefix}${periodPrice.toFixed(2)} billed every ${months > 1 ? months + ' months' : 'month'}`;
                        
                        // Calculate discount
                        const baseTotal = monthlyBase * months;
                        const savings = baseTotal - periodPrice;
                        
                        // Small buffer for floating point inaccuracies
                        if (savings > 0.01) {
                            const pct = Math.round((savings / baseTotal) * 100);
                            originalPriceEl.textContent = `${currPrefix}${baseTotal.toFixed(2)}`;
                            originalPriceEl.classList.remove('hidden');
                            
                            discountVal.textContent = pct;
                            discountBadge.classList.remove('hidden');
                        } else {
                            originalPriceEl.classList.add('hidden');
                            discountBadge.classList.add('hidden');
                        }
                    }
                });
            }

            // Bind click events
            billingBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    updatePrices(this.dataset.period);
                });
            });

            // Init default
            updatePrices('monthly'); // Starting with monthly as baseline, or user can toggle
            
        });
    </script>

</x-hosting-layout>
