<?php

namespace App\Filament\Resources\Master\UserResource\Pages;

use App\Filament\Resources\Master\UserResource;
use App\Models\User;
use Filament\Actions;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        $order = $this->record;
        $recipients = User::role(['admin'])->get();

        Notification::make()
            ->title('Pengelolaan User')
            ->icon('heroicon-o-user-group')
            ->body("**Penambahan User sudah dibuat oleh Admin**")
            ->actions([
                Action::make('View')
                    ->url(UserResource::getUrl(panel: 'admin')),
            ])
            ->sendToDatabase($recipients);
    }

    public function getTitle(): string | Htmlable
    {
        return __('Tambah Pengguna');
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
