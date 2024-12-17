<?php

namespace App\Filament\Resources\QuizResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class UsersRelationManager extends RelationManager
{
	protected static string $relationship = 'users';

	public function isReadOnly(): bool
	{
		return false;
	}

	public function form(Form $form): Form
	{
		return $form
			->schema([
				Forms\Components\TextInput::make('name')
					->required()
					->maxLength(255),
			]);
	}

	public function table(Table $table): Table
	{
		return $table
			->recordTitleAttribute('name')
			->columns([
				Tables\Columns\TextColumn::make('name'),
			])
			->filters([
			])
			->headerActions([
				Tables\Actions\AttachAction::make()
					->preloadRecordSelect()
					->after(function ($record, $data) {
						// Increment total_users count on the Quiz model
						$quiz = $this->getOwnerRecord();
						$quiz->increment('total_users');
					})
					->label('Attach Existing User'),
			])
			->actions([
				Tables\Actions\DetachAction::make()
				->after(function ($record, $data) {
					// Decrement total_users count on the Quiz model
					$quiz = $this->getOwnerRecord();
					$quiz->decrement('total_users');
				}),
			])
			->bulkActions([
				Tables\Actions\BulkActionGroup::make([
					Tables\Actions\DeleteBulkAction::make(),
				]),
			]);
	}
}
