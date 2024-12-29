<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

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

	public function sendResetLink(Request $request): JsonResponse
	{
		$request->validate(['email' => 'required|email|exists:users,email']);

		$status = Password::sendResetLink(
			$request->only('email')
		);

		return $status === Password::RESET_LINK_SENT
			? response()->json(['message' => __($status)])
			: response()->json(['message' => __($status)], 400);
	}

	public function resetPassword(ResetPasswordRequest $request)
	{
		$status = Password::reset(
			$request->only('email', 'password', 'password_confirmation', 'token'),
			function ($user) use ($request) {
				$user->forceFill([
					'password'       => Hash::make($request->password),
					'remember_token' => Str::random(60),
				])->save();
				event(new PasswordReset($user));
			}
		);

		return $status === Password::PASSWORD_RESET
			? response()->json(['message' => __($status)])
			: response()->json(['message' => __($status)], 400);
	}

	public function user(Request $request): JsonResponse
	{
		return response()->json($request->user());
	}
}
