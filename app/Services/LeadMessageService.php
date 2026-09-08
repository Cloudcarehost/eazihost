<?php

namespace App\Services;

use App\Jobs\SendLeadMessage;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Models\LeadMessage;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LeadMessageService
{
    public function __construct(private readonly EmailTemplateContentService $content, private readonly LeadEmailTemplateService $templates) {}

    /** @param array<string, mixed> $attributes */
    public function queue(Lead $lead, User $user, array $attributes): LeadMessage
    {
        if ($lead->do_not_contact) throw ValidationException::withMessages(['recipient' => 'This lead is marked Do Not Contact.']);
        if (($attributes['is_marketing'] ?? false) && ! $lead->marketing_consent) throw ValidationException::withMessages(['is_marketing' => 'Marketing consent is required for promotional email.']);
        $channel = $attributes['channel'];
        $recipient = $this->recipient($lead, $channel, $attributes['recipient'] ?? null);
        if (! $recipient) throw ValidationException::withMessages(['recipient' => "This lead does not have a {$channel} recipient."]);

        [$subject, $body, $templateId] = $this->content($lead, $user, $attributes);
        if ($channel !== 'email') $body = $this->content->toPlainText($body);
        $scheduledAt = isset($attributes['scheduled_at']) ? Carbon::parse($attributes['scheduled_at']) : null;
        $message = DB::transaction(function () use ($lead, $user, $attributes, $channel, $recipient, $subject, $body, $templateId, $scheduledAt): LeadMessage {
            $message = $lead->messages()->create([
                'created_by' => $user->id, 'channel' => $channel, 'provider' => $channel === 'email' ? config('mail.default') : null, 'direction' => 'outbound', 'recipient' => $recipient,
                'subject' => $subject, 'body' => $body, 'status' => $scheduledAt ? 'scheduled' : 'queued', 'scheduled_at' => $scheduledAt,
                'metadata' => ['email_template_id' => $templateId, 'is_marketing' => (bool) ($attributes['is_marketing'] ?? false), 'whatsapp_template' => $attributes['whatsapp_template'] ?? null, 'whatsapp_language' => $attributes['whatsapp_language'] ?? null],
            ]);
            if (! $scheduledAt) SendLeadMessage::dispatch($message->id)->afterCommit();
            return $message;
        });
        return $message;
    }

    /** @param array<string, mixed> $attributes */
    public function updateQueued(LeadMessage $message, User $user, array $attributes): LeadMessage
    {
        return DB::transaction(function () use ($message, $user, $attributes): LeadMessage {
            $editable = LeadMessage::query()->whereKey($message->id)->lockForUpdate()->firstOrFail();
            if (! in_array($editable->status, ['queued', 'scheduled'], true)) {
                throw ValidationException::withMessages(['message' => 'This email has already started sending and can no longer be edited.']);
            }

            $subject = $this->content->subject((string) $attributes['subject']);
            $body = $this->editableBody((string) $attributes['body']);
            $this->assertNoUnresolvedPlaceholders($subject, $body);
            $scheduledAt = Carbon::parse($attributes['scheduled_at']);

            $editable->update([
                'recipient' => $attributes['recipient'],
                'subject' => $subject,
                'body' => $body,
                'scheduled_at' => $scheduledAt,
                'status' => 'scheduled',
                'metadata' => array_merge($editable->metadata ?? [], ['updated_by' => $user->id, 'updated_at' => now()->toIso8601String()]),
            ]);

            return $editable->fresh();
        });
    }

    public function cancelQueued(LeadMessage $message, User $user): LeadMessage
    {
        return DB::transaction(function () use ($message, $user): LeadMessage {
            $editable = LeadMessage::query()->whereKey($message->id)->lockForUpdate()->firstOrFail();
            if (! in_array($editable->status, ['queued', 'scheduled'], true)) {
                throw ValidationException::withMessages(['message' => 'This email has already started sending and can no longer be cancelled.']);
            }
            $editable->update([
                'status' => 'cancelled',
                'metadata' => array_merge($editable->metadata ?? [], ['cancelled_by' => $user->id, 'cancelled_at' => now()->toIso8601String()]),
            ]);

            return $editable->fresh();
        });
    }

    /** @param array<string, mixed> $attributes @return array{0:string,1:string,2:?int} */
    private function content(Lead $lead, User $user, array $attributes): array
    {
        if (! empty($attributes['email_template_id'])) {
            if ($attributes['channel'] !== 'email') throw ValidationException::withMessages(['email_template_id' => 'Email templates can only be sent through the email channel.']);
            $template = EmailTemplate::query()->active()->findOrFail($attributes['email_template_id']);
            $rendered = $this->templates->render($template, $lead->loadMissing('interests'), $user, $attributes['variables'] ?? []);
            $subject = trim((string) ($attributes['subject'] ?? '')) !== '' ? $this->content->subject((string) $attributes['subject']) : $rendered['subject'];
            $submittedBody = trim((string) ($attributes['body'] ?? ''));
            $body = $submittedBody === '' || $this->sameReviewedText($submittedBody, $rendered['body_text'])
                ? $rendered['body_html']
                : $this->editableBody($submittedBody);
            $this->assertNoUnresolvedPlaceholders($subject, $body);
            return [$subject, $body, $template->id];
        }
        $subject = $this->content->subject((string) $attributes['subject']);
        $body = $this->editableBody((string) $attributes['body']);
        $this->assertNoUnresolvedPlaceholders($subject, $body);
        return [$subject, $body, null];
    }

    private function editableBody(string $body): string
    {
        if ($body === strip_tags($body)) {
            $body = nl2br(e($body));
        }

        return $this->content->sanitize($body, 'body');
    }

    private function sameReviewedText(string $submitted, string $rendered): bool
    {
        $normalize = fn (string $value): string => trim(preg_replace('/\r\n?|\n/u', "\n", $value) ?? $value);
        return $normalize($submitted) === $normalize($rendered);
    }

    private function assertNoUnresolvedPlaceholders(string $subject, string $body): void
    {
        preg_match_all('/{{\s*([^{}]+?)\s*}}/u', $subject.' '.$body, $matches);
        $placeholders = array_values(array_unique(array_map('trim', $matches[1] ?? [])));
        if ($placeholders !== []) {
            throw ValidationException::withMessages([
                'body' => 'Review and replace these unmapped template fields before queueing: '.implode(', ', $placeholders),
            ]);
        }
    }

    private function recipient(Lead $lead, string $channel, ?string $provided): ?string
    {
        $recipient = trim((string) $provided);
        if ($channel === 'email') {
            $recipient = $recipient ?: (string) $lead->email;
            if ($recipient !== '' && filter_var($recipient, FILTER_VALIDATE_EMAIL)) return $recipient;
            return null;
        }
        $recipient = Lead::normalizePhone($recipient ?: ($channel === 'whatsapp' ? $lead->whatsapp_number ?: $lead->phone : $lead->phone));
        return $recipient && strlen($recipient) >= 8 && strlen($recipient) <= 15 ? $recipient : null;
    }
}
