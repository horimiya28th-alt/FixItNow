@extends('layouts.app')
@section('title', 'FixItNow - Home services in Cebu City')
@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="display-6 fw-bold">Find trusted home-service providers in Cebu City</h1>
    <p class="lead">Book plumbers, electricians, aircon technicians and cleaners, and pay online. Providers manage their own services and jobs.</p>
    @guest
        <a class="btn btn-primary btn-lg me-2" href="{{ route('register') }}">Create an account</a>
        <a class="btn btn-outline-primary btn-lg" href="{{ route('login') }}">Log in</a>
    @else
        <a class="btn btn-primary btn-lg" href="{{ route('dashboard') }}">Go to my dashboard</a>
    @endguest
</div>
<div class="alert alert-info">The service catalog, booking and online payment are added in the next project increments.</div>
@endsection
