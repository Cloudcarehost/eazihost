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

<x-hosting-layout title="Fast & Reliable WooCommerce Hosting" description="Build, manage, and grow your online store with WooCommerce hosting designed for speed, security, and dependable performance.">
<!-- cch-page-presentation:v2 -->
@section('title', 'WooCommerce Hosting | Make Your Store Sell Faster')
@section('meta_description', 'Keep your WooCommerce store fast, secure & ready for customers. Get optimized hosting with reliable performance, SSL, backups & easy management.')
@section('meta_keywords', 'woocommerce hosting, managed woocommerce hosting, best hosting for woocommerce, affordable woocommerce hosting, secure woocommerce hosting, woocommerce optimized hosting')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            WooCommerce Hosting
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Fast &amp; Reliable <span class="ho-ai-gradient-strong font-bold">WooCommerce Hosting</span>
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Build, manage, and grow your online store with WooCommerce hosting tuned for dynamic product catalogs, fast carts, secure checkouts, and steady customer traffic.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>LiteSpeed &amp; Object Cache</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Free SSL &amp; Daily Backups</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>NVMe Database Performance</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Free Store Migration</span>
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
            <a href="#plansData" class="ho-btn-lime">View WooCommerce Plans</a>
            <a href="#woo-comparison" class="ho-btn-ghost">Compare Store Hosting</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                Optimized for Cart &amp; Checkout
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                99.9% Store Uptime
              </div>
            </div>

            <div class="relative z-10 bg-white/90 rounded-2xl p-2 sm:p-3 border border-[rgba(32,32,32,0.06)]">
              <img src="{{ asset('images/home/eh-cloud-studio-light.jpg') }}"
                   alt="EaziHost WooCommerce Hosting for online stores"
                   class="w-full h-auto rounded-xl object-cover" loading="eager" decoding="async" fetchpriority="high" />
            </div>

            <div class="relative z-10 mt-4 grid grid-cols-3 gap-2 text-center">
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Security</div>
                <div class="text-sm font-bold text-[#262626]">Free SSL + WAF</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Caching</div>
                <div class="text-sm font-bold text-[#262626]">LSCache + Redis</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Scale</div>
                <div class="text-sm font-bold text-[#262626]">Easy Upgrades</div>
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
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-shopping-cart text-[#3e6b03]"></i><span>Checkout-Ready Speed</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-shield-alt text-[#3e6b03]"></i><span>Free SSL &amp; Malware Shield</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-history text-[#3e6b03]"></i><span>Automated Daily Backups</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-headset text-[#3e6b03]"></i><span>24/7 Ecommerce Support</span></div>
      </div>
    </div>
  </section>

  {{-- 3. PLANS & PRICING SECTION --}}
  <section id="plansData" class="ho-plans-section py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Store Hosting Tiers</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">WooCommerce Hosting Plans</h2>
        <p class="text-base sm:text-lg text-[#555555]">Choose a plan tailored for product catalogs, dynamic cart sessions, and busy promotional campaigns.</p>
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

  {{-- 4. BENTO GRID: WHAT IS WOOCOMMERCE HOSTING & WHY SPECIALIZED --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Ecommerce Architecture</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">What Is WooCommerce Hosting?</h2>
        <p class="text-base sm:text-lg text-[#555555]">WooCommerce turns WordPress into a live storefront with dynamic inventory, cart sessions, payment gateways, and order databases that benefit from dedicated optimization.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 ho-bento-blue p-8 lg:p-10 flex flex-col md:flex-row items-center gap-8">
          <div class="md:w-1/2">
            <h3 class="text-2xl lg:text-3xl font-medium text-[#262626] mb-3">Why Your Store Needs Specialized Hosting</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-5">Unlike static blogs, WooCommerce runs dynamic database queries on every cart update and checkout. Dedicated PHP workers, object caching, and NVMe storage eliminate checkout lag.</p>
            <div class="grid grid-cols-2 gap-3 text-xs sm:text-sm font-semibold text-[#262626]">
              <div class="bg-white rounded-xl p-3 border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>WordPress &amp; Woo Ready</div>
              <div class="bg-white rounded-xl p-3 border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Optimized Database IOPS</div>
              <div class="bg-white rounded-xl p-3 border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Dedicated PHP Resources</div>
              <div class="bg-white rounded-xl p-3 border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Room to Scale</div>
            </div>
          </div>
          <div class="md:w-1/2 flex justify-center">
            <img src="{{ asset('images/home/ho-bento-performance.jpg') }}" alt="Scalable WooCommerce store resource optimization" class="w-full max-w-[360px] rounded-2xl object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
          </div>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center text-xl mb-5"><i class="fas fa-rocket"></i></div>
            <h3 class="text-2xl font-medium text-[#262626] mb-3">Launch in 3 Simple Steps</h3>
            <p class="text-sm text-[#555555] mb-5">Go from zero to selling products without manual server troubleshooting.</p>
          </div>
          <ol class="space-y-3 text-sm text-[#262626]">
            <li class="bg-[#f7f7f7] rounded-xl px-4 py-3 font-medium"><strong class="text-[#3e6b03] mr-1.5">1.</strong>Choose a WooCommerce plan matched to store size</li>
            <li class="bg-[#f7f7f7] rounded-xl px-4 py-3 font-medium"><strong class="text-[#3e6b03] mr-1.5">2.</strong>Install WordPress &amp; WooCommerce or migrate free</li>
            <li class="bg-[#f7f7f7] rounded-xl px-4 py-3 font-medium"><strong class="text-[#3e6b03] mr-1.5">3.</strong>Configure payments, products &amp; publish live</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  {{-- 5. DARK SHOWCASE: BUILT FOR STORE PERFORMANCE & SECURITY --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14">
        <div class="max-w-2xl">
          <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Store Stack &amp; Security</span>
          <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium leading-tight mb-4">Everything You Need to Manage Your WooCommerce Store</h2>
          <p class="text-base text-neutral-300 leading-relaxed">NVMe drives, LiteSpeed caching, SSL encryption, WAF protection, and automated daily backups work together to protect every customer session.</p>
        </div>
        <a href="#plansData" class="ho-btn-lime shrink-0">Explore Store Plans</a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach([
          ['Fast Store Performance', 'NVMe SSD storage and LiteSpeed deliver product pages and filters cleanly.', 'fa-bolt'],
          ['Database & Object Caching', 'Keep cart fragments, variations, and customer lookups responsive.', 'fa-database'],
          ['SSL & Checkout Protection', 'Free SSL secures every account login, address entry, and checkout flow.', 'fa-lock'],
          ['Automated Daily Backups', 'Restore files and order databases easily before testing new extensions.', 'fa-history'],
          ['SEO & Core Web Vitals Speed', 'Faster mobile loading lowers bounce rates and supports higher search rankings.', 'fa-search'],
          ['Smooth Scaling Path', 'Move up smoothly as SKU counts, orders, and seasonal traffic multiply.', 'fa-chart-line']
        ] as $card)
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-6 hover:border-[#caf355]/50 transition-colors">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-4"><i class="fas {{ $card[2] }}"></i></div>
          <h3 class="text-lg font-medium mb-2">{{ $card[0] }}</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $card[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 6. STORE TYPES & COMPARISON TABLE --}}
  <section id="woo-comparison" class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">
      <div>
        <div class="text-center max-w-3xl mx-auto mb-12">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">WooCommerce Hosting for Every Type of Online Store</h2>
          <p class="text-base text-[#555555]">Flexible store hosting built for physical inventory, digital downloads, subscriptions, and B2B wholesale catalogs.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          @foreach([
            ['Small Business Stores', 'Launch a dependable online storefront without server management complexity.'],
            ['Growing Ecommerce Brands', 'Handle promotional traffic and expanding product catalogs effortlessly.'],
            ['Digital & Subscription Stores', 'Support member dashboards, downloads, and recurring renewals reliably.'],
            ['B2B & Wholesale Catalogs', 'Keep filtered multi-variant pricing fast for recurring buyers.']
          ] as $store)
          <div class="bg-[#f7f7f7] rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
            <h3 class="text-lg font-bold text-[#262626] mb-2">{{ $store[0] }}</h3>
            <p class="text-sm text-[#555555] leading-relaxed">{{ $store[1] }}</p>
          </div>
          @endforeach
        </div>
      </div>

      <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">WooCommerce Hosting vs Regular Web Hosting</h2>
        </div>
        <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm">
          <table class="w-full text-left border-collapse min-w-[640px] text-sm">
            <thead>
              <tr class="bg-[#262626] text-white">
                <th class="py-4 px-6 font-semibold">Capability</th>
                <th class="py-4 px-6 font-semibold">Regular Web Hosting</th>
                <th class="py-4 px-6 font-semibold text-[#caf355]">WooCommerce Hosting</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[rgba(32,32,32,0.06)]">
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Dynamic Cart &amp; Checkout</td><td class="py-4 px-6 text-[#555555]">General page caching only</td><td class="py-4 px-6 bg-[#f9fcf5] font-medium text-[#262626]">Tuned PHP, object cache &amp; uncached cart handling</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Database Queries</td><td class="py-4 px-6 text-[#555555]">Standard shared DB limits</td><td class="py-4 px-6 bg-[#f9fcf5] font-medium text-[#262626]">High-speed NVMe I/O for order &amp; SKU queries</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Store Security &amp; Backups</td><td class="py-4 px-6 text-[#555555]">Baseline account protection</td><td class="py-4 px-6 bg-[#f9fcf5] font-medium text-[#262626]">SSL, WAF rules &amp; daily automated recovery points</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Growth Path</td><td class="py-4 px-6 text-[#555555]">Limited during traffic spikes</td><td class="py-4 px-6 bg-[#f9fcf5] font-medium text-[#262626]">Easy tier scaling + VPS / Dedicated readiness</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  {{-- 7. MIGRATION & 24/7 SUPPORT --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Zero Downtime</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Free WooCommerce Store Migration</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Move your products, order history, themes, and customer accounts without losing live sales. Test thoroughly before updating DNS.</p>
          <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="Free WooCommerce migration" class="w-full max-w-[360px] mx-auto rounded-2xl mb-6 object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
        </div>
        <a href="{{ route('contact') }}" class="ho-btn-lime w-fit">Request Free Store Migration</a>
      </div>

      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">24/7 Store Support</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Support That Understands WooCommerce</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Get quick answers on PHP limits, SSL certificates, email deliverability, and caching rules from real support engineers 24/7.</p>
          <img src="{{ asset('images/home/ho-support-portrait.jpg') }}" alt="EaziHost WooCommerce support team" class="w-full max-w-[340px] h-56 mx-auto rounded-2xl mb-6 object-cover object-top" loading="lazy" />
        </div>
        <div class="flex flex-wrap gap-3">
          <a href="{{ route('contact') }}" class="ho-btn-lime">Contact Support</a>
          <a href="{{ route('knowledge-base') }}" class="ho-btn-ghost">Knowledge Base</a>
        </div>
      </div>
    </div>
  </section>

  {{-- 8. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Answers to common questions about WooCommerce store resources, SSL, traffic surges, and free store transfers.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Talk to Sales</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['What is WooCommerce hosting?', 'WooCommerce hosting is web hosting optimized for WooCommerce stores. It provides the server resources, performance features, security, and scalability needed to run products, carts, checkout, orders, and other ecommerce functions smoothly.'],
            ['What is the difference between WordPress hosting and WooCommerce hosting?', 'WordPress hosting is designed for general WordPress websites, while WooCommerce hosting is better suited to the demands of online stores. WooCommerce hosting typically focuses more on database performance, server resources, caching, security, and handling dynamic ecommerce activity.'],
            ['Is WooCommerce hosting suitable for beginners?', 'Yes. WooCommerce hosting can be a good choice for beginners because it provides a hosting environment designed for online stores without requiring extensive server management. With EaziHost, beginners also get technical support when they need assistance.'],
            ['Can I migrate my existing WooCommerce website to EaziHost?', 'Yes. EaziHost provides free WooCommerce migration assistance to help move your existing store, including its website files and database. The store can be tested before the final DNS switch.'],
            ['Does WooCommerce hosting include SSL?', 'Yes. EaziHost WooCommerce hosting includes a free SSL certificate, which encrypts the connection between your website and visitors and helps protect data exchanged during browsing and checkout.'],
            ['Can WooCommerce hosting handle high traffic?', 'Yes, provided the hosting plan has sufficient resources for the traffic and workload. EaziHost offers scalable resources, along with performance features such as LiteSpeed, caching, NVMe SSD storage, and Cloudflare CDN to help WooCommerce stores handle increasing demand.'],
            ['What hosting is best for a growing WooCommerce store?', 'The best WooCommerce hosting for a growing store should provide reliable performance, sufficient CPU and RAM, fast storage, caching, security, backups, responsive support, and room to upgrade resources. EaziHost combines these capabilities to provide a flexible hosting foundation as your store grows.']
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

  {{-- 9. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="woo-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>ECOMMERCE INFRASTRUCTURE</span>
        </div>
        <h2 id="woo-launch-cta-heading">Make Your WooCommerce Store Sell Faster</h2>
        <p class="launch-cta__subtitle">Fast checkouts, NVMe speed, free SSL, and automated daily backups built for online retail.</p>
      </div>
      <div class="launch-cta__services">
        <p>Start your online store or explore EaziHost plans:</p>
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plansData"><span>WooCommerce Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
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

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ItemList",
  "name": "WooCommerce Hosting Plans",
  "itemListElement": [
  @foreach($data as $index => $plan)
  {
    "@@type": "Product",
    "position": {{ $index + 1 }},
    "name": "{{ $plan->name }}",
    "description": "WooCommerce hosting optimized for online stores, security and speed.",
    "url": "{{ $plan->product_url }}",
    "image": "{{ asset('images/vectors/woocommerce-hosting.svg') }}",
    "sku": "{{ $plan->slug2 }}",
    "brand": { "@@type": "Brand", "name": "EaziHost" },
    "offers": {
      "@@type": "Offer",
      "priceCurrency": "USD",
      "price": "{{ $plan->usd_monthly }}",
      "availability": "https://schema.org/InStock",
      "url": "{{ $plan->product_url }}"
    }
  }{{ !$loop->last ? ',' : '' }}
  @endforeach
  ]
}
</script>
@endpush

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
                if (i !== icon) i.style.transform = 'rotate(0deg)';
            });
            content.classList.toggle('hidden');
            if (icon) icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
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
