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
}</style> @php $startingPrice = null; $maxDiscount = 0; $currencyPrefix = '$'; foreach($data as $plan) { $price = null; $discount = 0; if (isset($plan->usd_triennially) && $plan->usd_triennially > 0) { $price = $plan->usd_triennially / 36; $discount = $plan->usd_discounted_triennially ?? 0; } elseif (isset($plan->usd_biennially) && $plan->usd_biennially > 0) { $price = $plan->usd_biennially / 24; $discount = $plan->usd_discounted_biennially ?? 0; } elseif (isset($plan->usd_annually) && $plan->usd_annually > 0) { $price = $plan->usd_annually / 12; $discount = $plan->usd_discounted_annually ?? 0; } elseif (isset($plan->usd_semiannually) && $plan->usd_semiannually > 0) { $price = $plan->usd_semiannually / 6; $discount = $plan->usd_discounted_semiannually ?? 0; } elseif (isset($plan->usd_quarterly) && $plan->usd_quarterly > 0) { $price = $plan->usd_quarterly / 3; $discount = $plan->usd_discounted_quaterly ?? 0; } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) { $price = $plan->usd_monthly; $discount = 0; } if ($price !== null && ($startingPrice === null || $price < $startingPrice)) { $startingPrice = $price; $maxDiscount = $discount; $currencyPrefix = $plan->usd_prefix; } } @endphp <div class="blob-1"></div> <div class="blob-2"></div> <!-- 1. Hero Section (2-Column) --> <section class="bg-hero-gradient section-hero pt-6 lg:pt-16 pb-10 lg:pb-16 relative overflow-hidden"> <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-12 lg:mt-0"> <div class="hosting-hero-copy text-left"> <h1 class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"><span class="w-2 h-2 bg-primary rounded-full shrink-0"></span> High-Performance Managed VPS</h1> <h2 class="text-4xl lg:text-5xl font-bold font-poppins mb-6 text-gray-900 leading-tight"> Managed VPS Hosting for High Performance </h2> <p class="text-xl text-gray-600 mb-8 leading-relaxed"> Launch secure, scalable VPS servers with dedicated resources, complete control, and reliability. </p> <ul class="feature-list text-gray-700 mb-8 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2"> <li>99.9% Guaranteed Uptime</li> <li>High-Speed NVMe Storage</li> <li>Full Root Server Access</li> <li>24/7 Expert Technical Support</li> </ul> @if($startingPrice !== null) <div class="mb-8"> <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span> <div class="text-4xl font-extrabold text-gray-900 font-poppins"> <div class="hosting-hero-price flex items-center justify-start flex-wrap gap-3">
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

    <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="w-full clay-btn py-4 text-white">
        Select Plan
    </a>
</div>
@endforeach </div> </div> </section> <!-- 4. What is VPS (Side-by-Side) --> <section class="bg-white py-8 lg:py-12 relative z-10 overflow-hidden"> <!-- Background Ambient Glow --> <div class="absolute top-1/2 left-1/4 transform -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-primary-hover/10 rounded-full blur-[120px] pointer-events-none"></div> <div class="container max-w-screen-xl mx-auto px-4 relative z-10"> <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mt-12 lg:mt-0"> <!-- Left Image/Visual --> <div class="order-2 lg:order-1 relative"> <img src="{{ asset('images/what-is-vps-enhanced-v2.webp') }}" srcset="{{ asset('images/what-is-vps-enhanced-v2.webp') }} 768w, {{ asset('images/what-is-vps-enhanced-v2@2x.webp') }} 1536w" sizes="(min-width: 1280px) 600px, (min-width: 1024px) 48vw, 92vw" alt="What is VPS hosting: one server split into virtual servers for a website, app, and project" width="1536" height="819" class="w-full h-auto drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)]" loading="lazy" decoding="async"> </div> <!-- Right Text --> <div class="order-1 lg:order-2"> <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary mb-6 shadow-sm"> <i class="fas fa-bolt"></i> The VPS Advantage </div> <h2 class="text-3xl md:text-4xl font-bold mb-6 font-poppins text-gray-900 leading-tight">What Is VPS Hosting?</h2> <p class="text-gray-600 text-lg mb-6 leading-relaxed"> VPS (Virtual Private Server) hosting uses KVM virtualization to divide a physical server into multiple completely independent virtual servers. </p> <p class="text-gray-600 text-lg leading-relaxed mb-8"> Unlike shared hosting, each VPS has its own <strong class="text-gray-900">dedicated CPU, RAM, and NVMe storage</strong>, plus full root access. Your server operates in a secure, isolated environment, ensuring that other users on the same physical hardware never impact your performance. </p> <ul class="space-y-4"> <li class="flex items-start gap-3"> <div class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-primary"><i class="fas fa-check text-xs"></i></div> <span class="text-gray-700">100% Dedicated Resources</span> </li> <li class="flex items-start gap-3"> <div class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-primary"><i class="fas fa-check text-xs"></i></div> <span class="text-gray-700">Complete Root/Administrator Access</span> </li> <li class="flex items-start gap-3"> <div class="w-6 h-6 rounded-full bg-primary/20 flex items-center justify-center flex-shrink-0 mt-0.5 text-primary"><i class="fas fa-check text-xs"></i></div> <span class="text-gray-700">Strict Security & Environment Isolation</span> </li> </ul> </div> </div> </div> </section> <!-- 5. Why Businesses Choose (Bento Box Layout) --> <section class="vps-benefits bg-white py-8 lg:py-12 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl font-bold mb-12 text-center font-poppins text-gray-900">Why Businesses Choose VPS Hosting</h2> <div class="vps-benefits-grid grid grid-cols-1 md:grid-cols-2 gap-8"> <!-- Card 1: Dedicated Resources (Top, Full Width) --> <div class="md:col-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 hover:border-primary/30 transition-colors group"> <div class="w-full md:w-1/2 flex items-center justify-center"> <img src="{{ asset('images/Dedicated Resources.webp') }}" alt="Dedicated Resources" class="w-64 md:w-80 max-w-full h-auto rounded-xl drop-shadow-lg group-hover:-translate-y-2 transition-transform duration-500"> </div> <div class="w-full md:w-1/2 text-center md:text-left"> <h3 class="text-2xl font-bold mb-3 text-gray-900">Dedicated Resources</h3> <p class="text-gray-600 text-base leading-relaxed">Receive guaranteed CPU, RAM, and storage for reliable performance, even during periods of high traffic.</p> </div> </div> <!-- Card 2: Full Root Access (Middle Left) --> <div class="border border-gray-200 rounded-3xl p-8 flex flex-col hover:border-primary/30 transition-colors group overflow-hidden"> <div class="flex-grow flex justify-center items-center w-full mb-6 relative h-48"> <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] to-transparent"></div> <div class="vps-benefits-terminal bg-white border border-gray-200 w-full max-w-[280px] rounded-xl shadow-2xl overflow-hidden text-left relative z-10 group-hover:scale-105 transition-transform duration-500"> <div class="/80 px-4 py-2.5 flex items-center gap-2 /50"> <i class="fas fa-terminal text-gray-600 text-xs"></i> <span class="text-[10px] text-gray-600 font-medium">root@server:~</span> </div> <div class="p-4 text-xs font-mono text-primary leading-relaxed"> <div class="text-gray-500 mb-2">Login successful.</div> <div class="flex gap-2"><span class="text-primary">root@server:~#</span> <span class="text-gray-900">sudo apt update</span></div> <div class="text-gray-600 mt-1"><i class="fas fa-check text-primary mr-1"></i> Packages updated</div> <div class="flex gap-2 mt-2"><span class="text-primary">root@server:~#</span> <span class="text-gray-900">systemctl restart</span></div> <div class="flex items-center gap-1 mt-1"><div class="w-2 h-4 bg-primary animate-pulse"></div></div> </div> </div> </div> <div class="text-center mt-auto"> <h3 class="text-xl font-bold mb-3 text-gray-900">Full Root Access</h3> <p class="text-gray-600 text-sm leading-relaxed">Install custom software, configure server settings, and manage your VPS with complete administrative control.</p> </div> </div> <!-- Card 3: Secure Server Isolation (Middle Right) --> <div class="border border-gray-200 rounded-3xl p-8 flex flex-col hover:border-primary/30 transition-colors group"> <div class="flex-grow flex items-center justify-center w-full mb-6"> <img src="{{ asset('images/Secure Server Isolation.webp') }}" alt="Secure Server Isolation" class="w-40 md:w-56 h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500"> </div> <div class="text-center mt-auto"> <h3 class="text-xl font-bold mb-3 text-gray-900">Secure Server Isolation</h3> <p class="text-gray-600 text-sm leading-relaxed">Every virtual machine runs independently through a hypervisor, helping improve security and workload isolation.</p> </div> </div> <!-- Card 4: Flexible OS (Bottom, Full Width) --> <div class="md:col-span-2 border border-gray-200 rounded-3xl p-8 flex flex-col md:flex-row items-center gap-8 hover:border-primary/30 transition-colors group"> <div class="w-full md:w-1/2 text-center md:text-left order-2 md:order-1"> <h3 class="text-2xl font-bold mb-3 text-gray-900">Flexible OS</h3> <p class="text-gray-600 text-base leading-relaxed">Choose from popular Linux VPS distributions or Windows VPS to match your application requirements.</p> </div> <div class="w-full md:w-1/2 flex items-center justify-center order-1 md:order-2"> <img src="{{ asset('images/flexible OS.webp') }}" alt="Flexible OS" class="w-40 md:w-56 h-auto rounded-xl drop-shadow-lg group-hover:scale-105 transition-transform duration-500"> </div> </div> </div> </div> </section> <!-- 6. Why Choose CloudCareHost (Hostinger-style Expanding Red Showcase) -->
<section class="bg-white py-8 lg:py-12 !pt-8 relative z-10">
    <div class="container max-w-screen-xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-10">
            <div class="lg:col-span-7 text-center lg:text-left">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 font-poppins text-gray-900">Why Choose CloudCareHost VPS?</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto lg:mx-0">CloudCareHost VPS combines dedicated resources, modern hardware, and expert support to deliver a hosting environment built for ultimate performance and reliability.</p>
            </div>
            <div class="lg:col-span-5 relative flex items-center justify-center">
                <img src="{{ asset('images/why-choose-cloudcarehost-vps.webp') }}" alt="Why Choose CloudCareHost VPS: High Performance, Reliability and Enterprise Hardware" width="800" height="600" class="relative z-10 w-full h-auto max-w-sm drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async">
            </div>
        </div>

        <div class="cch-expand-row cch-expand-row--5" data-expand-row>
            <!-- Item 1 -->
            <article class="cch-expand-card group" tabindex="0">
                <div class="cch-expand-top">
                    <span class="cch-expand-pill" aria-hidden="true">Resources</span>
                </div>
                <div class="cch-expand-body">
                    <div class="cch-expand-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/></svg>
                    </div>
                    <h3 class="font-poppins">Dedicated CPU &amp; RAM</h3>
                    <p>Your VPS is allocated dedicated processing power and memory, ensuring consistent performance without competing for resources with other users.</p>
                </div>
                <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-microchip"></i></span>
            </article>

            <!-- Item 2 -->
            <article class="cch-expand-card group" tabindex="0">
                <div class="cch-expand-top">
                    <span class="cch-expand-pill" aria-hidden="true">Storage</span>
                </div>
                <div class="cch-expand-body">
                    <div class="cch-expand-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z"/></svg>
                    </div>
                    <h3 class="font-poppins">High-Speed NVMe SSD</h3>
                    <p>Enterprise NVMe storage reduces data access times significantly, helping your websites, applications, and databases respond much faster.</p>
                </div>
                <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-bolt"></i></span>
            </article>

            <!-- Item 3 -->
            <article class="cch-expand-card is-active group" tabindex="0">
                <div class="cch-expand-top">
                    <span class="cch-expand-pill" aria-hidden="true">Security</span>
                </div>
                <div class="cch-expand-body">
                    <div class="cch-expand-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-6"/></svg>
                    </div>
                    <h3 class="font-poppins">Enterprise Security &amp; DDoS</h3>
                    <p>Built-in security measures and network-level DDoS mitigation protect your server from common online threats automatically.</p>
                </div>
                <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
            </article>

            <!-- Item 4 -->
            <article class="cch-expand-card group" tabindex="0">
                <div class="cch-expand-top">
                    <span class="cch-expand-pill" aria-hidden="true">Deployment</span>
                </div>
                <div class="cch-expand-body">
                    <div class="cch-expand-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 5c3-3 7-3 7-3s0 4-3 7l-6 6-5-5 7-5Z"/><path d="m7 10-4 1-1 5 6-2m4 1-2 6 5-1 1-4M5 17l-3 5 5-3"/><circle cx="16" cy="7" r="1"/></svg>
                    </div>
                    <h3 class="font-poppins">Instant Deployment</h3>
                    <p>Launch your server in minutes and easily scale up your computing resources whenever your business requirements grow.</p>
                </div>
                <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-rocket"></i></span>
            </article>

            <!-- Item 5 -->
            <article class="cch-expand-card group" tabindex="0">
                <div class="cch-expand-top">
                    <span class="cch-expand-pill" aria-hidden="true">Control</span>
                </div>
                <div class="cch-expand-body">
                    <div class="cch-expand-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg>
                    </div>
                    <h3 class="font-poppins">Full Root Access</h3>
                    <p>Manage your VPS on your terms. Install preferred software, configure services, and completely customize the server environment.</p>
                </div>
                <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-terminal"></i></span>
            </article>
        </div>
    </div>
</section> <!-- 7. How Does VPS Work (Compact Connected Flow) -->
<style>
    .vps-flow { padding: 2.5rem 0; background: #fff; }
    .vps-flow-heading { max-width: 680px; margin: 0 auto 2rem; text-align: center; }
    .vps-flow-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1rem; margin: 0; padding: 0; list-style: none; }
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
        <ol class="vps-flow-grid">
            <li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="7" rx="2"/><rect x="4" y="14" width="16" height="7" rx="2"/><path d="M8 6.5h.01M8 17.5h.01M12 6.5h4m-4 11h4"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">01</span>
                </div>
                <h3>Physical hardware</h3>
                <p>Enterprise hardware supplies the CPU, memory, and fast NVMe storage that power your VPS.</p>
            </li>
            <li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">02</span>
                </div>
                <h3>KVM virtualization</h3>
                <p>A hypervisor divides the physical server into separate, securely isolated virtual machines.</p>
            </li>
            <li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4M7 8h4m-4 4h8"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">03</span>
                </div>
                <h3>Your own VPS</h3>
                <p>Your virtual server receives dedicated resources and runs its own operating system.</p>
            </li>
            <li class="vps-flow-step">
                <div class="vps-flow-top">
                    <span class="vps-flow-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/></svg></span>
                    <span class="vps-flow-number" aria-hidden="true">04</span>
                </div>
                <h3>Complete control</h3>
                <p>Use root access to install apps, configure services, and scale resources as your needs grow.</p>
            </li>
        </ol>
        <div class="vps-flow-summary" aria-label="VPS benefits">
            <span>Isolated environment</span><span>Dedicated CPU & RAM</span><span>Full root access</span>
        </div>
    </div>
</section>
<!-- 8. Signs It's Time to Upgrade (Grid with distinct borders) --> <section class="bg-white py-8 lg:py-12 !pt-8 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <h2 class="text-3xl font-bold mb-4 text-center font-poppins text-gray-900">Signs It's Time to Upgrade to VPS Hosting</h2> <p class="text-center text-gray-600 max-w-3xl mx-auto mb-12">As your website or application grows, shared hosting may no longer provide the performance, flexibility, or control you need. Upgrading to a VPS gives you dedicated resources and greater stability.</p> <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-tachometer-alt"></i></div> <h4 class="font-bold text-gray-900 mb-2">Your Website Loads Slowly</h4> <p class="text-gray-500 text-sm">Growing traffic or resource-intensive applications can affect performance on shared hosting.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-chart-line"></i></div> <h4 class="font-bold text-gray-900 mb-2">Your Traffic Is Increasing</h4> <p class="text-gray-500 text-sm">A VPS provides dedicated CPU and RAM to handle more visitors without compromising speed.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-key"></i></div> <h4 class="font-bold text-gray-900 mb-2">You Need Full Root Access</h4> <p class="text-gray-500 text-sm">Install custom software, configure server settings, and manage your environment with complete administrative control.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-cogs"></i></div> <h4 class="font-bold text-gray-900 mb-2">Special Requirements</h4> <p class="text-gray-500 text-sm">Run custom frameworks, development tools, or software that shared hosting doesn't support.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-shopping-cart"></i></div> <h4 class="font-bold text-gray-900 mb-2">You Manage an Online Store</h4> <p class="text-gray-500 text-sm">eCommerce websites require reliable performance, security, and consistent uptime to deliver a smooth shopping experience.</p> </div> <div class="border border-gray-200 p-6 rounded-xl hover:border-primary/50 transition-colors hover-lift"> <div class="w-12 h-12 rounded-full flex items-center justify-center mb-4 text-primary"><i class="fas fa-shield-alt"></i></div> <h4 class="font-bold text-gray-900 mb-2">Security Is a Higher Priority</h4> <p class="text-gray-500 text-sm">An isolated VPS environment helps reduce risks while giving you greater control over security configurations.</p> </div> </div> </div> </section> <!-- 9. Who Should Use VPS (Marquee / Pill Tags layout) --> <section class="bg-white py-12 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <div class="flex flex-col md:flex-row items-center gap-8"> <div class="md:w-1/3"> <h2 class="text-2xl font-bold font-poppins text-gray-900">Who Should Use VPS Hosting?</h2> <p class="text-gray-500 text-sm mt-2">A practical choice for individuals and businesses that need greater flexibility, stronger performance, and more control.</p> </div> <div class="w-full md:w-2/3 grid grid-cols-2 md:flex md:flex-wrap gap-3"> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">Business Websites</span><span class="text-xs text-gray-600">Consistent performance</span></div> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">Agencies & Developers</span><span class="text-xs text-gray-600">Custom environments</span></div> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">High-Traffic Websites</span><span class="text-xs text-gray-600">Handle more visitors</span></div> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">eCommerce Stores</span><span class="text-xs text-gray-600">Speed and stability</span></div> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">SaaS Applications</span><span class="text-xs text-gray-600">Scale on demand</span></div> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">Game Servers</span><span class="text-xs text-gray-600">Low latency uptime</span></div> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">Enterprise Apps</span><span class="text-xs text-gray-600">Strong isolation</span></div> <div class="min-w-0 bg-white px-3 md:px-4 py-3 md:py-2 rounded-lg border border-gray-200"><span class="font-bold text-primary text-sm block">AI & LLM Workloads</span><span class="text-xs text-gray-600">Flexible resources</span></div> </div> </div> </div> </section> <!-- 10. Benefits of VPS Hosting (Image + List) --> <section class="bg-white py-10 lg:py-20 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mt-12 lg:mt-0"> <div> <h2 class="text-3xl font-bold mb-4 font-poppins text-gray-900">Benefits of VPS Hosting</h2> <p class="text-gray-600 mb-8">A VPS gives you more than additional server resources. It gives you the freedom to run your workloads in an environment built around performance, flexibility, and control.</p> <ul class="feature-list text-gray-700 space-y-4"> <li><strong class="text-gray-900">Better Performance:</strong> Operate more smoothly without competing with other users.</li> <li><strong class="text-gray-900">Dedicated Resources:</strong> Allocated CPU, memory, and storage remain reserved for you.</li> <li><strong class="text-gray-900">Improved Security:</strong> Isolated environment reduces the risk from neighbouring servers.</li> <li><strong class="text-gray-900">Easy Scalability:</strong> Increase resources whenever your requirements change seamlessly.</li> <li><strong class="text-gray-900">Full Root Access:</strong> Install applications and customize settings as needed.</li> <li><strong class="text-gray-900">Custom Configurations:</strong> Create an environment that suits your specific applications.</li> <li><strong class="text-gray-900">High Availability:</strong> Reliable infrastructure keeps your websites accessible.</li> <li><strong class="text-gray-900">Faster Loading:</strong> NVMe storage contributes to quicker response times.</li> </ul> </div> <!-- Image 2 needed per instructions --> <div class="relative flex justify-center"> <div class="absolute inset-0 bg-primary-hover/10 blur-[100px] rounded-full"></div> <img src="{{ asset('images/benefits-of-vps.webp') }}" alt="Benefits of VPS Hosting: Better Performance, Dedicated Resources, Scalability, and Root Access" width="800" height="600" class="relative z-10 w-full h-auto max-w-md drop-shadow-[0_18px_40px_rgba(15,23,42,0.12)] hover:-translate-y-2 transition-transform duration-500" loading="lazy" decoding="async"> </div> </div> </section> <!-- 11. How to Choose & VPS vs Shared (Card blocks & Table) --> <section class="bg-white py-8 lg:py-12 !pt-8 relative z-10"> <div class="container max-w-screen-xl mx-auto px-4"> <div class="mb-20"> <h2 class="text-3xl font-bold mb-4 text-center font-poppins text-gray-900">How to Choose the Right VPS Plan</h2> <p class="text-center text-gray-600 max-w-3xl mx-auto mb-10">The best option depends on the applications you run, the amount of traffic you receive, and how much flexibility you expect to need in the future.</p> <div class="grid grid-cols-1 md:grid-cols-3 gap-6"> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">CPU Requirements</h4> <p class="text-gray-500 text-sm">High traffic volumes and resource-intensive applications require additional CPU cores.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">RAM Allocation</h4> <p class="text-gray-500 text-sm">Larger applications, multiple websites, and database-driven platforms benefit from additional RAM.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Storage Capacity</h4> <p class="text-gray-500 text-sm">Consider website size and databases. NVMe storage is preferred for faster read/write speeds.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Bandwidth</h4> <p class="text-gray-500 text-sm">Select a plan that aligns with expected traffic levels to maintain a smooth user experience.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Managed or Unmanaged</h4> <p class="text-gray-500 text-sm">Managed for maintenance help; Unmanaged for full control and experienced admins.</p> </div> <div class="/50 p-6 border-l-2 border-primary rounded-r-lg"> <h4 class="font-bold text-gray-900 mb-1">Linux or Windows</h4> <p class="text-gray-500 text-sm">Linux for web servers and open-source; Windows for Microsoft technology stacks.</p> </div> </div> </div> <!-- VS Table --> <div class="/30 border border-gray-200 rounded-2xl overflow-hidden p-1"> <div class="bg-white p-8 md:p-10 rounded-xl"> <h2 class="text-2xl font-bold mb-4 font-poppins text-center text-gray-900">VPS Hosting vs Shared Hosting</h2> <p class="text-center text-gray-500 max-w-2xl mx-auto mb-10 text-sm">Shared hosting works well for smaller websites, while VPS hosting is better suited for growing businesses.</p> <div class="overflow-x-auto"> <table class="w-full text-left border-collapse min-w-[600px]"> <thead> <tr> <th class="py-3 px-4 font-bold text-sm text-gray-600 w-1/4 border-b border-gray-300">Feature</th> <th class="py-3 px-4 font-bold text-sm text-gray-600 w-3/8 border-b border-gray-300">Shared Hosting</th> <th class="py-3 px-4 font-bold text-sm text-primary w-3/8 border-b border-primary/30 bg-white">VPS Hosting</th> </tr> </thead> <tbody class="divide-y divide-gray-200"> <tr> <td class="py-4 px-4 font-medium text-gray-900 text-sm">Resource Allocation</td> <td class="py-4 px-4 text-gray-500 text-sm">Shared among multiple users on the same server.</td> <td class="py-4 px-4 text-gray-700 text-sm bg-white">Allocated specifically to your VPS.</td> </tr> <tr> <td class="py-4 px-4 font-medium text-gray-900 text-sm">Performance</td> <td class="py-4 px-4 text-gray-500 text-sm">Can vary depending on activity of neighbouring accounts.</td> <td class="py-4 px-4 text-gray-700 text-sm bg-white">Consistent performance, reserved workloads.</td> </tr> <tr> <td class="py-4 px-4 font-medium text-gray-900 text-sm">Root Access</td> <td class="py-4 px-4 text-gray-500 text-sm">Administrative access is not available.</td> <td class="py-4 px-4 text-gray-700 text-sm bg-white">Full root access for complete control.</td> </tr> <tr> <td class="py-4 px-4 font-medium text-gray-900 text-sm">Security</td> <td class="py-4 px-4 text-gray-500 text-sm">Multiple websites share the same environment.</td> <td class="py-4 px-4 text-gray-700 text-sm bg-white">Isolated virtual environment.</td> </tr> <tr> <td class="py-4 px-4 font-medium text-gray-900 text-sm">Customization</td> <td class="py-4 px-4 text-gray-500 text-sm">Server settings and software installations are limited.</td> <td class="py-4 px-4 text-gray-700 text-sm bg-white">Install applications and modify configurations freely.</td> </tr> </tbody> </table> </div> </div> </div> </div> </section> <!-- 12. Infrastructure & Security (Block colors) --> <section class="bg-white py-8 lg:py-12 !pt-8 relative z-10 overflow-hidden"> <div aria-hidden="true" class="pointer-events-none absolute inset-0"><div class="absolute top-10 left-[15%] w-80 h-80 rounded-full bg-sky-200/40 blur-3xl"></div><div class="absolute bottom-0 right-[12%] w-80 h-80 rounded-full bg-blue-200/30 blur-3xl"></div></div> <div class="container max-w-screen-xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-8 relative"> <div class="bg-white/70 backdrop-blur-xl border border-white/80 ring-1 ring-slate-900/5 shadow-[0_8px_32px_rgba(15,23,42,0.07)] p-8 md:p-12 rounded-3xl hover:shadow-[0_16px_40px_rgba(14,165,233,0.12)] transition-shadow"> <h2 class="text-2xl font-bold mb-4 font-poppins text-gray-900">High-Performance Infrastructure</h2> <p class="text-gray-500 mb-8 text-sm leading-relaxed">Modern hardware, dependable networking, and enterprise-grade technologies designed for stability, speed, and long-term growth.</p> <div class="space-y-5"> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-server"></i></div><div><h4 class="text-gray-900 text-sm font-bold">NVMe SSD Storage</h4><p class="text-gray-500 text-xs">Improves data access speeds and reduces latency.</p></div></div> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-microchip"></i></div><div><h4 class="text-gray-900 text-sm font-bold">AMD EPYC & Intel Xeon</h4><p class="text-gray-500 text-xs">Computing power for complex applications and traffic.</p></div></div> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-layer-group"></i></div><div><h4 class="text-gray-900 text-sm font-bold">KVM Virtualization</h4><p class="text-gray-500 text-xs">Fully isolated virtual environments for independent VPS functions.</p></div></div> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-network-wired"></i></div><div><h4 class="text-gray-900 text-sm font-bold">Redundant Network & RAID</h4><p class="text-gray-500 text-xs">Multiple connections and RAID protect data redundancy.</p></div></div> </div> </div> <div class="bg-white/70 backdrop-blur-xl border border-white/80 ring-1 ring-slate-900/5 shadow-[0_8px_32px_rgba(15,23,42,0.07)] p-8 md:p-12 rounded-3xl hover:shadow-[0_16px_40px_rgba(14,165,233,0.12)] transition-shadow relative overflow-hidden"> <div class="absolute -right-10 -bottom-10 opacity-10 text-[15rem] text-primary pointer-events-none"><i class="fas fa-shield-alt"></i></div> <h2 class="text-2xl font-bold mb-4 font-poppins text-gray-900 relative z-10">Advanced Security Features</h2> <p class="text-gray-600 mb-8 text-sm leading-relaxed relative z-10">Every layer works together to protect your applications and data from potential threats while maintaining reliable performance.</p> <div class="space-y-5 relative z-10"> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-shield-virus"></i></div><div><h4 class="text-gray-900 text-sm font-bold">DDoS & Firewall Protection</h4><p class="text-gray-600 text-xs">Filters suspicious activity and controls incoming/outgoing traffic.</p></div></div> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-bug"></i></div><div><h4 class="text-gray-900 text-sm font-bold">Malware Protection</h4><p class="text-gray-600 text-xs">Regular security scans help detect harmful files and vulnerabilities.</p></div></div> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-history"></i></div><div><h4 class="text-gray-900 text-sm font-bold">Automated Backups</h4><p class="text-gray-600 text-xs">Ensure files can be restored and create quick rollback points.</p></div></div> <div class="flex gap-4"><div class="text-primary"><i class="fas fa-lock"></i></div><div><h4 class="text-gray-900 text-sm font-bold">SSL & Access Management</h4><p class="text-gray-600 text-xs">Encrypt connections and utilize granular controls and monitoring.</p></div></div> </div> </div> </div> </section> @include('partials.os-control-panels') @include('partials.free-website-migration', ['showCustomConfig' => true])

@include('partials.global-datacenters-contact')

<!-- 16. Testimonials (Row of cards) --> @include('partials.customer-testimonials')
 <!-- 17. FAQ Section (Minimal Accordion) --> <section class="bg-white py-10 lg:py-20 relative z-10"> <div class="max-w-3xl mx-auto px-4"> <h2 class="text-3xl font-bold mb-10 text-center font-poppins text-gray-900">Frequently Asked Questions</h2> <div class="space-y-3"> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> What is VPS hosting? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users.</div> </div> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> Is VPS hosting better than shared hosting? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting.</div> </div> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> What can I host on a VPS? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads.</div> </div> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> What is the difference between Linux VPS and Windows VPS? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run.</div> </div> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> Does VPS hosting include root access? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions.</div> </div> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> Can I upgrade my VPS resources later? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change.</div> </div> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> Is VPS hosting secure? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting.</div> </div> <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden"> <button class="faq-toggle w-full px-6 py-4 text-left font-bold text-gray-900 flex justify-between items-center focus:outline-none hover:bg-white transition-colors"> Does CloudCareHost provide migration assistance? <i class="fas fa-chevron-down text-primary transition-transform duration-300"></i> </button> <div class="faq-content hidden px-6 pb-4 text-gray-600 text-sm">Yes. Our team assists with website, database, and server migrations to help simplify the transition process.</div> </div> </div> <div class="text-center mt-12"> <p class="text-gray-500 text-sm italic">No matter the size of your project, VPS hosting gives you the space, flexibility, and control to grow without the limitations of traditional shared hosting.</p> </div> </div> </section> <!-- Schema Markup --> @push('schema') <script type="application/ld+json"> { "@@context": "https://schema.org", "@@type": "FAQPage", "mainEntity": [ { "@@type": "Question", "name": "What is VPS hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users." } }, { "@@type": "Question", "name": "Is VPS hosting better than shared hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting." } }, { "@@type": "Question", "name": "What can I host on a VPS?", "acceptedAnswer": { "@@type": "Answer", "text": "A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads." } }, { "@@type": "Question", "name": "What is the difference between Linux VPS and Windows VPS?", "acceptedAnswer": { "@@type": "Answer", "text": "A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run." } }, { "@@type": "Question", "name": "Does VPS hosting include root access?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions." } }, { "@@type": "Question", "name": "Can I upgrade my VPS resources later?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change." } }, { "@@type": "Question", "name": "Is VPS hosting secure?", "acceptedAnswer": { "@@type": "Answer", "text": "A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting." } }, { "@@type": "Question", "name": "Does CloudCareHost provide migration assistance?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. Our team assists with website, database, and server migrations to help simplify the transition process." } } ] } </script> @endpush <!-- Script for Dynamic Pricing & FAQs --> <script>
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
