<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\ContentAudience;
use App\Models\ContentSlugRedirect;
use App\Services\ContentEngagementService;
use App\Services\ContentEditorService;
use App\Services\ContentOutlineService;
use App\Services\ContentSearchAnalyticsService;
use App\Services\ContentTrendingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    /**
     * Admin dashboard: show separate paginated lists for blogs and KBs.
     */
    public function index()
    {
        $baseQuery = Blog::when(request('search'), function ($query) {
                $query->search(request('search'));
            })
            ->when(request('category'), function ($query) {
                $query->where('category_id', request('category'));
            });

        // paginate separately (10 per page each)
        $blogs = (clone $baseQuery)->where(function($q) {
            $q->where('type', 'blog')->orWhereNull('type');
        })->latest()->paginate(10, ['*'], 'blogs_page');
        
        $kbs = (clone $baseQuery)->where('type', 'kb')->latest()->paginate(10, ['*'], 'kbs_page');

        if(request('type') == 'categories') {
            $blogCategories = Category::where('type', 'blog')->withCount('blogs')->latest()->paginate(10, ['*'], 'blog_cat_page');
            $kbCategories = Category::where('type', 'kb')->withCount('blogs')->latest()->paginate(10, ['*'], 'kb_cat_page');
            
            $blogParents = Category::where('type', 'blog')->whereNull('parent_id')->get();
            $kbParents = Category::where('type', 'kb')->whereNull('parent_id')->get();

            return view('dashboard', compact('blogs', 'kbs', 'blogCategories', 'kbCategories', 'blogParents', 'kbParents'));
        }

        if(request('type') == 'tags') {
            $blogTags = \App\Models\Tag::where('type', 'blog')->withCount('blogs')->latest()->paginate(10, ['*'], 'blog_tag_page');
            $kbTags = \App\Models\Tag::where('type', 'kb')->withCount('blogs')->latest()->paginate(10, ['*'], 'kb_tag_page');
            
            return view('dashboard', compact('blogs', 'kbs', 'blogTags', 'kbTags'));
        }

        $type = request('type', 'blog');
        $categories = Category::where('type', $type)->get();
        
    return view('dashboard', compact('blogs', 'kbs', 'categories'));
    }

    /**
     * Show create form.
     * Accepts optional ?type=kb to create KB item (default = blog).
     */
    public function create(Request $request)
    {
        $type = $request->get('type', 'blog');
        $categories = Category::where('type', $type)->whereNull('parent_id')->with('subcategories')->get();
        $tags = \App\Models\Tag::where('type', $type)->get();
        $audiences = ContentAudience::where('is_active', true)->orderBy('sort_order')->get();

        return view('blogs.create', compact('categories', 'tags', 'audiences', 'type'));
    }

    /**
     * Store new blog/kb (admin).
     */
    public function store(Request $request, ContentEditorService $contentService)
    {
        $contentType = $request->input('type', 'blog');
        $contentType = is_string($contentType) ? $contentType : '';

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:1000',
            'quick_answer' => 'nullable|string|max:5000',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('type', $contentType),
            ],
            'data' => 'required|string|max:2000000',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:2048',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
            'og_image' => 'nullable|url|max:2048',
            'content_type' => 'required|in:article,guide,tutorial,comparison,news,case-study',
            'difficulty' => 'nullable|in:beginner,intermediate,advanced',
            'estimated_minutes' => 'nullable|integer|min:1|max:1440',
            'prerequisites' => 'nullable|string|max:5000',
            'content_updated_at' => 'nullable|date',
            'reviewed_at' => 'nullable|date',
            'audiences' => 'nullable|array',
            'audiences.*' => 'integer|exists:content_audiences,id',
            'featured_slot' => 'nullable|in:primary,secondary',
            'featured_position' => 'nullable|integer|min:1|max:10',
            'featured_starts_at' => 'nullable|date',
            'featured_ends_at' => 'nullable|date',
            'type' => 'nullable|in:blog,kb',
            'tags' => 'nullable|array',
            'tags.*' => [
                'integer',
                Rule::exists('tags', 'id')->where('type', $contentType),
            ],
            'inline_images' => 'nullable|array|max:100',
            'inline_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $blog = null;

        try {
            DB::transaction(function () use ($request, $validated, $contentService, &$blog) {
                $blog = new Blog();
                $blog->title = $validated['title'];
                $blog->slug = $validated['slug'] ?? $validated['title'];
                $blog->category_id = $validated['category_id'];
                $this->fillEditorialFields($blog, $validated);
                $blog->content = '<p></p>';
                $blog->user_id = auth()->id();
                $blog->published_at = $validated['published_at'] ?? null;
                $blog->meta_title = $validated['meta_title'] ?? null;
                $blog->meta_description = $validated['meta_description'] ?? null;
                $blog->type = $validated['type'] ?? 'blog';
                $blog->save();

                $blog->content = $contentService->prepare(
                    $blog,
                    $validated['data'],
                    $request->file('inline_images', [])
                );
                $this->ensureContentIsNotEmpty($blog->content);

                if ($request->hasFile('thumbnail')) {
                    $blog->thumbnail = $contentService->storeThumbnail($blog, $request->file('thumbnail'));
                }

                $blog->save();
                $blog->tags()->sync($validated['tags'] ?? []);
                $blog->audiences()->sync($validated['audiences'] ?? []);
                $this->syncFeaturedPlacement($blog, $validated);

            });
        } catch (\Throwable $exception) {
            if ($blog) {
                $contentService->deleteContentFiles($blog);
            }

            throw $exception;
        }

        $contentService->cleanupUnusedMedia($blog);
        Cache::forget('content:blog:curated');
        Cache::forget('content:kb:popular');

        return redirect()->route('dashboard')->with('success', ucfirst($blog->type) . ' created successfully!');
    }

    /**
     * Update existing blog/kb (admin).
     */
    public function update(Request $request, Blog $blog, ContentEditorService $contentService)
    {
        $contentType = $request->input('type', $blog->type ?? 'blog');
        $contentType = is_string($contentType) ? $contentType : '';

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('blogs', 'slug')->where('type', $contentType)->ignore($blog->id)],
            'excerpt' => 'nullable|string|max:1000',
            'quick_answer' => 'nullable|string|max:5000',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('type', $contentType),
            ],
            'data' => 'required|string|max:2000000',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|url|max:2048',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
            'og_image' => 'nullable|url|max:2048',
            'content_type' => 'required|in:article,guide,tutorial,comparison,news,case-study',
            'difficulty' => 'nullable|in:beginner,intermediate,advanced',
            'estimated_minutes' => 'nullable|integer|min:1|max:1440',
            'prerequisites' => 'nullable|string|max:5000',
            'content_updated_at' => 'nullable|date',
            'reviewed_at' => 'nullable|date',
            'audiences' => 'nullable|array',
            'audiences.*' => 'integer|exists:content_audiences,id',
            'featured_slot' => 'nullable|in:primary,secondary',
            'featured_position' => 'nullable|integer|min:1|max:10',
            'featured_starts_at' => 'nullable|date',
            'featured_ends_at' => 'nullable|date',
            'type' => 'nullable|in:blog,kb',
            'tags' => 'nullable|array',
            'tags.*' => [
                'integer',
                Rule::exists('tags', 'id')->where('type', $contentType),
            ],
            'inline_images' => 'nullable|array|max:100',
            'inline_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $blog, $contentService, $contentType) {
                $blog->title = $validated['title'];
                $requestedSlug = trim((string) ($validated['slug'] ?? ''));
                if ($requestedSlug !== '' && Str::slug($requestedSlug) !== $blog->slug) {
                    $oldSlug = $blog->slug;
                    $blog->slug = Blog::uniqueSlug($requestedSlug, $contentType, $blog->id);
                    ContentSlugRedirect::updateOrCreate(
                        ['type' => $contentType, 'old_slug' => $oldSlug],
                        ['blog_id' => $blog->id]
                    );
                }
                $blog->category_id = $validated['category_id'];
                $this->fillEditorialFields($blog, $validated);
                $blog->published_at = $validated['published_at'] ?? null;
                $blog->meta_title = $validated['meta_title'] ?? null;
                $blog->meta_description = $validated['meta_description'] ?? null;
                $blog->type = $validated['type'] ?? $blog->type;

                $blog->content = $contentService->prepare(
                    $blog,
                    $validated['data'],
                    $request->file('inline_images', [])
                );
                $this->ensureContentIsNotEmpty($blog->content);

                if ($request->hasFile('thumbnail')) {
                    $blog->thumbnail = $contentService->storeThumbnail($blog, $request->file('thumbnail'));
                }

                $blog->save();
                $blog->tags()->sync($validated['tags'] ?? []);
                $blog->audiences()->sync($validated['audiences'] ?? []);
                $this->syncFeaturedPlacement($blog, $validated);
            });
        } catch (\Throwable $exception) {
            $blog->refresh();
            $contentService->cleanupUntrackedFiles($blog);

            throw $exception;
        }

        $contentService->cleanupUnusedMedia($blog);
        Cache::forget('content:blog:curated');
        Cache::forget('content:kb:popular');

        return redirect()->route('dashboard')->with('success', ucfirst($blog->type) . ' updated successfully!');
    }

    /**
     * Admin show (optional) - using implicit model binding.
     * Keep admin show available for both blog and kb.
     */
    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }

    /**
     * Edit form (admin).
     */
    public function edit(Blog $blog)
    {
        $type = $blog->type ?? 'blog';
        $categories = Category::where('type', $type)->whereNull('parent_id')->with('subcategories')->get();
        $tags = \App\Models\Tag::where('type', $type)->get();
        $audiences = ContentAudience::where('is_active', true)->orderBy('sort_order')->get();
        $blog->load(['audiences', 'placements']);

        return view('blogs.edit', compact('blog', 'categories', 'tags', 'audiences', 'type'));
    }

    /**
     * Delete blog/kb (admin).
     */
    public function destroy(Blog $blog, ContentEditorService $contentService)
    {
        $contentService->deleteContentFiles($blog);

        DB::transaction(function () use ($blog) {
            $blog->media()->delete();
            $blog->delete();
        });
        Cache::forget('content:blog:curated');
        Cache::forget('content:kb:popular');

        return redirect()->route('dashboard')->with('success', ucfirst($blog->type) . ' deleted successfully!');
    }

    private function ensureContentIsNotEmpty(string $content): void
    {
        $plainText = trim(html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($plainText === '' && ! str_contains($content, '<img')) {
            throw ValidationException::withMessages([
                'data' => 'The content field is required.',
            ]);
        }
    }

    /**
     * Public index -> only show items where type = 'blog'
     */
    public function publicIndex(Request $request, ContentSearchAnalyticsService $searchAnalytics, ContentTrendingService $trending)
    {
        $searchTerm = $request->string('search')->trim()->toString();
        $isArchive = $searchTerm !== '' || $request->filled('category') || $request->filled('tag') || $request->filled('audience') || $request->integer('page', 1) !== 1;

        $blogs = Blog::where('type', 'blog')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with('category')
            ->when($searchTerm, function ($query) use ($searchTerm) {
                $query->search($searchTerm);
            })
            ->when(request('category'), function ($query) {
                $categoryId = request('category');
                $query->where(function ($categoryQuery) use ($categoryId) {
                    $categoryQuery->where('category_id', $categoryId)
                        ->orWhereHas('category', fn ($category) => $category->where('parent_id', $categoryId));
                });
            })
            ->when(request('tag'), function ($query) {
                $query->whereHas('tags', function($q) {
                    $q->where('slug', request('tag'));
                });
            })
            ->when($request->filled('audience'), function ($query) use ($request) {
                $query->whereHas('audiences', fn ($audiences) => $audiences->where('content_audiences.slug', $request->string('audience')));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $searchAnalytics->record($request, 'blog', $searchTerm, $blogs->total());

        $categories = Category::where('type', 'blog')
            ->whereNull('parent_id')
            ->with([
                'subcategories' => function ($query) {
                    $query->withCount(['blogs' => function ($q) {
                        $q->where('type', 'blog')
                          ->whereNotNull('published_at')
                          ->where('published_at', '<=', now());
                    }]);
                }
            ])
            ->withCount([
                'blogs' => function ($query) use ($searchTerm) {
                    $query->where('type', 'blog')
                          ->whereNotNull('published_at')
                          ->where('published_at', '<=', now());
                    if ($searchTerm) {
                        $query->search($searchTerm);
                    }
                }
            ])->orderBy('sort_order')->orderBy('name')->get();

        $categories->each(function (Category $category) {
            $category->setAttribute('blogs_count', $category->blogs_count + $category->subcategories->sum('blogs_count'));
        });
        $popularTopics = $categories
            ->filter(fn (Category $category) => $category->blogs_count > 0)
            ->sortByDesc('blogs_count')
            ->take(6)
            ->values();
        $topicCategories = $categories
            ->filter(fn (Category $category) => $category->blogs_count > 0)
            ->values();
        Category::attachPreviewPosts($topicCategories, 'blog');

        $tags = \App\Models\Tag::where('type', 'blog')->withCount(['blogs' => function ($query) {
            $query->published()->where('type', 'blog');
        }])->orderByDesc('blogs_count')->limit(16)->get();
        $audiences = ContentAudience::where('is_active', true)->orderBy('sort_order')->get();
        $featuredBlog = null;
        $editorPicks = collect();
        $trendingBlogs = collect();

        if (! $isArchive) {
            $activePlacement = fn ($placement) => $placement->where('surface', 'blog_home')
                ->where('is_active', true)
                ->where(fn ($dates) => $dates->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($dates) => $dates->whereNull('ends_at')->orWhere('ends_at', '>=', now()));

            [$featuredBlog, $editorPicks, $trendingBlogs] = Cache::remember('content:blog:curated', now()->addMinutes(10), function () use ($activePlacement, $trending) {
                $featured = Blog::published()->where('type', 'blog')->with(['category', 'user', 'tags'])
                    ->whereHas('placements', fn ($placement) => $activePlacement($placement)->where('slot', 'primary'))
                    ->orderBy(\App\Models\ContentPlacement::select('position')
                        ->whereColumn('content_placements.blog_id', 'blogs.id')
                        ->where('surface', 'blog_home')->where('slot', 'primary')->limit(1))
                    ->latest('published_at')->first();
                $picks = Blog::published()->where('type', 'blog')->with(['category', 'user'])
                    ->when($featured, fn ($query) => $query->where('id', '!=', $featured->id))
                    ->whereHas('placements', fn ($placement) => $activePlacement($placement)->where('slot', 'secondary'))
                    ->orderBy(\App\Models\ContentPlacement::select('position')
                        ->whereColumn('content_placements.blog_id', 'blogs.id')
                        ->where('surface', 'blog_home')->where('slot', 'secondary')->limit(1))
                    ->latest('published_at')->limit(2)->get();
                $trending = $trending->forType('blog', 4)
                    ->when($featured, fn ($items) => $items->reject(fn (Blog $item) => $item->id === $featured->id))
                    ->values();
                return [$featured, $picks, $trending];
            });
        }

        return view('user.blog', compact('blogs', 'categories', 'tags', 'audiences', 'featuredBlog', 'editorPicks', 'trendingBlogs', 'isArchive', 'popularTopics', 'topicCategories'));
    }

    /**
     * Public show -> only show items where type = 'blog'
     *
     * We expect this method to be matched by a route that passes slug as a path param:
     * Route::get('/articles/{slug}', [BlogController::class, 'publicShow'])->name('single-articles');
     */
    public function publicShow(Request $request, $slug, ContentEngagementService $engagement, ContentOutlineService $outline)
    {
        $query = Blog::where('type', 'blog')->where('slug', $slug);
        
        if (!auth()->check()) {
            $query->whereNotNull('published_at')
                  ->where('published_at', '<=', now());
        }

        $blog = $query->with(['category', 'user', 'tags', 'audiences'])->first();
        if (! $blog) {
            $redirect = ContentSlugRedirect::with('content')->where('type', 'blog')->where('old_slug', $slug)->first();
            abort_unless($redirect?->content?->isPublished(), 404);
            return redirect()->route('single-blog', $redirect->content->slug, 301);
        }

        $engagement->recordView($blog, $request);

        $tagIds = $blog->tags->pluck('id');
        $relatedBlogs = Blog::with(['category', 'user'])
            ->where('type', 'blog')
            ->where('id', '!=', $blog->id)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($related) use ($blog, $tagIds) {
                $related->where('category_id', $blog->category_id);
                if ($tagIds->isNotEmpty()) {
                    $related->orWhereHas('tags', fn ($tags) => $tags->whereIn('tags.id', $tagIds));
                }
            })
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$blog->category_id])
            ->latest('published_at')
            ->limit(3)
            ->get();

        [$articleContent, $tableOfContents] = $outline->build($blog->content);

        $seo = [
            'title' => $blog->meta_title ?: $blog->title.' | CloudCareHost Blog',
            'description' => $blog->meta_description ?: ($blog->excerpt ?: Str::limit(strip_tags($blog->content), 155)),
            'canonical' => \App\Support\CanonicalUrl::forRequest(request(), $blog->canonical_url),
            'image' => $blog->og_image ?: ($blog->thumbnail ? asset($blog->thumbnail) : asset('images/cloudcarehost-logo.jpeg')),
            'type' => 'article', 'author' => optional($blog->user)->name ?: 'CloudCareHost',
            'og_title' => $blog->og_title,
            'og_description' => $blog->og_description,
        ];

        return view('user.single-blog', compact('blog', 'relatedBlogs', 'articleContent', 'tableOfContents', 'seo'));
    }

    private function fillEditorialFields(Blog $blog, array $validated): void
    {
        foreach (['excerpt', 'quick_answer', 'content_type', 'difficulty', 'estimated_minutes', 'prerequisites',
            'content_updated_at', 'reviewed_at', 'canonical_url', 'og_title', 'og_description', 'og_image'] as $field) {
            $blog->{$field} = $validated[$field] ?? null;
        }
        $blog->reading_time = max(1, (int) ceil(str_word_count(strip_tags((string) ($validated['data'] ?? ''))) / 200));
        $blog->reviewed_by = ! empty($validated['reviewed_at']) ? auth()->id() : null;
    }

    private function syncFeaturedPlacement(Blog $blog, array $validated): void
    {
        $slot = $validated['featured_slot'] ?? null;
        $blog->placements()->where('surface', 'blog_home')->delete();
        if ($blog->type !== 'blog' || ! $slot) {
            return;
        }

        $blog->placements()->create([
            'surface' => 'blog_home',
            'slot' => $slot,
            'position' => $validated['featured_position'] ?? 1,
            'starts_at' => $validated['featured_starts_at'] ?? null,
            'ends_at' => $validated['featured_ends_at'] ?? null,
            'is_active' => true,
        ]);
    }

     public function showDevelopment()
    {
        $categorySlug = 'development';

        $category = Category::where('slug', $categorySlug)->first();
        
        if (! $category) {
            $blogs = collect();
            return view('user.development', compact('blogs'));
        }

        $blogs = Blog::where('type', 'blog')
            ->where('category_id', $category->id)
            ->whereNotNull('published_at')
            ->limit(3)
            ->get();

        return view('user.development', compact('blogs'));
    }
}
