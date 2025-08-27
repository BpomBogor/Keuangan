<?php

namespace App\Filament\Resources\Master\PjbKeuanganResource\Pages;

use App\Filament\Resources\Master\PjbKeuanganResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPjbKeuangans extends ListRecords
{
    protected static string $resource = PjbKeuanganResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Pejabat')
                ->icon('heroicon-m-plus-circle'),
        ];
    }
}
