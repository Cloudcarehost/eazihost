<?php

namespace App\Services;

use App\Models\Lead;

class LeadScoringService
{
    public function score(Lead $lead): int
    {
        $score = 0;
        if ($lead->email) $score += 15;
        if ($lead->phone || $lead->whatsapp_number) $score += 20;
        if ($lead->company_name || $lead->website_url) $score += 10;
        if ($lead->interests()->exists()) $score += 15;
        if (trim((string) $lead->development_requirements) !== '') $score += 10;
        if ((float) $lead->estimated_value > 0) $score += 10;
        if ($lead->expected_close_date && $lead->expected_close_date->lte(now()->addDays(30))) $score += 10;
        if ($lead->last_contacted_at) $score += 5;
        $score += match ($lead->priority) { 'hot' => 10, 'warm' => 5, default => 0 };
        return min(100, $score);
    }

    public function refresh(Lead $lead): int
    {
        $score = $this->score($lead);
        if ($lead->score !== $score) $lead->update(['score' => $score]);
        return $score;
    }
}
