<script>
    document.addEventListener('DOMContentLoaded', function () {
        const collectionSlug = @json($collectionSlug);
        const apiUrl = @json(url('/api/plans'));
        let plans = [];
        let currency = { symbol: '', decimal_places: 2 };
        const PERIOD_PRIORITY = ['triennially', 'biennially', 'annually', 'semiannually', 'quarterly', 'monthly'];
        let activePeriod = 'triennially';

        const number = value => value === null || value === '' || Number.isNaN(Number(value))
            ? null
            : Number(value);
        const money = value => number(value)?.toFixed(Number(currency.decimal_places ?? 2)) ?? 'N/A';

        function longestAvailablePeriod() {
            for (const period of PERIOD_PRIORITY) {
                const hasPrice = plans.some(plan => number(plan.prices?.[period]) !== null);
                if (!hasPrice) continue;
                const btn = document.querySelector(`.billing-btn[data-period="${period}"], .clay-billing-btn[data-period="${period}"]`);
                if (btn && !btn.classList.contains('hidden')) return period;
            }
            return 'monthly';
        }

        function setActiveBillingButton(period) {
            document.querySelectorAll('.billing-btn[data-period], .clay-billing-btn[data-period]').forEach(btn => {
                const active = btn.dataset.period === period;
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
            const bySlug = new Map(plans.map(plan => [String(plan.slug), plan]));
            document.querySelectorAll('.plan-card[data-plan], .plan-row[data-plan]').forEach(card => {
                const plan = bySlug.get(String(card.dataset.plan));
                if (plan) updateCard(card, plan, period);
            });
        }

        function applyPlans(response) {
            plans = Array.isArray(response.plans) ? response.plans : [];
            currency = response.currency || currency;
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
                button.classList.toggle('hidden', !plans.some(plan => number(plan.prices?.[period]) !== null));

                if (period === 'monthly' || !plans.length) return;
                const first = plans[0];
                const discount = number(first.discounts?.[period]) ?? 0;
                const rawLabel = String(first.save_labels?.[period] ?? '').replace(/^Save\s+/i, '').replace(/%$/, '').trim();
                const labelNum = Number(rawLabel);
                const rounded = Number.isFinite(labelNum) && labelNum > 0
                    ? Math.round(labelNum)
                    : Math.round(discount);
                const base = button.textContent.replace(/\s*\(Save\s+[\d.]+%\)\s*$/i, '').trim();
                button.textContent = rounded > 0 ? `${base} (Save ${rounded}%)` : base;
            });

            activePeriod = longestAvailablePeriod();
            setActiveBillingButton(activePeriod);
            applyPeriod(activePeriod);

            // Sync page-local price scripts that listen for billing clicks
            const activeBtn = document.querySelector(`.billing-btn[data-period="${activePeriod}"], .clay-billing-btn[data-period="${activePeriod}"]`);
            if (activeBtn) activeBtn.dispatchEvent(new Event('click', { bubbles: true }));
        }

        document.addEventListener('click', function (event) {
            const button = event.target.closest('.billing-btn[data-period], .clay-billing-btn[data-period]');
            if (!button) return;
            setTimeout(() => applyPeriod(button.dataset.period), 0);
        });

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
