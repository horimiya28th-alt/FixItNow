<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ProviderProfile;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function makeService(string $status = ProviderProfile::VERIFIED): Service
    {
        $provider = User::factory()->role('provider')->create();
        $profile = ProviderProfile::create([
            'user_id' => $provider->id, 'business_name' => 'Test Repairs', 'verification_status' => $status,
        ]);
        $category = ServiceCategory::create(['name' => 'Plumbing '.uniqid(), 'is_active' => true]);

        return Service::create([
            'provider_id' => $profile->id, 'category_id' => $category->id,
            'title' => 'Fix leaking pipe', 'description' => 'Pipe repair', 'base_price' => 500, 'is_active' => true,
        ]);
    }

    private function data(array $over = []): array
    {
        return array_merge([
            'scheduled_at' => now()->addDays(3)->setTime(10, 0)->format('Y-m-d\TH:i'),
            'address' => 'Lahug, Cebu City',
            'description' => 'The kitchen pipe is leaking badly.',
        ], $over);
    }

    public function test_customer_can_book_a_service(): void
    {
        $service = $this->makeService();
        $customer = User::factory()->create();

        $this->actingAs($customer)->post(route('bookings.store', $service), $this->data())
            ->assertRedirect();

        $booking = Booking::first();
        $this->assertSame('pending', $booking->status);
        $this->assertEquals(500, $booking->total_amount);   // price copied from the service
        $this->assertSame($customer->id, $booking->customer_id);
    }

    public function test_past_date_is_rejected(): void
    {
        $service = $this->makeService();
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post(route('bookings.store', $service), $this->data(['scheduled_at' => now()->subDay()->format('Y-m-d\TH:i')]))
            ->assertSessionHasErrors('scheduled_at');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_description_too_short_is_rejected(): void
    {
        $service = $this->makeService();
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->post(route('bookings.store', $service), $this->data(['description' => 'short']))
            ->assertSessionHasErrors('description');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_over_an_accepted_job_is_refused(): void
    {
        $service = $this->makeService();
        $other = User::factory()->create();
        $customer = User::factory()->create();

        Booking::create([
            'customer_id' => $other->id, 'service_id' => $service->id,
            'scheduled_at' => now()->addDays(3)->setTime(10, 0), 'address' => 'Mabolo, Cebu',
            'description' => 'Existing job here', 'status' => 'accepted', 'total_amount' => 500,
        ]);

        $this->actingAs($customer)
            ->post(route('bookings.store', $service), $this->data(['scheduled_at' => now()->addDays(3)->setTime(11, 0)->format('Y-m-d\TH:i')]))
            ->assertSessionHasErrors('scheduled_at');
    }

    public function test_provider_can_accept_and_customer_can_cancel(): void
    {
        $service = $this->makeService();
        $customer = User::factory()->create();
        $providerUser = $service->provider->user;

        $this->actingAs($customer)->post(route('bookings.store', $service), $this->data());
        $booking = Booking::first();

        $this->actingAs($providerUser)->post(route('bookings.respond', $booking), ['action' => 'accept'])->assertRedirect();
        $this->assertSame('accepted', $booking->fresh()->status);

        $this->actingAs($customer)->post(route('bookings.cancel', $booking))->assertRedirect();
        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_other_users_cannot_see_or_change_a_booking(): void
    {
        $service = $this->makeService();
        $customer = User::factory()->create();
        $stranger = User::factory()->create();
        $otherProvider = $this->makeService()->provider->user;

        $this->actingAs($customer)->post(route('bookings.store', $service), $this->data());
        $booking = Booking::first();

        $this->actingAs($stranger)->get(route('bookings.show', $booking))->assertForbidden();
        $this->actingAs($stranger)->post(route('bookings.cancel', $booking))->assertForbidden();
        $this->actingAs($otherProvider)->post(route('bookings.respond', $booking), ['action' => 'accept'])->assertForbidden();
    }

    public function test_unverified_provider_services_are_hidden(): void
    {
        $hidden = $this->makeService(ProviderProfile::PENDING);
        $customer = User::factory()->create();

        $this->get(route('services.show', $hidden))->assertNotFound();
        $this->actingAs($customer)->get(route('bookings.create', $hidden))->assertNotFound();
    }

    public function test_provider_can_complete_a_job_after_its_time(): void
    {
        $service = $this->makeService();
        $customer = User::factory()->create();
        $booking = Booking::create([
            'customer_id' => $customer->id, 'service_id' => $service->id,
            'scheduled_at' => now()->subHour(), 'address' => 'Lahug, Cebu',
            'description' => 'Finished job here', 'status' => 'accepted', 'total_amount' => 500,
        ]);

        $this->actingAs($service->provider->user)->post(route('bookings.complete', $booking))->assertRedirect();
        $this->assertSame('completed', $booking->fresh()->status);
    }

    public function test_provider_service_price_rules(): void
    {
        $service = $this->makeService();
        $provider = $service->provider->user;

        $this->actingAs($provider)->post(route('provider.services.store'), [
            'title' => 'New service', 'category_id' => $service->category_id,
            'description' => 'A proper description', 'base_price' => 0,
        ])->assertSessionHasErrors('base_price');
    }

    public function test_customer_cannot_open_provider_pages(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('provider.requests'))->assertForbidden();
        $this->actingAs($customer)->get(route('provider.services.index'))->assertForbidden();
    }
}
