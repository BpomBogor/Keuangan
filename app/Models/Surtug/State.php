<?php

namespace App\Models\Surtug;

use App\Models\Surtug\Surtug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    use HasFactory;

    protected $table = 'states';

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function surtug(): HasMany
    {
        return $this->hasMany(Surtug::class);
    }

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }
}
