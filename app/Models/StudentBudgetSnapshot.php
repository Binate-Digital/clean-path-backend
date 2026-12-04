<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentBudgetSnapshot extends Model
{
    protected $fillable = [
        'user_id',
        'income',
        'program_fee',
        'car',
        'insurance',
        'child_support',
        'debt',
        'misc',
        'custom_lines',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'income' => 'decimal:2',
            'program_fee' => 'decimal:2',
            'car' => 'decimal:2',
            'insurance' => 'decimal:2',
            'child_support' => 'decimal:2',
            'debt' => 'decimal:2',
            'misc' => 'decimal:2',
            'custom_lines' => 'array',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
