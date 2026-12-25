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

<x-hosting-layout title="Fast, Secure & Affordable Shared Hosting" description="Step into the online world with hosting optimized for performance and user-friendliness.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Shared Hosting from $1.13/mo | No Hidden Costs')
@section('meta_description', 'Cheap shared hosting without the surprises. Start at $1.13/mo with free SSL, daily backups, fast performance & reliable support for your website.')
@section('meta_keywords', 'shared hosting, cpanel hosting, best shared hosting, affordable shared hosting, fast shared hosting')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-7 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            Shared Web Hosting
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[56px] leading-[1.18] tracking-[-0.015em]">
            Fast, Secure &amp; <span class="ho-ai-gradient-strong font-bold">Affordable</span> Shared Hosting
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Launch your website with reliable shared web hosting built for speed, security, and simplicity. Get cPanel, free SSL, fast SSD-powered performance, daily backups, and 24/7 expert support, all at a price that fits your budget.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full max-w-2xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>cPanel &amp; One-Click Apps</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Free SSL &amp; Daily Backups</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>24/7 Expert Support</span>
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
            <a href="#plansData" class="ho-btn-lime">Get Started Today</a>
            <a href="#shared-comparison" class="ho-btn-ghost">Compare Hosting Types</a>
          </div>
        </div>

        <div class="lg:col-span-5">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-6 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                cPanel + NVMe SSD Ready
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                99.9% Uptime
              </div>
            </div>

            <div class="relative z-10 overflow-hidden rounded-2xl bg-[#f5f3ec] border border-[rgba(32,32,32,0.06)]">
              <img src="{{ asset('images/home/eh-hero-laptop-light.jpg') }}" id="hero" alt="EaziHost Shared Hosting Workspace" class="w-full h-64 sm:h-72 object-cover" loading="eager" decoding="async" fetchpriority="high" />
            </div>

            <div class="relative z-10 mt-4 grid grid-cols-3 gap-2 text-center">
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Setup</div>
                <div class="text-sm font-bold text-[#262626]">Instant</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Security</div>
                <div class="text-sm font-bold text-[#262626]">Free SSL</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Backups</div>
                <div class="text-sm font-bold text-[#262626]">Daily</div>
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
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-server text-[#3e6b03]"></i><span>99.9% Uptime</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-lock text-[#3e6b03]"></i><span>Secure Infrastructure</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-headset text-[#3e6b03]"></i><span>24/7 Expert Support</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-exchange-alt text-[#3e6b03]"></i><span>Free Website Migration</span></div>
      </div>
    </div>
  </section>

  {{-- 3. PLANS & PRICING SECTION --}}
  <section id="plansData" class="ho-plans-section py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Shared Hosting Plans</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Choose the Shared Hosting Plan That Fits Your Website</h2>
        <p class="text-base sm:text-lg text-[#555555]">Pick a plan based on your website&apos;s traffic, storage needs, and expected growth.</p>
      </div>

      <div id="plans" class="flex justify-center mb-12">
        <div class="billing-toggle-dark flex flex-wrap justify-center p-1.5 gap-1.5 max-w-full">
          @include('components.billing-cycle-buttons')
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-shared-plans-track>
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

      <div class="mt-6 flex items-center justify-center gap-4" data-shared-plans-controls hidden>
        <button type="button" data-shared-plans-previous class="w-10 h-10 rounded-full border border-[rgba(32,32,32,0.12)] bg-white text-[#262626] flex items-center justify-center disabled:opacity-40"><i class="fas fa-chevron-left"></i></button>
        <span data-shared-plans-status class="text-sm font-medium text-[#555555]"></span>
        <button type="button" data-shared-plans-next class="w-10 h-10 rounded-full border border-[rgba(32,32,32,0.12)] bg-white text-[#262626] flex items-center justify-center disabled:opacity-40"><i class="fas fa-chevron-right"></i></button>
      </div>
    </div>
  </section>

  {{-- 4. BENTO GRID: EVERYTHING YOU NEED & BUILT FOR SPEED --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Everything You Need</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Everything You Need to Host Your Website</h2>
        <p class="text-base sm:text-lg text-[#555555]">From launching your first website to managing a growing business site, EaziHost gives you the essential tools and support you need in one shared hosting plan.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
        <div class="lg:col-span-2 ho-bento-blue p-8 lg:p-10 flex flex-col md:flex-row items-center gap-8">
          <div class="md:w-1/2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#caf355] text-[#262626] text-xs font-bold mb-4">Fast Performance</span>
            <h3 class="text-2xl lg:text-3xl font-medium text-[#262626] mb-3">Powerful Features, Fast Resources</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-5">You shouldn&apos;t need to be a server expert to run a website. EaziHost shared hosting brings modern PHP, fast SSD/NVMe storage, optimized caching, MySQL databases, and cron jobs into one intuitive environment.</p>
            <div class="grid grid-cols-2 gap-2.5 text-xs sm:text-sm font-medium text-[#262626]">
              <div class="flex items-center gap-2"><i class="fas fa-check text-[#3e6b03]"></i>Fast NVMe Storage</div>
              <div class="flex items-center gap-2"><i class="fas fa-check text-[#3e6b03]"></i>Latest PHP Versions</div>
              <div class="flex items-center gap-2"><i class="fas fa-check text-[#3e6b03]"></i>MySQL Support</div>
              <div class="flex items-center gap-2"><i class="fas fa-check text-[#3e6b03]"></i>1-Click Installers</div>
            </div>
          </div>
          <div class="md:w-1/2 flex justify-center">
            <div class="bg-white rounded-2xl p-2 sm:p-3 border border-[rgba(32,32,32,0.06)] w-full max-w-[340px]">
              <img src="{{ asset('images/home/ho-bento-performance.jpg') }}" id="features" alt="Shared hosting performance features" class="w-full h-auto rounded-xl object-cover" loading="lazy" decoding="async" />
            </div>
          </div>
        </div>

        <div class="ho-bento-neutral bg-white p-8 lg:p-10 flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center text-xl mb-5"><i class="fas fa-arrow-up"></i></div>
            <h3 class="text-2xl font-medium text-[#262626] mb-3">Reliable Uptime &amp; Backups</h3>
            <p class="text-sm text-[#555555] leading-relaxed">Keep your website available when visitors need it with dependable infrastructure, automated daily backups, and built-in server-level threat filtering.</p>
          </div>
          <div class="mt-6 bg-[#f7f7f7] rounded-2xl p-4 border border-[rgba(32,32,32,0.06)]">
            <div class="flex items-center justify-between text-xs font-semibold text-[#262626] mb-2">
              <span>Server Uptime SLA</span>
              <span class="text-[#3e6b03]">99.9%</span>
            </div>
            <div class="h-2 bg-white rounded-full overflow-hidden">
              <div class="h-full w-[99.9%] bg-[#caf355] rounded-full"></div>
            </div>
          </div>
        </div>

        <div class="ho-bento-lime p-8 lg:p-10 flex flex-col justify-between">
          <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#262626] text-[#caf355] text-xs font-bold mb-4">4 Simple Steps</span>
            <h3 class="text-2xl font-medium text-[#262626] mb-3">Launch Your Website Fast</h3>
            <p class="text-sm text-[#555555] mb-5">Go from selecting your plan to publishing your live site without complex server commands.</p>
          </div>
          <ol class="space-y-3 text-sm text-[#262626]">
            <li class="flex items-center gap-3 bg-white rounded-xl px-3.5 py-2.5 border border-[rgba(32,32,32,0.06)]"><span class="w-6 h-6 rounded-full bg-[#caf355] text-xs font-bold flex items-center justify-center shrink-0">1</span><span>Choose a Shared Hosting Plan</span></li>
            <li class="flex items-center gap-3 bg-white rounded-xl px-3.5 py-2.5 border border-[rgba(32,32,32,0.06)]"><span class="w-6 h-6 rounded-full bg-[#caf355] text-xs font-bold flex items-center justify-center shrink-0">2</span><span>Connect or Register a Domain</span></li>
            <li class="flex items-center gap-3 bg-white rounded-xl px-3.5 py-2.5 border border-[rgba(32,32,32,0.06)]"><span class="w-6 h-6 rounded-full bg-[#caf355] text-xs font-bold flex items-center justify-center shrink-0">3</span><span>Build with WordPress or Upload</span></li>
            <li class="flex items-center gap-3 bg-white rounded-xl px-3.5 py-2.5 border border-[rgba(32,32,32,0.06)]"><span class="w-6 h-6 rounded-full bg-[#caf355] text-xs font-bold flex items-center justify-center shrink-0">4</span><span>Publish and Grow</span></li>
          </ol>
        </div>

        <div class="lg:col-span-2 bg-white rounded-[24px] p-8 lg:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col md:flex-row items-center gap-8">
          <div class="md:w-3/5">
            <h3 class="text-2xl lg:text-3xl font-medium text-[#262626] mb-3">What Is Shared Hosting &amp; Why Is It Affordable?</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-5">Multiple websites safely share the hardware, networking, and data center infrastructure of a single server. Because infrastructure costs are shared and EaziHost handles maintenance, you get dependable hosting for personal sites, blogs, portfolios, and growing businesses without paying for an entire physical machine.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-[#262626]">
              <div class="bg-[#f7f7f7] rounded-xl p-3.5"><strong class="block text-[#262626]">Shared Infrastructure</strong><span class="text-xs text-[#555555]">Hardware and network costs divided sensibly</span></div>
              <div class="bg-[#f7f7f7] rounded-xl p-3.5"><strong class="block text-[#262626]">Managed Maintenance</strong><span class="text-xs text-[#555555]">We maintain server health and updates</span></div>
            </div>
          </div>
          <div class="md:w-2/5 flex justify-center">
            <img src="{{ asset('images/home/eh-hero-laptop-light.jpg') }}" alt="Seamless EaziHost upgrade path" class="w-full max-w-[280px] h-auto rounded-2xl object-cover shadow-sm" loading="lazy" decoding="async" />
          </div>
        </div>
      </div>

      {{-- Is Shared Hosting Right for You (6 audience cards) --}}
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach([
          ['Personal Websites', 'fa-user', 'Portfolios, personal projects, or hobbies.'],
          ['Blogs', 'fa-pen', 'Publish articles with simple daily management.'],
          ['Small Business', 'fa-store', 'Dependable hosting for company websites.'],
          ['Freelancers', 'fa-code', 'Launch client projects smoothly.'],
          ['Startups', 'fa-rocket', 'Get online without high upfront cost.'],
          ['WordPress', 'fab fa-wordpress', 'Easy 1-click WordPress installation.']
        ] as $item)
        <div class="bg-white rounded-2xl p-5 border border-[rgba(32,32,32,0.06)] hover:border-[#accc54] transition-colors">
          <div class="w-10 h-10 rounded-xl bg-[#f7f7f7] text-[#262626] flex items-center justify-center mb-3"><i class="{{ str_starts_with($item[1], 'fab') ? $item[1] : 'fas '.$item[1] }}"></i></div>
          <h4 class="font-bold text-sm text-[#262626] mb-1">{{ $item[0] }}</h4>
          <p class="text-xs text-[#555555] leading-relaxed">{{ $item[2] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 5. DARK SHOWCASE: MANAGE EVERYTHING WITH CPANEL & HOW IT WORKS --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14">
        <div class="max-w-2xl">
          <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Control Panel &amp; Architecture</span>
          <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium leading-tight mb-4">Manage Everything Without Technical Complexity</h2>
          <p class="text-base text-neutral-300 leading-relaxed">Think of shared hosting like an apartment building: our physical server provides the foundation while each account gets isolated files, resources, and a dedicated cPanel dashboard.</p>
        </div>
        <a href="#plansData" class="ho-btn-lime shrink-0">View Shared Plans</a>
      </div>

      {{-- 4 Steps: How Does Shared Hosting Work --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">
        @foreach([
          ['fa-hdd', '1. The Server', 'A powerful physical server provides the computing power and network connection.'],
          ['fa-cubes', '2. Shared Resources', 'Resources are distributed safely among multiple isolated hosting accounts.'],
          ['fa-globe', '3. Multiple Websites', 'Websites operate smoothly side-by-side without seeing each other\'s files.'],
          ['fa-user-shield', '4. Individual Control', 'You get your own control panel to manage just your website securely.']
        ] as $step)
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-6 hover:border-[#caf355]/50 transition-colors">
          <div class="w-12 h-12 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center text-lg mb-4"><i class="fas {{ $step[0] }}"></i></div>
          <h3 class="text-lg font-medium mb-2">{{ $step[1] }}</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $step[2] }}</p>
        </div>
        @endforeach
      </div>

      {{-- 6 cPanel Management Features --}}
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach([
          ['Easy Hosting Dashboard', 'Access files, stats, and settings from a centralized interface without server commands.'],
          ['One-Click WordPress Installation', 'Install WordPress quickly and move right to picking themes and publishing pages.'],
          ['File Management', 'Upload, organize, edit, and extract files directly in the browser file manager or FTP/SFTP.'],
          ['Database Management', 'Create and manage MySQL databases effortlessly for WordPress and PHP applications.'],
          ['Email Management', 'Set up professional domain-based email accounts and forwarders in seconds.'],
          ['Domain Management', 'Connect new domains, configure DNS zones, and manage subdomains in one place.']
        ] as $tool)
        <div class="bg-[#151515] border border-white/10 rounded-2xl p-6 flex items-start gap-4">
          <span class="w-7 h-7 rounded-full bg-[#caf355]/15 text-[#caf355] flex items-center justify-center shrink-0 mt-0.5"><i class="fas fa-check text-xs"></i></span>
          <div>
            <h4 class="text-base font-medium text-white mb-1">{{ $tool[0] }}</h4>
            <p class="text-sm text-neutral-400 leading-relaxed">{{ $tool[1] }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 6. WHAT SETS EAZIHOST APART (6-CARD LIGHT GRID) --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Why EaziHost</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Why Choose EaziHost for Shared Hosting?</h2>
        <p class="text-base sm:text-lg text-[#555555]">You need an environment that is easy to use, performs well, includes essential security, and gives you human help whenever questions come up.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach([
          ['Hosting Designed for Growing Websites', 'EaziHost gives you a practical starting point, with the option to move to a more powerful hosting solution as your resource needs increase.', 'fa-chart-line'],
          ['Performance-Focused Infrastructure', 'Fast storage, optimized server technology, caching support, and modern PHP versions work together for faster everyday loads.', 'fa-bolt'],
          ['Easy for Beginners', 'An intuitive hosting control panel helps you handle domains, websites, files, and email without needing server administration skills.', 'fa-mouse-pointer'],
          ['Security Built Into the Environment', 'Essential protections including SSL, malware screening, firewall rules, DDoS filtering, and regular backups are built right in.', 'fa-shield-alt'],
          ['Human Support When You Need It', 'Reach real hosting specialists 24/7 for troubleshooting, account configuration, and technical advice.', 'fa-headset'],
          ['A Complete Hosting Ecosystem', 'Start simple on Shared Hosting and upgrade smoothly to VPS or Dedicated servers as your project expands.', 'fa-layer-group']
        ] as $card)
        <div class="bg-[#f7f7f7] rounded-3xl p-8 border border-[rgba(32,32,32,0.06)] hover:border-[#accc54] transition-colors">
          <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center text-base mb-5"><i class="fas {{ $card[2] }}"></i></div>
          <h3 class="text-xl font-medium text-[#262626] mb-2">{{ $card[0] }}</h3>
          <p class="text-sm text-[#555555] leading-relaxed">{{ $card[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 7. TWO-COLUMN SECURITY & PERFORMANCE SPLIT SECTIONS --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-20">

      {{-- Security Split --}}
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center bg-white rounded-[32px] p-8 sm:p-12 border border-[rgba(32,32,32,0.06)]">
        <div class="lg:col-span-6">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Proactive Security</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Protect Your Website with Built-In Hosting Security</h2>
          <p class="text-base text-[#555555] leading-relaxed mb-8">Websites face automated bots, malware, and unwanted traffic every day. EaziHost includes essential multi-layer protection out of the box.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach([
              ['Free SSL Certificate', 'Encrypt connections between your website and its visitors.', 'fa-lock'],
              ['Malware & Threat Protection', 'Detect and mitigate common threats targeting site files.', 'fa-shield-virus'],
              ['DDoS Protection', 'Filter malicious traffic so legitimate requests stay fast.', 'fa-network-wired'],
              ['Regular Backups', 'Keep restore points handy in case you ever need them.', 'fa-history']
            ] as $sec)
            <div class="bg-[#f7f7f7] rounded-2xl p-5">
              <div class="w-9 h-9 rounded-xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-3"><i class="fas {{ $sec[2] }}"></i></div>
              <h4 class="font-bold text-sm text-[#262626] mb-1">{{ $sec[0] }}</h4>
              <p class="text-xs text-[#555555] leading-relaxed">{{ $sec[1] }}</p>
            </div>
            @endforeach
          </div>
        </div>
        <div class="lg:col-span-6 flex justify-center">
          <div class="bg-[#f9fcf5] rounded-3xl p-4 sm:p-6 border border-[rgba(172,204,84,0.25)] max-w-md w-full">
            <img src="{{ asset('images/home/ho-bento-protection.jpg') }}" alt="EaziHost built-in hosting security protection" class="w-full h-auto rounded-2xl object-cover shadow-lg" loading="lazy" decoding="async" />
          </div>
        </div>
      </div>

      {{-- Performance & Latest Tech Stack Split --}}
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center bg-white rounded-[32px] p-8 sm:p-12 border border-[rgba(32,32,32,0.06)]">
        <div class="lg:col-span-6 order-2 lg:order-1">
          <div class="bg-[#262626] text-white rounded-3xl p-8">
            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-[#caf355] text-[#262626] text-xs font-bold mb-4">Latest Technology Stack</span>
            <h3 class="text-2xl font-medium text-white mb-4">Optimized Across Every Layer</h3>
            <ul class="space-y-3.5 text-sm text-neutral-300">
              @foreach([
                'Modern PHP versions for full compatibility with current websites and apps',
                'Optimized databases to handle dynamic website queries efficiently',
                'Web server optimization for faster request processing',
                'Fast SSD or NVMe storage for quicker file and media access',
                'Built-in caching to reduce repeated processing and boost page speed'
              ] as $tech)
              <li class="flex items-start gap-3"><i class="fas fa-check text-[#caf355] mt-1 shrink-0"></i><span>{{ $tech }}</span></li>
              @endforeach
            </ul>
          </div>
        </div>
        <div class="lg:col-span-6 order-1 lg:order-2">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Blazing Performance</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Shared Hosting Built for Faster Websites</h2>
          <p class="text-base text-[#555555] leading-relaxed mb-6">Speed keeps visitors engaged. EaziHost combines rapid server hardware, intelligent caching, and CDN readiness so everyday pages respond smoothly.</p>
          <div class="space-y-4">
            <div class="flex items-start gap-4">
              <span class="w-8 h-8 rounded-full bg-[#caf355] text-[#262626] font-bold flex items-center justify-center shrink-0">1</span>
              <div><h4 class="font-bold text-[#262626] text-sm">Fast Server Infrastructure</h4><p class="text-sm text-[#555555]">Engineered to serve pages, media, and database requests smoothly.</p></div>
            </div>
            <div class="flex items-start gap-4">
              <span class="w-8 h-8 rounded-full bg-[#caf355] text-[#262626] font-bold flex items-center justify-center shrink-0">2</span>
              <div><h4 class="font-bold text-[#262626] text-sm">Optimized Caching</h4><p class="text-sm text-[#555555]">Serve frequent website requests faster while keeping server overhead low.</p></div>
            </div>
            <div class="flex items-start gap-4">
              <span class="w-8 h-8 rounded-full bg-[#caf355] text-[#262626] font-bold flex items-center justify-center shrink-0">3</span>
              <div><h4 class="font-bold text-[#262626] text-sm">Content Delivery Support</h4><p class="text-sm text-[#555555]">Distribute static assets closer to global visitors for low latency.</p></div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  {{-- 8. COMPARISON TABLE & UPGRADE PATH --}}
  <section id="shared-comparison" class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-12">
        <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Shared Hosting vs Other Types of Web Hosting</h2>
        <p class="text-base text-[#555555]">Compare shared hosting against WordPress, VPS, and Dedicated servers so you pick the right fit today with an easy path to upgrade later.</p>
      </div>

      <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm mb-10 max-w-5xl mx-auto">
        <table class="w-full text-left border-collapse min-w-[700px]">
          <thead>
            <tr class="bg-[#262626] text-white text-sm">
              <th class="py-4 px-6 font-semibold">Hosting Type</th>
              <th class="py-4 px-6 font-semibold">Best For</th>
              <th class="py-4 px-6 font-semibold">Resources</th>
              <th class="py-4 px-6 font-semibold">Management</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[rgba(32,32,32,0.06)] text-sm">
            <tr class="bg-[#f9fcf5]">
              <td class="py-4 px-6 font-bold text-[#262626]">Shared Hosting</td>
              <td class="py-4 px-6 text-[#555555]">Personal sites, blogs, small businesses, portfolios</td>
              <td class="py-4 px-6 text-[#555555]">Shared server resources</td>
              <td class="py-4 px-6"><span class="px-2.5 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold">Easy</span></td>
            </tr>
            <tr>
              <td class="py-4 px-6 font-bold text-[#262626]">WordPress Hosting</td>
              <td class="py-4 px-6 text-[#555555]">WordPress websites &amp; WooCommerce</td>
              <td class="py-4 px-6 text-[#555555]">Optimized for WordPress</td>
              <td class="py-4 px-6 text-[#555555]">Easy</td>
            </tr>
            <tr>
              <td class="py-4 px-6 font-bold text-[#262626]">VPS Hosting</td>
              <td class="py-4 px-6 text-[#555555]">Growing websites, applications, higher-traffic projects</td>
              <td class="py-4 px-6 text-[#555555]">Dedicated virtual resources</td>
              <td class="py-4 px-6 text-[#555555]">Moderate to advanced</td>
            </tr>
            <tr>
              <td class="py-4 px-6 font-bold text-[#262626]">Dedicated Server</td>
              <td class="py-4 px-6 text-[#555555]">Large websites and demanding applications</td>
              <td class="py-4 px-6 text-[#555555]">Entire physical server</td>
              <td class="py-4 px-6 text-[#555555]">Advanced</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-[#f7f7f7] rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
          <h3 class="text-lg font-bold text-[#262626] mb-3">Shared Hosting vs VPS Hosting</h3>
          <p class="text-sm text-[#555555] leading-relaxed">Shared hosting is best when you want an affordable, low-maintenance setup. Move to VPS hosting when traffic grows and you need dedicated CPU, RAM, and custom server configurations.</p>
        </div>
        <div class="bg-[#f7f7f7] rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
          <h3 class="text-lg font-bold text-[#262626] mb-3">Shared Hosting vs Dedicated Server</h3>
          <p class="text-sm text-[#555555] leading-relaxed">Shared hosting keeps startup costs low by sharing server hardware, while a dedicated server gives enterprise workloads an entire physical machine to themselves.</p>
        </div>
        <div class="bg-[#f7f7f7] rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
          <h3 class="text-lg font-bold text-[#262626] mb-3">Shared Hosting vs WordPress Hosting</h3>
          <p class="text-sm text-[#555555] leading-relaxed">Choose Shared Hosting for general-purpose versatility across PHP sites and apps, or WordPress Hosting for an environment fine-tuned around WordPress speed and updates.</p>
        </div>
      </div>

      {{-- Upgrade Path Banner --}}
      <div class="bg-[#262626] text-white rounded-3xl p-8 md:p-10 flex flex-col md:flex-row justify-between items-center gap-6 max-w-5xl mx-auto">
        <div>
          <h3 class="text-2xl font-medium text-white mb-2">A Simple Upgrade Path When Your Traffic Grows</h3>
          <p class="text-sm text-neutral-300 max-w-xl">Start on shared hosting while your website has modest needs. Upgrade seamlessly to VPS or Dedicated servers as traffic, databases, or custom application requirements grow.</p>
        </div>
        <div class="flex items-center gap-3 bg-[#171717] px-6 py-3.5 rounded-2xl border border-white/10 text-sm font-bold shrink-0">
          <span class="text-[#caf355]">Shared</span>
          <i class="fas fa-chevron-right text-neutral-500"></i>
          <a href="{{ route('hosting.vps') }}" class="text-white hover:text-[#caf355]">VPS</a>
          <i class="fas fa-chevron-right text-neutral-500"></i>
          <a href="{{ route('hosting.dedicated') }}" class="text-white hover:text-[#caf355]">Dedicated</a>
        </div>
      </div>
    </div>
  </section>

  {{-- 9. HOW TO CHOOSE + FREE MIGRATION + 24/7 CONCIERGE SUPPORT --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">

      <div>
        <div class="text-center max-w-3xl mx-auto mb-12">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-4">How to Choose the Right Shared Hosting Plan</h2>
          <p class="text-base text-[#555555]">Match your plan to your real workload, domain count, storage needs, email requirements, and growth plans.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach([
            ['How many websites do you need to host?', 'Single-site plans work well for one portfolio or company website; multi-domain tiers accommodate growing projects under one roof.'],
            ['How much storage does your website need?', 'Account for pages, images, backups, and emails without overpaying for unused capacity.'],
            ['Do you need business email?', 'Look for plans supporting custom hello@yourdomain.com mailboxes right from cPanel.'],
            ['Do you need higher performance resources?', 'Stores and busy database sites benefit from higher CPU/RAM allocations and caching tiers.'],
            ['Will your website grow quickly?', 'Make sure there is a clear upgrade path to larger shared tiers or VPS when traffic climbs.'],
            ['Do you need advanced backup & security?', 'Check SSL, malware scanning, firewalls, DDoS filtering, and restore points before buying.']
          ] as $guide)
          <div class="bg-white rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
            <h4 class="font-bold text-[#262626] mb-2 text-base">{{ $guide[0] }}</h4>
            <p class="text-sm text-[#555555] leading-relaxed">{{ $guide[1] }}</p>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Free Website Migration + 24/7 Concierge Support --}}
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Zero Downtime</span>
            <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Free Website Migration</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Moving from another hosting provider? Our specialists handle website files, databases, emails, DNS checks, and post-migration testing smoothly.</p>
            <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="Free website migration assistance" class="w-full max-w-[360px] mx-auto rounded-2xl mb-6 object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
          </div>
          <a href="{{ route('contact') }}" class="ho-btn-lime w-fit">Request Free Migration</a>
        </div>

        <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">24/7 Concierge Support</span>
            <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Hosting Support When You Need It</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Reach real technical specialists around the clock for account setup, troubleshooting, migration guidance, and Knowledge Base walkthroughs.</p>
            <img src="{{ asset('images/home/ho-support-portrait.jpg') }}" alt="EaziHost 24/7 support team" class="w-full max-w-[340px] h-56 mx-auto rounded-2xl mb-6 object-cover object-top" loading="lazy" />
          </div>
          <div class="flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="ho-btn-lime">Contact Support</a>
            <a href="{{ route('knowledge-base') }}" class="ho-btn-ghost">Knowledge Base</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  {{-- 10. CUSTOMER TESTIMONIALS --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Don&apos;t Take Our Word For It</h2>
        <p class="text-base text-[#555555]">Trusted by creators, developers, and small businesses running everyday sites on EaziHost.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach([
          ['"I\'ve been using the shared hosting plan for my portfolio website for more than a year. The setup process was simple, and whenever I needed help, the support team responded quickly."', 'Emily Carter', 'Manchester, UK · Shared'],
          ['"I moved two business websites from shared hosting to a VPS, and the difference was obvious within the first few days. The migration process was much smoother than I expected."', 'Rahul Sharma', 'Pune, India · VPS'],
          ['"Managing our WordPress store became much easier after switching. Updates, backups, and security tasks are handled for us, giving us more time for the business."', 'Jason Miller', 'Austin, USA · WordPress'],
          ['"Everything was configured cleanly and our team got fast support whenever we had DNS or migration questions."', 'Lucas Schneider', 'Berlin, Germany · EaziHost']
        ] as $review)
        <div class="bg-[#f7f7f7] rounded-3xl p-7 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <div class="flex gap-1 text-[#77a020] text-xs mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
            <p class="text-sm text-[#434343] leading-relaxed mb-6">{{ $review[0] }}</p>
          </div>
          <div>
            <div class="font-bold text-sm text-[#262626]">{{ $review[1] }}</div>
            <div class="text-xs text-[#757575]">{{ $review[2] }}</div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 11. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Answers to common questions about shared hosting resources, WordPress support, upgrades, security, and migrations.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Reach Out to Us</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['Is shared hosting good for beginners?', 'Yes. Shared hosting is one of the easiest hosting options for beginners because the hosting provider manages the server infrastructure, while you manage your website through a hosting control panel.'],
            ['Can I host a WordPress website on shared hosting?', 'Yes. WordPress works well on shared hosting, especially for blogs, portfolios, business websites, and smaller online stores. You can install WordPress, manage its files and database, and run your website from the hosting account.'],
            ['Is shared hosting secure?', 'Shared hosting can be secure when the hosting provider uses appropriate security measures. Features such as SSL, malware protection, firewalls, DDoS protection, backups, and server monitoring can help protect your website. You should also keep WordPress, plugins, themes, and other applications updated.'],
            ['How many websites can I host?', 'It depends on the shared hosting plan. Some plans support one website, while others allow multiple websites or domains. Check the specific plan\'s website and domain limits before purchasing.'],
            ['Can I upgrade my hosting plan later?', 'Yes. Most hosting providers offer larger shared hosting plans or other hosting options as your requirements increase. With EaziHost, you can move to a more powerful hosting solution when your website needs additional resources.'],
            ['What happens if my website outgrows shared hosting?', 'You can upgrade to VPS hosting or another higher-resource solution. This gives your website access to more resources and greater control than a typical shared hosting environment.'],
            ['Does shared hosting include email hosting?', 'It can. Many shared hosting plans include domain-based email accounts, but the number of mailboxes and available storage depends on the plan. Check the plan details to see exactly what is included.'],
            ['Do I need technical knowledge to use shared hosting?', 'No. You do not need advanced server administration skills for most shared hosting tasks. A control panel lets you handle common activities such as managing files, domains, databases, email accounts, SSL, and applications.'],
            ['Can EaziHost migrate my existing website?', 'Yes. EaziHost provides website migration assistance for customers moving an existing website to its hosting environment. Depending on the website, migration can include files, databases, and basic configuration.'],
            ['What is the difference between shared hosting and VPS hosting?', 'Shared hosting places multiple websites on the same server and is generally easier and more affordable to manage. VPS hosting provides dedicated virtual resources and greater server control, making it better suited to websites with higher resource requirements or custom configurations.']
          ] as $faq)
          <div class="bg-white rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="sh-faq-toggle w-full px-6 py-5 flex items-center justify-between text-left font-medium text-[#262626] hover:bg-[#fcfcfc] transition-colors">
              <span class="pr-6 text-base">{{ $faq[0] }}</span>
              <i class="fas fa-plus text-xs text-[#262626] shrink-0 transition-transform duration-200"></i>
            </button>
            <div class="sh-faq-content faq-content hidden px-6 pb-5 text-sm text-[#555555] leading-relaxed">
              {{ $faq[1] }}
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 12. LAUNCH CTA BANNER (HostOnce Dark Radial-Lime Section) --}}
  <section class="launch-cta" aria-labelledby="shared-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>EAZIHOST PLATFORM</span>
        </div>
        <h2 id="shared-launch-cta-heading">Elevate Your Website with EaziHost</h2>
        <p class="launch-cta__subtitle">Reliable shared web hosting built for speed, security, and simplicity—backed 24/7 by our hosting specialists.</p>
      </div>
      <div class="launch-cta__services">
        <p>Start with Shared Hosting or explore another environment:</p>
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plansData"><span>Shared Hosting Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.dedicated') }}"><span>Dedicated Servers</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('domain-name') }}"><span>Domains</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.sh-faq-toggle').forEach(toggle => {
    toggle.addEventListener('click', function() {
      const content = this.nextElementSibling;
      const icon = this.querySelector('i');

      document.querySelectorAll('.sh-faq-content').forEach(c => {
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

  const planTrack = document.querySelector('[data-shared-plans-track]');
  const planControls = document.querySelector('[data-shared-plans-controls]');
  const planStatus = document.querySelector('[data-shared-plans-status]');
  const previousPlanButton = document.querySelector('[data-shared-plans-previous]');
  const nextPlanButton = document.querySelector('[data-shared-plans-next]');
  const desktopPlans = window.matchMedia('(min-width: 1024px)');

  if (planTrack && planControls && planStatus && previousPlanButton && nextPlanButton) {
    const atEnd = () => planTrack.scrollLeft + planTrack.clientWidth >= planTrack.scrollWidth - 2;

    const updatePlanControls = () => {
      const cards = Array.from(planTrack.querySelectorAll(':scope > .plan-card'));
      const hasExtraPlans = desktopPlans.matches && cards.length > 4;
      planTrack.classList.toggle('has-extra-plans', hasExtraPlans);

      const canScroll = hasExtraPlans && planTrack.scrollWidth > planTrack.clientWidth + 2;
      planControls.hidden = !canScroll;
      previousPlanButton.disabled = !canScroll || planTrack.scrollLeft <= 2;
      nextPlanButton.disabled = !canScroll || atEnd();

      if (canScroll && cards.length) {
        const styles = window.getComputedStyle(planTrack);
        const gap = parseFloat(styles.columnGap || styles.gap) || 0;
        const step = cards[0].getBoundingClientRect().width + gap;
        const firstVisible = Math.min(cards.length, Math.max(1, Math.round(planTrack.scrollLeft / step) + 1));
        const lastVisible = Math.min(cards.length, firstVisible + 3);
        planStatus.textContent = `Showing ${firstVisible}\u2013${lastVisible} of ${cards.length}`;
      } else {
        planStatus.textContent = '';
      }
    };

    const scrollOnePlan = direction => {
      const firstCard = planTrack.querySelector('.plan-card');
      if (!firstCard) return;

      const styles = window.getComputedStyle(planTrack);
      const gap = parseFloat(styles.columnGap || styles.gap) || 0;
      planTrack.scrollBy({
        left: direction * (firstCard.getBoundingClientRect().width + gap),
        behavior: 'smooth'
      });
    };

    previousPlanButton.addEventListener('click', () => scrollOnePlan(-1));
    nextPlanButton.addEventListener('click', () => scrollOnePlan(1));
    planTrack.addEventListener('scroll', updatePlanControls, { passive: true });

    const planObserver = new MutationObserver(updatePlanControls);
    planObserver.observe(planTrack, { childList: true });

    if (typeof desktopPlans.addEventListener === 'function') {
      desktopPlans.addEventListener('change', updatePlanControls);
    } else {
      desktopPlans.addListener(updatePlanControls);
    }

    window.addEventListener('resize', updatePlanControls, { passive: true });
    window.addEventListener('load', updatePlanControls, { once: true });
    requestAnimationFrame(updatePlanControls);
  }
});
</script>
@include('hosting.partials.collection-plans')
</x-hosting-layout>
