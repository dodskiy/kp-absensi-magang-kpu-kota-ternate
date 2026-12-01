<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('app:mark-alpha')->dailyAt('23:55');
