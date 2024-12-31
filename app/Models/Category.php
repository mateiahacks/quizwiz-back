<?php

namespace App\Models;

use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
	use HasFactory;

	protected $hidden = [
		'created_at',
		'updated_at',
	];

	protected $casts = [
		'id' => 'integer',
	];

	public function quizzes(): BelongsToMany
	{
		return $this->belongsToMany(Quiz::class);
	}

	public static function getForm(): array
	{
		return [
			TextInput::make('name')
				->required()
				->maxLength(255),
		];
	}
}
