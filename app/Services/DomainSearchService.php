<?php

namespace App\Services;

use App\Jobs\CheckDomainSuggestion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class DomainSearchService
{
    public function __construct(
        private readonly DomainTldPricingService $pricing,
        private readonly DomainAvailabilityService $availability,
        private readonly DomainSuggestionService $suggestions,
    ) {}

    public function search(string $input, string $owner, ?string $previousToken = null): array
    {
        $normalized = $this->normalizeInput($input);

        if ($normalized === null) {
            return ['ok' => false, 'status' => 422, 'message' => 'Enter a valid domain name.'];
        }

        $tldPrices = $this->pricing->all();

        if ($tldPrices === []) {
            return ['ok' => false, 'status' => 503, 'message' => 'Domain pricing is temporarily unavailable. Please try again shortly.'];
        }

        [$baseName, $matchedTld] = $this->splitDomain($normalized, array_keys($tldPrices));
        $searched = $this->availability->check("{$baseName}.{$matchedTld}");
        $searched['price'] = $tldPrices[$matchedTld] ?? null;

        $suggestionTlds = collect(array_keys($tldPrices))
            ->reject(fn (string $tld) => $tld === $matchedTld)
            ->take(max(0, (int) config('domains.suggestions.count', 6)))
            ->values();

        $this->suggestions->cancel($previousToken);
        $token = Str::random(40);
        $this->suggestions->start($token, $owner, $suggestionTlds->count());

        foreach ($suggestionTlds as $index => $tld) {
            try {
                CheckDomainSuggestion::dispatch(
                    $token,
                    "{$baseName}.{$tld}",
                    $tld,
                    $tldPrices[$tld] ?? null,
                )->delay(now()->addSeconds($index));
            } catch (Throwable $exception) {
                Log::warning('Domain suggestion could not be queued.', [
                    'domain' => "{$baseName}.{$tld}",
                    'message' => $exception->getMessage(),
                ]);

                $this->suggestions->add($token, "{$baseName}.{$tld}", $tld, [
                    'domain' => "{$baseName}.{$tld}",
                    'status' => 'unknown',
                    'price' => $tldPrices[$tld] ?? null,
                    'raw' => ['fallback_reason' => 'queue_unavailable'],
                ]);
            }
        }

        return [
            'ok' => true,
            'searched' => $searched,
            'suggestion_token' => $token,
            'base' => $baseName,
            'suggestions_expected' => $suggestionTlds->count(),
            'currency' => [
                'base' => (string) config('domains.base_currency', 'USD'),
                'list' => $this->localCurrencies(),
            ],
        ];
    }

    private function normalizeInput(string $input): ?string
    {
        $input = strtolower(trim($input));
        $input = preg_replace('#^https?://#', '', $input) ?? '';
        $input = strtok($input, '/') ?: '';
        $input = trim($input, ". \t\n\r\0\x0B");

        if ($input === '' || strlen($input) > 253) {
            return null;
        }

        foreach (explode('.', $input) as $label) {
            if ($label === '' || strlen($label) > 63 || ! preg_match('/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/', $label)) {
                return null;
            }
        }

        return $input;
    }

    private function splitDomain(string $input, array $availableTlds): array
    {
        $parts = explode('.', $input);
        $matchedTld = null;
        $matchedParts = 0;

        if (count($parts) >= 2) {
            for ($count = min(3, count($parts) - 1); $count >= 1; $count--) {
                $candidate = implode('.', array_slice($parts, -$count));
                if (in_array($candidate, $availableTlds, true)) {
                    $matchedTld = $candidate;
                    $matchedParts = $count;
                    break;
                }
            }
        }

        if ($matchedTld === null) {
            $matchedTld = count($parts) === 1 ? 'com' : end($parts);
            $matchedParts = 1;
        }

        if (! in_array($matchedTld, $availableTlds, true)) {
            $matchedTld = in_array('com', $availableTlds, true) ? 'com' : $availableTlds[0];
            $matchedParts = count($parts) === 1 ? 0 : 1;
        }

        $baseIndex = count($parts) - $matchedParts - 1;

        return [$baseIndex >= 0 ? $parts[$baseIndex] : $parts[0], $matchedTld];
    }

    private function localCurrencies(): array
    {
        return DB::table('currencies')
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get(['id', 'code', 'prefix', 'symbol', 'suffix', 'whmcs_format', 'exchange_rate'])
            ->map(fn ($currency) => [
                'id' => $currency->id,
                'code' => $currency->code,
                'prefix' => $currency->prefix ?: $currency->symbol,
                'suffix' => $currency->suffix ?? '',
                'format' => $currency->whmcs_format,
                'rate' => (float) $currency->exchange_rate,
            ])
            ->all();
    }
}
