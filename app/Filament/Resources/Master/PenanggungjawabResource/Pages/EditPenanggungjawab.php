<?php

namespace App\Filament\Resources\Master\PenanggungjawabResource\Pages;

use App\Filament\Resources\Master\PenanggungjawabResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPenanggungjawab extends EditRecord
{
    protected static string $resource = PenanggungjawabResource::class;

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
}
