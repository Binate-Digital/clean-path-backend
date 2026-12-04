<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortalAlert extends Model
{
    public const TYPE_CURFEW_BREACH = 'curfew_breach';

    public const TYPE_SAFETY = 'safety';

    public const TYPE_MFA_OTP = 'mfa_otp';

    protected $fillable = [
        'alert_type',
        'student_user_id',
        'triggered_by_user_id',
        'severity',
        'message',
        'recipients',
        'delivery_status',
        'dispatched_at',
    ];

    protected function casts(): array
    {
        return [
            'recipients' => 'array',
            'dispatched_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function triggeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by_user_id');
    }
}
