<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Schedule the cleanup of pending recurring donations.
 */
use Illuminate\Support\Facades\Schedule;
Schedule::command('donations:cleanup-pending')->daily();
