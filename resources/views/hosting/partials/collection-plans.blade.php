<script>
    document.addEventListener('DOMContentLoaded', function () {
        const collectionSlug = @json($collectionSlug);
        const apiUrl = @json(url('/api/plans'));
        let plans = @json($data ?? []);
        let currency = @json(data_get($data->first(), 'currency') ?? ['symbol' => '', 'decimal_places' => 2]);
        let billingCycles = @json($billingCycles);
        let activePeriod = longestAvailableCycle(billingCycles)?.code || '';
        let customerSelectedPeriod = false;

        const number = value => value === null || value === '' || Number.isNaN(Number(value))
            ? null
            : Number(value);
        const money = value => number(value)?.toFixed(Number(currency.decimal_places ?? 2)) ?? 'N/A';

        function longestAvailableCycle(cycles) {
            return cycles.reduce((longest, cycle) =>
                !longest || Number(cycle.months) > Number(longest.months) ? cycle : longest, null);
        }

        function setActiveBillingButton(period) {
            document.querySelectorAll('.billing-btn[data-period], .clay-billing-btn[data-period]').forEach(btn => {
                const active = btn.dataset.period === period;
                btn.setAttribute('aria-pressed', String(active));
                btn.classList.toggle('active', active);
                btn.classList.toggle('bg-primary-hover', active);
                btn.classList.toggle('bg-primary', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('bg-transparent', !active);
                btn.classList.toggle('text-gray-600', !active);
                btn.classList.toggle('text-slate-600', !active);
            });
        }

        function updateCard(card, plan, period) {
            const price = card.querySelector('.plan-price');
            const total = card.querySelector('.plan-total');
            const original = card.querySelector('.original-price');
            const discountBadge = card.querySelector('.discount-badge');

            if (plan.pay_type === 'free') {
                if (price) price.textContent = 'Free';
                if (total) total.textContent = 'No recurring charge';
                if (original) original.textContent = '';
                if (discountBadge) discountBadge.classList.add('hidden');

                const link = card.querySelector('a[href]');
                if (link && plan.product_url) link.href = plan.product_url;
                return;
            }

            const selectedPrice = number(plan.prices?.[period]);
            const monthlyEquivalent = number(plan.monthly_equivalents?.[period]);
            const standardPrice = number(plan.standard_period_prices?.[period]);
            const discount = number(plan.discounts?.[period]) ?? 0;
            const saveLabel = String(plan.save_labels?.[period] ?? '').trim();

            if (price) {
                Object.entries(plan.prices || {}).forEach(([cycle, value]) => {
                    price.dataset[cycle] = value ?? '';
                });
                price.dataset.curr = currency.symbol || '';
                price.textContent = `${currency.symbol || ''}${money(monthlyEquivalent)}`;
            }

            if (total) {
                total.textContent = selectedPrice === null
                    ? 'Not available'
                    : `${currency.symbol || ''}${money(selectedPrice)} ${period === 'monthly' ? 'billed monthly' : `billed ${period}`}`;
            }

            if (original) {
                original.textContent = period === 'monthly' || standardPrice === null
                    ? ''
                    : `Originally ${currency.symbol || ''}${money(standardPrice)}`;
            }

            if (discountBadge) {
                const discountText = discountBadge.querySelector('.discount-percent');
                const rounded = Math.round(discount);
                let label = String(saveLabel || '').replace(/^Save\s+/i, '').replace(/%$/, '').trim();
                const labelNum = Number(label);
                if (discountText) {
                    discountText.textContent = Number.isFinite(labelNum) && labelNum > 0
                        ? Math.round(labelNum)
                        : (rounded > 0 ? rounded : (label || rounded));
                }
                discountBadge.classList.toggle('hidden', period === 'monthly' || discount <= 0);
            }

            const link = card.querySelector('a[href]');
            if (link && plan.product_url) link.href = plan.product_url;
        }

        function applyPeriod(period) {
            activePeriod = period;
            setActiveBillingButton(period);
            const bySlug = new Map(plans.map(plan => [String(plan.slug), plan]));
            document.querySelectorAll('.plan-card[data-plan], .plan-row[data-plan]').forEach(card => {
                const plan = bySlug.get(String(card.dataset.plan));
                if (plan) updateCard(card, plan, period);
            });
        }

        function applyPlans(response) {
            const schemaElement = document.getElementById('hosting-schema');
            if (schemaElement && response.offer_catalog) {
                const schema = JSON.parse(schemaElement.textContent);
                const service = schema['@graph'].find(node => node['@type'] === 'Service');
                if (service) {
                    if (response.offer_catalog.itemListElement.length) {
                        service.hasOfferCatalog = response.offer_catalog;
                    } else {
                        delete service.hasOfferCatalog;
                    }
                    schemaElement.textContent = JSON.stringify(schema);
                }
            }
            plans = Array.isArray(response.plans) ? response.plans : [];
            currency = response.currency || currency;
            billingCycles = Array.isArray(response.billing_cycles) ? response.billing_cycles : billingCycles;
            const cyclesByCode = new Map(billingCycles.map(cycle => [String(cycle.code), cycle]));

            document.querySelectorAll('[data-hosting-starting-price]').forEach(wrapper => {
                const starting = response.starting_price;
                const amount = wrapper.querySelector('[data-starting-price-amount]');
                const saving = wrapper.querySelector('[data-starting-price-saving]');

                wrapper.classList.toggle('hidden', !starting || number(starting.amount) === null);

                if (!starting || number(starting.amount) === null) return;

                if (amount) {
                    amount.textContent = `${currency.symbol || ''}${money(starting.amount)}`;
                }

                if (saving) {
                    const rounded = Math.round(number(starting.save_percentage) ?? 0);
                    const prefix = saving.dataset.savePrefix || 'Save ';
                    saving.textContent = rounded > 0 ? `${prefix}${rounded}%` : '';
                    saving.classList.toggle('hidden', rounded <= 0);
                }
            });

            if (!customerSelectedPeriod || !cyclesByCode.has(activePeriod)) {
                activePeriod = longestAvailableCycle(billingCycles)?.code || '';
            }

            const cards = Array.from(document.querySelectorAll('.plan-card[data-plan], .plan-row[data-plan]'));
            if (!cards.length) return;

            const container = cards[0].parentElement;
            const cardsBySlug = new Map(cards.map(card => [String(card.dataset.plan), card]));
            const returnedSlugs = new Set(plans.map(plan => String(plan.slug)));
            const matchedCount = cards.filter(card => returnedSlugs.has(String(card.dataset.plan))).length;

            // Keep server-rendered cards if API slugs do not match (avoids wiping the whole table/grid)
            if (matchedCount > 0) {
                cards.forEach(card => {
                    if (!returnedSlugs.has(String(card.dataset.plan))) card.remove();
                });
                plans.forEach(plan => {
                    const card = cardsBySlug.get(String(plan.slug));
                    if (card && container) container.appendChild(card);
                });
            }

            document.querySelectorAll('.billing-btn[data-period], .clay-billing-btn[data-period]').forEach(button => {
                const period = button.dataset.period;
                const cycle = cyclesByCode.get(period);
                button.classList.toggle('hidden', !cycle);

                if (!cycle) return;

                button.dataset.months = cycle.months;

                if (!plans.length) return;

                const first = plans[0];
                const discount = number(first.discounts?.[period]) ?? 0;
                const rawLabel = String(first.save_labels?.[period] ?? '').replace(/^Save\s+/i, '').replace(/%$/, '').trim();
                const labelNum = Number(rawLabel);
                const rounded = Number.isFinite(labelNum) && labelNum > 0
                    ? Math.round(labelNum)
                    : Math.round(discount);
                const label = button.querySelector('.billing-save-label');
                if (label) {
                    label.textContent = rounded > 0 ? `Save ${rounded}%` : '';
                    label.classList.toggle('is-blank', rounded <= 0);
                }
            });

            if (activePeriod) applyPeriod(activePeriod);
        }

        document.addEventListener('click', function (event) {
            const button = event.target.closest('.billing-btn[data-period], .clay-billing-btn[data-period]');
            if (!button) return;
            if (!billingCycles.some(cycle => cycle.code === button.dataset.period)) return;
            customerSelectedPeriod = true;
            activePeriod = button.dataset.period;
            setTimeout(() => applyPeriod(activePeriod), 0);
        });

        if (activePeriod) applyPeriod(activePeriod);

        const storedCurrency = localStorage.getItem('cch_currency');
        const currencyReady = window.cchCurrencyReady && typeof window.cchCurrencyReady.then === 'function'
            ? window.cchCurrencyReady
            : Promise.resolve(storedCurrency);

        currencyReady
            .catch(() => storedCurrency)
            .then(code => fetch(`${apiUrl}?collection=${encodeURIComponent(collectionSlug)}&currency=${encodeURIComponent(code || storedCurrency || '')}`, {
                headers: { 'Accept': 'application/json' }
            }))
            .then(response => {
                if (!response.ok) throw new Error(`Plan API returned ${response.status}`);
                return response.json();
            })
            .then(applyPlans)
            .catch(error => console.error(`Unable to load ${collectionSlug} plans`, error));
    });
</script>
