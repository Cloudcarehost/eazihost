<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ContentViewEvent;
use Illuminate\Support\Facades\Cache;

class ContentTrendingService
{
    public function forType(string $type, int $limit = 6)
    {
        $limit = max(1, min($limit, 12));

        return Cache::remember("content:trending:{$type}:{$limit}", now()->addMinutes(15), function () use ($type, $limit) {
            return Blog::published()->where('type', $type)->with(['category', 'user'])
                ->select('blogs.*')
                ->selectSub(
                    ContentViewEvent::query()->selectRaw('COUNT(*)')
                        ->whereColumn('content_view_events.blog_id', 'blogs.id')
                        ->where('viewed_at', '>=', now()->subDays(30)),
                    'recent_views'
                )
                ->orderByDesc('recent_views')
                ->orderByDesc('view_count')
                ->latest('published_at')
                ->limit($limit)
                ->get();
        });
    }

    public function forget(string $type): void
    {
        foreach (range(1, 12) as $limit) {
            Cache::forget("content:trending:{$type}:{$limit}");
        }
    }
}
