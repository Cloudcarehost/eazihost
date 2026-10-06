<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('domains:sync-tld-pricing')
    ->dailyAt('03:15')
    ->withoutOverlapping(30)
    ->onOneServer();

Schedule::command('leads:process-communications')
    ->everyFiveMinutes()
    ->withoutOverlapping(10)
    ->onOneServer();

Schedule::command('leads:run-workflows --refresh-scores')
    ->everyFifteenMinutes()
    ->withoutOverlapping(20)
    ->onOneServer();
