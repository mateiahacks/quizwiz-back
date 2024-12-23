<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailController extends Controller
{
	public function index(): View
	{
		return view('auth.verify-email');
	}

	public function verify(EmailVerificationRequest $request): RedirectResponse
	{
		$request->fulfill();
		return redirect(env('FRONTEND_URL') . '/login');
	}

	public function notify(Request $request): RedirectResponse
	{
		$request->user()->sendEmailVerificationNotification();

		return back()->with('message', 'Verification link sent!');
	}
}
