<x-user-layout>
<!-- cch-page-presentation:v2 -->
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-blue-950 via-sky-800 to-cyan-500 py-20 text-white md:py-24">
        <div class="container max-w-screen-xl mx-auto px-4 text-center">
            <div class="max-w-4xl mx-auto">
                <h1 class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-semibold"><span class="h-2 w-2 shrink-0 rounded-full bg-white"></span>Latest from CloudCareHost</h1>
                <h2 class="mt-6 text-4xl font-bold tracking-tight md:text-6xl">
                    Insights for the <br>
                    Modern Web
                </h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-sky-100">
                    Expert tutorials, tech insights, and product updates to help you build and scale faster.
                </p>

                <div class="mx-auto mt-8 max-w-3xl">
                    <form action="{{ route('blog') }}" method="GET" class="flex rounded-2xl bg-white p-2 shadow-2xl">
                        <i class="fa-solid fa-magnifying-glass my-auto ml-4 text-slate-400"></i>
                        <input type="text" name="search" placeholder="Search insights, tutorials, updates..." value="{{ request('search') }}" class="min-w-0 flex-1 border-0 px-4 py-3 text-slate-900 focus:ring-0">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <button type="submit" class="rounded-xl bg-primary px-6 py-3 font-bold text-white">
                            Search
                        </button>
                    </form>
                    @if($popularTopics->isNotEmpty())
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-2 text-sm">
                            <span class="text-sky-100">Popular:</span>
                            @foreach($popularTopics as $category)
                                <a href="{{ route('blog', ['category' => $category->id]) }}" class="rounded-full bg-white/10 px-3 py-1 hover:bg-white/20">{{ $category->name }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-12">
        <div class="container mx-auto max-w-screen-xl px-4">
            <x-content-promotion slot-key="blog_top" />
            @if(!$isArchive && $featuredBlog)
                <div class="grid overflow-hidden rounded-[2rem] bg-white shadow-xl lg:grid-cols-2">
                    <a href="{{ route('single-blog', $featuredBlog->slug) }}" class="min-h-72 bg-slate-200">
                        @if($featuredBlog->thumbnail)<img src="{{ asset($featuredBlog->thumbnail) }}" alt="{{ $featuredBlog->title }}" class="h-full min-h-72 w-full object-cover">@else<div class="h-full min-h-72 bg-gradient-to-br from-blue-800 via-sky-500 to-cyan-300"></div>@endif
                    </a>
                    <div class="flex flex-col justify-center p-8 md:p-12">
                        <span class="text-sm font-bold uppercase tracking-widest text-primary">Featured · {{ $featuredBlog->category?->name }}</span>
                        <h2 class="mt-4 text-3xl font-bold leading-tight text-slate-900 md:text-4xl"><a href="{{ route('single-blog', $featuredBlog->slug) }}">{{ $featuredBlog->title }}</a></h2>
                        <p class="mt-4 leading-7 text-slate-600">{{ $featuredBlog->excerpt ?: Str::limit(strip_tags($featuredBlog->content), 180) }}</p>
                        <div class="mt-7 flex items-center justify-between text-sm text-slate-500"><span>{{ optional($featuredBlog->user)->name }} · {{ $featuredBlog->reading_time }} min read</span><a href="{{ route('single-blog', $featuredBlog->slug) }}" class="font-bold text-primary">Read article <i class="fa-solid fa-arrow-right ml-1"></i></a></div>
                    </div>
                </div>
            @endif

            @if(!$isArchive && $editorPicks->isNotEmpty())
                <div class="mt-14"><div class="mb-6 flex items-end justify-between"><div><p class="text-sm font-bold uppercase tracking-widest text-primary">Editor picks</p><h2 class="mt-2 text-3xl font-bold text-slate-900">Worth your attention</h2></div></div><div class="grid gap-6 md:grid-cols-2">@foreach($editorPicks as $content) @include('user.partials.content-card') @endforeach</div></div>
            @endif

            @if(!$isArchive && $trendingBlogs->isNotEmpty())
                <div class="mt-16"><div class="mb-6"><p class="text-sm font-bold uppercase tracking-widest text-primary">Trending now</p><h2 class="mt-2 text-3xl font-bold text-slate-900">Popular with readers</h2></div><div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">@foreach($trendingBlogs as $content) @include('user.partials.content-card') @endforeach</div></div>
            @endif

            @if(!$isArchive && $topicCategories->isNotEmpty())
                <div class="mt-16"><div class="mb-6"><p class="text-sm font-bold uppercase tracking-widest text-primary">Browse by topic</p><h2 class="mt-2 text-3xl font-bold text-slate-900">Find the right answer faster</h2></div><div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($topicCategories as $category)
                        @include('user.partials.topic-card', ['category' => $category, 'listingRoute' => 'blog'])
                    @endforeach
                </div></div>
            @endif

            <div class="mt-16 border-t border-slate-200 pt-14">
                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end"><div><p class="text-sm font-bold uppercase tracking-widest text-primary">{{ $isArchive ? 'Article archive' : 'Latest articles' }}</p><h2 class="mt-2 text-3xl font-bold text-slate-900">{{ $isArchive ? 'Results for your selection' : 'Fresh from CloudCareHost' }}</h2></div><a href="{{ route('blog') }}" class="text-sm font-bold text-primary">Clear filters</a></div>
                <form method="GET" class="mt-7 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-4">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <select name="category" class="rounded-lg border-slate-200 text-sm"><option value="">All topics</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>
                    <select name="audience" class="rounded-lg border-slate-200 text-sm"><option value="">All audiences</option>@foreach($audiences as $audience)<option value="{{ $audience->slug }}" @selected(request('audience') === $audience->slug)>{{ $audience->name }}</option>@endforeach</select>
                    <select name="tag" class="rounded-lg border-slate-200 text-sm"><option value="">All tags</option>@foreach($tags as $tag)<option value="{{ $tag->slug }}" @selected(request('tag') === $tag->slug)>{{ $tag->name }}</option>@endforeach</select>
                    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-bold text-white">Apply filters</button>
                </form>
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">@forelse($blogs as $content) @include('user.partials.content-card') @empty <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center"><h3 class="text-xl font-bold">No articles found</h3><p class="mt-2 text-slate-600">Try a broader search or clear the filters.</p></div> @endforelse</div>
                @if($blogs->hasPages())<div class="mt-10">{{ $blogs->links() }}</div>@endif
            </div>

            @if(!$isArchive && $tags->isNotEmpty())<div class="mt-16 rounded-3xl bg-white p-8 shadow-sm"><h2 class="text-xl font-bold text-slate-900">Popular tags</h2><div class="mt-5 flex flex-wrap gap-3">@foreach($tags as $tag)<a href="{{ route('blog', ['tag' => $tag->slug]) }}" class="rounded-full bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-blue-100 hover:text-primary">#{{ $tag->name }}</a>@endforeach</div></div>@endif

            <div class="mt-16 grid overflow-hidden rounded-[2rem] bg-slate-950 text-white lg:grid-cols-[1.2fr,0.8fr]"><div class="p-9 md:p-12"><p class="text-sm font-bold uppercase tracking-widest text-sky-300">CloudCareHost hosting</p><h2 class="mt-3 text-3xl font-bold">Build on hosting that keeps up with your ideas.</h2><p class="mt-4 max-w-xl text-slate-300">Get fast, secure hosting with support when you need it.</p><a href="{{ route('hosting.shared') }}" class="mt-7 inline-block rounded-xl bg-primary px-6 py-3 font-bold">Explore hosting plans</a></div><div class="bg-gradient-to-br from-sky-400/30 to-blue-600/10 p-10"><form method="POST" action="{{ route('newsletter.subscribe') }}">@csrf<input type="hidden" name="source" value="blog_home"><p class="text-lg font-bold">Get useful guides in your inbox.</p><div class="mt-5 flex rounded-xl bg-white p-2"><input required name="email" type="email" placeholder="Email address" class="min-w-0 flex-1 border-0 px-3 text-slate-900 focus:ring-0"><button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-bold">Subscribe</button></div>@if(session('newsletter_success'))<p class="mt-3 text-sm text-green-300">{{ session('newsletter_success') }}</p>@endif @error('email')<p class="mt-3 text-sm text-red-300">{{ $message }}</p>@enderror</form></div></div>
        </div>
    </section>
</x-user-layout>
