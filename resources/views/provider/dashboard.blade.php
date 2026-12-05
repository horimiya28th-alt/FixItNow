@extends('layouts.app')
@section('title', 'Provider dashboard - FixItNow')
@section('content')
<h1 class="h3 mb-3">Provider dashboard</h1>
@php($status = $profile?->verification_status ?? 'pending')
<div class="row g-3">
  <div class="col-md-6"><div class="card h-100"><div class="card-body">
    <h2 class="h5">{{ $profile?->business_name ?? $user->full_name }}</h2>
    <p class="mb-1">Service area: {{ $profile?->service_area ?: 'Not set' }}</p>
    <p class="mb-2">Verification status:
      @if($status === 'verified')<span class="badge text-bg-success">Verified</span>
      @elseif($status === 'rejected')<span class="badge text-bg-danger">Rejected</span>
      @else<span class="badge text-bg-warning">Pending review</span>@endif
    </p>
    @if($status !== 'verified')
      <p class="small text-muted">Your listings become public after an administrator verifies your profile.</p>
    @endif
    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">Edit profile</a>
  </div></div></div>
  <div class="col-md-6"><div class="card h-100"><div class="card-body">
    <h2 class="h5">Services and jobs</h2>
    <p class="text-muted">Publish your services and respond to booking requests.</p>
    <a href="{{ route('provider.services.index') }}" class="btn btn-primary btn-sm">My services</a>
    <a href="{{ route('provider.requests') }}" class="btn btn-outline-primary btn-sm">Job requests</a>
  </div></div></div>
</div>
@endsection
