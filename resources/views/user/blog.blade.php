<x-user-layout>
<!-- cch-page-presentation:v2 -->
<div class="ho-page bg-white text-[#262626]">

  {{-- HostOnce Dark Editorial Hero --}}
  <section class="ho-dark-showcase py-16 md:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] text-center">
      <div class="max-w-4xl mx-auto">
        <span class="inline-flex items-center gap-2 rounded-full bg-[#262626] text-[#caf355] px-4 py-1.5 text-xs font-bold uppercase tracking-wider">
          <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#caf355]"></span>
          Latest from EaziHost
        </span>
        <h1 class="mt-6 text-4xl font-medium tracking-tight md:text-[54px] leading-tight text-white">
          Insights for the <span class="text-[#caf355]">Modern Web</span>
        </h1>
        <p class="mx-auto mt-4 max-w-2xl text-base sm:text-lg text-neutral-300">
          Expert tutorials, performance benchmarks, and product updates to help you build and scale faster.
        </p>

        <div class="mx-auto mt-8 max-w-2xl">
          <form action="{{ route('blog') }}" method="GET" class="flex flex-col sm:flex-row gap-2 rounded-2xl bg-white p-2 shadow-xl">
            <div class="flex items-center flex-1 px-3">
              <i class="fa-solid fa-magnifying-glass mr-3 text-[#757575]"></i>
              <input type="text" name="search" placeholder="Search insights, tutorials, updates..." value="{{ request('search') }}" class="min-w-0 flex-1 border-0 py-2.5 text-[#262626] bg-transparent focus:ring-0 focus:outline-none text-sm">
            </div>
            @if(request('category'))
              <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <button type="submit" class="ho-btn-lime justify-center !rounded-xl">Search</button>
          </form>
          @if($popularTopics->isNotEmpty())
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2 text-xs sm:text-sm">
              <span class="text-neutral-400">Popular:</span>
              @foreach($popularTopics as $category)
                <a href="{{ route('blog', ['category' => $category->id]) }}" class="rounded-full bg-[#1f1f1f] border border-white/10 px-3.5 py-1 text-neutral-200 hover:border-[#caf355] hover:text-[#caf355] transition-colors">{{ $category->name }}</a>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>

  <section class="bg-[#f7f7f7] py-14">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <x-content-promotion slot-key="blog_top" />

      @if(!$isArchive && $featuredBlog)
        <div class="grid overflow-hidden rounded-[28px] bg-white border border-[rgba(32,32,32,0.06)] shadow-sm lg:grid-cols-2">
          <a href="{{ route('single-blog', $featuredBlog->slug) }}" class="min-h-72 bg-[#f7f7f7]">
            @if($featuredBlog->thumbnail)
              <img src="{{ asset($featuredBlog->thumbnail) }}" alt="{{ $featuredBlog->title }}" class="h-full min-h-72 w-full object-cover">
            @else
              <div class="h-full min-h-72 bg-[#262626]"></div>
            @endif
          </a>
          <div class="flex flex-col justify-center p-8 md:p-12">
            <span class="inline-flex w-fit px-3 py-1 rounded-full bg-[#caf355] text-[#262626] text-xs font-bold uppercase tracking-wider">Featured · {{ $featuredBlog->category?->name }}</span>
            <h2 class="mt-4 text-3xl font-medium leading-tight text-[#262626] md:text-4xl"><a href="{{ route('single-blog', $featuredBlog->slug) }}" class="hover:underline">{{ $featuredBlog->title }}</a></h2>
            <p class="mt-4 leading-7 text-[#555555] text-sm sm:text-base">{{ $featuredBlog->excerpt ?: Str::limit(strip_tags($featuredBlog->content), 180) }}</p>
            <div class="mt-7 flex items-center justify-between text-sm text-[#757575]">
              <span>{{ optional($featuredBlog->user)->name }} · {{ $featuredBlog->reading_time }} min read</span>
              <a href="{{ route('single-blog', $featuredBlog->slug) }}" class="font-bold text-[#262626] hover:text-[#3e6b03]">Read article <i class="fa-solid fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      @endif

      @if(!$isArchive && $editorPicks->isNotEmpty())
        <div class="mt-14">
          <div class="mb-6"><p class="text-xs font-bold uppercase tracking-widest text-[#3e6b03]">Editor picks</p><h2 class="mt-1 text-3xl font-medium text-[#262626]">Worth your attention</h2></div>
          <div class="grid gap-6 md:grid-cols-2">@foreach($editorPicks as $content) @include('user.partials.content-card') @endforeach</div>
        </div>
      @endif

      @if(!$isArchive && $trendingBlogs->isNotEmpty())
        <div class="mt-16">
          <div class="mb-6"><p class="text-xs font-bold uppercase tracking-widest text-[#3e6b03]">Trending now</p><h2 class="mt-1 text-3xl font-medium text-[#262626]">Popular with readers</h2></div>
          <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">@foreach($trendingBlogs as $content) @include('user.partials.content-card') @endforeach</div>
        </div>
      @endif

      @if(!$isArchive && $topicCategories->isNotEmpty())
        <div class="mt-16">
          <div class="mb-6"><p class="text-xs font-bold uppercase tracking-widest text-[#3e6b03]">Browse by topic</p><h2 class="mt-1 text-3xl font-medium text-[#262626]">Find the right answer faster</h2></div>
          <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($topicCategories as $category)
              @include('user.partials.topic-card', ['category' => $category, 'listingRoute' => 'blog'])
            @endforeach
          </div>
        </div>
      @endif

      <div class="mt-16 border-t border-[rgba(32,32,32,0.08)] pt-14">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
          <div><p class="text-xs font-bold uppercase tracking-widest text-[#3e6b03]">{{ $isArchive ? 'Article archive' : 'Latest articles' }}</p><h2 class="mt-1 text-3xl font-medium text-[#262626]">{{ $isArchive ? 'Results for your selection' : 'Fresh from EaziHost' }}</h2></div>
          <a href="{{ route('blog') }}" class="text-sm font-bold text-[#262626] underline">Clear filters</a>
        </div>
        <form method="GET" class="mt-7 grid gap-3 rounded-2xl border border-[rgba(32,32,32,0.08)] bg-white p-4 md:grid-cols-4">
          <input type="hidden" name="search" value="{{ request('search') }}">
          <select name="category" class="rounded-xl border-gray-200 text-sm"><option value="">All topics</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>
          <select name="audience" class="rounded-xl border-gray-200 text-sm"><option value="">All audiences</option>@foreach($audiences as $audience)<option value="{{ $audience->slug }}" @selected(request('audience') === $audience->slug)>{{ $audience->name }}</option>@endforeach</select>
          <select name="tag" class="rounded-xl border-gray-200 text-sm"><option value="">All tags</option>@foreach($tags as $tag)<option value="{{ $tag->slug }}" @selected(request('tag') === $tag->slug)>{{ $tag->name }}</option>@endforeach</select>
          <button class="ho-btn-lime justify-center !rounded-xl !py-2.5">Apply filters</button>
        </form>
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">@forelse($blogs as $content) @include('user.partials.content-card') @empty <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center"><h3 class="text-xl font-bold">No articles found</h3><p class="mt-2 text-[#555555]">Try a broader search or clear the filters.</p></div> @endforelse</div>
        @if($blogs->hasPages())<div class="mt-10">{{ $blogs->links() }}</div>@endif
      </div>

      @if(!$isArchive && $tags->isNotEmpty())
        <div class="mt-16 rounded-3xl bg-white p-8 border border-[rgba(32,32,32,0.06)]">
          <h2 class="text-xl font-medium text-[#262626]">Popular tags</h2>
          <div class="mt-5 flex flex-wrap gap-2.5">
            @foreach($tags as $tag)
              <a href="{{ route('blog', ['tag' => $tag->slug]) }}" class="rounded-full bg-[#f7f7f7] px-4 py-2 text-sm font-medium text-[#262626] hover:bg-[#caf355] transition-colors">#{{ $tag->name }}</a>
            @endforeach
          </div>
        </div>
      @endif

      <div class="mt-16 grid overflow-hidden rounded-[28px] bg-[#1e1e1e] text-white lg:grid-cols-[1.2fr,0.8fr]">
        <div class="p-9 md:p-12">
          <p class="text-xs font-bold uppercase tracking-widest text-[#caf355]">EaziHost hosting</p>
          <h2 class="mt-3 text-3xl font-medium text-white">Build on hosting that keeps up with your ideas.</h2>
          <p class="mt-4 max-w-xl text-neutral-300 text-sm sm:text-base">Fast, secure NVMe hosting with 24/7 engineering support.</p>
          <a href="{{ route('hosting.shared') }}" class="ho-btn-lime mt-7 inline-flex">Explore hosting plans</a>
        </div>
        <div class="bg-[#262626] p-8 md:p-10 flex flex-col justify-center">
          <form method="POST" action="{{ route('newsletter.subscribe') }}">
            @csrf
            <input type="hidden" name="source" value="blog_home">
            <p class="text-lg font-medium text-white">Get useful guides in your inbox.</p>
            <div class="mt-5 flex flex-col sm:flex-row gap-2 rounded-2xl bg-white p-2">
              <input required name="email" type="email" placeholder="Email address" class="min-w-0 flex-1 border-0 px-3 py-2 text-[#262626] focus:ring-0 focus:outline-none text-sm">
              <button class="ho-btn-lime justify-center !rounded-xl !py-2.5 !px-5 text-sm">Subscribe</button>
            </div>
            @if(session('newsletter_success'))<p class="mt-3 text-sm text-[#caf355]">{{ session('newsletter_success') }}</p>@endif
            @error('email')<p class="mt-3 text-sm text-red-300">{{ $message }}</p>@enderror
          </form>
        </div>
      </div>
    </div>
  </section>

</div>
</x-user-layout>
