<x-hosting-layout title="VPS Hosting - High Performance Virtual Private Servers" description="Boost performance with our High Availability VPS hosting. NVMe SSDs, root access, DDoS protection, and 24/7 expert support.">
<!-- cch-page-presentation:v2 --> @section('title', 'Managed VPS Hosting | Cheap, Reliable & Fast') @section('meta_description', 'Upgrade to cheap, reliable managed VPS hosting with dedicated resources, NVMe storage, strong security & expert support for growing websites.') @section('meta_keywords', 'vps hosting, managed vps, linux vps, windows vps, nvme vps, scalable vps, CloudCareHost vps') <style> html { scroll-behavior: smooth; } body { color: #111827; } .gradient-text { background: linear-gradient(135deg, var(--color-primary), var(--color-primary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; } /* Unique Section Styles */ .section-accent { background: linear-gradient(to right, rgba(14, 165, 233, 0.05), transparent); border-left: 4px solid var(--color-primary); } .timeline-step { position: relative; padding-left: 2rem; border-left: 2px dashed rgba(14, 165, 233, 0.3); } .timeline-step::before { content: ''; position: absolute; left: -0.4rem; top: 0; width: 0.8rem; height: 0.8rem; background: var(--color-primary); border-radius: 50%; box-shadow: 0 0 10px var(--color-primary); } .hover-lift { transition: transform 0.3s ease; } .hover-lift:hover { transform: translateY(-5px); } .pricing-card { background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(14, 165, 233, 0.15); transition: all 0.3s ease; } .pricing-card:hover { border-color: rgba(14, 165, 233, 0.4); box-shadow: 0 10px 30px rgba(14, 165, 233, 0.15); transform: translateY(-5px); } .icon-box-minimal { border-top: 2px solid rgba(14, 165, 233, 0.5); background: linear-gradient(180deg, rgba(255, 255, 255, 0.8) 0%, transparent 100%); padding: 1.5rem; border-radius: 0 0 0.5rem 0.5rem; transition: border-color 0.3s ease; } .icon-box-minimal:hover { border-color: var(--color-primary); } .feature-list li { position: relative; padding-left: 1.5rem; margin-bottom: 0.75rem; } .feature-list li::before { content: '✓'; position: absolute; left: 0; color: var(--color-primary); font-weight: bold; } /* Abstract blobs */ .blob-1 { position: absolute; top: 10%; right: 5%; width: 300px; height: 300px; background: rgba(14, 165, 233,0.1); filter: blur(80px); border-radius: 50%; z-index: -1; } .blob-2 { position: absolute; bottom: 10%; left: -5%; width: 400px; height: 400px; background: rgba(14, 165, 233,0.05); filter: blur(100px); border-radius: 50%; z-index: -1; } .faded-img { mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 50%, rgba(0,0,0,0) 100%); -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 50%, rgba(0,0,0,0) 100%); }
.vps-hero-media {
    width: 100%;
    max-width: 22rem;
    margin-inline: auto;
    position: relative;
}
.vps-hero-img {
    display: block;
    width: 100%;
    height: auto;
    max-width: 100%;
    object-fit: contain;
    object-position: center;
    -webkit-user-drag: none;
    user-select: none;
}
@media (min-width: 640px) {
    .vps-hero-media { max-width: 32rem; }
}
@media (min-width: 768px) {
    .vps-hero-media { max-width: 38rem; }
}
@media (min-width: 1024px) {
    .vps-hero-media { max-width: 100%; margin-inline: 0; }
}
@media (min-width: 1280px) {
    .vps-hero-media { max-width: 42rem; margin-left: auto; }
}</style> @php $startingPrice = null; $maxDiscount = 0; $currencyPrefix = '$'; foreach($data as $plan) { $price = null; $discount = 0; if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { $price = $plan->usd_triennially / 36; $discount = $plan->usd_discounted_triennially ?? 0; } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { $price = $plan->usd_biennially / 24; $discount = $plan->usd_discounted_biennially ?? 0; } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { $price = $plan->usd_annually / 12; $discount = $plan->usd_discounted_annually ?? 0; } elseif (isset($plan->usd_semiannually) && $plan->usd_semiannually > 0) { $price = $plan->usd_semiannually / 6; $discount = $plan->usd_discounted_semiannually ?? 0; } elseif (isset($plan->usd_quarterly) && $plan->usd_quarterly > 0) { $price = $plan->usd_quarterly / 3; $discount = $plan->usd_discounted_quaterly ?? 0; } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { $price = $plan->usd_monthly; $discount = 0; } if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { $startingPrice = $price; $maxDiscount = $discount; $currencyPrefix = $plan->usd_prefix; } } @endphp <div class="blob-1"></div> <div class="blob-2"></div> <!-- 1. Hero Section (2-Column) --> <section class="bg-hero-gradient section-hero pt-6 lg:pt-16 pb-10 lg:pb-16 relative overflow-hidden"> <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-12 lg:mt-0"> <div class="hosting-hero-copy text-left"> <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span> High-Performance Managed VPS</span> <h1 class="text-4xl lg:text-5xl font-bold font-poppins mb-6 text-gray-900 leading-tight"> Managed VPS Hosting for High Performance </h1> <p class="text-xl text-gray-600 mb-8 leading-relaxed"> Launch secure, scalable VPS servers with dedicated resources, complete control, and reliability. </p> <ul class="feature-list text-gray-700 mb-8 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2"> <li>99.9% Guaranteed Uptime</li> <li>High-Speed NVMe Storage</li> <li>Full Root Server Access</li> <li>24/7 Expert Technical Support</li> </ul> @if($startingPrice !== null) <div class="mb-8"> <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span> <div class="text-4xl font-extrabold text-gray-900 font-poppins"> <div class="hosting-hero-price flex items-center justify-start flex-wrap gap-3">
            <div class="hero-price-container">
                <span class="hero-currency">{!! $currencyPrefix !!}</span><span class="hero-price">{{ number_format($startingPrice, 2) }}</span><span class="text-lg text-gray-500 font-normal">/mo</span>
            </div>
            <div class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center text-sm font-bold text-red-600 bg-red-50 px-2 py-1 rounded">
                Save <span class="hero-discount-percent ml-1">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%
            </div>
        </div> </div> </div> @endif <div class="hosting-hero-actions flex justify-center"><a href="#plansData" class="inline-block bg-primary-hover hover:bg-primary text-white font-semibold py-4 px-10 rounded-xl transition-all shadow-[0_0_20px_rgba(14, 165, 233,0.3)] hover:shadow-[0_0_30px_rgba(14, 165, 233,0.6)]"> View VPS Plans </a></div> </div> <!-- Hero Image --> <div class="relative flex w-full justify-center lg:justify-end items-center mt-8 lg:mt-0 min-w-0"> <div class="absolute inset-0 bg-primary/10 blur-[80px] rounded-full pointer-events-none"></div> <div class="vps-hero-media relative z-10"> <img src="{{ asset('images/cloudcarehost-vps-hero.webp') }}" alt="CloudCareHost managed VPS hosting - high performance virtual private servers" width="4800" height="3200" class="vps-hero-img drop-shadow-[0_0_30px_rgba(14,165,233,0.15)] hover-lift" loading="eager" decoding="async" fetchpriority="high"> </div> </div> </div> </section> <!-- 2. Trust Section -->
    <section class="hosting-trust-strip relative z-10">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="hosting-trust-box">
                <div class="hosting-trust-grid">
                    <div class="hosting-trust-item"><i class="fas fa-shield-alt"></i><span>99.9% Uptime Guarantee</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-undo"></i><span>7-Day Money-Back Guarantee</span></div>
                    <div class="hosting-trust-item"><i class="fas fa-bolt"></i><span>Instant VPS Deployment</span></div>
                </div>
            </div>
        </div>
    </section>
    <!-- 3. Plans Section --> <section id="plansData" class="py-4 relative z-10 bg-white"> <div class="container max-w-screen-xl mx-auto px-4"> <div class="text-center mb-12"> <h2 class="text-3xl md:text-4xl font-bold font-poppins mb-4 text-gray-900">Choose the Right VPS Plan for Your Workload</h2> <p class="text-gray-600 max-w-3xl mx-auto text-lg">Choose a VPS plan that matches your workload today and scales effortlessly as your business grows. Every plan delivers dedicated resources, complete server control, and reliable performance.</p> </div> <div class="flex justify-center mb-12"> <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full"> @include('components.billing-cycle-buttons') </div> </div> <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"> @foreach($data as $plan)
<div class="plan-card flex flex-col relative h-full bg-white rounded-2xl p-6 shadow-md hover:shadow-xl border border-gray-100" data-plan="{{ $plan->slug2 ?? '' }}" style="background-color: #ffffff !important;">
    @if(!empty($plan->is_featured) && !empty($plan->badge_text))
    <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg shadow-sky-500/30">{{ $plan->badge_text }}</span></div>
    @endif
    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
    <div class="plan-price-row">
        <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span class="plan-price-suffix">/mo</span>
    </div>
    <div class="discount-badge hidden">Save <span class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%</div>
    <p class="plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
    <div class="original-price" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
    <ul class="text-left space-y-4 mb-8 flex-1">
        @php
            $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
        @endphp
        @if(is_array($features))
            @foreach($features as $feature)
            <li><i class="fas fa-check text-green-500 mr-2"></i> {{ $feature }}</li>
            @endforeach
        @endif
    </ul>

    @php
        $vpsUseCases = [
            'cloudcare micro' => 'Personal websites, development environments',
            'cloudcare turbo' => 'Business websites, blogs, small applications',
            'cloudcare vulcan' => 'Growing businesses, WooCommerce stores, SaaS',
            'cloudcare warp' => 'High-traffic websites, enterprise applications, demanding workloads',
        ];
        $vpsUseCase = $vpsUseCases[strtolower(trim($plan->name))] ?? null;
    @endphp
    @if($vpsUseCase)
        <p class="text-sm text-gray-600 leading-relaxed mb-6"><strong class="text-gray-900">Ideal for:</strong> {{ $vpsUseCase }}</p>
    @endif

    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="w-full clay-btn py-4 text-white">
        Select Plan
    </a>
</div>
@endforeach </div> </div> </section> <!-- 4. What is VPS (Side-by-Side) --> <section class="bg-white py-8 lg:py-12 relative z-10 overflow-hidden"> <!-- Background Ambient Glow --> <div class="absolute top-1/2 left-1/4 transform -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-primary-hover/10 rounded-full blur-[120px] pointer-events-none"></div> <div class="container max-w-screen-xl mx-auto px-4 relative z-10"> <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mt-12 lg:mt-0"> <!-- Left Image/Visual --> <div class="order-2 lg:order-1 relative"> <img src="{{ asset('images/what-is-vps-enhanced-v2.webp') }}" srcset="{{ asset('images/what-is-vps-enhanced-v2.webp') }} 768w, {{ asset('images/what-is-vps-enhanced-v2@2x.webp') }} 1536w" sizes="(min-width: 1280px) 600px, (min-width: 1024px) 48vw, 92vw" alt="What is VPS hosting: one server split into virtual servers for a website, app, and project" width="1536" height="819" class="w-full h-auto drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)]" loading="lazy" decoding="async"> </div> <!-- Right Text --> <div class="order-1 lg:order-2"> <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"> <i class="fas fa-bolt"></i> The VPS Advantage </div> <h2 class="text-3xl md:text-4xl font-bold mb-6 font-poppins text-gray-900 leading-tight">What Is VPS Hosting?</h2> <p class="text-gray-600 leading-relaxed mb-6">VPS (Virtual Private Server) hosting is a hosting solution that uses KVM virtualization to divide a physical server into multiple independent virtual servers. Each VPS has its own dedicated CPU, RAM, storage, operating system, and full root access, allowing you to run websites, applications, and business workloads with greater performance, security, and flexibility than shared hosting.</p><p class="text-gray-600 leading-relaxed mb-6">Whether you choose a Linux VPS or Windows VPS, your server operates in an isolated environment, giving you consistent resources and complete control without affecting other users on the same physical hardware.</p><ul class="space-y-4"> <li class="flex items-start gap-3"> <div class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-primary"><i class="fas fa-check text-xs"></i></div> <span class="text-gray-700">100% Dedicated Resources</span> </li> <li class="flex items-start gap-3"> <div class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-primary"><i class="fas fa-check text-xs"></i></div> <span class="text-gray-700">Complete Root/Administrator Access</span> </li> <li class="flex items-start gap-3"> <div class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-primary"><i class="fas fa-check text-xs"></i></div> <span class="text-gray-700">Strict Security & Environment Isolation</span> </li> </ul> </div> </div> </div> </section> <!-- 5. Why Businesses Choose (Bento Box Layout) --> <section class="vps-benefits bg-white py-8 lg:py-12 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl font-bold mb-12 text-center font-poppins text-gray-900">Why Businesses Choose VPS Hosting</h2> <div class="vps-benefits-grid grid grid-cols-1 md:grid-cols-2 gap-8"> <!-- Card 1: Dedicated Resources (Top, Full Width) --> <div class="md:col-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 hover:border-primary/30 transition-colors group"> <div class="w-full md:w-1/2 flex items-center justify-center"> <img src="{{ asset('images/Dedicated Resources.webp') }}" alt="Dedicated Resources" class="w-64 md:w-80 max-w-full h-auto rounded-xl drop-shadow-lg group-hover:-translate-y-2 transition-transform duration-500"> </div> <div class="w-full md:w-1/2 text-center md:text-left"> <h3 class="text-2xl font-bold mb-3 text-gray-900">Dedicated Resources</h3> <p class="text-gray-600 text-base leading-relaxed">Receive guaranteed CPU, RAM, and storage for reliable performance, even during periods of high traffic.</p> </div> </div> <!-- Card 2: Full Root Access (Middle Left) --> <div class="border border-gray-200 rounded-3xl p-8 flex flex-col hover:border-primary/30 transition-colors group overflow-hidden"> <div class="flex-grow flex justify-center items-center w-full mb-6 relative h-48"> <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] to-transparent"></div> <div class="vps-benefits-terminal bg-white border border-gray-200 w-full max-w-[280px] rounded-xl shadow-2xl overflow-hidden text-left relative z-10 group-hover:scale-105 transition-transform duration-500"> <div class="/80 px-4 py-2.5 flex items-center gap-2 /50"> <i class="fas fa-terminal text-gray-600 text-xs"></i> <span class="text-[10px] text-gray-600 font-medium">root@server:~</span> </div> <div class="p-4 text-xs font-mono text-primary leading-relaxed"> <div class="text-gray-500 mb-2">Login successful.</div> <div class="flex gap-2"><span class="text-primary">root@server:~#</span> <span class="text-gray-900">sudo apt update</span></div> <div class="text-gray-600 mt-1"><i class="fas fa-check text-primary mr-1"></i> Packages updated</div> <div class="flex gap-2 mt-2"><span class="text-primary">root@server:~#</span> <span class="text-gray-900">systemctl restart</span></div> <div class="flex items-center gap-1 mt-1"><div class="w-2 h-4 bg-primary animate-pulse"></div></div> </div> </div> </div> <div class="text-center mt-auto"> <h3 class="text-xl font-bold mb-3 text-gray-900">Full Root Access</h3> <p class="text-gray-600 text-sm leading-relaxed">Install custom software, configure server settings, and manage your VPS with complete administrative control.</p> </div> </div> <!-- Card 3: Secure Server Isolation (Middle Right) --> <div class="border border-gray-200 rounded-3xl p-8 flex flex-col hover:border-primary/30 transition-colors group"> <div class="flex-grow flex items-center justify-center w-full mb-6"> <img src="{{ asset('images/Secure Server Isolation.webp') }}" alt="Secure Server Isolation" class="w-40 md:w-56 h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500"> </div> <div class="text-center mt-auto"> <h3 class="text-xl font-bold mb-3 text-gray-900">Secure Server Isolation</h3> <p class="text-gray-600 text-sm leading-relaxed">Every virtual machine runs independently through a hypervisor, helping improve security and workload isolation.</p> </div> </div> <!-- Card 4: Flexible OS (Bottom, Full Width) --> <div class="md:col-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 hover:border-primary/30 transition-colors group"> <div class="w-full md:w-1/2 text-center md:text-left order-2 md:order-1"> <h3 class="text-2xl font-bold mb-3 text-gray-900">Flexible OS</h3> <p class="text-gray-600 text-base leading-relaxed">Choose from popular Linux VPS distributions or Windows VPS to match your application requirements.</p> </div> <div class="w-full md:w-1/2 flex items-center justify-center order-1 md:order-2"> <img src="{{ asset('images/flexible OS.webp') }}" alt="Flexible OS" class="w-40 md:w-56 h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500"> </div> </div> </div> </div> </section> <!-- 6. Why Choose CloudCareHost (Accordion & Image layout) --> <section class="bg-white py-8 lg:py-12 !pt-8 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <div class="text-center mb-16"> <h2 class="text-3xl md:text-4xl font-bold mb-4 font-poppins text-gray-900">Why Choose CloudCareHost VPS Hosting?</h2> <p class="text-gray-600 text-lg max-w-2xl mx-auto">Whether you&#x27;re hosting a business website, deploying applications, or managing production workloads, your infrastructure should support growth without creating unnecessary complexity. CloudCareHost VPS Hosting combines dedicated resources, modern hardware, and expert support to deliver a hosting environment built for performance, flexibility, and long-term reliability.</p> </div> <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-12 lg:mt-0"> <!-- Accordion Left --> <div class="space-y-4 pr-0 lg:pr-8"> <!-- Item 1 --> <div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none transition-colors border-l-4 border-primary bg-white"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-primary" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/></svg> Dedicated CPU &amp; RAM Resources</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-primary rotate-180" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-primary">Your VPS is allocated dedicated processing power and memory, ensuring consistent performance without competing for resources with other users.</div> </div> <!-- Item 2 --> <div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-700 flex justify-between items-center focus:outline-none transition-colors hover:text-gray-900 border-l-4 border-transparent"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-gray-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z"/></svg> High-Speed NVMe SSD Storage</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-gray-600" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-transparent">Enterprise NVMe storage reduces data access times, helping websites, databases, and applications respond more quickly under everyday workloads.</div> </div> <!-- Item 3 --> <div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-700 flex justify-between items-center focus:outline-none transition-colors hover:text-gray-900 border-l-4 border-transparent"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-gray-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-6"/></svg> Enterprise Security &amp; DDoS Protection</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-gray-600" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-transparent">Built-in security measures, network-level DDoS mitigation, and isolated virtual environments help protect your server from common online threats.</div> </div> <!-- Item 4 --> <div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-700 flex justify-between items-center focus:outline-none transition-colors hover:text-gray-900 border-l-4 border-transparent"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-gray-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 5c3-3 7-3 7-3s0 4-3 7l-6 6-5-5 7-5Z"/><path d="m7 10-4 1-1 5 6-2m4 1-2 6 5-1 1-4M5 17l-3 5 5-3"/><circle cx="16" cy="7" r="1"/></svg> Instant VPS Deployment &amp; Easy Scalability</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-gray-600" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-transparent">Launch your server in minutes and increase computing resources whenever your projects, traffic, or business requirements grow.</div> </div> <!-- Item 5 --> <div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-700 flex justify-between items-center focus:outline-none transition-colors hover:text-gray-900 border-l-4 border-transparent"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-gray-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg> Full Root Access &amp; Complete Server Control</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-gray-600" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-transparent">Manage your VPS on your terms. Install preferred software, configure services, automate tasks, and customize the server environment to suit your workload.</div> </div> <div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-700 flex justify-between items-center focus:outline-none transition-colors hover:text-gray-900 border-l-4 border-transparent"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-gray-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg> 99.9% Uptime Infrastructure</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-gray-600" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-transparent">Redundant infrastructure and proactive monitoring are designed to keep your websites and applications available with minimal interruption.</div> </div><div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-700 flex justify-between items-center focus:outline-none transition-colors hover:text-gray-900 border-l-4 border-transparent"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-gray-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg> Free Website &amp; Server Migration</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-gray-600" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-transparent">Moving from another hosting provider? Our migration specialists help transfer your websites and server data with minimal disruption.</div> </div><div class="border border-gray-200 border-gray-300 rounded-xl overflow-hidden feat-accordion bg-white transition-all duration-300 hover:border-gray-200"> <button class="feat-toggle w-full px-6 py-5 text-left font-bold text-gray-700 flex justify-between items-center focus:outline-none transition-colors hover:text-gray-900 border-l-4 border-transparent"> <span class="flex items-center gap-3"><svg class="feat-icon w-6 h-6 shrink-0 text-gray-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg> 24/7 Expert Technical Support</span> <div class="w-6 h-6 rounded-full bg-white flex items-center justify-center"><svg class="feat-chevron w-4 h-4 shrink-0 transition-transform duration-300 text-gray-600" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div> </button> <div class="feat-content hidden px-6 pb-5 pt-3 text-gray-600 text-sm leading-relaxed border-l-4 border-transparent">Our experienced support team is available around the clock to assist with server-related questions, troubleshooting, and technical guidance whenever you need it.</div> </div></div> <!-- Right UI Mockup -->
    <div class="relative w-full flex items-center justify-center py-8">
        <div class="absolute inset-0 bg-primary/10 blur-[100px] rounded-full pointer-events-none"></div>
        <img src="{{ asset('images/why-choose-cloudcarehost-vps.webp') }}" alt="Why Choose CloudCareHost VPS: High Performance, Reliability and Enterprise Hardware" width="800" height="600" class="relative z-10 w-full h-auto max-w-lg drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async">
    </div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggles = Array.from(document.querySelectorAll('.feat-toggle'));

        function setExpanded(button, expanded) {
            const content = button.nextElementSibling;
            const chevron = button.querySelector('.feat-chevron');
            const featureIcon = button.querySelector('.feat-icon');

            button.setAttribute('aria-expanded', String(expanded));
            button.classList.toggle('border-primary', expanded);
            button.classList.toggle('border-transparent', !expanded);
            button.classList.toggle('text-gray-900', expanded);
            button.classList.toggle('text-gray-700', !expanded);
            button.classList.toggle('hover:text-gray-900', !expanded);
            chevron.classList.toggle('rotate-180', expanded);
            chevron.classList.toggle('text-primary', expanded);
            chevron.classList.toggle('text-gray-600', !expanded);
            featureIcon.classList.toggle('text-primary', expanded);
            featureIcon.classList.toggle('text-gray-500', !expanded);
            content.classList.toggle('hidden', !expanded);
            content.classList.toggle('border-primary', expanded);
            content.classList.toggle('border-transparent', !expanded);
        }

        toggles.forEach((button, index) => {
            const content = button.nextElementSibling;
            button.type = 'button';
            button.id = `vps-feature-toggle-${index + 1}`;
            content.id = `vps-feature-content-${index + 1}`;
            button.setAttribute('aria-controls', content.id);
            content.setAttribute('aria-labelledby', button.id);
            setExpanded(button, !content.classList.contains('hidden'));

            button.closest('.feat-accordion').addEventListener('mouseenter', () => {
                toggles.forEach(toggle => setExpanded(toggle, toggle === button));
            });

            button.addEventListener('click', () => {
                const expanded = button.getAttribute('aria-expanded') === 'true';
                toggles.forEach(toggle => setExpanded(toggle, toggle === button && !expanded));
            });
        });
    });
</script> </div> </div> </section> <!-- 7. How Does VPS Work (Compact Connected Flow) -->
<style>
    .vps-flow { padding: 2.5rem 0; background: #fff; }
    .vps-flow-heading { max-width: 680px; margin: 0 auto 2rem; text-align: center; }
    .vps-flow-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 1rem; margin: 0; padding: 0; list-style: none; }
    .vps-flow-step { position: relative; padding: 1.5rem; border: 1px solid #e2e8f0; border-radius: 1.25rem; background: #fff; transition: border-color .2s, box-shadow .2s; }
    .vps-flow-step:hover { border-color: var(--color-primary); box-shadow: 0 8px 24px rgba(15, 23, 42, .06); }
    .vps-flow-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; }
    .vps-flow-icon { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: 14px; border: 1px solid #e2e8f0; color: var(--color-primary); }
    .vps-flow-number { font-size: 1.75rem; font-weight: 800; line-height: 1; color: #cbd5e1; letter-spacing: -.06em; }
    .vps-flow-step:not(:last-child)::after { content: '→'; position: absolute; top: 2.25rem; right: -1.125rem; width: 1.25rem; z-index: 1; color: var(--color-primary); background: #fff; text-align: center; font-size: 1.125rem; }
    .vps-flow-step h3 { font-size: 1.125rem; font-weight: 700; color: #111827; margin: 0 0 .5rem; }
    .vps-flow-step p { font-size: .875rem; line-height: 1.65; color: #64748b; margin: 0; }
    .vps-flow-summary { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: .5rem 1.5rem; padding-top: 1.25rem; color: #64748b; font-size: .8125rem; }
    .vps-flow-summary span { display: inline-flex; align-items: center; gap: .5rem; }
    .vps-flow-summary span::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: var(--color-primary); }
    @media (min-width: 1024px) { .vps-flow { padding: 3rem 0; } }
    @media (max-width: 1023px) { .vps-flow-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .vps-flow-step:nth-child(2)::after { display: none; } }
    @media (max-width: 639px) {
        .vps-flow-grid { grid-template-columns: 1fr; gap: .75rem; }
        .vps-flow-step { padding: 1rem 1rem 1rem 4.75rem; min-height: 100px; }
        .vps-flow-top { position: absolute; top: 1rem; left: 1rem; margin: 0; }
        .vps-flow-icon { width: 42px; height: 42px; border-radius: 12px; }
        .vps-flow-number { position: absolute; top: 46px; left: 0; width: 42px; text-align: center; font-size: .75rem; letter-spacing: .05em; }
        .vps-flow-step:not(:last-child)::after { display: none; }
        .vps-flow-step h3 { font-size: 1rem; }
    }
</style>
<section class="vps-flow relative z-10" aria-labelledby="vps-flow-title">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="vps-flow-heading">
            <h2 id="vps-flow-title" class="text-3xl md:text-4xl font-bold mb-3 font-poppins text-gray-900">How Does VPS Hosting Work?</h2>
            <p class="text-gray-600">One powerful server. Your own independent environment. Here’s how it comes together.</p>
        </div>
        <ol class="vps-flow-grid"><li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="7" rx="2"/><rect x="4" y="14" width="16" height="7" rx="2"/><path d="M8 6.5h.01M8 17.5h.01M12 6.5h4m-4 11h4"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">01</span>
                </div>
                <h3>Physical Server</h3>
                <p>Enterprise-grade hardware provides the computing power and storage that host multiple virtual servers.</p>
            </li>
<li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">02</span>
                </div>
                <h3>Hypervisor</h3>
                <p>The hypervisor uses KVM virtualization to create and manage isolated virtual machines on the physical server.</p>
            </li>
<li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4M7 8h4m-4 4h8"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">03</span>
                </div>
                <h3>Virtual Machine (VPS)</h3>
                <p>Each VPS runs independently with its own operating system, dedicated resources, and server environment.</p>
            </li>
<li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">04</span>
                </div>
                <h3>Dedicated Resources</h3>
                <p>CPU, RAM, and storage are allocated to your VPS, delivering predictable performance for websites and applications.</p>
            </li>
<li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">05</span>
                </div>
                <h3>Full User Access</h3>
                <p>With full root access, you can install software, configure the server, and manage your hosting environment without restrictions.</p>
            </li></ol>
        <div class="vps-flow-summary" aria-label="VPS benefits">
            <span>Isolated environment</span><span>Dedicated CPU & RAM</span><span>Full root access</span>
        </div>
    </div>
</section>
<!-- 8. Signs It's Time to Upgrade (Grid with distinct borders) --> <section class="bg-white py-8 lg:py-12 !pt-8 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl font-bold mb-4 text-center font-poppins text-gray-900">Signs It's Time to Upgrade to VPS Hosting</h2> <p class="text-center text-gray-600 max-w-3xl mx-auto mb-12">As your website or application grows, shared hosting may no longer provide the performance, flexibility, or control you need. Upgrading to a VPS gives you dedicated resources and greater stability.</p> <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-tachometer-alt"></i></div> <h4 class="font-bold text-gray-900 mb-2">Your Website Loads Slowly</h4> <p class="text-gray-500 text-sm">Growing traffic or resource-intensive applications can affect performance on shared hosting.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-chart-line"></i></div> <h4 class="font-bold text-gray-900 mb-2">Your Traffic Is Increasing</h4> <p class="text-gray-500 text-sm">A VPS provides dedicated CPU and RAM to handle more visitors without compromising speed.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-key"></i></div> <h4 class="font-bold text-gray-900 mb-2">You Need Full Root Access</h4> <p class="text-gray-500 text-sm">Install custom software, configure server settings, and manage your environment with complete administrative control.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-cogs"></i></div> <h4 class="font-bold text-gray-900 mb-2">Special Requirements</h4> <p class="text-gray-500 text-sm">Run custom frameworks, development tools, or software that shared hosting doesn't support.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-shopping-cart"></i></div> <h4 class="font-bold text-gray-900 mb-2">You Manage an Online Store</h4> <p class="text-gray-500 text-sm">eCommerce websites require reliable performance, security, and consistent uptime to deliver a smooth shopping experience.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-shield-alt"></i></div> <h4 class="font-bold text-gray-900 mb-2">Security Is a Higher Priority</h4> <p class="text-gray-500 text-sm">An isolated VPS environment helps reduce risks while giving you greater control over security configurations.</p> </div><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">You Want Dedicated Resources</h3><p class="text-sm text-gray-600 leading-relaxed">Unlike shared hosting, your allocated CPU, memory, and storage remain available for your workloads, delivering predictable performance.</p></article> </div> </div> </section> <section class="bg-white py-10 lg:py-16 relative z-10"><div class="container max-w-screen-xl mx-auto px-4"><h2 class="text-3xl font-bold font-poppins text-gray-900 mb-4">Who Should Use VPS Hosting?</h2><p class="text-gray-600 leading-relaxed max-w-3xl mb-8">VPS hosting is a practical choice for individuals and businesses that have outgrown the limitations of shared hosting and need greater flexibility, stronger performance, and more control over their server environment.</p><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Business Websites</h3><p class="text-sm text-gray-600 leading-relaxed">As your business grows, so do the demands placed on your website. A VPS provides the dedicated resources needed to maintain consistent performance while delivering a smoother experience for your visitors.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Agencies &amp; Developers</h3><p class="text-sm text-gray-600 leading-relaxed">Whether you&#x27;re managing multiple client projects or building custom applications, a VPS gives you the freedom to configure your environment according to your exact requirements.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">High-Traffic Websites &amp; Blogs</h3><p class="text-sm text-gray-600 leading-relaxed">When visitor numbers start climbing, shared resources can quickly become a bottleneck. A VPS ensures your website remains responsive, even during periods of increased activity.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">eCommerce &amp; WooCommerce Stores</h3><p class="text-sm text-gray-600 leading-relaxed">Online stores rely on speed, stability, and security. A VPS provides the resources needed to handle product catalogues, customer accounts, payment processing, and large volumes of traffic more efficiently.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">SaaS Applications</h3><p class="text-sm text-gray-600 leading-relaxed">Software platforms often require dedicated computing power and a stable environment. A VPS allows you to deploy, manage, and scale applications while maintaining complete control over the underlying infrastructure.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Game Servers</h3><p class="text-sm text-gray-600 leading-relaxed">Running a game server demands low latency, reliable uptime, and the flexibility to adjust settings as needed. A VPS offers an environment designed to support uninterrupted gameplay.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Enterprise Applications</h3><p class="text-sm text-gray-600 leading-relaxed">Business-critical workloads require infrastructure that can adapt to changing demands. A VPS provides greater stability, stronger isolation, and more control over system resources.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">AI &amp; LLM Applications</h3><p class="text-sm text-gray-600 leading-relaxed">From machine learning projects to AI-powered applications, modern workloads often require a flexible and isolated environment. A VPS gives you the ability to allocate resources according to the needs of your applications.</p></article></div></div></section><!-- 10. Benefits of VPS Hosting (Image + List) --> <section class="bg-white py-10 lg:py-20 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-12 lg:mt-0"> <div> <h2 class="text-3xl font-bold mb-4 font-poppins text-gray-900">Benefits of VPS Hosting</h2> <p class="text-gray-600 mb-8">A VPS gives you more than additional server resources. It gives you the freedom to run your websites, applications, and workloads in an environment built around performance, flexibility, and control. As your requirements grow, your infrastructure grows with you.</p> <ul class="feature-list text-gray-700 space-y-4"><li><strong class="text-gray-900">Better Performance:</strong> Unlike shared hosting, a VPS provides a dedicated environment for your workloads. This means your applications can operate more smoothly without competing with other users for resources.</li><li><strong class="text-gray-900">Dedicated Resources:</strong> Your allocated CPU, memory, and storage remain reserved for your server. This helps maintain consistent performance, even when traffic levels increase.</li><li><strong class="text-gray-900">Improved Security:</strong> Every VPS runs in its own isolated environment, which adds another layer of protection and reduces the risk of being affected by activity on neighbouring servers.</li><li><strong class="text-gray-900">Easy Scalability:</strong> Whether you&#x27;re launching a new project or expanding an established business, a VPS allows you to increase resources whenever your requirements change.</li><li><strong class="text-gray-900">Full Root Access:</strong> A VPS gives you complete control over your server environment. You can install applications, adjust configurations, and customize settings according to your needs.</li><li><strong class="text-gray-900">Custom Server Configurations:</strong> Every project has different requirements. A VPS allows you to create an environment that suits your applications instead of adapting your applications to fit the server.</li><li><strong class="text-gray-900">High Availability:</strong> Reliable infrastructure and continuous monitoring help keep your websites and applications accessible when your visitors need them most.</li><li><strong class="text-gray-900">Faster Loading Times:</strong> Dedicated resources, high-performance storage, and an optimized server environment contribute to quicker response times and a smoother experience for your users.</li></ul> </div> <!-- Image 2 needed per instructions --> <div class="relative flex justify-center"> <div class="absolute inset-0 bg-primary-hover/10 blur-[100px] rounded-full"></div> <img src="{{ asset('images/benefits-of-vps.webp') }}" alt="Benefits of VPS Hosting: Better Performance, Dedicated Resources, Scalability, and Root Access" width="800" height="600" class="relative z-10 w-full h-auto max-w-md drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async"> </div> </div> </section> <!-- 11. How to Choose & VPS vs Shared (Card blocks & Table) --> <section class="bg-white py-8 lg:py-12 !pt-8 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <div class="mb-20"> <h2 class="text-3xl font-bold mb-4 text-center font-poppins text-gray-900">How to Choose the Right VPS Hosting Plan</h2> <p class="text-center text-gray-600 max-w-3xl mx-auto mb-10">The best option depends on the applications you run, the amount of traffic you receive, and how much flexibility you expect to need in the future.</p> <div class="grid grid-cols-1 md:grid-cols-3 gap-6"> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">CPU Requirements</h4> <p class="text-gray-500 text-sm">The processor determines how efficiently your applications handle requests and execute tasks. Websites with high traffic volumes, online stores, databases, and resource-intensive applications often require additional CPU cores to maintain stable performance.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">RAM Allocation</h4> <p class="text-gray-500 text-sm">Memory plays an important role in the speed and responsiveness of your server. Larger applications, multiple websites, and database-driven platforms usually benefit from additional RAM.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Storage Capacity</h4> <p class="text-gray-500 text-sm">Storage requirements vary from one project to another. Consider the size of your website, media files, databases, backups, and applications before selecting a plan. NVMe storage is often preferred because of its faster read and write speeds.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Bandwidth Requirements</h4> <p class="text-gray-500 text-sm">Every visitor, download, and application request consumes bandwidth. Selecting a plan that aligns with your expected traffic levels helps maintain a smooth user experience.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Managed or Unmanaged Hosting</h4> <p class="text-gray-500 text-sm">Managed VPS hosting is suitable for users who prefer assistance with server management, maintenance, and security updates. Unmanaged hosting offers greater control and is often preferred by experienced administrators and developers.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Linux or Windows</h4> <p class="text-gray-500 text-sm">The right operating system depends entirely on your software requirements. Linux is widely used for web servers, development environments, and open-source applications, while Windows is often chosen for applications that rely on Microsoft technologies.</p> </div><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Future Scalability</h3><p class="text-sm text-gray-600 leading-relaxed">Your hosting environment should be able to grow alongside your business. Choosing a scalable VPS plan helps you avoid unnecessary migrations as your requirements evolve.</p></article> </div> </div> <!-- VS Table --> <div class="/30 border border-gray-200 rounded-2xl overflow-hidden p-1"> <div class="bg-white p-8 md:p-10 rounded-xl"> <h2 class="text-2xl font-bold mb-4 font-poppins text-center text-gray-900">VPS Hosting vs Shared Hosting</h2> <p class="text-center text-gray-500 max-w-2xl mx-auto mb-10 text-sm">The right hosting solution depends on the level of performance, flexibility, and control your project requires. Shared hosting works well for smaller websites, while VPS hosting is better suited for growing businesses, online stores, and resource-intensive applications.</p> <div class="overflow-x-auto"> <table class="w-full text-left border-collapse min-w-[600px]"> <thead> <tr> <th class="py-3 px-4 font-bold text-sm text-gray-600 w-1/4 border-b border-gray-300">Feature</th> <th class="py-3 px-4 font-bold text-sm text-gray-600 w-3/8 border-b border-gray-300">Shared Hosting</th> <th class="py-3 px-4 font-bold text-sm text-primary w-3/8 border-b border-primary/30 bg-white">VPS Hosting</th> </tr> </thead> <tbody class="divide-y divide-gray-200"><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Resource Allocation</td><td class="py-4 px-4 text-gray-500 text-sm">Resources are shared among multiple users on the same server.</td><td class="py-4 px-4 text-gray-700 text-sm">CPU, RAM, and storage are allocated specifically to your VPS.</td></tr><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Performance</td><td class="py-4 px-4 text-gray-500 text-sm">Performance can vary depending on the activity of neighbouring accounts.</td><td class="py-4 px-4 text-gray-700 text-sm">Resources remain available for your workloads, resulting in more consistent performance.</td></tr><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Root Access</td><td class="py-4 px-4 text-gray-500 text-sm">Administrative access is not available.</td><td class="py-4 px-4 text-gray-700 text-sm">Full root access provides complete control over the server environment.</td></tr><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Security</td><td class="py-4 px-4 text-gray-500 text-sm">Multiple websites share the same environment.</td><td class="py-4 px-4 text-gray-700 text-sm">Every VPS operates within an isolated virtual environment.</td></tr><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Customization</td><td class="py-4 px-4 text-gray-500 text-sm">Server settings and software installations are limited.</td><td class="py-4 px-4 text-gray-700 text-sm">You can install applications, modify configurations, and customize the server as needed.</td></tr><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Scalability</td><td class="py-4 px-4 text-gray-500 text-sm">Upgrading resources is often restricted.</td><td class="py-4 px-4 text-gray-700 text-sm">CPU, memory, storage, and bandwidth can be expanded as requirements change.</td></tr><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Traffic Handling</td><td class="py-4 px-4 text-gray-500 text-sm">Suitable for websites with lower traffic levels.</td><td class="py-4 px-4 text-gray-700 text-sm">Better suited for applications experiencing continuous growth.</td></tr><tr><td class="py-4 px-4 font-medium text-gray-900 text-sm">Application Support</td><td class="py-4 px-4 text-gray-500 text-sm">Supports standard applications and websites.</td><td class="py-4 px-4 text-gray-700 text-sm">Allows the deployment of custom applications, development environments, and advanced workloads.</td></tr></tbody> </table> </div> </div> </div> </div> </section> <section class="bg-white py-10 lg:py-16 relative z-10"><div class="container max-w-screen-xl mx-auto px-4"><h2 class="text-3xl font-bold font-poppins text-gray-900 mb-4">High-Performance VPS Infrastructure</h2><p class="text-gray-600 leading-relaxed max-w-3xl mb-8">Reliable infrastructure is the foundation of every high-performing server environment. CloudCareHost combines modern hardware, dependable networking, and enterprise-grade technologies to create a platform designed for stability, speed, and long-term growth.</p><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">NVMe SSD Storage</h3><p class="text-sm text-gray-600 leading-relaxed">High-performance NVMe storage helps reduce latency while improving data access speeds for websites, databases, and applications.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Enterprise Hardware</h3><p class="text-sm text-gray-600 leading-relaxed">Every VPS operates on enterprise-grade hardware designed to support demanding workloads and continuous operation.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">AMD EPYC and Intel Xeon Processors</h3><p class="text-sm text-gray-600 leading-relaxed">Modern processors deliver the computing power required to handle complex applications, large databases, and growing traffic volumes.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">KVM Virtualization</h3><p class="text-sm text-gray-600 leading-relaxed">KVM technology creates fully isolated virtual environments, allowing every VPS to function independently with dedicated resources.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Tier III Data Centers</h3><p class="text-sm text-gray-600 leading-relaxed">Our infrastructure is hosted within facilities designed to deliver reliability, redundancy, and uninterrupted availability.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Redundant Network Architecture</h3><p class="text-sm text-gray-600 leading-relaxed">Multiple network connections help maintain stable connectivity and minimize the impact of unexpected disruptions.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">RAID Storage Configuration</h3><p class="text-sm text-gray-600 leading-relaxed">RAID technology adds another layer of protection by improving data redundancy and availability.</p></article></div></div></section><section class="bg-white py-10 lg:py-16 relative z-10"><div class="container max-w-screen-xl mx-auto px-4"><h2 class="text-3xl font-bold font-poppins text-gray-900 mb-4">Advanced VPS Security Features</h2><p class="text-gray-600 leading-relaxed max-w-3xl mb-8">A secure server environment relies on more than a single security measure. That&#x27;s why every layer of the infrastructure works together to protect your applications, data, and network from potential threats while maintaining reliable performance.</p><div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">DDoS Protection</h3><p class="text-sm text-gray-600 leading-relaxed">Malicious traffic can overwhelm a server and affect its availability. Built-in DDoS protection helps identify and filter suspicious activity before it disrupts your services.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Firewall Protection</h3><p class="text-sm text-gray-600 leading-relaxed">Firewall rules act as the first line of defence by controlling incoming and outgoing traffic and blocking unauthorized access attempts.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Malware Protection</h3><p class="text-sm text-gray-600 leading-relaxed">Regular security scans help detect harmful files, suspicious activity, and vulnerabilities before they become larger problems.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Automated Backup Systems</h3><p class="text-sm text-gray-600 leading-relaxed">Unexpected problems can happen at any time. Automated backups ensure that important files, databases, and applications can be restored whenever necessary.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Snapshot Recovery</h3><p class="text-sm text-gray-600 leading-relaxed">Server snapshots create restore points that allow you to roll back changes quickly if an update or configuration causes problems.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">SSL Encryption</h3><p class="text-sm text-gray-600 leading-relaxed">SSL certificates encrypt the connection between your server and visitors, helping protect sensitive information during transmission.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Access Management</h3><p class="text-sm text-gray-600 leading-relaxed">Granular access controls allow administrators to assign permissions and limit access to important parts of the server environment.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Continuous Monitoring</h3><p class="text-sm text-gray-600 leading-relaxed">Round-the-clock monitoring helps identify unusual behaviour, performance issues, and potential security threats before they affect your services.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Regular Security Updates</h3><p class="text-sm text-gray-600 leading-relaxed">Operating systems, control panels, and applications are updated regularly to help protect servers against newly discovered vulnerabilities.</p></article><article class="border border-gray-200 bg-white p-6 rounded-2xl"><h3 class="font-bold text-gray-900 mb-3">Complete Resource Isolation</h3><p class="text-sm text-gray-600 leading-relaxed">Every VPS runs within its own isolated environment, preventing neighbouring accounts from affecting the security or stability of your server.</p></article></div></div></section>@include('hosting.partials.vps-os-control-panels') @include('hosting.partials.vps-migration', ['showCustomConfig' => true])

@include('partials.global-datacenters-contact')

<!-- 16. Testimonials (Row of cards) --> @include('partials.customer-testimonials')
 <!-- 17. FAQ Section (Minimal Accordion) --> <section class="bg-white py-10 lg:py-20 relative z-10"> <div class="max-w-3xl mx-auto px-4"> <h2 class="text-3xl font-bold mb-10 text-center font-poppins text-gray-900">Frequently Asked Questions</h2> <div class="space-y-3"><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">What is VPS hosting?</summary><div class="px-6 pb-4 text-gray-600 text-sm">VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">Is VPS hosting better than shared hosting?</summary><div class="px-6 pb-4 text-gray-600 text-sm">VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">What can I host on a VPS?</summary><div class="px-6 pb-4 text-gray-600 text-sm">A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">What is the difference between Linux VPS and Windows VPS?</summary><div class="px-6 pb-4 text-gray-600 text-sm">A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft&#x27;s Windows Server operating system. The right option depends on the software and applications you plan to run.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">Does VPS hosting include root access?</summary><div class="px-6 pb-4 text-gray-600 text-sm">Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">Can I upgrade my VPS resources later?</summary><div class="px-6 pb-4 text-gray-600 text-sm">Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">Is VPS hosting secure?</summary><div class="px-6 pb-4 text-gray-600 text-sm">A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">Does CloudCareHost provide migration assistance?</summary><div class="px-6 pb-4 text-gray-600 text-sm">Yes. Our team assists with website, database, and server migrations to help simplify the transition process.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">How much RAM do I need for a VPS?</summary><div class="px-6 pb-4 text-gray-600 text-sm">Smaller websites can often operate efficiently with lower memory allocations, while larger applications and online stores may require additional resources.</div></details><details class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"><summary class="cursor-pointer px-6 py-4 font-bold text-gray-900">How long does it take to deploy a VPS?</summary><div class="px-6 pb-4 text-gray-600 text-sm">Most VPS environments can be provisioned within minutes, allowing you to begin deploying applications almost immediately.</div></details></div><div class="text-center mt-12"> <p class="text-gray-500 text-sm italic">No matter the size of your project, VPS hosting gives you the space, flexibility, and control to grow without the limitations of traditional shared hosting.</p> </div> </div> </section> <!-- Schema Markup --> @push('schema') <script type="application/ld+json">{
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
      "name": "How long does it take to deploy a VPS?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Most VPS environments can be provisioned within minutes, allowing you to begin deploying applications almost immediately."
      }
    }
  ]
}</script> @endpush <!-- Script for Dynamic Pricing & FAQs --> <script>
    // FAQ Accordion
    // Dynamic Pricing
    const billingBtns = document.querySelectorAll('.billing-btn');
    const planCards = document.querySelectorAll('.plan-card');

    function updatePrices(period) {
        billingBtns.forEach(btn => {
            if(btn.dataset.period === period) {
                btn.classList.remove('text-gray-600', 'hover:text-gray-900', 'bg-primary-hover', 'bg-primary', 'text-white');
                btn.classList.add('bg-primary-hover', 'text-white');
            } else {
                btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white');
                btn.classList.add('text-gray-600', 'hover:text-gray-900');
            }
        });

        planCards.forEach(card => {
            const priceEl = card.querySelector('.plan-price');
            if (!priceEl) return;
            const monthlyPrice = parseFloat(priceEl.dataset.monthly);
            const periodPriceStr = priceEl.dataset[period];
            const descEl = card.querySelector('.plan-total');
            const origEl = card.querySelector('.original-price');
            const discountBadge = card.querySelector('.discount-badge');
            const discountVal = card.querySelector('.discount-percent');

            if (!periodPriceStr || periodPriceStr === "" || periodPriceStr === "0") {
                priceEl.textContent = 'N/A';
                if(descEl) descEl.textContent = 'Not offered';
                if(origEl) origEl.classList.add('hidden');
                if(discountBadge) discountBadge.classList.add('hidden');
                return;
            }

            const periodPrice = parseFloat(periodPriceStr);
            const curr = priceEl.dataset.curr;

            let displayPrice = 0;
            let savings = 0;

            if(period === 'monthly') {
                displayPrice = monthlyPrice;
                if(descEl) descEl.textContent = 'Billed monthly';
                if(origEl) origEl.classList.add('hidden');
                if(discountBadge) discountBadge.classList.add('hidden');
            } else {
                const activeButton = Array.from(billingBtns)
                    .find(button => button.dataset.period === period);
                const months = Number(activeButton?.dataset.months) || 1;

                displayPrice = periodPrice / months;
                const normalTotal = monthlyPrice * months;

                savings = normalTotal > 0 ? ((normalTotal - periodPrice) / normalTotal) * 100 : 0;

                if(descEl) descEl.textContent = `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;

                if (savings > 0.01) {
                    if(origEl) {
                        origEl.textContent = `${curr}${normalTotal.toFixed(2)}`;
                        origEl.classList.remove('hidden');
                    }
                    if(discountVal) discountVal.textContent = Math.round(savings);
                    if(discountBadge) discountBadge.classList.remove('hidden');
                } else {
                    if(origEl) origEl.classList.add('hidden');
                    if(discountBadge) discountBadge.classList.add('hidden');
                }
            }
            priceEl.textContent = curr + displayPrice.toFixed(2);
        });
    }

    billingBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            updatePrices(btn.dataset.period);
        });
    });

    const defaultBillingButton = Array.from(billingBtns)
        .find(button => button.dataset.defaultBillingCycle === 'true') || billingBtns[0];
    if (defaultBillingButton) updatePrices(defaultBillingButton.dataset.period);
</script>
@include('hosting.partials.collection-plans')
</x-hosting-layout>
