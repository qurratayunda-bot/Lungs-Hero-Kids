<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PuzzleController;
use App\Http\Controllers\SocialiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// ============================================
// PUBLIC ROUTES (TIDAK PERLU LOGIN)
// ============================================

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Education
Route::get('/education', [EducationController::class, 'index'])->name('education.index');
Route::get('/education/{id}', [EducationController::class, 'show'])->name('education.show');

// Quiz (public, tapi save score perlu auth)
Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
Route::post('/quiz/check/{id}', [QuizController::class, 'checkAnswer'])->name('quiz.check');
Route::post('/quiz/save-score', [QuizController::class, 'saveScore'])->middleware('auth');

// Badge / Reward
Route::get('/badge', [BadgeController::class, 'index'])->name('badge.index');

// Games
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/symptom', [GameController::class, 'symptomGame'])->name('games.symptom');
Route::get('/games/drag-drop', [GameController::class, 'dragDropGame'])->name('games.dragdrop');
Route::get('/games/fight-virus', [GameController::class, 'fightVirus'])->name('games.fightvirus');
Route::get('/games/puzzle', [PuzzleController::class, 'index'])->name('games.puzzle');
Route::post('/games/check-symptom', [GameController::class, 'checkSymptom'])->name('games.checksymptom');
Route::post('/games/save-dragdrop-score', [GameController::class, 'saveDragDropScore'])->name('games.savedragdrop');
Route::post('/puzzle/save-score', [PuzzleController::class, 'saveScore'])->name('puzzle.save');

// Parents
Route::get('/parents', function () {
    return view('parents.index');
})->name('parents');

// Leaderboard
Route::get('/leaderboard', function () {
    return view('leaderboard.index');
})->name('leaderboard');

// ============================================
// SOCIAL LOGIN ROUTES (GOOGLE & FACEBOOK)
// ============================================
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);
Route::get('/auth/facebook', [SocialiteController::class, 'redirectToFacebook'])->name('facebook.login');
Route::get('/auth/facebook/callback', [SocialiteController::class, 'handleFacebookCallback']);

// ============================================
// AUTHENTICATED ROUTES (PERLU LOGIN)
// ============================================
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile');
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// ============================================
// ADMIN ROUTES (PERLU LOGIN & ADMIN MIDDLEWARE)
// ============================================
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController as AdminEducationController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\BadgeController as AdminBadgeController;
use App\Http\Controllers\Admin\GameManagementController as AdminGameController;

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // CRUD Education
    Route::resource('/education', AdminEducationController::class);
    
    // CRUD Quiz
    Route::resource('/quiz', AdminQuizController::class);
    
    // CRUD Badge
    Route::resource('/badge', AdminBadgeController::class);
    
    // Game Management
    Route::get('/games', [AdminGameController::class, 'index'])->name('admin.games.index');
    Route::post('/games/symptom', [AdminGameController::class, 'storeSymptom'])->name('admin.games.symptom.store');
    Route::put('/games/symptom/{id}', [AdminGameController::class, 'updateSymptom'])->name('admin.games.symptom.update');
    Route::delete('/games/symptom/{id}', [AdminGameController::class, 'destroySymptom'])->name('admin.games.symptom.destroy');
});

// ============================================
// AUTHENTICATION ROUTES (LARAVEL BREEZE)
// ============================================
require __DIR__.'/auth.php';