<?php

use App\Http\Controllers\GuideController;
use App\Http\Controllers\HuntingBookingController;
use Illuminate\Support\Facades\Route;


// Охотничьи туры API
Route::get('/guides', [
    GuideController::class,
    'index'
]);
Route::post('/bookings', [
    HuntingBookingController::class,
    'store'
]);

// Тестовый маршрут
Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});
