@php
    $content = $content ?? $blog ?? $kb;
    $route = $content->type === 'kb' ? route('single-kb', $content->slug) : route('single-blog', $content->slug);
    $summary = $content->excerpt ?: Str::limit(strip_tags($content->content), 130);
@endphp
<article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
    <a href="{{ $route }}" class="block">
        @if($content->thumbnail)
            <img src="{{ asset($content->thumbnail) }}" alt="{{ $content->title }}" class="h-48 w-full object-cover" loading="lazy"
                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
            <div class="hidden flex h-48 items-end bg-gradient-to-br from-blue-700 via-sky-500 to-cyan-300 p-6" role="img" aria-label="{{ $content->title }} — article thumbnail unavailable"><span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-slate-900">CloudCareHost</span></div>
        @else
            <div class="flex h-48 items-end bg-gradient-to-br from-blue-700 via-sky-500 to-cyan-300 p-6"><span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-slate-900">CloudCareHost</span></div>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        <div class="mb-3 flex items-center gap-3 text-xs font-semibold uppercase tracking-wide">
            <span class="text-primary">{{ $content->category?->name }}</span>
            <span class="text-slate-400">{{ $content->reading_time ?? 1 }} min read</span>
        </div>
        <h3 class="text-xl font-bold leading-snug text-slate-900 group-hover:text-primary"><a href="{{ $route }}">{{ $content->title }}</a></h3>
        <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ $summary }}</p>
        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-sm text-slate-500">
            <span>{{ optional($content->published_at)->format('M j, Y') }}</span>
            <a href="{{ $route }}" class="font-semibold text-primary">Read more <i class="fa-solid fa-arrow-right ml-1"></i></a>
        </div>
    </div>
</article>
