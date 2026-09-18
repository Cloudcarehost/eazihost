<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\ContentFeedback;
use App\Services\ContentEngagementService;
use Illuminate\Http\Request;

class ContentFeedbackController extends Controller
{
    public function store(Request $request, Blog $blog, ContentEngagementService $engagement)
    {
        abort_unless($blog->isPublished(), 404);

        $validated = $request->validate([
            'is_helpful' => 'required|boolean',
            'reason' => 'nullable|string|max:500',
        ]);

        ContentFeedback::updateOrCreate(
            ['blog_id' => $blog->id, 'visitor_hash' => $engagement->visitorHash($request)],
            ['is_helpful' => $validated['is_helpful'], 'reason' => $validated['reason'] ?? null]
        );

        return response()->json(['ok' => true, 'message' => 'Thanks for your feedback.']);
    }
}
