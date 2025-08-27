<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Golongan extends Model
{
    use HasFactory;

    protected $table = 'pangkat_golongan';

    public function getNamaGolonganAttribute()
    {
        if ($this->huruf_golongan != null) 
        {
            return $this->angka_golongan.'/'.$this->huruf_golongan;
        } else {
            return $this->angka_golongan;
        }
    }

    public function getNamaGolonganPangkatAttribute()
    {
        return $this->angka_golongan.'/'.$this->huruf_golongan.' '.$this->pangkat;
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }
}
