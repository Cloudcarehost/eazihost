<?php

namespace App\Jobs;

use App\Services\DomainAvailabilityService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Cache;

class CheckDomainSuggestion implements ShouldQueue
{
    use Queueable;

    public int $tries = 20;

    public int $timeout = 20;

    public function __construct(
        public readonly string $token,
        public readonly string $domain,
        public readonly string $tld,
        public readonly ?string $price,
    ) {
        $this->onQueue('domain-suggestions');
    }

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping('whmcs-domain-availability'))
                ->releaseAfter(1)
                ->expireAfter(20),
        ];
    }

    public function handle(DomainAvailabilityService $availability): void
    {
        $stateKey = "domains:suggestions:{$this->token}";
        if (! Cache::has($stateKey)) {
            return;
        }

        $checked = $availability->check($this->domain);
        $checked['price'] = $this->price;

        Cache::lock("{$stateKey}:lock", 10)->block(3, function () use ($stateKey, $checked): void {
            $state = Cache::get($stateKey);

            if (! is_array($state)) {
                return;
            }

            $state['results'][] = [
                'tld' => $this->tld,
                'suggestion' => $checked,
            ];
            $state['completed'] = (int) ($state['completed'] ?? 0) + 1;
            $state['done'] = $state['completed'] >= (int) $state['expected'];

            Cache::put($stateKey, $state, (int) config('domains.suggestions.state_seconds', 600));
        });
    }

    public function failed(?\Throwable $exception): void
    {
        $stateKey = "domains:suggestions:{$this->token}";

        Cache::lock("{$stateKey}:lock", 10)->get(function () use ($stateKey): void {
            $state = Cache::get($stateKey);

            if (! is_array($state)) {
                return;
            }

            $state['results'][] = [
                'tld' => $this->tld,
                'suggestion' => [
                    'domain' => $this->domain,
                    'status' => 'unknown',
                    'price' => $this->price,
                    'raw' => ['fallback_reason' => 'queue_failure'],
                ],
            ];
            $state['completed'] = (int) ($state['completed'] ?? 0) + 1;
            $state['done'] = $state['completed'] >= (int) $state['expected'];

            Cache::put($stateKey, $state, (int) config('domains.suggestions.state_seconds', 600));
        });
    }
}
