<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SoftwareProductResource\Pages;
use App\Models\SoftwareProduct;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class SoftwareProductResource extends Resource
{
    protected static ?string $model = SoftwareProduct::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Software Products';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Textarea::make('description'),
            Forms\Components\Select::make('category_id')->relationship('category', 'name')->required(),
            Forms\Components\Select::make('subcategory_id')->relationship('subcategory', 'name'),
            Forms\Components\TextInput::make('vendor'),
            Forms\Components\TextInput::make('website')->url(),
            Forms\Components\TextInput::make('price')->numeric(),
            Forms\Components\TextInput::make('pricing_model')->placeholder('e.g., Monthly, Yearly, One-time'),
            Forms\Components\FileUpload::make('logo_path')->image(),
            Forms\Components\Toggle::make('is_featured'),
            Forms\Components\Toggle::make('is_active')->default(true),
            Forms\Components\KeyValue::make('features')->label('Features'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('category.name'),
                Tables\Columns\TextColumn::make('vendor')->searchable(),
                Tables\Columns\TextColumn::make('price')->money('USD'),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->boolean()->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_featured'),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSoftwareProducts::route('/'),
            'create' => Pages\CreateSoftwareProduct::route('/create'),
            'edit' => Pages\EditSoftwareProduct::route('/{record}/edit'),
        ];
    }
}
