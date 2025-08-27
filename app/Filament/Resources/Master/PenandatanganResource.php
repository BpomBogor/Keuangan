<?php

namespace App\Filament\Resources\Master;

use App\Filament\Resources\Master\PenandatanganResource\Pages;
use App\Filament\Resources\Master\PenandatanganResource\RelationManagers;
use App\Models\Master\Jabatan;
use App\Models\Master\Penandatangan;
use App\Models\Master\Pegawai;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Squire\Models\Country;

class PenandatanganResource extends Resource
{
    protected static ?string $model = Penandatangan::class;
    protected static ?string $slug = 'master/penandatangan';
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $navigationGroup = 'Aplikasi';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Penandatangan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                ->schema([
                    Forms\Components\Select::make('name_id')
                        ->label('Pegawai')
                        ->options(Pegawai::where('is_aktif',1)->pluck('nama', 'id'))
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, Set $set) {
                        if(blank($state)) return;
                            $pegawai = Pegawai::find($state);
                            $set('name', $pegawai->nama_lengkap);
                        })
                        ->searchable(),

                    Forms\Components\TextInput::make('name')
                        ->label('Nama Pegawai')
                        ->required()
                        ->columns(2),
                    Forms\Components\Select::make('jabatan')
                        ->label('Jabatan Penandatangan')
                        ->required()
                        ->columns(2)
                        ->searchable()
                        ->options([
                            'Kepala Balai Pengawas Obat dan Makanan di Bogor' => 'Kepala Balai Pengawas Obat dan Makanan di Bogor',
                            'Plh. Kepala Balai Pengawas Obat dan Makanan di Bogor' => 'Plh. Kepala Balai Pengawas Obat dan Makanan di Bogor',
                            'Plt. Kepala Balai Pengawas Obat dan Makanan di Bogor' => 'Plt. Kepala Balai Pengawas Obat dan Makanan di Bogor',
                        ]),
                ])
                ->columnSpan(['lg' => fn (?Penandatangan $record) => $record === null ? 3 : 2]),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Placeholder::make('created_at')
                            ->label('Created at')
                            ->content(fn (Penandatangan $record): ?string => $record->created_at?->diffForHumans()),

                        Forms\Components\Placeholder::make('updated_at')
                            ->label('Last modified at')
                            ->content(fn (Penandatangan $record): ?string => $record->updated_at?->diffForHumans()),
                    ])
                    ->columnSpan(['lg' => 1])
                    ->hidden(fn (?Penandatangan $record) => $record === null)
                    ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Pejabat')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])->tooltip('Tindakan'),

            ])
            ->groupedBulkActions([
                Tables\Actions\DeleteBulkAction::make()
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
            'index' => Pages\ListPenandatangans::route('/'),
            'create' => Pages\CreatePenandatangan::route('/create'),
            'edit' => Pages\EditPenandatangan::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email'];
    }
}
