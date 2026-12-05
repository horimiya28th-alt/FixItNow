<?php

namespace Database\Seeders;

use App\Models\ProviderProfile;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Test accounts listed in the report, plus the starting service categories. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'customer1@example.com'], [
            'full_name' => 'Demo Customer', 'phone' => '09171111111',
            'password_hash' => 'Customer#2026Demo', 'role' => User::ROLE_CUSTOMER,
            'is_active' => true, 'notify_email' => true,
        ]);

        $provider = User::updateOrCreate(['email' => 'provider1@example.com'], [
            'full_name' => 'Demo Provider', 'phone' => '09172222222',
            'password_hash' => 'Provider#2026Demo', 'role' => User::ROLE_PROVIDER,
            'is_active' => true, 'notify_email' => true,
        ]);

        ProviderProfile::firstOrCreate(['user_id' => $provider->id], [
            'business_name' => 'Demo Fix-It Services',
            'bio' => 'Plumbing and electrical repairs in Cebu City.',
            'service_area' => 'Lahug, Mabolo, Banilad',
            'verification_status' => ProviderProfile::VERIFIED,
        ]);

        foreach (['Plumbing', 'Electrical', 'Aircon', 'Carpentry', 'Cleaning', 'Appliance Repair'] as $name) {
            ServiceCategory::firstOrCreate(['name' => $name], ['is_active' => true]);
        }
    }
}
