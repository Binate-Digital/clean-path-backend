<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GpsCheckin extends Model
{
    protected $fillable = [
        'user_id',
        'latitude',
        'longitude',
        'curfew_compliant',
        'source',
        'note',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'curfew_compliant' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
