<?php
// app/Models/EspeceConfig.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EspeceConfig extends Model
{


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
            'gmq_normal_min' => 'decimal:3',
            'gmq_normal_max' => 'decimal:3',
            'actif' => 'boolean',
        ];
    }

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    // Scope pour ne récupérer que les configs actives
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class, 'espece', 'code_espece');
    }

    
    // Helper : formatage du poids mature
    public function getPoidsMatureAttribute(): ?string
    {
        if ($this->poids_mature_min_kg && $this->poids_mature_max_kg) {
            return "{$this->poids_mature_min_kg}–{$this->poids_mature_max_kg} kg";
        }
        return $this->poids_mature_min_kg ? "{$this->poids_mature_min_kg}+ kg" : null;
    }

    // Helper : formatage du GMQ
    public function getGmqAttribute(): ?string
    {
        if ($this->gmq_normal_min && $this->gmq_normal_max) {
            return "{$this->gmq_normal_min}–{$this->gmq_normal_max} kg/j";
        }
        return $this->gmq_normal_min ? "≥ {$this->gmq_normal_min} kg/j" : null;
    }
}
