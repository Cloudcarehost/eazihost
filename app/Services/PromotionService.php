<?php

namespace App\Services;

use App\Models\Blog;
use App\Models\PromotionPlacement;
use Illuminate\Database\Eloquent\Builder;

class PromotionService
{
    public function forSlot(string $slotKey, ?Blog $content = null): ?PromotionPlacement
    {
        $audienceIds = $content?->audiences()->pluck('content_audiences.id')->all() ?? [];
        $contentType = $content?->type ?? (str_starts_with($slotKey, 'blog_') ? 'blog' : 'kb');

        return PromotionPlacement::query()->select('promotion_placements.*')
            ->join('content_promotions', 'content_promotions.id', '=', 'promotion_placements.promotion_id')
            ->with('promotion')
            ->where('slot_key', $slotKey)
            ->where(function (Builder $target) use ($contentType) {
                $target->whereNull('content_type')->orWhere('content_type', $contentType);
            })
            ->whereHas('promotion', fn (Builder $promotion) => $promotion->where('is_active', true)
                ->where(fn (Builder $dates) => $dates->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn (Builder $dates) => $dates->whereNull('ends_at')->orWhere('ends_at', '>=', now())))
            ->when($content, function (Builder $query) use ($content, $audienceIds) {
                $query->where(function (Builder $target) use ($content) {
                    $target->whereNull('blog_id')->orWhere('blog_id', $content->id);
                })->where(function (Builder $target) use ($content) {
                    $target->whereNull('category_id')->orWhere('category_id', $content->category_id);
                })->where(function (Builder $target) use ($audienceIds) {
                    $target->whereNull('content_audience_id');

                    if ($audienceIds !== []) {
                        $target->orWhereIn('content_audience_id', $audienceIds);
                    }
                });
            }, function (Builder $query) {
                $query->whereNull('blog_id')
                    ->whereNull('category_id')
                    ->whereNull('content_audience_id');
            })
            ->orderByDesc('content_promotions.priority')
            ->orderByDesc('promotion_placements.id')
            ->first();
    }
}
