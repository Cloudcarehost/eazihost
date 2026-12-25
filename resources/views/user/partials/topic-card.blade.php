@php
    $posts = $category->previewPosts ?? collect();
@endphp
<article class="group flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-primary hover:shadow-lg focus-within:-translate-y-1 focus-within:border-primary focus-within:shadow-lg motion-reduce:transform-none motion-reduce:transition-none">
    <div class="flex items-start justify-between gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#f9fcf5] border border-[#accc54]/30 text-primary">
            <i class="{{ $category->icon ?: 'fa-solid fa-book-open' }}"></i>
        </div>
        <p class="text-sm font-semibold text-slate-500">{{ $category->blogs_count }} article{{ $category->blogs_count == 1 ? '' : 's' }}</p>
    </div>
    <h3 class="mt-4 text-lg font-bold text-slate-900">
        <a href="{{ route($listingRoute, ['category' => $category->id]) }}" class="hover:text-primary">{{ $category->name }}</a>
    </h3>
    @if($category->description)
        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $category->description }}</p>
    @endif
    @if($posts->isNotEmpty())
        <ul class="mt-4 space-y-1">
            @foreach($posts as $post)
                <li>
                    <a href="{{ $post->type === 'kb' ? route('single-kb', $post->slug) : route('single-blog', $post->slug) }}" class="flex items-start gap-2 rounded-lg px-2 py-1.5 text-sm leading-5 text-slate-700 transition hover:bg-[#f7f7f7] hover:text-primary focus-visible:bg-[#f7f7f7] focus-visible:text-primary">
                        <i class="fa-solid fa-file-lines mt-1 text-xs text-primary"></i>
                        <span>{{ $post->title }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
    <a href="{{ route($listingRoute, ['category' => $category->id]) }}" class="group/all mt-auto inline-flex items-center pt-5 text-sm font-bold text-primary">
        View all
        <i class="fa-solid fa-arrow-right ml-1 transition group-hover/all:translate-x-1 motion-reduce:transform-none"></i>
    </a>
</article>
