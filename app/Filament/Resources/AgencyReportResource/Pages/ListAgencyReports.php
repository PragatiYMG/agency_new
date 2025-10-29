<?php

namespace App\Filament\Resources\AgencyReportResource\Pages;

use App\Filament\Resources\AgencyReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAgencyReports extends ListRecords
{
    protected static string $resource = AgencyReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
