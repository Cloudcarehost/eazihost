<x-hosting-layout title="Fast, Secure & Affordable Shared Hosting" description="Step into the online world with hosting optimized for performance and user-friendliness.">
@section('title', 'Shared Hosting with cPanel | Affordable & Reliable - CloudCareHost')
@section('meta_description', 'Get easy-to-use shared hosting with cPanel, SSD storage, free SSL, and 24/7 support. Perfect for personal websites, startups, and small businesses.')
@section('meta_keywords', 'shared hosting, cpanel hosting, best shared hosting, affordable shared hosting, fast shared hosting')
@section('meta_author', 'Cloud Care Host')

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
/* Glassmorphism & Organic Shapes Theme for Shared Hosting */
.sh-page { background: #fafcff; color: #0f172a; font-family: 'Poppins', sans-serif; overflow-x: hidden; }

.sh-hero-bg {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    position: relative;
    border-bottom-left-radius: 4rem;
    border-bottom-right-radius: 4rem;
    padding-bottom: 5rem;
}
.sh-hero-bg::after {
    content: '';
    position: absolute; width: 100%; height: 100%; top: 0; left: 0;
    background-image: radial-gradient(#bae6fd 1px, transparent 1px);
    background-size: 32px 32px;
    opacity: 0.4; pointer-events: none;
}

.sh-btn {
    display: inline-flex; align-items: center; justify-content: center;
    background: var(--color-primary, #0ea5e9); color: white;
    font-weight: 700; padding: 1rem 2.5rem; border-radius: 999px;
    box-shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.4);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.sh-btn:hover { background: #0284c7; transform: translateY(-3px); box-shadow: 0 15px 35px -5px rgba(14, 165, 233, 0.5); }

/* Organic Panels */
.organic-panel {
    background: white;
    border-radius: 40px 10px 40px 10px;
    box-shadow: 0 20px 40px -20px rgba(0,0,0,0.08);
    border: 1px solid rgba(241, 245, 249, 1);
    transition: all 0.3s;
}
.organic-panel:hover { border-radius: 10px 40px 10px 40px; box-shadow: 0 25px 50px -20px rgba(14,165,233,0.15); }

/* Glass Card */
.glass-box {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.4);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border-radius: 20px;
}

/* Pricing Elements (reusing unified classes) */
.plan-card {
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.02);
}
.plan-card.scale-105 { border-color: #0ea5e9; box-shadow: 0 20px 40px rgba(14,165,233,0.15); }

.discount-badge.hidden { display: none !important; }

.table-custom { border-collapse: separate; border-spacing: 0 8px; width: 100%; }
.table-custom th { background: #f8fafc; padding: 1.25rem; text-align: left; font-weight: 700; color: #0f172a; }
.table-custom td { background: white; padding: 1.25rem; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; }
.table-custom tr td:first-child { border-left: 1px solid #f1f5f9; border-radius: 12px 0 0 12px; }
.table-custom tr td:last-child { border-right: 1px solid #f1f5f9; border-radius: 0 12px 12px 0; }

.section-spacing { padding: 6rem 0; }
</style>

<div class="sh-page">

    {{-- 1. HERO SECTION --}}
    <section class="sh-hero-bg pt-32">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 text-center lg:text-left">
                    <span class="inline-block py-1.5 px-5 rounded-full bg-white text-sm font-bold text-sky-600 mb-6 shadow-sm border border-sky-100">Starter & Small Business Ready</span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 tracking-tight text-slate-900 leading-tight">Fast, Secure & Affordable <span class="bg-clip-text text-transparent bg-gradient-to-r from-sky-500 to-indigo-600">Shared Hosting</span></h1>
                    <p class="text-lg md:text-xl text-slate-700 mb-10 leading-relaxed font-medium max-w-2xl mx-auto lg:mx-0">
                        Everything you need to launch and grow your website. Powered by lightning-fast SSDs, robust security, and an easy-to-use control panel.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-5">
                        <a href="#plansData" class="sh-btn text-lg border-none hover:text-white visited:text-white text-white">View Hosting Plans</a>
                    </div>
                </div>
                <div class="lg:col-span-5 relative">
                    <img src="{{ asset('images/vectors/shared-hosting.svg') }}?v={{ time() }}" alt="Shared Hosting" class="w-full drop-shadow-2xl animate-float">
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TRUST STRIP --}}
    <section class="py-8 bg-white border-b border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4 flex flex-wrap justify-center items-center gap-8 md:gap-16 opacity-60 hover:opacity-100 transition-opacity duration-300">
            <div class="font-bold text-slate-600 text-lg flex items-center gap-2"><i class="fas fa-server text-sky-500 text-xl"></i> 99.9% Uptime</div>
            <div class="font-bold text-slate-600 text-lg flex items-center gap-2"><i class="fas fa-lock text-emerald-500 text-xl"></i> Secure Infrastructure</div>
            <div class="font-bold text-slate-600 text-lg flex items-center gap-2"><i class="fas fa-headset text-indigo-500 text-xl"></i> 24/7 Support</div>
        </div>
    </section>

    {{-- 3. SHARED HOSTING AT A GLANCE --}}
    <section class="section-spacing bg-sky-50 border-b border-white">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-900 mb-6">Everything You Need at a Glance</h2>
                <p class="text-lg text-slate-600">Bundled with performance and security features out of the box.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['Fast Website Performance', 'fa-bolt', 'sky', 'Optimized servers utilizing SSDs and advanced caching for instant load times.'],
                    ['Reliable Uptime', 'fa-arrow-up', 'emerald', 'Backed by a 99.9% guarantee so your visitors always reach you.'],
                    ['Easy to Manage', 'fa-sliders-h', 'indigo', 'Includes standard cPanel to control databases, files, and domains effortlessly.'],
                    ['Built-In Security', 'fa-shield-alt', 'rose', 'Free SSL, active firewalls, and malware scanning keeping your data safe.'],
                    ['Free Website Migration', 'fa-exchange-alt', 'amber', 'Moving from elsewhere? Our experts transfer your site files and database for free.'],
                    ['24/7 Expert Support', 'fa-user-tie', 'sky', 'Real technicians available day and night via chat and tickets.']
                ] as $glance)
                <div class="organic-panel p-8 text-center group cursor-pointer border border-sky-100">
                    <div class="w-16 h-16 mx-auto bg-{{ $glance[2] }}-50 rounded-2xl flex items-center justify-center text-{{ $glance[2] }}-500 text-2xl mb-6 group-hover:scale-110 transition-transform shadow-sm">
                        <i class="fas {{ $glance[1] }}"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $glance[0] }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $glance[3] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. PLANS & PRICING --}}
    <section class="section-spacing bg-white" id="plansData">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-6">Choose the Plan That Fits Your Website</h2>
                <p class="text-lg text-slate-600">Select exactly the resources you need without overpaying.</p>
            </div>
            
            <div id="plans" class="flex justify-center mb-12">
                <div class="flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full bg-slate-50 shadow-sm border border-slate-200">
                    <button data-period="monthly" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-sky-500 text-white transition-colors">Monthly</button>
                    <button data-period="annually" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-transparent text-slate-600 transition-colors cursor-pointer">
                        Yearly @if(($data[0]->usd_discounted_annually ?? 0) > 0) <span class="text-xs ml-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md relative -top-0.5">Save {{ $data[0]->usd_discounted_annually }}%</span> @endif
                    </button>
                    <button data-period="biennially" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-transparent text-slate-600 transition-colors cursor-pointer">
                        2 Years @if(($data[0]->usd_discounted_biennially ?? 0) > 0) <span class="text-xs ml-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md relative -top-0.5">Save {{ $data[0]->usd_discounted_biennially }}%</span> @endif
                    </button>
                    <button data-period="triennially" class="px-6 py-2.5 rounded-xl font-bold billing-btn bg-transparent text-slate-600 transition-colors cursor-pointer">
                        3 Years @if(($data[0]->usd_discounted_triennially ?? 0) > 0) <span class="text-xs ml-1 bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-md relative -top-0.5">Save {{ $data[0]->usd_discounted_triennially }}%</span> @endif
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($data as $plan)
                <div class="plan-card p-8 flex flex-col transform transition-all duration-300 relative {{ $loop->index == 1 ? 'scale-105 z-10 box-shadow-xl border-sky-400 shadow-[0_20px_40px_rgba(14,165,233,0.15)]' : '' }}" data-plan="{{ $plan->slug2 ?? '' }}">
                    @if($loop->index == 1)
                    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                        <span class="bg-gradient-to-r from-sky-400 to-sky-600 text-white text-[11px] font-black px-5 py-1.5 rounded-full uppercase tracking-wider shadow-lg">Most Popular</span>
                    </div>
                    @endif
                    <h3 class="text-2xl font-black text-slate-900 mb-2 text-center">{{ $plan->name }}</h3>
                    
                    <div class="text-center h-[28px] mb-4">
                        <div class="bg-rose-100 text-rose-700 text-xs font-bold px-3 py-1 rounded-full inline-block discount-badge hidden">
                            Save <span class="discount-percent">{{ $plan->usd_discounted_annually ?? 0 }}</span>%
                        </div>
                    </div>

                    <div class="text-center mb-8 h-[90px]">
                        <div class="text-4xl font-extrabold text-sky-600 mb-1 flex items-center justify-center">
                            <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span>
                            <span class="text-lg text-slate-500 font-medium ml-1 mt-2">/mo</span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
                        <div class="text-xs text-slate-400 line-through mt-1 original-price font-semibold" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
                    </div>

                    <ul class="text-left space-y-4 mb-8 flex-1">
                        @php
                            $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                        @endphp
                        @if(is_array($features))
                            @foreach($features as $feature)
                            <li class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-emerald-500 mt-1"></i>
                                <span class="text-slate-700 font-medium text-[13px]">{{ $feature }}</span>
                            </li>
                            @endforeach
                        @endif
                    </ul>
                    
                    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="block w-full py-3.5 text-center bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white rounded-xl font-bold transition-all border border-sky-100 shadow-sm visited:text-sky-600">
                        Select Plan
                    </a>
                </div>
                @endforeach 
            </div>
        </div>
    </section>

    {{-- 5. WHAT IS & 6. WHO SHOULD USE --}}
    <section class="section-spacing bg-white border-t border-slate-100 overflow-hidden">
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6 text-center">What is Shared Hosting?</h2>
            <p class="text-center font-medium text-slate-600 max-w-2xl mx-auto mb-16">It is a scalable hosting model where multiple websites run independently on a single large server, sharing the underlying costs and hardware.</p>
            
            <div class="glass-box p-8 lg:p-12 mb-16 bg-gradient-to-tr from-sky-50 to-white">
                <h3 class="text-xl font-bold text-center mb-10">How Does It Work?</h3>
                <div class="flex flex-col md:flex-row items-center justify-between gap-6 relative">
                    <div class="hidden md:block absolute top-[40%] left-10 right-10 h-1 bg-sky-200 border-t border-dashed border-sky-400 z-0"></div>
                    
                    @foreach([
                        ['fa-server', '1. Native Server'],
                        ['fa-microchip', '2. Resources Dedicated'],
                        ['fa-globe', '3. Accounts Split'],
                        ['fa-users', '4. Live Websites']
                    ] as $i => $step)
                    <div class="bg-white border text-center p-6 rounded-2xl shadow-sm z-10 w-full md:w-1/4 relative border-sky-100">
                        <div class="w-16 h-16 mx-auto bg-sky-100 rounded-full flex justify-center items-center text-sky-500 text-2xl mb-4"><i class="fas {{ $step[0] }}"></i></div>
                        <h4 class="font-bold text-slate-900">{{ $step[1] }}</h4>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-24">
                <div class="lg:col-span-3 text-center mb-6">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Is Shared Hosting Right for You?</h2>
                    <p class="text-slate-600">Shared hosting perfectly caters to 95% of standard internet websites.</p>
                </div>
                @foreach([
                    ['Personal Websites', 'fa-user', 'Portfolios and resumes.'],
                    ['Blogs', 'fa-pen', 'Writers and personal diaries.'],
                    ['Local Business', 'fa-store', 'Landing pages for shops.'],
                    ['Freelancers', 'fa-code', 'Development staging areas.'],
                    ['Startups', 'fa-rocket', 'MVP and initial launches.'],
                    ['WordPress', 'fab fa-wordpress', 'Standard CMS deployments.']
                ] as $usr)
                <div class="flex items-center gap-4 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-white flex justify-center items-center text-sky-500 shadow-sm shrink-0 text-lg">
                        <i class="fas {{ $usr[1] }}"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">{{ $usr[0] }}</h4>
                        <p class="text-xs text-slate-500 mt-1">{{ $usr[2] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. CORE FEATURES & 8. PERFORMANCE --}}
    <section class="section-spacing bg-white border-t border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-32">
                <div>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Powerful Core Features</h2>
                    <p class="text-lg text-slate-600 mb-8">Access advanced technologies seamlessly without touching confusing command lines.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-4">
                        @foreach(['Fast NVMe Storage', 'Optimized Web Server', 'Latest PHP Versions', 'MySQL Support', '1-Click App Installer', 'Hosting Control Panel', 'Cron Jobs Support', 'FTP/SFTP Access'] as $cf)
                        <div class="flex gap-3 items-center">
                            <i class="fas fa-check-circle text-sky-500"></i>
                            <span class="font-bold text-sm text-slate-700">{{ $cf }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="bg-slate-50 rounded-[40px] p-8 lg:p-12 border border-slate-100">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-8">Built for Speed</h2>
                    <div class="space-y-6">
                        @foreach([
                            ['NVMe Infrastructure', 'Data retrieval is instantaneous.'],
                            ['Optimized Caching', 'Static resources are delivered faster.'],
                            ['Modern Tech Stack', 'Runs the most updated software protocols.']
                        ] as $num => $perf)
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-sky-500 text-white flex justify-center items-center font-bold shrink-0">{{ $num + 1 }}</div>
                            <div>
                                <h4 class="font-bold text-slate-900">{{ $perf[0] }}</h4>
                                <p class="text-sm text-slate-600">{{ $perf[1] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- 9. SECURITY --}}
    <section class="section-spacing bg-slate-900 text-white pb-32">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <h2 class="text-3xl lg:text-4xl font-extrabold mb-6">Built-In Hosting Security</h2>
            <p class="text-slate-400 mb-16 max-w-2xl mx-auto">Enterprise-level threat detection running passively behind the scenes.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
                @foreach([
                    ['Free SSL Certificates', 'fa-lock'],
                    ['Malware Protection', 'fa-bug'],
                    ['DDoS Mitigation', 'fa-shield-virus'],
                    ['Web App Firewall', 'fa-fire-alt'],
                    ['Regular Backups', 'fa-history'],
                    ['Server Monitoring', 'fa-desktop']
                ] as $sec)
                <div class="bg-white/5 border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-colors">
                    <i class="fas {{ $sec[1] }} text-sky-400 text-3xl mb-4"></i>
                    <h4 class="font-bold text-lg mb-2">{{ $sec[0] }}</h4>
                    <p class="text-sm text-slate-400">Automated defense protocols to ensure your data stays safe and secure 24/7.</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10. EASY MNGMT & 11. 4 STEPS --}}
    <section class="section-spacing bg-white -mt-16 rounded-t-[3rem] relative z-20">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
                
                <div>
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Manage Without Technical Complexity</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="border border-slate-200 p-4 rounded-xl text-center"><i class="fas fa-grip-horizontal text-sky-500 mb-2 text-xl block"></i><span class="text-sm font-bold text-slate-700">Dashboard</span></div>
                        <div class="border border-slate-200 p-4 rounded-xl text-center"><i class="fab fa-wordpress text-sky-500 mb-2 text-xl block"></i><span class="text-sm font-bold text-slate-700">1-Click Apps</span></div>
                        <div class="border border-slate-200 p-4 rounded-xl text-center"><i class="fas fa-folder-open text-sky-500 mb-2 text-xl block"></i><span class="text-sm font-bold text-slate-700">File Manager</span></div>
                        <div class="border border-slate-200 p-4 rounded-xl text-center"><i class="fas fa-database text-sky-500 mb-2 text-xl block"></i><span class="text-sm font-bold text-slate-700">Databases</span></div>
                    </div>
                </div>

                <div>
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Launch in 4 Simple Steps</h3>
                    <div class="space-y-4">
                        @foreach(['Choose a Shared Hosting Plan', 'Connect or Register a Domain', 'Build Your Website / Select a CMS', 'Publish and Grow Your Traffic'] as $i => $step)
                        <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl">
                            <div class="w-8 h-8 rounded-full bg-sky-100 text-sky-600 font-bold flex justify-center items-center text-sm shrink-0">{{ $i+1 }}</div>
                            <span class="font-bold text-slate-700 text-sm">{{ $step }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 12. COMPARISON & 13. UPGRADE --}}
    <section class="section-spacing bg-slate-50 border-y border-slate-200">
        <div class="container max-w-screen-xl mx-auto px-4">
            <h2 class="text-3xl font-extrabold text-slate-900 mb-10 text-center">Shared vs Other Hosting Types</h2>
            <div class="overflow-x-auto mb-16 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm">
                <table class="table-custom min-w-[700px]">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Best For</th>
                            <th>Resources</th>
                            <th>Management</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-bold text-sky-600">Shared</td>
                            <td>Blogs, Small biz</td>
                            <td>Shared pool</td>
                            <td>Fully Managed</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-700">WordPress</td>
                            <td>WP sites</td>
                            <td>WP Optimized</td>
                            <td>Fully Managed</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-700">VPS</td>
                            <td>Growing apps</td>
                            <td>Dedicated Virtual</td>
                            <td>Unmanaged</td>
                        </tr>
                        <tr>
                            <td class="font-bold text-slate-700">Dedicated</td>
                            <td>Enterprise</td>
                            <td>100% Bare Metal</td>
                            <td>Custom</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="organic-panel p-8 md:p-12 flex flex-col md:flex-row justify-between items-center !bg-sky-600 border-none">
                <div class="text-white mb-6 md:mb-0">
                    <h3 class="text-2xl font-bold mb-2">Ready to Upgrade?</h3>
                    <p class="text-sky-100 text-sm">When your traffic outpaces shared limits, we seamlessly migrate you up!</p>
                </div>
                <div class="flex items-center gap-2 bg-white px-6 py-3 rounded-full shadow-lg">
                    <span class="font-bold text-slate-700">Shared</span>
                    <i class="fas fa-arrow-right text-sky-500 mx-2"></i>
                    <span class="font-bold text-slate-700">VPS</span>
                    <i class="fas fa-arrow-right text-sky-500 mx-2"></i>
                    <span class="font-bold text-slate-700">Dedicated</span>
                </div>
            </div>
        </div>
    </section>

    {{-- OTHER SECTIONS --}}


    {{-- DATACENTER & SUPPORT BLOCK --}}
    <section class="section-spacing bg-white relative z-10 p-8">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="glass-box border border-sky-100 rounded-[2rem] p-8 md:p-12 mb-16 flex flex-col md:flex-row items-center gap-8 shadow-sm bg-gradient-to-tr from-sky-50 to-white">
                <div class="md:w-2/3">
                    <h2 class="text-3xl font-extrabold mb-4 text-slate-900">Global Data Centers for Better Performance</h2>
                    <p class="text-slate-600 text-sm mb-6 leading-relaxed max-w-2xl">Deploy your websites and applications closer to your audience with strategically located data centres in <span class="text-sky-600 font-bold">New York (USA)</span>, <span class="text-sky-600 font-bold">London (UK)</span>, <span class="text-sky-600 font-bold">Singapore</span>, and <span class="text-sky-600 font-bold">Mumbai (India)</span>. Built to deliver reliable connectivity and low latency.</p>
                    <div class="flex flex-wrap gap-4">
                        <span class="bg-white text-sky-600 px-4 py-1.5 rounded-lg text-xs font-bold border border-sky-100 shadow-sm">Built-In DDoS Protection</span>
                        <span class="bg-white text-sky-600 px-4 py-1.5 rounded-lg text-xs font-bold border border-sky-100 shadow-sm">Low-Latency Network</span>
                        <span class="bg-white text-sky-600 px-4 py-1.5 rounded-lg text-xs font-bold border border-sky-100 shadow-sm">Enterprise Infrastructure</span>
                    </div>
                </div>
                <div class="md:w-1/3 flex justify-center opacity-80">
                    <i class="fas fa-globe-americas text-[10rem] text-sky-200 hover:text-sky-300 transition-colors"></i>
                </div>
            </div>

            <div class="text-center max-w-2xl mx-auto pb-8">
                <h2 class="text-3xl font-extrabold mb-4 text-slate-900">Contact Our Support Team</h2>
                <p class="text-slate-600 text-sm mb-8 font-medium">Have questions before purchasing? Need migration help? We're available 24/7 to answer anything.</p>
                <div class="flex flex-wrap justify-center gap-6 mb-8">
                    <a href="mailto:support@cloudcarehost.com" class="flex items-center gap-2 text-slate-700 bg-white hover:bg-slate-50 px-6 py-3 rounded-full transition-colors border border-slate-200 font-bold shadow-sm"><i class="fas fa-envelope text-sky-500"></i> support@cloudcarehost.com</a>
                    <button onclick="window.Tawk_API ? Tawk_API.toggle() : false" class="flex items-center gap-2 text-white bg-sky-500 hover:bg-sky-600 px-6 py-3 rounded-full transition-colors font-bold shadow-md shadow-sky-500/20 border border-transparent"><i class="fas fa-comments"></i> 24/7 Live Chat</button>
                </div>
            </div>
        </div>
    </section>

    {{-- 22. FAQ SECTION --}}
    <section class="section-spacing bg-white border-t border-slate-100">
        <div class="container max-w-screen-xl mx-auto px-4 max-w-3xl">
            <h2 class="text-3xl font-extrabold text-center text-slate-900 mb-12">Frequently Asked Questions</h2>
            <div class="space-y-4">
                @foreach([
                    ['Is shared hosting good for beginners?', 'Absolutely. It requires zero server admin knowledge. The Control Panel provides an intuitive visual UI for everything.'],
                    ['Can I host a WordPress website on shared hosting?', 'Yes, WordPress runs flawlessly on Shared infrastructure, and our 1-click installer makes setting it up instant.'],
                    ['Is shared hosting secure?', 'Yes. Our server-side KernelCare, WAF, and included SSLs keep tenant applications strictly isolated and secure.'],
                    ['How many websites can I host?', 'It depends on your plan. Starter plans allow 1 website, while higher tier plans allow multiple add-on domains.'],
                    ['Can I upgrade my hosting plan later?', 'Yes, upgrades happen instantly pro-rata without any data loss or required downtime.'],
                    ['Does shared hosting include email hosting?', 'Yes, you can create custom email addresses efficiently directly through cPanel.'],
                    ['Can CloudCareHost migrate my existing website?', 'Yes, our migration team moves your existing cPanel data to our structure completely free of charge.']
                ] as $faq)
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <button class="w-full text-left px-6 py-4 outline-none font-bold text-slate-900 bg-slate-50 hover:bg-sky-50 transition-colors flex justify-between items-center faq-toggle">
                        <span>{{ $faq[0] }}</span>
                        <i class="fas fa-plus text-sky-500 transition-transform"></i>
                    </button>
                    <div class="px-6 py-4 text-slate-600 bg-white hidden faq-content text-sm leading-relaxed border-t border-slate-100">
                        {{ $faq[1] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

</div>

<script>
    (function () {
        const initSharedPage = function () {
        // Billing Toggle Logic
        const billingButtons = document.querySelectorAll('.billing-btn');
        const defaultPeriod = 'monthly';

        function updatePrices(period) {
            billingButtons.forEach(btn => {
                if (btn && btn.dataset.period === period) {
                    btn.classList.remove('bg-transparent', 'text-slate-600');
                    btn.classList.add('bg-sky-500', 'text-white');
                } else if (btn) {
                    btn.classList.remove('bg-sky-500', 'text-white');
                    btn.classList.add('bg-transparent', 'text-slate-600');
                }
            });

            document.querySelectorAll('.plan-card').forEach(card => {
                const priceElement = card.querySelector('.plan-price');
                const totalElement = card.querySelector('.plan-total');
                const originalPriceElement = card.querySelector('.original-price');
                const discountBadge = card.querySelector('.discount-badge');

                if (!priceElement || !totalElement || !originalPriceElement || !discountBadge) return;

                const curr = priceElement.dataset.curr;
                // Prevent NaN error by fallback zero
                const monthlyPrice = parseFloat(priceElement.dataset.monthly) || 0; 
                let periodPrice = parseFloat(priceElement.dataset[period]);
                if (isNaN(periodPrice)) periodPrice = monthlyPrice; // fallback

                let months = 1;
                if (period === 'annually') months = 12;
                if (period === 'biennially') months = 24;
                if (period === 'triennially') months = 36;

                const equivalentMonthlyPrice = (periodPrice / months).toFixed(2);
                priceElement.textContent = `${curr}${equivalentMonthlyPrice}`;

                if (totalElement.dataset[period]) totalElement.textContent = totalElement.dataset[period];
                
                if (originalPriceElement.dataset[period]) {
                    originalPriceElement.textContent = originalPriceElement.dataset[period];
                } else {
                    originalPriceElement.textContent = '';
                }

                if (period === 'monthly') {
                    discountBadge.classList.add('hidden');
                } else {
                    const fullPrice = monthlyPrice * months;
                    const discountPercent = fullPrice > 0 ? Math.round((1 - (periodPrice / fullPrice)) * 100) : 0;
                    
                    const docPercent = card.querySelector('.discount-percent');
                    if (docPercent) docPercent.textContent = discountPercent;

                    if (discountPercent > 0) discountBadge.classList.remove('hidden');
                    else discountBadge.classList.add('hidden');
                }
            });
        }

        billingButtons.forEach(button => {
            button.addEventListener('click', function () { updatePrices(this.dataset.period); });
        });

        if (billingButtons.length > 0) updatePrices(defaultPeriod);

        // FAQ Toggle Logic
        document.querySelectorAll('.faq-toggle').forEach(toggle => {
            toggle.addEventListener('click', function () {
                const content = this.nextElementSibling;
                const icon = this.querySelector('i');
                content.classList.toggle('hidden');
                if (content.classList.contains('hidden')) {
                    icon.classList.remove('fa-minus');
                    icon.classList.add('fa-plus');
                } else {
                    icon.classList.remove('fa-plus');
                    icon.classList.add('fa-minus');
                }
            });
        });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSharedPage);
        } else {
            initSharedPage();
        }
    })();
</script>

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Shared Hosting Plans",
  "itemListElement": [
@foreach($data as $index => $plan)
{
  "@type": "Product",
  "position": {{ $index + 1 }},
  "name": "{{ $plan->name }}",
  "description": "Premium shared web hosting with cPanel.",
  "url": "{{ $plan->product_url }}",
  "brand": { "@type": "Brand", "name": "CloudCareHost" },
  "offers": {
    "@type": "Offer",
    "priceCurrency": "USD",
    "price": "{{ $plan->usd_monthly }}",
    "availability": "https://schema.org/InStock"
  }
}{{ !$loop->last ? ',' : '' }}
@endforeach
  ]
}
</script>
@endpush
</x-hosting-layout>
