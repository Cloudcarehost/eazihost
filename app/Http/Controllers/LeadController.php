<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadActivityRequest;
use App\Http\Requests\LeadFollowUpRequest;
use App\Http\Requests\LeadUpsertRequest;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\User;
use App\Services\LeadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadController extends Controller
{
    /** The JSON endpoint retained for integrations and future dynamic UI. */
    public function index(Request $request): JsonResponse
    {
        return response()->json($this->leadList($request));
    }

    public function manage(Request $request): View
    {
        return view('admin.leads.index', [
            'leads' => $this->leadList($request),
            'summary' => $this->dashboardPayload($request),
            'owners' => User::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $request->only(['search', 'status', 'priority', 'assigned_to', 'source', 'follow_up']),
        ]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        return response()->json($this->dashboardPayload($request));
    }

    public function create(): View
    {
        return view('admin.leads.form', $this->formData(new Lead));
    }

    public function edit(Lead $lead): View
    {
        return view('admin.leads.form', $this->formData($lead->load('interests')));
    }

    public function detail(Lead $lead): View
    {
        $lead->load([
            'owner:id,name,email', 'interests', 'activities.author:id,name', 'followUps.owner:id,name',
            'followUps.completedBy:id,name', 'messages.author:id,name', 'attachments.uploader:id,name',
            'statusHistories.author:id,name', 'quotations.items', 'quotations.events.author:id,name',
        ]);

        return view('admin.leads.show', [
            'lead' => $lead,
            'owners' => User::query()->orderBy('name')->get(['id', 'name']),
            'emailTemplates' => EmailTemplate::query()->active()->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'subject']),
            'plans' => DB::table('plans')->where('is_active', 1)->orderBy('name')->get(['id', 'name']),
            'timeline' => $this->timeline($lead),
        ]);
    }

    public function store(LeadUpsertRequest $request, LeadService $leads): JsonResponse|RedirectResponse
    {
        $lead = $leads->create($request->validated(), $request->user());
        if ($request->expectsJson()) return response()->json(['message' => 'Lead created.', 'lead' => $lead], 201);

        return redirect()->route('admin.leads.manage', $lead)->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead): JsonResponse
    {
        return response()->json($lead->load([
            'owner:id,name,email', 'interests', 'activities.author:id,name', 'followUps.owner:id,name',
            'followUps.completedBy:id,name', 'messages.author:id,name', 'attachments.uploader:id,name', 'statusHistories.author:id,name',
        ]));
    }

    public function update(LeadUpsertRequest $request, Lead $lead, LeadService $leads): JsonResponse|RedirectResponse
    {
        $lead = $leads->update($lead, $request->validated(), $request->user());
        if ($request->expectsJson()) return response()->json(['message' => 'Lead updated.', 'lead' => $lead]);

        return redirect()->route('admin.leads.manage', $lead)->with('success', 'Lead updated successfully.');
    }

    public function storeActivity(LeadActivityRequest $request, Lead $lead, LeadService $leads): JsonResponse|RedirectResponse
    {
        $activity = $leads->activity($lead, $request->user(), $request->validated());
        if ($request->expectsJson()) return response()->json(['message' => 'Activity recorded.', 'activity' => $activity], 201);

        return back()->with('success', 'Activity recorded.');
    }

    public function storeFollowUp(LeadFollowUpRequest $request, Lead $lead, LeadService $leads): JsonResponse|RedirectResponse
    {
        $followUp = $leads->scheduleFollowUp($lead, $request->user(), $request->validated());
        if ($request->expectsJson()) return response()->json(['message' => 'Follow-up scheduled.', 'follow_up' => $followUp], 201);

        return back()->with('success', 'Follow-up scheduled.');
    }

    public function completeFollowUp(Request $request, LeadFollowUp $followUp, LeadService $leads): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['outcome' => ['nullable', 'string', 'max:100'], 'note' => ['nullable', 'string', 'max:10000']]);
        $followUp = $leads->completeFollowUp($followUp, $request->user(), $data['outcome'] ?? null, $data['note'] ?? null);
        if ($request->expectsJson()) return response()->json(['message' => 'Follow-up completed.', 'follow_up' => $followUp]);

        return back()->with('success', 'Follow-up completed.');
    }

    public function cancelFollowUp(Request $request, LeadFollowUp $followUp, LeadService $leads): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['note' => ['nullable', 'string', 'max:10000']]);
        $followUp = $leads->cancelFollowUp($followUp, $request->user(), $data['note'] ?? null);
        if ($request->expectsJson()) return response()->json(['message' => 'Follow-up cancelled.', 'follow_up' => $followUp]);

        return back()->with('success', 'Follow-up cancelled.');
    }

    public function duplicates(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['nullable', 'email'], 'phone' => ['nullable', 'string', 'max:50']]);
        $email = Lead::normalizeEmail($data['email'] ?? null); $phone = Lead::normalizePhone($data['phone'] ?? null);
        $matches = Lead::query()->when($email || $phone, fn ($q) => $q->where(fn ($inner) => $inner->when($email, fn ($x) => $x->where('email_normalized', $email))->when($phone, fn ($x) => $x->orWhere('phone_normalized', $phone))))
            ->with('owner:id,name')->latest()->limit(10)->get(['id', 'lead_code', 'name', 'email', 'phone', 'status', 'assigned_to', 'created_at']);
        return response()->json(['duplicates' => $matches]);
    }

    private function leadList(Request $request): LengthAwarePaginator
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:200'], 'status' => ['nullable', Rule::in(Lead::STATUSES)],
            'priority' => ['nullable', Rule::in(Lead::PRIORITIES)], 'assigned_to' => ['nullable', 'integer'],
            'source' => ['nullable', 'string', 'max:50'], 'follow_up' => ['nullable', Rule::in(['today', 'overdue', 'upcoming', 'none'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        return Lead::query()->with(['owner:id,name,email', 'interests'])
            ->withCount(['activities', 'followUps'])
            ->search($filters['search'] ?? null)
            ->when($filters['status'] ?? null, fn ($q, $value) => $q->where('status', $value))
            ->when($filters['priority'] ?? null, fn ($q, $value) => $q->where('priority', $value))
            ->when($filters['assigned_to'] ?? null, fn ($q, $value) => $q->where('assigned_to', $value))
            ->when($filters['source'] ?? null, fn ($q, $value) => $q->where('source', $value))
            ->when(($filters['follow_up'] ?? null) === 'today', fn ($q) => $q->whereBetween('next_follow_up_at', [now()->startOfDay(), now()->endOfDay()]))
            ->when(($filters['follow_up'] ?? null) === 'overdue', fn ($q) => $q->where('next_follow_up_at', '<', now()))
            ->when(($filters['follow_up'] ?? null) === 'upcoming', fn ($q) => $q->where('next_follow_up_at', '>', now()))
            ->when(($filters['follow_up'] ?? null) === 'none', fn ($q) => $q->whereNull('next_follow_up_at'))
            ->orderByRaw('next_follow_up_at IS NULL, next_follow_up_at')->latest()->paginate($filters['per_page'] ?? 25)->withQueryString();
    }

    /** @return array<string, mixed> */
    private function dashboardPayload(Request $request): array
    {
        $range = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $base = Lead::query()->when($range['from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($range['to'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
        $total = (clone $base)->count(); $won = (clone $base)->where('status', 'won')->count();
        return [
            'total_leads' => $total, 'won_leads' => $won, 'lost_leads' => (clone $base)->where('status', 'lost')->count(),
            'active_leads' => (clone $base)->whereNotIn('status', ['won', 'lost', 'spam'])->count(),
            'conversion_rate' => $total ? round($won / $total * 100, 2) : 0,
            'new_today' => Lead::query()->whereDate('created_at', today())->count(),
            'follow_ups_today' => LeadFollowUp::query()->where('status', 'pending')->whereBetween('due_at', [now()->startOfDay(), now()->endOfDay()])->count(),
            'overdue_follow_ups' => LeadFollowUp::query()->where('status', 'pending')->where('due_at', '<', now())->count(),
            'by_status' => (clone $base)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'by_source' => (clone $base)->selectRaw('source, COUNT(*) as total')->groupBy('source')->orderByDesc('total')->limit(10)->pluck('total', 'source'),
        ];
    }

    /** @return array<string, mixed> */
    private function formData(Lead $lead): array
    {
        return [
            'lead' => $lead,
            'owners' => User::query()->orderBy('name')->get(['id', 'name']),
            'plans' => DB::table('plans')->where('is_active', 1)->orderBy('name')->get(['id', 'name']),
            'statuses' => Lead::STATUSES,
            'priorities' => Lead::PRIORITIES,
        ];
    }

    private function timeline(Lead $lead): Collection
    {
        return collect()
            ->merge($lead->activities->map(fn ($item) => ['type' => $item->activity_type, 'title' => $item->subject ?: ucfirst($item->activity_type), 'body' => $item->body, 'outcome' => $item->outcome, 'author' => $item->author?->name, 'at' => $item->occurred_at]))
            ->merge($lead->messages->map(fn ($item) => ['type' => $item->channel, 'title' => ucfirst($item->channel).' '.$item->status, 'body' => $item->subject ?: $item->body, 'outcome' => $item->recipient, 'author' => $item->author?->name, 'at' => $item->sent_at ?: $item->scheduled_at ?: $item->created_at]))
            ->merge($lead->statusHistories->map(fn ($item) => ['type' => 'status_change', 'title' => 'Status changed to '.str_replace('_', ' ', $item->to_status), 'body' => $item->note, 'outcome' => $item->reason, 'author' => $item->author?->name, 'at' => $item->changed_at]))
            ->sortByDesc('at')->values();
    }
}
