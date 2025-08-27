<?php

namespace App\Filament\App\Resources\Surtug\SurtugEksternalResource\Pages;

use App\Filament\App\Resources\Surtug\SurtugEksternalResource;
use Filament\Pages\Actions;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\ListRecords;

class ListSurtugEksternals extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = SurtugEksternalResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buat Surat Tugas')
                ->icon('heroicon-m-plus-circle')
                ->color('primary'),
        ];
    }

    public function getTitle(): string | Htmlable
    {
        return __('Surat Tugas Eksternal');
    }

    protected function getHeaderWidgets(): array
    {
        return SurtugEksternalResource::getWidgets();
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
