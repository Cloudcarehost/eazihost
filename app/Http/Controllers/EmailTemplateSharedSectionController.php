<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailTemplateSharedSectionRequest;
use App\Models\EmailTemplateSharedSection;
use App\Services\EmailTemplateContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class EmailTemplateSharedSectionController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(EmailTemplateSharedSection::query()
            ->with(['createdBy:id,name', 'updatedBy:id,name'])->orderBy('name')->get());
    }

    public function show(EmailTemplateSharedSection $sharedSection): JsonResponse
    {
        return response()->json($sharedSection->load(['createdBy:id,name', 'updatedBy:id,name']));
    }

    public function store(EmailTemplateSharedSectionRequest $request, EmailTemplateContentService $contentService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $section = DB::transaction(fn () => EmailTemplateSharedSection::create([
            'name' => trim($validated['name']),
            'placeholder_key' => $validated['placeholder_key'],
            'description' => $validated['description'] ?? null,
            'content_html' => $contentService->sanitize($validated['content_html'], 'content_html'),
            'is_active' => $validated['is_active'] ?? true,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Shared email section created successfully.', 'shared_section' => $section], 201);
        }

        return redirect()->route('admin.email-templates.index')->with('success', 'Shared Contact & Support footer created successfully.');
    }

    public function update(EmailTemplateSharedSectionRequest $request, EmailTemplateSharedSection $sharedSection, EmailTemplateContentService $contentService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        DB::transaction(fn () => $sharedSection->update([
            'name' => trim($validated['name']),
            'placeholder_key' => $validated['placeholder_key'],
            'description' => $validated['description'] ?? null,
            'content_html' => $contentService->sanitize($validated['content_html'], 'content_html'),
            'is_active' => $validated['is_active'] ?? $sharedSection->is_active,
            'updated_by' => $request->user()->id,
        ]));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Shared email section updated successfully.', 'shared_section' => $sharedSection->fresh()]);
        }

        return redirect()->route('admin.email-templates.index')->with('success', 'Shared Contact & Support footer updated across all templates.');
    }

    public function destroy(EmailTemplateSharedSection $sharedSection): JsonResponse
    {
        $sharedSection->delete();

        return response()->json(['message' => 'Shared email section deleted successfully.']);
    }

    public function restore(int $sharedSection): JsonResponse
    {
        $section = EmailTemplateSharedSection::onlyTrashed()->findOrFail($sharedSection);
        $section->restore();

        return response()->json(['message' => 'Shared email section restored successfully.', 'shared_section' => $section->fresh()]);
    }
}
