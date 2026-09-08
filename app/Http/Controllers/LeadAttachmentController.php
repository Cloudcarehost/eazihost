<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadAttachment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadAttachmentController extends Controller
{
    public function store(Request $request, Lead $lead): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg,webp,txt,csv'],
            'lead_activity_id' => ['nullable', 'integer', 'exists:lead_activities,id'],
        ]);
        if (isset($data['lead_activity_id']) && ! $lead->activities()->whereKey($data['lead_activity_id'])->exists()) abort(422, 'The selected activity does not belong to this lead.');
        $file = $request->file('file');
        $filename = Str::uuid().'.'.($file->extension() ?: 'bin');
        $path = $file->storeAs('lead-attachments/'.$lead->id, $filename, 'private');
        $attachment = $lead->attachments()->create([
            'lead_activity_id' => $data['lead_activity_id'] ?? null, 'uploaded_by' => $request->user()->id, 'disk' => 'private',
            'path' => $path, 'original_name' => Str::limit($file->getClientOriginalName(), 255, ''),
            'mime_type' => (string) $file->getMimeType(), 'size' => $file->getSize(),
        ]);
        if (! $request->expectsJson()) {
            return back()->with('success', 'Attachment uploaded.');
        }
        return response()->json(['message' => 'Attachment uploaded.', 'attachment' => $attachment], 201);
    }

    public function download(Lead $lead, LeadAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->lead_id === $lead->id && Storage::disk($attachment->disk)->exists($attachment->path), 404);
        return Storage::disk($attachment->disk)->download($attachment->path, $attachment->original_name);
    }

    public function destroy(Request $request, Lead $lead, LeadAttachment $attachment): JsonResponse|RedirectResponse
    {
        abort_unless($attachment->lead_id === $lead->id, 404);
        Storage::disk($attachment->disk)->delete($attachment->path);
        $attachment->delete();
        if (! $request->expectsJson()) {
            return back()->with('success', 'Attachment removed.');
        }
        return response()->json(['message' => 'Attachment removed.']);
    }
}
