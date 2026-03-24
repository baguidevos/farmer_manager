<?php
// app/Models/Concerns/BelongsToTenant.php
namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            /** @var string|null $tenantId */
            $tenantId = app('current_tenant_id');

            if ($tenantId) {
                $builder->where(
                    (new static)->getTable() . '.tenant_id',
                    $tenantId
                );
            }
        });

        // Injecte tenant_id automatiquement à la création
        static::creating(function ($model) {
            if (empty($model->tenant_id)) {
                $model->tenant_id = app('current_tenant_id');
            }
        });
    }

    /**
     * Vérifie si l'utilisateur courant a une permission sur ce modèle.
     * Utilisé dans les Policies Filament.
     *
     * @param  string $module  ex: 'animaux', 'sante', 'alimentation'
     * @param  string $action  ex: 'view', 'create', 'edit', 'delete'
     */
    public static function canDo(string $module, string $action): bool
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        $member = $user->memberOf(app('current_tenant_id'));

        if (! $member) {
            return false;
        }

        // owner et admin ont tous les droits
        if (in_array($member->role, ['owner', 'admin'])) {
            return true;
        }

        // Lecture de la matrice JSONB du groupe de permissions
        $group = $member->permissionGroup;

        if (! $group) {
            return false;
        }

        return (bool) data_get($group->permissions, "{$module}.{$action}", false);
    }
}
