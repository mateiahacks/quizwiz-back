<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Route;

Route::prefix('email')->group(function () {
	Route::controller(EmailController::class)->group(function () {
		Route::get('/verify/{id}/{hash}', 'verify')
			->middleware(['auth:sanctum'])->name('verification.verify');

		Route::post('/verification-notification', 'send')
			->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');
	});
});

Route::post('/register', [AuthController::class, 'register'])->name('register');
