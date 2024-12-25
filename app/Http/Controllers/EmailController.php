<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailController extends Controller
{
	public function verify(EmailVerificationRequest $request): JsonResponse
	{
		$request->fulfill();

		$request->session()->regenerate();

		return response()->json(['message' => 'Success']);
	}

	public function send(Request $request): RedirectResponse
	{
		$request->user()->sendEmailVerificationNotification();

		return back()->with('message', 'Verification link sent!');
	}
}
