<?php

namespace App\Filament\Resources\Master\PpkResource\Pages;

use App\Filament\Resources\Master\PpkResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePpk extends CreateRecord
{
    protected static string $resource = PpkResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
