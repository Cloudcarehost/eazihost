<x-hosting-layout title="Dedicated Server Hosting" description="Run demanding websites and applications on fully dedicated hardware with root access, enterprise infrastructure, and 24/7 support.">
@section('title', 'Dedicated Server Hosting | Maximum Power & Control')
@section('meta_description', 'Take full control with dedicated server hosting built for demanding workloads. Get powerful resources, enterprise-grade security & reliable performance.')
@section('meta_keywords', 'dedicated server hosting, bare metal server, dedicated servers for business, managed dedicated hosting, enterprise dedicated server, custom dedicated server')
@section('meta_author', 'cloudcarehost')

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
            $maxDiscount = $discount;
            $currencyPrefix = $plan->usd_prefix ?? $currencyPrefix;
        }
    }
@endphp

<style>
    /* Neon Cyber Dark Aesthetic specifically for Dedicated Servers */
    .d-page {
        background: #ffffff;
        color: #0f172a;
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
        position: relative;
    }
    .d-page::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; height: 100vh;
        background: radial-gradient(circle at 50% 0%, rgba(14, 165, 233, 0.05), transparent 60%);
        pointer-events: none;
        z-index: 0;
    }
    
    .d-glass-card {
        background: #ffffff;
        border: 1px solid #0EA5E9;
        border-radius: 20px;
        padding: 2.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
    }
    .d-glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(14, 165, 233, 0.1), 0 0 20px rgba(14, 165, 233, 0.05);
        border-color: #0EA5E9;
    }

    .c-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #0EA5E9;
        color: #ffffff !important;
        border-radius: 12px;
        padding: 0.85rem 1.75rem;
        font-weight: 800;
        border: 1px solid #0EA5E9;
        box-shadow: 0 6px 14px rgba(14, 165, 233, 0.25);
        transition: all 0.25s ease;
    }
    .c-btn:hover { background: #0284c7; border-color: #0284c7; transform: translateY(-1px); }
    
    .d-neon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #0EA5E9;
        color: #ffffff !important;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        box-shadow: 0 8px 18px rgba(14, 165, 233, 0.25);
        transition: all 0.3s ease;
        border: 1px solid #0EA5E9;
        position: relative;
        z-index: 1;
    }
    .d-neon-btn:hover { background: #0284c7; border-color: #0284c7; box-shadow: 0 12px 24px rgba(14, 165, 233, 0.35); transform: scale(1.02); }

    .d-btn-solid {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        color: #0EA5E9;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 800;
        transition: all 0.3s ease;
        border: 1px solid #0EA5E9;
    }
    .d-btn-solid:hover { background: #0EA5E9; color: #ffffff; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(14,165,233,0.2); }

    .d-text-gradient {
        background: linear-gradient(to right, #0EA5E9, #0284c7, #0EA5E9);
        background-size: 200% auto;
        color: #0EA5E9;
        -webkit-text-fill-color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
        animation: shine 5s linear infinite;
    }
    @keyframes shine { to { background-position: 200% center; } }
    
    .d-section { padding: 6rem 0; position: relative; z-index: 10; }
    
    .d-title-lg { font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 900; line-height: 1.1; letter-spacing: -0.02em; }
    .d-title-md { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; line-height: 1.2; letter-spacing: -0.01em; }
    
    .d-icon-hexagon {
        width: 60px; height: 60px;
        background: rgba(0, 240, 255, 0.1);
        clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
        display: flex; align-items: center; justify-content: center;
        color: #00f0ff; font-size: 1.5rem; margin-bottom: 1.5rem;
    }
    
    
    /* Kept table styles untouched */
    .c-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .c-table th { padding: 1rem; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; text-align: left; border-bottom: 2px solid #e2e8f0; }
    .c-table td { padding: 1.5rem 1rem; background: #ffffff; color: #0f172a; border-bottom: 1px solid #f1f5f9; }
    .c-table tr { box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.2s; }
    .c-table tr:hover { transform: translateY(-3px); background: #f8fafc; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .c-table tr td:first-child { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
    .c-table tr td:last-child { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }
    
    /* Removed plan price overrides to allow default text colors */
    
    .d-step-number {
        position: absolute; top: -20px; left: -20px;
        font-size: 8rem; font-weight: 900; color: rgba(255,255,255,0.03);
        line-height: 1; z-index: -1;
    }
</style>

<div class="d-page">

    {{-- 1. HERO SECTION --}}
    <section class="relative pt-8 pb-12 md:pt-12 lg:pb-20 overflow-hidden border-b border-slate-200">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-sky-100/50 via-white to-white -z-10"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10 flex flex-col lg:flex-row items-center gap-12">
            
            <div class="lg:w-1/2 text-left">
                <h1 class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span> Bare-Metal Dedicated Servers</h1> <h2 class="d-title-lg mb-6 max-w-4xl">
                    Dedicated Server <br><span class="d-text-gradient">Hosting</span>
                </h2>
                <p class="text-xl text-slate-500 font-medium mb-10 max-w-lg leading-relaxed">
                    Get dedicated power, privacy, and control for high-traffic websites, business applications, databases, and demanding workloads with cloudcarehost.
                </p>
                @if($startingPrice !== null)
                <div class="mb-8" data-hosting-starting-price>
                    <span class="text-xs uppercase tracking-wider font-bold text-slate-500 block mb-1">Starting From</span>
                    <div class="flex items-baseline gap-3 flex-wrap">
                        <span class="text-4xl font-extrabold text-slate-900"><span data-starting-price-amount>{!! $currencyPrefix !!}{{ number_format($startingPrice, 2) }}</span><span class="text-lg text-slate-500 font-normal">/mo</span></span>
                        @if($maxDiscount > 0)
                        <span class="text-sky-600 text-sm font-semibold" data-starting-price-saving>Save {{ (int) round($maxDiscount) }}%</span>
                        @endif
                    </div>
                </div>
                @endif
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#plans" class="d-neon-btn group">
                        Launch your server <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

            <div class="lg:w-1/2 relative">
                <div class="absolute inset-0 bg-cyan-500/20 blur-[100px] rounded-full"></div>
                <x-site-image media-key="dedicated-server.hero.primary" id="hero" class="w-full relative z-10 drop-shadow-xl hover:-translate-y-2 transition-transform duration-700" loading="eager" />
            </div>

        </div>
    </section>

    {{-- TRUST STRIP --}}
    <section class="hosting-trust-strip">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="hosting-trust-box">
                <div class="hosting-trust-grid">
                    <div class="hosting-trust-item"><i class="fas fa-microchip"></i><span>Dedicated Resources</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-server"></i><span>Enterprise-Grade Hardware</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-shield-alt"></i><span>Secure Data Centers</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-headset"></i><span>24/7 Expert Support</span></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. WHAT IS DEDICATED SERVER HOSTING? --}}
    <section class="d-section relative">
        <div class="absolute right-0 top-1/4 w-96 h-96 bg-purple-500/10 blur-[100px] rounded-full"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="d-glass-card border-l-4 border-l-cyan-400 p-8 lg:p-16 flex flex-col lg:flex-row items-center gap-16 overflow-visible">
                <div class="lg:w-1/2 relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-cyan-500/20 to-purple-500/20 blur-xl rounded-full z-0"></div>
                    <x-site-image media-key="dedicated-server.infrastructure.primary" id="infrastructure" class="w-full max-w-md mx-auto relative z-10 drop-shadow-[0_20px_50px_rgba(0,0,0,0.5)]" />
                </div>
                <div class="lg:w-1/2 text-left">
                    <h2 class="d-title-md mb-6">What Is Dedicated <span class="text-cyan-400">Server Hosting?</span></h2>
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

    {{-- 3. PLANS --}}
    <section id="plans" class="d-section relative z-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="d-title-md mb-6">Choose the Right <span class="d-text-gradient">Dedicated Server</span> for Your Workload</h2>
                <p class="text-lg text-slate-500">Scale vertically with our fully customizable bare-metal setups.</p>
            </div>

            <!-- Billing Toggle -->
            <div class="flex justify-center mb-12">
                <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
                    @include('components.billing-cycle-buttons', [
                        'buttonClass' => 'clay-billing-btn px-4 py-2 rounded-md font-medium',
                        'activeExtraClass' => 'active',
                    ])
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
                                <td class="font-semibold text-slate-700">{{ $features[4] ?? ($features[3] ?? '-') }}</td>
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
            <div class="mt-12 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-cover relative overflow-hidden rounded-3xl p-8 lg:p-12 border border-purple-500/30 flex flex-col md:flex-row items-center justify-between gap-8 shadow-[0_0_30px_rgba(176,38,255,0.15)] bg-slate-50">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-900/20 to-transparent"></div>
                <div class="relative z-10 text-center md:text-left">
                    <h3 class="text-2xl font-extrabold mb-3 text-slate-900">Need a Custom Configuration?</h3>
                    <p class="text-slate-600 text-lg font-medium max-w-2xl">Tell us your requirements and get a dedicated server built for your workload.</p>
                </div>
                <a href="{{ route('contact') }}" class="d-neon-btn shrink-0 text-lg relative z-10">Configure a Custom Server</a>
            </div>
        </div>
    </section>

        {{-- 5. WHEN IS IT TIME TO CHOOSE --}}
    <section class="d-section relative">
        <div class="absolute left-0 top-1/3 w-96 h-96 bg-cyan-500/10 blur-[100px] rounded-full"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="d-title-md mb-6 pt-4">When Is It Time to <span class="d-text-gradient">Choose a Dedicated Server?</span></h2>
                <p class="text-lg text-slate-500">Choose a dedicated server when your website or application needs more performance, control, security, or resources than shared or VPS hosting can provide.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="d-glass-card group border-t-2 border-t-transparent hover:border-t-cyan-400">
                    <div class="d-icon-hexagon text-cyan-400"><i class="fas fa-chart-line"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Your Website Receives High Traffic</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Handle high visitor volumes and traffic spikes with dedicated CPU, RAM, storage, and network resources.</p>
                </div>
                <div class="d-glass-card group border-t-2 border-t-transparent hover:border-t-purple-400">
                    <div class="d-icon-hexagon text-purple-400"><i class="fas fa-tachometer-alt"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Your Application Needs Consistent Performance</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Run eCommerce stores, SaaS platforms, databases, and business applications with predictable access to server resources.</p>
                </div>
                <div class="d-glass-card group border-t-2 border-t-transparent hover:border-t-emerald-400">
                    <div class="d-icon-hexagon text-emerald-400"><i class="fas fa-sliders-h"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">You Need More Control</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Get root or administrator access and configure the operating system, software, and server environment to match your workload.</p>
                </div>
                <div class="d-glass-card group border-t-2 border-t-transparent hover:border-t-pink-400 lg:col-span-1 md:col-span-2">
                    <div class="d-icon-hexagon text-pink-400"><i class="fas fa-shield-virus"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Your Workload Requires Strong Security</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Keep your workloads isolated on physical hardware and apply server-level security controls based on your requirements.</p>
                </div>
                <div class="d-glass-card group border-t-2 border-t-transparent hover:border-t-yellow-400 lg:col-span-2 md:col-span-2">
                    <div class="d-icon-hexagon text-yellow-400"><i class="fas fa-database"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">You Run Resource-Intensive Applications</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Support demanding workloads such as large databases, virtualization, analytics, media processing, and other CPU or memory-intensive applications.</p>
                </div>
            </div>
        </div>
    </section>


{{-- 6. WHY CHOOSE CLOUDCAREHOST --}}
    <section class="d-section bg-[radial-gradient(ellipse_at_bottom,_var(--tw-gradient-stops))] from-blue-900/10 via-white to-white">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <h2 class="d-title-md text-slate-900 mb-6 text-center max-w-4xl mx-auto">Why Choose cloudcarehost <span class="text-cyan-400">Dedicated Server</span> Hosting?</h2>
            <p class="text-lg text-slate-500 text-center max-w-3xl mx-auto mb-16">A dedicated server gives your business the freedom to use an entire physical machine for your own workloads. cloudcarehost combines dedicated hardware, server-level control, fast infrastructure, and technical support to give you a hosting environment built around performance and reliability.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['Dedicated Resources & Strong Isolation', 'Get your own physical server with dedicated CPU, RAM, storage, and network resources. Your workloads are isolated from other customers, so their activity does not consume your server resources.', 'fa-server', 'cyan', 'from-cyan-500/20 to-transparent'],
                    ['Powerful Performance for Demanding Workloads', 'Run high-traffic websites, databases, eCommerce platforms, SaaS applications, and other resource-intensive workloads with dedicated processing and memory capacity.', 'fa-bolt', 'purple', 'from-purple-500/20 to-transparent'],
                    ['Fast SSD & NVMe Storage', 'High-speed SSD or NVMe storage provides quick data access and faster file operations, helping applications, databases, and websites remain responsive under demanding workloads.', 'fa-hdd', 'emerald', 'from-emerald-500/20 to-transparent'],
                    ['Full Root Access & Server Control', 'Configure your server around your requirements with root or administrative access. Install applications, manage services, adjust security settings, and customize the operating environment.', 'fa-terminal', 'pink', 'from-pink-500/20 to-transparent'],
                    ['Flexible Hardware Configurations', 'Choose CPU, RAM, storage, and other server specifications according to your workload. As your requirements change, you can move to a configuration with greater capacity.', 'fa-cogs', 'yellow', 'from-yellow-500/20 to-transparent'],
                    ['Reliable Network & 24/7 Technical Support', 'Keep applications connected with reliable network infrastructure and get technical assistance around the clock for server-related configuration, troubleshooting, and hosting concerns.', 'fa-network-wired', 'blue', 'from-blue-500/20 to-transparent'],
                ] as $ben)
                <div class="bg-gradient-to-b {{ $ben[4] }} p-[1px] rounded-2xl overflow-hidden hover:scale-105 transition-transform duration-300">
                    <div class="bg-white h-full rounded-2xl p-8 relative overflow-hidden">
                        <div class="w-16 h-16 rounded-full bg-{{ $ben[3] }}-500/10 flex items-center justify-center text-{{ $ben[3] }}-400 text-2xl mb-6 shadow-[0_0_20px_rgba(var(--tw-colors-{{ $ben[3] }}-500),_0.2)]">
                            <i class="fas {{ $ben[2] }}"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $ben[0] }}</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $ben[1] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. ENTERPRISE HARDWARE --}}
    <section class="d-section relative py-20 border-y border-slate-200 bg-white">
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-4xl h-[500px] bg-cyan-500/10 blur-[150px] rounded-full pointer-events-none"></div>
        
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="d-title-md mb-6"><span class="d-text-gradient">Enterprise-Grade Hardware</span> Built for Demanding Workloads</h2>
                <p class="text-lg text-slate-500 font-medium">cloudcarehost Dedicated Servers use server-grade hardware designed for workloads that need consistent performance, fast data access, and reliable operation.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-16">
                <!-- Left Features -->
                <div class="lg:col-span-4 space-y-6">
                    @foreach([
                        ['Intel & AMD Server Processors', 'Choose from available Intel Xeon and AMD EPYC processor configurations built for demanding applications, databases, virtualization, and high-traffic websites.', 'fa-microchip', 'cyan'],
                        ['ECC Memory', 'ECC RAM can detect and correct certain memory errors, helping maintain data integrity and reliable operation during long-running server workloads.', 'fa-memory', 'purple']
                    ] as $hw)
                    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-6 backdrop-blur-sm lg:text-right hover:-translate-y-1 transition-transform">
                        <div class="w-12 h-12 rounded-xl bg-{{ $hw[3] }}-500/20 inline-flex items-center justify-center text-{{ $hw[3] }}-400 text-xl mb-4 lg:float-right lg:ml-4">
                            <i class="fas {{ $hw[2] }}"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2 clear-none">{{ $hw[0] }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed clear-right">{{ $hw[1] }}</p>
                    </div>
                    @endforeach
                </div>
                
                <!-- Center Image -->
                <div class="lg:col-span-4 rounded-3xl overflow-hidden border border-slate-300 relative shadow-[0_0_50px_rgba(0,240,255,0.2)]">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0a0f1c] to-transparent z-10"></div>
                        <x-site-image media-key="dedicated-server.hardware.primary" id="hardware" class="w-full h-auto object-cover relative z-0 transform hover:scale-110 transition-transform duration-1000" />
                </div>

                <!-- Right Features -->
                <div class="lg:col-span-4 space-y-6">
                    @foreach([
                        ['NVMe SSD Storage', 'NVMe SSDs provide lower storage latency and faster data access than traditional hard drives, making them well suited to databases, applications, and busy websites.', 'fa-bolt', 'emerald'],
                        ['RAID Storage Options', 'RAID combines multiple drives to provide different levels of performance, redundancy, or both. The suitable RAID level depends on your workload and storage requirements.', 'fa-layer-group', 'yellow']
                    ] as $hw)
                    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-6 backdrop-blur-sm hover:-translate-y-1 transition-transform">
                        <div class="w-12 h-12 rounded-xl bg-{{ $hw[3] }}-500/20 flex items-center justify-center text-{{ $hw[3] }}-400 text-xl mb-4">
                            <i class="fas {{ $hw[2] }}"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $hw[0] }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">{{ $hw[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-center max-w-5xl mx-auto">
                <div class="d-glass-card !p-8 border-t-2 border-t-cyan-500">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><i class="fas fa-network-wired text-cyan-400 mr-2"></i> High-Speed Network</h3>
                    <p class="text-slate-500">Fast network connectivity helps websites and applications handle traffic efficiently. Available bandwidth and port speeds depend on the selected server configuration.</p>
                </div>
                <div class="d-glass-card !p-8 border-t-2 border-t-purple-500">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><i class="fas fa-server text-purple-400 mr-2"></i> Data Center Infrastructure</h3>
                    <p class="text-slate-500">Dedicated servers operate within controlled data-center environments supported by power and network redundancy, cooling, physical security, and monitoring.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. CUSTOM CONFIG LIST --}}
    <section class="d-section overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="bg-white relative rounded-[3rem] border border-slate-200 shadow-2xl p-8 lg:p-16 flex flex-col lg:flex-row items-center gap-16">
                <!-- Abstract Bg Glow -->
                <div class="absolute -top-40 -right-40 w-[600px] h-[600px] bg-pink-500/10 blur-[130px] rounded-full pointer-events-none"></div>
                
                <div class="lg:w-1/2 text-center lg:text-left relative z-10">
                    <h2 class="d-title-md mb-6"><span class="d-text-gradient">Build a Dedicated Server</span> Around Your Requirements</h2>
                    <p class="text-lg text-slate-500 font-medium mb-10 leading-relaxed">Every workload has different hardware needs. cloudcarehost lets you choose a dedicated server configuration based on your applications, traffic, storage requirements, and level of control.</p>
                    
                    <a href="{{ route('contact') }}" class="d-neon-btn text-lg mb-8">Build Your Custom Dedicated Server</a>
                </div>
                <div class="lg:w-1/2 grid grid-cols-2 gap-4 relative z-10">
                    @foreach([
                        'CPU / Processor', 'CPU Cores', 'RAM Capacity', 'Storage Type', 
                        'Storage Capacity', 'RAID Configuration', 'Operating System', 
                        'Control Panel', 'Bandwidth', 'IP Addresses', 'Security Options', 'Management Level'
                    ] as $conf)
                    <div class="px-4 py-3 bg-slate-50 backdrop-blur-none rounded-xl border border-slate-300 font-bold text-slate-600 text-sm flex items-center gap-3 transition-colors hover:border-pink-500/50 hover:bg-slate-100">
                        <i class="fas fa-check-circle text-pink-500"></i> {{ $conf }}
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 8. WORKLOADS --}}
    <section class="d-section bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-blue-900/10 via-transparent to-transparent">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="d-title-md mb-6 pt-10">Dedicated Servers for <span class="text-cyan-400">High-Demand Applications</span> and Workloads</h2>
                <p class="text-lg text-slate-500">A dedicated server gives demanding workloads access to an entire physical machine. Whether you are running a busy online store, managing large databases, or building business applications, dedicated infrastructure provides the resources and control these environments often require.</p>
            </div>
            
            <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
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
                <div class="flex items-start gap-4 pb-6 border-b border-slate-200 hover:-translate-y-1 transition-transform group cursor-pointer">
                    <div class="w-12 h-12 shrink-0 rounded-full bg-slate-100 flex items-center justify-center text-cyan-600 text-xl group-hover:bg-cyan-500 group-hover:text-white transition-colors shadow-sm">
                        <i class="fas {{ $wl[2] }}"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-lg mb-1">{{ $wl[0] }}</h3>
                        <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ $wl[1] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. MANAGED VS UNMANAGED & COMPARISONS --}}
    <section class="d-section relative bg-white">
        <div class="absolute right-0 bottom-0 w-[500px] h-[500px] bg-indigo-500/10 blur-[130px] rounded-full point-events-none"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            
            <div class="mb-24">
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <h2 class="d-title-md text-slate-900 mb-4">Managed or Unmanaged Dedicated Server: <br><span class="d-text-gradient">Which One Is Right for You?</span></h2>
                    <p class="text-lg text-slate-500">The main difference is who manages the server. With managed dedicated hosting, the provider handles key server administration tasks, while unmanaged hosting gives you greater responsibility and control over the server environment.</p>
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
                
                <div class="flex flex-col md:flex-row rounded-3xl overflow-hidden border border-slate-200 mt-8 max-w-4xl mx-auto shadow-sm">
                    <div class="flex-1 bg-white p-8 lg:p-10 relative group hover:bg-slate-50 transition-colors cursor-pointer">
                        <div class="w-2 h-full absolute left-0 top-0 bg-cyan-500"></div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Choose Managed Hosting</h3>
                        <p class="text-slate-500 text-sm">Choose managed hosting if you want help with server administration, updates, monitoring, troubleshooting, and routine maintenance while your team focuses on the application or business.</p>
                    </div>
                    <div class="flex-1 bg-slate-50 p-8 lg:p-10 relative group hover:bg-white transition-colors cursor-pointer">
                        <div class="w-2 h-full absolute left-0 top-0 bg-purple-500"></div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Choose Unmanaged Hosting</h3>
                        <p class="text-slate-500 text-sm">Unmanaged hosting suits developers, system administrators, and businesses with the technical expertise to configure, secure, update, and maintain their own server.</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <h2 class="d-title-md text-slate-900 mb-4">Dedicated Server vs <span class="text-cyan-400">VPS</span> vs <span class="text-emerald-400">Cloud Hosting</span></h2>
                    <p class="text-lg text-slate-500">The right hosting environment depends on how much hardware control, scalability, and predictable performance your workload requires.</p>
                </div>

                <div class="overflow-x-auto pb-4 max-w-5xl mx-auto mb-12">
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
                
                <div class="bg-indigo-50 border-l-4 border-l-indigo-500 p-6 rounded-r-xl max-w-4xl mx-auto">
                    <p class="text-slate-600 font-medium text-sm leading-relaxed">A <strong class="text-slate-900">dedicated server</strong> gives you an entire physical machine with dedicated hardware resources and strong control, making it suitable for demanding workloads. A <strong class="text-slate-900">VPS</strong> divides a physical server into isolated virtual environments and is generally more affordable for growing websites and applications. <strong class="text-slate-900">Cloud hosting</strong> uses distributed infrastructure and is designed for flexible scaling. Choose based on your workload, performance requirements, budget, and scalability needs.</p>
                </div>
            </div>
            
        </div>
    </section>

    {{-- 10. SECURITY, PERFORMANCE, ENVIRONMENT --}}
    <section class="d-section overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="flex flex-col lg:flex-row gap-16 mb-24 items-center">
                <div class="lg:w-5/12">
                    <h2 class="d-title-md mb-6"><span class="d-text-gradient">Dedicated Server Security</span> and Infrastructure Protection</h2>
                    <p class="text-slate-500 mb-8 font-medium text-lg leading-relaxed">A dedicated server gives you greater control over the security of your physical hosting environment. cloudcarehost supports security practices that help protect the server, applications, data, and administrative access.</p>
                </div>
                <div class="lg:w-7/12 grid grid-cols-1 sm:grid-cols-2 gap-4 relative">
                    <div class="absolute inset-0 bg-emerald-500/10 blur-[100px] rounded-full z-0"></div>
                    @foreach([
                        ['Dedicated Server Isolation', 'Your workloads run on dedicated physical hardware, reducing exposure to resource and configuration issues caused by other customers sharing the same server.'],
                        ['DDoS Protection', 'DDoS protection helps detect and mitigate malicious traffic designed to overwhelm your server or network connection.'],
                        ['Firewall Protection', 'A properly configured firewall can restrict unwanted network traffic and allow only the ports and services your applications need.'],
                        ['Access Control', 'Control administrative access with strong credentials, limited privileges, secure remote access, and other server-level access policies.'],
                        ['Operating System Updates', 'Keeping the operating system and installed software patched helps address known security vulnerabilities and reduces avoidable attack risks.'],
                        ['Backup Options', 'Regular backups provide a recovery point for important websites, applications, databases, and server data. Backup availability and configuration depend on the selected service.']
                    ] as $sec)
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200 hover:-translate-y-1 transition-all z-10 hover:border-emerald-400 group">
                        <h4 class="font-bold text-slate-900 mb-2"><i class="fas fa-shield-alt text-emerald-500 mr-2 group-hover:scale-125 transition-transform"></i> {{ $sec[0] }}</h4>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $sec[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col lg:flex-row-reverse gap-16 mb-24 items-center">
                <div class="lg:w-5/12">
                    <h2 class="d-title-md mb-6">Infrastructure Designed for <span class="text-cyan-400">Reliable Performance</span></h2>
                    <p class="text-slate-500 mb-8 font-medium text-lg leading-relaxed">Reliable performance comes from more than a powerful processor. Dedicated hardware, fast storage, network connectivity, and a controlled data center environment work together to keep demanding workloads running consistently.</p>
                </div>
                <div class="lg:w-7/12 grid grid-cols-1 sm:grid-cols-2 gap-4 relative">
                    <div class="absolute inset-0 bg-cyan-500/10 blur-[100px] rounded-full z-0"></div>
                    @foreach([
                        ['Dedicated CPU & RAM', 'Your processing power and memory are reserved for your workloads, providing predictable access to physical server resources.'],
                        ['High-Performance Storage', 'SSD and NVMe storage can reduce data-access latency and improve the responsiveness of applications, databases, and websites.'],
                        ['Network Reliability', 'Reliable network connectivity helps maintain consistent communication between your server, applications, APIs, and users.'],
                        ['Infrastructure Monitoring', 'Monitoring helps identify infrastructure or performance issues so potential problems can be investigated before they become larger disruptions.'],
                        ['Redundant Data Center Systems', 'Power, cooling, and network redundancy can help data center infrastructure remain operational during individual equipment or connectivity failures.']
                    ] as $perf)
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200 hover:-translate-y-1 transition-all z-10 hover:border-cyan-400 group {{ $loop->last ? 'sm:col-span-2' : '' }}">
                        <h4 class="font-bold text-slate-900 mb-2"><i class="fas fa-tachometer-alt text-cyan-500 mr-2 group-hover:scale-125 transition-transform"></i> {{ $perf[0] }}</h4>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $perf[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="text-center max-w-4xl mx-auto">
                <h2 class="d-title-md mb-6 pt-10 text-slate-900">Choose Your Preferred Server Environment</h2>
                <p class="text-lg text-slate-500 mb-16">Your operating system and software stack should match the applications you plan to run. cloudcarehost dedicated server configurations can be tailored around your preferred environment and workload requirements.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                    <div class="d-glass-card !p-8 border-b-4 border-b-emerald-500">
                        <h3 class="font-bold text-xl mb-6 text-slate-900 border-b border-slate-300 pb-4"><i class="fab fa-linux text-emerald-400 text-3xl mb-3 block"></i> Linux OS</h3>
                        <ul class="text-sm text-slate-500 space-y-4 font-medium">
                            <li class="flex items-center"><i class="fas fa-check text-emerald-400 mr-3"></i> Ubuntu</li>
                            <li class="flex items-center"><i class="fas fa-check text-emerald-400 mr-3"></i> Debian</li>
                            <li class="flex items-center"><i class="fas fa-check text-emerald-400 mr-3"></i> AlmaLinux</li>
                            <li class="flex items-center"><i class="fas fa-check text-emerald-400 mr-3"></i> Rocky Linux</li>
                            <li class="flex items-center"><i class="fas fa-check text-emerald-400 mr-3"></i> Other supported distributions</li>
                        </ul>
                    </div>
                    <div class="d-glass-card !p-8 border-b-4 border-b-sky-500">
                        <h3 class="font-bold text-xl mb-6 text-slate-900 border-b border-slate-300 pb-4"><i class="fab fa-windows text-sky-400 text-3xl mb-3 block"></i> Windows Server</h3>
                        <p class="text-sm text-slate-500 font-medium mb-6">Windows Server is suited to workloads that depend on Microsoft technologies, Windows-based applications, and compatible enterprise software.</p>
                        <ul class="text-sm text-slate-500 space-y-4 font-medium">
                            <li class="flex items-center"><i class="fas fa-check text-sky-400 mr-3"></i> Windows Server editions</li>
                        </ul>
                    </div>
                    <div class="d-glass-card !p-8 border-b-4 border-b-purple-500">
                        <h3 class="font-bold text-xl mb-6 text-slate-900 border-b border-slate-300 pb-4"><i class="fas fa-cogs text-purple-400 text-3xl mb-3 block"></i> Software & Control Panels</h3>
                        <ul class="text-sm text-slate-500 space-y-4 font-medium">
                            <li><strong class="text-slate-900">cPanel:</strong> Manage websites, domains, databases through a familiar interface.</li>
                            <li><strong class="text-slate-900">Plesk:</strong> Centralized management for websites and applications.</li>
                            <li><strong class="text-slate-900">DirectAdmin:</strong> Lightweight control panel for hosting accounts.</li>
                            <li><strong class="text-slate-900">Custom Stack:</strong> Install frameworks and services required by your application.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- 11. HOW IT WORKS & MIGRATION --}}
    <section class="d-section bg-white relative">
        <div class="absolute left-0 top-1/4 w-[400px] h-[400px] bg-pink-500/10 blur-[130px] rounded-full pointer-events-none"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <h2 class="d-title-md text-slate-900 mb-16 text-center">How <span class="d-text-gradient">Dedicated Server Hosting</span> Works</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-24 relative">
                <!-- Abstract glowing path -->
                <div class="hidden lg:block absolute top-1/2 left-0 w-full h-[2px] bg-gradient-to-r from-sky-500/0 via-purple-500/10 to-pink-500/0 -z-10 -translate-y-1/2"></div>
                @foreach([
                    ['1', 'Choose Your Server', 'Select the CPU, RAM, storage, network capacity, and specs that match your workload.', 'cyan'],
                    ['2', 'Choose Environment', 'Select your preferred operating system, control panel, and required software stack.', 'purple'],
                    ['3', 'Complete Your Order', 'Review your configuration, hosting requirements, and available options before checkout.', 'pink'],
                    ['4', 'Server Provisioning', 'cloudcarehost prepares the physical server, installs the selected environment.', 'amber'],
                    ['5', 'Access Your Server', 'Once provisioning is complete, you receive the credentials and access details needed.', 'emerald'],
                    ['6', 'Launch Your Workload', 'Upload your website, database, complete configuration, and make the server live.', 'sky']
                ] as $step)
                <div class="text-center hover:-translate-y-2 transition-transform duration-300 relative group p-4">
                    <div class="w-16 h-16 border-2 border-{{ $step[3] }}-200 bg-white text-{{ $step[3] }}-500 font-black text-2xl rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm group-hover:border-{{ $step[3] }}-500 transition-colors">{{ $step[0] }}</div>
                    <h3 class="font-bold text-slate-900 text-xl mb-3">{{ $step[1] }}</h3>
                    <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ $step[2] }}</p>
                </div>
                @endforeach
            </div>

            <div class="bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-cover relative rounded-[3rem] p-8 lg:p-12 border border-slate-200 shadow-2xl bg-slate-50 overflow-hidden flex flex-col lg:flex-row items-center gap-12 max-w-6xl mx-auto">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-transparent"></div>
                
                <div class="lg:w-1/2 relative z-10">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Move Your Workload to a Dedicated Server</h2>
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed">Moving from shared hosting, a VPS, or another server requires careful planning to avoid unnecessary downtime or data loss. A structured migration keeps the transition controlled.</p>
                    
                    <div class="space-y-4 mb-8">
                        @foreach([
                            ['Assess Your Current Environment', 'Review your dependencies, DNS records, and current server configuration before migration.'],
                            ['Prepare the New Server', 'Install software, security settings, databases, applications, and services.'],
                            ['Transfer Your Data', 'Move website files, databases, configurations, and email data to the new server.'],
                            ['Test Before Launch', 'Verify functionality, connections, permissions, SSL, and website performance.'],
                            ['Switch to the New Server', 'Update DNS records or routing to direct users to the new server once testing is complete.'],
                            ['Monitor After Migration', 'Watch traffic, resource usage, logs, and errors after the switch to catch issues quickly.']
                        ] as $mig)
                        <div class="flex gap-4 items-start group">
                            <i class="fas fa-arrow-alt-circle-right text-indigo-400 text-xl mt-1 opacity-70 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                            <div>
                                <h4 class="font-bold text-slate-900 text-md">{{ $mig[0] }}</h4>
                                <p class="text-sm text-slate-500">{{ $mig[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-left">
                        <a href="{{ route('contact') }}" class="d-neon-btn inline-block">Talk to a Server Migration Expert</a>
                    </div>
                </div>
                
                <div class="lg:w-1/2 relative z-10">
                    <x-site-image media-key="dedicated-server.migration.primary" id="migration" class="w-full h-auto rounded-3xl border border-slate-300 shadow-[0_0_40px_rgba(99,102,241,0.2)] hover:scale-105 transition-transform duration-500" />
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="d-section relative bg-slate-50 border-y border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="d-title-md text-slate-900 mb-4">What Our Customers Say About cloudcarehost</h2>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-16">Choosing a dedicated server is a serious infrastructure decision. Real customer experiences can tell you what specifications alone cannot.</p>
            
            <div class="max-w-5xl mx-auto text-left relative">
                <i class="fas fa-quote-left absolute -top-8 -left-8 text-6xl text-slate-200 z-0"></i>
                <div class="bg-white rounded-3xl p-10 lg:p-14 border border-slate-200 shadow-xl relative z-10">
                    <div class="flex text-amber-400 mb-8 text-xl"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                    <p class="text-slate-700 italic font-medium mb-10 text-2xl lg:text-3xl leading-relaxed">"I've been using cloudcarehost for 4 months for my AI agent and am quite satisfied with the uptime. Moving my complex architecture to their dedicated bare-metal was surprisingly smooth. The NVMe server performance is outstanding."</p>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-gradient-to-br from-cyan-500 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold text-xl">Y</div>
                        <div>
                            <div class="font-bold text-slate-900 text-xl">Yash Patil</div>
                            <div class="text-sm text-cyan-600 font-bold">CTO, Tech Startup (India)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- COMMON DATACENTER & SUPPORT & CONTACT --}}
    <section class="d-section relative">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="d-title-md text-slate-900 mb-12">Global Data Centers & <span class="d-text-gradient">24/7 Support</span></h2>
            <div class="flex flex-col lg:flex-row max-w-5xl mx-auto">
                <div class="p-8 lg:p-14 border-b lg:border-b-0 lg:border-r border-slate-200">
                    <i class="fas fa-globe-americas text-6xl text-sky-400 mb-6 drop-shadow-[0_0_15px_rgba(56,189,248,0.5)] block"></i>
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">Secure Data Centers</h3>
                    <p class="text-slate-500 font-medium leading-relaxed">Our global network of state-of-the-art data centers ensures your dedicated servers are hosted in secure, redundant environments designed for maximum uptime.</p>
                    <div class="mt-8 flex justify-center"><img src="{{ asset('images/cch dc.jpeg') }}" alt="CloudCareHost Global Data Centers - High Performance Web Hosting Infrastructure" title="CloudCareHost Global Data Centers" loading="lazy" class="w-full max-w-full h-auto rounded-xl shadow-lg"></div>
                </div>
                <div class="p-8 lg:p-14">
                    <i class="fas fa-headset text-6xl text-emerald-400 mb-6 drop-shadow-[0_0_15px_rgba(52,211,153,0.5)] block"></i>
                    <h3 class="text-2xl font-bold mb-4 text-slate-900">24/7 Expert Support</h3>
                    <p class="text-slate-500 font-medium leading-relaxed">Our team of experienced system administrators is available around the clock to assist you with server configuration and overall infrastructure management.</p>
                </div>
            </div>
            <div class="mt-8">
                <a href="{{ route('contact') }}" class="d-btn-solid inline-block text-lg px-12">Contact Us Today</a>
            </div>
        </div>
    </section>

    {{-- 12. FAQS --}}
    <section class="d-section border-t border-slate-200 bg-white relative z-20">
        <div class="container max-w-screen-md mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="d-title-md text-slate-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-lg text-slate-500">Common questions about Dedicated Server Hosting.</p>
            </div>

            <div class="space-y-4">
                @foreach([
                    ['What is the difference between a dedicated server and VPS?', 'A dedicated server gives you an entire physical server with dedicated hardware resources. A VPS runs as a virtual server on shared physical infrastructure. Dedicated servers generally provide greater hardware control, isolation, and predictable performance.'],
                    ['Who should use a dedicated server?', 'A dedicated server is suitable for businesses, developers, and organizations running high-traffic websites, large databases, eCommerce platforms, SaaS applications, virtualization environments, or other workloads that require dedicated resources.'],
                    ['Is a dedicated server faster than VPS hosting?', 'A dedicated server can deliver more consistent performance than a VPS because its physical CPU, RAM, storage, and network resources are not shared with other VPS customers. Actual performance depends on the server hardware and workload.'],
                    ['Can I choose my dedicated server configuration?', 'Yes. Dedicated server configurations can be selected based on requirements such as CPU, cores, RAM, storage, RAID, operating system, bandwidth, IP addresses, and management options. Available configurations depend on the provider.'],
                    ['Do I get root access?', 'Yes, dedicated servers generally provide root access on Linux or administrative access on Windows. This allows you to install software, configure services, manage users, and customize the server environment.'],
                    ['Is managed dedicated server hosting available?', 'Managed dedicated hosting can be available for customers who want assistance with server administration, updates, monitoring, security configuration, and troubleshooting. The exact management services depend on the selected cloudcarehost plan.'],
                    ['Can I upgrade my dedicated server?', 'Yes, upgrades may be possible depending on the server platform and available hardware. Some upgrades can be performed by adding resources, while larger hardware changes may require migration to another server configuration.'],
                    ['Can I host multiple websites on a dedicated server?', 'Yes. You can host multiple websites on a dedicated server, provided the server has sufficient CPU, RAM, storage, bandwidth, and software resources for all the websites and their workloads.'],
                    ['How long does dedicated server setup take?', 'Dedicated server setup time depends on the selected configuration, hardware availability, operating system, software requirements, and provisioning process. The exact deployment time is confirmed when you order your server.']
                ] as $index => $faq)
                <div class="border-b border-slate-200 overflow-hidden group">
                    <button class="faq-toggle w-full py-5 flex items-center justify-between text-left font-bold text-slate-700 hover:text-cyan-500 transition-colors">
                        <span class="pr-8 text-lg">{{ $faq[0] }}</span>
                        <i class="fas fa-plus text-cyan-500 transition-transform duration-300"></i>
                    </button>
                    <div class="faq-content hidden pb-6 text-slate-500 font-medium leading-relaxed">
                        {{ $faq[1] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="d-section pb-24 relative overflow-hidden bg-white">
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-full h-[500px] bg-gradient-to-t from-cyan-500/20 to-transparent blur-[100px] pointer-events-none"></div>
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="bg-[url('https://www.transparenttextures.com/patterns/black-scales.png')] bg-cover relative rounded-[3rem] p-12 lg:p-20 text-center border-y border border-cyan-500/30 overflow-hidden shadow-[0_0_60px_rgba(0,240,255,0.1)] bg-white">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-100/40 via-white to-cyan-100/40 opacity-80 mix-blend-overlay"></div>
                <div class="relative z-10">
                    <h2 class="text-4xl lg:text-6xl font-extrabold mb-8 text-slate-900 drop-shadow-md tracking-tight">Ready to Experience True <span class="d-text-gradient">Bare-Metal Power?</span></h2>
                    <p class="text-xl text-slate-600 mb-12 max-w-3xl mx-auto font-medium">Join the businesses that trust cloudcarehost for their mission-critical applications and high-traffic websites.</p>
                    <div class="flex flex-col sm:flex-row justify-center gap-6 items-center">
                        <a href="#plans" class="d-neon-btn text-lg !px-10">View Dedicated Plans</a>
                        <a href="{{ route('contact') }}" class="px-8 py-3 rounded-full text-lg font-bold text-slate-900 border-2 border-slate-400 hover:border-white hover:bg-white hover:text-slate-900 transition-all shadow-[0_0_15px_rgba(255,255,255,0.1)] hover:shadow-white/30">Talk to Sales</a>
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
                        btn.classList.add('active', 'bg-primary-hover', 'text-white');
                        btn.classList.remove('bg-transparent', 'text-gray-600', 'text-slate-600', 'hover:bg-slate-100', 'border-transparent', 'bg-[#0EA5E9]', 'bg-sky-500', 'bg-cyan-500', 'text-slate-900');
                    } else {
                        btn.classList.remove('active', 'bg-primary-hover', 'text-white', 'bg-[#0EA5E9]', 'bg-sky-500', 'bg-cyan-500', 'text-slate-900');
                        btn.classList.add('bg-transparent', 'text-gray-600');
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

                    const activeButton = Array.from(billingButtons)
                        .find(button => button.dataset.period === period);
                    const months = Number(activeButton?.dataset.months) || 1;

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
            
            const defaultBillingButton = document.querySelector('[data-default-billing-cycle="true"]')
                || billingButtons[0];
            if (defaultBillingButton) updatePrices(defaultBillingButton.dataset.period);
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
    "name": "cloudcarehost"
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
