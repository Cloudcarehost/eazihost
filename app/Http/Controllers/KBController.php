<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\ContentSlugRedirect;
use App\Services\ContentEngagementService;
use App\Services\ContentOutlineService;
use App\Services\ContentSearchAnalyticsService;
use App\Services\ContentTrendingService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KBController extends Controller
{
    /**
     * Public index -> only show items where type = 'kb'
     */
    public function publicIndex(Request $request, ContentSearchAnalyticsService $searchAnalytics, ContentTrendingService $trending)
    {
        $searchTerm = $request->string('search')->trim()->toString();

        $kbs = Blog::where('type', 'kb')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->with(['category', 'user'])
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
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $searchAnalytics->record($request, 'kb', $searchTerm, $kbs->total());

        $kbArticleCategoryIds = Blog::published()
            ->where('type', 'kb')
            ->whereNotNull('category_id')
            ->distinct()
            ->pluck('category_id');
        $rootIds = $kbArticleCategoryIds->merge(
            Category::whereIn('id', $kbArticleCategoryIds)->whereNotNull('parent_id')->pluck('parent_id')
        )->unique()->values();

        $categories = Category::query()
            ->whereNull('parent_id')
            ->where(function ($query) use ($rootIds) {
                $query->where('type', 'kb')->orWhereIn('id', $rootIds);
            })
            ->with([
            'subcategories' => fn ($query) => $query->withCount(['blogs' => fn ($blogs) => $blogs->published()->where('type', 'kb')]),
        ])->withCount([
            'blogs' => function ($query) use ($searchTerm) {
                $query->where('type', 'kb')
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
        $categories = $categories->filter(fn (Category $category) => $category->blogs_count > 0)
            ->sortByDesc('blogs_count')
            ->values();
        Category::attachPreviewPosts($categories, 'kb');

        $popularKbs = $trending->forType('kb', 6);
        $showSearchResults = $searchTerm !== '' || $request->filled('category');

        return view('user.knowledge-base', compact('kbs', 'categories', 'popularKbs', 'showSearchResults'));
    }

    /**
     * Public show -> only show items where type = 'kb'
     */
    public function publicShow(Request $request, $slug, ContentEngagementService $engagement, ContentOutlineService $outline)
    {
        $kb = Blog::with(['category', 'user', 'tags'])
                    ->where('type', 'kb')
                    ->where('slug', $slug)
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now())
                    ->first();

        if (! $kb) {
            $redirect = ContentSlugRedirect::with('content')->where('type', 'kb')->where('old_slug', $slug)->first();
            abort_unless($redirect?->content?->isPublished(), 404);
            return redirect()->route('single-kb', $redirect->content->slug, 301);
        }

        $engagement->recordView($kb, $request);

        $tagIds = $kb->tags->pluck('id');
        $relatedKbs = Blog::with(['category', 'user'])
            ->where('type', 'kb')
            ->where('id', '!=', $kb->id)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where(function ($related) use ($kb, $tagIds) {
                $related->where('category_id', $kb->category_id);
                if ($tagIds->isNotEmpty()) {
                    $related->orWhereHas('tags', fn ($tags) => $tags->whereIn('tags.id', $tagIds));
                }
            })
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$kb->category_id])
            ->latest('published_at')
            ->limit(3)
            ->get();

        [$articleContent, $tableOfContents] = $outline->build($kb->content);

        $seo = [
            'title' => $kb->meta_title ?: $kb->title.' | CloudCareHost Knowledge Base',
            'description' => $kb->meta_description ?: ($kb->excerpt ?: Str::limit(strip_tags($kb->content), 155)),
            'canonical' => \App\Support\CanonicalUrl::forRequest(request(), $kb->canonical_url),
            'image' => $kb->og_image ?: ($kb->thumbnail ? asset($kb->thumbnail) : asset('images/cloudcarehost-logo.jpeg')),
            'type' => 'article', 'author' => optional($kb->user)->name ?: 'CloudCareHost',
            'og_title' => $kb->og_title,
            'og_description' => $kb->og_description,
        ];

        return view('user.single-kb', compact('kb', 'relatedKbs', 'articleContent', 'tableOfContents', 'seo'));
    }
}
