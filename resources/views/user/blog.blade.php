<x-user-layout>
    <!-- Hero Section -->
    <section class="bg-gray-900 relative pt-24 pb-16 md:pt-32 md:pb-24 overflow-hidden border-b border-gray-800">
        <!-- Abstract gradient blobs -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/20 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-600/20 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/4 pointer-events-none"></div>
        
        <div class="container max-w-screen-xl mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-white text-sm font-medium mb-6">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    Latest from cloudcarehost
                </div>
                <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 tracking-tight leading-tight">
                    Insights for the <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-400 to-blue-300">Modern Web</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-400 mb-10 max-w-2xl mx-auto">
                    Expert tutorials, tech insights, and product updates to help you build and scale faster.
                </p>
                
                <!-- Search Form -->
                <div class="max-w-xl mx-auto">
                    <form action="{{ route('blog') }}" method="GET" class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 group-focus-within:text-primary transition-colors"></i>
                        </div>
                        <input type="text" name="search" placeholder="Search insights, tutorials, updates..." value="{{ request('search') }}" class="w-full pl-12 pr-4 py-4 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white/10 transition-all backdrop-blur-sm shadow-2xl">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <button type="submit" class="absolute right-2 top-2 bottom-2 bg-primary hover:bg-primary-hover text-white px-6 rounded-lg font-medium transition-colors shadow-lg">
                            Search
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>



    <!-- Main Content Grid -->
    <section class="bg-gray-50 py-16 md:py-24">
        <div class="container max-w-screen-xl mx-auto px-4">
            
            @if(request('search'))
                <div class="mb-10 text-center">
                    <h2 class="text-2xl font-bold text-gray-900">Search results for "{{ request('search') }}"</h2>
                    <p class="text-gray-600 mt-2">Found {{ $blogs->total() }} articles</p>
                </div>
            @endif

            @if($blogs->isEmpty())
                <div class="text-center py-20 bg-white rounded-3xl border border-gray-200 shadow-sm max-w-2xl mx-auto">
                    <div class="w-20 h-20 bg-blue-50 text-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No articles found</h3>
                    <p class="text-gray-500 mb-6">We couldn't find any articles matching your current filters.</p>
                    <a href="{{ route('blog') }}" class="inline-flex items-center text-primary hover:text-primary-hover font-medium">
                        <i class="fas fa-arrow-left mr-2"></i> Back to all articles
                    </a>
                </div>
            @else

                <div class="flex flex-col lg:flex-row gap-10">
                <!-- Main Articles Area -->
                <div class="lg:w-3/4">

                <!-- Main Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($blogs as $index => $blog)
                        @if($index === 0 && $blogs->onFirstPage() && !request('search') && !request('category'))
                            <!-- Featured Post (Spans 2 columns if large screen) -->
                            <article class="col-span-1 md:col-span-2 bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 md:flex group cursor-pointer" onclick="window.location='{{ route('single-blog', $blog->slug) }}'">
                                @if($blog->thumbnail)
                                    <div class="md:w-1/2 lg:w-3/5 relative overflow-hidden bg-gray-100">
                                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/40 to-transparent z-10 md:bg-none"></div>
                                        <img src="{{ asset($blog->thumbnail) }}" alt="{{ $blog->title }}" class="w-full h-64 md:h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                                        
                                        <!-- Mobile-only meta superimposed on image -->
                                        <div class="absolute bottom-4 left-4 z-20 md:hidden flex items-center gap-2">
                                            <span class="bg-white/90 backdrop-blur text-gray-900 text-xs font-bold px-3 py-1 rounded-full">{{ $blog->category->name }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="p-8 lg:p-12 md:w-1/2 lg:w-2/5 flex flex-col justify-center relative">
                                    <div class="hidden md:flex items-center gap-3 mb-6">
                                        <span class="bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">{{ $blog->category->name }}</span>
                                        <span class="text-gray-500 text-sm font-medium flex items-center"><i class="far fa-calendar mr-1.5"></i>{{ $blog->published_at->format('M d, Y') }}</span>
                                    </div>
                                    <h2 class="text-2xl lg:text-4xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors leading-tight">
                                        {{ $blog->title }}
                                    </h2>
                                    <p class="text-gray-600 mb-8 line-clamp-3 text-lg">
                                        {{ Str::limit(strip_tags(str_replace('<', ' <', $blog->content)), 200) }}
                                    </p>
                                    <div class="mt-auto flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($blog->user->name) }}&background=random" alt="Author" class="w-10 h-10 rounded-full">
                                            <div>
                                                <div class="text-sm font-bold text-gray-900">{{ $blog->user->name }}</div>
                                                <div class="text-xs text-gray-500">Author</div>
                                            </div>
                                        </div>
                                        <div class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-all">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @else
                            <!-- Standard Grid Card -->
                            <article class="bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group cursor-pointer hover:-translate-y-1" onclick="window.location='{{ route('single-blog', $blog->slug) }}'">
                                @if($blog->thumbnail)
                                    <div class="relative h-56 overflow-hidden bg-gray-100 flex-shrink-0">
                                        <img src="{{ asset($blog->thumbnail) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                                        <div class="absolute top-4 left-4 z-20">
                                            <span class="bg-white/90 backdrop-blur text-gray-900 shadow-sm text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">{{ $blog->category->name }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="p-6 md:p-8 flex flex-col flex-1">
                                    @if(!$blog->thumbnail)
                                        <div class="flex items-center gap-3 mb-4">
                                            <span class="bg-blue-50 text-blue-700 shadow-sm text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">{{ $blog->category->name }}</span>
                                        </div>
                                    @endif
                                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors leading-snug line-clamp-2">
                                        {{ $blog->title }}
                                    </h3>
                                    <p class="text-gray-600 mb-6 line-clamp-3 flex-1">
                                        {{ Str::limit(strip_tags(str_replace('<', ' <', $blog->content)), 120) }}
                                    </p>
                                    
                                    <div class="mt-auto pt-6 border-t border-gray-100 flex items-center justify-between">
                                        <div class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($blog->user->name) }}&background=random" class="w-6 h-6 rounded-full" alt="author">
                                            {{ $blog->user->name }}
                                        </div>
                                        <div class="text-xs text-gray-500 font-medium whitespace-nowrap">
                                            {{ $blog->published_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($blogs->hasPages())
                    <div class="mt-16 flex justify-center">
                        {{ $blogs->appends(request()->query())->links() }}
                    </div>
                @endif
                
                </div> <!-- End Main Articles Area -->
                
                <!-- Sidebar -->
                <aside class="lg:w-1/4 space-y-8 mt-12 lg:mt-0">
                    <!-- Categories Widget -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 pb-4 border-b border-gray-100">Categories</h3>
                        <ul class="space-y-3 relative z-10">
                            <li>
                                <a href="{{ route('blog') }}" class="flex items-center justify-between text-gray-600 hover:text-primary transition-colors font-medium">
                                    <span>All Articles</span>
                                    <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">{{ $categories->sum('blogs_count') + $categories->sum(function($c) { return $c->subcategories->sum('blogs_count'); }) }}</span>
                                </a>
                            </li>
                            @foreach($categories as $category)
                                <li class="pt-2">
                                    <a href="{{ route('blog', ['category' => $category->id]) }}" class="flex items-center justify-between text-gray-800 hover:text-primary transition-colors font-medium {{ request('category') == $category->id ? 'text-primary' : '' }}">
                                        <span>{{ $category->name }}</span>
                                        <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">{{ $category->blogs_count }}</span>
                                    </a>
                                    @if($category->subcategories->count() > 0)
                                        <ul class="pl-4 mt-3 space-y-3 border-l-2 border-gray-100 ml-2">
                                            @foreach($category->subcategories as $sub)
                                                <li>
                                                    <a href="{{ route('blog', ['category' => $sub->id]) }}" class="flex items-center justify-between text-sm text-gray-500 hover:text-primary transition-colors {{ request('category') == $sub->id ? 'text-primary font-medium' : '' }}">
                                                        <span>{{ $sub->name }}</span>
                                                        <span class="bg-gray-100 text-gray-400 text-[10px] px-1.5 py-0.5 rounded-full">{{ $sub->blogs_count }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Tags Widget -->
                    @if(isset($tags) && $tags->count() > 0)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 pb-4 border-b border-gray-100">Popular Tags</h3>
                        <div class="flex flex-wrap gap-2 relative z-10">
                            @foreach($tags as $tag)
                                <a href="{{ route('blog', ['tag' => $tag->slug]) }}" class="inline-block px-3 py-1.5 bg-gray-50 hover:bg-primary border border-gray-100 hover:border-primary rounded-lg text-sm text-gray-600 hover:text-white transition-all {{ request('tag') == $tag->slug ? 'bg-primary text-white border-primary' : '' }}">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </aside>
                
                </div> <!-- End Flex -->
                
            @endif
            
            <!-- Newsletter / CTA Bottom -->
            <div class="mt-24 bg-gray-900 rounded-[2.5rem] p-10 md:p-16 relative overflow-hidden shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-primary/20"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-10">
                    <div class="md:w-1/2">
                        <h3 class="text-3xl font-bold text-white mb-4">Never miss an update</h3>
                        <p class="text-gray-400 text-lg">Get the latest web hosting insights, development tutorials, and tips delivered straight to your inbox.</p>
                    </div>
                    <div class="md:w-1/2 w-full">
                        <form class="relative flex" onsubmit="event.preventDefault(); alert('Subscribed!');">
                            <input type="email" placeholder="Enter your email address" class="w-full pl-6 pr-32 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary backdrop-blur-md" required>
                            <button type="submit" class="absolute right-2 top-2 bottom-2 bg-primary hover:bg-primary-hover text-white px-6 rounded-lg font-medium transition-colors shadow">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <style>
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .hide-scroll-bar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</x-user-layout>
