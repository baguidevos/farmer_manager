<?php
// app/Models/RapportGenere.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RapportGenere extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'rapports_generes';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'type',
        'format',
        'nom_fichier',
        's3_key',
        'taille_octets',
        'parametres',
        'date_debut_periode',
        'date_fin_periode',
        'genere_par',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'parametres'         => 'array',
            'date_debut_periode' => 'date',
            'date_fin_periode'   => 'date',
            'expires_at'         => 'datetime',
            'created_at'         => 'datetime',
        ];
    }

    public function exploitation(): BelongsTo { return $this->belongsTo(Exploitation::class); }
    public function generePar(): BelongsTo    { return $this->belongsTo(User::class, 'genere_par'); }

    public function isExpired(): bool
    {
        return $this->expires_at?->isPast() ?? false;
    }
}
