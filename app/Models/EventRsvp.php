<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRsvp extends Model
{
    protected $fillable = [
        'event_id',
        'full_name',
        'email',
        'phone',
        'notes',
        'ip_address',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(EventItem::class, 'event_id');
    }
}
