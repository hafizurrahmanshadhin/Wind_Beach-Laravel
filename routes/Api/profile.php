<?php

use App\Http\Controllers\Api\Profile\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['throttle:10,1'])->group(function () {
    Route::controller(ProfileController::class)
        ->group(function () {
            Route::post('/edit', 'update');
        });
});
