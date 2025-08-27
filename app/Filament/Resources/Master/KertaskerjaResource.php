<?php

namespace App\Filament\Resources\Master;

use App\Filament\Resources\Master\KertaskerjaResource\Pages;
use App\Filament\Resources\Master\KertaskerjaResource\RelationManagers;
use App\Models\Master\Kertaskerja;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KertaskerjaResource extends Resource
{
    protected static ?string $model = Kertaskerja::class;
    protected static ?string $slug = 'master/kertaskerja';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Aplikasi';
    protected static ?int $navigationSort = 2;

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
            ->columns([
                Tables\Columns\TextColumn::make('kdsatker')
                    ->label('Kode Satker')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kode_program'),
                Tables\Columns\TextColumn::make('kode_kegiatan'),
                Tables\Columns\TextColumn::make('kode_output'),
                Tables\Columns\TextColumn::make('kdib'),
                Tables\Columns\TextColumn::make('volume_output'),
                Tables\Columns\TextColumn::make('kode_suboutput'),
                Tables\Columns\TextColumn::make('volume_suboutput'),
                Tables\Columns\TextColumn::make('kode_komponen'),
                Tables\Columns\TextColumn::make('kode_subkomponen'),
                Tables\Columns\TextColumn::make('uraian_subkomponen'),
                Tables\Columns\TextColumn::make('kode_akun'),
                Tables\Columns\TextColumn::make('kode_jenis_beban'),
                Tables\Columns\TextColumn::make('kode_cara_tarik'),
                Tables\Columns\TextColumn::make('kode_jenis_bantuan'),
                Tables\Columns\TextColumn::make('kode_register'),
                Tables\Columns\TextColumn::make('header1'),
                Tables\Columns\TextColumn::make('header2'),
                Tables\Columns\TextColumn::make('kode_item'),
                Tables\Columns\TextColumn::make('nomor_item'),
                Tables\Columns\TextColumn::make('cons_item'),
                Tables\Columns\TextColumn::make('uraian_item'),
                Tables\Columns\TextColumn::make('sumber_dana'),
                Tables\Columns\TextColumn::make('vol_keg_1'),
                Tables\Columns\TextColumn::make('sat_keg_1'),
                Tables\Columns\TextColumn::make('vol_keg_2'),
                Tables\Columns\TextColumn::make('sat_keg_2'),
                Tables\Columns\TextColumn::make('vol_keg_3'),
                Tables\Columns\TextColumn::make('sat_keg_3'),
                Tables\Columns\TextColumn::make('vol_keg_4'),
                Tables\Columns\TextColumn::make('sat_keg_4'),
                Tables\Columns\TextColumn::make('volkeg'),
                Tables\Columns\TextColumn::make('satkeg'),
                Tables\Columns\TextColumn::make('hargasat'),
                Tables\Columns\TextColumn::make('total'),
                Tables\Columns\TextColumn::make('kode_blokir'),
                Tables\Columns\TextColumn::make('nilai_blokir'),
                Tables\Columns\TextColumn::make('kode_sts_history'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKertaskerjas::route('/'),
            'create' => Pages\CreateKertaskerja::route('/create'),
            'edit' => Pages\EditKertaskerja::route('/{record}/edit'),
        ];
    }
}
