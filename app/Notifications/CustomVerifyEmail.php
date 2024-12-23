<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmail extends VerifyEmail
{
	public function toMail($notifiable)
	{
		$verificationUrl = $this->verificationUrl($notifiable);

		view('emails.verify-email', ['url' => $verificationUrl, 'user' => $notifiable])->render();

		return (new MailMessage)
			->view('emails.verify-email', ['url' => $verificationUrl, 'user' => $notifiable])
			->subject('Verify Your Email Address');
	}
}
