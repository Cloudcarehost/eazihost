<?php

namespace App\Http\Controllers;

use App\Models\ContentMedia;
use Illuminate\Http\Request;

class ContentMediaController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->string('type')->toString();

        $media = ContentMedia::query()->with('content:id,type,title')
            ->when(in_array($type, ['blog', 'kb'], true), fn ($query) => $query->whereHas('content', fn ($content) => $content->where('type', $type)))
            ->latest()
            ->limit(60)
            ->get()
            ->map(fn (ContentMedia $item) => [
                'id' => $item->id,
                'url' => asset($item->path),
                'path' => '/'.ltrim($item->path, '/'),
                'alt' => $item->alt_text ?: $item->original_name,
                'caption' => $item->caption,
                'content' => $item->content?->title,
            ]);

        return response()->json(['data' => $media]);
    }
}
