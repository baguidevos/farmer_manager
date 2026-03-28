<?php
// app/Models/User.php
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Support\Collection;

class User extends Model implements AuthenticatableContract
{
    use Authenticatable, Notifiable, SoftDeletes, HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'email',
        'password',
        'prenom',
        'nom',
        'avatar_url',
        'telephone',
        'provider',
        'provider_id',
        'locale',
        'statut',
        'mfa_secret',
        'mfa_enabled',
        'metadata',
        'current_exploitation_id',
    ];

    protected $hidden = [
        'password',
        'mfa_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'      => 'datetime',
            'derniere_connexion_at'  => 'datetime',
            'mfa_enabled'            => 'boolean',
            'metadata'               => 'array',
            'deleted_at'             => 'datetime',
        ];
    }

 

    // Nom complet — utilisé partout dans Filament
    public function getNameAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    // Filament attend getFilamentName()
    public function getFilamentName(): string
    {
        return $this->name;
    }

    public function exploitations(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Exploitation::class, 'exploitation_members')
            ->withPivot(['role', 'actif', 'joined_at']);
    }

    // Relations
    public function memberships(): HasMany
    {
        return $this->hasMany(ExploitationMember::class);
    }

    public function memberOf(string $exploitationId): ?ExploitationMember
    {
        return $this->memberships()
            ->where('exploitation_id', $exploitationId)
            ->first();
    }

    public function invitationsEnvoyees(): HasMany
    {
        return $this->hasMany(Invitation::class, 'invite_par');
    }

    public function farmNotifications(): HasMany
    {
        return $this->hasMany(FarmNotification::class);
    }

    public function isOwnerOf(string $tenantId): bool
    {
        return $this->memberOf($tenantId)?->role === 'owner';
    }

    public function isAdminOf(string $tenantId): bool
    {
        return in_array($this->memberOf($tenantId)?->role, ['owner', 'admin']);
    }

    public function currentExploitation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Exploitation::class, 'current_exploitation_id');
    }
    // public function currentTenantId()
    // {
    //     return $this->exploitations()->where('actif', true)->first()->id;
    // }

    public function canAccessPanel(Panel $panel): bool
    {
        return true; // À affiner selon les besoins (ex: statut 'active')
    }
}
