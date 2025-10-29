<?php

namespace App\Filament\Resources\AgencyReportResource\Pages;

use App\Filament\Resources\AgencyReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAgencyReport extends EditRecord
{
    protected static string $resource = AgencyReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
