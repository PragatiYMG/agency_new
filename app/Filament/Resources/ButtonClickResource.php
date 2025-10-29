<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ButtonClickResource\Pages;
use App\Filament\Resources\ButtonClickResource\RelationManagers;
use App\Models\ButtonClick;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ButtonClickResource extends Resource
{
    protected static ?string $model = ButtonClick::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('button_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('button_type')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('page_url')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('entity_id')
                    ->numeric()
                    ->default(null),
                Forms\Components\TextInput::make('ip_address')
                    ->maxLength(255)
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('button_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('button_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('page_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('entity_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ip_address')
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
                //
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListButtonClicks::route('/'),
            'create' => Pages\CreateButtonClick::route('/create'),
            'edit' => Pages\EditButtonClick::route('/{record}/edit'),
        ];
    }
}
