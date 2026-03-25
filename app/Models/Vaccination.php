<?php
// app/Models/Vaccination.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vaccination extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'vaccinations';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'animal_id',
        'evenement_id',
        'maladie_ciblee',
        'vaccin',
        'lot_vaccin',
        'date_expiration_vaccin',
        'date_vaccination',
        'dose_ml',
        'voie',
        'date_rappel_prevu',
        'rappel_effectue',
        'cout_eur',
        'delai_attente_jours',
        'fin_attente',
        'administre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_expiration_vaccin' => 'date',
            'date_vaccination'       => 'date',
            'date_rappel_prevu'      => 'date',
            'fin_attente'            => 'date',
            'rappel_effectue'        => 'boolean',
            'dose_ml'                => 'decimal:2',
            'cout_eur'               => 'decimal:2',
            'created_at'             => 'datetime',
        ];
    }

    // Relations
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(EvenementSante::class, 'evenement_id');
    }

    public function administrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administre_par');
    }

    // Scopes
    public function scopeRappelAVenir($query, int $jours = 30)
    {
        return $query->where('rappel_effectue', false)
                     ->whereBetween('date_rappel_prevu', [
                          now()->toDateString(),
                          now()->addDays($jours)->toDateString(),
                      ]);
    }

    // Helpers
    public function calculerFinAttente(): void
    {
        $this->fin_attente = $this->date_vaccination->addDays($this->delai_attente_jours);
    }
}
