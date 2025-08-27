<?php

namespace App\Models\Surtug;

use App\Models\Surtug\Surtug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;

    protected $table = 'cities';

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function surtug(): HasMany
    {
        return $this->hasMany(Surtug::class);
    }
}
