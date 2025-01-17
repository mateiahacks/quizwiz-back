<?php

namespace App\Filament\Resources\QuizResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
	protected static string $relationship = 'questions';

	public function isReadOnly(): bool
	{
		return false;
	}

	public function form(Form $form): Form
	{
		return $form
			->schema([
				Forms\Components\TextInput::make('content')
					->required()
					->maxLength(255),
				Forms\Components\TextInput::make('points')
				->required()
				->numeric(),
			]);
	}

	public function table(Table $table): Table
	{
		return $table
			->recordTitleAttribute('content')
			->columns([
				Tables\Columns\TextColumn::make('content'),
			])
			->filters([
			])
			->headerActions([
				Tables\Actions\CreateAction::make(),
			])
			->actions([
				Tables\Actions\EditAction::make(),
				Tables\Actions\DetachAction::make(),
			])
			->bulkActions([
				Tables\Actions\BulkActionGroup::make([
					Tables\Actions\DeleteBulkAction::make(),
				]),
			]);
	}
}
