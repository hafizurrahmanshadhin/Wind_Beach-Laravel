<?php

use App\Http\Controllers\Api\AlertSettingController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\FirebaseTokenController;
use App\Http\Controllers\Api\MapController;
use Illuminate\Support\Facades\Route;

//! Firebase Token Routes
Route::middleware('auth.jwt')->group(function () {
    // This route is for the beach information, comes from google my map.
    Route::get('/kml-full', [MapController::class, 'showKmlFull']);

    // This 3 routes are for the firebase token.
    Route::post('/firebase/token/add', [FirebaseTokenController::class, 'StoreFirebaseToken']);
    Route::post('/firebase/token/get', [FirebaseTokenController::class, 'GetFirebaseToken']);
    Route::post('/firebase/token/delete', [FirebaseTokenController::class, 'DeleteFirebaseToken']);

    // This route is for the favorites.
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{favorite}', [FavoriteController::class, 'destroy']);
    Route::get('/favorites/{favorite}/toggle', [FavoriteController::class, 'toggle']);

    // This route is for the alert settings.
    Route::post('/favorites/{favoriteId}/alerts', [AlertSettingController::class, 'store']);
    Route::patch('/alerts/{alertSettingId}', [AlertSettingController::class, 'update']);
    Route::get('/alerts', [AlertSettingController::class, 'index']);
    Route::post('/alerts/{alertSettingId}/start', [AlertSettingController::class, 'startAlert']);
    Route::delete('/alerts/{alertSettingId}', [AlertSettingController::class, 'destroy']);
});
