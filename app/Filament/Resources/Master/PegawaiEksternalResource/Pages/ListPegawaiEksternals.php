<?php

namespace App\Filament\Resources\Master\PegawaiEksternalResource\Pages;

use App\Filament\Resources\Master\PegawaiEksternalResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPegawaiEksternals extends ListRecords
{
    protected static string $resource = PegawaiEksternalResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Data')
                ->icon('heroicon-m-plus-circle')
                ->color('primary'),
        ];
    }
}
