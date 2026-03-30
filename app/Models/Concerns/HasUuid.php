<?php
// app/Models/Concerns/HasUuid.php
namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUuid
{
    // protected static function bootHasUuid(): void
    // {
    //     static::creating(function ($model) {
    //         if (empty($model->{$model->getKeyName()})) {
    //             $model->{$model->getKeyName()} = (string) Str::uuid();
    //         }
    //     });
    // }

    // public function getIncrementing(): bool
    // {
    //     return false;
    // }
    // public function getKeyType(): string
    // {
    //     return 'string';
    // }


    protected static function booted()
    {
        static::creating(function ($model) {
            $model->numero_exploitation = (string) Str::uuid();
        });
    }
}
