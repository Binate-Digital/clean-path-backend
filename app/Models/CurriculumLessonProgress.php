<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumLessonProgress extends Model
{
    protected $table = 'curriculum_lesson_progress';

    protected $fillable = [
        'user_id',
        'study_id',
        'lesson_key',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'study_id' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
