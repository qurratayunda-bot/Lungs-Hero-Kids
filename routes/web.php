<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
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

// Education (bisa diakses semua orang untuk belajar)
Route::get('/education', [EducationController::class, 'index'])->name('education.index');
Route::get('/education/{id}', [EducationController::class, 'show'])->name('education.show');

// ============================================
// AUTHENTICATION ROUTES (LOGIN & REGISTER)
// ============================================
require __DIR__.'/auth.php';

// ============================================
// REDIRECT AFTER LOGIN
// ============================================
Route::get('/dashboard', function () {
    if (Auth::user() && Auth::user()->is_admin) {
        return redirect('/admin/dashboard');
    }
    return redirect('/student/dashboard');
})->middleware('auth')->name('dashboard');

// ============================================
// STUDENT ROUTES (setelah login)
// ============================================
Route::middleware(['auth'])->prefix('student')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/quiz', [StudentController::class, 'quiz'])->name('student.quiz');
    Route::get('/games', [StudentController::class, 'games'])->name('student.games');
    Route::get('/reward', [StudentController::class, 'reward'])->name('student.reward');
    Route::get('/leaderboard', [StudentController::class, 'leaderboard'])->name('student.leaderboard');
    Route::get('/profile', [StudentController::class, 'profile'])->name('student.profile');
});

// ============================================
// GAME ROUTES (untuk semua yang login)
// ============================================
Route::middleware(['auth'])->group(function () {
    // Games - 3 Game
    Route::get('/games/symptom', [GameController::class, 'symptomGame'])->name('games.symptom');
    Route::get('/games/drag-drop', [GameController::class, 'dragDropGame'])->name('games.dragdrop');
    Route::get('/games/fight-virus', [GameController::class, 'fightVirus'])->name('games.fightvirus');
    
    // Game AJAX Routes
    Route::post('/games/check-symptom', [GameController::class, 'checkSymptom'])->name('games.checksymptom');
    Route::post('/games/save-dragdrop-score', [GameController::class, 'saveDragDropScore'])->name('games.savedragdrop');
    
    // Quiz Save Score
    Route::post('/quiz/save-score', [QuizController::class, 'saveScore'])->name('quiz.save');
});

// ============================================
// LEGACY ROUTES (untuk kompatibilitas)
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
    Route::get('/badge', [BadgeController::class, 'index'])->name('badge.index');
    Route::get('/leaderboard', function () {
        return view('leaderboard.index');
    })->name('leaderboard');
    Route::get('/guru', function () {
        return view('guru.index');
    })->name('guru');
    Route::get('/profile', function () {
        return view('profile.index');
    })->name('profile');
});

// ============================================
// ADMIN ROUTES (PERLU LOGIN & ADMIN MIDDLEWARE)
// ============================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    
    // CRUD Education
    Route::resource('/education', App\Http\Controllers\Admin\EducationController::class);
    
    // CRUD Quiz
    Route::resource('/quiz', App\Http\Controllers\Admin\QuizController::class);
    
    // CRUD Badge
    Route::resource('/badge', App\Http\Controllers\Admin\BadgeController::class);
});