@props(['slotKey', 'content' => null])
@php($placement = app(\App\Services\PromotionService::class)->forSlot($slotKey, $content))
@if($placement && $placement->promotion)
    <aside data-promotion data-impression-url="{{ route('promotions.impression', ['placement' => $placement->id, 'content_id' => $content?->id]) }}" class="overflow-hidden rounded-2xl border border-blue-200 bg-blue-50">
        @if($placement->promotion->image_path)<img src="{{ asset($placement->promotion->image_path) }}" alt="" class="h-40 w-full object-cover" loading="lazy">@endif
        <div class="p-6"><p class="text-xs font-bold uppercase tracking-widest text-primary">CloudCareHost offer</p><h2 class="mt-2 text-xl font-bold text-slate-900">{{ $placement->promotion->title }}</h2>@if($placement->promotion->description)<p class="mt-2 text-sm leading-6 text-slate-600">{{ $placement->promotion->description }}</p>@endif
            @if($placement->promotion->cta_url)<a href="{{ route('promotions.click', ['placement' => $placement->id, 'content_id' => $content?->id]) }}" class="mt-5 inline-block rounded-xl bg-primary px-4 py-2 text-sm font-bold text-white">{{ $placement->promotion->cta_text ?: 'Learn more' }}</a>@endif
        </div>
    </aside>
    @once
        <script>
            document.addEventListener('DOMContentLoaded', () => document.querySelectorAll('[data-promotion]').forEach(element => {
                const url = element.dataset.impressionUrl;
                if (!url || !('IntersectionObserver' in window)) return;
                const observer = new IntersectionObserver(entries => entries.forEach(entry => { if (entry.isIntersecting) { fetch(url, {method: 'POST', headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}}).catch(() => {}); observer.unobserve(entry.target); } }), {threshold: 0.5});
                observer.observe(element);
            }));
        </script>
    @endonce
@endif
