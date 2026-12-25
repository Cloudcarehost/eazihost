<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'Free Website Migration Service | Hassle-Free Transfer - EaziHost')
@section('meta_description', 'Migrate your website to EaziHost for free with zero downtime. Our experts handle the files, databases, and emails migration while you sit back.')
@section('meta_keywords', 'free website migration, migrate website, website transfer, web hosting migration, move website to new host, zero downtime migration')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            Free Migration Assistance
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Hassle-Free <span class="ho-ai-gradient-strong font-bold">Website Migration</span> &amp; Transfer
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Moving to a faster host shouldn&apos;t feel risky. Our dedicated engineers transfer your website files, databases, and email inboxes from your existing provider cleanly—completely free with zero downtime.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-3 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check-circle text-[#3e6b03]"></i><span>Zero Downtime</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check-circle text-[#3e6b03]"></i><span>Safe &amp; Verified</span></li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]"><i class="fas fa-check-circle text-[#3e6b03]"></i><span>Emails Included</span></li>
          </ul>

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="#migration-form-section" class="ho-btn-lime">Request Free Migration</a>
            <a href="{{ route('hosting.shared') }}" class="ho-btn-ghost">Explore Hosting Plans</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)]">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                Files + Databases + Email Inboxes
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                100% Free Service
              </div>
            </div>
            <div class="bg-white/90 rounded-2xl p-2 sm:p-3 border border-[rgba(32,32,32,0.06)] flex justify-center">
              <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="EaziHost specialist migrating website files cleanly" class="w-full max-w-[460px] h-auto rounded-xl object-cover" loading="eager" decoding="async" />
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- 2. WHY MIGRATE & 4-STEP DARK ROADMAP --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-14">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-7">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-4"><i class="fas fa-bolt"></i></div>
          <h2 class="text-xl font-medium mb-2">Zero Downtime</h2>
          <p class="text-sm text-neutral-400 leading-relaxed">Your existing site stays online and accessible throughout copy and staging verification before any DNS cutover.</p>
        </div>
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-7">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-4"><i class="fas fa-shield-alt"></i></div>
          <h2 class="text-xl font-medium mb-2">Safe &amp; Secure</h2>
          <p class="text-sm text-neutral-400 leading-relaxed">We back up source files and databases first over encrypted transfer channels to avoid any data loss.</p>
        </div>
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-7">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-4"><i class="fas fa-envelope"></i></div>
          <h2 class="text-xl font-medium mb-2">Email Transfers</h2>
          <p class="text-sm text-neutral-400 leading-relaxed">We migrate your mailboxes and historical messages cleanly alongside site files and databases.</p>
        </div>
      </div>

      <div>
        <div class="max-w-2xl mb-8">
          <h2 class="text-3xl md:text-4xl font-medium mb-2">How the Migration Process Works</h2>
          <p class="text-base text-neutral-300">Four straightforward steps managed directly by our technical team.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          @foreach([
            ['01', 'Request Transfer', 'Share basic details about your domain and current hosting setup below.'],
            ['02', 'Expert Review', 'Our engineers inspect file sizes, databases, PHP/Node versions, and email setup.'],
            ['03', 'Seamless Migration', 'We mirror everything safely to EaziHost and test functionality completely.'],
            ['04', 'Go Live!', 'Once confirmed, we walk through final DNS updates with zero service interruption.']
          ] as $step)
          <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
            <span class="inline-block px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-4">{{ $step[0] }}</span>
            <h3 class="text-lg font-medium mb-2">{{ $step[1] }}</h3>
            <p class="text-sm text-neutral-400 leading-relaxed">{{ $step[2] }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 3. MIGRATION REQUEST FORM SECTION --}}
  <section id="migration-form-section" class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="max-w-3xl mx-auto px-5 sm:px-6">
      <div class="bg-white border border-[rgba(32,32,32,0.08)] rounded-[28px] p-8 sm:p-12 shadow-sm">
        <div class="text-center mb-8">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">Migration Desk</span>
          <h2 class="text-2xl sm:text-3xl font-medium text-[#262626] mb-2">Submit Migration Request</h2>
          <p class="text-[#555555] text-sm">Ready to switch? Share your details and our specialists will respond promptly.</p>
        </div>

        <form class="space-y-5" onsubmit="event.preventDefault(); alert('Thank you! Your migration request has been submitted. A team member will contact you shortly.');">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-semibold text-[#262626] mb-2">Your Name</label>
              <input type="text" required class="w-full bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#262626]" placeholder="John Doe">
            </div>
            <div>
              <label class="block text-sm font-semibold text-[#262626] mb-2">Email Address</label>
              <input type="email" required class="w-full bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#262626]" placeholder="john@example.com">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-semibold text-[#262626] mb-2">Your Domain Name</label>
              <input type="text" required class="w-full bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#262626]" placeholder="mywebsite.com">
            </div>
            <div>
              <label class="block text-sm font-semibold text-[#262626] mb-2">Current Hosting Provider</label>
              <input type="text" required class="w-full bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#262626]" placeholder="GoDaddy, Hostinger, Bluehost...">
            </div>
          </div>

          <div>
            <label class="block text-sm font-semibold text-[#262626] mb-2">Additional Details / Notes</label>
            <textarea rows="4" class="w-full bg-[#f7f7f7] border border-[rgba(32,32,32,0.1)] text-[#262626] rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#262626]" placeholder="Specify CMS (WordPress, WooCommerce, custom PHP), approximate size, or special notes..."></textarea>
          </div>

          <button type="submit" class="ho-btn-lime w-full justify-center">Submit Migration Request</button>
        </form>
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
          <p class="text-base text-[#555555] mb-6">Common questions about pricing, zero-downtime staging, and turnaround windows.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Chat With Engineers</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['How much does migration cost?', 'It is 100% free! We do not charge anything for migration regardless of site size, database size, or number of email accounts.'],
            ['Will my website experience any downtime?', 'No, we copy and mirror your files onto EaziHost servers first. Once we confirm everything works properly, we guide the DNS switch for zero downtime.'],
            ['How long does the migration take?', 'Most migrations complete within 2 to 6 hours, depending on total file volume, database size, and mailbox count.']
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
  <section class="launch-cta" aria-labelledby="migration-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>MOVE TO EAZIHOST</span>
        </div>
        <h2 id="migration-launch-cta-heading">Ready for Faster, More Reliable Hosting?</h2>
        <p class="launch-cta__subtitle">Choose a EaziHost plan and let our team handle the entire site and email transfer free.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.woocommerce') }}"><span>WooCommerce</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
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
