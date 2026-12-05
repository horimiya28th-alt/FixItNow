<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_PROVIDER = 'provider';
    public const ROLE_ADMIN = 'admin';
    public const ROLES = [self::ROLE_CUSTOMER, self::ROLE_PROVIDER, self::ROLE_ADMIN];

    protected $fillable = [
        'full_name', 'email', 'phone', 'password_hash', 'role', 'is_active', 'notify_email',
    ];

    protected $hidden = ['password_hash', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',   // bcrypt (cost from BCRYPT_ROUNDS, 12 by default)
            'is_active' => 'boolean',
            'notify_email' => 'boolean',
            'lockout_until' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /** Laravel reads the password from our password_hash column. */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }

    /** Emails are always stored in lower case. */
    public function setEmailAttribute(string $value): void
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    public function providerProfile(): HasOne
    {
        return $this->hasOne(ProviderProfile::class);
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isLockedOut(): bool
    {
        return $this->lockout_until !== null && $this->lockout_until->isFuture();
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_PROVIDER => 'provider.dashboard',
            default => 'customer.dashboard',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_PROVIDER => 'Service Provider',
            default => 'Customer',
        };
    }
}
