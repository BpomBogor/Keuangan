<?php

namespace App\Models\Master;

use App\Models\Account;
use App\Models\Address;
use App\Models\Comment;
use App\Models\Shop\Payment;
use App\Models\Surtug\Surtug;
use App\Models\Surtug\SurtugItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PegawaiEksternal extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'pegawai_eksternal';

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'birthday' => 'date',
    ];

    public function getNamaLengkapAttribute()
    {
        if ($this->gelar_depan == null) {
            return $this->nama.', '.$this->gelar_belakang;
        } else if ($this->gelar_belakang == null) {
            return $this->gelar_depan.'. '.$this->nama;
        } else if ($this->gelar_depan && $this->gelar_belakang == null) {
            return $this->nama;
        } else {
            return $this->gelar_depan.'. '.$this->nama.', '.$this->gelar_belakang;
        }
    }

    public function getNamaGolonganAttribute()
    {
        if($this->status_pegawai == 7) {
            return $this->angka_golongan.'/'.$this->huruf_golongan;
        } else {
            return $this->angka_golongan;
        }

    }

    public function getNamaJabatanAttribute()
    {
        return $this->jabatan->nama_jabatan;
    }

    public function getFormatAddressAttribute()
    {
        return $this->latitude_alamat.','.$this->longitude_alamat;
    }

    public function getTempatTanggalLahirAttribute()
    {
        return $this->tempat_lahir.', '.tanggal_local($this->tgl_lahir);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class,'jabatan_id');
    }

    public function golongan(): BelongsTo
    {
        return $this->belongsTo(Golongan::class,'golongan_id');
    }

    public function poksi(): BelongsTo
    {
        return $this->belongsTo(Poksi::class,'poksi_id');
    }

    public function agama(): BelongsTo
    {
        return $this->belongsTo(Agama::class,'agama_id');
    }

    public function pernikahan(): BelongsTo
    {
        return $this->belongsTo(Pernikahan::class,'status_pernikahan_id');
    }

    public function statusPegawai(): BelongsTo
    {
        return $this->belongsTo(StatusPegawai::class,'status_pegawai');
    }

    public function suku(): BelongsTo
    {
        return $this->belongsTo(Sukubangsa::class,'suku_bangsa_id');
    }

    public function golDarah(): BelongsTo
    {
        return $this->belongsTo(Golongandarah::class,'golongan_darah_id');
    }

    public function pendidikan(): BelongsTo
    {
        return $this->belongsTo(Pendidikan::class,'pendidikan_id');
    }

    public function rekening(): BelongsTo
    {
        return $this->belongsTo(Rekening::class,'rekening_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class,'lokasi_jabatan_id');
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(User::class,'name_id');
    }
}
