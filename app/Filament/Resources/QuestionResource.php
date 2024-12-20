<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Pages;
use App\Filament\Resources\QuestionResource\RelationManagers\AnswersRelationManager;
use App\Models\Question;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionResource extends Resource
{
	protected static ?string $model = Question::class;

	protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

	public static function form(Form $form): Form
	{
		return $form
			->schema(Question::getForm());
	}

	public static function table(Table $table): Table
	{
		return $table
			->columns([
				Tables\Columns\TextColumn::make('quiz.title')
					->numeric()
					->sortable(),
				Tables\Columns\TextColumn::make('content')
					->searchable(),
				Tables\Columns\TextColumn::make('points')
					->numeric()
					->sortable(),
				Tables\Columns\TextColumn::make('created_at')
					->dateTime()
					->sortable()
					->toggleable(isToggledHiddenByDefault: true),
				Tables\Columns\TextColumn::make('updated_at')
					->dateTime()
					->sortable()
					->toggleable(isToggledHiddenByDefault: true),
			])
			->filters([
			])
			->actions([
				Tables\Actions\EditAction::make(),
				Tables\Actions\ViewAction::make(),
			])
			->bulkActions([
				Tables\Actions\BulkActionGroup::make([
					Tables\Actions\DeleteBulkAction::make(),
				]),
			]);
	}

	public static function infoList(Infolist $infoList): InfoList
	{
		return $infoList
			->schema([
				Section::make('Question')
				->columns(2)
				->schema([
					TextEntry::make('quiz.title'),
					TextEntry::make('content')
						->label('Question'),
					TextEntry::make('points'),
				]),
			]);
	}

	public static function getRelations(): array
	{
		return [
			AnswersRelationManager::class,
		];
	}

	public static function getPages(): array
	{
		return [
			'index'  => Pages\ListQuestions::route('/'),
			'create' => Pages\CreateQuestion::route('/create'),
			'edit'   => Pages\EditQuestion::route('/{record}/edit'),
			'view'   => Pages\ViewQuestion::route('/{record}'),
		];
	}
}
