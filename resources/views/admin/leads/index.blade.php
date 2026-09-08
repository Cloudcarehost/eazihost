<x-admin-layout>
    <x-slot name="header">Lead CRM</x-slot>

    @php
        $statusClass = ['new' => 'bg-blue-50 text-blue-700', 'contacted' => 'bg-indigo-50 text-indigo-700', 'qualified' => 'bg-violet-50 text-violet-700', 'proposal_sent' => 'bg-amber-50 text-amber-700', 'negotiation' => 'bg-orange-50 text-orange-700', 'won' => 'bg-emerald-50 text-emerald-700', 'lost' => 'bg-red-50 text-red-700', 'on_hold' => 'bg-gray-100 text-gray-700', 'spam' => 'bg-slate-100 text-slate-700'];
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Lead CRM</h1>
                <p class="mt-1 text-sm text-gray-500">Capture, qualify, and follow up with every sales opportunity.</p>
            </div>
            <a href="{{ route('admin.leads.create') }}" class="inline-flex items-center justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-90">
                <span class="mr-2 text-lg leading-none">+</span> Add Lead
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-gray-500">Total leads</p><p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($summary['total_leads']) }}</p><p class="mt-1 text-xs text-blue-600">{{ $summary['new_today'] }} added today</p></div>
            <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-gray-500">Active pipeline</p><p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($summary['active_leads']) }}</p><p class="mt-1 text-xs text-amber-600">Leads being worked on</p></div>
            <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm"><p class="text-sm font-medium text-gray-500">Won leads</p><p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($summary['won_leads']) }}</p><p class="mt-1 text-xs text-emerald-600">{{ $summary['conversion_rate'] }}% conversion rate</p></div>
            <a href="{{ route('admin.leads.index', ['follow_up' => 'overdue']) }}" class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm transition hover:border-red-300"><p class="text-sm font-medium text-gray-500">Overdue follow-ups</p><p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($summary['overdue_follow_ups']) }}</p><p class="mt-1 text-xs text-red-600">Requires attention</p></a>
        </div>

        <form method="GET" action="{{ route('admin.leads.index') }}" class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-100">
            <div class="grid gap-3 md:grid-cols-2 lg:grid-cols-6">
                <input name="search" value="{{ $filters['search'] ?? '' }}" class="rounded-lg border-gray-200 text-sm focus:border-primary focus:ring-primary lg:col-span-2" placeholder="Search name, email, phone or code">
                <select name="status" class="rounded-lg border-gray-200 text-sm focus:border-primary focus:ring-primary"><option value="">All statuses</option>@foreach(\App\Models\Lead::STATUSES as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select>
                <select name="priority" class="rounded-lg border-gray-200 text-sm focus:border-primary focus:ring-primary"><option value="">All priorities</option>@foreach(\App\Models\Lead::PRIORITIES as $priority)<option value="{{ $priority }}" @selected(($filters['priority'] ?? '') === $priority)>{{ ucfirst($priority) }}</option>@endforeach</select>
                <select name="assigned_to" class="rounded-lg border-gray-200 text-sm focus:border-primary focus:ring-primary"><option value="">All owners</option>@foreach($owners as $owner)<option value="{{ $owner->id }}" @selected((string) ($filters['assigned_to'] ?? '') === (string) $owner->id)>{{ $owner->name }}</option>@endforeach</select>
                <select name="follow_up" class="rounded-lg border-gray-200 text-sm focus:border-primary focus:ring-primary"><option value="">All follow-ups</option><option value="overdue" @selected(($filters['follow_up'] ?? '') === 'overdue')>Overdue</option><option value="today" @selected(($filters['follow_up'] ?? '') === 'today')>Due today</option><option value="upcoming" @selected(($filters['follow_up'] ?? '') === 'upcoming')>Upcoming</option><option value="none" @selected(($filters['follow_up'] ?? '') === 'none')>None scheduled</option></select>
            </div>
            <div class="mt-3 flex items-center gap-3"><button class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Apply filters</button><a href="{{ route('admin.leads.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900">Reset</a></div>
        </form>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4"><h2 class="font-semibold text-gray-900">Leads</h2><span class="text-sm text-gray-500">{{ $leads->total() }} total</span></div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500"><tr><th class="px-5 py-3 font-medium">Lead</th><th class="px-5 py-3 font-medium">Interest</th><th class="px-5 py-3 font-medium">Pipeline</th><th class="px-5 py-3 font-medium">Owner</th><th class="px-5 py-3 font-medium">Next follow-up</th><th class="px-5 py-3 font-medium"></th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($leads as $lead)
                            <tr class="transition hover:bg-blue-50/30">
                                <td class="px-5 py-4"><a href="{{ route('admin.leads.manage', $lead) }}" class="font-semibold text-gray-900 hover:text-primary">{{ $lead->name }}</a><p class="mt-0.5 text-xs text-gray-500">{{ $lead->company_name ?: $lead->lead_code }}</p><p class="mt-1 text-xs text-gray-500">{{ $lead->email ?: ($lead->phone ?: $lead->whatsapp_number) }}</p></td>
                                <td class="px-5 py-4 text-gray-600">@if($lead->interests->isNotEmpty()){{ $lead->interests->first()->service_name ?: ucfirst($lead->interests->first()->service_type) }}@if($lead->interests->count() > 1)<span class="text-xs text-gray-400"> +{{ $lead->interests->count() - 1 }}</span>@endif @else <span class="text-gray-400">Not set</span> @endif</td>
                                <td class="px-5 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass[$lead->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst(str_replace('_', ' ', $lead->status)) }}</span><p class="mt-2 text-xs font-medium {{ $lead->priority === 'hot' ? 'text-red-600' : ($lead->priority === 'warm' ? 'text-amber-600' : 'text-blue-600') }}">{{ ucfirst($lead->priority) }} · {{ $lead->score }}/100</p></td>
                                <td class="px-5 py-4 text-gray-600">{{ $lead->owner?->name ?: 'Unassigned' }}</td>
                                <td class="px-5 py-4">@if($lead->next_follow_up_at)<span class="font-medium {{ $lead->next_follow_up_at->isPast() ? 'text-red-600' : 'text-gray-700' }}">{{ $lead->next_follow_up_at->format('d M, h:i A') }}</span><p class="text-xs text-gray-400">{{ $lead->next_follow_up_at->diffForHumans() }}</p>@else<span class="text-gray-400">Not scheduled</span>@endif</td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('admin.leads.manage', $lead) }}" class="text-sm font-semibold text-primary hover:underline">Open</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-14 text-center"><p class="font-medium text-gray-700">No leads found.</p><a href="{{ route('admin.leads.create') }}" class="mt-2 inline-block text-sm font-semibold text-primary hover:underline">Create the first lead</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($leads->hasPages())<div class="border-t border-gray-100 px-5 py-4">{{ $leads->links() }}</div>@endif
        </div>
    </div>
</x-admin-layout>
