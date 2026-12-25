<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'Website Backups & Security Solutions - EaziHost')
@section('meta_description', 'Keep your website secure with EaziHost backups & advanced security. Automatic daily backups, malware scanning, DDoS protection, and premium firewalls.')
@section('meta_keywords', 'website backups, website security, automated backups, malware protection, firewalls, ddos protection')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            24/7 Enterprise Protection
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Advanced <span class="ho-ai-gradient-strong font-bold">Security &amp; Automated</span> Backups
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Protect your website from hardware failures, malicious attacks, and accidental edits. Offsite daily backups, malware scanning, WAF rules, and DDoS mitigation come built in.
          </p>

          <ul class="grid grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-history text-[#3e6b03]"></i><span>Offsite Daily Backups</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-shield-virus text-[#3e6b03]"></i><span>Real-Time Malware Scan</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-fire text-[#3e6b03]"></i><span>WAF + DDoS Filtering</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-lock text-[#3e6b03]"></i><span>Free SSL &amp; 2FA Controls</span></li>
          </ul>

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="#features-section" class="ho-btn-lime">Explore Security Features</a>
            <a href="{{ route('hosting.shared') }}" class="ho-btn-ghost">View Hosting Plans</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)]">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                Multi-Layer Threat Defense
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                1-Click Restore Ready
              </div>
            </div>
            <div class="bg-white/90 rounded-2xl p-2 sm:p-3 border border-[rgba(32,32,32,0.06)] flex justify-center">
              <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="EaziHost automated website backups and multi-layer security" class="w-full max-w-[460px] h-auto rounded-xl object-cover" loading="eager" decoding="async" />
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- 2. ENTERPRISE SECURITY FEATURES (6-CARD GRID) --}}
  <section id="features-section" class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Defense In Depth</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] mb-3">Enterprise-Grade Security Features</h2>
        <p class="text-base sm:text-lg text-[#555555]">Every hosting account includes proactive protection systems managed continuously by our systems team.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach([
          ['Daily Automated Backups', 'Offsite daily copies of website files, databases, and mailboxes kept on isolated storage with quick 1-click restores.', 'fa-history'],
          ['Malware Scanning', 'Real-time file inspection detects, quarantines, and cleans malicious injections, backdoors, and suspicious scripts.', 'fa-bug'],
          ['Web Application Firewall', 'Inspects incoming HTTP/HTTPS traffic to block SQL injection, XSS exploits, brute-force logins, and bots.', 'fa-shield-alt'],
          ['DDoS Protection', 'Network-edge mitigation filters volumetric traffic floods while keeping legitimate visitor sessions responsive.', 'fa-network-wired'],
          ['Free SSL Encryption', 'Auto-renewing SSL encryption protects every primary domain and subdomain out of the box.', 'fa-lock'],
          ['Two-Factor Auth (2FA)', 'Lock control panel and client area logins with authenticator apps and strong access policies.', 'fa-user-lock']
        ] as $sec)
        <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)] hover:border-[#accc54] transition-colors">
          <div class="w-12 h-12 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center text-lg mb-5"><i class="fas {{ $sec[2] }}"></i></div>
          <h3 class="text-xl font-bold text-[#262626] mb-2">{{ $sec[0] }}</h3>
          <p class="text-sm text-[#555555] leading-relaxed">{{ $sec[1] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 3. DARK SHOWCASE: PROACTIVE MONITORING --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-7">
        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">24/7 Infrastructure Telemetry</span>
        <h2 class="text-3xl md:text-4xl font-medium mb-4">Rest Easy with Proactive Protection</h2>
        <p class="text-base text-neutral-300 leading-relaxed mb-6">Our monitoring inspects database health, storage nodes, backup snapshots, and firewall telemetry continuously so issues are mitigated before they impact uptime.</p>
        <a href="{{ route('contact') }}" class="ho-btn-lime">Talk to Security Support</a>
      </div>
      <div class="lg:col-span-5 grid grid-cols-2 gap-4">
        <div class="bg-[#171717] border border-white/10 rounded-2xl p-6">
          <div class="text-2xl font-bold text-[#caf355] mb-1">Daily</div>
          <div class="text-xs text-neutral-300">Offsite encrypted snapshot cadence</div>
        </div>
        <div class="bg-[#171717] border border-white/10 rounded-2xl p-6">
          <div class="text-2xl font-bold text-[#caf355] mb-1">1-Click</div>
          <div class="text-xs text-neutral-300">Self-service file &amp; DB recovery</div>
        </div>
        <div class="bg-[#171717] border border-white/10 rounded-2xl p-6">
          <div class="text-2xl font-bold text-[#caf355] mb-1">WAF</div>
          <div class="text-xs text-neutral-300">Active SQLi &amp; brute-force rules</div>
        </div>
        <div class="bg-[#171717] border border-white/10 rounded-2xl p-6">
          <div class="text-2xl font-bold text-[#caf355] mb-1">24/7</div>
          <div class="text-xs text-neutral-300">Human cleanup &amp; incident help</div>
        </div>
      </div>
    </div>
  </section>

  {{-- 4. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Learn how offsite backups, 1-click restores, and emergency malware remediation work.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Contact Security Team</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['Where are my backups stored?', 'Backups are stored offsite on isolated, secure storage nodes in separate infrastructure zones so recovery points stay protected even during hardware faults.'],
            ['How can I restore my website from a backup?', 'You can restore full or individual file and database backups from JetBackup inside cPanel/DirectAdmin in one click, or open a support ticket for guided recovery.'],
            ['Do you help if my site is hacked or infected?', 'Yes. Our security specialists quarantine compromised files, inspect injection vectors, and restore clean backup snapshots quickly at no extra cleanup fee.']
          ] as $faq)
          <div class="bg-[#f7f7f7] rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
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

  {{-- 5. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="security-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>PEACE OF MIND BUILT IN</span>
        </div>
        <h2 id="security-launch-cta-heading">Host on Infrastructure Protected Around the Clock</h2>
        <p class="launch-cta__subtitle">Automated backups, SSL, WAF filtering, and 24/7 support included across EaziHost plans.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('ssl') }}"><span>SSL Certificates</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('website-migration') }}"><span>Free Migration</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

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
});
</script>
</x-user-layout>
