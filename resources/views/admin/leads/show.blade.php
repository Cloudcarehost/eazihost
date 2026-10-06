<x-admin-layout>
    <x-slot name="header">Lead Workspace</x-slot>

    @php
        $statusColors = ['new' => 'bg-blue-50 text-blue-700', 'contacted' => 'bg-indigo-50 text-indigo-700', 'qualified' => 'bg-violet-50 text-violet-700', 'proposal_sent' => 'bg-amber-50 text-amber-700', 'negotiation' => 'bg-orange-50 text-orange-700', 'won' => 'bg-emerald-50 text-emerald-700', 'lost' => 'bg-red-50 text-red-700', 'on_hold' => 'bg-gray-100 text-gray-700', 'spam' => 'bg-slate-100 text-slate-700'];
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">
        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"><p class="font-semibold">Please review the following:</p><ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-start">
            <div>
                <p class="text-sm"><a href="{{ route('admin.leads.index') }}" class="font-medium text-gray-500 hover:text-primary">Leads</a><span class="mx-2 text-gray-300">/</span>{{ $lead->lead_code }}</p>
                <div class="mt-2 flex flex-wrap items-center gap-3"><h1 class="text-2xl font-bold text-gray-900">{{ $lead->name }}</h1><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$lead->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst(str_replace('_', ' ', $lead->status)) }}</span><span class="text-sm text-gray-500">{{ ucfirst($lead->priority) }} priority · Score {{ $lead->score }}/100</span></div>
                <p class="mt-1 text-sm text-gray-500">{{ $lead->company_name ?: 'No company specified' }} · Created {{ $lead->created_at->format('d M Y') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.leads.edit', $lead) }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700">Edit lead</a>
                @foreach(['call' => 'Call', 'whatsapp' => 'WhatsApp', 'email' => 'Email', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'website' => 'Website'] as $key => $label)
                    @if(isset($lead->contact_links[$key]))
                        <a href="{{ $lead->contact_links[$key] }}" @if(in_array($key, ['linkedin', 'instagram', 'facebook', 'website'], true)) target="_blank" rel="noopener" @endif class="rounded-lg {{ $key === 'whatsapp' ? 'bg-emerald-500' : 'bg-primary' }} px-4 py-2 text-sm font-semibold text-white">{{ $label }}</a>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="text-lg font-bold">Activity timeline</h2>
                    <form method="POST" action="{{ route('admin.leads.activities.store', $lead) }}" class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4">@csrf
                        <div class="grid gap-3 sm:grid-cols-4"><select name="activity_type" class="rounded-lg border-gray-200 text-sm"><option value="note">Note</option><option value="call">Call</option><option value="email">Email</option><option value="whatsapp">WhatsApp</option><option value="meeting">Meeting</option></select><input name="subject" class="rounded-lg border-gray-200 text-sm sm:col-span-2" placeholder="Quick summary"><button class="rounded-lg bg-primary px-3 py-2 text-sm font-semibold text-white">Add activity</button></div><textarea name="body" rows="2" class="mt-3 w-full rounded-lg border-gray-200 text-sm" placeholder="What happened?"></textarea>
                    </form>
                    <div class="mt-5 space-y-4">
                        @forelse($timeline as $event)
                            <div class="border-b border-gray-100 pb-4"><div class="flex justify-between gap-3"><p class="font-semibold text-gray-800">{{ $event['title'] }}</p><p class="shrink-0 text-xs text-gray-400">{{ $event['at']?->format('d M, h:i A') }}</p></div>@if($event['body'])<p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ \Illuminate\Support\Str::limit(strip_tags($event['body']), 700) }}</p>@endif<p class="mt-1 text-xs text-gray-400">{{ $event['author'] }} {{ $event['outcome'] ? '· '.$event['outcome'] : '' }}</p></div>
                        @empty
                            <p class="rounded-xl border border-dashed border-gray-200 p-8 text-center text-sm text-gray-500">No activity recorded yet.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100" x-data="emailComposer('{{ route('admin.leads.messages.preview', $lead) }}', '{{ csrf_token() }}')">
                    <h2 class="text-lg font-bold">Email lead</h2>
                    <p class="mt-1 text-sm text-gray-500">Choose a template to load its mapped subject and message, then review or edit everything before queueing.</p>
                    <form method="POST" action="{{ route('admin.leads.messages.store', $lead) }}" class="mt-4 space-y-3">@csrf<input type="hidden" name="channel" value="email">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="text-sm font-medium">To<input required type="email" name="recipient" value="{{ old('recipient', $lead->email) }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label>
                            <label class="text-sm font-medium">Template<select name="email_template_id" @change="loadTemplate($event.target.value)" class="mt-1 w-full rounded-lg border-gray-200 text-sm"><option value="">Write custom email</option>@foreach($emailTemplates as $template)<option value="{{ $template->id }}">{{ $template->name }}</option>@endforeach</select></label>
                        </div>
                        <p x-show="loading" class="text-sm text-primary">Loading template preview...</p>
                        <p x-show="error" x-text="error" class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700"></p>
                        <p x-show="unresolved.length" class="rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-800">Please replace these unmapped fields before queueing: <span x-text="unresolved.join(', ')"></span></p>
                        <label class="block text-sm font-medium">Subject<input x-ref="subject" name="subject" value="{{ old('subject') }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label>
                        <label class="block text-sm font-medium">Message<textarea x-ref="body" name="body" rows="8" class="mt-1 w-full rounded-lg border-gray-200 text-sm" placeholder="Select a template or write your message here.">{{ old('body') }}</textarea></label>
                        <div class="grid items-end gap-3 sm:grid-cols-2">
                            <label class="block text-sm font-medium">Send date and time<input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', now()->addMinutes(10)->format('Y-m-d\\TH:i')) }}" min="{{ now()->addMinute()->format('Y-m-d\\TH:i') }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm"><span class="mt-1 block text-xs font-normal text-gray-400">Clear this field only when the email should enter the sending queue immediately.</span></label>
                            <button :disabled="loading" class="rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-50">Queue email</button>
                        </div>
                    </form>

                    @php $editableMessages = $lead->messages->whereIn('status', ['queued', 'scheduled'])->sortBy('scheduled_at'); @endphp
                    @if($editableMessages->isNotEmpty())
                        <div class="mt-6 border-t border-gray-100 pt-5"><h3 class="font-semibold text-gray-900">Queued and scheduled emails</h3><p class="mt-1 text-xs text-gray-500">These can be edited until the worker starts sending them.</p>
                            <div class="mt-3 space-y-3">
                                @foreach($editableMessages as $queuedMessage)
                                    <div class="rounded-xl border border-gray-200 p-4" x-data="{ editing: false }">
                                        <div class="flex flex-col justify-between gap-3 sm:flex-row"><div><p class="font-semibold text-gray-800">{{ $queuedMessage->subject }}</p><p class="mt-1 text-xs text-gray-500">{{ ucfirst($queuedMessage->status) }} for {{ $queuedMessage->scheduled_at?->format('d M Y, h:i A') ?: 'immediate delivery' }} · {{ $queuedMessage->recipient }}</p></div><div class="flex gap-2"><button type="button" @click="editing = !editing" class="rounded-lg border border-primary px-3 py-2 text-xs font-semibold text-primary">Edit</button><form method="POST" action="{{ route('admin.leads.messages.destroy', [$lead, $queuedMessage]) }}">@csrf @method('DELETE')<button onclick="return confirm('Cancel this queued email?')" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600">Cancel</button></form></div></div>
                                        <form x-show="editing" method="POST" action="{{ route('admin.leads.messages.update', [$lead, $queuedMessage]) }}" class="mt-4 space-y-3 rounded-lg bg-gray-50 p-3">@csrf @method('PATCH')
                                            <label class="block text-xs font-medium">To<input required type="email" name="recipient" value="{{ $queuedMessage->recipient }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><label class="block text-xs font-medium">Subject<input required name="subject" value="{{ $queuedMessage->subject }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><label class="block text-xs font-medium">Message<textarea required name="body" rows="6" class="mt-1 w-full rounded-lg border-gray-200 text-sm">{{ app(\App\Services\EmailTemplateContentService::class)->toPlainText($queuedMessage->body) }}</textarea></label><label class="block text-xs font-medium">Send date and time<input required type="datetime-local" name="scheduled_at" value="{{ ($queuedMessage->scheduled_at && $queuedMessage->scheduled_at->isFuture() ? $queuedMessage->scheduled_at : now()->addMinutes(10))->format('Y-m-d\\TH:i') }}" min="{{ now()->addMinute()->format('Y-m-d\\TH:i') }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><button class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Save queued email</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100" x-data="quotationForm()">
                    <div class="flex items-center justify-between"><div><h2 class="text-lg font-bold">Quotations</h2><p class="mt-1 text-sm text-gray-500">Create a proposal and send a secure quote link.</p></div><button type="button" @click="open = !open" class="rounded-lg border border-primary px-3 py-2 text-sm font-semibold text-primary"><span x-text="open ? 'Close' : '+ New quotation'"></span></button></div>
                    <form x-show="open" method="POST" action="{{ route('admin.leads.quotations.store', $lead) }}" class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4">@csrf
                        <div class="grid gap-3 sm:grid-cols-3"><label class="text-sm font-medium">Currency<select name="currency_code" class="mt-1 w-full rounded-lg border-gray-200 text-sm"><option>USD</option><option>INR</option><option>EUR</option><option>AED</option></select></label><label class="text-sm font-medium">Discount<input type="number" step="0.01" min="0" name="discount_amount" value="0" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><label class="text-sm font-medium">Valid until<input type="date" name="valid_until" value="{{ now()->addDays(14)->format('Y-m-d') }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label></div>
                        <template x-for="(item, index) in items" :key="index"><div class="relative mt-4 grid gap-3 rounded-lg border border-gray-200 bg-white p-3 sm:grid-cols-4"><button type="button" x-show="items.length > 1" @click="items.splice(index, 1)" class="absolute right-2 top-1 text-xs font-semibold text-red-600">Remove</button><label class="text-xs font-medium">Item name<input required :name="`items[${index}][name]`" x-model="item.name" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><label class="text-xs font-medium">Plan<select :name="`items[${index}][plan_id]`" x-model="item.plan_id" class="mt-1 w-full rounded-lg border-gray-200 text-sm"><option value="">Custom item</option>@foreach($plans as $plan)<option value="{{ $plan->id }}">{{ $plan->name }}</option>@endforeach</select></label><label class="text-xs font-medium">Quantity<input required type="number" min="1" :name="`items[${index}][quantity]`" x-model="item.quantity" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><label class="text-xs font-medium">Unit price<input required type="number" min="0" step="0.01" :name="`items[${index}][unit_price]`" x-model="item.unit_price" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><label class="text-xs font-medium">Type<select :name="`items[${index}][item_type]`" x-model="item.item_type" class="mt-1 w-full rounded-lg border-gray-200 text-sm"><option value="service">Service</option><option value="domain">Domain</option><option value="development">Development</option><option value="migration">Migration</option><option value="other">Other</option></select></label><label class="text-xs font-medium">Billing months<input type="number" min="1" max="120" :name="`items[${index}][billing_cycle_months]`" x-model="item.billing_cycle_months" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label><label class="text-xs font-medium sm:col-span-2">Description<input :name="`items[${index}][description]`" x-model="item.description" class="mt-1 w-full rounded-lg border-gray-200 text-sm"></label></div></template>
                        <div class="mt-4 flex justify-between"><button type="button" @click="items.push({ name: '', quantity: 1, unit_price: 0, item_type: 'service' })" class="text-sm font-semibold text-primary">+ Add line item</button><button class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Create quotation</button></div>
                    </form>
                    <div class="mt-5 space-y-3">
                        @forelse($lead->quotations->sortByDesc('created_at') as $quote)
                            <div class="flex flex-col justify-between gap-3 rounded-xl border border-gray-100 p-4 sm:flex-row"><div><p class="font-semibold">{{ $quote->quote_number }} <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs">{{ ucfirst($quote->status) }}</span></p><p class="mt-1 text-sm text-gray-600">{{ $quote->currency_code }} {{ number_format((float) $quote->total, 2) }} · {{ $quote->items->count() }} item(s)</p></div><div class="flex gap-2"><a target="_blank" rel="noopener" href="{{ route('quotes.public', $quote->public_token) }}" class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold">View</a></div></div>
                        @empty
                            <p class="rounded-xl border border-dashed border-gray-200 p-6 text-center text-sm text-gray-500">No quotations created for this lead.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100"><h2 class="text-lg font-bold">Attachments</h2><form method="POST" enctype="multipart/form-data" action="{{ route('admin.leads.attachments.store', $lead) }}" class="mt-4 flex gap-3">@csrf<input required type="file" name="file" class="block w-full text-sm"><button class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Upload</button></form><div class="mt-4 divide-y divide-gray-100">@forelse($lead->attachments as $attachment)<div class="flex items-center justify-between py-3"><a href="{{ route('admin.leads.attachments.download', [$lead, $attachment]) }}" class="text-sm font-semibold text-primary">{{ $attachment->original_name }}</a><form method="POST" action="{{ route('admin.leads.attachments.destroy', [$lead, $attachment]) }}">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-600">Remove</button></form></div>@empty<p class="py-4 text-sm text-gray-500">No attachments.</p>@endforelse</div></section>
            </div>

            <aside class="space-y-6">
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100"><h2 class="font-bold">Next follow-up</h2>@if($lead->next_follow_up_at)<p class="mt-2 font-semibold {{ $lead->next_follow_up_at->isPast() ? 'text-red-600' : '' }}">{{ $lead->next_follow_up_at->format('d M, h:i A') }}</p>@else<p class="mt-2 text-sm text-gray-500">No follow-up scheduled.</p>@endif<form method="POST" action="{{ route('admin.leads.follow-ups.store', $lead) }}" class="mt-4 space-y-3">@csrf<input required type="datetime-local" name="due_at" value="{{ now()->addDay()->format('Y-m-d\\TH:i') }}" class="w-full rounded-lg border-gray-200 text-sm"><select name="channel" class="w-full rounded-lg border-gray-200 text-sm"><option value="phone">Phone</option><option value="whatsapp">WhatsApp</option><option value="email">Email</option><option value="meeting">Meeting</option></select><textarea name="note" rows="2" class="w-full rounded-lg border-gray-200 text-sm" placeholder="Follow-up note"></textarea><button class="w-full rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Schedule follow-up</button></form></section>
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100"><h2 class="font-bold">WHMCS customer</h2>@if($lead->whmcs_client_id)<p class="mt-2 text-sm">Linked client #{{ $lead->whmcs_client_id }}</p><form method="POST" action="{{ route('admin.leads.whmcs.sync', $lead) }}" class="mt-3">@csrf<button class="rounded-lg border border-primary px-3 py-2 text-sm font-semibold text-primary">Sync details</button></form>@else<form method="POST" action="{{ route('admin.leads.whmcs.link', $lead) }}" class="mt-3">@csrf<label class="text-sm font-medium">WHMCS client ID<input required type="number" min="1" name="whmcs_client_id" class="mt-1 w-full rounded-lg border-gray-200"></label><input type="hidden" name="sync" value="1"><button class="mt-3 w-full rounded-lg border border-primary px-3 py-2 text-sm font-semibold text-primary">Link and sync</button></form>@endif</section>
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100"><h2 class="font-bold">Lead information</h2><dl class="mt-4 space-y-3 text-sm"><div><dt class="text-xs uppercase text-gray-400">Contact</dt><dd class="mt-1">{{ $lead->email ?: '—' }}<br>{{ $lead->phone ?: $lead->whatsapp_number ?: '—' }}</dd></div><div><dt class="text-xs uppercase text-gray-400">Owner</dt><dd class="mt-1">{{ $lead->owner?->name ?: 'Unassigned' }}</dd></div><div><dt class="text-xs uppercase text-gray-400">Value</dt><dd class="mt-1">{{ $lead->estimated_value !== null ? ($lead->currency_code ?: 'USD').' '.number_format((float) $lead->estimated_value, 2) : 'Not set' }}</dd></div></dl></section>
                <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100"><h2 class="font-bold">Interested services</h2><div class="mt-3 space-y-2">@forelse($lead->interests as $interest)<div class="rounded-lg bg-gray-50 p-3 text-sm"><p class="font-semibold">{{ $interest->service_name ?: ucfirst($interest->service_type) }}</p><p class="text-xs text-gray-500">{{ $interest->domain_name }} {{ $interest->billing_cycle_months ? '· '.$interest->billing_cycle_months.' months' : '' }}</p></div>@empty<p class="text-sm text-gray-500">No services added.</p>@endforelse</div></section>
            </aside>
        </div>
    </div>
    <script>
        function quotationForm() {
            return { open: false, items: [{ name: '', quantity: 1, unit_price: 0, item_type: 'service' }] };
        }

        function emailComposer(previewUrl, csrfToken) {
            return {
                loading: false,
                error: '',
                unresolved: [],
                async loadTemplate(templateId) {
                    this.error = '';
                    this.unresolved = [];
                    if (!templateId) {
                        this.$refs.subject.value = '';
                        this.$refs.body.value = '';
                        return;
                    }
                    this.loading = true;
                    try {
                        const response = await fetch(previewUrl, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ email_template_id: templateId }),
                        });
                        const data = await response.json();
                        if (!response.ok) throw new Error(data.message || 'Unable to load this template.');
                        this.$refs.subject.value = data.subject || '';
                        this.$refs.body.value = data.body_text || '';
                        this.unresolved = data.unresolved_placeholders || [];
                    } catch (error) {
                        this.error = error.message || 'Unable to load this template.';
                    } finally {
                        this.loading = false;
                    }
                },
            };
        }
    </script>
</x-admin-layout>
