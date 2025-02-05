<?php

namespace App\Models;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
	use HasFactory;

	protected $casts = [
		'id'          => 'integer',
		'question_id' => 'integer',
		'is_correct'  => 'boolean',
	];

	public function question(): BelongsTo
	{
		return $this->belongsTo(Question::class);
	}

	public static function getForm($id = null): array
	{
		return [
			Select::make('question_id')
				->hidden(function () use ($id) {
					return $id !== null;
				})
				->columnSpan(1)
				->relationship('question', 'content')
				->required(),
			TextInput::make('content')
				->required()
				->maxLength(255),
			Toggle::make('is_correct')
				->default(false),
		];
	}
}
