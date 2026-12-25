<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'Step-by-Step Guides & Tutorials | EaziHost')
@section('meta_description', 'Practical step-by-step hosting, WordPress, DNS, SSL security, email, and backup restore guides from EaziHost.')

<div class="ho-page bg-white text-[#262626]">

  <section class="pt-8 pb-12 md:pt-12 lg:pt-[72px] md:pb-16 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] text-center">
      <span class="ho-kicker inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">Learning Hub</span>
      <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[48px] xl:text-[56px] leading-[1.18] tracking-[-0.015em] mb-4">
        Step-by-Step <span class="ho-ai-gradient-strong font-bold">Hosting Guides</span>
      </h1>
      <p class="text-base sm:text-lg text-[#555555] max-w-2xl mx-auto mb-8">
        Walkthroughs covering website setup, WordPress speed optimization, domain transfers, security hardening, email DNS, and backups.
      </p>
      <div class="flex flex-wrap justify-center gap-3">
        <a href="{{ route('knowledge-base') }}" class="ho-btn-lime">Browse Knowledge Base</a>
        <a href="{{ route('blog') }}" class="ho-btn-ghost">Read Blog Insights</a>
      </div>
    </div>
  </section>

  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Featured Guides</h2>
        <p class="text-base text-[#555555]">Curated walkthroughs organized by category and skill level.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach([
          ['Website Setup Guide', 'Beginner', 'Domains & Hosting', 'Launch your first domain, connect DNS nameservers, enable free SSL, and publish your website cleanly.', 'fa-rocket', route('hosting.shared')],
          ['WordPress Optimization', 'Intermediate', 'WordPress', 'Configure LiteSpeed cache, Redis object caching, image compression, and security rules.', 'fab fa-wordpress', route('hosting.wordpress')],
          ['Domain Transfer Guide', 'Beginner', 'Domains', 'Unlock your domain at the old registrar, export EPP codes, and avoid DNS downtime during transfer.', 'fa-exchange-alt', route('domain-name')],
          ['Server Security Hardening', 'Intermediate', 'Security', 'Set up SSH keys, WAF rules, automatic security patches, and fail2ban firewall rules.', 'fa-shield-alt', route('backups-security')],
          ['Email Configuration Guide', 'Beginner', 'Email & DNS', 'Create custom domain mailboxes and configure SPF, DKIM, and DMARC records properly.', 'fa-envelope', route('knowledge-base')],
          ['Backup & Restore Guide', 'Beginner', 'Backups', 'Schedule offsite snapshots and run 1-click restores cleanly via JetBackup.', 'fa-history', route('backups-security')]
        ] as $guide)
        <a href="{{ $guide[5] }}" class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)] hover:border-[#accc54] transition-all flex flex-col justify-between group">
          <div>
            <div class="flex items-center justify-between gap-3 mb-5">
              <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center"><i class="{{ str_starts_with($guide[4], 'fab') ? $guide[4] : 'fas '.$guide[4] }}"></i></div>
              <span class="px-3 py-1 rounded-full bg-[#f7f7f7] text-xs font-bold text-[#262626]">{{ $guide[1] }} · {{ $guide[2] }}</span>
            </div>
            <h3 class="text-xl font-bold text-[#262626] mb-2 group-hover:text-[#3e6b03]">{{ $guide[0] }}</h3>
            <p class="text-sm text-[#555555] leading-relaxed">{{ $guide[3] }}</p>
          </div>
          <span class="mt-6 text-sm font-bold text-[#262626] inline-flex items-center gap-2">Explore Guide <i class="fas fa-arrow-right text-xs"></i></span>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  <section class="launch-cta" aria-labelledby="guides-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge"><span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span><span>24/7 SUPPORT</span></div>
        <h2 id="guides-launch-cta-heading">Need Personalized Help?</h2>
        <p class="launch-cta__subtitle">Our engineers are ready around the clock to help with transfers, SSL, email, or configuration.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('contact') }}"><span>Contact Support</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('website-migration') }}"><span>Free Migration</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>
</x-user-layout>
