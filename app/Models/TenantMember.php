<?php
// app/Models/TenantMember.php
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantMember extends Model
{
    use HasUuid;

    protected $table = 'tenant_members';

    // Pas d'updated_at
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'user_id',
        'role',
        'permission_group_id',
        'actif',
        'invite_par',
        'joined_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'actif'      => 'boolean',
            'joined_at'  => 'datetime',
            'metadata'   => 'array',
            'created_at' => 'datetime',
        ];
    }

    // Relations
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function permissionGroup(): BelongsTo
    {
        return $this->belongsTo(PermissionGroup::class);
    }

    public function invitePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invite_par');
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function isOwner(): bool   { return $this->role === 'owner'; }
    public function isAdmin(): bool   { return in_array($this->role, ['owner', 'admin']); }
    public function isMember(): bool  { return $this->role === 'member'; }
}
