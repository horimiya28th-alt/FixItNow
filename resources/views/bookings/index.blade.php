@extends('layouts.app')
@section('title', 'My bookings - FixItNow')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">My bookings</h1>
  <a href="{{ route('services.index') }}" class="btn btn-primary btn-sm">Book a service</a>
</div>

<form method="GET" action="{{ route('bookings.index') }}" class="row g-2 mb-3">
  <div class="col-md-4">
    <label for="status" class="visually-hidden">Status</label>
    <select id="status" name="status" class="form-select">
      <option value="">All statuses</option>
      @foreach(\App\Models\Booking::STATUSES as $s)
        <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div>
</form>

<div class="table-responsive">
<table class="table table-sm table-bordered align-middle bg-white">
  <thead class="table-primary">
    <tr><th>Service</th><th>Provider</th><th>Date and time</th><th>Amount</th><th>Status</th><th></th></tr>
  </thead>
  <tbody>
  @forelse($bookings as $b)
    <tr>
      <td>{{ $b->service->title }}</td>
      <td>{{ $b->service->provider->business_name }}</td>
      <td>{{ $b->scheduled_at->format('M d, Y g:i A') }}</td>
      <td>&#8369;{{ number_format($b->total_amount, 2) }}</td>
      <td><span class="badge {{ $b->badgeClass() }}">{{ $b->label() }}</span></td>
      <td class="d-flex gap-1">
        <a href="{{ route('bookings.show', $b) }}" class="btn btn-sm btn-outline-primary">Details</a>
        @if($b->canMoveTo('cancelled'))
          <form method="POST" action="{{ route('bookings.cancel', $b) }}">
            @csrf
            <button class="btn btn-sm btn-outline-danger">Cancel</button>
          </form>
        @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="6" class="text-center text-muted">No bookings yet.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
{{ $bookings->links('pagination::bootstrap-5') }}
@endsection
