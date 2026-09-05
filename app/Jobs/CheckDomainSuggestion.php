<?php

namespace App\Jobs;

use App\Services\DomainAvailabilityService;
use App\Services\DomainSuggestionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;

class CheckDomainSuggestion implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 20;

    public int $timeout = 20;

    public int $uniqueFor = 600;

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

    public function uniqueId(): string
    {
        return $this->token.':'.strtolower($this->domain);
    }

    public function handle(
        DomainAvailabilityService $availability,
        DomainSuggestionService $suggestions,
    ): void {
        $identity = strtolower($this->domain);

        if (! $suggestions->shouldProcess($this->token, $identity)) {
            return;
        }

        $checked = $availability->check($this->domain);
        $checked['price'] = $this->price;
        $suggestions->add($this->token, $identity, $this->tld, $checked);
    }

    public function failed(?\Throwable $exception): void
    {
        app(DomainSuggestionService::class)->add(
            $this->token,
            strtolower($this->domain),
            $this->tld,
            [
                'domain' => $this->domain,
                'status' => 'unknown',
                'price' => $this->price,
                'raw' => ['fallback_reason' => 'queue_failure'],
            ],
        );
    }
}
