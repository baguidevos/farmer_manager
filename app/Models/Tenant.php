<?php
// app/Models/Tenant.php
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasUuid, SoftDeletes;

    protected $table = 'tenants';

    protected $fillable = [
        'plan_id',
        'nom',
        'slug',
        'siret',
        'numero_ede',
        'adresse_ligne1',
        'adresse_ligne2',
        'code_postal',
        'ville',
        'pays',
        'telephone',
        'email_contact',
        'logo_url',
        'certification',
        'devise',
        'unite_poids',
        'format_date',
        'timezone',
        'langue',
        'statut',
        'trial_ends_at',
        'stripe_customer_id',
        'stripe_subscription_id',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'datetime',
            'deleted_at'    => 'datetime',
        ];
    }

    // Relations
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(TenantMember::class);
    }

    public function permissionGroups(): HasMany
    {
        return $this->hasMany(PermissionGroup::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function exploitations(): HasMany
    {
        return $this->hasMany(Exploitation::class);
    }

    public function alertes(): HasMany
    {
        return $this->hasMany(Alerte::class);
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('statut', 'active');
    }

    public function scopeEnTrial($query)
    {
        return $query->where('statut', 'trial');
    }

    // Helpers
    public function isTrialExpired(): bool
    {
        return $this->statut === 'trial'
            && $this->trial_ends_at?->isPast();
    }

    public function canAddAnimal(): bool
    {
        $max = $this->plan->max_animaux;

        if ($max === null) {
            return true;
        }

        return Animal::withoutGlobalScope('tenant')
            ->where('tenant_id', $this->id)
            ->whereNull('archived_at')
            ->count() < $max;
    }
}
