<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Models\Contracts\FilamentUser;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
	/** @use HasFactory<\Database\Factories\UserFactory> */
	use HasFactory;

	use Notifiable;

	protected $fillable = [
		'name',
		'email',
		'password',
	];

	protected $hidden = [
		'password',
		'remember_token',
		'created_at',
		'updated_at',
	];

	public function quizzes(): BelongsToMany
	{
		return $this->belongsToMany(Quiz::class);
	}

	public function canAccessPanel(\Filament\Panel $panel): bool
	{
		return $this->is_admin;
	}

	protected function casts(): array
	{
		return [
			'email_verified_at' => 'datetime',
			'password'          => 'hashed',
		];
	}

	public function sendPasswordResetNotification($token): void
	{
		$url = env('FRONTEND_URL') . "/reset-password?token={$token}&email={$this->email}";

		$this->notify(new ResetPassword($url));
	}
}
