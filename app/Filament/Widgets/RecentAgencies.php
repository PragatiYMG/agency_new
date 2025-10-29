<?php

namespace App\Filament\Widgets;

use App\Models\Agency;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentAgencies extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Agency::query()->with(['industry', 'location'])->latest()->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('industry.name')->label('Industry'),
                Tables\Columns\TextColumn::make('location.city')->label('Location'),
                Tables\Columns\IconColumn::make('is_approved')->boolean()->label('Approved'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Registered'),
            ]);
    }

    protected function getTableHeading(): string
    {
        return 'Recent Agencies';
    }
}
