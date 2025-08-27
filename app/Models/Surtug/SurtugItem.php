<?php

namespace App\Models\Surtug;

use App\Models\City;
use App\Models\Master\Pegawai;
use App\Models\Master\PegawaiEksternal;
use App\Models\Master\PjbKeuangan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class SurtugItem extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'surtug_items';

    public function nominatif(): BelongsTo
    {
        return $this->belongsTo(Surtug::class,'surtug_id');
    }

    public function bendahara(): BelongsTo
    {
        return $this->belongsTo(PjbKeuangan::class, 'bendahara_id');
    }

    public function menimbang(): BelongsTo
    {
        return $this->belongsTo(Menimbang::class, 'menimbang_id');
    }

    public function dasar(): BelongsTo
    {
        return $this->belongsTo(Dasar::class, 'dasar_id');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class,'pegawai_id');
    }

    public function pegawaiEksternal(): BelongsTo
    {
        return $this->belongsTo(PegawaiEksternal::class,'pegawai_id');
    }

    public function biayaPenginapan(): HasMany
    {
        return $this->hasMany(Penginapan::class,'surtug_item_id');
    }

    public function biayaTransport(): HasMany
    {
        return $this->hasMany(Transport::class,'surtug_item_id');
    }

    public function biayaUangHarian(): HasMany
    {
        return $this->hasMany(UangHarian::class,'surtug_item_id');
    }

    public function biayaRepresentatif(): HasMany
    {
        return $this->hasMany(Representatif::class,'surtug_item_id');
    }


}
