<?php

namespace App\Filament\Resources\Master;

use App\Filament\Resources\Master\JabatanResource\Pages;
use App\Filament\Resources\Master\JabatanResource\RelationManagers;
use App\Models\Master\Jabatan;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JabatanResource extends Resource
{
    protected static ?string $model = Jabatan::class;
    protected static ?string $slug = 'master/jabatan';
    protected static ?string $navigationGroup = 'Master';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_jabatan')
                    ->label('Nama Jabatan')
                    ->required()
                    ->columns(2),
                Forms\Components\Select::make('tipe_jabatan')
                    ->label('Tipe Jabatan')
                    ->required()
                    ->options([
                        'Fungsional Umum' => 'Fungsional Umum',
                        'Fungsional Tertentu' => 'Fungsional Tertentu',
                        'Struktural' => 'Struktural',
                        'Lainnya' => 'Lainnya',
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_jabatan')
                    ->label('Nama Jabatan')
                    ->searchable(),
                TextColumn::make('kelas_jabatan')
                    ->label('Kelas Jabatan')
                    ->searchable(),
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
            'index' => Pages\ListJabatans::route('/'),
            'create' => Pages\CreateJabatan::route('/create'),
            'edit' => Pages\EditJabatan::route('/{record}/edit'),
        ];
    }
}
