<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $over = []): array
    {
        return array_merge([
            'role' => 'customer',
            'full_name' => 'Juan Dela Cruz',
            'email' => 'Juan@Example.com',
            'phone' => '09171234567',
            'password' => 'Secret#123',
            'password_confirmation' => 'Secret#123',
        ], $over);
    }

    public function test_customer_can_register_and_password_is_hashed(): void
    {
        $this->post('/register', $this->validData())->assertRedirect(route('dashboard'));

        $user = User::where('email', 'juan@example.com')->first();   // stored in lower case
        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertNotSame('Secret#123', $user->password_hash);
        $this->assertStringStartsWith('$2y$', $user->password_hash);
        $this->assertAuthenticatedAs($user);
    }

    public function test_provider_registration_creates_pending_profile(): void
    {
        $this->post('/register', $this->validData(['role' => 'provider', 'business_name' => 'Cebu Plumbing']));

        $user = User::where('email', 'juan@example.com')->first();
        $this->assertSame('pending', $user->providerProfile->verification_status);
        $this->assertSame('Cebu Plumbing', $user->providerProfile->business_name);
    }

    public function test_cannot_self_register_as_admin(): void
    {
        $this->post('/register', $this->validData(['role' => 'admin']))->assertSessionHasErrors('role');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_weak_password_and_duplicate_email_are_rejected(): void
    {
        $this->post('/register', $this->validData(['password' => 'weak', 'password_confirmation' => 'weak']))
            ->assertSessionHasErrors('password');

        User::factory()->create(['email' => 'juan@example.com']);
        $this->post('/register', $this->validData())->assertSessionHasErrors('email');
    }

    public function test_login_uses_one_generic_error(): void
    {
        User::factory()->create(['email' => 'a@example.com']);

        $r1 = $this->post('/login', ['email' => 'a@example.com', 'password' => 'Wrong#123']);
        $r2 = $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'Wrong#123']);

        $r1 = $this->post('/login', ['email' => 'a@example.com', 'password' => 'Wrong#123']);
$r2 = $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'Wrong#123']);

$r1->assertSessionHasErrors(['email' => 'Invalid email or password.']);
$r2->assertSessionHasErrors(['email' => 'Invalid email or password.']);
$this->assertGuest();

        $r1->assertSessionHasErrors(['email' => 'Invalid email or password.']);
        $r2->assertSessionHasErrors(['email' => 'Invalid email or password.']);
        $this->assertGuest();
    }

    public function test_five_failed_logins_lock_the_account_for_ten_minutes(): void
    {
        $user = User::factory()->create(['email' => 'lock@example.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'lock@example.com', 'password' => 'Wrong#123']);
        }

        $this->post('/login', ['email' => 'lock@example.com', 'password' => 'Password#123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertTrue($user->fresh()->isLockedOut());
    }

    public function test_login_redirects_to_dashboard_of_the_role(): void
    {
        User::factory()->role('admin')->create(['email' => 'ad@example.com']);
        User::factory()->role('provider')->create(['email' => 'pr@example.com']);

        $this->post('/login', ['email' => 'ad@example.com', 'password' => 'Password#123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $this->post('/login', ['email' => 'pr@example.com', 'password' => 'Password#123'])
            ->assertRedirect(route('provider.dashboard'));
    }

    public function test_disabled_account_cannot_log_in(): void
    {
        User::factory()->inactive()->create(['email' => 'off@example.com']);

        $this->post('/login', ['email' => 'off@example.com', 'password' => 'Password#123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_and_wrong_role_gets_403(): void
    {
        $this->get('/customer/dashboard')->assertRedirect(route('login'));

        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/admin/users')->assertForbidden();
        $this->actingAs($customer)->get('/provider/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/customer/dashboard')->assertOk();
    }

    public function test_disabled_user_loses_access_immediately(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/customer/dashboard')->assertOk();

        $user->update(['is_active' => false]);

        $this->actingAs($user->fresh())->get('/customer/dashboard')->assertRedirect(route('login'));
    }

    public function test_admin_can_change_role_and_disable_users(): void
    {
        $admin = User::factory()->role('admin')->create();
        $target = User::factory()->create();

        $this->actingAs($admin)->patch(route('admin.users.role', $target), ['role' => 'provider'])->assertRedirect();
        $this->assertSame('provider', $target->fresh()->role);
        $this->assertNotNull($target->fresh()->providerProfile);

        $this->actingAs($admin)->patch(route('admin.users.active', $target))->assertRedirect();
        $this->assertFalse($target->fresh()->is_active);
    }

    public function test_user_can_update_profile_and_change_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile', [
            'full_name' => 'New Name', 'phone' => '09179999999', 'notify_email' => 0,
        ])->assertRedirect(route('profile.edit'));
        $this->assertSame('New Name', $user->fresh()->full_name);
        $this->assertFalse($user->fresh()->notify_email);

        $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'Password#123', 'password' => 'Newpass#456', 'password_confirmation' => 'Newpass#456',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('Newpass#456', $user->fresh()->password_hash));
    }
}
