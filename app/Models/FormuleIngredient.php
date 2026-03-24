<?php
// app/Models/FormuleIngredient.php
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
