<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailTemplateRequest;
use App\Http\Requests\RenderEmailTemplateRequest;
use App\Models\EmailTemplate;
use App\Models\EmailTemplateSharedSection;
use App\Services\EmailTemplateContentService;
use App\Services\EmailTemplateRenderer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EmailTemplateController extends Controller
{
    public function create(): View
    {
        return view('admin.email-templates.form', [
            'emailTemplate' => new EmailTemplate,
            'categories' => EmailTemplate::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
            'placeholders' => $this->editablePlaceholders(),
        ]);
    }

    public function edit(EmailTemplate $emailTemplate): View
    {
        return view('admin.email-templates.form', [
            'emailTemplate' => $emailTemplate,
            'categories' => EmailTemplate::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
            'placeholders' => $this->editablePlaceholders(),
        ]);
    }

    public function manage(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', Rule::in(['0', '1'])],
            'currency_code' => ['nullable', 'string', 'max:10', Rule::exists('currencies', 'code')->where('is_active', true)],
            'billing_cycle_code' => ['nullable', 'string', 'max:50', Rule::exists('billing_cycles', 'code')->where('is_active', true)],
            'plan_group_id' => ['nullable', 'integer', Rule::exists('plan_groups', 'id')->where('is_active', true)],
            'selected_plan_id' => ['nullable', 'integer', Rule::exists('plans', 'id')->where('is_active', true)],
            'deleted' => ['nullable', Rule::in(['0', '1'])],
        ]);

        $templates = $this->applyListingFilters(
            EmailTemplate::query()
                ->when(($filters['deleted'] ?? '0') === '1', fn ($query) => $query->onlyTrashed()),
            $filters
        )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        $currencies = DB::table('currencies')
            ->where('is_active', 1)
            ->orderByDesc('is_default')
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'symbol', 'is_default']);
        $billingCycles = DB::table('billing_cycles')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('months')
            ->get(['id', 'code', 'name', 'months']);
        $planGroups = DB::table('plan_groups')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);
        $plans = DB::table('plans')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'plan_group_id', 'name']);

        return view('admin.email-templates.index', [
            'templates' => $templates,
            'categories' => EmailTemplate::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
            'currencies' => $currencies,
            'billingCycles' => $billingCycles,
            'planGroups' => $planGroups,
            'plans' => $plans,
            'contactFooter' => EmailTemplateSharedSection::query()
                ->where('placeholder_key', 'contact_footer')
                ->first() ?? new EmailTemplateSharedSection([
                    'name' => 'Contact & Support Footer',
                    'placeholder_key' => 'contact_footer',
                    'description' => 'Shared contact details used by email templates.',
                    'is_active' => true,
                ]),
            'selectedCurrency' => $filters['currency_code'] ?? optional($currencies->firstWhere('is_default', true))->code ?? optional($currencies->first())->code,
            'selectedBillingCycle' => $filters['billing_cycle_code'] ?? optional($billingCycles->firstWhere('code', 'monthly'))->code ?? optional($billingCycles->first())->code,
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $templates = $this->applyListingFilters(
            EmailTemplate::query()->with(['createdBy:id,name', 'updatedBy:id,name']),
            $filters
        )
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 25)
            ->withQueryString();

        return response()->json($templates);
    }

    /**
     * Apply filters shared by the admin page and JSON listing endpoint.
     *
     * @param  array<string, mixed>  $filters
     */
    private function applyListingFilters(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));
        $status = $filters['is_active'] ?? null;

        return $query
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $nested) use ($search) {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('body_html', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn (Builder $query) => $query->where('category', $category))
            ->when($status !== null && $status !== '', fn (Builder $query) => $query->where('is_active', $status));
    }

    public function show(EmailTemplate $emailTemplate): JsonResponse
    {
        return response()->json($emailTemplate->load(['createdBy:id,name', 'updatedBy:id,name']));
    }

    public function store(EmailTemplateRequest $request, EmailTemplateContentService $contentService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $template = DB::transaction(fn () => EmailTemplate::create([
            'name' => trim($validated['name']),
            'code' => $validated['code'] ?? $this->uniqueCode($validated['name']),
            'category' => trim($validated['category']),
            'description' => $validated['description'] ?? null,
            'subject' => $contentService->subject($validated['subject']),
            'body_html' => $contentService->sanitize($validated['body_html']),
            'is_active' => $validated['is_active'] ?? true,
            'sort_order' => $validated['sort_order'] ?? 0,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Email template created successfully.', 'template' => $template], 201);
        }

        return redirect()->route('admin.email-templates.index')->with('success', 'Email template created successfully.');
    }

    public function update(EmailTemplateRequest $request, EmailTemplate $emailTemplate, EmailTemplateContentService $contentService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        DB::transaction(fn () => $emailTemplate->update([
            'name' => trim($validated['name']),
            'code' => $validated['code'] ?? $emailTemplate->code,
            'category' => trim($validated['category']),
            'description' => $validated['description'] ?? null,
            'subject' => $contentService->subject($validated['subject']),
            'body_html' => $contentService->sanitize($validated['body_html']),
            'is_active' => $validated['is_active'] ?? $emailTemplate->is_active,
            'sort_order' => $validated['sort_order'] ?? $emailTemplate->sort_order,
            'updated_by' => $request->user()->id,
        ]));

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Email template updated successfully.', 'template' => $emailTemplate->fresh()]);
        }

        return redirect()->route('admin.email-templates.index')->with('success', 'Email template updated successfully.');
    }

    public function status(Request $request, EmailTemplate $emailTemplate): JsonResponse|RedirectResponse
    {
        $validated = $request->validate(['is_active' => ['required', 'boolean']]);
        $emailTemplate->update([
            'is_active' => $validated['is_active'],
            'updated_by' => $request->user()->id,
        ]);

        $message = $emailTemplate->is_active ? 'Email template activated.' : 'Email template deactivated.';

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'template' => $emailTemplate->fresh()])
            : back()->with('success', $message);
    }

    public function destroy(Request $request, EmailTemplate $emailTemplate): JsonResponse|RedirectResponse
    {
        $emailTemplate->updated_by = $request->user()->id;
        $emailTemplate->save();
        $emailTemplate->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Email template deleted successfully.'])
            : back()->with('success', 'Email template moved to Deleted Templates.');
    }

    public function restore(Request $request, int $emailTemplate): JsonResponse|RedirectResponse
    {
        $template = EmailTemplate::onlyTrashed()->findOrFail($emailTemplate);
        $template->restore();
        $template->update(['updated_by' => $request->user()->id]);

        return $request->expectsJson()
            ? response()->json(['message' => 'Email template restored successfully.', 'template' => $template->fresh()])
            : redirect()->route('admin.email-templates.index', ['deleted' => 1])->with('success', 'Email template restored successfully.');
    }

    public function render(RenderEmailTemplateRequest $request, EmailTemplate $emailTemplate, EmailTemplateRenderer $renderer): JsonResponse
    {
        return response()->json($renderer->render($emailTemplate, $request->validated()));
    }

    public function options(Request $request): JsonResponse
    {
        $request->validate([
            'group_id' => ['nullable', 'integer', Rule::exists('plan_groups', 'id')->where('is_active', true)],
        ]);

        return response()->json([
            'currencies' => DB::table('currencies')->where('is_active', 1)->orderByDesc('is_default')->orderBy('code')->get(['id', 'code', 'name', 'symbol', 'suffix', 'decimal_places', 'is_default']),
            'billing_cycles' => DB::table('billing_cycles')->where('is_active', 1)->orderBy('sort_order')->orderBy('months')->get(['id', 'code', 'name', 'months']),
            'plan_groups' => DB::table('plan_groups')->where('is_active', 1)->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'slug']),
            'plans' => DB::table('plans')->where('is_active', 1)
                ->when($request->integer('group_id'), fn ($query, int $groupId) => $query->where('plan_group_id', $groupId))
                ->orderBy('sort_order')->orderBy('name')->get(['id', 'plan_group_id', 'name', 'slug', 'product_url']),
            'template_categories' => EmailTemplate::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
            'supported_placeholders' => [
                'client_name', 'domain', 'ticket_number', 'amount', 'bandwidth',
                'client_area_link', 'control_panel', 'cpanel_panel', 'cpu', 'current_plan',
                'date', 'description', 'invoice_number', 'ip', 'issue', 'location',
                'new_plan', 'os', 'period', 'port_speed', 'ram', 'reason', 'server',
                'service', 'status', 'storage', 'what_was_done', 'selected_plan_name',
                'selected_plan_price', 'selected_plan_billing_total', 'selected_plan_pricing',
                'selected_plan_product_url', 'currency_code', 'contact_footer',
                'plan_price:{plan-slug}', 'plan_pricing_table:{group-slug}',
            ],
        ]);
    }

    private function uniqueCode(string $name): string
    {
        $base = Str::slug($name) ?: 'email-template';
        $code = $base;
        $suffix = 2;

        while (EmailTemplate::withTrashed()->where('code', $code)->exists()) {
            $code = $base.'-'.$suffix++;
        }

        return $code;
    }

    /** @return array<string, string> */
    private function editablePlaceholders(): array
    {
        return [
            'Client Name' => '{{client_name}}',
            'Domain' => '{{domain}}',
            'Ticket Number' => '{{ticket_number}}',
            'Amount' => '{{amount}}',
            'Invoice Number' => '{{invoice_number}}',
            'Date' => '{{date}}',
            'Period' => '{{period}}',
            'Issue' => '{{issue}}',
            'Status' => '{{status}}',
            'Reason' => '{{reason}}',
            'Description' => '{{description}}',
            'What Was Done' => '{{what_was_done}}',
            'Service' => '{{service}}',
            'Current Plan' => '{{current_plan}}',
            'New Plan' => '{{new_plan}}',
            'Selected Plan Name' => '{{selected_plan_name}}',
            'Selected Plan Monthly Price' => '{{selected_plan_price}}',
            'Selected Plan Billing Total' => '{{selected_plan_billing_total}}',
            'Selected Plan Pricing' => '{{selected_plan_pricing}}',
            'Selected Plan Product URL' => '{{selected_plan_product_url}}',
            'Server' => '{{server}}',
            'IP Address' => '{{ip}}',
            'CPU' => '{{cpu}}',
            'RAM' => '{{ram}}',
            'Storage' => '{{storage}}',
            'Bandwidth' => '{{bandwidth}}',
            'Operating System' => '{{os}}',
            'Location' => '{{location}}',
            'Port Speed' => '{{port_speed}}',
            'Control Panel' => '{{control_panel}}',
            'cPanel / Panel' => '{{cpanel_panel}}',
            'Client Area Link' => '{{client_area_link}}',
            'Shared Contact Footer' => '{{contact_footer}}',
        ];
    }
}
