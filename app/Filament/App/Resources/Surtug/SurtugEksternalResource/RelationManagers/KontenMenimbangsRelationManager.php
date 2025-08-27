<?php

namespace App\Filament\App\Resources\Surtug\SurtugEksternalResource\RelationManagers;

use Akaunting\Money\Currency;
use App\Filament\App\Resources\Surtug\SurtugEksternalResource;
use App\Models\Account;
use App\Models\Master\Pegawai;
use App\Models\Surtug\Surtug;
use App\Models\Surtug\SurtugItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Support\Enums\ActionSize;

class KontenMenimbangsRelationManager extends RelationManager
{
    protected static string $relationship = 'kontenMenimbang';

    protected static ?string $recordTitleAttribute = 'reference';

    protected static ?string $navigationLabel = 'Menimbang';


    public function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('surtug.no_st')
                    ->label('Nomor Surat Tugas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('menimbang.menimbang')
                    ->label('Menimbang')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                //
            ])
            ->groupedBulkActions([
                //
            ]);
    }
}
