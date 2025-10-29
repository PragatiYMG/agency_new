<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequirementResource\Pages;
use App\Models\Requirement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RequirementResource extends Resource
{
    protected static ?string $model = Requirement::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->required(),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\Textarea::make('description')->required(),
            Forms\Components\Select::make('industry_id')->relationship('industry', 'name'),
            Forms\Components\Select::make('location_id')->relationship('location', 'city'),
            Forms\Components\TextInput::make('budget')->numeric(),
            Forms\Components\TextInput::make('timeline'),
            Forms\Components\Select::make('status')->options([
                'open' => 'Open',
                'matched' => 'Matched',
                'closed' => 'Closed',
            ])->default('open'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('customer.name'),
                Tables\Columns\TextColumn::make('industry.name'),
                Tables\Columns\TextColumn::make('budget')->money('USD'),
                Tables\Columns\BadgeColumn::make('status')->colors([
                    'success' => 'open',
                    'warning' => 'matched',
                    'danger' => 'closed',
                ]),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'open' => 'Open',
                    'matched' => 'Matched',
                    'closed' => 'Closed',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRequirements::route('/'),
            'create' => Pages\CreateRequirement::route('/create'),
            'edit' => Pages\EditRequirement::route('/{record}/edit'),
        ];
    }
}
