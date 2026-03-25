<?php
// app/Models/Traitement.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Traitement extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'traitements';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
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
