<?php

namespace App\Filament\Resources\Master;

use Althinect\FilamentSpatieRolesPermissions\Resources\RoleResource;
use App\Filament\Resources\Master\UserResource\Pages;
use App\Filament\Resources\Master\UserResource\RelationManagers;
use App\Models\ModelHasRoles;
use App\Models\Master\Pegawai;
use App\Models\Role;
use App\Models\User;
use Closure;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Pages\Page;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $slug = 'master/user';
    protected static ?string $navigationGroup = 'Aplikasi';
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?int $navigationSort = 1;

    public static function shouldRegisterNavigation(): bool
    {
        if(auth()->user()->is_admin) {
            return true;
        }
            return false;
    }

    public static function canViewAny(): bool 
    {
        if(auth()->user()->is_admin) {
            return true;
        }
            return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return static::$model::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        Select::make('name_id')
                            ->label('Nama Pegawai')
                            ->options(Pegawai::where('is_aktif', 1)->pluck('nama', 'id'))
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (blank($state)) return;
                                $pegawai = Pegawai::find($state);

                                $set('name', $pegawai->nama_lengkap);
                                $set('email', $pegawai->email);
                                $set('nip', $pegawai->nip_baru);
                                $set('poksi_id', $pegawai->poksi_id);
                                $set('password', $pegawai->nip_baru);
                            }),
                        TextInput::make('name')->label('Nama Pegawai'),
                        TextInput::make('email')->label('Alamat E-mail'),
                        TextInput::make('nip')->label('NIP'),
                        Hidden::make('poksi_id'),
                        TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->required(fn (Page $livewire): bool => $livewire instanceof CreateRecord),
                        Select::make('roles')->multiple()
                            ->relationship('roles', 'name')
                            ->searchable()
                            ->preload(),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('No')
                    ->rowIndex(),
                TextColumn::make('name')
                    ->label('Nama Pegawai')
                    ->searchable(),
                TextColumn::make('nip')
                    ->label('NIP Pegawai')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Alamat Email')
                    ->icon('heroicon-m-envelope')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label('Role Pengguna')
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
