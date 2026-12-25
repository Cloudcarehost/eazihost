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

<x-hosting-layout title="Managed WordPress Hosting That Just Works"
    description="Fast, secure WordPress hosting with the technical work handled for you. EaziHost keeps your website optimized, protected, updated, and ready for your visitors.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Cheap Managed WordPress Hosting | Fast & Secure')
@section('meta_description', 'Looking for cheap managed WordPress hosting? Get hassle-free management, fast speeds, free SSL & reliable support to keep your site running smoothly.')
@section('meta_keywords', 'managed wordpress hosting, fast wordpress hosting, secure wordpress, woocommerce hosting, EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            Managed WordPress Hosting
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Managed WordPress Hosting That Just Works
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Fast, secure WordPress hosting with the technical work handled for you. EaziHost keeps your website optimized, protected, updated, and ready for your visitors.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Fully Managed WordPress</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Free SSL &amp; Daily Backups</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Performance-Optimized Servers</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Expert WordPress Support</span>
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
            <a href="#plansData" class="ho-btn-lime">Get Started Now</a>
            <a href="#wp-stack" class="ho-btn-ghost">Explore WP Stack</a>
          </div>
          <p class="text-xs text-[#555555] flex items-center gap-2"><i class="fas fa-check-circle text-[#3e6b03]"></i> Trusted by Businesses, Agencies &amp; Developers</p>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                LiteSpeed + NVMe WP Engine
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                Auto Backups &amp; Updates
              </div>
            </div>

            <div class="relative z-10 bg-white/90 rounded-2xl p-2 sm:p-3 border border-[rgba(32,32,32,0.06)]">
              <img src="{{ asset('images/home/eh-cloud-studio-light.jpg') }}"
                   fetchpriority="high"
                   alt="WordPress hosting with a site editor, performance, security, and room to grow"
                   width="800" height="540"
                   class="w-full h-auto object-cover rounded-xl" loading="eager" decoding="async">
            </div>

            <div class="relative z-10 mt-4 grid grid-cols-3 gap-2 text-center">
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Caching</div>
                <div class="text-sm font-bold text-[#262626]">LiteSpeed + Redis</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Protocols</div>
                <div class="text-sm font-bold text-[#262626]">HTTP/3 + CDN</div>
              </div>
              <div class="bg-white rounded-xl py-2.5 px-2 border border-[rgba(32,32,32,0.06)]">
                <div class="text-xs text-[#757575]">Security</div>
                <div class="text-sm font-bold text-[#262626]">WAF + SSL</div>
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
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-shield-alt text-[#3e6b03]"></i><span>Managed Security</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-rocket text-[#3e6b03]"></i><span>WordPress Optimized</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-headset text-[#3e6b03]"></i><span>24/7 Expert Support</span></div>
      </div>
    </div>
  </section>

  {{-- 3. PLANS & PRICING SECTION --}}
  <section id="plansData" class="ho-plans-section py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">WordPress Hosting Plans</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Choose the Right Managed WordPress Hosting Plan</h2>
        <p class="text-base sm:text-lg text-[#555555]">Whether you&apos;re launching a new website or managing an established business, there&apos;s a plan to match your needs. Pick the resources you need today and scale comfortably as your website grows.</p>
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

  {{-- 4. BENTO GRID: BUILT-IN RELIABILITY & WHAT IS MANAGED WORDPRESS --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Built-In Reliability</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">What Is Managed WordPress Hosting?</h2>
        <p class="text-base sm:text-lg text-[#555555]">Managed WordPress hosting takes care of the technical side—updates, security, backups, performance tuning, and maintenance—so you can focus on growing your business.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
        <div class="lg:col-span-2 ho-bento-blue p-8 lg:p-10 flex flex-col md:flex-row items-center gap-8">
          <div class="md:w-1/2">
            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-[#caf355] text-[#262626] text-xs font-bold mb-4">WordPress Managed For You</span>
            <h3 class="text-2xl lg:text-3xl font-medium text-[#262626] mb-3">Why Choose Managed WordPress Hosting?</h3>
            <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-5">Your website needs more than server space. Managed WordPress hosting gives you hands-off maintenance, stronger performance, daily backups, and support from specialists who know WordPress inside out.</p>
            <div class="grid grid-cols-2 gap-3 text-sm text-[#262626]">
              <div class="bg-white rounded-xl p-3.5 border border-[rgba(32,32,32,0.06)]"><strong class="block">More Focus</strong><span class="text-xs text-[#555555]">Less server admin</span></div>
              <div class="bg-white rounded-xl p-3.5 border border-[rgba(32,32,32,0.06)]"><strong class="block">Less Maintenance</strong><span class="text-xs text-[#555555]">Updates handled cleanly</span></div>
            </div>
          </div>
          <div class="md:w-1/2 flex justify-center">
            <img src="{{ asset('images/home/eh-hero-laptop-light.jpg') }}" alt="Managed WordPress hosting workspace" class="w-full max-w-[380px] rounded-2xl border border-[rgba(32,32,32,0.08)] shadow-sm object-cover" loading="lazy" />
          </div>
        </div>

        <div class="ho-bento-neutral bg-white p-8 lg:p-10 flex flex-col justify-between">
          <div>
            <div class="w-12 h-12 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center text-xl mb-5"><i class="fas fa-bolt"></i></div>
            <h3 class="text-2xl font-medium text-[#262626] mb-3">Fast, Predictable Delivery</h3>
            <p class="text-sm text-[#555555] leading-relaxed mb-6">NVMe SSD storage paired with LiteSpeed caching keeps pages responsive during everyday traffic and seasonal campaigns.</p>
          </div>
          <div class="grid grid-cols-2 gap-3 text-xs font-semibold text-[#262626]">
            <div class="bg-[#f7f7f7] rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>99.9% Uptime</div>
            <div class="bg-[#f7f7f7] rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Free SSL</div>
            <div class="bg-[#f7f7f7] rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Daily Backups</div>
            <div class="bg-[#f7f7f7] rounded-xl p-3"><i class="fas fa-check text-[#3e6b03] mr-1.5"></i>Free Migration</div>
          </div>
        </div>
      </div>

      {{-- 4 Steps: How Managed WordPress Hosting Works --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
          ['1. Choose Your Plan', 'Pick a Managed WordPress plan with the storage and resources your site needs.'],
          ['2. Install WordPress', 'Launch WordPress immediately without wrestling with manual server setup.'],
          ['3. We Handle the Tech', 'EaziHost manages updates, security layers, backups, and performance tuning.'],
          ['4. Focus on Growth', 'Publish content, serve customers, and grow while your stack stays tuned.']
        ] as $step)
        <div class="bg-white rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
          <h4 class="font-bold text-base text-[#262626] mb-2">{{ $step[0] }}</h4>
          <p class="text-sm text-[#555555] leading-relaxed">{{ $step[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 5. DARK SHOWCASE: EVERYTHING YOUR WORDPRESS SITE NEEDS + AI WORKFLOWS --}}
  <section id="wp-stack" class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14">
        <div class="max-w-2xl">
          <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">The Complete WordPress Stack</span>
          <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium leading-tight mb-4">Everything Your WordPress Website Needs</h2>
          <p class="text-base text-neutral-300 leading-relaxed">Good hosting is how every layer works together—storage, web server, object caching, security, backups, and WordPress management.</p>
        </div>
        <a href="#plansData" class="ho-btn-lime shrink-0">Choose WP Plan</a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-14">
        @foreach([
          ['LiteSpeed Web Server & NVMe SSD', 'High-speed storage paired with LiteSpeed keeps dynamic WordPress pages snappy.', 'fa-bolt'],
          ['Free SSL & Malware Protection', 'Automated SSL encryption and proactive threat scanning built into every site.', 'fa-shield-alt'],
          ['Automated Daily Backups', 'Keep clean daily restore points ready whenever you push updates or edits.', 'fa-history'],
          ['CDN & HTTP/3 Protocols', 'Deliver static assets swiftly across global regions with modern HTTP/3.', 'fa-globe'],
          ['PHP 8.x & MariaDB / MySQL', 'Run modern WordPress themes and plugins on current PHP and fast databases.', 'fa-code'],
          ['WordPress & cPanel Tools', 'Intuitive panel access for staging, cron jobs, DNS, and file management.', 'fa-sliders-h'],
          ['Redis & Object Cache', 'Cut unnecessary database queries for busy stores and membership websites.', 'fa-database'],
          ['A Fully Managed Experience', 'Core updates, plugin checks, performance monitoring, and ongoing tuning.', 'fa-sync']
        ] as $item)
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-6 hover:border-[#caf355]/50 transition-colors">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-4"><i class="fas {{ $item[2] }}"></i></div>
          <h3 class="text-lg font-medium mb-2">{{ $item[0] }}</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $item[1] }}</p>
        </div>
        @endforeach
      </div>

      {{-- Build Smarter with AI Callout --}}
      <div class="bg-[#171717] border border-white/10 rounded-[28px] p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7">
          <span class="inline-flex items-center px-3 py-1 rounded-lg bg-[#caf355] text-[#262626] text-xs font-bold mb-4">AI-Ready WordPress Hosting</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-white mb-3">Build Smarter WordPress Websites With AI</h3>
          <p class="text-sm sm:text-base text-neutral-300 leading-relaxed mb-4">Speed up content creation, page prototyping, troubleshooting, and development workflows while hosting on fast, managed infrastructure.</p>
          <a href="{{ route('ai-builder') }}" class="ho-btn-lime">Explore AI Tools</a>
        </div>
        <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
          <div class="bg-[#222222] rounded-2xl p-5 border border-white/10">
            <h4 class="font-bold text-white mb-1">Content &amp; Layout Speed</h4>
            <p class="text-xs text-neutral-400">Draft copy and refine layouts faster without slowing launch timelines.</p>
          </div>
          <div class="bg-[#222222] rounded-2xl p-5 border border-white/10">
            <h4 class="font-bold text-white mb-1">Smart Diagnostics</h4>
            <p class="text-xs text-neutral-400">Streamline developer workflows alongside automated backups and staging.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 6. PERFORMANCE & SECURITY TWO-COLUMN SECTION --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">
      <div class="text-center max-w-3xl mx-auto">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Core Foundation</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] mb-4">Fast. Secure. Uncompromised.</h2>
        <p class="text-base text-[#555555]">Multi-layered optimization and security keep WooCommerce stores, business sites, and high-traffic blogs responsive around the clock.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#f7f7f7] rounded-[32px] p-8 sm:p-12 border border-[rgba(32,32,32,0.06)]">
        <div class="lg:col-span-6 space-y-5">
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626]">Performance Optimization &amp; Security Protection</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed">We pair LiteSpeed Web Server, NVMe SSD storage, and CDN/HTTP3 support with Web Application Firewall (WAF), SSL encryption, login hardening, automated backups, and DDoS mitigation.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm text-[#262626]">
            @foreach(['SSL Protection', 'Web Application Firewall (WAF)', 'Automated Backups', 'Malware Scanning & Protection', 'Website Uptime Monitoring', 'DDoS Mitigation'] as $sec)
            <div class="flex items-center gap-2.5 bg-white rounded-xl px-4 py-3 border border-[rgba(32,32,32,0.06)] font-medium">
              <i class="fas fa-check text-[#3e6b03]"></i><span>{{ $sec }}</span>
            </div>
            @endforeach
          </div>
        </div>
        <div class="lg:col-span-6 flex justify-center">
          <img src="{{ asset('images/home/ho-bento-performance.jpg') }}" alt="WordPress performance architecture" class="w-full max-w-[460px] rounded-2xl shadow-lg object-cover" loading="lazy" />
        </div>
      </div>

      {{-- Managed WordPress Audiences Grid --}}
      <div>
        <div class="text-center max-w-3xl mx-auto mb-12">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Is Managed WordPress Hosting Right for You?</h2>
          <p class="text-base text-[#555555]">Ideal for creators, stores, and teams who would rather focus on growth than server housekeeping.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach([
            ['Bloggers', 'images/wordpress-audiences/bloggers.webp', 'Spend more time writing and publishing while we handle updates, backups, and maintenance.'],
            ['Small Businesses', 'images/wordpress-audiences/small-businesses.webp', 'Keep enquiries and bookings flowing smoothly with reliable hosting and less technical overhead.'],
            ['Agencies', 'images/wordpress-audiences/agencies.webp', 'Manage client WordPress sites in a consistent, dependable environment.'],
            ['Developers', 'images/wordpress-audiences/developers.webp', 'Focus on building themes and features while we keep the stack optimized.'],
            ['WooCommerce', 'images/wordpress-audiences/woocommerce.webp', 'Power carts, product catalogs, and checkouts with NVMe speed and daily backups.'],
            ['Enterprises', 'images/wordpress-audiences/enterprises.webp', 'Reduce day-to-day operational overhead for business-critical web applications.']
          ] as $aud)
          <div class="bg-[#f7f7f7] rounded-3xl overflow-hidden border border-[rgba(32,32,32,0.06)] flex flex-col">
            <img src="{{ asset($aud[1]) }}" alt="{{ $aud[0] }}" width="768" height="512" class="w-full h-48 object-cover" loading="lazy" />
            <div class="p-6">
              <h3 class="text-lg font-bold text-[#262626] mb-1.5">{{ $aud[0] }}</h3>
              <p class="text-sm text-[#555555] leading-relaxed">{{ $aud[2] }}</p>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Managed vs Shared Comparison Table --}}
      <div class="max-w-5xl mx-auto">
        <div class="text-center mb-10">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Managed WordPress Hosting vs Shared Hosting</h2>
          <p class="text-base text-[#555555]">Compare hands-off WordPress optimization against general-purpose shared hosting.</p>
        </div>
        <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm">
          <table class="w-full text-left border-collapse min-w-[640px] text-sm">
            <thead>
              <tr class="bg-[#262626] text-white">
                <th class="py-4 px-6 font-semibold">Feature</th>
                <th class="py-4 px-6 font-semibold">Shared Hosting</th>
                <th class="py-4 px-6 font-semibold text-[#caf355]">Managed WordPress Hosting</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[rgba(32,32,32,0.06)]">
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Server Environment</td><td class="py-4 px-6 text-[#555555]">General-purpose web hosting</td><td class="py-4 px-6 font-semibold text-[#262626] bg-[#f9fcf5]">Tuned specifically for WordPress &amp; WooCommerce</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Updates &amp; Maintenance</td><td class="py-4 px-6 text-[#555555]">Self-managed by website owner</td><td class="py-4 px-6 font-semibold text-[#262626] bg-[#f9fcf5]">Managed updates &amp; routine tuning included</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Caching &amp; Speed</td><td class="py-4 px-6 text-[#555555]">Standard server caching</td><td class="py-4 px-6 font-semibold text-[#262626] bg-[#f9fcf5]">LiteSpeed + Object/Redis caching + HTTP/3</td></tr>
              <tr><td class="py-4 px-6 font-semibold text-[#262626]">Security &amp; Backups</td><td class="py-4 px-6 text-[#555555]">Standard shared protections</td><td class="py-4 px-6 font-semibold text-[#262626] bg-[#f9fcf5]">WordPress WAF, daily automated backups &amp; monitoring</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  {{-- 7. MIGRATION & 24/7 CONCIERGE SUPPORT --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Zero Downtime</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Expert-Assisted WordPress Migration</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Already have a WordPress website elsewhere? Our specialists transfer your files, databases, plugins, and DNS records smoothly with minimal disruption.</p>
          <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="Expert-assisted WordPress migration" class="w-full max-w-[360px] mx-auto rounded-2xl mb-6 object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
        </div>
        <a href="{{ route('contact') }}" class="ho-btn-lime w-fit">Request Free Migration</a>
      </div>

      <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">24/7 Concierge Support</span>
          <h3 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">WordPress Experts Ready 24/7</h3>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">No tiered runarounds—reach real people who understand WordPress, WooCommerce, DNS, SSL, and server tuning whenever you need help.</p>
          <img src="{{ asset('images/home/ho-support-portrait.jpg') }}" alt="EaziHost WordPress support team" class="w-full max-w-[340px] h-56 mx-auto rounded-2xl mb-6 object-cover object-top" loading="lazy" />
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
          <p class="text-base text-[#555555] mb-6">Everything you need to know about Managed WordPress Hosting, WooCommerce support, backups, and free site migrations.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Talk to WordPress Team</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['What Is Managed WordPress Hosting?', 'Managed WordPress hosting is a service where the provider handles key technical tasks for your WordPress website. This includes updates, security, backups, performance management, and hosting support.'],
            ['Is Managed WordPress Hosting Worth It?', 'Yes, especially for businesses and growing websites that do not want to manage hosting tasks themselves. It saves time while providing a more secure, maintained, and performance-focused WordPress environment.'],
            ['What Is the Difference Between Managed WordPress Hosting and Shared Hosting?', 'Managed WordPress hosting is built specifically for WordPress and includes more hands-on management and support. Shared hosting is a general hosting service where website owners typically handle more maintenance themselves.'],
            ['Is Managed WordPress Hosting Good for WooCommerce?', 'Yes. Managed WordPress hosting provides the performance, security, backups, and support that WooCommerce stores need. It is particularly useful for stores handling regular visitors, orders, and growing product catalogs.'],
            ['Can I Move My Existing WordPress Website to Managed Hosting?', 'Yes, you can migrate an existing WordPress website to managed hosting without rebuilding it. EaziHost also provides free migration assistance to make the transfer easier.']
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
  <section class="launch-cta" aria-labelledby="wp-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>MANAGED WORDPRESS PLATFORM</span>
        </div>
        <h2 id="wp-launch-cta-heading">Launch Your WordPress Website with EaziHost</h2>
        <p class="launch-cta__subtitle">NVMe speed, LiteSpeed caching, daily backups, and 24/7 WordPress support—ready in minutes.</p>
      </div>
      <div class="launch-cta__services">
        <p>Start with WordPress or explore other EaziHost infrastructure:</p>
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plansData"><span>WordPress Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.dedicated') }}"><span>Dedicated Servers</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.woocommerce') }}"><span>WooCommerce Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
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
    {
      "@@type": "Question",
      "name": "What Is Managed WordPress Hosting?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Managed WordPress hosting is a service where the provider handles key technical tasks for your WordPress website. This includes updates, security, backups, performance management, and hosting support."
      }
    },
    {
      "@@type": "Question",
      "name": "Is Managed WordPress Hosting Worth It?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, especially for businesses and growing websites that do not want to manage hosting tasks themselves. It saves time while providing a more secure, maintained, and performance-focused WordPress environment."
      }
    },
    {
      "@@type": "Question",
      "name": "What Is the Difference Between Managed WordPress Hosting and Shared Hosting?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Managed WordPress hosting is built specifically for WordPress and includes more hands-on management and support. Shared hosting is a general hosting service where website owners typically handle more maintenance themselves."
      }
    },
    {
      "@@type": "Question",
      "name": "Is Managed WordPress Hosting Good for WooCommerce?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes. Managed WordPress hosting provides the performance, security, backups, and support that WooCommerce stores need. It is particularly useful for stores handling regular visitors, orders, and growing product catalogs."
      }
    },
    {
      "@@type": "Question",
      "name": "Can I Move My Existing WordPress Website to Managed Hosting?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Yes, you can migrate an existing WordPress website to managed hosting without rebuilding it. EaziHost also provides free migration assistance to make the transfer easier."
      }
    }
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
                btn.classList.remove('text-gray-600', 'hover:text-gray-900');
                btn.classList.add('bg-primary-hover', 'text-white');
            } else {
                btn.classList.add('text-gray-600', 'hover:text-gray-900');
                btn.classList.remove('bg-primary-hover', 'text-white');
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
                descEl.textContent = 'Billed monthly';
                origEl.classList.add('hidden');
                discountBadge.classList.add('hidden');
            } else {
                const activeButton = Array.from(billingBtns)
                    .find(button => button.dataset.period === period);
                const months = Number(activeButton?.dataset.months) || 1;

                displayPrice = periodPrice / months;
                const normalTotal = monthlyPrice * months;
                savings = ((normalTotal - periodPrice) / normalTotal) * 100;

                descEl.textContent = `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;

                if (savings > 0.01) {
                    origEl.textContent = `${curr}${normalTotal.toFixed(2)}`;
                    origEl.classList.remove('hidden');
                    discountVal.textContent = Math.round(savings);
                    discountBadge.classList.remove('hidden');
                } else {
                    origEl.classList.add('hidden');
                    discountBadge.classList.add('hidden');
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
