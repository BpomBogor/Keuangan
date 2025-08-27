<?php

namespace App\Models\Surtug;

use App\Models\City;
use App\Models\Master\Pegawai;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class KontenDasar extends Model
{
    use HasFactory;
    protected $table = 'surtug_content_dasar';

    public function surtug(): BelongsTo
    {
        return $this->belongsTo(Surtug::class, 'surtug_id');
    }

    public function dasar(): BelongsTo
    {
        return $this->belongsTo(Dasar::class, 'dasar_id');
    }

}
