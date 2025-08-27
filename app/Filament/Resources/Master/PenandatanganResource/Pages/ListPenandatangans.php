<?php

namespace App\Filament\Resources\Master\PenandatanganResource\Pages;

use App\Filament\Resources\Master\PenandatanganResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenandatangans extends ListRecords
{
    protected static string $resource = PenandatanganResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Penandatangan')
                ->icon('heroicon-m-plus-circle'),
        ];
    }
}
