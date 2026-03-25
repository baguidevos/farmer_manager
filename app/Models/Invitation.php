<?php
// app/Models/Invitation.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitation extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'invitations';

    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'email',
        'token',
        'role',
        'permission_group_id',
        'invite_par',
        'message_perso',
        'statut',
        'expires_at',
    ];

    protected $hidden = ['token'];

    protected function casts(): array
    {
        return [
            'expires_at'  => 'datetime',
            'accepted_at' => 'datetime',
            'created_at'  => 'datetime',
        ];
    }

    // Relations
    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function invitePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invite_par');
    }

    public function permissionGroup(): BelongsTo
    {
        return $this->belongsTo(PermissionGroup::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('statut', 'pending')
                     ->where('expires_at', '>', now());
    }

    // Helpers
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isPending(): bool
    {
        return $this->statut === 'pending' && ! $this->isExpired();
    }
}
