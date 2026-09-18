<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadQuotation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($this->report($request));
    }

    public function manage(Request $request): View
    {
        return view('admin.leads.reports', [
            'report' => $this->report($request),
            'filters' => $request->only(['from', 'to']),
        ]);
    }

    /** @return array<string, mixed> */
    private function report(Request $request): array
    {
        $range = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $base = Lead::query()->when($range['from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($range['to'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
        $total = (clone $base)->count();
        $won = (clone $base)->where('status', 'won')->count();
        $quoteBase = LeadQuotation::query()->when($range['from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($range['to'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));

        return [
            'summary' => [
                'leads' => $total, 'won' => $won, 'lost' => (clone $base)->where('status', 'lost')->count(),
                'conversion_rate' => $total ? round(100 * $won / $total, 2) : 0,
                'estimated_pipeline_value' => (float) ((clone $base)->whereNotIn('status', ['won', 'lost', 'spam'])->sum('estimated_value')),
            ],
            'sources' => (clone $base)->selectRaw('source, COUNT(*) total, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) won', ['won'])->groupBy('source')->orderByDesc('total')->get(),
            'services' => Lead::query()->join('lead_interests', 'leads.id', '=', 'lead_interests.lead_id')->when($range['from'] ?? null, fn ($q, $date) => $q->whereDate('leads.created_at', '>=', $date))->when($range['to'] ?? null, fn ($q, $date) => $q->whereDate('leads.created_at', '<=', $date))->selectRaw('lead_interests.service_type, COUNT(*) total')->groupBy('lead_interests.service_type')->orderByDesc('total')->get(),
            'owners' => (clone $base)->leftJoin('users', 'users.id', '=', 'leads.assigned_to')->selectRaw("COALESCE(users.name, 'Unassigned') owner, COUNT(*) total, SUM(CASE WHEN leads.status = ? THEN 1 ELSE 0 END) won", ['won'])->groupBy('users.id', 'users.name')->orderByDesc('total')->get(),
            'lost_reasons' => (clone $base)->where('status', 'lost')->whereNotNull('lost_reason')->selectRaw('lost_reason, COUNT(*) total')->groupBy('lost_reason')->orderByDesc('total')->get(),
            'quotations' => [
                'total' => (clone $quoteBase)->count(), 'sent' => (clone $quoteBase)->whereIn('status', ['sent', 'viewed', 'accepted'])->count(),
                'accepted' => (clone $quoteBase)->where('status', 'accepted')->count(),
                'value' => (float) ((clone $quoteBase)->whereIn('status', ['sent', 'viewed', 'accepted'])->sum('total')),
            ],
        ];
    }
}
