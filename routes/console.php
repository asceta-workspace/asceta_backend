<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Drip-feed confirmation emails: up to 300 per 10 min, stopping on Hostinger rate limit.
Schedule::command('applications:send-missing-confirmations --type=recruitment --limit=300 --delay-ms=1000 --stop-on-ratelimit')
    ->everyTenMinutes()
    ->withoutOverlapping()
    ->runInBackground();
