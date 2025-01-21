<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\DifficultyController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::prefix('email')->group(function () {
	Route::controller(EmailController::class)->group(function () {
		Route::get('/verify/{id}/{hash}', 'verify')
			->middleware(['auth:sanctum'])->name('verification.verify');

		Route::post('/verification-notification', 'send')
			->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');
	});
});

Route::middleware('auth:sanctum')->group(function () {
	Route::get('/user', [AuthController::class, 'user'])->name('user');
	Route::post('/submit-quiz', [QuizController::class, 'submit'])->middleware('verified')->name('submit');
});

Route::controller(AuthController::class)->group(function () {
	Route::post('/register', 'register')->name('register');
	Route::post('/login', 'login')->name('login');
	Route::post('/logout', 'logout')->name('logout');
	Route::post('/forgot-password', 'sendResetLink')->name('password.request');
	Route::post('/reset-password', 'resetPassword')->name('password.reset');
});

Route::controller(QuizController::class)->prefix('quizzes')->group(function () {
	Route::get('/', 'index')->name('quizzes');
	Route::get('/{quiz}', 'show')->name('quiz');
});

Route::get('/difficulties', [DifficultyController::class, 'index'])->name('difficulties');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories');

Route::get('/config', [ConfigController::class, 'show'])->name('config');
