<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Drip-feed confirmation emails: ~90 per hour, staying under Hostinger's outbound cap.
Schedule::command('applications:send-missing-confirmations --type=recruitment --limit=90 --delay-ms=2000 --stop-on-ratelimit')
    ->hourly()
    ->withoutOverlapping()
    ->runInBackground();
