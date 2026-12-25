<x-hosting-layout>
  <!-- cch-page-presentation:v2 -->
  @section('title', 'Hosting Plan Comparison | EaziHost')
  @section('meta_title', 'Hosting Plan Comparison | EaziHost')
  @section('meta_description', 'Browse EaziHost hosting options and choose a plan for your website.')
  @section('meta_robots', 'noindex, nofollow, noarchive')

  <div class="ho-page bg-white text-[#262626]">
    <section class="pt-10 pb-16 lg:py-24">
      <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
        <div class="text-center max-w-3xl mx-auto mb-12">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Platform Matrix</span>
          <h1 class="text-3xl md:text-5xl font-medium text-[#262626] mb-4">Compare EaziHost Plans</h1>
          <p class="text-base sm:text-lg text-[#555555]">Pick the hosting environment that best fits your website, ecommerce store, application, or client business.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto mb-12">
          @foreach([
            ['Shared Web Hosting', 'Best for personal sites, blogs, portfolios, and small businesses.', route('hosting.shared'), 'Explore Shared'],
            ['Managed WordPress', 'Tuned stack with LiteSpeed caching, auto updates & daily backups.', route('hosting.wordpress'), 'Explore WordPress'],
            ['WooCommerce Hosting', 'Optimized databases and PHP power for high-converting stores.', route('hosting.woocommerce'), 'Explore WooCommerce'],
            ['Managed VPS Hosting', 'Dedicated KVM CPU & RAM with full root access and isolation.', route('hosting.vps'), 'Explore VPS'],
            ['Dedicated Servers', 'Single-tenant bare-metal Xeon & EPYC power with ECC RAM.', route('hosting.dedicated'), 'Explore Dedicated'],
            ['White-Label Reseller', 'WHM & client cPanel accounts to sell under your own brand.', route('hosting.reseller'), 'Explore Reseller']
          ] as $item)
          <div class="bg-[#f7f7f7] rounded-3xl p-8 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
            <div>
              <h2 class="text-xl font-bold text-[#262626] mb-2">{{ $item[0] }}</h2>
              <p class="text-sm text-[#555555] leading-relaxed mb-6">{{ $item[1] }}</p>
            </div>
            <a href="{{ $item[2] }}" class="ho-btn-lime w-fit">{{ $item[3] }}</a>
          </div>
          @endforeach
        </div>
      </div>
    </section>

    <section class="launch-cta" aria-labelledby="compare-launch-cta-heading">
      <div class="launch-cta__colors" aria-hidden="true"></div>
      <div class="launch-cta__inner">
        <div class="launch-cta__copy">
          <div class="launch-cta__badge">
            <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
            <span>NEED HELP CHOOSING?</span>
          </div>
          <h2 id="compare-launch-cta-heading">Not Sure Which Plan Fits Best?</h2>
          <p class="launch-cta__subtitle">Talk to our engineering and sales team anytime for a tailored recommendation.</p>
        </div>
        <div class="launch-cta__services">
          <div class="launch-cta__links">
            <div class="launch-cta__row">
              <a href="{{ route('contact') }}"><span>Contact Sales</span><span class="launch-cta__arrow">&rarr;</span></a>
              <a href="{{ route('hosting.index') }}"><span>Browse All Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</x-hosting-layout>
