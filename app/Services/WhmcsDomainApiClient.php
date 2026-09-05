<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WhmcsDomainApiClient
{
    public function call(string $action, array $parameters = []): array
    {
        $identifier = (string) config('domains.whmcs.identifier');
        $secret = (string) config('domains.whmcs.secret');

        if ($identifier === '' || $secret === '') {
            throw new RuntimeException('WHMCS domain API credentials are not configured.');
        }

        $startedAt = microtime(true);
        $response = $this->request()->post((string) config('domains.whmcs.url'), array_merge([
            'identifier' => $identifier,
            'secret' => $secret,
            'responsetype' => 'json',
            'action' => $action,
        ], $parameters));

        Log::info('WHMCS domain API call completed.', [
            'action' => $action,
            'domain' => $parameters['domain'] ?? null,
            'http_status' => $response->status(),
            'duration_ms' => (int) round((microtime(true) - $startedAt) * 1000),
        ]);

        if (! $response->successful()) {
            throw new RuntimeException("WHMCS {$action} returned HTTP {$response->status()}.");
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new RuntimeException("WHMCS {$action} returned invalid JSON.");
        }

        if (strtolower((string) ($data['result'] ?? '')) === 'error') {
            throw new RuntimeException("WHMCS {$action} error: ".($data['message'] ?? 'Unknown error'));
        }

        return $data;
    }

    private function request(): PendingRequest
    {
        return Http::asForm()
            ->acceptJson()
            ->connectTimeout((int) config('domains.whmcs.connect_timeout', 3))
            ->timeout((int) config('domains.whmcs.timeout', 8))
            ->retry([250, 750], when: function (\Throwable $exception): bool {
                if ($exception instanceof ConnectionException) {
                    return true;
                }

                return $exception instanceof RequestException
                    && in_array($exception->response->status(), [429, 502, 503, 504], true);
            }, throw: false);
    }
}
