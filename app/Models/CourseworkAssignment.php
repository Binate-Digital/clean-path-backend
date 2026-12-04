<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseworkAssignment extends Model
{
    protected $fillable = [
        'user_id',
        'course_title',
        'course_key',
        'due_on',
        'progress_pct',
        'status',
        'assigned_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'due_on' => 'date',
            'progress_pct' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_user_id');
    }
}
