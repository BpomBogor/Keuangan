<?php

namespace App\Filament\Resources\Master;

use App\Filament\Resources\Master\PegawaiEksternalResource\Pages;
use App\Filament\Resources\Master\PegawaiEksternalResource\RelationManagers;
use App\Models\Master\Bank;
use App\Models\Surtug\City;
use App\Models\Master\Golongan;
use App\Models\Master\Jabatan;
use App\Models\Master\Pegawai;
use App\Models\Master\PegawaiEksternal;
use App\Models\Master\Poksi;
use App\Models\Master\Rekening;
use App\Models\Master\StatusPegawai;
use Filament\Forms;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\ActionsPosition;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Squire\Models\Country;

class PegawaiEksternalResource extends Resource
{
    protected static ?string $model = PegawaiEksternal::class;
    protected static ?string $slug = 'pegawai/eksternal';
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $navigationGroup = 'Master';
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Pegawai Eksternal';


    public static function getNavigationBadge(): ?string
    {
        return static::$model::where('is_aktif',1)->count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                    Forms\Components\Section::make('Nomor Identitas')
                        ->schema([
                            Forms\Components\Hidden::make('pengedit')
                                ->default(Auth::user()->name),
                            Forms\Components\TextInput::make('nip_baru')
                                ->label('NIP Baru'),
                            Forms\Components\TextInput::make('nik')
                                ->label('NIK'),
                            Forms\Components\Select::make('status_pegawai')
                                ->label('Status Pegawai')
                                ->options(StatusPegawai::all()->pluck('nama_status_pegawai','id'))
                                ->preload(),
                        ])->columns(2),

                    Forms\Components\Section::make('Biodata Pegawai')
                        ->schema([
                            Forms\Components\TextInput::make('gelar_depan'),
                            Forms\Components\TextInput::make('gelar_non_akademis_depan'),
                            Forms\Components\TextInput::make('nama'),
                            Forms\Components\TextInput::make('gelar_belakang'),
                            Forms\Components\TextInput::make('gelar_non_akademis_belakang'),
                            Forms\Components\Select::make('golongan_id')
                                ->label('Golongan')
                                ->searchable()
                                ->options(Golongan::all()->pluck('nama_golongan','id')),
                            Forms\Components\TextInput::make('email')
                                ->email(),
                            Forms\Components\Select::make('jenis_kelamin')
                                ->options([
                                    'Laki-laki' => 'Laki-laki',
                                    'Perempuan' => 'Perempuan',
                                ]),
                            Forms\Components\Select::make('jabatan_id')
                                ->label('Jabatan')
                                ->options(Jabatan::all()->pluck('nama_jabatan','id'))
                                ->searchable()
                                ->preload()
                                ->relationship('jabatan','nama_jabatan')
                                ->createOptionForm([
                                    Forms\Components\Hidden::make('pengedit')
                                        ->default(Auth::user()->name),
                                    Forms\Components\TextInput::make('nama_jabatan')
                                        ->label('Nama Jabatan')
                                        ->required()
                                        ->columns(2),
                                    Forms\Components\Select::make('tipe_jabatan')
                                        ->label('Tipe Jabatan')
                                        ->required()
                                        ->columns(2)
                                        ->searchable()
                                        ->options([
                                            'Struktural' => 'Struktural',
                                            'Fungsional Umum' => 'Fungsional Umum',
                                            'Fungsional Tertentu' => 'Fungsional Tertentu',
                                            'Fungsional' => 'Fungsional',
                                            'Lainnya' => 'Lainnya',
                                        ]),
                                    ])
                                    ->createOptionAction(function (Forms\Components\Actions\Action $action) {
                                        return $action
                                            ->modalHeading('Tambah Jabatan')
                                            ->modalButton('Tambah Jabatan')
                                            ->modalWidth('lg');
                                    }),
                            Forms\Components\Select::make('lokasi_jabatan_id')
                                ->label('Lokasi Jabatan')
                                ->options(City::where('state_id',1825)->pluck('name', 'id'))
                                ->searchable()
                                ->preload(),
                            Forms\Components\Select::make('poksi_id')
                                ->label('Poksi')
                                ->options(Poksi::all()->pluck('name','id'))
                                ->searchable()
                                ->preload(),
                            Forms\Components\TextInput::make('telepon')
                                ->tel(),
                            ])->columns(2),

                    Forms\Components\Section::make('Data Rekening')
                        ->schema([
                            Forms\Components\TextInput::make('rekening')
                                ->label('Nomor Rekening'),
                            Forms\Components\Select::make('bank')
                                ->label('Nama Bank')
                                ->options(Bank::all()->pluck('name','name'))
                                ->searchable(),
                        ])->columns(2),
                        ]),

                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Placeholder::make('created_at')
                            ->label('Created at')
                            ->content(fn (PegawaiEksternal $record): ?string => $record->created_at?->diffForHumans()),

                        Forms\Components\Placeholder::make('updated_at')
                            ->label('Last modified at')
                            ->content(fn (PegawaiEksternal $record): ?string => $record->updated_at?->diffForHumans()),
                    ])
                    ->columnSpan(['lg' => 1])
                    ->hidden(fn (?PegawaiEksternal $record) => $record === null),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_aktif',1))
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto Pegawai'),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->description(fn (PegawaiEksternal $record): string => $record->nama_lengkap)
                    ->searchable(isIndividual: true, isGlobal: true)
                    ->copyable()
                    ->copyMessage('Nama berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->sortable(),
                Tables\Columns\TextColumn::make('nip_baru')
                    ->label('NIP')
                    ->copyable()
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->sortable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->copyable()
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('golongan.nama_golongan')
                    ->label('Pangkat/Golongan')
                    // ->description(fn (PegawaiEksternal $record): string => $record->golongan->pangkat)
                    ->copyable()
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_jabatan')
                    ->label('Jabatan')
                    ->copyable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('poksi.name')
                    ->label('Poksi')
                    ->copyable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->icon('heroicon-m-envelope')
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Alamat Email berhasil dicopy')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('tempat_tanggal_lahir')
                    ->sortable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('agama.nama_agama')
                    ->sortable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->sortable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('pernikahan.nama_status_pernikahan')
                    ->label('Status Pernikahan')
                    ->copyable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('suku.nama_suku_bangsa')
                    ->label('Suku Bangsa')
                    ->copyable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('golDarah.nama_golongan_darah')
                    ->label('Golongan Darah')
                    ->copyable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('pendidikan.nama_pendidikan')
                    ->label('Pendidikan Terakhir')
                    ->copyable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('npwp')
                    ->label('Nomor NPWP')
                    ->copyable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('telepon')
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Nomor Telepon berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ImageColumn::make('foto')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('format_address')
                    ->sortable()
                    ->copyable()
                    ->label('Alamat Lengkap')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('rekening')
                    // ->description(fn (PegawaiEksternal $record): string => $record->rekening)
                    ->sortable()
                    ->copyable()
                    ->label('Nomor Rekening')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('bank')
                    ->sortable()
                    ->copyable()
                    ->label('Nama Bank')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ToggleColumn::make('is_aktif')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\SelectFilter::make('is_aktif')
                    ->label('Pegawai Aktif')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Tidak Aktif',
                    ]),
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
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->label('Ubah')
                        ->requiresConfirmation()
                        ->icon('heroicon-o-pencil-square'),
                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus')
                        ->requiresConfirmation()
                        ->icon('heroicon-o-trash')
                ])
                
            ], position: ActionsPosition::BeforeColumns)
            ->groupedBulkActions([
                // Tables\Actions\DeleteBulkAction::make()
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPegawaiEksternals::route('/'),
            'create' => Pages\CreatePegawaiEksternal::route('/create'),
            'edit' => Pages\EditPegawaiEksternal::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['nama', 'nama_lengkap'];
    }
}
