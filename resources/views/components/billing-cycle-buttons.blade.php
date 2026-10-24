@php
    $buttonClass = $buttonClass ?? 'billing-btn px-4 py-2 rounded-md font-medium';
    $activeExtraClass = $activeExtraClass ?? '';
    $compactMobile = $compactMobile ?? false;
    $defaultBillingCycleCode = data_get($defaultBillingCycle ?? null, 'code')
        ?? data_get(\App\Support\BillingCycleCatalog::longestAvailable($billingCycles), 'code');
@endphp

@foreach($billingCycles as $billingCycle)
    @php
        $discountField = 'usd_discounted_'.$billingCycle->code;
        $priceField = 'usd_'.$billingCycle->code;
        $discountPlan = $data->first(
            static fn ($plan) => data_get($plan, $priceField) !== null
                && data_get($plan, $priceField) !== ''
        );
        $discount = (float) data_get($discountPlan, $discountField, 0);
        $responsiveClass = $compactMobile && $loop->index >= 2 ? ' hidden sm:block' : '';
        $isDefault = $billingCycle->code === $defaultBillingCycleCode;
    @endphp
    <button
        type="button"
        data-period="{{ $billingCycle->code }}"
        data-months="{{ $billingCycle->months }}"
        aria-pressed="{{ $isDefault ? 'true' : 'false' }}"
        @if($isDefault) data-default-billing-cycle="true" @endif
        class="{{ $buttonClass }} {{ $isDefault ? 'bg-primary-hover text-white '.$activeExtraClass : 'bg-transparent text-gray-600' }}{{ $responsiveClass }}"
    >
        <span class="billing-period-name">{{ $billingCycle->name }}</span>
        <span class="billing-save-label{{ $discount > 0 ? '' : ' is-blank' }}" data-save-period="{{ $billingCycle->code }}">@if($discount > 0)Save {{ (int) round($discount) }}%@endif</span>
    </button>
@endforeach
