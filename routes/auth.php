<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| Here is where you can register authentication routes for your application.
|
*/

// ============================================
// ROUTES UNTUK GUEST (BELUM LOGIN)
// ============================================
Route::middleware('guest')->group(function () {
    
    // Registrasi
    Route::get('register', [RegisteredUserController::class, 'create'])
                ->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    
    // Login
    Route::get('login', [LoginController::class, 'showLoginForm'])
                ->name('login');
    Route::post('login', [LoginController::class, 'login']);
    
    // Forgot Password (Opsional - dapat diaktifkan jika diperlukan)
    // Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
    //             ->name('password.request');
    // Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
    //             ->name('password.email');
    
    // Reset Password (Opsional - dapat diaktifkan jika diperlukan)
    // Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
    //             ->name('password.reset');
    // Route::post('reset-password', [NewPasswordController::class, 'store'])
    //             ->name('password.store');
});

// ============================================
// ROUTES UNTUK USER YANG SUDAH LOGIN
// ============================================
Route::post('logout', [LoginController::class, 'logout'])
            ->name('logout')
            ->middleware('auth');