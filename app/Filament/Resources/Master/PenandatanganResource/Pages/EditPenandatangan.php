<?php

namespace App\Filament\Resources\Master\PenandatanganResource\Pages;

use App\Filament\Resources\Master\PenandatanganResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPenandatangan extends EditRecord
{
    protected static string $resource = PenandatanganResource::class;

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
