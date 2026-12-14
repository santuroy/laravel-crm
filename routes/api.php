<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
// PUBLIC ROUTES
Route::middleware('throttle:5,1')->group(function () {

    Route::post('/login', [
        AuthController::class,
        'login'
    ]);

    Route::post('/register', [
        AuthController::class,
        'register'
    ]);

    Route::post('/forgot-password', [
        AuthController::class,
        'forgotPassword'
    ]);

    Route::post('/reset-password', [
        AuthController::class,
        'resetPassword'
    ]);

});

// PROTECTED ROUTES
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/change-password', [AuthController::class, 'changePassword']);
});





