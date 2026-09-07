<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Blog;
use App\Models\ContentAudience;
use App\Models\NewsletterSubscriber;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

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

        $editingPromotion = null;

        return view('admin.promotions.index', compact('promotions', 'categories', 'audiences', 'contents', 'subscriberCount', 'editingPromotion'));
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $promotion = DB::transaction(function () use ($validated, $request) {
            $promotion = Promotion::create(Arr::only($validated, ['name', 'title', 'description', 'cta_text', 'cta_url', 'starts_at', 'ends_at', 'is_active', 'priority']));
            $this->storeImage($promotion, $request);
            $this->syncPlacements($promotion, $validated['placements'] ?? []);

            return $promotion;
        });

        return back()->with('success', 'Promotion created.');
    }

    public function edit(Promotion $promotion)
    {
        $promotions = Promotion::withCount(['placements as impressions_count' => fn ($query) => $query->join('promotion_events', 'promotion_events.promotion_placement_id', '=', 'promotion_placements.id')->where('promotion_events.event_type', 'impression')])
            ->withCount(['placements as clicks_count' => fn ($query) => $query->join('promotion_events', 'promotion_events.promotion_placement_id', '=', 'promotion_placements.id')->where('promotion_events.event_type', 'click')])
            ->with('placements')->latest()->paginate(15);
        $categories = Category::orderBy('type')->orderBy('name')->get();
        $audiences = ContentAudience::where('is_active', true)->orderBy('sort_order')->get();
        $contents = Blog::published()->orderBy('type')->orderBy('title')->get(['id', 'type', 'title']);
        $subscriberCount = NewsletterSubscriber::where('status', 'subscribed')->count();
        $editingPromotion = $promotion->load('placements');

        return view('admin.promotions.index', compact('promotions', 'categories', 'audiences', 'contents', 'subscriberCount', 'editingPromotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $validated = $this->validated($request);
        DB::transaction(function () use ($promotion, $validated, $request) {
            $promotion->update(Arr::only($validated, ['name', 'title', 'description', 'cta_text', 'cta_url', 'starts_at', 'ends_at', 'is_active', 'priority']));
            $this->storeImage($promotion, $request);
            $promotion->placements()->delete();
            $this->syncPlacements($promotion, $validated['placements'] ?? []);
        });

        return back()->with('success', 'Promotion updated.');
    }

    public function destroy(Promotion $promotion)
    {
        File::deleteDirectory(public_path('images/promotions/'.$promotion->id));
        $promotion->delete();
        return back()->with('success', 'Promotion removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255', 'title' => 'required|string|max:255', 'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'remove_image' => 'nullable|boolean',
            'cta_text' => 'nullable|string|max:80', 'cta_url' => 'nullable|url|max:2048',
            'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date|after_or_equal:starts_at', 'is_active' => 'nullable|boolean', 'priority' => 'nullable|integer|min:0|max:9999',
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

    private function storeImage(Promotion $promotion, Request $request): void
    {
        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            if ($promotion->image_path) {
                File::delete(public_path($promotion->image_path));
            }
            $promotion->update(['image_path' => null]);
            return;
        }

        if (! $request->hasFile('image')) {
            return;
        }

        $image = $request->file('image');
        $directory = public_path('images/promotions/'.$promotion->id);
        File::ensureDirectoryExists($directory, 0755, true);
        File::deleteDirectory($directory);
        File::ensureDirectoryExists($directory, 0755, true);

        $extension = $image->extension() ?: 'jpg';
        $filename = 'promotion-'.$promotion->id.'.'.$extension;
        $image->move($directory, $filename);
        $promotion->update(['image_path' => 'images/promotions/'.$promotion->id.'/'.$filename]);
    }
}
