<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('doclink:send-reminders')->everyThirtyMinutes()->withoutOverlapping();
