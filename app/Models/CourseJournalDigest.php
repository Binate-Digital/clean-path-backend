<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseJournalDigest extends Model
{
    protected $fillable = [
        'course_key',
        'course_label',
        'generated_by_user_id',
        'entry_count',
        'flagged_count',
        'summary',
    ];

    protected function casts(): array
    {
        return [
            'entry_count' => 'integer',
            'flagged_count' => 'integer',
        ];
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by_user_id');
    }
}
