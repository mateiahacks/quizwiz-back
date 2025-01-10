<?php

namespace App\Models;

use Filament\Forms\Components\ColorPicker;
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

	protected $hidden = [
		'created_at',
		'updated_at',
	];

	public static function getForm()
	{
		return [
			TextInput::make('name')
				->label('Difficulty Name')
				->required(),

			ColorPicker::make('bg_color')
				->label('Background Color')
				->default('#FFFFFF'),

			ColorPicker::make('text_color')
				->label('Text Color')
				->default('#000000'),
		];
	}

	public function quizzes(): HasMany
	{
		return $this->hasMany(Quiz::class);
	}
}
