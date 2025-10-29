<?php

namespace App\Filament\Resources\ButtonClickResource\Pages;

use App\Filament\Resources\ButtonClickResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListButtonClicks extends ListRecords
{
    protected static string $resource = ButtonClickResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
