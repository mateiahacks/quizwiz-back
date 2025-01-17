<?php

namespace App\Models;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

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

	public function difficulty(): BelongsTo
	{
		return $this->belongsTo(Difficulty::class);
	}

	public function scopeFilterByCategory(Builder $query, ...$categoryIds): Builder
	{
		return $query->whereHas('categories', function (Builder $q) use ($categoryIds) {
			$q->whereIn('categories.id', (array) $categoryIds);
		});
	}

	public function scopeCompletedByMe(Builder $query, $flag): Builder
	{
		if (!$flag) {
			return $query;
		}
		return $query->whereHas('users', function (Builder $q) {
			$q->where('users.id', Auth::id());
		});
	}

	public function scopeNotCompletedByMe(Builder $query, $flag): Builder
	{
		if (!$flag) {
			return $query;
		}
		return $query->whereDoesntHave('users', function ($query) {
			$query->where('user_id', Auth::id());
		});
	}

	public static function getForm(): array
	{
		return [
			TextInput::make('title')
				->required()
				->maxLength(255),
			FileUpload::make('image')
				->image(),
			Select::make('difficulty_id')
				->label('Difficulty')
				->relationship('difficulty', 'name'),
			TextInput::make('total_time')
				->label('Total time in seconds')
				->required()
				->numeric(),
			Textarea::make('description')
				->required(),
			Textarea::make('instructions')
				->required(),
		];
	}
}
