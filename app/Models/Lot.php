<?php
// app/Models/Lot.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToTenant};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Lot extends Model
{
    use HasUuid, BelongsToTenant;

    protected $table = 'lots';

    protected $fillable = [
        'tenant_id',
        'exploitation_id',
        'nom',
        'type',
        'description',
        'capacite_max',
        'batiment',
        'actif',
        'created_par',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    // Relations
    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(Exploitation::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_par');
    }

    public function animaux(): HasMany
    {
        return $this->hasMany(Animal::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    // Scopes
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // Helpers
    public function effectifActuel(): int
    {
        return $this->animaux()->whereNull('archived_at')->count();
    }

    public function isFull(): bool
    {
        if ($this->capacite_max === null) return false;
        return $this->effectifActuel() >= $this->capacite_max;
    }
}
