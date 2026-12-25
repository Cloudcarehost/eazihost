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

<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'Buy SSL Certificate | Secure Your Website with HTTPS - EaziHost')
@section('meta_description', 'Protect your website data, enable HTTPS, and give visitors confidence with SSL certificates from EaziHost.')
@section('meta_keywords', 'buy ssl certificate, website ssl security, ssl for website, https ssl certificate, affordable ssl certificates, wildcard ssl, trusted ssl provider')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            Secure Your Website
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            SSL Certificates for <span class="ho-ai-gradient-strong font-bold">Secure HTTPS</span> Websites
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Protect logins, checkout data, and form submissions with trusted TLS/SSL encryption that removes browser security warnings and builds instant visitor trust.
          </p>

          <ul class="grid grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-lock text-[#3e6b03]"></i><span>Strong 256-Bit Encryption</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check-circle text-[#3e6b03]"></i><span>HTTPS Security Lock</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-bolt text-[#3e6b03]"></i><span>Easy Guided Installation</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-headset text-[#3e6b03]"></i><span>24/7 Expert Support</span></li>
          </ul>

          @if($startingPrice !== null)
          <div data-hosting-starting-price="true" class="flex flex-wrap items-center gap-x-3 gap-y-2 pt-1">
            <span class="text-sm font-medium text-[#555555]">Starting from</span>
            <div class="hero-price-container flex items-baseline gap-0.5">
              <span class="hero-currency text-2xl sm:text-3xl font-bold text-[#262626]">{!! $currencyPrefix !!}</span><span class="hero-price text-2xl sm:text-3xl font-bold text-[#262626]" data-starting-price-amount>{{ number_format($startingPrice, 2) }}</span><span class="text-sm font-medium text-[#555555]">/mo</span>
            </div>
            <div class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }}" data-starting-price-saving>
              Save <span class="hero-discount-percent">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%
            </div>
          </div>
          @endif

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="#plans-section" class="ho-btn-lime">Choose SSL Certificate</a>
            <a href="#ssl-types" class="ho-btn-ghost">Compare SSL Types</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)]">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                HTTPS + TLS 1.3 Verified
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                DV · OV · EV · Wildcard
              </div>
            </div>
            <div class="bg-white/90 rounded-2xl p-2 sm:p-3 border border-[rgba(32,32,32,0.06)]">
              <img src="{{ asset('images/home/ho-bento-protection.jpg') }}"
                   alt="EaziHost SSL certificates protecting websites with HTTPS encryption"
                   class="w-full h-auto rounded-xl object-cover" loading="eager" decoding="async" fetchpriority="high" />
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- 2. PLANS & PRICING SECTION --}}
  <section id="plans-section" class="ho-plans-section py-16 lg:py-24 bg-[#f7f7f7]">
    <div id="plansData" class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">SSL Certificates</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Choose the Right SSL Certificate</h2>
        <p class="text-base sm:text-lg text-[#555555]">Pick the certificate matched to your domain structure, validation level, and security goals.</p>
      </div>

      <div id="plans" class="flex justify-center mb-12">
        <div class="billing-toggle-dark flex flex-wrap justify-center p-1.5 gap-1.5 max-w-full">
          @include('components.billing-cycle-buttons', ['billingCycles' => $billingCycles ?? collect(), 'defaultBillingCycle' => $defaultBillingCycle ?? null])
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
          <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="plan-select-link w-full inline-flex items-center justify-center">Select Certificate</a>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 3. BENTO: WHAT IS SSL & WHICH TYPE FITS YOU --}}
  <section id="ssl-types" class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-[#f7f7f7] rounded-[32px] p-8 sm:p-12 border border-[rgba(32,32,32,0.06)]">
        <div class="lg:col-span-6">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Encrypted Connections</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-4">What Is an SSL Certificate?</h2>
          <p class="text-base text-[#555555] leading-relaxed mb-6">An SSL certificate enables HTTPS and creates an encrypted TLS tunnel between a visitor&apos;s browser and your web server—preventing tampering and safeguarding logins, checkout forms, and customer details.</p>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-medium text-[#262626]">
            <div class="bg-white rounded-xl p-3.5"><i class="fas fa-check text-[#3e6b03] mr-2"></i>Protects Data in Transit</div>
            <div class="bg-white rounded-xl p-3.5"><i class="fas fa-check text-[#3e6b03] mr-2"></i>Enables HTTPS Padlock</div>
            <div class="bg-white rounded-xl p-3.5"><i class="fas fa-check text-[#3e6b03] mr-2"></i>Supports Search Trust</div>
            <div class="bg-white rounded-xl p-3.5"><i class="fas fa-check text-[#3e6b03] mr-2"></i>Prevents Browser Warnings</div>
          </div>
        </div>
        <div class="lg:col-span-6 flex justify-center">
          <img src="{{ asset('images/home/ho-bento-protection.jpg') }}" alt="Encrypted HTTPS TLS connection flow" class="w-full max-w-[460px] rounded-2xl shadow-lg object-cover" loading="lazy" />
        </div>
      </div>

      {{-- Types of SSL Certificates --}}
      <div>
        <div class="text-center max-w-3xl mx-auto mb-10">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Types of SSL Certificates</h2>
          <p class="text-base text-[#555555]">Select validation scope and domain coverage based on how your website operates.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
          @foreach([
            ['Domain Validated (DV)', 'Fast issuance verifying domain ownership—ideal for blogs and small business sites.'],
            ['Organization Validated (OV)', 'Verifies business identity details alongside domain control for added assurance.'],
            ['Extended Validation (EV)', 'Highest validation tier built for ecommerce and high-trust financial portals.'],
            ['Wildcard SSL', 'Covers your primary domain plus unlimited first-level subdomains under one cert.'],
            ['Multi-Domain (SAN) SSL', 'Secures multiple separate domains cleanly under one centralized certificate.']
          ] as $type)
          <div class="bg-[#f7f7f7] rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
            <h3 class="text-base font-bold text-[#262626] mb-2">{{ $type[0] }}</h3>
            <p class="text-xs text-[#555555] leading-relaxed">{{ $type[1] }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 4. DARK SHOWCASE: HOW SSL WORKS (4 STEPS) --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-10">
      <div class="max-w-2xl">
        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">TLS Handshake</span>
        <h2 class="text-3xl md:text-4xl font-medium mb-3">How Does an SSL Certificate Work?</h2>
        <p class="text-base text-neutral-300">Modern TLS completes cryptographic verification in milliseconds before page assets transmit.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
          ['01', 'Visitor Opens Website', 'Browser requests a secure HTTPS connection to your server.'],
          ['02', 'Server Presents Certificate', 'Your server sends the SSL certificate and public key cleanly.'],
          ['03', 'Session Keys Exchanged', 'Browser verifies trust authority and creates an encrypted TLS session.'],
          ['04', 'Data Transmitted Safely', 'All forms, cookies, and checkouts flow over encrypted channels.']
        ] as $step)
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
          <span class="inline-block px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-4">{{ $step[0] }}</span>
          <h3 class="text-lg font-medium mb-2">{{ $step[1] }}</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $step[2] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 5. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions About SSL</h2>
          <p class="text-base text-[#555555] mb-6">Need help installing or validating your certificate? Our team is available 24/7.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Request Installation Help</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['Why Do I Need an SSL Certificate?', 'An SSL certificate enables HTTPS and encrypts data exchanged between a visitor\'s browser and your website, protecting logins and form submissions while building trust.'],
            ['Does SSL Make My Website HTTPS?', 'Yes. An SSL certificate allows a website to serve pages over HTTPS by establishing an encrypted TLS connection.'],
            ['Which SSL Certificate Is Best for My Website?', 'Single-Domain SSL suits one domain, Wildcard SSL covers a domain plus all subdomains, and Multi-Domain SSL secures multiple separate domains.'],
            ['What Is a Wildcard SSL Certificate?', 'A Wildcard SSL certificate protects one primary domain (*.yourdomain.com) along with all its subdomains under a single certificate.'],
            ['Can One SSL Certificate Protect Multiple Domains?', 'Yes. Multi-Domain (SAN) SSL certificates can secure multiple domain names cleanly under one certificate.'],
            ['How Do I Install an SSL Certificate?', 'Order the certificate, complete domain or organization validation, provide your CSR if required, and install via your control panel—or let EaziHost support assist you.']
          ] as $faq)
          <div class="bg-white rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-[#fcfcfc] transition-colors">
              <span class="pr-6 text-base">{{ $faq[0] }}</span>
              <i class="fas fa-plus text-xs text-[#262626] shrink-0 transition-transform duration-200"></i>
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

  {{-- 6. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="ssl-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>WEBSITE SECURITY &amp; TRUST</span>
        </div>
        <h2 id="ssl-launch-cta-heading">Encrypt Your Website with HTTPS Today</h2>
        <p class="launch-cta__subtitle">Explore SSL options or protect every site hosted on EaziHost infrastructure.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plans-section"><span>SSL Certificates</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('backups-security') }}"><span>Backups &amp; Security</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('domain-name') }}"><span>Domains</span><span class="launch-cta__arrow">&rarr;</span></a>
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
    { "@@type": "Question", "name": "Why Do I Need an SSL Certificate?", "acceptedAnswer": { "@@type": "Answer", "text": "An SSL certificate enables HTTPS and encrypts data exchanged between a visitor’s browser and your website." } },
    { "@@type": "Question", "name": "Does SSL Make My Website HTTPS?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. An SSL certificate allows a website to use HTTPS by establishing a secure TLS connection." } },
    { "@@type": "Question", "name": "Which SSL Certificate Is Best for My Website?", "acceptedAnswer": { "@@type": "Answer", "text": "Single-Domain SSL suits one domain, Wildcard SSL covers a domain and subdomains, and Multi-Domain SSL protects multiple domain names." } },
    { "@@type": "Question", "name": "What Is a Wildcard SSL Certificate?", "acceptedAnswer": { "@@type": "Answer", "text": "A Wildcard SSL certificate secures a primary domain and its subdomains with one certificate." } },
    { "@@type": "Question", "name": "Can One SSL Certificate Protect Multiple Domains?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes. A Multi-Domain SSL certificate can protect multiple domain names under one certificate." } },
    { "@@type": "Question", "name": "How Do I Install an SSL Certificate?", "acceptedAnswer": { "@@type": "Answer", "text": "Purchase the certificate, complete domain validation, install it on the server, and configure HTTPS." } }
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
            const badge = card.querySelector('.discount-badge');
            const pct = card.querySelector('.discount-percent');
            if (!periodPriceStr || periodPriceStr === '' || periodPriceStr === '0') {
                priceEl.textContent = 'N/A';
                if (descEl) descEl.textContent = 'Not offered';
                if (origEl) origEl.classList.add('hidden');
                if (badge) badge.classList.add('hidden');
                return;
            }
            const periodPrice = parseFloat(periodPriceStr);
            const curr = priceEl.dataset.curr || '$';
            const activeBtn = Array.from(billingButtons).find(b => b.dataset.period === period);
            const months = period === 'monthly' ? 1 : (Number(activeBtn?.dataset.months) || 1);
            const displayPrice = period === 'monthly' ? monthlyPrice : periodPrice / months;
            priceEl.textContent = curr + displayPrice.toFixed(2);
            if (descEl) descEl.textContent = period === 'monthly' ? 'Billed monthly' : `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;
            const normalTotal = monthlyPrice * months;
            const savings = normalTotal > 0 ? ((normalTotal - periodPrice) / normalTotal) * 100 : 0;
            if (period !== 'monthly' && savings > 0.01) {
                if (origEl) { origEl.textContent = `${curr}${normalTotal.toFixed(2)}`; origEl.classList.remove('hidden'); }
                if (pct) pct.textContent = Math.round(savings);
                if (badge) badge.classList.remove('hidden');
            } else {
                if (origEl) origEl.classList.add('hidden');
                if (badge) badge.classList.add('hidden');
            }
        });
    }

    billingButtons.forEach(btn => btn.addEventListener('click', () => updatePrices(btn.dataset.period)));
    const defaultBtn = document.querySelector('[data-default-billing-cycle="true"]') || billingButtons[0];
    if (defaultBtn) updatePrices(defaultBtn.dataset.period);
});
</script>
@include('hosting.partials.collection-plans', ['collectionSlug' => $collectionSlug ?? 'ssl', 'billingCycles' => $billingCycles ?? collect()])
</x-user-layout>
