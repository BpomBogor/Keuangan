<?php

namespace App\Filament\Resources\Master\PegawaiEksternalResource\RelationManagers;

use Akaunting\Money\Currency;
use App\Filament\Resources\Master\SurtugResource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'rekening';
    protected static ?string $recordTitleAttribute = 'reference';
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nomor')
                    ->label('Nomor Rekening')
                    ->required(),
                Forms\Components\TextInput::make('bank')
                    ->label('Nama Bank')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor')
                ->label('Nomor Rekening'),
                Tables\Columns\TextColumn::make('bank')
                ->label('Nama Bank'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->groupedBulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
