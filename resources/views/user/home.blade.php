@php
  $startingPrice = null;
  $originalStartingPrice = null;
  $maxDiscount = 0;
  $currencyPrefix = data_get($data->first(), 'currency.symbol', '$');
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
      $originalStartingPrice = isset($plan->usd_monthly) && $plan->usd_monthly > $price ? (float) $plan->usd_monthly : null;
      $maxDiscount = $discount;
      $currencyPrefix = data_get($plan, 'currency.symbol', $currencyPrefix);
    }
  }
@endphp

<x-user-layout>
<!-- cch-page-presentation:v2 -->
  @section('title', 'Web Hosting, VPS and Dedicated Servers | EaziHost')
  @section('meta_description', 'Power your website with EaziHost. Fast, secure web hosting, WordPress, VPS, cloud, and dedicated servers with NVMe SSD, free SSL, and 24/7 support.')

  <div class="ho-page bg-white text-[#262626]">

    {{-- 1. HERO SECTION (HostOnce layout + EaziHost content & storefront visual) --}}
    <section aria-labelledby="home-hero-heading" class="ho-bg-white">
      <div class="pt-6 pb-10 md:pt-10 lg:pt-[72px] md:pb-[60px] w-full bg-white">
        <div class="mx-auto relative max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
          <div class="relative grid grid-cols-1 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:grid-rows-[auto_1fr] gap-x-10 gap-y-8 lg:gap-y-5 lg:gap-x-[60px] xl:gap-x-[100px] items-start">

            {{-- Hero Title & Starting Price --}}
            <div class="order-1 lg:order-none flex w-full flex-col items-start lg:max-w-[620px] gap-4 lg:mt-[40px]">
              <h1 id="home-hero-heading" class="text-[#262626] m-0 font-medium text-[40px] sm:text-[44px] xl:text-[56px] leading-[1.24] xl:leading-[1.22] tracking-[-0.015em]">
                4x Faster &amp; Secure<br>
                <span>Hosting </span>
                <span class="inline-flex items-start font-bold">
                  <span class="ho-ai-gradient">Built for</span>
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="mx-1.5 mt-2 shrink-0" aria-hidden="true">
                    <path d="M15.6539 7.51188C16.1154 7.57843 16.1154 8.42156 15.6539 8.48811C10.6462 9.21071 9.21071 10.6462 8.48811 15.6539C8.42156 16.1154 7.57843 16.1154 7.51188 15.6539C6.78928 10.6462 5.35371 9.21071 0.346119 8.48811C-0.115373 8.42156 -0.115373 7.57843 0.346119 7.51188C5.35371 6.78928 6.78928 5.35371 7.51188 0.346119C7.57843 -0.115373 8.42156 -0.115373 8.48811 0.346119C9.21071 5.35371 10.6462 6.78928 15.6539 7.51188Z" fill="#23BA3A"/>
                  </svg>
                  <span class="ho-ai-gradient-strong">Growth</span>
                </span>
              </h1>

              <div data-home-starting-offer="true" class="flex items-center gap-y-1 gap-x-2.5 flex-wrap lg:flex-nowrap min-h-[38px] lg:min-h-[42px]">
                <span class="w-full sm:w-fit sm:mt-1 flex items-center gap-1.5">
                  <span class="text-sm lg:text-base font-normal leading-[1.75] text-[#555555] whitespace-nowrap">Starting from</span>
                  @if ($originalStartingPrice !== null)
                    <span class="hero-original-price text-sm lg:text-base font-normal leading-[1.75] text-[#555555] line-through whitespace-nowrap">{{ $currencyPrefix }}{{ number_format($originalStartingPrice, 2) }}</span>
                  @endif
                </span>
                <div class="home-price-unit flex items-baseline gap-0.5 hero-price-container">
                  <span class="hero-currency text-xl lg:text-2xl font-semibold leading-[1.34] text-[#262626] whitespace-nowrap">{{ $currencyPrefix }}</span><span class="hero-price text-xl lg:text-2xl font-semibold leading-[1.34] text-[#262626] whitespace-nowrap">{{ $startingPrice !== null ? number_format($startingPrice, 2) : '1.13' }}</span><span class="text-sm lg:text-base leading-[1.75] font-medium text-[#262626] whitespace-nowrap">/month</span>
                </div>
                <div class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} flex items-center gap-1 px-2 py-0.5 bg-[#caf355] border border-white/10 rounded-lg self-center shrink-0">
                  <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none" aria-hidden="true">
                    <path d="M8.39244 3.5729L6.43006 1.61052C6.01852 1.19898 5.45104 0.97805 4.87055 1.00837L2.70456 1.11234C1.83817 1.15133 1.14938 1.84011 1.10606 2.70217L1.0021 4.86816C0.976104 5.44864 1.1927 6.01613 1.60424 6.42767L3.56662 8.39005C4.37238 9.19579 5.68063 9.19579 6.49071 8.39005L8.39244 6.48831C9.20252 5.6869 9.20252 4.37864 8.39244 3.5729ZM3.91751 5.16706C3.22873 5.16706 2.6699 4.60824 2.6699 3.91946C2.6699 3.23067 3.22873 2.67185 3.91751 2.67185C4.6063 2.67185 5.16513 3.23067 5.16513 3.91946C5.16513 4.60824 4.6063 5.16706 3.91751 5.16706Z" fill="#262626"/>
                  </svg>
                  <span class="text-[0.75rem] font-bold leading-[1.7] text-[#262626] whitespace-nowrap">Save <span class="hero-discount-percent">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%</span>
                </div>
              </div>
            </div>

            {{-- Hero Right Column: Layered HostOnce-style Visual Showcase with EaziHost Art --}}
            <div class="order-3 lg:order-none lg:row-span-2 relative w-full max-w-[780px] mx-auto lg:ms-auto">
              <div class="relative w-full rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-4 sm:p-7 lg:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
                <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-[#accc54]/20 blur-3xl" aria-hidden="true"></div>

                {{-- Top Floating Status Badges --}}
                <div class="relative z-20 flex flex-wrap items-center justify-between gap-3 mb-4">
                  <div class="inline-flex items-center gap-2.5 bg-[#262626] text-white rounded-2xl px-4 py-2.5 shadow-[0_12px_36px_rgba(0,0,0,0.16)]">
                    <span class="w-6 h-6 rounded-lg bg-[#caf355] text-[#262626] flex items-center justify-center shrink-0">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <span class="text-xs sm:text-sm font-medium text-white">Your Website is Protected</span>
                  </div>

                  <div class="inline-flex items-center gap-2 bg-white/95 backdrop-blur rounded-2xl px-3.5 py-2 border border-[rgba(32,32,32,0.06)] shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                    <span class="text-xs font-semibold text-[#262626]">99.9% Uptime</span>
                    <span class="text-xs text-[#757575]">· NVMe &amp; LiteSpeed</span>
                  </div>
                </div>

                {{-- Main Showcase Browser Frame using EaziHost Storefront Artwork --}}
                <div class="relative z-10 rounded-2xl bg-white border border-[rgba(32,32,32,0.08)] shadow-[0_18px_50px_rgba(0,0,0,0.08)] overflow-hidden">
                  <div class="flex items-center justify-between px-4 py-3 border-b border-[#ededed] bg-[#fafafa]">
                    <div class="flex items-center gap-1.5">
                      <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f57]"></span>
                      <span class="w-2.5 h-2.5 rounded-full bg-[#febc2e]"></span>
                      <span class="w-2.5 h-2.5 rounded-full bg-[#28c840]"></span>
                    </div>
                    <div class="hidden sm:flex items-center gap-5 text-xs font-medium text-[#555555]">
                      <span class="font-bold tracking-[0.18em] text-[#262626]">EAZIHOST</span>
                      <span>NVMe SSD</span>
                      <span>Free SSL</span>
                    </div>
                    <a href="#plans" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-[11px] font-bold">
                      Launch Site
                    </a>
                  </div>

                  <div class="grid grid-cols-1 sm:grid-cols-[1.05fr_0.95fr] gap-5 p-5 sm:p-6 items-center">
                    <div class="flex flex-col gap-3">
                      <span class="inline-flex items-center gap-1.5 w-fit px-2.5 py-0.5 rounded-full bg-[#f9fcf5] border border-[#e5f0c9] text-[11px] font-bold text-[#3e6b03]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#77a020]"></span>
                        DEPENDABLE INFRASTRUCTURE
                      </span>
                      <h3 class="text-2xl sm:text-[26px] font-medium text-[#262626] leading-[1.22] tracking-tight">
                        Fast, Reliable Hosting Ready to Scale
                      </h3>
                      <p class="text-xs sm:text-sm text-[#555555] leading-relaxed">
                        NVMe SSD storage, LiteSpeed Enterprise caching, daily backups, and 24/7 support built for real-world traffic.
                      </p>
                      <div class="flex items-center gap-3 pt-1">
                        <div class="rounded-xl bg-[#f7f7f7] px-3 py-2 border border-[#ededed]">
                          <div class="text-[10px] uppercase tracking-wider text-[#757575] font-semibold">Websites</div>
                          <div class="text-sm font-bold text-[#262626]">5,000+ Hosted</div>
                        </div>
                        <div class="rounded-xl bg-[#f7f7f7] px-3 py-2 border border-[#ededed]">
                          <div class="text-[10px] uppercase tracking-wider text-[#757575] font-semibold">Support</div>
                          <div class="text-sm font-bold text-[#3e6b03]">24/7 Live Help</div>
                        </div>
                      </div>
                    </div>

                    <div class="rounded-2xl overflow-hidden bg-[#f5f3ec] border border-[rgba(32,32,32,0.06)]">
                      <img src="{{ asset('images/home/eh-hero-laptop-light.jpg') }}"
                        alt="EaziHost modern website storefront running on managed hosting"
                        width="560" height="420"
                        class="w-full h-[220px] sm:h-[250px] object-cover"
                        loading="eager" decoding="async" fetchpriority="high">
                    </div>
                  </div>
                </div>

                {{-- Bottom Floating AI Builder / Launch Pill --}}
                <div class="relative z-20 mt-4 sm:mt-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                  <div class="flex items-center gap-3 bg-white rounded-2xl px-4 py-3 border border-[rgba(32,32,32,0.08)] shadow-[0_12px_36px_rgba(0,0,0,0.09)] flex-1">
                    <span class="w-8 h-8 rounded-xl bg-[#f9fcf5] border border-[#e5f0c9] flex items-center justify-center shrink-0">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M15.6539 7.51188C16.1154 7.57843 16.1154 8.42156 15.6539 8.48811C10.6462 9.21071 9.21071 10.6462 8.48811 15.6539C8.42156 16.1154 7.57843 16.1154 7.51188 15.6539C6.78928 10.6462 5.35371 9.21071 0.346119 8.48811C-0.115373 8.42156 -0.115373 7.57843 0.346119 7.51188C5.35371 6.78928 6.78928 5.35371 7.51188 0.346119C7.57843 -0.115373 8.42156 -0.115373 8.48811 0.346119C9.21071 5.35371 10.6462 6.78928 15.6539 7.51188Z" fill="#23BA3A"/>
                      </svg>
                    </span>
                    <span class="text-xs sm:text-sm text-[#434343] font-medium truncate">Free Website Migration, SSL &amp; Daily Backups Included</span>
                  </div>
                  <a href="{{ route('ai-builder') }}" class="ho-btn-lime px-5 py-3 text-xs sm:text-sm rounded-2xl shrink-0">
                    Try AI Builder &rarr;
                  </a>
                </div>
              </div>
            </div>

            {{-- Hero Left Bottom: Interactive Project Advisor & EaziHost Trust Checks --}}
            <div class="order-2 lg:order-none flex w-full flex-col lg:max-w-[620px] gap-6">
              <div class="flex flex-col gap-3 w-full">
                <div class="hosting-plan-prompt w-full shadow-[0_8px_30px_rgba(0,0,0,0.04)]">
                  <div class="p-4 flex flex-col gap-3">
                    <div class="flex items-start gap-2.5 home-project-field rounded-xl p-3">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" class="mt-1 shrink-0" aria-hidden="true">
                        <path d="M15.6539 7.51188C16.1154 7.57843 16.1154 8.42156 15.6539 8.48811C10.6462 9.21071 9.21071 10.6462 8.48811 15.6539C8.42156 16.1154 7.57843 16.1154 7.51188 15.6539C6.78928 10.6462 5.35371 9.21071 0.346119 8.48811C-0.115373 8.42156 -0.115373 7.57843 0.346119 7.51188C5.35371 6.78928 6.78928 5.35371 7.51188 0.346119C7.57843 -0.115373 8.42156 -0.115373 8.48811 0.346119C9.21071 5.35371 10.6462 6.78928 15.6539 7.51188Z" fill="#23BA3A"/>
                      </svg>
                      <textarea id="hero-project-input" rows="2" placeholder="Tell us about your website (e.g., online store, WordPress blog, Node.js app, or business site)..."
                        class="w-full bg-transparent text-sm text-[#262626] placeholder:text-[#757575] leading-relaxed"></textarea>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                      <button type="button" data-project-preset="Online Store with WooCommerce and fast checkout"
                        class="hero-preset-btn inline-flex items-center gap-1.5 py-1 px-2.5 text-xs leading-[1.7] font-medium rounded-lg cursor-pointer transition-colors bg-black/[0.03] text-[#555555] hover:bg-black/[0.07]" aria-pressed="false">
                        <span aria-hidden="true">+</span><span>Online Store</span>
                      </button>
                      <button type="button" data-project-preset="WordPress Site with LiteSpeed caching and daily backups"
                        class="hero-preset-btn inline-flex items-center gap-1.5 py-1 px-2.5 text-xs leading-[1.7] font-medium rounded-lg cursor-pointer transition-colors bg-black/[0.03] text-[#555555] hover:bg-black/[0.07]" aria-pressed="false">
                        <span aria-hidden="true">+</span><span>WordPress Site</span>
                      </button>
                      <button type="button" data-project-preset="Business Website with free SSL and email"
                        class="hero-preset-btn inline-flex items-center gap-1.5 py-1 px-2.5 text-xs leading-[1.7] font-medium rounded-lg cursor-pointer transition-colors bg-black/[0.03] text-[#555555] hover:bg-black/[0.07]" aria-pressed="false">
                        <span aria-hidden="true">+</span><span>Business Website</span>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap gap-4 w-full">
                <button type="button" id="suggest-hosting-btn" class="ho-btn-lime flex-1 basis-[240px] px-8 py-4 sm:py-5 text-sm lg:text-base">
                  <span class="whitespace-nowrap">Suggest Perfect Hosting</span>
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M15.6539 7.51188C16.1154 7.57843 16.1154 8.42156 15.6539 8.48811C10.6462 9.21071 9.21071 10.6462 8.48811 15.6539C8.42156 16.1154 7.57843 16.1154 7.51188 15.6539C6.78928 10.6462 5.35371 9.21071 0.346119 8.48811C-0.115373 8.42156 -0.115373 7.57843 0.346119 7.51188C5.35371 6.78928 6.78928 5.35371 7.51188 0.346119C7.57843 -0.115373 8.42156 -0.115373 8.48811 0.346119C9.21071 5.35371 10.6462 6.78928 15.6539 7.51188Z" fill="#262626"/>
                  </svg>
                </button>
                <a href="#plans" class="ho-btn-ghost flex-1 basis-[200px] px-8 py-4 sm:py-5 text-sm lg:text-base">
                  Compare Plans
                </a>
              </div>

              <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-[#e5f0c9] text-[#3e6b03] flex items-center justify-center text-xs"><i class="fas fa-check"></i></span>
                  <span class="text-sm lg:text-base text-[#262626] font-medium">NVMe SSD Storage</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-[#e5f0c9] text-[#3e6b03] flex items-center justify-center text-xs"><i class="fas fa-check"></i></span>
                  <span class="text-sm lg:text-base text-[#262626] font-medium">LiteSpeed Enterprise</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-full bg-[#e5f0c9] text-[#3e6b03] flex items-center justify-center text-xs"><i class="fas fa-check"></i></span>
                  <span class="text-sm lg:text-base text-[#262626] font-medium">Free SSL &amp; 24/7 Support</span>
                </div>
              </div>
            </div>

          </div>

          {{-- Tech Stack & Trust Strip (Restoring old Section 2 "Hosting You Can Count On") --}}
          <div class="mt-14 lg:mt-[76px] pt-8 border-t border-[rgba(32,32,32,0.06)] flex flex-col md:flex-row items-center justify-between gap-6">
            <span class="text-sm font-medium text-[#555555]">Hosting You Can Count On — Built for modern stacks</span>
            <div class="flex flex-wrap justify-center items-center gap-7 md:gap-10 text-[#434343]">
              <div class="flex items-center gap-2"><i class="fab fa-wordpress text-xl text-[#262626]"></i><span class="font-semibold text-sm">WordPress</span></div>
              <div class="flex items-center gap-2"><i class="fab fa-laravel text-xl text-[#262626]"></i><span class="font-semibold text-sm">Laravel</span></div>
              <div class="flex items-center gap-2"><i class="fab fa-react text-xl text-[#262626]"></i><span class="font-semibold text-sm">React</span></div>
              <div class="flex items-center gap-2"><i class="fab fa-node-js text-xl text-[#262626]"></i><span class="font-semibold text-sm">Node.js</span></div>
              <div class="flex items-center gap-2"><i class="fab fa-php text-xl text-[#262626]"></i><span class="font-semibold text-sm">PHP 8</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- 2. HOSTING SOLUTIONS FOR EVERY WEBSITE (Old EaziHost Section 5 in HostOnce Card Grid) --}}
    <section id="hosting-options" class="ho-bg-tint w-full bg-[rgba(32,32,32,0.02)] py-14 px-5 sm:py-[100px] sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="max-w-[100rem] mx-auto flex flex-col gap-6 sm:gap-12">
        <div class="flex flex-col items-start md:items-center md:text-center gap-3 max-w-3xl md:mx-auto">
          <div class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
            <span>HOSTING SOLUTIONS</span>
          </div>
          <h2 class="text-[#262626] text-3xl sm:text-5xl font-medium leading-[1.26]">
            Hosting Solutions for Every Website
          </h2>
          <p class="text-[#555555] text-sm sm:text-base leading-[1.75]">
            Whether it is a new website, growing business, online store, or resource-heavy application, EaziHost offers hosting solutions suited to different website requirements.
          </p>
        </div>

        {{-- Primary 4-Column HostOnce Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-8">
          <a href="{{ route('hosting.shared') }}" class="bg-white rounded-3xl p-6 sm:p-8 flex flex-col gap-4 shadow-[0_0_80px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_60px_rgba(0,0,0,0.1)] transition-all duration-300 border border-[rgba(32,32,32,0.04)]">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center shrink-0 text-[#1a2617]" style="background:linear-gradient(135deg, #CAF355 10.42%, #86EFAC 89.58%)">
              <i class="fas fa-server text-xl"></i>
            </div>
            <h3 class="text-[#262626] text-xl sm:text-2xl font-medium leading-[1.34]">Shared Hosting</h3>
            <p class="text-sm text-[#555555] leading-relaxed">An affordable starting point for personal websites, blogs, portfolios, and small business websites that need reliable everyday hosting.</p>
            <div class="flex flex-col gap-3 w-full mt-auto pt-2">
              <div class="flex gap-2 items-center flex-wrap">
                <span class="text-[#3e6b03] text-[10px] sm:text-xs font-bold tracking-[0.96px]">*BEST FOR</span>
                <span class="bg-[#f7f7f7] border border-[#ededed] px-2 py-0.5 rounded-lg text-[#555555] text-[10px] sm:text-xs font-bold">STARTERS &amp; BLOGS</span>
              </div>
              <div class="flex gap-1 items-start w-full">
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#e5f0c9]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#e5f0c9]"></div>
              </div>
            </div>
          </a>

          <a href="{{ route('hosting.wordpress') }}" class="bg-white rounded-3xl p-6 sm:p-8 flex flex-col gap-4 shadow-[0_0_80px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_60px_rgba(0,0,0,0.1)] transition-all duration-300 border border-[rgba(32,32,32,0.04)]">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center shrink-0 text-[#1a2617]" style="background:linear-gradient(135deg, #CAF355 10.42%, #3FBCF4 89.58%)">
              <i class="fab fa-wordpress text-2xl"></i>
            </div>
            <h3 class="text-[#262626] text-xl sm:text-2xl font-medium leading-[1.34]">WordPress Hosting</h3>
            <p class="text-sm text-[#555555] leading-relaxed">Optimized hosting for WordPress websites, offering a convenient environment for creating, managing, and growing content-driven websites.</p>
            <div class="flex flex-col gap-3 w-full mt-auto pt-2">
              <div class="flex gap-2 items-center flex-wrap">
                <span class="text-[#3e6b03] text-[10px] sm:text-xs font-bold tracking-[0.96px]">*BEST FOR</span>
                <span class="bg-[#f7f7f7] border border-[#ededed] px-2 py-0.5 rounded-lg text-[#555555] text-[10px] sm:text-xs font-bold">GROWTH &amp; MANAGED WP</span>
              </div>
              <div class="flex gap-1 items-start w-full">
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#e5f0c9]"></div>
              </div>
            </div>
          </a>

          <a href="{{ route('hosting.vps') }}" class="bg-white rounded-3xl p-6 sm:p-8 flex flex-col gap-4 shadow-[0_0_80px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_60px_rgba(0,0,0,0.1)] transition-all duration-300 border border-[rgba(32,32,32,0.04)]">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center shrink-0 text-[#1a2617]" style="background:linear-gradient(135deg, #CAF355 10.42%, #FF8080 89.58%)">
              <i class="fas fa-cubes text-xl"></i>
            </div>
            <h3 class="text-[#262626] text-xl sm:text-2xl font-medium leading-[1.34]">VPS Hosting</h3>
            <p class="text-sm text-[#555555] leading-relaxed">Get dedicated resources and greater control with VPS hosting designed for websites, applications, and projects that need more power.</p>
            <div class="flex flex-col gap-3 w-full mt-auto pt-2">
              <div class="flex gap-2 items-center flex-wrap">
                <span class="text-[#3e6b03] text-[10px] sm:text-xs font-bold tracking-[0.96px]">*BEST FOR</span>
                <span class="bg-[#f7f7f7] border border-[#ededed] px-2 py-0.5 rounded-lg text-[#555555] text-[10px] sm:text-xs font-bold">RESOURCE ISOLATION</span>
              </div>
              <div class="flex gap-1 items-start w-full">
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#e5f0c9]"></div>
              </div>
            </div>
          </a>

          <a href="{{ route('hosting.dedicated') }}" class="bg-white rounded-3xl p-6 sm:p-8 flex flex-col gap-4 shadow-[0_0_80px_rgba(0,0,0,0.04)] hover:shadow-[0_12px_60px_rgba(0,0,0,0.1)] transition-all duration-300 border border-[rgba(32,32,32,0.04)]">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center shrink-0 text-[#1a2617]" style="background:linear-gradient(135deg, #CAF355 10.42%, #A855F7 89.58%)">
              <i class="fas fa-microchip text-xl"></i>
            </div>
            <h3 class="text-[#262626] text-xl sm:text-2xl font-medium leading-[1.34]">Dedicated Servers</h3>
            <p class="text-sm text-[#555555] leading-relaxed">Get an entire physical server for demanding workloads, high-traffic websites, and applications that require dedicated computing resources.</p>
            <div class="flex flex-col gap-3 w-full mt-auto pt-2">
              <div class="flex gap-2 items-center flex-wrap">
                <span class="text-[#3e6b03] text-[10px] sm:text-xs font-bold tracking-[0.96px]">*BEST FOR</span>
                <span class="bg-[#f7f7f7] border border-[#ededed] px-2 py-0.5 rounded-lg text-[#555555] text-[10px] sm:text-xs font-bold">MAXIMUM CONTROL</span>
              </div>
              <div class="flex gap-1 items-start w-full">
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
                <div class="flex-1 h-2 rounded-full bg-[#accc54]"></div>
              </div>
            </div>
          </a>
        </div>

        {{-- Secondary Cloud / Reseller / WooCommerce / Node.js Strip --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-8">
          <a href="{{ route('hosting.cloud') }}" class="bg-white rounded-3xl p-6 sm:p-7 flex items-start gap-4 border border-[rgba(32,32,32,0.06)] hover:border-[#accc54] transition-all">
            <span class="w-11 h-11 rounded-2xl bg-[#f9fcf5] border border-[#e5f0c9] flex items-center justify-center text-[#3e6b03] shrink-0"><i class="fas fa-cloud"></i></span>
            <div>
              <h3 class="text-lg font-medium text-[#262626] mb-1">Cloud Hosting</h3>
              <p class="text-xs sm:text-sm text-[#555555] leading-relaxed">Flexible cloud infrastructure for websites that need scalable resources and dependable performance.</p>
            </div>
          </a>

          <a href="{{ route('hosting.reseller') }}" class="bg-white rounded-3xl p-6 sm:p-7 flex items-start gap-4 border border-[rgba(32,32,32,0.06)] hover:border-[#accc54] transition-all">
            <span class="w-11 h-11 rounded-2xl bg-[#f9fcf5] border border-[#e5f0c9] flex items-center justify-center text-[#3e6b03] shrink-0"><i class="fas fa-users-cog"></i></span>
            <div>
              <h3 class="text-lg font-medium text-[#262626] mb-1">Reseller Hosting</h3>
              <p class="text-xs sm:text-sm text-[#555555] leading-relaxed">Launch your own hosting business with reseller plans built for agencies, developers, and entrepreneurs.</p>
            </div>
          </a>

          <div class="bg-white rounded-3xl p-6 sm:p-7 flex items-center justify-between gap-4 border border-[rgba(32,32,32,0.06)]">
            <div>
              <h3 class="text-lg font-medium text-[#262626] mb-1">WooCommerce &amp; Node.js</h3>
              <p class="text-xs sm:text-sm text-[#555555]">Specialized stacks ready to deploy.</p>
            </div>
            <a href="#plans" class="ho-btn-lime px-5 py-3 text-xs sm:text-sm rounded-2xl shrink-0">Browse All</a>
          </div>
        </div>
      </div>
    </section>

    {{-- 3. HOSTING PLANS FOR EVERY NEED (Live /api/plans + Billing Cycle Selector) --}}
    <section id="plans" class="ho-bg-white py-14 md:py-20 relative z-10 bg-white">
      <div class="max-w-[1920px] mx-auto px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
        <div class="text-center max-w-3xl mx-auto mb-10 space-y-4">
          <div class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
            <span>FLEXIBLE PRICING</span>
          </div>
          <h2 class="text-3xl md:text-5xl font-medium text-[#262626]">Hosting Plans for Every Need</h2>
          <p class="text-[#555555] text-base md:text-lg leading-[1.75]">
            Choose a plan that fits your website today and gives you room to grow tomorrow. Compare flexible hosting options and find the right balance of resources, performance, and value.
          </p>

          <div class="flex justify-center pt-4">
            <div class="billing-toggle-dark flex flex-wrap justify-center rounded-full p-1.5 gap-1.5 max-w-full">
              @include('components.billing-cycle-buttons')
            </div>
          </div>
        </div>

        <div id="homepage-plan-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          @foreach ($data as $plan)
            <div
              class="plan-card flex flex-col relative h-full bg-white rounded-3xl p-6 border border-[rgba(32,32,32,0.08)]"
              data-plan="{{ $plan->slug2 ?? ($plan->slug ?? '') }}">
              @if (!empty($plan->is_featured) && !empty($plan->badge_text))
                <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                  <span class="bg-[#262626] text-[#caf355] text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-sm">{{ $plan->badge_text }}</span>
                </div>
              @endif

              <h3 class="text-2xl font-medium text-[#262626] mb-2">{{ $plan->name }}</h3>

              <div class="plan-price-row">
                <span class="plan-price" data-monthly="{{ $plan->usd_monthly ?? 0 }}"
                  data-quarterly="{{ $plan->usd_quarterly ?? '' }}" data-semiannually="{{ $plan->usd_semiannually ?? '' }}"
                  data-annually="{{ $plan->usd_annually ?? 0 }}" data-biennially="{{ $plan->usd_biennially ?? 0 }}"
                  data-triennially="{{ $plan->usd_triennially ?? 0 }}"
                  data-curr="{!! $plan->usd_prefix ?? '$' !!}">{!! $plan->usd_prefix ?? '$' !!}{{ number_format((float) ($plan->usd_monthly ?? 0), 2) }}</span><span
                  class="plan-price-suffix">/mo</span>
              </div>

              <div class="discount-badge hidden">
                <span class="save-prefix">Save </span><span
                  class="discount-percent">{{ (int) round($plan->usd_discounted_annually ?? 0) }}</span>%
              </div>

              <p class="plan-total" data-monthly="Billed monthly"
                data-annually="{!! $plan->usd_prefix ?? '$' !!}{{ number_format((float) ($plan->usd_annually ?? 0), 2) }} billed yearly"
                data-biennially="{!! $plan->usd_prefix ?? '$' !!}{{ number_format((float) ($plan->usd_biennially ?? 0), 2) }} billed every 2 years"
                data-triennially="{!! $plan->usd_prefix ?? '$' !!}{{ number_format((float) ($plan->usd_triennially ?? 0), 2) }} billed every 3 years">
                Billed monthly
              </p>

              <div class="original-price" data-monthly=""
                data-annually="Originally {!! $plan->usd_prefix ?? '$' !!}{{ number_format((float) ($plan->usd_monthly ?? 0) * 12, 2) }}"
                data-biennially="Originally {!! $plan->usd_prefix ?? '$' !!}{{ number_format((float) ($plan->usd_monthly ?? 0) * 24, 2) }}"
                data-triennially="Originally {!! $plan->usd_prefix ?? '$' !!}{{ number_format((float) ($plan->usd_monthly ?? 0) * 36, 2) }}">
              </div>

              <ul class="text-left space-y-3 mb-8 flex-1">
                @php
                  $features = isset($plan->features_json) && !empty($plan->features_json)
                    ? json_decode($plan->features_json, true)
                    : [];
                @endphp

                @if (is_array($features))
                  @foreach ($features as $feature)
                    <li class="flex items-start gap-2">
                      <i class="fas fa-check text-[#77a020] mt-1 shrink-0"></i>
                      <span>{{ $feature }}</span>
                    </li>
                  @endforeach
                @endif
              </ul>

              <a href="{{ $plan->product_url ?? '#' }}" class="plan-select-link w-full clay-btn py-4 text-center">
                Select Plan
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    {{-- 4. DOMAIN REGISTRATION (HostOnce Split Layout + EaziHost Copy & Photo) --}}
    <section class="ho-bg-white w-full bg-white" aria-labelledby="v2-homepage-domain-heading">
      <div class="w-full max-w-[1920px] mx-auto flex flex-col px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] py-12 lg:py-[72px] gap-10 lg:gap-14">
        <div class="flex flex-col lg:items-center gap-3 lg:gap-4 w-full lg:text-center">
          <h2 id="v2-homepage-domain-heading" class="text-[#262626] text-[clamp(2rem,2.9vw,3.5rem)] font-medium leading-[1.24]">
            <span>Launch Your Business</span><br class="hidden sm:block">
            <span class="sm:inline-flex sm:items-center sm:gap-x-3 sm:justify-center">
              <span>with</span>
              <span class="font-bold text-[#262626]">Eazi<span class="text-[#77a020]">Host</span></span>
            </span>
          </h2>
          <p class="text-[#555555] text-sm lg:text-base leading-[1.75]">
            Find and register the right domain name for your brand, website, or project and establish a memorable identity online.
          </p>
        </div>

        <div class="w-full h-px bg-[rgba(32,32,32,0.08)]" aria-hidden="true"></div>

        <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between lg:gap-16 xl:gap-24">
          <div class="flex flex-col lg:flex-1 lg:max-w-[700px] gap-7">
            <div class="flex flex-col gap-4">
              <div class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1 rounded-full self-start">
                <i class="fas fa-globe text-xs"></i>
                <span class="font-bold text-[#262626] text-xs md:text-sm">DOMAIN REGISTRATION</span>
              </div>
              <h2 class="font-medium text-[#262626] text-3xl lg:text-5xl leading-[1.24]">
                Claim Your Perfect<br>Domain Today
              </h2>
              <p class="text-[#555555] text-sm lg:text-base leading-[1.75]">
                Start your online journey with instant domain search, transparent renewal pricing, and automated SSL encryption.
              </p>
            </div>

            <form action="{{ route('domain-name') }}" method="GET" class="w-full bg-white flex items-center justify-between rounded-2xl overflow-hidden h-14 ps-5 pe-1.5 py-1.5 shadow-[0_0_60px_rgba(0,0,0,0.1)] border border-[rgba(32,32,32,0.06)]" role="search">
              <label for="ho-home-domain-input" class="sr-only">Search for a domain</label>
              <input id="ho-home-domain-input" name="domain" type="text" placeholder="Search for your ideal domain name..."
                class="flex-1 min-w-0 bg-transparent outline-none text-[#262626] text-xs lg:text-sm placeholder:text-[#555555]" autocomplete="off">
              <button type="submit" aria-label="Search domain" class="ho-btn-lime shrink-0 h-11 px-5 rounded-xl text-sm">
                <i class="fas fa-search"></i>
                <span class="hidden sm:inline">Search</span>
              </button>
            </form>

            <div class="flex flex-wrap items-center gap-3">
              <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-[#f7f7f7] border border-[#ededed] text-xs font-semibold text-[#262626]">.com · Business Standard</span>
              <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-[#f7f7f7] border border-[#ededed] text-xs font-semibold text-[#262626]">.in · Regional Identity</span>
              <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-[#f7f7f7] border border-[#ededed] text-xs font-semibold text-[#262626]">.io · Tech &amp; SaaS</span>
              <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-[#caf355] text-xs font-bold text-[#262626]">Free SSL Included</span>
            </div>
          </div>

          {{-- Right Domain Lookbook Card matching HostOnce Showcase --}}
          <div class="lg:flex-1 lg:max-w-[640px]">
            <div class="relative rounded-[28px] bg-white p-2 sm:p-4 overflow-hidden">
              <div class="relative rounded-2xl overflow-hidden shadow-[0_18px_50px_rgba(0,0,0,0.08)]">
                <img src="{{ asset('images/home/eh-cloud-studio-light.jpg') }}"
                  alt="Modern domain registration and instant DNS status with EaziHost"
                  class="w-full h-auto rounded-2xl object-cover"
                  loading="lazy" decoding="async">
                <div class="absolute bottom-4 left-4 right-4 flex flex-wrap items-center justify-between gap-2">
                  <div class="bg-white/95 backdrop-blur rounded-xl px-3.5 py-2 flex items-center gap-2 shadow">
                    <i class="fas fa-lock text-[#23BA3A] text-xs"></i>
                    <span class="text-xs font-bold text-[#262626]">https://yourbrand.com</span>
                  </div>
                  <span class="px-3 py-1.5 rounded-xl bg-[#caf355] text-[#262626] text-xs font-bold shadow">SSL &amp; DNS Ready</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- 5. AI WEBSITE BUILDER (HostOnce Showcase + EaziHost Builder Artwork) --}}
    <section class="ho-bg-white w-full bg-white overflow-hidden" aria-label="AI Website Builder">
      <div class="max-w-[1920px] mx-auto flex flex-col lg:flex-row lg:items-center lg:justify-between px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] py-12 lg:py-[80px] gap-10 lg:gap-20">
        <div class="relative overflow-hidden rounded-[28px] lg:flex-1 lg:max-w-[700px] bg-white p-2 sm:p-4">
          <div class="relative rounded-[25px] overflow-hidden shadow-[0_24px_80px_rgba(0,0,0,0.12)]">
            <img src="{{ asset('images/home/eh-builder-audio-dark.jpg') }}"
              alt="EaziHost AI Website Builder generating responsive dark editorial layouts"
              class="w-full h-auto object-cover"
              loading="lazy" decoding="async">
            <div class="absolute top-4 left-4 inline-flex flex-col gap-2 rounded-2xl border border-white/25 p-3.5 bg-white/95 backdrop-blur w-fit shadow-lg">
              <div class="flex items-center gap-2">
                <span class="w-6 h-6 rounded-lg bg-[#caf355] flex items-center justify-center text-[#262626] text-xs font-bold">
                  <i class="fas fa-wand-magic-sparkles"></i>
                </span>
                <span class="font-bold text-xs text-[#262626]">Building Your Site...</span>
              </div>
              <div class="w-36 rounded-full overflow-hidden bg-[rgba(32,32,32,0.08)] h-1.5" role="progressbar" aria-valuenow="54" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full" style="width:54%;background:linear-gradient(90deg, #ACCC54 0%, #EEBE1F 100%)"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="flex flex-col lg:flex-1 lg:max-w-[580px] gap-6">
          <div class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1 rounded-full self-start">
            <i class="fas fa-magic text-xs"></i>
            <span class="font-bold text-[#262626] text-xs md:text-sm">AI WEBSITE BUILDER</span>
          </div>
          <h2 class="text-[#262626] text-3xl lg:text-5xl font-medium leading-[1.24]">
            Build Your Website with AI in Minutes, Not Weeks
          </h2>
          <p class="text-[#555555] text-base leading-[1.75]">
            Launch faster with EaziHost AI Website Builder. Generate clean, responsive pages and publish directly onto our high-speed hosting environment.
          </p>
          <div class="flex flex-col gap-3">
            <div class="flex items-center gap-3 text-sm lg:text-base font-medium text-[#262626]">
              <span class="w-6 h-6 rounded-full bg-[#e5f0c9] text-[#3e6b03] flex items-center justify-center text-xs"><i class="fas fa-check"></i></span>
              <span>One-Click Apps &amp; Guided Setup</span>
            </div>
            <div class="flex items-center gap-3 text-sm lg:text-base font-medium text-[#262626]">
              <span class="w-6 h-6 rounded-full bg-[#e5f0c9] text-[#3e6b03] flex items-center justify-center text-xs"><i class="fas fa-check"></i></span>
              <span>Optimized Performance &amp; Speed</span>
            </div>
            <div class="flex items-center gap-3 text-sm lg:text-base font-medium text-[#262626]">
              <span class="w-6 h-6 rounded-full bg-[#e5f0c9] text-[#3e6b03] flex items-center justify-center text-xs"><i class="fas fa-check"></i></span>
              <span>Free SSL &amp; Daily Backup Ready</span>
            </div>
          </div>
          <div class="pt-2">
            <a href="{{ route('ai-builder') }}" class="ho-btn-lime px-8 py-4 sm:py-5 text-sm lg:text-base rounded-2xl">
              Start Building &rarr;
            </a>
          </div>
        </div>
      </div>
    </section>

    {{-- 6. ENTERPRISE INFRASTRUCTURE YOU CAN TRUST (#0A0A0A Dark Network + Custom 3D Dotted Globe) --}}
    <section class="ho-bg-dark w-full bg-[#0a0a0a]" aria-labelledby="v2-homepage-network-heading">
      <div class="max-w-[1920px] mx-auto w-full px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] py-14 lg:py-[110px] flex flex-col gap-10">

        <div class="relative flex flex-col 2xl:flex-row items-center gap-10 2xl:gap-16 rounded-3xl border border-white/15 overflow-hidden bg-[#0a0a0a] px-6 sm:px-10 lg:px-20 py-10 lg:py-14"
          style="box-shadow:inset 0px 0px 56px 0px rgba(255,255,255,0.16)">
          <div class="flex flex-col gap-7 items-center text-center w-full max-w-[640px] 2xl:flex-1">
            <div class="flex flex-col gap-3 items-center w-full">
              <span class="text-xs font-bold tracking-[0.14em] text-[#caf355] uppercase">GLOBAL INFRASTRUCTURE</span>
              <h2 id="v2-homepage-network-heading" class="text-4xl lg:text-5xl font-medium leading-[1.24] text-white">
                Enterprise Infrastructure<br>You Can Trust
              </h2>
              <p class="text-sm lg:text-base font-normal leading-[1.75] text-white/75 max-w-[540px]">
                Behind every website is an infrastructure that matters. EaziHost uses Tier III data center infrastructure across New York, London, Mumbai, and Singapore for stable connectivity and dependable performance.
              </p>
            </div>

            <div class="flex items-center justify-center gap-6 sm:gap-10 flex-wrap">
              <div class="flex flex-col items-center gap-1">
                <span class="text-2xl lg:text-[2rem] font-medium leading-[1.26] text-[#caf355]">4 Hubs</span>
                <span class="text-xs lg:text-sm font-medium text-white/70 whitespace-nowrap">NY · LDN · BOM · SGP</span>
              </div>
              <div class="w-px h-10 bg-white/10" aria-hidden="true"></div>
              <div class="flex flex-col items-center gap-1">
                <span class="text-2xl lg:text-[2rem] font-medium leading-[1.26] text-[#caf355]">99.9%</span>
                <span class="text-xs lg:text-sm font-medium text-white/70 whitespace-nowrap">Uptime Commitment</span>
              </div>
              <div class="w-px h-10 bg-white/10" aria-hidden="true"></div>
              <div class="flex flex-col items-center gap-1">
                <span class="text-2xl lg:text-[2rem] font-medium leading-[1.26] text-[#caf355]">Tier III</span>
                <span class="text-xs lg:text-sm font-medium text-white/70 whitespace-nowrap">Redundant Power &amp; Net</span>
              </div>
            </div>

            <a href="#plans" class="ho-btn-lime px-8 py-4 sm:py-5 text-sm lg:text-base rounded-2xl">
              <span>Explore Infrastructure Plans</span>
              <i class="fas fa-arrow-right text-xs"></i>
            </a>
          </div>

          {{-- Custom Rendered 3D Dotted Globe + EaziHost 4 Data Center Pills --}}
          <div class="relative shrink-0 mx-auto 2xl:mx-0 flex flex-col items-center gap-4">
            <div class="relative w-[270px] h-[270px] sm:w-[360px] sm:h-[360px] flex items-center justify-center">
              <img src="{{ asset('images/home/ho-network-globe.jpg') }}"
                alt="EaziHost global server network spanning New York, London, Mumbai, and Singapore"
                width="900" height="900"
                class="w-full h-full object-contain rounded-full"
                loading="lazy" decoding="async">
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2">
              <span class="px-3 py-1 rounded-full bg-[#131313] border border-[#caf355]/40 text-xs font-medium text-[#caf355]">New York, USA</span>
              <span class="px-3 py-1 rounded-full bg-[#131313] border border-white/15 text-xs font-medium text-white">London, UK</span>
              <span class="px-3 py-1 rounded-full bg-[#131313] border border-[#caf355]/40 text-xs font-medium text-[#caf355]">Mumbai, India</span>
              <span class="px-3 py-1 rounded-full bg-[#131313] border border-white/15 text-xs font-medium text-white">Singapore</span>
            </div>
          </div>
        </div>

        {{-- 3 Dark Infrastructure & Performance Cards (Old Sections 6 & 8) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="rounded-3xl bg-[#131313] border border-white/10 p-7 flex flex-col justify-between gap-5">
            <div class="flex items-center justify-between">
              <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#caf355]/15 text-[#caf355] text-xs font-bold">
                <span class="w-2 h-2 rounded-full bg-[#caf355] ho-pulse-dot"></span>
                Tier III Data Centers
              </span>
              <span class="text-xs text-white/50">Redundant Power</span>
            </div>
            <div>
              <h3 class="text-xl font-medium text-white mb-2">Redundant Network &amp; Hardware</h3>
              <p class="text-sm text-white/70 leading-relaxed">Alternative network paths, enterprise server hardware, and redundant power arrangements protect critical hosting operations.</p>
            </div>
          </div>

          <div class="rounded-3xl bg-[#131313] border border-white/10 p-7 flex flex-col justify-between gap-5">
            <div class="flex items-center justify-between">
              <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-white text-xs font-bold">
                LiteSpeed + HTTP/3
              </span>
              <a href="{{ route('hosting.wordpress') }}" class="text-xs font-bold text-[#caf355] hover:underline">View Hosting &rarr;</a>
            </div>
            <div>
              <h3 class="text-xl font-medium text-white mb-2">Built for Speed from the Ground Up</h3>
              <p class="text-sm text-white/70 leading-relaxed">LiteSpeed Enterprise, HTTP/3, Redis Cache, and modern PHP 8.x keep dynamic pages and stores responsive under load.</p>
            </div>
          </div>

          <div class="rounded-3xl bg-[#131313] border border-white/10 p-7 flex flex-col justify-between gap-5">
            <div class="flex items-center justify-between">
              <div>
                <div class="text-xs text-white/60">Uptime Benchmark</div>
                <div class="text-3xl font-bold text-[#caf355]">99.9%</div>
              </div>
              <div class="text-right">
                <div class="text-xs text-white/60">Storage</div>
                <div class="text-xl font-bold text-white">NVMe SSD</div>
              </div>
            </div>
            <div>
              <h3 class="text-xl font-medium text-white mb-2">Global Connectivity &amp; CDN</h3>
              <p class="text-sm text-white/70 leading-relaxed">High-speed NVMe storage and CDN compatibility serve website files quickly to visitors across regions.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- 7. WHY CHOOSE EAZIHOST & SECURITY BENTO GRID (Old Sections 4 & 7) --}}
    <section class="ho-bg-white w-full bg-white">
      <div class="w-full max-w-[1920px] mx-auto flex flex-col gap-10 lg:gap-14 pt-12 lg:pt-[110px] pb-12 lg:pb-[60px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 lg:gap-10">
          <div class="flex flex-col items-start w-full lg:max-w-[560px] gap-2">
            <span class="font-bold text-sm lg:text-base text-[#3e6b03] tracking-wider">WHY CHOOSE EAZIHOST</span>
            <h2 class="text-[#262626] text-3xl sm:text-5xl font-medium leading-[1.24]">
              Security &amp; Performance That Protect Your Business
            </h2>
          </div>
          <p class="text-[#555555] text-base leading-[1.75] w-full lg:max-w-[560px]">
            Your website holds customer information, business data, and important emails. EaziHost combines multi-layer protection with SSD performance and 24/7 technical assistance.
          </p>
        </div>

        <div class="flex flex-col gap-6 lg:gap-8">
          {{-- Row 1: 2fr / 1fr --}}
          <div class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-6 lg:gap-8">
            <div class="rounded-3xl border border-[rgba(32,32,32,0.04)] bg-[rgba(231,239,255,0.5)] p-7 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-8 overflow-hidden">
              <div class="flex flex-col gap-3 sm:max-w-[380px]">
                <div class="w-11 h-11 rounded-2xl bg-white shadow-sm flex items-center justify-center text-[#262626]">
                  <i class="fas fa-shield-alt text-lg text-[#77a020]"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-medium text-[#262626]">Protection That Works Behind the Scenes</h3>
                <p class="text-sm text-[#555555] leading-[1.75]">
                  Free SSL, Malware Scanner, Web App Firewall, DDoS Protection, Account Isolation, Secure Email, and 2FA work together without complicating site management.
                </p>
              </div>
              <div class="w-full sm:w-[290px] rounded-2xl overflow-hidden shadow-[0_12px_48px_rgba(0,0,0,0.12)] shrink-0">
                <img src="{{ asset('images/home/ho-bento-protection.jpg') }}"
                  alt="EaziHost multi-layer website security shield and SSL protection"
                  class="w-full h-44 object-cover" loading="lazy" decoding="async">
              </div>
            </div>

            <div class="rounded-3xl border border-[rgba(32,32,32,0.06)] bg-[#f7f7f7] p-7 sm:p-10 flex flex-col justify-between gap-5">
              <div class="relative rounded-2xl overflow-hidden border border-[rgba(32,32,32,0.06)] h-44 bg-gradient-to-br from-[#f6f6ef] via-[#eff7d4] to-[#e4f5a8] p-4 flex items-center justify-center">
                <div class="w-full max-w-[270px] rounded-2xl bg-white/80 backdrop-blur-md border border-white/90 shadow-[0_14px_34px_rgba(32,32,32,0.08)] p-3.5 space-y-2.5">
                  <div class="flex items-center justify-between text-[11px] font-semibold text-[#262626]">
                    <span>Cluster Scaling</span>
                    <span class="px-2 py-0.5 rounded-full bg-[#caf355] text-[#262626] text-[10px] font-bold">Auto-Scaled</span>
                  </div>
                  <div class="space-y-1.5">
                    <div class="flex justify-between text-[10px] text-[#555555]"><span>NVMe IOPS Burst</span><span class="font-bold text-[#262626]">Ready</span></div>
                    <div class="h-1.5 rounded-full bg-[#e9ece0] overflow-hidden"><div class="h-full w-4/5 rounded-full bg-[#262626]"></div></div>
                  </div>
                  <div class="flex items-center justify-between pt-0.5 text-[10px] text-[#555555]">
                    <span>Zero-Downtime Upgrade</span>
                    <span class="w-7 h-4 rounded-full bg-[#262626] inline-flex items-center justify-end p-0.5"><span class="w-3 h-3 rounded-full bg-[#caf355]"></span></span>
                  </div>
                </div>
              </div>
              <div>
                <h3 class="text-xl sm:text-2xl font-medium text-[#262626] mb-2">Hosting That Grows With You</h3>
                <p class="text-sm text-[#555555] leading-[1.75]">
                  Start with the resources your website needs today and move to more powerful hosting as traffic, applications, and business demands increase.
                </p>
              </div>
            </div>
          </div>

          {{-- Row 2: 1fr / 2fr --}}
          <div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-6 lg:gap-8">
            <div class="rounded-3xl border border-[rgba(32,32,32,0.06)] bg-[#f7f7f7] p-7 sm:p-10 flex flex-col justify-between gap-6">
              <div class="rounded-2xl overflow-hidden border border-[rgba(32,32,32,0.06)]">
                <img src="{{ asset('images/home/ho-bento-backups.jpg') }}"
                  alt="Automated daily backups and restore status"
                  class="w-full h-44 object-cover" loading="lazy" decoding="async">
              </div>
              <div>
                <h3 class="text-xl sm:text-2xl font-medium text-[#262626] mb-2">Daily Backups</h3>
                <p class="text-sm text-[#555555] leading-[1.75]">
                  Keep recent copies of important website data available for recovery, giving you an extra safety net whenever something goes wrong.
                </p>
              </div>
            </div>

            <div class="rounded-3xl border border-[rgba(32,32,32,0.06)] bg-[#f9fcf5] p-7 sm:p-10 flex flex-col sm:flex-row items-center justify-between gap-8">
              <div class="flex flex-col gap-3 sm:max-w-[360px]">
                <div class="w-11 h-11 rounded-2xl bg-white shadow-sm flex items-center justify-center text-[#262626]">
                  <i class="fas fa-rocket text-lg text-[#77a020]"></i>
                </div>
                <h3 class="text-xl sm:text-2xl font-medium text-[#262626]">Built for Better Website Performance</h3>
                <p class="text-sm text-[#555555] leading-[1.75]">
                  SSD-powered servers and performance-focused infrastructure help websites load quickly and handle everyday traffic with confidence.
                </p>
              </div>
              <div class="w-full sm:w-[290px] rounded-2xl overflow-hidden shadow-[0_12px_48px_rgba(0,0,0,0.12)] shrink-0">
                <img src="{{ asset('images/home/ho-bento-performance.jpg') }}"
                  alt="High-speed NVMe SSD and caching performance optimization"
                  class="w-full h-44 object-cover" loading="lazy" decoding="async">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- 8. HOSTING SOLUTIONS FOR EVERY INDUSTRY + FEATURES AT A GLANCE (Old Sections 9 & 10) --}}
    <section id="ai-server-assistant" class="ho-bg-white w-full bg-white">
      <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] flex flex-col gap-10 py-12 md:py-[90px]">
        <div class="flex flex-col items-start lg:items-center gap-3 text-start lg:text-center">
          <div class="flex items-center gap-2 w-fit">
            <span class="text-xs font-bold tracking-[0.08em] text-[#262626] uppercase">TAILORED BY USE CASE</span>
            <div class="w-px h-2.5 bg-[rgba(32,32,32,0.16)]"></div>
            <span class="text-xs lg:text-sm font-bold text-[#3e6b03]">Built for Every Industry</span>
          </div>
          <h2 class="text-3xl lg:text-5xl font-medium text-[#262626] leading-[1.26]">
            Hosting Solutions for Every Industry
          </h2>
          <p class="text-sm lg:text-base text-[#555555] max-w-3xl leading-[1.75]">
            Different websites come with different demands. EaziHost provides hosting options for business websites, online stores, creators, agencies, and growing applications.
          </p>
        </div>

        {{-- Interactive 6-Tab Industry Selector (Old Section 9) --}}
        <div class="overflow-x-auto no-scrollbar rounded-full border border-[rgba(32,32,32,0.08)] bg-white p-1" role="tablist">
          <div class="flex md:grid md:grid-cols-6 gap-1">
            @php
              $industryTabs = [
                ['id' => 'small-business', 'label' => 'Small Businesses', 'title' => "Dependable Hosting for\nSmall Businesses", 'desc' => 'Give your business a dependable online presence with hosting suited to company websites, service pages, contact forms, and everyday business needs.', 'bullets' => ['Free SSL & Secure Email', '99.9% Uptime Availability', '24/7 Expert Support'], 'route' => route('hosting.shared')],
                ['id' => 'online-stores', 'label' => 'Online Stores', 'title' => "High-Speed Hosting for\nOnline Stores", 'desc' => 'Support ecommerce websites with hosting resources designed to handle product pages, customer visits, transactions, and store traffic smoothly.', 'bullets' => ['LiteSpeed + Redis Caching', 'DDoS & WAF Protection', 'Daily Automatic Backups'], 'route' => route('hosting.woocommerce')],
                ['id' => 'bloggers', 'label' => 'Bloggers & Creators', 'title' => "Reliable Publishing for\nBloggers & Creators", 'desc' => 'Create a reliable home for blogs, portfolios, publications, and personal projects with hosting that gives creators room to build their audience.', 'bullets' => ['Optimized WordPress Stack', 'One-Click App Installer', 'Fast NVMe Storage'], 'route' => route('hosting.wordpress')],
                ['id' => 'agencies', 'label' => 'Agencies & Developers', 'title' => "Flexible Control for\nAgencies & Developers", 'desc' => 'Manage websites and client projects with flexible hosting options that provide the resources and control needed for development and ongoing maintenance.', 'bullets' => ['Node.js, Laravel & PHP 8.x', 'Reseller & Multi-Site Tools', 'Free Migration Assistance'], 'route' => route('hosting.reseller')],
                ['id' => 'startups', 'label' => 'Startups', 'title' => "Scalable Foundations for\nStartups", 'desc' => 'Build your digital presence on hosting that can adapt as your website, applications, traffic, and business requirements begin to expand.', 'bullets' => ['Dedicated VPS Resources', 'HTTP/3 & CDN Integration', 'Seamless Plan Upgrades'], 'route' => route('hosting.vps')],
                ['id' => 'growing', 'label' => 'Growing Websites', 'title' => "More Power & Control for\nGrowing Websites", 'desc' => 'Move beyond basic hosting when your website needs additional resources, stronger performance, or greater control to support its next stage of growth.', 'bullets' => ['Dedicated Server Hardware', 'Account Isolation & 2FA', 'Proactive Infrastructure'], 'route' => route('hosting.dedicated')],
              ];
            @endphp
            @foreach ($industryTabs as $idx => $tab)
              <button type="button" role="tab"
                data-ho-tab="{{ $tab['id'] }}"
                data-ho-title="{{ $tab['title'] }}"
                data-ho-desc="{{ $tab['desc'] }}"
                data-ho-bullets="{{ implode('|', $tab['bullets']) }}"
                data-ho-route="{{ $tab['route'] }}"
                aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                class="ho-tab-btn flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-200 cursor-pointer {{ $idx === 0 ? 'bg-[#262626] text-white' : 'text-[#262626] hover:bg-black/5' }}">
                <span>{{ $tab['label'] }}</span>
              </button>
            @endforeach
          </div>
        </div>

        {{-- Tab Copy + Hosting Features at a Glance Comparison Card (Old Section 10) --}}
        <div class="grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-10 items-center rounded-3xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.06)] p-6 sm:p-10 lg:p-12">
          <div class="flex flex-col gap-6">
            <h3 id="ho-tab-title" class="text-2xl lg:text-[32px] font-medium text-[#262626] leading-[1.26] whitespace-pre-line">
              {!! nl2br(e($industryTabs[0]['title'])) !!}
            </h3>
            <p id="ho-tab-desc" class="text-base text-[#555555] leading-[1.75]">
              {{ $industryTabs[0]['desc'] }}
            </p>
            <ul id="ho-tab-bullets" class="flex flex-col gap-3">
              @foreach ($industryTabs[0]['bullets'] as $bullet)
                <li class="flex items-center gap-2.5 text-sm lg:text-base font-medium text-[#262626]">
                  <span class="w-5 h-5 rounded-full bg-[#caf355] text-[#262626] flex items-center justify-center text-[11px]"><i class="fas fa-check"></i></span>
                  <span>{{ $bullet }}</span>
                </li>
              @endforeach
            </ul>
            <div class="pt-1">
              <a id="ho-tab-cta" href="{{ $industryTabs[0]['route'] }}" class="ho-btn-lime px-7 py-4 text-sm rounded-2xl">
                Explore Recommended Plan &rarr;
              </a>
            </div>
          </div>

          {{-- EaziHost Old Section 10: Hosting Features at a Glance --}}
          <div class="rounded-2xl bg-white border border-[rgba(32,32,32,0.08)] shadow-[0_20px_60px_rgba(0,0,0,0.08)] overflow-hidden">
            <div class="px-5 py-4 bg-[#262626] text-white flex items-center justify-between">
              <span class="text-sm font-bold">Hosting Features at a Glance</span>
              <span class="px-2.5 py-0.5 rounded-full bg-[#caf355] text-[#262626] text-[11px] font-bold">EaziHost Advantage</span>
            </div>
            <div class="divide-y divide-[#ededed] text-xs sm:text-sm">
              @foreach ([
                ['NVMe SSD Storage', 'Standard SATA / SSD', 'Fast NVMe storage for quicker data access.'],
                ['LiteSpeed', 'Apache / Nginx', 'Efficient requests & faster delivery.'],
                ['Free SSL', 'Paid add-ons', 'Encrypted HTTPS connections included.'],
                ['Daily Backup', 'Weekly / manual', 'Recent copies ready for recovery.'],
                ['Malware Protection', 'Limited / optional', 'Detect & reduce common threats.'],
                ['Free Migration', 'Time-consuming DIY', 'Expert help moving your site.'],
                ['24/7 Support', 'Limited hours', 'Technical help whenever needed.'],
                ['One-Click Apps', 'Manual setup', 'Deploy popular apps simply.'],
              ] as $row)
                <div class="grid grid-cols-[1.1fr_0.9fr_1.4fr] gap-3 px-5 py-3 items-center">
                  <span class="font-semibold text-[#262626]">{{ $row[0] }}</span>
                  <span class="text-[#757575] line-through hidden sm:inline">{{ $row[1] }}</span>
                  <span class="text-[#757575] sm:hidden">{{ $row[1] }}</span>
                  <span class="text-[#3e6b03] font-medium flex items-center gap-1.5">
                    <i class="fas fa-check-circle text-[#23BA3A] shrink-0"></i>
                    <span>{{ $row[2] }}</span>
                  </span>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- 9. PERFORMANCE & SECURITY STACK (#0A0A0A Dark Section — Old Sections 6 & 7) --}}
    <section class="ho-bg-dark w-full bg-[#0A0A0A]" aria-labelledby="v2-homepage-checks-heading">
      <div class="max-w-[1920px] mx-auto flex flex-col 2xl:flex-row items-center justify-between gap-10 py-14 lg:py-[110px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
        <div class="flex flex-col gap-6 w-full 2xl:w-[480px] 2xl:shrink-0">
          <div class="flex flex-col gap-4">
            <h2 id="v2-homepage-checks-heading" class="text-3xl lg:text-5xl font-medium text-white leading-[1.26]">
              Performance Built for Speed from the Ground Up
            </h2>
            <p class="text-sm lg:text-base text-white/75 leading-[1.75]">
              A fast website starts with the infrastructure behind it. EaziHost combines modern server technology, efficient caching, and multiple security layers in every plan.
            </p>
          </div>
          <a href="#plans" class="ho-btn-lime px-8 py-4 sm:py-5 w-fit text-sm lg:text-base rounded-2xl">
            <span>Explore Hosting Plans</span>
            <i class="fas fa-arrow-right text-xs"></i>
          </a>
        </div>

        <div class="w-full flex-1 rounded-3xl border border-white/10 bg-white/[0.03] p-6 sm:p-10">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-6 gap-x-8">
            @foreach ([
              'NVMe SSD Storage',
              'LiteSpeed Enterprise',
              'HTTP/3 Protocol',
              'PHP 8.x Support',
              'Redis Cache',
              'CDN Integration',
              'Free SSL Encryption',
              'WAF & DDoS Protection',
              'Account Isolation & 2FA',
            ] as $advFeature)
              <div class="flex items-center gap-3 pb-4 border-b border-white/10">
                <span class="w-6 h-6 rounded-full bg-[#caf355]/15 text-[#caf355] flex items-center justify-center text-xs shrink-0">
                  <i class="fas fa-check"></i>
                </span>
                <span class="text-sm lg:text-base font-medium text-white whitespace-nowrap">{{ $advFeature }}</span>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    {{-- 10. GROWING WITH WEBSITES AROUND THE WORLD & 24/7 SUPPORT (Old Sections 4 & 11 + Support Photo) --}}
    <section class="ho-bg-white w-full bg-white" aria-labelledby="v2-homepage-reviews-heading">
      <div class="max-w-[1920px] mx-auto px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] py-14 md:py-[110px]">
        <div class="flex flex-col items-center text-center gap-3 mb-10 md:mb-14 max-w-3xl mx-auto">
          <h2 id="v2-homepage-reviews-heading" class="text-[#262626] text-3xl md:text-5xl font-medium leading-[1.26]">
            Growing With Websites Around the World
          </h2>
          <p class="text-[#555555] text-sm md:text-lg leading-[1.75]">
            Good hosting is measured by more than server specifications. It is about the websites hosted, customers supported, and trust built over time.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          {{-- Real Human Support Card with EaziHost Support Team Photo --}}
          <div class="relative rounded-3xl overflow-hidden min-h-[300px] shadow-[0_16px_50px_rgba(0,0,0,0.08)] flex flex-col justify-end">
            <img src="{{ asset('images/home/ho-support-portrait.jpg') }}"
              alt="EaziHost 24/7 human technical support team"
              class="absolute inset-0 w-full h-full object-cover object-top" loading="lazy" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>
            <div class="relative z-10 p-7 sm:p-8 flex flex-col gap-2 text-white">
              <span class="px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold w-fit">24/7 SUPPORT</span>
              <h3 class="text-2xl font-medium text-white leading-[1.28]">Real Help, Whenever It Matters</h3>
              <p class="text-sm text-white/85 leading-[1.65]">
                Technical assistance around the clock for hosting, migration, setup, or unexpected issues.
              </p>
            </div>
          </div>

          {{-- EaziHost Reach & Scale Numbers (Old Section 11) --}}
          <div class="rounded-3xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.06)] p-7 sm:p-8 flex flex-col justify-between min-h-[300px]">
            <div class="flex items-center justify-between">
              <span class="font-bold text-lg text-[#262626]">EaziHost Reach</span>
              <span class="px-2.5 py-1 rounded-lg bg-[#caf355] text-[#262626] text-xs font-bold">Global</span>
            </div>
            <div class="grid grid-cols-2 gap-4 my-2">
              <div class="rounded-2xl bg-white p-4 border border-[#ededed]">
                <div class="text-2xl font-bold text-[#262626]">5,000+</div>
                <div class="text-xs text-[#555555]">Websites Hosted</div>
              </div>
              <div class="rounded-2xl bg-white p-4 border border-[#ededed]">
                <div class="text-2xl font-bold text-[#3e6b03]">99.9%</div>
                <div class="text-xs text-[#555555]">Uptime Record</div>
              </div>
              <div class="rounded-2xl bg-white p-4 border border-[#ededed]">
                <div class="text-2xl font-bold text-[#262626]">15+</div>
                <div class="text-xs text-[#555555]">Hosting Solutions</div>
              </div>
              <div class="rounded-2xl bg-white p-4 border border-[#ededed]">
                <div class="text-2xl font-bold text-[#262626]">10+</div>
                <div class="text-xs text-[#555555]">Countries Served</div>
              </div>
            </div>
            <p class="text-xs text-[#757575]">Thousands of websites rely on EaziHost every day.</p>
          </div>

          {{-- Verified Rating & Customer Feedback Card --}}
          <div class="rounded-3xl bg-white border border-[rgba(32,32,32,0.08)] shadow-[0_0_80px_rgba(0,0,0,0.04)] p-7 sm:p-8 flex flex-col justify-between min-h-[300px]">
            <div class="flex items-center justify-between">
              <span class="px-2.5 py-1 rounded-lg bg-[#f9fcf5] border border-[#e5f0c9] text-xs font-bold text-[#3e6b03]">CUSTOMER TRUST</span>
              <div class="flex items-center gap-1 text-[#ff492c]" aria-label="5 out of 5 stars">
                @for ($i = 0; $i < 5; $i++)
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.4 14.7 8.7 21.6 9.275 16.35 13.75 17.925 20.4 12 16.875 6.075 20.4 7.65 13.75 2.4 9.275 9.3 8.675Z"/></svg>
                @endfor
              </div>
            </div>
            <div class="flex flex-col gap-2">
              <h3 class="text-xl font-bold text-[#262626]">Fast migration, steady performance, and responsive help.</h3>
              <p class="text-sm text-[#555555] leading-[1.75]">
                "Moving our sites to EaziHost made page loads noticeably faster, and support handled migration smoothly without downtime."
              </p>
            </div>
            <div class="flex items-center gap-3 pt-3 border-t border-[#ededed]">
              <div class="w-9 h-9 rounded-full bg-[#caf355] text-[#262626] flex items-center justify-center font-bold text-xs">CC</div>
              <div>
                <div class="text-sm font-semibold text-[#262626]">Verified EaziHost Client</div>
                <div class="text-xs text-[#757575]">Managed WordPress &amp; VPS</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- 11. FREQUENTLY ASKED QUESTIONS ABOUT EAZIHOST HOSTING (Old Section 12) --}}
    <section class="ho-bg-white w-full bg-white" aria-labelledby="v2-faq-heading">
      <div class="w-full max-w-[1920px] mx-auto flex flex-col lg:flex-row items-start justify-between gap-8 lg:gap-16 py-12 lg:py-[100px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
        <div class="flex flex-col items-start gap-6 w-full lg:max-w-[520px] shrink-0">
          <div class="flex flex-col items-start gap-2 w-full">
            <h2 id="v2-faq-heading" class="text-3xl lg:text-5xl font-medium leading-[1.26] text-[#262626]">
              Frequently Asked Questions About EaziHost Hosting
            </h2>
            <p class="text-base lg:text-lg font-normal leading-[1.75] text-[#555555]">
              Get clear answers about our hosting plans, migrations, SSL certificates, and support.
            </p>
          </div>

          <div class="flex flex-col gap-4 w-full">
            <a href="{{ route('ai-builder') }}" class="flex items-center justify-between w-full py-4 px-6 bg-[rgba(32,32,32,0.02)] hover:bg-[rgba(32,32,32,0.06)] rounded-3xl transition-colors group border border-[rgba(32,32,32,0.04)]">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-[#262626] shrink-0 flex items-center justify-center text-[#caf355]">
                  <i class="fas fa-magic text-lg"></i>
                </div>
                <span class="text-lg font-medium text-[#262626]">Try AI Website Builder</span>
              </div>
              <i class="fas fa-arrow-right text-[#262626] transition-transform group-hover:translate-x-1"></i>
            </a>

            <a href="{{ route('contact') }}" class="flex items-center justify-between w-full py-4 px-6 bg-[rgba(32,32,32,0.02)] hover:bg-[rgba(32,32,32,0.06)] rounded-3xl transition-colors group border border-[rgba(32,32,32,0.04)]">
              <div class="flex items-center gap-4">
                <img src="{{ asset('images/home/ho-support-portrait.jpg') }}" alt="EaziHost technical support specialist" class="w-14 h-14 rounded-full object-cover object-top shrink-0 border border-[rgba(32,32,32,0.08)]" loading="lazy" decoding="async">
                <div class="flex flex-col">
                  <span class="text-sm text-[#555555]">Still got questions?</span>
                  <span class="text-lg font-medium text-[#262626]">Reach Out to Us</span>
                </div>
              </div>
              <i class="fas fa-arrow-right text-[#262626] transition-transform group-hover:translate-x-1"></i>
            </a>
          </div>
        </div>

        <div class="flex flex-col w-full lg:max-w-[780px] gap-2">
          @php
            $faqs = [
              ['q' => 'Which hosting should I choose for my website?', 'a' => 'The right hosting depends on your website\'s size, traffic, technical requirements, and expected growth. Shared hosting suits smaller websites, while WordPress, VPS, cloud, and dedicated hosting provide different levels of performance, resources, and control.'],
              ['q' => 'Does EaziHost provide free website migration?', 'a' => 'Yes, EaziHost offers free migration assistance for eligible websites. The migration team can help transfer your website and hosting data to EaziHost and check the setup before the final switch.'],
              ['q' => 'Is SSL included with EaziHost hosting?', 'a' => 'Yes, SSL is included with eligible EaziHost hosting plans. An SSL certificate encrypts the connection between your website and visitors and enables HTTPS, helping protect information exchanged through your website.'],
              ['q' => 'Can I upgrade my hosting plan later?', 'a' => 'Yes, you can upgrade your hosting as your website grows. Moving to a plan with more resources can provide additional capacity when your traffic, applications, storage requirements, or overall hosting needs increase.'],
              ['q' => 'Do you support WordPress websites?', 'a' => 'Yes, EaziHost supports WordPress websites and offers WordPress hosting designed for users who want a hosting environment suited to running and managing WordPress.'],
              ['q' => 'What is the difference between VPS and shared hosting?', 'a' => 'Shared hosting places multiple websites on the same server environment, making it suitable for many smaller websites. VPS hosting provides dedicated portions of server resources and greater control, making it a better fit for websites with higher resource requirements or specific technical needs.'],
            ];
          @endphp
          @foreach ($faqs as $faq)
            <div class="border-b border-[rgba(32,32,32,0.08)]">
              <button type="button" class="faq-toggle flex items-center justify-between w-full py-4 px-5 rounded-2xl hover:bg-[rgba(32,32,32,0.02)] transition-colors cursor-pointer text-left">
                <span class="text-lg lg:text-xl font-medium text-[#262626]">{{ $faq['q'] }}</span>
                <i class="fas fa-plus text-[#262626] transition-transform duration-300 ml-4 shrink-0"></i>
              </button>
              <div class="faq-content hidden px-5 pb-5 text-[#555555] text-sm lg:text-base leading-[1.75]">
                {{ $faq['a'] }}
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    {{-- 12. LAUNCH CTA BANNER (.launch-cta) --}}
    <section class="launch-cta" aria-labelledby="launch-cta-heading">
      <div class="launch-cta__colors" aria-hidden="true"></div>
      <div class="launch-cta__inner">
        <div class="launch-cta__copy">
          <div class="launch-cta__badge">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M9 3 11.4 9.6 18 12l-6.6 2.4L9 21l-2.4-6.6L0 12l6.6-2.4L9 3Z" fill="#CAF355"/>
              <path d="M19 2l1 3 3 1-3 1-1 3-1-3-3-1 3-1 1-3Z" fill="#CAF355"/>
            </svg>
            <span>BUILT FOR GROWTH</span>
          </div>
          <h2 id="launch-cta-heading">
            Elevate Your Business<br>with EaziHost
          </h2>
          <div class="launch-cta__subtitle">
            <p>Bring your domain, hosting, SSL, and website builder together so you can launch and grow with one provider.</p>
          </div>
        </div>

        <div class="launch-cta__services">
          <p>Select what you need to launch your brand</p>
          <div class="launch-cta__links">
            <div class="launch-cta__row">
              <a href="{{ route('domain-name') }}">
                <i class="fas fa-globe text-[#caf355]"></i>
                <span>Domain</span>
                <i class="fas fa-arrow-up-right-from-square text-xs launch-cta__arrow"></i>
              </a>
              <a href="{{ route('hosting.shared') }}">
                <i class="fas fa-server text-[#caf355]"></i>
                <span>Hosting</span>
                <i class="fas fa-arrow-up-right-from-square text-xs launch-cta__arrow"></i>
              </a>
            </div>
            <div class="launch-cta__row">
              <a href="{{ route('ssl') }}">
                <i class="fas fa-lock text-[#caf355]"></i>
                <span>SSL Certificates</span>
                <i class="fas fa-arrow-up-right-from-square text-xs launch-cta__arrow"></i>
              </a>
              <a href="{{ route('ai-builder') }}">
                <i class="fas fa-magic text-[#caf355]"></i>
                <span>Website Builder</span>
                <i class="fas fa-arrow-up-right-from-square text-xs launch-cta__arrow"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>

  {{-- Interactive Hero Prompt & Industry Tabs --}}
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const projectInput = document.getElementById('hero-project-input');
      const presetButtons = document.querySelectorAll('.hero-preset-btn');
      const suggestBtn = document.getElementById('suggest-hosting-btn');

      presetButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          presetButtons.forEach(b => {
            b.setAttribute('aria-pressed', 'false');
            b.classList.remove('bg-[#caf355]', 'text-[#262626]');
            b.classList.add('bg-black/[0.03]', 'text-[#555555]');
          });
          btn.setAttribute('aria-pressed', 'true');
          btn.classList.remove('bg-black/[0.03]', 'text-[#555555]');
          btn.classList.add('bg-[#caf355]', 'text-[#262626]');
          if (projectInput) {
            projectInput.value = btn.dataset.projectPreset || '';
            projectInput.focus();
          }
        });
      });

      if (suggestBtn) {
        suggestBtn.addEventListener('click', () => {
          const text = String(projectInput?.value || '').toLowerCase();
          if (text.includes('store') || text.includes('shop') || text.includes('ecommerce') || text.includes('woo')) {
            window.location.href = '{{ route('hosting.woocommerce') }}';
          } else if (text.includes('wordpress') || text.includes('blog')) {
            window.location.href = '{{ route('hosting.wordpress') }}';
          } else if (text.includes('node') || text.includes('api') || text.includes('saas')) {
            window.location.href = '{{ route('hosting.vps') }}';
          } else if (text.includes('dedicated') || text.includes('enterprise')) {
            window.location.href = '{{ route('hosting.dedicated') }}';
          } else {
            document.getElementById('plans')?.scrollIntoView({ behavior: 'smooth' });
          }
        });
      }

      const tabButtons = document.querySelectorAll('.ho-tab-btn');
      const tabTitle = document.getElementById('ho-tab-title');
      const tabDesc = document.getElementById('ho-tab-desc');
      const tabBullets = document.getElementById('ho-tab-bullets');
      const tabCta = document.getElementById('ho-tab-cta');

      tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          tabButtons.forEach(b => {
            b.setAttribute('aria-selected', 'false');
            b.classList.remove('bg-[#262626]', 'text-white');
            b.classList.add('text-[#262626]', 'hover:bg-black/5');
          });
          btn.setAttribute('aria-selected', 'true');
          btn.classList.add('bg-[#262626]', 'text-white');
          btn.classList.remove('text-[#262626]', 'hover:bg-black/5');

          if (tabTitle) tabTitle.textContent = btn.dataset.hoTitle || '';
          if (tabDesc) tabDesc.textContent = btn.dataset.hoDesc || '';
          if (tabCta && btn.dataset.hoRoute) tabCta.setAttribute('href', btn.dataset.hoRoute);
          if (tabBullets) {
            const items = (btn.dataset.hoBullets || '').split('|').filter(Boolean);
            tabBullets.innerHTML = items.map(item =>
              `<li class="flex items-center gap-2.5 text-sm lg:text-base font-medium text-[#262626]">` +
              `<span class="w-5 h-5 rounded-full bg-[#caf355] text-[#262626] flex items-center justify-center text-[11px]"><i class="fas fa-check"></i></span>` +
              `<span>${item.replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;')}</span></li>`
            ).join('');
          }
        });
      });
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      /*
       * ============================================================
       * HOMEPAGE PLAN RENDERING
       * ============================================================
       */
      const billingButtons = document.querySelectorAll('.billing-btn');
      const planGrid = document.getElementById('homepage-plan-grid');
      const apiUrl = '{{ url('/api/plans') }}';

      let currentPlans = @json($data ?? []);
      let currentBillingCycles = @json($billingCycles);
      let currentCurrency = @json(data_get($data->first(), 'currency') ?? ['code' => 'USD', 'symbol' => '$']);

      const longestAvailableCycle = cycles => cycles.reduce((longest, cycle) =>
        !longest || Number(cycle.months) > Number(longest.months) ? cycle : longest, null);
      let currentPeriod = longestAvailableCycle(currentBillingCycles)?.code || '';
      let customerSelectedPeriod = false;

      function setActiveBillingButton(period) {
        billingButtons.forEach(btn => {
          btn.setAttribute('aria-pressed', String(btn.dataset.period === period));
          if (btn.dataset.period === period) {
            btn.classList.add('bg-primary-hover', 'text-white');
            btn.classList.remove('bg-transparent', 'text-gray-600', 'text-neutral-500', 'hover:text-gray-800', 'bg-white', 'text-gray-900', 'shadow-sm');
          } else {
            btn.classList.remove('bg-primary-hover', 'text-white', 'bg-white', 'text-gray-900', 'shadow-sm');
            btn.classList.add('bg-transparent', 'text-gray-600');
          }
        });
      }

      function formatMoney(value) {
        if (value === null || value === undefined || value === '' || Number.isNaN(Number(value))) {
          return null;
        }
        return Number(value).toFixed(2);
      }

      function periodMonths(period) {
        const cycle = currentBillingCycles.find(item => item.code === period);
        return Number(cycle?.months) || 1;
      }

      function isAvailable(value) {
        return value !== null && value !== undefined && value === value && value !== '' && Number(value) >= 0;
      }

      function renderPlanCard(plan) {
        const prices = plan.prices || {};
        const monthlyEquivalents = plan.monthly_equivalents || {};
        const standardPeriodPrices = plan.standard_period_prices || {};
        const discounts = plan.discounts || {};
        const saveLabels = plan.save_labels || {};
        const monthlyDisplay = formatMoney(monthlyEquivalents.monthly ?? prices.monthly) ?? '0.00';
        const annualDiscount = Math.round(Number(discounts.annually || 0));
        const features = Array.isArray(plan.features) ? plan.features : [];
        const featureHtml = features.map(feature =>
          `<li class="flex items-start gap-2"><i class="fas fa-check text-[#77a020] mt-1 shrink-0"></i><span>${escapeHtml(feature)}</span></li>`
        ).join('');
        const badgeHtml = plan.is_featured && plan.badge_text
          ? `<div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="bg-[#262626] text-[#caf355] text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-sm">${escapeHtml(plan.badge_text)}</span></div>`
          : '';
        const productUrl = plan.product_url || '#';

        return `
      <div class="plan-card flex flex-col relative h-full bg-white rounded-3xl p-6 border border-[rgba(32,32,32,0.08)]" data-plan="${escapeAttribute(plan.slug || '')}">
        ${badgeHtml}
        <h3 class="text-2xl font-medium text-[#262626] mb-2">${escapeHtml(plan.name || '')}</h3>
        <div class="plan-price-row">
          <span class="plan-price"
            data-monthly="${prices.monthly ?? ''}"
            data-quarterly="${prices.quarterly ?? ''}"
            data-semiannually="${prices.semiannually ?? ''}"
            data-annually="${prices.annually ?? ''}"
            data-biennially="${prices.biennially ?? ''}"
            data-triennially="${prices.triennially ?? ''}"
            data-equivalent-monthly="${monthlyEquivalents.monthly ?? ''}"
            data-equivalent-quarterly="${monthlyEquivalents.quarterly ?? ''}"
            data-equivalent-semiannually="${monthlyEquivalents.semiannually ?? ''}"
            data-equivalent-annually="${monthlyEquivalents.annually ?? ''}"
            data-equivalent-biennially="${monthlyEquivalents.biennially ?? ''}"
            data-equivalent-triennially="${monthlyEquivalents.triennially ?? ''}"
            data-standard-monthly="${standardPeriodPrices.monthly ?? ''}"
            data-standard-quarterly="${standardPeriodPrices.quarterly ?? ''}"
            data-standard-semiannually="${standardPeriodPrices.semiannually ?? ''}"
            data-standard-annually="${standardPeriodPrices.annually ?? ''}"
            data-standard-biennially="${standardPeriodPrices.biennially ?? ''}"
            data-standard-triennially="${standardPeriodPrices.triennially ?? ''}"
            data-discount-monthly="${discounts.monthly ?? ''}"
            data-discount-quarterly="${discounts.quarterly ?? ''}"
            data-discount-semiannually="${discounts.semiannually ?? ''}"
            data-discount-annually="${discounts.annually ?? ''}"
            data-discount-biennially="${discounts.biennially ?? ''}"
            data-discount-triennially="${discounts.triennially ?? ''}"
            data-save-label-monthly="${escapeHtml(saveLabels.monthly || '')}"
            data-save-label-quarterly="${escapeHtml(saveLabels.quarterly || '')}"
            data-save-label-semiannually="${escapeHtml(saveLabels.semiannually || '')}"
            data-save-label-annually="${escapeHtml(saveLabels.annually || '')}"
            data-save-label-biennially="${escapeHtml(saveLabels.biennially || '')}"
            data-save-label-triennially="${escapeHtml(saveLabels.triennially || '')}"
            data-curr="${escapeHtml(currentCurrency.symbol || '')}">${escapeHtml(currentCurrency.symbol || '')}${monthlyDisplay}</span><span class="plan-price-suffix">/mo</span>
        </div>
        <div class="discount-badge hidden"><span class="save-prefix">Save </span><span class="discount-percent">${annualDiscount}</span>%</div>
        <p class="plan-total" data-monthly="Billed monthly" data-annually="${makeBilledText(prices.annually, 'billed yearly')}" data-biennially="${makeBilledText(prices.biennially, 'billed every 2 years')}" data-triennially="${makeBilledText(prices.triennially, 'billed every 3 years')}">Billed monthly</p>
        <div class="original-price" data-monthly="" data-annually="${makeOriginalText(standardPeriodPrices.annually)}" data-biennially="${makeOriginalText(standardPeriodPrices.biennially)}" data-triennially="${makeOriginalText(standardPeriodPrices.triennially)}"></div>
        <ul class="text-left space-y-3 mb-8 flex-1">${featureHtml}</ul>
        <a href="${escapeAttribute(productUrl)}" class="plan-select-link w-full clay-btn py-4 text-center">Select Plan</a>
      </div>
    `;
      }

      function makeBilledText(total, suffix) {
        if (!isAvailable(total)) return 'Not available';
        return `${escapeHtml(currentCurrency.symbol || '')}${formatMoney(total)} ${suffix}`;
      }

      function makeOriginalText(standardPeriodPrice) {
        if (!isAvailable(standardPeriodPrice)) return '';
        return `Originally ${escapeHtml(currentCurrency.symbol || '')}${formatMoney(standardPeriodPrice)}`;
      }

      function escapeHtml(value) {
        return String(value ?? '')
          .replaceAll('&', '&amp;')
          .replaceAll('<', '&lt;')
          .replaceAll('>', '&gt;')
          .replaceAll('"', '&quot;')
          .replaceAll("'", '&#039;');
      }

      function escapeAttribute(value) {
        return escapeHtml(value);
      }

      function updatePrices(period) {
        if (currentPlans.length === 0) return;
        currentPeriod = period;
        setActiveBillingButton(period);

        document.querySelectorAll('.plan-card').forEach(card => {
          const priceElement = card.querySelector('.plan-price');
          const totalElement = card.querySelector('.plan-total');
          const originalPriceElement = card.querySelector('.original-price');
          const discountBadge = card.querySelector('.discount-badge');
          if (!priceElement || !totalElement || !originalPriceElement) return;

          const plan = currentPlans.find(item => String(item.slug) === String(card.dataset.plan));
          const periodPrice = parseFloat(plan?.prices?.[period]);
          const effectiveMonthly = parseFloat(plan?.monthly_equivalents?.[period] ?? (periodPrice / periodMonths(period)));
          const standardPeriodPrice = parseFloat(plan?.standard_period_prices?.[period]);
          const discountValue = parseFloat(plan?.discounts?.[period]);
          const saveLabel = plan?.save_labels?.[period] || '';

          if (Number.isNaN(periodPrice) || periodPrice < 0 || Number.isNaN(effectiveMonthly)) {
            priceElement.textContent = `${currentCurrency.symbol || ''}N/A`;
            totalElement.textContent = 'Not available';
            originalPriceElement.textContent = '';
            if (discountBadge) discountBadge.classList.add('hidden');
            return;
          }

          priceElement.textContent = `${currentCurrency.symbol || ''}${effectiveMonthly.toFixed(2)}`;
          totalElement.textContent = period === 'monthly'
            ? 'Billed monthly'
            : `${currentCurrency.symbol || ''}${periodPrice.toFixed(2)} billed every ${periodMonths(period)} months`;
          originalPriceElement.textContent = period === 'monthly' || Number.isNaN(standardPeriodPrice)
            ? ''
            : `Originally ${currentCurrency.symbol || ''}${standardPeriodPrice.toFixed(2)}`;

          if (discountBadge) {
            if (period !== 'monthly' && !Number.isNaN(discountValue) && discountValue > 0) {
              const discountPercentElement = discountBadge.querySelector('.discount-percent');
              if (discountPercentElement) {
                const raw = String(saveLabel || discountValue).replace(/^Save\s+/i, '').replace(/%$/, '').trim();
                const n = Number(raw);
                discountPercentElement.textContent = Number.isFinite(n) && n > 0 ? String(Math.round(n)) : String(Math.round(discountValue));
              }
              const savePrefixElement = discountBadge.querySelector('.save-prefix');
              if (savePrefixElement) savePrefixElement.textContent = 'Save ';
              discountBadge.classList.remove('hidden');
            } else {
              discountBadge.classList.add('hidden');
            }
          }
        });

        updateHeroPrice(period);
      }

      function updateHeroPrice(period) {
        const currencyElement = document.querySelector('.hero-currency');
        const priceElement = document.querySelector('.hero-price');
        if (!currencyElement || !priceElement || !Array.isArray(currentPlans)) return;

        const candidates = currentPlans
          .map(plan => {
            const monthly = Number(plan?.monthly_equivalents?.[period]);
            if (Number.isFinite(monthly) && monthly >= 0) return { plan, monthly };
            const total = Number(plan?.prices?.[period]);
            const months = periodMonths(period);
            return Number.isFinite(total) && total >= 0 && months > 0
              ? { plan, monthly: total / months }
              : null;
          })
          .filter(Boolean)
          .sort((a, b) => a.monthly - b.monthly);

        currencyElement.textContent = currentCurrency.symbol || '$';
        if (candidates.length) {
          const cheapest = candidates[0];
          priceElement.textContent = cheapest.monthly.toFixed(2);
          const originalHero = document.querySelector('.hero-original-price');
          const monthlyBase = Number(cheapest.plan?.prices?.monthly);
          if (originalHero && Number.isFinite(monthlyBase) && monthlyBase > cheapest.monthly) {
            originalHero.textContent = `${currentCurrency.symbol || '$'}${monthlyBase.toFixed(2)}`;
          }
          const discount = Number(cheapest.plan?.discounts?.[period]);
          const saveLabel = cheapest.plan?.save_labels?.[period] || '';
          const labelValue = Number(String(saveLabel).replace(/[^\d.]/g, ''));
          const percent = Number.isFinite(labelValue) && labelValue > 0
            ? Math.round(labelValue)
            : Number.isFinite(discount) && discount > 0 ? Math.round(discount) : 0;
          const badge = document.querySelector('.hero-discount-badge');
          const percentElement = document.querySelector('.hero-discount-percent');
          if (badge && percentElement) {
            percentElement.textContent = String(percent);
            badge.classList.toggle('hidden', percent <= 0);
          }
        }
      }

      function renderPlans(response) {
        if (!response || !Array.isArray(response.plans)) {
          throw new Error('Invalid plan API response');
        }
        currentPlans = response.plans;
        currentBillingCycles = Array.isArray(response.billing_cycles) ? response.billing_cycles : currentBillingCycles;

        if (!customerSelectedPeriod || !currentBillingCycles.some(cycle => cycle.code === currentPeriod)) {
          currentPeriod = longestAvailableCycle(currentBillingCycles)?.code || '';
        }

        billingButtons.forEach(button => {
          const available = currentBillingCycles.find(cycle => cycle.code === button.dataset.period);
          button.classList.toggle('hidden', !available);
          if (available) button.dataset.months = available.months;
        });

        currentCurrency = {
          code: response.currency?.code || 'USD',
          symbol: response.currency?.symbol || '$'
        };

        const roundSave = (value) => {
          const n = Number(String(value ?? '').replace(/^Save\s+/i, '').replace(/%$/, '').trim());
          return Number.isFinite(n) && n > 0 ? Math.round(n) : 0;
        };

        const updateSaveLabel = (period, value) => {
          const wrap = document.querySelector(`.billing-save-label[data-save-period="${period}"]`);
          if (!wrap) return;
          const rounded = roundSave(value);
          wrap.textContent = rounded > 0 ? `Save ${rounded}%` : '';
          wrap.classList.toggle('is-blank', rounded <= 0);
        };

        if (currentPlans.length > 0) {
          currentBillingCycles.forEach(cycle => {
            const applicablePlan = currentPlans.find(plan => isAvailable(plan?.prices?.[cycle.code]));
            updateSaveLabel(cycle.code, applicablePlan?.save_labels?.[cycle.code] || applicablePlan?.discounts?.[cycle.code]);
          });
        }

        if (!planGrid) return;
        planGrid.innerHTML = currentPlans.map((plan, index) => renderPlanCard(plan, index)).join('');
        if (currentPeriod) updatePrices(currentPeriod);
      }

      async function loadPlans(currencyCode) {
        const code = String(currencyCode || 'USD').toUpperCase();
        try {
          const response = await fetch(`${apiUrl}?currency=${encodeURIComponent(code)}`, {
            headers: { 'Accept': 'application/json' }
          });
          if (!response.ok) throw new Error(`Plan API returned ${response.status}`);
          const data = await response.json();
          renderPlans(data);
        } catch (error) {
          console.error('Unable to load plans for currency:', code, error);
          if (currentPeriod) updatePrices(currentPeriod);
        }
      }

      function initializeHomepageCurrency() {
        if (window.cchCurrencyReady && typeof window.cchCurrencyReady.then === 'function') {
          window.cchCurrencyReady
            .then(code => loadPlans(code || localStorage.getItem('cch_currency') || 'USD'))
            .catch(() => loadPlans(localStorage.getItem('cch_currency') || 'USD'));
          return;
        }
        const storedCurrency = localStorage.getItem('cch_currency');
        if (storedCurrency) {
          loadPlans(storedCurrency);
        } else {
          setTimeout(() => loadPlans(localStorage.getItem('cch_currency') || 'USD'), 250);
        }
      }

      billingButtons.forEach(button => {
        button.addEventListener('click', function () {
          if (!currentBillingCycles.some(cycle => cycle.code === this.dataset.period)) return;
          customerSelectedPeriod = true;
          updatePrices(this.dataset.period);
        });
      });

      if (currentPeriod) updatePrices(currentPeriod);
      initializeHomepageCurrency();

      document.querySelectorAll('.faq-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
          const content = btn.nextElementSibling;
          const icon = btn.querySelector('i');
          document.querySelectorAll('.faq-content').forEach(c => {
            if (c !== content) c.classList.add('hidden');
          });
          document.querySelectorAll('.faq-toggle i').forEach(i => {
            if (i !== icon) {
              i.classList.add('fa-plus');
              i.classList.remove('fa-minus', 'rotate-180');
            }
          });
          content.classList.toggle('hidden');
          if (content.classList.contains('hidden')) {
            icon.classList.add('fa-plus');
            icon.classList.remove('fa-minus', 'rotate-180');
          } else {
            icon.classList.remove('fa-plus');
            icon.classList.add('fa-minus', 'rotate-180');
          }
        });
      });
    });
  </script>
</x-user-layout>
