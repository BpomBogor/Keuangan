<?php

namespace App\Filament\App\Resources\Surtug\SurtugResource\Pages;

use App\Filament\App\Resources\Surtug\SurtugResource;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Wizard\Step;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;

class CreateSurtug extends CreateRecord
{
    use HasWizard;

    protected static string $resource = SurtugResource::class;

    protected function afterCreate(): void
    {
        $order = $this->record;

        Notification::make()
            ->title('Surat Tugas')
            ->icon('heroicon-o-shopping-bag')
            ->body("**ST {$order->no_st} sudah dibuat oleh {$order->user->name}, jumlah petugas {$order->nominatif->count()} orang.**")
            ->actions([
                Action::make('View')
                    ->url(SurtugResource::getUrl('edit', ['record' => $order])),
            ])
            ->sendToDatabase(auth()->user());
    }

    protected function getSteps(): array
    {
        return [
            Step::make('Detail Surat Tugas')
                ->schema([
                    Section::make()->schema(SurtugResource::getFormSchema())->columns(),
                ]),

            Step::make('MAK & Petugas')
                ->schema([
                    Section::make()->schema(SurtugResource::getFormSchema('nominatif')),
                ]),

            Step::make('Menimbang')
                ->schema([
                    Section::make()->schema(SurtugResource::getFormSchema('kontenMenimbang')),
                ]),

            Step::make('Dasar')
                ->schema([
                    Section::make()->schema(SurtugResource::getFormSchema('kontenDasar')),
                ]),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
