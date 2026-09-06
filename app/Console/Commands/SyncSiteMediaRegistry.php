<?php

namespace App\Console\Commands;

use App\Services\SiteMediaService;
use Illuminate\Console\Command;

class SyncSiteMediaRegistry extends Command
{
    protected $signature = 'site-media:sync';

    protected $description = 'Synchronize registered site media metadata with the database';

    public function handle(SiteMediaService $media): int
    {
        try {
            $count = $media->syncRegistry();
            $this->info("Synchronized {$count} registered media slots.");

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            report($exception);
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
