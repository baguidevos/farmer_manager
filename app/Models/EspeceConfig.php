<?php
// app/Models/EspeceConfig.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EspeceConfig extends Model
{
    use HasUuid, BelongsToExploitation;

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
