@extends('layouts.app')
@section('title', 'My profile - FixItNow')
@section('content')
<h1 class="h3 mb-3">My profile</h1>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card"><div class="card-body">
      <h2 class="h5">Account details</h2>
      <form method="POST" action="{{ route('profile.update') }}" novalidate>
        @csrf @method('PUT')
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input id="email" class="form-control" value="{{ $user->email }}" disabled>
        </div>
        <div class="mb-3">
          <label class="form-label" for="full_name">Full name</label>
          <input id="full_name" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                 value="{{ old('full_name', $user->full_name) }}" required minlength="2" maxlength="100">
          @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="phone">Mobile number</label>
          <input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                 value="{{ old('phone', $user->phone) }}" required>
          @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @if($user->role === 'provider')
          <div class="mb-3">
            <label class="form-label" for="business_name">Business name</label>
            <input id="business_name" name="business_name" class="form-control" maxlength="150"
                   value="{{ old('business_name', $profile?->business_name) }}">
          </div>
          <div class="mb-3">
            <label class="form-label" for="service_area">Service area</label>
            <input id="service_area" name="service_area" class="form-control" maxlength="255"
                   value="{{ old('service_area', $profile?->service_area) }}">
          </div>
          <div class="mb-3">
            <label class="form-label" for="bio">Short bio</label>
            <textarea id="bio" name="bio" rows="3" maxlength="1000" class="form-control">{{ old('bio', $profile?->bio) }}</textarea>
          </div>
        @endif
        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" id="notify_email" name="notify_email" value="1"
                 {{ old('notify_email', $user->notify_email) ? 'checked' : '' }}>
          <label class="form-check-label" for="notify_email">Send me email alerts</label>
        </div>
        <button class="btn btn-primary">Save changes</button>
      </form>
    </div></div>
  </div>

  <div class="col-lg-6">
    <div class="card"><div class="card-body">
      <h2 class="h5">Change password</h2>
      <form method="POST" action="{{ route('profile.password') }}" novalidate>
        @csrf @method('PUT')
        <div class="mb-3">
          <label class="form-label" for="current_password">Current password</label>
          <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                 class="form-control @error('current_password') is-invalid @enderror" required>
          @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="new_password">New password</label>
          <input type="password" id="new_password" name="password" autocomplete="new-password"
                 class="form-control @error('password') is-invalid @enderror" required minlength="8">
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="new_password_confirmation">Confirm new password</label>
          <input type="password" id="new_password_confirmation" name="password_confirmation" autocomplete="new-password"
                 class="form-control" required>
        </div>
        <button class="btn btn-primary">Change password</button>
      </form>
    </div></div>
  </div>
</div>
@endsection
