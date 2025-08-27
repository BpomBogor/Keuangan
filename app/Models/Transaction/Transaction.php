<?php

namespace App\Models\Transaction;

use App\Models\Master\Jabatan;
use App\Models\Master\Pegawai;
use App\Models\Master\PegawaiEksternal;
use App\Models\Master\Penandatangan;
use App\Models\Master\PenandatanganSPD;
use App\Models\Master\Penanggungjawab;
use App\Models\Master\PjbKeuangan;
use App\Models\Surtug\Maksud;
use App\Models\Surtug\Country;
use App\Models\Surtug\State;
use App\Models\Surtug\City;
use App\Models\Surtug\KontenMenimbang;
use App\Models\Surtug\KontenDasar;
use App\Models\Surtug\Surtug;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'transactions';

    protected $guarded = [];

    protected $casts = [
        'tgl_berangkat' => 'datetime',
        'tgl_kembali' => 'datetime',
        'foto_kegiatan' => 'array',
    ];

    public function getKodeSurtugAttribute()
    {
        return $this->no_bukti . ' - ' . $this->maksud->maksud . ' - ' . tanggal_local($this->tgl_bukti);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
    
    public function pegawaiEksternal(): BelongsTo
    {
        return $this->belongsTo(PegawaiEksternal::class, 'pegawai_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }

    public function penandatangan(): BelongsTo
    {
        return $this->belongsTo(Penandatangan::class, 'penandatangan_id');
    }

    public function penandatanganSpd(): BelongsTo
    {
        return $this->belongsTo(PenandatanganSPD::class, 'penandatangan_spd_id');
    }

    public function ppk(): BelongsTo
    {
        return $this->belongsTo(PjbKeuangan::class, 'ppk_id');
    }

    public function bendahara(): BelongsTo
    {
        return $this->belongsTo(PjbKeuangan::class, 'bendahara_id');
    }

    public function penanggungjawab(): BelongsTo
    {
        return $this->belongsTo(Penanggungjawab::class, 'pjkegiatan_id');
    }

    public function draft(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function maksud(): BelongsTo
    {
        return $this->belongsTo(Maksud::class, 'maksud_id');
    }

    public function kontenMenimbang(): HasMany
    {
        return $this->hasMany(KontenMenimbang::class, 'transaction_id');
    }

    public function kontenDasar(): HasMany
    {
        return $this->hasMany(KontenDasar::class, 'transaction_id');
    }

    public function nominatif(): HasMany
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }


    public function menimbang(): HasMany
    {
        return $this->hasMany(Menimbang::class, 'menimbang_id');
    }

    public function dasar(): HasMany
    {
        return $this->hasMany(Dasar::class, 'dasar_id');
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
        return $this->belongsTo(City::class, 'city_id');
    }

    public function city2(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id2');
    }
}
