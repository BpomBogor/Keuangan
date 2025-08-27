<?php

namespace App\Models\Surtug;

use App\Models\City;
use App\Models\Master\Pegawai;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class KontenMenimbang extends Model
{
    use HasFactory;
    protected $table = 'surtug_content_menimbang';

    public function surtug(): BelongsTo
    {
        return $this->belongsTo(Surtug::class, 'transaction_id');
    }

    public function menimbang(): BelongsTo
    {
        return $this->belongsTo(Menimbang::class, 'menimbang_id');
    }

}
