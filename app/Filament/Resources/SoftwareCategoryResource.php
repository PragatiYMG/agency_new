<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SoftwareCategoryResource\Pages;
use App\Models\SoftwareCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SoftwareCategoryResource extends Resource
{
    protected static ?string $model = SoftwareCategory::class;
    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'Software Products';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->unique(),
            Forms\Components\Textarea::make('description'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('subcategories_count')->counts('subcategories')->label('Subcategories'),
                Tables\Columns\TextColumn::make('products_count')->counts('products')->label('Products'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSoftwareCategories::route('/'),
            'create' => Pages\CreateSoftwareCategory::route('/create'),
            'edit' => Pages\EditSoftwareCategory::route('/{record}/edit'),
        ];
    }
}
