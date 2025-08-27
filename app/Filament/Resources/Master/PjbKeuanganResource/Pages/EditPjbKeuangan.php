<?php

namespace App\Filament\Resources\Master\PjbKeuanganResource\Pages;

use App\Filament\Resources\Master\PjbKeuanganResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPjbKeuangan extends EditRecord
{
    protected static string $resource = PjbKeuanganResource::class;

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
