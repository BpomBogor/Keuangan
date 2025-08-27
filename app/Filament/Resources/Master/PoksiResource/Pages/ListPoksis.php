<?php

namespace App\Filament\Resources\Master\PoksiResource\Pages;

use App\Filament\Resources\Master\PoksiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPoksis extends ListRecords
{
    protected static string $resource = PoksiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
