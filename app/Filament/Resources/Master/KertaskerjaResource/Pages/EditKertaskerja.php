<?php

namespace App\Filament\Resources\Master\KertaskerjaResource\Pages;

use App\Filament\Resources\Master\KertaskerjaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKertaskerja extends EditRecord
{
    protected static string $resource = KertaskerjaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
