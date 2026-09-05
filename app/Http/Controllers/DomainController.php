<?php

namespace App\Http\Controllers;

use App\Jobs\CheckDomainSuggestion;
use App\Services\DomainAvailabilityService;
use App\Services\DomainTldPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DomainController extends Controller
{
    public function __construct(
        private readonly DomainTldPricingService $pricing,
        private readonly DomainAvailabilityService $availability,
    ) {}

    public function getDomainName(): View
    {
        $tldPricing = collect($this->pricing->all())
            ->map(fn (string $price, string $tld) => (object) compact('tld', 'price'))
            ->values()
            ->all();

        return view('domains.index', compact('tldPricing'));
    }

    public function searchDomain(Request $request): JsonResponse
    {
        $validated = $request->validate(['domain' => ['required', 'string', 'max:253']]);
        $input = $this->normalizeInput($validated['domain']);

        if ($input === null) {
            return response()->json(['ok' => false, 'message' => 'Enter a valid domain name.'], 422);
        }

        $tldPrices = $this->pricing->all();
        if ($tldPrices === []) {
            return response()->json([
                'ok' => false,
                'message' => 'Domain pricing is temporarily unavailable. Please try again shortly.',
            ], 503);
        }

        [$baseName, $matchedTld] = $this->splitDomain($input, array_keys($tldPrices));
        $searched = $this->availability->check("{$baseName}.{$matchedTld}");
        $searched['price'] = $tldPrices[$matchedTld] ?? null;

        $suggestionTlds = collect(array_keys($tldPrices))
            ->reject(fn (string $tld) => $tld === $matchedTld)
            ->take((int) config('domains.suggestions.count', 6))
            ->values();

        $previousToken = $request->session()->pull('domain_suggestion_token');
        if (is_string($previousToken) && strlen($previousToken) === 40) {
            Cache::forget("domains:suggestions:{$previousToken}");
        }

        $token = Str::random(40);
        $request->session()->put('domain_suggestion_token', $token);
        Cache::put("domains:suggestions:{$token}", [
            'owner' => hash('sha256', $request->session()->getId()),
            'expected' => $suggestionTlds->count(),
            'completed' => 0,
            'delivered' => 0,
            'done' => $suggestionTlds->isEmpty(),
            'results' => [],
        ], (int) config('domains.suggestions.state_seconds', 600));

        foreach ($suggestionTlds as $index => $tld) {
            CheckDomainSuggestion::dispatch(
                $token,
                "{$baseName}.{$tld}",
                $tld,
                $tldPrices[$tld] ?? null,
            )->delay(now()->addSeconds($index));
        }

        return response()->json([
            'ok' => true,
            'searched' => $searched,
            'suggestion_token' => $token,
            'base' => $baseName,
            'suggestions_expected' => $suggestionTlds->count(),
            'currency' => [
                'base' => (string) config('domains.base_currency', 'USD'),
                'list' => $this->localCurrencies(),
            ],
        ]);
    }

    public function popNextSuggestion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'size:40'],
            'base' => ['nullable', 'string', 'max:63'],
        ]);

        $stateKey = "domains:suggestions:{$validated['token']}";
        $deadline = microtime(true) + (int) config('domains.suggestions.poll_seconds', 6);

        do {
            $response = Cache::lock("{$stateKey}:lock", 10)->block(2, function () use ($request, $stateKey): ?array {
                $state = Cache::get($stateKey);

                if (! is_array($state)) {
                    return ['ok' => false, 'done' => true, 'message' => 'Suggestion search expired.'];
                }

                $owner = hash('sha256', $request->session()->getId());
                if (! hash_equals((string) ($state['owner'] ?? ''), $owner)) {
                    return ['ok' => false, 'done' => true, 'message' => 'Suggestion search is not available.'];
                }

                if ($state['results'] !== []) {
                    $result = array_shift($state['results']);
                    $state['delivered'] = (int) $state['delivered'] + 1;
                    Cache::put($stateKey, $state, (int) config('domains.suggestions.state_seconds', 600));

                    return [
                        'ok' => true,
                        'done' => false,
                        'tld' => $result['tld'],
                        'suggestion' => $result['suggestion'],
                        'remaining' => max(0, (int) $state['expected'] - (int) $state['delivered']),
                    ];
                }

                if ((bool) $state['done']) {
                    return ['ok' => true, 'done' => true, 'remaining' => 0];
                }

                return null;
            });

            if ($response !== null) {
                return response()->json($response, ($response['ok'] ?? false) ? 200 : 404);
            }

            usleep(250_000);
        } while (microtime(true) < $deadline);

        $state = Cache::get($stateKey, []);

        return response()->json([
            'ok' => true,
            'done' => false,
            'pending' => true,
            'remaining' => max(1, (int) ($state['expected'] ?? 1) - (int) ($state['delivered'] ?? 0)),
        ]);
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
        $baseName = $baseIndex >= 0 ? $parts[$baseIndex] : $parts[0];

        return [$baseName, $matchedTld];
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
