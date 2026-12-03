<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SsoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicReportController;
use Illuminate\Support\Facades\Route;

// Homepage publik + formulir lapor kerusakan langsung tanpa login.
Route::get('/', [PublicReportController::class, 'home'])->name('home');
Route::get('/lapor-kerusakan', [PublicReportController::class, 'create'])->name('public.lapor');
Route::post('/lapor-kerusakan', [PublicReportController::class, 'store'])->name('public.lapor.store');
Route::get('/lapor-kerusakan/sukses/{code}', [PublicReportController::class, 'success'])->name('public.lapor.sukses');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');

    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');

    // Single Sign-On (Google OAuth)
    Route::get('/auth/google', [SsoController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [SsoController::class, 'handleGoogleCallback'])->name('auth.google.callback');
    Route::get('/auth/sso/lengkapi', [SsoController::class, 'showComplete'])->name('auth.sso.complete');
    Route::post('/auth/sso/lengkapi', [SsoController::class, 'storeComplete'])->name('auth.sso.complete.store');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');
});

require __DIR__.'/simmes.php';
