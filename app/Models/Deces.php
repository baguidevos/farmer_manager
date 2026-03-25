<?php
// app/Models/Deces.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deces extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'deces';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'animal_id',
        'date_deces',
        'cause',
        'cause_detail',
        'prelevement_demande',
        'numero_dossier_labo',
        'cout_eur',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_deces'          => 'datetime',
            'prelevement_demande' => 'boolean',
            'cout_eur'            => 'decimal:2',
            'created_at'          => 'datetime',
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
