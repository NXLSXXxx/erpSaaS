<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('subscriptions:expire')->daily();
Schedule::command('electronic-documents:send-pending')->everyFiveMinutes()->when(fn () => (bool) config('services.electronic_invoicing.url') && (bool) config('services.electronic_invoicing.token'));
