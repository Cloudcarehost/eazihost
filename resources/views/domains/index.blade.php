<x-hosting-layout title="Find, Register & Manage Your Perfect Domain Name" description="Search and secure your ideal domain name today with EaziHost. Simple domain management, transparent pricing, and 24/7 support.">
<!-- cch-page-presentation:v2 -->
@section('title', 'Domain Names | Register & Manage Domains - EaziHost')
@section('meta_description', 'Search and register your perfect domain name. See our transparent domain pricing, easy management tools, and free 24/7 expert support.')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO SECTION + DOMAIN SEARCH BAR --}}
  <section class="pt-8 pb-12 md:pt-12 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="max-w-4xl mx-auto text-center">
        <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
          <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
          EaziHost Domains
        </span>

        <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[48px] xl:text-[56px] leading-[1.18] tracking-[-0.015em] mb-5">
          Find &amp; Register Your <span class="ho-ai-gradient-strong font-bold">Perfect Domain</span>
        </h1>

        <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl mx-auto mb-8">
          Search for your ideal domain name, check live availability, and register cleanly with EaziHost—complete with easy DNS management and transparent renewals.
        </p>

        {{-- HostOnce Gradient-Border Search Box --}}
        <div class="hosting-plan-prompt max-w-2xl mx-auto mb-8">
          <div class="p-2">
            <form id="domainSearchForm" action="{{ route('domain.search') }}" method="POST" class="flex flex-col sm:flex-row items-stretch gap-2">
              @csrf
              <div class="flex items-center flex-1 px-3 bg-[#f7f7f7] rounded-xl">
                <i class="fas fa-search text-[#757575] mr-3"></i>
                <input type="text" id="domainInput" name="domain" placeholder="Enter a name that reflects your brand (e.g. mybrand.com)" class="w-full py-3.5 bg-transparent text-[#262626] placeholder-[#757575] text-sm sm:text-base focus:outline-none border-0" required>
              </div>
              <button type="submit" id="searchSubmitBtn" class="ho-btn-lime justify-center shrink-0 !rounded-xl !px-7">
                <span class="btn-text">Search Your Domain</span>
                <i class="fas fa-spinner fa-spin hidden loader-icon ml-2"></i>
              </button>
            </form>
          </div>
        </div>

        {{-- Live Domain Search Results Container --}}
        <div id="domainResultsContainer" class="hidden mt-8 text-left max-w-4xl mx-auto rounded-3xl bg-white border border-[rgba(32,32,32,0.1)] shadow-xl p-5 sm:p-7">
          <h3 class="text-sm font-bold uppercase tracking-wider text-[#555555] mb-3">Search Result</h3>
          <div id="mainResult" class="flex flex-col md:flex-row items-center justify-between p-5 rounded-2xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.08)] mb-6 gap-4"></div>

          <h4 class="text-sm font-bold uppercase tracking-wider text-[#555555] mb-3">Available Alternative Domains</h4>
          <div id="suggestionsList" class="space-y-3"></div>
        </div>

        {{-- Featured Popular TLDs Quick Strip --}}
        @if(isset($tldPricing) && count($tldPricing) > 0)
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-3xl mx-auto mt-6">
          @foreach($tldPricing as $t)
            @if($loop->index < 4)
            <div class="bg-[#f7f7f7] border border-[rgba(32,32,32,0.06)] rounded-2xl px-4 py-3.5 flex items-center justify-between">
              <span class="text-lg font-bold text-[#262626]">.{{ ltrim($t->tld, '.') }}</span>
              <span class="px-2.5 py-1 rounded-full bg-[#caf355] text-[#262626] font-bold text-xs">${{ $t->price }}/yr</span>
            </div>
            @endif
          @endforeach
        </div>
        @endif
      </div>
    </div>
  </section>

  {{-- 2. COMPACT TRUST STRIP --}}
  <section class="bg-[#f7f7f7] border-y border-[rgba(32,32,32,0.06)] py-5">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-sm font-semibold text-[#262626]">
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-check-circle text-[#3e6b03]"></i><span>Easy Domain Registration</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-sliders-h text-[#3e6b03]"></i><span>Simple DNS Management</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-tag text-[#3e6b03]"></i><span>Transparent Pricing</span></div>
        <div class="flex items-center justify-center gap-2.5 py-2"><i class="fas fa-sync text-[#3e6b03]"></i><span>Straightforward Renewals</span></div>
      </div>
    </div>
  </section>

  {{-- 3. CLEAR DOMAIN PRICING TABLE + START STEPS --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-16">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-5">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Your Online Identity</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-4">Your Domain Name Starts Here</h2>
          <p class="text-base text-[#555555] leading-relaxed mb-6">Enter your preferred name, explore popular global and regional extensions, and connect your domain straight to fast web hosting.</p>
          <a href="#domainSearchForm" class="ho-btn-lime mb-6 inline-flex">Check Availability</a>
          <img src="{{ asset('images/home/eh-cloud-studio-light.jpg') }}" alt="Domain search availability and DNS configuration on EaziHost" class="w-full max-w-md rounded-2xl object-cover border border-[rgba(32,32,32,0.06)] mt-4" loading="lazy" />
        </div>
        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div class="bg-[#f7f7f7] rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-3">01</span>
            <h3 class="font-bold text-base mb-1.5">Search Your Domain</h3>
            <p class="text-xs text-[#555555] leading-relaxed">Check live registration status across top TLDs immediately.</p>
          </div>
          <div class="bg-[#f7f7f7] rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-3">02</span>
            <h3 class="font-bold text-base mb-1.5">Explore Extensions</h3>
            <p class="text-xs text-[#555555] leading-relaxed">Compare .com, .in, .org, .net, and modern business TLDs.</p>
          </div>
          <div class="bg-[#f7f7f7] rounded-3xl p-6 border border-[rgba(32,32,32,0.06)]">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-3">03</span>
            <h3 class="font-bold text-base mb-1.5">Register in Minutes</h3>
            <p class="text-xs text-[#555555] leading-relaxed">Complete registration and configure DNS records in one portal.</p>
          </div>
        </div>
      </div>

      {{-- Popular Extension Pricing Grid --}}
      @if(isset($tldPricing) && count($tldPricing) > 0)
      <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] mb-3">Clear Domain Pricing Without Confusion</h2>
          <p class="text-base text-[#555555]">Transparent annual rates across popular domain extensions.</p>
        </div>
        <div class="overflow-x-auto bg-white rounded-3xl border border-[rgba(32,32,32,0.08)] shadow-sm">
          <table class="w-full text-left border-collapse min-w-[520px] text-sm">
            <thead>
              <tr class="bg-[#262626] text-white">
                <th class="py-4 px-6 font-semibold">Extension</th>
                <th class="py-4 px-6 font-semibold">Best For</th>
                <th class="py-4 px-6 font-semibold">Registration Price</th>
                <th class="py-4 px-6 font-semibold text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[rgba(32,32,32,0.06)]">
              @php $c = 0; @endphp
              @foreach($tldPricing as $t)
                @if($c < 8)
                @php $c++; @endphp
                <tr class="hover:bg-[#f9fcf5] transition-colors">
                  <td class="py-4 px-6 font-bold text-[#262626] text-base">.{{ ltrim($t->tld, '.') }}</td>
                  <td class="py-4 px-6 text-[#555555]">Websites, startups &amp; brand protection</td>
                  <td class="py-4 px-6 font-bold text-[#262626]">${{ $t->price }} <span class="text-xs font-normal text-[#757575]">/yr</span></td>
                  <td class="py-4 px-6 text-right"><a href="#domainInput" class="inline-flex px-4 py-1.5 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold hover:bg-[#bce83f]">Check</a></td>
                </tr>
                @endif
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      @endif
    </div>
  </section>

  {{-- 4. DARK SHOWCASE: TRANSFER DOMAIN & MANAGE EVERYTHING IN ONE PLACE --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">
      <div class="max-w-3xl">
        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Domain Transfers &amp; Security</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium mb-3">Transfer Your Domain &amp; Manage With Confidence</h2>
        <p class="text-base text-neutral-300">Consolidate domain renewals, nameservers, DNS zone editing, and hosting billing in a single dashboard.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
          ['01', 'Unlock Existing Domain', 'Disable registrar transfer lock at your current provider.'],
          ['02', 'Get EPP / Auth Code', 'Copy the domain authorization code from your current account.'],
          ['03', 'Start Transfer Request', 'Submit the domain name and EPP code to initiate transfer.'],
          ['04', 'Approve & Complete', 'Confirm ownership approval emails and manage DNS seamlessly.']
        ] as $step)
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-6">
          <span class="inline-block px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold mb-4">{{ $step[0] }}</span>
          <h3 class="text-lg font-medium mb-2">{{ $step[1] }}</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">{{ $step[2] }}</p>
        </div>
        @endforeach
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-[#151515] border border-white/10 rounded-2xl p-6">
          <h4 class="font-medium text-white mb-1.5">Domain vs Web Hosting</h4>
          <p class="text-sm text-neutral-400">Your domain is your web address (e.g. yourbrand.com), while hosting stores the website files, databases, and email behind it.</p>
        </div>
        <div class="bg-[#151515] border border-white/10 rounded-2xl p-6">
          <h4 class="font-medium text-white mb-1.5">Quick DNS &amp; Nameservers</h4>
          <p class="text-sm text-neutral-400">Update A, CNAME, MX, TXT records and connect WordPress or Shopify sites effortlessly.</p>
        </div>
        <div class="bg-[#151515] border border-white/10 rounded-2xl p-6">
          <h4 class="font-medium text-white mb-1.5">24/7 Registrar Guidance</h4>
          <p class="text-sm text-neutral-400">Whenever DNS records or transfers feel confusing, our support team walks through the exact next step.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- 5. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Everything you need to know about registering, renewing, transferring, and connecting domains.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Ask Domain Support</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['What is a domain name?', 'A domain name is the unique web address people use to visit your website, such as yourbrand.com. It points visitors to the online service or website connected to that domain.'],
            ['How do I register a domain name?', 'Search for your preferred domain name, check its availability, choose an available extension, provide registration details, and complete payment. Once registered, manage it from your account.'],
            ['Can I buy a domain without web hosting?', 'Yes. A domain and web hosting are separate services, so you can register a domain first and connect hosting whenever you are ready to launch.'],
            ['How long can I register a domain for?', 'The registration period depends on the domain extension and registry rules—most extensions can be registered for one year or multiple years upfront.'],
            ['What happens when my domain expires?', 'When a domain expires, websites and emails linked to it stop resolving until renewed during the applicable grace or redemption window.'],
            ['Can I transfer my domain to EaziHost?', 'Yes, eligible domains can be transferred by unlocking the domain at your current registrar, retrieving the authorization (EPP) code, and submitting a transfer request.'],
            ['Do I need a .com domain?', 'No. .com is widely recognized, though extensions such as .in, .net, .org, .io, .co, and .shop may match your audience or organization better.'],
            ['What is the difference between a domain name and a website?', 'A domain name is your website address, while web hosting stores your site files, images, and code.'],
            ['Can I connect my domain to WordPress?', 'Yes. Point your domain nameservers or DNS A-record toward your WordPress hosting environment to take your site live.']
          ] as $faq)
          <div class="bg-white rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-[#fcfcfc] transition-colors">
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

  {{-- 6. LAUNCH CTA BANNER --}}
  <section class="launch-cta" aria-labelledby="domains-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge"><span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span><span>YOUR DOMAIN IS JUST STEP ONE</span></div>
        <h2 id="domains-launch-cta-heading">Connect Your Domain to Fast Hosting</h2>
        <p class="launch-cta__subtitle">Pair your registered domain with Shared, WordPress, WooCommerce, or VPS hosting in minutes.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('ai-builder') }}"><span>AI Website Builder</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('ssl') }}"><span>SSL Certificates</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<script>
let activeDomainSearch = null;
let activeSuggestionTimer = null;
let domainSearchVersion = 0;
let lastDomainSubmission = { value: '', time: 0 };
const whmcsCartUrl = @json(config('domains.whmcs.cart_url'));

function whmcsDomainOrderUrl(domain) {
    const url = new URL(whmcsCartUrl);
    url.searchParams.set('a', 'add');
    url.searchParams.set('domain', 'register');
    url.searchParams.set('query', domain);
    return url.toString();
}

function suggestionSkeletons(count = 4) {
    return Array.from({ length: count }, () => `
        <div class="domain-suggestion-skeleton flex items-center justify-between p-4 rounded-2xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.06)] animate-pulse" aria-hidden="true">
            <div class="flex items-center gap-3 w-1/2">
                <span class="w-5 h-5 rounded-full bg-gray-300"></span>
                <span class="h-4 w-40 max-w-full rounded-full bg-gray-300"></span>
            </div>
            <div class="flex items-center gap-3">
                <span class="h-4 w-14 rounded-full bg-gray-300"></span>
                <span class="h-9 w-24 rounded-xl bg-gray-300"></span>
            </div>
        </div>
    `).join('');
}

function stopSuggestionPolling() {
    if (activeSuggestionTimer !== null) {
        clearTimeout(activeSuggestionTimer);
        activeSuggestionTimer = null;
    }
}

document.addEventListener('DOMContentLoaded', () => {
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

    const form = document.getElementById('domainSearchForm');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('searchSubmitBtn');
        const btnText = btn.querySelector('.btn-text');
        const loader = btn.querySelector('.loader-icon');
        const resultsContainer = document.getElementById('domainResultsContainer');
        const mainResult = document.getElementById('mainResult');
        const suggestionsList = document.getElementById('suggestionsList');
        const input = document.getElementById('domainInput').value.trim();
        const csrf = document.querySelector('input[name="_token"]').value;
        const now = Date.now();

        if (lastDomainSubmission.value === input && now - lastDomainSubmission.time < 750) return;
        lastDomainSubmission = { value: input, time: now };

        domainSearchVersion += 1;
        const searchVersion = domainSearchVersion;
        stopSuggestionPolling();
        activeDomainSearch?.abort();
        activeDomainSearch = new AbortController();

        btn.disabled = true;
        btnText.classList.add('hidden');
        loader.classList.remove('hidden');
        resultsContainer.classList.add('hidden');
        mainResult.innerHTML = '';
        suggestionsList.innerHTML = suggestionSkeletons();

        try {
            const res = await fetch("{{ route('domain.search') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ domain: input }),
                signal: activeDomainSearch.signal
            });
            const data = await res.json();

            if (searchVersion !== domainSearchVersion) return;

            if (!res.ok || !data.ok) {
                alert(data.message || 'Error occurred');
                suggestionsList.innerHTML = '';
                return;
            }

            resultsContainer.classList.remove('hidden');
            const isAvail = data.searched.status === 'available';
            const statusColor = isAvail ? 'text-[#3e6b03]' : 'text-red-600';
            const statusIcon = isAvail ? 'fa-check-circle' : 'fa-times-circle';
            const statusText = data.searched.status === 'unknown'
                ? 'Temporarily unavailable'
                : (isAvail ? 'Available!' : 'Taken');

            let priceHtml = '';
            let actionBtn = '';

            if (isAvail) {
                const price = data.searched.price ? `$${data.searched.price}` : '';
                if (price) {
                    priceHtml = `<span class="text-2xl font-bold text-[#262626]">${price}<span class="text-xs text-[#757575] font-normal">/yr</span></span>`;
                }
                actionBtn = `<a href="${whmcsDomainOrderUrl(data.searched.domain)}" class="ho-btn-lime whitespace-nowrap">Add to Cart</a>`;
            } else {
                actionBtn = `<button type="button" disabled class="bg-gray-200 text-gray-500 font-bold py-3 px-6 rounded-2xl cursor-not-allowed whitespace-nowrap">${data.searched.status === 'unknown' ? 'Try again' : 'Unavailable'}</button>`;
            }

            mainResult.innerHTML = `
                <div class="flex items-center gap-4 w-full md:w-auto overflow-hidden">
                    <i class="fas ${statusIcon} ${statusColor} text-3xl shrink-0"></i>
                    <div class="truncate">
                        <div class="text-xl md:text-2xl font-bold text-[#262626] truncate px-1">${data.searched.domain}</div>
                        <div class="text-sm ${statusColor} font-bold">${statusText}</div>
                    </div>
                </div>
                <div class="flex items-center gap-4 md:gap-6 mt-4 md:mt-0 w-full md:w-auto justify-between md:justify-end">
                    ${priceHtml}
                    ${actionBtn}
                </div>
            `;

            if (data.suggestion_token) {
                const skeletonCount = Math.min(Math.max(Number(data.suggestions_expected) || 1, 1), 4);
                suggestionsList.innerHTML = suggestionSkeletons(skeletonCount);
                pollSuggestionStatus(data.suggestion_token, csrf, searchVersion, Date.now());
            } else {
                suggestionsList.innerHTML = '<div class="px-2 text-sm text-[#555555]">No suggestions available.</div>';
            }
        } catch (err) {
            if (err.name === 'AbortError') return;
            console.error(err);
            alert('Connection error while searching.');
            suggestionsList.innerHTML = '';
        } finally {
            if (searchVersion !== domainSearchVersion) return;
            btn.disabled = false;
            btnText.classList.remove('hidden');
            loader.classList.add('hidden');
        }
    });
});

function renderAvailableSuggestion(suggestion) {
    if (suggestion.status !== 'available') return false;
    const price = suggestion.price ? `$${suggestion.price}` : '';
    const orderUrl = whmcsDomainOrderUrl(suggestion.domain);
    const html = `
        <div class="domain-suggestion-result flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 rounded-2xl bg-[#f7f7f7] border border-[rgba(32,32,32,0.06)] hover:border-[#accc54] transition-all gap-4">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-[#3e6b03]" aria-hidden="true"></i>
                <span class="text-base sm:text-lg font-bold text-[#262626] truncate">${suggestion.domain}</span>
            </div>
            <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                <span class="font-bold text-[#262626] text-base sm:text-lg">${price}</span>
                <a href="${orderUrl}" class="ho-btn-lime !py-2 !px-5 text-sm w-full sm:w-auto justify-center">Select</a>
            </div>
        </div>
    `;
    const firstSkeleton = document.querySelector('#suggestionsList .domain-suggestion-skeleton');
    if (firstSkeleton) {
        firstSkeleton.insertAdjacentHTML('beforebegin', html);
    } else {
        document.getElementById('suggestionsList').insertAdjacentHTML('beforeend', html);
    }
    return true;
}

function finishSuggestionLoading(message = '') {
    const suggestionsList = document.getElementById('suggestionsList');
    suggestionsList.querySelectorAll('.domain-suggestion-skeleton').forEach(item => item.remove());
    if (!suggestionsList.querySelector('.domain-suggestion-result')) {
        suggestionsList.innerHTML = `<div class="px-2 py-3 text-sm text-[#555555]">${message || 'No available alternative domains were found.'}</div>`;
    }
}

async function pollSuggestionStatus(token, csrf, searchVersion, startedAt) {
    if (searchVersion !== domainSearchVersion) return;
    if (Date.now() - startedAt >= 17000) {
        finishSuggestionLoading('Alternative domains are taking longer than expected. Please try again.');
        return;
    }
    try {
        const res = await fetch("{{ route('domain.suggestions.status') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ token: token }),
            signal: activeDomainSearch?.signal
        });
        const data = await res.json();
        if (searchVersion !== domainSearchVersion) return;
        if (!res.ok || !data.ok) {
            finishSuggestionLoading('Alternative domains are temporarily unavailable.');
            return;
        }
        const results = Array.isArray(data.results) ? data.results : [];
        results.forEach(result => {
            document.querySelector('#suggestionsList .domain-suggestion-skeleton')?.remove();
            if (result?.suggestion) renderAvailableSuggestion(result.suggestion);
        });
        if (data.done) {
            finishSuggestionLoading();
            return;
        }
        if (!document.querySelector('#suggestionsList .domain-suggestion-skeleton')) {
            document.getElementById('suggestionsList').insertAdjacentHTML('beforeend', suggestionSkeletons(1));
        }
        activeSuggestionTimer = setTimeout(
            () => pollSuggestionStatus(token, csrf, searchVersion, startedAt),
            results.length > 0 ? 750 : 1250
        );
    } catch (e) {
        if (e.name === 'AbortError') return;
        console.error('Error fetching suggestion', e);
        finishSuggestionLoading('Alternative domains are temporarily unavailable.');
    }
}
</script>
</x-hosting-layout>
