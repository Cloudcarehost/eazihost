<x-user-layout>
<!-- cch-page-presentation:v2 -->
<div class="ho-page bg-white text-[#262626]">

  <section class="ho-dark-showcase py-16 md:py-24">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px] text-center">
      <span class="inline-flex items-center gap-2 rounded-full bg-[#262626] text-[#caf355] px-4 py-1.5 text-xs font-bold uppercase tracking-wider">EaziHost Support Center</span>
      <h1 class="mt-6 text-4xl font-medium md:text-[54px] leading-tight text-white">How Can We <span class="text-[#caf355]">Help?</span></h1>
      <p class="mx-auto mt-4 max-w-2xl text-base sm:text-lg text-neutral-300">Search guides, solve common hosting and DNS issues, and get back online fast.</p>

      <form method="GET" action="{{ route('knowledge-base') }}" class="mx-auto mt-8 flex flex-col sm:flex-row gap-2 max-w-2xl rounded-2xl bg-white p-2 shadow-xl">
        <div class="flex items-center flex-1 px-3">
          <i class="fa-solid fa-magnifying-glass mr-3 text-[#757575]"></i>
          <input name="search" value="{{ request('search') }}" class="min-w-0 flex-1 border-0 py-2.5 text-[#262626] focus:ring-0 focus:outline-none text-sm" placeholder="Describe your issue or search a topic">
        </div>
        <button class="ho-btn-lime justify-center !rounded-xl">Search</button>
      </form>

      <div class="mt-6 flex flex-wrap justify-center gap-2 text-xs sm:text-sm">
        <span class="text-neutral-400">Popular:</span>
        @foreach($categories->take(6) as $category)
          <a href="{{ route('knowledge-base', ['category' => $category->id]) }}" class="rounded-full bg-[#1f1f1f] border border-white/10 px-3.5 py-1 text-neutral-200 hover:border-[#caf355] hover:text-[#caf355] transition-colors">{{ $category->name }}</a>
        @endforeach
      </div>
    </div>
  </section>

  <section class="bg-[#f7f7f7] py-14">
    <div class="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-12 lg:px-16 xl:px-24 2xl:px-[160px]">
      <x-content-promotion slot-key="kb_top" />

      @if(!$showSearchResults)
        <div>
          <div class="text-center"><p class="text-xs font-bold uppercase tracking-widest text-[#3e6b03]">Popular topics</p><h2 class="mt-2 text-3xl font-medium text-[#262626]">Browse help by task</h2></div>
          <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach($categories as $category)@include('user.partials.topic-card', ['category' => $category, 'listingRoute' => 'knowledge-base'])@endforeach</div>
        </div>
        <div class="mt-20">
          <div class="flex items-end justify-between"><div><p class="text-xs font-bold uppercase tracking-widest text-[#3e6b03]">Popular articles</p><h2 class="mt-2 text-3xl font-medium text-[#262626]">Start here</h2></div><a href="#all-articles" class="font-bold text-[#262626] underline">View all</a></div>
          <div class="mt-7 grid gap-5 md:grid-cols-2 lg:grid-cols-3">@foreach($popularKbs as $content) @include('user.partials.content-card') @endforeach</div>
        </div>
      @endif

      <div id="all-articles" class="mt-20">
        <div class="flex flex-col justify-between gap-3 md:flex-row md:items-end">
          <div><p class="text-xs font-bold uppercase tracking-widest text-[#3e6b03]">{{ $showSearchResults ? 'Search results' : 'All guides' }}</p><h2 class="mt-2 text-3xl font-medium text-[#262626]">{{ $showSearchResults ? 'Answers matching your search' : 'Explore the knowledge base' }}</h2></div>
          @if($showSearchResults)<a href="{{ route('knowledge-base') }}" class="font-bold text-[#262626] underline">Clear search</a>@endif
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">@forelse($kbs as $content) @include('user.partials.content-card') @empty<div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center"><h3 class="text-xl font-bold">No matching guide found</h3><p class="mt-2 text-[#555555]">Try different words or contact our support team.</p></div>@endforelse</div>
        @if($kbs->hasPages())<div class="mt-10">{{ $kbs->links() }}</div>@endif
      </div>

      <div class="mt-20 grid gap-6 rounded-3xl bg-white p-8 border border-[rgba(32,32,32,0.06)] md:grid-cols-3">
        <div><i class="fa-solid fa-rocket text-2xl text-[#3e6b03]"></i><h3 class="mt-3 font-bold text-[#262626]">Getting started</h3><p class="mt-2 text-sm text-[#555555]">Set up your account and first service.</p></div>
        <div><i class="fa-solid fa-screwdriver-wrench text-2xl text-[#3e6b03]"></i><h3 class="mt-3 font-bold text-[#262626]">Troubleshooting</h3><p class="mt-2 text-sm text-[#555555]">Resolve common hosting, DNS and email issues.</p></div>
        <div class="rounded-2xl bg-[#f9fcf5] border border-[#accc54] p-5">
          <h3 class="font-bold text-[#262626]">Still need help?</h3>
          <p class="mt-2 text-sm text-[#555555]">Our support team is available around the clock.</p>
          <a href="{{ route('contact') }}" class="ho-btn-lime mt-4 inline-flex !py-2.5 !px-5 text-sm">Contact support</a>
        </div>
      </div>
    </div>
  </section>

</div>
</x-user-layout>
