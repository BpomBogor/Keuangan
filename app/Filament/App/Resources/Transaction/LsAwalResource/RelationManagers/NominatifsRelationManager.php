<?php

namespace App\Filament\App\Resources\Transaction\LsAwalResource\RelationManagers;

use Akaunting\Money\Currency;
use App\Filament\App\Resources\Transaction\LsAwalResource;
use App\Models\Account;
use App\Models\Master\Pegawai;
use App\Models\Master\PjbKeuangan;
use App\Models\Surtug\Penginapan;
use App\Models\Surtug\Representatif;
use App\Models\Surtug\Surtug;
use App\Models\Surtug\SurtugItem;
use App\Models\Surtug\Transport;
use App\Models\Surtug\UangHarian;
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

class NominatifsRelationManager extends RelationManager
{
    protected static string $relationship = 'nominatif';
    protected static ?string $recordTitleAttribute = 'reference';

    public function form(Form $form): Form
    {
        $calculateTotalRealisasi = function ($get, $set) {
            $set('total_realisasi', $get('satuan_realisasi') * $get('biaya_realisasi'));
        };

        $calculateSisaRealisasi = function ($get, $set) {
            $set('nilai_sisa', $get('total') - $get('total_realisasi'));
        };

        return $form
            ->schema([
                Forms\Components\Section::make()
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
                            ->options(PjbKeuangan::all()->where('jabatan_keuangan', 'Bendahara')->pluck('name', 'id')),

                        Forms\Components\Toggle::make('rek_bendahara')
                            ->label('Rekening Bendahara')
                            ->inline(false)
                            ->onIcon('heroicon-m-bolt')
                            ->offIcon('heroicon-m-user')
                            ->required(),

                        Forms\Components\Select::make('tingkat_biaya')
                            ->label('Tingkat Biaya')
                            ->searchable()
                            ->options([
                                'A' => 'Tingkat A untuk Pejabat Negara (Ketua/Wakil Ketua dan Anggota Lembaga Tinggi Negara, Menteri dan setingkat Menteri)',
                                'B' => 'Tingkat B untuk Pejabat Negara Lainnya dan Pejabat Eselon I',
                                'C' => 'Tingkat C untuk Pejabat Eselon II',
                                'D' => 'Tingkat D untuk Pejabat Eselon III/ Golongan IV',
                                'E' => 'Tingkat E untuk Pejabat Eselon IV/Golongan III',
                                'F' => 'Tingkat F untuk PNS Golongan II dan Golongan I',
                            ])
                            ->required()
                            ->columnSpan('2'),
                    ])
                    ->columns('3'),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Repeater::make('biayaTransport')
                            ->relationship('biayaTransport')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Biaya Transport')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->suffix('hari'),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Transport Dalam Kota' => 'Transport Dalam Kota',
                                        'Transport Luar Kota' => 'Transport Luar Kota',
                                    ])
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->prefix('Rp.')
                                    ->disabled()
                                    ->dehydrated()
                                    ->live(),

                                Forms\Components\TextInput::make('biaya_realisasi')
                                    ->label('Biaya Realisasi')
                                    ->numeric()
                                    ->live()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan_realisasi')
                                    ->label('Satuan Realisasi')
                                    ->numeric()
                                    ->suffix('hari')
                                    ->live()
                                    ->afterStateUpdated($calculateTotalRealisasi)
                                    ->afterStateUpdated($calculateSisaRealisasi),

                                Forms\Components\Select::make('rincian_realisasi')
                                    ->options([
                                        'Transport Dalam Kota' => 'Transport Dalam Kota',
                                        'Transport Luar Kota' => 'Transport Luar Kota',
                                    ])
                                    ->required(),

                                Forms\Components\TextInput::make('total_realisasi')
                                    ->label('Total Realisasi')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('nilai_sisa')
                                    ->label('Nilai Sisa')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.')
                                    ->columnSpan('2')
                            ])
                            ->addable(false)
                            ->deletable(false)
                            ->columns('4')
                    ]),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Repeater::make('biayaUangHarian')
                            ->relationship('biayaUangHarian')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Biaya Uang Harian')
                                    ->disabled()
                                    ->dehydrated()
                                    ->numeric()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->suffix('hari'),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Uang Harian' => 'Uang Harian',
                                        'Uang Harian Fullday' => 'Uang Harian Fullday',
                                        'Uang Harian Fullboard' => 'Uang Harian Fullboard',
                                        'Uang Harian Halfday' => 'Uang Harian Halfday',
                                        'Uang Representatif' => 'Uang Representatif',
                                    ])
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('biaya_realisasi')
                                    ->label('Satuan Biaya')
                                    ->numeric()
                                    ->live()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan_realisasi')
                                    ->numeric()
                                    ->suffix('hari')
                                    ->live()
                                    ->afterStateUpdated($calculateTotalRealisasi)
                                    ->afterStateUpdated($calculateSisaRealisasi),

                                Forms\Components\Select::make('rincian_realisasi')
                                    ->options([
                                        'Uang Harian' => 'Uang Harian',
                                        'Uang Harian Fullday' => 'Uang Harian Fullday',
                                        'Uang Harian Fullboard' => 'Uang Harian Fullboard',
                                        'Uang Harian Halfday' => 'Uang Harian Halfday',
                                        'Uang Representatif' => 'Uang Representatif',
                                    ])
                                    ->required(),

                                Forms\Components\TextInput::make('total_realisasi')
                                    ->label('Total Realisasi')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('nilai_sisa')
                                    ->label('Nilai Sisa')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan('2')
                                    ->prefix('Rp.')

                            ])
                            ->addable(false)
                            ->deletable(false)
                            ->columns('4'),

                        Forms\Components\Repeater::make('biayaPenginapan')
                            ->relationship('biayaPenginapan')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Biaya Penginapan')
                                    ->disabled()
                                    ->dehydrated()
                                    ->numeric()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->suffix('hari'),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Biaya Penginapan' => 'Biaya Penginapan'
                                    ])
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('biaya_realisasi')
                                    ->label('Satuan Biaya')
                                    ->numeric()
                                    ->live()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan_realisasi')
                                    ->numeric()
                                    ->suffix('hari')
                                    ->live()
                                    ->afterStateUpdated($calculateTotalRealisasi)
                                    ->afterStateUpdated($calculateSisaRealisasi),

                                Forms\Components\Select::make('rincian_realisasi')
                                    ->options([
                                        'Biaya Penginapan' => 'Biaya Penginapan'
                                    ])
                                    ->required(),

                                Forms\Components\TextInput::make('total_realisasi')
                                    ->label('Total Realisasi')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('nilai_sisa')
                                    ->label('Nilai Sisa')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.')
                                    ->columnSpan('2')

                            ])
                            ->addable(false)
                            ->deletable(false)
                            ->columns('4')
                    ]),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Repeater::make('biayaRepresentatif')
                            ->relationship('biayaRepresentatif')
                            ->schema([
                                Forms\Components\TextInput::make('biaya')
                                    ->label('Biaya Representasi')
                                    ->disabled()
                                    ->dehydrated()
                                    ->numeric()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->suffix('hari'),

                                Forms\Components\Select::make('rincian')
                                    ->options([
                                        'Biaya Representatif' => 'Biaya Representatif'
                                    ])
                                    ->required(),

                                Forms\Components\TextInput::make('total')
                                    ->label('Total')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('biaya_realisasi')
                                    ->label('Satuan Biaya')
                                    ->numeric()
                                    ->live()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('satuan_realisasi')
                                    ->numeric()
                                    ->suffix('hari')
                                    ->live()
                                    ->afterStateUpdated($calculateTotalRealisasi)
                                    ->afterStateUpdated($calculateSisaRealisasi),

                                Forms\Components\Select::make('rincian_realisasi')
                                    ->options([
                                        'Biaya Representatif' => 'Biaya Representatif'
                                    ])
                                    ->required(),

                                Forms\Components\TextInput::make('total_realisasi')
                                    ->label('Total Realisasi')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.'),

                                Forms\Components\TextInput::make('nilai_sisa')
                                    ->label('Nilai Sisa')
                                    ->disabled()
                                    ->dehydrated()
                                    ->prefix('Rp.')
                                    ->columnSpan('2')

                            ])
                            ->addable(false)
                            ->deletable(false)
                            ->columns('4')
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nominatif.no_bukti')
                    ->label('Nomor Surat Tugas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pegawai.nama_lengkap')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Tidak ada data'),
                Tables\Columns\TextColumn::make('pegawaiEksternal.nama_lengkap')
                    ->label('Nama Pegawai Eksternal')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Tidak ada data'),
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
                    ->label('Uang Representatif')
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
                // Tables\Actions\CreateAction::make(),
                Tables\Actions\Action::make('cetak_nominatif')
                    ->requiresConfirmation()
                    ->modalIcon('heroicon-o-printer')
                    ->icon('heroicon-o-printer')
                    ->action(fn (TransactionItem $record) => NominatifsRelationManager::printNominatif($record)),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()->label('Input Realisasi'),
                    Tables\Actions\Action::make('Kwitansi')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (TransactionItem $record) => NominatifsRelationManager::kwitansi($record)),
                    Tables\Actions\Action::make('spd_depan')
                        ->label('SPD Depan')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (TransactionItem $record) => NominatifsRelationManager::spdDepan($record)),
                    Tables\Actions\Action::make('spd_belakang')
                        ->label('SPD Belakang')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (TransactionItem $record) => NominatifsRelationManager::spdBelakang($record)),
                    Tables\Actions\Action::make('spd_belakang_kosong')
                        ->label('SPD Belakang Kosong')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (TransactionItem $record) => NominatifsRelationManager::spdBelakangKosong($record)),
                    Tables\Actions\Action::make('dpr')
                        ->label('DPR')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (TransactionItem $record) => NominatifsRelationManager::printDpr($record)),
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

    public static function kwitansi(TransactionItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "kwitansi_{$tgl_cetak}.pdf";

        $count_transport = Transport::where('transaction_item_id', $data->id)->count(DB::raw('biaya_realisasi'));
        $count_penginapan = Penginapan::where('transaction_item_id', $data->id)->count(DB::raw('biaya_realisasi'));
        $count_uang_harian = UangHarian::where('transaction_item_id', $data->id)->count(DB::raw('biaya_realisasi'));
        $count_representatif = Representatif::where('transaction_item_id', $data->id)->count(DB::raw('biaya_realisasi'));
        $count_total = $count_transport + $count_penginapan + $count_uang_harian + $count_representatif;

        $jumlah_transport_awal = Transport::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_penginapan_awal = Penginapan::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_uang_harian_awal = UangHarian::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_representatif_awal = Representatif::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $total_awal = $jumlah_transport_awal + $jumlah_penginapan_awal + $jumlah_uang_harian_awal + $jumlah_representatif_awal;

        $jumlah_transport = Transport::where('transaction_item_id', $data->id)->sum(DB::raw('total_realisasi'));
        $jumlah_penginapan = Penginapan::where('transaction_item_id', $data->id)->sum(DB::raw('total_realisasi'));
        $jumlah_uang_harian = UangHarian::where('transaction_item_id', $data->id)->sum(DB::raw('total_realisasi'));
        $jumlah_representatif = Representatif::where('transaction_item_id', $data->id)->sum(DB::raw('total_realisasi'));
        $total = $jumlah_transport + $jumlah_penginapan + $jumlah_uang_harian + $jumlah_representatif;

        $total_pengembalian = $total_awal - $total;
        $total_kekurangan = $total - $total_awal;

        $pdf = PDF::loadView('form.lsawal.kwitansi', compact('tgl_cetak', 'data', 'jumlah_transport', 'jumlah_penginapan', 'jumlah_uang_harian', 'count_total', 'total', 'total_awal', 'total_pengembalian', 'total_kekurangan'))->setPaper(array(0, 0, 609.4488, 935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function kwitansiBelakang(TransactionItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "kwitansi_belakang_{$tgl_cetak}.pdf";

        $count_transport = Transport::where('transaction_item_id', $data->id)->count(DB::raw('biaya'));
        $count_penginapan = Penginapan::where('transaction_item_id', $data->id)->count(DB::raw('biaya'));
        $count_uang_harian = UangHarian::where('transaction_item_id', $data->id)->count(DB::raw('biaya'));
        $count_representatif = Representatif::where('transaction_item_id', $data->id)->count(DB::raw('biaya'));
        $count_total = $count_transport + $count_penginapan + $count_uang_harian + $count_representatif;

        $jumlah_transport = Transport::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_penginapan = Penginapan::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_uang_harian = UangHarian::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $jumlah_representatif = Representatif::where('transaction_item_id', $data->id)->sum(DB::raw('total'));
        $total = $jumlah_transport + $jumlah_penginapan + $jumlah_uang_harian + $jumlah_representatif;

        $pdf = PDF::loadView('form.internal.kwitansi-belakang', compact('tgl_cetak', 'data', 'jumlah_transport', 'jumlah_penginapan', 'jumlah_uang_harian', 'jumlah_representatif', 'count_total', 'total'))->setPaper(array(0, 0, 609.4488, 935.433), 'portrait');

        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function spdDepan(TransactionItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "spd_depan_{$tgl_cetak}.pdf";
        $total = $data->transport + $data->penginapan + $data->uang_harian + $data->uang_harian_halfday + $data->uang_harian_fullday + $data->uang_harian_fullboard + $data->uang_representatif;

        $pdf = PDF::loadView('form.lsawal.spd-depan', compact('tgl_cetak', 'data', 'total'))->setPaper(array(0, 0, 609.4488, 935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function spdBelakang(TransactionItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "spd_belakang_{$tgl_cetak}.pdf";
        $total = $data->transport + $data->penginapan + $data->uang_harian + $data->uang_harian_halfday + $data->uang_harian_fullday + $data->uang_harian_fullboard + $data->uang_representatif;

        $pdf = PDF::loadView('form.lsawal.spd-belakang', compact('tgl_cetak', 'data', 'total'))->setPaper(array(0, 0, 609.4488, 935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function spdBelakangKosong(TransactionItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "spd_belakang_kosong.pdf";
        $total = $data->transport + $data->penginapan + $data->uang_harian + $data->uang_harian_halfday + $data->uang_harian_fullday + $data->uang_harian_fullboard + $data->uang_representatif;

        $pdf = PDF::loadView('form.lsawal.spd-belakang-kosong', compact('tgl_cetak', 'data', 'total'))->setPaper(array(0, 0, 609.4488, 935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }

    public static function printDpr(TransactionItem $data)
    {
        $tgl_cetak = now();
        $fileName   = "dpr_{$tgl_cetak}.pdf";
        $count_transport = Transport::where('transaction_item_id', $data->id)->count(DB::raw('biaya'));
        $total_transport = Transport::where('transaction_item_id', $data->id)->sum(DB::raw('total'));

        $pdf = PDF::loadView('form.lsawal.dpr', compact('tgl_cetak', 'data', 'count_transport', 'total_transport'))->setPaper(array(0, 0, 609.4488, 935.433), 'portrait');
        // return $pdf->stream();
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }
}
