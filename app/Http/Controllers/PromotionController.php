<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Blog;
use App\Models\ContentAudience;
use App\Models\NewsletterSubscriber;
use App\Models\Promotion;
use App\Models\PromotionPlacement;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::withCount(['placements as impressions_count' => fn ($query) => $query->join('promotion_events', 'promotion_events.promotion_placement_id', '=', 'promotion_placements.id')->where('promotion_events.event_type', 'impression')])
            ->withCount(['placements as clicks_count' => fn ($query) => $query->join('promotion_events', 'promotion_events.promotion_placement_id', '=', 'promotion_placements.id')->where('promotion_events.event_type', 'click')])
            ->with('placements')->latest()->paginate(15);
        $categories = Category::orderBy('type')->orderBy('name')->get();
        $audiences = ContentAudience::where('is_active', true)->orderBy('sort_order')->get();
        $contents = Blog::published()->orderBy('type')->orderBy('title')->get(['id', 'type', 'title']);
        $subscriberCount = NewsletterSubscriber::where('status', 'subscribed')->count();

        return view('admin.promotions.index', compact('promotions', 'categories', 'audiences', 'contents', 'subscriberCount'));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $promotion = Promotion::create($validated);
        $this->syncPlacements($promotion, $validated['placements'] ?? []);
        return back()->with('success', 'Promotion created.');
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $this->validated($request);
        $promotion->update($validated);
        $promotion->placements()->delete();
        $this->syncPlacements($promotion, $validated['placements'] ?? []);
        return back()->with('success', 'Promotion updated.');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return back()->with('success', 'Promotion removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255', 'title' => 'required|string|max:255', 'description' => 'nullable|string|max:1000',
            'image_path' => 'nullable|string|max:2048', 'cta_text' => 'nullable|string|max:80', 'cta_url' => 'nullable|url|max:2048',
            'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date', 'is_active' => 'nullable|boolean', 'priority' => 'nullable|integer|min:0|max:9999',
            'placements' => 'required|array|min:1', 'placements.*.slot_key' => 'required|in:blog_top,blog_sidebar,blog_inline,blog_bottom,kb_top,kb_sidebar,kb_bottom',
            'placements.*.content_type' => 'nullable|in:blog,kb', 'placements.*.category_id' => 'nullable|exists:categories,id', 'placements.*.content_audience_id' => 'nullable|exists:content_audiences,id',
            'placements.*.blog_id' => 'nullable|exists:blogs,id',
        ]);
    }

    private function syncPlacements(Promotion $promotion, array $placements): void
    {
        foreach ($placements as $placement) {
            $promotion->placements()->create([
                'slot_key' => $placement['slot_key'], 'content_type' => $placement['content_type'] ?? null,
                'category_id' => $placement['category_id'] ?? null, 'content_audience_id' => $placement['content_audience_id'] ?? null,
                'blog_id' => $placement['blog_id'] ?? null,
            ]);
        }
    }
}
