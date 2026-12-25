<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'Website Sitemap | EaziHost')
@section('meta_description', 'Browse all EaziHost hosting plans, domains, SSL, security tools, resources, and support pages.')

<div class="ho-page bg-white text-[#262626]">

  <section class="pt-8 pb-12 md:pt-12 lg:pt-[72px] md:pb-16 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] text-center">
      <span class="ho-kicker inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">Directory</span>
      <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[48px] xl:text-[56px] leading-[1.18] tracking-[-0.015em] mb-4">Website Sitemap</h1>
      <p class="text-base sm:text-lg text-[#555555] max-w-2xl mx-auto">Navigate every hosting service, security product, support resource, and policy page across EaziHost.</p>
    </div>
  </section>

  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)]">
        <h2 class="text-xl font-bold text-[#262626] mb-4">Hosting Services</h2>
        <ul class="space-y-2.5 text-sm text-[#555555]">
          <li><a href="{{ route('hosting.shared') }}" class="hover:text-[#262626] font-medium">Shared Web Hosting</a></li>
          <li><a href="{{ route('hosting.wordpress') }}" class="hover:text-[#262626] font-medium">Managed WordPress Hosting</a></li>
          <li><a href="{{ route('hosting.woocommerce') }}" class="hover:text-[#262626] font-medium">WooCommerce Hosting</a></li>
          <li><a href="{{ route('hosting.vps') }}" class="hover:text-[#262626] font-medium">Managed VPS Hosting</a></li>
          <li><a href="{{ route('hosting.dedicated') }}" class="hover:text-[#262626] font-medium">Dedicated Servers</a></li>
          <li><a href="{{ route('hosting.reseller') }}" class="hover:text-[#262626] font-medium">White-Label Reseller Hosting</a></li>
          <li><a href="{{ route('hosting.nodejs') }}" class="hover:text-[#262626] font-medium">Node.js Hosting</a></li>
          <li><a href="{{ route('hosting.cloud') }}" class="hover:text-[#262626] font-medium">Cloud Hosting</a></li>
        </ul>
      </div>

      <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)]">
        <h2 class="text-xl font-bold text-[#262626] mb-4">Domain &amp; Security</h2>
        <ul class="space-y-2.5 text-sm text-[#555555]">
          <li><a href="{{ route('domain-name') }}" class="hover:text-[#262626] font-medium">Domain Registration</a></li>
          <li><a href="{{ route('ssl') }}" class="hover:text-[#262626] font-medium">SSL Certificates</a></li>
          <li><a href="{{ route('backups-security') }}" class="hover:text-[#262626] font-medium">Backups &amp; Security</a></li>
          <li><a href="{{ route('website-migration') }}" class="hover:text-[#262626] font-medium">Free Website Migration</a></li>
          <li><a href="{{ route('ai-builder') }}" class="hover:text-[#262626] font-medium">AI Website Builder</a></li>
        </ul>
      </div>

      <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)]">
        <h2 class="text-xl font-bold text-[#262626] mb-4">Company, Support &amp; Legal</h2>
        <ul class="space-y-2.5 text-sm text-[#555555]">
          <li><a href="{{ route('about-us') }}" class="hover:text-[#262626] font-medium">About Us</a></li>
          <li><a href="{{ route('contact') }}" class="hover:text-[#262626] font-medium">Contact Us</a></li>
          <li><a href="{{ route('development') }}" class="hover:text-[#262626] font-medium">Software Development</a></li>
          <li><a href="{{ route('blog') }}" class="hover:text-[#262626] font-medium">Blog</a></li>
          <li><a href="{{ route('knowledge-base') }}" class="hover:text-[#262626] font-medium">Knowledge Base</a></li>
          <li><a href="{{ route('guides') }}" class="hover:text-[#262626] font-medium">Step-by-Step Guides</a></li>
          <li><a href="{{ route('terms') }}" class="hover:text-[#262626] font-medium">Terms of Service</a></li>
          <li><a href="{{ route('privacy.policy') }}" class="hover:text-[#262626] font-medium">Privacy Policy</a></li>
          <li><a href="{{ route('refund-policy') }}" class="hover:text-[#262626] font-medium">Refund Policy</a></li>
        </ul>
      </div>
    </div>
  </section>

  <section class="launch-cta" aria-labelledby="sitemap-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge"><span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span><span>CONCIERGE HELP</span></div>
        <h2 id="sitemap-launch-cta-heading">Need Help Finding Something?</h2>
        <p class="launch-cta__subtitle">Reach out to our team anytime for guidance on plans, transfers, or account inquiries.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('contact') }}"><span>Contact Us</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('user.home') }}"><span>Back to Homepage</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>
</x-user-layout>
