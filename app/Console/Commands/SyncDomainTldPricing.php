<?php

namespace App\Console\Commands;

use App\Services\DomainTldPricingService;
use Illuminate\Console\Command;

class SyncDomainTldPricing extends Command
{
    protected $signature = 'domains:sync-tld-pricing';

    protected $description = 'Synchronize the WHMCS TLD price catalogue into the local database';

    public function handle(DomainTldPricingService $pricing): int
    {
        try {
            $count = $pricing->sync();
            $this->info("Synchronized {$count} TLD prices.");

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            report($exception);
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
