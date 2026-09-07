<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\ContentViewEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContentEngagementService
{
    public function visitorHash(Request $request): string
    {
        $identity = implode('|', [
            (string) $request->ip(),
            mb_substr((string) $request->userAgent(), 0, 500),
            (string) $request->session()->getId(),
        ]);

        return hash_hmac('sha256', $identity, (string) config('app.key'));
    }

    public function recordView(Blog $content, Request $request): void
    {
        $event = ContentViewEvent::firstOrCreate(
            [
                'blog_id' => $content->id,
                'visitor_hash' => $this->visitorHash($request),
                'viewed_on' => now()->toDateString(),
            ],
            ['viewed_at' => now()]
        );

        if ($event->wasRecentlyCreated) {
            Blog::whereKey($content->id)->increment('view_count');
            Cache::forget('content:blog:curated');
            app(ContentTrendingService::class)->forget($content->type);
        }
    }
}
