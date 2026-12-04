<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_DIRECTOR = 'director';

    public const ROLE_STAFF = 'staff';

    public const ROLE_BOARD = 'board';

    public const ROLE_MENTOR = 'mentor';

    public const ROLE_STUDENT = 'student';

    public const ROLE_PROBATION = 'probation';

    public const ROLE_PARTNER = 'partner';

    /**
     * @var list<string>
     */
    public const ROLES = [
        self::ROLE_DIRECTOR,
        self::ROLE_STAFF,
        self::ROLE_BOARD,
        self::ROLE_MENTOR,
        self::ROLE_STUDENT,
        self::ROLE_PROBATION,
        self::ROLE_PARTNER,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'full_name',
        'email',
        'username',
        'password',
        'role',
        'access_scope_label',
        'phone',
        'is_active',
        'token_version',
        'mfa_enabled',
        'mfa_method',
        'mfa_secret_enc',
        'last_login_at',
        'safety_phase',
        'curfew_time',
        'enrollment_status',
        'anonymized_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'mfa_secret_enc',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'mfa_enabled' => 'boolean',
            'token_version' => 'integer',
            'last_login_at' => 'datetime',
            'safety_phase' => 'integer',
            'anonymized_at' => 'datetime',
        ];
    }

    public static function curfewForPhase(int $phase): string
    {
        return match ($phase) {
            1 => '20:30',
            3 => '23:30',
            default => '22:00',
        };
    }

    public static function phaseLabel(int $phase): string
    {
        return match ($phase) {
            1 => 'Phase 1: Intake & High Supervision',
            3 => 'Phase 3: Senior Independence',
            default => 'Phase 2: Reintegration Active',
        };
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * @param  list<string>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isDirector(): bool
    {
        return $this->hasRole(self::ROLE_DIRECTOR);
    }

    public function isStaff(): bool
    {
        return $this->hasRole(self::ROLE_STAFF);
    }

    public function isBoard(): bool
    {
        return $this->hasRole(self::ROLE_BOARD);
    }

    public function isMentor(): bool
    {
        return $this->hasRole(self::ROLE_MENTOR);
    }

    public function isStudent(): bool
    {
        return $this->hasRole(self::ROLE_STUDENT);
    }

    public function isProbation(): bool
    {
        return $this->hasRole(self::ROLE_PROBATION);
    }

    public function isPartner(): bool
    {
        return $this->hasRole(self::ROLE_PARTNER);
    }

    public function canManageSiteSettings(): bool
    {
        return $this->isDirector();
    }

    public function canViewClinicalRecords(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_DIRECTOR,
            self::ROLE_STAFF,
            self::ROLE_PROBATION,
            self::ROLE_PARTNER,
        ]);
    }

    public function revokeSessions(): void
    {
        $this->forceFill([
            'token_version' => ((int) $this->token_version) + 1,
        ])->save();
    }

    public function toPortalArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->full_name ?: $this->name,
            'email' => $this->email,
            'username' => $this->username,
            'role' => $this->role,
            'accessScopeLabel' => $this->access_scope_label,
            'isActive' => (bool) $this->is_active,
            'canManageSiteSettings' => $this->canManageSiteSettings(),
            'canViewClinical' => $this->canViewClinicalRecords(),
            'mfaEnabled' => (bool) $this->mfa_enabled,
            'mfaMethod' => $this->mfa_method,
            'phoneOnFile' => filled($this->phone),
            'safetyPhase' => (int) ($this->safety_phase ?: 2),
            'curfewTime' => $this->curfew_time ?: self::curfewForPhase(2),
            'phaseLabel' => self::phaseLabel((int) ($this->safety_phase ?: 2)),
            'enrollmentStatus' => $this->enrollment_status ?: 'active',
            'lastLoginAt' => optional($this->last_login_at)->toIso8601String(),
        ];
    }
}
