<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('game');
});

// CRUD Bank Soal
Route::apiResource('questions', QuestionController::class);

// Gameplay & Leaderboard
Route::prefix('game')->group(function () {
    Route::get('/levels', [GameController::class, 'levels']);
    Route::get('/levels/{level}/questions', [GameController::class, 'questions']);
    Route::post('/check-answer', [GameController::class, 'checkAnswer']);
    Route::post('/finish', [GameController::class, 'finish']);
    Route::get('/leaderboard', [GameController::class, 'leaderboard']);
});