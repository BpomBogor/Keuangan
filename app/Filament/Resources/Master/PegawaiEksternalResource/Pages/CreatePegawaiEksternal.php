<?php

namespace App\Filament\Resources\Master\PegawaiEksternalResource\Pages;

use App\Filament\Resources\Master\PegawaiEksternalResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePegawaiEksternal extends CreateRecord
{
    protected static string $resource = PegawaiEksternalResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
