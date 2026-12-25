<section id="plans" class="ho-plans-section ho-bg-tint bg-[#f7f7f7] py-16 lg:py-24 relative z-10">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-black text-gray-900 mb-6">Choose Your Plan</h2>
        <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">Compare available AI Website Builder plans and choose the resources that fit your website.</p>
        @php
            $cycles = $planData['billing_cycles'];
            $selectedCycle = $cycles->firstWhere('code', request('billing_cycle')) ?? $planData['default_billing_cycle'];
            $symbol = $planData['currency']?->symbol ?? '';
        @endphp
        @if($planData['plans']->isEmpty())
            <div class="clay-card p-8 max-w-2xl mx-auto">
                <p class="text-gray-600 mb-5">AI Website Builder plans are currently unavailable. Contact our team for current options and pricing.</p>
                <a href="{{ route('contact') }}" class="clay-btn px-6 py-3">Contact Sales</a>
            </div>
        @else
            @php
                $billingCycles = $cycles;
                $defaultBillingCycle = $selectedCycle;
                $data = $planData['plans']->map(function ($plan) {
                    $legacy = (object) [];
                    foreach ($plan['prices'] as $period => $amount) {
                        $legacy->{'usd_'.$period} = $amount;
                        $legacy->{'usd_discounted_'.$period} = $plan['discounts'][$period] ?? 0;
                    }
                    return $legacy;
                });
            @endphp
            <div class="flex justify-center mb-10">
                <div class="billing-toggle-dark flex flex-wrap justify-center rounded-2xl p-1.5 gap-1.5 max-w-full" role="group" aria-label="AI Builder billing period">
                    @include('components.billing-cycle-buttons')
                </div>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($planData['plans'] as $plan)
                    @php
                        $code = $selectedCycle?->code;
                        $price = $code ? ($plan['final_prices'][$code] ?? $plan['prices'][$code] ?? null) : null;
                        $months = max(1, (int) ($selectedCycle?->months ?? 1));
                    @endphp
                    <article class="ai-plan-card clay-card p-10 flex flex-col relative" data-plan-id="{{ $plan['id'] }}">
                        @if($plan['is_featured'] && $plan['badge_text'])
                            <div class="absolute top-0 inset-x-0 -translate-y-1/2 flex justify-center"><span class="ai-plan-badge bg-[#262626] text-[#caf355] text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider shadow-lg">{{ $plan['badge_text'] }}</span></div>
                        @endif
                        <h3 class="text-2xl font-bold text-[#262626] mb-2">{{ $plan['name'] }}</h3>
                        @if($price !== null)
                            <div class="text-4xl font-black text-[#262626] mb-3"><span class="ai-plan-price">{{ $symbol }}{{ number_format($price / $months, 2) }}</span><span class="text-sm font-medium">/mo</span></div>
                            <p class="ai-plan-total text-sm mb-6">{{ $symbol }}{{ number_format($price, 2) }} billed every {{ $months }} {{ $months === 1 ? 'month' : 'months' }}</p>
                        @else
                            <p class="mb-6">Unavailable for this billing period</p>
                        @endif
                        <ul class="text-left space-y-4 mb-8 flex-1">
                            @foreach($plan['features'] as $feature)
                                <li class="flex gap-3"><i class="fas fa-check text-green-500 mt-1" aria-hidden="true"></i><span>{{ $feature['text'] }}</span></li>
                            @endforeach
                        </ul>
                        @if($price !== null && $plan['product_url'])
                            <a href="{{ $plan['product_url'] }}{{ str_contains($plan['product_url'], '?') ? '&' : '?' }}billingcycle={{ $code }}" class="ai-plan-checkout w-full clay-btn py-4 px-5">Select Plan</a>
                        @else
                            <a href="{{ route('contact') }}" class="clay-btn py-3 px-5">Contact Sales</a>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const section = document.getElementById('plans');
    const plans = @json($planData['plans']->keyBy('id'));
    const symbol = @json($symbol);
    const buttons = [...section.querySelectorAll('.billing-btn')];
    const money = amount => symbol + Number(amount).toFixed(2);
    buttons.forEach(button => button.addEventListener('click', () => {
        const cycle = button.dataset.period;
        const months = Number(button.dataset.months) || 1;
        buttons.forEach(item => {
            const active = item === button;
            item.setAttribute('aria-pressed', String(active));
            item.classList.toggle('bg-primary-hover', active);
            item.classList.toggle('text-white', active);
            item.classList.toggle('text-gray-600', !active);
        });
        section.querySelectorAll('.ai-plan-card').forEach(card => {
            const plan = plans[card.dataset.planId];
            const amount = plan.final_prices[cycle] ?? plan.prices[cycle];
            const price = card.querySelector('.ai-plan-price');
            const total = card.querySelector('.ai-plan-total');
            if (price) price.textContent = amount === null ? 'N/A' : money(amount / months);
            if (total) total.textContent = amount === null ? 'Unavailable for this billing period' : `${money(amount)} billed every ${months} ${months === 1 ? 'month' : 'months'}`;
            const checkout = card.querySelector('.ai-plan-checkout');
            if (checkout) {
                const url = new URL(plan.product_url);
                url.searchParams.set('billingcycle', cycle);
                checkout.href = amount === null ? @json(route('contact')) : url.toString();
                checkout.textContent = amount === null ? 'Contact Sales' : 'Select Plan';
            }
        });
    }));
});
</script>
