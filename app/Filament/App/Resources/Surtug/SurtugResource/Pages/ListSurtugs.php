<?php

namespace App\Filament\App\Resources\Surtug\SurtugResource\Pages;

use App\Filament\App\Resources\Surtug\SurtugResource;
use Filament\Pages\Actions;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\ListRecords;

class ListSurtugs extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = SurtugResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buat Surat Tugas')
                ->icon('heroicon-m-plus-circle')
                ->color('info'),
        ];
    }

    public function getTitle(): string | Htmlable
    {
        return __('Surat Tugas Internal');
    }

    protected function getHeaderWidgets(): array
    {
        return SurtugResource::getWidgets();
    }

    // public function getTabs(): array
    // {
    //     return [
    //         null => ListRecords\Tab::make('All'),
    //         'new' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status', 'new')),
    //         'processing' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status', 'processing')),
    //         'shipped' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status', 'shipped')),
    //         'delivered' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status', 'delivered')),
    //         'cancelled' => ListRecords\Tab::make()->query(fn ($query) => $query->where('status', 'cancelled')),
    //     ];
    // }
}
