<?php

namespace App\Services;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class DomainAvailabilityService
{
    private const CIRCUIT_FAILURES_KEY = 'domains:whmcs:circuit:failures';

    private const CIRCUIT_OPEN_KEY = 'domains:whmcs:circuit:open';

    public function __construct(private readonly WhmcsDomainApiClient $client) {}

    public function check(string $domain): array
    {
        $domain = strtolower(trim($domain));
        $cacheKey = 'domains:availability:'.sha1($domain).':v1';

        if ($cached = Cache::get($cacheKey)) {
            return $cached;
        }

        try {
            return Cache::lock("{$cacheKey}:lock", 15)->block(5, function () use ($cacheKey, $domain): array {
                if ($cached = Cache::get($cacheKey)) {
                    return $cached;
                }

                if (Cache::get(self::CIRCUIT_OPEN_KEY, false)) {
                    return $this->unknown($domain, 'circuit_open');
                }

                $rateKey = 'domains:whmcs:availability:global';
                $limit = (int) config('domains.availability.requests_per_minute', 30);

                if (RateLimiter::tooManyAttempts($rateKey, $limit)) {
                    return $this->unknown($domain, 'rate_limited');
                }

                RateLimiter::hit($rateKey, 60);

                try {
                    $data = $this->client->call('DomainWhois', ['domain' => $domain]);
                    $status = $this->normalizeStatus($data);

                    if ($status === 'unknown') {
                        throw new \RuntimeException('WHMCS DomainWhois returned no recognized availability status.');
                    }

                    $this->closeCircuit();

                    $result = [
                        'domain' => $domain,
                        'status' => $status,
                        'raw' => $this->safeRaw($data),
                    ];

                    Cache::put($cacheKey, $result, (int) config('domains.availability.success_cache_seconds', 120));

                    return $result;
                } catch (\Throwable $exception) {
                    $this->recordFailure();
                    Log::warning('WHMCS domain availability check failed.', [
                        'domain' => $domain,
                        'exception' => $exception::class,
                        'message' => $exception->getMessage(),
                    ]);

                    $result = $this->unknown($domain, 'upstream_error');
                    Cache::put($cacheKey, $result, (int) config('domains.availability.failure_cache_seconds', 15));

                    return $result;
                }
            });
        } catch (LockTimeoutException) {
            return Cache::get($cacheKey, $this->unknown($domain, 'lookup_in_progress'));
        }
    }

    private function normalizeStatus(array $data): string
    {
        $raw = strtolower(trim((string) ($data['status'] ?? '')));

        if ($raw === 'available' || $raw === '210') {
            return 'available';
        }

        if (in_array($raw, ['unavailable', 'registered', 'taken', '211'], true)) {
            return 'unavailable';
        }

        return 'unknown';
    }

    private function recordFailure(): void
    {
        Cache::lock(self::CIRCUIT_FAILURES_KEY.':lock', 5)->block(2, function (): void {
            $failures = (int) Cache::get(self::CIRCUIT_FAILURES_KEY, 0) + 1;
            $openSeconds = (int) config('domains.availability.circuit_open_seconds', 60);
            Cache::put(self::CIRCUIT_FAILURES_KEY, $failures, $openSeconds);

            if ($failures >= (int) config('domains.availability.circuit_failure_threshold', 3)) {
                Cache::put(self::CIRCUIT_OPEN_KEY, true, $openSeconds);
            }
        });
    }

    private function closeCircuit(): void
    {
        Cache::forget(self::CIRCUIT_FAILURES_KEY);
        Cache::forget(self::CIRCUIT_OPEN_KEY);
    }

    private function unknown(string $domain, string $reason): array
    {
        return [
            'domain' => $domain,
            'status' => 'unknown',
            'raw' => ['fallback_reason' => $reason],
        ];
    }

    private function safeRaw(array $data): array
    {
        return array_filter([
            'result' => $data['result'] ?? null,
            'status' => $data['status'] ?? null,
            'message' => $data['message'] ?? null,
        ], fn ($value) => $value !== null && $value !== '');
    }
}
