<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilySupportContact extends Model
{
    protected $fillable = [
        'resident_user_id',
        'first_name',
        'last_name',
        'role_label',
        'date_of_birth',
        'phone',
        'schedule_notes',
        'notes',
        'next_appointment_at',
        'next_appointment_purpose',
        'is_active',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'next_appointment_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resident_user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
