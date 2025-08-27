<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poksi extends Model
{
    use HasFactory;

    protected $table = 'poksi';

    public function pegawais(): HasMany
    {
        return $this->hasMany(Pegawai::class);
    }
}
