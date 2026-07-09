<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('PLC:check')->everySecond();
Schedule::command('Records:clean-monthly')->weeklyOn(0,'6:00');
Schedule::call([\App\Http\Controllers\telegramNotifier::class,'botDaily'])->dailyAt('06:00');

