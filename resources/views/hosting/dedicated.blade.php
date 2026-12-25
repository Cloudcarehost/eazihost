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
            $discount = $plan->usd_discounted_quarterly ?? 0;
        } elseif (isset($plan->usd_monthly) && $plan->usd_monthly > 0) {
            $price = $plan->usd_monthly;
            $discount = $plan->usd_discounted_monthly ?? 0;
        }

        if ($price !== null && ($startingPrice === null || $price < $startingPrice)) {
            $startingPrice = $price;
            $originalStartingPrice = isset($plan->usd_monthly) && $plan->usd_monthly > $price ? (float) $plan->usd_monthly : null;
            $maxDiscount = $discount;
            $currencyPrefix = $plan->usd_prefix ?? $currencyPrefix;
        }
    }
@endphp

<x-hosting-layout title="Dedicated Server Hosting" description="Run demanding websites and applications on fully dedicated hardware with root access, enterprise infrastructure, and 24/7 support.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Dedicated Server Hosting | Maximum Power & Control')
@section('meta_description', 'Take full control with dedicated server hosting built for demanding workloads. Get powerful resources, enterprise-grade security & reliable performance.')
@section('meta_keywords', 'dedicated server hosting, bare metal server, dedicated servers for business, managed dedicated hosting, enterprise dedicated server, custom dedicated server')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            Bare-Metal Dedicated Servers
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Your Own Private <span class="ho-ai-gradient-strong font-bold">Dedicated Server.</span> No Limits.
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Get dedicated power, privacy, and full hardware control for high-traffic websites, business applications, databases, and demanding enterprise workloads with EaziHost.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>100% Dedicated Bare-Metal</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Intel Xeon &amp; AMD EPYC</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>NVMe SSD + RAID Storage</span>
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
              <span class="text-2xl sm:text-3xl font-bold text-[#262626]" data-starting-price-amount>{!! $currencyPrefix !!}{{ number_format($startingPrice, 2) }}</span><span class="text-sm font-medium text-[#555555]">/mo</span>
            </div>
            <div class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center gap-1" data-starting-price-saving>
              Save {{ $maxDiscount > 0 ? (int) round($maxDiscount) : 0 }}%
            </div>
          </div>
          @endif

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="#plans" class="ho-btn-lime">Launch Your Server</a>
            <a href="{{ route('contact') }}" class="ho-btn-ghost">Request Custom Build</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                Single-Tenant Physical Hardware
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                ECC RAM + DDoS Protection
              </div>
            </div>

            <div class="relative z-10 overflow-hidden rounded-2xl bg-[#0a0a0a] border border-white/10">
              <img src="{{ asset('images/home/eh-server-dark.jpg') }}" id="hero" alt="EaziHost bare-metal dedicated server hardware" class="w-full h-auto object-cover" loading="eager" decoding="async" fetchpriority="high" />
            </div>

            <div class="relative z-10 mt-4 grid grid-cols-3 gap-2 text-center">
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Memory</div>
                <div class="text-sm font-bold text-[#262626]">ECC DDR4/5</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Control</div>
                <div class="text-sm font-bold text-[#262626]">Full Root / Admin</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Redundancy</div>
                <div class="text-sm font-bold text-[#262626]">RAID + Power</div>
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
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-sm font-semibold text-[#262626]">
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-microchip text-[#3e6b03]"></i><span>Dedicated Resources</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-server text-[#3e6b03]"></i><span>Enterprise-Grade Hardware</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-shield-alt text-[#3e6b03]"></i><span>Secure Data Centers</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-headset text-[#3e6b03]"></i><span>24/7 Expert Support</span></div>
      </div>
    </div>
  </section>

  {{-- 3. PLANS TABLE SECTION --}}
  <section id="plans" class="ho-plans-section py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Dedicated Configurations</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Choose the Right Dedicated Server for Your Workload</h2>
        <p class="text-base sm:text-lg text-[#555555]">Scale vertically with fully isolated bare-metal hardware built for consistent compute, RAM, and NVMe throughput.</p>
      </div>

      <div class="flex justify-center mb-10">
        <div class="billing-toggle-dark flex flex-wrap justify-center p-1.5 gap-1.5 max-w-full">
          @include('components.billing-cycle-buttons', [
            'buttonClass' => 'clay-billing-btn px-4 py-2 rounded-md font-medium',
            'activeExtraClass' => 'active',
          ])
        </div>
      </div>

      <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm">
        <table class="w-full text-left border-collapse min-w-[980px]">
          <thead>
            <tr class="bg-[#262626] text-white text-xs uppercase tracking-wider">
              <th class="py-4 px-6 font-semibold">Plan Category</th>
              <th class="py-4 px-5 font-semibold">Processor</th>
              <th class="py-4 px-5 font-semibold">RAM</th>
              <th class="py-4 px-5 font-semibold">Storage</th>
              <th class="py-4 px-5 font-semibold">Bandwidth</th>
              <th class="py-4 px-5 font-semibold">Best For</th>
              <th class="py-4 px-5 font-semibold">Price</th>
              <th class="py-4 px-6 font-semibold text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[rgba(32,32,32,0.06)] text-sm">
            @forelse($data as $plan)
              @php
                $features = isset($plan->features_json) && !empty($plan->features_json) ? json_decode($plan->features_json, true) : [];
                $features = is_array($features) ? $features : [];
                $catText = 'Entry Dedicated Server';
                if ($loop->iteration === 2) $catText = 'Business Dedicated Server';
                if ($loop->iteration === 3) $catText = 'High-Performance Dedicated Server';
                if ($loop->iteration >= 4) $catText = 'Enterprise Dedicated Server';
              @endphp
              <tr class="plan-row group" data-plan="{{ $plan->slug2 ?? '' }}">
                <td class="py-5 px-6">
                  <div class="font-bold text-[#262626] text-base">{{ $plan->name }}</div>
                  <div class="text-xs font-semibold text-[#3e6b03] mt-0.5">{{ $catText }}</div>
                  @if(!empty($plan->is_featured) && !empty($plan->badge_text))
                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full bg-[#caf355] text-[#262626] text-[11px] font-bold uppercase">{{ $plan->badge_text }}</span>
                  @endif
                </td>
                <td class="py-5 px-5 font-medium text-[#262626]">{{ $features[0] ?? '-' }}</td>
                <td class="py-5 px-5 font-medium text-[#262626]">{{ $features[1] ?? '-' }}</td>
                <td class="py-5 px-5 font-medium text-[#262626]">{{ $features[2] ?? '-' }}</td>
                <td class="py-5 px-5 font-medium text-[#262626]">{{ $features[4] ?? ($features[3] ?? '-') }}</td>
                <td class="py-5 px-5">
                  <span class="inline-block px-3 py-1 bg-[#f7f7f7] rounded-lg text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.06)]">
                    {{ $loop->first ? 'Websites' : ($loop->last ? 'Enterprise Apps' : 'Business DBs') }}
                  </span>
                </td>
                <td class="py-5 px-5">
                  <div class="flex flex-col">
                    <div class="text-xl font-bold text-[#262626] plan-price"
                         data-monthly="{{ $plan->usd_monthly ?? 0 }}"
                         data-quarterly="{{ $plan->usd_quarterly ?? '' }}"
                         data-semiannually="{{ $plan->usd_semiannually ?? '' }}"
                         data-annually="{{ $plan->usd_annually ?? 0 }}"
                         data-biennially="{{ $plan->usd_biennially ?? 0 }}"
                         data-triennially="{{ $plan->usd_triennially ?? 0 }}"
                         data-curr="{!! $plan->usd_prefix ?? '$' !!}">
                      {!! $plan->usd_prefix ?? '$' !!}{{ $plan->usd_monthly ?? 0 }}
                    </div>
                    <div class="text-xs text-[#555555] plan-total">Billed monthly</div>
                    <div class="discount-badge hidden mt-1">Save <span class="discount-percent">0</span>%</div>
                  </div>
                </td>
                <td class="py-5 px-6 text-right">
                  <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="plan-select-link inline-flex items-center justify-center whitespace-nowrap !px-5 !py-2.5 text-sm">Deploy</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center font-medium text-[#555555] py-8">Loading dedicated server plans...</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  {{-- 4. BENTO GRID: WHAT IS DEDICATED HOSTING & WHEN TO CHOOSE --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-14">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white rounded-[32px] p-8 sm:p-12 border border-[rgba(32,32,32,0.06)]">
        <div class="lg:col-span-5">
          <img src="{{ asset('images/home/eh-hero-laptop-light.jpg') }}" alt="What Is Dedicated Server Hosting?" width="800" height="560" class="w-full h-auto max-w-md mx-auto rounded-2xl object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" decoding="async">
        </div>
        <div class="lg:col-span-7">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Single-Tenant Compute</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-4">What Is Dedicated Server Hosting?</h2>
          <p class="text-[#555555] text-base sm:text-lg leading-relaxed mb-4">Dedicated server hosting gives one customer an entire physical server instead of sharing hardware resources with other accounts.</p>
          <p class="text-[#555555] text-base leading-relaxed">You receive dedicated CPU cores, ECC RAM, NVMe storage, network capacity, and full server-level administrative control—ideal for busy stores, databases, and mission-critical apps.</p>
        </div>
      </div>

      <div>
        <div class="text-center max-w-3xl mx-auto mb-10">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">When Is It Time to Choose a Dedicated Server?</h2>
          <p class="text-base text-[#555555]">Choose bare-metal hardware when predictable compute, strict physical isolation, and full OS control become essential.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach([
            ['Your Website Receives High Traffic', 'Absorb high concurrent traffic and seasonal peaks with dedicated CPU, memory, and network ports.', 'fa-chart-line'],
            ['Application Needs Consistent Performance', 'Run eCommerce, SaaS, and transactional databases with zero noisy-neighbor contention.', 'fa-tachometer-alt'],
            ['You Need More Control', 'Customize kernels, RAID arrays, firewall rules, and runtime stacks without virtualization overhead.', 'fa-sliders-h'],
            ['Your Workload Requires Strong Security', 'Keep workloads physically isolated on single-tenant server hardware.', 'fa-shield-virus'],
            ['Resource-Intensive Applications', 'Power large databases, analytics pipelines, media encoding, and virtualization hosts.', 'fa-database'],
            ['Build Around Exact Specs', 'Choose processors, cores, ECC RAM, RAID layout, IPs, and management tier.', 'fa-cogs']
          ] as $when)
          <div class="bg-white rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
            <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-4"><i class="fas {{ $when[2] }}"></i></div>
            <h3 class="text-lg font-bold text-[#262626] mb-2">{{ $when[0] }}</h3>
            <p class="text-sm text-[#555555] leading-relaxed">{{ $when[1] }}</p>
          </div>
          @endforeach
        </div>
      </div>

    </div>
  </section>

  {{-- 5. DARK SHOWCASE: ENTERPRISE HARDWARE & SECURITY --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">
      <div class="text-center max-w-3xl mx-auto">
        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Core Hardware</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium leading-tight mb-4">Enterprise-Grade Hardware Built for Demanding Workloads</h2>
        <p class="text-base text-neutral-300">Server-grade CPUs, ECC memory, NVMe storage, RAID redundancy, and Tier data-center power and cooling.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-4 space-y-5">
          <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
            <h3 class="text-lg font-medium mb-2 text-[#caf355]">Intel &amp; AMD Server Processors</h3>
            <p class="text-sm text-neutral-400 leading-relaxed">Choose Intel Xeon and AMD EPYC configurations engineered for multi-threaded applications, virtualization, and databases.</p>
          </div>
          <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
            <h3 class="text-lg font-medium mb-2 text-[#caf355]">ECC Memory</h3>
            <p class="text-sm text-neutral-400 leading-relaxed">Error-correcting RAM detects and resolves memory bit errors automatically for stable long-running services.</p>
          </div>
        </div>

        <div class="lg:col-span-4">
          <div class="rounded-3xl overflow-hidden border border-white/15 bg-[#0a0a0a]">
            <img src="{{ asset('images/home/eh-server-dark.jpg') }}" alt="Enterprise Grade Hardware" width="800" height="540" class="w-full h-auto object-cover" loading="lazy" decoding="async">
          </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
          <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
            <h3 class="text-lg font-medium mb-2 text-[#caf355]">NVMe SSD Storage</h3>
            <p class="text-sm text-neutral-400 leading-relaxed">Ultra-low storage latency speeds up transactional queries, application caching, and heavy file I/O.</p>
          </div>
          <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
            <h3 class="text-lg font-medium mb-2 text-[#caf355]">RAID Storage Options</h3>
            <p class="text-sm text-neutral-400 leading-relaxed">Flexible RAID configurations let you prioritize mirror redundancy, striped I/O speed, or balanced protection.</p>
          </div>
        </div>
      </div>

      {{-- Security & Protection Grid --}}
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach([
          ['Dedicated Physical Isolation', 'Run workloads on single-tenant hardware away from neighbouring accounts.'],
          ['Network DDoS Protection', 'Detect and mitigate malicious floods before traffic impacts legitimate users.'],
          ['Firewall & Access Control', 'Restrict exposed ports, enforce SSH keys, and manage privilege boundaries.'],
          ['High-Speed Redundant Network', 'Consistent throughput and multi-carrier routing for APIs and global users.'],
          ['Data Center Redundancy', 'Controlled cooling, dual power feeds, physical security, and 24/7 monitoring.'],
          ['Backup & Recovery Options', 'Scheduled off-server recovery points matched to your retention policy.']
        ] as $sec)
        <div class="bg-[#151515] border border-white/10 rounded-2xl p-6">
          <h4 class="text-base font-medium text-white mb-1.5 flex items-center gap-2"><i class="fas fa-shield-alt text-[#caf355] text-sm"></i><span>{{ $sec[0] }}</span></h4>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $sec[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 6. WHY CHOOSE EAZIHOST DEDICATED + CUSTOM CONFIGURATOR + WORKLOADS --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">

      <div>
        <div class="text-center max-w-3xl mx-auto mb-12">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Why Choose EaziHost Dedicated Server Hosting?</h2>
          <p class="text-base text-[#555555]">Dedicated hardware, full server-level freedom, NVMe performance, and 24/7 engineering support.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach([
            ['Dedicated Resources & Isolation', 'Guaranteed CPU, ECC RAM, storage, and network reserved solely for your business.', 'fa-server'],
            ['Predictable High Performance', 'Eliminate noisy neighbors for busy stores, SaaS clusters, and heavy databases.', 'fa-bolt'],
            ['Fast SSD & NVMe Drives', 'Quick file reads and low query response times under sustained load.', 'fa-hdd'],
            ['Full Root / Admin Access', 'Configure OS packages, virtualization, firewalls, and services freely.', 'fa-terminal'],
            ['Custom Server Specs', 'Tailor CPU, memory, RAID arrays, and bandwidth directly to your workload.', 'fa-cogs'],
            ['24/7 Technical Assistance', 'Reach engineers around the clock for hardware checks and server help.', 'fa-headset']
          ] as $ben)
          <div class="bg-[#f7f7f7] rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
            <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-4"><i class="fas {{ $ben[2] }}"></i></div>
            <h3 class="text-lg font-bold text-[#262626] mb-2">{{ $ben[0] }}</h3>
            <p class="text-sm text-[#555555] leading-relaxed">{{ $ben[1] }}</p>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Build Custom Dedicated Server --}}
      <div class="ho-bento-lime p-8 sm:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-5">
          <h2 class="text-3xl font-medium text-[#262626] mb-3">Build a Dedicated Server Around Your Requirements</h2>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Need custom RAID, extra IP blocks, specific NVMe arrays, or managed administration? Our hardware engineers provision exact specs.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Build Custom Dedicated Server</a>
        </div>
        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm font-medium text-[#262626]">
          @foreach(['CPU / Processor', 'CPU Cores', 'RAM Capacity', 'NVMe / SSD Drives', 'RAID Configuration', 'Operating System', 'Control Panel', 'Bandwidth Tier', 'IPv4 / IPv6 Addresses', 'Hardware Firewall', 'Backup Storage', 'Managed or Unmanaged'] as $opt)
          <div class="bg-white rounded-xl px-4 py-3 border border-[rgba(32,32,32,0.06)] flex items-center gap-2"><i class="fas fa-check text-[#3e6b03] text-xs"></i><span>{{ $opt }}</span></div>
          @endforeach
        </div>
      </div>

      {{-- Workloads Grid --}}
      <div>
        <div class="text-center max-w-3xl mx-auto mb-10">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Dedicated Servers for High-Demand Workloads</h2>
          <p class="text-base text-[#555555]">Reliable bare-metal compute engineered for production infrastructure.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          @foreach([
            ['High-Traffic Websites', 'Dedicated CPU and memory absorb major traffic spikes effortlessly.'],
            ['E-Commerce Platforms', 'Fast catalog queries and reliable checkouts around the clock.'],
            ['Large Databases', 'Low-latency NVMe IOPS and ECC RAM for heavy PostgreSQL/MySQL loads.'],
            ['SaaS & API Clusters', 'Consistent multi-tenant performance with dedicated isolation.'],
            ['Virtualization Nodes', 'Run KVM, Proxmox, or isolated containers on physical metal.'],
            ['Media & Streaming', 'High throughput ports and large storage arrays for video/media files.'],
            ['Enterprise Apps', 'Run internal ERPs, CRMs, and business-critical services securely.'],
            ['CI/CD & Staging Labs', 'Isolated build servers and reproducible testing environments.']
          ] as $wl)
          <div class="bg-[#f7f7f7] rounded-2xl p-6 border border-[rgba(32,32,32,0.06)]">
            <h4 class="font-bold text-[#262626] mb-1.5">{{ $wl[0] }}</h4>
            <p class="text-xs text-[#555555] leading-relaxed">{{ $wl[1] }}</p>
          </div>
          @endforeach
        </div>
      </div>

    </div>
  </section>

  {{-- 7. MANAGED VS UNMANAGED + DEDICATED VS VPS VS CLOUD + 6-STEP PROVISIONING --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">

      <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Managed or Unmanaged Dedicated Server?</h2>
          <p class="text-base text-[#555555]">Choose hands-on EaziHost server administration or full unmanaged self-administration.</p>
        </div>
        <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm">
          <table class="w-full text-left border-collapse min-w-[640px] text-sm">
            <thead>
              <tr class="bg-[#262626] text-white">
                <th class="py-4 px-6 font-semibold">Feature</th>
                <th class="py-4 px-6 font-semibold text-[#caf355]">Managed Dedicated</th>
                <th class="py-4 px-6 font-semibold">Unmanaged Dedicated</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[rgba(32,32,32,0.06)]">
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Hardware &amp; OS Setup</td><td class="py-4 px-6 bg-[#f9fcf5] text-[#262626]">Provider-assisted setup &amp; configuration</td><td class="py-4 px-6 text-[#555555]">Hardware covered; OS admin by customer</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Updates &amp; Security</td><td class="py-4 px-6 bg-[#f9fcf5] text-[#262626]">Provider patching &amp; security hardening</td><td class="py-4 px-6 text-[#555555]">Customer handles OS &amp; firewall updates</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Monitoring</td><td class="py-4 px-6 bg-[#f9fcf5] text-[#262626]">Proactive server monitoring &amp; support</td><td class="py-4 px-6 text-[#555555]">Customer manages stack monitoring</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Best For</td><td class="py-4 px-6 bg-[#f9fcf5] text-[#262626]">Teams wanting engineering assistance</td><td class="py-4 px-6 text-[#555555]">Sysadmins &amp; DevOps teams</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Dedicated Server vs VPS vs Cloud Hosting</h2>
          <p class="text-base text-[#555555]">Pick the infrastructure model aligned with your isolation, compliance, and scaling goals.</p>
        </div>
        <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm">
          <table class="w-full text-left border-collapse min-w-[680px] text-sm">
            <thead>
              <tr class="bg-[#262626] text-white">
                <th class="py-4 px-6 font-semibold">Feature</th>
                <th class="py-4 px-6 font-semibold text-[#caf355]">Dedicated Server</th>
                <th class="py-4 px-6 font-semibold">VPS Hosting</th>
                <th class="py-4 px-6 font-semibold">Cloud Hosting</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[rgba(32,32,32,0.06)]">
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Infrastructure</td><td class="py-4 px-6 bg-[#f9fcf5] font-medium text-[#262626]">Single physical bare-metal server</td><td class="py-4 px-6 text-[#555555]">Isolated virtual machine</td><td class="py-4 px-6 text-[#555555]">Distributed cloud cluster</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Performance</td><td class="py-4 px-6 bg-[#f9fcf5] font-medium text-[#262626]">Maximum &amp; predictable</td><td class="py-4 px-6 text-[#555555]">Strong for growing apps</td><td class="py-4 px-6 text-[#555555]">Elastic workload scaling</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Isolation</td><td class="py-4 px-6 bg-[#f9fcf5] font-medium text-[#262626]">Complete physical isolation</td><td class="py-4 px-6 text-[#555555]">Hypervisor KVM isolation</td><td class="py-4 px-6 text-[#555555]">Tenant container/VM isolation</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      {{-- 6 Provisioning Steps --}}
      <div>
        <div class="text-center max-w-2xl mx-auto mb-10">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">How Dedicated Server Hosting Works</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          @foreach([
            ['1', 'Choose Your Server', 'Select the CPU, RAM, NVMe drives, and network throughput for your workload.'],
            ['2', 'Choose Environment', 'Pick Linux or Windows Server and your preferred control panel stack.'],
            ['3', 'Complete Order', 'Confirm specifications, IPs, RAID layout, and management preferences.'],
            ['4', 'Server Provisioning', 'Our data center engineers rack, test, and image your physical server.'],
            ['5', 'Access Your Server', 'Receive secure root/IPMI credentials and network configuration details.'],
            ['6', 'Launch Workload', 'Deploy databases, apps, or websites onto dedicated metal with 24/7 support.']
          ] as $step)
          <div class="bg-white rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
            <span class="inline-flex w-9 h-9 rounded-full bg-[#caf355] text-[#262626] font-bold text-sm items-center justify-center mb-3">{{ $step[0] }}</span>
            <h4 class="font-bold text-[#262626] mb-1.5">{{ $step[1] }}</h4>
            <p class="text-sm text-[#555555] leading-relaxed">{{ $step[2] }}</p>
          </div>
          @endforeach
        </div>
      </div>

    </div>
  </section>

  {{-- 8. OS / PANELS + MIGRATION + 24/7 SUPPORT --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">

      <div class="bg-[#f7f7f7] rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)]">
        <div class="text-center max-w-2xl mx-auto mb-8">
          <h3 class="text-2xl md:text-3xl font-medium text-[#262626] mb-2">Supported Control Panels &amp; Operating Systems</h3>
          <p class="text-sm text-[#555555]">Deploy Ubuntu, Debian, AlmaLinux, Rocky Linux, or Windows Server with the management tools your team prefers.</p>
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

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-[#f7f7f7] rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Zero Downtime</span>
            <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Assisted Server Migration</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Transitioning databases, websites, or virtualization clusters from another provider? Our team plans and executes transfers cleanly.</p>
            <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="Dedicated server migration" class="w-full max-w-[360px] mx-auto rounded-2xl mb-6 object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
          </div>
          <a href="{{ route('contact') }}" class="ho-btn-lime w-fit">Plan Server Migration</a>
        </div>

        <div class="bg-[#f7f7f7] rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">24/7 Infrastructure Support</span>
            <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Expert Assistance When Every Second Counts</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Get direct access to data center and systems engineers around the clock for hardware checks, networking, and OS troubleshooting.</p>
            <img src="{{ asset('images/home/ho-support-portrait.jpg') }}" alt="EaziHost dedicated support engineers" class="w-full max-w-[340px] h-56 mx-auto rounded-2xl mb-6 object-cover object-top" loading="lazy" />
          </div>
          <div class="flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="ho-btn-lime">Contact Engineering</a>
            <a href="{{ route('knowledge-base') }}" class="ho-btn-ghost">Knowledge Base</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  {{-- 9. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Common questions about bare-metal dedicated servers, root access, custom hardware specs, and managed plans.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Speak With Sales</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['What is the difference between a dedicated server and VPS?', 'A dedicated server gives you an entire physical server with dedicated hardware resources. A VPS runs as a virtual server on shared physical infrastructure. Dedicated servers generally provide greater hardware control, isolation, and predictable performance.'],
            ['Who should use a dedicated server?', 'A dedicated server is suitable for businesses, developers, and organizations running high-traffic websites, large databases, eCommerce platforms, SaaS applications, virtualization environments, or other workloads that require dedicated resources.'],
            ['Is a dedicated server faster than VPS hosting?', 'A dedicated server can deliver more consistent performance than a VPS because its physical CPU, RAM, storage, and network resources are not shared with other VPS customers. Actual performance depends on the server hardware and workload.'],
            ['Can I choose my dedicated server configuration?', 'Yes. Dedicated server configurations can be selected based on requirements such as CPU, cores, RAM, storage, RAID, operating system, bandwidth, IP addresses, and management options.'],
            ['Do I get root access?', 'Yes, dedicated servers generally provide root access on Linux or administrative access on Windows. This allows you to install software, configure services, manage users, and customize the server environment.'],
            ['Is managed dedicated server hosting available?', 'Managed dedicated hosting can be available for customers who want assistance with server administration, updates, monitoring, security configuration, and troubleshooting.'],
            ['Can I upgrade my dedicated server?', 'Yes, upgrades may be possible depending on the server platform and available hardware. Larger hardware changes can also be accommodated via scheduled migration.'],
            ['Can I host multiple websites on a dedicated server?', 'Yes. You can host multiple websites on a dedicated server, provided the server has sufficient CPU, RAM, storage, bandwidth, and software resources for all workloads.'],
            ['How long does dedicated server setup take?', 'Dedicated server setup time depends on the selected configuration, hardware availability, operating system, and provisioning process. Exact deployment timing is confirmed when ordering.']
          ] as $faq)
          <div class="bg-white rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left font-medium text-[#262626] hover:bg-[#fcfcfc] transition-colors">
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

  {{-- 10. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="dedicated-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>BARE-METAL INFRASTRUCTURE</span>
        </div>
        <h2 id="dedicated-launch-cta-heading">Get Your Own Private Server. No Limits. No Sharing.</h2>
        <p class="launch-cta__subtitle">Enterprise Xeon &amp; EPYC bare-metal dedicated servers with ECC RAM, NVMe RAID storage, and 24/7 engineering support.</p>
      </div>
      <div class="launch-cta__services">
        <p>Select a configuration or explore EaziHost plans:</p>
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plans"><span>Dedicated Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.cloud') }}"><span>Cloud Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('contact') }}"><span>Custom Quote</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
    (function() {
        const initDedicatedPage = function() {
            document.querySelectorAll('.faq-toggle').forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('i');

                    document.querySelectorAll('.faq-content').forEach(c => {
                        if (c !== content && !c.classList.contains('hidden')) {
                            c.classList.add('hidden');
                            const otherIcon = c.previousElementSibling?.querySelector('i');
                            if (otherIcon) {
                                otherIcon.classList.remove('fa-minus', 'rotate-180');
                                otherIcon.classList.add('fa-plus');
                            }
                        }
                    });

                    if (content.classList.contains('hidden')) {
                        content.classList.remove('hidden');
                        if (icon) {
                            icon.classList.remove('fa-plus');
                            icon.classList.add('fa-minus', 'rotate-180');
                        }
                    } else {
                        content.classList.add('hidden');
                        if (icon) {
                            icon.classList.remove('fa-minus', 'rotate-180');
                            icon.classList.add('fa-plus');
                        }
                    }
                });
            });

            const billingButtons = document.querySelectorAll('.clay-billing-btn');

            function updatePrices(period) {
                billingButtons.forEach(btn => {
                    const isActive = btn.dataset.period === period;
                    if (isActive) {
                        btn.classList.add('active', 'bg-primary-hover', 'text-white');
                        btn.classList.remove('bg-transparent', 'text-gray-600', 'text-slate-600', 'hover:bg-slate-100', 'border-transparent', 'text-gray-900');
                    } else {
                        btn.classList.remove('active', 'bg-primary-hover', 'text-white', 'text-gray-900');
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

                        if (period === 'monthly' || discountPercent <= 0) {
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
    "name": "EaziHost"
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
