<?php
// app/Models/Naissance.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Naissance extends Model
{

    use BelongsToExploitation;


    protected $table = 'naissances';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'mere_id',
        'pere_id',
        'petit_id',
        'numero_portee',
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
            'date_naissance' => 'datetime',
            'poids_naissance_kg' => 'decimal:2',
            'assistance_requise' => 'boolean',
            'created_at' => 'datetime',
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

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    /**
     * Autres naissances de la même portée (pour les naissances multiples)
     */
    public function autresNaissancesPortee()
    {
        if (!$this->numero_portee) {
            return collect();
        }

        return Naissance::where('numero_portee', $this->numero_portee)
            ->where('id', '!=', $this->id)
            ->get();
    }
}
