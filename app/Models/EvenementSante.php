<?php
// app/Models/EvenementSante.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, HasOne};

class EvenementSante extends Model
{
    use BelongsToExploitation;


    protected $table = 'evenements_sante';

    protected $fillable = [
        'exploitation_id',
        'animal_id',
        'type',
        'date_evenement',
        'statut',
        'symptomes',
        'diagnostic',
        'description',
        'veterinaire',
        'cout_eur',
        'document_url',
        'date_fin',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_evenement' => 'datetime',
            'date_fin' => 'datetime',
            'symptomes' => 'array',   // JSON Array → PHP array
            'cout_eur' => 'decimal:2',
        ];
    }

    // Relations
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    public function traitements(): HasMany
    {
        return $this->hasMany(Traitement::class, 'evenement_id');
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class, 'evenement_id');
    }

    // Scopes
    public function scopeOuvert($query)
    {
        return $query->whereIn('statut', ['ouvert', 'en_cours']);
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Helpers
    public function isResolu(): bool
    {
        return $this->statut === 'resolu';
    }
    public function isOuvert(): bool
    {
        return in_array($this->statut, ['ouvert', 'en_cours']);
    }
}
