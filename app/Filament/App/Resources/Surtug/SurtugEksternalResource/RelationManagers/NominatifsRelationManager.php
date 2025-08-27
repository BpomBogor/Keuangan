<?php

namespace App\Filament\App\Resources\Surtug\SurtugEksternalResource\RelationManagers;

use Akaunting\Money\Currency;
use App\Filament\App\Resources\Surtug\SurtugEksternalResource;
use App\Models\Account;
use App\Models\Master\Pegawai;
use App\Models\Master\pegawaiEksternal;
use App\Models\Master\PjbKeuangan;
use App\Models\Surtug\Penginapan;
use App\Models\Surtug\Representatif;
use App\Models\Surtug\Surtug;
use App\Models\Surtug\SurtugItem;
use App\Models\Surtug\Transport;
use App\Models\Surtug\UangHarian;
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
    // protected static ?string $inverseRelationship = ['biayaTransport','biayaUangHarian'];
    protected static ?string $recordTitleAttribute = 'reference';

    public function form(Form $form): Form
    {
        $calculateTotal = function ($get, $set) {
            $set('total', $get('satuan') * $get('biaya'));
        };

        $handleSelect = function ($state, $get, $set) use ($calculateTotal) {
            if ($state == 1) $set('biaya',221);
            elseif ($state == 2) $set('biaya',332);
            elseif ($state == 3) $set('biaya',445);

            $calculateTotal($get, $set);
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
                Tables\Columns\TextColumn::make('pegawaiEksternal.nama_lengkap')
                    ->label('Nama Pegawai Eksternal')
                    ->description(function ($record) {
                        $data = "{$record->pegawaiEksternal->nip_baru}";
                        $html = new HtmlString($data);
                        return ($html);
                    })
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawaiEksternal.golongan.nama_golongan')
                    ->label('Golongan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawaiEksternal.jabatan.nama_jabatan')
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
                Tables\Columns\TextColumn::make('pegawaiEksternal.rekening.nomor_rekening')
                    ->label('Nomor Rekening')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('pegawaiEksternal.rekening.bank')
                    ->label('Nama Bank')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->label('Input Biaya'),
                    Tables\Actions\Action::make('Kwitansi Depan')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (SurtugItem $record) => NominatifsRelationManager::kwitansiDepan($record)),
                    Tables\Actions\Action::make('Kwitansi Belakang')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (SurtugItem $record) => NominatifsRelationManager::kwitansiBelakang($record)),
                    Tables\Actions\Action::make('spd_depan')
                        ->label('SPD Depan')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (SurtugItem $record) => NominatifsRelationManager::spdDepan($record)),
                    Tables\Actions\Action::make('spd_belakang')
                        ->label('SPD Belakang')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (SurtugItem $record) => NominatifsRelationManager::spdBelakang($record)),
                    Tables\Actions\Action::make('dpr')
                        ->label('DPR')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (SurtugItem $record) => NominatifsRelationManager::printDpr($record)),
                    Tables\Actions\DeleteAction::make()->label('Hapus Pegawai'),
                ])
                    ->button()
                    ->label('Aksi')
                    ->size(ActionSize::Small)
                    ->color('primary'),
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

    public static function kwitansiDepan(SurtugItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "kwitansi_depan_{$tgl_cetak}.pdf";
        $jumlah_transport = Transport::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_penginapan = Penginapan::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_uang_harian = UangHarian::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_representatif = Representatif::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $total = $jumlah_transport + $jumlah_penginapan + $jumlah_uang_harian + $jumlah_representatif;

        $pdf = PDF::loadView('form.eksternal.kwitansi-depan', compact('tgl_cetak','data','jumlah_transport','jumlah_penginapan','jumlah_uang_harian','total'))->setPaper(array(0,0,609.4488,935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function kwitansiBelakang(SurtugItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "kwitansi_belakang_{$tgl_cetak}.pdf";

        $count_transport = Transport::where('surtug_item_id', $data->id)->count(DB::raw('biaya'));
        $count_penginapan = Penginapan::where('surtug_item_id', $data->id)->count(DB::raw('biaya'));
        $count_uang_harian = UangHarian::where('surtug_item_id', $data->id)->count(DB::raw('biaya'));
        $count_representatif = Representatif::where('surtug_item_id', $data->id)->count(DB::raw('biaya'));
        $count_total = $count_transport + $count_penginapan + $count_uang_harian + $count_representatif;

        $jumlah_transport = Transport::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_penginapan = Penginapan::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_uang_harian = UangHarian::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_representatif = Representatif::where('surtug_item_id', $data->id)->sum(DB::raw('total'));
        $total = $jumlah_transport + $jumlah_penginapan + $jumlah_uang_harian + $jumlah_representatif;

        $pdf = PDF::loadView('form.eksternal.kwitansi-belakang', compact('tgl_cetak','data','jumlah_transport','jumlah_penginapan','jumlah_uang_harian','jumlah_representatif','count_total','total'))->setPaper(array(0,0,609.4488,935.433), 'portrait');

        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function spdDepan(SurtugItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "spd_depan_{$tgl_cetak}.pdf";
        $total = $data->transport + $data->penginapan + $data->uang_harian + $data->uang_harian_halfday + $data->uang_harian_fullday + $data->uang_harian_fullboard + $data->uang_representatif;

        $pdf = PDF::loadView('form.eksternal.spd-depan', compact('tgl_cetak','data','total'))->setPaper(array(0,0,609.4488,935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function spdBelakang(SurtugItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "spd_belakang_{$tgl_cetak}.pdf";
        $total = $data->transport + $data->penginapan + $data->uang_harian + $data->uang_harian_halfday + $data->uang_harian_fullday + $data->uang_harian_fullboard + $data->uang_representatif;

        $pdf = PDF::loadView('form.eksternal.spd-belakang', compact('tgl_cetak','data','total'))->setPaper(array(0,0,609.4488,935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function printDpr(SurtugItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "dpr_{$tgl_cetak}.pdf";
        $count_transport = Transport::where('surtug_item_id', $data->id)->count(DB::raw('biaya'));
        $total_transport = Transport::where('surtug_item_id', $data->id)->sum(DB::raw('total'));

        $pdf = PDF::loadView('form.eksternal.dpr', compact('tgl_cetak','data','count_transport','total_transport'))->setPaper(array(0,0,609.4488,935.433), 'portrait');
        // return $pdf->stream();
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

}
