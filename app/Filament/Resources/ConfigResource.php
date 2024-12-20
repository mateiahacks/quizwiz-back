<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConfigResource\Pages;
use App\Models\Config;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConfigResource extends Resource
{
	protected static ?string $model = Config::class;

	protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

	public static function form(Form $form): Form
	{
		return $form
			->schema(Config::getForm());
	}

	public static function table(Table $table): Table
	{
		return $table
			->columns([
				Tables\Columns\TextColumn::make('email'),
				Tables\Columns\TextColumn::make('phone'),
				Tables\Columns\TextColumn::make('facebook'),
				Tables\Columns\TextColumn::make('linkedin'),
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
			'index'  => Pages\ListConfigs::route('/'),
			'create' => Pages\CreateConfig::route('/create'),
			'edit'   => Pages\EditConfig::route('/{record}/edit'),
		];
	}
}
