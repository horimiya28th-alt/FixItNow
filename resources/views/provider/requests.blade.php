@extends('layouts.app')
@section('title', 'Job requests - FixItNow')
@section('content')
<h1 class="h3 mb-3">Job requests</h1>

<form method="GET" action="{{ route('provider.requests') }}" class="row g-2 mb-3">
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
    <tr><th>Customer</th><th>Service</th><th>Date and time</th><th>Address</th><th>Status</th><th>Actions</th></tr>
  </thead>
  <tbody>
  @forelse($bookings as $b)
    <tr>
      <td>{{ $b->customer->full_name }}</td>
      <td>{{ $b->service->title }}</td>
      <td>{{ $b->scheduled_at->format('M d, Y g:i A') }}</td>
      <td>{{ \Illuminate\Support\Str::limit($b->address, 40) }}</td>
      <td><span class="badge {{ $b->badgeClass() }}">{{ $b->label() }}</span></td>
      <td class="d-flex flex-wrap gap-1">
        <a href="{{ route('bookings.show', $b) }}" class="btn btn-sm btn-outline-primary">Details</a>
        @if($b->status === 'pending')
          <form method="POST" action="{{ route('bookings.respond', $b) }}" class="d-flex gap-1">
            @csrf
            <button name="action" value="accept" class="btn btn-sm btn-success">Accept</button>
            <button name="action" value="decline" class="btn btn-sm btn-outline-danger">Decline</button>
          </form>
        @endif
        @if($b->canMoveTo('completed'))
          <form method="POST" action="{{ route('bookings.complete', $b) }}">
            @csrf <button class="btn btn-sm btn-primary">Complete</button>
          </form>
        @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="6" class="text-center text-muted">No job requests yet.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
{{ $bookings->links('pagination::bootstrap-5') }}
@endsection
