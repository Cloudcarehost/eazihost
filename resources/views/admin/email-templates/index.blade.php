<x-admin-layout>
    <x-slot name="header">Email Templates</x-slot>

    <div class="mx-auto w-full max-w-screen-2xl space-y-6">
        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Email Templates</h1>
                    <p class="mt-1 text-sm text-gray-500">Choose the pricing context used when email content is generated.</p>
                </div>
                <a href="{{ route('admin.email-templates.create') }}" class="inline-flex justify-center rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-white">Create Template</a>
            </div>

            <form method="GET" action="{{ route('admin.email-templates.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <input type="hidden" name="search" value="{{ request('search') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                @if(request()->has('is_active'))
                    <input type="hidden" name="is_active" value="{{ request('is_active') }}">
                @endif
                <input type="hidden" name="deleted" value="{{ request('deleted', '0') }}">

                <div>
                    <label for="currency_code" class="mb-1 block text-sm font-medium text-gray-700">Currency</label>
                    <select id="currency_code" name="currency_code" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        @foreach($currencies as $currency)
                            <option value="{{ $currency->code }}" @selected($selectedCurrency === $currency->code)>
                                {{ $currency->code }} — {{ $currency->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="billing_cycle_code" class="mb-1 block text-sm font-medium text-gray-700">Billing Cycle</label>
                    <select id="billing_cycle_code" name="billing_cycle_code" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        @foreach($billingCycles as $cycle)
                            <option value="{{ $cycle->code }}" @selected($selectedBillingCycle === $cycle->code)>
                                {{ $cycle->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="plan_group_id" class="mb-1 block text-sm font-medium text-gray-700">Plan Group</label>
                    <select id="plan_group_id" name="plan_group_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        <option value="">All plan groups</option>
                        @foreach($planGroups as $group)
                            <option value="{{ $group->id }}" @selected((string) request('plan_group_id') === (string) $group->id)>{{ $group->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="selected_plan_id" class="mb-1 block text-sm font-medium text-gray-700">Selected Plan <span class="font-normal text-gray-400">(optional)</span></label>
                    <select id="selected_plan_id" name="selected_plan_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        <option value="">No selected plan</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" data-plan-group="{{ $plan->plan_group_id }}" @selected((string) request('selected_plan_id') === (string) $plan->id)>{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 xl:col-span-4 flex justify-end">
                    <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-white transition hover:opacity-90">Apply Pricing</button>
                </div>
            </form>
        </section>

        <details class="group rounded-xl bg-white shadow-sm" @if($errors->has('content_html') || $errors->has('name') || $errors->has('placeholder_key')) open @endif>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Shared Contact &amp; Support Footer</h2>
                    <p class="mt-1 text-sm text-gray-500">Edit once to update every template containing <code>&#123;&#123;contact_footer&#125;&#125;</code>.</p>
                </div>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-50 text-lg font-semibold text-gray-600 group-open:rotate-45">+</span>
            </summary>

            <div class="border-t border-gray-100 p-5 sm:p-6">
                <form method="POST" action="{{ $contactFooter->exists ? route('admin.email-template-shared-sections.update', $contactFooter) : route('admin.email-template-shared-sections.store') }}" class="space-y-5">
                    @csrf
                    @if($contactFooter->exists)
                        @method('PUT')
                    @endif
                    <input type="hidden" name="name" value="{{ $contactFooter->name }}">
                    <input type="hidden" name="placeholder_key" value="contact_footer">
                    <input type="hidden" name="description" value="{{ $contactFooter->description }}">

                    @include('content.partials.editor', [
                        'inputName' => 'content_html',
                        'inputId' => 'shared-contact-footer',
                        'label' => 'Footer Content',
                        'initialContent' => $contactFooter->content_html,
                        'enableMedia' => false,
                    ])

                    <div class="flex flex-col gap-4 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <label class="flex items-center gap-3 text-sm font-medium text-gray-700">
                            <input type="hidden" name="is_active" value="0">
                            <input name="is_active" type="checkbox" value="1" @checked(old('is_active', $contactFooter->is_active)) class="rounded border-gray-300 text-primary focus:ring-primary">
                            Include this footer in email previews
                        </label>
                        <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-white">Save Shared Footer</button>
                    </div>
                </form>
            </div>
        </details>

        <section class="rounded-xl bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">{{ request('deleted') === '1' ? 'Deleted Templates' : 'Template Library' }}</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $templates->total() }} templates found</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.email-templates.index') }}" class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-5">
                <input type="hidden" name="currency_code" value="{{ $selectedCurrency }}">
                <input type="hidden" name="billing_cycle_code" value="{{ $selectedBillingCycle }}">
                <input type="hidden" name="plan_group_id" value="{{ request('plan_group_id') }}">
                <input type="hidden" name="selected_plan_id" value="{{ request('selected_plan_id') }}">

                <div class="md:col-span-2">
                    <label for="search" class="mb-1 block text-sm font-medium text-gray-700">Search</label>
                    <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="Search by heading, subject or content" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label for="category" class="mb-1 block text-sm font-medium text-gray-700">Category</label>
                    <select id="category" name="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="is_active" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                    <select id="is_active" name="is_active" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        <option value="">All statuses</option>
                        <option value="1" @selected(request('is_active') === '1')>Active</option>
                        <option value="0" @selected(request('is_active') === '0')>Inactive</option>
                    </select>
                </div>

                <div>
                    <label for="deleted" class="mb-1 block text-sm font-medium text-gray-700">Template State</label>
                    <select id="deleted" name="deleted" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        <option value="0" @selected(request('deleted', '0') === '0')>Current templates</option>
                        <option value="1" @selected(request('deleted') === '1')>Deleted templates</option>
                    </select>
                </div>

                <div class="md:col-span-5 flex flex-wrap justify-end gap-3">
                    <a href="{{ route('admin.email-templates.index', ['currency_code' => $selectedCurrency, 'billing_cycle_code' => $selectedBillingCycle]) }}" class="rounded-md border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Clear Filters</a>
                    <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-white transition hover:opacity-90">Apply Filters</button>
                </div>
            </form>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Template</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Subject</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Category</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Updated</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($templates as $template)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 align-top">
                                    <div class="font-medium text-gray-900">{{ $template->name }}</div>
                                    <div class="mt-1 text-xs text-gray-400">{{ $template->code }}</div>
                                </td>
                                <td class="max-w-xl px-5 py-4 align-top text-sm text-gray-700">{{ $template->subject }}</td>
                                <td class="whitespace-nowrap px-5 py-4 align-top text-sm text-gray-600">{{ $template->category }}</td>
                                <td class="whitespace-nowrap px-5 py-4 align-top">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $template->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $template->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 align-top text-sm text-gray-500">{{ $template->updated_at->format('M d, Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right align-top text-sm">
                                    @if($template->trashed())
                                        <form method="POST" action="{{ route('admin.email-templates.restore', $template->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="font-medium text-primary hover:underline">Restore</button>
                                        </form>
                                    @else
                                        <button type="button" data-preview-template="{{ $template->id }}" class="font-medium text-primary hover:underline">Preview</button>
                                        <a href="{{ route('admin.email-templates.edit', $template) }}" class="ml-4 font-medium text-gray-600 hover:text-primary">Edit</a>
                                        <form method="POST" action="{{ route('admin.email-templates.status', $template) }}" class="ml-4 inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_active" value="{{ $template->is_active ? 0 : 1 }}">
                                            <button type="submit" class="font-medium {{ $template->is_active ? 'text-amber-700' : 'text-green-700' }} hover:underline">{{ $template->is_active ? 'Deactivate' : 'Activate' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.email-templates.destroy', $template) }}" class="ml-4 inline" onsubmit="return confirm('Move this email template to Deleted Templates?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-500">No email templates match the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($templates->hasPages())
                <div class="mt-6">{{ $templates->links() }}</div>
            @endif
        </section>
    </div>

    <div id="email-preview-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900/50 p-4" role="dialog" aria-modal="true" aria-labelledby="email-preview-title">
        <div class="mx-auto my-4 w-full max-w-6xl rounded-xl bg-white shadow-xl sm:my-8">
            <div class="flex items-start justify-between border-b border-gray-200 px-5 py-4 sm:px-6">
                <div>
                    <h2 id="email-preview-title" class="text-xl font-semibold text-gray-900">Email Preview</h2>
                    <p id="email-preview-template-name" class="mt-1 text-sm text-gray-500"></p>
                </div>
                <button id="close-email-preview" type="button" class="rounded-md p-2 text-gray-500 hover:bg-gray-100" aria-label="Close preview">&#10005;</button>
            </div>

            <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-[20rem_minmax(0,1fr)]">
                <aside>
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Template Fields</h3>
                    <p class="mt-1 text-xs text-gray-400">Only fields used in this template are shown.</p>
                    <div id="email-variable-fields" class="mt-4 space-y-4"></div>
                    <div id="selected-plan-notice" class="mt-4 hidden rounded-md border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                        Choose a selected plan in Pricing Context to fill the plan placeholders.
                    </div>
                </aside>

                <div class="min-w-0">
                    <div id="email-preview-loading" class="rounded-md bg-blue-50 p-3 text-sm text-blue-700">Generating preview…</div>
                    <div id="email-preview-warnings" class="mt-3 hidden rounded-md border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800"></div>

                    <div class="mt-4">
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label class="text-sm font-semibold text-gray-700">Subject</label>
                            <button id="copy-email-subject" type="button" disabled class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Copy Subject</button>
                        </div>
                        <div id="email-preview-subject" class="rounded-md border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900"></div>
                    </div>

                    <div class="mt-5">
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label class="text-sm font-semibold text-gray-700">Email Content</label>
                            <button id="copy-email-content" type="button" disabled class="rounded-md bg-primary px-3 py-1.5 text-xs font-medium text-white disabled:cursor-not-allowed disabled:opacity-50">Copy Email</button>
                        </div>
                        <article id="email-preview-content" class="email-preview-content max-h-[34rem] overflow-y-auto rounded-md border border-gray-200 bg-white p-5 text-sm leading-6 text-gray-800"></article>
                    </div>
                    <p id="email-copy-status" class="mt-2 min-h-5 text-right text-xs text-green-700"></p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .email-preview-content p { margin: 0 0 1rem; }
        .email-preview-content h2, .email-preview-content h3, .email-preview-content h4 { margin: 1.25rem 0 .75rem; font-weight: 700; }
        .email-preview-content ul, .email-preview-content ol { margin: 0 0 1rem; padding-left: 1.5rem; }
        .email-preview-content ul { list-style: disc; }
        .email-preview-content ol { list-style: decimal; }
        .email-preview-content a { color: var(--primary-color, #146EF5); text-decoration: underline; }
        .email-preview-content hr { margin: 1.5rem 0; border-color: #e5e7eb; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const templates = {{ Illuminate\Support\Js::from($templates->getCollection()->mapWithKeys(fn ($template) => [$template->id => [
                'id' => $template->id,
                'name' => $template->name,
                'subject' => $template->subject,
                'body_html' => $template->body_html,
            ]])) }};
            const groupSelect = document.getElementById('plan_group_id');
            const planSelect = document.getElementById('selected_plan_id');
            const currencySelect = document.getElementById('currency_code');
            const billingCycleSelect = document.getElementById('billing_cycle_code');

            const filterPlans = () => {
                const groupId = groupSelect.value;
                Array.from(planSelect.options).forEach((option, index) => {
                    if (index === 0) return;
                    option.hidden = groupId !== '' && option.dataset.planGroup !== groupId;
                });

                const selected = planSelect.selectedOptions[0];
                if (selected && selected.hidden) planSelect.value = '';
            };

            groupSelect?.addEventListener('change', filterPlans);
            if (groupSelect && planSelect) filterPlans();

            const modal = document.getElementById('email-preview-modal');
            const fieldsContainer = document.getElementById('email-variable-fields');
            const previewName = document.getElementById('email-preview-template-name');
            const previewSubject = document.getElementById('email-preview-subject');
            const previewContent = document.getElementById('email-preview-content');
            const previewWarnings = document.getElementById('email-preview-warnings');
            const loading = document.getElementById('email-preview-loading');
            const planNotice = document.getElementById('selected-plan-notice');
            const copyStatus = document.getElementById('email-copy-status');
            const copySubjectButton = document.getElementById('copy-email-subject');
            const copyContentButton = document.getElementById('copy-email-content');
            const builtIns = new Set(['contact_footer', 'currency_code', 'selected_plan_name', 'selected_plan_price', 'selected_plan_billing_total', 'selected_plan_pricing', 'selected_plan_product_url']);
            const multilineFields = new Set(['description', 'issue', 'reason', 'what_was_done']);
            let activeTemplate = null;
            let renderedEmail = null;
            let renderTimer = null;

            const fieldLabel = key => key.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
            const templateVariables = template => {
                const content = `${template.subject} ${template.body_html}`;
                const matches = [...content.matchAll(/\{\{\s*([a-z][a-z0-9_]*)\s*\}\}/gi)].map(match => match[1].toLowerCase());
                return [...new Set(matches)].filter(key => !builtIns.has(key));
            };
            const usesSelectedPlan = template => /\{\{\s*selected_plan_[a-z_]+\s*\}\}/i.test(`${template.subject} ${template.body_html}`);

            const renderFields = template => {
                fieldsContainer.replaceChildren();
                const variables = templateVariables(template);
                if (!variables.length) {
                    const empty = document.createElement('p');
                    empty.className = 'rounded-md bg-gray-50 p-3 text-sm text-gray-500';
                    empty.textContent = 'This template has no manual fields.';
                    fieldsContainer.appendChild(empty);
                }

                variables.forEach(key => {
                    const wrapper = document.createElement('div');
                    const label = document.createElement('label');
                    const input = document.createElement(multilineFields.has(key) ? 'textarea' : 'input');
                    label.className = 'mb-1 block text-sm font-medium text-gray-700';
                    label.textContent = fieldLabel(key);
                    input.className = 'w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-primary focus:ring-primary';
                    input.dataset.templateVariable = key;
                    if (input.tagName === 'TEXTAREA') input.rows = 3;
                    input.addEventListener('input', scheduleRender);
                    wrapper.append(label, input);
                    fieldsContainer.appendChild(wrapper);
                });

                planNotice.classList.toggle('hidden', !usesSelectedPlan(template) || Boolean(planSelect?.value));
            };

            const scheduleRender = () => {
                window.clearTimeout(renderTimer);
                renderTimer = window.setTimeout(renderPreview, 250);
            };

            const renderPreview = async () => {
                if (!activeTemplate) return;
                loading.classList.remove('hidden');
                previewWarnings.classList.add('hidden');
                copyStatus.textContent = '';
                const variables = Object.fromEntries([...fieldsContainer.querySelectorAll('[data-template-variable]')].map(input => [input.dataset.templateVariable, input.value]));
                const renderUrl = {{ Illuminate\Support\Js::from(route('admin.email-templates.render', ['emailTemplate' => '__template__'])) }}.replace('__template__', activeTemplate.id);

                try {
                    const response = await fetch(renderUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                        body: JSON.stringify({
                            currency_code: currencySelect?.value,
                            billing_cycle_code: billingCycleSelect?.value,
                            selected_plan_id: planSelect?.value || null,
                            variables,
                        }),
                    });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat()[0] || 'Unable to generate the preview.');

                    renderedEmail = data;
                    copySubjectButton.disabled = !data.can_copy;
                    copyContentButton.disabled = !data.can_copy;
                    previewSubject.textContent = data.subject;
                    previewContent.innerHTML = data.body_html;
                    const messages = [...(data.warnings || [])];
                    if (data.unresolved_placeholders?.length) messages.push(`Missing: ${data.unresolved_placeholders.join(', ')}`);
                    previewWarnings.textContent = [...new Set(messages)].join(' ');
                    previewWarnings.classList.toggle('hidden', messages.length === 0);
                    planNotice.classList.toggle('hidden', !usesSelectedPlan(activeTemplate) || Boolean(planSelect?.value));
                } catch (error) {
                    renderedEmail = null;
                    copySubjectButton.disabled = true;
                    copyContentButton.disabled = true;
                    previewWarnings.textContent = error.message;
                    previewWarnings.classList.remove('hidden');
                } finally {
                    loading.classList.add('hidden');
                }
            };

            document.querySelectorAll('[data-preview-template]').forEach(button => button.addEventListener('click', () => {
                activeTemplate = templates[button.dataset.previewTemplate];
                if (!activeTemplate) return;
                previewName.textContent = activeTemplate.name;
                renderFields(activeTemplate);
                copySubjectButton.disabled = true;
                copyContentButton.disabled = true;
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                renderPreview();
            }));

            const closePreview = () => {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };
            document.getElementById('close-email-preview')?.addEventListener('click', closePreview);
            modal?.addEventListener('click', event => { if (event.target === modal) closePreview(); });
            document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.classList.contains('hidden')) closePreview(); });
            [currencySelect, billingCycleSelect, planSelect].forEach(select => select?.addEventListener('change', () => { if (activeTemplate && !modal.classList.contains('hidden')) renderPreview(); }));

            const copied = message => {
                copyStatus.textContent = message;
                window.setTimeout(() => { copyStatus.textContent = ''; }, 2000);
            };
            copySubjectButton?.addEventListener('click', async () => {
                if (!renderedEmail) return;
                await navigator.clipboard.writeText(renderedEmail.subject);
                copied('Subject copied.');
            });
            copyContentButton?.addEventListener('click', async () => {
                if (!renderedEmail) return;
                try {
                    if (navigator.clipboard.write && window.ClipboardItem) {
                        await navigator.clipboard.write([new ClipboardItem({
                            'text/html': new Blob([renderedEmail.body_html], { type: 'text/html' }),
                            'text/plain': new Blob([renderedEmail.body_text], { type: 'text/plain' }),
                        })]);
                    } else {
                        await navigator.clipboard.writeText(renderedEmail.body_text);
                    }
                    copied('Email copied with formatting.');
                } catch (error) {
                    await navigator.clipboard.writeText(renderedEmail.body_text);
                    copied('Email copied as plain text.');
                }
            });
        });
    </script>
</x-admin-layout>
