<?php

namespace App\Filament\App\Resources\Transaction\LsRampungResource\Pages;

use App\Models\User;
use App\Filament\App\Resources\Transaction\LsRampungResource;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Wizard\Step;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;

class CreateLsRampung extends CreateRecord
{
    use HasWizard;

    protected static string $resource = LsRampungResource::class;

    protected function afterCreate(): void
    {
        $recipients = User::role(['front-office'])->get();

        $order = $this->record;

        Notification::make()
            ->title('Tagihan LS Rampung')
            ->icon('heroicon-o-shopping-bag')
            ->body("**{$order->kode_transaksi} sudah dibuat oleh {$order->user->name}, jumlah draft {$order->draft->count()} berkas.**")
            ->sendToDatabase($recipients);
    }

    protected function getSteps(): array
    {
        return [
            Step::make('Informasi Tagihan')
                ->schema([
                    Section::make()->schema(LsRampungResource::getFormSchema())->columns(),
                ]),

            Step::make('List Tagihan')
                ->schema([
                    Section::make()->schema(LsRampungResource::getFormSchema('draft')),
                ]),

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
