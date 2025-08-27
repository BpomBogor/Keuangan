<?php

namespace App\Filament\App\Resources;

use App\Filament\App\Resources\PegawaiResource\Pages;
use App\Models\Master\Pegawai;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Data Pegawai';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pegawai Internal';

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
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_aktif', 1))
            ->columns([
                Tables\Columns\TextColumn::make('no')->rowIndex(),
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto Pegawai')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->description(fn (Pegawai $record): string => $record->nama_lengkap)
                    ->searchable(isIndividual: true, isGlobal: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('nip_baru')
                    ->label('NIP')
                    ->searchable(isIndividual: true, isGlobal: false)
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
                Tables\Columns\TextColumn::make('golongan.nama_golongan_pangkat')
                    ->label('Golongan')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->icon('heroicon-m-envelope')
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Alamat Email berhasil dicopy')
                    ->copyMessageDuration(1500),
                Tables\Columns\TextColumn::make('tgl_lahir')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->sortable()
                    ->dateTime('d F Y')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('nomor_hp')
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nomor HP berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Tables\Filters\SelectFilter::make('status_pegawai')
                    ->label('Status Pegawai')
                    ->options([
                        '1' => 'PNS',
                        '2' => 'CPNS',
                        '3' => 'PPPK',
                        '4' => 'PPNPN',
                    ]),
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
            'index' => Pages\ManagePegawais::route('/'),
        ];
    }
}
