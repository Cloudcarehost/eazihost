<x-hosting-layout title="Dedicated Server Hosting" description="Run demanding websites and applications on fully dedicated hardware with root access, enterprise infrastructure, and 24/7 support.">
@section('title', 'Dedicated Server Hosting | Bare-Metal Servers - CloudCareHost')
@section('meta_description', 'Dedicated server hosting with 100% dedicated CPU, RAM, and storage. Choose managed or unmanaged servers, custom configurations, NVMe storage, and 24/7 support.')
@section('meta_keywords', 'dedicated server hosting, bare metal server, dedicated servers for business, managed dedicated hosting, enterprise dedicated server, custom dedicated server')
@section('meta_author', 'Cloud Care Host')

@php
    $startingPrice = null;
    $maxDiscount = 0;
    $currencyPrefix = '$';
    foreach ($data as $plan) {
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
            $discount = $plan->usd_discounted_quarterly ?? 0;
        } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) {
            $price = $plan->usd_monthly;
            $discount = $plan->usd_discounted_monthly ?? 0;
        }
        
        if ($price !== null && ($startingPrice === null || $price < $startingPrice)) {
            $startingPrice = $price;
        }
        
        if ($discount > $maxDiscount) {
            $maxDiscount = $discount;
        }

        if(isset($plan->usd_prefix)) {
            $currencyPrefix = $plan->usd_prefix;
        }
    }
@endphp

<style>
    /* Unique Premium Modern Layout specifically for Dedicated Servers */
    .clay-page { background: #ffffff; color: #1e293b; font-family: 'Poppins', sans-serif; overflow-x: hidden; }
    
    .clay-hero-bg {
        background: #ffffff;
        position: relative;
    }
    
    .c-card {
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 12px 36px rgba(226, 232, 240, 0.8), 0 2px 8px rgba(226, 232, 240, 0.4);
        padding: 2.5rem;
        transition: transform 0.3s ease;
    }
    .c-card:hover { transform: translateY(-5px); }

    .c-card-dark {
        background: #1e293b;
        color: #f8fafc;
        border-radius: 24px;
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.15);
        padding: 2.5rem;
    }

    .c-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--color-primary, #146EF5);
        color: #ffffff;
        border-radius: 14px;
        padding: 0.85rem 2rem;
        font-weight: 600;
        letter-spacing: 0.025em;
        box-shadow: 0 8px 20px rgba(20, 110, 245, 0.3);
        transition: all 0.2s ease;
    }
    .c-btn:hover { box-shadow: 0 10px 25px rgba(20, 110, 245, 0.4); transform: translateY(-1px); }
    .c-btn:active { transform: translateY(1px); }

    .c-btn-secondary {
        background: #f8fafc;
        color: #1e293b;
        box-shadow: 0 4px 12px rgba(226, 232, 240, 0.6);
    }
    .c-btn-secondary:hover { background: #f1f5f9; box-shadow: 0 6px 16px rgba(226, 232, 240, 0.8); }
    
    .c-bubble {
        background: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 16px rgba(226, 232, 240, 0.8);
    }

    .c-inset {
        background: #f8fafc;
        border-radius: 16px;
        box-shadow: inset 0 2px 10px rgba(226, 232, 240, 0.5);
        padding: 1.5rem;
    }

    .c-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .c-table th { padding: 1rem; color: #475569; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; text-align: left; }
    .c-table td { padding: 1.5rem 1rem; background: #ffffff; box-shadow: 0 4px 10px rgba(226, 232, 240, 0.4); }
    .c-table tr td:first-child { border-top-left-radius: 16px; border-bottom-left-radius: 16px; }
    .c-table tr td:last-child { border-top-right-radius: 16px; border-bottom-right-radius: 16px; }

    .c-title {
        font-weight: 800;
        background: linear-gradient(90deg, #1e293b, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .c-section { padding: 5rem 0; }

    .c-title {
        font-weight: 800;
        background: linear-gradient(90deg, #1e293b, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .c-section { padding: 5rem 0; }
</style>

<div class="bg-[#F8FAFC]">

    {{-- 1. HERO SECTION --}}
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 overflow-hidden">
        <div class="absolute top-0 inset-x-0 h-full bg-gradient-to-b from-white via-sky-50/50 to-[#F8FAFC] pointer-events-none"></div>
        <div class="absolute -top-40 -right-40 w-[600px] h-[600px] bg-sky-200 rounded-full blur-[100px] opacity-40 mix-blend-multiply pointer-events-none"></div>
        <div class="absolute top-20 -left-20 w-[500px] h-[500px] bg-indigo-200 rounded-full blur-[120px] opacity-40 mix-blend-multiply pointer-events-none"></div>

        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-100 text-sky-700 font-bold text-sm mb-6 border border-sky-200 shadow-sm">
                <i class="fas fa-server"></i> Bare-Metal Performance
            </span>
            <h1 class="text-4xl lg:text-6xl font-black text-slate-900 mb-6 tracking-tight leading-tight max-w-4xl mx-auto">
                Dedicated Server <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-500 to-indigo-600">Hosting</span>
            </h1>
            <p class="text-xl text-slate-600 font-medium mb-10 max-w-3xl mx-auto leading-relaxed">
                Get dedicated power, privacy, and control for high-traffic websites, business applications, databases, and demanding workloads with CloudCareHost.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#plans" class="c-btn text-lg !px-8 !py-4 group">
                    Launch your server <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- TRUST STRIP --}}
    <div class="border-y border-slate-200 bg-white/50 backdrop-blur-md">
        <div class="container max-w-screen-xl mx-auto px-4 py-6">
            <div class="flex flex-wrap justify-center gap-x-8 gap-y-4 text-slate-600 font-bold text-sm lg:text-base">
                <div class="flex items-center gap-2"><i class="fas fa-microchip text-sky-500"></i> Dedicated Resources</div>
                <div class="flex items-center gap-2"><i class="fas fa-server text-indigo-500"></i> Enterprise-Grade Hardware</div>
                <div class="flex items-center gap-2"><i class="fas fa-shield-alt text-emerald-500"></i> Secure Data Centers</div>
                <div class="flex items-center gap-2"><i class="fas fa-headset text-rose-500"></i> 24/7 Expert Support</div>
            </div>
        </div>
    </div>

    {{-- 2. WHAT IS DEDICATED SERVER HOSTING? --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="c-card p-8 lg:p-12 flex flex-col md:flex-row items-center gap-10">
                <div class="md:w-1/2">
                    <img src="{{ asset('images/vectors/server-rack.svg') }}?v={{ time() }}" alt="Dedicated Server Illustration" class="w-full max-w-md mx-auto drop-shadow-xl hover:-translate-y-2 transition-transform duration-500">
                </div>
                <div class="md:w-1/2 text-center md:text-left">
                    <h2 class="text-3xl lg:text-4xl c-title leading-tight">What Is Dedicated Server Hosting?</h2>
                    <p class="text-slate-600 font-medium text-lg leading-relaxed mb-6">
                        Dedicated server hosting is a type of web hosting where one customer gets an entire physical server instead of sharing its resources with other users.
                    </p>
                    <p class="text-slate-600 font-medium text-lg leading-relaxed">
                        You get dedicated CPU, RAM, storage, bandwidth, and full server-level control, making dedicated servers suitable for high-traffic websites, business applications, databases, and resource-intensive workloads.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. WHEN IS IT TIME TO CHOOSE --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6">When Is It Time to Choose a Dedicated Server?</h2>
                <p class="text-lg text-slate-600">Choose a dedicated server when your website or application needs more performance, control, security, or resources than shared or VPS hosting can provide.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="c-card p-8 group">
                    <div class="w-14 h-14 rounded-2xl bg-sky-100 flex items-center justify-center text-sky-600 text-2xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Your Website Receives High Traffic</h3>
                    <p class="text-slate-600 font-medium">Handle high visitor volumes and traffic spikes with dedicated CPU, RAM, storage, and network resources.</p>
                </div>
                <div class="c-card p-8 group">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Your Application Needs Consistent Performance</h3>
                    <p class="text-slate-600 font-medium">Run eCommerce stores, SaaS platforms, databases, and business applications with predictable access to server resources.</p>
                </div>
                <div class="c-card p-8 group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">You Need More Control</h3>
                    <p class="text-slate-600 font-medium">Get root or administrator access and configure the operating system, software, and server environment to match your workload.</p>
                </div>
                <div class="c-card p-8 group lg:col-span-1 md:col-span-2">
                    <div class="w-14 h-14 rounded-2xl bg-rose-100 flex items-center justify-center text-rose-600 text-2xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Your Workload Requires Strong Security</h3>
                    <p class="text-slate-600 font-medium">Keep your workloads isolated on physical hardware and apply server-level security controls based on your requirements.</p>
                </div>
                <div class="c-card p-8 group lg:col-span-2 md:col-span-2">
                    <div class="w-14 h-14 rounded-2xl bg-amber-100 flex items-center justify-center text-amber-600 text-2xl mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">You Run Resource-Intensive Applications</h3>
                    <p class="text-slate-600 font-medium">Support demanding workloads such as large databases, virtualization, analytics, media processing, and other CPU or memory-intensive applications.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. PLANS --}}
    <section id="plans" class="c-section relative">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6">Choose the Right Dedicated Server for Your Workload</h2>
                <p class="text-lg text-slate-600">Scale vertically with our fully customizable bare-metal setups.</p>
            </div>

            <!-- Billing Toggle -->
            <div class="flex justify-center mb-12">
                <div class="c-inset !p-2 flex gap-2">
                    <button type="button" data-period="monthly" class="clay-billing-btn active px-6 py-2.5 rounded-xl font-bold text-sm bg-sky-500 text-white shadow-[2px_2px_4px_rgba(0,0,0,0.1)] transition-all">Monthly</button>
                    <button type="button" data-period="quarterly" class="clay-billing-btn px-6 py-2.5 rounded-xl font-bold text-sm text-slate-600 hover:bg-slate-200 transition-all">Quarterly</button>
                    <button type="button" data-period="semiannually" class="clay-billing-btn px-6 py-2.5 rounded-xl font-bold text-sm text-slate-600 hover:bg-slate-200 transition-all">6 Months</button>
                    <button type="button" data-period="annually" class="clay-billing-btn px-6 py-2.5 rounded-xl font-bold text-sm text-slate-600 hover:bg-slate-200 transition-all">Yearly</button>
                </div>
            </div>

            <!-- Plan Table -->
            <div class="overflow-x-auto pb-4">
                <table class="c-table min-w-[1000px]">
                    <thead>
                        <tr>
                            <th>Plan Category</th>
                            <th>Processor</th>
                            <th>RAM</th>
                            <th>Storage</th>
                            <th>Bandwidth</th>
                            <th>Best For</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $plan)
                            @php
                                $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                                $features = is_array($features) ? $features : [];
                                $catText = "Entry Dedicated Server";
                                if ($loop->iteration === 2) $catText = "Business Dedicated Server";
                                if ($loop->iteration === 3) $catText = "High-Performance Dedicated Server";
                                if ($loop->iteration >= 4) $catText = "Enterprise Dedicated Server";
                            @endphp
                            <tr class="plan-row group" data-plan="{{ $plan->slug2 ?? '' }}">
                                <td>
                                    <div class="font-extrabold text-slate-900 text-lg mb-1">{{ $plan->name }}</div>
                                    <div class="text-xs font-bold text-sky-600 uppercase tracking-wider">{{ $catText }}</div>
                                    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
                                        <div class="text-xs font-bold text-sky-600 uppercase tracking-wider">{{ $plan->badge_text }}</div>
                                    @endif
                                </td>
                                <td class="font-semibold text-slate-700">{{ $features[0] ?? '-' }}</td>
                                <td class="font-semibold text-slate-700">{{ $features[1] ?? '-' }}</td>
                                <td class="font-semibold text-slate-700">{{ $features[2] ?? '-' }}</td>
                                <td class="font-semibold text-slate-700">{{ $features[3] ?? '-' }}</td>
                                <td>
                                    <span class="inline-block px-3 py-1 bg-white rounded-lg text-sm font-semibold text-slate-600 shadow-sm border border-slate-200">
                                        {{ $loop->first ? 'Websites' : ($loop->last ? 'Enterprise Apps' : 'Business DBs') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex flex-col">
                                        <div class="text-2xl font-extrabold text-slate-900 plan-price" 
                                            data-monthly="{{ $plan->usd_monthly ?? 0 }}" 
                                            data-quarterly="{{ $plan->usd_quarterly ?? '' }}" 
                                            data-semiannually="{{ $plan->usd_semiannually ?? '' }}" 
                                            data-annually="{{ $plan->usd_annually ?? 0 }}" 
                                            data-biennially="{{ $plan->usd_biennially ?? 0 }}" 
                                            data-triennially="{{ $plan->usd_triennially ?? 0 }}" 
                                            data-curr="{!! $plan->usd_prefix ?? '$' !!}">
                                            {!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}
                                        </div>
                                        <div class="text-xs text-slate-500 font-medium plan-total">Billed monthly</div>
                                        <div class="text-xs text-emerald-600 font-bold discount-badge hidden mt-1 bg-emerald-100 rounded px-2 py-0.5 w-fit">Save <span class="discount-percent">0</span>%</div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="c-btn !px-6 !py-2 !text-sm group-hover:scale-105">Deploy</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center font-bold text-slate-500 py-8">Loading plans...</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Custom Config CTA -->
            <div class="c-card-dark mt-12 flex flex-col md:flex-row items-center justify-between gap-8">
                <div>
                    <h3 class="text-2xl font-extrabold mb-3 text-white">Need a Custom Configuration?</h3>
                    <p class="text-slate-300 text-lg font-medium max-w-2xl">Tell us your requirements and get a dedicated server built for your workload.</p>
                </div>
                <a href="{{ route('contact') }}" class="c-btn !bg-white !text-slate-900 shrink-0 text-lg !shadow-none hover:bg-slate-100">Configure a Custom Server</a>
            </div>
        </div>
    </section>

    {{-- 5. WHY CHOOSE CLOUDCAREHOST --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6 text-center max-w-4xl mx-auto">Why Choose CloudCareHost Dedicated Server Hosting?</h2>
            <p class="text-lg text-slate-600 text-center max-w-3xl mx-auto mb-16">A dedicated server gives your business the freedom to use an entire physical machine for your own workloads. CloudCareHost combines dedicated hardware, server-level control, fast infrastructure, and technical support to give you a hosting environment built around performance and reliability.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['Dedicated Resources & Strong Isolation', 'Get your own physical server with dedicated CPU, RAM, storage, and network resources. Your workloads are isolated from other customers, so their activity does not consume your server resources.', 'fa-server', 'text-sky-500'],
                    ['Powerful Performance for Demanding Workloads', 'Run high-traffic websites, databases, eCommerce platforms, SaaS applications, and other resource-intensive workloads with dedicated processing and memory capacity.', 'fa-bolt', 'text-indigo-500'],
                    ['Fast SSD & NVMe Storage', 'High-speed SSD or NVMe storage provides quick data access and faster file operations, helping applications, databases, and websites remain responsive under demanding workloads.', 'fa-hdd', 'text-emerald-500'],
                    ['Full Root Access & Server Control', 'Configure your server around your requirements with root or administrative access. Install applications, manage services, adjust security settings, and customize the operating environment.', 'fa-terminal', 'text-slate-700'],
                    ['Flexible Hardware Configurations', 'Choose CPU, RAM, storage, and other server specifications according to your workload. As your requirements change, you can move to a configuration with greater capacity.', 'fa-cogs', 'text-sky-600'],
                    ['Reliable Network & 24/7 Technical Support', 'Keep applications connected with reliable network infrastructure and get technical assistance around the clock for server-related configuration, troubleshooting, and hosting concerns.', 'fa-network-wired', 'text-indigo-600'],
                ] as $ben)
                <div class="c-card p-6 border-t-4 border-transparent hover:border-{{ explode('-', $ben[3])[1] }}-500 transition-all">
                    <i class="fas {{ $ben[2] }} {{ $ben[3] }} text-3xl mb-4"></i>
                    <h3 class="text-lg font-extrabold text-slate-900 mb-2">{{ $ben[0] }}</h3>
                    <p class="text-sm text-slate-600 font-medium">{{ $ben[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. ENTERPRISE HARDWARE --}}
    <section class="c-section bg-slate-900 text-white rounded-[3rem] mx-4 lg:mx-8 mb-16 shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-sky-500 rounded-full blur-[120px] opacity-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-500 rounded-full blur-[120px] opacity-20 pointer-events-none"></div>
        
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 py-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-5xl font-extrabold mb-6">Enterprise-Grade Hardware Built for Demanding Workloads</h2>
                <p class="text-lg text-slate-400 font-medium">CloudCareHost Dedicated Servers use server-grade hardware designed for workloads that need consistent performance, fast data access, and reliable operation.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                @foreach([
                    ['Intel & AMD Server Processors', 'Choose from available Intel Xeon and AMD EPYC processor configurations built for demanding applications, databases, virtualization, and high-traffic websites.', 'fa-microchip', 'sky'],
                    ['ECC Memory', 'ECC RAM can detect and correct certain memory errors, helping maintain data integrity and reliable operation during long-running server workloads.', 'fa-memory', 'indigo'],
                    ['NVMe SSD Storage', 'NVMe SSDs provide lower storage latency and faster data access than traditional hard drives, making them well suited to databases, applications, and busy websites.', 'fa-bolt', 'emerald'],
                    ['RAID Storage Options', 'RAID combines multiple drives to provide different levels of performance, redundancy, or both. The suitable RAID level depends on your workload and storage requirements.', 'fa-layer-group', 'amber'],
                ] as $hw)
                <div class="bg-white/5 border border-white/10 rounded-2xl p-8 backdrop-blur-sm hover:bg-white/10 transition-colors">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-{{ $hw[3] }}-500/20 flex items-center justify-center text-{{ $hw[3] }}-400 text-xl">
                            <i class="fas {{ $hw[2] }}"></i>
                        </div>
                        <h3 class="text-xl font-bold">{{ $hw[0] }}</h3>
                    </div>
                    <p class="text-slate-400 font-medium leading-relaxed">{{ $hw[1] }}</p>
                </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-center max-w-5xl mx-auto">
                <div class="bg-black/40 border border-white/10 rounded-2xl p-8">
                    <h3 class="text-2xl font-bold mb-4">High-Speed Network</h3>
                    <p class="text-slate-400 font-medium">Fast network connectivity helps websites and applications handle traffic efficiently. Available bandwidth and port speeds depend on the selected server configuration.</p>
                </div>
                <div class="bg-black/40 border border-white/10 rounded-2xl p-8">
                    <h3 class="text-2xl font-bold mb-4">Data Center Infrastructure</h3>
                    <p class="text-slate-400 font-medium">Dedicated servers operate within controlled data-center environments supported by power and network redundancy, cooling, physical security, and infrastructure monitoring for dependable operation.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. CUSTOM CONFIG LIST --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="c-card flex flex-col lg:flex-row items-center gap-12 max-w-6xl mx-auto p-10">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Build a Dedicated Server Around Your Requirements</h2>
                    <p class="text-lg text-slate-600 font-medium mb-10">Every workload has different hardware needs. CloudCareHost lets you choose a dedicated server configuration based on your applications, traffic, storage requirements, and level of control.</p>
                    
                    <a href="{{ route('contact') }}" class="c-btn text-lg mb-8">Build Your Custom Dedicated Server</a>
                </div>
                <div class="lg:w-1/2 grid grid-cols-2 gap-4">
                    @foreach([
                        'CPU / Processor', 'CPU Cores', 'RAM Capacity', 'Storage Type', 
                        'Storage Capacity', 'RAID Configuration', 'Operating System', 
                        'Control Panel', 'Bandwidth', 'IP Addresses', 'Security Options', 'Management Level'
                    ] as $conf)
                    <div class="px-4 py-3 bg-white rounded-xl shadow-sm border border-slate-200 font-bold text-slate-700 text-sm flex items-center gap-2">
                        <i class="fas fa-check-circle text-sky-500"></i> {{ $conf }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 8. WORKLOADS --}}
    <section class="c-section bg-white border-y border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4 py-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6">Dedicated Servers for High-Demand Applications and Workloads</h2>
                <p class="text-lg text-slate-600">A dedicated server gives demanding workloads access to an entire physical machine. Whether you are running a busy online store, managing large databases, or building business applications, dedicated infrastructure provides the resources and control these environments often require.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['High-Traffic Websites', 'Handle large visitor volumes and traffic spikes with dedicated CPU, memory, storage, and network resources.', 'fa-users'],
                    ['E-Commerce Stores', 'Support busy online stores, product catalogs, payment systems, and database-driven workloads with predictable server resources.', 'fa-shopping-cart'],
                    ['Databases', 'Run resource-intensive databases with dedicated processing power, memory, and fast storage for demanding read and write operations.', 'fa-database'],
                    ['SaaS Applications', 'Host customer-facing SaaS platforms that need consistent performance, application isolation, and room to scale.', 'fa-cloud'],
                    ['Virtualization', 'Use dedicated physical hardware as a foundation for virtual machines and isolated application environments, subject to the server\'s available resources.', 'fa-network-wired'],
                    ['Media & Streaming Platforms', 'Support media libraries, video processing, file delivery, and other workloads that require substantial storage and network capacity.', 'fa-video'],
                    ['Enterprise Applications', 'Run internal business software, APIs, ERP systems, CRM platforms, and other applications that benefit from dedicated infrastructure.', 'fa-building'],
                    ['Development & Testing Environments', 'Create controlled environments for developing, testing, staging, and deploying applications without competing for resources on shared hosting.', 'fa-code-branch'],
                ] as $wl)
                <div class="c-inset flex flex-col p-6 group cursor-pointer hover:bg-slate-200 transition-colors">
                    <div class="w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center text-sky-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fas {{ $wl[2] }}"></i>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-lg mb-2">{{ $wl[0] }}</h3>
                    <p class="text-sm text-slate-600 font-medium">{{ $wl[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. MANAGED VS UNMANAGED & COMPARISONS --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="mb-20">
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">Managed or Unmanaged Dedicated Server: Which One Is Right for You?</h2>
                    <p class="text-lg text-slate-600">The main difference is who manages the server. With managed dedicated hosting, the provider handles key server administration tasks, while unmanaged hosting gives you greater responsibility and control over the server environment.</p>
                </div>

                <div class="overflow-x-auto pb-4 max-w-4xl mx-auto">
                    <table class="c-table w-full">
                        <thead>
                            <tr>
                                <th>Feature</th>
                                <th>Managed</th>
                                <th>Unmanaged</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="font-bold text-slate-900">Hardware Management</td><td>Provider handles hardware-level issues</td><td>Customer manages the server environment</td></tr>
                            <tr><td class="font-bold text-slate-900">OS Management</td><td>Installation, configuration, and assistance</td><td>Customer handles OS administration</td></tr>
                            <tr><td class="font-bold text-slate-900">Server Updates</td><td>Provider-assisted or managed</td><td>Customer responsibility</td></tr>
                            <tr><td class="font-bold text-slate-900">Security Management</td><td>Provider assistance with server security</td><td>Customer manages security</td></tr>
                            <tr><td class="font-bold text-slate-900">Monitoring</td><td>Provider monitoring and support may be included</td><td>Customer monitors the server</td></tr>
                            <tr><td class="font-bold text-slate-900">Technical Knowledge Required</td><td>Basic to intermediate</td><td>Advanced</td></tr>
                            <tr><td class="font-bold text-slate-900">Best For</td><td>Businesses that want technical assistance</td><td>Experienced system administrators and developers</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto mt-8">
                    <div class="c-card p-6 bg-sky-50 border border-sky-100">
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Choose Managed Dedicated Hosting</h3>
                        <p class="text-slate-600 text-sm">Choose managed hosting if you want help with server administration, updates, monitoring, troubleshooting, and routine maintenance while your team focuses on the application or business.</p>
                    </div>
                    <div class="c-card p-6 bg-slate-50 border border-slate-200">
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Choose Unmanaged Dedicated Hosting</h3>
                        <p class="text-slate-600 text-sm">Unmanaged hosting suits developers, system administrators, and businesses with the technical expertise to configure, secure, update, and maintain their own server.</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">Dedicated Server vs VPS vs Cloud Hosting</h2>
                    <p class="text-lg text-slate-600">The right hosting environment depends on how much hardware control, scalability, and predictable performance your workload requires.</p>
                </div>

                <div class="overflow-x-auto pb-4 max-w-5xl mx-auto mb-8">
                    <table class="c-table w-full">
                        <thead>
                            <tr>
                                <th>Feature</th>
                                <th>Dedicated Server</th>
                                <th>VPS Hosting</th>
                                <th>Cloud Hosting</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="font-bold text-slate-900">Infrastructure</td><td>Single physical server</td><td>Virtual server on physical infrastructure</td><td>Distributed cloud infrastructure</td></tr>
                            <tr><td class="font-bold text-slate-900">Resource Type</td><td>Dedicated physical resources</td><td>Allocated virtual resources</td><td>Cloud-based allocated resources</td></tr>
                            <tr><td class="font-bold text-slate-900">Performance</td><td>High and predictable</td><td>Good and resource-dependent</td><td>Flexible and workload-dependent</td></tr>
                            <tr><td class="font-bold text-slate-900">Control</td><td>High</td><td>High</td><td>High, depending on platform</td></tr>
                            <tr><td class="font-bold text-slate-900">Scalability</td><td>Requires hardware upgrade or migration</td><td>Usually easy within platform limits</td><td>Highly flexible</td></tr>
                            <tr><td class="font-bold text-slate-900">Best For</td><td>Resource-intensive and business-critical workloads</td><td>Growing websites and applications</td><td>Scalable applications and variable workloads</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <p class="text-slate-600 max-w-4xl mx-auto text-center font-medium">A dedicated server gives you an entire physical machine with dedicated hardware resources and strong control, making it suitable for demanding workloads. A VPS divides a physical server into isolated virtual environments and is generally more affordable for growing websites and applications. Cloud hosting uses distributed infrastructure and is designed for flexible scaling. Choose based on your workload, performance requirements, budget, and scalability needs.</p>
            </div>
            
        </div>
    </section>

    {{-- 10. SECURITY, PERFORMANCE, ENVIRONMENT --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="flex flex-col lg:flex-row gap-12 mb-20">
                <div class="lg:w-1/3">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Dedicated Server Security and Infrastructure Protection</h2>
                    <p class="text-slate-600 mb-6 font-medium">A dedicated server gives you greater control over the security of your physical hosting environment. CloudCareHost supports security practices that help protect the server, applications, data, and administrative access.</p>
                </div>
                <div class="lg:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach([
                        ['Dedicated Server Isolation', 'Your workloads run on dedicated physical hardware, reducing exposure to resource and configuration issues caused by other customers sharing the same server.'],
                        ['DDoS Protection', 'DDoS protection helps detect and mitigate malicious traffic designed to overwhelm your server or network connection.'],
                        ['Firewall Protection', 'A properly configured firewall can restrict unwanted network traffic and allow only the ports and services your applications need.'],
                        ['Access Control', 'Control administrative access with strong credentials, limited privileges, secure remote access, and other server-level access policies.'],
                        ['Operating System Updates', 'Keeping the operating system and installed software patched helps address known security vulnerabilities and reduces avoidable attack risks.'],
                        ['Backup Options', 'Regular backups provide a recovery point for important websites, applications, databases, and server data. Backup availability and configuration depend on the selected service.']
                    ] as $sec)
                    <div class="p-4 bg-white border border-slate-200 rounded-xl shadow-sm">
                        <h4 class="font-bold text-slate-900 mb-1"><i class="fas fa-shield-alt text-emerald-500 mr-1"></i> {{ $sec[0] }}</h4>
                        <p class="text-xs text-slate-600">{{ $sec[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col lg:flex-row-reverse gap-12 mb-20">
                <div class="lg:w-1/3">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Infrastructure Designed for Reliable Performance</h2>
                    <p class="text-slate-600 mb-6 font-medium">Reliable performance comes from more than a powerful processor. Dedicated hardware, fast storage, network connectivity, and a controlled data center environment work together to keep demanding workloads running consistently.</p>
                </div>
                <div class="lg:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach([
                        ['Dedicated CPU & RAM', 'Your processing power and memory are reserved for your workloads, providing predictable access to physical server resources.'],
                        ['High-Performance Storage', 'SSD and NVMe storage can reduce data-access latency and improve the responsiveness of applications, databases, and websites.'],
                        ['Network Reliability', 'Reliable network connectivity helps maintain consistent communication between your server, applications, APIs, and users.'],
                        ['Infrastructure Monitoring', 'Monitoring helps identify infrastructure or performance issues so potential problems can be investigated before they become larger disruptions.'],
                        ['Redundant Data Center Systems', 'Power, cooling, and network redundancy can help data center infrastructure remain operational during individual equipment or connectivity failures.']
                    ] as $perf)
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl">
                        <h4 class="font-bold text-slate-900 mb-1"><i class="fas fa-tachometer-alt text-sky-500 mr-1"></i> {{ $perf[0] }}</h4>
                        <p class="text-xs text-slate-600">{{ $perf[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="text-center max-w-4xl mx-auto">
                <h2 class="text-3xl lg:text-4xl font-extrabold mb-4">Choose Your Preferred Server Environment</h2>
                <p class="text-lg text-slate-600 mb-12">Your operating system and software stack should match the applications you plan to run. CloudCareHost dedicated server configurations can be tailored around your preferred environment and workload requirements.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                    <div class="c-card p-6">
                        <h3 class="font-bold text-lg mb-4 text-slate-900 border-b pb-2"><i class="fab fa-linux text-slate-700"></i> Linux OS</h3>
                        <ul class="text-sm text-slate-600 space-y-2 font-medium">
                            <li><i class="fas fa-check text-sky-500 mr-2"></i> Ubuntu</li>
                            <li><i class="fas fa-check text-sky-500 mr-2"></i> Debian</li>
                            <li><i class="fas fa-check text-sky-500 mr-2"></i> AlmaLinux</li>
                            <li><i class="fas fa-check text-sky-500 mr-2"></i> Rocky Linux</li>
                            <li><i class="fas fa-check text-sky-500 mr-2"></i> Other supported distributions</li>
                        </ul>
                    </div>
                    <div class="c-card p-6">
                        <h3 class="font-bold text-lg mb-4 text-slate-900 border-b pb-2"><i class="fab fa-windows text-sky-600"></i> Windows Server</h3>
                        <p class="text-sm text-slate-600 font-medium mb-4">Windows Server is suited to workloads that depend on Microsoft technologies, Windows-based applications, and compatible enterprise software.</p>
                        <ul class="text-sm text-slate-600 space-y-2 font-medium">
                            <li><i class="fas fa-check text-sky-500 mr-2"></i> Windows Server editions</li>
                        </ul>
                    </div>
                    <div class="c-card p-6">
                        <h3 class="font-bold text-lg mb-4 text-slate-900 border-b pb-2"><i class="fas fa-cogs text-indigo-500"></i> Software & Control Panels</h3>
                        <ul class="text-sm text-slate-600 space-y-3 font-medium">
                            <li><strong>cPanel:</strong> Manage websites, domains, databases through a familiar interface.</li>
                            <li><strong>Plesk:</strong> Centralized management for websites and applications.</li>
                            <li><strong>DirectAdmin:</strong> Lightweight control panel for hosting accounts.</li>
                            <li><strong>Custom Stack:</strong> Install frameworks and services required by your application.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- 11. HOW IT WORKS & MIGRATION --}}
    <section class="c-section bg-[#F8FAFC]">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-12 text-center">How Dedicated Server Hosting Works</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-20 relative">
                <div class="hidden lg:block absolute top-1/2 left-0 w-full h-1 bg-slate-200 -z-10 -translate-y-1/2"></div>
                @foreach([
                    ['1', 'Choose Your Server', 'Select the CPU, RAM, storage, network capacity, and other specifications that match your workload.'],
                    ['2', 'Choose Environment', 'Select your preferred operating system, control panel, and required software stack.'],
                    ['3', 'Complete Your Order', 'Review your configuration, hosting requirements, and available options before placing the order.'],
                    ['4', 'Server Provisioning', 'CloudCareHost prepares the physical server, installs the selected environment, and configures services.'],
                    ['5', 'Access Your Server', 'Once provisioning is complete, you receive the credentials and access details needed.'],
                    ['6', 'Launch Your Workload', 'Upload your website, application, database, complete configuration, and make the server live.']
                ] as $step)
                <div class="c-card p-6 text-center border-t-4 border-sky-500 bg-white z-10">
                    <div class="w-12 h-12 bg-sky-500 text-white font-black text-xl rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">{{ $step[0] }}</div>
                    <h3 class="font-bold text-slate-900 text-lg mb-2">{{ $step[1] }}</h3>
                    <p class="text-sm text-slate-600 font-medium">{{ $step[2] }}</p>
                </div>
                @endforeach
            </div>

            <div class="bg-white rounded-3xl p-8 lg:p-12 shadow-xl border border-slate-100 max-w-5xl mx-auto">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Move Your Workload to a Dedicated Server</h2>
                    <p class="text-lg text-slate-600">Moving from shared hosting, a VPS, or another server requires careful planning to avoid unnecessary downtime or data loss. A structured migration keeps the transition controlled.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                    @foreach([
                        ['Assess Your Current Environment', 'Review your websites, applications, databases, files, dependencies, DNS records, and current server configuration before migration.'],
                        ['Prepare the New Server', 'Install the operating system, software, security settings, databases, applications, and other services your workload requires.'],
                        ['Transfer Your Data', 'Move website files, databases, configurations, email data, and other required information to the new server using an appropriate method.'],
                        ['Test Before Launch', 'Verify application functionality, database connections, permissions, SSL certificates, email delivery, and website performance.'],
                        ['Switch to the New Server', 'Update DNS records or routing to direct users to the new server once testing is complete. Keep the old environment available.'],
                        ['Monitor After Migration', 'Watch traffic, resource usage, logs, application performance, and errors after the switch to catch and resolve issues quickly.']
                    ] as $mig)
                    <div class="flex gap-4">
                        <i class="fas fa-arrow-alt-circle-right text-sky-500 text-2xl mt-1"></i>
                        <div>
                            <h4 class="font-bold text-slate-900 text-lg">{{ $mig[0] }}</h4>
                            <p class="text-sm text-slate-600">{{ $mig[1] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center">
                    <a href="{{ route('contact') }}" class="c-btn !bg-slate-900 !text-white text-lg hover:!bg-slate-800">Talk to a Server Migration Expert</a>
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="c-section relative">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">What Our Customers Say About CloudCareHost</h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto mb-12">Choosing a dedicated server is a serious infrastructure decision. Real customer experiences can tell you what specifications alone cannot.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto text-left">
                <div class="c-card p-8 border-l-4 border-sky-500">
                    <div class="flex text-amber-400 mb-3 text-sm"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i></div>
                    <p class="text-slate-700 italic font-medium mb-4">"I've been using CloudCareHost for 4 months for my AI agent and am quite satisfied with the uptime. The support is quick and overall everything is good."</p>
                    <div class="font-bold text-slate-900">Yash Patil, India</div>
                    <div class="text-xs text-slate-500">Rated 4/5. Verified review published on Trustpilot, August 2026.</div>
                </div>
                
                <div class="flex flex-col gap-6">
                    <div class="c-card p-6">
                        <p class="text-slate-700 italic font-medium mb-2">"Cloud Care Host made migrating my website effortless. Their support team was incredibly helpful and the performance is outstanding."</p>
                        <div class="font-bold text-slate-900 text-sm">- Sarah J., Business Owner</div>
                    </div>
                    <div class="c-card p-6">
                        <p class="text-slate-700 italic font-medium mb-2">"I've been using Cloud Care Host for all my client projects. The uptime is reliable and the pricing is very competitive."</p>
                        <div class="font-bold text-slate-900 text-sm">- Michael T., Web Developer</div>
                    </div>
                    <div class="c-card p-6">
                        <p class="text-slate-700 italic font-medium mb-2">"The one-click WordPress installation saved me so much time. My blog has never loaded faster."</p>
                        <div class="font-bold text-slate-900 text-sm">- Emily R., Website Owner</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- COMMON DATACENTER & SUPPORT & CONTACT (SIMULATED FOR THIS PAGE AS REQUESTED) --}}
    <section class="c-section bg-slate-900 text-white">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-4xl font-extrabold mb-8">Global Data Centers & 24/7 Support</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-4xl mx-auto">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-8 backdrop-blur-sm">
                    <i class="fas fa-globe-americas text-4xl text-sky-400 mb-4"></i>
                    <h3 class="text-2xl font-bold mb-4">Secure Data Centers</h3>
                    <p class="text-slate-400 font-medium">Our global network of state-of-the-art data centers ensures your dedicated servers are hosted in secure, redundant environments designed for maximum uptime and low latency connectivity across the globe.</p>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-8 backdrop-blur-sm">
                    <i class="fas fa-headset text-4xl text-rose-400 mb-4"></i>
                    <h3 class="text-2xl font-bold mb-4">24/7 Expert Support</h3>
                    <p class="text-slate-400 font-medium">Our team of experienced system administrators is available around the clock to assist you with server configuration, troubleshooting, security patching, and overall infrastructure management.</p>
                </div>
            </div>
            <div class="mt-12">
                <a href="{{ route('contact') }}" class="c-btn !bg-white !text-slate-900 text-lg hover:!bg-slate-200">Contact Us Today</a>
            </div>
        </div>
    </section>

    {{-- 12. FAQS --}}
    <section class="c-section">
        <div class="container max-w-screen-md mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-lg text-slate-600">Common questions about Dedicated Server Hosting.</p>
            </div>

            <div class="space-y-4">
                @foreach([
                    ['What is the difference between a dedicated server and VPS?', 'A dedicated server gives you an entire physical server with dedicated hardware resources. A VPS runs as a virtual server on shared physical infrastructure. Dedicated servers generally provide greater hardware control, isolation, and predictable performance.'],
                    ['Who should use a dedicated server?', 'A dedicated server is suitable for businesses, developers, and organizations running high-traffic websites, large databases, eCommerce platforms, SaaS applications, virtualization environments, or other workloads that require dedicated resources.'],
                    ['Is a dedicated server faster than VPS hosting?', 'A dedicated server can deliver more consistent performance than a VPS because its physical CPU, RAM, storage, and network resources are not shared with other VPS customers. Actual performance depends on the server hardware and workload.'],
                    ['Can I choose my dedicated server configuration?', 'Yes. Dedicated server configurations can be selected based on requirements such as CPU, cores, RAM, storage, RAID, operating system, bandwidth, IP addresses, and management options. Available configurations depend on the provider.'],
                    ['Do I get root access?', 'Yes, dedicated servers generally provide root access on Linux or administrative access on Windows. This allows you to install software, configure services, manage users, and customize the server environment.'],
                    ['Is managed dedicated server hosting available?', 'Managed dedicated hosting can be available for customers who want assistance with server administration, updates, monitoring, security configuration, and troubleshooting. The exact management services depend on the selected CloudCareHost plan.'],
                    ['Can I upgrade my dedicated server?', 'Yes, upgrades may be possible depending on the server platform and available hardware. Some upgrades can be performed by adding resources, while larger hardware changes may require migration to another server configuration.'],
                    ['Can I host multiple websites on a dedicated server?', 'Yes. You can host multiple websites on a dedicated server, provided the server has sufficient CPU, RAM, storage, bandwidth, and software resources for all the websites and their workloads.'],
                    ['How long does dedicated server setup take?', 'Dedicated server setup time depends on the selected configuration, hardware availability, operating system, software requirements, and provisioning process. The exact deployment time is confirmed when you order your server.']
                ] as $index => $faq)
                <div class="c-card !p-0 overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left font-bold text-slate-900 hover:bg-slate-50 transition-colors">
                        <span class="pr-8">{{ $faq[0] }}</span>
                        <i class="fas fa-plus text-sky-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden px-6 pb-5 text-slate-600 font-medium leading-relaxed">
                        {{ $faq[1] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="c-section pb-24">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="bg-gradient-to-br from-sky-500 to-indigo-600 rounded-[3rem] p-12 lg:p-20 text-center text-white relative overflow-hidden shadow-2xl">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10 mix-blend-overlay"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl lg:text-5xl font-extrabold mb-6">Ready to Experience True Bare-Metal Power?</h2>
                    <p class="text-xl text-sky-100 mb-10 max-w-2xl mx-auto">Join the businesses that trust CloudCareHost for their mission-critical applications and high-traffic websites.</p>
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="#plans" class="c-btn !bg-white !text-sky-600 hover:!bg-sky-50 text-lg !px-8">View Dedicated Plans</a>
                        <a href="{{ route('contact') }}" class="c-btn !bg-slate-900 text-lg hover:!bg-slate-800">Talk to Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    (function () {
        const initDedicatedPage = function () {
            // FAQ Toggle Logic
            document.querySelectorAll('.faq-toggle').forEach(toggle => {
                toggle.addEventListener('click', function () {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('i');
                    
                    document.querySelectorAll('.faq-content').forEach(c => {
                        if(c !== content && !c.classList.contains('hidden')) {
                            c.classList.add('hidden');
                            c.previousElementSibling.querySelector('i').classList.remove('fa-minus', 'rotate-180');
                            c.previousElementSibling.querySelector('i').classList.add('fa-plus');
                        }
                    });

                    if (content.classList.contains('hidden')) {
                        content.classList.remove('hidden');
                        icon.classList.remove('fa-plus');
                        icon.classList.add('fa-minus', 'rotate-180');
                    } else {
                        content.classList.add('hidden');
                        icon.classList.remove('fa-minus', 'rotate-180');
                        icon.classList.add('fa-plus');
                    }
                });
            });

            // Billing Toggle Logic
            const billingButtons = document.querySelectorAll('.clay-billing-btn');
            
            function updatePrices(period) {
                billingButtons.forEach(btn => {
                    const isActive = btn.dataset.period === period;
                    if(isActive) {
                        btn.classList.add('bg-sky-500', 'text-white', 'shadow-[2px_2px_4px_rgba(0,0,0,0.1)]');
                        btn.classList.remove('text-slate-600', 'hover:bg-slate-200');
                    } else {
                        btn.classList.remove('bg-sky-500', 'text-white', 'shadow-[2px_2px_4px_rgba(0,0,0,0.1)]');
                        btn.classList.add('text-slate-600', 'hover:bg-slate-200');
                    }
                });

                document.querySelectorAll('.plan-row').forEach(row => {
                    const priceElement = row.querySelector('.plan-price');
                    const totalElement = row.querySelector('.plan-total');
                    const discountBadge = row.querySelector('.discount-badge');
                    if (!priceElement) return;

                    const curr = priceElement.dataset.curr || '$';
                    const monthlyPrice = parseFloat(priceElement.dataset.monthly);
                    const periodPrice = parseFloat(priceElement.dataset[period]);
                    
                    if (isNaN(monthlyPrice) || isNaN(periodPrice) || periodPrice <= 0) return;

                    let months = 1;
                    if (period === 'quarterly') months = 3;
                    else if (period === 'semiannually') months = 6;
                    else if (period === 'annually') months = 12;
                    else if (period === 'biennially') months = 24;
                    else if (period === 'triennially') months = 36;

                    const displayPrice = (periodPrice / months).toFixed(2);
                    priceElement.innerHTML = curr + displayPrice;

                    if (totalElement) {
                        totalElement.textContent = period === 'monthly' ? 'Billed monthly' : 'Billed every ' + months + ' months';
                    }

                    if (discountBadge) {
                        const fullPrice = monthlyPrice * months;
                        const discountPercent = Math.round(Math.max(0, (1 - (periodPrice / fullPrice)) * 100));
                        const spanPercent = discountBadge.querySelector('.discount-percent');
                        if (spanPercent) spanPercent.textContent = discountPercent;
                        
                        if(period === 'monthly' || discountPercent <= 0) {
                            discountBadge.classList.add('hidden');
                        } else {
                            discountBadge.classList.remove('hidden');
                        }
                    }
                });
            }

            billingButtons.forEach(button => {
                button.addEventListener('click', () => updatePrices(button.dataset.period));
            });
            
            if (billingButtons.length) updatePrices('monthly'); // Default init
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDedicatedPage);
        } else {
            initDedicatedPage();
        }
    })();
</script>

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Product",
  "name": "Dedicated Server Hosting",
  "description": "Enterprise-grade bare-metal dedicated servers with 100% resource allocation and NVMe storage.",
  "brand": {
    "@@type": "Brand",
    "name": "CloudCareHost"
  },
  "offers": {
    "@@type": "AggregateOffer",
    "priceCurrency": "USD",
    "lowPrice": "{{ isset($startingPrice) ? number_format($startingPrice, 2, '.', '') : '0.00' }}",
    "offerCount": "{{ count($data) }}"
  }
}
</script>
@endpush
@include('hosting.partials.collection-plans')
</x-hosting-layout>
