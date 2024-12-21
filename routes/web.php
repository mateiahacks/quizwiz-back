<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
	Route::post('/register', [AuthController::class, 'register'])->name('register');
});
