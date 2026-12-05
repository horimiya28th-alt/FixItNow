<?php

namespace App\Services;

use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Business rules for accounts: registration, login with lockout,
 * profile and password changes, and administrator user management.
 */
class AccountService
{
    public const MAX_ATTEMPTS = 5;
    public const LOCK_MINUTES = 10;
    public const GENERIC_ERROR = 'Invalid email or password.';

    /** Create a Customer or Provider account (provider also gets a pending profile). */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password_hash' => $data['password'],   // hashed by the model cast
                'role' => $data['role'],
                'is_active' => true,
                'notify_email' => true,
            ]);

            if ($user->role === User::ROLE_PROVIDER) {
                $this->ensureProviderProfile($user, $data['business_name'] ?? null);
            }

            return $user;
        });
    }

    /**
     * Check credentials. Unknown email and wrong password give the same error.
     * Five failed attempts lock the account for ten minutes.
     *
     * @throws ValidationException
     */
    public function authenticate(string $email, string $password): User
    {
        $user = User::where('email', strtolower(trim($email)))->first();

        if ($user && $user->isLockedOut()) {
            $minutes = max(1, (int) ceil(now()->diffInSeconds($user->lockout_until, false) / 60));
            throw ValidationException::withMessages([
                'email' => "Too many failed attempts. Try again in {$minutes} minute(s).",
            ]);
        }

        if (! $user || ! Hash::check($password, $user->password_hash)) {
            if ($user) {
                $this->recordFailure($user);
            } else {
                Hash::make($password); // similar timing for unknown emails
            }
            throw ValidationException::withMessages(['email' => self::GENERIC_ERROR]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'This account is disabled. Please contact an administrator.',
            ]);
        }

        $user->failed_attempts = 0;
        $user->lockout_until = null;
        $user->last_login_at = now();
        $user->save();

        return $user;
    }

    private function recordFailure(User $user): void
    {
        $user->failed_attempts++;

        if ($user->failed_attempts >= self::MAX_ATTEMPTS) {
            $user->lockout_until = now()->addMinutes(self::LOCK_MINUTES);
            $user->failed_attempts = 0;
        }

        $user->save();
    }

    public function updateProfile(User $user, array $data): User
    {
        DB::transaction(function () use ($user, $data) {
            $user->update([
                'full_name' => $data['full_name'],
                'phone' => $data['phone'],
                'notify_email' => (bool) ($data['notify_email'] ?? false),
            ]);

            if ($user->role === User::ROLE_PROVIDER) {
                $profile = $this->ensureProviderProfile($user, $data['business_name'] ?? null);
                $profile->update([
                    'business_name' => $data['business_name'] ?: $user->full_name,
                    'bio' => $data['bio'] ?? null,
                    'service_area' => $data['service_area'] ?? null,
                ]);
            }
        });

        return $user->refresh();
    }

    public function changePassword(User $user, string $newPassword): void
    {
        $user->update(['password_hash' => $newPassword]);
    }

    public function changeRole(User $target, string $role): void
    {
        $target->update(['role' => $role]);

        if ($role === User::ROLE_PROVIDER) {
            $this->ensureProviderProfile($target, null);
        }
    }

    public function setActive(User $target, bool $active): void
    {
        $target->update(['is_active' => $active]);

        if ($active) {
            $target->failed_attempts = 0;
            $target->lockout_until = null;
            $target->save();
        }
    }

    public function setVerification(ProviderProfile $profile, string $status): void
    {
        $profile->update(['verification_status' => $status]);
    }

    private function ensureProviderProfile(User $user, ?string $businessName): ProviderProfile
    {
        return ProviderProfile::firstOrCreate(
            ['user_id' => $user->id],
            [
                'business_name' => $businessName ?: $user->full_name,
                'verification_status' => ProviderProfile::PENDING,
            ]
        );
    }
}
