<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizResource\Pages;
use App\Filament\Resources\QuizResource\RelationManagers\CategoriesRelationManager;
use App\Filament\Resources\QuizResource\RelationManagers\QuestionsRelationManager;
use App\Filament\Resources\QuizResource\RelationManagers\UsersRelationManager;
use App\Models\Quiz;
use Filament\Forms\Form;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuizResource extends Resource
{
	protected static ?string $model = Quiz::class;

	protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

	public static function form(Form $form): Form
	{
		return $form
			->schema(Quiz::getForm());
	}

	public static function table(Table $table): Table
	{
		return $table
			->columns([
				Tables\Columns\TextColumn::make('title')
					->searchable(),
				Tables\Columns\ImageColumn::make('image'),
				Tables\Columns\TextColumn::make('difficulty_level')
					->searchable(),
				Tables\Columns\TextColumn::make('total_time')
					->numeric()
					->sortable(),
				Tables\Columns\TextColumn::make('total_users')
					->numeric()
					->sortable(),
				Tables\Columns\TextColumn::make('instructions')
					->limit(20)
					->searchable(),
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
				Section::make('Quiz')
				->columns(2)
				->schema([
					Group::make()
					->schema([
						ImageEntry::make('image'),
						TextEntry::make('instructions'),
					]),
					Group::make()
					->schema([
						TextEntry::make('title'),
						TextEntry::make('difficulty_level'),
						TextEntry::make('total_time'),
					]),
				]),
			]);
	}

	public static function getRelations(): array
	{
		return [
			CategoriesRelationManager::class,
			QuestionsRelationManager::class,
			UsersRelationManager::class,
		];
	}

	public static function getPages(): array
	{
		return [
			'index'  => Pages\ListQuizzes::route('/'),
			'create' => Pages\CreateQuiz::route('/create'),
			'edit'   => Pages\EditQuiz::route('/{record}/edit'),
			'view'   => Pages\ViewQuiz::route('/{record}'),
		];
	}
}
