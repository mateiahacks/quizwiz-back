<?php

namespace App\Models;

use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
	use HasFactory;

	public static function getForm()
	{
		return [
			TextInput::make('email'),
			TextInput::make('phone'),
			TextInput::make('facebook'),
			TextInput::make('linkedin'),
		];
	}

	protected $casts = [
		'id' => 'integer',
	];
}
