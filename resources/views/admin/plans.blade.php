<x-admin-layout>
    <x-slot name="header">
        {{ __('Plans') }}
    </x-slot>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.plans.update') }}" class="pb-20">
        @csrf
        @method('PUT')

        <div class="dark: overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900 ">
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold">Global Plan Status</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            WHMCS fields are view-only. Disabling a plan here hides it from every page.
                        </p>
                    </div>
                    <button type="button" data-collapse-target="global-plan-status-content" aria-expanded="false"
                        class="ml-4 inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-gray-700">
                        <span data-collapse-icon class="text-sm font-bold">+</span>
                    </button>
                </div>

                <div id="global-plan-status-content" class="hidden overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 ">
                        <thead class="bg-white ">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Plan</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    WHMCS Group</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    WHMCS ID</th>
                                <th
                                    class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Product URL</th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Active</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 ">
                            @foreach ($plans as $planIndex => $plan)
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <input type="hidden" name="plans[{{ $planIndex }}][id]"
                                            value="{{ $plan->id }}">
                                        <div class="text-sm font-medium text-gray-900">{{ $plan->name }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $plan->group_name }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $plan->whmcs_pid }}
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-500">
                                        @if ($plan->product_url)
                                            <a href="{{ $plan->product_url }}" target="_blank" rel="noopener noreferrer"
                                                class="text-primary-hover hover:text-orange-800">
                                                {{ $plan->product_url }}
                                            </a>
                                        @else
                                            &mdash;
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <input type="hidden" name="plans[{{ $planIndex }}][is_active]"
                                            value="0">
                                        <input type="checkbox" name="plans[{{ $planIndex }}][is_active]"
                                            value="1" data-global-active="{{ $plan->id }}"
                                            {{ old("plans.$planIndex.is_active", $plan->is_active) ? 'checked' : '' }}>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="dark: overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold">Page-Specific Plan Display</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Manage Homepage and hosting-page visibility, featured plans, badges, and ordering.
                        </p>
                    </div>
                    <button type="button" data-collapse-target="page-specific-plan-display-content"
                        aria-expanded="false"
                        class="ml-4 inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-gray-700">
                        <span data-collapse-icon class="text-sm font-bold">+</span>
                    </button>
                </div>

                <div id="page-specific-plan-display-content" class="hidden">
                    @foreach ($collections as $collectionIndex => $collection)
                        @php
                            $items = $collectionItems->get($collection->id, collect());
                            $currentFeaturedItemId = $items->firstWhere('is_featured', 1)?->id;
                        @endphp

                        <div class="dark: overflow-hidden shadow-sm sm:rounded-lg mb-6"
                            data-collection="{{ $collection->id }}">
                            <div class="p-6 text-gray-900 ">
                                <input type="hidden" name="collections[{{ $collectionIndex }}][id]"
                                    value="{{ $collection->id }}">

                                <div class="mb-6 flex items-start justify-between">
                                    <div>
                                        <h2 class="text-2xl font-semibold">{{ $collection->name }}</h2>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Visibility, Most Popular, badge text, and ordering apply only to this page.
                                        </p>
                                    </div>
                                    <button type="button"
                                        data-collapse-target="plan-collection-content-{{ $collection->id }}"
                                        aria-expanded="false"
                                        class="ml-4 inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-gray-700">
                                        <span data-collapse-icon class="text-sm font-bold">+</span>
                                    </button>
                                </div>

                                <div id="plan-collection-content-{{ $collection->id }}" class="hidden">
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200 ">
                                            <thead class="bg-white ">
                                                <tr>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Plan</th>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        WHMCS Group</th>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        WHMCS ID</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Visible</th>
                                                    <th
                                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Most Popular</th>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Badge Text</th>
                                                    <th
                                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                        Sort Order</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200 ">
                                                @forelse ($items as $itemIndex => $item)
                                                    <tr data-collection-item>
                                                        <td class="px-4 py-4 whitespace-nowrap">
                                                            <input type="hidden"
                                                                name="collections[{{ $collectionIndex }}][items][{{ $itemIndex }}][id]"
                                                                value="{{ $item->id }}">
                                                            <input type="hidden"
                                                                name="collections[{{ $collectionIndex }}][items][{{ $itemIndex }}][plan_id]"
                                                                value="{{ $item->plan_id }}">
                                                            <div class="text-sm font-medium text-gray-900">
                                                                {{ $item->name }}</div>
                                                        </td>
                                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ $item->group_name }}</td>
                                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                                            {{ $item->whmcs_pid }}</td>
                                                        <td class="px-4 py-4 text-center">
                                                            <input type="hidden"
                                                                name="collections[{{ $collectionIndex }}][items][{{ $itemIndex }}][is_visible]"
                                                                value="0">
                                                            <input type="checkbox"
                                                                name="collections[{{ $collectionIndex }}][items][{{ $itemIndex }}][is_visible]"
                                                                value="1" data-item-visible
                                                                {{ old("collections.$collectionIndex.items.$itemIndex.is_visible", $item->is_visible) ? 'checked' : '' }}>
                                                        </td>
                                                        <td class="px-4 py-4 text-center">
                                                            <input type="radio"
                                                                name="collections[{{ $collectionIndex }}][featured_item_id]"
                                                                value="{{ $item->id }}" data-featured-item
                                                                {{ (string) old("collections.$collectionIndex.featured_item_id", $currentFeaturedItemId) === (string) $item->id ? 'checked' : '' }}>
                                                        </td>
                                                        <td class="px-4 py-4">
                                                            <input type="text"
                                                                name="collections[{{ $collectionIndex }}][items][{{ $itemIndex }}][badge_text]"
                                                                value="{{ old("collections.$collectionIndex.items.$itemIndex.badge_text", $item->badge_text) }}"
                                                                maxlength="100"
                                                                class="w-40 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                                        </td>
                                                        <td class="px-4 py-4">
                                                            <input type="number"
                                                                name="collections[{{ $collectionIndex }}][items][{{ $itemIndex }}][sort_order]"
                                                                value="{{ old("collections.$collectionIndex.items.$itemIndex.sort_order", $item->sort_order) }}"
                                                                min="0" max="4294967295" required
                                                                class="w-24 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7"
                                                            class="px-6 py-4 text-center text-sm text-gray-500">No
                                                            plans are assigned to this collection.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    @if ($items->isNotEmpty())
                                        <div class="mt-4">
                                            <label class="inline-flex items-center text-sm text-gray-600">
                                                <input type="radio"
                                                    name="collections[{{ $collectionIndex }}][featured_item_id]"
                                                    value=""
                                                    {{ old("collections.$collectionIndex.featured_item_id", $currentFeaturedItemId) === null ? 'checked' : '' }}>
                                                <span class="ml-2">No Most Popular plan for
                                                    {{ $collection->name }}</span>
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="dark: overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold">Billing Cycle Availability</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Choose which available WHMCS billing cycles are shown for every plan in each group.
                        </p>
                    </div>
                    <button type="button" data-collapse-target="billing-cycle-availability-content"
                        aria-expanded="false"
                        class="ml-4 inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-gray-700">
                        <span data-collapse-icon class="text-sm font-bold">+</span>
                    </button>
                </div>

                <div id="billing-cycle-availability-content" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-white">
                                <tr>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        WHMCS Group</th>
                                    @foreach ($billingCycles as $cycle)
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            {{ $cycle->name }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($billingGroups as $group)
                                    <tr>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $group->name }}</td>
                                        @foreach ($billingCycles as $cycle)
                                            @php
                                                $key = $group->id . ':' . $cycle->id;
                                                $setting = $billingSettings->get($key);
                                                $hasPrice = $pricedCycleKeys->has($key);
                                            @endphp
                                            <td class="px-4 py-4 text-center">
                                                @if ($setting && $hasPrice)
                                                    <input type="hidden"
                                                        name="group_billing_settings[{{ $setting->id }}]"
                                                        value="0">
                                                    <input type="checkbox"
                                                        name="group_billing_settings[{{ $setting->id }}]"
                                                        value="1"
                                                        {{ old("group_billing_settings.{$setting->id}", $setting->is_enabled) ? 'checked' : '' }}>
                                                @else
                                                    <span class="text-gray-400"
                                                        title="No WHMCS price available">&mdash;</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="dark: overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold">Default Billing Cycle</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Choose the billing cycle selected automatically when each plans page opens.
                        </p>
                    </div>
                    <button type="button" data-collapse-target="default-billing-cycle-content"
                        aria-expanded="false"
                        class="ml-4 inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-gray-700">
                        <span data-collapse-icon class="text-sm font-bold">+</span>
                    </button>
                </div>

                <div id="default-billing-cycle-content" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-white">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Page
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Default Billing Cycle
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($collections as $collectionIndex => $collection)
                                    @php
                                        $availableCycles = $collectionBillingCycles->get($collection->id, collect());
                                        $selectedCycleId = old(
                                            "collections.$collectionIndex.default_billing_cycle_id",
                                            $collection->default_billing_cycle_id
                                        );
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $collection->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $collection->slug }}</div>
                                        </td>
                                        <td class="px-4 py-4">
                                            @if ($availableCycles->isNotEmpty())
                                                <select
                                                    name="collections[{{ $collectionIndex }}][default_billing_cycle_id]"
                                                    required
                                                    class="w-full max-w-sm rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                                    @foreach ($availableCycles as $cycle)
                                                        <option value="{{ $cycle->id }}"
                                                            @selected((string) $selectedCycleId === (string) $cycle->id)>
                                                            {{ $cycle->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @else
                                                <span class="text-sm text-gray-400">No billing cycles available</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="fixed bottom-6 right-6 z-40">
            <button type="submit"
                class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md shadow-lg">
                Save Plan Settings
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-collapse-target]').forEach(button => {
                button.addEventListener('click', function() {
                    const content = document.getElementById(this.dataset.collapseTarget);
                    if (!content) return;

                    const willCollapse = !content.classList.contains('hidden');
                    content.classList.toggle('hidden');
                    this.setAttribute('aria-expanded', willCollapse ? 'false' : 'true');

                    const icon = this.querySelector('[data-collapse-icon]');
                    if (icon) icon.textContent = willCollapse ? '+' : '\u2212';
                });
            });

            document.querySelectorAll('[data-featured-item]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (!this.checked) return;

                    const row = this.closest('[data-collection-item]');
                    const visible = row?.querySelector('[data-item-visible]');
                    const planId = row?.querySelector('input[name$="[plan_id]"]')?.value;
                    const globalActive = planId ?
                        document.querySelector(`[data-global-active="${planId}"]`) :
                        null;

                    if (visible) visible.checked = true;
                    if (globalActive) globalActive.checked = true;
                });
            });
        });
    </script>
</x-admin-layout>
