@php 
  $startingPrice = null;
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
      $maxDiscount = $discount;
      $currencyPrefix = data_get($plan, 'currency.symbol', $currencyPrefix);
    }
  } 
@endphp

<x-user-layout>
<!-- cch-page-presentation:v2 -->
  @section('title', 'Christmas Web Hosting Deals 2026 | Save 75%')
  @section('meta_title', 'Christmas Web Hosting Deals 2026 | Save 75%')
  @section('meta_description', 'Celebrate Christmas with 75% OFF web hosting at CloudCareHost. Get reliable, affordable hosting for your website and start building your online presence.')

  <style>
    /* Advanced Premium UI Styles */
    .aurora-bg {
      background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
      position: relative;
      overflow: hidden;
    }

    .aurora-bg::before,
    .aurora-bg::after {
      content: '';
      position: absolute;
      filter: blur(100px);
      opacity: 0.5;
      z-index: 0;
      border-radius: 50%;
      animation: float-aurora 25s infinite ease-in-out alternate;
    }

    .aurora-bg::before {
      width: 600px;
      height: 600px;
      background: radial-gradient(circle, rgba(59, 130, 246, 0.3) 0%, transparent 70%);
      top: -100px;
      left: -100px;
    }

    .aurora-bg::after {
      width: 500px;
      height: 500px;
      background: radial-gradient(circle, rgba(168, 85, 247, 0.2) 0%, transparent 70%);
      bottom: -100px;
      right: -50px;
      animation-delay: -10s;
    }

    @keyframes float-aurora {
      0% {
        transform: translate(0, 0) scale(1);
      }

      50% {
        transform: translate(100px, 150px) scale(1.1);
      }

      100% {
        transform: translate(-50px, 80px) scale(0.9);
      }
    }

    .glass-panel {
      background: rgba(255, 255, 255, 0.4);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.7);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
    }

    .clay-card {
      background: #ffffff;
      border-radius: 2.5rem;
      box-shadow:
        inset 6px 6px 12px rgba(255, 255, 255, 1),
        inset -6px -6px 12px rgba(0, 0, 0, 0.03),
        10px 10px 20px rgba(0, 0, 0, 0.04),
        -10px -10px 20px rgba(255, 255, 255, 1);
      border: 1px solid rgba(255, 255, 255, 0.8);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .home-hero-media {
      width: 100%;
      max-width: 28rem;
      margin-inline: auto;
    }

    .home-hero-img {
      display: block;
      width: 100%;
      height: auto;
      max-width: 100%;
      object-fit: contain;
      object-position: center bottom;
      border: 0 !important;
      border-radius: 0;
      box-shadow: none !important;
      -webkit-user-drag: none;
      user-select: none;
    }

    @media (min-width: 640px) {
      .home-hero-media {
        max-width: 38rem;
      }
    }

    @media (min-width: 768px) {
      .home-hero-media {
        max-width: 44rem;
      }
    }

    @media (min-width: 1024px) {
      .home-hero-media {
        max-width: 100%;
        margin-inline: 0 0;
      }
    }

    @media (min-width: 1280px) {
      .home-hero-media {
        max-width: 48rem;
        margin-left: auto;
      }
    }

    .clay-card:hover {
      transform: translateY(-5px);
      box-shadow:
        inset 6px 6px 12px rgba(255, 255, 255, 1),
        inset -6px -6px 12px rgba(0, 0, 0, 0.02),
        15px 15px 30px rgba(0, 0, 0, 0.06),
        -10px -10px 20px rgba(255, 255, 255, 1);
    }

    .neumorphic {
      background: #f8fafc;
      border-radius: 1.5rem;
      box-shadow:
        8px 8px 16px #e2e8f0,
        -8px -8px 16px #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .neumorphic-inset {
      background: #f8fafc;
      border-radius: 1.5rem;
      box-shadow:
        inset 5px 5px 10px #e2e8f0,
        inset -5px -5px 10px #ffffff;
    }

    .bento-card {
      border-radius: 2rem;
      overflow: hidden;
      position: relative;
      box-shadow: 0 4px 24px rgba(0, 0, 0, 0.03);
      border: 1px solid rgba(226, 232, 240, 0.6);
      transition: box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1), transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      min-height: 0;
    }

    .bento-card:hover {
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
      transform: translateY(-2px);
    }

    .bento-card-art {
      position: absolute;
      right: 0.75rem;
      bottom: 0.75rem;
      width: 5.5rem;
      max-height: 5.5rem;
      opacity: 0.85;
      pointer-events: none;
    }

    @media (min-width: 640px) {
      .bento-card-art {
        width: 6.5rem;
        max-height: 6.5rem;
      }
    }

    @media (min-width: 1024px) {
      .bento-card-art {
        width: 7.5rem;
        max-height: 7.5rem;
      }
    }

    .bento-card-art--lg {
      width: 8rem;
      max-height: 8rem;
    }

    @media (min-width: 768px) {
      .bento-card-art--lg {
        width: 10rem;
        max-height: 10rem;
      }
    }

    @media (min-width: 1024px) {
      .bento-card-art--lg {
        width: 11rem;
        max-height: 11rem;
      }
    }

    .text-gradient {
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
  </style>

  <!-- 1. HERO SECTION & 2. TRUST SECTION -->
  <section class="home-brand-hero home-christmas bg-hero-gradient section-hero relative">
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-12 items-center mb-12">
        <div class="hosting-hero-copy text-left">
          <h1
            class="home-christmas-eyebrow mb-5 inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold uppercase tracking-[.14em]">
            <span aria-hidden="true">✦</span> Christmas Web Hosting Sale 2026
          </h1>

          <h2
            class="mb-6 font-poppins text-4xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
            A better hosting experience start this Christmas
          </h2>

          <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-0 mb-8">
            Make this Christmas the perfect time to launch your website or upgrade your hosting. Enjoy an exclusive 75% OFF web hosting with CloudCareHost and give your online journey a stronger start with reliable, affordable hosting.
          </p>

          <div class="mb-8">
            <span class="text-gray-500 uppercase tracking-wider text-xs font-bold block mb-1">Starting From</span>
            <div class="text-4xl font-extrabold text-gray-900 font-poppins">
              <div class="hosting-hero-price flex items-center justify-start flex-wrap gap-3">
                <div class="hero-price-container">
                  <span class="hero-currency">{{ $currencyPrefix }}</span><span
                    class="hero-price">{{ $startingPrice !== null ? number_format($startingPrice, 2) : '...' }}</span><span
                    class="text-lg text-gray-500 font-normal">/mo</span>
                </div>
                <div
                  class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center text-sm font-bold text-red-600 bg-red-50 px-2 py-1 rounded">
                  Save <span class="hero-discount-percent ml-1">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%
                </div>
              </div>
            </div>
          </div>

          <div class="home-christmas-highlight" role="note" aria-label="Christmas limited-time hosting offer">
            <span class="home-christmas-highlight__spark" aria-hidden="true">❄</span>
            <span>CHRISTMAS SALE</span>
            <span class="home-christmas-highlight__divider" aria-hidden="true"></span>
            <span>75% OFF WEB HOSTING</span>
          </div>

          <div class="hosting-hero-actions flex justify-center">
            <a href="#plans" class="cch-btn cch-btn-lg">Explore Christmas 75% OFF Deals</a>
          </div>
        </div>

        <div class="flex justify-center lg:justify-end w-full min-w-0">
          <div class="home-hero-media relative">
            <div
              class="absolute -top-10 right-[8%] w-36 h-36 sm:w-44 sm:h-44 bg-sky-200/40 rounded-full blur-3xl pointer-events-none"
              aria-hidden="true"></div>
            <div
              class="absolute -bottom-8 left-[10%] w-24 h-24 sm:w-32 sm:h-32 bg-sky-100/60 rounded-full blur-2xl pointer-events-none"
              aria-hidden="true"></div>
            <img src="{{ asset('images/christmas-hosting-hero.png') }}"
              alt="Santa Claus at a laptop beside glowing cloud hosting servers, with a Christmas sale gift and festive lights"
              width="1254" height="1254" class="home-hero-img relative z-10" loading="eager"
              decoding="async" fetchpriority="high">
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- 2. TRUST SECTION -->
  <section class="home-trust-section bg-white py-8 md:py-12 relative" aria-labelledby="home-trust-title">
    <div class="container max-w-screen-xl mx-auto px-4">
      <div class="text-center max-w-4xl mx-auto">
        <div class="max-w-5xl mx-auto">
          <h2 id="home-trust-title" class="text-2xl md:text-3xl font-extrabold text-gray-900 font-poppins mb-8">Hosting You Can
            Count On</h2>
          <div
            class="flex flex-wrap justify-center items-center gap-8 md:gap-10 lg:gap-8 lg:gap-10 opacity-60 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-500">
            <!-- Trust logos or text -->
            <div class="flex items-center gap-2"><i class="fab fa-wordpress text-3xl"></i><span
                class="font-bold text-xl">WordPress</span></div>
            <div class="flex items-center gap-2"><i class="fab fa-laravel text-3xl"></i><span
                class="font-bold text-xl">Laravel</span></div>
            <div class="flex items-center gap-2"><i class="fab fa-react text-3xl"></i><span
                class="font-bold text-xl">React</span></div>
            <div class="flex items-center gap-2"><i class="fab fa-node-js text-3xl"></i><span
                class="font-bold text-xl">Node.js</span></div>
            <div class="flex items-center gap-2"><i class="fab fa-php text-3xl"></i><span class="font-bold text-xl">PHP
                8</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. PLANS SECTION -->
  <section id="plans" class="py-6 md:py-16 relative z-10 bg-white">
    <div class="container max-w-screen-xl mx-auto px-4">
      <div class="text-center max-w-3xl mx-auto mb-10 md:mb-8 md:mb-10 space-y-4">
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Hosting Plans for Every Need
        </h2>
        <p class="text-neutral-500 text-xl">Choose a plan that fits your website today and gives you room to
          grow tomorrow. Compare flexible hosting options and find the right balance of resources,
          performance, and value.</p>

        <div class="flex justify-center pt-6">
          <!-- Neumorphic Billing Toggle -->
          <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full">
            @include('components.billing-cycle-buttons')
          </div>
        </div>
      </div>

      <!--
          FRONTEND CHANGE:
          The existing visual card design is preserved.
          The plan data can now be replaced by /api/plans?currency=...
          without changing the surrounding UI.
        -->
      <div id="homepage-plan-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($data as $plan)
          <div
            class="plan-card flex flex-col relative h-full bg-white rounded-2xl p-6 shadow-md hover:shadow-xl border border-gray-100"
            data-plan="{{ $plan->slug2 ?? ($plan->slug ?? '') }}" style="background-color: #ffffff !important;">
            @if (!empty($plan->is_featured) && !empty($plan->badge_text))
              <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                <span
                  class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">{{ $plan->badge_text }}</span>
              </div>
            @endif

            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>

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

            <ul class="text-left space-y-4 mb-8 flex-1">
              @php
                $features =
                  isset($plan->features_json) && !empty($plan->features_json)
                  ? json_decode($plan->features_json, true)
                  : [];
              @endphp

              @if (is_array($features))
                @foreach ($features as $feature)
                  <li>
                    <i class="fas fa-check text-green-500 mr-2"></i>
                    {{ $feature }}
                  </li>
                @endforeach
              @endif
            </ul>

            <a href="{{ $plan->product_url ?? '#' }}" class="plan-select-link w-full clay-btn py-4 text-white">
              Select Plan
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 4. WHY CHOOSE (Claymorphism Benefit Blocks) -->
  <section class="py-6 md:py-16 relative overflow-hidden bg-white ">
    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
      <div class="text-center max-w-3xl mx-auto mb-10 md:mb-8 md:mb-10 space-y-4">
        <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins">Why Choose CloudCareHost?
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 mt-12">
        <div class="clay-card p-8 flex flex-col items-center text-center">
          <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
            <i class="fas fa-rocket text-3xl text-sky-500"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Built for Better Website Performance
          </h3>
          <p class="text-neutral-500 leading-relaxed font-medium text-sm">SSD-powered servers and
            performance-focused infrastructure help websites load quickly and handle everyday traffic with
            confidence.</p>
        </div>
        <div class="clay-card p-8 flex flex-col items-center text-center">
          <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
            <i class="fas fa-shield-alt text-3xl text-emerald-500"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Protection That Works Behind the
            Scenes</h3>
          <p class="text-neutral-500 leading-relaxed font-medium text-sm">Free SSL, DDoS protection,
            firewalls, and regular monitoring add multiple layers of protection without making website
            management complicated.</p>
        </div>
        <div class="clay-card p-8 flex flex-col items-center text-center">
          <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
            <i class="fas fa-headset text-3xl text-blue-500"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Real Help, Whenever It Matters</h3>
          <p class="text-neutral-500 leading-relaxed font-medium text-sm">Get access to 24/7 technical
            support when you need help with hosting, migration, setup, or unexpected issues.</p>
        </div>
        <div class="clay-card p-8 flex flex-col items-center text-center">
          <div class="w-20 h-20 rounded-full neumorphic mb-6 flex items-center justify-center">
            <i class="fas fa-chart-line text-3xl text-orange-500"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-4 font-poppins">Hosting That Grows With You</h3>
          <p class="text-neutral-500 leading-relaxed font-medium text-sm">Start with the resources your
            website needs today and move to more powerful hosting as traffic, applications, and business
            demands increase.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. HOSTING SOLUTIONS GRID (Hostinger-style Expanding Red Cards) -->
  <section id="solutions" class="py-6 md:py-16 bg-white relative ">
    <div class="container max-w-screen-xl mx-auto px-4">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins mb-4 text-center">Hosting
        Solutions for Every Website</h2>
      <p class="text-neutral-500 text-lg text-center max-w-3xl mx-auto mb-8 md:mb-10 font-medium">Whether it is a
        new website, growing business, online store, or resource-heavy application, CloudCareHost offers hosting
        solutions suited to different website requirements.</p>

      <div class="cch-expand-stack">
        <div class="cch-expand-row" data-expand-row>
          <!-- Shared Hosting -->
          <a href="{{ route('hosting.shared') }}" class="cch-expand-card group">
            <div class="cch-expand-top">
              <span class="cch-expand-pill" aria-hidden="true">Shared</span>
              <span class="cch-expand-arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
              </span>
            </div>
            <div class="cch-expand-body">
              <div class="cch-expand-icon" aria-hidden="true">
                <i class="fas fa-server"></i>
              </div>
              <h3 class="font-poppins">Shared Hosting</h3>
              <p>An affordable starting point for personal websites, blogs, portfolios, and small business websites that need reliable everyday hosting.</p>
            </div>
            <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-server"></i></span>
          </a>

          <!-- WordPress Hosting -->
          <a href="{{ route('hosting.wordpress') }}" class="cch-expand-card group">
            <div class="cch-expand-top">
              <span class="cch-expand-pill" aria-hidden="true">WordPress</span>
              <span class="cch-expand-arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
              </span>
            </div>
            <div class="cch-expand-body">
              <div class="cch-expand-icon" aria-hidden="true">
                <i class="fab fa-wordpress"></i>
              </div>
              <h3 class="font-poppins">WordPress Hosting</h3>
              <p>Optimized hosting for WordPress websites, offering a convenient environment for creating, managing, and growing content-driven websites.</p>
            </div>
            <span class="cch-expand-watermark" aria-hidden="true"><i class="fab fa-wordpress"></i></span>
          </a>

          <!-- Cloud Hosting -->
          <a href="{{ route('hosting.cloud') }}" class="cch-expand-card is-active group">
            <div class="cch-expand-top">
              <span class="cch-expand-pill" aria-hidden="true">Cloud</span>
              <span class="cch-expand-arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
              </span>
            </div>
            <div class="cch-expand-body">
              <div class="cch-expand-icon" aria-hidden="true">
                <i class="fas fa-cloud"></i>
              </div>
              <h3 class="font-poppins">Cloud Hosting</h3>
              <p>Flexible cloud infrastructure for websites that need scalable resources, dependable performance, and room to handle changing demands.</p>
            </div>
            <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-cloud"></i></span>
          </a>

          <!-- VPS Hosting -->
          <a href="{{ route('hosting.vps') }}" class="cch-expand-card group">
            <div class="cch-expand-top">
              <span class="cch-expand-pill" aria-hidden="true">VPS Hosting</span>
              <span class="cch-expand-arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
              </span>
            </div>
            <div class="cch-expand-body">
              <div class="cch-expand-icon" aria-hidden="true">
                <i class="fas fa-hdd"></i>
              </div>
              <h3 class="font-poppins">VPS Hosting</h3>
              <p>Get dedicated resources and greater control with VPS hosting designed for websites, applications, and projects that need more power.</p>
            </div>
            <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-hdd"></i></span>
          </a>
        </div>

        <div class="cch-expand-row" data-expand-row>
          <!-- Reseller Hosting -->
          <a href="{{ route('hosting.reseller') }}" class="cch-expand-card group">
            <div class="cch-expand-top">
              <span class="cch-expand-pill" aria-hidden="true">Reseller</span>
              <span class="cch-expand-arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
              </span>
            </div>
            <div class="cch-expand-body">
              <div class="cch-expand-icon" aria-hidden="true">
                <i class="fas fa-users-cog"></i>
              </div>
              <h3 class="font-poppins">Reseller Hosting</h3>
              <p>Launch your own hosting business with reseller plans that let agencies, developers, and entrepreneurs manage hosting for multiple clients.</p>
            </div>
            <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-users-cog"></i></span>
          </a>

          <!-- Dedicated Servers -->
          <a href="{{ route('hosting.dedicated') }}" class="cch-expand-card is-active group">
            <div class="cch-expand-top">
              <span class="cch-expand-pill" aria-hidden="true">Dedicated</span>
              <span class="cch-expand-arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
              </span>
            </div>
            <div class="cch-expand-body">
              <div class="cch-expand-icon" aria-hidden="true">
                <i class="fas fa-microchip"></i>
              </div>
              <h3 class="font-poppins">Dedicated Servers</h3>
              <p>Get an entire physical server for demanding workloads, high-traffic websites, and applications that require dedicated computing resources.</p>
            </div>
            <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-microchip"></i></span>
          </a>

          <!-- Domain Registration -->
          <a href="{{ route('domain-name') }}" class="cch-expand-card group">
            <div class="cch-expand-top">
              <span class="cch-expand-pill" aria-hidden="true">Domains</span>
              <span class="cch-expand-arrow" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
              </span>
            </div>
            <div class="cch-expand-body">
              <div class="cch-expand-icon" aria-hidden="true">
                <i class="fas fa-globe"></i>
              </div>
              <h3 class="font-poppins">Domain Registration</h3>
              <p>Find and register the right domain name for your brand, website, or project and establish a memorable identity online.</p>
            </div>
            <span class="cch-expand-watermark" aria-hidden="true"><i class="fas fa-globe"></i></span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. PERFORMANCE & SPEED -->
  <section class="py-6 md:py-16 bg-white relative overflow-clip text-gray-900">
    <!-- Abstract dark background elements -->
    <div class="absolute top-0 right-0 w-full h-full overflow-hidden pointer-events-none opacity-20">
      <svg class="absolute right-[-10%] top-[-10%] w-[50%] h-[120%]" viewBox="0 0 200 200"
        xmlns="http://www.w3.org/2000/svg">
        <path fill="#2563EB"
          d="M42.7,-74.6C56.6,-68.8,69.9,-60.1,77.5,-48.1C85.1,-36.1,87,-20.8,84.4,-6.2C81.8,8.4,74.7,22.2,66.6,34.2C58.5,46.2,49.4,56.4,38.1,64.2C26.8,72,13.4,77.4,-0.6,78.5C-14.6,79.5,-29.2,76.2,-41.6,69C-54,61.8,-64.1,50.7,-71.4,38.1C-78.7,25.5,-83.1,11.5,-82.1,-2C-81.1,-15.5,-74.7,-28.4,-66.1,-39C-57.5,-49.6,-46.6,-57.9,-34.5,-64.7C-22.4,-71.5,-11.2,-76.8,1.4,-79.2C13.9,-81.6,28.8,-80.4,42.7,-74.6Z"
          transform="translate(100 100)" />
      </svg>
    </div>

    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-8 lg:gap-10 items-start">
        <div class="space-y-8">
          <div
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary shadow-sm">
            <i class="fas fa-tachometer-alt"></i> Performance
          </div>
          <h2 class="text-4xl md:text-5xl font-extrabold font-poppins leading-[1.2]">Built for Speed <br>from
            the <span class="text-blue-500">Ground Up</span></h2>
          <p class="text-neutral-400 text-xl font-medium leading-relaxed">
            A fast website starts with the infrastructure behind it. CloudCareHost combines modern server
            technology, efficient caching, and optimized delivery to help websites load smoothly and respond
            quickly.
          </p>

          <div class="space-y-3 pt-6" aria-label="CloudCareHost performance features"
            data-performance-accordion>
            <details class="group rounded-2xl border border-blue-100 bg-white shadow-sm" open>
              <summary
                class="flex cursor-pointer list-none items-center gap-4 p-4 font-bold text-lg text-gray-900 [&::-webkit-details-marker]:hidden">
                <i class="fas fa-microchip w-7 text-center text-xl text-blue-500" aria-hidden="true"></i>
                <span class="flex-1">NVMe SSD Storage</span>
                <i class="fas fa-chevron-down text-sm text-blue-500 transition-transform group-open:rotate-180"
                  aria-hidden="true"></i>
              </summary>
              <p class="px-4 pb-5 pl-16 text-neutral-600 leading-relaxed">High-speed NVMe storage helps
                websites access files, databases, and application data quickly for responsive day-to-day
                performance.</p>
            </details>

            <details class="group rounded-2xl border border-blue-100 bg-white shadow-sm">
              <summary
                class="flex cursor-pointer list-none items-center gap-4 p-4 font-bold text-lg text-gray-900 [&::-webkit-details-marker]:hidden">
                <i class="fas fa-bolt w-7 text-center text-xl text-blue-500" aria-hidden="true"></i>
                <span class="flex-1">LiteSpeed Enterprise</span>
                <i class="fas fa-chevron-down text-sm text-blue-500 transition-transform group-open:rotate-180"
                  aria-hidden="true"></i>
              </summary>
              <p class="px-4 pb-5 pl-16 text-neutral-600 leading-relaxed">LiteSpeed Enterprise is built to
                handle web requests efficiently, helping websites deliver pages faster while managing heavy
                traffic more effectively.</p>
            </details>

            <details class="group rounded-2xl border border-blue-100 bg-white shadow-sm">
              <summary
                class="flex cursor-pointer list-none items-center gap-4 p-4 font-bold text-lg text-gray-900 [&::-webkit-details-marker]:hidden">
                <i class="fas fa-wifi w-7 text-center text-xl text-blue-500" aria-hidden="true"></i>
                <span class="flex-1">HTTP/3</span>
                <i class="fas fa-chevron-down text-sm text-blue-500 transition-transform group-open:rotate-180"
                  aria-hidden="true"></i>
              </summary>
              <p class="px-4 pb-5 pl-16 text-neutral-600 leading-relaxed">HTTP/3 uses a modern network
                protocol designed for faster and more reliable communication between browsers and web servers,
                particularly on variable connections.</p>
            </details>

            <details class="group rounded-2xl border border-blue-100 bg-white shadow-sm">
              <summary
                class="flex cursor-pointer list-none items-center gap-4 p-4 font-bold text-lg text-gray-900 [&::-webkit-details-marker]:hidden">
                <i class="fab fa-php w-7 text-center text-xl text-blue-500" aria-hidden="true"></i>
                <span class="flex-1">PHP 8.x</span>
                <i class="fas fa-chevron-down text-sm text-blue-500 transition-transform group-open:rotate-180"
                  aria-hidden="true"></i>
              </summary>
              <p class="px-4 pb-5 pl-16 text-neutral-600 leading-relaxed">Support for modern PHP versions
                gives compatible websites access to improved processing efficiency, security updates, and the
                latest PHP capabilities.</p>
            </details>

            <details class="group rounded-2xl border border-blue-100 bg-white shadow-sm">
              <summary
                class="flex cursor-pointer list-none items-center gap-4 p-4 font-bold text-lg text-gray-900 [&::-webkit-details-marker]:hidden">
                <i class="fas fa-database w-7 text-center text-xl text-blue-500" aria-hidden="true"></i>
                <span class="flex-1">Redis Cache</span>
                <i class="fas fa-chevron-down text-sm text-blue-500 transition-transform group-open:rotate-180"
                  aria-hidden="true"></i>
              </summary>
              <p class="px-4 pb-5 pl-16 text-neutral-600 leading-relaxed">Redis caching keeps frequently
                requested data readily available, reducing repeated processing and helping dynamic websites
                respond more efficiently.</p>
            </details>

            <details class="group rounded-2xl border border-blue-100 bg-white shadow-sm">
              <summary
                class="flex cursor-pointer list-none items-center gap-4 p-4 font-bold text-lg text-gray-900 [&::-webkit-details-marker]:hidden">
                <i class="fas fa-globe w-7 text-center text-xl text-blue-500" aria-hidden="true"></i>
                <span class="flex-1">CDN Integration</span>
                <i class="fas fa-chevron-down text-sm text-blue-500 transition-transform group-open:rotate-180"
                  aria-hidden="true"></i>
              </summary>
              <p class="px-4 pb-5 pl-16 text-neutral-600 leading-relaxed">CDN compatibility helps deliver
                website content from locations closer to visitors, reducing the distance data needs to travel
                and improving content delivery.</p>
            </details>

            <details class="group rounded-2xl border border-blue-100 bg-white shadow-sm">
              <summary
                class="flex cursor-pointer list-none items-center gap-4 p-4 font-bold text-lg text-gray-900 [&::-webkit-details-marker]:hidden">
                <i class="fas fa-network-wired w-7 text-center text-xl text-blue-500" aria-hidden="true"></i>
                <span class="flex-1">Optimized Network</span>
                <i class="fas fa-chevron-down text-sm text-blue-500 transition-transform group-open:rotate-180"
                  aria-hidden="true"></i>
              </summary>
              <p class="px-4 pb-5 pl-16 text-neutral-600 leading-relaxed">A performance-focused network helps
                move website data efficiently between visitors and hosting infrastructure, supporting
                consistent access across different locations.</p>
            </details>
          </div>
          <script>
            document.addEventListener('DOMContentLoaded', () => {
              const accordion = document.querySelector('[data-performance-accordion]');

              if (!accordion) return;

              const items = [...accordion.querySelectorAll('details')];
              const openItem = (selectedItem) => {
                items.forEach((item) => {
                  item.open = item === selectedItem;
                });
              };

              // Desktop and other hover-capable pointers open an item on hover.
              if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
                items.forEach((item) => {
                  item.addEventListener('mouseenter', () => openItem(item));
                });
              }

              // Touch devices retain the native summary tap interaction.
              items.forEach((item) => {
                item.querySelector('summary')?.addEventListener('click', () => {
                  if (!item.open) {
                    items.filter((otherItem) => otherItem !== item)
                      .forEach((otherItem) => {
                        otherItem.open = false;
                      });
                  }
                });
              });
            });
          </script>
        </div>

        <div class="flex justify-center relative lg:sticky lg:top-24 lg:self-start">
          <div class="clay-card p-3 w-full max-w-lg">
            <img src="{{ asset('images/cloudcarehost-speed.jpg') }}"
              alt="CloudCareHost speed and performance technologies"
              class="w-full h-auto rounded-[1.75rem]" loading="lazy" width="1024" height="682">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- 7. SECURITY (Glassmorphism Layout) -->
  <section class="pt-4 pb-8 md:pt-8 md:pb-24 relative overflow-hidden bg-white">

    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
      <style>
        .home-security-intro { display: grid; grid-template-columns: 1.35fr 1fr; align-items: center; gap: 2rem; padding: 2rem 2.5rem; margin-bottom: 2rem; border: 1px solid #edf2f7; border-radius: 28px; background: #fff; box-shadow: 0 8px 32px rgba(31,38,135,.06); }
        .home-security-art { position: relative; width: 100%; max-width: 400px; justify-self: center; }
        .home-security-art img { display: block; width: 100%; height: 270px; object-fit: contain; }
        .home-security-badge { position: absolute; display: inline-flex; align-items: center; gap: .5rem; padding: .625rem .875rem; border: 1px solid #fff; border-radius: 14px; background: #f5f8ff; color: #334155; font-size: .75rem; font-weight: 600; box-shadow: 5px 5px 12px rgba(148,163,184,.2), -4px -4px 10px #fff, inset 1px 1px 2px #fff; animation: home-security-float 6s ease-in-out infinite; }
        .home-security-badge svg { color: var(--color-primary); flex-shrink: 0; }
        .home-security-badge--ssl { top: 1rem; left: 0; }
        .home-security-badge--threats { top: 6rem; right: 0; animation-delay: -2s; }
        .home-security-badge--backups { bottom: .25rem; left: 1.5rem; animation-delay: -4s; }
        @keyframes home-security-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
        @media (max-width: 1023px) { .home-security-intro { padding: 1.75rem; gap: 1rem; } .home-security-art img { height: 240px; } }
        @media (max-width: 767px) { .home-security-intro { grid-template-columns: 1fr; padding: 1.5rem; } .home-security-art { max-width: 340px; } }
        @media (prefers-reduced-motion: reduce) { .home-security-badge { animation: none; } }
      </style>
      <div class="home-security-intro">
        <div>
          <h2 class="text-3xl md:text-5xl font-extrabold font-poppins tracking-tight text-gray-900">Security That Protects Your Business</h2>
          <p class="text-lg text-gray-700 mt-4 leading-relaxed">Your website holds more than pages and files. It can carry customer information, business data, emails, and important account details. CloudCareHost brings multiple layers of protection together to help keep your website and hosting environment safer.</p>
        </div>
        <div class="home-security-art">
          <img src="{{ asset('images/cloudcarehost-security-clay.webp') }}" alt="Blue security shield protecting a website and hosting servers" width="800" height="600" loading="lazy" decoding="async">
          <span class="home-security-badge home-security-badge--ssl"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>SSL Encryption</span>
          <span class="home-security-badge home-security-badge--threats"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-6"/></svg>Threat Filtering</span>
          <span class="home-security-badge home-security-badge--backups"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11a9 9 0 1 1 2 7M3 4v7h7m2-4v5l3 2"/></svg>Daily Backups</span>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8">
        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 shadow-sm border border-blue-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-lock text-xl text-blue-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">Free SSL</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">Secure data exchanged between your website and visitors
            with SSL encryption, while giving visitors the familiar HTTPS connection they expect.</p>
        </div>

        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-red-50 to-red-100 shadow-sm border border-red-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-spider text-xl text-red-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">Malware Scanner</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">Regularly scan your hosting environment for suspicious
            files and potential malware, helping identify security concerns before they become bigger
            problems.</p>
        </div>

        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 shadow-sm border border-emerald-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-filter text-xl text-emerald-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">Web App Firewall</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">A Web Application Firewall helps inspect incoming web
            traffic and filter suspicious requests before they reach your website or application.</p>
        </div>

        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 shadow-sm border border-purple-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-shield-virus text-xl text-purple-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">DDoS Protection</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">Help keep your website accessible during unwanted
            traffic surges with protection designed to reduce the impact of distributed denial-of-service
            attacks.</p>
        </div>

        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100 shadow-sm border border-indigo-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-history text-xl text-indigo-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">Daily Backups</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">Keep recent copies of important website data available
            for recovery, giving you an additional safety net when something goes wrong.</p>
        </div>

        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-teal-50 to-teal-100 shadow-sm border border-teal-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-user-shield text-xl text-teal-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">Account Isolation</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">Separate hosting accounts help limit the impact of
            problems within one account, adding another layer of protection to the hosting environment.</p>
        </div>

        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-orange-50 to-orange-100 shadow-sm border border-orange-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-envelope-open-text text-xl text-orange-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">Secure Email</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">Protect business communication with secure email hosting
            designed to keep messages, accounts, and sensitive correspondence better protected during
            everyday use.</p>
        </div>

        <div class="bg-white/50 backdrop-blur-lg border border-white/50 p-6 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:bg-white/70 hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 group relative overflow-hidden">
          <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-pink-50 to-pink-100 shadow-sm border border-pink-100 mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-key text-xl text-pink-600"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-2">2FA</h3>
          <p class="text-sm font-medium text-gray-600 leading-relaxed">Add an extra verification step to your account login,
            making it harder for unauthorized users to access your hosting account even if a password is
            exposed.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. INFRASTRUCTURE (Tech-focused Glassmorphic) -->
  <section class="pt-0 pb-10 md:pt-4 md:pb-20 bg-white relative overflow-hidden text-gray-700">
    <div class="absolute inset-0 opacity-20 pointer-events-none"
      style="background-image: linear-gradient(rgba(37,99,235,.08) 1px, transparent 1px), linear-gradient(90deg, rgba(37,99,235,.08) 1px, transparent 1px); background-size: 50px 50px;">
    </div>

    <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
      <!-- Section Header & Data Center Map -->
      <div class="relative w-full rounded-3xl border border-slate-200/80 bg-white p-6 md:p-10 lg:p-12 shadow-[0_10px_30px_rgba(0,0,0,0.04)] mb-8 md:mb-10 overflow-hidden flex flex-col lg:flex-row items-center gap-8 lg:gap-12">
        <div class="w-full lg:w-1/2 text-center lg:text-left">
          <div
            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-sky-100 text-sm font-semibold text-primary shadow-sm mb-4">
            <i class="fas fa-server"></i> Infrastructure
          </div>
          <h2 class="text-3xl md:text-4xl xl:text-5xl font-extrabold text-gray-900 font-poppins leading-[1.2]">Enterprise
            Infrastructure <br class="hidden sm:inline">You Can Trust</h2>
          <p class="text-base md:text-lg font-medium text-neutral-600 mt-4 leading-relaxed">Behind every website is an infrastructure that matters.
            CloudCareHost uses performance-focused hosting infrastructure designed to provide dependable
            resources, stable connectivity, and the foundation websites need to stay available.</p>

          <div class="inline-flex items-center gap-2.5 mt-6 mb-3">
            <span class="relative flex h-2.5 w-2.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
            </span>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Global Server Network</span>
          </div>
          <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs font-semibold text-slate-600">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-50 border border-slate-200"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>New York</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-50 border border-slate-200"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>London</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-50 border border-slate-200"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Mumbai</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-50 border border-slate-200"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Singapore</span>
          </div>
        </div>

        <div class="w-full lg:w-1/2 flex justify-center">
          <img src="{{ asset('images/cloudcarehost-global-data-centers-map.svg') }}" alt="CloudCareHost data centers in New York, London, Mumbai, and Singapore" title="CloudCareHost Global Data Centers" loading="lazy" decoding="async" class="w-full max-w-[640px] h-auto" width="1000" height="600">
        </div>
      </div>

      <!-- 7 Infrastructure Pillars (Glassmorphic Bento) -->
      <div class="relative">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
          <div class="absolute -top-12 left-[12%] w-72 h-72 rounded-full bg-blue-400/25 blur-3xl"></div>
          <div class="absolute top-1/3 right-[8%] w-80 h-80 rounded-full bg-sky-300/30 blur-3xl"></div>
          <div class="absolute -bottom-16 left-[40%] w-72 h-72 rounded-full bg-violet-300/20 blur-3xl"></div>
        </div>

        <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <li class="group relative overflow-hidden rounded-3xl border border-white/70 bg-gradient-to-br from-blue-500/15 via-white/60 to-white/40 backdrop-blur-xl p-7 md:p-8 shadow-[0_8px_32px_rgba(15,23,42,0.07)] ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_44px_rgba(37,99,235,0.16)] sm:col-span-2">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
            <i aria-hidden="true" class="fas fa-server pointer-events-none absolute -right-6 -top-6 text-[11rem] text-blue-500/10 transition-transform duration-500 group-hover:scale-105"></i>
            <div class="relative w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-xl mb-5 shadow-lg shadow-blue-600/30">
              <i class="fas fa-server"></i>
            </div>
            <div class="relative">
              <strong class="text-gray-900 block font-extrabold font-poppins text-2xl md:text-3xl leading-tight">Premium Data Centers</strong>
              <span class="text-base text-neutral-600 leading-relaxed block mt-3 max-w-md">Host websites on professionally managed data center
                infrastructure built to provide dependable server performance and reliable access to
                hosted services.</span>
            </div>
          </li>

          <li class="group relative overflow-hidden rounded-3xl border border-white/70 bg-white/55 backdrop-blur-xl p-6 shadow-[0_8px_32px_rgba(15,23,42,0.06)] ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:bg-white/70 hover:shadow-[0_16px_40px_rgba(16,185,129,0.14)]">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
            <div class="relative">
              <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 ring-1 ring-emerald-500/20 flex items-center justify-center text-lg mb-4">
                <i class="fas fa-building"></i>
              </div>
              <strong class="text-gray-900 block font-bold text-base">Tier III Infrastructure</strong>
              <span class="text-sm text-neutral-600 leading-relaxed block mt-1.5">Tier III data center infrastructure is designed with redundancy
                and maintainability in mind, helping keep critical systems available during
                maintenance and infrastructure changes.</span>
            </div>
          </li>

          <li class="group relative overflow-hidden rounded-3xl border border-white/70 bg-white/55 backdrop-blur-xl p-6 shadow-[0_8px_32px_rgba(15,23,42,0.06)] ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:bg-white/70 hover:shadow-[0_16px_40px_rgba(139,92,246,0.14)]">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
            <div class="relative">
              <div class="w-12 h-12 rounded-2xl bg-purple-500/10 text-purple-600 ring-1 ring-purple-500/20 flex items-center justify-center text-lg mb-4">
                <i class="fas fa-network-wired"></i>
              </div>
              <strong class="text-gray-900 block font-bold text-base">Redundant Network</strong>
              <span class="text-sm text-neutral-600 leading-relaxed block mt-1.5">Network redundancy provides alternative paths for data traffic,
                helping maintain connectivity and reduce the impact of individual network component
                failures.</span>
            </div>
          </li>

          <li class="group relative overflow-hidden rounded-3xl border border-white/70 bg-white/55 backdrop-blur-xl p-6 shadow-[0_8px_32px_rgba(15,23,42,0.06)] ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:bg-white/70 hover:shadow-[0_16px_40px_rgba(245,158,11,0.14)]">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
            <div class="relative">
              <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-600 ring-1 ring-amber-500/20 flex items-center justify-center text-lg mb-4">
                <i class="fas fa-microchip"></i>
              </div>
              <strong class="text-gray-900 block font-bold text-base">Enterprise Hardware</strong>
              <span class="text-sm text-neutral-600 leading-relaxed block mt-1.5">Reliable server hardware provides the processing power, memory,
                and storage performance needed to support websites, applications, databases, and
                business workloads.</span>
            </div>
          </li>

          <li class="group relative overflow-hidden rounded-3xl border border-white/70 bg-white/55 backdrop-blur-xl p-6 shadow-[0_8px_32px_rgba(15,23,42,0.06)] ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:bg-white/70 hover:shadow-[0_16px_40px_rgba(16,185,129,0.14)]">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
            <div class="relative">
              <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-600 ring-1 ring-emerald-500/20 flex items-center justify-center text-lg mb-4">
                <i class="fas fa-plug"></i>
              </div>
              <strong class="text-gray-900 block font-bold text-base">Multiple Power Sources</strong>
              <span class="text-sm text-neutral-600 leading-relaxed block mt-1.5">Redundant power arrangements help protect critical hosting
                equipment against individual power-related disruptions and support continued
                operation of the infrastructure.</span>
            </div>
          </li>

          <li class="group relative overflow-hidden rounded-3xl border border-white/70 bg-gradient-to-br from-emerald-400/15 via-white/60 to-white/40 backdrop-blur-xl p-6 md:p-7 shadow-[0_8px_32px_rgba(15,23,42,0.06)] ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(16,185,129,0.16)] lg:col-span-2 flex flex-col justify-center">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
            <i aria-hidden="true" class="fas fa-check-circle pointer-events-none absolute -right-4 -bottom-6 text-[8rem] text-emerald-500/10 transition-transform duration-500 group-hover:scale-105"></i>
            <div class="relative flex flex-col sm:flex-row sm:items-start gap-4">
              <div class="w-12 h-12 shrink-0 rounded-2xl bg-emerald-500/10 text-emerald-600 ring-1 ring-emerald-500/20 flex items-center justify-center text-lg">
                <i class="fas fa-check-circle"></i>
              </div>
              <div>
                <strong class="text-gray-900 block font-extrabold font-poppins text-xl">99.9% Uptime</strong>
                <span class="text-sm text-neutral-600 leading-relaxed block mt-1.5 max-w-lg">A 99.9% uptime commitment gives businesses a clear availability
                  benchmark and reflects the importance of keeping websites accessible to their
                  visitors.</span>
              </div>
            </div>
          </li>

          <li class="group relative overflow-hidden rounded-3xl border border-white/70 bg-gradient-to-br from-sky-400/15 via-white/60 to-white/40 backdrop-blur-xl p-6 md:p-7 shadow-[0_8px_32px_rgba(15,23,42,0.06)] ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(14,165,233,0.16)] lg:col-span-4">
            <span aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/70 via-transparent to-transparent"></span>
            <i aria-hidden="true" class="fas fa-globe-americas pointer-events-none absolute -right-4 -bottom-6 text-[8rem] text-sky-500/10 transition-transform duration-500 group-hover:scale-105"></i>
            <div class="relative flex flex-col sm:flex-row sm:items-start gap-4">
              <div class="w-12 h-12 shrink-0 rounded-2xl bg-sky-500/10 text-sky-600 ring-1 ring-sky-500/20 flex items-center justify-center text-lg">
                <i class="fas fa-globe-americas"></i>
              </div>
              <div>
                <strong class="text-gray-900 block font-extrabold font-poppins text-xl">Global Connectivity</strong>
                <span class="text-sm text-neutral-600 leading-relaxed block mt-1.5 max-w-3xl">Well-connected hosting infrastructure helps websites serve
                  visitors across different locations while providing dependable network access for
                  everyday browsing and online services.</span>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <!-- 9. INDUSTRIES / USE CASES (Soft Neumorphic Masonry) -->
  <section class="pt-2 pb-6 md:pt-4 md:pb-16 bg-white ">
    <div class="container max-w-screen-xl mx-auto px-4">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 font-poppins mb-4 text-center">Hosting
        Solutions for Every Industry</h2>
      <p class="text-neutral-500 text-lg text-center max-w-3xl mx-auto mb-8 md:mb-10 font-medium">Different
        websites come with different demands. CloudCareHost provides hosting options that can support everything
        from simple business websites to growing online stores, professional projects, and resource-intensive
        applications.</p>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="neumorphic p-8 flex flex-col items-start gap-4">
          <div
            class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white shadow-lg">
            <i class="fas fa-store text-xl"></i>
          </div>
          <h3 class="text-2xl font-bold font-poppins text-gray-900">Small Businesses</h3>
          <p class="text-neutral-500 font-medium">Give your business a dependable online presence with
            hosting suited to company websites, service pages, contact forms, and everyday business needs.
          </p>
        </div>

        <div class="neumorphic p-8 flex flex-col items-start gap-4">
          <div
            class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg">
            <i class="fas fa-shopping-cart text-xl"></i>
          </div>
          <h3 class="text-2xl font-bold font-poppins text-gray-900">Online Stores</h3>
          <p class="text-neutral-500 font-medium">Support ecommerce websites with hosting resources designed
            to handle product pages, customer visits, transactions, and the activity that comes with an
            online store.</p>
        </div>

        <div class="neumorphic p-8 flex flex-col items-start gap-4">
          <div
            class="w-14 h-14 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl flex items-center justify-center text-white shadow-lg">
            <i class="fas fa-pen-nib text-xl"></i>
          </div>
          <h3 class="text-2xl font-bold font-poppins text-gray-900">Bloggers &amp; Creators</h3>
          <p class="text-neutral-500 font-medium">Create a reliable home for blogs, portfolios, publications,
            and personal projects with hosting that gives content creators room to build their audience.</p>
        </div>

        <div class="neumorphic p-8 flex flex-col items-start gap-4">
          <div
            class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center text-white shadow-lg">
            <i class="fas fa-code text-xl"></i>
          </div>
          <h3 class="text-2xl font-bold font-poppins text-gray-900">Agencies &amp; Developers</h3>
          <p class="text-neutral-500 font-medium">Manage websites and client projects with flexible hosting
            options that provide the resources and control needed for development and ongoing maintenance.
          </p>
        </div>

        <div class="neumorphic p-8 flex flex-col items-start gap-4">
          <div
            class="w-14 h-14 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center text-white shadow-lg">
            <i class="fas fa-lightbulb text-xl"></i>
          </div>
          <h3 class="text-2xl font-bold font-poppins text-gray-900">Startups</h3>
          <p class="text-neutral-500 font-medium">Build your digital presence on hosting that can adapt as
            your website, applications, traffic, and business requirements begin to expand.</p>
        </div>

        <div class="neumorphic p-8 flex flex-col items-start gap-4">
          <div
            class="w-14 h-14 bg-gradient-to-br from-sky-500 to-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg">
            <i class="fas fa-chart-line text-xl"></i>
          </div>
          <h3 class="text-2xl font-bold font-poppins text-gray-900">Growing Websites</h3>
          <p class="text-neutral-500 font-medium">Move beyond basic hosting when your website needs
            additional resources, stronger performance, or greater control to support its next stage of
            growth.</p>
        </div>
      </div>
    </div>
  </section>
@include('partials.free-website-migration')

  <!-- 11. HOSTING FEATURE COMPARISON -->
  <style>
    .home-features { padding: 2rem 0 3rem; background: #fff; }
    .home-features-heading { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem; }
    .home-features-eyebrow { display: block; color: var(--color-primary); font-size: .6875rem; font-weight: 700; text-transform: uppercase; letter-spacing: .14em; margin-bottom: .75rem; }
    .home-features-heading h2 { margin: 0; color: #0f172a; font-size: clamp(1.875rem, 3vw, 2.75rem); font-weight: 800; line-height: 1.2; letter-spacing: -.035em; }
    .home-features-heading p { margin: 0; max-width: 600px; color: #64748b; font-size: .9375rem; line-height: 1.7; }
    .home-features-panel { border: 1px solid #e2e8f0; border-radius: 24px; overflow: hidden; box-shadow: 0 12px 36px rgba(15,23,42,.05); }
    .home-features-table { width: 100%; border-collapse: collapse; text-align: left; }
    .home-features-table thead th { padding: 1.25rem 1.5rem; font-size: .8125rem; font-weight: 600; color: #64748b; background: #f8fafc; }
    .home-features-table thead th:first-child { width: 30%; }
    .home-features-table thead th:nth-child(2) { width: 25%; }
    .home-features-table thead th:last-child { width: 45%; color: #fff; background: var(--color-primary); }
    .home-features-brand { display: flex; align-items: center; justify-content: space-between; gap: .5rem; color: #fff; font-size: 1.125rem; font-weight: 700; }
    .home-features-brand span { font-size: .625rem; font-weight: 600; border: 1px solid rgba(255,255,255,.4); border-radius: 999px; padding: .25rem .5rem; }
    .home-features-table tbody th, .home-features-table tbody td { padding: 1rem 1.5rem; border-top: 1px solid #edf2f7; font-size: .875rem; line-height: 1.5; vertical-align: middle; }
    .home-features-table tbody th { font-weight: 600; color: #1e293b; }
    .home-features-table tbody td { color: #64748b; }
    .home-features-table tbody td:last-child { color: #334155; background: #f5f9ff; }
    .home-feature-name { display: flex; align-items: center; gap: .75rem; }
    .home-feature-icon { display: grid; place-items: center; width: 34px; height: 34px; flex-shrink: 0; border-radius: 10px; color: var(--color-primary); background: #f1f5fc; }
    .home-feature-benefit { display: flex; align-items: center; gap: .625rem; }
    .home-feature-benefit > svg { color: var(--color-primary); flex-shrink: 0; }
    .home-features-table tbody tr:hover th, .home-features-table tbody tr:hover td:not(:last-child) { background: #fafcff; }
    @media (max-width: 767px) {
      .home-features-heading { display: block; } .home-features-heading p { max-width: none; margin-top: 1rem; }
      .home-features-table thead { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip-path: inset(50%); }
      .home-features-table, .home-features-table tbody { display: block; }
      .home-features-table tr { display: grid; grid-template-columns: 1fr; border-top: 1px solid #e2e8f0; padding: 1rem 1.25rem; }
      .home-features-table tr:first-child { border-top: 0; }
      .home-features-table tbody th, .home-features-table tbody td { display: block; padding: .375rem 0; border: 0; }
      .home-features-table tbody td:last-child { background: transparent; }
      .home-features-table tbody td::before { content: attr(data-label); display: block; color: #64748b; font-size: .625rem; letter-spacing: .06em; text-transform: uppercase; margin-bottom: .25rem; }
      .home-features-table tbody td:last-child::before { color: var(--color-primary); font-weight: 700; }
    }
  </style>
  <section class="home-features" aria-labelledby="home-features-title">
    <div class="container max-w-screen-xl mx-auto px-4">
      <div class="home-features-heading">
        <div><span class="home-features-eyebrow">The details that make a difference</span><h2 id="home-features-title" class="font-poppins">Hosting Features at a Glance</h2></div>
        <p>Compare the essentials for a faster, safer, and simpler hosting experience.</p>
      </div>
      <div class="home-features-panel">
        <table class="home-features-table">
          <thead><tr><th scope="col">Feature</th><th scope="col">Traditional Hosts</th><th scope="col"><div class="home-features-brand">CloudCareHost <span>Our advantage</span></div></th></tr></thead>
          <tbody>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M7 15h.01M11 15h6"/></svg></span>NVMe SSD Storage</span></th>
              <td data-label="Traditional Hosts">Standard SATA / SSD</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Fast NVMe storage for quicker data access.</span></td>
            </tr>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z"/></svg></span>LiteSpeed</span></th>
              <td data-label="Traditional Hosts">Apache / Nginx</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Efficient requests. Faster content delivery.</span></td>
            </tr>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></span>Free SSL</span></th>
              <td data-label="Traditional Hosts">Paid add-ons</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Encrypted connections with free SSL.</span></td>
            </tr>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11a9 9 0 1 1 2 7M3 4v7h7m2-4v5l3 2"/></svg></span>Daily Backup</span></th>
              <td data-label="Traditional Hosts">Weekly / manual</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Recent website copies, ready for recovery.</span></td>
            </tr>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-6"/></svg></span>Malware Protection</span></th>
              <td data-label="Traditional Hosts">Limited / optional</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Protection to detect and reduce common threats.</span></td>
            </tr>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16m-4-4 4 4-4 4M20 17H4m4-4-4 4 4 4"/></svg></span>Free Migration</span></th>
              <td data-label="Traditional Hosts">Time-consuming DIY</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Expert help to move your existing website.</span></td>
            </tr>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14v-3a8 8 0 0 1 16 0v3M20 17v1a3 3 0 0 1-3 3h-3"/><rect x="2" y="11" width="4" height="7" rx="2"/><rect x="18" y="11" width="4" height="7" rx="2"/></svg></span>24/7 Support</span></th>
              <td data-label="Traditional Hosts">Limited hours</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Technical help, whenever you need it.</span></td>
            </tr>
            <tr>
              <th scope="row"><span class="home-feature-name"><span class="home-feature-icon"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><path d="M17 14v7m-3-3h7"/></svg></span>One-Click Apps</span></th>
              <td data-label="Traditional Hosts">Manual setup</td>
              <td data-label="CloudCareHost"><span class="home-feature-benefit"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Deploy popular apps with a simpler setup.</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 12. TESTIMONIALS (Glassmorphic Marquee) -->
  @include('partials.customer-testimonials')

@include('partials.global-datacenters-contact', ['showDatacenters' => false])

  <!-- 15. NUMBERS THAT BUILD TRUST (Oversized typography) -->
  <section class="pt-2 pb-5 md:pt-4 md:pb-14 bg-white relative z-20">
    <div class="container max-w-screen-xl mx-auto px-4">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 font-poppins mb-4">Growing With Websites
          Around the World</h2>
        <p class="text-neutral-500 font-medium">Good hosting is measured by more than server specifications. It
          is about the websites hosted, customers supported, and trust built over time. Here are a few numbers
          that show the reach of CloudCareHost.</p>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-5 gap-8 divide-x divide-gray-200">
        <div class="text-center px-4">
          <div
            class="text-3xl md:text-5xl font-black text-black mb-2 font-poppins">
            5,000+</div>
          <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Websites
            Hosted</div>
          <p class="text-xs text-neutral-400 mt-2 hidden md:block">Thousands of websites rely on
            CloudCareHost to keep their online presence up and running.</p>
        </div>
        <div class="text-center px-4">
          <div
            class="text-3xl md:text-5xl font-black text-black mb-2 font-poppins">
            99.9%</div>
          <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Uptime</div>
          <p class="text-xs text-neutral-400 mt-2 hidden md:block">A strong uptime record helps businesses
            keep their websites available when customers come looking for them.</p>
        </div>
        <div class="text-center px-4">
          <div
            class="text-3xl md:text-5xl font-black text-black mb-2 font-poppins">
            24/7</div>
          <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Support</div>
          <p class="text-xs text-neutral-400 mt-2 hidden md:block">Hosting does not follow a 9-to-5 schedule,
            which is why technical assistance is available around the clock.</p>
        </div>
        <div class="text-center px-4">
          <div
            class="text-3xl md:text-5xl font-black text-black mb-2 font-poppins">
            15+</div>
          <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Hosting
            Solutions</div>
          <p class="text-xs text-neutral-400 mt-2 hidden md:block">From shared hosting to VPS, cloud,
            dedicated, and reseller solutions, customers have options for different website needs.</p>
        </div>
        <div class="text-center px-4 col-span-2 md:col-span-1">
          <div
            class="text-3xl md:text-5xl font-black text-black mb-2 font-poppins">
            10+</div>
          <div class="text-xs md:text-sm font-bold text-neutral-500 uppercase tracking-widest">Countries
            Served</div>
          <p class="text-xs text-neutral-400 mt-2 hidden md:block">CloudCareHost supports website owners and
            businesses across multiple countries, bringing its hosting services to a growing global
            audience.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 16. FAQ SECTION (Clean Minimalist Accordion) -->
  <section class="pt-4 pb-10 md:pt-6 md:pb-16 bg-white ">
    <div class="max-w-3xl mx-auto px-4">
      <div class="text-center mb-6 space-y-3">
        <h2 class="text-4xl font-extrabold text-gray-900 font-poppins">Frequently Asked Questions About
          CloudCareHost Hosting</h2>
      </div>

      <div class="space-y-2.5">
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
          <button class="faq-toggle w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none">
            <span class="font-bold text-gray-900 text-lg">Which hosting should I choose for my
              website?</span>
            <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
          </button>
          <div class="faq-content hidden px-5 pb-5 text-neutral-500 leading-relaxed font-medium">
            The right hosting depends on your website's size, traffic, technical requirements, and expected
            growth. Shared hosting suits smaller websites, while WordPress, VPS, cloud, and dedicated
            hosting provide different levels of performance, resources, and control.
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
          <button class="faq-toggle w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none">
            <span class="font-bold text-gray-900 text-lg">Does CloudCareHost provide free website
              migration?</span>
            <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
          </button>
          <div class="faq-content hidden px-5 pb-5 text-neutral-500 leading-relaxed font-medium">
            Yes, CloudCareHost offers free migration assistance for eligible websites. The migration team
            can help transfer your website and hosting data to CloudCareHost and check the setup before the
            final switch.
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
          <button class="faq-toggle w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none">
            <span class="font-bold text-gray-900 text-lg">Is SSL included with CloudCareHost
              hosting?</span>
            <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
          </button>
          <div class="faq-content hidden px-5 pb-5 text-neutral-500 leading-relaxed font-medium">
            Yes, SSL is included with eligible CloudCareHost hosting plans. An SSL certificate encrypts the
            connection between your website and visitors and enables HTTPS, helping protect information
            exchanged through your website.
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
          <button class="faq-toggle w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none">
            <span class="font-bold text-gray-900 text-lg">Can I upgrade my hosting plan later?</span>
            <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
          </button>
          <div class="faq-content hidden px-5 pb-5 text-neutral-500 leading-relaxed font-medium">
            Yes, you can upgrade your hosting as your website grows. Moving to a plan with more resources
            can provide additional capacity when your traffic, applications, storage requirements, or
            overall hosting needs increase.
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
          <button class="faq-toggle w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none">
            <span class="font-bold text-gray-900 text-lg">Do you support WordPress websites?</span>
            <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
          </button>
          <div class="faq-content hidden px-5 pb-5 text-neutral-500 leading-relaxed font-medium">
            Yes, CloudCareHost supports WordPress websites and offers WordPress hosting designed for users
            who want a hosting environment suited to running and managing WordPress.
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300">
          <button class="faq-toggle w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none">
            <span class="font-bold text-gray-900 text-lg">What is the difference between VPS and shared
              hosting?</span>
            <i class="fas fa-plus text-blue-600 transition-transform duration-300"></i>
          </button>
          <div class="faq-content hidden px-5 pb-5 text-neutral-500 leading-relaxed font-medium">
            Shared hosting places multiple websites on the same server environment, making it suitable for
            many smaller websites. VPS hosting provides dedicated portions of server resources and greater
            control, making it a better fit for websites with higher resource requirements or specific
            technical needs.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SCRIPTS -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {

      /*
       * ============================================================
       * HOMEPAGE PLAN RENDERING
       * ============================================================
       *
       * FRONTEND CHANGE:
       * The homepage keeps its existing visual design, but pricing
       * now comes from the normalized DB through:
       *
       * GET /api/plans?currency=INR
       *
       * No WHMCS request is made from the homepage.
       */

      const billingButtons =
        document.querySelectorAll('.billing-btn');

      const planGrid =
        document.getElementById('homepage-plan-grid');

      const apiUrl =
        '{{ url('/api/plans') }}';

      let currentPlans = @json($data ?? []);
      let currentBillingCycles = @json($billingCycles);

      let currentCurrency = @json(data_get($data->first(), 'currency') ?? ['code' => 'USD', 'symbol' => '$']);

      const longestAvailableCycle = cycles => cycles.reduce((longest, cycle) =>
        !longest || Number(cycle.months) > Number(longest.months) ? cycle : longest, null);
      let currentPeriod = longestAvailableCycle(currentBillingCycles)?.code || '';
      let customerSelectedPeriod = false;


      /*
       * ============================================================
       * BILLING TOGGLE
       * ============================================================
       */
      function setActiveBillingButton(period) {

        billingButtons.forEach(btn => {
          btn.setAttribute('aria-pressed', String(btn.dataset.period === period));

          if (btn.dataset.period === period) {

            btn.classList.add(
              'bg-primary-hover',
              'text-white'
            );

            btn.classList.remove(
              'bg-transparent',
              'text-gray-600',
              'text-neutral-500',
              'hover:text-gray-800',
              'bg-white',
              'text-gray-900',
              'shadow-sm'
            );

          } else {

            btn.classList.remove(
              'bg-primary-hover',
              'text-white',
              'bg-white',
              'text-gray-900',
              'shadow-sm'
            );

            btn.classList.add(
              'bg-transparent',
              'text-gray-600'
            );
          }
        });
      }


      function formatMoney(value) {

        if (
          value === null ||
          value === undefined ||
          value === '' ||
          Number.isNaN(Number(value))
        ) {
          return null;
        }

        return Number(value).toFixed(2);
      }


      function periodMonths(period) {
        const cycle = currentBillingCycles.find(
          item => item.code === period
        );

        return Number(cycle?.months) || 1;
      }


      function isAvailable(value) {

        return (
          value !== null &&
          value !== undefined &&
          value !== '' &&
          Number(value) >= 0
        );
      }


      /*
       * ============================================================
       * CREATE PLAN CARD HTML
       * ============================================================
       *
       * FRONTEND CHANGE:
       * This reproduces the existing card structure only from API data.
       * Existing classes/styles are intentionally retained.
       */
      function renderPlanCard(plan, index) {

        const prices =
          plan.prices || {};

        const discounts =
          plan.discounts || {};

        const saveLabels =
          plan.save_labels || {};

        const monthlyEquivalents =
          plan.monthly_equivalents || {};

        const standardPeriodPrices =
          plan.standard_period_prices || {};

        const features =
          Array.isArray(plan.features) ?
            plan.features : [];

        const monthly =
          isAvailable(prices.monthly) ?
            Number(prices.monthly) :
            null;

        const slug =
          plan.slug || '';

        // FRONTEND CHANGE: featured/badge state comes from the database/API, not card position.
        const mostPopular =
          Boolean(plan.is_featured);

        const badgeText =
          String(plan.badge_text || '');

        const scaleClass =
          mostPopular ?
            'mt-3 lg:mt-0' :
            '';

        const monthlyDisplay =
          monthly !== null ?
            formatMoney(monthly) :
            'N/A';

        const annualDiscount =
          Math.round(
            Number(
              discounts.annually || 0
            )
          );

        const productUrl =
          plan.product_url || '#';

        let featureHtml = '';

        features.forEach(feature => {

          const text =
            typeof feature === 'string' ?
              feature :
              feature.text;

          if (!text) {
            return;
          }

          featureHtml += `
        <li>
          <i class="fas fa-check text-green-500 mr-2"></i>
          ${escapeHtml(text)}
        </li>
      `;
        });


        /*
         * Pricing data is stored on the element so the existing
         * billing toggle can update the card without another API call.
         */
        return `
      <div class="plan-card flex flex-col relative h-full bg-white rounded-2xl p-6 shadow-md hover:shadow-xl border border-gray-100"
         data-plan="${escapeHtml(slug)}" style="background-color: #ffffff !important;">

        ${mostPopular && badgeText ? `
                  <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center">
                    <span class="bg-[#0EA5E9] text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">
                      ${escapeHtml(badgeText)}
                    </span>
                  </div>
                ` : ''}

        <h3 class="text-2xl font-bold text-gray-900 mb-2">
          ${escapeHtml(plan.name || '')}
        </h3>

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
               data-curr="${escapeHtml(currentCurrency.symbol || '')}">
              ${escapeHtml(currentCurrency.symbol || '')}${monthlyDisplay}
            </span><span class="plan-price-suffix">/mo</span>
        </div>

        <div class="discount-badge hidden">
          <span class="save-prefix">Save </span>
          <span class="discount-percent">${annualDiscount}</span>%
        </div>

        <p class="plan-total"
          data-monthly="Billed monthly"
          data-annually="${makeBilledText(prices.annually, 'billed yearly')}"
          data-biennially="${makeBilledText(prices.biennially, 'billed every 2 years')}"
          data-triennially="${makeBilledText(prices.triennially, 'billed every 3 years')}">
          Billed monthly
        </p>

        <div class="original-price"
           data-monthly=""
           data-annually="${makeOriginalText(standardPeriodPrices.annually)}"
           data-biennially="${makeOriginalText(standardPeriodPrices.biennially)}"
           data-triennially="${makeOriginalText(standardPeriodPrices.triennially)}">
        </div>

        <ul class="text-left space-y-4 mb-8 flex-1">
          ${featureHtml}
        </ul>

        <a href="${escapeAttribute(productUrl)}"
          class="plan-select-link w-full clay-btn py-4 text-white">
          Select Plan
        </a>

      </div>
    `;
      }


      function makeBilledText(
        total,
        suffix
      ) {

        if (!isAvailable(total)) {
          return 'Not available';
        }

        return `${escapeHtml(currentCurrency.symbol || '')}${formatMoney(total)} ${suffix}`;
      }


      function makeOriginalText(standardPeriodPrice) {

        if (!isAvailable(standardPeriodPrice)) {
          return '';
        }

        return `Originally ${escapeHtml(currentCurrency.symbol || '')}${formatMoney(standardPeriodPrice)}`;
      }


      /*
       * Simple HTML escaping for data received from our API.
       */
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


      /*
       * ============================================================
       * UPDATE CURRENT BILLING PERIOD
       * ============================================================
       */
      function updatePrices(period) {

        // Initial normalized data is server-rendered; API responses refresh it.
        if (currentPlans.length === 0) {
          return;
        }

        currentPeriod = period;

        setActiveBillingButton(period);

        document.querySelectorAll('.plan-card')
          .forEach(card => {

            const priceElement =
              card.querySelector('.plan-price');

            const totalElement =
              card.querySelector('.plan-total');

            const originalPriceElement =
              card.querySelector('.original-price');

            const discountBadge =
              card.querySelector('.discount-badge');

            if (
              !priceElement ||
              !totalElement ||
              !originalPriceElement
            ) {
              return;
            }

            const plan = currentPlans.find(item => String(item.slug) === String(card.dataset.plan));
            const periodPrice = parseFloat(plan?.prices?.[period]);
            const effectiveMonthly = parseFloat(plan?.monthly_equivalents?.[period]
              ?? (periodPrice / periodMonths(period)));
            const standardPeriodPrice = parseFloat(plan?.standard_period_prices?.[period]);
            const discountValue = parseFloat(plan?.discounts?.[period]);
            const saveLabel = plan?.save_labels?.[period] || '';

            /*
             * FRONTEND CHANGE:
             * Billing-cycle savings and equivalent prices are already
             * calculated in the backend sync. The browser only formats
             * and displays those stored values.
             */
            if (
              Number.isNaN(periodPrice) ||
              periodPrice < 0 ||
              Number.isNaN(effectiveMonthly)
            ) {

              priceElement.textContent =
                `${currentCurrency.symbol || ''}N/A`;

              totalElement.textContent =
                'Not available';

              originalPriceElement.textContent =
                '';

              if (discountBadge) {
                discountBadge.classList.add('hidden');
              }

              return;
            }

            priceElement.textContent =
              `${currentCurrency.symbol || ''}${effectiveMonthly.toFixed(2)}`;

            totalElement.textContent = period === 'monthly'
              ? 'Billed monthly'
              : `${currentCurrency.symbol || ''}${periodPrice.toFixed(2)} billed every ${periodMonths(period)} months`;

            originalPriceElement.textContent =
              period === 'monthly' || Number.isNaN(standardPeriodPrice) ?
                '' :
                `Originally ${currentCurrency.symbol || ''}${standardPeriodPrice.toFixed(2)}`;

            if (discountBadge) {
              if (
                period !== 'monthly' &&
                !Number.isNaN(discountValue) &&
                discountValue > 0
              ) {
                const discountPercentElement =
                  discountBadge.querySelector('.discount-percent');

                if (discountPercentElement) {
                  const raw = String(saveLabel || discountValue)
                    .replace(/^Save\s+/i, '')
                    .replace(/%$/, '')
                    .trim();
                  const n = Number(raw);
                  discountPercentElement.textContent =
                    Number.isFinite(n) && n > 0
                      ? String(Math.round(n))
                      : String(Math.round(discountValue));
                }

                const savePrefixElement =
                  discountBadge.querySelector('.save-prefix');

                if (savePrefixElement) {
                  savePrefixElement.textContent = 'Save ';
                }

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


      /*
       * ============================================================
       * RENDER PLANS FROM API
       * ============================================================
       */
      function renderPlans(response) {

        if (
          !response ||
          !Array.isArray(response.plans)
        ) {
          throw new Error(
            'Invalid plan API response'
          );
        }

        currentPlans =
          response.plans;

        currentBillingCycles = Array.isArray(response.billing_cycles)
          ? response.billing_cycles
          : currentBillingCycles;

        if (!customerSelectedPeriod || !currentBillingCycles.some(cycle => cycle.code === currentPeriod)) {
          currentPeriod = longestAvailableCycle(currentBillingCycles)?.code || '';
        }

        billingButtons.forEach(button => {
          const available = currentBillingCycles.find(cycle => cycle.code === button.dataset.period);
          button.classList.toggle('hidden', !available);
          if (available) button.dataset.months = available.months;
        });

        currentCurrency = {
          code: response.currency?.code ||
            'USD',

          symbol: response.currency?.symbol ||
            '$'
        };


        /*
         * FRONTEND CHANGE:
         * Update billing save labels for the selected currency,
         * always as whole-number percentages.
         */
        const roundSave = (value) => {
          const n = Number(
            String(value ?? '')
              .replace(/^Save\s+/i, '')
              .replace(/%$/, '')
              .trim()
          );
          return Number.isFinite(n) && n > 0 ? Math.round(n) : 0;
        };

        const updateSaveLabel = (period, value) => {
          const wrap = document.querySelector(
            `.billing-save-label[data-save-period="${period}"]`
          );
          if (!wrap) return;
          const rounded = roundSave(value);
          wrap.textContent = rounded > 0 ? `Save ${rounded}%` : '';
          wrap.classList.toggle('is-blank', rounded <= 0);
        };

        if (currentPlans.length > 0) {
          currentBillingCycles.forEach(cycle => {
            const applicablePlan = currentPlans.find(plan =>
              isAvailable(plan?.prices?.[cycle.code])
            );

            updateSaveLabel(
              cycle.code,
              applicablePlan?.save_labels?.[cycle.code]
              || applicablePlan?.discounts?.[cycle.code]
            );
          });
        }


        if (!planGrid) {
          return;
        }


        planGrid.innerHTML =
          currentPlans
            .map(
              (plan, index) =>
                renderPlanCard(
                  plan,
                  index
                )
            )
            .join('');


        /*
         * Default to the longest available billing cycle.
         */
        if (currentPeriod) updatePrices(currentPeriod);
      }


      /*
       * ============================================================
       * FETCH PLANS
       * ============================================================
       */
      async function loadPlans(currencyCode) {

        const code =
          String(
            currencyCode || 'USD'
          ).toUpperCase();

        try {

          /*
           * FRONTEND CHANGE:
           * Currency is supplied by localStorage.
           * PlanController reads the local DB only.
           */
          const response =
            await fetch(
              `${apiUrl}?currency=${encodeURIComponent(code)}`, {
              headers: {
                'Accept': 'application/json'
              }
            }
            );

          if (!response.ok) {
            throw new Error(
              `Plan API returned ${response.status}`
            );
          }

          const data =
            await response.json();

          renderPlans(data);

        } catch (error) {

          console.error(
            'Unable to load plans for currency:',
            code,
            error
          );

          /*
           * Keep the existing server-rendered cards visible
           * instead of replacing them with broken/empty markup.
           *
           * We only reset the local billing interaction.
           */
          if (currentPeriod) updatePrices(currentPeriod);
        }
      }


      /*
       * ============================================================
       * CURRENCY READY
       * ============================================================
       *
       * FRONTEND CHANGE:
       * navigation.blade.php exposes cchCurrencyReady.
       *
       * It resolves to:
       *   saved localStorage currency
       * OR
       *   countries.dev detected currency
       * OR
       *   USD fallback
       *
       * Therefore homepage and navigation use the same currency
       * decision and countries.dev is not called twice.
       */
      function initializeHomepageCurrency() {

        if (
          window.cchCurrencyReady &&
          typeof window.cchCurrencyReady.then ===
          'function'
        ) {

          window.cchCurrencyReady
            .then(code => {

              loadPlans(
                code ||
                localStorage.getItem(
                  'cch_currency'
                ) ||
                'USD'
              );
            })
            .catch(() => {

              loadPlans(
                localStorage.getItem(
                  'cch_currency'
                ) ||
                'USD'
              );
            });

          return;
        }


        /*
         * Safe fallback if the navigation script has not exposed
         * the promise for some reason.
         */
        const storedCurrency =
          localStorage.getItem(
            'cch_currency'
          );

        if (storedCurrency) {

          loadPlans(storedCurrency);

        } else {

          /*
           * Wait briefly for the navigation's currency detection.
           */
          setTimeout(() => {

            loadPlans(
              localStorage.getItem(
                'cch_currency'
              ) ||
              'USD'
            );

          }, 250);
        }
      }


      /*
       * Billing buttons stay exactly where they were visually.
       */
      billingButtons.forEach(button => {

        button.addEventListener(
          'click',
          function () {
            if (!currentBillingCycles.some(cycle => cycle.code === this.dataset.period)) return;
            customerSelectedPeriod = true;
            updatePrices(
              this.dataset.period
            );
          }
        );
      });


      if (currentPeriod) updatePrices(currentPeriod);


      /*
       * Start currency-aware homepage rendering.
       */
      initializeHomepageCurrency();


      /*
       * ============================================================
       * FAQ TOGGLE LOGIC
       * ============================================================
       */
      document.querySelectorAll('.faq-toggle')
        .forEach(btn => {

          btn.addEventListener(
            'click',
            () => {

              const content =
                btn.nextElementSibling;

              const icon =
                btn.querySelector('i');


              /*
               * Close all other FAQs.
               */
              document
                .querySelectorAll(
                  '.faq-content'
                )
                .forEach(c => {

                  if (c !== content) {
                    c.classList.add(
                      'hidden'
                    );
                  }
                });


              document
                .querySelectorAll(
                  '.faq-toggle i'
                )
                .forEach(i => {

                  if (i !== icon) {

                    i.classList.add(
                      'fa-plus'
                    );

                    i.classList.remove(
                      'fa-minus',
                      'rotate-180'
                    );
                  }
                });


              /*
               * Toggle current FAQ.
               */
              content.classList.toggle(
                'hidden'
              );


              if (
                content.classList.contains(
                  'hidden'
                )
              ) {

                icon.classList.add(
                  'fa-plus'
                );

                icon.classList.remove(
                  'fa-minus',
                  'rotate-180'
                );

              } else {

                icon.classList.remove(
                  'fa-plus'
                );

                icon.classList.add(
                  'fa-minus',
                  'rotate-180'
                );
              }
            }
          );
        });

    });
  </script>

</x-user-layout>
