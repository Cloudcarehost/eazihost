<?php

namespace App\Http\Controllers;

use App\Models\LeadWorkflowRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadWorkflowController extends Controller
{
    public function index(): View
    {
        return view('admin.leads.workflows', [
            'rules' => LeadWorkflowRule::query()->withCount('runs')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $baseCode = Str::slug($data['name']);
        $code = $baseCode;
        $suffix = 2;
        while (LeadWorkflowRule::query()->where('code', $code)->exists()) $code = $baseCode.'-'.$suffix++;
        LeadWorkflowRule::create($this->attributes($data) + ['code' => $code]);
        return back()->with('success', 'Automation rule created.');
    }

    public function update(Request $request, LeadWorkflowRule $workflow): RedirectResponse
    {
        $workflow->update($this->attributes($this->validated($request)));
        return back()->with('success', 'Automation rule updated.');
    }

    public function toggle(LeadWorkflowRule $workflow): RedirectResponse
    {
        $workflow->update(['is_active' => ! $workflow->is_active]);
        return back()->with('success', $workflow->is_active ? 'Automation enabled.' : 'Automation paused.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'trigger_type' => ['required', Rule::in(['new_lead_uncontacted', 'inactive_lead'])],
            'threshold' => ['required', 'integer', 'min:1', 'max:3650'],
            'channel' => ['required', Rule::in(['phone', 'whatsapp', 'email', 'meeting', 'linkedin'])],
            'note' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function attributes(array $data): array
    {
        $ageKey = $data['trigger_type'] === 'new_lead_uncontacted' ? 'age_minutes' : 'inactive_days';
        return [
            'name' => $data['name'], 'trigger_type' => $data['trigger_type'],
            'conditions' => [$ageKey => (int) $data['threshold']],
            'actions' => ['create_follow_up' => ['channel' => $data['channel'], 'note' => $data['note'] ?? null]],
            'sort_order' => (int) ($data['sort_order'] ?? 0), 'is_active' => (bool) ($data['is_active'] ?? false),
        ];
    }
}
