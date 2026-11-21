<?php

use App\Models\ActivityLog;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Remove activity log entries older than ActivityLog::RETENTION_DAYS.
// Needs the scheduler: on cPanel add a cron job running every minute:
//   php /path/to/artisan schedule:run >> /dev/null 2>&1
Schedule::command('model:prune', ['--model' => [ActivityLog::class]])->daily();
