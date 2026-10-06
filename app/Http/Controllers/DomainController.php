<?php

namespace App\Http\Controllers;

use App\Services\DomainSearchService;
use App\Services\DomainSuggestionService;
use App\Services\DomainTldPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class DomainController extends Controller
{
    public function __construct(
        private readonly DomainTldPricingService $pricing,
        private readonly DomainSearchService $search,
        private readonly DomainSuggestionService $suggestions,
    ) {}

    public function getDomainName(): View
    {
        $tldPricing = collect($this->pricing->all())
            ->map(fn (string $price, string $tld) => (object) compact('tld', 'price'))
            ->values()
            ->all();

        return view('user.domain-name', compact('tldPricing'));
    }

    public function searchDomain(Request $request): JsonResponse
    {
        $validated = $request->validate(['domain' => ['required', 'string', 'max:253']]);

        try {
            $result = $this->search->search(
                $validated['domain'],
                hash('sha256', $request->session()->getId()),
                $request->session()->pull('domain_suggestion_token'),
            );

            if (! ($result['ok'] ?? false)) {
                return response()->json($result, (int) ($result['status'] ?? 503));
            }

            $request->session()->put('domain_suggestion_token', $result['suggestion_token']);

            return response()->json($result);
        } catch (Throwable $exception) {
            Log::error('Domain search failed.', [
                'message' => $exception->getMessage(),
                'exception' => $exception::class,
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Domain search is temporarily unavailable. Please try again shortly.',
            ], 503);
        }
    }

    public function popNextSuggestion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'size:40'],
            'base' => ['nullable', 'string', 'max:63'],
        ]);

        $deadline = microtime(true) + (int) config('domains.suggestions.poll_seconds', 6);

        do {
            $response = $this->suggestions->take(
                $validated['token'],
                hash('sha256', $request->session()->getId()),
                false,
            );

            if (! ($response['pending'] ?? false)) {
                $first = $response['results'][0] ?? null;
                if ($first !== null) {
                    $response['tld'] = $first['tld'];
                    $response['suggestion'] = $first['suggestion'];
                }
                unset($response['results']);

                return response()->json($response, ($response['ok'] ?? false) ? 200 : 404);
            }

            usleep(250_000);
        } while (microtime(true) < $deadline);

        return response()->json($response);
    }

    public function suggestionStatus(Request $request): JsonResponse
    {
        $validated = $request->validate(['token' => ['required', 'string', 'size:40']]);
        $response = $this->suggestions->take(
            $validated['token'],
            hash('sha256', $request->session()->getId()),
            true,
        );

        return response()->json($response, ($response['ok'] ?? false) ? 200 : 404);
    }
}
