<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\ContentController;
use Illuminate\Support\Facades\Route;

// Public: obtain a token with email + password.
Route::post('/login', [AuthController::class, 'login']);

// Protected: require a valid Sanctum bearer token (the front-end gate).
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/content', [ContentController::class, 'index']);
});
