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

<x-hosting-layout title="Node.js Hosting | Build, Deploy & Grow" description="Developer-friendly Node.js hosting with NVMe storage, npm support, SSL, flexible resources, and 24/7 technical assistance.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Node.js Hosting | Deploy Faster, Build Without Limits')
@section('meta_description', 'Launch Node.js apps with optimized hosting, npm support, flexible resources, free SSL and 24/7 support from EaziHost.')
@section('meta_keywords', 'node.js hosting, node.js server hosting, scalable node hosting, deploy node apps')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION --}}
  <section class="pt-6 pb-12 md:pt-10 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-6 flex flex-col items-start gap-5">
          <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
            Node.js Hosting Built for Developers
          </span>

          <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[46px] xl:text-[54px] leading-[1.18] tracking-[-0.015em]">
            Fast, Reliable <span class="ho-ai-gradient-strong font-bold">Node.js Hosting</span>
          </h1>

          <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl">
            Deploy server-side JavaScript apps, REST APIs, Express backends, and real-time services with selectable Node.js versions, npm support, SSH access, free SSL, and NVMe SSD speed.
          </p>

          <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-xl text-sm font-medium text-[#262626]">
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Multiple Node.js Versions</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>npm, SSH &amp; Git Workflows</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>NVMe SSD + Env Variables</span>
            </li>
            <li class="flex items-center gap-2.5 bg-[#f7f7f7] px-3.5 py-2.5 rounded-xl border border-[rgba(32,32,32,0.06)]">
              <i class="fas fa-check-circle text-[#3e6b03]"></i>
              <span>Free SSL &amp; 24/7 Support</span>
            </li>
          </ul>

          @if($startingPrice !== null)
          <div data-hosting-starting-price="true" class="flex flex-wrap items-center gap-x-3 gap-y-2 pt-1">
            <span class="text-sm font-medium text-[#555555]">Starting from</span>
            @if($originalStartingPrice !== null)
              <span class="text-sm text-[#757575] line-through">{!! $currencyPrefix !!}{{ number_format($originalStartingPrice, 2) }}</span>
            @endif
            <div class="hero-price-container flex items-baseline gap-0.5">
              <span class="hero-currency text-2xl sm:text-3xl font-bold text-[#262626]">{!! $currencyPrefix !!}</span><span class="hero-price text-2xl sm:text-3xl font-bold text-[#262626]" data-starting-price-amount>{{ number_format($startingPrice, 2) }}</span><span class="text-sm font-medium text-[#555555]">/mo</span>
            </div>
            <div class="hero-discount-badge {{ $maxDiscount > 0 ? '' : 'hidden' }} inline-flex items-center gap-1" data-starting-price-saving>
              Save <span class="hero-discount-percent">{{ $maxDiscount > 0 ? round($maxDiscount) : 0 }}</span>%
            </div>
          </div>
          @endif

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="#plansData" class="ho-btn-lime">View Node.js Plans</a>
            <a href="#node-workbench" class="ho-btn-ghost">Explore Runtime Tools</a>
          </div>
        </div>

        <div class="lg:col-span-6">
          <div class="relative rounded-[28px] bg-gradient-to-br from-[#f8faee] via-[#f7f7f7] to-[#eef5dc] border border-[rgba(32,32,32,0.06)] p-5 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.06)] overflow-hidden">
            <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#caf355]/30 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 mb-5">
              <div class="inline-flex items-center gap-2 bg-[#262626] text-white rounded-xl px-3.5 py-2 text-xs font-medium">
                <span class="w-2 h-2 rounded-full bg-[#caf355]"></span>
                Production Node.js + npm Stack
              </div>
              <div class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-1.5 text-xs font-semibold text-[#262626] border border-[rgba(32,32,32,0.08)]">
                <span class="w-2 h-2 rounded-full bg-[#23BA3A] ho-pulse-dot"></span>
                99.9% Uptime SLA
              </div>
            </div>

            <div class="relative z-10 overflow-hidden rounded-2xl bg-[#0a0a0a] border border-white/10">
              <img src="{{ asset('images/nodejs-premium-hero.webp') }}"
                   alt="Developer launching Node.js applications on EaziHost"
                   class="w-full h-auto object-cover" loading="eager" decoding="async" fetchpriority="high" />
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- 2. COMPACT TRUST STRIP --}}
  <section class="bg-[#f7f7f7] border-y border-[rgba(32,32,32,0.06)] py-5">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-sm font-semibold text-[#262626]">
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fab fa-node-js text-[#3e6b03]"></i><span>Version Switching</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-terminal text-[#3e6b03]"></i><span>npm &amp; SSH Ready</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-bolt text-[#3e6b03]"></i><span>NVMe SSD Storage</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-shield-alt text-[#3e6b03]"></i><span>Free SSL &amp; DDoS Guard</span></div>
      </div>
    </div>
  </section>

  {{-- 3. PLANS & PRICING SECTION --}}
  <section id="plansData" class="ho-plans-section py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Node.js Plans</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] leading-tight mb-4">Choose the Right Node.js Hosting Plan</h2>
        <p class="text-base sm:text-lg text-[#555555]">Pick resources sized for APIs, Express apps, SaaS prototypes, or full production backends.</p>
      </div>

      <div id="plans" class="flex justify-center mb-12">
        <div class="billing-toggle-dark flex flex-wrap justify-center p-1.5 gap-1.5 max-w-full">
          @include('components.billing-cycle-buttons')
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
          <a href="{{ $plan->product_url ?? '#' }}{{ $plan->url_curr_id ?? '' }}" class="plan-select-link w-full inline-flex items-center justify-center">Select Plan</a>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 4. DARK DEVELOPER WORKBENCH & RUNTIME FEATURES --}}
  <section id="node-workbench" class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-2xl">
          <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Developer Environment</span>
          <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium leading-tight mb-3">Everything You Need for Node.js Hosting</h2>
          <p class="text-base text-neutral-300 leading-relaxed">What Is Node.js Hosting? It is an execution environment configured specifically to run persistent server-side JavaScript workloads cleanly.</p>
        </div>
        <a href="#plansData" class="ho-btn-lime shrink-0">Launch Node.js App</a>
      </div>

      <div class="nj-workbench bg-[#171717] border border-white/10 rounded-[28px] p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 flex flex-col gap-2" role="tablist" aria-label="Node.js stack capabilities">
          @foreach([
            ['nj-tab-1', 'nj-panel-1', 'Multiple Node.js Versions', true],
            ['nj-tab-2', 'nj-panel-2', 'npm & Package Management', false],
            ['nj-tab-3', 'nj-panel-3', 'Environment Variables & SSH', false],
            ['nj-tab-4', 'nj-panel-4', 'Process & Uptime Monitoring', false]
          ] as $tab)
          <button type="button" id="{{ $tab[0] }}" role="tab" aria-selected="{{ $tab[3] ? 'true' : 'false' }}" aria-controls="{{ $tab[1] }}" tabindex="{{ $tab[3] ? '0' : '-1' }}" class="nj-tab-btn text-left px-5 py-3.5 rounded-2xl text-sm font-medium border border-white/10 {{ $tab[3] ? 'bg-[#caf355] text-[#262626] font-bold' : 'bg-[#222222] text-white hover:border-[#caf355]/40' }}">
            {{ $tab[2] }}
          </button>
          @endforeach
        </div>

        <div class="lg:col-span-8 bg-[#0f0f0f] border border-white/10 rounded-2xl p-6 sm:p-8 font-mono text-xs sm:text-sm text-neutral-300">
          <div id="nj-panel-1" role="tabpanel" aria-labelledby="nj-tab-1">
            <div class="text-[#caf355] font-bold mb-2 font-sans text-lg">Choose the Node.js Version Your App Needs</div>
            <p class="font-sans text-neutral-400 text-sm mb-4">Switch seamlessly across LTS and current Node.js runtimes per application without breaking older projects.</p>
            <div class="bg-[#171717] rounded-xl p-4 space-y-1.5">
              <div><span class="text-[#caf355]">$</span> node -v &amp;&amp; npm -v</div>
              <div class="text-neutral-400">v22.x LTS · isolated application environment ready</div>
            </div>
          </div>
          <div id="nj-panel-2" role="tabpanel" aria-labelledby="nj-tab-2" hidden>
            <div class="text-[#caf355] font-bold mb-2 font-sans text-lg">Deploy npm-Based Applications Easily</div>
            <p class="font-sans text-neutral-400 text-sm mb-4">Install Express, Fastify, NestJS, Next.js SSR, or custom package dependencies cleanly with npm.</p>
            <div class="bg-[#171717] rounded-xl p-4 space-y-1.5">
              <div><span class="text-[#caf355]">$</span> npm ci --omit=dev &amp;&amp; npm run build</div>
              <div class="text-neutral-400">Dependencies installed cleanly on NVMe storage</div>
            </div>
          </div>
          <div id="nj-panel-3" role="tabpanel" aria-labelledby="nj-tab-3" hidden>
            <div class="text-[#caf355] font-bold mb-2 font-sans text-lg">SSH Access, Git &amp; Environment Variables</div>
            <p class="font-sans text-neutral-400 text-sm mb-4">Keep API keys, database URLs, and runtime secrets securely inside environment variables.</p>
            <div class="bg-[#171717] rounded-xl p-4 space-y-1.5">
              <div><span class="text-[#caf355]">NODE_ENV</span>=production · <span class="text-[#caf355]">PORT</span>=3000</div>
              <div class="text-neutral-400">Free SSL terminates automatically in front of your app</div>
            </div>
          </div>
          <div id="nj-panel-4" role="tabpanel" aria-labelledby="nj-tab-4" hidden>
            <div class="text-[#caf355] font-bold mb-2 font-sans text-lg">Built for Fast Production Applications</div>
            <p class="font-sans text-neutral-400 text-sm mb-4">Dedicated CPU/RAM quotas, process restarts, NVMe storage, and 99.9% uptime monitoring keep APIs responsive.</p>
            <div class="bg-[#171717] rounded-xl p-4 space-y-1.5">
              <div><span class="text-[#caf355]">Status:</span> online · HTTP/2 + SSL active</div>
              <div class="text-neutral-400">Ready for REST APIs, webhooks &amp; real-time sockets</div>
            </div>
          </div>
        </div>
      </div>

      {{-- 5 Deployment Steps --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach([
          ['01', 'Pick a Plan', 'Choose CPU, RAM & NVMe sized for your workload.'],
          ['02', 'Connect Your Code', 'Upload app bundles or pull over Git / SSH.'],
          ['03', 'Select Node Version', 'Pick the runtime release your app expects.'],
          ['04', 'Install Dependencies', 'Run npm install and configure env variables.'],
          ['05', 'Go Live with SSL', 'Launch publicly behind free HTTPS protection.']
        ] as $step)
        <div class="bg-[#171717] border border-white/10 rounded-2xl p-5">
          <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-3">{{ $step[0] }}</span>
          <h3 class="text-base font-medium mb-1">{{ $step[1] }}</h3>
          <p class="text-xs text-neutral-400 leading-relaxed">{{ $step[2] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- 5. USE CASES + COMPARISON + MIGRATION --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-14">

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
          ['Node.js Web Apps & SSR', 'Serve Next.js, Nuxt, or custom SSR frontends quickly.'],
          ['REST & GraphQL APIs', 'Power mobile apps and microservices with low latency.'],
          ['Express.js Backends', 'Run modular Node.js services with clean routing and auth.'],
          ['Real-Time & SaaS Apps', 'Handle live dashboards, webhooks, and SaaS traffic cleanly.']
        ] as $uc)
        <div class="bg-white rounded-3xl p-7 border border-[rgba(32,32,32,0.06)]">
          <h3 class="text-lg font-bold text-[#262626] mb-2">{{ $uc[0] }}</h3>
          <p class="text-sm text-[#555555] leading-relaxed">{{ $uc[1] }}</p>
        </div>
        @endforeach
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
        <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Node.js vs VPS</span>
            <h3 class="text-2xl font-medium text-[#262626] mb-4">Which Hosting Model Fits Your App?</h3>
            <div class="space-y-4 text-sm text-[#555555]">
              <div class="bg-[#f7f7f7] rounded-2xl p-4"><strong class="text-[#262626] block mb-1">Choose Node.js Hosting if:</strong>You want a ready-to-deploy Node.js runtime, npm tooling, free SSL, and managed server maintenance.</div>
              <div class="bg-[#f7f7f7] rounded-2xl p-4"><strong class="text-[#262626] block mb-1">Choose VPS Hosting if:</strong>You need full Linux root access, Docker orchestration, custom daemons, or dedicated kernel control.</div>
            </div>
          </div>
          <a href="{{ route('hosting.vps') }}" class="ho-btn-ghost w-fit mt-6">Compare VPS Plans</a>
        </div>

        <div class="bg-white rounded-[28px] p-8 sm:p-10 border border-[rgba(32,32,32,0.06)] flex flex-col justify-between">
          <div>
            <span class="ho-kicker inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Free Migration</span>
            <h3 class="text-2xl font-medium text-[#262626] mb-3">Move Your Node.js Application to EaziHost</h3>
            <p class="text-sm text-[#555555] leading-relaxed mb-5">Share your setup details and our engineers assist with transferring files, dependencies, databases, and environment settings cleanly.</p>
            <img src="{{ asset('images/home/ho-bento-backups.jpg') }}" alt="Free Node.js app migration assistance" class="w-full max-w-[340px] mx-auto rounded-2xl mb-4 object-cover border border-[rgba(32,32,32,0.06)]" loading="lazy" />
          </div>
          <a href="{{ route('contact') }}" class="ho-btn-lime w-fit">Request Free Migration</a>
        </div>
      </div>

    </div>
  </section>

  {{-- 6. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Answers about Node.js versions, npm package support, multiple apps, and production scaling.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Ask a Developer Question</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['Why Do I Need Node.js Hosting?', 'You need Node.js hosting when your website or application requires the Node.js runtime to execute JavaScript on the server. It provides an environment for running Node.js websites, APIs, backend services, real-time applications, and other server-side JavaScript projects.'],
            ['Can I Host a Node.js Application on Shared Hosting?', 'Yes, a Node.js application can be hosted on shared hosting when the provider specifically supports Node.js and provides the required runtime and application management features. Not every shared hosting plan supports Node.js, so the hosting specifications should be checked before choosing a plan.'],
            ['Does Node.js Hosting Support npm?', 'Yes, Node.js hosting can support npm, the standard package manager used with Node.js. npm allows developers to install and manage the packages and dependencies required by their applications.'],
            ['Can I Host Multiple Node.js Applications?', 'Yes, multiple Node.js applications can be hosted on the same account when the hosting plan allows it and provides sufficient resources. The exact number depends on the provider\'s application limits, CPU, RAM, storage, and other account restrictions.'],
            ['Is Node.js Hosting Suitable for Production Applications?', 'Yes, Node.js hosting can be suitable for production applications when the hosting environment provides the resources, runtime support, security, reliability, and management features the application requires.'],
            ['Is Node.js Hosting Better Than VPS Hosting?', 'Neither is universally better. Node.js hosting is generally more convenient when you want a Node.js-ready environment with less server administration. A VPS is more suitable when you need root access, custom server configurations, or greater control over the underlying infrastructure.']
          ] as $faq)
          <div class="bg-[#f7f7f7] rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-white transition-colors">
              <span class="pr-6 text-base">{{ $faq[0] }}</span>
              <i class="fas fa-chevron-down text-xs text-[#262626] transition-transform duration-300 shrink-0"></i>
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

  {{-- 7. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="nodejs-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>NODE.JS DEVELOPER PLATFORM</span>
        </div>
        <h2 id="nodejs-launch-cta-heading">Deploy Faster, Build Without Limits</h2>
        <p class="launch-cta__subtitle">Multi-version Node.js support, npm, SSH, NVMe SSDs, and 24/7 developer-aware support.</p>
      </div>
      <div class="launch-cta__services">
        <p>Pick a Node.js plan or explore full infrastructure options:</p>
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="#plansData"><span>Node.js Plans</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.dedicated') }}"><span>Dedicated Servers</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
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
    { "@@type": "Question", "name": "Why Do I Need Node.js Hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "You need Node.js hosting when your website or application requires the Node.js runtime to execute JavaScript on the server. It provides an environment for running Node.js websites, APIs, backend services, real-time applications, and other server-side JavaScript projects." } },
    { "@@type": "Question", "name": "Can I Host a Node.js Application on Shared Hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes, a Node.js application can be hosted on shared hosting when the provider specifically supports Node.js and provides the required runtime and application management features." } },
    { "@@type": "Question", "name": "Does Node.js Hosting Support npm?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes, Node.js hosting supports npm so developers can install and manage application packages and dependencies." } },
    { "@@type": "Question", "name": "Can I Host Multiple Node.js Applications?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes, multiple Node.js applications can be hosted on the same account when the hosting plan allows it and provides sufficient CPU, RAM, and storage." } },
    { "@@type": "Question", "name": "Is Node.js Hosting Suitable for Production Applications?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes, Node.js hosting is suitable for production applications backed by reliable NVMe infrastructure, SSL protection, and 99.9% uptime." } },
    { "@@type": "Question", "name": "Is Node.js Hosting Better Than VPS Hosting?", "acceptedAnswer": { "@@type": "Answer", "text": "Node.js hosting is convenient when you want a managed Node.js environment without server administration; a VPS fits workloads needing full root access and custom configurations." } }
  ]
}
</script>
@endpush

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = Array.from(document.querySelectorAll('.nj-workbench [role="tab"]'));
    function selectTab(tab) {
        tabs.forEach(item => {
            const selected = item === tab;
            item.setAttribute('aria-selected', String(selected));
            item.tabIndex = selected ? 0 : -1;
            item.classList.toggle('bg-[#caf355]', selected);
            item.classList.toggle('text-[#262626]', selected);
            item.classList.toggle('font-bold', selected);
            item.classList.toggle('bg-[#222222]', !selected);
            item.classList.toggle('text-white', !selected);
            const panel = document.getElementById(item.getAttribute('aria-controls'));
            if (panel) panel.hidden = !selected;
        });
    }
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => selectTab(tab));
        tab.addEventListener('keydown', event => {
            let next;
            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') next = (index + 1) % tabs.length;
            if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
            if (next !== undefined) { event.preventDefault(); selectTab(tabs[next]); tabs[next].focus(); }
        });
    });

    document.querySelectorAll('.faq-toggle').forEach(btn => {
        btn.addEventListener('click', function () {
            const content = this.nextElementSibling;
            const icon = this.querySelector('i');
            document.querySelectorAll('.faq-content').forEach(c => {
                if (c !== content) c.classList.add('hidden');
            });
            document.querySelectorAll('.faq-toggle i').forEach(i => {
                if (i !== icon) i.style.transform = 'rotate(0deg)';
            });
            content.classList.toggle('hidden');
            if (icon) icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    });

    const buttons = Array.from(document.querySelectorAll('.billing-btn'));
    const cards = document.querySelectorAll('.plan-card');

    function updateNodePrices(button) {
        const period = button.dataset.period;
        const months = Number(button.dataset.months) || ({monthly:1, quarterly:3, semiannually:6, annually:12, biennially:24, triennially:36}[period]) || 1;
        buttons.forEach(item => {
            const active = item === button;
            item.setAttribute('aria-pressed', String(active));
            item.classList.toggle('bg-primary-hover', active);
            item.classList.toggle('text-white', active);
            item.classList.toggle('text-gray-600', !active);
        });
        cards.forEach(card => {
            const price = card.querySelector('.plan-price');
            if (!price) return;
            const total = card.querySelector('.plan-total');
            const original = card.querySelector('.original-price');
            const badge = card.querySelector('.discount-badge');
            const badgePct = card.querySelector('.discount-percent');
            const monthlyPrice = parseFloat(price.dataset.monthly);
            const periodPrice = parseFloat(price.dataset[period]);
            const curr = price.dataset.curr || '$';

            if (!periodPrice || isNaN(periodPrice)) {
                price.textContent = 'N/A';
                if (total) total.textContent = 'Not offered';
                if (original) original.classList.add('hidden');
                if (badge) badge.classList.add('hidden');
                return;
            }

            const display = period === 'monthly' ? monthlyPrice : periodPrice / months;
            price.textContent = curr + display.toFixed(2);
            if (total) total.textContent = period === 'monthly' ? 'Billed monthly' : `Billed ${curr}${periodPrice.toFixed(2)} every ${months} months`;

            const normalTotal = monthlyPrice * months;
            const savings = normalTotal > 0 ? ((normalTotal - periodPrice) / normalTotal) * 100 : 0;
            if (period !== 'monthly' && savings > 0.01) {
                if (original) { original.textContent = `${curr}${normalTotal.toFixed(2)}`; original.classList.remove('hidden'); }
                if (badgePct) badgePct.textContent = Math.round(savings);
                if (badge) badge.classList.remove('hidden');
            } else {
                if (original) original.classList.add('hidden');
                if (badge) badge.classList.add('hidden');
            }
        });
    }

    buttons.forEach(button => button.addEventListener('click', () => updateNodePrices(button)));
    const defaultBtn = document.querySelector('[data-default-billing-cycle="true"]') || buttons[0];
    if (defaultBtn) updateNodePrices(defaultBtn);
});
</script>
@include('hosting.partials.collection-plans')
</x-hosting-layout>
