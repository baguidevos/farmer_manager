<?php
// app/Models/Pesee.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesee extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'pesees';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'animal_id',
        'poids_kg',
        'date_pesee',
        'methode',
        'note_gmq',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'poids_kg'   => 'decimal:2',
            'note_gmq'   => 'decimal:3',
            'date_pesee' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}
