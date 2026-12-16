<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::get('/', [QuizController::class, 'index'])->name('quiz.index');

// Massimo 5 richieste al minuto: ogni chiamata al modello consuma la quota della chiave.
Route::post('/quiz', [QuizController::class, 'generaDomande'])
    ->middleware('throttle:5,1')
    ->name('quiz.genera');
