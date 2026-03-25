<?php
// app/Models/Distribution.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'distributions';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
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
