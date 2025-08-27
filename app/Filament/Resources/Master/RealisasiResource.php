<?php

namespace App\Filament\Resources\Master;

use App\Filament\Resources\Master\RealisasiResource\Pages;
use App\Filament\Resources\Master\RealisasiResource\RelationManagers;
use App\Models\Master\Realisasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;


class RealisasiResource extends Resource
{
    protected static ?string $model = Realisasi::class;
    protected static ?string $slug = 'master/realisasi';
    protected static ?string $navigationGroup = 'Realisasi';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Grid::make()
                            ->schema([
                                Forms\Components\DatePicker::make('tgl_realisasi')
                                    ->label('Tanggal Realisasi')
                                    ->afterStateHydrated(function (Forms\Components\DatePicker $component, ?string $state) {
                                        if (!$state) {
                                            $component->state(now()->toDateString());
                                        }
                                    })
                                    ->native(false)
                                    ->displayFormat('d F Y')
                                    ->closeOnDateSelection()
                                    ->required()
                                    ->disabled()
                                    ->dehydrated(),
                                Forms\Components\TextInput::make('nama_realisasi')
                                    ->label('Nama Realisasi')
                                    ->required(),
                                Forms\Components\FileUpload::make('file_realisasi')
                                    ->required()
                                    ->directory('daduk_realisasi')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->reorderable()
                                    ->openable()
                                    ->downloadable()
                                    ->appendFiles()
                                    ->preserveFilenames(),

                            ]),
                    ])

            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->rowIndex(),
                Tables\Columns\TextColumn::make('tgl_realisasi')
                    ->label('Tanggal Realisasi')
                    ->searchable()
                    ->dateTime('d F Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_realisasi')
                    ->label('Nama Realisasi')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make()
                    ->label('Lihat File'),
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
            'index' => Pages\ListRealisasis::route('/'),
            'create' => Pages\CreateRealisasi::route('/create'),
            'edit' => Pages\EditRealisasi::route('/{record}/edit'),
        ];
    }
}
