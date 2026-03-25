<?php
// app/Models/TransfertLot.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransfertLot extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'transferts_lots';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'animal_id',
        'lot_source_id',
        'lot_destination_id',
        'batiment_destination',
        'date_transfert',
        'motif',
        'enregistre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_transfert' => 'datetime',
            'created_at'     => 'datetime',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function lotSource(): BelongsTo
    {
        return $this->belongsTo(Lot::class, 'lot_source_id');
    }

    public function lotDestination(): BelongsTo
    {
        return $this->belongsTo(Lot::class, 'lot_destination_id');
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }
}
