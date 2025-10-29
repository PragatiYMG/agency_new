<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgencyClaimResource\Pages;
use App\Filament\Resources\AgencyClaimResource\RelationManagers;
use App\Models\AgencyClaim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AgencyClaimResource extends Resource
{
    protected static ?string $model = AgencyClaim::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('agency_id')
                    ->relationship('agency', 'name')
                    ->required(),
                Forms\Components\TextInput::make('claimant_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('claimant_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('claimant_phone')
                    ->tel()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('claimant_position')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('message')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('status')
                    ->required(),
                Forms\Components\Textarea::make('admin_notes')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('agency.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('claimant_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('claimant_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('claimant_phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('claimant_position')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status'),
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
            'index' => Pages\ListAgencyClaims::route('/'),
            'create' => Pages\CreateAgencyClaim::route('/create'),
            'edit' => Pages\EditAgencyClaim::route('/{record}/edit'),
        ];
    }
}
