<?php

namespace App\Filament\App\Resources\Surtug;

use App\Filament\App\Resources\Laporan\LaporanResource;
use App\Filament\App\Resources\Surtug\SurtugResource\Pages;
use App\Filament\App\Resources\Surtug\SurtugResource\RelationManagers;
use App\Filament\App\Resources\Surtug\SurtugResource\Widgets\SurtugStats;
use App\Models\Laporan\Laporan;
use App\Models\Master\Kertaskerja;
use App\Models\Master\Pegawai;
use App\Models\Master\Penandatangan;
use App\Models\Master\PenandatanganSPD;
use App\Models\Master\Penanggungjawab;
use App\Models\Master\PjbKeuangan;
use App\Models\Surtug\City;
use App\Models\Surtug\Penginapan;
use App\Models\Surtug\Representatif;
use App\Models\Surtug\State;
use App\Models\Surtug\Transport;
use App\Models\Surtug\UangHarian;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Support\Enums\ActionSize;
use Filament\Tables;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\HtmlString;
// use FontLib\Font;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpWord\DOMDocument;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\Writer\Word2007;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\TemplateProcessor;

class SurtugResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $slug = 'surtug/internal';

    protected static ?string $recordTitleAttribute = 'no_bukti';

    protected static ?string $navigationGroup = 'Surat Tugas';

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'ST Internal';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make()->schema(static::getFormSchema())->columns(2), 
                        Forms\Components\Section::make('Daftar Petugas')->schema(static::getFormSchema('nominatif')), 
                        Forms\Components\Section::make('Menimbang dan Dasar')->schema(static::getFormSchema('kontenMenimbang')),
                        Forms\Components\Section::make('Laporan Perjalanan')->schema(static::getFormSchema('laporan'))->columns(2), 
                    ])
                    // ->columnSpan(['lg' => fn (Transaction $record) => $record === null ? 3 : 2]),
                    ->columnSpan('full'),

                Forms\Components\Section::make()
                    ->schema([Forms\Components\Placeholder::make('created_at')->label('Created at')->content(fn(Transaction $record): ?string => $record->created_at?->diffForHumans()), Forms\Components\Placeholder::make('updated_at')->label('Last modified at')->content(fn(Transaction $record): ?string => $record->updated_at?->diffForHumans())])
                    ->columnSpan(['lg' => 1])
                    ->hidden(fn(Transaction $record) => $record === null),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn(Builder $query): Builder => $query
                    ->orderBy('tgl_bukti', 'DESC')
                    ->where('poksi_id', Auth::user()->poksi_id)
                    ->where('is_internal', 1),
            )
            ->columns([
                Tables\Columns\ToggleColumn::make('is_tagihan')->label('Tagihkan'),
                Tables\Columns\ToggleColumn::make('is_um')->label('Klaim UM'),
                Tables\Columns\TextColumn::make('no_bukti')
                    ->label('Nomor/Tgl Surat Tugas')
                    ->description(function ($record) {
                        $data = tanggal_local("{$record->tgl_bukti}");
                        $html = new HtmlString($data);

                        return $html;
                    })
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor ST berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->sortable()
                    ->visibleFrom('md'),
                Tables\Columns\TextColumn::make('nominatif.pegawai.nama')
                    ->label('Nama Petugas')
                    ->searchable()
                    ->listWithLineBreaks()
                    ->bulleted()
                    ->visibleFrom('md'),
                Tables\Columns\TextColumn::make('lama_tugas')
                    ->label('Lama Tugas')
                    ->suffix(' hari')
                    ->searchable()
                    ->visibleFrom('md'),
                Tables\Columns\TextColumn::make('jenis_tagihan')
                    ->badge()->color(
                        fn(string $state): string => match ($state) {
                            'Awal' => 'success',
                            'Rampung' => 'warning',
                        },
                    )
                    ->visibleFrom('md'),
                Tables\Columns\TextColumn::make('tgl_berangkat')->label('Tanggal Awal Tugas')->dateTime('d F Y')->searchable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('tgl_kembali')->label('Tanggal Akhir Tugas')->dateTime('d F Y')->searchable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pengentri')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('penandatangan.name')
                    ->description(function ($record) {
                        $data = "{$record->penandatangan->jabatan}";
                        $html = new HtmlString($data);

                        return $html;
                    })
                    ->searchable()
                    ->sortable()
                    ->visibleFrom('md'),
                Tables\Columns\TextColumn::make('maksud.maksud')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('country.name')->label('Negara')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('state.name')->label('Provinsi')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('city.name')->label('Kota')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('city2.name')->label('Kota Berikutnya')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                Tables\Filters\TrashedFilter::make(),

                Tables\Filters\Filter::make('tgl_bukti')
                    ->form([Forms\Components\DatePicker::make('tanggal_berangkat')->placeholder(fn($state): string => 'Dec 18, ' . now()->subYear()->format('Y')), Forms\Components\DatePicker::make('tanggal_kembali')->placeholder(fn($state): string => now()->format('M d, Y'))])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['tanggal_berangkat'] ?? null, fn(Builder $query, $date): Builder => $query->whereDate('tgl_berangkat', '>=', $date))->when($data['tanggal_kembali'] ?? null, fn(Builder $query, $date): Builder => $query->whereDate('tgl_kembali', '<=', $date));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] ?? null) {
                            $indicators['created_from'] = 'Order from ' . Carbon::parse($data['created_from'])->toFormattedDateString();
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators['created_until'] = 'Order until ' . Carbon::parse($data['created_until'])->toFormattedDateString();
                        }

                        return $indicators;
                    }),
            ])
            ->actions(
                [
                    Tables\Actions\ActionGroup::make([
                        Tables\Actions\ViewAction::make()->label('Lihat Data'),
                        Tables\Actions\EditAction::make()->label('Input Nominatif & LHP')->hidden(fn(Transaction $record) => $record->getAttribute('jenis_tagihan' == 'Awal')),
                        Tables\Actions\DeleteAction::make()->label('Hapus Surat Tugas'),
                    ])->icon('heroicon-m-bars-3'),
                    Tables\Actions\ActionGroup::make([
                        Tables\Actions\Action::make('cetak_nominatif')
                            ->label('Cetak Nominatif')
                            ->visible(fn(Transaction $record) => $record->getAttribute('jenis_tagihan' == 'Awal'))
                            ->requiresConfirmation()
                            ->modalIcon('heroicon-o-printer')
                            ->icon('heroicon-o-printer')
                            ->action(fn(Transaction $record) => SurtugResource::printNominatif($record))
                            ->visible(fn(Transaction $record) => 
                                $record->nominatif->every(fn($nominatif) => 
                                    $nominatif->biayaTransport()->exists() &&
                                    $nominatif->biayaUangHarian()->exists() &&
                                    $nominatif->biayaPenginapan()->exists() &&
                                    $nominatif->biayaRepresentatif()->exists()
                                )
                            ),
                        Tables\Actions\Action::make('cetak_st_pdf')
                            ->label('Cetak ST (PDF)')
                            ->requiresConfirmation()
                            ->modalIcon('heroicon-o-printer')
                            ->icon('heroicon-o-printer')
                            ->action(fn(Transaction $record) => SurtugResource::printST($record)),
                            
                        Tables\Actions\Action::make('generate-docx')
                            ->label('Cetak ST (DOCX)')
                            ->requiresConfirmation()
                            ->modalIcon('heroicon-o-printer')
                            ->icon('heroicon-o-printer')
                            ->action(function (Transaction $record) {
                                return SurtugResource::generateDocx($record);
                            })
                        ->requiresConfirmation()
                        ->modalHeading('Cetak Surat Tugas DOCX')
                        ->modalButton('Cetak'),
                    ])
                        ->button()
                        ->label('Cetak')
                        ->size(ActionSize::Small)
                        ->color('gray'),
                ],
                position: ActionsPosition::BeforeColumns,
            )
            ->groupedBulkActions([Tables\Actions\DeleteBulkAction::make()])
            ->groups([Tables\Grouping\Group::make('created_at')->label('Tanggal Dibuat')->date()->collapsible()]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\NominatifsRelationManager::class, RelationManagers\KontenMenimbangsRelationManager::class, RelationManagers\KontenDasarsRelationManager::class];
    }

    public static function getWidgets(): array
    {
        return [SurtugStats::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSurtugs::route('/'),
            'create' => Pages\CreateSurtug::route('/create'),
            'edit' => Pages\EditSurtug::route('/{record}/edit'),
            // 'view' => Pages\SortSurtug::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScope(SoftDeletingScope::class);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['no_bukti', 'pegawai.nama'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'pegawai' => optional($record->pegawai)->nama,
        ];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['pegawai.nama_lengkap', 'no_bukti']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::$model::query(fn(Builder $query): Builder => $query->where('poksi_id', Auth::user()->poksi_id))->where('is_internal', 1)->count();
    }

    public static function getFormSchema(?string $section = null): array
    {
        if ($section === 'nominatif') {
            return [
                Forms\Components\Toggle::make('mak_eksternal')->label('Sumber Dana Eksternal')->live(),

                Forms\Components\Group::make([Forms\Components\TextInput::make('nama_satker')->default('Balai Besar POM di Bandung')])->visible(fn(\Filament\Forms\Get $get): bool => $get('mak_eksternal')),

                Forms\Components\Group::make([
                    Forms\Components\Select::make('mak_id')
                        ->label('Kode Anggaran')
                        ->options(Kertaskerja::all()->pluck('kode_anggaran', 'id'))
                        ->reactive()
                        ->afterStateUpdated(function ($state, Set $set) {
                            if (blank($state)) {
                                return;
                            }
                            $data = Kertaskerja::find($state);
                            $set('mak', $data->kode_mak);
                            $set('detail_mak', $data->detail_akun);
                        })
                        ->searchable(),

                    Forms\Components\TextInput::make('mak')->label('Kode MAK')->disabled()->dehydrated()->columns(2),
                    Forms\Components\TextInput::make('detail_mak')->label('Detail MAK')->disabled()->dehydrated()->columns(2),
                ])->hidden(fn(\Filament\Forms\Get $get): bool => $get('mak_eksternal')),
                Forms\Components\Repeater::make('nominatif')
                    ->label('Petugas')
                    ->relationship()
                    ->schema([
                        Forms\Components\Select::make('pegawai_id')
                            ->label('Pegawai')
                            ->options(Pegawai::where('is_aktif', 1)->pluck('nama', 'id'))
                            ->required()
                            ->reactive()
                            // ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('jabatan', Pegawai::find($state)?->jabatan_id ?? 0))
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (blank($state)) {
                                    return;
                                }
                                $pegawai = Pegawai::find($state);
                                $set('jabatan', $pegawai->jabatan_id);
                                $set('nama', $pegawai->nama_lengkap);
                            })
                            ->columnSpan([
                                'md' => 10,
                            ])
                            ->searchable(),

                        Forms\Components\Hidden::make('jabatan')->required(),
                        Forms\Components\Hidden::make('nama')->required(),
                    ])
                    ->orderable()
                    ->defaultItems(1)
                    ->disableLabel()
                    ->columns([
                        'md' => 10,
                    ])
                    ->required(),
            ];
        }

        if ($section === 'kontenMenimbang') {
            return [
                Forms\Components\Repeater::make('kontenMenimbang')
                    ->label('Menimbang')
                    // ->collapsed()
                    ->relationship()
                    ->schema([
                        Forms\Components\Select::make('menimbang_id')
                            ->label('Menimbang')
                            ->relationship('menimbang', 'menimbang')
                            ->searchable()
                            ->preload()
                            ->searchable()
                            ->createOptionForm([Forms\Components\TextInput::make('menimbang')->label('Menimbang')->required()]),
                    ])
                    ->orderable()
                    ->defaultItems(1)
                    ->disableLabel()
                    ->columns('full')
                    ->required(),
                Forms\Components\Repeater::make('kontenDasar')
                    ->label('Dasar')
                    // ->collapsed()
                    ->relationship()
                    ->schema([
                        Forms\Components\Select::make('dasar_id')
                            ->label('Dasar Surat Tugas')
                            ->relationship('dasar', 'dasar')
                            ->searchable()
                            ->preload()
                            ->searchable()
                            ->createOptionForm([Forms\Components\TextInput::make('dasar')->label('Dasar')->required()]),
                    ])
                    ->orderable()
                    ->defaultItems(1)
                    ->disableLabel()
                    ->columns('full')
                    ->required(),
            ];
        }

        if ($section === 'laporan') {
            return [
                Forms\Components\Section::make('Uraian Kegiatan')
                ->schema([
                    Forms\Components\RichEditor::make('uraian_kegiatan')
                    ->label('Uraian Kegiatan'),
                    Forms\Components\FileUpload::make('foto_kegiatan')
                    ->label('Foto Kegiatan')
                    ->multiple()
                    ->directory('foto_kegiatan')
                    ->storeFileNamesIn('foto_kegiatan')
                    ->enableReordering(),
                ])
            ];
        }

        return [
            Forms\Components\Hidden::make('user_id')->default(Auth::user()->id),

            Forms\Components\Hidden::make('is_internal')->default(1),

            Forms\Components\Hidden::make('is_awal')->default(0),

            Forms\Components\Hidden::make('poksi_id')->default(Auth::user()->poksi_id),

            Forms\Components\Hidden::make('kode_transaksi')
                ->label('Kode Transaksi')
                ->default('TR-' . random_int(100000, 999999))
                ->disabled()
                ->dehydrated()
                ->required(),

            Forms\Components\Section::make('Data Surat Tugas')
                ->schema([
                    Forms\Components\TextInput::make('no_bukti')->label('Nomor Surat Tugas')->hint(new HtmlString('<a href="https://sipanda.pom.go.id" target="blank" style="color: orange;">Buka Sipanda</a>'))->required(),

                    Forms\Components\DatePicker::make('tgl_bukti')->label('Tanggal Surat Tugas')->default(now())->native(false)->displayFormat('d F Y')->closeOnDateSelection()->required(),
                    Forms\Components\DatePicker::make('tgl_berangkat')->label('Tanggal Awal Tugas')->native(false)->displayFormat('d F Y')->closeOnDateSelection()->required(),

                    Forms\Components\DatePicker::make('tgl_kembali')->label('Tanggal Akhir Tugas')->native(false)->displayFormat('d F Y')->closeOnDateSelection()->required(),
                    Forms\Components\Hidden::make('lama_tugas')->formatStateUsing(fn(Get $get) => Carbon::parse($get('tgl_berangkat'))->diffInDays(Carbon::parse($get('tgl_kembali'))) + 1)->dehydrateStateUsing(fn(Get $get) => Carbon::parse($get('tgl_berangkat'))->diffInDays(Carbon::parse($get('tgl_kembali'))) + 1)->dehydrated(true)->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Tujuan Surat Tugas')
                ->schema([
                    Forms\Components\Select::make('tujuan')
                        ->label('Tujuan')
                        ->options([
                            'DN' => 'Dalam Negeri',
                            'LN' => 'Luar Negeri',
                        ])
                        ->required()
                        ->searchable()
                        ->live()
                        ->afterStateUpdated(fn(Set $set) => $set('country_id', 102)),
                    Forms\Components\Select::make('country_id')
                        ->label('Negara Tujuan')
                        ->relationship(name: 'country', titleAttribute: 'name')
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('state_id', null);
                            $set('city_id', null);
                            $set('city_id2', null);
                        })
                        ->required(),
                    Forms\Components\Select::make('state_id')->label('Provinsi Tujuan')->options(fn(Get $get): Collection => State::query()->where('country_id', $get('country_id'))->pluck('name', 'id'))->searchable()->preload()->live()->afterStateUpdated(fn(Set $set) => $set('city_id', null))->required(),
                    Forms\Components\Select::make('city_id')->label('Kota Tujuan')->options(fn(Get $get): Collection => City::query()->where('state_id', $get('state_id'))->pluck('name', 'id'))->searchable()->preload()->required(),
                    Forms\Components\Select::make('city_id2')->label('Kota Tujuan Berikutnya (kosongkan bila tidak ada)')->options(fn(Get $get): Collection => City::query()->where('state_id', $get('state_id'))->pluck('name', 'id'))->searchable()->preload(),
                    Forms\Components\Select::make('maksud_id')
                        ->label('Maksud Tugas')
                        ->options(
                            \App\Models\Surtug\Maksud::whereNotNull('maksud')->pluck('maksud', 'id')
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->createOptionForm([
                            Forms\Components\TextInput::make('maksud')
                                ->label('Maksud Tugas')
                                ->required()
                        ])
                        ->createOptionUsing(function (array $data) {
                            $maksud = \App\Models\Surtug\Maksud::create([
                                'maksud' => $data['maksud'],
                            ]);
                            return $maksud->id;
                        }),
                    ])
                ->columns(2),

            Forms\Components\Section::make('Penanggung Jawab')
                ->schema([
                    Forms\Components\Select::make('penandatangan_id')
                        ->label('Penandatangan Surat Tugas')
                        ->options(Penandatangan::all()->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->relationship('penandatangan', 'name')
                        ->createOptionForm([
                            Forms\Components\Select::make('name_id')
                                ->label('Pegawai')
                                ->options(Pegawai::query()->where('is_aktif', 1)->pluck('nama', 'id'))
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (blank($state)) {
                                        return;
                                    }
                                    $pegawai = Pegawai::find($state);
                                    $set('name', $pegawai->nama_lengkap);
                                })
                                ->searchable(),

                            Forms\Components\TextInput::make('name')->label('Nama Pegawai')->required()->columns(2),
                            Forms\Components\Select::make('jabatan')
                                ->label('Jabatan Penandatangan')
                                ->required()
                                ->columns(2)
                                ->searchable()
                                ->options([
                                    'Kepala Balai Besar Pengawas Obat dan Makanan di Bandung' => 'Kepala Balai Besar Pengawas Obat dan Makanan di Bandung',
                                    'Plh. Kepala Balai Besar Pengawas Obat dan Makanan di Bandung' => 'Plh. Kepala Balai Besar Pengawas Obat dan Makanan di Bandung',
                                    'Plt. Kepala Balai Besar Pengawas Obat dan Makanan di Bandung' => 'Plt. Kepala Balai Besar Pengawas Obat dan Makanan di Bandung',
                                ]),
                        ])
                        ->createOptionAction(function (Forms\Components\Actions\Action $action) {
                            return $action->modalHeading('Tambah Penandatangan')->modalButton('Tambah Penandatangan')->modalWidth('lg');
                        }),

                    Forms\Components\Select::make('penandatangan_spd_id')
                        ->label('Penandatangan SPD')
                        ->options(PenandatanganSPD::all()->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->relationship('penandatanganSpd', 'name')
                        ->createOptionForm([
                            Forms\Components\Select::make('name_id')
                                ->label('Pegawai')
                                ->options(Pegawai::query()->where('is_aktif', 1)->pluck('nama', 'id'))
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (blank($state)) {
                                        return;
                                    }
                                    $pegawai = Pegawai::find($state);
                                    $set('name', $pegawai->nama_lengkap);
                                    $set('nip', $pegawai->nip);
                                    $set('jabatan', $pegawai->jabatan->nama_jabatan);
                                })
                                ->searchable(),

                            Forms\Components\TextInput::make('name')->label('Nama Pegawai')->required()->columns(2),
                            Forms\Components\TextInput::make('nip')->label('NIP Pegawai')->required()->columns(2),
                            Forms\Components\TextInput::make('jabatan')->label('Jabatan Penandatangan')->required()->columns(2),
                        ])
                        ->createOptionAction(function (Forms\Components\Actions\Action $action) {
                            return $action->modalHeading('Tambah Penandatangan')->modalButton('Tambah Penandatangan')->modalWidth('lg');
                        }),

                    Forms\Components\Select::make('pjkegiatan_id')
                        ->label('Penanggung Jawab Kegiatan')
                        ->options(Penanggungjawab::all()->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->relationship('penanggungjawab', 'name')
                        ->createOptionForm([
                            Forms\Components\Select::make('name_id')
                                ->label('Pegawai')
                                ->options(Pegawai::where('is_aktif', 1)->pluck('nama', 'id'))
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (blank($state)) {
                                        return;
                                    }
                                    $pegawai = Pegawai::find($state);
                                    $set('name', $pegawai->nama_lengkap);
                                    $set('nip', $pegawai->nip_baru);
                                    $set('jabatan', $pegawai->jabatan->nama_jabatan);
                                })
                                ->searchable(),

                            Forms\Components\Hidden::make('name')->label('Nama Pegawai')->required()->columns(2),
                            Forms\Components\TextInput::make('nip')->label('NIP Pegawai')->required()->columns(2),
                            Forms\Components\TextInput::make('jabatan')->label('Jabatan')->required()->columns(2),
                        ])
                        ->createOptionAction(function (Forms\Components\Actions\Action $action) {
                            return $action->modalHeading('Tambah Penanggungjawab Kegiatan')->modalButton('Tambah Penanggungjawab Kegiatan')->modalWidth('lg');
                        }),

                    Forms\Components\Select::make('ppk_id')
                        ->label('Nama PPK')
                        ->options(PjbKeuangan::where('jabatan_keuangan', 'PPK')->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        // ->relationship('ppk', 'name')
                        ->createOptionForm([
                            Forms\Components\Select::make('name_id')
                                ->label('Pegawai')
                                ->options(Pegawai::where('is_aktif', 1)->pluck('nama', 'id'))
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, Set $set) {
                                    if (blank($state)) {
                                        return;
                                    }
                                    $pegawai = Pegawai::find($state);
                                    $set('name', $pegawai->nama_lengkap);
                                    $set('nip', $pegawai->nip_baru);
                                    $set('jabatan', $pegawai->jabatan->nama_jabatan);
                                })
                                ->searchable(),

                            Forms\Components\TextInput::make('name')->label('Nama Pegawai')->required()->columns(2),
                            Forms\Components\TextInput::make('nip')->label('NIP Pegawai')->required()->columns(2),
                            Forms\Components\TextInput::make('jabatan')->label('Jabatan')->required()->columns(2),
                            Forms\Components\Select::make('jabatan_keuangan')
                                ->label('Jabatan dalam Keuangan')
                                ->required()
                                ->columns(2)
                                ->searchable()
                                ->options([
                                    'PPK' => 'PPK',
                                    'PPSPM' => 'PPSPM',
                                    'Bendahara' => 'Bendahara',
                                    'PPABP' => 'PPABP',
                                ]),
                        ])
                        ->createOptionAction(function (Forms\Components\Actions\Action $action) {
                            return $action->modalHeading('Tambah PPK')->modalButton('Tambah PPK')->modalWidth('lg');
                        }),
                    Forms\Components\Select::make('bendahara_id')->label('Bendahara')->options(PjbKeuangan::where('jabatan_keuangan', 'Bendahara')->pluck('name', 'id'))->searchable()->preload()->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Jenis Tagihan')
                ->schema([
                    Forms\Components\Select::make('jenis')
                        ->label('Jenis')
                        ->searchable()
                        ->options([
                            'LS' => 'LS',
                            'UP' => 'UP',
                        ]),
                    Forms\Components\Select::make('jenis_tagihan')
                        ->label('Jenis Tagihan')
                        ->searchable()
                        ->options([
                            'Awal' => 'Awal',
                            'Rampung' => 'Rampung',
                            // 'Biasa' => 'Biasa',
                        ]),
                ])
                ->columns(2),
        ];
    }

    public static function printNominatif(Transaction $data)
    {
        $tgl_cetak = now();
        $surtug = Transaction::with('nominatif')->get();
        $fileName = "Nominatif_{$data->no_bukti}.pdf";

        // $jumlah_transport = DB::table('biaya_transport')
        //     ->join('transaction_items', 'biaya_transport.transaction_item_id', '=', 'transaction_items.id')
        //     ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
        //     ->where('transaction_items.transaction_id', '=', $data->id)
        //     ->where('biaya_transport.transaction_item_id', '=', 'transantion_items.id')
        //     ->sum('biaya_transport.total');

        $jumlah_transport = DB::table('biaya_transport')
            ->join('transaction_items', 'biaya_transport.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->where('biaya_transport.transaction_item_id', '=', 'transantion_items.id')
            ->select(
                DB::raw('SUM(total) as jumlah_transport'),
                // DB::raw('SUM(total * harga) as total_harga')
            )
            ->get();
        
        // $jumlah_transport = TransactionItem::where('transaction_id', $data->id)->withCount('biayaTransport')->get('total');

        $total_transport = DB::table('biaya_transport')
            ->join('transaction_items', 'biaya_transport.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_transport.total');
        $total_penginapan = DB::table('biaya_penginapan')
            ->join('transaction_items', 'biaya_penginapan.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_penginapan.total');
        $total_uang_harian = DB::table('biaya_uang_harian')
            ->join('transaction_items', 'biaya_uang_harian.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_uang_harian.total');
        $total_representatif = DB::table('biaya_representatif')
            ->join('transaction_items', 'biaya_representatif.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_representatif.total');

        $total_nominatif = $total_transport + $total_penginapan + $total_uang_harian + $total_representatif;

        $pdf = PDF::loadView('form.internal.nominatif', compact('tgl_cetak', 'surtug', 'data', 'total_transport', 'total_penginapan', 'total_uang_harian', 'total_representatif', 'total_nominatif','jumlah_transport'))->setPaper('array(0,0,609.4488,935.433)', 'landscape');

        // return $pdf->stream();
        return response()->streamDownload(fn() => print $pdf->output(), $fileName);
    }

    public static function printST(Transaction $data)
    {
        $tgl_cetak = now();
        $surtug = Transaction::with('nominatif', 'kontenMenimbang', 'kontenDasar')->get();
        $fileName = "ST_{$tgl_cetak}.pdf";

        $pdf = PDF::loadView('form.internal.st', compact('tgl_cetak', 'surtug', 'data'))
                    ->setPaper('folio', 'portrait')
                    ->setOption([
                        'fontDir' => public_path('/assets/fonts'),
                        'fontCache' => public_path('/assets/fonts'),
                        'defaultFont' => 'Bookman'
                    ]);
        
            
        // return $pdf->stream();
        return response()->streamDownload(fn() => print $pdf->output(), $fileName);
    }

    public static function printLHP(Transaction $data)
    {
        $tgl_cetak = now();
        $surtug = Transaction::with('nominatif', 'kontenMenimbang', 'kontenDasar')->get();
        $images = $data->foto_kegiatan;
        $jml_nominatif = TransactionItem::where('transaction_id', $data->id)->count();
        $fileName = "LHP_{$tgl_cetak}.pdf";

        $pdf = PDF::loadView('form.internal.laporan-perjalanan', compact('tgl_cetak', 'surtug', 'images', 'jml_nominatif', 'data'))->setPaper('folio', 'portrait');

        // return $pdf->stream();
        return response()->streamDownload(fn() => print $pdf->output(), $fileName);
    }

    public static function generateDocx(Transaction $record)
    {
        $templatePath = public_path('format-st.docx');
        $templateProcessor = new TemplateProcessor($templatePath);

        // Populate the template with data
        $templateProcessor->setValue('tahun', $record->tahun_anggaran);
        $templateProcessor->setValue('record_id', $record->id);
        $templateProcessor->setValue('no_bukti', $record->no_bukti);
        $templateProcessor->setValue('tgl_bukti', tanggal_local($record->tgl_bukti));
        $templateProcessor->setValue('tgl_berangkat', tanggal_local($record->tgl_berangkat));
        $templateProcessor->setValue('tgl_kembali', tanggal_local($record->tgl_kembali));
        $templateProcessor->setValue('maksud', $record->maksud->maksud);
        $templateProcessor->setValue('mak', $record->mak);
        $templateProcessor->setValue('kota', $record->city->name);
        $templateProcessor->setValue('jabatan_penandatangan', $record->penandatangan->jabatan);
        $templateProcessor->setValue('penandatangan', $record->penandatangan->name);
        $templateProcessor->setValue('nip_penandatangan', $record->penandatangan->nip);

        $templateProcessor->cloneRow('menimbang', count($record->kontenMenimbang));
        foreach ($record->kontenMenimbang as $index => $item) {
            if ($index == 0) {
                $templateProcessor->setValue('a#' . ($index + 1), 'Menimbang');
                $templateProcessor->setValue('b#' . ($index + 1), ':');
            } else {
                $templateProcessor->setValue('a#' . ($index + 1), '');
                $templateProcessor->setValue('b#' . ($index + 1), '');
            }
            $templateProcessor->setValue('c#' . ($index + 1), chr(96 + $index + 1));
            $templateProcessor->setValue('menimbang#' . ($index + 1), $item->menimbang->menimbang);
        }

        $templateProcessor->cloneRow('dasar', count($record->kontenDasar));
        foreach ($record->kontenDasar as $index => $item) {
            if ($index == 0) {
                $templateProcessor->setValue('d#' . ($index + 1), 'Dasar');
                $templateProcessor->setValue('e#' . ($index + 1), ':');
            } else {
                $templateProcessor->setValue('d#' . ($index + 1), '');
                $templateProcessor->setValue('e#' . ($index + 1), '');
            }
            $templateProcessor->setValue('f#' . ($index + 1), $index + 1);
            $templateProcessor->setValue('dasar#' . ($index + 1), $item->dasar->dasar);
        }

        $templateProcessor->cloneRow('nominatif_name', count($record->nominatif));
        foreach ($record->nominatif as $index => $item) {
            $templateProcessor->setValue('loop#' . ($index + 1), $index + 1);
    
            $pegawai = $item->pegawai ?? null;
            $pegawaiEksternal = $item->pegawaiEksternal ?? null;

            $namaLengkap = $pegawai->nama_lengkap ?? $pegawaiEksternal->nama_lengkap ?? '-';
            $nipBaru = $pegawai->nip_baru ?? $pegawaiEksternal->nip_baru ?? '-';
            // $golongan = $pegawai->golongan->pangkat . " / " . $pegawai->golongan->nama_golongan ?? ($pegawaiEksternal->golongan->pangkat ?? '-') . " / " . ($pegawaiEksternal->golongan->nama_golongan ?? '-');
            $golongan = '';

            if ($pegawai) {
                $golongan = $pegawai->golongan->pangkat . " / " . $pegawai->golongan->nama_golongan;
            } elseif ($pegawaiEksternal) {
                $golongan = ($pegawaiEksternal->golongan->pangkat ?? '-') . " / " . ($pegawaiEksternal->golongan->nama_golongan ?? '-');
            } else {
                $golongan = '- / -';
            }
            
            $jabatan = $pegawai->jabatan->nama_jabatan ?? ($pegawaiEksternal->jabatan->nama_jabatan ?? '-');

            $templateProcessor->setValue('nominatif_name#' . ($index + 1), $namaLengkap);
            $templateProcessor->setValue('nominatif_nip#' . ($index + 1), $nipBaru);
            $templateProcessor->setValue('nominatif_golongan#' . ($index + 1), $golongan);
            $templateProcessor->setValue('nominatif_jabatan#' . ($index + 1), $jabatan);
        }

        $fileName = 'ST_' . $record->no_bukti . '_'. $record->tgl_bukti .'.docx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $templateProcessor->saveAs($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
}
