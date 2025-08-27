<?php

namespace App\Filament\App\Resources\Surtug\SurtugEksternalResource\Widgets;

use App\Filament\App\Resources\Surtug\SurtugEksternalResource\Pages\ListSurtugEksternals;
use App\Models\Surtug\Surtug;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class SurtugEksternalStats extends BaseWidget
{
    use InteractsWithPageTable;

    protected static ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListSurtugEksternals::class;
    }

    protected function getStats(): array
    {
        $orderData = Trend::model(Surtug::class)
            ->between(
                start: now()->subYear(),
                end: now(),
            )
            ->perMonth()
            ->count();

        return [
            Stat::make('Jumlah Surat Tugas', $this->getPageTableQuery()->count() . ' Berkas')
                ->chart(
                    $orderData
                        ->map(fn (TrendValue $value) => $value->aggregate)
                        ->toArray()
                ),
        ];
    }
}
