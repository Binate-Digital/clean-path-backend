<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardMeeting extends Model
{
    protected $fillable = [
        'title',
        'scheduled_at',
        'agenda',
        'video_provider',
        'join_url',
        'agora_channel',
        'agora_app_id_hint',
        'packet_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}
