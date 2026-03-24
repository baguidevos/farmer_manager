<?php
// app/Models/Alerte.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Alerte extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'alertes';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'type',
        'priorite',
        'titre',
        'message',
        'entite_type',
        'entite_id',
        'statut',
        'acknowledged_par',
        'acknowledged_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'acknowledged_at' => 'datetime',
            'resolved_at'     => 'datetime',
            'created_at'      => 'datetime',
        ];
    }

    // Relations
    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function acknowledgedPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acknowledged_par');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(FarmNotification::class);
    }

    // Scopes
    public function scopeActive($query)  { return $query->where('statut', 'active'); }
    public function scopeCritique($query){ return $query->where('priorite', 'critical'); }

    public function scopePrioritaire($query)
    {
        return $query->orderByRaw("FIELD(priorite, 'critical', 'high', 'medium', 'low')");
    }

    // Helpers
    public function isActive(): bool   { return $this->statut === 'active'; }
    public function isCritique(): bool { return $this->priorite === 'critical'; }

    public function acquitter(User $user): void
    {
        $this->update([
            'statut'           => 'acknowledged',
            'acknowledged_par' => $user->id,
            'acknowledged_at'  => now(),
        ]);
    }
}
