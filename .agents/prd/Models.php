<?php

// =============================================================================
// FARMMANAGER — MODÈLES ÉLOQUENT
// Compatible : Laravel 11+ · Filament v4/v5 · Livewire v4
// =============================================================================
// Arborescence recommandée :
//   app/Models/
//     ├── Concerns/
//     │     ├── HasUuid.php
//     │     └── BelongsToTenant.php
//     ├── Plan.php
//     ├── User.php
//     ├── Tenant.php
//     ├── PermissionGroup.php
//     ├── TenantMember.php
//     ├── Invitation.php
//     ├── JwtSession.php
//     ├── PasswordResetToken.php
//     ├── Exploitation.php
//     ├── EspeceConfig.php
//     ├── Lot.php
//     ├── Animal.php
//     ├── Naissance.php
//     ├── Deces.php
//     ├── Pesee.php
//     ├── TransfertLot.php
//     ├── EvenementSante.php
//     ├── Traitement.php
//     ├── SuiviTraitement.php
//     ├── Vaccination.php
//     ├── MatierePremiere.php
//     ├── MouvementStock.php
//     ├── Formule.php
//     ├── FormuleIngredient.php
//     ├── LotAliment.php
//     ├── Distribution.php
//     ├── Alerte.php
//     ├── FarmNotification.php
//     ├── RapportGenere.php
//     ├── AuditLog.php
//     └── SyncJournal.php
// =============================================================================


// -----------------------------------------------------------------------------
// CONCERN : HasUuid
// Fichier : app/Models/Concerns/HasUuid.php
// -----------------------------------------------------------------------------
namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUuid
{
    protected static function bootHasUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function getIncrementing(): bool { return false; }
    public function getKeyType(): string    { return 'string'; }
}


// -----------------------------------------------------------------------------
// CONCERN : BelongsToTenant
// Fichier : app/Models/Concerns/BelongsToTenant.php
// Ajoute un GlobalScope automatique sur tenant_id + helper canDo()
// -----------------------------------------------------------------------------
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


// =============================================================================
// SECTION 1 — SaaS & IAM
// =============================================================================

// -----------------------------------------------------------------------------
// Plan
// Fichier : app/Models/Plan.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasUuid;

    protected $table = 'plans';

    // plans n'a pas updated_at
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'code',
        'nom',
        'prix_mensuel_eur',
        'prix_annuel_eur',
        'max_animaux',
        'max_users',
        'max_exploitations',
        'offline_enabled',
        'api_enabled',
        'features',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'prix_mensuel_eur'  => 'decimal:2',
            'prix_annuel_eur'   => 'decimal:2',
            'offline_enabled'   => 'boolean',
            'api_enabled'       => 'boolean',
            'features'          => 'array',
            'actif'             => 'boolean',
            'created_at'        => 'datetime',
        ];
    }

    // Relations
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    // Helpers Filament — label pour les select
    public function getFilamentLabelAttribute(): string
    {
        return "{$this->nom} ({$this->prix_mensuel_eur} €/mois)";
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function hasFeature(string $feature): bool
    {
        return (bool) data_get($this->features, $feature, false);
    }
}


// -----------------------------------------------------------------------------
// User
// Fichier : app/Models/User.php
// Implémente Authenticatable pour Laravel Auth + Filament
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Model implements AuthenticatableContract
{
    use HasUuid, Authenticatable, Notifiable, SoftDeletes;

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


// -----------------------------------------------------------------------------
// Tenant
// Fichier : app/Models/Tenant.php
// -----------------------------------------------------------------------------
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


// -----------------------------------------------------------------------------
// PermissionGroup
// Fichier : app/Models/PermissionGroup.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermissionGroup extends Model
{
    use HasUuid;

    protected $table = 'permission_groups';

    protected $fillable = [
        'tenant_id',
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
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_par');
    }

    public function members(): HasMany
    {
        return $this->hasMany(TenantMember::class);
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


// -----------------------------------------------------------------------------
// TenantMember
// Fichier : app/Models/TenantMember.php
// Table pivot enrichie (pas un simple pivot Eloquent)
// -----------------------------------------------------------------------------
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


// -----------------------------------------------------------------------------
// Invitation
// Fichier : app/Models/Invitation.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitation extends Model
{
    use HasUuid;

    protected $table = 'invitations';

    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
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
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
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


// =============================================================================
// SECTION 2 — Exploitation & Configuration
// =============================================================================

// -----------------------------------------------------------------------------
// Exploitation
// Fichier : app/Models/Exploitation.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Exploitation extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'exploitations';

    protected $fillable = [
        'tenant_id',
        'nom',
        'numero_ede',
        'siret',
        'adresse',
        'code_postal',
        'ville',
        'pays',
        'gps_latitude',
        'gps_longitude',
        'superficie_ha',
        'certification',
        'logo_url',
        'actif',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            'gps_latitude'  => 'decimal:7',
            'gps_longitude' => 'decimal:7',
            'superficie_ha' => 'decimal:2',
            'actif'         => 'boolean',
        ];
    }

    // Relations
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_par');
    }

    public function especesConfig(): HasMany
    {
        return $this->hasMany(EspeceConfig::class);
    }

    public function lots(): HasMany
    {
        return $this->hasMany(Lot::class);
    }

    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    public function matierePremieres(): HasMany
    {
        return $this->hasMany(MatierePremiere::class);
    }

    public function formules(): HasMany
    {
        return $this->hasMany(Formule::class);
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }
}


// -----------------------------------------------------------------------------
// EspeceConfig
// Fichier : app/Models/EspeceConfig.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EspeceConfig extends Model
{
    use HasUuid;

    protected $table = 'especes_config';
    public $timestamps = false;

    protected $fillable = [
        'exploitation_id',
        'code_espece',
        'libelle',
        'prefix_id',
        'poids_mature_min_kg',
        'poids_mature_max_kg',
        'gmq_normal_min',
        'gmq_normal_max',
        'age_abattage_mois_min',
        'age_abattage_mois_max',
        'gestation_jours',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'poids_mature_min_kg' => 'decimal:2',
            'poids_mature_max_kg' => 'decimal:2',
            'gmq_normal_min'      => 'decimal:3',
            'gmq_normal_max'      => 'decimal:3',
            'actif'               => 'boolean',
        ];
    }

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }
}


// =============================================================================
// SECTION 3 — Gestion Animale
// =============================================================================

// -----------------------------------------------------------------------------
// Lot
// Fichier : app/Models/Lot.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Lot extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'lots';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'nom',
        'type',
        'description',
        'capacite_max',
        'batiment',
        'actif',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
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

    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Helpers
    public function effectifActuel(): int
    {
        return $this->animaux()->whereNull('archived_at')->count();
    }

    public function isFull(): bool
    {
        if ($this->capacite_max === null) return false;
        return $this->effectifActuel() >= $this->capacite_max;
    }
}


// -----------------------------------------------------------------------------
// Animal
// Fichier : app/Models/Animal.php
// Table centrale du domaine
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};
use Illuminate\Database\Eloquent\Builder;

class Animal extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'animaux';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'lot_id',
        'numero_identification',
        'numero_officiel',
        'nom',
        'espece',
        'race',
        'sexe',
        'robe',
        'date_naissance',
        'date_acquisition',
        'origine',
        'prix_acquisition_eur',
        'valeur_estimee_eur',
        'poids_actuel_kg',
        'etat_sante',
        'statut',
        'photo_url',
        'notes',
        'metadata',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance'      => 'date',
            'date_acquisition'    => 'date',
            'prix_acquisition_eur'=> 'decimal:2',
            'valeur_estimee_eur'  => 'decimal:2',
            'poids_actuel_kg'     => 'decimal:2',
            'metadata'            => 'array',
            'archived_at'         => 'datetime',
        ];
    }

    // Relations
    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_par');
    }

    /** Naissance où cet animal est le petit */
    public function naissance(): HasOne
    {
        return $this->hasOne(Naissance::class, 'petit_id');
    }

    /** Naissances où cet animal est la mère */
    public function naissancesCommeMere(): HasMany
    {
        return $this->hasMany(Naissance::class, 'mere_id');
    }

    public function deces(): HasOne
    {
        return $this->hasOne(Deces::class);
    }

    public function pesees(): HasMany
    {
        return $this->hasMany(Pesee::class);
    }

    public function transferts(): HasMany
    {
        return $this->hasMany(TransfertLot::class);
    }

    public function evenementsSante(): HasMany
    {
        return $this->hasMany(EvenementSante::class);
    }

    public function traitements(): HasMany
    {
        return $this->hasMany(Traitement::class);
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    // Scopes
    public function scopeActif(Builder $query): Builder
    {
        return $query->where('statut', 'actif')->whereNull('archived_at');
    }

    public function scopeArchive(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeEspece(Builder $query, string $espece): Builder
    {
        return $query->where('espece', $espece);
    }

    public function scopeMalade(Builder $query): Builder
    {
        return $query->whereIn('etat_sante', ['malade', 'critique']);
    }

    public function scopeFemelle(Builder $query): Builder
    {
        return $query->where('sexe', 'F');
    }

    // Helpers
    public function isActif(): bool   { return $this->statut === 'actif' && $this->archived_at === null; }
    public function isDecede(): bool  { return $this->statut === 'decede'; }
    public function isVendu(): bool   { return $this->statut === 'vendu'; }

    public function getAgeAttribute(): ?string
    {
        if (! $this->date_naissance) return null;
        return $this->date_naissance->diffForHumans(now(), true);
    }

    /**
     * Génère le numéro d'identification auto (BOV-2026-0042)
     * À appeler dans AnimalService::create() avant l'INSERT.
     */
    public static function generateNumeroIdentification(
        string $espece,
        string $tenantId
    ): string {
        $prefix = match ($espece) {
            'bovin'   => 'BOV',
            'caprin'  => 'CAP',
            'ovin'    => 'OVN',
            'volaille'=> 'VOL',
            'porcin'  => 'POR',
            default   => strtoupper(substr($espece, 0, 3)),
        };

        $year = now()->year;

        $seq = static::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenantId)
            ->where('espece', $espece)
            ->whereYear('created_at', $year)
            ->count() + 1;

        return "{$prefix}-{$year}-" . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}


// -----------------------------------------------------------------------------
// Naissance
// Fichier : app/Models/Naissance.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Naissance extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'naissances';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'mere_id',
        'pere_id',
        'petit_id',
        'date_naissance',
        'poids_naissance_kg',
        'sexe',
        'etat_sante_naissance',
        'type_mise_bas',
        'assistance_requise',
        'notes',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance'      => 'datetime',
            'poids_naissance_kg'  => 'decimal:2',
            'assistance_requise'  => 'boolean',
            'created_at'          => 'datetime',
        ];
    }

    public function mere(): BelongsTo
    {
        return $this->belongsTo(Animal::class, 'mere_id');
    }

    public function pere(): BelongsTo
    {
        return $this->belongsTo(Animal::class, 'pere_id');
    }

    public function petit(): BelongsTo
    {
        return $this->belongsTo(Animal::class, 'petit_id');
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}


// -----------------------------------------------------------------------------
// Deces
// Fichier : app/Models/Deces.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deces extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'deces';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'animal_id',
        'date_deces',
        'cause',
        'cause_detail',
        'prelevement_demande',
        'numero_dossier_labo',
        'cout_eur',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_deces'          => 'datetime',
            'prelevement_demande' => 'boolean',
            'cout_eur'            => 'decimal:2',
            'created_at'          => 'datetime',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}


// -----------------------------------------------------------------------------
// Pesee
// Fichier : app/Models/Pesee.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesee extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'pesees';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'animal_id',
        'poids_kg',
        'date_pesee',
        'methode',
        'note_gmq',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'poids_kg'   => 'decimal:2',
            'note_gmq'   => 'decimal:3',
            'date_pesee' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}


// -----------------------------------------------------------------------------
// TransfertLot
// Fichier : app/Models/TransfertLot.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransfertLot extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'transferts_lots';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'animal_id',
        'lot_source_id',
        'lot_destination_id',
        'batiment_destination',
        'date_transfert',
        'motif',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_transfert' => 'datetime',
            'created_at'     => 'datetime',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function lotSource(): BelongsTo
    {
        return $this->belongsTo(Lot::class, 'lot_source_id');
    }

    public function lotDestination(): BelongsTo
    {
        return $this->belongsTo(Lot::class, 'lot_destination_id');
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}


// =============================================================================
// SECTION 4 — Santé Animale
// =============================================================================

// -----------------------------------------------------------------------------
// EvenementSante
// Fichier : app/Models/EvenementSante.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class EvenementSante extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'evenements_sante';

    protected $fillable = [
        'tenant_id',
        'animal_id',
        'type',
        'date_evenement',
        'statut',
        'symptomes',
        'diagnostic',
        'description',
        'veterinaire',
        'cout_eur',
        'document_url',
        'date_fin',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_evenement' => 'datetime',
            'date_fin'       => 'datetime',
            'symptomes'      => 'array',   // JSON Array → PHP array
            'cout_eur'       => 'decimal:2',
        ];
    }

    // Relations
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    public function traitements(): HasMany
    {
        return $this->hasMany(Traitement::class, 'evenement_id');
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class, 'evenement_id');
    }

    // Scopes
    public function scopeOuvert($query)
    {
        return $query->whereIn('statut', ['ouvert', 'en_cours']);
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Helpers
    public function isResolu(): bool { return $this->statut === 'resolu'; }
    public function isOuvert(): bool { return in_array($this->statut, ['ouvert', 'en_cours']); }
}


// -----------------------------------------------------------------------------
// Traitement
// Fichier : app/Models/Traitement.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Traitement extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'traitements';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'evenement_id',
        'animal_id',
        'medicament',
        'substance_active',
        'dosage',
        'voie_administration',
        'frequence',
        'duree_jours',
        'date_debut',
        'date_fin',
        'delai_attente_viande_jours',
        'delai_attente_lait_jours',
        'fin_attente_viande',
        'fin_attente_lait',
        'lot_medicament',
        'date_expiration_medicament',
        'cout_eur',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_debut'                 => 'date',
            'date_fin'                   => 'date',
            'fin_attente_viande'         => 'date',
            'fin_attente_lait'           => 'date',
            'date_expiration_medicament' => 'date',
            'cout_eur'                   => 'decimal:2',
            'created_at'                 => 'datetime',
        ];
    }

    // Relations
    public function evenement(): BelongsTo
    {
        return $this->belongsTo(EvenementSante::class, 'evenement_id');
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    public function suivis(): HasMany
    {
        return $this->hasMany(SuiviTraitement::class);
    }

    // Scopes
    public function scopeEnCours($query)
    {
        return $query->where('date_fin', '>=', now()->toDateString());
    }

    public function scopeAvecAttenteActive($query)
    {
        return $query->where('fin_attente_viande', '>=', now()->toDateString());
    }

    // Helpers — calculés à l'enregistrement dans TraitementService
    public function calculerFinAttente(): void
    {
        $this->date_fin = $this->date_debut->addDays($this->duree_jours);
        $this->fin_attente_viande = $this->date_fin->addDays($this->delai_attente_viande_jours);
        $this->fin_attente_lait   = $this->date_fin->addDays($this->delai_attente_lait_jours);
    }

    public function joursAttenteViandeRestants(): int
    {
        if (! $this->fin_attente_viande || $this->fin_attente_viande->isPast()) return 0;
        return now()->diffInDays($this->fin_attente_viande);
    }
}


// -----------------------------------------------------------------------------
// SuiviTraitement
// Fichier : app/Models/SuiviTraitement.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuiviTraitement extends Model
{
    use HasUuid;

    protected $table = 'suivis_traitement';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'traitement_id',
        'date_suivi',
        'administre',
        'note',
        'administre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_suivi' => 'date',
            'administre' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function traitement(): BelongsTo
    {
        return $this->belongsTo(Traitement::class);
    }

    public function administrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administre_par');
    }

    public function scopeAujourdhui($query)
    {
        return $query->where('date_suivi', now()->toDateString());
    }

    public function scopeNonAdministre($query)
    {
        return $query->where('administre', false);
    }
}


// -----------------------------------------------------------------------------
// Vaccination
// Fichier : app/Models/Vaccination.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vaccination extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'vaccinations';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'animal_id',
        'evenement_id',
        'maladie_ciblee',
        'vaccin',
        'lot_vaccin',
        'date_expiration_vaccin',
        'date_vaccination',
        'dose_ml',
        'voie',
        'date_rappel_prevu',
        'rappel_effectue',
        'cout_eur',
        'delai_attente_jours',
        'fin_attente',
        'administre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_expiration_vaccin' => 'date',
            'date_vaccination'       => 'date',
            'date_rappel_prevu'      => 'date',
            'fin_attente'            => 'date',
            'rappel_effectue'        => 'boolean',
            'dose_ml'                => 'decimal:2',
            'cout_eur'               => 'decimal:2',
            'created_at'             => 'datetime',
        ];
    }

    // Relations
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(EvenementSante::class, 'evenement_id');
    }

    public function administrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administre_par');
    }

    // Scopes
    public function scopeRappelAVenir($query, int $jours = 30)
    {
        return $query->where('rappel_effectue', false)
                     ->whereBetween('date_rappel_prevu', [
                         now()->toDateString(),
                         now()->addDays($jours)->toDateString(),
                     ]);
    }

    // Helpers
    public function calculerFinAttente(): void
    {
        $this->fin_attente = $this->date_vaccination->addDays($this->delai_attente_jours);
    }
}


// =============================================================================
// SECTION 5 — Alimentation
// =============================================================================

// -----------------------------------------------------------------------------
// MatierePremiere
// Fichier : app/Models/MatierePremiere.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class MatierePremiere extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'matieres_premieres';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'nom',
        'categorie',
        'unite_mesure',
        'quantite_actuelle',
        'seuil_alerte_quantite',
        'seuil_alerte_jours',
        'cout_unitaire_eur',
        'cout_moyen_pondere',
        'fournisseur',
        'code_fournisseur',
        'emplacement',
        'actif',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            'quantite_actuelle'     => 'decimal:3',
            'seuil_alerte_quantite' => 'decimal:3',
            'cout_unitaire_eur'     => 'decimal:4',
            'cout_moyen_pondere'    => 'decimal:4',
            'actif'                 => 'boolean',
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

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class, 'matiere_id');
    }

    public function formulesIngredients(): HasMany
    {
        return $this->hasMany(FormuleIngredient::class, 'matiere_id');
    }

    // Scopes
    public function scopeActif($query)  { return $query->where('actif', true); }
    public function scopeEnAlerte($query)
    {
        return $query->whereNotNull('seuil_alerte_quantite')
                     ->whereColumn('quantite_actuelle', '<=', 'seuil_alerte_quantite');
    }

    // Helpers
    public function isEnAlerte(): bool
    {
        if ($this->seuil_alerte_quantite === null) return false;
        return $this->quantite_actuelle <= $this->seuil_alerte_quantite;
    }

    public function isCritique(): bool
    {
        if ($this->seuil_alerte_quantite === null) return false;
        return $this->quantite_actuelle <= ($this->seuil_alerte_quantite * 0.5);
    }
}


// -----------------------------------------------------------------------------
// MouvementStock
// Fichier : app/Models/MouvementStock.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'mouvements_stock';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'matiere_id',
        'type',
        'quantite',
        'cout_unitaire_eur',
        'date_mouvement',
        'motif',
        'reference_externe',
        'lot_aliment_id',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'quantite'          => 'decimal:3',
            'cout_unitaire_eur' => 'decimal:4',
            'date_mouvement'    => 'datetime',
            'created_at'        => 'datetime',
        ];
    }

    // Relations
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(MatierePremiere::class, 'matiere_id');
    }

    public function lotAliment(): BelongsTo
    {
        return $this->belongsTo(LotAliment::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    public function scopeEntrees($query)  { return $query->where('type', 'entree'); }
    public function scopeSorties($query)  { return $query->where('type', 'sortie'); }
}


// -----------------------------------------------------------------------------
// Formule
// Fichier : app/Models/Formule.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Formule extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'formules';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'nom',
        'description',
        'espece_cible',
        'categorie_animaux',
        'proteines_pct',
        'energie_mj',
        'fibres_pct',
        'calcium_g',
        'phosphore_g',
        'cout_kg_calcule',
        'statut',
        'version',
        'formule_parent_id',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            'proteines_pct'   => 'decimal:2',
            'energie_mj'      => 'decimal:2',
            'fibres_pct'      => 'decimal:2',
            'calcium_g'       => 'decimal:2',
            'phosphore_g'     => 'decimal:2',
            'cout_kg_calcule' => 'decimal:4',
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

    public function formuleParent(): BelongsTo
    {
        return $this->belongsTo(Formule::class, 'formule_parent_id');
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(FormuleIngredient::class)->orderBy('ordre');
    }

    public function lotsAliment(): HasMany
    {
        return $this->hasMany(LotAliment::class);
    }

    // Scopes
    public function scopeActive($query) { return $query->where('statut', 'active'); }

    public function scopeEspece($query, string $espece)
    {
        return $query->where('espece_cible', $espece)
                     ->orWhere('espece_cible', 'mixte');
    }

    // Helpers
    public function isActive(): bool { return $this->statut === 'active'; }

    /**
     * Vérifie si tous les ingrédients sont en stock suffisant
     * pour préparer $quantiteKg kg.
     *
     * @return array<string, array{requis: float, disponible: float, suffisant: bool}>
     */
    public function verifierStocks(float $quantiteKg): array
    {
        $result = [];
        foreach ($this->ingredients as $ingredient) {
            $requis = $ingredient->quantite_kg * $quantiteKg / 100;
            $disponible = $ingredient->matiere->quantite_actuelle;
            $result[$ingredient->matiere->nom] = [
                'requis'     => $requis,
                'disponible' => $disponible,
                'suffisant'  => $disponible >= $requis,
            ];
        }
        return $result;
    }
}


// -----------------------------------------------------------------------------
// FormuleIngredient
// Fichier : app/Models/FormuleIngredient.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormuleIngredient extends Model
{
    use HasUuid;

    protected $table = 'formules_ingredients';
    public $timestamps = false;

    protected $fillable = [
        'formule_id',
        'matiere_id',
        'quantite_kg',
        'pourcentage',
        'ordre',
    ];

    protected function casts(): array
    {
        return [
            'quantite_kg'  => 'decimal:3',
            'pourcentage'  => 'decimal:2',
        ];
    }

    public function formule(): BelongsTo
    {
        return $this->belongsTo(Formule::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(MatierePremiere::class, 'matiere_id');
    }
}


// -----------------------------------------------------------------------------
// LotAliment
// Fichier : app/Models/LotAliment.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class LotAliment extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'lots_aliment';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'formule_id',
        'reference',
        'quantite_preparee_kg',
        'quantite_restante_kg',
        'date_preparation',
        'emplacement',
        'cout_total_eur',
        'prepare_par',
    ];

    protected function casts(): array
    {
        return [
            'quantite_preparee_kg' => 'decimal:3',
            'quantite_restante_kg' => 'decimal:3',
            'cout_total_eur'       => 'decimal:2',
            'date_preparation'     => 'datetime',
            'created_at'           => 'datetime',
        ];
    }

    // Relations
    public function formule(): BelongsTo
    {
        return $this->belongsTo(Formule::class);
    }

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function preparePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepare_par');
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function mouvementsStock(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    // Scopes
    public function scopeDisponible($query)
    {
        return $query->where('quantite_restante_kg', '>', 0);
    }

    // Helpers
    public function hasStock(): bool { return $this->quantite_restante_kg > 0; }

    public function tauxConsommation(): float
    {
        if ($this->quantite_preparee_kg == 0) return 0;
        return round(
            ($this->quantite_preparee_kg - $this->quantite_restante_kg)
            / $this->quantite_preparee_kg * 100,
            1
        );
    }

    /**
     * Génère la référence LA-YYYYMMDD-NNN
     * À appeler dans LotAlimentService avant l'INSERT.
     */
    public static function generateReference(string $tenantId): string
    {
        $date = now()->format('Ymd');
        $seq = static::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenantId)
            ->whereDate('date_preparation', now()->toDateString())
            ->count() + 1;

        return "LA-{$date}-" . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}


// -----------------------------------------------------------------------------
// Distribution
// Fichier : app/Models/Distribution.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'distributions';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'lot_aliment_id',
        'destinataire_type',
        'animal_id',
        'lot_id',
        'quantite_kg',
        'quantite_par_animal_kg',
        'nombre_animaux',
        'date_distribution',
        'observateur',
        'notes',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'quantite_kg'            => 'decimal:3',
            'quantite_par_animal_kg' => 'decimal:3',
            'date_distribution'      => 'datetime',
            'created_at'             => 'datetime',
        ];
    }

    // Relations
    public function lotAliment(): BelongsTo
    {
        return $this->belongsTo(LotAliment::class);
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    // Scopes
    public function scopeParAnimal($query) { return $query->where('destinataire_type', 'animal'); }
    public function scopeParLot($query)    { return $query->where('destinataire_type', 'lot'); }

    // Validation — vérifiée aussi par la contrainte CHECK MySQL
    protected static function booted(): void
    {
        static::saving(function (Distribution $dist) {
            if ($dist->destinataire_type === 'animal' && ! $dist->animal_id) {
                throw new \InvalidArgumentException('animal_id requis si destinataire_type = animal');
            }
            if ($dist->destinataire_type === 'lot' && ! $dist->lot_id) {
                throw new \InvalidArgumentException('lot_id requis si destinataire_type = lot');
            }
        });
    }
}


// =============================================================================
// SECTION 6 — Rapports & Notifications
// =============================================================================

// -----------------------------------------------------------------------------
// Alerte
// Fichier : app/Models/Alerte.php
// -----------------------------------------------------------------------------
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


// -----------------------------------------------------------------------------
// FarmNotification
// Fichier : app/Models/FarmNotification.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FarmNotification extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'farm_notifications';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'user_id',
        'tenant_id',
        'alerte_id',
        'canal',
        'titre',
        'corps',
        'lue',
        'lue_at',
        'envoyee_at',
        'statut_envoi',
    ];

    protected function casts(): array
    {
        return [
            'lue'         => 'boolean',
            'lue_at'      => 'datetime',
            'envoyee_at'  => 'datetime',
            'created_at'  => 'datetime',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function alerte(): BelongsTo { return $this->belongsTo(Alerte::class); }

    public function scopeNonLue($query) { return $query->where('lue', false); }
    public function scopeInApp($query)  { return $query->where('canal', 'inapp'); }

    public function marquerLue(): void
    {
        $this->update(['lue' => true, 'lue_at' => now()]);
    }
}


// -----------------------------------------------------------------------------
// RapportGenere
// Fichier : app/Models/RapportGenere.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RapportGenere extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'rapports_generes';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'type',
        'format',
        'nom_fichier',
        's3_key',
        'taille_octets',
        'parametres',
        'date_debut_periode',
        'date_fin_periode',
        'genere_par',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'parametres'         => 'array',
            'date_debut_periode' => 'date',
            'date_fin_periode'   => 'date',
            'expires_at'         => 'datetime',
            'created_at'         => 'datetime',
        ];
    }

    public function exploitation(): BelongsTo { return $this->belongsTo(Exploitation::class); }
    public function generePar(): BelongsTo    { return $this->belongsTo(User::class, 'genere_par'); }

    public function isExpired(): bool
    {
        return $this->expires_at?->isPast() ?? false;
    }
}


// =============================================================================
// SECTION 7 — Audit & Sync
// =============================================================================

// -----------------------------------------------------------------------------
// AuditLog
// Fichier : app/Models/AuditLog.php
// APPEND ONLY — pas d'update(), pas de delete()
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasUuid;

    protected $table = 'audit_logs';

    // Pas d'updated_at — table APPEND ONLY
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    // Pas de fillable large pour éviter les mass-assignment accidentels
    protected $fillable = [
        'tenant_id',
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
        string  $tenantId,
        ?string $userId,
        string  $action,
        string  $tableName,
        ?string $recordId = null,
        ?array  $avant = null,
        ?array  $apres = null
    ): self {
        return static::create([
            'tenant_id'     => $tenantId,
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


// -----------------------------------------------------------------------------
// SyncJournal
// Fichier : app/Models/SyncJournal.php
// -----------------------------------------------------------------------------
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SyncJournal extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'sync_journal';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'client_id',
        'operation_id',
        'table_name',
        'record_id',
        'operation',
        'payload',
        'vector_clock',
        'synced_at',
        'conflit',
        'resolution',
    ];

    protected function casts(): array
    {
        return [
            'payload'      => 'array',
            'vector_clock' => 'array',
            'synced_at'    => 'datetime',
            'conflit'      => 'boolean',
            'created_at'   => 'datetime',
        ];
    }

    public function scopeEnAttente($query)
    {
        return $query->whereNull('synced_at');
    }

    public function scopeEnConflit($query)
    {
        return $query->where('conflit', true);
    }

    public function marquerSynced(): void
    {
        $this->update(['synced_at' => now()]);
    }
}
