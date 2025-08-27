<?php

namespace App\Models\Master;

use App\Models\Address;
use App\Models\Master\Jabatan;
use App\Models\Master\Pegawai;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatusPegawai extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'status_pegawai';

    // public function statusPegawai(): BelongsTo
    // {
    //     return $this->belongsTo(Pegawai::class,'status_pegawai');
    // }

}
