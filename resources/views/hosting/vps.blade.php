<x-hosting-layout title="VPS Hosting - High Performance Virtual Private Servers"
    description="Boost performance with our High Availability VPS hosting. NVMe SSDs, root access, DDoS protection, and 24/7 expert support.">
    
    @section('title', 'Managed VPS Hosting for High Performance | CloudCareHost')
    @section('meta_description', 'Launch secure, scalable VPS servers with dedicated resources, complete control, and reliability. 99.9% Guaranteed Uptime and 24/7 Support.')
    @section('meta_keywords', 'vps hosting, managed vps, linux vps, windows vps, nvme vps, scalable vps, cloudcarehost vps')

    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #050505; color: #f3f4f6; }
        .glass-panel {
            background: rgba(20, 20, 20, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }
        .gradient-text {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            border-color: rgba(249, 115, 22, 0.4);
        }
        .animated-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            overflow: hidden; z-index: -1;
            background: radial-gradient(circle at 50% 50%, rgba(20, 20, 20, 1) 0%, rgba(5, 5, 5, 1) 100%);
        }
        .animated-bg::before {
            content: '';
            position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(249,115,22,0.03) 0%, transparent 50%);
            animation: rotate 30s linear infinite;
        }
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        section { position: relative; z-index: 10; }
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

    <div class="animated-bg"></div>

    <!-- Hero Section -->
    <section class="pt-24 pb-16">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold font-montserrat mb-6 text-white">
                Managed <span class="gradient-text">VPS Hosting</span> for High Performance
            </h1>
            <p class="text-xl text-gray-400 mb-10 max-w-3xl mx-auto">
                Launch secure, scalable VPS servers with dedicated resources, complete control, and reliability.
            </p>
            
            <div class="flex flex-wrap justify-center gap-4 mb-10">
                <div class="glass-panel px-4 py-2 rounded-full flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm font-medium text-white">99.9% Guaranteed Uptime</span></div>
                <div class="glass-panel px-4 py-2 rounded-full flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm font-medium text-white">High-Speed NVMe Storage</span></div>
                <div class="glass-panel px-4 py-2 rounded-full flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm font-medium text-white">Full Root Server Access</span></div>
                <div class="glass-panel px-4 py-2 rounded-full flex items-center gap-2"><i class="fas fa-check-circle text-orange-500"></i> <span class="text-sm font-medium text-white">24/7 Expert Technical Support</span></div>
            </div>

            @if($startingPrice !== null)
                <div class="mb-10 flex flex-col items-center justify-center gap-2">
                    <span class="text-gray-400 font-medium uppercase tracking-wider text-sm">Starting From:</span>
                    <div class="text-5xl font-extrabold text-white font-montserrat">
                        {{ $currencyPrefix }}{{ number_format($startingPrice, 2) }}<span class="text-xl text-gray-500 font-normal">/month</span>
                    </div>
                </div>
            @endif
            
            <div class="flex justify-center gap-4">
                <a href="#plansData" class="bg-orange-600 hover:bg-orange-500 text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(234,88,12,0.3)] hover:shadow-[0_0_30px_rgba(234,88,12,0.6)]">
                    View VPS Plans
                </a>
            </div>
        </div>
    </section>
    
    <!-- Trust Section -->
    <section class="py-8 glass-panel mx-4 lg:mx-auto max-w-screen-xl rounded-2xl mb-16">
        <div class="container mx-auto px-4 flex flex-wrap justify-center gap-8 md:gap-16 text-center">
            <div class="flex items-center gap-3"><i class="fas fa-shield-alt text-2xl text-orange-500"></i><span class="font-bold tracking-wide text-white">99.9% Uptime Guarantee</span></div>
            <div class="flex items-center gap-3"><i class="fas fa-undo text-2xl text-orange-500"></i><span class="font-bold tracking-wide text-white">7-Day Money-Back Guarantee</span></div>
            <div class="flex items-center gap-3"><i class="fas fa-bolt text-2xl text-orange-500"></i><span class="font-bold tracking-wide text-white">Instant VPS Deployment</span></div>
        </div>
    </section>

    <!-- Plans Section -->
    <section id="plansData" class="py-16">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold font-montserrat mb-4 text-white">Choose the Right VPS Plan for Your Workload</h2>
                <p class="text-gray-400 max-w-3xl mx-auto text-lg">Choose a VPS plan that matches your workload today and scales effortlessly as your business grows. Every plan delivers dedicated resources, complete server control, and reliable performance.</p>
            </div>

            <div class="flex justify-center mb-12">
                <div class="glass-panel p-1.5 rounded-xl inline-flex flex-wrap justify-center gap-1 shadow-lg">
                    <button data-period="monthly" class="billing-btn bg-orange-600 text-white px-6 py-2.5 rounded-lg font-medium transition-all">1 Month</button>
                    <button data-period="quarterly" class="billing-btn text-gray-300 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">3 Months</button>
                    <button data-period="semiannually" class="billing-btn text-gray-300 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">6 Months</button>
                    <button data-period="annually" class="billing-btn text-gray-300 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all relative">
                        12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>
                    </button>
                    <button data-period="biennially" class="billing-btn text-gray-300 hover:text-white px-6 py-2.5 rounded-lg font-medium transition-all">24 Months</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($data as $plan)
                    <div class="plan-card glass-panel rounded-2xl overflow-hidden hover-lift flex flex-col border border-gray-700/50" data-plan="{{ $plan->slug2 }}">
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
                            
                            <ul class="space-y-4 mb-8 flex-grow">
                                @php
                                    $features = json_decode($plan->features_json);
                                @endphp
                                @if($features)
                                    @foreach($features as $feature)
                                        <li class="flex items-start text-gray-300">
                                            <i class="fas fa-check text-orange-500 mt-1 mr-3"></i>
                                            <span class="text-sm">{{ $feature }}</span>
                                        </li>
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

    <!-- Content Sections -->
    <section class="py-16">
        <div class="container max-w-screen-xl mx-auto px-4 space-y-24">
            
            <!-- What is VPS -->
            <div class="glass-panel p-10 rounded-3xl">
                <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">What Is VPS Hosting?</h2>
                <p class="text-gray-300 text-lg mb-4 leading-relaxed">
                    VPS (Virtual Private Server) hosting is a hosting solution that uses KVM virtualization to divide a physical server into multiple independent virtual servers. Each VPS has its own dedicated CPU, RAM, storage, operating system, and full root access, allowing you to run websites, applications, and business workloads with greater performance, security, and flexibility than shared hosting.
                </p>
                <p class="text-gray-300 text-lg leading-relaxed">
                    Whether you choose a Linux VPS or Windows VPS, your server operates in an isolated environment, giving you consistent resources and complete control without affecting other users on the same physical hardware.
                </p>
            </div>

            <!-- Why Businesses Choose -->
            <div>
                <h2 class="text-3xl font-bold mb-10 text-center font-montserrat text-white">Why Businesses Choose VPS Hosting</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="glass-panel p-8 rounded-2xl hover-lift">
                        <i class="fas fa-server text-3xl text-orange-500 mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 text-white">Dedicated Resources</h3>
                        <p class="text-gray-400">Receive guaranteed CPU, RAM, and storage for reliable performance, even during periods of high traffic.</p>
                    </div>
                    <div class="glass-panel p-8 rounded-2xl hover-lift">
                        <i class="fas fa-terminal text-3xl text-orange-500 mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 text-white">Full Root Access</h3>
                        <p class="text-gray-400">Install custom software, configure server settings, and manage your VPS with complete administrative control.</p>
                    </div>
                    <div class="glass-panel p-8 rounded-2xl hover-lift">
                        <i class="fas fa-lock text-3xl text-orange-500 mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 text-white">Secure Server Isolation</h3>
                        <p class="text-gray-400">Every virtual machine runs independently through a hypervisor, helping improve security, stability, and workload isolation.</p>
                    </div>
                    <div class="glass-panel p-8 rounded-2xl hover-lift">
                        <i class="fab fa-linux text-3xl text-orange-500 mb-4"></i>
                        <h3 class="text-xl font-bold mb-3 text-white">Flexible Operating Systems</h3>
                        <p class="text-gray-400">Choose from popular Linux VPS distributions or Windows VPS to match your application and development requirements.</p>
                    </div>
                </div>
            </div>

            <!-- Why Choose CloudCareHost -->
            <div>
                <h2 class="text-3xl font-bold mb-6 text-center font-montserrat text-white">Why Choose CloudCareHost VPS Hosting?</h2>
                <p class="text-center text-gray-400 max-w-3xl mx-auto mb-10 text-lg">Whether you're hosting a business website, deploying applications, or managing production workloads, your infrastructure should support growth without creating unnecessary complexity. CloudCareHost VPS Hosting combines dedicated resources, modern hardware, and expert support to deliver a hosting environment built for performance, flexibility, and long-term reliability.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">Dedicated CPU & RAM Resources</h3>
                        <p class="text-sm text-gray-400">Your VPS is allocated dedicated processing power and memory, ensuring consistent performance without competing for resources with other users.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">High-Speed NVMe SSD Storage</h3>
                        <p class="text-sm text-gray-400">Enterprise NVMe storage reduces data access times, helping websites, databases, and applications respond more quickly under everyday workloads.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">Enterprise Security & DDoS Protection</h3>
                        <p class="text-sm text-gray-400">Built-in security measures, network-level DDoS mitigation, and isolated virtual environments help protect your server from common online threats.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">Instant VPS Deployment & Easy Scalability</h3>
                        <p class="text-sm text-gray-400">Launch your server in minutes and increase computing resources whenever your projects, traffic, or business requirements grow.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">Full Root Access & Complete Server Control</h3>
                        <p class="text-sm text-gray-400">Manage your VPS on your terms. Install preferred software, configure services, automate tasks, and customize the server environment to suit your workload.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">99.9% Uptime Infrastructure</h3>
                        <p class="text-sm text-gray-400">Redundant infrastructure and proactive monitoring are designed to keep your websites and applications available with minimal interruption.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">Free Website & Server Migration</h3>
                        <p class="text-sm text-gray-400">Moving from another hosting provider? Our migration specialists help transfer your websites and server data with minimal disruption.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <h3 class="font-bold text-lg mb-2 text-white">24/7 Expert Technical Support</h3>
                        <p class="text-sm text-gray-400">Our experienced support team is available around the clock to assist with server-related questions, troubleshooting, and technical guidance whenever you need it.</p>
                    </div>
                </div>
            </div>

            <!-- How Does VPS Hosting Work -->
            <div class="glass-panel p-10 rounded-3xl">
                <h2 class="text-3xl font-bold mb-6 font-montserrat text-white">How Does VPS Hosting Work?</h2>
                <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                    VPS hosting uses KVM virtualization to split a physical server into multiple independent virtual machines (VMs). Each VPS receives dedicated CPU, RAM, storage, and full root access, allowing it to perform like a standalone server. Because every virtual server runs in an isolated environment, your websites and applications benefit from consistent performance, enhanced security, and greater control.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-orange-600/20 text-orange-500 flex items-center justify-center font-bold">1</div>
                        <div>
                            <h4 class="font-bold text-lg text-white">Physical Server</h4>
                            <p class="text-gray-400 text-sm mt-1">Enterprise-grade hardware provides the computing power and storage that host multiple virtual servers.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-orange-600/20 text-orange-500 flex items-center justify-center font-bold">2</div>
                        <div>
                            <h4 class="font-bold text-lg text-white">Hypervisor</h4>
                            <p class="text-gray-400 text-sm mt-1">The hypervisor uses KVM virtualization to create and manage isolated virtual machines on the physical server.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-orange-600/20 text-orange-500 flex items-center justify-center font-bold">3</div>
                        <div>
                            <h4 class="font-bold text-lg text-white">Virtual Machine (VPS)</h4>
                            <p class="text-gray-400 text-sm mt-1">Each VPS runs independently with its own operating system, dedicated resources, and server environment.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-orange-600/20 text-orange-500 flex items-center justify-center font-bold">4</div>
                        <div>
                            <h4 class="font-bold text-lg text-white">Dedicated Resources</h4>
                            <p class="text-gray-400 text-sm mt-1">CPU, RAM, and storage are allocated to your VPS, delivering predictable performance for websites and applications.</p>
                        </div>
                    </div>
                    <div class="flex gap-4 md:col-span-2">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-orange-600/20 text-orange-500 flex items-center justify-center font-bold">5</div>
                        <div>
                            <h4 class="font-bold text-lg text-white">Full User Access</h4>
                            <p class="text-gray-400 text-sm mt-1">With full root access, you can install software, configure the server, and manage your hosting environment without restrictions.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Signs It's Time to Upgrade -->
            <div>
                <h2 class="text-3xl font-bold mb-4 text-center font-montserrat text-white">Signs It's Time to Upgrade to VPS Hosting</h2>
                <p class="text-center text-gray-400 max-w-3xl mx-auto mb-10 text-lg">As your website or application grows, shared hosting may no longer provide the performance, flexibility, or control you need. Upgrading to a VPS gives you dedicated resources, greater stability, and the freedom to run your workloads.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <i class="fas fa-tachometer-alt text-2xl text-orange-500 mb-3"></i>
                        <h4 class="font-bold text-lg mb-2 text-white">Your Website Loads Slowly</h4>
                        <p class="text-gray-400 text-sm">Growing traffic or resource-intensive applications can affect performance on shared hosting.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <i class="fas fa-chart-line text-2xl text-orange-500 mb-3"></i>
                        <h4 class="font-bold text-lg mb-2 text-white">Your Traffic Is Increasing</h4>
                        <p class="text-gray-400 text-sm">A VPS provides dedicated CPU and RAM to handle more visitors without compromising speed.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <i class="fas fa-key text-2xl text-orange-500 mb-3"></i>
                        <h4 class="font-bold text-lg mb-2 text-white">You Need Full Root Access</h4>
                        <p class="text-gray-400 text-sm">Install custom software, configure server settings, and manage your environment with complete administrative control.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <i class="fas fa-cogs text-2xl text-orange-500 mb-3"></i>
                        <h4 class="font-bold text-lg mb-2 text-white">Special Requirements</h4>
                        <p class="text-gray-400 text-sm">Run custom frameworks, development tools, or software that shared hosting doesn't support.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <i class="fas fa-shopping-cart text-2xl text-orange-500 mb-3"></i>
                        <h4 class="font-bold text-lg mb-2 text-white">You Manage an Online Store</h4>
                        <p class="text-gray-400 text-sm">eCommerce websites require reliable performance, security, and consistent uptime to deliver a smooth shopping experience.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl hover-lift">
                        <i class="fas fa-shield-alt text-2xl text-orange-500 mb-3"></i>
                        <h4 class="font-bold text-lg mb-2 text-white">Security Is a Higher Priority</h4>
                        <p class="text-gray-400 text-sm">An isolated VPS environment helps reduce risks while giving you greater control over security configurations.</p>
                    </div>
                </div>
            </div>

            <!-- Who Should Use VPS -->
            <div>
                <h2 class="text-3xl font-bold mb-4 text-center font-montserrat text-white">Who Should Use VPS Hosting?</h2>
                <p class="text-center text-gray-400 max-w-3xl mx-auto mb-10 text-lg">VPS hosting is a practical choice for individuals and businesses that have outgrown the limitations of shared hosting and need greater flexibility, stronger performance, and more control.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">Business Websites</h4>
                        <p class="text-gray-400 text-sm">A VPS provides the dedicated resources needed to maintain consistent performance for your visitors.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">Agencies & Developers</h4>
                        <p class="text-gray-400 text-sm">Freedom to configure your environment exactly according to your clients' exact requirements.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">High-Traffic Websites</h4>
                        <p class="text-gray-400 text-sm">A VPS ensures your website remains responsive, even during periods of increased visitor activity.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">eCommerce Stores</h4>
                        <p class="text-gray-400 text-sm">Resources needed to handle product catalogues, accounts, processing, and high traffic efficiently.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">SaaS Applications</h4>
                        <p class="text-gray-400 text-sm">Deploy and scale applications while maintaining complete control over the underlying infrastructure.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">Game Servers</h4>
                        <p class="text-gray-400 text-sm">Low latency, reliable uptime, and the flexibility to adjust settings for uninterrupted gameplay.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">Enterprise Apps</h4>
                        <p class="text-gray-400 text-sm">Greater stability, stronger isolation, and more control over business-critical workloads.</p>
                    </div>
                    <div class="glass-panel p-6 rounded-xl border border-orange-500/10">
                        <h4 class="font-bold text-orange-400 mb-2">AI & LLM</h4>
                        <p class="text-gray-400 text-sm">A flexible and isolated environment to allocate resources according to your machine learning needs.</p>
                    </div>
                </div>
            </div>

            <!-- Benefits -->
            <div class="glass-panel p-10 rounded-3xl">
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-white text-center">Benefits of VPS Hosting</h2>
                <p class="text-gray-300 text-lg mb-10 leading-relaxed text-center max-w-4xl mx-auto">A VPS gives you more than additional server resources. It gives you the freedom to run your websites, applications, and workloads in an environment built around performance, flexibility, and control.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>Better Performance</h4>
                        <p class="text-gray-400 text-sm">Operate more smoothly without competing with other users for server resources.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>Dedicated Resources</h4>
                        <p class="text-gray-400 text-sm">Allocated CPU, memory, and storage remain reserved for your server.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>Improved Security</h4>
                        <p class="text-gray-400 text-sm">Isolated environment reduces the risk of being affected by activity on neighbouring servers.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>Easy Scalability</h4>
                        <p class="text-gray-400 text-sm">Increase resources whenever your requirements change seamlessly.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>Full Root Access</h4>
                        <p class="text-gray-400 text-sm">Install applications, adjust configurations, and customize settings as needed.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>Custom Configurations</h4>
                        <p class="text-gray-400 text-sm">Create an environment that suits your applications instead of adapting to it.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>High Availability</h4>
                        <p class="text-gray-400 text-sm">Reliable infrastructure keeps your websites accessible when visitors need them.</p>
                    </div>
                    <div>
                        <h4 class="font-bold text-white mb-2"><i class="fas fa-check text-orange-500 mr-2"></i>Faster Loading</h4>
                        <p class="text-gray-400 text-sm">Dedicated resources and NVMe storage contribute to quicker response times.</p>
                    </div>
                </div>
            </div>

            <!-- VS Table -->
            <div class="glass-panel p-8 md:p-12 rounded-3xl overflow-hidden">
                <h2 class="text-3xl font-bold mb-4 font-montserrat text-center text-white">VPS Hosting vs Shared Hosting</h2>
                <p class="text-center text-gray-400 max-w-3xl mx-auto mb-10">The right hosting solution depends on the level of performance, flexibility, and control your project requires. Shared hosting works well for smaller websites, while VPS hosting is better suited for growing businesses.</p>
                
                <div class="overflow-x-auto rounded-xl">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="py-4 px-6 font-bold text-lg text-white bg-gray-800/50 w-1/4">Feature</th>
                                <th class="py-4 px-6 font-bold text-lg text-gray-300 bg-gray-900/50 w-3/8 border-l border-gray-700/30">Shared Hosting</th>
                                <th class="py-4 px-6 font-bold text-lg text-orange-500 bg-orange-900/20 w-3/8 border-l border-orange-500/30">VPS Hosting</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/30">
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Resource Allocation</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Resources are shared among multiple users on the same server.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">CPU, RAM, and storage are allocated specifically to your VPS.</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Performance</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Performance can vary depending on the activity of neighbouring accounts.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">Resources remain available for your workloads, resulting in more consistent performance.</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Root Access</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Administrative access is not available.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">Full root access provides complete control over the server environment.</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Security</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Multiple websites share the same environment.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">Every VPS operates within an isolated virtual environment.</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Customization</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Server settings and software installations are limited.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">You can install applications, modify configurations, and customize the server as needed.</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Scalability</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Upgrading resources is often restricted.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">CPU, memory, storage, and bandwidth can be expanded as requirements change.</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Traffic Handling</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Suitable for websites with lower traffic levels.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">Better suited for applications experiencing continuous growth.</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-6 font-medium text-white bg-gray-800/30">Application Support</td>
                                <td class="py-4 px-6 text-gray-400 border-l border-gray-700/30 bg-gray-900/30 text-sm">Supports standard applications and websites.</td>
                                <td class="py-4 px-6 text-gray-300 border-l border-orange-500/30 bg-orange-900/10 text-sm font-medium">Allows the deployment of custom applications, development environments, and advanced workloads.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Infrastructure & Security -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <div class="glass-panel p-8 rounded-3xl hover-lift">
                    <h2 class="text-2xl font-bold mb-6 font-montserrat text-white">High-Performance VPS Infrastructure</h2>
                    <p class="text-gray-400 mb-6 text-sm">CloudCareHost combines modern hardware, dependable networking, and enterprise-grade technologies to create a platform designed for stability, speed, and long-term growth.</p>
                    <ul class="space-y-4">
                        <li class="flex items-start"><i class="fas fa-server text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">NVMe SSD Storage</h4><p class="text-gray-500 text-xs mt-1">High-performance NVMe storage helps reduce latency while improving data access speeds.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-microchip text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">AMD EPYC & Intel Xeon</h4><p class="text-gray-500 text-xs mt-1">Modern processors deliver computing power for complex applications and traffic.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-layer-group text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">KVM Virtualization</h4><p class="text-gray-500 text-xs mt-1">Creates fully isolated virtual environments so every VPS functions independently.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-building text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">Tier III Data Centers</h4><p class="text-gray-500 text-xs mt-1">Hosted within facilities designed for reliability, redundancy, and availability.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-network-wired text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">Redundant Network Architecture</h4><p class="text-gray-500 text-xs mt-1">Multiple connections maintain stable connectivity and minimize disruptions.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-hdd text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">RAID Storage Configuration</h4><p class="text-gray-500 text-xs mt-1">RAID technology adds another layer of protection by improving data redundancy.</p></div></li>
                    </ul>
                </div>
                <div class="glass-panel p-8 rounded-3xl hover-lift">
                    <h2 class="text-2xl font-bold mb-6 font-montserrat text-white">Advanced VPS Security Features</h2>
                    <p class="text-gray-400 mb-6 text-sm">A secure server relies on more than a single measure. Every layer works together to protect your applications and data from potential threats.</p>
                    <ul class="space-y-4">
                        <li class="flex items-start"><i class="fas fa-shield-alt text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">DDoS & Firewall Protection</h4><p class="text-gray-500 text-xs mt-1">Filters suspicious activity and controls incoming/outgoing traffic to block access attempts.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-bug text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">Malware Protection</h4><p class="text-gray-500 text-xs mt-1">Regular security scans help detect harmful files and vulnerabilities early.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-history text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">Automated Backups & Snapshots</h4><p class="text-gray-500 text-xs mt-1">Ensure files can be restored and create restore points to roll back changes quickly.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-lock text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">SSL Encryption</h4><p class="text-gray-500 text-xs mt-1">Encrypts the connection between your server and visitors, protecting sensitive information.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-users-cog text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">Access Management & Monitoring</h4><p class="text-gray-500 text-xs mt-1">Granular controls and round-the-clock monitoring identify unusual behaviour instantly.</p></div></li>
                        <li class="flex items-start"><i class="fas fa-sync-alt text-orange-500 mt-1 mr-3"></i> <div><h4 class="font-bold text-white text-sm">Regular Security Updates</h4><p class="text-gray-500 text-xs mt-1">OS and applications are updated regularly against newly discovered vulnerabilities.</p></div></li>
                    </ul>
                </div>
            </div>

            <!-- OS and Control Panel -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="glass-panel p-8 rounded-3xl text-center flex flex-col justify-center">
                    <h3 class="text-2xl font-bold mb-2 text-white">Choose Your Operating System</h3>
                    <p class="text-gray-400 text-sm mb-8">Select the OS that best aligns with your application requirements, development stack, and administration preferences.</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">Ubuntu</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">Debian</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">AlmaLinux</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">Rocky Linux</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">CentOS</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">Fedora</span>
                        <span class="px-4 py-2 bg-orange-900/30 border border-orange-500/30 rounded-full text-sm text-orange-300 font-medium">Windows Server</span>
                    </div>
                </div>
                <div class="glass-panel p-8 rounded-3xl text-center flex flex-col justify-center">
                    <h3 class="text-2xl font-bold mb-2 text-white">Choose Your Preferred Control Panel</h3>
                    <p class="text-gray-400 text-sm mb-8">Simplify server administration with a control panel designed to match your workflow.</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">cPanel</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">Plesk</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">DirectAdmin</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">Webmin</span>
                        <span class="px-4 py-2 bg-gray-800/50 border border-gray-700/50 rounded-full text-sm text-gray-200">CyberPanel</span>
                    </div>
                </div>
            </div>

            <!-- Free Website Migration & Custom Config -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="glass-panel p-8 rounded-3xl hover-lift">
                    <h3 class="text-2xl font-bold mb-4 text-orange-400">Free Website Migration</h3>
                    <p class="text-gray-300 text-sm mb-6">Moving to a new provider shouldn't be complicated. Our migration specialists handle the transfer process carefully to minimize downtime and reduce unnecessary interruptions. Whether you're moving a website, application, database, or an entire server environment, our team will help ensure a smooth transition from start to finish.</p>
                    <h4 class="font-bold text-white text-sm mb-3">What's included?</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Website migration assistance</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Database migration</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Email transfer support</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> DNS configuration assistance</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Server configuration review</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Post-migration testing</li>
                    </ul>
                </div>
                <div class="glass-panel p-8 rounded-3xl hover-lift">
                    <h3 class="text-2xl font-bold mb-4 text-orange-400">Need a Custom VPS Configuration?</h3>
                    <p class="text-gray-300 text-sm mb-6">Some projects require more flexibility than standard hosting plans can provide. Our specialists can build a custom environment tailored to your exact requirements.</p>
                    <h4 class="font-bold text-white text-sm mb-3">Customization options</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Tailored CPU, RAM, and NVMe storage allocations</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Flexible operating system options</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Preferred control panel selection</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Dedicated IP addresses</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Backup and security configurations</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Data center location options</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Workload-specific optimization</li>
                        <li><i class="fas fa-check text-orange-500 mr-2"></i> Resource upgrades whenever required</li>
                    </ul>
                </div>
            </div>

            <!-- Global Data Centers & Contact -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="glass-panel p-10 rounded-3xl relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-10 opacity-[0.03] text-[12rem]"><i class="fas fa-globe-americas"></i></div>
                    <h2 class="text-3xl font-bold mb-4 font-montserrat relative z-10 text-white">Global Data Centers for Better Performance</h2>
                    <p class="text-gray-300 text-sm mb-8 relative z-10 leading-relaxed">Deploy your websites and applications closer to your audience with strategically located data centres in New York (USA), London (UK), Singapore, and Mumbai (India). Every location is built to deliver reliable connectivity, lower latency, and dependable performance.</p>
                    <div class="flex flex-col gap-3 relative z-10">
                        <div class="flex items-center gap-3"><i class="fas fa-shield-alt text-orange-500"></i><span class="text-white font-medium">Built-In DDoS Protection</span></div>
                        <div class="flex items-center gap-3"><i class="fas fa-network-wired text-orange-500"></i><span class="text-white font-medium">Low-Latency Global Network</span></div>
                        <div class="flex items-center gap-3"><i class="fas fa-server text-orange-500"></i><span class="text-white font-medium">Enterprise-Grade Infrastructure</span></div>
                    </div>
                </div>
                <div class="glass-panel p-10 rounded-3xl relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-10 opacity-[0.03] text-[12rem]"><i class="fas fa-headset"></i></div>
                    <h2 class="text-3xl font-bold mb-4 font-montserrat relative z-10 text-white">Contact Our Team</h2>
                    <p class="text-gray-300 text-sm mb-6 relative z-10 leading-relaxed">Every project has unique requirements, and our team is here to help you choose the right solution. Whether you need hosting advice, migration assistance, or a custom setup, we'll guide you every step of the way.</p>
                    
                    <div class="space-y-4 mb-8 relative z-10">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-envelope text-orange-500 mt-1"></i>
                            <div>
                                <span class="block text-gray-400 text-xs uppercase tracking-wider mb-1">Email Support</span>
                                <a href="mailto:support@cloudcarehost.com" class="text-white font-medium hover:text-orange-400 transition-colors">support@cloudcarehost.com</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fas fa-comments text-orange-500 mt-1"></i>
                            <div>
                                <span class="block text-gray-400 text-xs uppercase tracking-wider mb-1">Live Chat</span>
                                <span class="text-white font-medium">Available 24/7. We answer within minutes.</span>
                            </div>
                        </div>
                    </div>
                    <button onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="relative z-10 bg-orange-600 hover:bg-orange-500 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-[0_0_15px_rgba(234,88,12,0.3)] hover:shadow-[0_0_25px_rgba(234,88,12,0.5)]">Start a Conversation</button>
                </div>
            </div>

            <!-- Testimonials -->
            <div>
                <h2 class="text-3xl font-bold mb-10 text-center font-montserrat text-white">What Our Customers Say</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="glass-panel p-6 rounded-2xl flex flex-col">
                        <div class="flex text-yellow-500 mb-4 text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-300 text-sm italic mb-6 flex-grow">"I moved two business websites from shared hosting to a VPS, and the difference was obvious within the first few days. Page loading times became more consistent, and the migration process was much smoother than I expected."</p>
                        <div>
                            <h4 class="font-bold text-white text-sm">Rahul Sharma</h4>
                            <span class="text-xs text-gray-500 block mt-1">Pune, India • VPS Hosting</span>
                        </div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl flex flex-col">
                        <div class="flex text-yellow-500 mb-4 text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-300 text-sm italic mb-6 flex-grow">"I've been using the shared hosting plan for my portfolio website for more than a year. The setup process was simple, and whenever I needed help, the support team responded quickly."</p>
                        <div>
                            <h4 class="font-bold text-white text-sm">Emily Carter</h4>
                            <span class="text-xs text-gray-500 block mt-1">Manchester, UK • Shared Hosting</span>
                        </div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl flex flex-col">
                        <div class="flex text-yellow-500 mb-4 text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-300 text-sm italic mb-6 flex-grow">"Managing our WordPress store became much easier after switching to managed hosting. Updates, backups, and security tasks are handled for us, which gives us more time to focus on the business."</p>
                        <div>
                            <h4 class="font-bold text-white text-sm">Jason Miller</h4>
                            <span class="text-xs text-gray-500 block mt-1">Austin, USA • Managed WordPress</span>
                        </div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl flex flex-col">
                        <div class="flex text-yellow-500 mb-4 text-xs">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-300 text-sm italic mb-6 flex-grow">"Our applications required a dedicated environment with more resources and complete control over the server. Everything was configured exactly as requested, and the transition was completed without any major issues."</p>
                        <div>
                            <h4 class="font-bold text-white text-sm">Lucas Schneider</h4>
                            <span class="text-xs text-gray-500 block mt-1">Berlin, Germany • Dedicated Server</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="glass-panel p-10 rounded-3xl">
                <h2 class="text-3xl font-bold mb-10 text-center font-montserrat text-white">Frequently Asked Questions</h2>
                <div class="space-y-4 max-w-4xl mx-auto">
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            What is VPS hosting?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            Is VPS hosting better than shared hosting?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            What can I host on a VPS?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            What is the difference between Linux VPS and Windows VPS?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            How much RAM do I need for a VPS?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            Smaller websites can often operate efficiently with lower memory allocations, while larger applications and online stores may require additional resources.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            Does VPS hosting include root access?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            Can I upgrade my VPS resources later?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            Is VPS hosting secure?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            How long does it take to deploy a VPS?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            Most VPS environments can be provisioned within minutes, allowing you to begin deploying applications almost immediately.
                        </div>
                    </div>
                    <div class="border border-gray-700/30 rounded-xl overflow-hidden bg-gray-900/20">
                        <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-white flex justify-between items-center focus:outline-none hover:bg-gray-800/30 transition-colors">
                            Does CloudCareHost provide migration assistance?
                            <i class="fas fa-chevron-down text-orange-500 transition-transform duration-300"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-4 text-gray-400 text-sm leading-relaxed pt-2 border-t border-gray-800/30">
                            Yes. Our team assists with website, database, and server migrations to help simplify the transition process.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ending Note -->
            <div class="text-center pb-8">
                <p class="text-gray-400 italic">No matter the size of your project, VPS hosting gives you the space, flexibility, and control to grow without the limitations of traditional shared hosting.</p>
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
          "name": "How much RAM do I need for a VPS?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Smaller websites can often operate efficiently with lower memory allocations, while larger applications and online stores may require additional resources."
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
          "name": "How long does it take to deploy a VPS?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Most VPS environments can be provisioned within minutes, allowing you to begin deploying applications almost immediately."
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
            const planCards = document.querySelectorAll('.plan-card');

            function updatePrices(period) {
                billingBtns.forEach(btn => {
                    if(btn.dataset.period === period) {
                        btn.classList.remove('text-gray-300', 'hover:text-white');
                        btn.classList.add('bg-orange-600', 'text-white');
                        if(btn.dataset.period === 'annually') {
                            btn.innerHTML = '12 Months <span class="absolute -top-3 -right-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">SAVE</span>';
                        }
                    } else {
                        btn.classList.add('text-gray-300', 'hover:text-white');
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
                    
                    if (!periodPriceStr || periodPriceStr === "") {
                        return;
                    }
                    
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
