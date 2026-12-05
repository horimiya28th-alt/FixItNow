<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Business rules for bookings: create, conflicts, status changes. */
class BookingService
{
    public function createBooking(User $customer, Service $service, array $data): Booking
    {
        $start = Carbon::parse($data['scheduled_at']);

        return DB::transaction(function () use ($customer, $service, $data, $start) {
            if ($this->hasConflict($service->provider_id, $start)) {
                throw ValidationException::withMessages([
                    'scheduled_at' => 'This provider is already booked around that time. Please choose another time.',
                ]);
            }

            return Booking::create([
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'scheduled_at' => $start,
                'address' => trim($data['address']),
                'description' => trim($data['description']),
                'status' => Booking::PENDING,
                'total_amount' => $service->base_price,   // price comes from the server, not the form
            ]);
        });
    }

    /** True when the provider already has an Accepted/Confirmed job overlapping this start time. */
    public function hasConflict(int $providerId, Carbon $start, ?int $ignoreBookingId = null): bool
    {
        $hours = Booking::SLOT_HOURS;

        return Booking::query()
            ->whereIn('status', [Booking::ACCEPTED, Booking::CONFIRMED])
            ->whereHas('service', fn ($q) => $q->where('provider_id', $providerId))
            ->where('scheduled_at', '>', $start->copy()->subHours($hours))
            ->where('scheduled_at', '<', $start->copy()->addHours($hours))
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->exists();
    }

    public function accept(Booking $booking): Booking
    {
        $this->assertCanMove($booking, Booking::ACCEPTED);

        if ($this->hasConflict($booking->service->provider_id, $booking->scheduled_at, $booking->id)) {
            throw ValidationException::withMessages([
                'booking' => 'You already have an accepted job around that time.',
            ]);
        }

        return $this->move($booking, Booking::ACCEPTED, ['responded_at' => now()]);
    }

    public function decline(Booking $booking): Booking
    {
        $this->assertCanMove($booking, Booking::DECLINED);

        return $this->move($booking, Booking::DECLINED, ['responded_at' => now()]);
    }

    public function cancel(Booking $booking): Booking
    {
        $this->assertCanMove($booking, Booking::CANCELLED);

        if ($booking->status === Booking::CONFIRMED && $booking->scheduled_at->lt(now()->addHours(24))) {
            throw ValidationException::withMessages([
                'booking' => 'A confirmed booking can only be cancelled more than 24 hours before the job.',
            ]);
        }

        return $this->move($booking, Booking::CANCELLED, ['cancelled_at' => now()]);
    }

    public function complete(Booking $booking): Booking
    {
        $this->assertCanMove($booking, Booking::COMPLETED);

        // Jobs can be completed only on or after their scheduled time
        // (the rule is relaxed in the local development environment for demos).
        if ($booking->scheduled_at->isFuture() && ! app()->environment('local')) {
            throw ValidationException::withMessages([
                'booking' => 'You can mark a job as completed only on or after its scheduled time.',
            ]);
        }

        return $this->move($booking, Booking::COMPLETED, ['completed_at' => now()]);
    }

    private function assertCanMove(Booking $booking, string $to): void
    {
        if (! $booking->canMoveTo($to)) {
            throw ValidationException::withMessages([
                'booking' => "A {$booking->status} booking cannot be changed to {$to}.",
            ]);
        }
    }

    private function move(Booking $booking, string $to, array $extra = []): Booking
    {
        $booking->forceFill(['status' => $to] + $extra)->save();

        return $booking;
    }
}
