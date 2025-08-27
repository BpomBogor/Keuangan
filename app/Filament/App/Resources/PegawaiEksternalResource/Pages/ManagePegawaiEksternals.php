<?php

namespace App\Filament\App\Resources\PegawaiEksternalResource\Pages;

use App\Filament\App\Resources\PegawaiEksternalResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManagePegawaiEksternals extends ManageRecords
{
    protected static string $resource = PegawaiEksternalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
    
}
