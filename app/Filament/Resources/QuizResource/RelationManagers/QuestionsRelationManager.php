<?php

namespace App\Filament\Resources\QuizResource\RelationManagers;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
				TextInput::make('content')
					->required()
					->maxLength(255),
				TextInput::make('points')
				->required()
				->numeric(),
				Repeater::make('answers')
					->relationship('answers')
					->label('Answers')
					->schema([
						TextInput::make('content')
							->label('Answer Text')
							->required(),

						Toggle::make('is_correct')
							->label('Correct Answer?'),
					])
					->columnSpan('full'),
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
