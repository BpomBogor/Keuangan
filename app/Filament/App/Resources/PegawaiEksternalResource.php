<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\PegawaiEksternalResource\Pages;
use App\Filament\App\Resources\PegawaiEksternalResource\RelationManagers;
use App\Models\Master\Pegawai;
use App\Models\Master\PegawaiEksternal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Contracts\HasTable;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use stdClass;

class PegawaiEksternalResource extends Resource
{
    protected static ?string $model = PegawaiEksternal::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Data Pegawai';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Pegawai Eksternal';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_aktif',1))
            ->columns([
                Tables\Columns\TextColumn::make('no')->rowIndex(),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->description(fn (PegawaiEksternal $record): string => $record->nama_lengkap)
                    ->searchable(isIndividual: true, isGlobal: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('nip_baru')
                    ->label('NIP')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('jabatan.nama_jabatan')
                    ->label('Jabatan')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->icon('heroicon-m-envelope')
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Alamat Email berhasil dicopy')
                    ->copyMessageDuration(1500),
                Tables\Columns\TextColumn::make('rekening')
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nomor Rekening berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('bank')
                    ->sortable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Tables\Filters\SelectFilter::make('status_pegawai')
                //     ->label('Status Pegawai')
                //     ->options([
                //         '1' => 'PNS',
                //         '2' => 'CPNS',
                //         '3' => 'PPPK',
                //         '4' => 'PPNPN',
                //     ]),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
            ])
            ->groupedBulkActions([
                ExportBulkAction::make()->exports([
                    ExcelExport::make('export')
                        ->label('Export')
                        ->fromTable()
                        ->withFilename(date('Y-m-d') . ' - data Pegawai BBPOM Bandung')->except([
                        'no', 'foto', 'created_at', 'updated_at', 'deleted_at',
                    ]),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePegawaiEksternals::route('/'),
        ];
    }
}
