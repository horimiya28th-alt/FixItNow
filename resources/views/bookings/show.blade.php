@extends('layouts.app')
@section('title', 'Booking #'.$booking->id.' - FixItNow')
@section('content')
<div class="card shadow-sm"><div class="card-body p-4">
  <div class="d-flex justify-content-between align-items-start">
    <h1 class="h3">Booking #{{ $booking->id }}</h1>
    <span class="badge {{ $booking->badgeClass() }} fs-6">{{ $booking->label() }}</span>
  </div>
  <dl class="row mb-3">
    <dt class="col-sm-3">Service</dt><dd class="col-sm-9">{{ $booking->service->title }} ({{ $booking->service->category->name }})</dd>
    <dt class="col-sm-3">Provider</dt><dd class="col-sm-9">{{ $booking->service->provider->business_name }}</dd>
    <dt class="col-sm-3">Customer</dt><dd class="col-sm-9">{{ $booking->customer->full_name }} &middot; {{ $booking->customer->phone }}</dd>
    <dt class="col-sm-3">Date and time</dt><dd class="col-sm-9">{{ $booking->scheduled_at->format('l, M d, Y g:i A') }}</dd>
    <dt class="col-sm-3">Address</dt><dd class="col-sm-9">{{ $booking->address }}</dd>
    <dt class="col-sm-3">Problem</dt><dd class="col-sm-9">{{ $booking->description }}</dd>
    <dt class="col-sm-3">Amount</dt><dd class="col-sm-9">&#8369;{{ number_format($booking->total_amount, 2) }}</dd>
    <dt class="col-sm-3">Requested</dt><dd class="col-sm-9">{{ $booking->created_at->format('M d, Y g:i A') }}</dd>
  </dl>

  <div class="d-flex flex-wrap gap-2">
    @if($isCustomer && $booking->canMoveTo('cancelled'))
      <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
        @csrf <button class="btn btn-outline-danger">Cancel booking</button>
      </form>
    @endif
    @if($isProvider && $booking->status === 'pending')
      <form method="POST" action="{{ route('bookings.respond', $booking) }}">
        @csrf <button name="action" value="accept" class="btn btn-success">Accept</button>
        <button name="action" value="decline" class="btn btn-outline-danger">Decline</button>
      </form>
    @endif
    @if($isProvider && $booking->canMoveTo('completed'))
      <form method="POST" action="{{ route('bookings.complete', $booking) }}">
        @csrf <button class="btn btn-primary">Mark as completed</button>
      </form>
    @endif
    @if($isCustomer)
      <a href="{{ route('bookings.index') }}" class="btn btn-link">Back to my bookings</a>
    @elseif($isProvider)
      <a href="{{ route('provider.requests') }}" class="btn btn-link">Back to job requests</a>
    @endif
  </div>
</div></div>
@endsection
