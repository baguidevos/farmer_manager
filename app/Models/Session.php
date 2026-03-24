<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Session pour les sessions JWT.
 *
 * Cette table stocke les sessions JWT actives avec les informations
 * de device, IP et tenant associé.
 *
 * @property string $id UUID (jti du JWT)
 * @property string $user_id
 * @property string|null $tenant_id
 * @property string $refresh_token_hash
 * @property array|null $device_info
 * @property string|null $user_agent
 * @property string|null $ip_address
 * @property string $payload
 * @property int $last_activity
 * @property \Carbon\Carbon $expires_at
 * @property \Carbon\Carbon|null $revoked_at
 * @property \Carbon\Carbon $created_at
 */
class Session extends Model
{
    use HasUuid;

    protected $table = 'sessions';

    /**
     * Les champs qui peuvent être assignés en masse.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'user_id',
        'tenant_id',
        'refresh_token_hash',
        'device_info',
        'user_agent',
        'ip_address',
        'payload',
        'last_activity',
        'expires_at',
        'revoked_at',
    ];

    /**
     * Les attributs qui doivent être castés.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'device_info' => 'array',
            'last_activity' => 'integer',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Indique si le modèle utilise les timestamps updated_at.
     * Cette table n'a que created_at.
     */
    public $timestamps = false;

    const CREATED_AT = 'created_at';

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    /**
     * L'utilisateur propriétaire de cette session.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Le tenant associé à cette session.
     * Un utilisateur peut appartenir à plusieurs tenants, la session
     * enregistre le tenant actif.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Scope pour les sessions actives (non révoquées et non expirées).
     */
    public function scopeActive($query)
    {
        return $query
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now());
    }

    /**
     * Scope pour les sessions révoquées.
     */
    public function scopeRevoked($query)
    {
        return $query->whereNotNull('revoked_at');
    }

    /**
     * Scope pour les sessions expirées.
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Scope pour filtrer par tenant.
     */
    public function scopeForTenant($query, string $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    /**
     * Scope pour filtrer par utilisateur.
     */
    public function scopeForUser($query, string $userId)
    {
        return $query->where('user_id', $userId);
    }

    /*
    |--------------------------------------------------------------------------
    | Méthodes métier
    |--------------------------------------------------------------------------
    */

    /**
     * Vérifie si la session est active.
     */
    public function isActive(): bool
    {
        return $this->revoked_at === null && $this->expires_at->isFuture();
    }

    /**
     * Vérifie si la session est révoquée.
     */
    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    /**
     * Vérifie si la session est expirée.
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Révoque cette session.
     */
    public function revoke(): void
    {
        $this->update(['revoked_at' => now()]);
    }

    /**
     * Révoque toutes les autres sessions de l'utilisateur pour ce tenant.
     *
     * @return int Nombre de sessions révoquées
     */
    public static function revokeOtherSessions(string $userId, string $tenantId, string $exceptSessionId): int
    {
        return static::query()
            ->where('user_id', $userId)
            ->where('tenant_id', $tenantId)
            ->where('id', '!=', $exceptSessionId)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }

    /**
     * Nettoie les sessions expirées ou révoquées (pour un cron job).
     *
     * @return int Nombre de sessions supprimées
     */
    public static function cleanup(): int
    {
        return static::query()
            ->where(function ($query) {
                $query->whereNotNull('revoked_at')
                    ->orWhere('expires_at', '<=', now());
            })
            ->delete();
    }
}