<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('queue:work --stop-when-empty --tries=5')->everyMinute();

Schedule::command('metric:start')
    ->weeklyOn(1, '04:00') // Каждый понедельник в 04:00
    ->timezone('Europe/Minsk')
    ->withoutOverlapping();

//Schedule::command('model:prune')->monthly();
