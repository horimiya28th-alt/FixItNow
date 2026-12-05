@extends('layouts.app')
@section('title', $service->title.' - FixItNow')
@section('content')
<div class="card shadow-sm"><div class="card-body p-4">
  <span class="badge text-bg-light mb-2">{{ $service->category->name }}</span>
  <h1 class="h3">{{ $service->title }}</h1>
  <p class="text-muted">Provided by <strong>{{ $service->provider->business_name }}</strong>
    @if($service->provider->service_area) &middot; Service area: {{ $service->provider->service_area }} @endif</p>
  <p>{{ $service->description }}</p>
  <p class="fs-4 fw-bold">&#8369;{{ number_format($service->base_price, 2) }}</p>

  @guest
    <a href="{{ route('login') }}" class="btn btn-primary">Log in to book</a>
  @else
    @if(auth()->user()->hasRole('customer'))
      <a href="{{ route('bookings.create', $service) }}" class="btn btn-primary">Book this service</a>
    @else
      <p class="text-muted mb-0">Only customers can book services.</p>
    @endif
  @endguest
  <a href="{{ route('services.index') }}" class="btn btn-link">Back to services</a>
</div></div>
@endsection
