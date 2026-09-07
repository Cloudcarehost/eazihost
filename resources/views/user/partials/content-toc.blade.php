@if(!empty($tableOfContents))
    <nav aria-label="Table of contents" class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
        <p class="font-bold text-slate-900">In this article</p>
        <ol class="mt-3 space-y-2 text-sm">
            @foreach($tableOfContents as $item)
                <li class="{{ $item['level'] === 3 ? 'ml-4' : '' }}"><a href="#{{ $item['id'] }}" class="text-slate-600 hover:text-primary">{{ $item['text'] }}</a></li>
            @endforeach
        </ol>
    </nav>
@endif
