<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Api\GameApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlayController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('play.join');
    }

    return redirect()->route('login');
});

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('quizzes', QuizController::class)->except(['show']);

    Route::get('/quizzes/{quiz}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/quizzes/{quiz}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('/quizzes/{quiz}/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/quizzes/{quiz}/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/quizzes/{quiz}/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    Route::post('/game/create/{quiz}', [GameController::class, 'create'])->name('game.create');
    Route::get('/game/{session}/lobby', [GameController::class, 'lobby'])->name('game.lobby');
    Route::get('/game/{session}/projector', [GameController::class, 'projector'])->name('game.projector');
    Route::post('/game/{session}/start', [GameController::class, 'start'])->name('game.start');
    Route::post('/game/{session}/next', [GameController::class, 'nextQuestion'])->name('game.next');
    Route::post('/game/{session}/end', [GameController::class, 'end'])->name('game.end');
    Route::get('/game/{session}/results', [GameController::class, 'results'])->name('game.results');
});

// Student Play
Route::middleware('auth')->group(function () {
    Route::get('/play', [PlayController::class, 'joinForm'])->name('play.join');
    Route::post('/play/join', [PlayController::class, 'join'])->name('play.join.submit');
    Route::get('/play/{session}', [PlayController::class, 'game'])->name('play.game');
});

// API (JSON - for polling)
Route::prefix('api/game')->middleware('auth')->group(function () {
    Route::get('/{session}/status', [GameApiController::class, 'status'])->name('api.game.status');
    Route::get('/{session}/players', [GameApiController::class, 'players'])->name('api.game.players');
    Route::get('/{session}/ranking', [GameApiController::class, 'ranking'])->name('api.game.ranking');
    Route::get('/{session}/answers-count', [GameApiController::class, 'answersCount'])->name('api.game.answers-count');
    Route::post('/{session}/answer', [GameApiController::class, 'submitAnswer'])->name('api.game.answer');
});
