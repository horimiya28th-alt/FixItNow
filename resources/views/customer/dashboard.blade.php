@extends('layouts.app')
@section('title', 'Customer dashboard - FixItNow')
@section('content')
<h1 class="h3 mb-3">Welcome, {{ $user->full_name }}</h1>
<div class="row g-3">
  <div class="col-md-6"><div class="card h-100"><div class="card-body">
    <h2 class="h5">My account</h2>
    <p class="mb-1">Email: {{ $user->email }}</p>
    <p class="mb-1">Mobile: {{ $user->phone }}</p>
    <p>Email alerts: {{ $user->notify_email ? 'On' : 'Off' }}</p>
    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">Edit profile</a>
  </div></div></div>
  <div class="col-md-6"><div class="card h-100"><div class="card-body">
    <h2 class="h5">My bookings</h2>
    <p class="text-muted mb-0">Booking and payment features arrive in the next increments.</p>
  </div></div></div>
</div>
@endsection
