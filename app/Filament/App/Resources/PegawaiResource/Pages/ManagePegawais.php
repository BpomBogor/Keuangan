<?php

namespace App\Filament\App\Resources\PegawaiResource\Pages;

use App\Filament\App\Resources\PegawaiResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManagePegawais extends ManageRecords
{
    protected static string $resource = PegawaiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
    
}
