<?php
// app/Models/Plan.php
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    use HasUuid, HasFactory;

    protected $table = 'plans';

    // plans n'a pas updated_at
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'code',
        'nom',
        'prix_mensuel_eur',
        'prix_annuel_eur',
        'max_animaux',
        'max_users',
        'max_exploitations',
        'offline_enabled',
        'api_enabled',
        'features',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'prix_mensuel_eur'  => 'decimal:2',
            'prix_annuel_eur'   => 'decimal:2',
            'offline_enabled'   => 'boolean',
            'api_enabled'       => 'boolean',
            'features'          => 'array',
            'actif'             => 'boolean',
            'created_at'        => 'datetime',
        ];
    }

    // Relations
    public function exploitations(): HasMany
    {
        return $this->hasMany(Exploitation::class);
    }

    // Helpers Filament — label pour les select
    public function getFilamentLabelAttribute(): string
    {
        return "{$this->nom} ({$this->prix_mensuel_eur} €/mois)";
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function hasFeature(string $feature): bool
    {
        return (bool) data_get($this->features, $feature, false);
    }
}
