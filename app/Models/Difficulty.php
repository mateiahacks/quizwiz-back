<?php

namespace App\Models;

use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Difficulty extends Model
{
	use HasFactory;

	protected $casts = [
		'id'      => 'integer',
	];

	public static function getForm()
	{
		return [
			TextInput::make('name'),
		];
	}

	public function quizzes(): HasMany
	{
		return $this->hasMany(Quiz::class);
	}
}
