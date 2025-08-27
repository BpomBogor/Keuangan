<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TransactionStatus: string implements HasColor, HasLabel
{
    case Kirim = 'kirim';
    case Terima = 'terima';
    case Kembali = 'kembali';
    case Perbaikan = 'perbaikan';
    case Selesai = 'selesai';
    
    public function getLabel(): string
    {
        return match ($this) {
            self::Kirim => 'Kirim',
            self::Terima => 'Terima',
            self::Kembali => 'Kembali',
            self::Perbaikan => 'Perbaikan',
            self::Selesai => 'Selesai',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Kirim => 'gray',
            self::Terima => 'info',
            self::Kembali, self::Perbaikan => 'danger',
            self::Selesai => 'success',
        };
    }
}
