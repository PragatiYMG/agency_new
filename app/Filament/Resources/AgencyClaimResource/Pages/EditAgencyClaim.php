<?php

namespace App\Filament\Resources\AgencyClaimResource\Pages;

use App\Filament\Resources\AgencyClaimResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAgencyClaim extends EditRecord
{
    protected static string $resource = AgencyClaimResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
