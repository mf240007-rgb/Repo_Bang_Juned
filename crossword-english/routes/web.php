<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\TeacherAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('game');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/teacher/login', [TeacherAuthController::class, 'create'])->name('login');
    Route::post('/teacher/login', [TeacherAuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('teacher.login.store');
    Route::get('/teacher/register', [TeacherAuthController::class, 'register'])->name('teacher.register');
    Route::post('/teacher/register', [TeacherAuthController::class, 'storeRegistration'])
        ->middleware('throttle:6,1')
        ->name('teacher.register.store');
    Route::get('/student/login', [StudentAuthController::class, 'create'])->name('student.login');
    Route::post('/student/login', [StudentAuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('student.login.store');
    Route::get('/student/register', [StudentAuthController::class, 'register'])->name('student.register');
    Route::post('/student/register', [StudentAuthController::class, 'storeRegistration'])
        ->middleware('throttle:6,1')
        ->name('student.register.store');
});

Route::post('/student/logout', [StudentAuthController::class, 'destroy'])
    ->middleware(['auth', 'student'])
    ->name('student.logout');

Route::post('/teacher/logout', [TeacherAuthController::class, 'destroy'])
    ->middleware(['auth', 'teacher'])
    ->name('teacher.logout');

Route::apiResource('questions', QuestionController::class)
    ->middleware(['auth', 'teacher']);

// Gameplay & Leaderboard
Route::prefix('game')->group(function () {
    Route::get('/levels', [GameController::class, 'levels']);
    Route::get('/levels/{level}/questions', [GameController::class, 'questions']);
    Route::post('/check-answer', [GameController::class, 'checkAnswer']);
    Route::post('/finish', [GameController::class, 'finish']);
    Route::get('/leaderboard', [GameController::class, 'leaderboard']);
});
