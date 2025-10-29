<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgencyReportResource\Pages;
use App\Filament\Resources\AgencyReportResource\RelationManagers;
use App\Models\AgencyReport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AgencyReportResource extends Resource
{
    protected static ?string $model = AgencyReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('agency_id')
                    ->relationship('agency', 'name')
                    ->required(),
                Forms\Components\TextInput::make('reporter_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('reporter_email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('report_type')
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('status')
                    ->required(),
                Forms\Components\Textarea::make('admin_response')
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
                Tables\Columns\TextColumn::make('reporter_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('reporter_email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('report_type'),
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
            'index' => Pages\ListAgencyReports::route('/'),
            'create' => Pages\CreateAgencyReport::route('/create'),
            'edit' => Pages\EditAgencyReport::route('/{record}/edit'),
        ];
    }
}
