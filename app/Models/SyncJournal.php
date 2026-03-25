<?php
// app/Models/SyncJournal.php
namespace App\Models;

use App\Models\Concerns\{HasUuid, BelongsToExploitation};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SyncJournal extends Model
{
    use HasUuid, BelongsToExploitation;

    protected $table = 'sync_journal';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'exploitation_id',
        'client_id',
        'operation_id',
        'table_name',
        'record_id',
        'operation',
        'payload',
        'vector_clock',
        'synced_at',
        'conflit',
        'resolution',
    ];

    protected function casts(): array
    {
        return [
            'payload'      => 'array',
            'vector_clock' => 'array',
            'synced_at'    => 'datetime',
            'conflit'      => 'boolean',
            'created_at'   => 'datetime',
        ];
    }

    public function scopeEnAttente($query)
    {
        return $query->whereNull('synced_at');
    }

    public function scopeEnConflit($query)
    {
        return $query->where('conflit', true);
    }

    public function marquerSynced(): void
    {
        $this->update(['synced_at' => now()]);
    }
}
