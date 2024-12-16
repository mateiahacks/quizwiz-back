<?php

namespace App\Models;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
	use HasFactory;

	protected $casts = [
		'id'      => 'integer',
		'quiz_id' => 'integer',
	];

	public function quiz(): BelongsTo
	{
		return $this->belongsTo(Quiz::class);
	}

	public function answers(): HasMany
	{
		return $this->hasMany(Answer::class);
	}

	public static function getForm(): array
	{
		return [
			Select::make('quiz_id')
				->relationship('quiz', 'title')
				->required(),
			TextInput::make('content')
				->required()
				->maxLength(255),
			TextInput::make('points')
				->required()
				->numeric(),
		];
	}
}
