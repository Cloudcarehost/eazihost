<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Services\BlogContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BlogController extends Controller
{
    /**
     * Admin dashboard: show separate paginated lists for blogs and KBs.
     */
    public function index()
    {
        $baseQuery = Blog::when(request('search'), function ($query) {
                $query->where('title', 'like', '%' . request('search') . '%');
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

        return view('blogs.create', compact('categories', 'tags', 'type'));
    }

    /**
     * Store new blog/kb (admin).
     */
    public function store(Request $request, BlogContentService $contentService)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'data' => 'required|string|max:2000000',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'type' => 'nullable|in:blog,kb',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'inline_images' => 'nullable|array|max:100',
            'inline_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $blog = null;

        try {
            DB::transaction(function () use ($request, $validated, $contentService, &$blog) {
                $blog = new Blog();
                $blog->title = $validated['title'];
                $blog->slug = Str::slug($validated['title']);
                $blog->category_id = $validated['category_id'];
                $blog->content = '<p></p>';
                $blog->user_id = auth()->id();
                $blog->published_at = $validated['published_at'] ?? null;
                $blog->meta_title = $validated['meta_title'] ?? null;
                $blog->meta_description = $validated['meta_description'] ?? null;
                $blog->type = $validated['type'] ?? 'blog';
                $blog->save();

                if ($blog->type === 'blog') {
                    $blog->content = $contentService->prepare(
                        $blog,
                        $validated['data'],
                        $request->file('inline_images', [])
                    );
                    $this->ensureContentIsNotEmpty($blog->content);

                    if ($request->hasFile('thumbnail')) {
                        $blog->thumbnail = $contentService->storeThumbnail($blog, $request->file('thumbnail'));
                    }
                } else {
                    $blog->content = $validated['data'];
                    $this->storeLegacyThumbnail($request, $blog);
                }

                $blog->save();
                $blog->tags()->sync($validated['tags'] ?? []);

            });
        } catch (\Throwable $exception) {
            if ($blog && $blog->type === 'blog') {
                $contentService->deleteBlogFiles($blog);
            }

            throw $exception;
        }

        if ($blog->type === 'blog') {
            $contentService->cleanupUnusedMedia($blog);
        }

        return redirect()->route('dashboard')->with('success', ucfirst($blog->type) . ' created successfully!');
    }

    /**
     * Update existing blog/kb (admin).
     */
    public function update(Request $request, Blog $blog, BlogContentService $contentService)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'data' => 'required|string|max:2000000',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'type' => 'nullable|in:blog,kb',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'inline_images' => 'nullable|array|max:100',
            'inline_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $blog, $contentService) {
                $blog->title = $validated['title'];
                $blog->slug = Str::slug($validated['title']);
                $blog->category_id = $validated['category_id'];
                $blog->published_at = $validated['published_at'] ?? null;
                $blog->meta_title = $validated['meta_title'] ?? null;
                $blog->meta_description = $validated['meta_description'] ?? null;
                $blog->type = $validated['type'] ?? $blog->type;

                if ($blog->type === 'blog') {
                    $blog->content = $contentService->prepare(
                        $blog,
                        $validated['data'],
                        $request->file('inline_images', [])
                    );
                    $this->ensureContentIsNotEmpty($blog->content);

                    if ($request->hasFile('thumbnail')) {
                        $oldThumbnail = $blog->thumbnail;
                        $blog->thumbnail = $contentService->storeThumbnail($blog, $request->file('thumbnail'));

                        if ($oldThumbnail && $oldThumbnail !== $blog->thumbnail) {
                            File::delete(public_path($oldThumbnail));
                        }
                    }
                } else {
                    $blog->content = $validated['data'];
                    $this->storeLegacyThumbnail($request, $blog);
                }

                $blog->save();
                $blog->tags()->sync($validated['tags'] ?? []);
            });
        } catch (\Throwable $exception) {
            if (($blog->type ?? 'blog') === 'blog') {
                $blog->refresh();
                $contentService->cleanupUntrackedFiles($blog);
            }

            throw $exception;
        }

        if ($blog->type === 'blog') {
            $contentService->cleanupUnusedMedia($blog);
        }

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

        return view('blogs.edit', compact('blog', 'categories', 'tags', 'type'));
    }

    /**
     * Delete blog/kb (admin).
     */
    public function destroy(Blog $blog, BlogContentService $contentService)
    {
        if (($blog->type ?? 'blog') === 'blog') {
            $contentService->deleteBlogFiles($blog);
        } elseif ($blog->thumbnail) {
            File::delete(public_path($blog->thumbnail));
        }

        $blog->delete();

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

    private function storeLegacyThumbnail(Request $request, Blog $blog): void
    {
        if (! $request->hasFile('thumbnail')) {
            return;
        }

        $image = $request->file('thumbnail');
        $filename = $blog->id.'.jpg';
        $path = public_path('images/blog');
        File::ensureDirectoryExists($path, 0755, true);

        if ($blog->thumbnail) {
            File::delete(public_path($blog->thumbnail));
        }

        $image->move($path, $filename);
        $blog->thumbnail = 'images/blog/'.$filename;
    }

    /**
     * Public index -> only show items where type = 'blog'
     */
    public function publicIndex()
    {
        $searchTerm = request('search');

        $blogs = Blog::where('type', 'blog')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with('category')
            ->when($searchTerm, function ($query) use ($searchTerm) {
                $query->where('title', 'like', '%' . $searchTerm . '%');
            })
            ->when(request('category'), function ($query) {
                $query->where('category_id', request('category'))
                      ->orWhereHas('category', function($q) {
                          $q->where('parent_id', request('category'));
                      });
            })
            ->when(request('tag'), function ($query) {
                $query->whereHas('tags', function($q) {
                    $q->where('slug', request('tag'));
                });
            })
            ->latest('published_at')
            ->paginate(5)
            ->withQueryString();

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
                        $query->where('title', 'like', '%' . $searchTerm . '%');
                    }
                }
            ])->get();

        $tags = \App\Models\Tag::where('type', 'blog')->get();

        return view('user.blog', compact('blogs', 'categories', 'tags'));
    }

    /**
     * Public show -> only show items where type = 'blog'
     *
     * We expect this method to be matched by a route that passes slug as a path param:
     * Route::get('/articles/{slug}', [BlogController::class, 'publicShow'])->name('single-articles');
     */
    public function publicShow($slug)
    {
        $query = Blog::where('type', 'blog')->where('slug', $slug);
        
        if (!auth()->check()) {
            $query->whereNotNull('published_at')
                  ->where('published_at', '<=', now());
        }

        $blog = $query->firstOrFail();

        $relatedBlogs = Blog::where('type', 'blog')
            ->where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->limit(3)
            ->get();

        return view('user.single-blog', compact('blog', 'relatedBlogs'));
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
