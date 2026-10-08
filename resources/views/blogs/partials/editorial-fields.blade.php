@php
    $selectedAudiences = old('audiences', isset($blog) ? $blog->audiences->pluck('id')->all() : []);
    $featured = isset($blog) ? $blog->placements->firstWhere('surface', 'blog_home') : null;
@endphp

<section class="rounded-xl border border-gray-200 bg-white p-5">
    <h3 class="text-lg font-semibold text-gray-900">Basic information</h3>
    <div class="mt-4 grid gap-5 md:grid-cols-2">
        <div>
            <label for="slug" class="block text-sm font-medium text-gray-700">URL slug</label>
            <input id="slug" name="slug" value="{{ old('slug', $blog->slug ?? '') }}" placeholder="Generated from title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <p class="mt-1 text-xs text-gray-500">Leave empty when creating. Existing slugs stay unchanged unless edited here.</p>
            @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="content_type" class="block text-sm font-medium text-gray-700">Content format</label>
            <select id="content_type" name="content_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                @foreach(['article' => 'Article', 'guide' => 'Guide', 'tutorial' => 'Tutorial', 'comparison' => 'Comparison', 'news' => 'News', 'case-study' => 'Case study'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('content_type', $blog->content_type ?? 'article') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mt-5">
        <label for="excerpt" class="block text-sm font-medium text-gray-700">Excerpt</label>
        <textarea id="excerpt" name="excerpt" rows="3" maxlength="1000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Short description used in article cards and search results">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
    </div>
    <div class="mt-5">
        <label for="quick_answer" class="block text-sm font-medium text-gray-700">Quick answer / summary</label>
        <textarea id="quick_answer" name="quick_answer" rows="4" maxlength="5000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="A concise answer shown before the full article">{{ old('quick_answer', $blog->quick_answer ?? '') }}</textarea>
    </div>
</section>

<section class="rounded-xl border border-gray-200 bg-white p-5">
    <h3 class="text-lg font-semibold text-gray-900">Audience and guide details</h3>
    <div class="mt-4">
        <span class="block text-sm font-medium text-gray-700">Audience</span>
        <div class="mt-2 flex flex-wrap gap-4">
            @foreach($audiences as $audience)
                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="audiences[]" value="{{ $audience->id }}" @checked(in_array($audience->id, $selectedAudiences)) class="rounded border-gray-300 text-blue-600">
                    {{ $audience->name }}
                </label>
            @endforeach
        </div>
    </div>
    <div class="mt-5 grid gap-5 md:grid-cols-2">
        <div>
            <label for="difficulty" class="block text-sm font-medium text-gray-700">Difficulty</label>
            <select id="difficulty" name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Not applicable</option>
                @foreach(['beginner', 'intermediate', 'advanced'] as $level)
                    <option value="{{ $level }}" @selected(old('difficulty', $blog->difficulty ?? '') === $level)>{{ ucfirst($level) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="estimated_minutes" class="block text-sm font-medium text-gray-700">Estimated completion time (minutes)</label>
            <input type="number" min="1" max="1440" id="estimated_minutes" name="estimated_minutes" value="{{ old('estimated_minutes', $blog->estimated_minutes ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        </div>
    </div>
    <div class="mt-5">
        <label for="prerequisites" class="block text-sm font-medium text-gray-700">Prerequisites</label>
        <textarea id="prerequisites" name="prerequisites" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="One prerequisite per line">{{ old('prerequisites', $blog->prerequisites ?? '') }}</textarea>
    </div>
</section>

<section class="rounded-xl border border-gray-200 bg-white p-5">
    <h3 class="text-lg font-semibold text-gray-900">Editorial review</h3>
    <div class="mt-4 grid gap-5 md:grid-cols-2">
        <div>
            <label for="content_updated_at" class="block text-sm font-medium text-gray-700">Substantially updated</label>
            <input type="datetime-local" id="content_updated_at" name="content_updated_at" value="{{ old('content_updated_at', isset($blog) && $blog->content_updated_at ? $blog->content_updated_at->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="reviewed_at" class="block text-sm font-medium text-gray-700">Reviewed</label>
            <input type="datetime-local" id="reviewed_at" name="reviewed_at" value="{{ old('reviewed_at', isset($blog) && $blog->reviewed_at ? $blog->reviewed_at->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        </div>
    </div>
</section>

@if(!$isKbContent)
<section class="rounded-xl border border-gray-200 bg-white p-5">
    <h3 class="text-lg font-semibold text-gray-900">Blog homepage placement</h3>
    <div class="mt-4 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="featured_slot" class="block text-sm font-medium text-gray-700">Featured slot</label>
            <select id="featured_slot" name="featured_slot" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Not featured</option>
                <option value="primary" @selected(old('featured_slot', $featured->slot ?? '') === 'primary')>Primary</option>
                <option value="secondary" @selected(old('featured_slot', $featured->slot ?? '') === 'secondary')>Secondary</option>
            </select>
        </div>
        <div>
            <label for="featured_position" class="block text-sm font-medium text-gray-700">Position</label>
            <input type="number" min="1" max="10" id="featured_position" name="featured_position" value="{{ old('featured_position', $featured->position ?? 1) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="featured_starts_at" class="block text-sm font-medium text-gray-700">Starts</label>
            <input type="datetime-local" id="featured_starts_at" name="featured_starts_at" value="{{ old('featured_starts_at', $featured?->starts_at?->format('Y-m-d\TH:i')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <label for="featured_ends_at" class="block text-sm font-medium text-gray-700">Ends</label>
            <input type="datetime-local" id="featured_ends_at" name="featured_ends_at" value="{{ old('featured_ends_at', $featured?->ends_at?->format('Y-m-d\TH:i')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        </div>
    </div>
</section>
@endif

