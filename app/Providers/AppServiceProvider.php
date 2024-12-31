<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
	/**
	 * Register any application services.
	 */
	public function register(): void
	{
	}

	/**
	 * Bootstrap any application services.
	 */
	public function boot(): void
	{
		Model::unguard();

		VerifyEmail::toMailUsing(function (object $notifiable, string $url): MailMessage {
			return (new MailMessage)
				->subject('Verify Email Address')
				->line('Click the button below to verify your email address.')
				->action('Verify Email Address', $url)
				->view('vendor.mail.html.layout', ['user' => $notifiable, 'url' => $url]);
		});

		VerifyEmail::createUrlUsing(function ($notifiable) {
			$signedUrl = URL::temporarySignedRoute(
				'verification.verify',
				now()->addMinutes(env('VERIFICATION_EXPIRE_TIME', 120)),
				[
					'id'   => $notifiable->getKey(),
					'hash' => sha1($notifiable->getEmailForVerification()),
				]
			);
			return env('FRONTEND_URL') . '/verify?url=' . urlencode($signedUrl);
		});

		ResetPassword::toMailUsing(function (object $notifiable, string $url): MailMessage {
			return (new MailMessage)
				->subject('Verify Email Address')
				->line('Click the button below to verify your email address.')
				->action('Verify Email Address', $url)
				->view('vendor.mail.html.layout', ['user' => $notifiable, 'url' => $url]);
		});
	}
}
