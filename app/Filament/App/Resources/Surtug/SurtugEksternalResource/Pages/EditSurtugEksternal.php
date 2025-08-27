<?php

namespace App\Filament\App\Resources\Surtug\SurtugEksternalResource\Pages;

use App\Filament\App\Resources\Surtug\SurtugEksternalResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSurtugEksternal extends EditRecord
{
    protected static string $resource = SurtugEksternalResource::class;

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
