<?php

namespace App\Filament\Resources\QuestionResource\RelationManagers;

use App\Models\Answer;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AnswersRelationManager extends RelationManager
{
	protected static string $relationship = 'answers';

	public function isReadOnly(): bool
	{
		return false;
	}

	public function form(Form $form): Form
	{
		return $form
			->columns(1)
			->schema(Answer::getForm($this->getOwnerRecord()->id));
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
				Tables\Actions\DeleteAction::make(),
			])
			->bulkActions([
				Tables\Actions\BulkActionGroup::make([
					Tables\Actions\DeleteBulkAction::make(),
				]),
			]);
	}
}
