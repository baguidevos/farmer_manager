<?php
// app/Models/MouvementStock.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{

    use BelongsToExploitation;

    protected $table = 'mouvements_stock';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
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
            'quantite' => 'decimal:3',
            'cout_unitaire_eur' => 'decimal:4',
            'date_mouvement' => 'datetime',
            'created_at' => 'datetime',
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

    public function scopeEntrees($query)
    {
        return $query->where('type', 'entree');
    }
    public function scopeSorties($query)
    {
        return $query->where('type', 'sortie');
    }
}
