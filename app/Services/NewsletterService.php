<?php

namespace App\Services;

use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NewsletterService
{
    public function subscribe(string $email, string $source): NewsletterSubscriber
    {
        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => mb_strtolower($email)],
            [
                'source' => $source,
                'status' => 'subscribed',
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
                'unsubscribe_token' => hash('sha256', Str::uuid()->toString()),
            ]
        );

        $this->syncProvider($subscriber, false);

        return $subscriber;
    }

    public function unsubscribe(NewsletterSubscriber $subscriber): void
    {
        $subscriber->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()]);
        $this->syncProvider($subscriber, true);
    }

    private function syncProvider(NewsletterSubscriber $subscriber, bool $unsubscribed): void
    {
        if (config('newsletter.provider') !== 'brevo' || ! config('newsletter.brevo.api_key')) {
            return;
        }

        try {
            $client = Http::withHeaders(['api-key' => config('newsletter.brevo.api_key')])->acceptJson();

            if ($unsubscribed) {
                $client->put('https://api.brevo.com/v3/contacts/'.rawurlencode($subscriber->email), [
                    'emailBlacklisted' => true,
                ])->throw();

                return;
            }

            $attributes = ['SOURCE' => $subscriber->source];
            $payload = ['email' => $subscriber->email, 'attributes' => $attributes, 'updateEnabled' => true];
            if (config('newsletter.brevo.list_id')) {
                $payload['listIds'] = [(int) config('newsletter.brevo.list_id')];
            }

            $client->post('https://api.brevo.com/v3/contacts', $payload)->throw();
        } catch (\Throwable $exception) {
            Log::warning('Newsletter provider synchronization failed.', ['subscriber_id' => $subscriber->id, 'message' => $exception->getMessage()]);
        }
    }
}
