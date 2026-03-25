<?php
// app/Models/AuditLog.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'audit_logs';

    // Pas d'updated_at — table APPEND ONLY
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    // Pas de fillable large pour éviter les mass-assignment accidentels
    protected $fillable = [
        'exploitation_id',
        'user_id',
        'action',
        'table_name',
        'record_id',
        'valeurs_avant',
        'valeurs_apres',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'valeurs_avant' => 'array',
            'valeurs_apres' => 'array',
            'created_at'    => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Empêche tout UPDATE ou DELETE sur cette table
    public static function boot(): void
    {
        parent::boot();

        static::updating(fn() => throw new \LogicException('AuditLog est APPEND ONLY — aucun UPDATE autorisé.'));
        static::deleting(fn() => throw new \LogicException('AuditLog est APPEND ONLY — aucun DELETE autorisé.'));
    }

    /**
     * Helper statique pour écrire un log depuis n'importe quel Service.
     */
    public static function write(
        string  $exploitationId,
        ?string $userId,
        string  $action,
        string  $tableName,
        ?string $recordId = null,
        ?array  $avant = null,
        ?array  $apres = null
    ): self {
        return static::create([
            'exploitation_id' => $exploitationId,
            'user_id'       => $userId,
            'action'        => $action,
            'table_name'    => $tableName,
            'record_id'     => $recordId,
            'valeurs_avant' => $avant,
            'valeurs_apres' => $apres,
            'ip_address'    => request()?->ip(),
            'user_agent'    => request()?->userAgent(),
        ]);
    }
}
