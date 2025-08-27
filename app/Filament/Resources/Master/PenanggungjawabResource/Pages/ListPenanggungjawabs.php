<?php

namespace App\Filament\Resources\Master\PenanggungjawabResource\Pages;

use App\Filament\Resources\Master\PenanggungjawabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenanggungjawabs extends ListRecords
{
    protected static string $resource = PenanggungjawabResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Data')
                ->icon('heroicon-m-plus-circle'),
        ];
    }
}
