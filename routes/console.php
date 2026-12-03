<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('doclink:send-reminders')->everyThirtyMinutes()->withoutOverlapping();
Schedule::command('doclink:trial-reminders')->dailyAt('09:00')->withoutOverlapping();
