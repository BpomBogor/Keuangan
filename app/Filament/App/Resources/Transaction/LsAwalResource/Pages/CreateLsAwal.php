<?php

namespace App\Filament\App\Resources\Transaction\LsAwalResource\Pages;

use App\Models\User;
use App\Filament\App\Resources\Transaction\LsAwalResource;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Wizard\Step;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;

class CreateLsAwal extends CreateRecord
{
    use HasWizard;

    protected static string $resource = LsAwalResource::class;

    protected function afterCreate(): void
    {
        $recipients = User::role(['front-office'])->get();

        $order = $this->record;

        Notification::make()
            ->title('LS Awal')
            ->icon('heroicon-o-shopping-bag')
            ->body("**{$order->kode_transaksi} sudah dibuat oleh {$order->user->name}, jumlah draft {$order->draft->count()} berkas.**")
            ->sendToDatabase($recipients);
    }

    protected function getSteps(): array
    {
        return [
            // Step::make('Buat Surat Tugas')
            //     ->schema([
            //         Section::make()->schema(LsAwalResource::getFormSchema())->columns(),
            //     ]),

            // Step::make('List Tagihan')
            //     ->schema([
            //         Section::make()->schema(LsAwalResource::getFormSchema('draft')),
            //     ]),

        ];
    }

    public function getTitle(): string | Htmlable
    {
        return __('Buat Tagihan');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
