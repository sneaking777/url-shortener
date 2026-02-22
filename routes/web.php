<?php

use App\Http\Controllers\RedirectController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/links', [DashboardController::class, 'store'])->name('links.store');
    Route::delete('/dashboard/links/{id}', [DashboardController::class, 'destroy'])->name('links.destroy');
    Route::get('/dashboard/links/{id}/stats', [DashboardController::class, 'stats'])->name('links.stats');
});


Route::get('/{code}', RedirectController::class)->where('code', '[A-Za-z0-9]{6}');
