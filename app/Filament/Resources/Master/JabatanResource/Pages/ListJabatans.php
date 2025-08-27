<?php

namespace App\Filament\Resources\Master\JabatanResource\Pages;

use App\Filament\Resources\Master\JabatanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJabatans extends ListRecords
{
    protected static string $resource = JabatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \EightyNine\ExcelImport\ExcelImportAction::make()
                ->slideOver()
                ->color("primary"),
            Actions\CreateAction::make(),
        ];
    }
}
