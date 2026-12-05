<?php

namespace Database\Seeders;

use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Test accounts, starting categories and sample services. Safe to run again. */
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

        $profile = ProviderProfile::firstOrCreate(['user_id' => $provider->id], [
            'business_name' => 'Demo Fix-It Services',
            'bio' => 'Plumbing and electrical repairs in Cebu City.',
            'service_area' => 'Lahug, Mabolo, Banilad',
            'verification_status' => ProviderProfile::VERIFIED,
        ]);

        $categories = [];
        foreach (['Plumbing', 'Electrical', 'Aircon', 'Carpentry', 'Cleaning', 'Appliance Repair'] as $name) {
            $categories[$name] = ServiceCategory::firstOrCreate(['name' => $name], ['is_active' => true]);
        }

        $samples = [
            ['Plumbing', 'Leaking faucet or pipe repair', 'We fix leaking faucets, pipes and clogged drains.', 500],
            ['Electrical', 'Outlet and switch replacement', 'Safe replacement of outlets, switches and breakers.', 650],
            ['Aircon', 'Aircon cleaning (window or split type)', 'Full cleaning with filter and coil wash.', 900],
        ];
        foreach ($samples as [$cat, $title, $desc, $price]) {
            Service::firstOrCreate(
                ['provider_id' => $profile->id, 'title' => $title],
                ['category_id' => $categories[$cat]->id, 'description' => $desc, 'base_price' => $price, 'is_active' => true]
            );
        }
    }
}
