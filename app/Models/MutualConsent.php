<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutualConsent extends Model
{
    public const RESOURCE_CURRICULUM = 'curriculum';

    public const RESOURCE_REFLECTION = 'reflection';

    public const RESOURCE_CLINICAL = 'clinical';

    protected $fillable = [
        'student_user_id',
        'viewer_user_id',
        'case_manager_user_id',
        'resource_type',
        'student_approved_at',
        'case_manager_approved_at',
        'revoked_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'student_approved_at' => 'datetime',
            'case_manager_approved_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function viewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'viewer_user_id');
    }

    public function caseManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'case_manager_user_id');
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null
            && $this->student_approved_at !== null
            && $this->case_manager_approved_at !== null;
    }

    public static function isGranted(int $studentId, int $viewerId, string $resourceType = self::RESOURCE_CURRICULUM): bool
    {
        $consent = static::query()
            ->where('student_user_id', $studentId)
            ->where('viewer_user_id', $viewerId)
            ->where('resource_type', $resourceType)
            ->whereNull('revoked_at')
            ->first();

        return $consent?->isActive() ?? false;
    }
}
