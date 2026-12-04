<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('reports:run-scheduled')->dailyAt('01:00')->withoutOverlapping();
