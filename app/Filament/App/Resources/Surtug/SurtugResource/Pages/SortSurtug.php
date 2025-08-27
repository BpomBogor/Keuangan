<?php

namespace App\Filament\App\Resources\Surtug\SurtugResource\Pages;

use App\Filament\App\Resources\Surtug\SurtugResource;
use Filament\Resources\Pages\Page;
use App\Models\Transaction\Transaction;

class SortSurtug extends Page
{
    protected static string $resource = SurtugResource::class;

    protected static string $view = 'filament.app.resources.surtug.surtug-resource.pages.sort-surtug';

    public function getData()
    {
        $result = Transaction::find($this->record->id);
    }
}
