<?php

namespace App\Models;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
	use HasFactory;

	protected $casts = [
		'id' => 'integer',
	];

	public function categories(): BelongsToMany
	{
		return $this->belongsToMany(Category::class);
	}

	public function users(): BelongsToMany
	{
		return $this->belongsToMany(User::class);
	}

	public function questions(): HasMany
	{
		return $this->hasMany(Question::class);
	}

	public static function getForm(): array
	{
		return [
			TextInput::make('title')
				->required()
				->maxLength(255),
			FileUpload::make('image')
				->image(),
			TextInput::make('difficulty_level')
				->required()
				->maxLength(255),
			TextInput::make('total_time')
				->label('Total time in seconds')
				->required()
				->numeric(),
			Textarea::make('instructions')
				->required()
				->maxLength(255),
		];
	}
}
