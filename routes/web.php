<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Route;

Route::prefix('email')->group(function () {
	Route::controller(EmailController::class)->group(function () {
		Route::get('/verify', 'index')
			->middleware('auth:sanctum')->name('verification.notice');

		Route::get('/verify/{id}/{hash}', 'verify')
			->middleware(['auth:sanctum', 'signed'])->name('verification.verify');

		Route::post('/verification-notification', 'notify')
			->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');
	});
});

Route::prefix('api')->group(function () {
	Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
