<?php

namespace App\Filament\Resources\ButtonClickResource\Pages;

use App\Filament\Resources\ButtonClickResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditButtonClick extends EditRecord
{
    protected static string $resource = ButtonClickResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
