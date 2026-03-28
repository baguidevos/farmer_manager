<?php
// app/Models/FarmNotification.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FarmNotification extends Model
{


    protected $table = 'farm_notifications';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'user_id',
        'exploitation_id',
        'alerte_id',
        'canal',
        'titre',
        'corps',
        'lue',
        'lue_at',
        'envoyee_at',
        'statut_envoi',
    ];

    protected function casts(): array
    {
        return [
            'lue' => 'boolean',
            'lue_at' => 'datetime',
            'envoyee_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function alerte(): BelongsTo
    {
        return $this->belongsTo(Alerte::class);
    }

    public function scopeNonLue($query)
    {
        return $query->where('lue', false);
    }
    public function scopeInApp($query)
    {
        return $query->where('canal', 'inapp');
    }

    public function marquerLue(): void
    {
        $this->update(['lue' => true, 'lue_at' => now()]);
    }
}
