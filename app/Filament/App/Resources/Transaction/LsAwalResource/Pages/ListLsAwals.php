<?php

namespace App\Filament\App\Resources\Transaction\LsAwalResource\Pages;

use App\Filament\App\Resources\Transaction\LsAwalResource;
use Filament\Pages\Actions;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\ListRecords;

class ListLsAwals extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = LsAwalResource::class;

    public function getTitle(): string | Htmlable
    {
        return __('Perjadin LS Awal');
    }

}
