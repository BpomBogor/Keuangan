<?php

namespace App\Filament\App\Resources\Transaction;

use Closure;
use App\Filament\App\Resources\Transaction\LsRampungResource\Pages;
use App\Filament\App\Resources\Transaction\LsRampungResource\RelationManagers;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionItem;
use App\Models\User;
use DateTime;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Squire\Models\Currency;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Support\Enums\ActionSize;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;

use function Filament\Support\format_number;

class LsRampungResource extends Resource
{
    protected static ?string $model = Transaction::class;
    protected static ?string $slug = 'perjadin/lsrampung';
    protected static ?string $recordTitleAttribute = 'no_transaksi';
    protected static ?string $navigationGroup = 'Tagihan';
    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Perjadin LS Rampung';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make()
                            ->schema(static::getFormSchema())
                            ->columns(2),
                    ])
                    ->columnSpan('full'),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->orderBy('updated_at', 'DESC')->where('poksi_id', Auth::user()->poksi_id)->where('jenis', 'LS')->where('jenis_tagihan', 'Rampung')->where('is_tagihan', 1))
            ->columns([
                Tables\Columns\TextColumn::make('is_internal')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                            "1" => 'primary',
                            "0" => 'warning'
                        },
                    )
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                            "1" => 'Internal',
                            "0" => 'Eksternal'
                        },
                    )
                    ->icon(static function ($state): string {
                        if($state === 1) {
                            return 'heroicon-o-envelope';
                        }
                        
                        return 'heroicon-o-envelope-open';
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('kode_transaksi')
                    ->label('Kode/Tgl')
                    ->placeholder('Tidak ada data')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Kode berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_transaksi')
                    ->label('Tanggal Transaksi')
                    ->placeholder('Belum Entri Data')
                    ->dateTime('d F Y')
                    ->searchable(),
                Tables\Columns\TextColumn::make('no_bukti')
                    ->label('Nomor Surat Tugas')
                    ->description(fn (Transaction $record): string => tanggal_local($record->tgl_bukti))
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Kode berhasil dicopy')
                    ->copyMessageDuration(1500)
                    ->sortable(),
                Tables\Columns\Textcolumn::make('nominatif.pegawai.nama')
                    ->label('Daftar Petugas Internal')
                    ->listWithLineBreaks()
                    ->bulleted()
                    ->placeholder('Tidak ada data')
                    ->searchable(),
                Tables\Columns\Textcolumn::make('nominatif.pegawaiEksternal.nama')
                    ->label('Daftar Petugas Eksternal')
                    ->listWithLineBreaks()
                    ->bulleted()
                    ->placeholder('Tidak ada data')
                    ->searchable(),
                Tables\Columns\TextColumn::make('penanggungjawab.name')
                    ->label('Penanggung Jawab Kegiatan')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('ppk.name')
                    ->label('Pejabat Pembuat Komitmen')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('form')
                        ->label('Form Permohonan')
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (Transaction $record) => LsRampungResource::printForm($record)),
                    Tables\Actions\Action::make('cetak_nominatif')
                        ->label('Cetak Nominatif')
                        ->hidden(fn (Transaction $record) => $record->getAttribute('jenis_tagihan' == 'Rampung'))
                        ->requiresConfirmation()
                        ->modalIcon('heroicon-o-printer')
                        ->icon('heroicon-o-printer')
                        ->action(fn (Transaction $record) => LsRampungResource::printNominatif($record)),
                    Tables\Actions\DeleteAction::make()
                        ->label('Hapus Transaksi'),
                ])
                    ->hidden(fn (Transaction $record): ?string => $record->tgl_transaksi == null)
                    ->button()
                    ->label('Aksi')
                    ->size(ActionSize::Small)
                    ->color('gray'),
            ], position: ActionsPosition::BeforeColumns)
            ->groupedBulkActions([
                Tables\Actions\DeleteBulkAction::make()
            ])
            ->groups([
                Tables\Grouping\Group::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->date()
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers\DraftsRelationManager::class,
            RelationManagers\NominatifsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\Listlsrampungs::route('/'),
            'create' => Pages\Createlsrampung::route('/create'),
            'edit' => Pages\Editlsrampung::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScope(SoftDeletingScope::class);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['no_transaksi', 'pegawai.nama'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'pegawai' => optional($record->pegawai)->nama,
        ];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['no_transaksi']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::$model::query(fn (Builder $query): Builder => $query->where('poksi_id', Auth::user()->poksi_id))->where('jenis', 'LS')->where('jenis_tagihan', 'Rampung')->count();
    }

    public static function getFormSchema(string $section = null): array
    {
        return [
            Forms\Components\DatePicker::make('tgl_transaksi')
                ->label('Tanggal Transaksi')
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

            Forms\Components\Hidden::make('user_id')
                ->default(Auth::user()->id),

            Forms\Components\Hidden::make('jenis')
                ->default('LSA'),

            Forms\Components\Hidden::make('poksi_id')
                ->default(Auth::user()->poksi_id),

            Forms\Components\TextInput::make('kode_transaksi')
                ->label('Kode Transaksi')
                ->default('TR-' . random_int(100000, 999999))
                ->disabled()
                ->dehydrated()
                ->required(),

            Forms\Components\Select::make('no_bukti')
                ->label('Nomor Surat Tugas')
                ->searchable()
                ->options(Transaction::all()->where('jenis_tagihan', 'Rampung')->pluck('kode_transaksi', 'id'))
                ->searchable()
                ->preload()
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, Set $set) {
                    if (blank($state)) return;
                    $surtug = Transaction::find($state);
                    $set('no_bukti', $surtug->no_bukti);
                    $set('tgl_bukti', $surtug->tgl_bukti);
                })
                ->disabled()
                ->dehydrated(),

            Forms\Components\TextInput::make('no_bukti')
                ->label('Nomor ST')
                ->disabled()
                ->dehydrated()
                ->required()
                ->columns(2),

            Forms\Components\DatePicker::make('tgl_bukti')
                ->label('Tanggal ST')
                ->displayFormat('d F Y')
                ->disabled()
                ->dehydrated()
                ->required()
                ->columns(2),
        ];
    }

    public static function printForm(Transaction $data)
    {
        $tgl_cetak = now();
        $fileName  = "Form_Rekapitulasi_{$data->kode_transaksi}.pdf";

        $total_tagihan = TransactionItem::where('transaction_id', $data->id)->sum(DB::raw('nilai_tagihan'));

        $pdf = PDF::loadView('form.lsrampung.rekap', compact('tgl_cetak', 'data', 'total_tagihan'))->setPaper(array(0, 0, 609.4488, 935.433), 'portrait');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }


    public static function printNominatif(Transaction $data)
    {
        $tgl_cetak = now();
        $fileName  = "nominatif_{$tgl_cetak}.pdf";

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

        $total_transport_realisasi = DB::table('biaya_transport')
            ->join('transaction_items', 'biaya_transport.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_transport.total_realisasi');
        $total_penginapan_realisasi = DB::table('biaya_penginapan')
            ->join('transaction_items', 'biaya_penginapan.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_penginapan.total_realisasi');
        $total_uang_harian_realisasi = DB::table('biaya_uang_harian')
            ->join('transaction_items', 'biaya_uang_harian.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_uang_harian.total_realisasi');
        $total_representatif_realisasi = DB::table('biaya_representatif')
            ->join('transaction_items', 'biaya_representatif.transaction_item_id', '=', 'transaction_items.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transaction_items.transaction_id', '=', $data->id)
            ->sum('biaya_representatif.total_realisasi');
        $total_nominatif_realisasi = $total_transport_realisasi + $total_penginapan_realisasi + $total_uang_harian_realisasi + $total_representatif_realisasi;
        
        $total_pengembalian = $total_nominatif - $total_nominatif_realisasi;
        $total_kekurangan = $total_nominatif_realisasi - $total_nominatif;

        $pdf = PDF::loadView('form.lsrampung.nominatif', compact('tgl_cetak', 'data', 'total_transport', 'total_penginapan', 'total_uang_harian', 'total_representatif', 'total_nominatif', 'total_transport_realisasi', 'total_penginapan_realisasi', 'total_uang_harian_realisasi', 'total_representatif_realisasi', 'total_nominatif_realisasi', 'total_pengembalian', 'total_kekurangan'))->setPaper('array(0,0,609.4488,935.433)', 'landscape');
        return response()->streamDownload(fn () => print($pdf->output()), $fileName);
    }
}
