<x-admin-layout>
    <x-slot name="header">Images</x-slot>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">The image could not be uploaded:</p>
            <ul class="mt-1 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $totalImages = $mediaItems->count();
        $customImages = $mediaItems->where('has_override', true)->count();
    @endphp

    <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Site Images</h1>
            <p class="mt-1 max-w-3xl text-sm text-gray-500">
                Manage registered website images page by page. Uploads must be WebP and can be reset to the original default image at any time.
            </p>
        </div>

        <div class="flex gap-3 text-sm">
            <div class="rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm">
                <span class="block text-xs font-medium uppercase tracking-wide text-gray-400">Registered</span>
                <span class="text-xl font-semibold text-gray-900">{{ $totalImages }}</span>
            </div>
            <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3">
                <span class="block text-xs font-medium uppercase tracking-wide text-green-600">Custom</span>
                <span class="text-xl font-semibold text-green-700">{{ $customImages }}</span>
            </div>
        </div>
    </div>

    <div class="mb-6 rounded-xl border border-sky-200 bg-sky-50 px-5 py-4 text-sm text-sky-800">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p>
                The page, section, and image position come from the media registry. “Reset to Default” removes only the uploaded override and restores the original website image.
            </p>
        </div>
    </div>

    <div class="space-y-5" id="media-pages">
        @forelse ($mediaGroups as $pageIndex => $page)
            @php
                $pageMedia = collect($page['sections'])->flatMap(fn ($section) => $section['media']);
                $pageCustomCount = $pageMedia->where('has_override', true)->count();
            @endphp

            <details class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
                {{ $pageIndex === 0 || str_starts_with((string) old('media_key'), $page['page_key'].'.') ? 'open' : '' }}>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 hover:bg-gray-50 sm:px-6">
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="truncate text-lg font-semibold text-gray-900">{{ $page['page_label'] }}</h2>
                            <p class="mt-0.5 text-sm text-gray-500">
                                {{ $pageMedia->count() }} {{ Str::plural('image', $pageMedia->count()) }}
                                <span class="mx-1 text-gray-300">•</span>
                                {{ $pageCustomCount }} customized
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        @if ($page['page_url'])
                            <a href="{{ url($page['page_url']) }}" target="_blank" rel="noopener"
                                onclick="event.stopPropagation()"
                                class="hidden items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-600 hover:border-sky-300 hover:text-sky-700 sm:inline-flex">
                                View Page
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7m0 0v7m0-7L10 14M5 7v12a2 2 0 002 2h12a2 2 0 002-2v-5" />
                                </svg>
                            </a>
                        @endif
                        <svg class="h-5 w-5 text-gray-400 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </summary>

                <div class="border-t border-gray-100 bg-gray-50/60 p-4 sm:p-6">
                    <div class="space-y-7">
                        @foreach ($page['sections'] as $section)
                            <section>
                                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h3 class="font-semibold text-gray-800">{{ $section['section_label'] }} Section</h3>
                                        <p class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $section['section_key'] }}</p>
                                    </div>

                                    @if ($page['page_url'] && $section['anchor'])
                                        <a href="{{ url($page['page_url']).'#'.$section['anchor'] }}" target="_blank" rel="noopener"
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-sky-600 hover:text-sky-800">
                                            Open this section
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7m0 0v7m0-7L10 14M5 7v12a2 2 0 002 2h12a2 2 0 002-2v-5" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                                    @foreach ($section['media'] as $media)
                                        @php
                                            $domId = 'media-'.substr(sha1($media['media_key']), 0, 12);
                                            $oldForThisImage = old('media_key') === $media['media_key'];
                                        @endphp

                                        <article class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                                            <div class="border-b border-gray-100 px-5 py-4">
                                                <div class="flex items-start justify-between gap-3">
                                                    <div>
                                                        <h4 class="font-semibold text-gray-900">{{ $media['label'] }}</h4>
                                                        <p class="mt-1 font-mono text-[11px] text-gray-400">{{ $media['media_key'] }}</p>
                                                    </div>
                                                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $media['has_override'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                                        {{ $media['has_override'] ? 'Custom WebP' : 'Default' }}
                                                    </span>
                                                </div>
                                                @if ($media['description'])
                                                    <p class="mt-3 text-sm leading-5 text-gray-500">{{ $media['description'] }}</p>
                                                @endif
                                            </div>

                                            <div class="p-5">
                                                <div class="relative mb-4 flex h-52 items-center justify-center overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                                                    <img src="{{ $media['url'] }}" alt="{{ $media['alt_text'] }}"
                                                        class="{{ $media['url'] ? '' : 'hidden' }} h-full w-full object-contain p-3"
                                                        data-media-preview="{{ $domId }}">
                                                    <span class="{{ $media['url'] ? 'hidden' : '' }} text-sm text-gray-400" data-empty-preview="{{ $domId }}">
                                                        No preview available
                                                    </span>
                                                </div>

                                                <div class="mb-5 grid grid-cols-2 gap-3 rounded-lg bg-gray-50 p-3 text-xs text-gray-500">
                                                    <div>
                                                        <span class="block font-semibold text-gray-700">Position</span>
                                                        {{ Str::headline($media['slot_key']) }}
                                                    </div>
                                                    <div>
                                                        <span class="block font-semibold text-gray-700">Recommended</span>
                                                        @if ($media['recommended_width'] && $media['recommended_height'])
                                                            {{ $media['recommended_width'] }} × {{ $media['recommended_height'] }} px
                                                        @else
                                                            Not specified
                                                        @endif
                                                    </div>
                                                    @if ($media['has_override'])
                                                        <div>
                                                            <span class="block font-semibold text-gray-700">Uploaded size</span>
                                                            {{ $media['width'] }} × {{ $media['height'] }} px
                                                        </div>
                                                        <div>
                                                            <span class="block font-semibold text-gray-700">File size</span>
                                                            {{ number_format(($media['size'] ?? 0) / 1024, 1) }} KB
                                                        </div>
                                                    @endif
                                                </div>

                                                <form method="POST" action="{{ route('admin.images.update', $media['media_key']) }}"
                                                    enctype="multipart/form-data" class="space-y-4">
                                                    @csrf
                                                    <input type="hidden" name="media_key" value="{{ $media['media_key'] }}">

                                                    <div>
                                                        <label class="mb-1 block text-sm font-medium text-gray-700" for="image-{{ $domId }}">
                                                            {{ $media['has_override'] ? 'Replace WebP image' : 'Upload WebP image' }}
                                                        </label>
                                                        <input id="image-{{ $domId }}" type="file" name="image"
                                                            accept=".webp,image/webp" required data-webp-input data-preview-target="{{ $domId }}"
                                                            class="block w-full rounded-md border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:border-0 file:bg-sky-50 file:px-4 file:py-2.5 file:font-semibold file:text-sky-700 hover:file:bg-sky-100">
                                                        <p class="mt-1 text-xs text-gray-400">WebP only, maximum 5 MB.</p>
                                                    </div>

                                                    <div>
                                                        <label class="mb-1 block text-sm font-medium text-gray-700" for="alt-{{ $domId }}">Alt text</label>
                                                        <input id="alt-{{ $domId }}" type="text" name="alt_text" maxlength="255"
                                                            value="{{ $oldForThisImage ? old('alt_text') : $media['alt_text'] }}"
                                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                                    </div>

                                                    <button type="submit"
                                                        class="inline-flex items-center rounded-md bg-primary-hover px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                                                        {{ $media['has_override'] ? 'Replace Image' : 'Upload Image' }}
                                                    </button>
                                                </form>

                                                @if ($media['has_override'])
                                                    <form method="POST" action="{{ route('admin.images.destroy', $media['media_key']) }}" class="mt-3"
                                                        onsubmit="return confirm('Remove this upload and restore the original default image?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-800">
                                                            Reset to Default Image
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        @endforeach
                    </div>
                </div>
            </details>
        @empty
            <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
                <p class="font-medium text-gray-700">No image locations are registered.</p>
                <p class="mt-1 text-sm text-gray-500">Add an entry to config/site-media.php.</p>
            </div>
        @endforelse
    </div>

    <script>
        document.querySelectorAll('[data-webp-input]').forEach(input => {
            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) return;

                if (file.type !== 'image/webp' || !file.name.toLowerCase().endsWith('.webp')) {
                    input.value = '';
                    alert('Please select a valid WebP (.webp) image.');
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    input.value = '';
                    alert('The WebP image must not exceed 5 MB.');
                    return;
                }

                const target = input.dataset.previewTarget;
                const preview = document.querySelector(`[data-media-preview="${target}"]`);
                const emptyPreview = document.querySelector(`[data-empty-preview="${target}"]`);
                if (!preview) return;

                const temporaryUrl = URL.createObjectURL(file);
                preview.src = temporaryUrl;
                preview.classList.remove('hidden');
                emptyPreview?.classList.add('hidden');
                preview.onload = () => URL.revokeObjectURL(temporaryUrl);
            });
        });
    </script>
</x-admin-layout>
