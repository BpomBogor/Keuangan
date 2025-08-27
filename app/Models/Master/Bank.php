<?php

namespace App\Models\Master;

use App\Models\Surtug\Surtug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bank extends Model
{
    use HasFactory;

    protected $table = 'nama_bank';

    public function surtug(): BelongsTo
    {
        return $this->belongsTo(Surtug::class);
    }
}
