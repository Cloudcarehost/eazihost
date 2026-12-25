<x-hosting-layout title="Cloud Hosting | Scalable High-Availability Infrastructure" description="Deploy scalable cloud hosting with NVMe SSD storage, isolated compute, automatic failover, free SSL, and 24/7 engineering support.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Cloud Hosting | Fast, Scalable & High Availability')
@section('meta_description', 'Scale your websites and applications effortlessly with high-availability EaziHost cloud hosting built on NVMe infrastructure.')

<div class="ho-page bg-white text-[#262626]">

  <section class="pt-8 pb-12 md:pt-12 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            Cloud Infrastructure
          </span>
          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Scalable <span class="ho-ai-gradient-strong font-bold">Cloud Hosting</span> Built for Reliability
          </h1>
          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Run websites, SaaS apps, and demanding ecommerce workloads on redundant NVMe infrastructure with instant scaling, dedicated resources, and 24/7 technical support.
          </p>
          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="{{ route('hosting.vps') }}" class="ho-btn-lime">Explore Cloud VPS Plans</a>
            <a href="{{ route('hosting.dedicated') }}" class="ho-btn-ghost">Dedicated Servers</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-[#0a0a0a] border border-white/10 p-4 shadow-[0_24px_80px_rgba(0,0,0,0.08)]">
            <img src="{{ asset('images/home/eh-server-dark.jpg') }}" alt="EaziHost scalable cloud infrastructure" class="w-full h-auto rounded-2xl object-cover" loading="eager" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)]">
        <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-4"><i class="fas fa-bolt"></i></div>
        <h2 class="text-xl font-bold mb-2">Instant Vertical Scaling</h2>
        <p class="text-sm text-[#555555] leading-relaxed">Scale CPU, RAM, and NVMe capacity seamlessly as traffic and compute demands grow.</p>
      </div>
      <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)]">
        <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-4"><i class="fas fa-shield-alt"></i></div>
        <h2 class="text-xl font-bold mb-2">Isolated Environments</h2>
        <p class="text-sm text-[#555555] leading-relaxed">Guaranteed compute slices with DDoS protection, WAF rules, and daily snapshot backups.</p>
      </div>
      <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)]">
        <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-4"><i class="fas fa-globe"></i></div>
        <h2 class="text-xl font-bold mb-2">Global Data Centers</h2>
        <p class="text-sm text-[#555555] leading-relaxed">Deploy closer to audiences in New York, London, Singapore, and Mumbai for low latency.</p>
      </div>
    </div>
  </section>

  <section class="launch-cta" aria-labelledby="cloud-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge"><span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span><span>EAZIHOST PLATFORM</span></div>
        <h2 id="cloud-launch-cta-heading">Deploy Cloud Compute With Zero Bottlenecks</h2>
        <p class="launch-cta__subtitle">Pick a Managed VPS or Bare-Metal Dedicated server backed by 24/7 systems engineers.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.dedicated') }}"><span>Dedicated Servers</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('contact') }}"><span>Custom Architecture</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>
</x-hosting-layout>
