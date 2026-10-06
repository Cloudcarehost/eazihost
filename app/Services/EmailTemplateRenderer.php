<?php

namespace App\Services;

use App\Models\EmailTemplate;
use App\Models\EmailTemplateSharedSection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmailTemplateRenderer
{
    /** @var array<int, string> */
    private array $warnings = [];

    public function __construct(
        private readonly EmailTemplateContentService $contentService
    ) {
    }

    /**
     * Render a saved template using current local catalogue pricing.
     *
     * @param  array<string, mixed>  $context
     * @return array<string, mixed>
     */
    public function render(EmailTemplate $template, array $context): array
    {
        $this->warnings = [];
        $currency = $this->currency((string) ($context['currency_code'] ?? ''));
        $billingCycle = $this->billingCycle((string) ($context['billing_cycle_code'] ?? 'monthly'));
        $selectedPlan = $this->selectedPlan($context['selected_plan_id'] ?? null);
        $variables = $this->variables($context['variables'] ?? []);

        $subject = $template->subject;
        $body = $this->replaceSharedSections($template->body_html);
        $body = $this->replacePricingTables($body, $currency, $billingCycle);
        $body = $this->replacePlanPrices($body, $currency, $billingCycle);

        $builtIns = $this->selectedPlanVariables($selectedPlan, $currency, $billingCycle);
        $allVariables = array_merge($builtIns, $variables);

        $subject = $this->replaceVariables($subject, $allVariables, false);
        $body = $this->replaceVariables($body, $allVariables, true);

        $unresolved = array_values(array_unique(array_merge(
            $this->unresolved($subject),
            $this->unresolved($body)
        )));

        if ($unresolved !== []) {
            $this->warnings[] = 'Some required template fields have not been filled in.';
        }

        return [
            'template_id' => $template->id,
            'template_code' => $template->code,
            'currency' => [
                'id' => $currency->id,
                'code' => $currency->code,
                'name' => $currency->name,
                'symbol' => $currency->symbol,
            ],
            'billing_cycle' => [
                'id' => $billingCycle->id,
                'code' => $billingCycle->code,
                'name' => $billingCycle->name,
                'months' => (int) $billingCycle->months,
            ],
            'subject' => $subject,
            'body_html' => $body,
            'body_text' => $this->contentService->toPlainText($body),
            'unresolved_placeholders' => $unresolved,
            'warnings' => array_values(array_unique($this->warnings)),
            'can_copy' => $unresolved === [] && $this->warnings === [],
        ];
    }

    private function currency(string $code): object
    {
        return DB::table('currencies')
            ->where('code', strtoupper(trim($code)))
            ->where('is_active', 1)
            ->firstOrFail();
    }

    private function billingCycle(string $code): object
    {
        return DB::table('billing_cycles')
            ->where('code', strtolower(trim($code)))
            ->where('is_active', 1)
            ->firstOrFail();
    }

    private function selectedPlan(mixed $planId): ?object
    {
        if ($planId === null || $planId === '') {
            return null;
        }

        return DB::table('plans')
            ->where('id', (int) $planId)
            ->where('is_active', 1)
            ->first(['id', 'name', 'slug', 'product_url']);
    }

    /** @return array<string, string> */
    private function variables(mixed $variables): array
    {
        if (! is_array($variables)) {
            return [];
        }

        return collect($variables)
            ->filter(fn ($value, $key) => is_string($key) && (is_string($value) || is_numeric($value)))
            ->mapWithKeys(fn ($value, $key) => [strtolower(trim($key)) => trim((string) $value)])
            ->all();
    }

    private function replaceSharedSections(string $body): string
    {
        $sections = EmailTemplateSharedSection::query()
            ->active()
            ->get(['placeholder_key', 'content_html']);

        foreach ($sections as $section) {
            $pattern = '/{{\s*'.preg_quote($section->placeholder_key, '/').'\s*}}/i';
            $body = preg_replace_callback($pattern, fn () => $section->content_html, $body) ?? $body;
        }

        return $body;
    }

    private function replacePricingTables(string $body, object $currency, object $billingCycle): string
    {
        return preg_replace_callback(
            '/{{\s*plan_pricing_table\s*:\s*([a-z0-9-]+)\s*}}/i',
            fn (array $matches) => $this->pricingTable($matches[1], $currency, $billingCycle),
            $body
        ) ?? $body;
    }

    private function pricingTable(string $groupSlug, object $currency, object $billingCycle): string
    {
        $plans = DB::table('plans as plans')
            ->join('plan_groups as groups', 'groups.id', '=', 'plans.plan_group_id')
            ->where('groups.slug', $groupSlug)
            ->where('groups.is_active', 1)
            ->where('plans.is_active', 1)
            ->orderBy('plans.sort_order')
            ->orderBy('plans.whmcs_pid')
            ->get(['plans.id', 'plans.name']);

        if ($plans->isEmpty()) {
            $this->warnings[] = "No active plans were found for {$groupSlug}.";

            return '<p><strong>Pricing is currently unavailable.</strong></p>';
        }

        $items = $plans->map(function ($plan) use ($currency, $billingCycle) {
            $pricing = $this->price($plan->id, $currency->id, $billingCycle);
            if ($pricing === null) {
                $this->warnings[] = "Pricing is unavailable for {$plan->name} in {$currency->code}.";

                return '<li><strong>'.e($plan->name).'</strong> '."\u{2014}".' Pricing unavailable</li>';
            }

            return '<li><strong>'.e($plan->name).'</strong> '."\u{2014}".' '
                .e($this->combinedPrice($pricing, $currency, $billingCycle)).'</li>';
        })->implode('');

        return '<ul data-email-plan-pricing="'.e($groupSlug).'">'.$items.'</ul>';
    }

    private function replacePlanPrices(string $body, object $currency, object $billingCycle): string
    {
        return preg_replace_callback(
            '/{{\s*plan_price\s*:\s*([a-z0-9-]+)\s*}}/i',
            function (array $matches) use ($currency, $billingCycle) {
                $planKey = strtolower($matches[1]);
                $plan = DB::table('plans')
                    ->where('is_active', 1)
                    ->get(['id', 'name', 'slug'])
                    ->first(fn ($candidate) => strtolower((string) $candidate->slug) === $planKey
                        || Str::slug((string) $candidate->name) === $planKey);

                if ($plan === null) {
                    $this->warnings[] = "No active plan was found for {$planKey}.";

                    return 'Pricing unavailable';
                }

                $pricing = $this->price($plan->id, $currency->id, $billingCycle);
                if ($pricing === null) {
                    $this->warnings[] = "Pricing is unavailable for {$plan->name} in {$currency->code}.";

                    return 'Pricing unavailable';
                }

                return e($this->combinedPrice($pricing, $currency, $billingCycle));
            },
            $body
        ) ?? $body;
    }

    /** @return array<string, string> */
    private function selectedPlanVariables(?object $plan, object $currency, object $billingCycle): array
    {
        if ($plan === null) {
            return [];
        }

        $pricing = $this->price($plan->id, $currency->id, $billingCycle);
        if ($pricing === null) {
            $this->warnings[] = "Pricing is unavailable for {$plan->name} in {$currency->code}.";
        }

        return [
            'selected_plan_name' => $plan->name,
            'selected_plan_product_url' => (string) $plan->product_url,
            'selected_plan_price' => $pricing
                ? $this->monthlyPrice($pricing, $currency, $billingCycle)
                : 'Pricing unavailable',
            'selected_plan_billing_total' => $pricing
                ? $this->billingTotal($pricing, $currency, $billingCycle)
                : 'Pricing unavailable',
            'selected_plan_pricing' => $pricing
                ? $this->combinedPrice($pricing, $currency, $billingCycle)
                : 'Pricing unavailable',
            'currency_code' => $currency->code,
        ];
    }

    private function price(int $planId, int $currencyId, object $billingCycle): ?object
    {
        $price = DB::table('plan_prices')
            ->where('plan_id', $planId)
            ->where('currency_id', $currencyId)
            ->where('billing_cycle_id', $billingCycle->id)
            ->where('is_available', 1)
            ->first(['price', 'monthly_equivalent', 'updated_at']);

        return $price && $price->price !== null ? $price : null;
    }

    private function combinedPrice(object $price, object $currency, object $billingCycle): string
    {
        $monthly = $this->monthlyPrice($price, $currency, $billingCycle);

        if ((int) $billingCycle->months <= 1) {
            return $monthly;
        }

        return $monthly.' '."\u{2014}".' '.$this->billingTotal($price, $currency, $billingCycle);
    }

    private function monthlyPrice(object $price, object $currency, object $billingCycle): string
    {
        $months = max(1, (int) $billingCycle->months);
        $monthlyEquivalent = $price->monthly_equivalent !== null
            ? (float) $price->monthly_equivalent
            : (float) $price->price / $months;

        return $this->money($monthlyEquivalent, $currency).'/month';
    }

    private function billingTotal(object $price, object $currency, object $billingCycle): string
    {
        return $this->money((float) $price->price, $currency).' '.$this->billingPhrase($billingCycle);
    }

    private function money(float $amount, object $currency): string
    {
        $prefix = (string) $currency->symbol;
        $suffix = (string) $currency->suffix;
        $decimals = max(0, min(4, (int) $currency->decimal_places));
        $formatted = number_format($amount, $decimals, '.', ',');

        return $prefix.$formatted.$suffix;
    }

    private function billingPhrase(object $billingCycle): string
    {
        return match ((int) $billingCycle->months) {
            1 => 'billed monthly',
            3 => 'billed quarterly',
            6 => 'billed semiannually',
            12 => 'billed annually',
            24 => 'billed every 2 years',
            36 => 'billed every 3 years',
            default => 'billed every '.(int) $billingCycle->months.' months',
        };
    }

    /**
     * @param  array<string, string>  $variables
     */
    private function replaceVariables(string $content, array $variables, bool $escapeHtml): string
    {
        return preg_replace_callback('/{{\s*([a-z][a-z0-9_]*)\s*}}/i', function (array $matches) use ($variables, $escapeHtml) {
            $key = strtolower($matches[1]);
            if (! array_key_exists($key, $variables) || $variables[$key] === '') {
                return $matches[0];
            }

            $value = preg_replace('/[\r\n]+/u', ' ', $variables[$key]) ?? $variables[$key];

            return $escapeHtml ? e($value) : $value;
        }, $content) ?? $content;
    }

    /** @return array<int, string> */
    private function unresolved(string $content): array
    {
        preg_match_all('/{{\s*([^{}]+?)\s*}}/u', $content, $matches);

        return array_values(array_unique(array_map('trim', $matches[1] ?? [])));
    }
}
