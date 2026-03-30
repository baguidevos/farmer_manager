<?php
// app/Models/LotAliment.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class LotAliment extends Model
{
    use BelongsToExploitation;


    protected $table = 'lots_aliment';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'formule_id',
        'reference',
        'quantite_preparee_kg',
        'quantite_restante_kg',
        'date_preparation',
        'emplacement',
        'cout_total_eur',
        'prepare_par',
    ];

    protected function casts(): array
    {
        return [
            'quantite_preparee_kg' => 'decimal:3',
            'quantite_restante_kg' => 'decimal:3',
            'cout_total_eur' => 'decimal:2',
            'date_preparation' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    // Relations
    public function formule(): BelongsTo
    {
        return $this->belongsTo(Formule::class);
    }

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function preparePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepare_par');
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function mouvementsStock(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    // Scopes
    public function scopeDisponible($query)
    {
        return $query->where('quantite_restante_kg', '>', 0);
    }

    // Helpers
    public function hasStock(): bool
    {
        return $this->quantite_restante_kg > 0;
    }

    public function tauxConsommation(): float
    {
        if ($this->quantite_preparee_kg == 0)
            return 0;
        return round(
            ($this->quantite_preparee_kg - $this->quantite_restante_kg)
            / $this->quantite_preparee_kg * 100,
            1
        );
    }

    /**
     * Génère la référence LA-YYYYMMDD-NNN
     * À appeler dans LotAlimentService avant l'INSERT.
     */
    public static function generateReference(string $exploitationId): string
    {
        $date = now()->format('Ymd');

        // Compter les lots créés aujourd'hui pour cette exploitation
        $seq = static::where('exploitation_id', $exploitationId)
            ->whereDate('created_at', now()->toDateString())
            ->count() + 1;

        return "LA-{$date}-" . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}
