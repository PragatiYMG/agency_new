<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgencyResource\Pages;
use App\Models\Agency;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class AgencyResource extends Resource
{
    protected static ?string $model = Agency::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Textarea::make('description'),
            Forms\Components\Select::make('industry_id')->relationship('industry', 'name'),
            Forms\Components\Select::make('location_id')->relationship('location', 'city'),
            Forms\Components\FileUpload::make('logo_path')->image(),
            Forms\Components\Toggle::make('is_approved'),
            Forms\Components\TextInput::make('founded_year')->numeric(),
            Forms\Components\TextInput::make('company_size'),
            Forms\Components\Textarea::make('services_offered'),
            Forms\Components\TagsInput::make('service_categories')->placeholder('e.g., Web Development, Mobile Apps'),
            Forms\Components\TagsInput::make('tech_capabilities')->placeholder('e.g., React, Node.js, Python'),
            Forms\Components\TagsInput::make('industry_capabilities')->placeholder('e.g., Healthcare, Finance'),
            Forms\Components\TagsInput::make('tech_stack')->placeholder('e.g., AWS, Docker, MongoDB'),
            Forms\Components\TagsInput::make('business_functions')->placeholder('e.g., CRM, ERP, Analytics'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('industry.name'),
                Tables\Columns\TextColumn::make('location.city'),
                Tables\Columns\IconColumn::make('is_approved')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved'),
                Tables\Filters\SelectFilter::make('industry_id')
                    ->relationship('industry', 'name')
                    ->label('Industry')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('location_id')
                    ->relationship('location', 'city')
                    ->label('Location')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('company_size')
                    ->options([
                        '10-20' => '10-20',
                        '20-50' => '20-50',
                        '50-100' => '50-100',
                        '100-200' => '100-200',
                        '200+' => '200+',
                    ])
                    ->label('Company Size'),
                Tables\Filters\Filter::make('founded_year')
                    ->form([
                        Forms\Components\TextInput::make('from')->numeric()->label('From Year'),
                        Forms\Components\TextInput::make('to')->numeric()->label('To Year'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q, $year) => $q->where('founded_year', '>=', $year))
                            ->when($data['to'], fn($q, $year) => $q->where('founded_year', '<=', $year));
                    }),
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
            'index' => Pages\ListAgencies::route('/'),
            'create' => Pages\CreateAgency::route('/create'),
            'edit' => Pages\EditAgency::route('/{record}/edit'),
        ];
    }
}
