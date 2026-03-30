<?php
// app/Models/Formule.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Formule extends Model
{


    protected $table = 'formules';

    protected $fillable = [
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
        'cout_kg_manuel',
        'statut',
        'version',
        'formule_parent_id',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            'proteines_pct' => 'decimal:2',
            'energie_mj' => 'decimal:2',
            'fibres_pct' => 'decimal:2',
            'calcium_g' => 'decimal:2',
            'phosphore_g' => 'decimal:2',
            'cout_kg_calcule' => 'decimal:4',
            'cout_kg_manuel' => 'decimal:4',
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
    public function scopeActive($query)
    {
        return $query->where('statut', 'active');
    }

    public function scopeEspece($query, string $espece)
    {
        return $query->where('espece_cible', $espece)
            ->orWhere('espece_cible', 'mixte');
    }

    // Helpers
    public function isActive(): bool
    {
        return $this->statut === 'active';
    }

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
                'requis' => $requis,
                'disponible' => $disponible,
                'suffisant' => $disponible >= $requis,
            ];
        }
        return $result;
    }
}
