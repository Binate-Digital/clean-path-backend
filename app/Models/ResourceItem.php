<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ResourceItem extends Model
{
    protected $table = 'resources';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('public.resources.active'));
        static::deleted(fn () => Cache::forget('public.resources.active'));
    }

    protected $fillable = [
        'name',
        'category',
        'category_label',
        'description',
        'url',
        'badge',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
