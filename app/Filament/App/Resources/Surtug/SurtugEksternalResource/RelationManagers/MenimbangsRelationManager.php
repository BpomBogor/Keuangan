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

class MenimbangsRelationManager extends RelationManager
{
    protected static string $relationship = 'menimbang';

    protected static ?string $recordTitleAttribute = 'reference';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\DatePicker::make('tgl_kwitansi')
                //     ->label('Tanggal Kwitansi')
                //     ->displayFormat('d F Y')
                //     ->native(false),
                // Forms\Components\TextInput::make('transport')
                //     ->numeric()
                //     ->prefix('Rp.')
                //     ->rules(['regex:/^\d{1,6}(\.\d{0,2})?$/']),

                // Forms\Components\TextInput::make('penginapan')
                //     ->numeric()
                //     ->prefix('Rp.')
                //     ->rules(['regex:/^\d{1,6}(\.\d{0,2})?$/']),

                // Forms\Components\TextInput::make('uang_harian')
                //     ->numeric()
                //     ->prefix('Rp.')
                //     ->rules(['regex:/^\d{1,6}(\.\d{0,2})?$/']),

                // Forms\Components\TextInput::make('uang_harian_fullday')
                //     ->numeric()
                //     ->prefix('Rp.')
                //     ->rules(['regex:/^\d{1,6}(\.\d{0,2})?$/']),

                // Forms\Components\TextInput::make('uang_harian_fullboard')
                //     ->numeric()
                //     ->prefix('Rp.')
                //     ->rules(['regex:/^\d{1,6}(\.\d{0,2})?$/']),

                // Forms\Components\TextInput::make('uang_harian_halfday')
                //     ->numeric()
                //     ->prefix('Rp.')
                //     ->rules(['regex:/^\d{1,6}(\.\d{0,2})?$/']),

                // Forms\Components\TextInput::make('uang_representatif')
                //     ->numeric()
                //     ->prefix('Rp.')
                //     ->rules(['regex:/^\d{1,6}(\.\d{0,2})?$/']),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('konten.no_st')
                    ->label('Nomor Surat Tugas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('menimbang.menimbang')
                    ->label('Menimbang')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('dasar.dasar')
                    ->label('Dasar Hukum')
                    ->searchable()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                //     ->label('Nama Pegawai')
                //     ->description(fn (SurtugItem $record): string => $record->pegawai->nip)
                //     ->searchable()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('pegawai.golongan')
                //     ->label('Golongan')
                //     ->searchable()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('pegawai.jabatan.name')
                //     ->searchable()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('nominatif.city.name')
                //     ->label('Kota Tujuan')
                //     ->searchable()
                //     ->sortable(),
                // Tables\Columns\TextColumn::make('nominatif.tgl_berangkat')
                //     ->label('Tanggal Berangkat')
                //     ->dateTime('d F Y')
                //     ->sortable()
                //     ->searchable(),
                // Tables\Columns\TextColumn::make('nominatif.tgl_kembali')
                //     ->label('Tanggal Kembali')
                //     ->dateTime('d F Y')
                //     ->sortable()
                //     ->searchable(),
                // Tables\Columns\TextColumn::make('transport')
                //     ->label('Transport')
                //     ->sortable()
                //     ->searchable()
                //     ->money('IDR')
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('uang_harian')
                //     ->label('Uang Harian')
                //     ->sortable()
                //     ->searchable()
                //     ->money('IDR')
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('penginapan')
                //     ->label('Penginapan')
                //     ->sortable()
                //     ->searchable()
                //     ->money('IDR')
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('uang_harian_fullday')
                //     ->label('Uang Harian Fullday')
                //     ->sortable()
                //     ->searchable()
                //     ->money('IDR')
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('uang_harian_fullboard')
                //     ->label('Uang Harian FUllboard')
                //     ->sortable()
                //     ->searchable()
                //     ->money('IDR')
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('uang_harian_halfday')
                //     ->label('Uang Harian Halfday')
                //     ->sortable()
                //     ->searchable()
                //     ->money('IDR')
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('uang_representatif')
                //     ->label('Uang Representatif')
                //     ->sortable()
                //     ->searchable()
                //     ->money('IDR')
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('pegawai.rekening')
                //     ->label('Nomor Rekening')
                //     ->sortable()
                //     ->searchable()
                //     ->toggleable(isToggledHiddenByDefault: true),
                // Tables\Columns\TextColumn::make('pegawai.bank')
                //     ->label('Nama Bank')
                //     ->sortable()
                //     ->searchable()
                //     ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
            //     Tables\Actions\ActionGroup::make([
            //         Tables\Actions\EditAction::make()->label('Input Biaya'),
            //         Tables\Actions\Action::make('Kwitansi Depan')
            //             ->requiresConfirmation()
            //             ->modalIcon('heroicon-o-printer')
            //             ->icon('heroicon-o-printer')
            //             ->action(fn (SurtugItem $record) => NominatifsRelationManager::kwitansiDepan($record)),
            //         Tables\Actions\Action::make('Kwitansi Belakang')
            //             ->requiresConfirmation()
            //             ->modalIcon('heroicon-o-printer')
            //             ->icon('heroicon-o-printer')
            //             ->action(fn (SurtugItem $record) => NominatifsRelationManager::kwitansiBelakang($record)),
            //         Tables\Actions\Action::make('dpr')
            //             ->label('DPR')
            //             ->requiresConfirmation()
            //             ->modalIcon('heroicon-o-printer')
            //             ->icon('heroicon-o-printer')
            //             ->action(fn (SurtugItem $record) => NominatifsRelationManager::printDpr($record)),
            //         Tables\Actions\DeleteAction::make()->label('Hapus Pegawai'),
            //     ])
            //         ->button()
            //         ->label('Aksi')
            //         ->size(ActionSize::Small)
            //         ->color('info'),
            // ], position: ActionsPosition::BeforeColumns)
            ])
            ->groupedBulkActions([
                // Tables\Actions\DeleteBulkAction::make(),
                // ExportBulkAction::make()->exports([
                //     ExcelExport::make('Export')->fromTable()->withFilename(date('Y-m-d') . ' - nominatif')->except([
                //         'created_at', 'updated_at', 'deleted_at',
                //     ]),
                // ]),
            ]);
    }
}
