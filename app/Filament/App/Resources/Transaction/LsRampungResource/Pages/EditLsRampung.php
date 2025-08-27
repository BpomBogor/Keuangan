<?php

namespace App\Filament\App\Resources\Transaction\LsRampungResource\Pages;

use App\Filament\App\Resources\Transaction\LsRampungResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLsRampung extends EditRecord
{
    protected static string $resource = LsRampungResource::class;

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
