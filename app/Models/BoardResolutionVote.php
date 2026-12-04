<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoardResolutionVote extends Model
{
    protected $fillable = [
        'board_resolution_id',
        'user_id',
        'vote',
        'note',
    ];

    public function resolution(): BelongsTo
    {
        return $this->belongsTo(BoardResolution::class, 'board_resolution_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
