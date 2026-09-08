<?php

namespace App\Services;

use App\Models\EmailTemplate;
use App\Models\EmailTemplateSharedSection;
use App\Models\Lead;
use App\Models\User;

class LeadEmailTemplateService
{
    public function __construct(private readonly EmailTemplateContentService $content) {}

    /** @param array<string, mixed> $overrides */
    public function render(EmailTemplate $template, Lead $lead, ?User $sender = null, array $overrides = []): array
    {
        $variables = array_merge($this->variables($lead, $sender), collect($overrides)
            ->filter(fn ($value, $key) => is_string($key) && (is_string($value) || is_numeric($value)))
            ->mapWithKeys(fn ($value, $key) => [strtolower(trim($key)) => trim((string) $value)])->all());
        $body = $this->replaceSharedSections($template->body_html);
        $subject = $this->replace($template->subject, $variables, false);
        $body = $this->replace($body, $variables, true);
        $unresolved = array_values(array_unique(array_merge($this->unresolved($subject), $this->unresolved($body))));

        return ['template_id' => $template->id, 'subject' => $subject, 'body_html' => $body,
            'body_text' => $this->content->toPlainText($body), 'unresolved_placeholders' => $unresolved,
            'can_send' => $unresolved === []];
    }

    /** @return array<string, string> */
    private function variables(Lead $lead, ?User $sender): array
    {
        $services = $lead->interests->pluck('service_name')->filter()->join(', ');
        return [
            'lead_name' => $lead->name, 'client_name' => $lead->name, 'company_name' => (string) $lead->company_name,
            'email' => (string) $lead->email, 'phone' => (string) $lead->phone, 'whatsapp_number' => (string) $lead->whatsapp_number,
            'service' => $services, 'development_requirements' => (string) $lead->development_requirements,
            'follow_up_date' => $lead->next_follow_up_at?->format('d M Y, h:i A') ?? '',
            'salesperson_name' => (string) ($sender?->name ?? ''), 'date' => now()->format('d M Y'),
        ];
    }

    private function replaceSharedSections(string $body): string
    {
        foreach (EmailTemplateSharedSection::query()->where('is_active', true)->get(['placeholder_key', 'content_html']) as $section) {
            $body = preg_replace('/{{\s*'.preg_quote($section->placeholder_key, '/').'\s*}}/i', $section->content_html, $body) ?? $body;
        }
        return $body;
    }

    /** @param array<string, string> $variables */
    private function replace(string $value, array $variables, bool $escape): string
    {
        return preg_replace_callback('/{{\s*([a-z][a-z0-9_]*)\s*}}/i', function (array $match) use ($variables, $escape): string {
            $key = strtolower($match[1]);
            if (! isset($variables[$key]) || $variables[$key] === '') return $match[0];
            return $escape ? e($variables[$key]) : $variables[$key];
        }, $value) ?? $value;
    }

    /** @return array<int, string> */
    private function unresolved(string $value): array
    {
        preg_match_all('/{{\s*([^{}]+?)\s*}}/u', $value, $matches);
        return array_map('trim', $matches[1] ?? []);
    }
}
