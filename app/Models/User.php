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

class User extends Model implements AuthenticatableContract
{
    use HasUuid, Authenticatable, Notifiable, SoftDeletes, HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'email',
        'password_hash',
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
    ];

    protected $hidden = [
        'password_hash',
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

    // Laravel Auth attend 'password' — on mappe vers password_hash
    public function getAuthPassword(): string
    {
        return $this->password_hash;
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

    // Relations
    public function memberships(): HasMany
    {
        return $this->hasMany(TenantMember::class);
    }

    public function memberOf(string $tenantId): ?TenantMember
    {
        return $this->memberships()
            ->where('tenant_id', $tenantId)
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
}
