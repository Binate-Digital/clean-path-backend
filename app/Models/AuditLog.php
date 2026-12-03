<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'timestamp_utc',
        'actor_user_id',
        'actor_name',
        'actor_role',
        'category',
        'action_performed',
        'target_resource',
        'client_ip',
        'user_agent',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'timestamp_utc' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    public static function record(
        string $category,
        string $action,
        ?Request $request = null,
        ?User $actor = null,
        ?string $target = null,
        string $status = 'Success'
    ): self {
        return static::query()->create([
            'timestamp_utc' => now(),
            'actor_user_id' => $actor?->id,
            'actor_name' => $actor?->full_name ?: ($actor?->name ?: 'system'),
            'actor_role' => $actor?->role ?: 'system',
            'category' => $category,
            'action_performed' => $action,
            'target_resource' => $target,
            'client_ip' => $request?->ip(),
            'user_agent' => $request ? (string) $request->userAgent() : null,
            'status' => $status,
        ]);
    }
}
