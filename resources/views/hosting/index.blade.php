<x-hosting-layout>
    <!-- cch-page-presentation:v2 -->
    @section('title', 'CloudCareHost: Scalable Cloud & SSD Web Hosting')
    @section('meta_title', 'CloudCareHost: Scalable Cloud & SSD Web Hosting')
    @section('meta_description', "Scale your website with CloudCareHost's optimized servers. Get daily backups, free SSL, and 24/7 support across all hosting plans starting at $2.99/mo.")

    <section class="hosting-overview-hero relative isolate overflow-hidden bg-[#062b50] px-4 py-14 text-white sm:py-20 lg:py-24">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_80%_20%,rgba(14,165,233,.22),transparent_42%),radial-gradient(ellipse_at_10%_100%,rgba(14,165,233,.12),transparent_45%)]"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.08fr_.92fr] lg:gap-16">
            <div class="max-w-3xl">
                <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-sky-200/20 bg-white/[.07] px-4 py-2 text-xs font-semibold uppercase tracking-[.16em] text-sky-100">
                    <span class="h-2 w-2 rounded-full bg-sky-400 shadow-[0_0_12px_rgba(56,189,248,.9)]"></span>
                    Hosting for what’s next
                </p>
                <h1 class="max-w-3xl text-4xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Scalable Cloud &amp; SSD Web Hosting
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-7 text-sky-100/80 sm:text-lg sm:leading-8">
                    Speed up your site and grow with confidence. Find hosting for websites, online stores, and applications, backed by daily backups, free SSL, and 24/7 support.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="#hosting-options" class="cch-btn cch-btn-lg w-full sm:w-auto">Explore Hosting Plans <span class="ml-2" aria-hidden="true">↓</span></a>
                    <a href="{{ route('hosting.compare') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/20 px-5 font-semibold text-white transition hover:border-white/50 hover:bg-white/5">Compare plans</a>
                </div>
                <div class="mt-9 flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-sky-100/80">
                    <span class="inline-flex items-center gap-2"><i class="fas fa-check text-sky-300" aria-hidden="true"></i> SSD-powered speed</span>
                    <span class="inline-flex items-center gap-2"><i class="fas fa-check text-sky-300" aria-hidden="true"></i> Free SSL</span>
                    <span class="inline-flex items-center gap-2"><i class="fas fa-check text-sky-300" aria-hidden="true"></i> 24/7 support</span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute -inset-5 -z-10 rounded-[2rem] bg-sky-400/10 blur-2xl"></div>
                <div class="rounded-[1.75rem] border border-white/15 bg-slate-950/30 p-5 shadow-2xl shadow-slate-950/25 backdrop-blur sm:p-7">
                    <div class="flex items-center justify-between border-b border-white/10 pb-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[.15em] text-sky-200/70">CloudCareHost platform</p>
                            <p class="mt-1 text-lg font-bold text-white">Ready for your next launch</p>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-300/10 px-3 py-1.5 text-xs font-semibold text-emerald-200"><span class="h-2 w-2 rounded-full bg-emerald-300"></span>Protected</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[.06] p-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-400/15 text-sky-200"><i class="fas fa-bolt" aria-hidden="true"></i></span>
                            <div class="min-w-0"><p class="font-semibold text-white">Fast SSD storage</p><p class="mt-0.5 text-sm text-slate-300">Responsive performance for everyday traffic</p></div>
                            <i class="fas fa-check ml-auto text-sky-300" aria-hidden="true"></i>
                        </div>
                        <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[.06] p-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-400/15 text-indigo-200"><i class="fas fa-shield-halved" aria-hidden="true"></i></span>
                            <div class="min-w-0"><p class="font-semibold text-white">Security built in</p><p class="mt-0.5 text-sm text-slate-300">SSL and backup options to protect your site</p></div>
                            <i class="fas fa-check ml-auto text-sky-300" aria-hidden="true"></i>
                        </div>
                        <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[.06] p-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-400/15 text-emerald-200"><i class="fas fa-headset" aria-hidden="true"></i></span>
                            <div class="min-w-0"><p class="font-semibold text-white">People here to help</p><p class="mt-0.5 text-sm text-slate-300">Reach support any time, day or night</p></div>
                            <i class="fas fa-check ml-auto text-sky-300" aria-hidden="true"></i>
                        </div>
                    </div>
                    <p class="mt-5 text-center text-xs text-slate-400">Choose a plan that fits today and can grow with you.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="hosting-options" class="cch-page-section bg-slate-50 px-4 py-14 sm:py-20">
        <div class="mx-auto max-w-7xl">
            <header class="mx-auto mb-11 max-w-3xl text-center">
                <p class="mb-3 text-xs font-bold uppercase tracking-[.17em] text-sky-700">Explore your options</p>
                <h2 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Find the Right Hosting for Your Website</h2>
                <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-slate-600">Compare hosting types and starting prices in your selected currency. Each plan is designed for a different stage of your online journey.</p>
            </header>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($hostingCards as $card)
                    <article class="group flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-slate-900/5"
                        data-hosting-price-card data-collection="{{ $card['collection'] }}">
                        <div class="flex flex-1 flex-col p-6 sm:p-7">
                            <div class="mb-5 flex items-start justify-between gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-100 to-blue-50 text-xl text-sky-700 ring-1 ring-sky-100" aria-hidden="true">
                                    <i class="fas {{ $card['icon'] }}"></i>
                                </div>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold uppercase tracking-[.12em] text-slate-500">Hosting plan</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-950">{{ $card['name'] }}</h3>
                            <p class="mt-3 flex-1 text-sm leading-6 text-slate-600">{{ $card['description'] }}</p>
                            <div class="mt-7 flex items-end justify-between gap-3 border-t border-slate-100 pt-5">
                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold uppercase tracking-[.13em] text-slate-500">Starting from</p>
                                    <p class="mt-1 whitespace-nowrap text-2xl font-extrabold tracking-tight text-slate-950" aria-live="polite">
                                        <span data-price-currency>{{ $card['currency_symbol'] }}</span><span data-price-amount>{{ $card['starting_price'] !== null ? number_format($card['starting_price'], $card['decimal_places']) : 'See plans' }}</span><span class="ml-1 text-sm font-medium text-slate-500 {{ $card['starting_price'] === null ? 'hidden' : '' }}">/mo</span>
                                    </p>
                                </div>
                                <a href="{{ route($card['route']) }}" aria-label="View {{ $card['name'] }} plans" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700 transition group-hover:bg-sky-600 group-hover:text-white">
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cch-page-section bg-white px-4 py-14 sm:py-20">
        <div class="mx-auto max-w-7xl rounded-[1.75rem] bg-slate-950 px-6 py-9 text-white sm:px-10 sm:py-12">
            <div class="grid items-center gap-8 lg:grid-cols-[1fr_auto]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-sky-300">A little help goes a long way</p>
                    <h2 class="mt-3 text-2xl font-bold leading-tight sm:text-3xl">Not sure which hosting plan fits?</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">Compare plan features or talk with our team to find the right setup for your website.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
                    <a href="{{ route('hosting.compare') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-sky-500 px-5 font-semibold text-white transition hover:bg-sky-600">Compare hosting</a>
                    <a href="{{ route('contact') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/20 px-5 font-semibold text-white transition hover:bg-white/10">Contact our team</a>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const cards = Array.from(document.querySelectorAll('[data-hosting-price-card]'));
                if (!cards.length) return;
                let activeCurrencyCode = '';
                let requestVersion = 0;

                async function loadHostingPrices(currencyCode) {
                    const code = String(currencyCode || localStorage.getItem('cch_currency') || 'USD').toUpperCase();
                    if (code === activeCurrencyCode) return;
                    activeCurrencyCode = code;
                    const version = ++requestVersion;
                    try {
                        const response = await fetch('/api/hosting-prices?currency=' + encodeURIComponent(code), {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!response.ok) throw new Error('Hosting price API returned ' + response.status);
                        const data = await response.json();
                        if (version !== requestVersion) return;

                        const places = Number(data.currency?.decimal_places ?? 2);
                        const locale = data.currency?.code === 'INR' ? 'en-IN' : 'en-US';
                        cards.forEach(function (card) {
                            const starting = data.starting_prices?.[card.dataset.collection];
                            const amount = card.querySelector('[data-price-amount]');
                            const symbol = card.querySelector('[data-price-currency]');
                            const suffix = card.querySelector('.text-sm.font-medium');
                            symbol.textContent = data.currency?.symbol || '';
                            if (!starting || !Number.isFinite(Number(starting.amount))) {
                                amount.textContent = 'See plans';
                                suffix?.classList.add('hidden');
                                return;
                            }
                            amount.textContent = new Intl.NumberFormat(locale, {
                                minimumFractionDigits: places,
                                maximumFractionDigits: places
                            }).format(Number(starting.amount));
                            suffix?.classList.remove('hidden');
                        });
                    } catch (error) {
                        console.error('Unable to load hosting overview prices', error);
                    }
                }

                const storedCurrency = localStorage.getItem('cch_currency');
                loadHostingPrices(storedCurrency || 'USD');

                const ready = window.cchCurrencyReady && typeof window.cchCurrencyReady.then === 'function'
                    ? window.cchCurrencyReady
                    : Promise.resolve(storedCurrency || 'USD');

                ready.then(loadHostingPrices).catch(function () {
                    loadHostingPrices(localStorage.getItem('cch_currency') || 'USD');
                });
                window.addEventListener('cch:currency-ready', function (event) {
                    loadHostingPrices(event.detail?.code || 'USD');
                });
            });
        </script>
    @endpush
</x-hosting-layout>
