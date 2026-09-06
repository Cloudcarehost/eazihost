<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReplaceSiteMediaRequest;
use App\Services\SiteMediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteMediaController extends Controller
{
    public function manage(SiteMediaService $mediaService): View
    {
        $mediaItems = $mediaService->catalog();
        $mediaGroups = $mediaService->groupedCatalog();

        return view('admin.images.index', compact('mediaItems', 'mediaGroups'));
    }

    public function index(SiteMediaService $mediaService): JsonResponse
    {
        $items = $mediaService->catalog();

        return response()->json([
            'ok' => true,
            'media' => $items,
            'pages' => $mediaService->groupedCatalog(),
        ]);
    }

    public function update(
        ReplaceSiteMediaRequest $request,
        string $mediaKey,
        SiteMediaService $mediaService
    ): JsonResponse|RedirectResponse {
        $siteMedia = $mediaService->registeredModel($mediaKey);
        $media = $mediaService->replace(
            $siteMedia,
            $request->file('image'),
            $request->validated('alt_text'),
            $request->user()?->id
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Image updated successfully.',
                'media' => $mediaService->registeredPayload($media),
            ]);
        }

        return back()->with('success', 'Image updated successfully.');
    }

    public function destroy(
        Request $request,
        string $mediaKey,
        SiteMediaService $mediaService
    ): JsonResponse|RedirectResponse {
        $siteMedia = $mediaService->registeredModel($mediaKey);
        $media = $mediaService->reset($siteMedia);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Uploaded image removed; the default image will be used.',
                'media' => $mediaService->registeredPayload($media),
            ]);
        }

        return back()->with('success', 'Uploaded image removed; the default image will be used.');
    }
}
