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

    <div class="dark: overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 ">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-semibold">Plans Management</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        WHMCS fields are view-only. Local display settings remain unchanged during synchronization.
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.plans.update') }}">
                @csrf
                @method('PUT')

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 ">
                        <thead class="bg-white ">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Group</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">WHMCS ID</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product URL</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Active</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Homepage</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Most Popular</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Badge Text</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sort Order</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 ">
                            @forelse ($plans as $index => $plan)
                                <tr data-plan-row="{{ $plan->id }}">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <input type="hidden" name="plans[{{ $index }}][id]" value="{{ $plan->id }}">
                                        <div class="text-sm font-medium text-gray-900">{{ $plan->name }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $plan->group_name }}</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $plan->whmcs_pid }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-500">
                                        @if ($plan->product_url)
                                            <a href="{{ $plan->product_url }}" target="_blank" rel="noopener noreferrer" class="text-primary-hover hover:text-orange-800">
                                                {{ $plan->product_url }}
                                            </a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <input type="hidden" name="plans[{{ $index }}][is_active]" value="0">
                                        <input type="checkbox" name="plans[{{ $index }}][is_active]" value="1" data-plan-active
                                            {{ old("plans.$index.is_active", $plan->is_active) ? 'checked' : '' }}>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <input type="hidden" name="plans[{{ $index }}][show_on_homepage]" value="0">
                                        <input type="checkbox" name="plans[{{ $index }}][show_on_homepage]" value="1" data-plan-homepage
                                            {{ old("plans.$index.show_on_homepage", $plan->show_on_homepage) ? 'checked' : '' }}>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <input type="radio" name="featured_plan_id" value="{{ $plan->id }}" data-featured-plan
                                            {{ (string) old('featured_plan_id', $plans->firstWhere('is_featured', 1)?->id) === (string) $plan->id ? 'checked' : '' }}>
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="text" name="plans[{{ $index }}][badge_text]"
                                            value="{{ old("plans.$index.badge_text", $plan->badge_text) }}" maxlength="100"
                                            class="w-40 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="number" name="plans[{{ $index }}][sort_order]"
                                            value="{{ old("plans.$index.sort_order", $plan->sort_order) }}" min="0" max="4294967295" required
                                            class="w-24 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">No plans found. Run WHMCS Plan Sync first.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($plans->isNotEmpty())
                    <div class="mt-4 flex items-center justify-between">
                        <label class="inline-flex items-center text-sm text-gray-600">
                            <input type="radio" name="featured_plan_id" value="" {{ old('featured_plan_id', $plans->firstWhere('is_featured', 1)?->id) === null ? 'checked' : '' }}>
                            <span class="ml-2">No Most Popular plan</span>
                        </label>

                        <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md">
                            Save Plan Settings
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-featured-plan]').forEach(radio => {
                radio.addEventListener('change', function () {
                    if (!this.checked) return;

                    const row = this.closest('[data-plan-row]');
                    row?.querySelector('[data-plan-active]')?.setAttribute('checked', 'checked');
                    row?.querySelector('[data-plan-homepage]')?.setAttribute('checked', 'checked');
                });
            });
        });
    </script>
</x-admin-layout>
