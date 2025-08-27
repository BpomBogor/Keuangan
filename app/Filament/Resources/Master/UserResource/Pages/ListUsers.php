<?php

namespace App\Filament\Resources\Master\UserResource\Pages;

use App\Filament\Resources\Master\UserResource;
use Filament\Actions;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Entri Pengguna')
                ->icon('heroicon-m-plus-circle')
                ->color('info'),
        ];
    }

    public function getTitle(): string | Htmlable
    {
        return __('Daftar Pengguna');
    }

}
