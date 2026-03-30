<?php
// app/Models/Animal.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};
use Illuminate\Database\Eloquent\Builder;
use Str;

class Animal extends Model
{

    use HasUuid;

    protected $table = 'animaux';

    protected $fillable = [
        'exploitation_id',
        'lot_id',
        'numero_identification_uuid',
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
            'date_naissance' => 'date',
            'date_acquisition' => 'date',
            'prix_acquisition_eur' => 'decimal:2',
            'valeur_estimee_eur' => 'decimal:2',
            'poids_actuel_kg' => 'decimal:2',
            'metadata' => 'array',
            'archived_at' => 'datetime',
        ];
    }

    // Relations
    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }


    protected static function booted()
    {
        static::creating(function ($model) {
            $model->numero_identification_uuid = (string) Str::uuid();
        });
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function createur(): BelongsTo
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
    public function isActif(): bool
    {
        return $this->statut === 'actif' && $this->archived_at === null;
    }
    public function isDecede(): bool
    {
        return $this->statut === 'decede';
    }
    public function isVendu(): bool
    {
        return $this->statut === 'vendu';
    }

    public function getAgeAttribute(): ?string
    {
        if (!$this->date_naissance)
            return null;
        return $this->date_naissance->diffForHumans(now(), true);
    }

    /**
     * Génère le numéro d'identification auto (BOV-2026-0042)
     * À appeler dans AnimalService::create() avant l'INSERT.
     */
    public static function generateNumeroIdentification(
        string $espece,
        string $exploitationId
    ): string {
        $prefix = match ($espece) {
            'bovin' => 'BOV',
            'caprin' => 'CAP',
            'ovin' => 'OVN',
            'volaille' => 'VOL',
            'porcin' => 'POR',
            default => strtoupper(substr($espece, 0, 3)),
        };

        $year = now()->year;

        $seq = static::withoutGlobalScope('exploitation')
            ->where('exploitation_id', $exploitationId)
            ->where('espece', $espece)
            ->whereYear('created_at', $year)
            ->count() + 1;

        return "{$prefix}-{$year}-" . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
