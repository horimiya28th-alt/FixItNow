<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** Creates the first administrator. Credentials come from .env (SEED_ADMIN_*). */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => strtolower(env('SEED_ADMIN_EMAIL', 'admin@fixitnow.test'))],
            [
                'full_name' => 'FixItNow Administrator',
                'phone' => '09170000000',
                'password_hash' => env('SEED_ADMIN_PASSWORD', 'FixAdmin#2026'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'notify_email' => true,
            ]
        );
    }
}
