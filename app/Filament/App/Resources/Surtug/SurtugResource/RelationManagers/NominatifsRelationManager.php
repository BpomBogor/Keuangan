<?php

namespace App\Filament\App\Resources\Surtug\SurtugResource\RelationManagers;

use Akaunting\Money\Currency;
use App\Filament\App\Resources\Surtug\SurtugResource;
use App\Models\Account;
use App\Models\Master\Pegawai;
use App\Models\Master\PjbKeuangan;
use App\Models\Surtug\Penginapan;
use App\Models\Surtug\Representatif;
use App\Models\Surtug\Surtug;
use App\Models\Surtug\SurtugItem;
use App\Models\Surtug\Transport;
use App\Models\Surtug\UangHarian;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionItem;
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
use Closure;
use Filament\Forms\Set;
use Filament\Support\Enums\ActionSize;
use Filament\Tables\Columns\Summarizers\Sum;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;

class NominatifsRelationManager extends RelationManager
{
    protected static string $relationship = 'nominatif';
    protected static ?string $recordTitleAttribute = 'reference';

    public function form(Form $form): Form
    {
        $calculateTotal = function ($get, $set) {
            $set('total', $get('satuan') * $get('biaya'));
        };

        return $form
            ->schema([
                Forms\Components\DatePicker::make('tgl_kwitansi')
                    ->label('Tanggal Kwitansi')
                    ->afterStateHydrated(function (Forms\Components\DatePicker $component, ?string $state) {
                        if (!$state) {
                            $component->state(now()->toDateString());
                        }
                    })
                    ->native(false)
                    ->displayFormat('d F Y')
                    ->closeOnDateSelection()
                    ->required(),

                Forms\Components\Select::make('bendahara_id')
                    ->label('Nama Bendahara Pengeluaran')
                    ->searchable()
                    ->options(PjbKeuangan::all()->where('jabatan_keuangan', 'Bendahara')->pluck('name', 'id'))
                    ->required(),

                Forms\Components\Select::make('tingkat_biaya')
                    ->label('Tingkat Biaya')
                    ->searchable()
                    ->options([
                        'A' => 'Tingkat A untuk Ketua/Wakil Ketua dan Anggota pada MPR, DPR, DPD, BPK, MA, MK dan Menteri, Pejabat setingkat Menteri, Gubernur, Wakil Gubernur, Bupati/Walikota, Ketua/Wakil Ketua/Anggota Komisi, Pejabat Eselon I, serta Pejabat Lainnya yang setara',
                        'B' => 'Tingkat B untuk Pejabat Negara Lainnya dan Pejabat Eselon II dan Pejabat Lainnya yang setara',
                        'C' => 'Tingkat C untuk Pejabat Eselon III/PNS Golongan IV, Pejabat Eselon IV/PNS Golongan III, PNS GOlongan II dan I',
                        '-' => '-'
                    ])
                    ->required(),

                Forms\Components\Toggle::make('rek_bendahara')
                    ->label('Rekening Bendahara')
                    ->onIcon('heroicon-m-bolt')
                    ->offIcon('heroicon-m-user')
                    ->required(),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Repeater::make('biayaTransport')
                            ->relationship('biayaTransport')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Jumlah Biaya')
                                    ->default(0)
                                    ->numeric()
                                    ->prefix('Rp.')
                                    ->required(),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->default(0)
                                    ->suffix('hari')
                                    ->required()
                                    ->afterStateUpdated($calculateTotal)
                                    ->live(),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Transport Dalam Kota' => 'Transport Dalam Kota',
                                        'Transport Luar Kota' => 'Transport Luar Kota',
                                    ])
                                    ->required()
                                    ->default('Transport Dalam Kota'),
                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->prefix('Rp.')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan('3')

                            ])->columns('3')
                    ]),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Repeater::make('biayaUangHarian')
                            ->relationship('biayaUangHarian')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Jumlah Biaya')
                                    ->default(0)
                                    ->numeric()
                                    ->prefix('Rp.')
                                    ->required(),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->default(0)
                                    ->suffix('hari')
                                    ->required()
                                    ->afterStateUpdated($calculateTotal)
                                    ->live(),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Uang Harian' => 'Uang Harian',
                                        'Uang Harian Fullday' => 'Uang Harian Fullday',
                                        'Uang Harian Fullboard' => 'Uang Harian Fullboard',
                                        'Uang Harian Halfday' => 'Uang Harian Halfday',
                                        'Uang Representatif' => 'Uang Representatif',
                                    ])
                                    ->required()
                                    ->default('Uang Harian'),

                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->prefix('Rp.')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan('3'),

                            ])->columns('3')
                    ]),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Repeater::make('biayaPenginapan')
                            ->relationship('biayaPenginapan')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Jumlah Biaya')
                                    ->default(0)
                                    ->numeric()
                                    ->prefix('Rp.')
                                    ->required(),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->default(0)
                                    ->suffix('hari')
                                    ->required()
                                    ->afterStateUpdated($calculateTotal)
                                    ->live(),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Biaya Penginapan' => 'Biaya Penginapan'
                                    ])
                                    ->required()
                                    ->default('Biaya Penginapan'),

                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->prefix('Rp.')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan('3'),

                            ])->columns('2')
                    ]),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Repeater::make('biayaRepresentatif')
                            ->relationship('biayaRepresentatif')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Jumlah Biaya')
                                    ->default(0)
                                    ->numeric()
                                    ->prefix('Rp.')
                                    ->required(),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->default(0)
                                    ->suffix('hari')
                                    ->required()
                                    ->afterStateUpdated($calculateTotal)
                                    ->live(),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Biaya Representatif' => 'Biaya Representatif'
                                    ])
                                    ->required()
                                    ->default('Biaya Representatif'),

                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->prefix('Rp.')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan('3'),

                            ])->columns('3')
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nominatif.no_bukti')
                    ->label('Nomor Surat Tugas')
                    ->description(function ($record) {
                        $data = tanggal_local("{$record->nominatif->tgl_bukti}");
                        $html = new HtmlString($data);
                        return ($html);
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->description(function ($record) {
                        $data = "{$record->pegawai->nip_baru}";
                        $html = new HtmlString($data);
                        return ($html);
                    })
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.golongan.nama_golongan')
                    ->label('Golongan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.jabatan.nama_jabatan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nominatif.city.name')
                    ->label('Kota Tujuan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nominatif.city2.name')
                    ->label('Kota Tujuan Berikutnya')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nominatif.tgl_berangkat')
                    ->label('Tanggal Berangkat')
                    ->dateTime('d F Y')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('nominatif.tgl_kembali')
                    ->label('Tanggal Kembali')
                    ->dateTime('d F Y')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('biayaTransport.total')
                    ->summarize(Sum::make()
                        ->label('Total')
                        ->using(fn (Builder $query) => $query->sum(DB::raw('total'))))
                    ->label('Transport')
                    ->sortable()
                    ->searchable()
                    // ->money('IDR')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biayaUangHarian.total')
                    ->summarize(Sum::make())
                    ->label('Uang Harian')
                    ->sortable()
                    ->searchable()
                    // ->money('IDR')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biayaPenginapan.total')
                    ->summarize(Sum::make())
                    ->label('Penginapan')
                    ->sortable()
                    ->searchable()
                    // ->money('IDR')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biayaRepresentatif.total')
                    ->summarize(Sum::make())
                    ->label('Uang Representasi')
                    ->sortable()
                    ->searchable()
                    // ->money('IDR')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('pegawai.rekening.nomor_rekening')
                    ->label('Nomor Rekening')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('pegawai.rekening.bank')
                    ->label('Nama Bank')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->label('Input Biaya'),
                    Tables\Actions\DeleteAction::make()->label('Hapus Pegawai'),
                ])
                    ->button()
                    ->label('Aksi')
                    ->size(ActionSize::Small)
                    ->color('info'),
            ], position: ActionsPosition::BeforeColumns)
            ->groupedBulkActions([
                Tables\Actions\DeleteBulkAction::make(),
                ExportBulkAction::make()->exports([
                    ExcelExport::make('Export')->fromTable()->withFilename(date('Y-m-d') . ' - nominatif')->except([
                        'created_at', 'updated_at', 'deleted_at',
                    ]),
                ]),
            ]);
    }
}
