<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/links', [LinkController::class, 'store']);
    Route::get('/links', [LinkController::class, 'index']);
    Route::get('/links/{id}/stats', [LinkController::class, 'stats']);
    Route::delete('/links/{id}', [LinkController::class, 'destroy']);
});
