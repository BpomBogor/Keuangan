<?php

namespace App\Models\Surtug;

use App\Models\Surtug\Surtug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    use HasFactory;

    protected $table = 'countries';

    public function states(): HasMany
    {
        return $this->hasMany(State::class);
    }

    public function surtug(): HasMany
    {
        return $this->hasMany(Surtug::class);
    }
}
