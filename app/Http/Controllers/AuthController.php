<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class AuthController extends Controller
{
	public function index(): RedirectResponse
	{
		return redirect(env('FRONTEND_URL') . '/login');
	}

	public function register(RegisterRequest $request): Response
	{
		$user = User::create($request->validated());

		event(new Registered($user));

		return response($user);
	}
}
