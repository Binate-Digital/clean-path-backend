<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AchievementBadge extends Model
{
    protected $fillable = [
        'user_id',
        'badge_key',
        'badge_name',
        'shared_to_feed',
        'earned_at',
        'shared_at',
    ];

    protected function casts(): array
    {
        return [
            'shared_to_feed' => 'boolean',
            'earned_at' => 'datetime',
            'shared_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
