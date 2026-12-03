<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChurchFeedItem extends Model
{
    protected $fillable = [
        'church_slug',
        'title',
        'series',
        'speaker',
        'published_label',
        'published_at',
        'summary',
        'duration',
        'audio_or_media_url',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(ChurchFeedSource::class, 'church_slug', 'slug');
    }
}
