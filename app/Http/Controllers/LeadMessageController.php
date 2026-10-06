<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadMessageRequest;
use App\Http\Requests\LeadMessageUpdateRequest;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Models\LeadMessage;
use App\Services\LeadEmailTemplateService;
use App\Services\LeadMessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadMessageController extends Controller
{
    public function preview(Request $request, Lead $lead, LeadEmailTemplateService $templates): JsonResponse
    {
        $data = $request->validate([
            'email_template_id' => ['required', 'integer', Rule::exists('email_templates', 'id')->where('is_active', true)],
            'variables' => ['nullable', 'array'], 'variables.*' => ['nullable', 'string', 'max:1000'],
        ]);
        return response()->json($templates->render(EmailTemplate::query()->active()->findOrFail($data['email_template_id']), $lead->loadMissing('interests'), $request->user(), $data['variables'] ?? []));
    }

    public function store(LeadMessageRequest $request, Lead $lead, LeadMessageService $messages): JsonResponse|RedirectResponse
    {
        $message = $messages->queue($lead, $request->user(), $request->validated());
        if (! $request->expectsJson()) {
            return back()->with('success', $message->status === 'scheduled' ? 'Email scheduled.' : 'Email queued for delivery.');
        }
        return response()->json(['message' => $message->status === 'scheduled' ? 'Email scheduled.' : 'Email queued for delivery.', 'lead_message' => $message], 201);
    }

    public function update(LeadMessageUpdateRequest $request, Lead $lead, LeadMessage $message, LeadMessageService $messages): JsonResponse|RedirectResponse
    {
        abort_unless($message->lead_id === $lead->id, 404);
        $message = $messages->updateQueued($message, $request->user(), $request->validated());
        if (! $request->expectsJson()) return back()->with('success', 'Queued email updated.');

        return response()->json(['message' => 'Queued email updated.', 'lead_message' => $message]);
    }

    public function destroy(Request $request, Lead $lead, LeadMessage $message, LeadMessageService $messages): JsonResponse|RedirectResponse
    {
        abort_unless($message->lead_id === $lead->id, 404);
        $message = $messages->cancelQueued($message, $request->user());
        if (! $request->expectsJson()) return back()->with('success', 'Queued email cancelled.');

        return response()->json(['message' => 'Queued email cancelled.', 'lead_message' => $message]);
    }
}
