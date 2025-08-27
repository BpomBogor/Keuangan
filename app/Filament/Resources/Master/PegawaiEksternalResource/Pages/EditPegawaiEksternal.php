<?php

namespace App\Filament\Resources\Master\PegawaiEksternalResource\Pages;

use App\Filament\Resources\Master\PegawaiEksternalResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPegawaiEksternal extends EditRecord
{
    protected static string $resource = PegawaiEksternalResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
            Actions\ForceDeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
