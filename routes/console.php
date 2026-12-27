<?php

use App\Models\PageVisit;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('notifications:send-push')->everyMinute();
Schedule::command('posts:announce-scheduled')->everyMinute();
Schedule::call(fn () => PageVisit::query()->where('visited_at', '<', now()->subDays(90))->delete())->daily()->name('page-visits:prune');
