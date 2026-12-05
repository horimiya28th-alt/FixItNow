@extends('layouts.app')
@section('title', 'Log in - FixItNow')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm"><div class="card-body p-4">
      <h1 class="h3 mb-3">Log in</h1>
      @error('email')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
      @enderror
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-primary w-100">Log in</button>
      </form>
      <p class="mt-3 mb-0 text-center">No account yet? <a href="{{ route('register') }}">Register</a></p>
    </div></div>
  </div>
</div>
@endsection
