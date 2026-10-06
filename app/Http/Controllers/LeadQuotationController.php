<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadQuotationRequest;
use App\Models\Lead;
use App\Models\LeadQuotation;
use App\Services\LeadQuotationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadQuotationController extends Controller
{
    public function index(Lead $lead): JsonResponse { return response()->json($lead->quotations()->with(['items', 'events.author:id,name'])->latest()->get()); }
    public function store(LeadQuotationRequest $request, Lead $lead, LeadQuotationService $quotes): JsonResponse|RedirectResponse
    {
        $quotation = $quotes->create($lead, $request->validated(), $request->user());
        if (! $request->expectsJson()) return back()->with('success', "Quotation {$quotation->quote_number} created.");
        return response()->json(['message' => 'Quotation created.', 'quotation' => $quotation], 201);
    }
    public function show(LeadQuotation $quotation): JsonResponse { return response()->json($quotation->load(['lead:id,name,email,company_name', 'items', 'events.author:id,name'])); }
    public function update(LeadQuotationRequest $request, LeadQuotation $quotation, LeadQuotationService $quotes): JsonResponse|RedirectResponse
    {
        $quotation = $quotes->update($quotation, $request->validated(), $request->user());
        if (! $request->expectsJson()) return back()->with('success', 'Quotation updated.');
        return response()->json(['message' => 'Quotation updated.', 'quotation' => $quotation]);
    }

    public function send(LeadQuotation $quotation, LeadQuotationService $quotes, Request $request): JsonResponse|RedirectResponse
    {
        $quotation = $quotes->send($quotation->load('lead'), $request->user());
        if (! $request->expectsJson()) return back()->with('success', 'Quotation email queued.');
        return response()->json(['message' => 'Quotation email queued.', 'quotation' => $quotation]);
    }

    public function status(Request $request, LeadQuotation $quotation): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(LeadQuotation::STATUSES)], 'note' => ['nullable', 'string', 'max:10000']]);
        $field = match ($data['status']) { 'accepted' => 'accepted_at', 'rejected' => 'rejected_at', 'expired' => 'expired_at', default => null };
        $updates = ['status' => $data['status']];
        if ($field) $updates[$field] = now();
        $quotation->update($updates);
        $quotation->events()->create(['created_by' => $request->user()->id, 'event_type' => $data['status'], 'note' => $data['note'] ?? null, 'occurred_at' => now()]);
        if (! $request->expectsJson()) return back()->with('success', 'Quotation status updated.');
        return response()->json(['message' => 'Quotation status updated.', 'quotation' => $quotation->fresh()]);
    }

    public function publicShow(string $token, LeadQuotationService $quotes): JsonResponse
    {
        $quote = LeadQuotation::query()->where('public_token', $token)->with('items')->firstOrFail();
        $quotes->markViewed($quote);
        return response()->json($quote->only(['quote_number', 'status', 'currency_code', 'subtotal', 'discount_amount', 'tax_amount', 'total', 'valid_until', 'terms', 'notes', 'items']));
    }
}
