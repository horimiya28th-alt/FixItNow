@extends('layouts.app')
@section('title', 'Book a service - FixItNow')
@section('content')
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card shadow-sm"><div class="card-body p-4">
      <h1 class="h3 mb-1">Book a service</h1>
      <p class="text-muted">{{ $service->title }} by {{ $service->provider->business_name }}
        &middot; <strong>&#8369;{{ number_format($service->base_price, 2) }}</strong></p>

      <form method="POST" action="{{ route('bookings.store', $service) }}" id="booking-form" novalidate>
        @csrf
        <div class="mb-3">
          <label for="scheduled_at" class="form-label">Date and time</label>
          <input type="datetime-local" id="scheduled_at" name="scheduled_at"
                 class="form-control @error('scheduled_at') is-invalid @enderror"
                 value="{{ old('scheduled_at') }}"
                 min="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}"
                 max="{{ now()->addDays(60)->format('Y-m-d\TH:i') }}" required>
          <div class="form-text">At least 2 hours from now, up to 60 days ahead.</div>
          <div class="invalid-feedback d-block" id="date-msg">@error('scheduled_at'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
          <label for="address" class="form-label">Service address</label>
          <input type="text" id="address" name="address" value="{{ old('address') }}" maxlength="255"
                 class="form-control @error('address') is-invalid @enderror" placeholder="Barangay, street, house number" required>
          <div class="invalid-feedback d-block" id="address-msg">@error('address'){{ $message }}@enderror</div>
        </div>

        <div class="mb-3">
          <label for="description" class="form-label">Describe the problem</label>
          <textarea id="description" name="description" rows="4" maxlength="1000"
                    class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
          <div class="form-text"><span id="count">0</span>/1000 characters (at least 10).</div>
          <div class="invalid-feedback d-block" id="desc-msg">@error('description'){{ $message }}@enderror</div>
        </div>

        <button type="submit" class="btn btn-primary">Send booking request</button>
        <a href="{{ route('services.show', $service) }}" class="btn btn-link">Cancel</a>
      </form>
    </div></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var form = document.getElementById('booking-form');
  var when = document.getElementById('scheduled_at');
  var addr = document.getElementById('address');
  var desc = document.getElementById('description');
  var count = document.getElementById('count');
  function update() { count.textContent = desc.value.length; }
  desc.addEventListener('input', update); update();

  form.addEventListener('submit', function (e) {
    var ok = true;
    var dateMsg = document.getElementById('date-msg');
    var addrMsg = document.getElementById('address-msg');
    var descMsg = document.getElementById('desc-msg');
    dateMsg.textContent = ''; addrMsg.textContent = ''; descMsg.textContent = '';

    if (!when.value) { dateMsg.textContent = 'Choose a date and time for the job.'; ok = false; }
    else if (new Date(when.value).getTime() < Date.now() + 2 * 3600 * 1000) {
      dateMsg.textContent = 'The date and time must be at least 2 hours from now. Past dates are not allowed.'; ok = false;
    }
    if (addr.value.trim().length < 5) { addrMsg.textContent = 'The address is too short. Include the barangay and street.'; ok = false; }
    if (desc.value.trim().length < 10) { descMsg.textContent = 'The description is too short. Please write at least 10 characters.'; ok = false; }
    if (!ok) { e.preventDefault(); }
  });
})();
</script>
@endpush
