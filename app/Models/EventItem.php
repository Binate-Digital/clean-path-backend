<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class EventItem extends Model
{
    protected $table = 'events';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('public.events.upcoming'));
        static::deleted(fn () => Cache::forget('public.events.upcoming'));
    }

    protected $fillable = [
        'title',
        'partner_source',
        'description',
        'event_date',
        'time_range_label',
        'location_label',
        'is_mandatory_for_students',
        'external_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'is_mandatory_for_students' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class, 'event_id');
    }
}
