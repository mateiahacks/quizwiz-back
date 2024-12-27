<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
	public function register(RegisterRequest $request): Response
	{
		$user = User::create($request->validated());

		Auth::login($user);

		event(new Registered($user));

		return response($user);
	}

	public function login(LoginRequest $request): JsonResponse
	{
		$credentials = $request->only('email', 'password');
		$remember = $request->get('remember');

		if (Auth::attempt($credentials, $remember)) {
			$request->session()->regenerate();
			return response()->json(Auth::user());
		}

		return response()->json(['message' => 'Invalid credentials'], 401);
	}

	public function logout(Request $request): JsonResponse
	{
		Auth::logout();
		$request->session()->invalidate();
		$request->session()->regenerate();

		return response()->json(['message' => 'Logged out']);
	}

	public function user(Request $request): JsonResponse
	{
		return response()->json($request->user());
	}
}
