<?php

namespace App\Models\Surtug;

use App\Enums\SurtugStatus;
use App\Models\Transaction\Transaction;
use App\Models\Transaction\TransactionItem;
use App\Models\Surtug\Country;
use App\Models\Surtug\State;
use App\Models\Surtug\City;
use App\Models\Surtug\Maksud;
use App\Models\Master\Jabatan;
use App\Models\Master\Pegawai;
use App\Models\Master\Penandatangan;
use App\Models\Master\Penanggungjawab;
use App\Models\Master\PjbKeuangan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Surtug extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'surtugs';

    protected $guarded = [];

    public function getKodeSurtugAttribute()
    {
        return $this->no_st.' - '.$this->maksud->maksud.' - '.tanggal_local($this->tgl_st);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function penandatangan(): BelongsTo
    {
        return $this->belongsTo(Penandatangan::class, 'penandatangan_id');
    }

    public function ppk(): BelongsTo
    {
        return $this->belongsTo(PjbKeuangan::class, 'ppk_id');
    }

    public function penanggungjawab(): BelongsTo
    {
        return $this->belongsTo(Penanggungjawab::class, 'penanggungjawab_id');
    }

    public function maksud(): BelongsTo
    {
        return $this->belongsTo(Maksud::class, 'maksud_id');
    }

    public function kontenMenimbang(): HasMany
    {
        return $this->hasMany(KontenMenimbang::class,'transaction_id');
    }

    public function kontenDasar(): HasMany
    {
        return $this->hasMany(KontenDasar::class,'transaction_id');
    }

    public function nominatif(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }

    public function menimbang(): HasMany
    {
        return $this->hasMany(Menimbang::class,'menimbang_id');
    }

    public function dasar(): HasMany
    {
        return $this->hasMany(Dasar::class,'dasar_id');
    }


    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class,'city_id');
    }

    public function city2(): BelongsTo
    {
        return $this->belongsTo(City::class,'city_id2');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function biayaTransport(): HasMany
    {
        return $this->hasMany(Transport::class,'surtug_item_id');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaction::class,'no_bukti');
    }
}
