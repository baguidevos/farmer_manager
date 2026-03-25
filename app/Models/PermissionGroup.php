<?php
// app/Models/PermissionGroup.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermissionGroup extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'permission_groups';

    protected $fillable = [
        'exploitation_id',
        'nom',
        'description',
        'couleur',
        'permissions',
        'is_default',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            // permissions est un objet JSON imbriqué :
            // { "animaux": { "view": true, "create": true, "edit": true, "delete": false }, ... }
            'permissions' => 'array',
            'is_default'  => 'boolean',
        ];
    }

    // Relations
    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_par');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ExploitationMember::class);
    }

    // Helpers
    public function can(string $module, string $action): bool
    {
        return (bool) data_get($this->permissions, "{$module}.{$action}", false);
    }

    /**
     * Retourne un tableau plat des permissions pour l'affichage Filament.
     * ex: ['animaux.view' => true, 'animaux.create' => true, ...]
     */
    public function getFlatPermissionsAttribute(): array
    {
        $flat = [];
        foreach ($this->permissions ?? [] as $module => $actions) {
            foreach ($actions as $action => $value) {
                $flat["{$module}.{$action}"] = $value;
            }
        }
        return $flat;
    }
}
