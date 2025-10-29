<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MatchResource\Pages;
use App\Models\AgencyMatch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MatchResource extends Resource
{
    protected static ?string $model = AgencyMatch::class;
    protected static ?string $navigationIcon = 'heroicon-o-link';
    protected static ?string $label = 'Matches';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('requirement_id')->relationship('requirement', 'title')->required(),
            Forms\Components\Select::make('agency_id')->relationship('agency', 'name')->required(),
            Forms\Components\Textarea::make('consultant_notes'),
            Forms\Components\Textarea::make('proposal'),
            Forms\Components\Select::make('status')->options([
                'pending' => 'Pending',
                'accepted' => 'Accepted',
                'rejected' => 'Rejected',
            ])->default('pending'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('requirement.title')->searchable(),
                Tables\Columns\TextColumn::make('agency.name')->searchable(),
                Tables\Columns\BadgeColumn::make('status')->colors([
                    'warning' => 'pending',
                    'success' => 'accepted',
                    'danger' => 'rejected',
                ]),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'accepted' => 'Accepted',
                    'rejected' => 'Rejected',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMatches::route('/'),
            'create' => Pages\CreateMatch::route('/create'),
            'edit' => Pages\EditMatch::route('/{record}/edit'),
        ];
    }
}
