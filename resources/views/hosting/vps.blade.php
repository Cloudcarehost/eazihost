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

<x-hosting-layout title="VPS Hosting - High Performance Virtual Private Servers" description="Boost performance with our High Availability VPS hosting. NVMe SSDs, root access, DDoS protection, and 24/7 expert support.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Managed VPS Hosting | Cheap, Reliable & Fast')
@section('meta_description', 'Upgrade to cheap, reliable managed VPS hosting with dedicated resources, NVMe storage, strong security & expert support for growing websites.')
@section('meta_keywords', 'vps hosting, managed vps, linux vps, windows vps, nvme vps, scalable vps, EaziHost vps')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            High-Performance Managed VPS
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Managed <span class="ho-ai-gradient-strong font-bold">VPS Hosting</span> for High Performance
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Launch secure, scalable KVM virtual private servers with dedicated CPU and RAM, high-speed NVMe storage, full root access, and 24/7 technical reliability.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>99.9% Guaranteed Uptime</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>High-Speed NVMe Storage</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Full Root Server Access</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>24/7 Expert Technical Support</span>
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
            <a href="#plansData" class="ho-btn-lime">View VPS Plans</a>
            <a href="#vps-comparison" class="ho-btn-ghost">VPS vs Shared</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                KVM Virtualization + Root Access
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                Instant Deployment
              </div>
            </div>

            <div class="relative z-10 overflow-hidden rounded-2xl bg-[#0a0a0a] border border-white/10">
              <img src="{{ asset('images/home/eh-server-dark.jpg') }}"
                   alt="EaziHost managed VPS hosting - high performance virtual private servers"
                   width="800" height="540"
                   class="w-full h-auto object-cover" loading="eager" decoding="async" fetchpriority="high">
            </div>

            <div class="relative z-10 mt-4 grid grid-cols-3 gap-2 text-center">
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Compute</div>
                <div class="text-sm font-bold text-[#262626]">EPYC / Xeon</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Storage</div>
                <div class="text-sm font-bold text-[#262626]">NVMe SSD</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Guarantee</div>
                <div class="text-sm font-bold text-[#262626]">7-Day Refund</div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- 2. COMPACT TRUST STRIP --}}
  <section class="bg-[#f7f7f7] border-y border-[rgba(32,32,32,0.06)] py-5">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm font-semibold text-[#262626]">
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-shield-alt text-[#3e6b03]"></i><span>99.9% Uptime Guarantee</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-undo text-[#3e6b03]"></i><span>7-Day Money-Back Guarantee</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-bolt text-[#3e6b03]"></i><span>Instant VPS Deployment</span></div>
      </div>
    </div>
  </section>

  {{-- 3. PLANS & PRICING SECTION --}}
  <section id="plansData" class="ho-plans-section py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">VPS Hosting Plans</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Choose the Right VPS Plan for Your Workload</h2>
        <p class="text-base sm:text-lg text-[#555555]">Choose a VPS plan that matches your workload today and scales effortlessly as your business grows. Every plan delivers dedicated resources, complete server control, and reliable performance.</p>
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

  {{-- 4. DARK SHOWCASE: WHAT IS VPS & INFRASTRUCTURE / SECURITY --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-6">
          <img src="{{ asset('images/home/eh-server-dark.jpg') }}"
               alt="What is VPS hosting: isolated KVM nodes with dedicated CPU, RAM, and NVMe storage"
               width="800" height="540"
               class="w-full h-auto rounded-3xl object-cover border border-white/10" loading="lazy" decoding="async">
        </div>
        <div class="lg:col-span-6">
          <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4"><i class="fas fa-bolt"></i> The VPS Advantage</span>
          <h2 class="text-3xl md:text-4xl font-medium mb-4 leading-tight">What Is VPS Hosting?</h2>
          <p class="text-neutral-300 text-base sm:text-lg mb-4 leading-relaxed">VPS (Virtual Private Server) hosting uses KVM virtualization to divide a physical server into multiple completely independent virtual servers.</p>
          <p class="text-neutral-400 text-base mb-6 leading-relaxed">Unlike shared hosting, each VPS has its own dedicated CPU, RAM, and NVMe storage, plus full root access. Your server operates in an isolated environment so neighbouring users never impact your workloads.</p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
            <div class="bg-[#171717] border border-white/10 rounded-2xl p-4"><i class="fas fa-check text-[#caf355] mr-2"></i>Dedicated Resources</div>
            <div class="bg-[#171717] border border-white/10 rounded-2xl p-4"><i class="fas fa-check text-[#caf355] mr-2"></i>Full Root Access</div>
            <div class="bg-[#171717] border border-white/10 rounded-2xl p-4"><i class="fas fa-check text-[#caf355] mr-2"></i>Strict KVM Isolation</div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-8">
          <h3 class="text-2xl font-medium mb-3">High-Performance Infrastructure</h3>
          <p class="text-sm text-neutral-400 mb-6">Modern hardware, dependable networking, and enterprise technologies engineered for uptime and speed.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">NVMe SSD Storage</strong><span class="text-xs text-neutral-400">Ultra-low latency read/write access.</span></div>
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">AMD EPYC &amp; Intel Xeon</strong><span class="text-xs text-neutral-400">High core density for heavy apps.</span></div>
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">KVM Virtualization</strong><span class="text-xs text-neutral-400">Guaranteed kernel-level isolation.</span></div>
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">Redundant Network &amp; RAID</strong><span class="text-xs text-neutral-400">Multi-path routing and drive redundancy.</span></div>
          </div>
        </div>

        <div class="bg-[#171717] border border-white/10 rounded-3xl p-8">
          <h3 class="text-2xl font-medium mb-3">Advanced Security Features</h3>
          <p class="text-sm text-neutral-400 mb-6">Defense across network, hypervisor, and backups keeps critical applications safe around the clock.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">DDoS &amp; Firewall Protection</strong><span class="text-xs text-neutral-400">Filters malicious floods automatically.</span></div>
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">Malware Protection</strong><span class="text-xs text-neutral-400">Routine file scanning and hardening.</span></div>
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">Automated Backups</strong><span class="text-xs text-neutral-400">Snapshot rollback points on demand.</span></div>
            <div class="bg-[#222222] rounded-2xl p-4 border border-white/5"><strong class="text-white block mb-1">SSL &amp; Access Controls</strong><span class="text-xs text-neutral-400">Encrypted connections &amp; SSH keys.</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 5. WHY BUSINESSES CHOOSE VPS HOSTING (BENTO GRID) --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Core Advantages</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight">Why Businesses Choose VPS Hosting</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2 ho-bento-blue p-8 lg:p-10 flex flex-col md:flex-row items-center gap-8">
          <div class="w-full md:w-1/2 flex items-center justify-center">
            <img src="{{ asset('images/home/eh-cloud-studio-light.jpg') }}" alt="Dedicated Resources" class="w-full max-w-sm h-auto rounded-2xl object-cover border border-[rgba(32,32,32,0.06)]">
          </div>
          <div class="w-full md:w-1/2 text-center md:text-left">
            <h3 class="text-2xl lg:text-3xl font-medium text-[#262626] mb-3">Dedicated Resources</h3>
            <p class="text-[#555555] text-base leading-relaxed">Receive guaranteed CPU, RAM, and storage for reliable performance, even during periods of high traffic.</p>
          </div>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div class="bg-[#262626] rounded-2xl p-5 font-mono text-xs text-neutral-300 mb-6">
            <div class="text-neutral-500 mb-2 flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-[#caf355]"></span> root@server:~</div>
            <div><span class="text-[#caf355]">root@server:~#</span> sudo apt update</div>
            <div class="text-neutral-400 mt-1"><i class="fas fa-check text-[#caf355] mr-1"></i> Packages updated</div>
            <div class="mt-2"><span class="text-[#caf355]">root@server:~#</span> systemctl restart nginx</div>
          </div>
          <div>
            <h3 class="text-xl font-bold text-[#262626] mb-2">Full Root Access</h3>
            <p class="text-sm text-[#555555] leading-relaxed">Install custom software, configure server settings, and manage your VPS with complete administrative control.</p>
          </div>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div class="flex items-center justify-center mb-6">
            <img src="{{ asset('images/home/ho-bento-protection.jpg') }}" alt="Secure Server Isolation" class="w-full max-w-xs h-40 object-cover rounded-2xl shadow-sm">
          </div>
          <div>
            <h3 class="text-xl font-bold text-[#262626] mb-2">Secure Server Isolation</h3>
            <p class="text-sm text-[#555555] leading-relaxed">Every virtual machine runs independently through a hypervisor, helping improve security and workload isolation.</p>
          </div>
        </div>

        <div class="md:col-span-2 ho-bento-lime p-8 lg:p-10 flex flex-col md:flex-row items-center gap-8">
          <div class="w-full md:w-1/2 text-center md:text-left order-2 md:order-1">
            <h3 class="text-2xl lg:text-3xl font-medium text-[#262626] mb-3">Flexible OS</h3>
            <p class="text-[#555555] text-base leading-relaxed">Choose from popular Linux VPS distributions or Windows VPS to match your application requirements.</p>
          </div>
          <div class="w-full md:w-1/2 flex items-center justify-center order-1 md:order-2">
            <img src="{{ asset('images/nodejs-premium-hero.webp') }}" alt="Flexible OS and stack support" class="w-full max-w-xs h-auto rounded-2xl object-cover shadow-sm">
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 6. WHY CHOOSE EAZIHOST VPS (EXPANDING SHOWCASE) --}}
  <section class="bg-white py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-12">
        <div class="lg:col-span-7 text-center lg:text-left">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Enterprise KVM</span>
          <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] mb-4">Why Choose EaziHost VPS?</h2>
          <p class="text-[#555555] text-base sm:text-lg max-w-2xl mx-auto lg:mx-0">EaziHost VPS combines dedicated resources, modern hardware, and expert support to deliver a hosting environment built for ultimate performance and reliability.</p>
        </div>
        <div class="lg:col-span-5 flex items-center justify-center">
          <img src="{{ asset('images/why-choose-cloudcarehost-vps.webp') }}" alt="Why Choose EaziHost VPS: High Performance, Reliability and Enterprise Hardware" width="800" height="600" class="w-full h-auto max-w-sm rounded-2xl" loading="lazy" decoding="async">
        </div>
      </div>

      <div class="cch-expand-row cch-expand-row--5" data-expand-row>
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
  </section>

  {{-- 7. HOW DOES VPS WORK + SIGNS TO UPGRADE + WHO SHOULD USE VPS --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">

      {{-- 4 Steps Flow --}}
      <div>
        <div class="text-center max-w-2xl mx-auto mb-12">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">How Does VPS Hosting Work?</h2>
          <p class="text-base text-[#555555]">One powerful server. Your own independent environment. Here&apos;s how it comes together.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          @foreach([
            ['01', 'Physical hardware', 'Enterprise hardware supplies the CPU, memory, and fast NVMe storage that power your VPS.'],
            ['02', 'KVM virtualization', 'A hypervisor divides the physical server into separate, securely isolated virtual machines.'],
            ['03', 'Your own VPS', 'Your virtual server receives dedicated resources and runs its own operating system.'],
            ['04', 'Complete control', 'Use root access to install apps, configure services, and scale resources as your needs grow.']
          ] as $step)
          <div class="bg-white rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
            <span class="inline-block px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-4">{{ $step[0] }}</span>
            <h3 class="text-lg font-bold text-[#262626] mb-2">{{ $step[1] }}</h3>
            <p class="text-sm text-[#555555] leading-relaxed">{{ $step[2] }}</p>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Signs to Upgrade --}}
      <div>
        <div class="text-center max-w-3xl mx-auto mb-10">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Signs It&apos;s Time to Upgrade to VPS Hosting</h2>
          <p class="text-base text-[#555555]">Upgrading to a VPS gives growing websites dedicated capacity, stability, and full control.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          @foreach([
            ['Your Website Loads Slowly', 'Growing traffic or resource-intensive applications outgrow shared limits.', 'fa-tachometer-alt'],
            ['Your Traffic Is Increasing', 'Dedicated CPU and RAM absorb more simultaneous visitors smoothly.', 'fa-chart-line'],
            ['You Need Full Root Access', 'Install custom runtimes, Docker containers, and services freely.', 'fa-key'],
            ['Special Requirements', 'Run Node.js, Python, custom stacks, or background queues easily.', 'fa-cogs'],
            ['You Manage an Online Store', 'eCommerce stores rely on low-latency checkouts and predictable uptime.', 'fa-shopping-cart'],
            ['Security Is a Higher Priority', 'Isolated containers reduce cross-account exposure and enforce strict firewalls.', 'fa-shield-alt']
          ] as $sign)
          <div class="bg-white rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
            <div class="w-10 h-10 rounded-xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-4"><i class="fas {{ $sign[2] }}"></i></div>
            <h4 class="font-bold text-[#262626] mb-1.5">{{ $sign[0] }}</h4>
            <p class="text-sm text-[#555555]">{{ $sign[1] }}</p>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Who Should Use VPS Hosting --}}
      <div class="bg-white rounded-[32px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)]">
        <div class="flex flex-col md:flex-row items-center gap-8">
          <div class="md:w-1/3">
            <h2 class="text-2xl md:text-3xl font-medium text-[#262626] mb-2">Who Should Use VPS Hosting?</h2>
            <p class="text-[#555555] text-sm leading-relaxed">A practical choice for individuals and businesses that need greater flexibility, stronger performance, and more control.</p>
          </div>
          <div class="w-full md:w-2/3 grid grid-cols-2 md:flex md:flex-wrap gap-3">
            @foreach([
              ['Business Websites', 'Consistent performance'],
              ['Agencies & Developers', 'Custom environments'],
              ['High-Traffic Websites', 'Handle more visitors'],
              ['eCommerce Stores', 'Speed and stability'],
              ['SaaS Applications', 'Scale on demand'],
              ['Game Servers', 'Low latency uptime'],
              ['Enterprise Apps', 'Strong isolation'],
              ['AI & LLM Workloads', 'Flexible resources']
            ] as $pill)
            <div class="min-w-0 bg-[#f7f7f7] px-4 py-3 rounded-2xl border border-[rgba(32,32,32,0.06)]">
              <span class="font-bold text-[#262626] text-sm block">{{ $pill[0] }}</span>
              <span class="text-xs text-[#555555]">{{ $pill[1] }}</span>
            </div>
            @endforeach
          </div>
        </div>
      </div>

    </div>
  </section>

  {{-- 8. BENEFITS SPLIT + CONTROL PANELS + VPS VS SHARED TABLE --}}
  <section id="vps-comparison" class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">VPS Benefits</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-4">Benefits of VPS Hosting</h2>
          <p class="text-[#555555] text-base mb-6">Dedicated compute power, NVMe responsiveness, and full administrative freedom.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm">
            @foreach([
              ['Better Performance', 'Operate smoothly without shared contention.'],
              ['Dedicated Resources', 'Reserved CPU, RAM, and NVMe space.'],
              ['Improved Security', 'Isolated hypervisor keeps data separated.'],
              ['Easy Scalability', 'Scale CPU and RAM anytime you grow.'],
              ['Full Root Access', 'Customize services and install any package.'],
              ['High Availability', 'Redundant hardware keeps apps online.']
            ] as $ben)
            <div class="bg-[#f7f7f7] rounded-2xl p-4 border border-[rgba(32,32,32,0.06)]">
              <strong class="text-[#262626] block mb-1"><i class="fas fa-check text-[#3e6b03] mr-2"></i>{{ $ben[0] }}</strong>
              <span class="text-xs text-[#555555]">{{ $ben[1] }}</span>
            </div>
            @endforeach
          </div>
        </div>
        <div class="lg:col-span-6 flex justify-center">
          <img src="{{ asset('images/home/ho-bento-performance.jpg') }}" alt="Benefits of VPS Hosting: Better Performance, Dedicated Resources, Scalability, and Root Access" width="800" height="450" class="w-full max-w-md h-auto rounded-2xl shadow-md" loading="lazy" decoding="async">
        </div>
      </div>

      {{-- Control Panels Grid --}}
      <div class="bg-[#f7f7f7] rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)]">
        <div class="text-center max-w-2xl mx-auto mb-8">
          <h3 class="text-2xl md:text-3xl font-medium text-[#262626] mb-2">Choose Your Operating System &amp; Control Panel</h3>
          <p class="text-sm text-[#555555]">Deploy Ubuntu, Debian, AlmaLinux, Rocky Linux, or Windows Server with your preferred control panel.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
          @foreach([
            ['cPanel', 'images/control-panels/cpanel.svg'],
            ['Plesk', 'images/control-panels/plesk.svg'],
            ['DirectAdmin', 'images/control-panels/directadmin.svg'],
            ['HestiaCP', 'images/control-panels/hestiacp.svg'],
            ['ispmanager', 'images/control-panels/ispmanager.svg'],
            ['Coolify', 'images/control-panels/coolify.svg']
          ] as $cp)
          <div class="bg-white rounded-2xl p-4 border border-[rgba(32,32,32,0.06)] flex flex-col items-center justify-center gap-2 text-center">
            <img src="{{ asset($cp[1]) }}" alt="{{ $cp[0] }}" class="h-8 w-auto" loading="lazy" />
            <span class="text-xs font-semibold text-[#262626]">{{ $cp[0] }}</span>
          </div>
          @endforeach
        </div>
      </div>

      {{-- VPS vs Shared Table --}}
      <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">VPS Hosting vs Shared Hosting</h2>
          <p class="text-base text-[#555555]">Shared hosting works well for smaller websites, while VPS hosting is better suited for growing workloads.</p>
        </div>
        <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm">
          <table class="w-full text-left border-collapse min-w-[600px] text-sm">
            <thead>
              <tr class="bg-[#262626] text-white">
                <th class="py-4 px-6 font-semibold">Feature</th>
                <th class="py-4 px-6 font-semibold">Shared Hosting</th>
                <th class="py-4 px-6 font-semibold text-[#caf355]">VPS Hosting</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[rgba(32,32,32,0.06)]">
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Resource Allocation</td><td class="py-4 px-6 text-[#555555]">Shared among multiple users on the same server.</td><td class="py-4 px-6 font-medium text-[#262626] bg-[#f9fcf5]">Allocated specifically to your VPS.</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Performance</td><td class="py-4 px-6 text-[#555555]">Can vary depending on activity of neighbouring accounts.</td><td class="py-4 px-6 font-medium text-[#262626] bg-[#f9fcf5]">Consistent performance for reserved workloads.</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Root Access</td><td class="py-4 px-6 text-[#555555]">Administrative access is not available.</td><td class="py-4 px-6 font-medium text-[#262626] bg-[#f9fcf5]">Full root access for complete control.</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Security</td><td class="py-4 px-6 text-[#555555]">Multiple websites share the same environment.</td><td class="py-4 px-6 font-medium text-[#262626] bg-[#f9fcf5]">Isolated KVM virtual environment.</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Customization</td><td class="py-4 px-6 text-[#555555]">Software installations are limited.</td><td class="py-4 px-6 font-medium text-[#262626] bg-[#f9fcf5]">Install applications and modify configurations freely.</td></tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>

  {{-- 9. MIGRATION & 24/7 SUPPORT --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Zero Downtime</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Migrate to EaziHost Smoothly</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Our engineers assist with transferring websites, databases, and full server environments cleanly without unexpected downtime.</p>
          <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="VPS migration support" class="w-full max-w-[360px] mx-auto rounded-2xl mb-6 object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
        </div>
        <a href="{{ route('contact') }}" class="ho-btn-lime w-fit">Schedule Migration</a>
      </div>

      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">24/7 Concierge Support</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">No Tiers, No Waiting</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Get direct answers on kernel updates, firewalls, control panels, and scaling from experienced Linux &amp; Windows engineers.</p>
          <img src="{{ asset('images/home/ho-support-portrait.jpg') }}" alt="EaziHost 24/7 VPS engineers" class="w-full max-w-[340px] h-56 mx-auto rounded-2xl mb-6 object-cover object-top" loading="lazy" />
        </div>
        <div class="flex flex-wrap gap-3">
          <a href="{{ route('contact') }}" class="ho-btn-lime">Contact Support</a>
          <a href="{{ route('knowledge-base') }}" class="ho-btn-ghost">Knowledge Base</a>
        </div>
      </div>
    </div>
  </section>

  {{-- 10. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">No matter the size of your project, VPS hosting gives you the space, flexibility, and control to scale cleanly.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Ask a Specialist</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['What is VPS hosting?', 'VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users.'],
            ['Is VPS hosting better than shared hosting?', 'VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting.'],
            ['What can I host on a VPS?', 'A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads.'],
            ['What is the difference between Linux VPS and Windows VPS?', 'A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft\'s Windows Server operating system. The right option depends on the software and applications you plan to run.'],
            ['Does VPS hosting include root access?', 'Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions.'],
            ['Can I upgrade my VPS resources later?', 'Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change.'],
            ['Is VPS hosting secure?', 'A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting.'],
            ['Does EaziHost provide migration assistance?', 'Yes. Our team assists with website, database, and server migrations to help simplify the transition process.']
          ] as $faq)
          <div class="bg-[#f7f7f7] rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
              <span class="pr-6 text-base">{{ $faq[0] }}</span>
              <i class="fas fa-chevron-down text-xs text-[#262626] transition-transform duration-300 shrink-0"></i>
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

  {{-- 11. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="vps-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>EAZIHOST VPS INFRASTRUCTURE</span>
        </div>
        <h2 id="vps-launch-cta-heading">Elevate Your Workloads with EaziHost VPS</h2>
        <p class="launch-cta__subtitle">Dedicated CPU cores, enterprise NVMe storage, and full root access provisioned in minutes.</p>
      </div>
      <div class="launch-cta__services">
        <p>Compare VPS tiers or explore another EaziHost platform:</p>
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plansData"><span>VPS Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.dedicated') }}"><span>Dedicated Servers</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.cloud') }}"><span>Cloud Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    { "@@type": "Question", "name": "What is VPS hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "VPS hosting is a hosting environment that uses virtualization technology to create multiple independent servers on a single physical machine. Each VPS receives dedicated resources and operates separately from other users." } },
    { "@@type": "Question", "name": "Is VPS hosting better than shared hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "VPS hosting generally provides greater flexibility, stronger security, dedicated resources, and more consistent performance than shared hosting." } },
    { "@@type": "Question", "name": "What can I host on a VPS?", "acceptedAnswer": { "@@type": "Answer", "text": "A VPS can be used to host websites, databases, business applications, online stores, game servers, development environments, and AI-based workloads." } },
    { "@@type": "Question", "name": "What is the difference between Linux VPS and Windows VPS?", "acceptedAnswer": { "@@type": "Answer", "text": "A Linux VPS uses a Linux-based operating system, while a Windows VPS uses Microsoft's Windows Server operating system. The right option depends on the software and applications you plan to run." } },
    { "@@type": "Question", "name": "Does VPS hosting include root access?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. Root access allows administrators to install software, modify configurations, and manage the server environment without restrictions." } },
    { "@@type": "Question", "name": "Can I upgrade my VPS resources later?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. Most VPS environments allow resources such as CPU, RAM, and storage to be increased as your requirements change." } },
    { "@@type": "Question", "name": "Is VPS hosting secure?", "acceptedAnswer": { "@@type": "Answer", "text": "A VPS provides an isolated environment, which generally offers stronger security and greater control compared with traditional shared hosting." } },
    { "@@type": "Question", "name": "Does EaziHost provide migration assistance?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. Our team assists with website, database, and server migrations to help simplify the transition process." } }
  ]
}
</script>
@endpush

<script>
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
            if (icon) {
                icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
            }
        });
    });

    const billingBtns = document.querySelectorAll('.billing-btn');
    const planCards = document.querySelectorAll('.plan-card');

    function updatePrices(period) {
        billingBtns.forEach(btn => {
            if (btn.dataset.period === period) {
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
                if (descEl) descEl.textContent = 'Not offered';
                if (origEl) origEl.classList.add('hidden');
                if (discountBadge) discountBadge.classList.add('hidden');
                return;
            }

            const periodPrice = parseFloat(periodPriceStr);
            const curr = priceEl.dataset.curr;

            let displayPrice = 0;
            let savings = 0;

            if (period === 'monthly') {
                displayPrice = monthlyPrice;
                if (descEl) descEl.textContent = 'Billed monthly';
                if (origEl) origEl.classList.add('hidden');
                if (discountBadge) discountBadge.classList.add('hidden');
            } else {
                const activeButton = Array.from(billingBtns)
                    .find(button => button.dataset.period === period);
                const months = Number(activeButton?.dataset.months) || 1;

                displayPrice = periodPrice / months;
                const normalTotal = monthlyPrice * months;

                savings = normalTotal > 0 ? ((normalTotal - periodPrice) / normalTotal) * 100 : 0;

                if (descEl) descEl.textContent = `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;

                if (savings > 0.01) {
                    if (origEl) {
                        origEl.textContent = `${curr}${normalTotal.toFixed(2)}`;
                        origEl.classList.remove('hidden');
                    }
                    if (discountVal) discountVal.textContent = Math.round(savings);
                    if (discountBadge) discountBadge.classList.remove('hidden');
                } else {
                    if (origEl) origEl.classList.add('hidden');
                    if (discountBadge) discountBadge.classList.add('hidden');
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
