<?php
// app/Models/MatierePremiere.php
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
