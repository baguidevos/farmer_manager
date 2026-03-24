<?php
// app/Models/SuiviTraitement.php
namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuiviTraitement extends Model
{
    use HasUuid;

    protected $table = 'suivis_traitement';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'traitement_id',
        'date_suivi',
        'administre',
        'note',
        'administre_par',
    ];

    protected function casts(): array
    {
        return [
            'date_suivi' => 'date',
            'administre' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function traitement(): BelongsTo
    {
        return $this->belongsTo(Traitement::class);
    }

    public function administrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administre_par');
    }

    public function scopeAujourdhui($query)
    {
        return $query->where('date_suivi', now()->toDateString());
    }

    public function scopeNonAdministre($query)
    {
        return $query->where('administre', false);
    }
}
