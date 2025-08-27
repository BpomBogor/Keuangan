<?php

namespace App\Filament\Resources\Master\PpkResource\Pages;

use App\Filament\Resources\Master\PpkResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPpk extends EditRecord
{
    protected static string $resource = PpkResource::class;

    protected function getActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Hapus Data')
                ->button()
                ->icon('heroicon-m-trash'),
            Actions\RestoreAction::make(),
            Actions\ForceDeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
