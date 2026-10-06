<x-admin-layout>
    @php($isEditing = $emailTemplate->exists)
    <x-slot name="header">{{ $isEditing ? 'Edit Email Template' : 'Create Email Template' }}</x-slot>

    <div class="mx-auto max-w-5xl">
        <div class="rounded-xl bg-white p-5 shadow-sm sm:p-7">
            <form method="POST" action="{{ $isEditing ? route('admin.email-templates.update', $emailTemplate) : route('admin.email-templates.store') }}" class="space-y-6">
                @csrf
                @if($isEditing)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Template Name</label>
                        <input id="name" name="name" value="{{ old('name', $emailTemplate->name) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="code" class="mb-1 block text-sm font-medium text-gray-700">Code <span class="font-normal text-gray-400">(auto-generated if blank)</span></label>
                        <input id="code" name="code" value="{{ old('code', $emailTemplate->code) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        @error('code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="category" class="mb-1 block text-sm font-medium text-gray-700">Category</label>
                        <input id="category" name="category" list="template-categories" value="{{ old('category', $emailTemplate->category) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        <datalist id="template-categories">
                            @foreach($categories as $category)<option value="{{ $category }}">@endforeach
                        </datalist>
                        @error('category')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="sort_order" class="mb-1 block text-sm font-medium text-gray-700">Display Order</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $emailTemplate->sort_order ?? 0) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        @error('sort_order')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Internal Description <span class="font-normal text-gray-400">(optional)</span></label>
                    <textarea id="description" name="description" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">{{ old('description', $emailTemplate->description) }}</textarea>
                    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="rounded-lg border border-blue-100 bg-blue-50 p-4">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-[1fr_auto_auto] sm:items-end">
                        <div>
                            <label for="placeholder" class="mb-1 block text-sm font-medium text-gray-700">Insert Placeholder</label>
                            <select id="placeholder" class="w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-primary focus:ring-primary">
                                @foreach($placeholders as $label => $placeholder)
                                    <option value="{{ $placeholder }}">{{ $label }} — {{ $placeholder }}</option>
                                @endforeach
                            </select>
                        </div>
                        <select id="placeholder-target" class="rounded-md border-gray-300 bg-white shadow-sm focus:border-primary focus:ring-primary" aria-label="Placeholder target">
                            <option value="body">Email Content</option>
                            <option value="subject">Subject</option>
                        </select>
                        <button id="insert-placeholder" type="button" class="rounded-md bg-primary px-4 py-2.5 text-sm font-medium text-white">Insert</button>
                    </div>
                </div>

                <div>
                    <label for="subject" class="mb-1 block text-sm font-medium text-gray-700">Subject</label>
                    <input id="subject" name="subject" value="{{ old('subject', $emailTemplate->subject) }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                    @error('subject')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                @include('content.partials.editor', [
                    'inputName' => 'body_html',
                    'inputId' => 'email-body-html',
                    'label' => 'Email Content',
                    'initialContent' => $emailTemplate->body_html,
                    'enableMedia' => false,
                ])

                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $emailTemplate->exists ? $emailTemplate->is_active : true)) class="rounded border-gray-300 text-primary focus:ring-primary">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Active and available for use</label>
                </div>

                <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="{{ route('admin.email-templates.index') }}" class="rounded-md border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-white">{{ $isEditing ? 'Save Template' : 'Create Template' }}</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('insert-placeholder')?.addEventListener('click', () => {
                const text = document.getElementById('placeholder')?.value;
                const target = document.getElementById('placeholder-target')?.value;
                if (!text) return;

                if (target === 'subject') {
                    const subject = document.getElementById('subject');
                    subject.setRangeText(text, subject.selectionStart, subject.selectionEnd, 'end');
                    subject.focus();
                    return;
                }

                document.querySelector('[data-content-editor-root]')?.dispatchEvent(new CustomEvent('content-editor:insert', { detail: { text } }));
            });
        });
    </script>
</x-admin-layout>
