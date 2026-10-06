<?php

namespace App\Http\Controllers;

use App\Models\PromotionPlacement;
use App\Models\PromotionEvent;
use App\Models\Blog;
use App\Services\ContentEngagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PromotionTrackingController extends Controller
{
    public function impression(Request $request, PromotionPlacement $placement, ContentEngagementService $engagement)
    {
        abort_unless($placement->promotion()->active()->exists(), 404);

        $contentId = $this->validContentId($request);
        $visitorHash = $engagement->visitorHash($request);
        $dedupeKey = 'promotion-impression:'.$placement->id.':'.($contentId ?: 0).':'.$visitorHash;

        if (Cache::add($dedupeKey, true, now()->addHour())) {
            PromotionEvent::create(['promotion_placement_id' => $placement->id, 'event_type' => 'impression', 'visitor_hash' => $visitorHash, 'blog_id' => $contentId]);
        }

        return response()->noContent();
    }

    public function click(Request $request, PromotionPlacement $placement, ContentEngagementService $engagement)
    {
        $promotion = $placement->promotion()->active()->first();
        abort_unless($promotion?->cta_url, 404);

        PromotionEvent::create(['promotion_placement_id' => $placement->id, 'event_type' => 'click', 'visitor_hash' => $engagement->visitorHash($request), 'blog_id' => $this->validContentId($request)]);

        return redirect()->away($promotion->cta_url);
    }

    private function validContentId(Request $request): ?int
    {
        $contentId = $request->integer('content_id');

        return $contentId > 0 && Blog::whereKey($contentId)->published()->exists() ? $contentId : null;
    }
}
