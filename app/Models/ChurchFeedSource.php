<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class ChurchFeedSource extends Model
{
    protected $primaryKey = 'slug';

    public $incrementing = false;

    protected $keyType = 'string';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('public.church_feeds'));
        static::deleted(fn () => Cache::forget('public.church_feeds'));
    }

    protected $fillable = [
        'slug',
        'name',
        'location',
        'feed_type',
        'feed_url',
        'alternative_note',
        'website_url',
        'badge',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ChurchFeedItem::class, 'church_slug', 'slug');
    }
}
