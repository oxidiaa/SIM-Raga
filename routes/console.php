<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('bookings:expire-unpaid')->everyFiveMinutes();
Schedule::command('bookings:send-reminders')->everyFifteenMinutes();
