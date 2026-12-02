<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('blog:publish-scheduled')->everyMinute()->withoutOverlapping(10);
