<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'AI Website Builder | Create & Host Your Site with AI')
@section('meta_description', 'Build, customize, and launch a responsive website or online store in minutes with EaziHost AI Website Builder.')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-8 pb-12 md:pt-12 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            The Future of Web Design
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            <span class="ho-ai-gradient-strong font-bold">AI Website Builder</span> — Create Your Site Without Coding
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Describe your business or project idea and generate tailored layouts, copy, and pages in moments—then customize colors, sections, and publish on EaziHost hosting.
          </p>

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="#plans" class="ho-btn-lime">Start Building with AI</a>
            <a href="#how-it-works" class="ho-btn-ghost">See How It Works</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-white border border-[rgba(32,32,32,0.06)] p-3 sm:p-5 shadow-[0_24px_80px_rgba(0,0,0,0.06)]">
            <img src="{{ asset('images/home/eh-builder-audio-dark.jpg') }}" alt="AI Website Builder generating layouts automatically" class="w-full h-auto rounded-2xl object-cover" loading="eager" />
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- 2. PLANS INCLUDE --}}
  <div class="ho-plans-section bg-[#f7f7f7]">
    @include('user.partials.ai-builder-plans')
  </div>

  {{-- 3. BENTO + DARK WORKFLOW --}}
  <section id="how-it-works" class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-6">
          <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Your Website, Your Way</span>
          <h2 class="text-3xl md:text-4xl font-medium mb-4">Edit Every Section, Color &amp; Page Without Coding</h2>
          <p class="text-base text-neutral-300 leading-relaxed mb-6">Generate a complete draft, adjust typography and sections visually, add SEO metadata, or connect an online store—all hosted reliably in one place.</p>
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div class="bg-[#171717] border border-white/10 rounded-2xl p-4"><strong class="block text-[#caf355]">Step 1</strong>Describe your project</div>
            <div class="bg-[#171717] border border-white/10 rounded-2xl p-4"><strong class="block text-[#caf355]">Step 2</strong>AI drafts pages &amp; copy</div>
            <div class="bg-[#171717] border border-white/10 rounded-2xl p-4"><strong class="block text-[#caf355]">Step 3</strong>Customize branding</div>
            <div class="bg-[#171717] border border-white/10 rounded-2xl p-4"><strong class="block text-[#caf355]">Step 4</strong>Publish on NVMe hosting</div>
          </div>
        </div>
        <div class="lg:col-span-6">
          <img src="{{ asset('images/home/eh-builder-audio-dark.jpg') }}" alt="Customize your AI website design" class="w-full h-auto rounded-3xl object-cover border border-white/10" loading="lazy" />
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
          <p class="text-base text-[#555555] mb-6">Answers about customization, no-code editing, online stores, and bundled EaziHost hosting.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Ask Questions</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @php
            $faqs = [
              'What is an AI website builder?' => 'An AI website builder uses artificial intelligence to create a website from information about your business, idea, or project. It generates structure, design, and starting copy for you to customize.',
              'How does an AI website builder work?' => 'You describe the website you want to create, and AI builds a tailored starting site that you can review, edit visually, and publish directly.',
              'Can I create a website without coding?' => 'Yes. You can design, customize, and publish without writing HTML, CSS, or JavaScript.',
              'Can I edit an AI-generated website?' => 'Yes. Modify generated copy, images, sections, colors, typography, and pages freely.',
              'What types of websites can I build with AI?' => 'Business sites, portfolios, landing pages, blogs, agencies, service sites, and online stores.',
              'Does EaziHost provide hosting with its AI Website Builder?' => 'Yes. EaziHost bundles fast hosting so you build, publish, and manage everything in one place.'
            ];
          @endphp
          @foreach($faqs as $q => $a)
          <div class="bg-[#f7f7f7] rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
              <span class="pr-6 text-base">{{ $q }}</span>
              <i class="fas fa-plus text-xs text-[#262626] shrink-0 transition-transform duration-200"></i>
            </button>
            <div class="faq-content hidden px-6 pb-5 text-sm text-[#555555] leading-relaxed">
              {{ $a }}
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 5. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="ai-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge"><span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span><span>BUILD SMARTER</span></div>
        <h2 id="ai-launch-cta-heading">Build Your Website with AI Today</h2>
        <p class="launch-cta__subtitle">Go from idea to live website without starting from scratch—backed by EaziHost hosting.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plans"><span>View AI Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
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
