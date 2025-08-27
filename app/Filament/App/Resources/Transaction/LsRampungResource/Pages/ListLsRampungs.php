<?php

namespace App\Filament\App\Resources\Transaction\LsRampungResource\Pages;

use App\Filament\App\Resources\Transaction\LsRampungResource;
use Filament\Pages\Actions;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\ListRecords;

class ListLsRampungs extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = LsRampungResource::class;

    public function getTitle(): string | Htmlable
    {
        return __('Perjadin LS Rampung');
    }

}
