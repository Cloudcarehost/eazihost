<x-hosting-layout title="VPS Hosting - High Performance Virtual Private Servers"
    description="Boost performance with our High Availability VPS hosting. NVMe SSDs, root access, DDoS protection, and 24/7 expert support.">
    
    @section('title', 'Managed VPS Hosting for High Performance | CloudCareHost')
    @section('meta_description', 'Launch secure, scalable VPS servers with dedicated resources, complete control, and reliability. 99.9% Guaranteed Uptime and 24/7 Support.')
    @section('meta_keywords', 'vps hosting, managed vps, linux vps, windows vps, nvme vps, scalable vps, cloudcarehost vps')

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

    <!-- 1. Hero Section (2-Column) -->
    <section class="pt-24 pb-16 relative overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-montserrat mb-6 text-white leading-tight">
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

                @if($startingPrice !== null)
                    <div class="mb-8">
                        <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
                        <div class="text-4xl font-extrabold text-white font-montserrat">
                            {{ $currencyPrefix }}{{ number_format($startingPrice, 2) }}<span class="text-lg text-gray-500 font-normal">/mo</span>
                        </div>
                    </div>
                @endif
                
                <a href="#plansData" class="inline-block bg-orange-600 hover:bg-orange-500 text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(234,88,12,0.3)] hover:shadow-[0_0_30px_rgba(234,88,12,0.6)]">
                    View VPS Plans
                </a>
            </div>
            
            <!-- Hero Image: Faded and dark styled -->
            <div class="relative hidden lg:block">
                <div class="absolute inset-0 bg-orange-500/10 blur-[80px] rounded-full"></div>
                <img src="{{ asset('images/vps_hero.png') }}" onerror="this.src='https://illustrations.popsy.co/amber/server-rack.svg'" alt="VPS Server" class="relative z-10 w-full opacity-80 filter drop-shadow-[0_0_30px_rgba(249,115,22,0.2)] mix-blend-screen faded-img hover-lift">
            </div>
        </div>
    </section>
    
    <!-- 2. Trust Section (Thin Dark Bar) -->
    <section class="py-6 bg-gray-900/40 border-y border-gray-800/50 mb-16 relative z-10">
        <div class="container mx-auto px-4 flex flex-wrap justify-center gap-8 md:gap-16 text-center text-sm md:text-base">
            <div class="flex items-center gap-3"><i class="fas fa-shield-alt text-orange-500 text-xl"></i><span class="font-bold tracking-wide text-white">99.9% Uptime Guarantee</span></div>
            <div class="flex items-center gap-3"><i class="fas fa-undo text-orange-500 text-xl"></i><span class="font-bold tracking-wide text-white">7-Day Money-Back Guarantee</span></div>
            <div class="flex items-center gap-3"><i class="fas fa-bolt text-orange-500 text-xl"></i><span class="font-bold tracking-wide text-white">Instant VPS Deployment</span></div>
        </div>
    </section>

    <!-- 3. Plans Section -->
    <section id="plansData" class="py-16 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat mb-4 text-white">Choose the Right VPS Plan for Your Workload</h2>
                <p class="text-gray-400 max-w-3xl mx-auto text-lg">Choose a VPS plan that matches your workload today and scales effortlessly as your business grows. Every plan delivers dedicated resources, complete server control, and reliable performance.</p>
            </div>

            <div class="flex justify-center mb-12">
                <div class="bg-gray-900/60 p-1.5 rounded-xl border border-gray-800/50 inline-flex flex-wrap justify-center gap-1 shadow-lg backdrop-blur-md">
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
                @foreach($data as $plan)
                    <div class="pricing-card rounded-2xl overflow-hidden flex flex-col" data-plan="{{ $plan->slug2 }}">
                        @if($loop->index == 1)
                            <div class="bg-gradient-to-r from-orange-600 to-amber-500 text-center py-2 text-xs font-bold text-white uppercase tracking-wider">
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
                                @php
                                    $features = json_decode($plan->features_json);
                                @endphp
                                @if($features)
                                    @foreach($features as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                @endif
                            </ul>
                            
                            <a href="{{ $plan->product_url }}" class="block w-full text-center py-3.5 px-4 rounded-xl font-bold transition-all border border-orange-500 text-orange-500 hover:bg-orange-500 hover:text-white mt-auto">
                                Select Plan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 4. What is VPS (Side-by-Side) -->
    <section class="py-20 relative z-10 border-t border-gray-900">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1 relative flex justify-center">
                    <div class="absolute inset-0 bg-blue-500/10 blur-[80px] rounded-full"></div>
                    <img src="{{ asset('images/vps_architecture.png') }}" onerror="this.src='https://illustrations.popsy.co/amber/keynote-presentation.svg'" alt="VPS Architecture" class="relative z-10 w-full max-w-md mx-auto opacity-80 filter drop-shadow-[0_0_20px_rgba(255,255,255,0.05)] faded-img hover-lift">
                </div>
                <div class="order-1 lg:order-2 section-accent p-6 rounded-r-xl">
                    <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">What Is VPS Hosting?</h2>
                    <p class="text-gray-400 text-lg mb-4 leading-relaxed">
                        VPS (Virtual Private Server) hosting is a hosting solution that uses KVM virtualization to divide a physical server into multiple independent virtual servers. Each VPS has its own dedicated CPU, RAM, storage, operating system, and full root access, allowing you to run websites, applications, and business workloads with greater performance, security, and flexibility than shared hosting.
                    </p>
                    <p class="text-gray-400 text-lg leading-relaxed">
                        Whether you choose a Linux VPS or Windows VPS, your server operates in an isolated environment, giving you consistent resources and complete control without affecting other users on the same physical hardware.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Businesses Choose (Minimal Icon Boxes) -->
    <section class="py-20 bg-[#0a0a0a] relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center font-montserrat text-white">Why Businesses Choose VPS Hosting</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="icon-box-minimal">
                    <i class="fas fa-server text-2xl text-orange-500 mb-4 block"></i>
                    <h3 class="text-lg font-bold mb-2 text-white">Dedicated Resources</h3>
                    <p class="text-gray-500 text-sm">Receive guaranteed CPU, RAM, and storage for reliable performance, even during periods of high traffic.</p>
                </div>
                <div class="icon-box-minimal">
                    <i class="fas fa-terminal text-2xl text-orange-500 mb-4 block"></i>
                    <h3 class="text-lg font-bold mb-2 text-white">Full Root Access</h3>
                    <p class="text-gray-500 text-sm">Install custom software, configure server settings, and manage your VPS with complete administrative control.</p>
                </div>
                <div class="icon-box-minimal">
                    <i class="fas fa-lock text-2xl text-orange-500 mb-4 block"></i>
                    <h3 class="text-lg font-bold mb-2 text-white">Secure Server Isolation</h3>
                    <p class="text-gray-500 text-sm">Every virtual machine runs independently through a hypervisor, helping improve security and workload isolation.</p>
                </div>
                <div class="icon-box-minimal">
                    <i class="fab fa-linux text-2xl text-orange-500 mb-4 block"></i>
                    <h3 class="text-lg font-bold mb-2 text-white">Flexible OS</h3>
                    <p class="text-gray-500 text-sm">Choose from popular Linux VPS distributions or Windows VPS to match your application requirements.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Why Choose CloudCareHost (Zig-Zag / Asymmetrical) -->
    <section class="py-20 relative z-10 border-b border-gray-900">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-1 sticky top-24 self-start">
                <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">Why Choose CloudCareHost VPS?</h2>
                <p class="text-gray-400 text-base leading-relaxed mb-6">Whether you're hosting a business website, deploying applications, or managing production workloads, your infrastructure should support growth without creating unnecessary complexity.</p>
                <p class="text-gray-400 text-base leading-relaxed">CloudCareHost VPS combines dedicated resources, modern hardware, and expert support to deliver a hosting environment built for performance, flexibility, and long-term reliability.</p>
            </div>
            
            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-10">
                <div class="flex items-start gap-4">
                    <i class="fas fa-microchip text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">Dedicated CPU & RAM</h3>
                        <p class="text-sm text-gray-500">Your VPS is allocated dedicated processing power and memory, ensuring consistent performance without competing for resources.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-hdd text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">High-Speed NVMe SSD</h3>
                        <p class="text-sm text-gray-500">Enterprise NVMe storage reduces data access times, helping websites and databases respond more quickly.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-shield-virus text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">Enterprise Security & DDoS</h3>
                        <p class="text-sm text-gray-500">Built-in security measures and network-level DDoS mitigation protect your server from common online threats.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-rocket text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">Instant Deployment</h3>
                        <p class="text-sm text-gray-500">Launch your server in minutes and increase computing resources whenever your business requirements grow.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-user-cog text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">Full Root Access</h3>
                        <p class="text-sm text-gray-500">Manage your VPS on your terms. Install preferred software, configure services, and customize the server environment.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-stopwatch text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">99.9% Uptime Infrastructure</h3>
                        <p class="text-sm text-gray-500">Redundant infrastructure and proactive monitoring are designed to keep your applications available with minimal interruption.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-exchange-alt text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">Free Website Migration</h3>
                        <p class="text-sm text-gray-500">Moving from another hosting provider? Our specialists help transfer your websites and server data with minimal disruption.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-headset text-orange-500 text-xl mt-1"></i>
                    <div>
                        <h3 class="font-bold text-white mb-1">24/7 Expert Tech Support</h3>
                        <p class="text-sm text-gray-500">Our experienced support team is available around the clock to assist with troubleshooting and technical guidance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. How Does VPS Work (Vertical Timeline) -->
    <section class="py-20 relative z-10 bg-[#080808]">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold mb-6 text-center font-montserrat text-white">How Does VPS Hosting Work?</h2>
            <p class="text-gray-400 text-center mb-12">VPS hosting uses KVM virtualization to split a physical server into multiple independent virtual machines (VMs). Because every virtual server runs in an isolated environment, your websites benefit from consistent performance.</p>
            
            <div class="space-y-8 pl-4 border-l-2 border-gray-800 ml-4 md:ml-0">
                <div class="timeline-step">
                    <h4 class="font-bold text-lg text-white mb-1">1. Physical Server</h4>
                    <p class="text-gray-500 text-sm">Enterprise-grade hardware provides the computing power and storage that host multiple virtual servers.</p>
                </div>
                <div class="timeline-step">
                    <h4 class="font-bold text-lg text-white mb-1">2. Hypervisor</h4>
                    <p class="text-gray-500 text-sm">The hypervisor uses KVM virtualization to create and manage isolated virtual machines on the physical server.</p>
                </div>
                <div class="timeline-step">
                    <h4 class="font-bold text-lg text-white mb-1">3. Virtual Machine (VPS)</h4>
                    <p class="text-gray-500 text-sm">Each VPS runs independently with its own operating system, dedicated resources, and server environment.</p>
                </div>
                <div class="timeline-step">
                    <h4 class="font-bold text-lg text-white mb-1">4. Dedicated Resources</h4>
                    <p class="text-gray-500 text-sm">CPU, RAM, and storage are allocated to your VPS, delivering predictable performance for websites and applications.</p>
                </div>
                <div class="timeline-step">
                    <h4 class="font-bold text-lg text-white mb-1">5. Full User Access</h4>
                    <p class="text-gray-500 text-sm">With full root access, you can install software, configure the server, and manage your hosting environment without restrictions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Signs It's Time to Upgrade (Grid with distinct borders) -->
    <section class="py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-4 text-center font-montserrat text-white">Signs It's Time to Upgrade to VPS Hosting</h2>
            <p class="text-center text-gray-400 max-w-3xl mx-auto mb-12">As your website or application grows, shared hosting may no longer provide the performance, flexibility, or control you need. Upgrading to a VPS gives you dedicated resources and greater stability.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="border border-gray-800 bg-gray-900/30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-tachometer-alt"></i></div>
                    <h4 class="font-bold text-white mb-2">Your Website Loads Slowly</h4>
                    <p class="text-gray-500 text-sm">Growing traffic or resource-intensive applications can affect performance on shared hosting.</p>
                </div>
                <div class="border border-gray-800 bg-gray-900/30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-chart-line"></i></div>
                    <h4 class="font-bold text-white mb-2">Your Traffic Is Increasing</h4>
                    <p class="text-gray-500 text-sm">A VPS provides dedicated CPU and RAM to handle more visitors without compromising speed.</p>
                </div>
                <div class="border border-gray-800 bg-gray-900/30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-key"></i></div>
                    <h4 class="font-bold text-white mb-2">You Need Full Root Access</h4>
                    <p class="text-gray-500 text-sm">Install custom software, configure server settings, and manage your environment with complete administrative control.</p>
                </div>
                <div class="border border-gray-800 bg-gray-900/30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-cogs"></i></div>
                    <h4 class="font-bold text-white mb-2">Special Requirements</h4>
                    <p class="text-gray-500 text-sm">Run custom frameworks, development tools, or software that shared hosting doesn't support.</p>
                </div>
                <div class="border border-gray-800 bg-gray-900/30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-shopping-cart"></i></div>
                    <h4 class="font-bold text-white mb-2">You Manage an Online Store</h4>
                    <p class="text-gray-500 text-sm">eCommerce websites require reliable performance, security, and consistent uptime to deliver a smooth shopping experience.</p>
                </div>
                <div class="border border-gray-800 bg-gray-900/30 p-6 rounded-xl hover:border-orange-500/50 transition-colors hover-lift">
                    <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center mb-4 text-orange-500"><i class="fas fa-shield-alt"></i></div>
                    <h4 class="font-bold text-white mb-2">Security Is a Higher Priority</h4>
                    <p class="text-gray-500 text-sm">An isolated VPS environment helps reduce risks while giving you greater control over security configurations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Who Should Use VPS (Marquee / Pill Tags layout) -->
    <section class="py-12 relative z-10 bg-[#0c0c0c] border-y border-gray-800">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="md:w-1/3">
                    <h2 class="text-2xl font-bold font-montserrat text-white">Who Should Use VPS Hosting?</h2>
                    <p class="text-gray-500 text-sm mt-2">A practical choice for individuals and businesses that need greater flexibility, stronger performance, and more control.</p>
                </div>
                <div class="md:w-2/3 flex flex-wrap gap-3">
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">Business Websites</span><span class="text-xs text-gray-400">Consistent performance</span></div>
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">Agencies & Developers</span><span class="text-xs text-gray-400">Custom environments</span></div>
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">High-Traffic Websites</span><span class="text-xs text-gray-400">Handle more visitors</span></div>
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">eCommerce Stores</span><span class="text-xs text-gray-400">Speed and stability</span></div>
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">SaaS Applications</span><span class="text-xs text-gray-400">Scale on demand</span></div>
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">Game Servers</span><span class="text-xs text-gray-400">Low latency uptime</span></div>
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">Enterprise Apps</span><span class="text-xs text-gray-400">Strong isolation</span></div>
                    <div class="bg-gray-800/80 px-4 py-2 rounded-lg border border-gray-700/50"><span class="font-bold text-orange-400 text-sm block">AI & LLM Workloads</span><span class="text-xs text-gray-400">Flexible resources</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. Benefits of VPS Hosting (Image + List) -->
    <section class="py-20 relative z-10">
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
                <img src="{{ asset('images/vps_server_rack.png') }}" onerror="this.src='https://illustrations.popsy.co/amber/work-from-home.svg'" alt="VPS Server Benefits" class="relative z-10 w-full max-w-md opacity-90 mix-blend-screen filter drop-shadow-xl faded-img hover-lift">
            </div>
        </div>
    </section>

    <!-- 11. How to Choose & VPS vs Shared (Card blocks & Table) -->
    <section class="py-20 relative z-10 bg-[#080808]">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="mb-20">
                <h2 class="text-3xl font-bold mb-4 text-center font-montserrat text-white">How to Choose the Right VPS Plan</h2>
                <p class="text-center text-gray-400 max-w-3xl mx-auto mb-10">The best option depends on the applications you run, the amount of traffic you receive, and how much flexibility you expect to need in the future.</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-900/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">CPU Requirements</h4>
                        <p class="text-gray-500 text-sm">High traffic volumes and resource-intensive applications require additional CPU cores.</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">RAM Allocation</h4>
                        <p class="text-gray-500 text-sm">Larger applications, multiple websites, and database-driven platforms benefit from additional RAM.</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Storage Capacity</h4>
                        <p class="text-gray-500 text-sm">Consider website size and databases. NVMe storage is preferred for faster read/write speeds.</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Bandwidth</h4>
                        <p class="text-gray-500 text-sm">Select a plan that aligns with expected traffic levels to maintain a smooth user experience.</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Managed or Unmanaged</h4>
                        <p class="text-gray-500 text-sm">Managed for maintenance help; Unmanaged for full control and experienced admins.</p>
                    </div>
                    <div class="bg-gray-900/50 p-6 border-l-2 border-orange-500 rounded-r-lg">
                        <h4 class="font-bold text-white mb-1">Linux or Windows</h4>
                        <p class="text-gray-500 text-sm">Linux for web servers and open-source; Windows for Microsoft technology stacks.</p>
                    </div>
                </div>
            </div>

            <!-- VS Table -->
            <div class="bg-gray-900/30 border border-gray-800 rounded-2xl overflow-hidden p-1">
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
    <section class="py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-gray-900 border border-gray-800 p-8 md:p-12 rounded-3xl hover:border-gray-600 transition-colors">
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

    <!-- 13. OS & Control Panel (Logos / Flex rows) -->
    <section class="py-20 bg-[#0a0a0a] border-y border-gray-800 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-bold font-montserrat text-white mb-4">Supported Operating Systems & Control Panels</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Choose from a wide variety of industry-leading operating systems and control panels. Install your preferred environment in minutes.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- OS Grid -->
                <div>
                    <h3 class="text-xl font-bold mb-6 text-white text-center lg:text-left"><i class="fas fa-laptop-code text-orange-500 mr-2"></i> Operating Systems</h3>
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-4">
                        <div class="bg-[#050505] border border-gray-800 hover:border-orange-500/50 p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/ubuntu/ubuntu-original.svg" onerror="this.outerHTML='<i class=\'fab fa-linux text-3xl mb-3 text-gray-500\'></i>'" class="w-10 h-10 mb-3 opacity-90" alt="Ubuntu">
                            <span class="text-xs text-gray-400 font-medium">Ubuntu</span>
                        </div>
                        <div class="bg-[#050505] border border-gray-800 hover:border-orange-500/50 p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/debian/debian-original.svg" onerror="this.outerHTML='<i class=\'fab fa-linux text-3xl mb-3 text-gray-500\'></i>'" class="w-10 h-10 mb-3 opacity-90" alt="Debian">
                            <span class="text-xs text-gray-400 font-medium">Debian</span>
                        </div>
                        <div class="bg-[#050505] border border-gray-800 hover:border-orange-500/50 p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/AlmaLinux_logo.svg" onerror="this.outerHTML='<i class=\'fab fa-linux text-3xl mb-3 text-gray-500\'></i>'" class="w-10 h-10 mb-3 opacity-90" alt="AlmaLinux">
                            <span class="text-xs text-gray-400 font-medium">AlmaLinux</span>
                        </div>
                        <div class="bg-[#050505] border border-gray-800 hover:border-orange-500/50 p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/1/15/Rocky_Linux_logo.svg" onerror="this.outerHTML='<i class=\'fab fa-linux text-3xl mb-3 text-gray-500\'></i>'" class="w-10 h-10 mb-3 opacity-90" alt="Rocky Linux">
                            <span class="text-[11px] text-gray-400 font-medium text-center leading-tight">Rocky Linux</span>
                        </div>
                        <div class="bg-[#050505] border border-gray-800 hover:border-orange-500/50 p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/centos/centos-original.svg" onerror="this.outerHTML='<i class=\'fab fa-linux text-3xl mb-3 text-gray-500\'></i>'" class="w-10 h-10 mb-3 opacity-90" alt="CentOS">
                            <span class="text-xs text-gray-400 font-medium">CentOS</span>
                        </div>
                        <div class="bg-[#050505] border border-gray-800 hover:border-orange-500/50 p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/fedora/fedora-original.svg" onerror="this.outerHTML='<i class=\'fab fa-linux text-3xl mb-3 text-gray-500\'></i>'" class="w-10 h-10 mb-3 opacity-90" alt="Fedora">
                            <span class="text-xs text-gray-400 font-medium">Fedora</span>
                        </div>
                        <div class="bg-[#050505] border border-gray-800 hover:border-orange-500/50 p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1 col-span-3 sm:col-span-2">
                            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/windows8/windows8-original.svg" onerror="this.outerHTML='<i class=\'fab fa-windows text-3xl mb-3 text-gray-500\'></i>'" class="w-10 h-10 mb-3 opacity-90" alt="Windows Server">
                            <span class="text-xs text-orange-400 font-bold">Windows Server</span>
                        </div>
                    </div>
                </div>
                
                <!-- Control Panels Grid -->
                <div>
                    <h3 class="text-xl font-bold mb-6 text-white text-center lg:text-left"><i class="fas fa-sliders-h text-orange-500 mr-2"></i> Control Panels</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <div class="bg-gray-900 border border-gray-800 hover:border-orange-500/50 p-5 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/9/91/CPanel_logo.svg" onerror="this.outerHTML='<i class=\'fas fa-cogs text-3xl mb-3 text-gray-500\'></i>'" class="h-10 w-auto mb-3 opacity-90" alt="cPanel">
                            <span class="text-sm text-white font-bold">cPanel</span>
                        </div>
                        <div class="bg-gray-900 border border-gray-800 hover:border-orange-500/50 p-5 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/c/cb/Plesk_logo.svg" onerror="this.outerHTML='<i class=\'fas fa-cogs text-3xl mb-3 text-gray-500\'></i>'" class="h-10 w-auto mb-3 opacity-90" alt="Plesk">
                            <span class="text-sm text-white font-bold">Plesk</span>
                        </div>
                        <div class="bg-gray-900 border border-gray-800 hover:border-orange-500/50 p-5 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://www.directadmin.com/images/da_logo.png" onerror="this.outerHTML='<i class=\'fas fa-cogs text-3xl mb-3 text-gray-500\'></i>'" class="h-10 w-auto mb-3 opacity-90" alt="DirectAdmin">
                            <span class="text-[13px] text-white font-bold">DirectAdmin</span>
                        </div>
                        <div class="bg-gray-900 border border-gray-800 hover:border-orange-500/50 p-5 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Webmin_logo.png" onerror="this.outerHTML='<i class=\'fas fa-cogs text-3xl mb-3 text-gray-500\'></i>'" class="h-10 w-auto mb-3 opacity-90" alt="Webmin">
                            <span class="text-sm text-white font-bold">Webmin</span>
                        </div>
                        <div class="bg-gray-900 border border-gray-800 hover:border-orange-500/50 p-5 rounded-xl flex flex-col items-center justify-center transition-all hover:-translate-y-1 col-span-2 sm:col-span-2">
                            <img src="https://cyberpanel.net/wp-content/uploads/2021/04/cyberpanel-logo-white.png" onerror="this.outerHTML='<i class=\'fas fa-cogs text-3xl mb-3 text-gray-500\'></i>'" class="h-10 w-auto mb-3 opacity-90 filter drop-shadow-[0_0_5px_rgba(255,255,255,0.2)]" alt="CyberPanel">
                            <span class="text-sm text-white font-bold mt-1">CyberPanel</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. Free Website Migration & Custom Config (Asymmetric) -->
    <section class="py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 bg-gray-900/50 p-8 rounded-2xl border border-gray-800 hover-lift">
                <i class="fas fa-exchange-alt text-3xl text-orange-500 mb-4"></i>
                <h3 class="text-2xl font-bold mb-4 text-white">Free Website Migration</h3>
                <p class="text-gray-400 text-sm mb-6 leading-relaxed">Our migration specialists handle the transfer process carefully to minimize downtime and reduce unnecessary interruptions for websites, databases, or an entire server environment.</p>
                <ul class="space-y-2 text-sm text-gray-300">
                    <li><i class="fas fa-check text-orange-500 mr-2"></i> Website & Database migration</li>
                    <li><i class="fas fa-check text-orange-500 mr-2"></i> Email transfer support</li>
                    <li><i class="fas fa-check text-orange-500 mr-2"></i> DNS & Server configuration review</li>
                    <li><i class="fas fa-check text-orange-500 mr-2"></i> Post-migration testing</li>
                </ul>
            </div>
            <div class="lg:col-span-7 bg-gray-900/50 p-8 rounded-2xl border border-gray-800 hover-lift">
                <i class="fas fa-tools text-3xl text-orange-500 mb-4"></i>
                <h3 class="text-2xl font-bold mb-4 text-white">Need a Custom Configuration?</h3>
                <p class="text-gray-400 text-sm mb-6 leading-relaxed">Some projects require more flexibility than standard hosting plans can provide. Our specialists can build a custom environment tailored to your exact requirements.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-gray-300">
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Tailored CPU, RAM, & NVMe storage</div>
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Backup & security configurations</div>
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Flexible operating system options</div>
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Data center location options</div>
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Preferred control panel selection</div>
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Workload-specific optimization</div>
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Dedicated IP addresses</div>
                    <div><i class="fas fa-check text-orange-500 mr-2"></i> Resource upgrades whenever required</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 15. Global Data Centers & Contact -->
    <section class="py-20 relative z-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-[#060606]">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="bg-gradient-to-r from-orange-900/40 to-gray-900/80 border border-orange-500/20 rounded-3xl p-8 md:p-12 mb-12 flex flex-col md:flex-row items-center gap-8 shadow-2xl">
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
    <section class="py-20 relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-bold mb-12 text-center font-montserrat text-white">What Our Customers Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"I moved two business websites from shared hosting to a VPS, and the difference was obvious within the first few days. Page loading times became more consistent, and the migration process was much smoother than I expected."</p>
                    <div><h4 class="font-bold text-white text-sm">Rahul Sharma</h4><span class="text-xs text-gray-600">Pune, India • VPS</span></div>
                </div>
                <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"I've been using the shared hosting plan for my portfolio website for more than a year. The setup process was simple, and whenever I needed help, the support team responded quickly."</p>
                    <div><h4 class="font-bold text-white text-sm">Emily Carter</h4><span class="text-xs text-gray-600">Manchester, UK • Shared</span></div>
                </div>
                <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"Managing our WordPress store became much easier after switching to managed hosting. Updates, backups, and security tasks are handled for us, which gives us more time to focus on the business."</p>
                    <div><h4 class="font-bold text-white text-sm">Jason Miller</h4><span class="text-xs text-gray-600">Austin, USA • WP Hosting</span></div>
                </div>
                <div class="bg-gray-900 border border-gray-800 p-6 rounded-xl flex flex-col hover-lift relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-5 text-6xl text-white"><i class="fas fa-quote-right"></i></div>
                    <div class="flex text-orange-500 mb-4 text-xs"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="text-gray-400 text-sm italic mb-6 flex-grow">"Our applications required a dedicated environment with more resources and complete control over the server. Everything was configured exactly as requested, and the transition was completed without any major issues."</p>
                    <div><h4 class="font-bold text-white text-sm">Lucas Schneider</h4><span class="text-xs text-gray-600">Berlin, Germany • Dedicated</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 17. FAQ Section (Minimal Accordion) -->
    <section class="py-20 relative z-10 bg-[#080808]">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl font-bold mb-10 text-center font-montserrat text-white">Frequently Asked Questions</h2>
            <div class="space-y-3">
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What is VPS hosting?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users.</div>
                </div>
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Is VPS hosting better than shared hosting?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting.</div>
                </div>
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What can I host on a VPS?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads.</div>
                </div>
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        What is the difference between Linux VPS and Windows VPS?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run.</div>
                </div>
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Does VPS hosting include root access?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions.</div>
                </div>
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Can I upgrade my VPS resources later?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change.</div>
                </div>
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800 transition-colors">
                        Is VPS hosting secure?
                        <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm">A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting.</div>
                </div>
                <div class="bg-gray-900/60 border border-gray-800 rounded-lg overflow-hidden">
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
    @push('schema')
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "What is VPS hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users."
          }
        },
        {
          "@@type": "Question",
          "name": "Is VPS hosting better than shared hosting?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting."
          }
        },
        {
          "@@type": "Question",
          "name": "What can I host on a VPS?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads."
          }
        },
        {
          "@@type": "Question",
          "name": "What is the difference between Linux VPS and Windows VPS?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run."
          }
        },
        {
          "@@type": "Question",
          "name": "Does VPS hosting include root access?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions."
          }
        },
        {
          "@@type": "Question",
          "name": "Can I upgrade my VPS resources later?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change."
          }
        },
        {
          "@@type": "Question",
          "name": "Is VPS hosting secure?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting."
          }
        },
        {
          "@@type": "Question",
          "name": "Does CloudCareHost provide migration assistance?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Our team assists with website, database, and server migrations to help simplify the transition process."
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
</x-hosting-layout>
