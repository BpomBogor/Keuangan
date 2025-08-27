<?php

namespace App\Filament\Resources\Master\PjbKeuanganResource\Pages;

use App\Filament\Resources\Master\PjbKeuanganResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePjbKeuangan extends CreateRecord
{
    protected static string $resource = PjbKeuanganResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
