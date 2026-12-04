<?php

namespace App\Models;

use App\Services\AesGcmEncryptor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalEntry extends Model
{
    protected $fillable = [
        'user_id',
        'mode',
        'course_key',
        'body_enc',
        'harm_flagged',
        'matched_keywords',
        'prayer_minutes',
    ];

    protected function casts(): array
    {
        return [
            'harm_flagged' => 'boolean',
            'matched_keywords' => 'array',
            'prayer_minutes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function setBodyPlainAttribute(string $value): void
    {
        $this->attributes['body_enc'] = app(AesGcmEncryptor::class)->encrypt($value);
    }

    public function getBodyPlainAttribute(): string
    {
        try {
            return app(AesGcmEncryptor::class)->decrypt((string) $this->body_enc);
        } catch (\Throwable) {
            return '';
        }
    }

    public function digestSnippet(int $limit = 120): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', $this->body_plain) ?? '');
        if ($plain === '') {
            return '[empty reflection]';
        }

        return mb_strlen($plain) > $limit
            ? mb_substr($plain, 0, $limit).'…'
            : $plain;
    }
}
