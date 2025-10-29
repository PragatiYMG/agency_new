<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionPlanResource\Pages;
use App\Models\SubscriptionPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SubscriptionPlanResource extends Resource
{
    protected static ?string $model = SubscriptionPlan::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'System';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Forms\Components\Textarea::make('description'),
            Forms\Components\TextInput::make('price')->numeric()->required(),
            Forms\Components\Select::make('billing_cycle')->options(['monthly' => 'Monthly', 'yearly' => 'Yearly'])->required(),
            Forms\Components\TextInput::make('profile_views_limit')->numeric()->default(0)->helperText('0 = unlimited'),
            Forms\Components\TextInput::make('projects_limit')->numeric()->default(0)->helperText('0 = unlimited'),
            Forms\Components\TextInput::make('portfolio_items_limit')->numeric()->default(0),
            Forms\Components\TextInput::make('team_members_limit')->numeric()->default(0),
            Forms\Components\Toggle::make('featured_listing'),
            Forms\Components\Toggle::make('priority_support'),
            Forms\Components\Toggle::make('analytics_access'),
            Forms\Components\Toggle::make('api_access'),
            Forms\Components\Toggle::make('custom_branding'),
            Forms\Components\Toggle::make('verified_badge'),
            Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('price')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('billing_cycle')->badge(),
                Tables\Columns\IconColumn::make('featured_listing')->boolean(),
                Tables\Columns\IconColumn::make('verified_badge')->boolean(),
                Tables\Columns\TextColumn::make('agencies_count')->counts('agencies')->label('Active Agencies'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Enabled'),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('enable')
                        ->label('Enable Selected')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('disable')
                        ->label('Disable Selected')
                        ->icon('heroicon-o-x-circle')
                        ->action(fn ($records) => $records->each->update(['is_active' => false]))
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscriptionPlans::route('/'),
            'create' => Pages\CreateSubscriptionPlan::route('/create'),
            'edit' => Pages\EditSubscriptionPlan::route('/{record}/edit'),
        ];
    }
}
