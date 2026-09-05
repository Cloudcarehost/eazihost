<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class DomainSuggestionService
{
    public function start(string $token, string $owner, int $expected): void
    {
        Cache::put($this->key($token), [
            'owner' => $owner,
            'expected' => $expected,
            'completed' => 0,
            'delivered' => 0,
            'done' => $expected === 0,
            'deadline_at' => now()->addSeconds((int) config('domains.suggestions.max_wait_seconds', 15))->timestamp,
            'processed' => [],
            'results' => [],
        ], (int) config('domains.suggestions.state_seconds', 600));
    }

    public function cancel(?string $token): void
    {
        if (is_string($token) && strlen($token) === 40) {
            Cache::forget($this->key($token));
        }
    }

    public function shouldProcess(string $token, string $identity): bool
    {
        $state = Cache::get($this->key($token));

        return is_array($state)
            && ! $this->hasExpired($state)
            && ! (bool) ($state['done'] ?? false)
            && ! isset($state['processed'][$identity]);
    }

    public function add(string $token, string $identity, string $tld, array $suggestion): void
    {
        $stateKey = $this->key($token);

        Cache::lock("{$stateKey}:lock", 10)->block(3, function () use ($stateKey, $identity, $tld, $suggestion): void {
            $state = Cache::get($stateKey);

            if (! is_array($state) || $this->hasExpired($state) || isset($state['processed'][$identity])) {
                return;
            }

            $state['processed'][$identity] = true;
            $state['results'][] = compact('tld', 'suggestion');
            $state['completed'] = (int) ($state['completed'] ?? 0) + 1;
            $state['done'] = $state['completed'] >= (int) $state['expected'];

            $this->save($stateKey, $state);
        });
    }

    public function take(string $token, string $owner, bool $batch): array
    {
        $stateKey = $this->key($token);

        return Cache::lock("{$stateKey}:lock", 10)->block(2, function () use ($stateKey, $owner, $batch): array {
            $state = Cache::get($stateKey);

            if (! is_array($state)) {
                return ['ok' => false, 'done' => true, 'message' => 'Suggestion search expired.'];
            }

            if (! hash_equals((string) ($state['owner'] ?? ''), $owner)) {
                return ['ok' => false, 'done' => true, 'message' => 'Suggestion search is not available.'];
            }

            if ($this->hasExpired($state)) {
                $state['done'] = true;
            }

            $results = $batch
                ? array_values($state['results'] ?? [])
                : array_slice(array_values($state['results'] ?? []), 0, 1);

            if ($results !== []) {
                $state['results'] = array_slice($state['results'], count($results));
                $state['delivered'] = (int) ($state['delivered'] ?? 0) + count($results);
            }

            $remaining = max(0, (int) $state['expected'] - (int) $state['delivered']);
            $done = (bool) $state['done']
                && $state['results'] === []
                && ($batch || $results === []);
            $this->save($stateKey, $state);

            return [
                'ok' => true,
                'done' => $done,
                'pending' => $results === [] && ! $done,
                'remaining' => $done ? 0 : $remaining,
                'results' => $results,
            ];
        });
    }

    private function hasExpired(array $state): bool
    {
        return (int) ($state['deadline_at'] ?? 0) > 0
            && now()->timestamp >= (int) $state['deadline_at'];
    }

    private function save(string $key, array $state): void
    {
        Cache::put($key, $state, (int) config('domains.suggestions.state_seconds', 600));
    }

    private function key(string $token): string
    {
        return "domains:suggestions:{$token}";
    }
}
