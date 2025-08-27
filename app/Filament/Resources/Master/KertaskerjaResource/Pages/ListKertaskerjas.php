<?php

namespace App\Filament\Resources\Master\KertaskerjaResource\Pages;

use App\Imports\KertaskerjaImport;
use App\Filament\Resources\Master\KertaskerjaResource;
use App\Filament\Imports\KertaskerjaImporter;
use Filament\Actions;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\ListRecords;

class ListKertaskerjas extends ListRecords
{
    protected static string $resource = KertaskerjaResource::class;

    protected function getActions(): array
    {
        return [
            \EightyNine\ExcelImport\ExcelImportAction::make()
                ->color("warning")
                ->use(KertaskerjaImport::class),
            // Actions\ImportAction::make()
            //     ->importer(KertaskerjaImporter::class)
            //     ->label('Unggah Data')
            //     ->icon('heroicon-m-arrow-up-tray')
            //     ->color('warning'),
            Actions\CreateAction::make(),
        ];
    }

    public $file = '';

    public function save() {
        if($this->file != '') {
            Excel::import(new KertaskerjaImport, $this->file);
        }
    }
    
    // public function getTitle(): string | Htmlable
    // {
    //     return __('Kertas Kerja | POK');
    // }
}
