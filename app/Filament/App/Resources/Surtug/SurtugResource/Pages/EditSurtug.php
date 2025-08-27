<?php

namespace App\Filament\App\Resources\Surtug\SurtugResource\Pages;

use App\Filament\App\Resources\Surtug\SurtugResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSurtug extends EditRecord
{
    protected static string $resource = SurtugResource::class;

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
