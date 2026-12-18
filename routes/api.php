<?php

use App\Http\Controllers\Api\PublicLeadController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/companies/{company:slug}/leads', [PublicLeadController::class, 'store'])
        ->middleware('throttle:public-leads')
        ->name('api.v1.public-leads.store');
});
