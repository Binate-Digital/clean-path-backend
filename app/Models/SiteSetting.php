<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteSetting extends Model
{
    public $timestamps = false;

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'key',
        'value',
        'updated_by',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
            'updated_at' => 'datetime',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $row = static::query()->find($key);

        return $row?->value ?? $default;
    }

    public static function putValue(string $key, mixed $value, ?int $userId = null): self
    {
        return static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'updated_by' => $userId,
                'updated_at' => now(),
            ]
        );
    }

    public function label(): string
    {
        return match ($this->key) {
            'board_recruiting' => 'Board recruiting',
            'hiring_status' => 'Hiring status',
            'public_stats' => 'Public stats',
            default => str_replace('_', ' ', ucfirst((string) $this->key)),
        };
    }

    public function displayValue(): string
    {
        $value = $this->value;

        return match ($this->key) {
            'board_recruiting' => match ($value['status'] ?? null) {
                'open' => 'Open',
                'closed' => 'Closed',
                default => '—',
            },
            'hiring_status' => match ($value['status'] ?? null) {
                'actively_hiring' => 'Actively hiring',
                'not_hiring' => 'Not hiring',
                default => '—',
            },
            'public_stats' => self::formatPublicStats($value),
            default => self::formatGeneric($value),
        };
    }

    /**
     * @param  array<string, mixed>|mixed  $stats
     */
    public static function formatPublicStats(mixed $stats): string
    {
        if (! is_array($stats) || $stats === []) {
            return '—';
        }

        $parts = [];
        if (array_key_exists('legacyStudents', $stats)) {
            $parts[] = 'Legacy students: '.$stats['legacyStudents'];
        }
        if (array_key_exists('drugFreePct', $stats)) {
            $parts[] = 'Drug-free: '.$stats['drugFreePct'].'%';
        }
        if (array_key_exists('estYear', $stats)) {
            $parts[] = 'Est. year: '.$stats['estYear'];
        }
        if (array_key_exists('supportHours', $stats)) {
            $parts[] = 'Support hours: '.$stats['supportHours'];
        }

        return $parts !== [] ? implode(' · ', $parts) : self::formatGeneric($stats);
    }

    public static function formatGeneric(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        if (is_array($value)) {
            if (isset($value['status']) && count($value) === 1) {
                return str_replace('_', ' ', ucfirst((string) $value['status']));
            }

            $parts = [];
            foreach ($value as $k => $v) {
                if (is_scalar($v) || $v === null) {
                    $parts[] = str_replace('_', ' ', (string) $k).': '.($v === null ? '—' : $v);
                }
            }

            return $parts !== [] ? implode(' · ', $parts) : '—';
        }

        return '—';
    }
}
