<?php

namespace App\Models\Transaction;

use App\Models\City;
use App\Models\Master\Pegawai;
use App\Models\Master\PegawaiEksternal;
use App\Models\Master\PjbKeuangan;
use App\Models\Surtug\Transport;
use App\Models\Surtug\Penginapan;
use App\Models\Surtug\UangHarian;
use App\Models\Surtug\Representatif;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class TransactionItem extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'transaction_items';

    public function draft(): BelongsTo
    {
        return $this->belongsTo(Transaction::class,'transaction_id');
    }

    public function nominatif(): BelongsTo
    {
        return $this->belongsTo(Transaction::class,'transaction_id');
    }

    public function menimbang(): BelongsTo
    {
        return $this->belongsTo(Menimbang::class, 'menimbang_id');
    }

    public function dasar(): BelongsTo
    {
        return $this->belongsTo(Dasar::class, 'dasar_id');
    }

    public function ppn()
    {
        return $this->belongsTo(Ppn::class,'ppn_id','id');
    }

    public function pph()
    {
        return $this->belongsTo(Pph::class,'pph_id','id');
    }

    public function bendahara(): BelongsTo
    {
        return $this->belongsTo(PjbKeuangan::class, 'bendahara_id');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class,'pegawai_id');
    }

    public function pegawaiEksternal(): BelongsTo
    {
        return $this->belongsTo(PegawaiEksternal::class,'pegawai_id');
    }

    public function biayaTransport(): HasMany
    {
        return $this->hasMany(Transport::class,'transaction_item_id');
    }

    public function biayaPenginapan(): HasMany
    {
        return $this->hasMany(Penginapan::class,'transaction_item_id');
    }

    public function biayaUangHarian(): HasMany
    {
        return $this->hasMany(UangHarian::class,'transaction_item_id');
    }

    public function biayaRepresentatif(): HasMany
    {
        return $this->hasMany(Representatif::class,'transaction_item_id');
    }

    public function biayaTotal(): HasMany
    {
        return $this->hasMany(Representatif::class,'transaction_item_id');
    }

}
