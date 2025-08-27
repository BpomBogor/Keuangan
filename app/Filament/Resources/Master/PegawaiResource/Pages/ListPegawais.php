<?php

namespace App\Filament\Resources\Master\PegawaiResource\Pages;

use App\Filament\Resources\Master\PegawaiResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPegawais extends ListRecords
{
    protected static string $resource = PegawaiResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Pegawai')
                ->icon('heroicon-m-plus-circle')
                ->color('primary'),
        ];
    }

    public function getTabs(): array
    {
        return [
            null => ListRecords\Tab::make('All'),
            'PNS' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status_pegawai', '1')),
            'CPNS' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status_pegawai', '2')),
            'PPPK' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status_pegawai', '3')),
            'PPNPN' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status_pegawai', '4')),
        ];
    }
}
