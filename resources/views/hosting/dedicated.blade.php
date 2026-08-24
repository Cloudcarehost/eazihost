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

<div class="clay-page">

    {{-- 1. HERO SECTION --}}
    <section class="clay-hero-bg overflow-hidden pb-16 pt-24 lg:pt-32 lg:pb-24 rounded-b-[3rem] shadow-[0_20px_40px_rgba(0,0,0,0.05)]">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="text-center lg:text-left lg:col-span-6 xl:col-span-7">
                    <span class="inline-block py-1.5 px-4 rounded-full bg-white/40 shadow-sm text-sm font-bold text-sky-700 mb-6 backdrop-blur-md border border-slate-200">Bare-Metal Infrastructure</span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-extrabold mb-6 tracking-tight text-slate-900 drop-shadow-sm">Dedicated Server Hosting</h1>
                    <p class="text-lg md:text-xl xl:text-2xl text-slate-700 mb-10 leading-relaxed font-medium">
                        Run demanding websites, databases, and enterprise applications on fully dedicated hardware with root access and uncompromised performance.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center lg:items-start justify-center lg:justify-start gap-4">
                        <a href="#plans" class="c-btn text-lg">View Dedicated Plans</a>
                        <a href="{{ route('contact') }}" class="c-btn c-btn-secondary text-lg">Configure Custom Server</a>
                    </div>
                    @if($startingPrice !== null)
                    <p class="mt-8 text-sm font-semibold text-slate-600">
                        Starting from <span class="text-slate-900 font-bold text-base">{{ $currencyPrefix }}{{ number_format($startingPrice, 2) }}/mo</span>
                    </p>
                    @endif
                </div>
                <div class="lg:col-span-6 xl:col-span-5 relative z-10 w-full max-w-lg mx-auto lg:max-w-none">
                    <img src="{{ asset('images/vectors/dedicated-hosting.svg') }}?v={{ time() }}" alt="Dedicated Server Infrastructure Vector" class="w-full drop-shadow-2xl animate-float">
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TRUST STRIP --}}
    <section class="py-8 relative z-10 -mt-8">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="c-card !py-6 !rounded-3xl flex flex-wrap lg:flex-nowrap items-center justify-center gap-8 lg:gap-14 text-center font-bold text-slate-700 text-sm md:text-base uppercase tracking-wider">
                <div class="flex items-center gap-3"><div class="w-2 h-2 rounded-full bg-sky-500 shadow-[0_0_10px_#0ea5e9]"></div> Dedicated Resources</div>
                <div class="hidden lg:block w-px h-8 bg-slate-300"></div>
                <div class="flex items-center gap-3"><div class="w-2 h-2 rounded-full bg-indigo-500 shadow-[0_0_10px_#6366f1]"></div> Enterprise Hardware</div>
                <div class="hidden lg:block w-px h-8 bg-slate-300"></div>
                <div class="flex items-center gap-3"><div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_#10b981]"></div> Secure Data Centers</div>
                <div class="hidden lg:block w-px h-8 bg-slate-300"></div>
                <div class="flex items-center gap-3"><div class="w-2 h-2 rounded-full bg-amber-500 shadow-[0_0_10px_#f59e0b]"></div> 24/7 Support</div>
            </div>
        </div>
    </section>

    {{-- 3. WHAT IS DEDICATED --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="c-inset flex flex-col md:flex-row items-center gap-10 p-8 md:p-12">
                <div class="md:w-1/3">
                    <h2 class="text-3xl lg:text-4xl c-title leading-tight">What Is Dedicated Server Hosting?</h2>
                </div>
                <div class="md:w-2/3">
                    <p class="text-lg md:text-xl text-slate-700 leading-relaxed font-medium">
                        A dedicated server is an enterprise-grade physical machine reserved entirely for your business. Unlike shared or cloud environments, <strong class="text-slate-900">100% of the CPU, RAM, and storage</strong> is allocated to you alone. This guarantees consistent performance, deep customization via root access, and the highest level of data isolation.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. WHY DO YOU NEED IT --}}
    <section class="c-section pt-0">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-6">When Is It Time to Choose a Dedicated Server?</h2>
                <p class="text-lg text-slate-600 font-medium">If your project is outgrowing shared limits, it's time for dedicated bare-metal.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 auto-rows-fr">
                
                <!-- 1: High Traffic -->
                <div class="md:col-span-2 md:row-span-2 c-card relative overflow-hidden flex flex-col justify-end min-h-[300px]">
                    <div class="absolute -right-8 -top-8 w-40 h-40 bg-sky-100 rounded-full blur-3xl opacity-60"></div>
                    <div class="mb-auto mt-4">
                        <img src="{{ asset('images/vectors/cloud-hosting.svg') }}?v={{ time() }}" alt="High Traffic Vector" class="h-40 object-contain drop-shadow-xl animate-float relative z-20">
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 relative z-10">Your Website Receives High Traffic</h3>
                    <p class="text-slate-600 font-medium leading-relaxed relative z-10">Don’t let resource limits crash your site during traffic spikes. Predictable performance handles exponential scaling cleanly.</p>
                </div>

                <!-- 2: Consistent Performance -->
                <div class="md:col-span-2 md:row-span-1 c-card relative overflow-hidden flex flex-col justify-center !bg-emerald-500 text-white !shadow-[6px_6px_10px_#d3d7dc,-6px_-6px_10px_#ffffff,inset_1px_1px_3px_rgba(255,255,255,0.4)] border-none">
                    <h3 class="text-xl font-bold mb-3 flex items-center gap-3"><i class="fas fa-tachometer-alt text-emerald-100"></i> Consistent Performance</h3>
                    <p class="font-medium leading-relaxed text-emerald-50">Zero noisy neighbors. Get dedicated I/O and compute power 24/7 without worrying about other users hogging the CPU.</p>
                </div>

                <!-- 3: More Control -->
                <div class="md:col-span-1 md:row-span-1 c-card flex flex-col justify-center text-center items-center group hover:!bg-indigo-50 hover:-translate-y-1 transition-all">
                    <i class="fas fa-cogs text-indigo-500 text-3xl mb-4 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">More Control</h3>
                    <p class="text-sm text-slate-600 font-medium">Full root access for custom modules & OS kernels.</p>
                </div>

                <!-- 4: Strong Security -->
                <div class="md:col-span-1 md:row-span-1 c-card flex flex-col justify-center text-center items-center group hover:!bg-rose-50 hover:-translate-y-1 transition-all">
                    <i class="fas fa-shield-alt text-rose-500 text-3xl mb-4 group-hover:scale-110 transition-transform"></i>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Strong Security</h3>
                    <p class="text-sm text-slate-600 font-medium">Physical isolation guarantees zero cross-tenant risks.</p>
                </div>

                <!-- 5: Resource-intensive -->
                <div class="md:col-span-2 lg:col-span-4 md:row-span-1 c-card !bg-slate-900 text-white flex flex-col md:flex-row items-center justify-between gap-6 !shadow-none border border-slate-700">
                    <div class="flex flex-col md:flex-row items-center md:items-start text-center md:text-left gap-6">
                        <div class="w-16 h-16 shrink-0 rounded-full bg-white/10 flex items-center justify-center">
                            <i class="fas fa-server text-2xl text-amber-500"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">You Run Resource-Intensive Apps</h3>
                            <p class="font-medium text-slate-400">Big data crunching, heavy relational databases, and local virtualization suites strictly require raw, unshared hardware power.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 5. PLANS & PRICING --}}
    <section id="plans" class="c-section relative">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12">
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
                <table class="c-table min-w-[900px]">
                    <thead>
                        <tr>
                            <th>Plan Category</th>
                            <th>Configuration / Specs</th>
                            <th>Best For</th>
                            <th>Pricing</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $plan)
                            @php
                                $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                                $features = is_array($features) ? $features : [];
                            @endphp
                            <tr class="plan-row group" data-plan="{{ $plan->slug2 ?? '' }}">
                                <td>
                                    <div class="font-extrabold text-slate-900 text-lg mb-1">{{ $plan->name }}</div>
                                    <div class="text-xs font-bold text-sky-600 uppercase tracking-wider">Dedicated Hardware</div>
                                </td>
                                <td>
                                    <ul class="text-sm font-medium text-slate-700 space-y-2">
                                        @foreach(array_slice($features, 0, 4) as $feature)
                                        <li class="flex items-start gap-2"><i class="fas fa-check-circle text-emerald-500 mt-0.5"></i> {{ $feature }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <span class="inline-block px-3 py-1 bg-white rounded-lg text-sm font-semibold text-slate-600 shadow-sm border border-slate-200">
                                        {{ $loop->first ? 'Entry Workloads' : ($loop->last ? 'Enterprise Apps' : 'Business DBs') }}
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
                                            data-curr="{{ $plan->usd_prefix ?? '$' }}">
                                            {{ $plan->usd_prefix ?? '$' }}{{ $plan->usd_monthly ?? 0 }}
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
                                <td colspan="5" class="text-center font-bold text-slate-500">Loading plans...</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Custom Config CTA -->
            <div class="c-card-dark mt-12 flex flex-col md:flex-row items-center justify-between gap-8">
                <div>
                    <h3 class="text-2xl font-extrabold mb-3 text-white">Need a Custom Configuration?</h3>
                    <p class="text-slate-300 text-lg font-medium max-w-2xl">Tell us your exact requirements for CPU cores, RAM, RAID arrays, and bandwidth. We'll build a dedicated server matched perfectly to your workload.</p>
                </div>
                <a href="{{ route('contact') }}" class="c-btn !bg-white !text-slate-900 shrink-0 text-lg !shadow-none hover:bg-slate-100">Configure a Custom Server</a>
            </div>
        </div>
    </section>

    {{-- 6. CORE BENEFITS --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-16 text-center max-w-4xl mx-auto">Why Choose CloudCareHost Dedicated Server Hosting?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach([
                    ['100% Dedicated Hardware', 'Processor, RAM, and storage allocated to your server alone.', 'fa-server', 'text-sky-500'],
                    ['Powerful CPU Performance', 'Modern Intel and AMD processors for concurrent requests.', 'fa-microchip', 'text-indigo-500'],
                    ['High-Speed Storage', 'NVMe SSD options reduce read and write latency heavily.', 'fa-hdd', 'text-emerald-500'],
                    ['Full Root Access', 'Install packages and configure services with complete control.', 'fa-terminal', 'text-slate-700'],
                    ['Scalable Configurations', 'Move to higher profiles as your application requirements grow.', 'fa-expand-arrows-alt', 'text-sky-600'],
                    ['High-Speed Network', 'Generous bandwidth and reliable uplinks without bottlenecks.', 'fa-network-wired', 'text-indigo-600'],
                    ['Strong Server Isolation', 'A clear hardware boundary for compliance-driven projects.', 'fa-cube', 'text-emerald-600'],
                    ['24/7 Technical Support', 'Get help with provisioning and managed tasks anytime.', 'fa-headset', 'text-rose-500'],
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

    {{-- 7. HARDWARE & INFRASTRUCTURE --}}
    <section class="c-section bg-slate-900 text-white rounded-[3rem] mx-4 lg:mx-8 mb-16 shadow-2xl relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-sky-500 rounded-full blur-[120px] opacity-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-500 rounded-full blur-[120px] opacity-20 pointer-events-none"></div>
        
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl lg:text-5xl font-extrabold mb-6">Enterprise-Grade Hardware Built for Demanding Workloads</h2>
                <p class="text-lg text-slate-400 font-medium">We deploy server-class components selected for stability, throughput, and long-running production use.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                @foreach([
                    ['Powerful Intel & AMD Processors', 'Current-generation Intel Xeon and AMD EPYC families for virtualization hosts and high-concurrency sites.', 'fa-microchip', 'sky'],
                    ['ECC Memory', 'Error-correcting memory detects and corrects single-bit faults for reliable databases and caches.', 'fa-memory', 'indigo'],
                    ['NVMe SSD Storage', 'Lower latency for page loads, checkout flows, and query-heavy workloads compared to standard SATA.', 'fa-bolt', 'emerald'],
                    ['RAID Storage Options', 'Redundancy or performance depending on whether you need mirrored protection or striped throughput.', 'fa-layer-group', 'amber'],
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

            <!-- DC Infra -->
            <div class="bg-black/40 border border-white/10 rounded-2xl p-8 text-center max-w-4xl mx-auto">
                <h3 class="text-2xl font-bold mb-6">Data Center Infrastructure</h3>
                <div class="flex flex-wrap justify-center gap-4">
                    @foreach(['Power redundancy', 'Network redundancy', 'Cooling systems', 'Physical security', '24/7 Monitoring'] as $dcItem)
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 rounded-lg text-sm font-semibold text-slate-200">
                        <i class="fas fa-check text-sky-400"></i> {{ $dcItem }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 8. CUSTOM CONFIG LIST --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="c-card flex flex-col lg:flex-row items-center gap-12 max-w-5xl mx-auto">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Build a Dedicated Server Around Your Requirements</h2>
                    <p class="text-lg text-slate-600 font-medium mb-10">Fine-tune every aspect of your hardware to match your exact software needs.</p>
                    
                    <div class="flex flex-wrap justify-center lg:justify-start gap-3 mb-10">
                        @foreach(['CPU / Processor','Number of CPU Cores','RAM Capacity','Storage Type','Storage Capacity','RAID Configuration','Operating System','Control Panel','Bandwidth','IP Addresses','Security Options','Management Level'] as $conf)
                        <span class="px-4 py-2 bg-white rounded-xl shadow-sm border border-slate-200 font-bold text-slate-700 text-sm">{{ $conf }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('contact') }}" class="c-btn text-lg">Build Your Custom Dedicated Server</a>
                </div>
                <div class="lg:w-1/2">
                    <img src="{{ asset('images/vectors/support-agent.svg') }}?v={{ time() }}" alt="Custom Server Vector" class="w-full drop-shadow-xl hover:scale-105 transition-transform duration-500">
                </div>
            </div>
        </div>
    </section>

    {{-- 9. WORKLOADS --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-5xl font-extrabold text-slate-900 mb-16 text-center">Dedicated Servers for High-Demand Workloads</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['High-Traffic Websites', 'Reserved capacity during busy hours.', 'fa-users'],
                    ['E-Commerce Stores', 'Secure catalog and checkout systems.', 'fa-shopping-cart'],
                    ['Databases', 'Dedicated memory and storage I/O.', 'fa-database'],
                    ['SaaS Applications', 'Predictable compute & clear security.', 'fa-cloud'],
                    ['Virtualization', 'Full hardware beneath virtual machines.', 'fa-network-wired'],
                    ['Media & Streaming', 'Serve large files without CPU sharing.', 'fa-video'],
                    ['Enterprise Apps', 'Stable uptime for internal tools and ERP.', 'fa-building'],
                    ['Dev & Test Environments', 'Mirror production hardware perfectly.', 'fa-code-branch'],
                ] as $wl)
                <div class="c-inset flex flex-col items-center text-center p-6 group cursor-pointer hover:bg-slate-200 transition-colors">
                    <div class="w-14 h-14 rounded-full bg-white shadow-sm flex items-center justify-center text-sky-600 text-2xl mb-4 group-hover:scale-110 transition-transform">
                        <i class="fas {{ $wl[2] }}"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2">{{ $wl[0] }}</h3>
                    <p class="text-xs font-semibold text-slate-500">{{ $wl[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10 & 11 TABLES (MANAGED/UNMANAGED & VS VPS) --}}
    <section class="c-section bg-white">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <!-- Managed vs Unmanaged -->
            <div class="mb-24">
                <div class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">Managed or Unmanaged Dedicated Server: Which One Is Right for You?</h2>
                </div>
                <div class="overflow-x-auto c-card !p-0">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-slate-100 border-b border-slate-200">
                                <th class="p-5 font-extrabold text-slate-800 rounded-tl-2xl">Feature</th>
                                <th class="p-5 font-extrabold text-sky-700">Managed</th>
                                <th class="p-5 font-extrabold text-indigo-700 rounded-tr-2xl">Unmanaged</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium text-slate-700 divide-y divide-slate-200">
                            <tr><td class="p-5 font-bold text-slate-900">Hardware Management</td><td class="p-5 bg-sky-50">Handled by CloudCareHost</td><td class="p-5 bg-indigo-50">Hardware provided, you manage OS</td></tr>
                            <tr><td class="p-5 font-bold text-slate-900">OS Management</td><td class="p-5 bg-sky-50">Setup & common tasks included</td><td class="p-5 bg-indigo-50">Full administrator responsibility</td></tr>
                            <tr><td class="p-5 font-bold text-slate-900">Server Updates</td><td class="p-5 bg-sky-50">Managed updates by agreement</td><td class="p-5 bg-indigo-50">You schedule patches & reboots</td></tr>
                            <tr><td class="p-5 font-bold text-slate-900">Security Management</td><td class="p-5 bg-sky-50">Support for firewalls & hardening</td><td class="p-5 bg-indigo-50">You own all security configurations</td></tr>
                            <tr><td class="p-5 font-bold text-slate-900">Best For</td><td class="p-5 bg-sky-50 font-bold">Teams focusing on the app, not ops</td><td class="p-5 bg-indigo-50 font-bold">Sysadmins needing unrestricted control</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- VS VPS -->
            <div>
                <div class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">Dedicated Server vs VPS vs Cloud Hosting</h2>
                    <p class="text-lg text-slate-600 max-w-3xl mx-auto font-medium">Choose a dedicated server when you need exclusive hardware. VPS is for isolated software limits. Cloud is for elastic scaling.</p>
                </div>
                <div class="overflow-x-auto c-card !p-0">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-slate-100 border-b border-slate-200">
                                <th class="p-5 font-extrabold text-slate-800 rounded-tl-2xl">Feature</th>
                                <th class="p-5 font-extrabold text-sky-700">Dedicated Server</th>
                                <th class="p-5 font-extrabold text-slate-700">VPS Hosting</th>
                                <th class="p-5 font-extrabold text-indigo-700 rounded-tr-2xl">Cloud Hosting</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium text-slate-700 divide-y divide-slate-200">
                            <tr><td class="p-5 font-bold text-slate-900">Infrastructure</td><td class="p-5 bg-sky-50">Single physical machine</td><td class="p-5">Virtual machine on shared hardware</td><td class="p-5 bg-indigo-50">Pooled compute across nodes</td></tr>
                            <tr><td class="p-5 font-bold text-slate-900">Resource Type</td><td class="p-5 bg-sky-50">Fully reserved hardware</td><td class="p-5">Allocated virtual CPU, RAM, disk</td><td class="p-5 bg-indigo-50">Elastic virtual resources</td></tr>
                            <tr><td class="p-5 font-bold text-slate-900">Performance</td><td class="p-5 bg-sky-50">Consistent, no noisy neighbors</td><td class="p-5">Strong, but shares physical host</td><td class="p-5 bg-indigo-50">Flexible; can vary with scale</td></tr>
                            <tr><td class="p-5 font-bold text-slate-900">Scalability</td><td class="p-5 bg-sky-50">Upgrade hardware or migrate</td><td class="p-5">Resize the VPS</td><td class="p-5 bg-indigo-50">Scale instances quickly</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- 12. SECURITY & SECURE ENVIRONMENT --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="c-card border-t-[6px] border-rose-500">
                <i class="fas fa-shield-alt text-4xl text-rose-500 mb-6"></i>
                <h2 class="text-2xl font-extrabold text-slate-900 mb-6">Dedicated Server Security</h2>
                <ul class="space-y-4 font-medium text-slate-700">
                    <li class="flex gap-4"><i class="fas fa-lock text-rose-400 mt-1"></i> <p><strong>Server Isolation:</strong> Hardware not shared with other customers.</p></li>
                    <li class="flex gap-4"><i class="fas fa-network-wired text-rose-400 mt-1"></i> <p><strong>DDoS Protection:</strong> Volumetric attack filtering at network layer.</p></li>
                    <li class="flex gap-4"><i class="fas fa-fire-alt text-rose-400 mt-1"></i> <p><strong>Firewall Protection:</strong> Control inbound/outbound ports strictly.</p></li>
                    <li class="flex gap-4"><i class="fas fa-sync text-rose-400 mt-1"></i> <p><strong>Updates & Backups:</strong> Keep kernels current and schedule off-server copies.</p></li>
                </ul>
            </div>
            
            <div class="c-card border-t-[6px] border-emerald-500">
                <i class="fas fa-tachometer-alt text-4xl text-emerald-500 mb-6"></i>
                <h2 class="text-2xl font-extrabold text-slate-900 mb-6">Reliable Performance</h2>
                <ul class="space-y-4 font-medium text-slate-700">
                    <li class="flex gap-4"><i class="fas fa-microchip text-emerald-400 mt-1"></i> <p><strong>Dedicated CPU & RAM:</strong> Predictable processing under heavy load.</p></li>
                    <li class="flex gap-4"><i class="fas fa-hdd text-emerald-400 mt-1"></i> <p><strong>High-Performance Storage:</strong> NVMe and RAID options for fast indexing.</p></li>
                    <li class="flex gap-4"><i class="fas fa-satellite-dish text-emerald-400 mt-1"></i> <p><strong>Network Reliability:</strong> Redundant connectivity paths for 99.9% uptime.</p></li>
                    <li class="flex gap-4"><i class="fas fa-desktop text-emerald-400 mt-1"></i> <p><strong>Monitored Infra:</strong> Data center systems monitored around the clock.</p></li>
                </ul>
            </div>
        </div>
    </section>

    {{-- 13. ENVIRONMENT (OS) --}}
    <section class="c-section bg-slate-900 text-white">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-4xl font-extrabold mb-12">Choose Your Preferred Server Environment</h2>
            
            <div class="flex flex-col md:flex-row justify-center gap-12">
                <div class="flex-1 max-w-md mx-auto">
                    <div class="w-16 h-16 rounded-2xl bg-sky-500/20 flex items-center justify-center text-sky-400 mx-auto mb-6 text-3xl"><i class="fab fa-linux"></i></div>
                    <h3 class="font-bold text-xl mb-4 text-sky-300">Linux & Windows</h3>
                    <div class="flex flex-wrap justify-center gap-2">
                        @foreach(['Ubuntu','Debian','AlmaLinux','Rocky Linux','Windows Server'] as $os)
                        <span class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-sm font-semibold">{{ $os }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="hidden md:block w-px bg-white/20"></div>
                <div class="flex-1 max-w-md mx-auto">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-400 mx-auto mb-6 text-3xl"><i class="fas fa-cogs"></i></div>
                    <h3 class="font-bold text-xl mb-4 text-indigo-300">Control Panels & Stacks</h3>
                    <div class="flex flex-wrap justify-center gap-2">
                        @foreach(['cPanel','Plesk','DirectAdmin','Custom Stack'] as $panel)
                        <span class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-sm font-semibold">{{ $panel }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 14. DEPLOYMENT & 15. MIGRATION --}}
    <section class="c-section">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="c-card mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-10 text-center">How Dedicated Server Hosting Works</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach([
                        ['1', 'Choose Your Server', 'Select a published plan or request a custom hardware profile.'],
                        ['2', 'Choose Environment', 'Pick Linux/Windows and optional control panels.'],
                        ['3', 'Complete Order', 'Confirm location, management level, and pay.'],
                        ['4', 'Provisioning', 'Hardware allocated, OS installed, network mapped.'],
                        ['5', 'Access Server', 'Receive secure login details & connect via SSH/RDP.'],
                        ['6', 'Launch', 'Deploy and complete DNS cutover confidently.'],
                    ] as $step)
                    <div class="flex gap-4 items-start">
                        <div class="w-10 h-10 shrink-0 rounded-full bg-sky-500 text-white font-black flex items-center justify-center shadow-lg">{{ $step[0] }}</div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 mb-1">{{ $step[1] }}</h3>
                            <p class="text-sm text-slate-600 font-medium">{{ $step[2] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="c-inset flex flex-col md:flex-row items-center justify-between gap-8">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3"><i class="fas fa-exchange-alt text-sky-500 mr-2"></i> Move Your Workload Seamlessly</h2>
                    <p class="text-slate-600 font-medium max-w-2xl">Assess environment, prepare server, transfer data, test, and cutover safely. Need help doing it? Our experts migrate production servers every day without downtime.</p>
                </div>
                <a href="{{ route('contact') }}" class="c-btn shrink-0">Talk to a Migration Expert</a>
            </div>

        </div>
    </section>

    {{-- 22. FAQ SECTION --}}
    <section class="c-section bg-white border-t border-slate-200">
        <div class="container max-w-screen-md mx-auto px-4">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-10 text-center">Frequently Asked Questions</h2>
            <div class="space-y-4">
                @php
                    $faqs = [
                        ['What is the difference between a dedicated server and VPS?', 'A dedicated server is an entire physical machine reserved for you. A VPS is a virtual server that shares the underlying hardware.'],
                        ['Who should use a dedicated server?', 'Teams with high traffic, resource-intensive applications, strict isolation needs, or requiring full hardware control.'],
                        ['Is a dedicated server faster than VPS hosting?', 'Typically more consistent because CPU, RAM, and disk are not shared. Actual speed depends on the processor & storage type chosen.'],
                        ['Do I get root access?', 'Yes. Dedicated servers include full root or administrator access.'],
                        ['How long does dedicated server setup take?', 'Provisioning time depends on hardware availability. Many servers are ready within a few hours.'],
                    ];
                @endphp
                @foreach($faqs as $faq)
                <details class="group bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer">
                    <summary class="flex justify-between items-center font-bold text-slate-800 p-5 outline-none list-none">
                        {{ $faq[0] }}
                        <i class="fas fa-chevron-down text-sky-500 transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="p-5 pt-0 text-slate-600 font-medium leading-relaxed">
                        {{ $faq[1] }}
                    </div>
                </details>
                @endforeach
            </div>
        </div>
    </section>
    
    {{-- CTA --}}
    <section class="c-section bg-sky-500 text-white text-center">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl lg:text-5xl font-extrabold mb-6">Ready to Experience True Bare-Metal Power?</h2>
            <p class="text-xl font-medium text-sky-100 max-w-2xl mx-auto mb-10">Get a custom quote or deploy an entry server today and take full control of your infrastructure.</p>
            <a href="#plans" class="c-btn !bg-white !text-sky-700 text-lg !shadow-[4px_4px_10px_rgba(0,0,0,0.1)] hover:scale-105">View Plans & Pricing</a>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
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
            priceElement.textContent = curr + displayPrice;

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
});
</script>

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "What is the difference between a dedicated server and VPS?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "A dedicated server is an entire physical machine reserved for you. A VPS is a virtual server that shares the underlying hardware."
      }
    }
  ]
}
</script>
@endpush
</x-hosting-layout>
