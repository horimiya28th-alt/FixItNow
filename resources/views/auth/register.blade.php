@extends('layouts.app')
@section('title', 'Register - FixItNow')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="card shadow-sm"><div class="card-body p-4">
      <h1 class="h3 mb-3">Create your account</h1>
      <form method="POST" action="{{ route('register') }}" id="register-form" novalidate>
        @csrf
        <fieldset class="mb-3">
          <legend class="form-label fs-6">I want to join as</legend>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="role" id="role-customer" value="customer"
                   {{ old('role', 'customer') === 'customer' ? 'checked' : '' }}>
            <label class="form-check-label" for="role-customer">Customer</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="role" id="role-provider" value="provider"
                   {{ old('role') === 'provider' ? 'checked' : '' }}>
            <label class="form-check-label" for="role-provider">Service Provider</label>
          </div>
          @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
        </fieldset>

        <div class="mb-3">
          <label for="full_name" class="form-label">Full name</label>
          <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name"
                 value="{{ old('full_name') }}" required minlength="2" maxlength="100" autocomplete="name">
          @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                 value="{{ old('email') }}" required maxlength="255" autocomplete="email">
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Mobile number</label>
          <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                 value="{{ old('phone') }}" required placeholder="09171234567" autocomplete="tel">
          @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3" id="business-group">
          <label for="business_name" class="form-label">Business name <span class="text-muted">(optional)</span></label>
          <input type="text" class="form-control @error('business_name') is-invalid @enderror" id="business_name"
                 name="business_name" value="{{ old('business_name') }}" maxlength="150">
          @error('business_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                 required minlength="8" maxlength="100" autocomplete="new-password" aria-describedby="pw-help">
          <div id="pw-help" class="form-text">At least 8 characters with an upper case letter, a lower case letter and a number.</div>
          <div class="invalid-feedback">Password must be at least 8 characters with an upper case letter, a lower case letter and a number.</div>
          @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Confirm password</label>
          <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                 required autocomplete="new-password">
          <div class="invalid-feedback" id="confirm-msg">Passwords do not match.</div>
          <div class="form-check mb-3">
  <input class="form-check-input" type="checkbox" id="show-password">
  <label class="form-check-label" for="show-password">Show password</label>
</div>
        </div>

        <p class="small text-muted">We collect only your name, email, mobile number and (later) service address, as required by the Data Privacy Act of 2012 (RA 10173).</p>
        <button type="submit" class="btn btn-primary w-100">Register</button>
      </form>
      <p class="mt-3 mb-0 text-center">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    </div></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  var form = document.getElementById('register-form');
  var pw = document.getElementById('password');
  var cf = document.getElementById('password_confirmation');
  var biz = document.getElementById('business-group');
  function toggleBusiness() {
    biz.style.display = document.getElementById('role-provider').checked ? '' : 'none';
  }
  document.querySelectorAll('input[name=role]').forEach(function (r) { r.addEventListener('change', toggleBusiness); });
  toggleBusiness();

  function strong(v) {document.getElementById('show-password').addEventListener('change', function () {
  var type = this.checked ? 'text' : 'password';
  pw.type = type; cf.type = type;
}); return v.length >= 8 && /[a-z]/.test(v) && /[A-Z]/.test(v) && /\d/.test(v); }
  form.addEventListener('submit', function (e) {
    var ok = true;
    pw.classList.remove('is-invalid'); cf.classList.remove('is-invalid');
    if (!strong(pw.value)) { pw.classList.add('is-invalid'); ok = false; }
    if (pw.value !== cf.value) { cf.classList.add('is-invalid'); ok = false; }
    if (!form.checkValidity()) { ok = false; form.classList.add('was-validated'); }
    if (!ok) { e.preventDefault(); }
  });
})();
</script>
@endpush
