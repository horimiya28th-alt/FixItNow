<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookings)
    {
    }

    /** "Book a service" form (customers). */
    public function create(Service $service): View
    {
        abort_unless(Service::listed()->whereKey($service->id)->exists(), 404);

        return view('bookings.create', ['service' => $service->load(['provider', 'category'])]);
    }

    public function store(StoreBookingRequest $request, Service $service): RedirectResponse
    {
        abort_unless(Service::listed()->whereKey($service->id)->exists(), 404);

        $booking = $this->bookings->createBooking($request->user(), $service, $request->validated());

        return redirect()->route('bookings.show', $booking)
            ->with('status', 'Booking request sent. The provider will accept or decline it.');
    }

    /** My bookings (customer). */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $bookings = Booking::with(['service.provider'])
            ->where('customer_id', $request->user()->id)
            ->when(in_array($status, Booking::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('scheduled_at')
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', ['bookings' => $bookings, 'status' => $status]);
    }

    /** Booking details: only the customer, the provider of the service, or an admin. */
    public function show(Request $request, Booking $booking): View
    {
        $user = $request->user();
        $booking->load(['service.provider.user', 'service.category', 'customer']);

        $allowed = $user->hasRole(User::ROLE_ADMIN)
            || $booking->customer_id === $user->id
            || $booking->service->provider->user_id === $user->id;
        abort_unless($allowed, 403);

        return view('bookings.show', [
            'booking' => $booking,
            'isCustomer' => $booking->customer_id === $user->id,
            'isProvider' => $booking->service->provider->user_id === $user->id,
        ]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);

        $this->bookings->cancel($booking);

        return back()->with('status', 'Booking cancelled.');
    }

    /** Job requests (provider). */
    public function requests(Request $request): View
    {
        $profile = $request->user()->providerProfile;
        abort_unless($profile, 403);

        $status = $request->query('status');

        $bookings = Booking::with(['service', 'customer'])
            ->whereHas('service', fn ($q) => $q->where('provider_id', $profile->id))
            ->when(in_array($status, Booking::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('scheduled_at')
            ->paginate(10)
            ->withQueryString();

        return view('provider.requests', ['bookings' => $bookings, 'status' => $status]);
    }

    public function respond(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeProvider($request, $booking);
        $data = $request->validate(['action' => ['required', 'in:accept,decline']]);

        if ($data['action'] === 'accept') {
            $this->bookings->accept($booking);

            return back()->with('status', 'Booking accepted.');
        }

        $this->bookings->decline($booking);

        return back()->with('status', 'Booking declined.');
    }

    public function complete(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeProvider($request, $booking);

        $this->bookings->complete($booking);

        return back()->with('status', 'Job marked as completed.');
    }

    private function authorizeProvider(Request $request, Booking $booking): void
    {
        $booking->loadMissing('service.provider');
        abort_unless($booking->service->provider->user_id === $request->user()->id, 403);
    }
}
