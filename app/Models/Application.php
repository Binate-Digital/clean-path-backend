<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'role',
        'full_name',
        'date_of_birth',
        'phone',
        'email',
        'housing_situation',
        'sobriety_status',
        'has_ged',
        'employment_status',
        'motivation',
        'volunteer_types',
        'availability',
        'volunteer_background',
        'position_interest',
        'experience',
        'professional_background',
        'expertise',
        'board_experience',
        'board_motivation',
        'status',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'volunteer_types' => 'array',
        ];
    }
}
