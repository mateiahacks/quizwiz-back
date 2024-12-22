<?php

use App\Http\Controllers\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('email')->group(function () {
	Route::get('/verify', function () {
		return view('auth.verify-email');
	})->middleware('auth')->name('verification.notice');

	Route::get('/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
		$request->fulfill();

		return redirect(env('FRONTEND_URL') . '/login');
	})->middleware(['auth', 'signed'])->name('verification.verify');

	Route::post('/verification-notification', function (Request $request) {
		$request->user()->sendEmailVerificationNotification();

		return back()->with('message', 'Verification link sent!');
	})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
});

Route::prefix('api')->group(function () {
	Route::post('/register', [AuthController::class, 'register'])->name('register');
});
