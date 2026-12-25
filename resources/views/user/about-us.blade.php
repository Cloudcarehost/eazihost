<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'About Us - EaziHost')
@section('meta_description', 'Learn more about EaziHost – our mission, vision, and how we deliver secure, affordable, and reliable hosting solutions.')
@section('meta_keywords', 'about EaziHost, web hosting company, hosting services, secure hosting')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-8 pb-12 md:pt-12 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            About EaziHost
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Hosting Built Around Your <span class="ho-ai-gradient-strong font-bold">Digital Journey</span>
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            At EaziHost, our focus is simple: deliver dependable, fast, and secure web hosting backed by transparent pricing and real human support when it counts.
          </p>

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="{{ route('hosting.index') }}" class="ho-btn-lime">Explore Hosting Plans</a>
            <a href="{{ route('contact') }}" class="ho-btn-ghost">Talk to Our Team</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-[#f5f3ec] border border-[rgba(32,32,32,0.06)] p-3 sm:p-5 shadow-[0_24px_80px_rgba(0,0,0,0.06)]">
            <img src="{{ asset('images/home/eh-hero-laptop-light.jpg') }}" alt="EaziHost global infrastructure and hosting servers" class="w-full h-auto rounded-2xl object-cover" loading="eager" />
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 2. MISSION & TECHNOLOGY --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 lg:grid-cols-2 gap-8">
      <div class="ho-bento-blue p-8 sm:p-10 flex flex-col justify-between">
        <div>
          <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Technology &amp; Support</span>
          <h2 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Technology You Can Rely On. Support You Can Count On.</h2>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed">We combine NVMe SSD infrastructure, proactive threat mitigation, and multi-location data centers with knowledgeable engineers available 24/7.</p>
        </div>
        <div class="mt-6 rounded-2xl bg-[#0a0a0a] p-6 flex items-center justify-center border border-white/10">
          <img src="{{ asset('images/home/ho-network-globe.jpg') }}" alt="EaziHost Global Data Centers" class="w-full max-w-[300px] h-auto rounded-full" loading="lazy" />
        </div>
      </div>

      <div class="bg-white rounded-3xl p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
        <div>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Our Mission</span>
          <h2 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-3">Empowering Ideas to Grow Without Limits</h2>
          <p class="text-sm sm:text-base text-[#555555] leading-relaxed mb-6">Whether you are launching your very first blog, growing an ecommerce store, or scaling SaaS servers, EaziHost removes infrastructure headaches so creators and businesses can ship faster.</p>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div class="bg-[#f7f7f7] rounded-2xl p-5"><div class="text-2xl font-bold text-[#262626]">99.9%</div><div class="text-xs text-[#555555]">Uptime commitment</div></div>
          <div class="bg-[#f7f7f7] rounded-2xl p-5"><div class="text-2xl font-bold text-[#262626]">24/7</div><div class="text-xs text-[#555555]">Direct human engineers</div></div>
          <div class="bg-[#f7f7f7] rounded-2xl p-5"><div class="text-2xl font-bold text-[#262626]">Free</div><div class="text-xs text-[#555555]">SSL &amp; guided migrations</div></div>
          <div class="bg-[#f7f7f7] rounded-2xl p-5"><div class="text-2xl font-bold text-[#262626]">NVMe</div><div class="text-xs text-[#555555]">Enterprise flash storage</div></div>
        </div>
      </div>
    </div>
  </section>

  {{-- 3. WHAT DO YOU GET & CORE VALUES --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">
      <div class="max-w-3xl">
        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Core Principles</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium mb-3">What Do You Get With EaziHost?</h2>
        <p class="text-base text-neutral-300">Hosting built to keep up with you, anchored by six core values we live by every day.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach([
          ['24/7 Expert Human Support', 'Direct troubleshooting from trained hosting specialists without scripted queues.'],
          ['Reliable Uptime', 'Redundant hardware, power, and proactive node monitoring keeping websites online.'],
          ['Fast Hosting Infrastructure', 'NVMe SSD arrays and modern web server tuning for crisp responsiveness.'],
          ['Security Built In', 'Free SSL certificates, malware screening, WAF filtering, and regular backups.'],
          ['Hassle-Free Migration', 'Zero-downtime site, database, and email transfers handled by our team.'],
          ['Transparent Pricing', 'Clear renewal expectations and honest specifications with zero guesswork.']
        ] as $item)
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-7">
          <div class="w-9 h-9 rounded-xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-4 font-bold"><i class="fas fa-check text-xs"></i></div>
          <h3 class="text-lg font-medium mb-2">{{ $item[0] }}</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $item[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 4. THE CORE VALUES WE LIVE BY --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">The Core Values We Live By</h2>
        <p class="text-base text-[#555555]">Here when you build. Ready when you grow.</p>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach([
          ['Customer First', 'Every infrastructure decision starts with user outcomes.'],
          ['Reliability', 'Dependable servers built for everyday stability.'],
          ['Integrity', 'Straightforward terms with no hidden traps.'],
          ['Innovation', 'Modern stacks, NVMe hardware, and AI-ready workflows.'],
          ['Teamwork', 'Collaborative engineers caring for every ticket.'],
          ['Care', 'EaziHost means treating your website like our own.']
        ] as $val)
        <div class="bg-[#f7f7f7] rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
          <h3 class="text-base font-bold text-[#262626] mb-2">{{ $val[0] }}</h3>
          <p class="text-xs text-[#555555] leading-relaxed">{{ $val[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 5. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="about-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge"><span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span><span>OUR COMMITMENT</span></div>
        <h2 id="about-launch-cta-heading">Build With Confidence. Grow With EaziHost.</h2>
        <p class="launch-cta__subtitle">Reliable shared, WordPress, VPS, and dedicated server infrastructure backed 24/7.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('hosting.index') }}"><span>Explore Hosting Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('contact') }}"><span>Contact Us</span><span class="launch-cta__arrow">&rarr;</span></a>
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
  "@@type": "Organization",
  "name": "EaziHost",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('images/eazihost-logo.svg') }}",
  "description": "EaziHost provides fast, secure, and scalable hosting solutions for individuals, developers, and businesses.",
  "contactPoint": {
    "@@type": "ContactPoint",
    "telephone": "+91 8788217891",
    "contactType": "customer support"
  }
}
</script>
@endpush
</x-user-layout>
