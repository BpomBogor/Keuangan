<?php

namespace App\Filament\Resources\Master\PpkResource\Pages;

use App\Filament\Resources\Master\PpkResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPpks extends ListRecords
{
    protected static string $resource = PpkResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah PPK')
                ->icon('heroicon-m-plus-circle'),
        ];
    }
}
