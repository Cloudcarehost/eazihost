@php
$startingPrice = null;
$originalStartingPrice = null;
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
        $discount = $plan->usd_discounted_monthly ?? 0;
    }
    if ($price !== null && ($startingPrice === null || $price < $startingPrice)) {
        $startingPrice = $price;
        $originalStartingPrice = isset($plan->usd_monthly) && $plan->usd_monthly > $price ? (float) $plan->usd_monthly : null;
        $maxDiscount = $discount;
        $currencyPrefix = $plan->usd_prefix ?? '$';
    }
}
@endphp

<x-hosting-layout title="Start Your Own Web Hosting Business with Reseller Hosting" description="Launch a white-label hosting business with WHM, cPanel, scalable resources, and EaziHost infrastructure behind your brand.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Reseller Hosting | Launch Your Own Hosting Business')
@section('meta_description', 'Start your own hosting business with powerful reseller hosting. Sell hosting under your brand, manage clients with ease & grow recurring revenue.')
@section('meta_keywords', 'reseller hosting, white label reseller hosting, start hosting business, WHM cPanel reseller, sell web hosting, EaziHost reseller')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            White-Label Reseller Hosting
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Build Your <span class="ho-ai-gradient-strong font-bold">Hosting Business</span> with Reseller Hosting
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Sell hosting under your own brand with WHM &amp; cPanel, custom pricing packages, private nameservers, and dependable EaziHost infrastructure managing the hardware behind the scenes.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>100% White-Label Brand</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>WHM + Client cPanel</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Free SSL &amp; Daily Backups</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>24/7 Infrastructure Support</span>
            </li>
          </ul>

          @if($startingPrice !== null)
          <div data-hosting-starting-price="true" class="flex flex-wrap items-center gap-x-3 gap-y-2 pt-1">
            <span class="text-sm font-medium text-[#555555]">Starting from</span>
            @if($originalStartingPrice !== null)
              <span class="text-sm text-[#757575] line-through">{!! $currencyPrefix !!}{{ number_format($originalStartingPrice, 2) }}</span>
            @endif
            <div class="hero-price-container flex items-baseline gap-0.5">
              <span class="hero-currency text-2xl sm:text-3xl font-bold text-[#262626]">{!! $currencyPrefix !!}</span><span class="hero-price text-2xl sm:text-3xl font-bold text-[#262626]" data-starting-price-amount>{{ number_format($startingPrice, 2) }}</span><span class="text-sm font-medium text-[#555555]">/mo</span>
            </div>
            <div class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center gap-1" data-starting-price-saving>
              Save <span class="hero-discount-percent">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%
            </div>
          </div>
          @endif

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="#plansData" class="ho-btn-lime">View Reseller Plans</a>
            <a href="#white-label" class="ho-btn-ghost">How White-Label Works</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                WHM Multi-Account Console
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                Custom Branding Ready
              </div>
            </div>

            <div class="relative z-10 bg-white/90 rounded-2xl p-2 sm:p-3 border border-[rgba(32,32,32,0.06)]">
              <img src="{{ asset('images/home/eh-hero-laptop-light.jpg') }}"
                   alt="EaziHost white-label WHM reseller hosting platform"
                   class="w-full h-auto rounded-xl object-cover" loading="eager" decoding="async" fetchpriority="high" />
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- 2. COMPACT TRUST STRIP --}}
  <section class="bg-[#f7f7f7] border-y border-[rgba(32,32,32,0.06)] py-5">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-sm font-semibold text-[#262626]">
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-tag text-[#3e6b03]"></i><span>White-Label Control</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-users-cog text-[#3e6b03]"></i><span>Isolated cPanel Accounts</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-bolt text-[#3e6b03]"></i><span>NVMe SSD Infrastructure</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-headset text-[#3e6b03]"></i><span>24/7 Partner Support</span></div>
      </div>
    </div>
  </section>

  {{-- 3. PLANS & PRICING SECTION --}}
  <section id="plansData" class="ho-plans-section py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Reseller Hosting Plans</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Choose the Right Reseller Hosting Plan for Your Business</h2>
        <p class="text-base sm:text-lg text-[#555555]">Create custom hosting packages, isolate client websites cleanly, and scale resources as your client roster grows.</p>
      </div>

      <div id="plans" class="flex justify-center mb-12">
        <div class="billing-toggle-dark flex flex-wrap justify-center p-1.5 gap-1.5 max-w-full">
          @include('components.billing-cycle-buttons')
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($data as $plan)
        <div class="plan-card flex flex-col relative h-full" data-plan="{{ $plan->slug2 ?? '' }}">
          @if(!empty($plan->is_featured) && !empty($plan->badge_text))
          <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
            <span class="text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-md">{{ $plan->badge_text }}</span>
          </div>
          @endif
          <h3 class="mb-2">{{ $plan->name }}</h3>
          <div class="plan-price-row">
            <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}" data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}" data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}" data-triennially="{{ $plan->usd_triennially ?? 0 }}" data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}</span><span class="plan-price-suffix">/mo</span>
          </div>
          <div class="discount-badge hidden">Save <span class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%</div>
          <p class="plan-total" data-monthly="Billed monthly" data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_annually ?? 0 }} billed yearly" data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_biennially ?? 0 }} billed every 2 years" data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_triennially ?? 0 }} billed every 3 years">Billed monthly</p>
          <div class="original-price" data-monthly="" data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 12, 2) : 0; @endphp" data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 24, 2) : 0; @endphp" data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}@php echo isset($plan->usd_monthly) ? number_format($plan->usd_monthly * 36, 2) : 0; @endphp"></div>
          <ul class="text-left space-y-3 mb-8 flex-1">
            @php
              $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
            @endphp
            @if(is_array($features))
              @foreach($features as $feature)
              <li class="flex items-start gap-2.5"><i class="fas fa-check mt-1 shrink-0"></i><span>{{ $feature }}</span></li>
              @endforeach
            @endif
          </ul>
          <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="plan-select-link w-full inline-flex items-center justify-center">Select Plan</a>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 4. WHITE-LABEL & WHM/CPANEL BENTO GRID --}}
  <section id="white-label" class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-8">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">White-Label Hosting</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Build Your Own Hosting Brand Without Managing Servers</h2>
        <p class="text-base sm:text-lg text-[#555555]">You set the pricing, create packages, and manage customer relationships while EaziHost operates the server infrastructure.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="ho-bento-blue p-8 lg:p-10 flex flex-col justify-between gap-6">
          <div>
            <h3 class="text-2xl font-medium text-[#262626] mb-3">What White-Label Helps You Control</h3>
            <p class="text-sm text-[#555555] leading-relaxed mb-5">Sell recurring hosting packages under your agency or studio name with private nameservers and tailored account quotas.</p>
            <div class="grid grid-cols-2 gap-2.5 text-xs sm:text-sm font-semibold text-[#262626]">
              <div class="bg-white rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Custom Packages &amp; Pricing</div>
              <div class="bg-white rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Private Nameservers</div>
              <div class="bg-white rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Client Branded Panels</div>
              <div class="bg-white rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Recurring Agency Revenue</div>
            </div>
          </div>
          <img src="{{ asset('images/home/eh-cloud-studio-light.jpg') }}" alt="White-label reseller resource allocation" class="w-full rounded-2xl object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
        </div>

        <div class="bg-white rounded-3xl p-8 lg:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between gap-6">
          <div>
            <h3 class="text-2xl font-medium text-[#262626] mb-3">Manage Clients Smoothly with WHM &amp; cPanel</h3>
            <p class="text-sm text-[#555555] leading-relaxed mb-5">Provision new customer accounts, suspend/unsuspend accounts, set resource limits in WHM, and hand every client their own intuitive cPanel.</p>
          </div>
          <img src="{{ asset('images/home/eh-builder-audio-dark.jpg') }}" alt="WHM client account management dashboard" class="w-full rounded-2xl object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
        </div>
      </div>
    </div>
  </section>

  {{-- 5. DARK SHOWCASE: 5 STEPS + WHO SHOULD USE RESELLER --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-14">
      <div class="max-w-2xl">
        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Launch Roadmap</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium leading-tight mb-3">Start Your Hosting Business in 5 Simple Steps</h2>
        <p class="text-base text-neutral-300">Zero hardware investment or datacenter contracts required.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach([
          ['01', 'Pick Your Plan', 'Select storage, bandwidth, and account allocation.'],
          ['02', 'Configure Branding', 'Set private nameservers and business identity.'],
          ['03', 'Create Packages', 'Define custom tiers and pricing inside WHM.'],
          ['04', 'Onboard Clients', 'Spin up isolated cPanel accounts in seconds.'],
          ['05', 'Scale Revenue', 'Upgrade reseller capacity seamlessly anytime.']
        ] as $step)
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
          <span class="inline-block px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-4">{{ $step[0] }}</span>
          <h3 class="text-lg font-medium mb-2">{{ $step[1] }}</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $step[2] }}</p>
        </div>
        @endforeach
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
          ['Web Agencies', 'Bundle hosting cleanly with design, maintenance, and SEO retainers.'],
          ['Freelance Developers', 'Host every client project on separate, isolated cPanel accounts.'],
          ['Hosting Startups', 'Enter the web hosting market under your brand without managing bare metal.'],
          ['Consultants & IT Teams', 'Centralize multi-site client billing and access controls in WHM.']
        ] as $who)
        <div class="bg-[#151515] border border-white/10 rounded-2xl p-6">
          <h4 class="text-base font-medium text-white mb-1.5">{{ $who[0] }}</h4>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $who[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 6. MIGRATION + SUPPORT + COMPARISON --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Smooth Onboarding</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Migrate Existing Client Accounts</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Moving multiple cPanel client websites from another host? Our team helps plan and transfer accounts safely with minimal disruption.</p>
          <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="Reseller account migration support" class="w-full max-w-[360px] mx-auto rounded-2xl mb-6 object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
        </div>
        <a href="{{ route('contact') }}" class="ho-btn-lime w-fit">Plan Reseller Migration</a>
      </div>

      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">24/7 Partner Support</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Support When You Are the Host</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">We maintain uptime, security hardening, hardware, and server infrastructure 24/7 while keeping your brand front and center.</p>
          <img src="{{ asset('images/home/ho-support-portrait.jpg') }}" alt="EaziHost reseller partner support team" class="w-full max-w-[340px] h-56 mx-auto rounded-2xl mb-6 object-cover object-top" loading="lazy" />
        </div>
        <div class="flex flex-wrap gap-3">
          <a href="{{ route('contact') }}" class="ho-btn-lime">Contact Team</a>
          <a href="{{ route('knowledge-base') }}" class="ho-btn-ghost">Knowledge Base</a>
        </div>
      </div>
    </div>
  </section>

  {{-- 7. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Answers about white-label branding, WHM/cPanel management, upgrades, and reseller migrations.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Speak With Sales</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['What is reseller hosting?', 'Reseller hosting lets you purchase hosting resources from a hosting provider and sell them to your own customers under your brand. You can create hosting packages, manage client accounts, and set your own pricing.'],
            ['Can I start my own hosting business with reseller hosting?', 'Yes. Reseller hosting provides the hosting infrastructure and management tools you need to start offering web hosting services without building your own server infrastructure.'],
            ['Can I sell hosting under my own brand?', 'Yes. With white-label reseller hosting, you can offer hosting under your own business name and create your own packages, pricing, and customer experience.'],
            ['Do I need technical knowledge to use reseller hosting?', 'Basic hosting knowledge is helpful, but you do not need advanced server administration skills. WHM helps you manage reseller functions, while cPanel gives your customers an easy way to manage their individual hosting accounts.'],
            ['What is the difference between reseller hosting and shared hosting?', 'Shared hosting is generally designed for hosting your own website, while reseller hosting is designed for managing and selling multiple hosting accounts to customers under your business.'],
            ['Can I create multiple hosting accounts?', 'Yes. Reseller hosting allows you to create separate hosting accounts for your customers and assign them to the hosting packages you have configured.'],
            ['Can I upgrade my reseller hosting plan?', 'Yes. You can upgrade your reseller hosting plan when your business requires additional storage, bandwidth, accounts, or other resources. The available upgrade options depend on your hosting provider.'],
            ['Is reseller hosting suitable for web agencies?', 'Yes. Reseller hosting is well suited to web agencies that manage multiple client websites and want to include hosting as part of their website design, development, maintenance, or digital services.'],
            ['Can I migrate from another reseller hosting provider?', 'Yes. You can migrate eligible websites and hosting accounts from another provider to EaziHost. Our migration team can review your existing setup and help plan the transfer.'],
            ['How do I make money with reseller hosting?', 'You make money by purchasing reseller hosting resources and creating your own hosting packages at prices that support your business model. You can sell hosting directly to customers or bundle it with services such as web design, development, maintenance, and digital marketing.']
          ] as $faq)
          <div class="bg-[#f7f7f7] rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
              <span class="pr-6 text-base">{{ $faq[0] }}</span>
              <i class="fas fa-plus text-xs text-[#262626] transition-transform duration-300 shrink-0"></i>
            </button>
            <div class="faq-content hidden px-6 pb-5 text-sm text-[#555555] leading-relaxed">
              {{ $faq[1] }}
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 8. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="reseller-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>WHITE-LABEL PARTNER PLATFORM</span>
        </div>
        <h2 id="reseller-launch-cta-heading">Launch Your Hosting Brand with EaziHost</h2>
        <p class="launch-cta__subtitle">WHM control, isolated client cPanel accounts, and 24/7 engineering support under your brand.</p>
      </div>
      <div class="launch-cta__services">
        <p>Start with Reseller Hosting or scale with dedicated infrastructure:</p>
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plansData"><span>Reseller Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.dedicated') }}"><span>Dedicated Servers</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.faq-toggle').forEach(btn => {
        btn.addEventListener('click', function () {
            const content = this.nextElementSibling;
            const icon = this.querySelector('i');
            document.querySelectorAll('.faq-content').forEach(c => {
                if (c !== content) c.classList.add('hidden');
            });
            document.querySelectorAll('.faq-toggle i').forEach(i => {
                if (i !== icon) { i.classList.remove('fa-minus', 'rotate-180'); i.classList.add('fa-plus'); }
            });
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                if (icon) { icon.classList.remove('fa-plus'); icon.classList.add('fa-minus', 'rotate-180'); }
            } else {
                content.classList.add('hidden');
                if (icon) { icon.classList.remove('fa-minus', 'rotate-180'); icon.classList.add('fa-plus'); }
            }
        });
    });

    const billingButtons = document.querySelectorAll('.billing-btn');
    const planCards = document.querySelectorAll('.plan-card');

    function updatePrices(period) {
        billingButtons.forEach(btn => {
            const active = btn.dataset.period === period;
            btn.setAttribute('aria-pressed', String(active));
            btn.classList.toggle('bg-primary-hover', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('text-gray-600', !active);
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

            if (!periodPriceStr || periodPriceStr === '' || periodPriceStr === '0') {
                priceEl.textContent = 'N/A';
                if (descEl) descEl.textContent = 'Not offered';
                if (origEl) origEl.classList.add('hidden');
                if (discountBadge) discountBadge.classList.add('hidden');
                return;
            }

            const periodPrice = parseFloat(periodPriceStr);
            const curr = priceEl.dataset.curr || '$';
            const activeButton = Array.from(billingButtons).find(b => b.dataset.period === period);
            const months = period === 'monthly' ? 1 : (Number(activeButton?.dataset.months) || 1);
            const displayPrice = period === 'monthly' ? monthlyPrice : periodPrice / months;

            priceEl.textContent = curr + displayPrice.toFixed(2);
            if (descEl) descEl.textContent = period === 'monthly' ? 'Billed monthly' : `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;

            const normalTotal = monthlyPrice * months;
            const savings = normalTotal > 0 ? ((normalTotal - periodPrice) / normalTotal) * 100 : 0;
            if (period !== 'monthly' && savings > 0.01) {
                if (origEl) { origEl.textContent = `${curr}${normalTotal.toFixed(2)}`; origEl.classList.remove('hidden'); }
                if (discountVal) discountVal.textContent = Math.round(savings);
                if (discountBadge) discountBadge.classList.remove('hidden');
            } else {
                if (origEl) origEl.classList.add('hidden');
                if (discountBadge) discountBadge.classList.add('hidden');
            }
        });
    }

    billingButtons.forEach(btn => btn.addEventListener('click', () => updatePrices(btn.dataset.period)));
    const defaultBtn = document.querySelector('[data-default-billing-cycle="true"]') || billingButtons[0];
    if (defaultBtn) updatePrices(defaultBtn.dataset.period);
});
</script>
@include('hosting.partials.collection-plans')
</x-hosting-layout>
