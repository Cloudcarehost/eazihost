<x-user-layout>
<!-- cch-page-presentation:v2 -->
@section('title', 'Buy a Domain Name | Find Your Perfect Web Address')
@section('meta_description', 'Find the perfect domain for your brand, business or idea. Search, register & manage your domain with ease and make your mark online.')
@section('meta_keywords', 'buy domain, domain registration, cheap domain names, best domain provider, register domain online, domain search tool, affordable domains, secure domain registration, domain with free dns')
@section('meta_author', 'EaziHost')

<div class="ho-page bg-white text-[#262626]">

  {{-- 1. HERO + DOMAIN SEARCH BAR --}}
  <section class="pt-8 pb-12 md:pt-12 lg:pt-[72px] md:pb-[64px] bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="max-w-4xl mx-auto text-center">
        <span class="ho-kicker inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-5">
          <span class="w-1.5 h-1.5 rounded-full bg-[#262626]"></span>
          Domain Name Registration
        </span>

        <h1 class="text-[#262626] m-0 font-medium text-[38px] sm:text-[48px] xl:text-[56px] leading-[1.18] tracking-[-0.015em] mb-5">
          Find Your <span class="ho-ai-gradient-strong font-bold">Perfect Domain</span>
        </h1>

        <p class="text-base sm:text-lg text-[#555555] leading-relaxed max-w-2xl mx-auto mb-8">
          Search, register, and manage your domain name with free DNS controls, transparent renewals, WHOIS privacy options, and 24/7 support.
        </p>

        {{-- HostOnce-styled Domain Search Box --}}
        <div class="hosting-plan-prompt max-w-2xl mx-auto mb-8">
          <div class="p-2">
            <form id="domainSearchForm" class="flex flex-col sm:flex-row items-stretch gap-2">
              <div class="flex items-center flex-1 px-3 bg-[#f7f7f7] rounded-xl">
                <i class="fas fa-search text-[#757575] mr-3"></i>
                <input type="text" id="domainInput" placeholder="Find your new domain (e.g. example.com)" class="w-full py-3.5 bg-transparent text-[#262626] placeholder-[#757575] text-sm sm:text-base focus:outline-none border-0" />
              </div>
              <button type="submit" id="searchButton" class="ho-btn-lime justify-center shrink-0 !rounded-xl !px-7">
                <span id="buttonText">Search Domain</span>
                <span id="buttonSpinner" class="hidden ml-2"><i class="fas fa-circle-notch fa-spin"></i></span>
              </button>
            </form>
          </div>
        </div>

        {{-- Quick TLD Pricing Pills --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-3xl mx-auto">
          @foreach ($tldPricing as $tld)
            @if (in_array($tld->tld, ['com', 'in', 'org']))
            <div class="bg-[#f7f7f7] border border-[rgba(32,32,32,0.06)] rounded-2xl p-5 flex items-center justify-between hover:border-[#accc54] transition-colors">
              <span class="text-2xl font-bold text-[#262626]">.{{ $tld->tld }}</span>
              <span class="px-3 py-1 rounded-full bg-[#caf355] text-[#262626] font-bold text-sm">${{ $tld->price }}/yr</span>
            </div>
            @endif
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- 2. RESULTS SECTION (Initially Hidden) --}}
  <section id="resultsSection" class="bg-[#f7f7f7] border-y border-[rgba(32,32,32,0.06)] py-12 hidden">
    <div class="mx-auto max-w-6xl px-5 sm:px-6">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <h2 class="text-2xl md:text-3xl font-medium text-[#262626]">Domain Search Results</h2>
        <div class="flex items-center gap-3">
          <label for="currencySelect" class="text-sm text-[#555555] font-medium">Currency</label>
          <div class="relative">
            <select id="currencySelect" aria-label="Choose currency" class="appearance-none bg-white border border-[rgba(32,32,32,0.12)] text-[#262626] w-44 pl-4 pr-10 py-2 rounded-full text-sm font-medium focus:outline-none focus:border-[#262626]"></select>
            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
              <svg class="w-4 h-4 text-[#555555]" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6 8l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
          </div>
        </div>
      </div>

      <div id="searchedResult" class="mb-10"></div>

      <div id="suggestionsSection" class="mt-10">
        <h3 class="text-xl font-medium text-[#262626] mb-6 flex items-center gap-2">
          <span class="w-8 h-8 rounded-xl bg-[#caf355] text-[#262626] inline-flex items-center justify-center text-sm"><i class="fas fa-lightbulb"></i></span>
          Suggested Alternatives
        </h3>
        <div id="suggestionsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
        <div id="suggestionsLoader" class="col-span-full text-center py-8 text-[#555555] hidden">
          <i class="fas fa-circle-notch fa-spin text-2xl mb-3 text-[#3e6b03]"></i>
          <p class="text-sm font-medium">Loading suggestions...</p>
        </div>
      </div>
    </div>
  </section>

  {{-- Error Toast --}}
  <div id="errorMessage" class="fixed top-4 right-4 px-4 py-3 rounded-xl shadow-lg hidden z-50 bg-[#262626] border border-red-400 text-white">
    <div class="flex items-center text-sm">
      <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>
      <span id="errorText"></span>
      <button id="closeError" type="button" class="ml-4 text-neutral-300 hover:text-white"><i class="fas fa-times"></i></button>
    </div>
  </div>

  {{-- 3. WHY YOU NEED THE PERFECT DOMAIN NAME (BENTO GRID) --}}
  <section class="py-16 lg:py-24 bg-[#f7f7f7]">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Your Online Identity</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium text-[#262626] mb-3">Why You Need the Perfect Domain Name</h2>
        <p class="text-base sm:text-lg text-[#555555]">Your domain name is more than just a web address—it is the first impression of your brand.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-8 border border-[rgba(32,32,32,0.06)]">
          <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-5"><i class="fas fa-shield-alt"></i></div>
          <h3 class="text-xl font-bold text-[#262626] mb-2">Build Trust &amp; Credibility</h3>
          <p class="text-sm text-[#555555] leading-relaxed">A clean, memorable domain makes your website look professional and reliable in the eyes of visitors and helps build brand confidence online.</p>
        </div>
        <div class="ho-bento-blue p-8">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-5"><i class="fas fa-fingerprint"></i></div>
          <h3 class="text-xl font-bold text-[#262626] mb-2">Strengthen Brand Identity</h3>
          <p class="text-sm text-[#555555] leading-relaxed">Keep customers coming back effortlessly with a short, easy-to-spell name that matches your company and custom @yourdomain email.</p>
        </div>
        <div class="ho-bento-lime p-8">
          <div class="w-11 h-11 rounded-2xl bg-[#caf355] text-[#262626] flex items-center justify-center mb-5"><i class="fas fa-chart-line"></i></div>
          <h3 class="text-xl font-bold text-[#262626] mb-2">Secure Your Digital Future</h3>
          <p class="text-sm text-[#555555] leading-relaxed">Protect your brand across key extensions early so your web presence grows seamlessly alongside your business.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- 4. DARK SHOWCASE: INSTANT REGISTRATION, TRANSFER & MANAGEMENT --}}
  <section class="ho-dark-showcase py-16 lg:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] space-y-12">
      <div class="max-w-3xl">
        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#262626] text-[#caf355] text-xs font-bold uppercase tracking-wider mb-4">Complete Domain Control</span>
        <h2 class="text-3xl md:text-4xl lg:text-[44px] font-medium leading-tight mb-3">Why Choose EaziHost Instant Domain Registration?</h2>
        <p class="text-base text-neutral-300">Fast activation, clear renewals, full DNS tools, domain lock security, and friction-free transfers.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-8">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-5"><i class="fas fa-bolt"></i></div>
          <h3 class="text-xl font-medium mb-2">Secure Your Domain Instantly</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">Real-time availability lookup paired with instant registration and DNS provisioning in minutes.</p>
        </div>
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-8">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-5"><i class="fas fa-exchange-alt"></i></div>
          <h3 class="text-xl font-medium mb-2">Easy &amp; Secure Domain Transfer</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">Unlock at your current registrar, enter the authorization code, and consolidate renewals with 24/7 assistance.</p>
        </div>
        <div class="bg-[#171717] border border-white/10 rounded-3xl p-8">
          <div class="w-11 h-11 rounded-2xl bg-[#262626] text-[#caf355] flex items-center justify-center mb-5"><i class="fas fa-sliders-h"></i></div>
          <h3 class="text-xl font-medium mb-2">Seamless DNS Management</h3>
          <p class="text-sm text-neutral-400 leading-relaxed">Edit A, CNAME, MX, and TXT records, update nameservers, manage renewals, and configure registrar lock cleanly.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- 5. TWO-COLUMN HOSTONCE FAQ ACCORDION --}}
  <section class="py-16 lg:py-24 bg-white">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        <div class="lg:col-span-4 lg:sticky lg:top-28">
          <span class="ho-kicker inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4">FAQ</span>
          <h2 class="text-3xl md:text-4xl font-medium text-[#262626] leading-tight mb-4">Frequently Asked Questions</h2>
          <p class="text-base text-[#555555] mb-6">Answers about domain extensions, WHOIS privacy, transfers, and registration.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime">Need Transfer Help?</a>
        </div>

        <div class="lg:col-span-8 space-y-3.5">
          @foreach([
            ['How do I choose the best domain name for my website?', 'Pick a short, memorable name that reflects your brand and is easy to spell. Prefer a relevant keyword if possible and choose a familiar extension like .com unless a niche TLD fits your audience.'],
            ['What are domain extensions, and which one should I choose?', 'Extensions (TLDs) like .com, .net, or .org tell users what your site is about. For businesses and ecommerce, .com is usually best; choose country or niche TLDs like .in when matching your local audience.'],
            ['How do I register a domain with you?', 'Search for your desired name with our tool above, pick an available result, and complete checkout. Your domain and DNS tools become active right away.'],
            ['Can I transfer my existing domain to your platform?', 'Yes. Unlock the domain at your current registrar, get the authorization (EPP) code, and initiate the transfer. We guide you through moving DNS smoothly.'],
            ['What is WHOIS privacy, and why should I enable it?', 'WHOIS privacy hides your personal contact details from public WHOIS lookups, reducing spam and protecting privacy.'],
            ['What happens if my domain expires?', 'Your site and email go offline, though most domains enter a 30-day grace period where you can renew before redemption fees apply.'],
            ['What payment options do you accept for domain registration?', 'We accept major cards and supported online payment options across flexible multi-year registration terms.']
          ] as $faq)
          <div class="bg-[#f7f7f7] rounded-2xl border border-[rgba(32,32,32,0.08)] overflow-hidden">
            <button type="button" class="faq-toggle w-full px-6 py-5 text-left font-medium text-[#262626] flex justify-between items-center focus:outline-none hover:bg-white transition-colors" aria-expanded="false">
              <span class="pr-6 text-base">{{ $faq[0] }}</span>
              <i class="fas fa-chevron-down text-xs text-[#262626] transition-transform duration-200 shrink-0"></i>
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
  <section class="launch-cta" aria-labelledby="domain-launch-cta-heading">
    <div class="launch-cta__colors" aria-hidden="true"></div>
    <div class="launch-cta__inner">
      <div class="launch-cta__copy">
        <div class="launch-cta__badge">
          <span class="w-2.5 h-2.5 rounded-full bg-[#caf355]"></span>
          <span>COMPLETE YOUR LAUNCH</span>
        </div>
        <h2 id="domain-launch-cta-heading">Pair Your Domain with Fast Hosting</h2>
        <p class="launch-cta__subtitle">Connect your new domain seamlessly to Shared, WordPress, WooCommerce, or VPS hosting in one click.</p>
      </div>
      <div class="launch-cta__services">
        <div class="launch-cta__links">
          <div class="launch-cta__row">
            <a href="{{ route('hosting.shared') }}"><span>Shared Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('hosting.wordpress') }}"><span>WordPress Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
          </div>
          <div class="launch-cta__row">
            <a href="{{ route('hosting.vps') }}"><span>VPS Hosting</span><span class="launch-cta__arrow">&rarr;</span></a>
            <a href="{{ route('ssl') }}"><span>SSL Certificates</span><span class="launch-cta__arrow">&rarr;</span></a>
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
  "@@type": "Product",
  "name": "Domain Registration",
  "brand": { "@@type": "Brand", "name": "EaziHost" },
  "description": "Register domains instantly with EaziHost. Free DNS, WHOIS privacy options, and 24/7 support.",
  "url": "{{ url()->current() }}",
  "category": "Domain services",
  "offers": {
    "@@type": "AggregateOffer",
    "priceCurrency": "USD",
    "lowPrice": "1.00",
    "offerCount": "{{ count($tldPricing) }}"
  }
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    { "@@type": "Question", "name": "How do I choose the best domain name?", "acceptedAnswer": { "@@type": "Answer", "text": "Choose a short, memorable name that represents your brand. Use common extensions such as .com where possible." } },
    { "@@type": "Question", "name": "How do I register a domain?", "acceptedAnswer": { "@@type": "Answer", "text": "Search for your domain using our tool, select an available option, and complete checkout. Setup is instant." } },
    { "@@type": "Question", "name": "Can I transfer my domain to EaziHost?", "acceptedAnswer": { "@@type": "Answer", "text": "Yes, you can transfer your domain by unlocking it and providing the authorization code from your current registrar." } },
    { "@@type": "Question", "name": "What is WHOIS privacy?", "acceptedAnswer": { "@@type": "Answer", "text": "WHOIS privacy hides your personal contact information from public domain lookup to reduce spam and protect privacy." } }
  ]
}
</script>
@endpush

<script>
document.addEventListener('DOMContentLoaded', function () {
    const faqToggles = document.querySelectorAll('.faq-toggle');
    faqToggles.forEach(toggle => {
        toggle.addEventListener('click', function () {
            const content = this.parentElement.querySelector('.faq-content');
            const icon = this.querySelector('i');
            if (content) content.classList.toggle('hidden');
            if (icon) icon.classList.toggle('rotate-180');
        });
    });

    const searchForm = document.getElementById('domainSearchForm');
    const domainInput = document.getElementById('domainInput');
    const resultsSection = document.getElementById('resultsSection');
    const searchedResult = document.getElementById('searchedResult');
    const suggestionsContainer = document.getElementById('suggestionsContainer');
    const searchButton = document.getElementById('searchButton');
    const buttonText = document.getElementById('buttonText');
    const buttonSpinner = document.getElementById('buttonSpinner');
    const errorMessage = document.getElementById('errorMessage');
    const errorText = document.getElementById('errorText');
    const closeError = document.getElementById('closeError');
    const suggestionsLoader = document.getElementById('suggestionsLoader');
    const currencySelect = document.getElementById('currencySelect');

    if (closeError) closeError.addEventListener('click', () => errorMessage && errorMessage.classList.add('hidden'));

    function getCsrf() {
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        return tokenMeta ? tokenMeta.getAttribute('content') : '';
    }

    let currencyData = { base: 'USD', list: [], map: {} };
    let activeCurrency = 'USD';

    function formatMoney(n, decimals = 2) {
        const num = Number(n);
        if (!isFinite(num)) return '—';
        return num.toFixed(decimals);
    }

    function initCurrencyDropdown(currencyPayload) {
        if (!currencyPayload || !currencyPayload.list) return;
        currencyData.base = currencyPayload.base || 'USD';
        currencyData.list = currencyPayload.list;
        currencyData.map = {};
        currencyPayload.list.forEach(c => { currencyData.map[c.code] = c; });
        activeCurrency = currencyData.base;
        if (!currencySelect) return;
        currencySelect.innerHTML = '';
        currencyPayload.list.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.code;
            opt.textContent = c.code + (c.prefix ? ' (' + c.prefix.trim() + ')' : '');
            if (c.code === activeCurrency) opt.selected = true;
            currencySelect.appendChild(opt);
        });
        currencySelect.addEventListener('change', function () {
            activeCurrency = this.value;
            updateDisplayedPrices();
        });
    }

    function updateDisplayedPrices() {
        const cards = document.querySelectorAll('.domain-card');
        const baseCurrency = currencyData.base;
        const target = currencyData.map[activeCurrency];
        if (!target || !baseCurrency) return;
        const baseRate = Number(currencyData.map[baseCurrency]?.rate ?? 1);
        const targetRate = Number(target.rate ?? 1);
        const multiplier = baseRate > 0 ? (targetRate / baseRate) : 1;

        cards.forEach(card => {
            const basePriceAttr = card.getAttribute('data-base-price');
            const priceNode = card.querySelector('.domain-price');
            if (!priceNode) return;
            if (!basePriceAttr) { priceNode.textContent = 'Price not available'; return; }
            const basePrice = parseFloat(basePriceAttr);
            if (!isFinite(basePrice)) { priceNode.textContent = 'Price not available'; return; }
            const converted = basePrice * multiplier;
            const formatted = formatMoney(converted, 2);
            const prefix = target.prefix ?? '';
            const suffix = target.suffix ?? '';
            priceNode.textContent = `${prefix}${formatted}${suffix}`;
        });
    }

    if (!searchForm) return;

    searchForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const domain = (domainInput && domainInput.value) ? domainInput.value.trim() : '';
        if (!domain) return;

        if (searchButton) searchButton.disabled = true;
        if (buttonText) buttonText.classList.add('hidden');
        if (buttonSpinner) buttonSpinner.classList.remove('hidden');

        try {
            const resp = await fetch("{{ route('domain.search') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrf()
                },
                body: JSON.stringify({ domain })
            });
            const contentType = resp.headers.get('content-type') || '';
            if (!resp.ok) {
                let errText = await resp.text();
                try { const j = JSON.parse(errText); errText = j.message || JSON.stringify(j); } catch (_) {}
                throw new Error(`API Error ${resp.status}: ${errText}`);
            }
            if (!contentType.includes('application/json')) {
                throw new Error('Unexpected non-JSON response — check server.');
            }
            const data = await resp.json();
            if (!data.ok) throw new Error(data.message || 'Unknown API error');
            if (suggestionsContainer) suggestionsContainer.innerHTML = '';
            if (data.currency) initCurrencyDropdown(data.currency);
            displayResults(data);
        } catch (err) {
            console.error(err);
            if (errorText) errorText.textContent = err.message || 'Unexpected error';
            if (errorMessage) {
                errorMessage.classList.remove('hidden');
                setTimeout(() => errorMessage.classList.add('hidden'), 6000);
            }
        } finally {
            if (searchButton) searchButton.disabled = false;
            if (buttonText) buttonText.classList.remove('hidden');
            if (buttonSpinner) buttonSpinner.classList.add('hidden');
        }
    });

    function displayResults(data) {
        if (resultsSection) resultsSection.classList.remove('hidden');
        if (data.searched && searchedResult) displayDomainCard(data.searched, 'searchedResult', true);
        if (suggestionsContainer) suggestionsContainer.innerHTML = '';

        if (Array.isArray(data.suggestions) && data.suggestions.length > 0) {
            if (suggestionsLoader) suggestionsLoader.classList.add('hidden');
            data.suggestions.forEach(suggestion => displayDomainCard(suggestion, 'suggestionsContainer', false));
            updateDisplayedPrices();
        } else if (data.suggestion_token && data.base) {
            if (suggestionsLoader) suggestionsLoader.classList.remove('hidden');
            fetchAndAppendSuggestions(data.suggestion_token, data.base)
                .finally(() => { if (suggestionsLoader) suggestionsLoader.classList.add('hidden'); });
        } else {
            if (suggestionsContainer) {
                suggestionsContainer.innerHTML = `<div class="col-span-full text-center py-8 text-[#555555]"><i class="fas fa-info-circle text-2xl mb-2"></i><p>No suggestions available at this time.</p></div>`;
            }
            if (suggestionsLoader) suggestionsLoader.classList.add('hidden');
        }
        if (resultsSection) resultsSection.scrollIntoView({ behavior: 'smooth' });
    }

    function displayDomainCard(domainData, containerId, isSearched) {
        const container = document.getElementById(containerId);
        if (!container) return;
        const isAvailable = domainData.status === 'available';
        const statusText = isAvailable ? 'Available' : 'Unavailable';
        const basePrice = (domainData.price !== undefined && domainData.price !== null) ? Number(domainData.price) : null;

        const card = document.createElement('div');
        card.className = isSearched
            ? 'domain-card bg-white rounded-3xl p-6 sm:p-8 border-2 border-[#accc54] shadow-sm'
            : 'domain-card suggestion-card bg-white rounded-2xl p-6 border border-[rgba(32,32,32,0.08)] shadow-sm';

        if (basePrice !== null && isFinite(basePrice)) {
            card.setAttribute('data-base-price', String(basePrice));
        }

        const initialPrefix = (currencyData.map[currencyData.base]?.prefix ?? '');
        const initialSuffix = (currencyData.map[currencyData.base]?.suffix ?? '');
        const initialPriceText = (basePrice !== null && isFinite(basePrice)) ? `${initialPrefix}${formatMoney(basePrice, 2)}${initialSuffix}` : 'Price not available';

        card.innerHTML = `
          <div class="flex justify-between items-start gap-3 mb-4">
            <h3 class="text-xl font-bold text-[#262626] break-all">${domainData.domain}</h3>
            <span class="px-3 py-1 rounded-full text-xs font-bold ${isAvailable ? 'bg-[#caf355] text-[#262626]' : 'bg-red-50 text-red-700'} shrink-0">${statusText}</span>
          </div>
          <div class="mb-4">
            <p class="text-xs text-[#757575] uppercase tracking-wider font-semibold mb-1">Registration</p>
            <p class="text-2xl font-bold text-[#262626] domain-price">${initialPriceText}</p>
          </div>
          ${isSearched ? `<div class="mb-4 p-3 rounded-xl bg-[#f7f7f7] text-[#262626] text-sm"><i class="fas fa-info-circle text-[#3e6b03] mr-1.5"></i> This domain is ${isAvailable ? 'available for registration' : 'already registered'}.</div>` : ''}
          <div>
            ${isAvailable ? `<a href="https://clients.cloudcarehost.com/cart.php?a=add&domain=register&query=${encodeURIComponent(domainData.domain)}&period=1" class="ho-btn-lime w-full justify-center"><i class="fas fa-cart-plus mr-2"></i> Buy Now</a>` : ''}
          </div>
        `;

        if (isSearched) {
            container.innerHTML = '';
            container.appendChild(card);
        } else {
            container.appendChild(card);
        }
        updateDisplayedPrices();
    }

    async function fetchAndAppendSuggestions(token, base) {
        if (!token || !base) return;
        const nextUrl = "{{ route('domain.suggestions.next') }}";
        const csrf = getCsrf();
        while (true) {
            try {
                const r = await fetch(nextUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ token, base })
                });
                if (!r.ok) break;
                const j = await r.json();
                if (!j.ok || j.done) break;
                if (j.suggestion) displayDomainCard(j.suggestion, 'suggestionsContainer', false);
            } catch (err) {
                console.error('Error fetching suggestion:', err);
                break;
            }
        }
    }
});
</script>
</x-user-layout>
