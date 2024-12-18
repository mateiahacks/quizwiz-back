<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DifficultyResource\Pages;
use App\Models\Difficulty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DifficultyResource extends Resource
{
	protected static ?string $model = Difficulty::class;

	protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

	public static function form(Form $form): Form
	{
		return $form
			->schema(Difficulty::getForm());
	}

	public static function table(Table $table): Table
	{
		return $table
			->columns([
				Tables\Columns\TextColumn::make('name')
					->label('Difficulty Name'),

				Tables\Columns\ColorColumn::make('bg_color')
					->label('Background Color'),

				Tables\Columns\ColorColumn::make('text_color')
					->label('Text Color'),

				Tables\Columns\TextColumn::make('name'),
			])
			->filters([
			])
			->actions([
				Tables\Actions\EditAction::make(),
			])
			->bulkActions([
				Tables\Actions\BulkActionGroup::make([
					Tables\Actions\DeleteBulkAction::make(),
				]),
			]);
	}

	public static function getRelations(): array
	{
		return [
		];
	}

	public static function getPages(): array
	{
		return [
			'index'  => Pages\ListDifficulties::route('/'),
			'create' => Pages\CreateDifficulty::route('/create'),
			'edit'   => Pages\EditDifficulty::route('/{record}/edit'),
		];
	}
}
