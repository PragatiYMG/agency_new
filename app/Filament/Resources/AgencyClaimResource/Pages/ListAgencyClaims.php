<?php

namespace App\Filament\Resources\AgencyClaimResource\Pages;

use App\Filament\Resources\AgencyClaimResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAgencyClaims extends ListRecords
{
    protected static string $resource = AgencyClaimResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
