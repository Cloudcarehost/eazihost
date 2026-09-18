<?php

namespace App\Services;

use App\Models\ContentSearchEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContentSearchAnalyticsService
{
    public function record(Request $request, string $type, string $query, int $results): void
    {
        $query = trim($query);
        if ($query === '') {
            return;
        }

        $visitorHash = app(ContentEngagementService::class)->visitorHash($request);
        $dedupeKey = 'content-search:'.hash('sha256', $type.'|'.$visitorHash.'|'.mb_strtolower($query));
        if (! Cache::add($dedupeKey, true, now()->addMinute())) {
            return;
        }

        ContentSearchEvent::create([
            'content_type' => $type,
            'query' => mb_substr($query, 0, 255),
            'results_count' => $results,
            'visitor_hash' => $visitorHash,
        ]);
    }
}
