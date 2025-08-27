<?php

namespace App\Models;

use App\Models\Master\Pegawai;
use App\Models\Master\Poksi;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasTenants, MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use HasRoles;

    protected $guarded = [];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function canAccessPanel(Panel $panel): bool
    {       
        if ($panel->getId() === 'admin') {
            return $this->hasRole(['admin']);
        } else if ($panel->getId() === 'fo') {
            return $this->hasRole(['front-office']);
        } else if ($panel->getId() === 'verifikator') {
            return $this->hasRole(['verifikator']);
        } else if ($panel->getId() === 'ppk') {
            return $this->hasRole(['ppk']);
        } else if ($panel->getId() === 'bendahara') {
            return $this->hasRole(['bendahara']);
        } else if ($panel->getId() === 'ppspm') {
            return $this->hasRole(['ppspm']);
        } else if ($panel->getId() === 'pp') {
            return $this->hasRole(['pp']);
        } else if ($panel->getId() === 'app') {
            return $this->hasRole(['operator']);
        }

        return false;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return true;
    }

    public function getTenants(Panel $panel): array | Collection
    {
        return Team::all();
    }

    public function poksi()
    {
        return $this->belongsTo(Poksi::class);
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'name_id');
    }
}
