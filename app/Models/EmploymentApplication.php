<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmploymentApplication extends Model
{
    protected $fillable = [
        'user_id',
        'employer',
        'role_title',
        'applied_on',
        'status',
        'contact_notes',
    ];

    protected function casts(): array
    {
        return [
            'applied_on' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
